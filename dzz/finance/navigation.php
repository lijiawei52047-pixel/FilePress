<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}
require_once __DIR__ . '/schema.php';

function filepress_finance_staff($uid, $admin)
{
    if ($admin) {
        return true;
    }
    if (!$uid || FinanceSchema::version() !== FinanceSchema::VERSION) {
        return false;
    }
    return (bool) DB::result_first('SELECT uid FROM %t WHERE uid=%d', array('finance_role',(int) $uid));
}
