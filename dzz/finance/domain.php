<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}

final class FinanceRules
{
    const MAX_CENTS = 99999999999;

    public static function money($value)
    {
        if (!is_string($value) && !is_int($value)) {
            throw new InvalidArgumentException('金额格式不正确');
        }
        $value = trim((string) $value);
        if (!preg_match('/^(0|[1-9][0-9]{0,8})(?:\.([0-9]{1,2}))?$/D', $value, $match)) {
            throw new InvalidArgumentException('金额必须大于零，最多两位小数，且小于十亿元');
        }
        $cents = (int) $match[1] * 100 + (isset($match[2]) ? (int) str_pad($match[2], 2, '0') : 0);
        if ($cents < 1 || $cents > self::MAX_CENTS) {
            throw new InvalidArgumentException('金额超出允许范围');
        }
        return $cents;
    }

    public static function decimal($cents)
    {
        $cents = (int) $cents;
        return ($cents < 0 ? '-' : '') . intdiv(abs($cents), 100) . '.' . str_pad((string) (abs($cents) % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function text($value, $label, $max, $required = false)
    {
        if (!is_string($value) && !is_int($value)) {
            throw new InvalidArgumentException($label . '格式不正确');
        }
        $value = trim((string) $value, " \t\n\r");
        if (($required && $value === '') || preg_match('/[\x00-\x08\x0b\x0c\x0e-\x1f]/', $value) || !preg_match('//u', $value) || mb_strlen($value, 'UTF-8') > $max) {
            throw new InvalidArgumentException($label . '不能为空或超出长度限制');
        }
        return $value;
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

    public static function key($value)
    {
        if (!is_string($value) || !preg_match('/^[A-Za-z0-9_-]{16,64}$/D', $value)) {
            throw new InvalidArgumentException('提交标识无效，请重新打开表单');
        }
        return $value;
    }

    public static function kinds()
    {
        return array('income' => '收入登记', 'expense' => '支出登记', 'receivable' => '应收', 'payable' => '应付', 'reimbursement' => '费用报销');
    }

    public static function canRead($record, $uid, $staff)
    {
        return $staff || ($record['kind'] === 'reimbursement' && (int) $record['owner_uid'] === (int) $uid);
    }

    public static function canEdit($record, $uid, $staff)
    {
        if ((int) $record['source_id'] > 0 || $record['status'] === 'void') {
            return false;
        }
        if ($record['kind'] === 'reimbursement') {
            return (int) $record['owner_uid'] === (int) $uid && in_array($record['status'], array('draft', 'rejected'), true);
        }
        return $staff && $record['status'] === 'active';
    }

    public static function transition($record, $action, $uid, $staff, $admin)
    {
        $owner = (int) $record['owner_uid'] === (int) $uid;
        if ($record['kind'] !== 'reimbursement') {
            throw new InvalidArgumentException('该操作仅适用于报销单');
        }
        if ($action === 'submit' && $owner && in_array($record['status'], array('draft', 'rejected'), true)) {
            return 'submitted';
        }
        if ($action === 'withdraw' && $owner && $record['status'] === 'submitted') {
            return 'draft';
        }
        if (in_array($action, array('approve', 'reject'), true) && $staff && (!$owner || $admin) && $record['status'] === 'submitted') {
            return $action === 'approve' ? 'approved' : 'rejected';
        }
        throw new InvalidArgumentException('当前状态或权限不允许执行此操作');
    }

    public static function csv($value)
    {
        $value = (string) $value;
        return preg_match('/^[=+\-@\t\r\n]/', ltrim($value, " \xEF\xBB\xBF")) ? "'" . $value : $value;
    }
}
