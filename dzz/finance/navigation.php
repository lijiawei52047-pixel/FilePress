<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}
require_once dirname(__DIR__, 2) . '/core/function/function_roles.php';

function filepress_finance_staff($uid, $admin)
{
    return $admin || FilepressRoles::role($uid) === 'finance';
}
