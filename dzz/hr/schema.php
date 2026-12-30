<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
require_once dirname(__DIR__) . '/crm/schema.php';

final class HrSchema
{
    const VERSION = 1;
    public static function version()
    {
        if (!DB::result_first('SHOW TABLES LIKE %s', array(addcslashes(DB::table('hr_meta'), '%_\\')))) return 0;
        return (int) DB::result_first('SELECT value FROM %t WHERE name=%s', array('hr_meta','schema_version'));
    }
    public static function install()
    {
        require_once dirname(__DIR__) . '/crm/schema.php';
        CrmSchema::install();
        $tables = array(
            'hr_meta'=>"name varchar(40) PRIMARY KEY, value mediumtext NOT NULL",
            'hr_employee'=>"id int unsigned AUTO_INCREMENT PRIMARY KEY, employee_no varchar(40) NOT NULL,
                name varchar(80) NOT NULL, uid int unsigned NULL, department varchar(80) NOT NULL,
                position varchar(80) NOT NULL, manager varchar(80) NOT NULL, location varchar(120) NOT NULL,
                phone varchar(40) NOT NULL, employment_type varchar(40) NOT NULL, status varchar(20) NOT NULL,
                hire_date varchar(10) NOT NULL, probation_end varchar(10) NOT NULL DEFAULT '',
                regular_date varchar(10) NOT NULL DEFAULT '', planned_leave varchar(10) NOT NULL DEFAULT '',
                leave_date varchar(10) NOT NULL DEFAULT '', contract_type varchar(80) NOT NULL DEFAULT '',
                contract_start varchar(10) NOT NULL DEFAULT '', contract_end varchar(10) NOT NULL DEFAULT '',
                profile_json text NOT NULL, version int unsigned NOT NULL DEFAULT 1,
                created_at int unsigned NOT NULL, updated_at int unsigned NOT NULL,
                UNIQUE KEY employee_no(employee_no), UNIQUE KEY uid(uid), KEY status_id(status,id)",
            'hr_employment'=>"id int unsigned AUTO_INCREMENT PRIMARY KEY, employee_id int unsigned NOT NULL,
                hire_date varchar(10) NOT NULL, leave_date varchar(10) NOT NULL DEFAULT '',
                regular_date varchar(10) NOT NULL DEFAULT '', probation_end varchar(10) NOT NULL DEFAULT '',
                created_at int unsigned NOT NULL, KEY employee_id(employee_id,id)",
            'hr_salary'=>"id int unsigned AUTO_INCREMENT PRIMARY KEY, employee_id int unsigned NOT NULL,
                effective_date varchar(10) NOT NULL, base_cents bigint unsigned NOT NULL,
                probation_cents bigint unsigned NOT NULL, position_cents bigint unsigned NOT NULL,
                allowance_cents bigint unsigned NOT NULL, reason varchar(500) NOT NULL,
                actor_uid int unsigned NOT NULL, created_at int unsigned NOT NULL,
                UNIQUE KEY effective(employee_id,effective_date)",
            'hr_attachment'=>"id int unsigned AUTO_INCREMENT PRIMARY KEY, employee_id int unsigned NOT NULL,
                category varchar(80) NOT NULL, filename varchar(200) NOT NULL, mime varchar(100) NOT NULL,
                size int unsigned NOT NULL, token varchar(48) NOT NULL, storage_id int unsigned NOT NULL DEFAULT 0,
                review_status varchar(20) NOT NULL DEFAULT 'pending',
                note varchar(500) NOT NULL DEFAULT '', upload_uid int unsigned NOT NULL, created_at int unsigned NOT NULL,
                is_deleted tinyint NOT NULL DEFAULT 0, KEY employee_id(employee_id,id)",
            'hr_audit'=>"id int unsigned AUTO_INCREMENT PRIMARY KEY, employee_id int unsigned NOT NULL,
                action varchar(40) NOT NULL, actor_uid int unsigned NOT NULL, before_json mediumtext NOT NULL,
                after_json mediumtext NOT NULL, created_at int unsigned NOT NULL, KEY employee_id(employee_id,id)"
        );
        foreach ($tables as $name=>$definition) {
            DB::query('CREATE TABLE IF NOT EXISTS ' . DB::table($name) . ' (' . $definition . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
            $status = DB::fetch_first('SHOW TABLE STATUS WHERE Name=%s', array(DB::table($name)));
            if (!$status || strtoupper($status['Engine']) !== 'INNODB') throw new RuntimeException('人事表必须使用 InnoDB');
        }
        if (!DB::fetch_first('SHOW COLUMNS FROM %t LIKE %s',array('hr_attachment','storage_id'))) {
            DB::query('ALTER TABLE ' . DB::table('hr_attachment') . ' ADD COLUMN storage_id int unsigned NOT NULL DEFAULT 0');
        }
        DB::insert('hr_meta', array('name'=>'schema_version','value'=>(string) self::VERSION), false, true);
    }
}
