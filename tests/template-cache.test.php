<?php
// Exercise template cache validation without site credentials or a database.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$projectRoot = dirname(__DIR__);
$sandbox = str_replace('\\', '/', sys_get_temp_dir()) . '/filepress-template-' . bin2hex(random_bytes(8));
$originalDirectory = getcwd();
$source = $sandbox . '/dzz/finance/template/index.htm';
$header = $sandbox . '/dzz/finance/template/header.htm';
$cache = $sandbox . '/data/template/dzz_finance_index_zh-CN.tpl.php';
$foreignSource = 'C:/filepress-previous-deployment-' . basename($sandbox) . '/dzz/finance/template/index.htm';
$checks = 0;

define('IN_OAOOA', true);
define('DZZ_ROOT', $sandbox . '/');
define('CURSCRIPT', 'dzz');
define('CURMODULE', 'finance');
$_G = array('language' => 'zh-CN', 'language_list' => array());
function getglobal($key) { global $_G; return isset($_G[$key]) ? $_G[$key] : null; }
function lang() { return array(); }
require $projectRoot . '/core/class/class_template.php';

function check_template_cache($condition, $message) {
    global $checks;
    if (!$condition) { throw new RuntimeException($message); }
    $checks++;
    echo "PASS: " . $message . "\n";
}

function seed_template_cache($file, $dependencies) {
    $metadata = serialize($dependencies);
    file_put_contents($file, "<?php if(!defined('IN_OAOOA')) exit; /*" . $metadata . "*/?>\nstale-finance-page");
    clearstatcache();
}

try {
    mkdir(dirname($source), 0777, true);
    mkdir(dirname($cache), 0777, true);
    chdir($sandbox);
    file_put_contents($source, '<div id="finance-app">fresh-finance-page</div>');
    file_put_contents($header, '<header>current-header</header>');
    $sourceTime = filemtime($source);
    $headerTime = filemtime($header);
    $compiler = new template();
    $validate = new ReflectionMethod('template', 'chakcacahefile');
    $validate->setAccessible(true);

    check_template_cache(!$validate->invoke($compiler, $cache), 'missing compiled template is invalid');
    seed_template_cache($cache, array($source => $sourceTime));
    check_template_cache($validate->invoke($compiler, $cache), 'unchanged existing dependencies keep the cache valid');
    seed_template_cache($cache, array($source => $sourceTime - 60));
    check_template_cache(!$validate->invoke($compiler, $cache), 'newer source invalidates the cache');
    seed_template_cache($cache, array($source => $sourceTime + 60));
    check_template_cache(!$validate->invoke($compiler, $cache), 'older source after rollback invalidates the cache');
    seed_template_cache($cache, array($foreignSource => $sourceTime));
    check_template_cache(!$validate->invoke($compiler, $cache), 'an unavailable Windows deployment path invalidates the cache');
    seed_template_cache($cache, array($source => $sourceTime, $header => $headerTime));
    check_template_cache($validate->invoke($compiler, $cache), 'unchanged included headers keep the cache valid');
    seed_template_cache($cache, array($source => $sourceTime, $header . '.missing' => $headerTime));
    check_template_cache(!$validate->invoke($compiler, $cache), 'a missing included header invalidates the cache');
    seed_template_cache($cache, array($source => $sourceTime, $header => $headerTime - 60));
    check_template_cache(!$validate->invoke($compiler, $cache), 'a changed included header invalidates the cache');
    seed_template_cache($cache, array());
    check_template_cache(!$validate->invoke($compiler, $cache), 'empty dependency metadata invalidates the cache');
    file_put_contents($cache, 'compiled template without dependency metadata');
    check_template_cache(!$validate->invoke($compiler, $cache), 'missing dependency metadata invalidates the cache');

    seed_template_cache($cache, array($foreignSource => $sourceTime));
    $compiledPath = $compiler->fetch_template('index', '', false);
    $compiled = file_get_contents($compiledPath);
    check_template_cache(strpos($compiled, 'fresh-finance-page') !== false, 'normal rendering recompiles a cache copied from another server');
    check_template_cache(strpos($compiled, 'stale-finance-page') === false, 'normal rendering discards the stale finance page');
    check_template_cache($validate->invoke(new template(), $compiledPath), 'the rebuilt cache is valid for the current deployment');
    echo "Passed " . $checks . " template cache checks.\n";
} finally {
    chdir($originalDirectory);
    foreach (array($cache, $source, $header) as $file) {
        if (is_file($file)) { unlink($file); }
    }
    foreach (array(dirname($source), dirname(dirname($source)), $sandbox . '/dzz', dirname($cache), $sandbox . '/data', $sandbox) as $directory) {
        if (is_dir($directory)) { rmdir($directory); }
    }
}
