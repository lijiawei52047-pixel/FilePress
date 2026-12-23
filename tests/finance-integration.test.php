<?php
// Uses isolated, randomly prefixed tables, never the site's user/finance tables.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = getenv('FILEPRESS_ROOT') ?: dirname(__DIR__);
$module = getenv('FILEPRESS_FINANCE_ROOT') ?: $root . '/dzz/finance';
define('IN_OAOOA',true);
define('DZZ_ROOT',rtrim($root,'/\\') . DIRECTORY_SEPARATOR);
$_config = array();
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
$config = $_config['db'];
$prefix = 'fp_fin_test_' . bin2hex(random_bytes(5)) . '_';
$config[1]['tablepre'] = $prefix;
DB::init('db_driver_mysqli',$config);
require $module . '/service.php';
$checks = 0;
function verify($condition,$label) {
    global $checks;
    ++$checks;
    if (!$condition) throw new RuntimeException('FAIL: ' . $label);
}
function blocked($callback,$label) {
    try { $callback(); } catch (Throwable $e) {
        if ($e instanceof InvalidArgumentException || get_class($e) === 'RuntimeException') { verify(true,$label); return; }
        throw $e;
    }
    verify(false,$label);
}
function input($kind,$amount='100.00',$title='Test 100%_') {
    return array('kind'=>$kind,'title'=>$title,'party'=>"O'Reilly 100%_",'category'=>'Test','amount'=>$amount,
        'entry_date'=>'2026-12-03','due_date'=>in_array($kind,array('receivable','payable'),true) ? '2026-12-31' : '',
        'note'=>'Integration fixture','request_key'=>bin2hex(random_bytes(20)));
}
function versionOf($service,$id) { return $service->detail($id)['record']['version']; }
function runTests() {
    verify(FinanceSchema::version() === 0,'uninstalled schema');
    FinanceSchema::install();
    FinanceSchema::install();
    verify(FinanceSchema::version() === 1,'idempotent schema installation');
    DB::query('CREATE TABLE ' . DB::table('user') . ' (uid int unsigned PRIMARY KEY,username varchar(100) NOT NULL,adminid tinyint unsigned NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    DB::query('CREATE TABLE ' . DB::table('user_setting') . ' (uid int unsigned NOT NULL,skey varchar(255) NOT NULL,svalue text NOT NULL,UNIQUE KEY user_key(uid,skey)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    foreach (array(1=>'Admin',2=>'Finance',3=>'Employee A',4=>'Employee B') as $uid=>$name) {
        DB::insert('user',array('uid'=>$uid,'username'=>$name));
    }
    $admin = new FinanceService(1,true);
    $a = new FinanceService(3,false);
    $b = new FinanceService(4,false);
    blocked(function () use ($a) { $a->save(input('income')); },'ordinary cannot create ledger');
    blocked(function () use ($a) { $a->roles(); },'ordinary cannot list role members');
    blocked(function () use ($a) { $a->role(4,true); },'ordinary cannot grant role');
    blocked(function () use ($a) { $a->summary(array()); },'ordinary cannot read financial summary');
    $admin->role(2,true);
    $staff = new FinanceService(2,false);
    verify($staff->permissions()['staff'],'staff assignment');
    $reimInput = input('reimbursement','123.45','Employee A expense');
    $reim = $a->save($reimInput);
    verify($a->save($reimInput) === $reim,'new record retry idempotent');
    blocked(function () use ($a,$reimInput) { $a->save(array_merge($reimInput,array('amount'=>'999.00'))); },'same key with changed money rejected');
    verify(count($a->listing(array())['rows']) === 1,'owner sees own');
    verify(count($b->listing(array())['rows']) === 0,'other sees none');
    blocked(function () use ($b,$reim) { $b->detail($reim); },'cross-owner IDOR blocked');
    blocked(function () use ($a,$reim) { $a->download($reim); },'missing attachment rejected');
    $ver = versionOf($a,$reim);
    $a->change($reim,'submit',$ver,'');
    blocked(function () use ($a,$reimInput,$reim,$ver) { $a->save(array_merge($reimInput,array('id'=>$reim,'version'=>$ver))); },'stale edit rejected');
    blocked(function () use ($a,$reim) { $a->change($reim,'approve',versionOf($a,$reim),''); },'self approval ordinary rejected');
    $staff->change($reim,'reject',versionOf($staff,$reim),'Missing receipt');
    verify($a->detail($reim)['logs'][0]['reason'] === 'Missing receipt','rejection reason visible');
    $a->change($reim,'submit',versionOf($a,$reim),'');
    $staff->change($reim,'approve',versionOf($staff,$reim),'');
    $paymentInput = array('id'=>$reim,'version'=>versionOf($staff,$reim),'amount'=>'123.45','entry_date'=>'2026-12-03','note'=>'Paid','request_key'=>bin2hex(random_bytes(20)));
    blocked(function () use ($a,$paymentInput) { $a->settle($paymentInput); },'employee cannot pay');
    $payment = $staff->settle($paymentInput);
    verify($staff->settle($paymentInput) === $payment,'payment retry idempotent');
    verify($a->detail($reim)['record']['status'] === 'paid','paid reimbursement state');
    verify($admin->summary(array())['totals']['expense'] === '123.45','reimbursement counted once');
    blocked(function () use ($staff,$paymentInput) { $paymentInput['request_key']=bin2hex(random_bytes(20)); $staff->settle($paymentInput); },'duplicate payout rejected');
    blocked(function () use ($staff,$reim) { $staff->change($reim,'void',versionOf($staff,$reim),'void'); },'paid source cannot void');
    $staff->change($payment,'void',versionOf($staff,$payment),'Reverse test payout');
    verify($a->detail($reim)['record']['status'] === 'approved','reversal restores approved');
    verify($admin->summary(array())['totals']['expense'] === '0.00','void ledger excluded');
    $source = $staff->save(input('receivable','100.00','Contract 100%_'));
    $settle = array('id'=>$source,'version'=>versionOf($staff,$source),'amount'=>'40.00','entry_date'=>'2026-12-03','note'=>'Part','request_key'=>bin2hex(random_bytes(20)));
    $part = $staff->settle($settle);
    verify($staff->detail($source)['record']['remaining'] === '60.00','partial settlement');
    blocked(function () use ($staff,$source) { $staff->change($source,'void',versionOf($staff,$source),'Has settlement'); },'settled source cannot void');
    $over = array_merge($settle,array('amount'=>'60.01','version'=>versionOf($staff,$source),'request_key'=>bin2hex(random_bytes(20))));
    blocked(function () use ($staff,$over) { $staff->settle($over); },'overpayment rejected');
    verify($staff->detail($source)['record']['remaining'] === '60.00','failed payment rolled back');
    verify($staff->summary(array())['totals']['income'] === '40.00','income excludes scheduled receivable');
    verify($staff->summary(array())['totals']['receivable'] === '60.00','open balance summary');
    $staff->change($part,'void',versionOf($staff,$part),'Reverse partial');
    verify($staff->detail($source)['record']['remaining'] === '100.00','reversal restores balance');
    $staff->change($source,'void',versionOf($staff,$source),'Cancel source');
    verify($staff->summary(array())['totals']['receivable'] === '0.00','void source excluded');
    $direct = $staff->save(input('income','0.01','Literal 100%_ test'));
    verify($staff->listing(array('q'=>'100%_'))['total'] >= 2,'literal percent underscore search');
    verify($staff->listing(array('q'=>"O'Reilly"))['total'] > 0,'quote in search');
    verify($staff->listing(array('q'=>"%' OR 1=1 --"))['total'] === 0,'SQL injection remains data');
    $old = $staff->detail($direct)['record'];
    $updated = input('income','0.02','Updated');
    $updated['id']=$direct;
    $updated['version']=$old['version'];
    $staff->save($updated);
    blocked(function () use ($staff,$updated) { $staff->save($updated); },'optimistic locking');
    verify($a->listing(array('kind'=>'income'))['total'] === 0,'ordinary listing forced to own reimbursements');
    verify($admin->listing(array('owner_uid'=>'3'))['total'] === 1,'staff owner filter');
    verify(count($admin->owners()) >= 2,'financial owner choices');
    blocked(function () use ($a) { $a->owners(); },'ordinary cannot enumerate financial owners');
    verify($a->listing(array(),true)['total'] === 1,'ordinary export forced scope');
    blocked(function () use ($a,$reim) { $a->upload($reim,array()); },'immutable attachment upload rejected');
    $atomicSource = $staff->save(input('payable','22.00','Atomic rollback test'));
    $atomicInput = array('id'=>$atomicSource,'version'=>versionOf($staff,$atomicSource),'amount'=>'22.00','entry_date'=>'2026-12-03','note'=>'Must roll back','request_key'=>bin2hex(random_bytes(20)));
    $trigger = DB::table('finance_audit') . '_fail';
    DB::query("CREATE TRIGGER " . $trigger . " BEFORE INSERT ON " . DB::table('finance_audit') . " FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Test audit failure'");
    try {
        $failed = false;
        try { $staff->settle($atomicInput); } catch (DbException $e) { $failed = true; }
        verify($failed,'forced audit failure raised');
    } finally {
        DB::query('DROP TRIGGER ' . $trigger);
    }
    verify($staff->detail($atomicSource)['record']['remaining'] === '22.00','audit failure rolls back source');
    verify(count($staff->detail($atomicSource)['payments']) === 0,'audit failure rolls back generated cash entry');
    $admin->role(2,false);
    verify(!(new FinanceService(2,false))->permissions()['staff'],'revocation effective next request');
    $audits = (int) DB::result_first('SELECT COUNT(*) FROM %t',array('finance_audit'));
    verify($audits >= 20,'mutations audited');
    verify(count($admin->detail($direct)['logs']) >= 2,'record audit history');
    FilepressRoles::assign(4,'finance');
    verify((new FinanceService(4,false))->permissions()['staff'],'central role grants finance without legacy grant');
    verify(count($admin->roles()) === 1,'central assignment appears in finance personnel');
    FilepressRoles::assign(4,'sales');
    verify(!(new FinanceService(4,false))->permissions()['staff'],'role switch removes finance access');
    DB::insert('finance_role',array('uid'=>4,'created_by'=>1,'created_at'=>time()),false,true);
    verify(!(new FinanceService(4,false))->permissions()['staff'],'stale finance grant cannot override new role');
}
$tables = array('finance_attachment','finance_audit','finance_record','finance_role','finance_meta','user','user_setting');
try {
    runTests();
    echo "PASS: $checks isolated MySQL integration checks\n";
} finally {
    foreach ($tables as $table) {
        // The random test prefix is fixed above, never derived from request input.
        DB::query('DROP TABLE IF EXISTS ' . DB::table($table));
    }
}
