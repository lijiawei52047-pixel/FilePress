<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}
require_once __DIR__ . '/service.php';
require_once __DIR__ . '/earnings.php';
require_once __DIR__ . '/dashboard.php';
global $_G;
$crmFinanceContext = !empty($crmFinanceContext);
$crmArea = isset($_GET['area']) && is_string($_GET['area']) ? $_GET['area'] : '';

function crm_json($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    exit(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
}

function crm_csrf($slot = null)
{
    global $_G;
    return hash_hmac('sha256', 'crm:' . (isset($_GET['mod']) && $_GET['mod'] === 'finance' ? 'finance:' : '') . (int) $_G['uid'] . ':' . ($slot === null ? floor(time() / 43200) : $slot), $_G['authkey']);
}

$action = isset($_GET['action']) && is_string($_GET['action']) ? $_GET['action'] : '';
if (empty($_G['uid'])) {
    if ($action !== '') crm_json(array('success'=>false, 'msg'=>'请先登录'), 401);
    header('Location: user.php?mod=login&referer=' . rawurlencode('index.php?mod=crm'));
    exit;
}
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
$admin = (int) $_G['adminid'] === 1;
try {
    if ($crmFinanceContext && !$admin && FilepressRoles::role($_G['uid']) !== 'finance') throw new RuntimeException('没有财务权限',403);
    if ($action !== '' && !in_array($action, array('list','detail','summary','dashboard','commissions','roles','users','people','payees','earnings','payrolls','commissionRule','history'), true)) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') crm_json(array('success'=>false, 'msg'=>'此操作只接受 POST 请求'), 405);
        $csrf = isset($_POST['csrf']) && is_string($_POST['csrf']) ? $_POST['csrf'] : '';
        if (!hash_equals(crm_csrf(), $csrf) && !hash_equals(crm_csrf(floor(time() / 43200) - 1), $csrf)) {
            crm_json(array('success'=>false, 'msg'=>'页面校验已过期，请刷新后重试'), 403);
        }
    }
    if ($action === 'install') {
        if (!$admin) crm_json(array('success'=>false, 'msg'=>'仅管理员可初始化销售 CRM'), 403);
        CrmSchema::install();
        crm_json(array('success'=>true));
    }
    $ready = CrmSchema::version() === CrmSchema::VERSION;
    if ($action !== '' && !$ready) crm_json(array('success'=>false, 'msg'=>'销售 CRM 尚未初始化，请联系管理员'), 503);
    $service = $ready ? new CrmService($_G['uid'], $admin, $crmFinanceContext) : null;
    $earnings = $ready ? new CrmEarnings($_G['uid'],$admin,$crmFinanceContext) : null;
    if ($action !== '') {
        $entity = isset($_GET['entity']) ? $_GET['entity'] : '';
        $id = isset($_GET['id']) ? $_GET['id'] : 0;
        switch ($action) {
            case 'list': $data = $service->listing($entity, $_GET); break;
            case 'detail': $data = $service->detail($entity, $id); break;
            case 'summary': $data = $service->summary(); break;
            case 'dashboard': $data = (new CrmDashboard($_G['uid'],$admin,$crmFinanceContext))->sales($_GET); break;
            case 'commissions': $data = $earnings->commissions($_GET); break;
            case 'people': $data = $earnings->people(); break;
            case 'payees': $data = $earnings->payees($_GET['month'] ?? date('Y-m')); break;
            case 'earnings': $data = $earnings->report($_GET); break;
            case 'payrolls': $data = $earnings->payrolls($_GET); break;
            case 'history': $data = $earnings->history($_GET); break;
            case 'earningsExport':
                $result = $earnings->export($_POST);
                while (ob_get_level()) ob_end_clean();
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename="earnings-' . date('Ymd-His') . '.csv"');
                $output = fopen('php://output','wb');
                fwrite($output,"\xEF\xBB\xBF");
                fputcsv($output,array_values($result['columns']));
                foreach ($result['rows'] as $row) {
                    $line = array();
                    foreach ($result['columns'] as $field=>$label) $line[] = CrmRules::csv($row[$field] ?? '');
                    fputcsv($output,$line);
                }
                fclose($output);
                exit;
            case 'commissionRule': $data = $earnings->rule(); break;
            case 'commissionRuleSave': $data = $earnings->rule($_POST); break;
            case 'salarySave': $data = $earnings->salary($_POST); break;
            case 'payrollSave': $data = array('id'=>$earnings->payrollSave($_POST)); break;
            case 'payrollChange': $data = array('id'=>$earnings->payrollChange($_POST)); break;
            case 'qualify': $data = array('id'=>$earnings->qualify($_POST)); break;
            case 'confirmPayment': $data = array('id'=>$service->confirmPayment($_POST)); break;
            case 'partySave': $data = array('id'=>$service->partySave($_POST)); break;
            case 'productSave': $data = array('id'=>$service->productSave($_POST)); break;
            case 'followup': $data = array('id'=>$service->followup($_POST)); break;
            case 'orderSave': $data = array('id'=>$service->orderSave($_POST)); break;
            case 'post': $data = array('id'=>$service->post($_POST)); break;
            case 'cancel': $data = array('id'=>$service->cancel($_POST)); break;
            case 'payment': $data = array('id'=>$service->payment($_POST)); break;
            case 'voidPayment': $data = array('id'=>$service->voidPayment($_POST)); break;
            case 'roles': $data = $service->roles(); break;
            case 'users': $data = $service->users(isset($_GET['q']) ? $_GET['q'] : ''); break;
            case 'role': $data = array('id'=>$service->role($_POST)); break;
            case 'export':
                $entity = isset($_POST['entity']) ? $_POST['entity'] : '';
                $result = $service->listing($entity, $_POST, true);
                $columns = array(
                    'parties'=>array('id'=>'编号','kind'=>'类型','name'=>'名称','contact'=>'联系人','phone'=>'电话','address'=>'地址','stage'=>'客户阶段','next_date'=>'下次跟进','active'=>'启用','note'=>'备注'),
                    'products'=>array('id'=>'编号','sku'=>'商品编码','name'=>'名称','unit'=>'单位','stock'=>'库存','low_stock'=>'预警库存','buy_price'=>'参考采购价','sell_price'=>'参考销售价','active'=>'启用','note'=>'备注'),
                    'orders'=>array('number'=>'单号','kind'=>'类型','status'=>'状态','party_name'=>'往来单位','entry_date'=>'日期','total'=>'原单金额','returned'=>'已退金额','paid'=>'净收付款','remaining'=>'未结金额','refund_due'=>'待退款','source_id'=>'原单编号','note'=>'备注'),
                    'stock'=>array('id'=>'流水编号','sku'=>'商品编码','name'=>'名称','unit'=>'单位','kind'=>'类型','order_id'=>'单据编号','entry_date'=>'业务日期','delta'=>'变动数量','balance'=>'变动后库存','created_at'=>'过账时间戳'),
                    'payments'=>array('id'=>'编号','order_id'=>'单据编号','party_name'=>'往来单位','kind'=>'业务类型','cash_direction'=>'收支','direction'=>'正常/退款','amount'=>'金额','entry_date'=>'日期','status'=>'状态','confirmed'=>'已确认（1/0）','confirmed_at'=>'确认时间戳','note'=>'备注')
                );
                $labels = array_merge(CrmRules::kinds(), array('customer'=>'客户','supplier'=>'供应商','draft'=>'草稿','posted'=>'已过账','cancelled'=>'已取消',
                    'active'=>'有效','void'=>'已作废','normal'=>'正常款项','refund'=>'退款','lead'=>'潜在客户','contacted'=>'已联系','quoted'=>'已报价','won'=>'已成交','lost'=>'已流失'));
                if (!$crmFinanceContext) {
                    unset($columns['products']['buy_price'],$columns['products']['note'],$columns['stock']['balance']);
                }
                $columns['orders']['due_date'] = '约定收付款日期';
                if ($entity === 'orders' && ($_POST['receipts'] ?? '') === '1') $columns['orders']['period_receipts'] = '本期确认净回款';
                while (ob_get_level()) ob_end_clean();
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename="crm-' . $entity . '-' . date('Ymd-His') . '.csv"');
                $output = fopen('php://output', 'wb');
                fwrite($output, "\xEF\xBB\xBF");
                fputcsv($output, array_values($columns[$entity]));
                foreach ($result['rows'] as $row) {
                    $line = array();
                    foreach ($columns[$entity] as $field=>$label) {
                        $value = isset($row[$field]) ? $row[$field] : '';
                        $line[] = CrmRules::csv(in_array($field, array('kind','status','stage','direction'), true) && isset($labels[$value]) ? $labels[$value] : $value);
                    }
                    fputcsv($output, $line);
                }
                fclose($output);
                exit;
            default: crm_json(array('success'=>false, 'msg'=>'接口不存在'), 404);
        }
        crm_json(array('success'=>true, 'data'=>$data));
    }
    $navtitle = $crmFinanceContext ? '财务管理' : '销售 CRM';
    $initial = array('ready'=>$ready, 'upgrade'=>CrmSchema::version()>0, 'csrf'=>crm_csrf(), 'today'=>date('Y-m-d'), 'home'=>$_G['siteurl'],
        'module'=>$crmFinanceContext ? 'finance' : 'crm','area'=>$crmArea,'finance'=>$crmFinanceContext,
        'permissions'=>$service ? $service->permissions() : array('uid'=>(int) $_G['uid'], 'admin'=>$admin, 'staff'=>$admin));
    $crm_bootstrap = json_encode($initial, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    include template($crmArea === 'earnings' ? 'earnings' : 'index','./dzz/crm/template/');
} catch (Throwable $e) {
    $code = (int) $e->getCode();
    $status = in_array($code, array(403,404,409), true) ? $code : ($e instanceof InvalidArgumentException ? 422 : 500);
    $message = ($e instanceof InvalidArgumentException || get_class($e) === 'RuntimeException') ? $e->getMessage() : 'CRM 操作失败，请联系管理员检查服务日志';
    if ($code === 1062) {
        $status = 409;
        $message = '编码或记录已被使用，请刷新后重试';
    }
    if ($status === 500) error_log('[FilePress CRM] ' . get_class($e) . ': ' . $e->getMessage());
    crm_json(array('success'=>false, 'msg'=>$message), $status);
}
