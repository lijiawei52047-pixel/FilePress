<?php
// Run with: php tests/orguser-delete.test.php
// All persistence and cleanup are simulated; no application data is changed.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

function verify_org_delete($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

if (isset($argv[1]) && $argv[1] === '--request') {
    $scenario = $argv[2];
    define('IN_OAOOA', true);
    define('IN_ADMIN', true);
    define('DZZ_ROOT', dirname(__DIR__) . '/');
    define('DZZ_TABLE_EXTENDABLE', false);
    require DZZ_ROOT . 'core/class/class_core.php';
    class C extends core {}

    $fixture = array(
        'deleted' => false,
        'cleanups' => array(),
        'attachments' => array(),
        'hooks' => array(),
        'org' => array('orgid' => 42, 'forgid' => 0, 'fid' => 0, 'aid' => 0, 'type' => 0)
    );
    if ($scenario === 'group' || $scenario === 'group-with-icon') {
        $fixture['org']['type'] = 1;
    }
    if ($scenario === 'group-with-icon') {
        $fixture['org']['aid'] = 7;
    }
    if ($scenario === 'resources') {
        $fixture['org']['fid'] = 9;
    }
    $_G = array('uid' => 1, 'member' => array('adminid' => $scenario === 'no-admin' ? 0 : 1));
    $_GET = array('do' => 'deleteorg', 'orgid' => '42', 'forgid' => '0');

    function filepress_multiuser_enabled() { return true; }
    function lang($key) { return $key; }
    function libfile($name) {
        verify_org_delete($name === 'function/organization', 'Unexpected library: ' . $name);
        return DZZ_ROOT . 'core/function/function_organization.php';
    }

    class Hook
    {
        public static function listen($tag, $data = null, $extra = null) {
            global $fixture;
            $fixture['hooks'][] = array($tag, $data, $extra);
        }
    }

    class dzz_table
    {
        protected $_table;
        protected $_pk;
        protected $_pre_cache_key;
        protected $_cache_ttl;
        public function __construct() {}
        public function fetch($id) {
            global $fixture, $scenario;
            verify_org_delete($id === 42, 'Deletion uses the numeric organization ID');
            return $scenario === 'missing' ? array() : $fixture['org'];
        }
        public function delete($id) {
            global $fixture, $scenario;
            verify_org_delete($id === 42, 'Only the requested organization is deleted');
            if ($scenario === 'delete-failure') return false;
            $fixture['deleted'] = true;
            return 1;
        }
    }

    class DB
    {
        public static function result_first($sql, $args) {
            global $scenario;
            verify_org_delete($args[1] === 42 || $args[1] === 9, 'Unexpected content lookup');
            if ($args[0] === 'organization') return $scenario === 'children' ? 1 : 0;
            if ($args[0] === 'resources') return $scenario === 'resources' ? 1 : 0;
            throw new RuntimeException('Unexpected table: ' . $args[0]);
        }
    }

    class table_user
    {
        public function checkfounder($user) { return false; }
    }

    class table_organization_admin
    {
        public function ismoderator_by_uid_orgid($id, $uid) {
            global $scenario;
            verify_org_delete($id === 0 && $uid === 1, 'Existing moderator check is retained');
            return $scenario !== 'forbidden';
        }
        public function delete_by_orgid($id) {
            global $fixture;
            $fixture['cleanups'][] = array('organization_admin', $id);
            return 1;
        }
    }

    class table_organization_user
    {
        public function delete_by_orgid($id) {
            global $fixture;
            $fixture['cleanups'][] = array('organization_user', $id);
            return 1;
        }
    }

    class table_attachment
    {
        public function addcopy_by_aid($id, $delta) {
            global $fixture;
            $fixture['attachments'][] = array($id, $delta);
        }
    }

    register_shutdown_function(function () use (&$fixture, $scenario) {
        try {
            $success = in_array($scenario, array('department', 'group', 'group-with-icon'), true);
            verify_org_delete($fixture['deleted'] === $success, 'Persistence matches the response scenario');
            $cleanups = $success ? array(array('organization_user', 42), array('organization_admin', 42)) : array();
            verify_org_delete($fixture['cleanups'] === $cleanups, 'Membership and administrator cleanup');
            $attachments = $scenario === 'group-with-icon' ? array(array(7, -1)) : array();
            verify_org_delete($fixture['attachments'] === $attachments, 'Group icon reference cleanup');
            $hooks = array(array('adminlogin', null, null));
            if ($scenario === 'department') {
                $hooks[] = array('syntoline_department', 42, 'del');
            }
            verify_org_delete($fixture['hooks'] === $hooks, 'Only successful department deletion is synchronized');
        } catch (Throwable $e) {
            fwrite(STDERR, $e->getMessage() . "\n");
            exit(1);
        }
    });

    require DZZ_ROOT . 'admin/orguser/interface.php';
    throw new RuntimeException('Deletion endpoint did not return a response');
}

$cases = array(
    'department' => array('error' => false, 'msg' => 'success'),
    'group' => array('error' => false, 'msg' => 'success'),
    'group-with-icon' => array('error' => false, 'msg' => 'success'),
    'missing' => array('error' => 'remove_error_object_inexistence'),
    'children' => array('error' => 'remove_error_check_the_content'),
    'resources' => array('error' => 'remove_error_check_the_content'),
    'delete-failure' => array('error' => 'delete_error'),
    'forbidden' => array('error' => true, 'msg' => 'privilege'),
    'no-admin' => array('error' => true, 'msg' => 'privilege')
);
foreach ($cases as $scenario => $expected) {
    $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' --request ' . escapeshellarg($scenario);
    $pipes = array();
    $process = proc_open($command, array(0 => array('pipe', 'r'), 1 => array('pipe', 'w'), 2 => array('pipe', 'w')),
        $pipes, null, null, array('bypass_shell' => true));
    verify_org_delete(is_resource($process), 'Start scenario: ' . $scenario);
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    $errors = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $status = proc_close($process);
    verify_org_delete($status === 0, $scenario . ' failed: ' . $errors . $output);
    verify_org_delete($errors === '', $scenario . ' emitted PHP diagnostics: ' . $errors);
    $response = json_decode($output, true);
    verify_org_delete(json_last_error() === JSON_ERROR_NONE, $scenario . ' returned invalid JSON: ' . $output);
    verify_org_delete($response === $expected, $scenario . ' returned an unexpected response: ' . $output);
    echo 'PASS: ' . $scenario . "\n";
}
echo "PASS: 9 deletion scenarios, valid JSON and cleanup checks; no real data changed.\n";
