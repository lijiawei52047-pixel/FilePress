<?php
// Only randomly prefixed temporary tables are used by this CLI suite.
if (PHP_SAPI !== 'cli') exit;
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
$config = $_config['db'];
$config[1]['tablepre'] = 'fp_earn_test_' . bin2hex(random_bytes(5)) . '_';
DB::init('db_driver_mysqli',$config);
require $root . '/dzz/crm/earnings.php';
require $root . '/dzz/crm/dashboard.php';
require $root . '/dzz/finance/service.php';
$checks = 0;
function check($condition,$label) {
    global $checks;
    ++$checks;
    if (!$condition) throw new RuntimeException('FAIL: ' . $label);
}
function deny($task,$label) {
    try { $task(); } catch (Throwable $e) {
        if ($e instanceof InvalidArgumentException || get_class($e) === 'RuntimeException') { check(true,$label); return; }
        throw $e;
    }
    check(false,$label);
}
function requestData($data) { return $data + array('request_key'=>bin2hex(random_bytes(20))); }
function orderRecord($service,$id) { return $service->detail('order',$id)['record']; }
function orderPost($service,$id) { return $service->post(requestData(array('id'=>$id,'version'=>orderRecord($service,$id)['version']))); }
function orderCreate($service,$kind,$party,$lines,$extra=array()) {
    return $service->orderSave(requestData($extra + array('kind'=>$kind,'party_id'=>$party,'entry_date'=>date('Y-m-d'),'lines'=>json_encode($lines))));
}
function collect($service,$id,$amount,$direction='normal') {
    return $service->payment(requestData(array('id'=>$id,'version'=>orderRecord($service,$id)['version'],'amount'=>$amount,'direction'=>$direction,'entry_date'=>date('Y-m-d'))));
}
function payroll($earnings,$id) {
    foreach ($earnings->payrolls(array('month'=>date('Y-m'))) as $row) if ((int) $row['id'] === (int) $id) return $row;
    throw new RuntimeException('Missing payroll');
}
function tests() {
    CrmSchema::install(); FinanceSchema::install();
    DB::query('CREATE TABLE ' . DB::table('user') . ' (uid int unsigned PRIMARY KEY,username varchar(100) NOT NULL,adminid tinyint NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    DB::query('CREATE TABLE ' . DB::table('user_setting') . ' (uid int unsigned NOT NULL,skey varchar(255) NOT NULL,svalue text NOT NULL,UNIQUE KEY setting(uid,skey)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    foreach (array(1=>'Admin',2=>'Sales A',3=>'Sales B',4=>'Finance',5=>'Photographer') as $uid=>$username) DB::insert('user',array('uid'=>$uid,'username'=>$username));
    foreach (array(2=>'sales',3=>'sales',4=>'finance',5=>'photographer') as $uid=>$role) FilepressRoles::assign($uid,$role);
    $admin = new CrmService(1,true);
    $a = new CrmService(2,false); $b = new CrmService(3,false); $finance = new CrmService(4,false,true);
    $ea = new CrmEarnings(2,false); $ef = new CrmEarnings(4,false,true); $em = new CrmEarnings(1,true,true);
    deny(function () { new CrmEarnings(5,false); },'photographer excluded');
    deny(function () { (new CrmService(4,false))->summary(); },'finance CRM access requires finance route');
    $ca = $a->partySave(requestData(array('kind'=>'customer','name'=>'Customer A','owner_uid'=>3)));
    $cb = $b->partySave(requestData(array('kind'=>'customer','name'=>'Customer B')));
    check((int) $a->detail('party',$ca)['record']['owner_uid'] === 2,'sales cannot spoof ownership');
    deny(function () use ($a,$cb) { $a->detail('party',$cb); },'other customer ID blocked');
    deny(function () use ($a) { $a->partySave(requestData(array('kind'=>'supplier','name'=>'Secret'))); },'sales cannot create supplier');
    $supplier = $finance->partySave(requestData(array('kind'=>'supplier','name'=>'Supplier secret')));
    deny(function () use ($a,$supplier) { $a->detail('party',$supplier); },'supplier detail hidden');
    check($a->listing('parties',array('kind'=>'supplier'))['total'] === 0,'supplier list hidden');
    check($a->listing('parties',array('q'=>'Customer B'),true)['total'] === 0,'other customer search and export hidden');
    deny(function () use ($finance) { $finance->partySave(requestData(array('kind'=>'customer','name'=>'Forbidden'))); },'finance cannot create customer');
    $productInput = array('sku'=>'P1','name'=>'Product','unit'=>'件','buy_price'=>'60','sell_price'=>'100','commission_mode'=>'default','commission_percent'=>'0');
    $p = $finance->productSave(requestData($productInput));
    deny(function () use ($a,$productInput) { $a->productSave(requestData($productInput)); },'sales cannot edit product');
    deny(function () use ($finance,$productInput) { $finance->productSave(requestData(array_merge($productInput,array('sku'=>'X','commission_mode'=>'profit','commission_percent'=>'10')))); },'finance cannot set commission rule');
    check(!isset($a->detail('product',$p)['record']['buy_cents']),'product cost redacted');
    check(!isset($a->listing('products',array(),true)['rows'][0]['buy_price']),'export cost redacted');
    deny(function () use ($a,$supplier,$p) { orderCreate($a,'purchase',$supplier,array(array('product_id'=>$p,'quantity'=>1,'price'=>'60'))); },'sales cannot purchase');
    $buy = orderCreate($finance,'purchase',$supplier,array(array('product_id'=>$p,'quantity'=>100,'price'=>'60')));
    orderPost($finance,$buy);
    $em->rule(array('commission_mode'=>'revenue','commission_percent'=>'10'));
    deny(function () use ($ef) { $ef->rule(array('commission_mode'=>'profit','commission_percent'=>'50')); },'finance cannot change global rule');
    $sale = orderCreate($a,'sale',$ca,array(array('product_id'=>$p,'quantity'=>10,'price'=>'100')));
    orderPost($a,$sale);
    deny(function () use ($b,$sale) { $b->detail('order',$sale); },'cross salesperson order blocked');
    deny(function () use ($b,$sale) { orderPost($b,$sale); },'cross salesperson mutation blocked');
    check($b->listing('orders',array(),true)['total'] === 0,'orders export scoped');
    check($b->listing('stock',array())['total'] === 0,'stock ledger scoped');
    check(!isset($a->listing('stock',array())['rows'][0]['balance']),'stock balance redacted');
    check(!isset($a->detail('order',$sale)['lines'][0]['cost']),'order frozen cost redacted');
    check(!isset($a->summary()['purchases']),'purchase statistics hidden');
    check($b->summary()['sales'] === '0.00','sales totals isolated');
    deny(function () use ($finance,$sale) { $finance->cancel(requestData(array('id'=>$sale,'version'=>1,'reason'=>'No'))); },'finance cannot cancel sales');
    deny(function () use ($finance,$ca,$p) { orderCreate($finance,'sale',$ca,array(array('product_id'=>$p,'quantity'=>1,'price'=>'100'))); },'finance cannot enter sales');
    deny(function () use ($finance,$ca) { $finance->followup(requestData(array('id'=>$ca,'content'=>'No'))); },'finance cannot follow up customer');
    $em->rule(array('commission_mode'=>'profit','commission_percent'=>'50'));
    $product = $finance->detail('product',$p)['record'];
    $finance->productSave(requestData(array_merge($productInput,array('id'=>$p,'version'=>$product['version'],'buy_price'=>'90'))));
    $report = $ea->report(array('month'=>date('Y-m'),'owner_uid'=>3));
    check($report['rows'][0]['expected'] === '100.00','frozen revenue rule and cost retained');
    check(!isset($report['team'][0]['profit']),'sales profit hidden');
    deny(function () use ($a,$sale) { collect($a,$sale,'500'); },'sales cannot register financial transactions');
    $pending = DB::insert('crm_payment',array('order_id'=>$sale,'direction'=>'normal','amount_cents'=>50000,'entry_date'=>date('Y-m-d'),
        'note'=>'Legacy pending collection','actor_uid'=>2,'created_at'=>time()),true);
    check(orderRecord($a,$sale)['paid'] === '0.00','sales receipt pending finance confirmation');
    check(count($ea->report(array('month'=>date('Y-m')))['rows']) === 1,'sales own report only');
    deny(function () use ($b) { $b->listing('payments',array(),true); },'sales financial export denied');
    deny(function () use ($a,$pending) { $a->confirmPayment(requestData(array('id'=>$pending))); },'sales cannot confirm own collection');
    deny(function () use ($finance,$sale) { collect($finance,$sale,'1001'); },'finance cannot overcollect');
    $confirmation = requestData(array('id'=>$pending));
    $finance->confirmPayment($confirmation); $finance->confirmPayment($confirmation);
    check(orderRecord($a,$sale)['paid'] === '500.00','confirm retry updates balance once');
    check($ea->report(array('month'=>date('Y-m')))['rows'][0]['eligible'] === '50.00','partial receipt releases proportional commission');
    $stages = $ea->commissions(array('owner_uid'=>3));
    check($stages['totals']['expected'] === '50.00' && $stages['totals']['available'] === '50.00','commission separates unearned and available amounts');
    check(count($stages['rows']) === 1 && !isset($stages['rows'][0]['rules'][0]['cost']),'commission scopes owner and omits costs');
    $dashboard = (new CrmDashboard(2,false))->sales(array('owner_uid'=>3));
    check($dashboard['metrics']['sales'] === '1000.00' && $dashboard['metrics']['receipts'] === '500.00','sales workbench ignores forged owner');
    check(count($dashboard['trend']) === 6 && $dashboard['counts']['customers'] === 1,'sales trend and scoped customer counts');
    check(!isset($dashboard['metrics']['purchases']),'sales workbench excludes procurement');
    $oldDate = date('Y-m-d',strtotime(date('Y-m-01') . ' -1 day'));
    DB::update('crm_order',array('entry_date'=>$oldDate),array('id'=>$sale));
    DB::update('crm_payment',array('confirmed_at'=>strtotime($oldDate)),array('id'=>$pending));
    $receiptFilter = array('receipts'=>'1','start'=>date('Y-m-01'),'end'=>date('Y-m-d'));
    $receiptRows = $a->listing('orders',$receiptFilter);
    check($receiptRows['total'] === 1 && $receiptRows['rows'][0]['period_receipts'] === '500.00','receipt drilldown includes prior-month orders collected this period');
    check($b->listing('orders',$receiptFilter)['total'] === 0,'receipt drilldown preserves sales ownership');
    check($ea->report($receiptFilter)['team'][0]['receipts'] === '500.00','team receipts follow business payment date consistently');
    DB::update('crm_order',array('entry_date'=>date('Y-m-d')),array('id'=>$sale));
    DB::update('crm_payment',array('confirmed_at'=>time()),array('id'=>$pending));
    check((new CrmDashboard(3,false))->sales(array())['metrics']['sales'] === '0.00','other sales workbench isolated');
    deny(function () { (new FinanceService(2,false))->dashboard(array()); },'sales cannot read finance workbench');
    deny(function () { (new FinanceService(2,false))->workbenchList('cashflow',array(),true); },'sales cannot export finance workbench');
    deny(function () use ($admin,$supplier) { $admin->detail('party',$supplier); },'admin sales workspace excludes supplier');
    deny(function () use ($admin,$buy) { $admin->detail('order',$buy); },'admin sales workspace excludes procurement');
    deny(function () { (new CrmEarnings(1,true))->salary(array('owner_uid'=>2,'base'=>'100')); },'salary requires finance workspace');
    check((int) DB::result_first('SELECT COUNT(*) FROM %t',array('crm_commission_event')) === 1,'single eligibility event');
    $delegated = orderCreate($admin,'sale',$cb,array(array('product_id'=>$p,'quantity'=>1,'price'=>'100')),array('owner_uid'=>3));
    orderPost($admin,$delegated);
    check((int) orderRecord($b,$delegated)['creator_uid'] === 1 && (int) orderRecord($b,$delegated)['owner_uid'] === 3,'creator differs from owner');
    $customer = $admin->detail('party',$ca)['record'];
    $admin->partySave(requestData(array_merge($customer,array('owner_uid'=>3))));
    deny(function () use ($a,$ca) { $a->detail('party',$ca); },'transferred customer removed from old owner');
    check((int) orderRecord($a,$sale)['owner_uid'] === 2,'customer transfer preserves original sales owner');
    deny(function () use ($b,$sale) { $b->detail('order',$sale); },'new customer owner cannot access original sale');
    $ef->salary(array('owner_uid'=>2,'base'=>'1000'));
    $draft = $ef->payrollSave(array('owner_uid'=>2,'month'=>date('Y-m'),'bonus'=>'20','deduction'=>'5'));
    $row = payroll($ef,$draft);
    check($row['total'] === '1065.00' && $row['commission'] === '50.00','salary formula exact');
    deny(function () use ($ea) { $ea->payrollSave(array('owner_uid'=>2,'month'=>date('Y-m'))); },'sales cannot set salary');
    deny(function () use ($ef,$draft,$row) { $ef->payrollChange(array('id'=>$draft,'version'=>$row['version'],'operation'=>'approve')); },'finance cannot approve salary');
    deny(function () use ($ef,$draft,$row) { $ef->payrollChange(array('id'=>$draft,'version'=>$row['version'],'operation'=>'pay')); },'unapproved salary cannot be paid');
    $line = $a->detail('order',$sale)['lines'][0];
    $return = orderCreate($a,'sale_return',0,array(array('source_line_id'=>$line['id'],'quantity'=>6)),array('source_id'=>$sale));
    orderPost($a,$return);
    check($ea->report(array('month'=>date('Y-m')))['rows'][0]['eligible'] === '40.00','return adjusts eligible commission');
    $team = $ea->report(array('month'=>date('Y-m')))['team'][0];
    check($team['eligible'] === '50.00' && $team['adjustment'] === '-10.00','positive releases and negative adjustments reported separately');
    deny(function () use ($em,$draft,$row) { $em->payrollChange(array('id'=>$draft,'version'=>$row['version'],'operation'=>'approve')); },'stale commission draft cannot approve');
    collect($finance,$sale,'100','refund');
    $draft = $ef->payrollSave(array('owner_uid'=>2,'month'=>date('Y-m'),'version'=>$row['version'],'bonus'=>'20','deduction'=>'5'));
    $row = payroll($ef,$draft);
    check($row['commission'] === '40.00' && $row['total'] === '1055.00','draft regenerates with return adjustment');
    $em->payrollChange(array('id'=>$draft,'version'=>$row['version'],'operation'=>'approve'));
    $em->payrollChange(array('id'=>$draft,'version'=>$row['version'],'operation'=>'approve'));
    $stages = $ea->commissions(array());
    check($stages['totals']['available'] === '0.00' && $stages['totals']['approved'] === '40.00','approved payroll claims commissions once');
    $row = payroll($ef,$draft);
    deny(function () use ($ef,$row) { $ef->payrollSave(array('owner_uid'=>2,'month'=>date('Y-m'),'version'=>$row['version'])); },'approved payroll immutable');
    $future = date('Y-m-d',strtotime('+1 day'));
    deny(function () use ($ef,$draft,$row,$future) { $ef->payrollChange(array('id'=>$draft,'version'=>$row['version'],'operation'=>'pay','entry_date'=>$future)); },'cannot register future payment');
    $pay = array('id'=>$draft,'version'=>$row['version'],'operation'=>'pay','entry_date'=>date('Y-m-d'));
    $trigger = DB::table('finance_audit') . '_fail';
    DB::query("CREATE TRIGGER " . $trigger . " BEFORE INSERT ON " . DB::table('finance_audit') . " FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Test payroll audit failure'");
    try {
        $failed = false;
        try { $ef->payrollChange($pay); } catch (DbException $e) { $failed = true; }
        check($failed,'forced finance audit failure');
    } finally { DB::query('DROP TRIGGER ' . $trigger); }
    check(payroll($ef,$draft)['status'] === 'approved' && (int) DB::result_first('SELECT COUNT(*) FROM %t',array('finance_record')) === 0,'failed pay rolls back expense and payroll atomically');
    $ef->payrollChange($pay); $ef->payrollChange($pay);
    $row = payroll($ef,$draft);
    check($row['status'] === 'paid' && (int) $row['expense_id'] > 0,'payroll creates expense');
    check($ea->commissions(array())['totals']['paid'] === '40.00','paid commission counted separately');
    check((int) DB::result_first('SELECT COUNT(*) FROM %t',array('finance_record')) === 1,'duplicate pay creates one expense');
    $ledger = new FinanceService(4,false);
    $expense = $ledger->detail($row['expense_id'])['record'];
    check(!$expense['editable'] && $expense['payroll'] && $expense['amount'] === '1055.00','linked expense amount and UI protection');
    deny(function () use ($ledger,$expense) { $ledger->change($expense['id'],'void',$expense['version'],'No'); },'payroll expense cannot void separately');
    deny(function () use ($ledger,$expense) { $ledger->save(array_merge($expense,array('amount'=>'1'))); },'payroll expense cannot edit separately');
    check(count($ea->payrolls(array('month'=>date('Y-m'),'owner_uid'=>3))) === 1,'sales payroll cannot override own scope');
    check(count((new CrmEarnings(3,false))->payrolls(array('month'=>date('Y-m')))) === 0,'other salary hidden');
    $return2 = orderCreate($a,'sale_return',0,array(array('source_line_id'=>$line['id'],'quantity'=>1)),array('source_id'=>$sale));
    orderPost($a,$return2);
    check(payroll($ef,$draft)['commission'] === '40.00','late return preserves paid payroll');
    check((int) DB::result_first('SELECT delta_cents FROM %t ORDER BY id DESC LIMIT 1',array('crm_commission_event')) === -1000,'late return creates auditable negative event');
    $stages = $ea->commissions(array('bucket'=>'available'));
    check($stages['totals']['available'] === '-10.00' && $stages['totals']['paid'] === '40.00' && $stages['total'] === 1,'late return creates negative availability while preserving paid commissions');
    $prior = date('Y-m',strtotime('first day of previous month'));
    // Move only isolated fixtures to the previous month to exercise carry-forward.
    DB::update('crm_payroll',array('month'=>$prior),array('id'=>$draft));
    $next = $ef->payrollSave(array('owner_uid'=>2,'month'=>date('Y-m')));
    check(payroll($ef,$next)['commission'] === '-10.00','later payroll carries only unclaimed adjustment');
    $negative = $ef->payrollSave(array('owner_uid'=>3,'month'=>date('Y-m'),'deduction'=>'1'));
    $negativeRow = payroll($ef,$negative);
    deny(function () use ($em,$negative,$negativeRow) { $em->payrollChange(array('id'=>$negative,'version'=>$negativeRow['version'],'operation'=>'approve')); },'negative payroll stays editable without claiming events');
    check(payroll($ef,$negative)['status'] === 'draft','negative payroll remains draft');
    $historical = orderCreate($admin,'sale',$cb,array(array('product_id'=>$p,'quantity'=>1,'price'=>'100')),array('owner_uid'=>3));
    orderPost($admin,$historical);
    DB::update('crm_order',array('owner_confirmed'=>0,'commission_ready'=>0),array('id'=>$historical));
    $before = (new CrmEarnings(3,false))->report(array('month'=>date('Y-m')));
    check(count($before['rows']) === 1 && $before['team'][0]['sales'] === '100.00','unverified historic order excluded from details and aggregates');
    check($em->history(array())['total'] === 1,'historic verification queue');
    $hist = $admin->detail('order',$historical);
    deny(function () use ($ef,$historical) { $ef->qualify(array('id'=>$historical)); },'only admin verifies history');
    $em->qualify(array('id'=>$historical,'version'=>$hist['record']['version'],'owner_uid'=>3,
        'lines'=>json_encode(array(array('id'=>$hist['lines'][0]['id'],'cost'=>'80','commission_mode'=>'profit','commission_percent'=>'25')))));
    check((new CrmEarnings(3,false))->report(array('month'=>date('Y-m')))['rows'][0]['expected'] === '5.00','historic explicit cost and rule applied');
    check(!isset($ea->export(array('month'=>date('Y-m'),'type'=>'orders'))['columns']['profit']),'sales report export omits profit');
    $commissionExport = $ea->export(array('type'=>'commissions','bucket'=>'paid','owner_uid'=>3));
    check(count($commissionExport['rows']) === 1 && $commissionExport['rows'][0]['paid'] === '40.00','commission export preserves stage filter and sales ownership');
    check(!isset($commissionExport['columns']['profit']) && !isset($commissionExport['rows'][0]['rules'][0]['cost']),'commission export does not reveal costs');
    $ef->payrollSave(array('owner_uid'=>1,'month'=>date('Y-m'),'base'=>'0'));
    $zero = $em->payrolls(array('owner_uid'=>1,'month'=>date('Y-m')))[0];
    $em->payrollChange(array('id'=>$zero['id'],'version'=>$zero['version'],'operation'=>'approve'));
    $zero = $em->payrolls(array('owner_uid'=>1,'month'=>date('Y-m')))[0];
    $ef->payrollChange(array('id'=>$zero['id'],'version'=>$zero['version'],'operation'=>'pay'));
    check((int) DB::result_first('SELECT COUNT(*) FROM %t',array('finance_record')) === 1,'zero salary creates no artificial expense');
    check(count($ef->export(array('month'=>date('Y-m'),'type'=>'team'))['rows']) >= 2,'finance team export');
    $workbench = (new FinanceService(4,false))->dashboard(array());
    check($workbench['cash']['income'] === '500.00' && $workbench['cash']['expense'] === '1155.00' && $workbench['cash']['net'] === '-655.00','finance cash includes receipts, refund and payroll once');
    $flow = (new FinanceService(4,false))->workbenchList('cashflow',array(),true);
    check($flow['total'] === 3 && $flow['totals']['income'] === '500.00' && $flow['totals']['expense'] === '1155.00','cash drilldown reconciles with workbench');
    $refunds = (new FinanceService(4,false))->workbenchList('balances',array('kind'=>'customer_refund'),true);
    check($refunds['totals']['customer_refund'] === $workbench['open']['customer_refund'] && $refunds['total'] === 1,'refund counter reconciles to details');
    check((new CrmDashboard(2,false))->sales(array())['metrics']['sales'] === '300.00','sales subtracts returns once');
    $picked = (new CrmDashboard(1,true))->sales(array('owner_uid'=>2));
    check($picked['metrics']['sales'] === '300.00' && count($picked['recent']) === 3,'admin selects sales without procurement');
    deny(function () { (new CrmDashboard(2,false))->sales(array('start'=>'2026-12-20','end'=>'2026-12-01')); },'reject reversed period');
    DB::update('crm_order',array('due_date'=>date('Y-m-d',strtotime('-1 day'))),array('id'=>$delegated));
    check((new FinanceService(4,false))->dashboard(array())['open']['overdue'] === '100.00','overdue uses agreed payment date');
    check((new CrmService(3,false))->listing('orders',array('balance'=>'overdue'))['total'] === 1,'overdue details match scope');
    $ageing = (new FinanceService(4,false))->workbenchList('balances',array('kind'=>'receivable','age_bucket'=>'30'),true);
    check($ageing['total'] === 1 && $ageing['totals']['receivable'] === '100.00','ageing drilldown matches overdue balance');
    orderCreate($finance,'purchase',$supplier,array(array('product_id'=>$p,'quantity'=>1,'price'=>'60')));
    $purchaseLine = $finance->detail('order',$buy)['lines'][0]['id'];
    orderCreate($finance,'purchase_return',$supplier,array(array('source_line_id'=>$purchaseLine,'quantity'=>1)),array('source_id'=>$buy));
    $procurement = (new FinanceService(4,false))->dashboard(array());
    check($procurement['todos']['purchases'] === 2 && count($procurement['recent']) === 2,'procurement pending list includes purchase return drafts');
    check($finance->listing('orders',array('kind'=>'procurement','status'=>'draft'))['total'] === 2,'procurement drilldown matches workbench count');
    // Upgrade preserves legacy ownership uncertainty and does not reapply paid balances.
    $balance = orderRecord($admin,$sale)['paid'];
    DB::insert('crm_meta',array('name'=>'schema_version','value'=>'1'),false,true);
    CrmSchema::install(); CrmSchema::install();
    check(orderRecord($admin,$sale)['paid'] === $balance,'upgrade preserves historic collection balances');
}
$tables = array('crm_payroll_event','crm_payroll','crm_salary','crm_commission_event','crm_stock','crm_payment','crm_order_line','crm_order','crm_followup','crm_party','crm_product','crm_audit','crm_request','crm_role','crm_meta',
    'finance_attachment','finance_audit','finance_record','finance_role','finance_meta','user_setting','user');
try { tests(); echo "PASS: $checks isolated ownership, commission and payroll checks\n"; }
finally { foreach ($tables as $table) DB::query('DROP TABLE IF EXISTS ' . DB::table($table)); }
