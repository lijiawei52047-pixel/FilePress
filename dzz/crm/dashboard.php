<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
require_once __DIR__ . '/earnings.php';

final class CrmDashboard
{
    private $uid;
    private $admin;
    private $finance;

    public function __construct($uid, $admin, $finance = false)
    {
        $permissions = (new CrmService($uid,$admin,$finance))->permissions();
        if (!$permissions['staff'] || ($finance && !$permissions['finance'])) throw new RuntimeException('没有工作台权限',403);
        $this->uid = (int) $uid;
        $this->admin = (bool) $admin;
        $this->finance = (bool) $finance;
    }

    private function scope($filter, $alias = 'o')
    {
        $owner = $this->admin || $this->finance ? CrmRules::integer($filter['owner_uid'] ?? 0,'销售人员',4294967295) : $this->uid;
        return $owner ? DB::format($alias . '.owner_confirmed=1 AND ' . $alias . '.owner_uid=%d',array($owner)) : '1=1';
    }

    public function sales($filter)
    {
        $period = CrmRules::period($filter);
        $scope = $this->scope($filter);
        $metrics = DB::fetch_first("SELECT
            COALESCE(SUM(CASE WHEN o.status='posted' AND o.kind='sale' THEN o.total_cents WHEN o.status='posted' AND o.kind='sale_return' THEN -CAST(o.total_cents AS SIGNED) ELSE 0 END),0) sales,
            SUM(o.status='posted' AND o.kind='sale') orders
            FROM %t o WHERE o.kind IN ('sale','sale_return') AND o.entry_date BETWEEN %s AND %s AND %i",
            array('crm_order',$period['start'],$period['end'],$scope));
        $receipts = DB::result_first("SELECT COALESCE(SUM(CASE WHEN p.direction='normal' THEN p.amount_cents ELSE -CAST(p.amount_cents AS SIGNED) END),0)
            FROM %t p JOIN %t o ON o.id=p.order_id WHERE o.kind='sale' AND p.status='active' AND p.confirmed=1 AND p.entry_date BETWEEN %s AND %s AND %i",
            array('crm_payment','crm_order',$period['start'],$period['end'],$scope));
        $open = DB::fetch_first("SELECT
            COALESCE(SUM(CASE WHEN o.status='posted' THEN GREATEST(0,CAST(o.total_cents AS SIGNED)-CAST(o.returned_cents AS SIGNED)-CAST(o.paid_cents AS SIGNED)) ELSE 0 END),0) receivable,
            SUM(o.status='draft') drafts,
            SUM(o.status='posted' AND o.due_date<>'' AND o.due_date<%s AND CAST(o.total_cents AS SIGNED)-CAST(o.returned_cents AS SIGNED)>CAST(o.paid_cents AS SIGNED)) overdue
            FROM %t o WHERE o.kind='sale' AND o.status IN ('draft','posted') AND %i",array(date('Y-m-d'),'crm_order',$scope));
        $partyScope = $this->scope($filter,'r');
        $customers = DB::fetch_first("SELECT COUNT(*) customers,SUM(r.next_date=%s) today,SUM(r.next_date<>'' AND r.next_date<%s) overdue
            FROM %t r WHERE r.kind='customer' AND r.active=1 AND %i",array(date('Y-m-d'),date('Y-m-d'),'crm_party',$partyScope));
        $commission = (new CrmEarnings($this->uid,$this->admin,$this->finance))->commissions($filter);
        $service = new CrmService($this->uid,$this->admin);
        $listFilter = array_merge($filter,$period);
        $recent = $service->listing('orders',$listFilter)['rows'];
        $followups = $service->listing('parties',array_merge($filter,array('kind'=>'customer','overdue'=>'1')))['rows'];
        $activities = DB::fetch_all("SELECT f.id,f.content,f.created_at,r.name party_name,r.id party_id FROM %t f JOIN %t r ON r.id=f.party_id
            WHERE r.kind='customer' AND %i ORDER BY f.id DESC LIMIT 6",array('crm_followup','crm_party',$partyScope));
        $lowStock = $service->listing('products',array('warning'=>'1'));
        return array('period'=>$period,'metrics'=>array('sales'=>CrmRules::decimal($metrics['sales']),'orders'=>(int) $metrics['orders'],
                'receipts'=>CrmRules::decimal($receipts),'receivable'=>CrmRules::decimal($open['receivable'])),
            'commissions'=>$commission['totals'],'commission_pending'=>$commission['pending'],
            'counts'=>array('customers'=>(int) $customers['customers'],'today'=>(int) $customers['today'],'followups'=>(int) $customers['overdue'],
                'drafts'=>(int) $open['drafts'],'overdue'=>(int) $open['overdue'],'low_stock'=>$lowStock['total']),
            'recent'=>array_slice($recent,0,8),'followups'=>array_slice($followups,0,6),'activities'=>$activities,
            'stock'=>array_slice($lowStock['rows'],0,5),'trend'=>$this->trend($period,$scope));
    }

    private function trend($period, $scope)
    {
        $start = date('Y-m-01',strtotime(substr($period['end'],0,7) . '-01 -5 months'));
        $rows = array();
        for ($i=0;$i<6;++$i) {
            $month = date('Y-m',strtotime($start . " +$i months"));
            $rows[$month] = array('month'=>$month,'sales'=>0,'receipts'=>0,'commission'=>0);
        }
        foreach (DB::fetch_all("SELECT LEFT(o.entry_date,7) month,SUM(CASE WHEN o.kind='sale' THEN o.total_cents ELSE -CAST(o.total_cents AS SIGNED) END) amount
            FROM %t o WHERE o.status='posted' AND o.kind IN ('sale','sale_return') AND o.entry_date BETWEEN %s AND %s AND %i GROUP BY month",
            array('crm_order',$start,$period['end'],$scope)) as $row) $rows[$row['month']]['sales'] = (int) $row['amount'];
        foreach (DB::fetch_all("SELECT LEFT(p.entry_date,7) month,SUM(CASE WHEN p.direction='normal' THEN p.amount_cents ELSE -CAST(p.amount_cents AS SIGNED) END) amount
            FROM %t p JOIN %t o ON o.id=p.order_id WHERE o.kind='sale' AND p.status='active' AND p.confirmed=1 AND p.entry_date BETWEEN %s AND %s AND %i GROUP BY month",
            array('crm_payment','crm_order',$start,$period['end'],$scope)) as $row) $rows[$row['month']]['receipts'] = (int) $row['amount'];
        foreach (DB::fetch_all("SELECT LEFT(FROM_UNIXTIME(e.created_at),7) month,SUM(e.delta_cents) amount
            FROM %t e JOIN %t o ON o.id=e.order_id WHERE o.kind='sale' AND e.created_at>=%d AND e.created_at<%d AND %i GROUP BY month",
            array('crm_commission_event','crm_order',strtotime($start),strtotime($period['end'] . ' +1 day'),$scope)) as $row) {
            if (isset($rows[$row['month']])) $rows[$row['month']]['commission'] = (int) $row['amount'];
        }
        foreach ($rows as &$row) foreach (array('sales','receipts','commission') as $key) $row[$key] = CrmRules::decimal($row[$key]);
        return array_values($rows);
    }

    public function financeList($entity, $filter, $export = false)
    {
        if (!$this->finance) throw new RuntimeException('没有财务明细权限',403);
        $entity = CrmRules::choice($entity,array('cashflow','balances'),'财务明细');
        $period = CrmRules::period($filter);
        $crmReady = CrmSchema::version() === CrmSchema::VERSION;
        $rows = array();
        if ($entity === 'cashflow') {
            foreach (DB::fetch_all("SELECT * FROM %t WHERE status='active' AND kind IN ('income','expense')",array('finance_record')) as $row) {
                $rows[] = array('id'=>$row['id'],'source'=>'ledger','title'=>$row['title'],'party'=>$row['party'],'kind'=>$row['kind'],
                    'entry_date'=>$row['entry_date'],'amount_cents'=>(int) $row['amount_cents'],'due_date'=>'');
            }
            if ($crmReady) foreach (DB::fetch_all("SELECT p.*,o.kind order_kind,o.party_name FROM %t p JOIN %t o ON o.id=p.order_id
                WHERE p.status='active' AND p.confirmed=1 AND o.kind IN ('sale','purchase')",array('crm_payment','crm_order')) as $row) {
                $income = ($row['order_kind'] === 'sale') !== ($row['direction'] === 'refund');
                $rows[] = array('id'=>$row['order_id'],'payment_id'=>$row['id'],'source'=>'business','title'=>'CRM-' . str_pad($row['order_id'],6,'0',STR_PAD_LEFT),
                    'party'=>$row['party_name'],'kind'=>$income ? 'income' : 'expense','entry_date'=>$row['entry_date'],
                    'amount_cents'=>(int) $row['amount_cents'],'due_date'=>'');
            }
        } else {
            foreach (DB::fetch_all("SELECT r.*,r.amount_cents-COALESCE(p.paid,0) remaining FROM %t r LEFT JOIN
                (SELECT source_id,SUM(amount_cents) paid FROM %t WHERE status='active' AND source_id>0 GROUP BY source_id) p ON p.source_id=r.id
                WHERE r.status='active' AND r.kind IN ('receivable','payable')",array('finance_record','finance_record')) as $row) {
                $rows[] = array('id'=>$row['id'],'source'=>'ledger','title'=>$row['title'],'party'=>$row['party'],'kind'=>$row['kind'],
                    'entry_date'=>$row['entry_date'],'due_date'=>$row['due_date'],'amount_cents'=>max(0,(int) $row['remaining']));
            }
            if ($crmReady) foreach (DB::fetch_all("SELECT * FROM %t WHERE status='posted' AND kind IN ('sale','purchase')",array('crm_order')) as $row) {
                $balance = CrmRules::balance($row['total_cents'],$row['returned_cents'],$row['paid_cents']);
                foreach (array('remaining','refund_due') as $key) {
                    $kind = $key === 'remaining' ? ($row['kind'] === 'sale' ? 'receivable' : 'payable') :
                        ($row['kind'] === 'sale' ? 'customer_refund' : 'supplier_refund');
                    $rows[] = array('id'=>$row['id'],'source'=>'business','title'=>'CRM-' . str_pad($row['id'],6,'0',STR_PAD_LEFT),
                        'party'=>$row['party_name'],'kind'=>$kind,'entry_date'=>$row['entry_date'],'due_date'=>$row['due_date'],'amount_cents'=>$balance[$key]);
                }
            }
        }
        $kind = CrmRules::choice($filter['kind'] ?? '',array('','income','expense','receivable','payable','customer_refund','supplier_refund'),'款项类型');
        $q = CrmRules::text($filter['q'] ?? '','关键词',100);
        $age = CrmRules::choice($filter['age_bucket'] ?? '',array('','undated','current','30','60','90','older'),'账龄');
        $rows = array_values(array_filter($rows,function ($row) use ($entity,$filter,$period,$kind,$q,$age) {
            if (!$row['amount_cents'] || ($kind && $row['kind'] !== $kind)) return false;
            if ($entity === 'cashflow' && empty($filter['all_time']) && ($row['entry_date'] < $period['start'] || $row['entry_date'] > $period['end'])) return false;
            if ($q && mb_stripos($row['title'] . ' ' . $row['party'],$q,0,'UTF-8') === false) return false;
            if ($age) {
                $days = $row['due_date'] ? (int) floor((strtotime(date('Y-m-d'))-strtotime($row['due_date']))/86400) : 0;
                $bucket = !$row['due_date'] ? 'undated' : ($days <= 0 ? 'current' : ($days <= 30 ? '30' : ($days <= 60 ? '60' : ($days <= 90 ? '90' : 'older'))));
                if ($bucket !== $age) return false;
            }
            return true;
        }));
        usort($rows,function ($a,$b) { return strcmp($b['entry_date'],$a['entry_date']) ?: $b['id'] <=> $a['id']; });
        $totals = array('income'=>0,'expense'=>0,'receivable'=>0,'payable'=>0,'customer_refund'=>0,'supplier_refund'=>0);
        foreach ($rows as &$row) {
            $totals[$row['kind']] += $row['amount_cents']; $row['amount'] = CrmRules::decimal($row['amount_cents']);
        }
        unset($row);
        foreach ($totals as &$amount) $amount = CrmRules::decimal($amount);
        $total = count($rows);
        if ($export && $total > 20000) throw new InvalidArgumentException('单次最多导出 20000 条，请缩小筛选范围');
        $page = CrmRules::integer($filter['page'] ?? 1,'页码',1000000,1);
        return array('rows'=>$export ? $rows : array_slice($rows,($page-1)*30,30),'total'=>$total,'totals'=>$totals);
    }

    public function finance($filter)
    {
        if (!$this->finance) throw new RuntimeException('没有财务工作台权限',403);
        $period = CrmRules::period($filter);
        $cash = array('income'=>0,'expense'=>0,'balance'=>0);
        $trend = array();
        $trendStart = date('Y-m-01',strtotime(substr($period['end'],0,7) . '-01 -5 months'));
        for ($i=0;$i<6;++$i) {
            $month = date('Y-m',strtotime($trendStart . " +$i months"));
            $trend[$month] = array('month'=>$month,'income'=>0,'expense'=>0);
        }
        foreach (DB::fetch_all("SELECT kind,entry_date,SUM(amount_cents) amount FROM %t WHERE status='active' AND kind IN ('income','expense') GROUP BY kind,entry_date",array('finance_record')) as $row) {
            $amount = (int) $row['amount'];
            $cash['balance'] += $row['kind'] === 'income' ? $amount : -$amount;
            if ($row['entry_date'] >= $period['start'] && $row['entry_date'] <= $period['end']) $cash[$row['kind']] += $amount;
            $month = substr($row['entry_date'],0,7);
            if (isset($trend[$month]) && $row['entry_date'] <= $period['end']) $trend[$month][$row['kind']] += $amount;
        }
        $crmReady = CrmSchema::version() === CrmSchema::VERSION;
        $open = array('receivable'=>0,'payable'=>0,'customer_refund'=>0,'supplier_refund'=>0,'overdue'=>0);
        $todos = array('payments'=>0,'refunds'=>0,'purchases'=>0,'payroll_drafts'=>0,'payroll_approved'=>0,'reimbursements'=>0);
        $payroll = array('draft'=>'0.00','approved'=>'0.00','paid'=>'0.00');
        $team = array(); $recent = array(); $suppliers = 0;
        $ageing = array();
        foreach (array('undated'=>'未约定到期日','current'=>'未逾期','30'=>'逾期 1–30 天','60'=>'逾期 31–60 天','90'=>'逾期 61–90 天','older'=>'逾期 90 天以上') as $key=>$label) {
            $ageing[$key] = array('key'=>$key,'label'=>$label,'amount'=>0,'count'=>0);
        }
        $addAge = function ($due, $amount) use (&$ageing,&$open) {
            if ($amount <= 0) return;
            $days = $due ? (int) floor((strtotime(date('Y-m-d'))-strtotime($due))/86400) : 0;
            $bucket = !$due ? 'undated' : ($days <= 0 ? 'current' : ($days <= 30 ? '30' : ($days <= 60 ? '60' : ($days <= 90 ? '90' : 'older'))));
            $ageing[$bucket]['amount'] += $amount; ++$ageing[$bucket]['count'];
            if ($due && $days > 0) $open['overdue'] += $amount;
        };
        foreach (DB::fetch_all("SELECT r.*,r.amount_cents-COALESCE(p.paid,0) remaining FROM %t r LEFT JOIN
            (SELECT source_id,SUM(amount_cents) paid FROM %t WHERE status='active' AND source_id>0 GROUP BY source_id) p ON p.source_id=r.id
            WHERE r.kind IN ('receivable','payable') AND r.status='active'",array('finance_record','finance_record')) as $row) {
            $amount = max(0,(int) $row['remaining']); $open[$row['kind']] += $amount;
            if ($row['kind'] === 'receivable') $addAge($row['due_date'],$amount);
        }
        $todos['reimbursements'] = (int) DB::result_first("SELECT COUNT(*) FROM %t WHERE kind='reimbursement' AND status='submitted' AND %i",
            array('finance_record',$this->admin ? '1=1' : DB::format('owner_uid<>%d',array($this->uid))));
        if ($crmReady) {
            foreach (DB::fetch_all("SELECT o.kind,p.direction,p.entry_date,SUM(p.amount_cents) amount FROM %t p JOIN %t o ON o.id=p.order_id
                WHERE p.status='active' AND p.confirmed=1 AND o.kind IN ('sale','purchase') GROUP BY o.kind,p.direction,p.entry_date",
                array('crm_payment','crm_order')) as $row) {
                $income = ($row['kind'] === 'sale') !== ($row['direction'] === 'refund');
                $kind = $income ? 'income' : 'expense'; $amount = (int) $row['amount'];
                $cash['balance'] += $income ? $amount : -$amount;
                if ($row['entry_date'] >= $period['start'] && $row['entry_date'] <= $period['end']) $cash[$kind] += $amount;
                $month = substr($row['entry_date'],0,7);
                if (isset($trend[$month]) && $row['entry_date'] <= $period['end']) $trend[$month][$kind] += $amount;
            }
            foreach (DB::fetch_all("SELECT * FROM %t WHERE status='posted' AND kind IN ('sale','purchase')",array('crm_order')) as $order) {
                $balance = CrmRules::balance($order['total_cents'],$order['returned_cents'],$order['paid_cents']);
                $sale = $order['kind'] === 'sale';
                $open[$sale ? 'receivable' : 'payable'] += $balance['remaining'];
                $open[$sale ? 'customer_refund' : 'supplier_refund'] += $balance['refund_due'];
                if ($balance['refund_due']) ++$todos['refunds'];
                if ($sale) $addAge($order['due_date'],$balance['remaining']);
            }
            $todos['payments'] = (int) DB::result_first("SELECT COUNT(*) FROM %t WHERE status='active' AND confirmed=0",array('crm_payment'));
            $todos['purchases'] = (int) DB::result_first("SELECT COUNT(*) FROM %t WHERE status='draft' AND kind IN ('purchase','purchase_return')",array('crm_order'));
            $suppliers = (int) DB::result_first("SELECT COUNT(*) FROM %t WHERE kind='supplier' AND active=1",array('crm_party'));
            foreach (DB::fetch_all("SELECT status,COUNT(*) count,SUM(total_cents) amount FROM %t WHERE status IN ('draft','approved') GROUP BY status",array('crm_payroll')) as $row) {
                $payroll[$row['status']] = CrmRules::decimal($row['amount']);
                $todos[$row['status'] === 'draft' ? 'payroll_drafts' : 'payroll_approved'] = (int) $row['count'];
            }
            $payroll['paid'] = CrmRules::decimal(DB::result_first("SELECT COALESCE(SUM(p.total_cents),0) FROM %t p LEFT JOIN %t r ON r.id=p.expense_id
                WHERE p.status='paid' AND r.entry_date BETWEEN %s AND %s",array('crm_payroll','finance_record',$period['start'],$period['end'])));
            $team = (new CrmEarnings($this->uid,$this->admin,true))->report(array_merge($filter,$period))['team'];
            usort($team,function ($a,$b) { return (int) str_replace('.','',$b['sales']) <=> (int) str_replace('.','',$a['sales']); });
            $recent = (new CrmService($this->uid,$this->admin,true))->listing('orders',array('kind'=>'procurement','status'=>'draft'))['rows'];
        }
        $cash['net'] = $cash['income']-$cash['expense'];
        foreach ($cash as &$value) $value = CrmRules::decimal($value);
        foreach ($open as &$value) $value = CrmRules::decimal($value);
        foreach ($ageing as &$row) $row['amount'] = CrmRules::decimal($row['amount']);
        foreach ($trend as &$row) foreach (array('income','expense') as $key) $row[$key] = CrmRules::decimal($row[$key]);
        return array('period'=>$period,'cash'=>$cash,'open'=>$open,'todos'=>$todos,'payroll'=>$payroll,'team'=>$team,
            'ageing'=>array_values($ageing),'trend'=>array_values($trend),'recent'=>array_slice($recent,0,6),'suppliers'=>$suppliers,'crm_ready'=>$crmReady);
    }
}
