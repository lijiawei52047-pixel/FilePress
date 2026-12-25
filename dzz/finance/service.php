<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}
require_once __DIR__ . '/domain.php';
require_once __DIR__ . '/schema.php';
require_once dirname(__DIR__, 2) . '/core/function/function_roles.php';

final class FinanceService
{
    private $uid;
    private $admin;
    private $staff;

    public function __construct($uid, $admin)
    {
        $this->uid = (int) $uid;
        $this->admin = (bool) $admin;
        $this->staff = $this->admin || FilepressRoles::role($this->uid) === 'finance';
    }

    public function permissions()
    {
        return array('uid' => $this->uid, 'admin' => $this->admin, 'staff' => $this->staff);
    }

    private function requireStaff()
    {
        if (!$this->staff) {
            throw new RuntimeException('没有财务管理权限', 403);
        }
    }

    private function audit($id, $action, $before, $after)
    {
        DB::insert('finance_audit', array(
            'record_id' => $id, 'actor_uid' => $this->uid, 'action' => $action,
            'before_json' => json_encode($before, JSON_UNESCAPED_UNICODE),
            'after_json' => json_encode($after, JSON_UNESCAPED_UNICODE),
            'created_at' => time()
        ));
    }

    private function transaction($callback)
    {
        DB::query('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
        DB::query('START TRANSACTION');
        try {
            $result = $callback();
            DB::query('COMMIT');
            return $result;
        } catch (Throwable $e) {
            DB::query('ROLLBACK');
            throw $e;
        }
    }

    private function record($id, $lock = false)
    {
        $row = DB::fetch_first('SELECT * FROM %t WHERE id=%d' . ($lock ? ' FOR UPDATE' : ''), array('finance_record', (int) $id));
        if (!$row || !FinanceRules::canRead($row, $this->uid, $this->staff)) {
            throw new RuntimeException('记录不存在或无权访问', 404);
        }
        return $row;
    }

    private function checkVersion($record, $version)
    {
        if ((int) $record['version'] !== (int) $version) {
            throw new RuntimeException('记录已被修改，请刷新后重试', 409);
        }
    }

    private function paid($id)
    {
        return (int) DB::result_first('SELECT COALESCE(SUM(amount_cents),0) FROM %t WHERE source_id=%d AND status=%s', array('finance_record', $id, 'active'));
    }

    private function decorate($row)
    {
        $row['amount'] = FinanceRules::decimal($row['amount_cents']);
        $row['settled_cents'] = isset($row['settled_cents']) ? (int) $row['settled_cents'] : $this->paid($row['id']);
        $row['settled'] = FinanceRules::decimal($row['settled_cents']);
        $row['remaining'] = FinanceRules::decimal(max(0, (int) $row['amount_cents'] - $row['settled_cents']));
        $row['payroll'] = strpos($row['request_key'],'filepress-payroll-') === 0;
        $row['editable'] = !$row['payroll'] && FinanceRules::canEdit($row, $this->uid, $this->staff) && !$row['settled_cents'];
        $row['reviewable'] = $this->staff && ($this->admin || (int) $row['owner_uid'] !== $this->uid);
        unset($row['request_key']);
        return $row;
    }

    private function condition($filter)
    {
        $parts = array('1=1');
        if (!$this->staff || (isset($filter['scope']) && $filter['scope'] === 'my')) {
            $parts[] = DB::format('r.kind=%s AND r.owner_uid=%d', array('reimbursement', $this->uid));
        }
        $kind = isset($filter['kind']) ? $filter['kind'] : '';
        if ($kind !== '') {
            if (!is_string($kind) || !isset(FinanceRules::kinds()[$kind])) {
                throw new InvalidArgumentException('记录类型不正确');
            }
            $parts[] = DB::format('r.kind=%s', array($kind));
        }
        $owner = isset($filter['owner_uid']) ? $filter['owner_uid'] : '';
        if ($owner !== '') {
            $this->requireStaff();
            if (!is_scalar($owner) || !ctype_digit((string) $owner) || (int) $owner < 1) {
                throw new InvalidArgumentException('经办人不正确');
            }
            $parts[] = DB::format('r.owner_uid=%d',array((int) $owner));
        }
        $status = isset($filter['status']) ? $filter['status'] : '';
        if ($status !== '') {
            if (!is_string($status) || !in_array($status, array('active','draft','submitted','approved','rejected','paid','void'), true)) {
                throw new InvalidArgumentException('状态不正确');
            }
            $parts[] = DB::format('r.status=%s', array($status));
        }
        $q = FinanceRules::text(isset($filter['q']) ? $filter['q'] : '', '关键词', 100);
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $parts[] = DB::format('(r.title LIKE %s OR r.party LIKE %s OR r.category LIKE %s)', array($like, $like, $like));
        }
        $start = FinanceRules::date(isset($filter['start']) ? $filter['start'] : '', false);
        $end = FinanceRules::date(isset($filter['end']) ? $filter['end'] : '', false);
        if ($start && $end && $start > $end) {
            throw new InvalidArgumentException('开始日期不能晚于结束日期');
        }
        if ($start) {
            $parts[] = DB::format('r.entry_date >= %s', array($start));
        }
        if ($end) {
            $parts[] = DB::format('r.entry_date <= %s', array($end));
        }
        return implode(' AND ', $parts);
    }

