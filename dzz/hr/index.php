<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
require_once __DIR__ . '/service.php';
global $_G;
function hr_json($data,$status=200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    exit(json_encode($data,JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
}
function hr_csrf($slot=null)
{
    global $_G;
    return hash_hmac('sha256','hr:' . (int)$_G['uid'] . ':' . ($slot===null ? floor(time()/43200) : $slot),$_G['authkey']);
}
$action = isset($_GET['action']) && is_string($_GET['action']) ? $_GET['action'] : '';
if (empty($_G['uid'])) {
    if ($action!=='') hr_json(array('success'=>false,'msg'=>'请先登录'),401);
    header('Location: user.php?mod=login&referer=' . rawurlencode('index.php?mod=hr')); exit;
}
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
try {
    $admin = (int)$_G['adminid']===1;
    $service = new HrService($_G['uid'],$admin);
$reads = array('list','detail','dashboard','settings','users','download','preview','changes');
    if ($action!=='' && !in_array($action,$reads,true)) {
        if ($_SERVER['REQUEST_METHOD']!=='POST') hr_json(array('success'=>false,'msg'=>'请使用 POST 请求'),405);
        $token = isset($_POST['csrf']) && is_string($_POST['csrf']) ? $_POST['csrf'] : '';
        if (!hash_equals(hr_csrf(),$token) && !hash_equals(hr_csrf(floor(time()/43200)-1),$token)) hr_json(array('success'=>false,'msg'=>'页面已过期，请刷新后重试'),403);
    }
    if ($action==='install') {
        if (!$admin) throw new RuntimeException('仅管理员可初始化人力资源模块',403);
        HrSchema::install(); hr_json(array('success'=>true));
    }
    $ready = HrSchema::version()===HrSchema::VERSION && CrmSchema::version()===CrmSchema::VERSION;
    if ($action!=='' && !$ready) hr_json(array('success'=>false,'msg'=>'请管理员先初始化人力资源模块'),503);
    if ($action!=='') {
        switch ($action) {
            case 'list': $data = $service->listing($_GET); break;
            case 'changes': $data = $service->changes($_GET); break;
            case 'detail': $data = $service->detail($_GET['id'] ?? 0); break;
            case 'dashboard': $data = $service->dashboard($_GET['month'] ?? date('Y-m')); break;
            case 'users': $data = $service->users($_GET['q'] ?? ''); break;
            case 'settings': $data = $service->settings(); break;
            case 'saveSettings':
                $input = isset($_POST['settings']) && is_string($_POST['settings']) ? json_decode($_POST['settings'],true) : null;
                if (!is_array($input)) throw new InvalidArgumentException('配置格式不正确');
                $data = $service->settings($input); break;
            case 'save': $data = array('id'=>$service->save($_POST)); break;
            case 'change': $data = $service->change($_POST); break;
            case 'salary': $data = $service->salary($_POST); break;
            case 'upload': $data = array('id'=>$service->upload($_POST,$_FILES['file'] ?? null)); break;
            case 'review': case 'archive': $data = $service->attachment($_POST['id'] ?? 0,$action,$_POST); break;
            case 'preview': case 'download':
                $file = $service->attachment($_GET['id'] ?? 0,$action);
                while (ob_get_level()) ob_end_clean();
                header('Content-Type: ' . ($action==='preview' ? $file['mime'] : 'application/octet-stream'));
                header('Content-Disposition: ' . ($action==='preview' ? 'inline' : 'attachment') . '; filename="hr-document"; filename*=UTF-8\'\'' . rawurlencode($file['filename']));
                header('Content-Length: ' . $file['size']);
                header("Content-Security-Policy: sandbox");
                fpassthru($file['stream']); fclose($file['stream']); exit;
            case 'export':
                $result = $service->listing($_POST,true);
                while (ob_get_level()) ob_end_clean();
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename="employees-' . date('Ymd') . '.csv"');
                $output = fopen('php://output','wb'); fwrite($output,"\xEF\xBB\xBF");
                fputcsv($output,array('员工编号','姓名','部门','岗位','用工类型','状态','入职日期','离职日期','手机号','当前固定月薪','待补资料'));
                foreach ($result['rows'] as $row) {
                    $line = array($row['employee_no'],$row['name'],$row['department'],$row['position'],$row['employment_type'],HrRules::statuses()[$row['status']],
                        $row['hire_date'],$row['leave_date'],$row['phone'],$row['salary']['base'],implode('、',$row['missing_documents']));
                    fputcsv($output,array_map(function($value) { return preg_match('/^[=+@\\-\\t\\r]/u',(string)$value) ? "'" . $value : $value; },$line));
                }
                fclose($output); exit;
            default: hr_json(array('success'=>false,'msg'=>'接口不存在'),404);
        }
        hr_json(array('success'=>true,'data'=>$data));
    }
    $navtitle = '人力资源';
    $hr_bootstrap = json_encode(array('ready'=>$ready,'csrf'=>hr_csrf(),'permissions'=>$service->permissions(),
        'today'=>date('Y-m-d'),'home'=>$_G['siteurl'],'statuses'=>HrRules::statuses()),
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    include template('index');
} catch (Throwable $e) {
    $status = in_array((int)$e->getCode(),array(403,404,409),true) ? (int)$e->getCode() : ($e instanceof InvalidArgumentException ? 422 : 500);
    $message = $e instanceof InvalidArgumentException || get_class($e)==='RuntimeException' ? $e->getMessage() : '人事操作失败，请联系管理员检查日志';
    if ($status===500) error_log('[FilePress HR] ' . $e->getMessage());
    hr_json(array('success'=>false,'msg'=>$message),$status);
}
