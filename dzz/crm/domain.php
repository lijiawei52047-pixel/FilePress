<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}

final class CrmRules
{
    const MAX_MONEY = 99999999999;
    const MAX_STOCK = 999999999;

    public static function text($value, $label, $max, $required = false)
    {
        if (!is_string($value) && !is_int($value)) {
            throw new InvalidArgumentException($label . '格式不正确');
        }
        $value = trim((string) $value);
        if (($required && $value === '') || !preg_match('//u', $value) ||
            preg_match('/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/', $value) || mb_strlen($value, 'UTF-8') > $max) {
            throw new InvalidArgumentException($label . '不能为空或超出长度限制');
        }
        return $value;
    }

    public static function integer($value, $label, $max = self::MAX_STOCK, $min = 0)
    {
        if ((!is_string($value) && !is_int($value)) || !preg_match('/^(0|[1-9][0-9]{0,10})$/D', (string) $value) ||
            (int) $value < $min || (int) $value > $max) {
            throw new InvalidArgumentException($label . '必须是范围内的整数');
        }
        return (int) $value;
    }

    public static function money($value, $allowZero = true)
    {
        if ((!is_string($value) && !is_int($value)) || !preg_match('/^(0|[1-9][0-9]{0,8})(?:\.([0-9]{1,2}))?$/D', (string) $value, $m)) {
            throw new InvalidArgumentException('金额必须为非负数，最多两位小数，且小于十亿元');
        }
        $cents = (int) $m[1] * 100 + (isset($m[2]) ? (int) str_pad($m[2], 2, '0') : 0);
        if ($cents > self::MAX_MONEY || (!$allowZero && $cents === 0)) {
            throw new InvalidArgumentException('金额超出允许范围');
        }
        return $cents;
    }

    public static function decimal($cents)
    {
        $cents = (int) $cents;
        return ($cents < 0 ? '-' : '') . intdiv(abs($cents), 100) . '.' . str_pad((string) (abs($cents) % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function date($value, $required = true)
    {
        if ($value === '' && !$required) {
            return '';
        }
        if (!is_string($value) || !preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $value, $m) ||
            (int) $m[1] < 2000 || (int) $m[1] > 2199 || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            throw new InvalidArgumentException('日期格式不正确（2000 至 2199 年）');
        }
        return $value;
    }

    public static function choice($value, $choices, $label)
    {
        if (!is_string($value) || !in_array($value, $choices, true)) {
            throw new InvalidArgumentException($label . '不正确');
        }
        return $value;
    }

    public static function period($filter)
    {
        $month = isset($filter['month']) ? $filter['month'] : date('Y-m');
        if (!is_string($month) || !preg_match('/^20[0-9]{2}-(0[1-9]|1[0-2])$/D', $month)) {
            throw new InvalidArgumentException('统计月份不正确');
        }
        $start = self::date($filter['start'] ?? ($month . '-01'));
        $end = self::date($filter['end'] ?? min(date('Y-m-d'), date('Y-m-t', strtotime($month . '-01'))));
        if ($start > $end) throw new InvalidArgumentException('开始日期不能晚于结束日期');
        return array('start'=>$start, 'end'=>$end);
    }

    public static function key($value)
    {
        if (!is_string($value) || !preg_match('/^[A-Za-z0-9_-]{16,64}$/D', $value)) {
            throw new InvalidArgumentException('提交标识无效，请重新打开表单');
        }
        return $value;
    }

    public static function kinds()
    {
        return array('purchase'=>'采购入库', 'sale'=>'销售出库', 'purchase_return'=>'采购退货',
            'sale_return'=>'销售退货', 'adjust_in'=>'其他入库', 'adjust_out'=>'其他出库');
    }

    public static function isReturn($kind)
    {
        return in_array($kind, array('purchase_return','sale_return'), true);
    }

    public static function direction($kind)
    {
        if (!isset(self::kinds()[$kind])) {
            throw new InvalidArgumentException('单据类型不正确');
        }
        return in_array($kind, array('purchase','sale_return','adjust_in'), true) ? 1 : -1;
    }

    public static function lineTotal($quantity, $price)
    {
        if ($quantity < 1 || $quantity > 1000000 || $price < 0 || $price > self::MAX_MONEY ||
            ($price && $quantity > intdiv(self::MAX_MONEY, $price))) {
            throw new InvalidArgumentException('单行数量或金额超限');
        }
        return $quantity * $price;
    }

    public static function balance($total, $returned, $paid)
    {
        $net = (int) $total - (int) $returned;
        return array('net'=>$net, 'remaining'=>max(0, $net - $paid), 'refund_due'=>max(0, $paid - $net));
    }

    public static function csv($value)
    {
        $value = (string) $value;
        return preg_match('/^[=+\-@\t\r\n]/', ltrim($value, " \xEF\xBB\xBF")) ? "'" . $value : $value;
    }
}
