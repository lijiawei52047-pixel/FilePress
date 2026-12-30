<?php
// This suite only creates and drops tables with its own random prefix.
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
class DbException extends RuntimeException { public function __construct($message,$code=0,$sql='') { parent::__construct($message,(int)$code); } }
$config = $_config['db'];
$prefix = 'fp_hr_test_' . bin2hex(random_bytes(5)) . '_';
$config[1]['tablepre'] = $prefix;
DB::init('db_driver_mysqli',$config);
require $root . '/dzz/hr/service.php';
require $root . '/dzz/crm/earnings.php';
require $root . '/dzz/finance/service.php';
$checks=0;
function verifyHr($condition,$label) { global $checks; $checks++; if (!$condition) throw new RuntimeException('FAIL: ' . $label); }
function denyHr($callback,$label) {
    try { $callback(); } catch (InvalidArgumentException $e) { verifyHr(true,$label); return; }
    catch (RuntimeException $e) { if (get_class($e)==='RuntimeException') { verifyHr(true,$label); return; } throw $e; }
    verifyHr(false,$label);
}
function employeeInput($number,$extra=array()) {
    return $extra+array('employee_no'=>$number,'name'=>$number,'employment_type'=>'全职','status'=>'trial','hire_date'=>date('Y-m-01'));
}
function salaryInput($hr,$id,$extra=array()) {
    return $extra+array('employee_id'=>$id,'version'=>$hr->detail($id)['employee']['version'],'effective_date'=>date('Y-m-01'),
        'base'=>'5000','probation'=>'4000','position'=>'300','allowance'=>'200','reason'=>'Initial standard');
}
function payrollRow($service,$id) {
    foreach ($service->payrolls(array('month'=>date('Y-m'))) as $row) if ((int)$row['id']===$id) return $row;
    throw new RuntimeException('Missing payroll');
}
try {
    DB::query('CREATE TABLE ' . DB::table('user') . ' (uid int unsigned PRIMARY KEY,username varchar(100) NOT NULL,adminid tinyint NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    DB::query('CREATE TABLE ' . DB::table('user_setting') . ' (uid int unsigned NOT NULL,skey varchar(255) NOT NULL,svalue text NOT NULL,UNIQUE KEY setting(uid,skey)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    foreach (array(1=>'Admin',2=>'Sales',3=>'Finance',4=>'Administration',5=>'Photographer') as $uid=>$name) DB::insert('user',array('uid'=>$uid,'username'=>$name));
    foreach (array(2=>'sales',3=>'finance',4=>'administration',5=>'photographer') as $uid=>$role) FilepressRoles::assign($uid,$role);
    HrSchema::install(); FinanceSchema::install();
    $hr = new HrService(4,false); $finance = new HrService(3,false); $admin = new HrService(1,true);
    denyHr(function(){new HrService(2,false);},'sales denied all HR service access');
    denyHr(function(){new HrService(5,false);},'photographer denied HR');
    denyHr(function(){new CrmEarnings(4,false,true);},'administration cannot enter finance payroll');
    $a = $hr->save(employeeInput('EMP001'));
    $b = $hr->save(employeeInput('EMP002'));
    verifyHr($a!==$b && $hr->listing(array())['total']===2,'multiple employees without accounts');
    verifyHr($hr->detail($a)['employee']['uid']===null,'unlinked account stays SQL NULL');
    denyHr(function()use($hr){$hr->save(employeeInput('EMP001'));},'unique employee number');
    $hr->salary(salaryInput($hr,$a));
    $hr->salary(salaryInput($hr,$b,array('probation'=>'3500')));
    verifyHr($hr->detail($a)['salary']['base']==='4500.00','trial standard includes position and allowance');
    $before = $hr->detail($a)['employee'];
    $hr->change(array('id'=>$a,'version'=>$before['version'],'operation'=>'regularize','date'=>date('Y-m-01'),'reason'=>'Passed probation'));
    verifyHr($hr->detail($a)['salary']['base']==='5500.00','regularization applies regular standard');
    denyHr(function()use($hr,$a,$before){$hr->save(employeeInput('EMP001',array('id'=>$a,'version'=>$before['version'])));},'stale employee changes blocked');
    $ef = new CrmEarnings(3,false,true); $em = new CrmEarnings(1,true,true);
    $pa = $ef->payrollSave(array('employee_id'=>$a,'month'=>date('Y-m')));
    $pb = $ef->payrollSave(array('employee_id'=>$b,'month'=>date('Y-m')));
    verifyHr(payrollRow($ef,$pa)['base']==='5500.00' && payrollRow($ef,$pb)['base']==='4000.00','unlinked employees receive separate payroll standards');
    verifyHr(payrollRow($ef,$pa)['events']===array(),'unlinked staff have no unrelated commissions');
    verifyHr(count($ef->payees(date('Y-m')))>=2,'all employee payees available');
    verifyHr(count($ef->payrolls(array('month'=>date('Y-m'),'employee_id'=>$a)))===1,'employee payroll filters');
    $draft = payrollRow($em,$pa);
    $em->payrollChange(array('id'=>$pa,'version'=>$draft['version'],'operation'=>'approve'));
    $hr->salary(salaryInput($hr,$a,array('base'=>'6000','reason'=>'Correction')));
    $frozen = payrollRow($ef,$pa);
    verifyHr($frozen['base']==='5500.00' && $frozen['salary_snapshot']['salary']['base']==='5500.00','historical payroll and salary snapshot frozen');
    $ef->payrollChange(array('id'=>$pa,'version'=>$frozen['version'],'operation'=>'pay','entry_date'=>date('Y-m-d')));
    $paid = payrollRow($ef,$pa);
    verifyHr($paid['status']==='paid' && DB::result_first('SELECT party FROM %t WHERE id=%d',array('finance_record',$paid['expense_id']))==='EMP001','HR payroll posts a named finance expense');
    $ef->payrollChange(array('id'=>$pa,'version'=>$frozen['version'],'operation'=>'pay','entry_date'=>date('Y-m-d')));
    verifyHr((int)DB::result_first('SELECT COUNT(*) FROM %t',array('finance_record'))===1,'payment retry creates no duplicate expense');
    denyHr(function()use($ef,$a){$ef->payrollSave(array('employee_id'=>$a,'month'=>date('Y-m')));},'approved payroll cannot be regenerated');
    $row = $hr->detail($a)['employee'];
    denyHr(function()use($hr,$row){$hr->save(employeeInput('EMP001',array('id'=>$row['id'],'version'=>$row['version'],'uid'=>2)));},'payroll employee account cannot be relinked');
    $sales = $hr->save(employeeInput('SALES',array('uid'=>2,'status'=>'active')));
    denyHr(function()use($hr){$hr->save(employeeInput('DUP',array('uid'=>2)));},'unique linked login');
    $hr->salary(salaryInput($hr,$sales));
    $ps = $ef->payrollSave(array('owner_uid'=>2,'month'=>date('Y-m')));
    $salesDraft = payrollRow($ef,$ps);
    $same = $ef->payrollSave(array('employee_id'=>$sales,'month'=>date('Y-m'),'version'=>$salesDraft['version']));
    verifyHr($ps===$same,'employee and user payroll paths share the same monthly record');
    denyHr(function()use($ef,$sales){$ef->payrollSave(array('employee_id'=>$sales,'owner_uid'=>5,'month'=>date('Y-m')));},'spoofed employee-account pair denied');
    denyHr(function()use($ef){$ef->salary(array('owner_uid'=>2,'base'=>'100'));},'linked salary source remains HR');
    $row = $hr->detail($b)['employee'];
    $hr->change(array('id'=>$b,'version'=>$row['version'],'operation'=>'notice','date'=>date('Y-m-d'),'reason'=>'Resignation'));
    verifyHr($hr->detail($b)['employee']['status']==='leaving','pending resignation');
    $row = $hr->detail($b)['employee'];
    $hr->change(array('id'=>$b,'version'=>$row['version'],'operation'=>'leave','date'=>date('Y-m-d'),'reason'=>'Completed','handover'=>'1'));
    verifyHr($hr->detail($b)['employee']['status']==='left','employee leaves without destroying payroll');
    verifyHr(payrollRow($ef,$pb)['employee_id']==$b,'left employee payroll retained');
    $settings = $hr->settings();
    $settings['types']=array('兼职');
    denyHr(function()use($hr,$settings){$hr->settings($settings);},'in-use employment types protected');
    $report = $hr->dashboard(date('Y-m'));
    verifyHr($report['counts']['headcount']===2 && $report['counts']['left']===1,'headcount uses active status definitions');
    verifyHr($hr->listing(array('q'=>'EMP001'),true)['total']===1,'filtered employee export');
    verifyHr($hr->changes(array())['total']>=3,'audited employment and salary changes');
    HrSchema::install(); HrSchema::install();
    verifyHr(payrollRow($ef,$pa)['total']==='5500.00','repeat installation preserves payroll');
    echo "PASS: $checks isolated HR and payroll integration checks\n";
} finally {
    $tables=DB::fetch_all('SHOW TABLES LIKE %s',array(addcslashes($prefix,'%_\\') . '%'));
    foreach ($tables as $row) {
        $table=reset($row);
        if (strpos($table,$prefix)!==0) throw new RuntimeException('Unexpected test table');
        DB::query('DROP TABLE `' . str_replace('`','``',$table) . '`');
    }
}
