<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}
require_once __DIR__ . '/service.php';
global $_G;
if (isset($_GET['area']) && is_string($_GET['area']) && in_array($_GET['area'],array('business','earnings'),true)) {
    $crmFinanceContext = true;
    require dirname(__DIR__) . '/crm/index.php';
    return;
}

function finance_json($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    exit(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
}

function finance_csrf($slot = null)
{
    global $_G;
    return hash_hmac('sha256', 'finance:' . (int) $_G['uid'] . ':' . ($slot === null ? floor(time() / 43200) : $slot), $_G['authkey']);
}

$action = isset($_GET['action']) && is_string($_GET['action']) ? $_GET['action'] : '';
if (empty($_G['uid'])) {
    if ($action !== '') {
        finance_json(array('success' => false, 'msg' => '请先登录'), 401);
    }
    header('Location: user.php?mod=login&referer=' . rawurlencode('index.php?mod=finance'));
    exit;
}
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
$admin = (int) $_G['adminid'] === 1;

try {
    if ($action !== '') {
        $readActions = array('list','detail','summary','dashboard','cashflow','balances','roles','users','owners','download');
        if (!in_array($action, $readActions, true)) {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                finance_json(array('success' => false,'msg' => '此操作只接受 POST 请求'), 405);
            }
            $csrf = isset($_POST['csrf']) && is_string($_POST['csrf']) ? $_POST['csrf'] : '';
            if (!hash_equals(finance_csrf(), $csrf) && !hash_equals(finance_csrf(floor(time() / 43200) - 1), $csrf)) {
                finance_json(array('success' => false,'msg' => '页面校验已过期，请刷新后重试'), 403);
            }
        }
        if ($action === 'install') {
            if (!$admin) {
                finance_json(array('success' => false,'msg' => '仅管理员可初始化财务模块'), 403);
            }
            FinanceSchema::install();
            finance_json(array('success' => true));
        }
    }
    $ready = FinanceSchema::version() === FinanceSchema::VERSION;
    if ($action !== '' && !$ready) {
        finance_json(array('success' => false,'msg' => '财务模块尚未初始化，请联系管理员'), 503);
    }
    $service = $ready ? new FinanceService($_G['uid'], $admin) : null;
    if ($action !== '') {
        $id = isset($_GET['id']) && is_scalar($_GET['id']) ? (int) $_GET['id'] : 0;
        switch ($action) {
            case 'list':
                $data = $service->listing($_GET);
                break;
            case 'detail':
                $data = $service->detail($id);
                break;
            case 'summary':
                $data = $service->summary($_GET);
                break;
            case 'dashboard':
                $data = $service->dashboard($_GET);
                break;
            case 'cashflow':
            case 'balances':
                $data = $service->workbenchList($action,$_GET);
                break;
            case 'workbenchExport':
                $data = $service->workbenchList($_POST['entity'] ?? '',$_POST,true);
                while (ob_get_level()) ob_end_clean();
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename="finance-workbench-' . date('Ymd-His') . '.csv"');
                $output = fopen('php://output','wb');
                fwrite($output,"\xEF\xBB\xBF");
                fputcsv($output,array('来源','编号','名称/单号','往来单位','类型','金额（元）','业务日期','约定日期'));
                $labels = array('income'=>'收入','expense'=>'支出','receivable'=>'待收款','payable'=>'待付款','customer_refund'=>'待退客户款','supplier_refund'=>'待收供应商退款');
                foreach ($data['rows'] as $row) fputcsv($output,array_map(array('FinanceRules','csv'),array(
                    $row['source'] === 'business' ? '业务单据' : '财务账簿',$row['id'],$row['title'],$row['party'],$labels[$row['kind']],$row['amount'],$row['entry_date'],$row['due_date'])));
                fclose($output);
                exit;
            case 'save':
                $data = array('id' => $service->save($_POST));
                break;
            case 'change':
                $operation = isset($_POST['operation']) && is_string($_POST['operation']) ? $_POST['operation'] : '';
                if (!in_array($operation,array('submit','withdraw','approve','reject','void'),true)) {
                    throw new InvalidArgumentException('操作不正确');
                }
                $data = array('id' => $service->change($id,$operation,isset($_POST['version']) ? $_POST['version'] : 0,isset($_POST['reason']) ? $_POST['reason'] : ''));
                break;
            case 'settle':
                $data = array('id' => $service->settle($_POST));
                break;
            case 'roles':
                $data = $service->roles();
                break;
            case 'owners':
                $data = $service->owners();
                break;
            case 'users':
                $data = $service->users(isset($_GET['q']) ? $_GET['q'] : '');
                break;
            case 'role':
                if (!isset($_POST['grant']) || !is_string($_POST['grant']) || !in_array($_POST['grant'],array('0','1'),true)) {
                    throw new InvalidArgumentException('授权参数不正确');
                }
                $data = $service->role(isset($_POST['uid']) ? (int) $_POST['uid'] : 0,$_POST['grant'] === '1');
                break;
            case 'upload':
                $data = array('id' => $service->upload($id,isset($_FILES['file']) ? $_FILES['file'] : null));
                break;
            case 'removeAttachment':
                $data = $service->removeAttachment($id);
                break;
            case 'download':
                $file = $service->download($id);
                while (ob_get_level()) {
                    ob_end_clean();
                }
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="finance-attachment"; filename*=UTF-8\'\'' . rawurlencode($file['filename']));
                header('Content-Length: ' . $file['size']);
                header("Content-Security-Policy: sandbox");
                readfile($file['path']);
                exit;
            case 'export':
                $data = $service->listing($_POST,true);
                $statuses = array('active'=>'有效','draft'=>'草稿','submitted'=>'待审核','approved'=>'待付款','rejected'=>'已退回','paid'=>'已付款','void'=>'已作废');
                while (ob_get_level()) {
                    ob_end_clean();
                }
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename="finance-' . date('Ymd-His') . '.csv"');
                $output = fopen('php://output','wb');
                fwrite($output,"\xEF\xBB\xBF");
                fputcsv($output,array('编号','类型','名称','往来单位','类别','金额（元）','日期','到期日','状态','经办人','已结金额','未结金额','来源编号','备注'));
                foreach ($data['rows'] as $row) {
                    $isSource = in_array($row['kind'],array('receivable','payable','reimbursement'),true);
                    $line = array($row['id'],FinanceRules::kinds()[$row['kind']],$row['title'],$row['party'],$row['category'],$row['amount'],$row['entry_date'],$row['due_date'],
                        $statuses[$row['status']],$row['owner_name'],$isSource ? $row['settled'] : '',$isSource && $row['status'] !== 'void' ? $row['remaining'] : '',$row['source_id'] ?: '',$row['note']);
                    fputcsv($output,array_map(array('FinanceRules','csv'),$line));
                }
                fclose($output);
                exit;
            default:
                finance_json(array('success' => false,'msg' => '接口不存在'),404);
        }
        finance_json(array('success' => true,'data' => $data));
    }
    $navtitle = '财务管理';
    $initial = array(
        'ready' => $ready,'csrf' => finance_csrf(),
        'permissions' => $service ? $service->permissions() : array('uid'=>(int) $_G['uid'],'admin'=>$admin,'staff'=>$admin),
        'scope' => isset($_GET['scope']) && $_GET['scope'] === 'my' ? 'my' : 'all',
        'today' => date('Y-m-d'),
        'home' => $_G['siteurl']
    );
    $finance_bootstrap = json_encode($initial, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    include template('index');
} catch (Throwable $e) {
    $code = (int) $e->getCode();
    $status = in_array($code,array(403,404,409),true) ? $code : ($e instanceof InvalidArgumentException ? 422 : 500);
    // Database errors can contain credentials, SQL or filesystem details.
    $message = ($e instanceof InvalidArgumentException || get_class($e) === 'RuntimeException') ? $e->getMessage() : '财务操作失败，请联系管理员检查服务日志';
    if ($status === 500) {
        error_log('[FilePress finance] ' . get_class($e) . ': ' . $e->getMessage());
    }
    finance_json(array('success'=>false,'msg'=>$message),$status);
}
