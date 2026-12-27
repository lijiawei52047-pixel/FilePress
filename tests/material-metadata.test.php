<?php
// Real table methods and MySQL; all writes are connection-local temporary tables.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('IN_OAOOA', true);
define('DZZ_ROOT', str_replace('\\', '/', dirname(__DIR__)) . '/');
define('TIMESTAMP', time());
define('VERHASH', 'metadata-test');
define('CHARSET', 'UTF-8');
define('BS', '/');
$_config = array();
require DZZ_ROOT . 'config/config_default.php';
require DZZ_ROOT . 'config/config.php';
$_G = array('config' => $_config, 'adminid' => 0, 'uid' => 1, 'pichomelevel' => 1);
$testMemory = array();
$memoryEnabled = true;
function getglobal($key) {
    global $_G;
    $value = $_G;
    foreach (explode('/', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) return null;
        $value = $value[$part];
    }
    return $value;
}
function memory($operation, $id = null, $value = null, $ttl = null, $prefix = '') {
    global $testMemory, $memoryEnabled;
    if ($operation === 'check') return $memoryEnabled;
    if ($operation === 'set') {
        $testMemory[$prefix . ':' . $id] = $value;
        return true;
    }
    $key = $value . ':' . $id;
    if ($operation === 'get') return array_key_exists($key, $testMemory) ? $testMemory[$key] : false;
    if ($operation === 'rm') { unset($testMemory[$key]); return true; }
    throw new RuntimeException('Unexpected memory operation');
}
function dintval($value) { return (int) $value; }
function getOpentype($ext) { return 'image'; }
function Pencode($value, $expiry = 0) { return base64_encode(json_encode($value)); }
function formatsize($value) { return $value . ' bytes'; }
function dgmdate($value, $format = '') { return date('Y-m-d H:i', $value); }
class Hook { public static function listen($event, &$data, $extra = null) {} }
class perm {
    public static function setPerm($actions) { return 7; }
    public static function check($action, $permissions) { return true; }
}
require DZZ_ROOT . 'core/class/dzz/dzz_database.php';
require DZZ_ROOT . 'core/class/db/db_driver_mysqli.php';
class DB extends dzz_database {}
class DbException extends RuntimeException {
    public function __construct($message, $code = 0, $sql = '') { parent::__construct($message, (int) $code); }
}
$config = $_config['db'];
$config[1]['tablepre'] = 'fp_metadata_test_' . bin2hex(random_bytes(5)) . '_';
$config['map'] = array();
DB::init('db_driver_mysqli', $config);
require DZZ_ROOT . 'core/class/dzz/dzz_base.php';
require DZZ_ROOT . 'core/class/dzz/dzz_table.php';
require DZZ_ROOT . 'core/class/table/table_pichome_resources.php';
require DZZ_ROOT . 'core/class/table/table_pichome_resources_attr.php';
require DZZ_ROOT . 'core/class/table/table_pichome_comments.php';
class MetadataResources extends table_pichome_resources {
    public static $builds = 0;
    public function getfileimageurl($resourcesdata, $apppath, $apptype, $download, $return = 0) {
        ++self::$builds;
        return array('icondata' => '/fixture.jpg');
    }
    public function getOpensrc($ext, $bz) { return ''; }
}
class MetadataDependency {
    public function fetch_all_sharedownlod($appid) { return $this->fetch($appid); }
    public function fetch($id) { return array('type' => 3, 'path' => '/fixture', 'share' => 1, 'download' => 1); }
    public function getpermbypermdata($permissions, $appid, $action) { return 1; }
    public function fetch_colordata_by_rid($rid) { return array(); }
    public function get_foldername_by_rid($rid) { return array(); }
    public function fetch_tag_by_rid($rid) { return array(); }
}
class C {
    public static $tables = array();
    public static function t($name) {
        if (!isset(self::$tables[$name])) {
            $classes = array('pichome_resources' => 'MetadataResources',
                'pichome_resources_attr' => 'table_pichome_resources_attr',
                'pichome_comments' => 'table_pichome_comments');
            $class = isset($classes[$name]) ? $classes[$name] : 'MetadataDependency';
            self::$tables[$name] = new $class();
        }
        return self::$tables[$name];
    }
}
$checks = 0;
function verify($condition, $label) {
    global $checks;
    ++$checks;
    if (!$condition) throw new RuntimeException('FAIL: ' . $label);
}
DB::query('CREATE TEMPORARY TABLE ' . DB::table('pichome_resources') . ' (
    rid varchar(32) PRIMARY KEY, appid varchar(6), name varchar(255), ext varchar(10),
    size int DEFAULT 100, width int DEFAULT 100, height int DEFAULT 100,
    level int DEFAULT 0, isdelete int DEFAULT 0, grade int DEFAULT 0,
    mtime bigint DEFAULT 0, btime bigint DEFAULT 0, dateline bigint DEFAULT 0,
    lastdate int DEFAULT 0) ENGINE=InnoDB');
