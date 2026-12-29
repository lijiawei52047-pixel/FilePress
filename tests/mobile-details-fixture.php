<?php
// Compile the mobile details templates without site credentials or a database.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('IN_OAOOA', true);
define('DZZ_ROOT', dirname(__DIR__) . '/');
define('CURSCRIPT', 'dzz');
define('CURMODULE', 'details');
define('MOD_PATH', 'dzz/details');
define('MOD_URL', 'index.php?mod=details');
define('VERHASH', 'mobile-details-test');
$_G = array(
    'adminid'=>0, 'username'=>'Test user', 'timestamp'=>0,
    'language'=>'zh-CN',
    'language_list'=>array('zh-CN'=>array('elementflagCamel'=>'ElementPlusLocaleZhCn')),
    'setting'=>array('sitename'=>'FilePress')
);
$isadmin = 0;
$opentype = '';
function dgmdate($timestamp, $format) { return date($format, $timestamp); }
function lang($key = null) {
    static $language = null;
    if ($language === null) {
        include DZZ_ROOT . 'core/language/zh-CN/lang.php';
        $language = $lang;
        include DZZ_ROOT . 'dzz/pichome/language/zh-CN/lang.php';
        $language = array_merge($language, $lang);
    }
    return $key === null ? $language : (isset($language[$key]) ? $language[$key] : $key);
}
require DZZ_ROOT . 'core/class/class_template.php';
$files = array(
    'page'=>'page/details.htm',
    'message'=>'components/details/message.htm',
    'header'=>'components/details/header.htm',
    'main'=>'components/details/main.htm',
    'footer'=>'components/details/footer.htm'
);
$result = array();
$errors = array();
set_error_handler(function ($severity, $message) use (&$errors) {
    $errors[] = $message;
    return true;
});
foreach ($files as $key=>$file) {
    $html = file_get_contents(DZZ_ROOT . 'dzz/details/template/mobile/' . $file);
    $html = preg_replace('/<script\b[^>]*\bsrc="[^"]*"[^>]*>\s*<\/script>/i', '', $html);
    $html = preg_replace('/<!--\{template\s+([^}]+)\}-->/', '<!-- details-include:$1 -->', $html);
    $html = preg_replace('/<!--\{eval\s+[^}]+\}-->/', '', $html);
    $compiler = new template();
    $compiler->parse_template($html);
    ob_start();
    eval('?>' . $html);
    $result[$key] = ob_get_clean();
}
restore_error_handler();
$result['_errors'] = $errors;
echo json_encode($result, JSON_UNESCAPED_UNICODE);
