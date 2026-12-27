<?php
// Exercise the production template parser without site credentials or a database.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('IN_OAOOA', true);
define('DZZ_ROOT', dirname(__DIR__) . '/');
define('CURSCRIPT', 'dzz');
define('CURMODULE', 'pichome');
define('MOD_URL', 'index.php?mod=pichome');
$_G = array('language' => 'zh-CN', 'language_list' => array());
function lang() { return array(); }
require DZZ_ROOT . 'core/class/class_template.php';
$scripts = array();
$errors = array();
set_error_handler(function ($severity, $message) use (&$errors) {
    $errors[] = $message;
    return true;
});
foreach (array('file/js.htm', 'Jsindex.htm', 'file/temp.htm') as $file) {
    $html = file_get_contents(DZZ_ROOT . 'dzz/pichome/template/librarylist/pc/components/right/' . $file);
    // Dependencies are supplied by the JS harness; compile each real mixin once.
    $html = preg_replace('/<!--\{template\s+[^}]+\}-->/', '', $html);
    $compiler = new template();
    $compiler->parse_template($html);
    ob_start();
    eval('?>' . $html);
    $scripts[$file] = ob_get_clean();
}
restore_error_handler();
$scripts['_errors'] = $errors;
echo json_encode($scripts, JSON_UNESCAPED_UNICODE);