    public function listing($filter, $export = false)
    {
        $where = $this->condition($filter);
        $total = (int) DB::result_first('SELECT COUNT(*) FROM %t r WHERE %i', array('finance_record',$where));
        if ($export && $total > 20000) {
            throw new InvalidArgumentException('单次最多导出 20000 条，请缩小筛选范围');
        }
        $page = max(1, min(1000000, (int) (isset($filter['page']) ? $filter['page'] : 1)));
        $limit = $export ? 20000 : 30;
        $offset = $export ? 0 : ($page - 1) * $limit;
        $sql = 'SELECT r.*,u.username AS owner_name,
            (SELECT COALESCE(SUM(p.amount_cents),0) FROM %t p WHERE p.source_id=r.id AND p.status=%s) AS settled_cents
            FROM %t r LEFT JOIN %t u ON r.owner_uid=u.uid WHERE %i ORDER BY r.entry_date DESC,r.id DESC LIMIT ' . $offset . ',' . $limit;
        $rows = DB::fetch_all($sql, array('finance_record', 'active', 'finance_record', 'user',$where));
        foreach ($rows as &$row) {
            $row = $this->decorate($row);
        }
        unset($row);
        if ($export) {
            $this->audit(0, 'export', array(), array('count' => $total, 'filter' => $filter));
        }
        return array('rows' => $rows, 'total' => $total, 'page_size' => 30);
    }

    public function detail($id)
    {
        $row = $this->record($id);
        $user = DB::fetch_first('SELECT username FROM %t WHERE uid=%d', array('user', $row['owner_uid']));
        $row['owner_name'] = isset($user['username']) ? $user['username'] : '';
        $attachments = DB::fetch_all('SELECT id,filename,size,mime,created_at FROM %t WHERE record_id=%d AND is_deleted=0 ORDER BY id', array('finance_attachment', $id));
        $logs = DB::fetch_all('SELECT a.id,a.action,a.created_at,a.after_json,u.username AS actor_name FROM %t a LEFT JOIN %t u ON a.actor_uid=u.uid WHERE a.record_id=%d ORDER BY a.id DESC LIMIT 100', array('finance_audit', 'user', $id));
        foreach ($logs as &$log) {
            $after = json_decode($log['after_json'],true);
            $log['reason'] = isset($after['reason']) ? $after['reason'] : '';
            unset($log['after_json']);
        }
        unset($log);
        $payments = DB::fetch_all('SELECT id,kind,title,amount_cents,entry_date,status FROM %t WHERE source_id=%d ORDER BY id DESC', array('finance_record', $id));
        foreach ($payments as &$payment) {
            $payment['amount'] = FinanceRules::decimal($payment['amount_cents']);
        }
        return array('record' => $this->decorate($row), 'attachments' => $attachments, 'logs' => $logs, 'payments' => $payments);
    }

