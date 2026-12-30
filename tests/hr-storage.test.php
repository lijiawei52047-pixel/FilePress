<?php
if (PHP_SAPI!=='cli') exit;
define('IN_OAOOA',true);
define('DZZ_ROOT',dirname(__DIR__) . '/');
$_G=array('config'=>array('hr'=>array('oss_storage_id'=>7)));
class DB {
    public static function table($table){return $table;}
    public static function result_first($sql,$args){return true;}
    public static function fetch_first($sql,$args){return array('id'=>7,'bz'=>'ALIOSS','bucket'=>'test-private');}
}
class FilepressOss {
    public static $client;
    public static function client($storage){return self::$client;}
}
class FakeHrOss {
    public $acl='private';
    public $writes=array();
    public $deleted=array();
    public function uploadFile($bucket,$key,$file,$options){$this->writes[]=array($bucket,$key,$options);}
    public function getObjectAcl($bucket,$key){return $this->acl;}
    public function getObject($bucket,$key,$options){fwrite($options['fileDownload'],'test-private-content');}
    public function deleteObject($bucket,$key){$this->deleted[]=$key;}
}
require dirname(__DIR__) . '/dzz/hr/storage.php';
$client=FilepressOss::$client=new FakeHrOss();
$token=str_repeat('a',48);
if(HrStorage::put(__FILE__,$token)!==7)throw new RuntimeException('OSS storage selection');
if($client->writes[0][2]['headers']['x-oss-object-acl']!=='private')throw new RuntimeException('Private object ACL required');
if(strpos($client->writes[0][1],'_filepress_private/hr/')!==0)throw new RuntimeException('Separate HR object prefix');
$file=HrStorage::read(7,$token);
if(stream_get_contents($file['stream'])!=='test-private-content')throw new RuntimeException('Authenticated download proxy');
fclose($file['stream']);
$client->acl='public-read';
try{HrStorage::put(__FILE__,$token);throw new LogicException('Public ACL accepted');}
catch(RuntimeException $e){if(count($client->deleted)!==1)throw new RuntimeException('Failed private upload cleanup');}
try{HrStorage::read(7,'../../secret');throw new LogicException('Invalid token accepted');}
catch(RuntimeException $e){}
echo "PASS: private OSS upload, ACL verification, stream proxy, failure cleanup and token validation\n";
