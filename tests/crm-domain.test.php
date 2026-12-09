<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('IN_OAOOA', true);
$root = getenv('FILEPRESS_CRM_ROOT') ?: dirname(__DIR__) . '/dzz/crm';
require $root . '/domain.php';
$checks = 0;
function check($value, $label) {
    global $checks;
    ++$checks;
    if (!$value) throw new RuntimeException('FAIL ' . $label);
}
function rejects($callback, $label) {
    try { $callback(); } catch (InvalidArgumentException $e) { check(true, $label); return; }
    check(false, $label);
}
foreach (array('0'=>0, '1'=>100, '0.01'=>1, '10.1'=>1010, '999999999.99'=>99999999999) as $input=>$expected) {
    check(CrmRules::money((string) $input) === $expected, 'exact money ' . $input);
    check(CrmRules::money(CrmRules::decimal($expected)) === $expected, 'money round trip');
}
foreach (array('-1','1.001','1e2','NaN','00.10','1000000000','',array(),1.2,true,"1\n") as $input) {
    rejects(function () use ($input) { CrmRules::money($input); }, 'invalid money');
}
rejects(function () { CrmRules::money('0', false); }, 'zero payment rejected');
foreach (array('-1','1.1',1.2,'1e2','01',array(),true,'9999999999') as $input) {
    rejects(function () use ($input) { CrmRules::integer($input, 'qty'); }, 'invalid integer');
}
check(CrmRules::integer('999999999', 'stock') === 999999999, 'max stock');
check(CrmRules::lineTotal(3, 123) === 369, 'exact line total');
rejects(function () { CrmRules::lineTotal(1000000, CrmRules::MAX_MONEY); }, 'line overflow');
rejects(function () { CrmRules::lineTotal(0, 10); }, 'zero line');
foreach (array('2026-02-29','1999-01-01','2200-01-01','2026-13-01',array()) as $input) {
    rejects(function () use ($input) { CrmRules::date($input); }, 'invalid date');
}
check(CrmRules::date('2028-02-29') === '2028-02-29', 'leap day');
check(CrmRules::date('', false) === '', 'optional date');
check(CrmRules::balance(10000, 4000, 8000) === array('net'=>6000,'remaining'=>0,'refund_due'=>2000), 'return after partial payment');
check(CrmRules::balance(10000, 4000, 1000)['remaining'] === 5000, 'unpaid return reduces debt');
foreach (CrmRules::kinds() as $kind=>$label) {
    check(in_array(CrmRules::direction($kind), array(-1,1), true), 'direction ' . $kind);
}
check(CrmRules::direction('sale_return') === 1 && CrmRules::direction('purchase_return') === -1, 'return stock directions');
rejects(function () { CrmRules::direction('bogus'); }, 'invalid kind');
foreach (array('=1+1','+SUM(A1)','-2','@cmd',"\t=1",'  =2') as $value) {
    check(substr(CrmRules::csv($value), 0, 1) === "'", 'CSV neutralization');
}
check(CrmRules::csv('普通客户') === '普通客户', 'CSV plain text');
check(CrmRules::text('  客户  ', 'name', 20, true) === '客户', 'trim valid utf8');
foreach (array("\x00", "\xFF", str_repeat('a', 21),array()) as $value) {
    rejects(function () use ($value) { CrmRules::text($value,'name',20,true); }, 'invalid text');
}
check(CrmRules::key(str_repeat('a', 20)) === str_repeat('a', 20), 'request key');
rejects(function () { CrmRules::key('short'); }, 'invalid request key');
echo "PASS: $checks CRM domain checks\n";