    public function save($input)
    {
        $id = (int) (isset($input['id']) ? $input['id'] : 0);
        $kind = isset($input['kind']) && is_string($input['kind']) ? $input['kind'] : '';
        if (!isset(FinanceRules::kinds()[$kind])) {
            throw new InvalidArgumentException('记录类型不正确');
        }
        if ($kind !== 'reimbursement') {
            $this->requireStaff();
        }
        $data = array(
            'kind' => $kind,
            'title' => FinanceRules::text(isset($input['title']) ? $input['title'] : '', '名称', 150, true),
            'party' => FinanceRules::text(isset($input['party']) ? $input['party'] : '', '往来单位', 150),
            'category' => FinanceRules::text(isset($input['category']) ? $input['category'] : '', '类别', 60, true),
            'amount_cents' => FinanceRules::money(isset($input['amount']) ? $input['amount'] : ''),
            'entry_date' => FinanceRules::date(isset($input['entry_date']) ? $input['entry_date'] : ''),
            'due_date' => FinanceRules::date(isset($input['due_date']) ? $input['due_date'] : '', in_array($kind, array('receivable', 'payable'), true)),
            'note' => FinanceRules::text(isset($input['note']) ? $input['note'] : '', '备注', 2000),
            'updated_at' => time()
        );
        return $this->transaction(function () use ($id, $input, $data) {
            if ($id) {
                $old = $this->record($id, true);
                if (strpos((string) $old['request_key'],'filepress-payroll-') === 0) throw new RuntimeException('工资支出由工资结算管理，不可单独修改',403);
                $this->checkVersion($old, isset($input['version']) ? $input['version'] : 0);
                if ($old['kind'] !== $data['kind'] || !FinanceRules::canEdit($old, $this->uid, $this->staff) || $this->paid($id) > 0) {
                    throw new RuntimeException('该记录不可编辑，已结算记录请先作废对应收支', 403);
                }
                $data['version'] = (int) $old['version'] + 1;
                DB::update('finance_record', $data, array('id' => $id));
            } else {
                $key = FinanceRules::key(isset($input['request_key']) ? $input['request_key'] : '');
                if (strpos($key,'filepress-payroll-') === 0) throw new InvalidArgumentException('此提交标识保留给工资结算');
                $existing = DB::fetch_first('SELECT * FROM %t WHERE request_key=%s', array('finance_record', $key));
                if ($existing) {
                    if ((int) $existing['owner_uid'] !== $this->uid || $existing['kind'] !== $data['kind']) {
                        throw new RuntimeException('提交标识已被使用', 409);
                    }
                    foreach (array('kind','title','party','category','amount_cents','entry_date','due_date','note') as $field) {
                        if ((string) $existing[$field] !== (string) $data[$field]) {
                            throw new RuntimeException('同一提交标识的内容已变化，请关闭表单后重新新建',409);
                        }
                    }
                    return (int) $existing['id'];
                }
                $old = array();
                $data['owner_uid'] = $this->uid;
                $data['source_id'] = 0;
                $data['status'] = $data['kind'] === 'reimbursement' ? 'draft' : 'active';
                $data['request_key'] = $key;
                $data['created_at'] = time();
                $id = (int) DB::insert('finance_record', $data, true);
            }
            $this->audit($id, $old ? 'edit' : 'create', $old, $data);
            return $id;
        });
    }

    public function change($id, $action, $version, $reason)
    {
        $reason = FinanceRules::text($reason, '处理说明', 500, in_array($action, array('reject','void'), true));
        return $this->transaction(function () use ($id, $action, $version, $reason) {
            // Lock the parent first on every linked-entry path, including reversals.
            $preview = $this->record($id);
            $parent = (int) $preview['source_id'] ? $this->record($preview['source_id'], true) : null;
            $old = $this->record($id, true);
            if (strpos((string) $old['request_key'],'filepress-payroll-') === 0) throw new RuntimeException('工资支出关联已发放工资，不可单独作废',403);
            $this->checkVersion($old, $version);
            if ($action === 'void') {
                $allowed = $this->staff || ($old['kind'] === 'reimbursement' && (int) $old['owner_uid'] === $this->uid && in_array($old['status'], array('draft','rejected'), true));
                if (!$allowed || in_array($old['status'], array('void','paid'), true) || $this->paid($id) > 0) {
                    throw new RuntimeException('记录不可作废；有付款关联时请先作废关联收支', 403);
                }
                $status = 'void';
            } else {
                $status = FinanceRules::transition($old, $action, $this->uid, $this->staff, $this->admin);
            }
            $update = array('status' => $status, 'version' => (int) $old['version'] + 1, 'updated_at' => time());
            DB::update('finance_record', $update, array('id' => $id));
            $this->audit($id, $action, $old, array_merge($update, array('reason' => $reason)));
            if ($parent) {
                $parentUpdate = array('version' => (int) $parent['version'] + 1, 'updated_at' => time());
                if ($parent['kind'] === 'reimbursement' && $action === 'void') {
                    $parentUpdate['status'] = 'approved';
                }
                DB::update('finance_record', $parentUpdate, array('id' => $parent['id']));
                $this->audit($parent['id'], 'reverse_payment', $parent, array_merge($parentUpdate, array('payment_id' => $id, 'reason' => $reason)));
            }
            return $id;
        });
    }

