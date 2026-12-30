<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}

final class FilepressRoles
{
    const KEY = 'filepress_role';
    private static $resolved = array();

    public static function options()
    {
        return array('none'=>'未分配', 'sales'=>'销售', 'finance'=>'财务', 'administration'=>'行政人员', 'photographer'=>'摄影');
    }

    private static function exists($table)
    {
        return (bool) DB::result_first('SHOW TABLES LIKE %s', array(addcslashes(DB::table($table), '%_\\')));
    }

    public static function role($uid, $admin = false)
    {
        $uid = (int) $uid;
        if (!$uid) return 'none';
        if ($admin) return 'admin';
        if (isset(self::$resolved[$uid])) return self::$resolved[$uid];
        $value = DB::result_first('SELECT svalue FROM %t WHERE uid=%d AND skey=%s', array('user_setting',$uid,self::KEY));
        if ($value !== null && $value !== false && $value !== '') {
            return self::$resolved[$uid] = isset(self::options()[$value]) ? $value : 'none';
        }
        // Keep unambiguous existing grants until an administrator assigns a role.
        $legacy = array();
        foreach (array('sales'=>'crm_role', 'finance'=>'finance_role') as $role=>$table) {
            if (self::exists($table) && DB::result_first('SELECT uid FROM %t WHERE uid=%d', array($table,$uid))) {
                $legacy[] = $role;
            }
        }
        if (count($legacy) === 1) return self::$resolved[$uid] = $legacy[0];
        if (!$legacy && self::exists('pichome_vappmember') &&
            DB::result_first('SELECT uid FROM %t WHERE uid=%d', array('pichome_vappmember',$uid))) {
            return self::$resolved[$uid] = 'photographer';
        }
        return self::$resolved[$uid] = 'none';
    }

    public static function current()
    {
        global $_G;
        return self::role(isset($_G['uid']) ? $_G['uid'] : 0, !empty($_G['adminid']) && (int) $_G['adminid'] === 1);
    }

    public static function home($role = null)
    {
        $homes = array('admin'=>'index.php?mod=manage', 'sales'=>'index.php?mod=crm',
            'finance'=>'index.php?mod=finance', 'administration'=>'index.php?mod=hr', 'photographer'=>'index.php?mod=pichome&op=library');
        $role = $role === null ? self::current() : $role;
        return isset($homes[$role]) ? $homes[$role] : 'user.php?mod=my';
    }

    public static function media()
    {
        return in_array(self::current(), array('admin','photographer'), true);
    }

    public static function assign($uid, $role)
    {
        $uid = (int) $uid;
        if (!$uid || !is_string($role) || !isset(self::options()[$role])) {
            throw new InvalidArgumentException('请选择有效角色');
        }
        DB::insert('user_setting', array('uid'=>$uid,'skey'=>self::KEY,'svalue'=>$role), false, true);
        unset(self::$resolved[$uid]);
    }

    public static function members($role)
    {
        $members = array();
        $table = $role === 'sales' ? 'crm_role' : 'finance_role';
        $dates = self::exists($table) ? DB::fetch_all('SELECT uid,created_at FROM %t', array($table), 'uid') : array();
        foreach (DB::fetch_all('SELECT uid,username,adminid FROM %t ORDER BY uid', array('user')) as $user) {
            if (!(int) $user['adminid'] && self::role($user['uid']) === $role) {
                $members[] = array('uid'=>$user['uid'],'username'=>$user['username'],
                    'created_at'=>isset($dates[$user['uid']]) ? $dates[$user['uid']]['created_at'] : 0);
            }
        }
        return $members;
    }

