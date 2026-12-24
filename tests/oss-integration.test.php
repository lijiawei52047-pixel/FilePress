<?php
// Invoked by oss-integration.test.cjs with a local HTTP fixture and fake credentials.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('IN_OAOOA', true);
define('DZZ_ROOT', str_replace('\\', '/', dirname(__DIR__)) . '/');
define('TIMESTAMP', time());
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) return false;
    throw new ErrorException($message, 0, $severity, $file, $line);
});
$_G = array('uid' => 1, 'username' => 'tester', 'pichomelevel' => 1);
function getglobal($key) { global $_G; return isset($_G[$key]) ? $_G[$key] : null; }
// Credential persistence is stubbed; URL signing and HTTP use the unmodified official SDK.
function dzzencode($value, $key = '', $expiry = 0, $length = 0) { return base64_encode($value); }
function dzzdecode($value, $key = '') { return base64_decode($value); }
function getTypeByExt($ext) { return $ext === 'mp4' ? 'video' : 'document'; }
function formatsize($value) { return $value . ' bytes'; }
function getFileTypeName($type, $ext) { return $ext; }
function dgmdate($value) { return date('Y-m-d', $value); }
function addFileuploadStats($rid, $value) {}
class Hook { public static function listen($event, &$data, $extra = null) {} }
function verify($condition, $message) {
    if (!$condition) throw new RuntimeException('FAIL: ' . $message);
}
function denied($callback, $message) {
    try { $callback(); }
    catch (RuntimeException $e) { return; }
    catch (InvalidArgumentException $e) { return; }
    throw new RuntimeException('FAIL: accepted ' . $message);
}
class TestTable
{
    public $rows = array();
    public $cache = array();
    public $allowed = true;
    public $fail = false;
    public $defaultId = 2;
    public function fetch($id) { return isset($this->rows[$id]) ? $this->rows[$id] : array(); }
    public function fetch_by_rid($id) { return $this->fetch($id); }
    public function fetch_default_space() { return $this->fetch($this->defaultId); }
    public function checkuserperm_by_appid($appid) { return $this->allowed; }
    public function insert_cachedata_by_cachename($data, $ttl) { $this->cache[$data['cachekey']] = unserialize($data['cachevalue']); }
    public function fetch_cachedata_by_cachename($key, $ttl) { return isset($this->cache[$key]) ? $this->cache[$key] : array(); }
    public function insert($data, $returnId = false) {
        if ($this->fail) return false;
        if (isset($data['rid'])) $id = $data['rid'];
        else { $id = count($this->rows) + 1; $data['aid'] = $id; }
        $this->rows[$id] = $data;
        return $returnId ? $id : true;
    }
    public function insert_data($data) {
        $data['rid'] = md5('test-resource-' . count($this->rows));
        return $this->insert($data) ? $data['rid'] : false;
    }
    public function update($id, $data) { $this->rows[$id] = array_merge($this->rows[$id], $data); return true; }
    public function delete($id) { unset($this->rows[$id]); }
    public function addcopy_by_appid($appid) {}
    public function createfolerbypath($appid, $relative, $pfid) { return $pfid ? $this->fetch($pfid) : array(); }
    public function fetch_allfolder_by_fid($fid) { return $fid ? array($this->fetch($fid)) : array(); }
    public function fetch_all_bz() { return array('dzz', 'ALIOSS', 'QCOS'); }
}
class C
{
    private static $tables = array();
    public static function t($name) {
        if (!isset(self::$tables[$name])) self::$tables[$name] = new TestTable();
        return self::$tables[$name];
    }
}
class DB
{
    public static $lock = true;
    public static function result_first($sql, $params) {
        if (strpos($sql, 'GET_LOCK') !== false) return self::$lock;
        if (strpos($sql, 'RELEASE_LOCK') !== false) return true;
        if ($params[0] === 'pichome_resources_attr') {
            foreach (C::t($params[0])->rows as $row) {
                if ($row['path'] == $params[1] && $row['appid'] === $params[2]) return $row['rid'];
            }
            return false;
        }
        throw new RuntimeException('Unexpected test query: ' . $sql);
    }
}
require DZZ_ROOT . 'core/class/io/io_api.php';
require DZZ_ROOT . 'core/class/io/io_ALIOSS.php';
require DZZ_ROOT . 'core/class/dzz/dzz_io.php';
class_alias('dzz_io', 'IO');
require DZZ_ROOT . 'dzz/pichome/ossupload.php';

$storage = FilepressOss::settings(array('bucket' => 'test-bucket', 'region' => 'cn-hongkong',
    'access_id' => 'fake-test-id', 'access_key' => 'fake-test-secret'));
