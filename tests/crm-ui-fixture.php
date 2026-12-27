<?php
// Test-only UI router. It never loads site config, sessions or business data.
if (PHP_SAPI !== 'cli-server' || getenv('FILEPRESS_CRM_UI_TEST') !== '1' || !in_array($_SERVER['REMOTE_ADDR'],array('127.0.0.1','::1'),true)) {
    http_response_code(404); exit;
}
$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if (preg_match('#^/(static/|dzz/(crm/template/|finance/template/|images/))#',$path)) return false;
if ($path !== '/index.php' && $path !== '/') { http_response_code(404); exit; }
define('IN_OAOOA',true);
define('DZZ_ROOT',$root . '/');
define('CURSCRIPT','dzz');
define('CURMODULE','crm');
define('MOD_PATH','dzz/finance');
define('VERHASH','crm-ui-test');
define('FORMHASH','crm-ui-test');
$role = isset($_GET['role']) ? $_GET['role'] : ($_COOKIE['fixture_role'] ?? 'admin');
if (isset($_GET['role'])) setcookie('fixture_role',$role);
$manager = in_array($role,array('admin','finance'),true);
$month = date('Y-m'); $today = date('Y-m-d');
$event = array('id'=>1,'order_id'=>1,'delta_cents'=>5000,'created_at'=>time());
$payroll = array('id'=>1,'owner_uid'=>2,'owner_name'=>'销售甲','month'=>$month,'status'=>'draft','version'=>1,
    'base'=>'3000.00','commission'=>'50.00','bonus'=>'200.00','supplement'=>'0.00','deduction'=>'0.00','total'=>'3250.00',
    'note'=>'测试结算','events'=>array($event),'approved_at'=>0,'paid_at'=>0,'expense_id'=>0);
