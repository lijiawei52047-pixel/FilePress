<?php
if (!defined('IN_OAOOA')) exit('Access Denied');

final class CrmCommission
{
    public static function rule($mode, $rate, $default = false)
    {
        $mode = CrmRules::choice($mode, $default ? array('none','revenue','profit') : array('default','none','revenue','profit'), '提成方式');
        $rate = CrmRules::money($rate);
        if ($rate > 10000) throw new InvalidArgumentException('提成比例不能超过 100%');
        return array('commission_mode'=>$mode,'commission_rate'=>$rate);
    }

    // Integer quotient/remainder avoids overflowing a cents * cents product.
    public static function prorate($value, $numerator, $denominator)
    {
        if (!$denominator) return 0;
        $numerator = min($denominator, max(0, $numerator));
        $whole = intdiv($value, $denominator) * $numerator;
        $remainder = $value % $denominator;
        $result = 0; $carry = 0;
        for ($bit = 1 << 36; $bit > 0; $bit >>= 1) {
            $result *= 2; $carry *= 2;
            if ($numerator & $bit) $carry += $remainder;
            $result += intdiv($carry, $denominator);
            $carry %= $denominator;
        }
        return $whole + $result + ($carry * 2 >= $denominator ? 1 : 0);
    }

    public static function totals($order, $lines)
    {
        $expected = 0; $profit = 0;
        foreach ($lines as $line) {
            $quantity = (int) $line['quantity'] - (int) $line['returned_qty'];
            $revenue = $quantity * (int) $line['price_cents'];
            $margin = $revenue - $quantity * (int) $line['cost_cents'];
            $profit += $margin;
            $base = $margin < 0 ? 0 : ($line['commission_mode'] === 'profit' ? $margin : ($line['commission_mode'] === 'revenue' ? $revenue : 0));
            $expected += self::prorate($base, (int) $line['commission_rate'], 10000);
        }
        $net = max(0, (int) $order['total_cents'] - (int) $order['returned_cents']);
        return array('expected'=>$expected, 'profit'=>$profit, 'eligible'=>self::prorate($expected, (int) $order['paid_cents'], $net));
    }

    public static function snapshot($orderId)
    {
        $settings = array_column(DB::fetch_all("SELECT name,value FROM %t WHERE name IN ('commission_mode','commission_rate')",array('crm_meta')),'value','name');
        $mode = $settings['commission_mode'] ?? 'none';
        $rate = (int) ($settings['commission_rate'] ?? 0);
        foreach (DB::fetch_all('SELECT l.id,p.buy_cents,p.commission_mode,p.commission_rate FROM %t l JOIN %t p ON p.id=l.product_id WHERE l.order_id=%d',
            array('crm_order_line','crm_product',$orderId)) as $line) {
            DB::update('crm_order_line', array('cost_cents'=>$line['buy_cents'],
                'commission_mode'=>$line['commission_mode'] === 'default' ? $mode : $line['commission_mode'],
                'commission_rate'=>$line['commission_mode'] === 'default' ? $rate : $line['commission_rate']), array('id'=>$line['id']));
        }
        DB::update('crm_order', array('commission_ready'=>1), array('id'=>$orderId));
    }

    // Caller holds the original sale row lock inside the business transaction.
    public static function sync($orderId)
    {
        $order = DB::fetch_first('SELECT * FROM %t WHERE id=%d', array('crm_order',$orderId));
        if (!$order || $order['kind'] !== 'sale' || $order['status'] !== 'posted' || !$order['commission_ready'] || !$order['owner_confirmed']) return;
        $totals = self::totals($order, DB::fetch_all('SELECT * FROM %t WHERE order_id=%d', array('crm_order_line',$orderId)));
        $delta = $totals['eligible'] - (int) $order['eligible_cents'];
        if ($delta) {
            DB::insert('crm_commission_event', array('order_id'=>$orderId,'owner_uid'=>$order['owner_uid'],'delta_cents'=>$delta,'created_at'=>time()));
            DB::update('crm_order', array('eligible_cents'=>$totals['eligible']), array('id'=>$orderId));
        }
    }
}
