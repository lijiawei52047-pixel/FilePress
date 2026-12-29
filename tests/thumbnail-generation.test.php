<?php
// Run each scenario with: php tests/thumbnail-generation.test.php <scenario>
// All storage, database and image operations are simulated.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('IN_OAOOA', true);
define('TIMESTAMP', time());
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) return false;
    throw new ErrorException($message, 0, $severity, $file, $line);
});

function verify_thumbnail($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

$scenario = isset($argv[1]) ? $argv[1] : 'local';
$storageTypes = array('local'=>'dzz::', 'oss'=>'ALIOSS:2:', 'qcos'=>'QCOS:3:',
    'qcos-local'=>'QCOS:3:', 'disabled'=>'dzz::', 'cached'=>'dzz::',
    'unsupported'=>'dzz::', 'no-office'=>'dzz::');
verify_thumbnail(isset($storageTypes[$scenario]), 'Unknown thumbnail scenario');
$thumbnail = array('rid'=>'test-image', 'sstatus'=>$scenario === 'cached' ? 1 : 0,
    'spath'=>'thumbs/test-image.jpg', 'stimes'=>6);
$generated = 0;
$updates = 0;
$locks = array();
$_GET = array('rids'=>array('test-image'));
$_G = array('config'=>array('gdgetcolorextlimit'=>'jpg,png', 'imageickallowextlimit'=>'psd',
    'pichomeconvertext'=>'mp4', 'qcosoffice'=>'pdf', 'qcosimage'=>'jpg,png', 'qcosmedia'=>'mp4'));

function getglobal($key) { return false; }
class DB
{
    public static function fetch_all($sql, $args) {
        global $thumbnail;
        verify_thumbnail($args[0] === 'thumb_record', 'Only thumbnail records are queried');
        return array($thumbnail);
    }
}
class ThumbnailTestTable
{
    public function fetch_cachedata_by_cachename($key) {
        global $scenario;
        return array('dzz::'=>$key === 'PICHOMETHUMBSTATUS' && !in_array($scenario, array('disabled','qcos'), true) ? 1 : 0,
            'QCOS:3:'=>$key === 'PICHOMETHUMBSTATUS' && $scenario === 'qcos' ? 1 : 0);
    }
    public function fetch_by_identifier($identifier, $type) {
        global $scenario;
        return $scenario === 'no-office' ? array() : array('extra'=>serialize(array('exts'=>'pdf')));
    }
    public function update($rid, $values) {
        global $thumbnail, $updates;
        verify_thumbnail($rid === $thumbnail['rid'], 'Only the requested thumbnail is updated');
        $thumbnail = array_merge($thumbnail, $values);
        $updates++;
    }
}
class C
{
    public static function t($name) { return new ThumbnailTestTable(); }
}
class dzz_process
{
    public static function islocked($name, $ttl) {
        global $locks;
        $locks[$name] = true;
        return false;
    }
    public static function unlock($name) {
        global $locks;
        unset($locks[$name]);
    }
}
class IO
{
    public static function getFileUri($path) { return '/test/' . $path; }
    public static function getMeta($rid) {
        global $scenario, $storageTypes;
        return array('ext'=>$scenario === 'unsupported' ? 'txt' : 'jpg', 'bz'=>$storageTypes[$scenario]);
    }
    public static function getThumb($rid, $size, $original, $returnurl, $create) {
        global $generated, $thumbnail;
        verify_thumbnail($rid === $thumbnail['rid'] && $size === 'small' && $create === 1,
            'Missing list thumbnails are generated on demand');
        $generated++;
        $thumbnail['sstatus'] = 1;
        return self::getFileUri($thumbnail['spath']);
    }
}

ob_start();
register_shutdown_function(function () {
    global $scenario, $thumbnail, $generated, $updates, $locks;
    $response = json_decode(ob_get_clean(), true);
    verify_thumbnail(isset($response['success']) && $response['success'] === true, 'Valid JSON response');
    $expected = in_array($scenario, array('disabled','cached','unsupported'), true) ? 0 : 1;
    verify_thumbnail($generated === $expected, 'Expected generation count for ' . $scenario);
    verify_thumbnail($updates === $expected && $thumbnail['stimes'] === 6 + $expected,
        'Only actual generation attempts increment the retry count');
    verify_thumbnail(!$locks, 'Per-file processing locks are released');
    if ($scenario === 'cached') {
        verify_thumbnail($response['data']['test-image'] === array('/test/thumbs/test-image.jpg'),
            'Existing thumbnails are returned without regeneration');
    } else {
        verify_thumbnail($response['data']['test-image'] === false, 'Pending thumbnails remain queued for polling');
    }
    echo 'PASS: thumbnail generation ' . $scenario . "\n";
});
require dirname(__DIR__) . '/misc/createthumb.php';