DB::query('CREATE TEMPORARY TABLE ' . DB::table('pichome_resources_attr') . ' (
    rid varchar(32) PRIMARY KEY, appid varchar(6), `desc` text, link varchar(255),
    tag text, path blob, searchval text) ENGINE=InnoDB');
DB::query('CREATE TEMPORARY TABLE ' . DB::table('pichome_comments') . ' (
    id varchar(32) PRIMARY KEY, rid varchar(32), annotation varchar(255)) ENGINE=InnoDB');
DB::query('CREATE TEMPORARY TABLE ' . DB::table('pichome_tag') . ' (
    tid int PRIMARY KEY, tagname varchar(255)) ENGINE=InnoDB');
foreach (array('image-a', 'image-b') as $rid) {
    DB::insert('pichome_resources', array('rid' => $rid, 'appid' => 'test', 'name' => $rid . '.jpg', 'ext' => 'jpg'));
    DB::insert('pichome_resources_attr', array('rid' => $rid, 'appid' => 'test', 'desc' => '',
        'link' => '', 'tag' => '', 'path' => $rid . '.jpg', 'searchval' => ''));
}
$variants = array(array(0, 0, 0), array(1, 1, 0), array(0, 1, 9));
function details($rid = 'image-a', $variant = array(1, 1, 0)) {
    return C::t('pichome_resources')->fetch_by_rid($rid, $variant[0], $variant[1], $variant[2]);
}
foreach ($variants as $variant) verify(details('image-a', $variant)['grade'] == 0, 'warm each detail variant');
$builds = MetadataResources::$builds;
details('image-a', $variants[2]);
verify(MetadataResources::$builds === $builds, 'unchanged details still use cache');
C::t('pichome_resources_attr')->update_by_rids('test', 'image-a', array('desc' => 'Saved description'));
foreach ($variants as $variant) verify(details('image-a', $variant)['desc'] === 'Saved description', 'description immediately replaces warm cache');
C::t('pichome_resources_attr')->update_by_rid('test', 'image-a', array('link' => 'https://example.test/?a=1&b=2'));
foreach ($variants as $variant) verify(details('image-a', $variant)['link'] === 'https://example.test/?a=1&b=2', 'single-resource link persists');
C::t('pichome_resources')->update_by_rids('test', array('image-a'), array('grade' => 5));
foreach ($variants as $variant) verify(details('image-a', $variant)['grade'] == 5, 'rating replaces warm cache');
details('image-b');
verify(details()['desc'] === 'Saved description' && details()['grade'] == 5, 'switch away and back');
verify(details('image-b')['desc'] === '' && details('image-b')['grade'] == 0, 'other material is unchanged');
C::$tables = array();
verify(details()['link'] === 'https://example.test/?a=1&b=2', 'fresh request with shared cache');
$testMemory = array();
C::$tables = array();
verify(details()['desc'] === 'Saved description' && details()['grade'] == 5, 'cold reload reads persisted database values');
foreach (array('image-a', 'image-b') as $rid) {
    C::t('pichome_comments')->insert(array('id' => 'comment-' . $rid, 'rid' => $rid, 'annotation' => 'Note for ' . $rid));
}
C::t('pichome_resources_attr')->update_searchval_by_rid('image-a');
$searchval = C::t('pichome_resources_attr')->fetch('image-a')['searchval'];
verify(strpos($searchval, 'Note for image-a') !== false, 'annotation indexed by resource ID');
verify(strpos($searchval, 'Note for image-b') === false, 'other material annotations excluded');
C::t('pichome_resources_attr')->update_by_rids('test', array('image-a', 'image-b'), array('desc' => 'Batch description', 'link' => 'https://example.test/batch'));
foreach (array('image-a', 'image-b') as $rid) verify(details($rid)['desc'] === 'Batch description', 'batch metadata persists');
C::t('pichome_resources_attr')->update_by_rids('test', 'image-a', array('desc' => '0'));
verify(details()['desc'] === '0', 'zero is a valid description');
C::t('pichome_resources_attr')->update_by_rids('test', 'image-a', array('desc' => '', 'link' => ''));
C::t('pichome_resources')->update_by_rids('test', 'image-a', array('grade' => 0));
foreach ($variants as $variant) {
    $data = details('image-a', $variant);
    verify($data['desc'] === '' && $data['link'] === '' && $data['grade'] == 0, 'intentional clearing persists');
}
$testMemory = array();
$memoryEnabled = false;
C::$tables = array();
C::t('pichome_resources_attr')->update_by_rid('test', 'image-a', array('desc' => 'Without cache'));
verify(details()['desc'] === 'Without cache', 'saving works with memory cache disabled');
C::t('pichome_resources')->update_by_rids('test', 'image-a', array('isdelete' => 1));
verify(details('image-a', array(0, 0, 0)) === array(), 'deleted material is not served from details');
echo "PASS: $checks metadata persistence checks (temporary MySQL tables)\n";
