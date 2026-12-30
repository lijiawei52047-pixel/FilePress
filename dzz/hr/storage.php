<?php
if (!defined('IN_OAOOA')) exit('Access Denied');

final class HrStorage
{
    private static function directory()
    {
        global $_G;
        $root = realpath(DZZ_ROOT);
        $directory = $_G['config']['hr']['private_dir'] ?? dirname($root) . DIRECTORY_SEPARATOR . basename($root) . '-private' . DIRECTORY_SEPARATOR . 'hr';
        if (!is_dir($directory) && !mkdir($directory,0700,true) && !is_dir($directory)) throw new RuntimeException('无法创建站点外的人事附件目录，请检查权限');
        $real = realpath($directory);
        if (!$real || strpos(strtolower(str_replace('\\','/',$real)) . '/',strtolower(str_replace('\\','/',$root)) . '/')===0) throw new RuntimeException('人事附件必须保存在站点目录之外');
        return $real;
    }
    private static function key($token)
    {
        if (!is_string($token) || !preg_match('/^[a-f0-9]{48}$/D',$token)) throw new RuntimeException('附件标识无效');
        return '_filepress_private/hr/' . $token . '.bin';
    }
    private static function cloud($id)
    {
        if (!DB::result_first('SHOW TABLES LIKE %s',array(addcslashes(DB::table('connect_storage'),'%_\\')))) {
            if ($id) throw new RuntimeException('人事附件使用的 OSS 存储位置不存在');
            return null;
        }
        $storage = DB::fetch_first('SELECT * FROM %t WHERE ' . ($id ? 'id=%d' : 'isdefault=1') . ' LIMIT 1',
            $id ? array('connect_storage',$id) : array('connect_storage'));
        if (!$storage || $storage['bz']!=='ALIOSS') {
            if ($id) throw new RuntimeException('人事附件的 OSS 存储位置不可用');
            return null;
        }
        return $storage;
    }
    private static function client($storage)
    {
        if (!class_exists('FilepressOss',false)) require_once dirname(__DIR__,2) . '/core/api/oss.php';
        return FilepressOss::client($storage);
    }
    public static function put($source,$token)
    {
        global $_G;
        $key = self::key($token);
        $storage = self::cloud((int)($_G['config']['hr']['oss_storage_id'] ?? 0));
        if (!$storage) {
            $path = self::directory() . DIRECTORY_SEPARATOR . $token . '.bin';
            if (!move_uploaded_file($source,$path)) throw new RuntimeException('附件保存失败');
            chmod($path,0600);
            return 0;
        }
        try {
            $client = self::client($storage);
            $client->uploadFile($storage['bucket'],$key,$source,array('headers'=>array('x-oss-object-acl'=>'private','Content-Type'=>'application/octet-stream')));
            if ($client->getObjectAcl($storage['bucket'],$key)!=='private') throw new RuntimeException('OSS 未确认私有附件权限');
            return (int)$storage['id'];
        } catch (Throwable $e) {
            try { if (isset($client)) $client->deleteObject($storage['bucket'],$key); } catch (Throwable $ignored) {}
            error_log('[FilePress HR storage] ' . $e->getMessage());
            throw new RuntimeException('人事附件保存到 OSS 失败，请管理员检查存储权限和日志');
        }
    }
    public static function read($id,$token)
    {
        self::key($token);
        if (!$id) {
            $path = self::directory() . DIRECTORY_SEPARATOR . $token . '.bin';
            if (!is_file($path)) throw new RuntimeException('附件文件缺失',404);
            $stream = fopen($path,'rb');
            if (!$stream) throw new RuntimeException('附件无法读取');
            return array('stream'=>$stream,'size'=>filesize($path));
        }
        $stream = tmpfile();
        if (!$stream) throw new RuntimeException('附件临时读取失败');
        try {
            $storage = self::cloud($id);
            self::client($storage)->getObject($storage['bucket'],self::key($token),array('fileDownload'=>$stream));
            rewind($stream);$stat=fstat($stream);
            return array('stream'=>$stream,'size'=>$stat['size']);
        } catch (Throwable $e) {
            fclose($stream);error_log('[FilePress HR storage] ' . $e->getMessage());
            throw new RuntimeException('人事附件读取失败，请管理员检查 OSS 存储位置和权限');
        }
    }
    public static function discard($id,$token)
    {
        self::key($token);
        if (!$id) {
            $path=self::directory() . DIRECTORY_SEPARATOR . $token . '.bin';
            if (is_file($path)) unlink($path);
        } else {
            $storage=self::cloud($id);
            self::client($storage)->deleteObject($storage['bucket'],self::key($token));
        }
    }
}