    public function settle($input)
    {
        $this->requireStaff();
        $id = (int) (isset($input['id']) ? $input['id'] : 0);
        $amount = FinanceRules::money(isset($input['amount']) ? $input['amount'] : '');
        $date = FinanceRules::date(isset($input['entry_date']) ? $input['entry_date'] : '');
        $key = FinanceRules::key(isset($input['request_key']) ? $input['request_key'] : '');
        $note = FinanceRules::text(isset($input['note']) ? $input['note'] : '', '付款备注', 2000);
        if (strpos($key,'filepress-payroll-') === 0) throw new InvalidArgumentException('此提交标识保留给工资结算');
        return $this->transaction(function () use ($id, $input, $amount, $date, $key, $note) {
            $source = $this->record($id, true);
            $existing = DB::fetch_first('SELECT * FROM %t WHERE request_key=%s', array('finance_record', $key));
            if ($existing) {
                if ((int) $existing['source_id'] !== $id || (int) $existing['owner_uid'] !== $this->uid ||
                    (int) $existing['amount_cents'] !== $amount || $existing['entry_date'] !== $date) {
                    throw new RuntimeException('提交标识与原付款不一致', 409);
                }
                return (int) $existing['id'];
            }
            $this->checkVersion($source, isset($input['version']) ? $input['version'] : 0);
            if ((int) $source['source_id'] || !in_array($source['kind'], array('receivable','payable','reimbursement'), true) ||
                ($source['kind'] === 'reimbursement' ? $source['status'] !== 'approved' : $source['status'] !== 'active')) {
                throw new InvalidArgumentException('当前记录不能结算或付款');
            }
            $remaining = (int) $source['amount_cents'] - $this->paid($id);
            if ($amount > $remaining || ($source['kind'] === 'reimbursement' && $amount !== $remaining)) {
                throw new InvalidArgumentException('结算金额不能超过未结金额；报销须一次付清');
            }
            $data = array(
                'kind' => $source['kind'] === 'receivable' ? 'income' : 'expense', 'status' => 'active',
                'title' => $source['title'], 'party' => $source['party'], 'category' => $source['category'],
                'amount_cents' => $amount, 'entry_date' => $date, 'due_date' => '', 'note' => $note,
                'owner_uid' => $this->uid, 'source_id' => $id, 'request_key' => $key,
                'created_at' => time(), 'updated_at' => time()
            );
            $paymentId = (int) DB::insert('finance_record', $data, true);
            $update = array('version' => (int) $source['version'] + 1, 'updated_at' => time());
            if ($source['kind'] === 'reimbursement') {
                $update['status'] = 'paid';
            }
            DB::update('finance_record', $update, array('id' => $id));
            $this->audit($paymentId, 'create_payment', array(), $data);
            $this->audit($id, 'settle', $source, array_merge($update, array('payment_id' => $paymentId, 'amount_cents' => $amount)));
            return $paymentId;
        });
    }

