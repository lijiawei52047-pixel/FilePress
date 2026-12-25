<?php
// All writes use randomly prefixed test tables, never live business data.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = getenv('FILEPRESS_ROOT') ?: dirname(__DIR__);
$module = getenv('FILEPRESS_CRM_ROOT') ?: $root . '/dzz/crm';
define('IN_OAOOA', true);
define('DZZ_ROOT', rtrim($root, '/\\') . DIRECTORY_SEPARATOR);
$_config = array();
require $root . '/config/config_default.php';
require $root . '/config/config.php';
$_G = array('config'=>$_config);
require $root . '/core/function/function_core.php';
require $root . '/core/class/dzz/dzz_database.php';
require $root . '/core/class/db/db_driver_mysqli.php';
class DB extends dzz_database {}
class DbException extends RuntimeException {
    public function __construct($message, $code=0, $sql='') { parent::__construct($message,(int) $code); }
}
$config = $_config['db'];
$config[1]['tablepre'] = 'fp_crm_test_' . bin2hex(random_bytes(5)) . '_';
DB::init('db_driver_mysqli', $config);
require $module . '/service.php';
$checks = 0;
function verify($condition, $label) {
    global $checks;
    ++$checks;
    if (!$condition) throw new RuntimeException('FAIL: ' . $label);
}
function blocked($callback, $label) {
    try { $callback(); } catch (Throwable $e) {
        if ($e instanceof InvalidArgumentException || get_class($e) === 'RuntimeException') { verify(true,$label); return; }
        throw $e;
    }
    verify(false,$label);
}
function keyInput($data) { return $data + array('request_key'=>bin2hex(random_bytes(20))); }
function currentOrder($service, $id) { return $service->detail('order',$id)['record']; }
function postOrder($service, $id) { return $service->post(keyInput(array('id'=>$id,'version'=>currentOrder($service,$id)['version']))); }
function qty($id) { return (int) DB::result_first('SELECT stock FROM %t WHERE id=%d', array('crm_product',$id)); }
function newOrder($service,$kind,$party,$lines,$source=0) {
    return $service->orderSave(keyInput(array('kind'=>$kind,'party_id'=>$party,'source_id'=>$source,
        'entry_date'=>'2026-12-07','note'=>'Integration test','lines'=>json_encode($lines))));
}
function paymentInput($service,$id,$amount,$direction='normal') {
    return keyInput(array('id'=>$id,'version'=>currentOrder($service,$id)['version'],'amount'=>$amount,
        'direction'=>$direction,'entry_date'=>'2026-12-07','note'=>'Payment'));
}
function runTests() {
    verify(CrmSchema::version() === 0, 'initially not installed');
    CrmSchema::install(); CrmSchema::install();
    verify(CrmSchema::version() === CrmSchema::VERSION, 'idempotent installation');
    DB::query('CREATE TABLE ' . DB::table('user') . ' (uid int unsigned PRIMARY KEY,username varchar(100) NOT NULL,adminid tinyint unsigned NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    DB::query('CREATE TABLE ' . DB::table('user_setting') . ' (uid int unsigned NOT NULL,skey varchar(255) NOT NULL,svalue text NOT NULL,UNIQUE KEY user_key(uid,skey)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    foreach (array(1=>'Admin',2=>'Sales',3=>'Other') as $uid=>$name) DB::insert('user',array('uid'=>$uid,'username'=>$name));
    $admin = new CrmService(1,true);
    $finance = new CrmService(1,true,true);
    $other = new CrmService(3,false);
    foreach (array('parties','products','orders','stock','payments') as $entity) {
        blocked(function () use ($other,$entity) { $other->listing($entity,array()); }, 'unauthorized list ' . $entity);
        blocked(function () use ($other,$entity) { $other->listing($entity,array(),true); }, 'unauthorized export ' . $entity);
    }
    blocked(function () use ($other) { $other->summary(); }, 'unauthorized summary');
    blocked(function () use ($other) { $other->detail('order',1); }, 'unauthorized detail');
    blocked(function () use ($other) { $other->role(keyInput(array('uid'=>3,'grant'=>1))); }, 'unauthorized role grant');
    $admin->role(keyInput(array('uid'=>2,'grant'=>1)));
    $staff = new CrmService(2,false);
    verify($staff->permissions()['staff'], 'staff permission assigned');
    blocked(function () use ($staff) { $staff->users(''); }, 'staff cannot enumerate users');
    blocked(function () use ($staff) { $staff->roles(); }, 'staff cannot enumerate roles');
    $partyInput = keyInput(array('kind'=>'customer','name'=>"Client 100%_ O'Reilly",'contact'=>'张三','stage'=>'lead','phone'=>'123'));
    $customer = $staff->partySave($partyInput);
    verify($staff->partySave($partyInput) === $customer, 'party retry idempotent');
    blocked(function () use ($staff,$partyInput) { $staff->partySave(array_merge($partyInput,array('name'=>'Changed'))); }, 'changed retry rejected');
    $supplier = $finance->partySave(keyInput(array('kind'=>'supplier','name'=>'Supplier')));
    $follow = keyInput(array('id'=>$customer,'content'=>'报价沟通','next_date'=>'2026-12-08'));
    $followId = $staff->followup($follow);
    verify($staff->followup($follow) === $followId, 'followup idempotent');
    verify(count($staff->detail('party',$customer)['followups']) === 1, 'followup preserved');
    verify($staff->detail('party',$customer)['record']['next_date'] === '2026-12-08', 'next followup date');
    $sales = $staff;
    $staff = $finance;
    $productInput = keyInput(array('sku'=>'SKU-100%_','name'=>'Widget','unit'=>'件','buy_price'=>'1.23','sell_price'=>'2.34','low_stock'=>2,'stock'=>999));
    $product = $staff->productSave($productInput);
    $second = $staff->productSave(keyInput(array('sku'=>'SKU-2','name'=>'Second','unit'=>'件','buy_price'=>'5','sell_price'=>'7')));
    verify(qty($product) === 0, 'stock cannot be written through product edit');
    verify($staff->productSave($productInput) === $product, 'product retry idempotent');
    blocked(function () use ($staff,$productInput) { $staff->productSave(array_merge($productInput,array('request_key'=>bin2hex(random_bytes(20))))); }, 'duplicate SKU');
    verify($staff->listing('products',array('q'=>'100%_'))['total'] === 1, 'literal product search');
    verify($staff->listing('parties',array('q'=>"O'Reilly"))['total'] === 1, 'quoted search');
    verify($staff->listing('products',array('q'=>"%' OR 1=1 --"))['total'] === 0, 'SQL injection remains literal');
    $buy = newOrder($staff,'purchase',$supplier,array(array('product_id'=>$product,'quantity'=>10,'price'=>'1.23')));
    verify(qty($product) === 0, 'draft has no stock impact');
    $postInput = keyInput(array('id'=>$buy,'version'=>currentOrder($staff,$buy)['version']));
    $staff->post($postInput); $staff->post($postInput);
    verify(qty($product) === 10, 'posting and retry affects stock once');
    verify($staff->listing('stock',array())['total'] === 1, 'one ledger entry per line');
    blocked(function () use ($staff,$buy) { postOrder($staff,$buy); }, 'double posting different key rejected');
    blocked(function () use ($staff,$buy) { $staff->cancel(keyInput(array('id'=>$buy,'version'=>currentOrder($staff,$buy)['version'],'reason'=>'No'))); }, 'posted order immutable');
    $edit = array_merge($productInput,array('id'=>$product,'version'=>$staff->detail('product',$product)['record']['version'],'unit'=>'箱','request_key'=>bin2hex(random_bytes(20))));
    blocked(function () use ($staff,$edit) { $staff->productSave($edit); }, 'historical stock prevents unit change');
    blocked(function () use ($staff,$supplier,$product) { newOrder($staff,'sale',$supplier,array(array('product_id'=>$product,'quantity'=>1,'price'=>'2'))); }, 'party kind enforced');
    blocked(function () use ($staff,$customer,$product) { newOrder($staff,'sale',$customer,array(array('product_id'=>$product,'quantity'=>1,'price'=>'2'),array('product_id'=>$product,'quantity'=>1,'price'=>'2'))); }, 'duplicate product prevented');
    blocked(function () use ($sales,$product) { newOrder($sales,'adjust_in',0,array(array('product_id'=>$product,'quantity'=>1,'price'=>'0'))); }, 'sales adjustment blocked');
    $adjust = newOrder($finance,'adjust_in',0,array(array('product_id'=>$product,'quantity'=>2,'price'=>'0')));
    blocked(function () use ($sales,$adjust) { postOrder($sales,$adjust); }, 'sales cannot post admin adjustment');
    postOrder($finance,$adjust);
    verify(qty($product) === 12, 'admin adjustment posts');
    $staff = $admin;
    $sale = newOrder($staff,'sale',$customer,array(array('product_id'=>$product,'quantity'=>5,'price'=>'2.34')));
    postOrder($staff,$sale);
    verify(qty($product) === 7 && currentOrder($staff,$sale)['total'] === '11.70', 'sale and exact amounts');
    $payInput = paymentInput($staff,$sale,'11.70');
    $paidId = $finance->payment($payInput);
    verify($finance->payment($payInput) === $paidId, 'payment idempotent');
    blocked(function () use ($staff,$sale) { $staff->payment(paymentInput($staff,$sale,'0.01')); }, 'overcollection blocked');
    $saleLine = $staff->detail('order',$sale)['lines'][0];
    $return = newOrder($staff,'sale_return',0,array(array('source_line_id'=>$saleLine['id'],'quantity'=>2,'price'=>'99999')), $sale);
    postOrder($staff,$return);
    verify(qty($product) === 9, 'sales return restores stock');
    verify(currentOrder($staff,$return)['total'] === '4.68', 'return uses original price');
    verify(currentOrder($staff,$sale)['remaining'] === '0.00' && currentOrder($staff,$sale)['refund_due'] === '4.68', 'return computes refund due');
    verify(currentOrder($staff,$return)['remaining'] === '0.00', 'return does not create independent debt');
    $summary = $staff->summary();
    verify($summary['sales'] === '7.02' && $summary['customer_refund'] === '4.68', 'summary subtracts returns once');
    $refund = $finance->payment(paymentInput($finance,$sale,'4.68','refund'));
    verify(currentOrder($staff,$sale)['refund_due'] === '0.00', 'refund settles overpayment');
    blocked(function () use ($staff,$sale) { $staff->payment(paymentInput($staff,$sale,'0.01','refund')); }, 'overrefund blocked');
    blocked(function () use ($sales,$refund) { $sales->voidPayment(keyInput(array('id'=>$refund,'reason'=>'No'))); }, 'sales cannot void payment');
    blocked(function () use ($staff,$saleLine,$sale) { newOrder($staff,'sale_return',0,array(array('source_line_id'=>$saleLine['id'],'quantity'=>4)),$sale); }, 'overreturn blocked');
    blocked(function () use ($staff,$saleLine,$buy) { newOrder($staff,'purchase_return',0,array(array('source_line_id'=>$saleLine['id'],'quantity'=>1)),$buy); }, 'foreign source line blocked');
    $finance->voidPayment(keyInput(array('id'=>$refund,'reason'=>'Reverse refund')));
    verify(currentOrder($staff,$sale)['refund_due'] === '4.68', 'void refund restores refund balance');
    $finance->voidPayment(keyInput(array('id'=>$paidId,'reason'=>'Reverse receipt')));
    verify(currentOrder($staff,$sale)['remaining'] === '7.02', 'void receipt restores correct net debt');
    $unpaid = newOrder($staff,'sale_return',0,array(array('source_line_id'=>$saleLine['id'],'quantity'=>1)),$sale);
    postOrder($staff,$unpaid);
    verify(currentOrder($staff,$sale)['remaining'] === '4.68' && currentOrder($staff,$sale)['refund_due'] === '0.00', 'unpaid return reduces receivable');
    $staff = $finance;
    $buyLine = $staff->detail('order',$buy)['lines'][0];
    $purchaseReturn = newOrder($staff,'purchase_return',0,array(array('source_line_id'=>$buyLine['id'],'quantity'=>2)),$buy);
    postOrder($staff,$purchaseReturn);
    verify(qty($product) === 8 && currentOrder($staff,$buy)['remaining'] === '9.84', 'purchase return reduces stock and payable');
    $purchasePay = $staff->payment(paymentInput($staff,$buy,'9.84'));
    $purchaseReturn2 = newOrder($staff,'purchase_return',0,array(array('source_line_id'=>$buyLine['id'],'quantity'=>1)),$buy);
    postOrder($staff,$purchaseReturn2);
    verify(currentOrder($staff,$buy)['refund_due'] === '1.23', 'purchase refund due');
    $staff->payment(paymentInput($staff,$buy,'1.23','refund'));
    verify(currentOrder($staff,$buy)['paid'] === '8.61', 'supplier refund settled');
    $staff = $admin;
    $oversale = newOrder($staff,'sale',$customer,array(array('product_id'=>$product,'quantity'=>20,'price'=>'1')));
    blocked(function () use ($staff,$oversale) { postOrder($staff,$oversale); }, 'negative stock blocked');
    verify(qty($product) === 7 && currentOrder($staff,$oversale)['status'] === 'draft', 'failed stock operation rolls back');
    $multi = newOrder($staff,'sale',$customer,array(array('product_id'=>$product,'quantity'=>1,'price'=>'2'),array('product_id'=>$second,'quantity'=>1,'price'=>'3')));
    blocked(function () use ($staff,$multi) { postOrder($staff,$multi); }, 'multi-line failure blocked');
    verify(qty($product) === 7 && qty($second) === 0, 'all stock lines rollback atomically');
    $cancelInput = keyInput(array('id'=>$multi,'version'=>currentOrder($staff,$multi)['version'],'reason'=>'Cancelled test'));
    $staff->cancel($cancelInput);
    verify(currentOrder($staff,$multi)['status'] === 'cancelled', 'draft cancellation');
    blocked(function () use ($staff,$multi) { postOrder($staff,$multi); }, 'cancelled order cannot post');
    $staff = $finance;
    $atomic = newOrder($staff,'purchase',$supplier,array(array('product_id'=>$product,'quantity'=>1,'price'=>'1')));
    $beforeLedger = $staff->listing('stock',array())['total'];
    $trigger = DB::table('crm_audit') . '_fail';
    DB::query("CREATE TRIGGER " . $trigger . " BEFORE INSERT ON " . DB::table('crm_audit') . " FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Test audit failure'");
    try {
        $failed = false;
        try { postOrder($staff,$atomic); } catch (DbException $e) { $failed = true; }
        verify($failed, 'forced audit failure');
    } finally { DB::query('DROP TRIGGER ' . $trigger); }
    verify(qty($product) === 7 && currentOrder($staff,$atomic)['status'] === 'draft', 'audit failure rolls back posting');
    verify($staff->listing('stock',array())['total'] === $beforeLedger, 'audit failure rolls back ledger');
    $oldVersion = currentOrder($staff,$atomic)['version'];
    postOrder($staff,$atomic);
    blocked(function () use ($staff,$atomic,$oldVersion) { $staff->post(keyInput(array('id'=>$atomic,'version'=>$oldVersion))); }, 'optimistic version enforced');
    $ledger = $staff->listing('stock',array('product_id'=>$product))['rows'];
    verify((int) $ledger[0]['balance'] === qty($product), 'latest ledger reconciles to stock');
    $sum = (int) DB::result_first('SELECT SUM(delta) FROM %t WHERE product_id=%d',array('crm_stock',$product));
    verify($sum === qty($product), 'ledger deltas reconcile');
    verify(count($staff->detail('order',$sale)['logs']) >= 6, 'audit history retained');
    verify($staff->listing('orders',array(),true)['total'] > 0, 'export access');
    $staffRows = $staff->listing('payments',array('status'=>'active'))['rows'];
    verify(count(array_filter($staffRows,function ($r) { return $r['cash_direction'] === '收入'; })) >= 1, 'supplier refund cash direction');
    $admin->role(keyInput(array('uid'=>2,'grant'=>0)));
    blocked(function () { (new CrmService(2,false))->summary(); }, 'role revoke effective next request');
    verify(count($admin->roles()) === 0, 'role removed without business deletion');
    FilepressRoles::assign(3,'sales');
    verify((new CrmService(3,false))->permissions()['staff'], 'central role grants CRM without legacy grant');
    verify(count($admin->roles()) === 1, 'central assignment appears in module personnel');
    FilepressRoles::assign(3,'finance');
    blocked(function () { (new CrmService(3,false))->summary(); }, 'role switch removes CRM access');
    DB::insert('crm_role',array('uid'=>3,'created_by'=>1,'created_at'=>time()),false,true);
    blocked(function () { (new CrmService(3,false))->summary(); }, 'stale legacy grant cannot override new role');
}
$tables = array('crm_payroll_event','crm_payroll','crm_salary','crm_commission_event','crm_stock','crm_payment','crm_order_line','crm_order','crm_followup','crm_party','crm_product','crm_audit','crm_request','crm_role','crm_meta','user','user_setting');
try {
    runTests();
    echo "PASS: $checks isolated CRM MySQL checks\n";
} finally {
    foreach ($tables as $table) DB::query('DROP TABLE IF EXISTS ' . DB::table($table));
}