    public static function allows($role, $script, $mod, $op = 'index', $action = '')
    {
        if ($role === 'admin') return true;
        $mod = strtolower($mod);
        $op = strtolower($op);
        if ($script === 'user') {
            if ($mod === 'space') return $op === 'about';
            return in_array($mod, array('my','login','ajax','seccode','password','avatar','profile',
                'lostpasswd','getpasswd','clearcookies','switchstatus','activate','regverify'), true);
        }
        if ($script === 'misc') {
            if (in_array($mod, array('createthumb','getthumb'), true)) return true;
            return $role === 'photographer' && in_array($mod, array('seccode','seluser','download'), true);
        }
        if ($script !== 'dzz') return false;
        if ($role === 'sales') return $mod === 'crm';
        if ($role === 'finance') return in_array($mod, array('finance','hr'), true);
        if ($role === 'administration') return $mod === 'hr';
        if ($role !== 'photographer') return false;
        if ($mod === 'pichome') {
            return in_array($op, array('index','library','view','fileview','details','download','share',
                'libraryselect','tempfile','orgtree','exporttagbyappid'), true);
        }
        if ($mod === 'shares') return in_array($op, array('index','ajax','my','detail','download'), true);
        if ($mod === 'qcos') return in_array($op, array('upload','callback','getinfo'), true);
        if ($mod === 'stats') return in_array($op, array('downloads','views'), true);
        if ($mod === 'system') return in_array($op, array('selorguser','mobile_selectuser'), true);
        return in_array($mod, array('io','details','myfile','collection','xgplayer','pdf','markdown',
            'onlyoffice_view','qcosoffice','local'), true);
    }

    public static function navigation($items)
    {
        $role = self::current();
        $hasHr = false;
        foreach ($items as $item) {
            if (($item['url'] ?? '') === 'index.php?mod=hr') $hasHr = true;
        }
        if (!$hasHr && in_array($role, array('admin','finance','administration'), true)) {
            $items[] = array('id'=>'hr','name'=>'人力资源','url'=>'index.php?mod=hr');
        }
        if ($role === 'admin') return $items;
        $filtered = array();
        foreach ($items as $item) {
            $url = isset($item['url']) ? $item['url'] : '';
            if (parse_url($url, PHP_URL_HOST) !== null || parse_url($url, PHP_URL_SCHEME) !== null) continue;
            $path = parse_url($url, PHP_URL_PATH);
            if (!in_array($path, array('index.php','user.php'), true)) continue;
            $query = array();
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            if (self::allows($role, $path === 'user.php' ? 'user' : 'dzz',
                isset($query['mod']) ? $query['mod'] : 'index', isset($query['op']) ? $query['op'] : 'index')) {
                $filtered[] = $item;
            }
        }
        if ($role === 'photographer') {
            array_unshift($filtered, array('id'=>'media','name'=>'素材管理','url'=>self::home($role)));
        }
        return $filtered;
    }

    public static function enforce()
    {
        global $_G, $_config;
        if (empty($_G['uid']) || self::current() === 'admin') return;
        $mod = isset($_GET['mod']) ? $_GET['mod'] : $_config['default_mod'];
        $op = isset($_GET['op']) ? $_GET['op'] : $_config['default_op'];
        if (!is_string($mod) || !is_string($op)) self::deny();
        $mod = $mod === '' ? $_config['default_mod'] : $mod;
        $op = $op === '' ? $_config['default_op'] : $op;
        $action = isset($_GET['do']) && is_string($_GET['do']) ? $_GET['do'] : '';
        $landing = empty($_GET['mod']) || (strtolower($mod) === 'index' && $op === 'index');
        if (CURSCRIPT === 'dzz' && $landing &&
            $_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['action']) &&
            !isset($_GET['operation']) && $action === '') {
            header('Location: ' . self::home());
            exit;
        }
        if (CURSCRIPT === 'user' && empty($_GET['mod']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
            header('Location: user.php?mod=my');
            exit;
        }
        if (!self::allows(self::current(), CURSCRIPT, $mod, $op, $action)) self::deny();
    }

    private static function deny()
    {
        http_response_code(403);
        header('Cache-Control: no-store');
        $ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if ($ajax || $_SERVER['REQUEST_METHOD'] !== 'GET' ||
            isset($_GET['action']) || isset($_GET['operation']) || isset($_GET['do'])) {
            header('Content-Type: application/json; charset=utf-8');
            exit(json_encode(array('success'=>false,'error'=>true,'msg'=>'当前角色无权访问此模块'), JSON_UNESCAPED_UNICODE));
        }
        header('Content-Type: text/html; charset=utf-8');
        $home = htmlspecialchars(self::home(), ENT_QUOTES, 'UTF-8');
        exit('<!doctype html><html lang="zh-CN"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>无权访问</title><body><h1>当前角色无权访问此模块</h1><p><a href="' .
            $home . '">返回我的工作台</a></p><p><a href="user.php?mod=my">个人中心</a></p></body></html>');
    }
}
