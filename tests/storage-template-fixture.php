<?php
// Compile the storage page without loading site configuration or a database.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('IN_OAOOA', true);
define('DZZ_ROOT', dirname(__DIR__) . '/');
define('CURSCRIPT', 'dzz');
define('CURMODULE', 'pichome');
define('VERHASH', 'storage-test');
define('FORMHASH', 'storage-test');
$_G = array(
    'language' => 'zh-CN',
    'language_list' => array('zh-CN' => array('elementflagCamel' => 'ElementPlusLocaleZhCn')),
    'config' => array(
        'qcosimage' => 'jpg,png',
        'qcosmedia' => 'mp4',
        'gdgetcolorextlimit' => 'jpg,png',
        'imageickallowextlimit' => 'jpg,png',
        'pichomeconvertext' => 'mp4',
        'onlyofficeviewextlimit' => 'docx',
        'videoquality' => array(1 => array('name' => 'HD', 'width' => 1280, 'height' => 720, 'bitrate' => 1500)),
        'defaultvideoquality' => 1
    )
);
$storagelist = array(array('bz' => 'QCOS', 'name' => 'COS'), array('bz' => 'ALIOSS', 'name' => 'OSS'));
function lang() { return array(); }
require DZZ_ROOT . 'core/class/class_template.php';
$compiler = new template();
$html = file_get_contents(DZZ_ROOT . 'dzz/pichome/template/admin/pc/page/adminstorage.htm');
// Shared chrome is outside this fixture; all storage components use the real parser.
$html = preg_replace('/<!--\{template common\/container\/pc\/[^}]+\}-->/', '', $html);
$include = new ReflectionMethod('template', 'parse_include');
$include->setAccessible(true);
$include->invokeArgs($compiler, array(&$html));
$compiler->parse_template($html);
ob_start();
eval('?>' . $html);
$rendered = ob_get_clean();
echo json_encode(array('compiled' => $html, 'html' => $rendered), JSON_UNESCAPED_UNICODE);