$storage['id'] = 2;
verify(FilepressOss::region($storage) === 'cn-hongkong', 'region');
$retained = FilepressOss::settings(array('bucket' => 'test-bucket', 'region' => 'cn-hongkong'), $storage);
verify($retained['access_key'] === $storage['access_key'], 'blank edit retains credentials');
verify(!isset(FilepressOss::publicSettings($storage)['access_id']), 'credentials excluded from response');
denied(function () use ($storage) { FilepressOss::settings(array('region' => 'bad', 'bucket' => 'test-bucket'), $storage); }, 'invalid region');
denied(function () use ($storage) { FilepressOss::settings(array('region' => 'cn-hongkong', 'bucket' => str_repeat('a', 31)), $storage); }, 'bucket too long for existing schema');
denied(function () use ($storage) { FilepressOss::settings(array('region' => 'cn-hongkong', 'bucket' => 'test-bucket', 'host' => 'http://example.com/path'), $storage); }, 'invalid custom domain');
$public = FilepressOss::url($storage, 'folder/a b.mp4', "video\r\nname.mp4");
verify(strpos($public, 'https://test-bucket.oss-cn-hongkong.aliyuncs.com/') === 0, 'public HTTPS URL');
parse_str(parse_url($public, PHP_URL_QUERY), $query);
verify(isset($query['x-oss-signature-version']) && $query['x-oss-signature-version'] === 'OSS4-HMAC-SHA256', 'official V4 URL');
verify(strpos($query['response-content-disposition'], 'videoname.mp4') !== false, 'download filename strips CRLF');
verify(strpos($query['response-content-disposition'], 'attachment;') === 0, 'download still forces attachment disposition');
verify(!isset($query['response-content-type']), 'download URLs do not override object Content-Type');
$storage['internalhostname'] = 'https://oss-cn-hongkong-internal.aliyuncs.com';
C::t('connect_storage')->rows[2] = $storage;
$io = new io_ALIOSS();
verify(strpos($io->getServerStream('ALIOSS:2:dzz/test.mp4'), '-internal.aliyuncs.com') !== false, 'server uses selected internal endpoint');
verify(strpos($io->getStream('ALIOSS:2:dzz/test.mp4'), '-internal') === false, 'browser never uses internal endpoint');
verify($io->parsePath('ALIOSS:2:test-bucket/dzz/test.mp4')['object'] === 'dzz/test.mp4', 'legacy path normalization');
verify($io->parsePath('ALIOSS:2:/dzz/test.mp4')['object'] === 'dzz/test.mp4', 'current path normalization');
verify(isset($io->movetmpdataToattachment('ALIOSS:2:arbitrary', array())['error']), 'legacy object registration rejected');

