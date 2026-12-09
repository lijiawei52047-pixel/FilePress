<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('IN_OAOOA',true);
require dirname(__DIR__) . '/dzz/finance/domain.php';
$checks = 0;
function verify($condition, $label) {
    global $checks;
    ++$checks;
    if (!$condition) throw new RuntimeException('FAIL: ' . $label);
}
function rejects($callback, $label) {
    try { $callback(); } catch (InvalidArgumentException $e) { verify(true,$label); return; }
    verify(false,$label);
}
foreach (array('0.01'=>1,'1'=>100,'1.2'=>120,'1.23'=>123,'999999999.99'=>99999999999) as $value=>$cents) {
    verify(FinanceRules::money((string) $value) === $cents,'exact cents ' . $value);
    verify(FinanceRules::money(FinanceRules::decimal($cents)) === $cents,'round trip ' . $value);
}
foreach (array('0','0.00','-1','+1','01','1.001','1e3','1,000','1000000000','NaN','',array(),1.2) as $bad) {
    rejects(function () use ($bad) { FinanceRules::money($bad); },'bad money');
}
verify(FinanceRules::decimal(-123) === '-1.23','negative summary');
verify(FinanceRules::date('2028-02-29') === '2028-02-29','leap date');
verify(FinanceRules::date('',false) === '','optional date');
foreach (array('2026-02-29','2026-13-01','1999-01-01','2200-01-01','2026-1-01',array()) as $bad) {
    rejects(function () use ($bad) { FinanceRules::date($bad); },'bad date');
}
rejects(function () { FinanceRules::text("\x00test",'name',30); },'NUL rejected');
rejects(function () { FinanceRules::text('','name',30,true); },'required text');
verify(FinanceRules::text('中文','name',2) === '中文','UTF8 length');
verify(FinanceRules::text("O'Reilly 100%_\\",'name',50) === "O'Reilly 100%_\\",'SQL punctuation remains data');
foreach (array('=1+1','+SUM(1)','-2','@cmd',"\t=1"," \r=1","  =HYPERLINK(\"x\")") as $value) {
    verify(substr(FinanceRules::csv($value),0,1) === "'",'CSV formula guard');
}
verify(FinanceRules::csv('普通名称') === '普通名称','CSV plain text');
verify(FinanceRules::key(str_repeat('a',40)) === str_repeat('a',40),'idempotency key');
rejects(function () { FinanceRules::key('../x'); },'bad key');
$row = array('owner_uid'=>10,'source_id'=>0,'kind'=>'reimbursement','status'=>'draft');
verify(FinanceRules::canRead($row,10,false),'owner reads');
verify(!FinanceRules::canRead($row,11,false),'other cannot read');
verify(FinanceRules::canRead($row,11,true),'staff reads');
verify(FinanceRules::canEdit($row,10,false),'owner edits draft');
verify(!FinanceRules::canEdit($row,11,true),'staff cannot alter another applicant draft');
verify(FinanceRules::transition($row,'submit',10,false,false) === 'submitted','owner submits');
rejects(function () use ($row) { FinanceRules::transition($row,'submit',11,true,false); },'other cannot submit');
$row['status'] = 'submitted';
verify(!FinanceRules::canEdit($row,10,false),'submitted immutable');
verify(FinanceRules::transition($row,'withdraw',10,false,false) === 'draft','owner withdraws');
verify(FinanceRules::transition($row,'approve',11,true,false) === 'approved','finance reviews');
rejects(function () use ($row) { FinanceRules::transition($row,'approve',10,true,false); },'staff cannot self approve');
verify(FinanceRules::transition($row,'approve',10,true,true) === 'approved','administrator can handle sole-user deployment');
rejects(function () use ($row) { FinanceRules::transition($row,'approve',11,false,false); },'ordinary reviewer blocked');
$row['kind'] = 'income';
$row['status'] = 'active';
verify(!FinanceRules::canRead($row,10,false),'ordinary user cannot read ledger');
verify(!FinanceRules::canEdit($row,10,false),'ordinary user cannot edit ledger');
verify(FinanceRules::canEdit($row,11,true),'staff edits direct ledger');
$row['source_id'] = 5;
verify(!FinanceRules::canEdit($row,11,true),'linked entry immutable');
echo "PASS: $checks finance domain checks\n";