    public function summary($filter)
    {
        $this->requireStaff();
        $where = $this->condition($filter);
        $rows = DB::fetch_all('SELECT r.kind,r.category,COUNT(*) AS count,SUM(r.amount_cents) AS cents
            FROM %t r WHERE %i AND r.status=%s AND r.kind IN (%s,%s) GROUP BY r.kind,r.category ORDER BY r.kind,r.category',
            array('finance_record', $where, 'active', 'income', 'expense'));
        $totals = array('income' => 0, 'expense' => 0, 'receivable' => 0, 'payable' => 0, 'reimbursement' => 0);
        foreach ($rows as &$row) {
            $totals[$row['kind']] += (int) $row['cents'];
            $row['amount'] = FinanceRules::decimal($row['cents']);
        }
        unset($row);
        $open = DB::fetch_all('SELECT r.kind,SUM(r.amount_cents-COALESCE(p.paid,0)) AS cents
            FROM %t r LEFT JOIN (SELECT source_id,SUM(amount_cents) AS paid FROM %t WHERE source_id>0 AND status=%s GROUP BY source_id) p ON p.source_id=r.id
            WHERE %i AND ((r.kind IN (%s,%s) AND r.status=%s) OR (r.kind=%s AND r.status IN (%s,%s)))
            GROUP BY r.kind', array('finance_record','finance_record','active',$where,'receivable','payable','active','reimbursement','submitted','approved'));
        foreach ($open as $row) {
            $totals[$row['kind']] = (int) $row['cents'];
        }
        $totals['net'] = $totals['income'] - $totals['expense'];
        foreach ($totals as &$total) {
            $total = FinanceRules::decimal($total);
        }
        return array('totals' => $totals, 'categories' => $rows);
    }

    public function dashboard($filter)
    {
        $this->requireStaff();
        require_once dirname(__DIR__) . '/crm/dashboard.php';
        return (new CrmDashboard($this->uid,$this->admin,true))->finance($filter);
    }

    public function workbenchList($entity, $filter, $export = false)
    {
        $this->requireStaff();
        require_once dirname(__DIR__) . '/crm/dashboard.php';
        $data = (new CrmDashboard($this->uid,$this->admin,true))->financeList($entity,$filter,$export);
        if ($export) $this->audit(0,'export',array(),array('entity'=>$entity,'filter'=>$filter,'count'=>$data['total']));
        return $data;
    }

    public function roles()
    {
        if (!$this->admin) {
            throw new RuntimeException('仅管理员可管理财务人员', 403);
        }
        return FilepressRoles::members('finance');
    }

    public function owners()
    {
        $this->requireStaff();
        return DB::fetch_all('SELECT DISTINCT r.owner_uid AS uid,u.username FROM %t r LEFT JOIN %t u ON r.owner_uid=u.uid ORDER BY r.owner_uid',array('finance_record','user'));
    }

    public function users($q)
    {
        if (!$this->admin) {
            throw new RuntimeException('没有人员管理权限', 403);
        }
        $q = FinanceRules::text($q, '用户名', 80);
        return DB::fetch_all('SELECT uid,username FROM %t WHERE username LIKE %s ORDER BY uid LIMIT 30', array('user','%' . addcslashes($q, '%_\\') . '%'));
    }

    public function role($uid, $grant)
    {
        if (!$this->admin || (int) $uid < 1) {
            throw new RuntimeException('没有人员管理权限', 403);
        }
        return $this->transaction(function () use ($uid, $grant) {
            if (!DB::result_first('SELECT uid FROM %t WHERE uid=%d', array('user', $uid))) {
                throw new InvalidArgumentException('用户不存在');
            }
            $old = DB::fetch_first('SELECT * FROM %t WHERE uid=%d FOR UPDATE', array('finance_role', $uid));
            $previousRole = FilepressRoles::role($uid);
            if ($grant && !$old) {
                DB::insert('finance_role', array('uid' => $uid,'created_by' => $this->uid,'created_at' => time()));
            } elseif (!$grant && $old) {
                DB::delete('finance_role', array('uid' => $uid));
            }
            if ($grant || $previousRole === 'finance') {
                FilepressRoles::assign($uid, $grant ? 'finance' : 'none');
            }
            $this->audit(0, $grant ? 'grant_role' : 'revoke_role', $old, array('uid' => (int) $uid));
            return true;
        });
    }

    private function storage()
    {
        global $_G;
        $root = realpath(DZZ_ROOT);
        $configured = isset($_G['config']['finance']['private_dir']) ? $_G['config']['finance']['private_dir'] : '';
        $directory = $configured ? $configured : dirname($root) . DIRECTORY_SEPARATOR . basename($root) . '-private' . DIRECTORY_SEPARATOR . 'finance';
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('无法创建站点目录外的财务附件目录，请检查权限');
        }
        $real = realpath($directory);
        $normalizedRoot = strtolower(str_replace('\\', '/', $root)) . '/';
        $normalizedReal = strtolower(str_replace('\\', '/', $real)) . '/';
        if (!$real || strpos($normalizedReal, $normalizedRoot) === 0) {
            throw new RuntimeException('财务附件目录必须位于站点目录之外');
        }
        return $real;
    }

