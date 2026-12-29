<?php
// Compile the real media templates without site credentials or a database.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('IN_OAOOA', true);
define('DZZ_ROOT', dirname(__DIR__) . '/');
define('CURSCRIPT', 'dzz');
define('CURMODULE', 'pichome');
define('MOD_URL', 'index.php?mod=pichome');
define('VERHASH', 'media-responsive-test');
define('FORMHASH', 'media-responsive-test');
$_G = array(
    'uid'=>13, 'adminid'=>0, 'pichomelevel'=>1, 'siteurl'=>'/',
    'language'=>'zh-CN', 'language_list'=>array('zh-CN'=>array('elementflagCamel'=>'ElementPlusLocaleZhCn')),
    'config'=>array('pichomeclosecollect'=>0),
    'setting'=>array('defaultspacesetting'=>array('bz'=>'dzz'), 'sitename'=>'FilePress',
        'imageSearchFlag'=>0, 'upgrade'=>0, 'version'=>'test')
);
$_GET = array('do'=>'filelist');
$total0 = 23;
$total1 = 1;
$page = 1;
$perpage = 20;
$appid = '';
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
function avatar_block($uid) { return 'T'; }
class Hook { public static function listen($name) { return ''; } }
require DZZ_ROOT . 'core/class/class_template.php';
$files = array(
    'library'=>'storehouse/pc/page/library.htm',
    'main'=>'storehouse/pc/components/library/main.htm',
    'gallery'=>'librarylist/pc/page/index.htm',
    'header'=>'librarylist/pc/components/index/header/index.htm',
    'header_right'=>'librarylist/pc/components/index/header/right.htm',
    'header_buttons'=>'librarylist/pc/components/index/header/rightBtn.htm',
    'image'=>'librarylist/pc/components/index/image.htm',
    'common'=>'librarylist/pc/components/index/common.htm'
);
$result = array();
$errors = array();
set_error_handler(function ($severity, $message) use (&$errors) {
    $errors[] = $message;
    return true;
});
foreach ($files as $key=>$file) {
    $html = file_get_contents(DZZ_ROOT . 'dzz/pichome/template/' . $file);
    $html = preg_replace('/<script\b[^>]*\bsrc="[^"]*"[^>]*>\s*<\/script>/i', '', $html);
    $html = preg_replace('/<!--\{template\s+([^}]+)\}-->/', '<!-- media-include:$1 -->', $html);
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
