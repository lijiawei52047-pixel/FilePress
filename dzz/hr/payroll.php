<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
require_once __DIR__ . '/service.php';

final class HrPayroll
{
    public static function ready() { return HrSchema::version()===HrSchema::VERSION; }
    public static function recipient($employeeId,$uid,$month,$lock=false)
    {
        $employeeId = CrmRules::integer($employeeId,'员工编号',4294967295);
        if (!self::ready()) {
            if ($employeeId) throw new RuntimeException('人事档案尚未初始化',409);
            return null;
        }
        $employee = $employeeId
            ? DB::fetch_first('SELECT * FROM %t WHERE id=%d' . ($lock ? ' FOR UPDATE' : ''),array('hr_employee',$employeeId))
            : ($uid ? DB::fetch_first('SELECT * FROM %t WHERE uid=%d' . ($lock ? ' FOR UPDATE' : ''),array('hr_employee',$uid)) : null);
        if (!$employee) {
            if ($employeeId) throw new InvalidArgumentException('员工档案不存在');
            return null;
        }
        if ($uid && (int)$employee['uid']!==$uid) throw new InvalidArgumentException('员工与关联账号不匹配');
        $start = $month . '-01'; $end = date('Y-m-t',strtotime($start));
        $employment = DB::fetch_first("SELECT * FROM %t WHERE employee_id=%d AND hire_date<=%s AND (leave_date='' OR leave_date>=%s) ORDER BY id DESC LIMIT 1",
            array('hr_employment',$employee['id'],$end,$start));
        $date = $employment && $employment['leave_date']!=='' ? min($end,$employment['leave_date']) : $end;
        $salary = $employment ? HrService::salaryAt($employee,$date) : array('base'=>'0.00','base_cents'=>0,'standard'=>null,'effective_date'=>'','trial'=>false);
        return array('employee_id'=>(int)$employee['id'],'owner_uid'=>(int)$employee['uid'],
            'payee_key'=>$employee['uid'] ? 'u' . $employee['uid'] : 'e' . $employee['id'],
            'payee_name'=>$employee['name'],'base'=>$salary['base'],
            'salary_snapshot'=>array('employee_no'=>$employee['employee_no'],'name'=>$employee['name'],'department'=>$employee['department'],
                'position'=>$employee['position'],'employment_type'=>$employee['employment_type'],'employment'=>$employment,
                'salary'=>$salary,'as_of'=>$date));
    }
}