$action = $_GET['action'] ?? '';
if ($action) {
    $team = array('owner_uid'=>2,'owner_name'=>'销售甲','sales'=>'1000.00','receipts'=>'500.00','expected'=>'100.00','eligible'=>'50.00','adjustment'=>'0.00','pending'=>0);
    $order = array('id'=>1,'owner_uid'=>2,'owner_name'=>'销售甲','party_name'=>'客户甲','entry_date'=>$today,'sales'=>'1000.00','expected'=>'100.00','eligible'=>'50.00','released'=>'50.00','paid'=>'500.00','ready'=>true);
    if ($manager) { $team['profit'] = '400.00'; $order['profit'] = '400.00'; }
    $data = array(
        'people'=>array(array('uid'=>2,'username'=>'销售甲','base'=>'3000.00'),array('uid'=>3,'username'=>'销售乙','base'=>'3500.00')),
        'earnings'=>array('team'=>array($team),'rows'=>array($order)),
        'payrolls'=>array($payroll),'commissionRule'=>array('commission_mode'=>'revenue','commission_percent'=>'10.00'),
        'summary'=>array('sales'=>'1000.00','purchases'=>'600.00','receivable'=>'500.00','payable'=>'0.00','customers'=>1,'products'=>1,'followups'=>0,'low_stock'=>0),
        'history'=>array('total'=>1,'rows'=>array(array('id'=>2,'party_name'=>'历史客户','entry_date'=>$today,'owner_uid'=>2,'version'=>1))),
        'list'=>array('total'=>1,'rows'=>array(array('id'=>1,'sku'=>'SKU-1','name'=>'商品甲','kind'=>'sale','number'=>'CRM-000001','party_name'=>'客户甲','entry_date'=>$today,'status'=>'posted','total'=>'1000.00','remaining'=>'500.00','refund_due'=>'0.00','active'=>1,'stock'=>20,'low_stock'=>2,'sell_price'=>'100.00','buy_price'=>'60.00','commission_mode'=>'default','commission_percent'=>'0.00'))),
        'detail'=>array('record'=>array('id'=>2,'kind'=>'sale','status'=>'posted','owner_uid'=>2,'version'=>1,'party_name'=>'历史客户'),
            'lines'=>array(array('id'=>2,'sku'=>'SKU-1','name'=>'商品甲','price'=>'100.00','quantity'=>1)),'logs'=>array())
    );
    $commission = array('expected'=>'50.00','available'=>'30.00','approved'=>'10.00','paid'=>'10.00','adjustment'=>'-5.00');
    $trend = array();
    for ($i=5;$i>=0;--$i) {
        $trend[] = array('month'=>date('Y-m',strtotime(date('Y-m-01') . " -$i months")),'sales'=>(string) (1000+$i*240) . '.00',
            'receipts'=>(string) (600+$i*120) . '.00','commission'=>'50.00','income'=>'3000.00','expense'=>'1800.00');
    }
    $finance = ($_GET['mod'] ?? '') === 'finance';
    $data['commissions'] = array('totals'=>$commission,'pending'=>0,'total'=>1,'rows'=>array(array_merge($commission,array(
        'id'=>1,'party_name'=>'客户甲','sales'=>'1000.00','total'=>'100.00',
        'rules'=>array(array('sku'=>'SKU-1','name'=>'商品甲','mode'=>'revenue','percent'=>'10.00'))))));
    $data['dashboard'] = $finance ? array(
        'cash'=>array('income'=>'3000.00','expense'=>'1800.00','net'=>'1200.00','balance'=>'25000.00'),
        'open'=>array('receivable'=>'1500.00','payable'=>'600.00','customer_refund'=>'100.00','supplier_refund'=>'50.00','overdue'=>'500.00'),
        'todos'=>array('payments'=>2,'refunds'=>1,'purchases'=>3,'payroll_drafts'=>2,'payroll_approved'=>1,'reimbursements'=>1),
        'payroll'=>array('draft'=>'6500.00','approved'=>'3250.00','paid'=>'9800.00'),'team'=>array($team),
        'ageing'=>array(array('key'=>'current','label'=>'未逾期','amount'=>'1000.00','count'=>2),array('key'=>'30','label'=>'逾期 1–30 天','amount'=>'500.00','count'=>1)),
        'trend'=>$trend,'recent'=>array(array('id'=>2,'number'=>'CRM-000002','party_name'=>'供应商甲','total'=>'600.00')),
        'suppliers'=>3,'crm_ready'=>true
    ) : array('metrics'=>array('sales'=>'1000.00','orders'=>3,'receipts'=>'500.00','receivable'=>'500.00'),
        'commissions'=>$commission,'commission_pending'=>0,'trend'=>$trend,
        'counts'=>array('customers'=>5,'today'=>2,'followups'=>1,'drafts'=>2,'overdue'=>1,'low_stock'=>1),
        'recent'=>$data['list']['rows'],'followups'=>array(array('id'=>1,'name'=>'客户甲','contact'=>'王经理','next_date'=>$today)),
        'activities'=>array(array('id'=>1,'party_id'=>1,'party_name'=>'客户甲','content'=>'已确认订单，约定下周回款。','created_at'=>time())),
        'stock'=>array(array('id'=>1,'sku'=>'SKU-1','name'=>'商品甲','stock'=>2)));
    $data['cashflow'] = array('rows'=>array(array('id'=>1,'source'=>'business','title'=>'CRM-000001','party'=>'客户甲','kind'=>'income','amount'=>'500.00','entry_date'=>$today)),'total'=>1);
    $data['balances'] = array('rows'=>array(array('id'=>1,'source'=>'business','title'=>'CRM-000001','party'=>'客户甲','kind'=>'receivable','amount'=>'500.00','entry_date'=>$today,'due_date'=>$today)),'total'=>1);
    $data['owners'] = array();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array('success'=>true,'data'=>$data[$action] ?? array('id'=>1)),JSON_UNESCAPED_UNICODE); exit;
}
$finance = ($_GET['mod'] ?? '') === 'finance';
$area = $_GET['area'] ?? '';
$crmFinanceContext = $finance;
$boot = array('ready'=>true,'upgrade'=>false,'csrf'=>'test-only','today'=>$today,'home'=>'/','module'=>$finance ? 'finance' : 'crm','area'=>$area,'finance'=>$finance,
    'permissions'=>array('uid'=>$role === 'admin' ? 1 : 2,'admin'=>$role === 'admin','staff'=>true,'finance'=>$finance,'manager'=>$manager));
$crm_bootstrap = json_encode($boot,JSON_UNESCAPED_UNICODE);
$finance_bootstrap = $crm_bootstrap;
$_G = array('language'=>'zh-CN','language_list'=>array(),'config'=>array());
function lang() { return array(); }
function getglobal($key) { global $_G; return $_G[$key] ?? null; }
require $root . '/core/class/class_template.php';
$compiler = new template();
$html = file_get_contents($root . '/dzz/' . ($finance && !$area ? 'finance' : 'crm') . '/template/' . ($area === 'earnings' ? 'earnings' : 'index') . '.htm');
$html = preg_replace('/<!--\{template common\/container\/pc\/[^}]+\}-->/','',$html);
$compiler->parse_template($html);
ob_start(); eval('?>' . $html); $rendered = ob_get_clean();
echo '<!doctype html><html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CRM UI fixture</title>
<link rel="stylesheet" href="/static/element/Element-Plus/ElementPlus.css">
<link rel="stylesheet" href="/static/scss/common.css">
<script src="/static/vue/vue@3/vue.prod.js"></script><script src="/static/element/Element-Plus/ElementPlus.min.js"></script>
<script src="/static/element/Element-Plus/zhCn.js"></script><script src="/static/element/Element-Plus/index.iife.min.js"></script>'
    . (!empty($filepressWorkspaceUi) ? '<link rel="stylesheet" href="/static/css/filepress-workspace.css?v=2">' : '')
    . '</head><body class="' . (!empty($filepressWorkspaceUi) ? 'filepress-ui' : '') . '">' . $rendered . '</body></html>';
