<?php
// Only the test runner can enable this router and its randomly prefixed database.
if (!in_array(PHP_SAPI,array('cli','cli-server'),true) || getenv('FILEPRESS_HR_HTTP_TEST')!=='1' ||
    !preg_match('/^fp_hr_http_[a-f0-9]{12}_$/D',(string)getenv('FILEPRESS_HR_HTTP_PREFIX'))) {
    http_response_code(404); exit;
}
if (PHP_SAPI==='cli-server' && !in_array($_SERVER['REMOTE_ADDR'],array('127.0.0.1','::1'),true)) { http_response_code(404); exit; }
$root=dirname(__DIR__);
define('IN_OAOOA',true);define('DZZ_ROOT',$root . '/');define('CURSCRIPT','dzz');
require $root . '/config/config_default.php';
require $root . '/config/config.php';
$_G=array('config'=>$_config);
require $root . '/core/function/function_core.php';
require $root . '/core/class/dzz/dzz_database.php';
require $root . '/core/class/db/db_driver_mysqli.php';
class DB extends dzz_database {}
class DbException extends RuntimeException { public function __construct($message,$code=0,$sql=''){parent::__construct($message,(int)$code);} }
$config=$_config['db'];$prefix=getenv('FILEPRESS_HR_HTTP_PREFIX');$config[1]['tablepre']=$prefix;
DB::init('db_driver_mysqli',$config);
require $root . '/dzz/hr/service.php';
if(PHP_SAPI==='cli'){
    if(($argv[1] ?? '')==='seed'){
        DB::query('CREATE TABLE ' . DB::table('user') . ' (uid int unsigned PRIMARY KEY,username varchar(100) NOT NULL,adminid tinyint NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        DB::query('CREATE TABLE ' . DB::table('user_setting') . ' (uid int unsigned NOT NULL,skey varchar(255) NOT NULL,svalue text NOT NULL,UNIQUE KEY setting(uid,skey)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        foreach(array(1=>'Admin',2=>'Sales',3=>'Finance',4=>'Administration',5=>'Photographer') as $uid=>$name)DB::insert('user',array('uid'=>$uid,'username'=>$name));
        foreach(array(2=>'sales',3=>'finance',4=>'administration',5=>'photographer') as $uid=>$role)FilepressRoles::assign($uid,$role);
        HrSchema::install();echo "READY\n";
    }elseif(($argv[1] ?? '')==='cleanup'){
        foreach(DB::fetch_all('SHOW TABLES LIKE %s',array(addcslashes($prefix,'%_\\') . '%')) as $row){
            $table=reset($row);
            if(strpos($table,$prefix)!==0)throw new RuntimeException('Unexpected test table');
            DB::query('DROP TABLE `' . str_replace('`','``',$table) . '`');
        }
    }
    exit;
}
if(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)!=='/index.php'){http_response_code(404);exit;}
$role=$_SERVER['HTTP_X_TEST_ROLE'] ?? 'guest';
$uids=array('admin'=>1,'sales'=>2,'finance'=>3,'administration'=>4,'photographer'=>5,'guest'=>0);
$_G['uid']=$uids[$role] ?? 0;$_G['adminid']=$role==='admin'?1:0;$_G['authkey']='hr-http-test-only';
$_G['config']['hr']['private_dir']=getenv('FILEPRESS_HR_HTTP_STORAGE');
$_config['default_mod']='index';$_config['default_op']='index';
FilepressRoles::enforce();
require $root . '/dzz/hr/index.php';
