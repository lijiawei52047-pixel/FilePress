<?php
// Run with: php tests/multiuser.test.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$cases = array('default', 'local-disabled', 'local-unlimited', 'local-capped', 'local-home', 'licensed', 'licensed-unlimited');
if (!isset($argv[1])) {
    foreach ($cases as $case) {
        $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . escapeshellarg($case);
        passthru($command, $status);
        if ($status !== 0) {
            exit($status);
        }
    }
    echo "All multiuser cases passed.\n";
    exit;
}
if (!in_array($argv[1], $cases, true)) {
    exit(1);
}

define('IN_OAOOA', true);
define('TIMESTAMP', time());
$_G = array(
    'config' => array(),
    'setting' => array('regverify' => 0, 'newusergroupid' => 9),
    'clientip' => '127.0.0.1',
    'language' => 'en-US',
    'defaultlang' => 'en-US',
    'lang' => array('template' => array('license_user_exceed' => 'User limit reached')),
);
require dirname(__DIR__) . '/core/function/function_core.php';
require dirname(__DIR__) . '/core/class/dzz/ucheck.php';

class DB
{
    public static $count = 1;
    public static function table($name) { return 'test_' . $name; }
    public static function result_first($sql) { return self::$count; }
}

class dzz_table
{
    public function __construct() {}
    public function insert($data, $returnId = false) { return 42; }
}

require dirname(__DIR__) . '/core/class/table/table_user.php';

function verify($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: " . $message . "\n");
        exit(1);
    }
}

$case = $argv[1];
if (strpos($case, 'local-') === 0 || strpos($case, 'licensed') === 0) {
    $_G['config']['multiuser'] = require dirname(__DIR__) . '/config/config_multiuser.php';
}
if ($case === 'local-disabled') {
    $_G['config']['multiuser']['enabled'] = false;
}
if ($case === 'local-capped') {
    $_G['config']['multiuser']['max_users'] = 2;
}
if ($case === 'local-home') {
    define('LICENSE_VERSION', 'Home');
    define('LICENSE_LIMIT', 1);
}
if (strpos($case, 'licensed') === 0) {
    define('PICHOME_LIENCE', 1);
    define('LICENSE_LIMIT', 2);
    if ($case === 'licensed-unlimited') {
        define('NOLIMITUSER', 1);
    }
}

$expectedEnabled = !in_array($case, array('default', 'local-disabled'), true);
$expectedLimit = !$expectedEnabled ? 1 : (in_array($case, array('local-capped', 'licensed'), true) ? 2 : 0);
verify(filepress_multiuser_enabled() === $expectedEnabled, "$case capability");
verify(filepress_user_limit() === $expectedLimit, "$case limit");
verify(checkUserLimit() === ($expectedLimit === 0 || $expectedLimit > 1), "$case account capacity");

if ($expectedLimit === 0) {
    DB::$count = 500;
} else {
    DB::$count = $expectedLimit;
}
$data = array();
$hook = new \core\dzz\ucheck();
$hook->run($data);
verify(isset($data['error']) === ($expectedLimit > 0), "$case hook capacity and reference");
verify(checkUserLimit() === ($expectedLimit === 0), "$case fresh user count");

$users = new table_user();
$created = $users->add_user(array('username' => 'Example', 'nickname' => 'example', 'password' => 'TestOnly!23'));
verify(isset($created['uid']) === ($expectedLimit === 0), "$case model capacity");
if ($expectedLimit > 1) {
    DB::$count = $expectedLimit - 1;
    $created = $users->add_user(array('username' => 'Example', 'nickname' => 'example', 'password' => 'TestOnly!23'));
    verify(isset($created['uid']) && $created['uid'] === 42, "$case model below cap");
}

if (strpos($case, 'licensed') !== 0) {
    verify(!defined('PICHOME_LIENCE'), "$case must not claim vendor license");
    verify(!defined('NOLIMITUSER'), "$case must not set vendor constants");
}

foreach (array('index', 'interface', 'importinterface', 'exportinterface', 'export', 'export_tmpl') as $route) {
    $source = file_get_contents(dirname(__DIR__) . '/admin/orguser/' . $route . '.php');
    verify(strpos($source, "!defined('IN_ADMIN') || !filepress_multiuser_enabled()") !== false, "$route guarded capability");
}
$source = file_get_contents(dirname(__DIR__) . '/admin/orguser/interface.php');
verify(strpos($source, "if (\$doperm < 2)") !== false, 'administrator check retained');
$source = file_get_contents(dirname(__DIR__) . '/user/login/logging/login.php');
verify(strpos($source, "!filepress_multiuser_enabled() && !C::t('user')->checkfounder") !== false, 'non-founder login capability');
verify(strpos($source, "if(\$result['status']== -2)") !== false, 'disabled user login check retained');

echo "PASS: $case\n";
