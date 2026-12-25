<?php
// CLI upgrade with a consistent SQL backup outside the public site directory.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
define('IN_OAOOA',true);
define('DZZ_ROOT',$root . DIRECTORY_SEPARATOR);
require $root . '/config/config_default.php';
require $root . '/config/config.php';
$_G = array('config'=>$_config);
require $root . '/core/function/function_core.php';
require $root . '/core/class/dzz/dzz_database.php';
require $root . '/core/class/db/db_driver_mysqli.php';
class DB extends dzz_database {}
class DbException extends RuntimeException {
    public function __construct($message,$code=0,$sql='') { parent::__construct($message,(int) $code); }
}
DB::init('db_driver_mysqli',$_config['db']);
require $root . '/dzz/crm/schema.php';
$version = CrmSchema::version();
if (!in_array('--apply',$argv,true)) {
    echo json_encode(array('schema_version'=>$version,'target'=>CrmSchema::VERSION,'pending_upgrade'=>$version !== CrmSchema::VERSION),JSON_UNESCAPED_UNICODE) . "\n";
    exit;
}
if ($version === CrmSchema::VERSION) { echo "CRM schema is already current.\n"; exit; }
if ($version > CrmSchema::VERSION) throw new RuntimeException('Refusing to downgrade a newer database.');
$tables = array();
foreach (array('crm_','finance_') as $module) {
    foreach (DB::fetch_all('SHOW TABLES LIKE %s',array(addcslashes(DB::table($module),'%_\\') . '%')) as $row) $tables[] = reset($row);
}
$backupDirectory = dirname($root) . '/' . basename($root) . '-private/backups';
if (!is_dir($backupDirectory) && !mkdir($backupDirectory,0700,true)) throw new RuntimeException('Cannot create private backup directory.');
$backup = $backupDirectory . '/crm-upgrade-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.sql';
$output = fopen($backup,'xb');
if (!$output) throw new RuntimeException('Cannot open backup file.');
function writeBackup($output,$text) {
    if (fwrite($output,$text) !== strlen($text)) throw new RuntimeException('Backup write failed; schema has not been upgraded.');
}
try {
    DB::query('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    DB::query('START TRANSACTION WITH CONSISTENT SNAPSHOT');
    writeBackup($output,"-- FilePress CRM/finance backup before CRM v" . CrmSchema::VERSION . " upgrade\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n");
    foreach ($tables as $table) {
        if (!preg_match('/^[a-zA-Z0-9_]+$/D',$table)) throw new RuntimeException('Unsupported table name.');
        $definition = DB::fetch_first('SHOW CREATE TABLE `' . $table . '`');
        writeBackup($output,"\nDROP TABLE IF EXISTS `" . $table . "`;\n" . $definition['Create Table'] . ";\n");
        $result = DB::query('SELECT * FROM `' . $table . '`',array(),false,true);
        while ($row = DB::fetch($result)) {
            $values = array();
            foreach ($row as $value) $values[] = $value === null ? 'NULL' : DB::format('%s',array($value));
            writeBackup($output,'INSERT INTO `' . $table . '` VALUES (' . implode(',',$values) . ");\n");
        }
    }
    writeBackup($output,"SET FOREIGN_KEY_CHECKS=1;\n");
    DB::query('COMMIT');
    if (!fflush($output)) throw new RuntimeException('Cannot flush backup.');
    fclose($output); $output = null;
    CrmSchema::install();
    echo json_encode(array('schema_version'=>CrmSchema::version(),'backup'=>$backup,
        'pending_customers'=>(int) DB::result_first("SELECT COUNT(*) FROM %t WHERE kind='customer' AND owner_confirmed=0",array('crm_party')),
        'pending_sales'=>(int) DB::result_first("SELECT COUNT(*) FROM %t WHERE kind='sale' AND status='posted' AND (owner_confirmed=0 OR commission_ready=0)",array('crm_order'))),JSON_UNESCAPED_UNICODE) . "\n";
} catch (Throwable $e) {
    DB::query('ROLLBACK');
    if (is_resource($output)) fclose($output);
    fwrite(STDERR,"Upgrade stopped: " . $e->getMessage() . "\nBackup: " . $backup . "\n");
    exit(1);
}