    private function attachmentEditable($row)
    {
        if ($row['kind'] === 'reimbursement') {
            return FinanceRules::canEdit($row, $this->uid, $this->staff);
        }
        return $this->staff && $row['status'] === 'active';
    }

    public function upload($id, $file)
    {
        $preview = $this->record($id);
        if (!$this->attachmentEditable($preview)) {
            throw new RuntimeException('当前记录不能添加附件', 403);
        }
        if (!is_array($file) || !isset($file['error'],$file['tmp_name'],$file['name']) || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new InvalidArgumentException('上传失败，请检查 PHP 上传大小限制');
        }
        $size = filesize($file['tmp_name']);
        if ($size < 1 || $size > 10 * 1024 * 1024) {
            throw new InvalidArgumentException('单个附件须大于零且不超过 10MB');
        }
        $name = FinanceRules::text(basename(str_replace('\\','/', $file['name'])), '文件名', 200, true);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = array('jpg' => 'image/jpeg','jpeg' => 'image/jpeg','png' => 'image/png','webp' => 'image/webp','pdf' => 'application/pdf');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime) {
            throw new InvalidArgumentException('仅允许内容匹配的 JPG、PNG、WebP 图片或 PDF');
        }
        $token = bin2hex(random_bytes(24));
        $path = $this->storage() . DIRECTORY_SEPARATOR . $token . '.bin';
        if (!move_uploaded_file($file['tmp_name'], $path)) {
            throw new RuntimeException('附件保存失败');
        }
        try {
            return $this->transaction(function () use ($id,$name,$mime,$size,$token) {
                $record = $this->record($id, true);
                if (!$this->attachmentEditable($record)) {
                    throw new RuntimeException('记录状态已变化，附件未保存', 409);
                }
                if ((int) DB::result_first('SELECT COUNT(*) FROM %t WHERE record_id=%d AND is_deleted=0', array('finance_attachment',$id)) >= 10) {
                    throw new InvalidArgumentException('每条记录最多 10 个有效附件');
                }
                $attachmentId = (int) DB::insert('finance_attachment', array(
                    'record_id' => $id,'upload_uid' => $this->uid,'filename' => $name,'mime' => $mime,
                    'size' => $size,'token' => $token,'created_at' => time()
                ), true);
                DB::update('finance_record', array('version' => (int) $record['version'] + 1,'updated_at' => time()), array('id' => $id));
                $this->audit($id, 'upload_attachment', array(), array('attachment_id' => $attachmentId,'filename' => $name));
                return $attachmentId;
            });
        } catch (Throwable $e) {
            if (is_file($path)) {
                unlink($path);
            }
            throw $e;
        }
    }

    public function download($id)
    {
        $file = DB::fetch_first('SELECT * FROM %t WHERE id=%d AND is_deleted=0', array('finance_attachment', $id));
        if (!$file) {
            throw new RuntimeException('附件不存在', 404);
        }
        $this->record($file['record_id']);
        if (!preg_match('/^[a-f0-9]{48}$/D', $file['token'])) {
            throw new RuntimeException('附件标识无效');
        }
        $path = $this->storage() . DIRECTORY_SEPARATOR . $file['token'] . '.bin';
        if (!is_file($path)) {
            throw new RuntimeException('附件文件缺失', 404);
        }
        $this->audit($file['record_id'], 'download_attachment', array(), array('attachment_id' => (int) $id));
        return array('path' => $path,'filename' => $file['filename'],'size' => filesize($path));
    }

    public function removeAttachment($id)
    {
        return $this->transaction(function () use ($id) {
            $file = DB::fetch_first('SELECT * FROM %t WHERE id=%d AND is_deleted=0', array('finance_attachment', $id));
            if (!$file) {
                throw new RuntimeException('附件不存在', 404);
            }
            $record = $this->record($file['record_id'], true);
            if (!$this->attachmentEditable($record)) {
                throw new RuntimeException('当前记录不能移除附件', 403);
            }
            DB::update('finance_attachment', array('is_deleted' => 1), array('id' => $id));
            DB::update('finance_record', array('version' => (int) $record['version'] + 1,'updated_at' => time()), array('id' => $record['id']));
            $this->audit($record['id'], 'remove_attachment', array('attachment_id' => (int) $id,'filename' => $file['filename']), array());
            return true;
        });
    }
}
