<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
Hook::listen('adminlogin');
global $_G;
if ((int) $_G['adminid'] !== 1) {
    http_response_code(403);
    exit('Access Denied');
}
header('Cache-Control: no-store');
$action = isset($_GET['action']) && is_string($_GET['action']) ? $_GET['action'] : '';
function roles_json($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    exit(json_encode($data, JSON_UNESCAPED_UNICODE));
}
try {
    if ($action === 'save') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') roles_json(array('success'=>false,'msg'=>'请使用 POST 请求'),405);
        $token = isset($_POST['formhash']) && is_string($_POST['formhash']) ? $_POST['formhash'] : '';
        if (!$token || !hash_equals(formhash(), $token)) roles_json(array('success'=>false,'msg'=>'页面已过期，请刷新后重试'),403);
        $uid = isset($_POST['uid']) && is_scalar($_POST['uid']) ? (int) $_POST['uid'] : 0;
        $role = isset($_POST['role']) ? $_POST['role'] : null;
        $user = C::t('user')->fetch($uid);
        if (!$user) roles_json(array('success'=>false,'msg'=>'用户不存在'),404);
        if ((int) $user['adminid'] === 1 || C::t('user')->checkfounder($user)) {
            roles_json(array('success'=>false,'msg'=>'管理员账号固定拥有全部模块权限'),403);
        }
        FilepressRoles::assign($uid, $role);
        writelog('cplog', 'Role assignment: actor=' . (int) $_G['uid'] . ' uid=' . $uid . ' role=' . $role);
        roles_json(array('success'=>true));
    }
    if ($action === 'list') {
        $q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
        $page = isset($_GET['page']) && is_scalar($_GET['page']) ? max(1,(int) $_GET['page']) : 1;
        $page = min($page,1000000);
        $where = 'username LIKE %s OR nickname LIKE %s';
        $search = '%' . addcslashes(mb_substr($q,0,100,'UTF-8'), '%_\\') . '%';
        $params = array('user',$search,$search);
        $total = (int) DB::result_first('SELECT COUNT(*) FROM %t WHERE ' . $where, $params);
        $rows = DB::fetch_all('SELECT uid,username,nickname,adminid,status FROM %t WHERE ' . $where .
            ' ORDER BY uid LIMIT ' . (($page-1)*20) . ',20', $params);
        foreach ($rows as &$row) {
            $row['role'] = FilepressRoles::role($row['uid'], (int) $row['adminid'] === 1);
        }
        unset($row);
        roles_json(array('success'=>true,'rows'=>$rows,'total'=>$total));
    }
    if ($action !== '') roles_json(array('success'=>false,'msg'=>'接口不存在'),404);
    $navtitle = '角色管理';
    $roles_bootstrap = json_encode(array('formhash'=>formhash(),'options'=>FilepressRoles::options()),
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    include template('index');
} catch (InvalidArgumentException $e) {
    roles_json(array('success'=>false,'msg'=>$e->getMessage()),422);
} catch (Throwable $e) {
    error_log('[FilePress roles] ' . $e->getMessage());
    roles_json(array('success'=>false,'msg'=>'角色操作失败，请检查服务日志'),500);
}