$storage['hostname'] = $argv[1];
$storage['internalhostname'] = '';
C::t('connect_storage')->rows[2] = $storage;
C::t('pichome_vapp')->rows['library'] = array('appid' => 'library', 'type' => 3, 'isdelete' => 0, 'allowext' => '*.mp4', 'notallowext' => '');
C::t('pichome_folder')->rows['folder'] = array('fid' => 'folder', 'appid' => 'library', 'level' => 1, 'isdelete' => 0);
FilepressOss::check($storage);
$input = array('appid' => 'library', 'pfid' => 'folder', 'name' => 'sample.mp4', 'size' => 16 * 1024 * 1024 + 3);
denied(function () use ($input) { FilepressOssUpload::start(array_merge($input, array('name' => 'bad.php'))); }, 'disallowed extension');
denied(function () use ($input) { FilepressOssUpload::start(array_merge($input, array('name' => str_repeat('a', 97) . '.mp4'))); }, 'filename too long for attachment schema');
denied(function () use ($input) { FilepressOssUpload::start(array_merge($input, array('name' => 'video.' . str_repeat('a', 16)))); }, 'extension too long for attachment schema');
denied(function () use ($input) { FilepressOssUpload::start(array_merge($input, array('relativePath' => '../other'))); }, 'folder traversal');
denied(function () use ($input) { FilepressOssUpload::start(array_merge($input, array('name' => "bad\\name.mp4"))); }, 'backslash filename');
C::t('pichome_vappmember')->allowed = false;
denied(function () use ($input) { FilepressOssUpload::start($input); }, 'another library membership');
C::t('pichome_vappmember')->allowed = true;
C::t('pichome_folder')->rows['folder']['level'] = 2;
denied(function () use ($input) { FilepressOssUpload::start($input); }, 'folder clearance');
C::t('pichome_folder')->rows['folder']['level'] = 1;
$session = FilepressOssUpload::start($input);
$token = array('token' => $session['token']);
verify(strlen(FilepressOssUpload::session($session['token'])['key']) <= 60, 'object key fits existing attachment schema');
C::t('pichome_vapp')->rows['library']['allowext'] = '';
$longExtension = FilepressOssUpload::start(array_merge($input, array('name' => 'video.' . str_repeat('a', 15), 'size' => 1)));
verify(strlen(FilepressOssUpload::session($longExtension['token'])['key']) <= 60, 'maximum extension still fits attachment key');
FilepressOssUpload::abort(array('token' => $longExtension['token']));
C::t('pichome_vapp')->rows['library']['allowext'] = '*.mp4';
$unicodeFile = FilepressOssUpload::validateFile(array('name' => str_repeat("\xE8\xA7\x86", 96) . '.mp4', 'size' => 1), array());
verify(mb_strlen($unicodeFile['name'], 'UTF-8') === 100, 'filename limit counts Unicode characters');
denied(function () use ($token) { FilepressOssUpload::sign($token + array('part' => 0)); }, 'invalid part');
$_G['uid'] = 99;
denied(function () use ($token) { FilepressOssUpload::sign($token + array('part' => 1)); }, 'another user session');
$_G['uid'] = 1;
denied(function () use ($token) { FilepressOssUpload::finish($token); }, 'missing parts');
function putPart($token, $number, $size) {
    $signed = FilepressOssUpload::sign($token + array('part' => $number));
    $curl = curl_init($signed['url']);
    curl_setopt_array($curl, array(CURLOPT_CUSTOMREQUEST => 'PUT', CURLOPT_POSTFIELDS => str_repeat('x', $size),
        CURLOPT_HTTPHEADER => array('Content-Type: application/octet-stream'), CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10));
    curl_exec($curl);
    verify(curl_getinfo($curl, CURLINFO_HTTP_CODE) === 200, 'presigned part PUT');
    curl_close($curl);
}
putPart($token, 1, $session['partSize']);
putPart($token, 2, $session['partSize']);
putPart($token, 3, 2);
denied(function () use ($token) { FilepressOssUpload::finish($token); }, 'wrong actual part size');
putPart($token, 3, 3);
DB::$lock = false;
denied(function () use ($token) { FilepressOssUpload::finish($token); }, 'concurrent completion lock');
DB::$lock = true;
C::t('pichome_resources_attr')->fail = true;
denied(function () use ($token) { FilepressOssUpload::finish($token); }, 'resource metadata failure');
verify(count(C::t('pichome_resources')->rows) === 0, 'failed registration removed incomplete resource');
$state = FilepressOssUpload::session($token['token']);
verify(!empty($state['completed']), 'completed object retained for registration retry');
unset($state['completed']);
FilepressOssUpload::save($token['token'], $state);
C::t('pichome_resources_attr')->fail = false;
$result = FilepressOssUpload::finish($token);
verify(count($result['icoarr']) === 1 && $result['icoarr'][0]['level'] === 1, 'registered file inherits folder clearance');
verify($result['icoarr'][0]['addnum'] === 1 && $result['icoarr'][0]['width'] === 900, 'upload result matches UI contract');
verify(FilepressOssUpload::finish($token) === $result, 'finish is idempotent after lost response');
verify(count(C::t('attachment')->rows) === 1 && count(C::t('pichome_resources')->rows) === 1, 'no duplicate attachment or resource');
$url = FilepressOss::downloadUrl('attach::' . $state['aid'], 'sample.mp4');
verify(strpos($url, 'response-content-disposition=') !== false, 'attachment downloads use OSS directly');
parse_str(parse_url($url, PHP_URL_QUERY), $downloadQuery);
verify(!isset($downloadQuery['response-content-type']), 'attachment download URLs do not override object Content-Type');
$listing = $io->listFiles('ALIOSS:2:dzz/');
verify(count($listing['file']) === 1, 'official SDK listing contract');
$resource = $result['icoarr'][0];
$state = FilepressOssUpload::session($token['token']);
unset($state['result']);
FilepressOssUpload::save($token['token'], $state);
verify(FilepressOssUpload::finish($token)['icoarr'][0]['addnum'] === 1, 'resource registration retry is visible in UI');
FilepressOssUpload::abort($token);
verify($io->checkfileexists($resource['path']), 'abort after completion preserves registered file');
verify($io->Delete($resource['path'])['success'], 'OSS file deletion');

$cancel = FilepressOssUpload::start(array_merge($input, array('size' => 1)));
FilepressOssUpload::abort(array('token' => $cancel['token']));
FilepressOssUpload::abort(array('token' => $cancel['token']));
denied(function () use ($cancel) { FilepressOssUpload::sign(array('token' => $cancel['token'], 'part' => 1)); }, 'cancelled upload');
$expired = FilepressOssUpload::session($cancel['token']);
$expired['expires'] = time() - 1;
FilepressOssUpload::save($cancel['token'], $expired);
denied(function () use ($cancel) { FilepressOssUpload::session($cancel['token']); }, 'expired upload');
echo "PASS: settings, access controls, multipart validation, registration retry, response loss, downloads, deletion and cancellation\n";
