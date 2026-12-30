<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
require_once __DIR__ . '/service.php';
require_once dirname(__DIR__) . '/hr/payroll.php';

final class CrmEarnings
{
    private $uid;
    private $admin;
    private $manager;
    private $finance;

    public function __construct($uid, $admin, $finance = false)
    {
        $this->uid = (int) $uid;
        $this->admin = (bool) $admin;
        $role = FilepressRoles::role($uid);
        $this->manager = $admin || ($finance && $role === 'finance');
        $this->finance = $finance && $this->manager;
        if (!$uid || (!$this->manager && $role !== 'sales')) throw new RuntimeException('无权访问业绩或工资',403);
    }

    private function manage($adminOnly = false)
    {
        if (!$this->finance || ($adminOnly && !$this->admin)) throw new RuntimeException('请到财务模块处理，提成规则与审核仅限管理员',403);
    }

    private function transaction($callback)
    {
        DB::query('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
        DB::query('START TRANSACTION');
        try { $result = $callback(); DB::query('COMMIT'); return $result; }
        catch (Throwable $e) { DB::query('ROLLBACK'); throw $e; }
    }

    private function audit($entity, $id, $action, $data)
    {
        DB::insert('crm_audit',array('entity'=>$entity,'entity_id'=>$id,'action'=>$action,'actor_uid'=>$this->uid,
            'before_json'=>'{}','after_json'=>json_encode($data,JSON_UNESCAPED_UNICODE),'created_at'=>time()));
    }

    public static function month($month)
    {
        if (!is_string($month) || !preg_match('/^(20[0-9]{2}|21[0-9]{2})-(0[1-9]|1[0-2])$/D',$month)) throw new InvalidArgumentException('请选择有效月份');
        if ($month > date('Y-m')) throw new InvalidArgumentException('不能结算未来月份');
        return $month;
    }

    public function people()
    {
        if (!$this->manager) return DB::fetch_all('SELECT uid,username FROM %t WHERE uid=%d',array('user',$this->uid));
        $result = array();
        $owners = array_map('intval',array_column(array_merge(
            DB::fetch_all('SELECT DISTINCT owner_uid FROM %t',array('crm_order')),
            DB::fetch_all('SELECT DISTINCT owner_uid FROM %t',array('crm_payroll'))),'owner_uid'));
        foreach (DB::fetch_all('SELECT uid,username,adminid FROM %t ORDER BY uid',array('user')) as $row) {
            $uid = (int) $row['uid'];
            if (FilepressRoles::role($uid) === 'sales' || $uid === $this->uid ||
                in_array($uid,$owners,true)) {
                $row['base'] = CrmRules::decimal((int) DB::result_first('SELECT base_cents FROM %t WHERE owner_uid=%d',array('crm_salary',$uid)));
                $result[] = $row;
            }
        }
        return $result;
    }

    public function rule($input = null)
    {
        if ($input !== null) {
            $this->manage(true);
            $rule = CrmCommission::rule($input['commission_mode'] ?? '',$input['commission_percent'] ?? '',true);
            return $this->transaction(function () use ($rule) {
                foreach ($rule as $key=>$value) DB::insert('crm_meta',array('name'=>$key,'value'=>(string) $value),false,true);
                $this->audit('rule',0,'commission_rule',$rule);
                return $rule;
            });
        }
        $this->manage();
        return array('commission_mode'=>DB::result_first('SELECT value FROM %t WHERE name=%s',array('crm_meta','commission_mode')) ?: 'none',
            'commission_percent'=>CrmRules::decimal((int) DB::result_first('SELECT value FROM %t WHERE name=%s',array('crm_meta','commission_rate'))));
    }

    public function salary($input)
    {
        $this->manage();
        $uid = CrmRules::integer($input['owner_uid'] ?? 0,'销售人员',4294967295,1);
        if (!DB::result_first('SELECT uid FROM %t WHERE uid=%d',array('user',$uid))) throw new InvalidArgumentException('用户不存在');
        if (HrPayroll::ready() && DB::result_first('SELECT id FROM %t WHERE uid=%d',array('hr_employee',$uid))) {
            throw new InvalidArgumentException('该员工的工资标准请在人力资源的薪酬档案中维护');
        }
        $base = CrmRules::money($input['base'] ?? '');
        return $this->transaction(function () use ($uid,$base) {
            DB::insert('crm_salary',array('owner_uid'=>$uid,'base_cents'=>$base,'updated_by'=>$this->uid,'updated_at'=>time()),false,true);
            $this->audit('salary',$uid,'salary',array('base_cents'=>$base));
            return $uid;
        });
    }

    public function report($filter)
    {
        $month = self::month($filter['month'] ?? date('Y-m'));
        $period = CrmRules::period($filter);
        $owner = $this->manager ? CrmRules::integer($filter['owner_uid'] ?? 0,'销售人员',4294967295) : $this->uid;
        $where = $owner ? DB::format('o.owner_uid=%d',array($owner)) : '1=1';
        if (!$this->manager) $where .= ' AND o.owner_confirmed=1';
        $start = strtotime($period['start']); $end = strtotime($period['end'] . ' +1 day');
        $where .= DB::format(" AND (o.entry_date BETWEEN %s AND %s OR EXISTS(SELECT 1 FROM %t ce WHERE ce.order_id=o.id AND ce.created_at>=%d AND ce.created_at<%d)
            OR EXISTS(SELECT 1 FROM %t cp WHERE cp.order_id=o.id AND cp.status='active' AND cp.confirmed=1 AND cp.entry_date BETWEEN %s AND %s))",
            array($period['start'],$period['end'],'crm_commission_event',$start,$end,'crm_payment',$period['start'],$period['end']));
        $orders = DB::fetch_all("SELECT o.*,u.username AS owner_name FROM %t o LEFT JOIN %t u ON u.uid=o.owner_uid
            WHERE o.kind='sale' AND o.status='posted' AND %i ORDER BY o.id DESC",array('crm_order','user',$where));
        $lineMap = array(); $eventMap = array(); $receiptMap = array();
        foreach (DB::fetch_all("SELECT l.* FROM %t l JOIN %t o ON o.id=l.order_id WHERE o.kind='sale' AND o.status='posted' AND %i",array('crm_order_line','crm_order',$where)) as $line) $lineMap[$line['order_id']][] = $line;
        foreach (DB::fetch_all("SELECT e.order_id,SUM(e.delta_cents) amount,SUM(GREATEST(e.delta_cents,0)) positive,SUM(LEAST(e.delta_cents,0)) negative FROM %t e JOIN %t o ON o.id=e.order_id WHERE e.created_at>=%d AND e.created_at<%d AND %i GROUP BY e.order_id",
            array('crm_commission_event','crm_order',$start,$end,$where)) as $event) $eventMap[$event['order_id']] = $event;
        foreach (DB::fetch_all("SELECT p.order_id,SUM(CASE WHEN p.direction='normal' THEN p.amount_cents ELSE -CAST(p.amount_cents AS SIGNED) END) amount FROM %t p JOIN %t o ON o.id=p.order_id
            WHERE p.status='active' AND p.confirmed=1 AND p.entry_date BETWEEN %s AND %s AND %i GROUP BY p.order_id",
            array('crm_payment','crm_order',$period['start'],$period['end'],$where)) as $receipt) $receiptMap[$receipt['order_id']] = (int) $receipt['amount'];
        $rows = array(); $team = array();
        foreach ($orders as $order) {
            $lines = $lineMap[$order['id']] ?? array();
            $totals = CrmCommission::totals($order,$lines);
            $uid = (int) $order['owner_uid'];
            if (!isset($team[$uid])) $team[$uid] = array('owner_uid'=>$uid,'owner_name'=>$order['owner_name'],'sales'=>0,'receipts'=>0,'profit'=>0,'expected'=>0,'eligible'=>0,'adjustment'=>0,'pending'=>0);
            $salesMonth = $order['entry_date'] >= $period['start'] && $order['entry_date'] <= $period['end'];
            $event = $eventMap[$order['id']] ?? array('amount'=>0,'positive'=>0,'negative'=>0);
            $released = (int) $event['amount'];
            $receipts = $receiptMap[$order['id']] ?? 0;
            if ($salesMonth) {
                $team[$uid]['sales'] += (int) $order['total_cents'] - (int) $order['returned_cents'];
                $team[$uid]['profit'] += $order['commission_ready'] ? $totals['profit'] : 0;
                $team[$uid]['expected'] += $order['commission_ready'] ? $totals['expected'] : 0;
                if (!$order['commission_ready'] || !$order['owner_confirmed']) ++$team[$uid]['pending'];
            }
            $team[$uid]['receipts'] += $receipts;
            $team[$uid]['eligible'] += (int) $event['positive'];
            $team[$uid]['adjustment'] += (int) $event['negative'];
            if (!$salesMonth && !isset($eventMap[$order['id']]) && !$receipts) continue;
            $row = array('id'=>$order['id'],'owner_uid'=>$uid,'owner_name'=>$order['owner_name'],'entry_date'=>$order['entry_date'],
                'party_name'=>$order['party_name'],'sales'=>CrmRules::decimal((int) $order['total_cents']-(int) $order['returned_cents']),
                'expected'=>$order['commission_ready'] ? CrmRules::decimal($totals['expected']) : null,
                'profit'=>$order['commission_ready'] ? CrmRules::decimal($totals['profit']) : null,
                'eligible'=>CrmRules::decimal($totals['eligible']),'released'=>CrmRules::decimal($released),
                'paid'=>CrmRules::decimal($order['paid_cents']),'ready'=>(bool) ($order['commission_ready'] && $order['owner_confirmed']));
            if (!$this->finance) {
                if (!$order['owner_confirmed']) continue;
                unset($row['profit']);
            }
            $rows[] = $row;
        }
        foreach ($this->people() as $person) {
            $uid = (int) $person['uid'];
            if ($owner && $uid !== $owner) continue;
            if (!isset($team[$uid])) $team[$uid] = array('owner_uid'=>$uid,'owner_name'=>$person['username'],'sales'=>0,'receipts'=>0,'profit'=>0,'expected'=>0,'eligible'=>0,'adjustment'=>0,'pending'=>0);
        }
        foreach ($team as &$item) {
            foreach (array('sales','receipts','profit','expected','eligible','adjustment') as $field) $item[$field] = CrmRules::decimal($item[$field]);
            if (!$this->finance) unset($item['profit']);
        }
        return array('rows'=>$rows,'team'=>array_values($team));
    }

    public function commissions($filter, $export = false)
    {
        $period = CrmRules::period($filter);
        $owner = $this->manager ? CrmRules::integer($filter['owner_uid'] ?? 0,'销售人员',4294967295) : $this->uid;
        $scope = $owner ? DB::format('o.owner_uid=%d',array($owner)) : '1=1';
        $where = DB::format("o.kind='sale' AND o.status='posted' AND o.owner_confirmed=1 AND o.entry_date BETWEEN %s AND %s AND %i",
            array($period['start'],$period['end'],$scope));
        $orders = DB::fetch_all('SELECT o.*,u.username owner_name FROM %t o LEFT JOIN %t u ON u.uid=o.owner_uid WHERE %i ORDER BY o.id DESC',
            array('crm_order','user',$where));
        $lines = array(); $events = array();
        foreach (DB::fetch_all('SELECT l.* FROM %t l JOIN %t o ON o.id=l.order_id WHERE %i',array('crm_order_line','crm_order',$where)) as $line) {
            $lines[$line['order_id']][] = $line;
        }
        foreach (DB::fetch_all("SELECT e.order_id,
            SUM(CASE WHEN pe.event_id IS NULL THEN e.delta_cents ELSE 0 END) available,
            SUM(CASE WHEN p.status='approved' THEN e.delta_cents ELSE 0 END) approved,
            SUM(CASE WHEN p.status='paid' THEN e.delta_cents ELSE 0 END) paid,
            SUM(LEAST(e.delta_cents,0)) adjustment
            FROM %t e JOIN %t o ON o.id=e.order_id LEFT JOIN %t pe ON pe.event_id=e.id LEFT JOIN %t p ON p.id=pe.payroll_id
            WHERE %i GROUP BY e.order_id",array('crm_commission_event','crm_order','crm_payroll_event','crm_payroll',$where)) as $event) {
            $events[$event['order_id']] = $event;
        }
        $totals = array('expected'=>0,'available'=>0,'approved'=>0,'paid'=>0,'adjustment'=>0);
        $rows = array(); $pending = 0;
        $bucket = CrmRules::choice($filter['bucket'] ?? '',array('','expected','available','approved','paid'),'提成状态');
        foreach ($orders as $order) {
            $event = $events[$order['id']] ?? array('available'=>0,'approved'=>0,'paid'=>0,'adjustment'=>0);
            $calculated = CrmCommission::totals($order,$lines[$order['id']] ?? array());
            $values = array('expected'=>$order['commission_ready'] ? max(0,$calculated['expected']-$calculated['eligible']) : 0);
            foreach (array('available','approved','paid','adjustment') as $key) $values[$key] = (int) $event[$key];
            foreach ($totals as $key=>$_) $totals[$key] += $values[$key];
            if (!$order['commission_ready']) ++$pending;
            if ($bucket && !$values[$bucket]) continue;
            $rules = array();
            foreach ($lines[$order['id']] ?? array() as $line) {
                $rules[] = array('sku'=>$line['sku'],'name'=>$line['name'],'mode'=>$line['commission_mode'],
                    'percent'=>CrmRules::decimal($line['commission_rate']));
            }
            $row = array('id'=>$order['id'],'entry_date'=>$order['entry_date'],'owner_name'=>$order['owner_name'],'party_name'=>$order['party_name'],
                'sales'=>CrmRules::decimal((int) $order['total_cents']-(int) $order['returned_cents']),
                'total'=>$order['commission_ready'] ? CrmRules::decimal($calculated['expected']) : null,'rules'=>$rules);
            foreach ($values as $key=>$value) $row[$key] = CrmRules::decimal($value);
            $rows[] = $row;
        }
        foreach ($totals as &$value) $value = CrmRules::decimal($value);
        unset($value);
        $page = CrmRules::integer($filter['page'] ?? 1,'页码',1000000,1);
        if ($export && count($rows) > 20000) throw new InvalidArgumentException('单次最多导出 20000 条，请缩小筛选范围');
        return array('totals'=>$totals,'pending'=>$pending,'rows'=>$export ? $rows : array_slice($rows,($page-1)*30,30),'total'=>count($rows),'period'=>$period);
    }

    private function events($uid, $month)
    {
        return DB::fetch_all('SELECT e.id,e.order_id,e.delta_cents,e.created_at FROM %t e LEFT JOIN %t p ON p.event_id=e.id
            WHERE e.owner_uid=%d AND e.created_at<%d AND p.event_id IS NULL ORDER BY e.id FOR UPDATE',
            array('crm_commission_event','crm_payroll_event',$uid,strtotime($month . '-01 +1 month')));
    }

    public function payees($month)
    {
        $this->manage();
        $month = self::month($month);
        $rows = array(); $linked = array();
        if (HrPayroll::ready()) {
            foreach (DB::fetch_all('SELECT id,uid,name,employee_no FROM %t ORDER BY id',array('hr_employee')) as $employee) {
                $recipient = HrPayroll::recipient((int)$employee['id'],0,$month);
                $rows[] = array('key'=>'e' . $employee['id'],'employee_id'=>$employee['id'],'uid'=>(int)$employee['uid'],
                    'username'=>$employee['name'] . ' · ' . $employee['employee_no'],'base'=>$recipient['base'],
                    'salary_snapshot'=>$recipient['salary_snapshot']);
                if ($employee['uid']) $linked[] = (int)$employee['uid'];
            }
        }
        foreach ($this->people() as $person) {
            if (!in_array((int)$person['uid'],$linked,true)) $rows[] = array('key'=>'u' . $person['uid'],'employee_id'=>0,
                'uid'=>(int)$person['uid'],'username'=>$person['username'],'base'=>$person['base']);
        }
        return $rows;
    }

    public function payrolls($filter)
    {
        $owner = $this->manager ? CrmRules::integer($filter['owner_uid'] ?? 0,'销售人员',4294967295) : $this->uid;
        $month = self::month($filter['month'] ?? date('Y-m'));
        $where = $owner ? DB::format('p.owner_uid=%d',array($owner)) : '1=1';
        if ($this->manager && !empty($filter['employee_id'])) $where .= DB::format(' AND p.employee_id=%d',array(CrmRules::integer($filter['employee_id'],'员工编号',4294967295,1)));
        if (!empty($filter['status'])) $where .= DB::format(' AND p.status=%s',array(CrmRules::choice($filter['status'],array('draft','approved','paid'),'工资状态')));
        if (empty($filter['all_months']) || $filter['all_months'] !== '1' || !$this->finance) $where .= DB::format(' AND p.month=%s',array($month));
        if ($this->finance && ($filter['status'] ?? '') === 'paid' && isset($filter['start'],$filter['end'])) {
            $period = CrmRules::period($filter);
            $where .= DB::format(' AND EXISTS(SELECT 1 FROM %t r WHERE r.id=p.expense_id AND r.entry_date BETWEEN %s AND %s)',
                array('finance_record',$period['start'],$period['end']));
        }
        if (!$this->manager) $where .= " AND p.status IN ('approved','paid')";
        $rows = DB::fetch_all("SELECT p.*,COALESCE(NULLIF(p.payee_name,''),u.username) AS owner_name FROM %t p LEFT JOIN %t u ON u.uid=p.owner_uid WHERE %i ORDER BY p.id DESC",
            array('crm_payroll','user',$where));
        foreach ($rows as &$row) {
            foreach (array('base','bonus','supplement','deduction','commission','total') as $field) $row[$field] = CrmRules::decimal($row[$field . '_cents']);
            $row['events'] = json_decode($row['snapshot'],true);
            $row['salary_snapshot'] = $row['salary_snapshot'] ? json_decode($row['salary_snapshot'],true) : null;
            unset($row['snapshot']);
        }
        return $rows;
    }

    public function payrollSave($input)
    {
        $this->manage();
        $uid = CrmRules::integer($input['owner_uid'] ?? 0,'工资人员',4294967295);
        $employeeId = CrmRules::integer($input['employee_id'] ?? 0,'员工编号',4294967295);
        if (!$uid && !$employeeId) throw new InvalidArgumentException('请选择工资人员');
        $month = self::month($input['month'] ?? '');
        $values = array();
        foreach (array('bonus','supplement','deduction') as $field) $values[$field . '_cents'] = CrmRules::money($input[$field] ?? '0');
        $values['note'] = CrmRules::text($input['note'] ?? '','结算备注',2000);
        return $this->transaction(function () use ($input,$uid,$employeeId,$month,$values) {
            $recipient = HrPayroll::recipient($employeeId,$uid,$month,true);
            if ($recipient) $uid = $recipient['owner_uid'];
            if ($uid && !DB::result_first('SELECT uid FROM %t WHERE uid=%d',array('user',$uid))) throw new InvalidArgumentException('用户不存在');
            if ($uid) {
                DB::query('INSERT IGNORE INTO %t (owner_uid,base_cents,updated_by,updated_at) VALUES (%d,0,%d,%d)',array('crm_salary',$uid,$this->uid,time()));
                $salary = DB::fetch_first('SELECT * FROM %t WHERE owner_uid=%d FOR UPDATE',array('crm_salary',$uid));
            } else $salary = array('base_cents'=>0);
            $key = $recipient ? $recipient['payee_key'] : 'u' . $uid;
            $old = DB::fetch_first('SELECT * FROM %t WHERE payee_key=%s AND month=%s FOR UPDATE',array('crm_payroll',$key,$month));
            if ($old && $old['status'] !== 'draft') throw new RuntimeException('已审核结算不可修改',409);
            if ($old && (int) ($input['version'] ?? 0) !== (int) $old['version']) throw new RuntimeException('草稿已变化，请刷新',409);
            $events = $uid ? $this->events($uid,$month) : array();
            $values['base_cents'] = CrmRules::money($input['base'] ?? ($recipient ? $recipient['base'] : CrmRules::decimal($salary['base_cents'])));
            if ($recipient) $values['employee_id'] = $recipient['employee_id'];
            $values['payee_key'] = $key;
            $values['payee_name'] = $recipient ? $recipient['payee_name'] : (string)DB::result_first('SELECT username FROM %t WHERE uid=%d',array('user',$uid));
            if ($recipient) $values['salary_snapshot'] = json_encode($recipient['salary_snapshot'],JSON_UNESCAPED_UNICODE);
            $values['commission_cents'] = array_sum(array_column($events,'delta_cents'));
            $values['total_cents'] = $values['base_cents'] + $values['bonus_cents'] + $values['supplement_cents'] - $values['deduction_cents'] + $values['commission_cents'];
            if (abs($values['total_cents']) > CrmRules::MAX_MONEY) throw new InvalidArgumentException('工资总额超限');
            $values['snapshot'] = json_encode($events,JSON_UNESCAPED_UNICODE);
            $values['updated_at'] = time();
            if ($old) {
                $id = (int) $old['id'];
                $values['version'] = (int) $old['version'] + 1;
                DB::update('crm_payroll',$values,array('id'=>$id));
            } else {
                $id = (int) DB::insert('crm_payroll',$values + array('owner_uid'=>$uid,'month'=>$month,'created_by'=>$this->uid,'created_at'=>time()),true);
            }
            $this->audit('payroll',$id,'payroll_save',$values);
            return $id;
        });
    }

    public function payrollChange($input)
    {
        $action = CrmRules::choice($input['operation'] ?? '',array('approve','pay'),'结算操作');
        $this->manage($action === 'approve');
        $id = CrmRules::integer($input['id'] ?? 0,'结算编号',4294967295,1);
        return $this->transaction(function () use ($input,$action,$id) {
            $preview = DB::fetch_first('SELECT * FROM %t WHERE id=%d',array('crm_payroll',$id));
            if (!$preview) throw new RuntimeException('结算单不存在',404);
            DB::fetch_first('SELECT * FROM %t WHERE owner_uid=%d FOR UPDATE',array('crm_salary',$preview['owner_uid']));
            $row = DB::fetch_first('SELECT * FROM %t WHERE id=%d FOR UPDATE',array('crm_payroll',$id));
            if (($action === 'pay' && $row['status'] === 'paid') || ($action === 'approve' && $row['status'] === 'approved')) return $id;
            if ((int) ($input['version'] ?? 0) !== (int) $row['version']) throw new RuntimeException('结算单已变化，请刷新',409);
            $update = array('version'=>(int) $row['version']+1,'updated_at'=>time());
            if ($action === 'approve') {
                if ($row['status'] !== 'draft') throw new RuntimeException('只能审核草稿',409);
                if ((int) $row['total_cents'] < 0) throw new RuntimeException('负数工资暂不审核；可调整补发，或保留未结提成在后续月份抵扣',409);
                $events = $row['owner_uid'] ? $this->events($row['owner_uid'],$row['month']) : array();
                if (json_encode($events,JSON_UNESCAPED_UNICODE) !== $row['snapshot']) throw new RuntimeException('提成已变化，请重新生成草稿后核对',409);
                foreach ($events as $event) DB::insert('crm_payroll_event',array('event_id'=>$event['id'],'payroll_id'=>$id));
                $update += array('status'=>'approved','approved_by'=>$this->uid,'approved_at'=>time());
            } else {
                if ($row['status'] !== 'approved') throw new RuntimeException('请先由管理员审核',409);
                if ((int) $row['total_cents'] < 0) throw new RuntimeException('负数结算请通过后续月份补发抵扣，不能登记工资发放',409);
                require_once dirname(__DIR__) . '/finance/schema.php';
                if (FinanceSchema::version() !== FinanceSchema::VERSION) throw new RuntimeException('请先初始化财务模块');
                $date = CrmRules::date($input['entry_date'] ?? date('Y-m-d'));
                if ($date > date('Y-m-d')) throw new InvalidArgumentException('实际发薪日期不能晚于今天');
                $expense = 0;
                if ((int) $row['total_cents'] > 0) {
                    $expense = (int) DB::insert('finance_record',array('kind'=>'expense','status'=>'active',
                        'title'=>$row['month'] . ' 工资 #' . $id,'party'=>$row['payee_name'] ?: (string) DB::result_first('SELECT username FROM %t WHERE uid=%d',array('user',$row['owner_uid'])),
                        'category'=>'工资','amount_cents'=>$row['total_cents'],'entry_date'=>$date,'due_date'=>'','note'=>$row['note'],
                        'owner_uid'=>$this->uid,'source_id'=>0,'request_key'=>'filepress-payroll-' . $id,'created_at'=>time(),'updated_at'=>time()),true);
                    DB::insert('finance_audit',array('record_id'=>$expense,'actor_uid'=>$this->uid,'action'=>'payroll_payment',
                        'before_json'=>'{}','after_json'=>json_encode(array('payroll_id'=>$id)),'created_at'=>time()));
                }
                $update += array('status'=>'paid','paid_at'=>time(),'expense_id'=>$expense);
            }
            DB::update('crm_payroll',$update,array('id'=>$id));
            $this->audit('payroll',$id,'payroll_' . $action,$update);
            return $id;
        });
    }

    public function qualify($input)
    {
        $this->manage(true);
        $id = CrmRules::integer($input['id'] ?? 0,'订单编号',4294967295,1);
        $uid = CrmRules::integer($input['owner_uid'] ?? 0,'归属销售',4294967295,1);
        $costs = json_decode($input['lines'] ?? '[]',true);
        if (!is_array($costs)) throw new InvalidArgumentException('成本明细格式错误');
        return $this->transaction(function () use ($input,$id,$uid,$costs) {
            $order = DB::fetch_first('SELECT * FROM %t WHERE id=%d FOR UPDATE',array('crm_order',$id));
            if (!$order || $order['kind'] !== 'sale' || $order['status'] !== 'posted' || ($order['commission_ready'] && $order['owner_confirmed'])) throw new RuntimeException('仅待核定历史销售单可核定',409);
            if (!DB::result_first('SELECT uid FROM %t WHERE uid=%d',array('user',$uid)) || (FilepressRoles::role($uid) !== 'sales' && (int) $order['owner_uid'] !== $uid)) throw new InvalidArgumentException('请选择销售人员或原单历史归属人员');
            if ((int) ($input['version'] ?? 0) !== (int) $order['version']) throw new RuntimeException('订单已变化',409);
            $lines = DB::fetch_all('SELECT * FROM %t WHERE order_id=%d ORDER BY id',array('crm_order_line',$id));
            if (count($costs) !== count($lines)) throw new InvalidArgumentException('请核对每行成本及提成规则');
            foreach ($lines as $index=>$line) {
                $data = $costs[$index];
                if ((int) ($data['id'] ?? 0) !== (int) $line['id']) throw new InvalidArgumentException('商品明细不匹配');
                $rule = CrmCommission::rule($data['commission_mode'] ?? '',$data['commission_percent'] ?? '',true);
                DB::update('crm_order_line',$rule + array('cost_cents'=>CrmRules::money($data['cost'] ?? '')),array('id'=>$line['id']));
            }
            DB::update('crm_order',array('owner_uid'=>$uid,'owner_confirmed'=>1,'commission_ready'=>1,'version'=>(int) $order['version']+1),array('id'=>$id));
            DB::query("UPDATE %t SET owner_uid=%d,owner_confirmed=1 WHERE source_id=%d AND kind='sale_return'",array('crm_order',$uid,$id));
            CrmCommission::sync($id);
            $this->audit('order',$id,'qualify',array('owner_uid'=>$uid,'lines'=>$costs,'previous_owner'=>$order['owner_uid']));
            return $id;
        });
    }

    public function history($filter)
    {
        $this->manage(true);
        $page = CrmRules::integer($filter['page'] ?? 1,'页码',1000000,1);
        $where = "kind='sale' AND status='posted' AND (commission_ready=0 OR owner_confirmed=0)";
        return array('total'=>(int) DB::result_first('SELECT COUNT(*) FROM %t WHERE %i',array('crm_order',$where)),
            'rows'=>DB::fetch_all('SELECT id,party_name,owner_uid,entry_date,version FROM %t WHERE %i ORDER BY id DESC LIMIT ' . (($page-1)*30) . ',30',array('crm_order',$where)));
    }

    public function export($filter)
    {
        $type = CrmRules::choice($filter['type'] ?? '',array('team','orders','payroll','commissions'),'导出类型');
        if ($type === 'commissions') {
            $rows = $this->commissions($filter,true)['rows'];
            $columns = array('id'=>'订单编号','entry_date'=>'原单日期','owner_name'=>'销售人员','party_name'=>'客户',
                'sales'=>'当前净销售额','total'=>'预计总提成','expected'=>'预计提成（未达结算）','available'=>'可结算提成',
                'approved'=>'已结算待发放','paid'=>'已发放提成','adjustment'=>'累计退货冲回');
        } elseif ($type === 'payroll') {
            $rows = $this->payrolls($filter);
            $columns = array('owner_name'=>'销售人员','month'=>'月份','status'=>'状态','base'=>'底薪','commission'=>'提成','bonus'=>'奖金','supplement'=>'补发','deduction'=>'扣款','total'=>'应发工资','expense_id'=>'财务支出编号');
        } else {
            $report = $this->report($filter);
            $rows = $type === 'team' ? $report['team'] : $report['rows'];
            $columns = $type === 'team'
                ? array('owner_name'=>'销售人员','sales'=>'期间原单净销售额（扣累计退货）','receipts'=>'本期确认净回款','profit'=>'期间原单毛利润','expected'=>'期间原单预计提成','eligible'=>'本期提成增加','adjustment'=>'本期提成冲回','pending'=>'待核定订单数')
                : array('id'=>'订单编号','owner_name'=>'销售人员','entry_date'=>'业务日期','party_name'=>'客户','sales'=>'当前净销售额','profit'=>'当前毛利润','expected'=>'预计提成','eligible'=>'累计达标提成','released'=>'本期提成变动','paid'=>'累计确认净回款','ready'=>'已核定');
            if (!$this->finance) unset($columns['profit']);
        }
        if (count($rows) > 20000) throw new InvalidArgumentException('单次最多导出 20000 条，请缩小筛选范围');
        $this->audit('export',0,'earnings_export',array('filter'=>$filter,'count'=>count($rows)));
        return array('columns'=>$columns,'rows'=>$rows);
    }
}
