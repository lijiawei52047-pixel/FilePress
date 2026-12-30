<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('IN_OAOOA',true);
require dirname(__DIR__) . '/core/function/function_roles.php';

class DB
{
    public static $roles = array();
    public static $grants = array('crm_role'=>array(10,12),'finance_role'=>array(11,12),'pichome_vappmember'=>array(13));
    public static function table($table) { return $table; }
    public static function result_first($sql, $args) {
        if (strpos($sql,'SHOW TABLES') === 0) return isset(self::$grants[stripslashes($args[0])]);
        if ($args[0] === 'user_setting') return isset(self::$roles[$args[1]]) ? self::$roles[$args[1]] : null;
        return isset(self::$grants[$args[0]]) && in_array($args[1],self::$grants[$args[0]],true);
    }
    public static function insert($table,$row) { self::$roles[$row['uid']] = $row['svalue']; }
}
$checks = 0;
function verify($condition,$message) {
    global $checks;
    ++$checks;
    if (!$condition) throw new RuntimeException('FAIL: ' . $message);
}
foreach (array('sales'=>'crm','finance'=>'finance','administration'=>'hr','photographer'=>'pichome','none'=>'') as $role=>$module) {
    foreach (array('crm','finance','hr','pichome','manage','roles') as $target) {
        verify(FilepressRoles::allows($role,'dzz',$target) === ($target === $module || ($role === 'finance' && $target === 'hr')), "$role module $target");
    }
    verify(FilepressRoles::allows($role,'user','my'),'personal account retained');
    foreach (array('createthumb','getthumb') as $operation) {
        verify(FilepressRoles::allows($role,'misc',$operation), "$role thumbnail operation $operation");
    }
    foreach (array('getinfo','convert','movespce','thumbconvertrecord','addfileafter') as $operation) {
        verify(!FilepressRoles::allows($role,'misc',$operation), "$role unrelated worker denied $operation");
    }
    verify(!FilepressRoles::allows($role,'admin','orguser'),'user administration denied');
    verify(!FilepressRoles::allows($role,'dzz','finance:service'),'nested route denied');
}
foreach (array('library','view','fileview','download','details') as $op) {
    verify(FilepressRoles::allows('photographer','dzz','pichome',$op),'media operation ' . $op);
}
foreach (array('admin','storagesetting','setting','install','uninstall') as $op) {
    verify(!FilepressRoles::allows('photographer','dzz','pichome',$op),'system operation denied ' . $op);
}
verify(FilepressRoles::allows('photographer','dzz','io','download'),'media download allowed');
verify(!FilepressRoles::allows('sales','dzz','io','download'),'sales media download denied');
verify(FilepressRoles::allows('photographer','dzz','shares','download'),'shared download allowed');
verify(!FilepressRoles::allows('photographer','dzz','qcos','admin'),'cloud configuration denied');
verify(FilepressRoles::allows('admin','admin','setting'),'admin unchanged');
verify(FilepressRoles::role(10) === 'sales','legacy sales inherited');
verify(FilepressRoles::role(11) === 'finance','legacy finance inherited');
verify(FilepressRoles::role(12) === 'none','ambiguous legacy grants require assignment');
verify(FilepressRoles::role(13) === 'photographer','legacy library member inherited');
verify(FilepressRoles::role(14) === 'none','new account has no module');
FilepressRoles::assign(10,'finance');
verify(FilepressRoles::role(10) === 'finance','new role overrides old grants immediately');
FilepressRoles::assign(10,'none');
verify(FilepressRoles::role(10) === 'none','removal overrides old grants');
verify(FilepressRoles::role(10,true) === 'admin','administrator retains access');
try {
    FilepressRoles::assign(10,'admin');
    verify(false,'admin assignment rejected');
} catch (InvalidArgumentException $e) { verify(true,'admin assignment rejected'); }
foreach (array('sales','finance','administration','photographer','none') as $role) {
    $_G = array('uid'=>20,'adminid'=>0);
    FilepressRoles::assign(20,$role);
    $nav = FilepressRoles::navigation(array(
        array('id'=>'account','url'=>'user.php?mod=my'),
        array('id'=>'crm','url'=>'index.php?mod=crm'),
        array('id'=>'finance','url'=>'index.php?mod=finance'),
        array('id'=>'finance-my','url'=>'index.php?mod=finance&scope=my'),
        array('id'=>'library','url'=>'index.php?mod=pichome&op=view'),
        array('id'=>'external','url'=>'https://example.com/index.php?mod=crm')
    ));
    $ids = array_column($nav,'id');
    verify(in_array('account',$ids,true),'account in navigation');
    verify(in_array('crm',$ids,true) === ($role === 'sales'),'sales navigation isolated');
    verify(in_array('finance',$ids,true) === ($role === 'finance'),'finance navigation isolated');
    verify(in_array('hr',$ids,true) === in_array($role,array('finance','administration'),true),'HR navigation isolated');
    verify(in_array('library',$ids,true) === ($role === 'photographer'),'media navigation isolated');
    verify(!in_array('external',$ids,true),'external navigation filtered');
    verify(FilepressRoles::home() !== 'index.php?mod=manage','non-admin home');
}
echo "PASS: $checks role and module checks\n";
