<?php
// This router is only enabled by the CLI test server, never by the site.
if (PHP_SAPI !== 'cli-server' || getenv('FILEPRESS_ROLE_HTTP_TEST') !== '1' ||
    !in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1','::1'), true)) {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__);
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (strpos($requestPath,'/static/') === 0 || strpos($requestPath,'/dzz/images/') === 0 ||
    strpos($requestPath,'/dzz/roles/template/') === 0) return false;
if (!in_array($requestPath, array('/index.php','/user.php','/admin.php','/misc.php','/'),true)) {
    http_response_code(404);
    exit;
}
define('IN_OAOOA',true);
define('CURSCRIPT', $requestPath === '/user.php' ? 'user' : ($requestPath === '/admin.php' ? 'admin' :
    ($requestPath === '/misc.php' ? 'misc' : 'dzz')));
$_G = array('uid'=>1,'adminid'=>0);
$_config = array('default_mod'=>'banner','default_op'=>'index');
$fixtureRole = isset($_SERVER['HTTP_X_TEST_ROLE']) ? $_SERVER['HTTP_X_TEST_ROLE'] :
    (isset($_COOKIE['fixture_role']) ? $_COOKIE['fixture_role'] : 'admin');
if ($fixtureRole === 'admin') $_G['adminid'] = 1;
class DB
{
    public static function result_first($sql,$args) {
        global $fixtureRole;
        if (strpos($sql,'COUNT(*)') !== false) return 5;
        return $fixtureRole;
    }
    public static function insert($table,$row) {}
    public static function fetch_all($sql,$args) {
        return array(
            array('uid'=>1,'username'=>'Administrator','nickname'=>'admin','adminid'=>1,'status'=>0),
            array('uid'=>2,'username'=>'Sales team','nickname'=>'sales','adminid'=>0,'status'=>0),
            array('uid'=>3,'username'=>'Finance team','nickname'=>'finance','adminid'=>0,'status'=>0),
            array('uid'=>4,'username'=>'Studio team','nickname'=>'studio','adminid'=>0,'status'=>0),
            array('uid'=>5,'username'=>'New account','nickname'=>'new','adminid'=>0,'status'=>0)
        );
    }
}
class Hook { public static function listen($event) {} }
class C { public static function t($table) { return new RoleFixtureUser(); } }
class RoleFixtureUser {
    public function fetch($uid) { return $uid > 0 && $uid <= 5 ? array('uid'=>$uid,'adminid'=>$uid === 1 ? 1 : 0) : array(); }
    public function checkfounder($user) { return $user['uid'] === 1; }
}
function formhash() { return 'fixture-only'; }
function writelog($name,$message) {}
require $root . '/core/function/function_roles.php';
FilepressRoles::enforce();
if (isset($_GET['mod']) && $_GET['mod'] === 'roles' && $fixtureRole === 'admin') {
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    if ($action === 'list' && !isset($_GET['real_api'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('success'=>true,'rows'=>array(
            array('uid'=>1,'username'=>'Administrator','nickname'=>'admin','role'=>'admin','status'=>0),
            array('uid'=>2,'username'=>'Sales team','nickname'=>'sales','role'=>'sales','status'=>0),
            array('uid'=>3,'username'=>'Finance team','nickname'=>'finance','role'=>'finance','status'=>0),
            array('uid'=>4,'username'=>'Studio team','nickname'=>'studio','role'=>'photographer','status'=>0),
            array('uid'=>5,'username'=>'New account','nickname'=>'new','role'=>'none','status'=>0)
        ),'total'=>5));
        exit;
    }
    if ($action === 'save' || isset($_GET['real_api'])) {
        require $root . '/dzz/roles/index.php';
        exit;
    }
    $roles_bootstrap = json_encode(array('formhash'=>'fixture-only','options'=>FilepressRoles::options()),JSON_UNESCAPED_UNICODE);
    $html = file_get_contents($root . '/dzz/roles/template/index.htm');
    $header = '<!doctype html><html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Role UI test</title>' .
        '<link rel="stylesheet" href="/static/element/Element-Plus/ElementPlus.css">' .
        '<script src="/static/vue/vue@3/vue.prod.js"></script><script src="/static/element/Element-Plus/ElementPlus.min.js"></script>' .
        '<script src="/static/element/Element-Plus/zhCn.js"></script><script src="/static/element/Element-Plus/index.iife.min.js"></script>' .
        '<script src="/static/axios/axios.min.js"></script><script src="/static/js/qs.min.js"></script>' .
        '<script>axios.interceptors.request.use(function(config){if(config.method==="post"){config.data=Qs.stringify(config.data);}return config;});</script>';
    $html = str_replace(array('<!--{template common/container/pc/header_start}-->','<!--{template common/container/pc/header_end}-->','$roles_bootstrap'),
        array($header,'</head><body>',$roles_bootstrap),$html);
    header('Content-Type: text/html; charset=utf-8');
    echo $html;
    exit;
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode(array('success'=>true,'role'=>FilepressRoles::current(),'home'=>FilepressRoles::home()));
