<?php
if (PHP_SAPI !== 'cli') exit;
define('IN_OAOOA',true);
require dirname(__DIR__) . '/dzz/crm/domain.php';
require dirname(__DIR__) . '/dzz/crm/commission.php';
$checks = 0;
function same($actual,$expected,$label) {
    global $checks;
    ++$checks;
    if ($actual !== $expected) throw new RuntimeException($label . ': ' . $actual . ' != ' . $expected);
}
for ($i=0;$i<3000;++$i) {
    $value = random_int(0,1000000000); $denominator = random_int(1,1000000000); $numerator = random_int(0,$denominator);
    $product = $value * $numerator;
    same(CrmCommission::prorate($value,$numerator,$denominator),intdiv($product,$denominator) + (($product % $denominator)*2 >= $denominator ? 1 : 0),'integer proportional rounding');
}
same(CrmCommission::prorate(99999999999,99999999998,99999999999),99999999998,'maximum money no overflow');
same(CrmCommission::prorate(99999999999,1,99999999999),1,'small numerator at money limit');
same(CrmCommission::prorate(99999999999,99999999999,99999999999),99999999999,'full money limit');
same(CrmCommission::prorate(15,1,2),8,'half up');
same(CrmCommission::prorate(5,10,0),0,'zero denominator');
same(CrmCommission::prorate(15,3,2),15,'overpayment capped');
$order = array('total_cents'=>20000,'returned_cents'=>0,'paid_cents'=>20000);
$lines = array(
    array('quantity'=>1,'returned_qty'=>0,'price_cents'=>10000,'cost_cents'=>6000,'commission_mode'=>'profit','commission_rate'=>1000),
    array('quantity'=>1,'returned_qty'=>0,'price_cents'=>10000,'cost_cents'=>12000,'commission_mode'=>'revenue','commission_rate'=>1000));
$totals = CrmCommission::totals($order,$lines);
same($totals['profit'],2000,'loss included in actual profit');
same($totals['expected'],400,'losing revenue line earns zero and does not offset positive commission');
same($totals['eligible'],400,'full collection');
echo "PASS: $checks commission arithmetic checks\n";
