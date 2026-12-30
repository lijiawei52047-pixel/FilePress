<?php
if (PHP_SAPI!=='cli') { http_response_code(404); exit; }
define('IN_OAOOA',true);
define('DZZ_ROOT',dirname(__DIR__) . '/');
define('CURSCRIPT','dzz');
define('CURMODULE','hr');
define('MOD_PATH','dzz/hr');
function lang() { return array(); }
require DZZ_ROOT . 'core/class/class_template.php';
$hr_bootstrap = '{"ready":true,"csrf":"test-only","permissions":{"admin":true,"finance":true},"today":"2026-12-29","home":"/","statuses":{"trial":"试用","active":"在职","leaving":"待离职","left":"离职"}}';
$html = file_get_contents(DZZ_ROOT . 'dzz/hr/template/index.htm');
$html = preg_replace('/<script\b[^>]*\bsrc="[^"]*"[^>]*>\s*<\/script>/i','',$html);
$html = preg_replace('/<!--\{template\s+[^}]+\}-->/','',$html);
$html = preg_replace('/<!--\{eval\s+[^}]+\}-->/','',$html);
$errors=array();
set_error_handler(function($severity,$message)use(&$errors){$errors[]=$message;return true;});
$compiler=new template();
$compiler->parse_template($html);
ob_start();eval('?>' . $html);$html=ob_get_clean();
restore_error_handler();
echo json_encode(array('html'=>$html,'errors'=>$errors),JSON_UNESCAPED_UNICODE);
