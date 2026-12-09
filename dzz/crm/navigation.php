<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}
function filepress_crm_staff($uid, $admin)
{
    if ($admin) {
        return true;
    }
    require_once __DIR__ . '/schema.php';
    return CrmSchema::version() === CrmSchema::VERSION &&
        (bool) DB::result_first('SELECT uid FROM %t WHERE uid=%d', array('crm_role', (int) $uid));
}
