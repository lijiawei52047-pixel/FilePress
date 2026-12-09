<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}

final class FinanceSchema
{
    const VERSION = 1;

    public static function version()
    {
        if (!DB::result_first('SHOW TABLES LIKE %s', array(addcslashes(DB::table('finance_meta'), '%_\\')))) {
            return 0;
        }
        $row = DB::fetch_first('SELECT value FROM %t WHERE name=%s', array('finance_meta', 'schema_version'), true);
        return isset($row['value']) ? (int) $row['value'] : 0;
    }

    public static function install()
    {
        $definitions = array(
            'finance_meta' => 'name varchar(40) NOT NULL PRIMARY KEY, value varchar(255) NOT NULL',
            'finance_role' => 'uid int unsigned NOT NULL PRIMARY KEY, created_by int unsigned NOT NULL, created_at int unsigned NOT NULL',
            'finance_record' => "
                id int unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                kind varchar(20) NOT NULL,
                status varchar(20) NOT NULL,
                title varchar(150) NOT NULL,
                party varchar(150) NOT NULL DEFAULT '',
                category varchar(60) NOT NULL DEFAULT '',
                amount_cents bigint unsigned NOT NULL,
                entry_date varchar(10) NOT NULL,
                due_date varchar(10) NOT NULL DEFAULT '',
                note text NOT NULL,
                owner_uid int unsigned NOT NULL,
                source_id int unsigned NOT NULL DEFAULT 0,
                request_key varchar(64) DEFAULT NULL,
                version int unsigned NOT NULL DEFAULT 1,
                created_at int unsigned NOT NULL,
                updated_at int unsigned NOT NULL,
                UNIQUE KEY request_key (request_key),
                KEY kind_date (kind,entry_date,id),
                KEY owner_kind (owner_uid,kind,id),
                KEY source_status (source_id,status),
                KEY status_date (status,entry_date)",
            'finance_attachment' => "
                id int unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                record_id int unsigned NOT NULL,
                upload_uid int unsigned NOT NULL,
                filename varchar(200) NOT NULL,
                mime varchar(100) NOT NULL,
                size int unsigned NOT NULL,
                token char(48) NOT NULL,
                is_deleted tinyint unsigned NOT NULL DEFAULT 0,
                created_at int unsigned NOT NULL,
                UNIQUE KEY token (token),
                KEY record_id (record_id,is_deleted)",
            'finance_audit' => "
                id int unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                record_id int unsigned NOT NULL DEFAULT 0,
                actor_uid int unsigned NOT NULL,
                action varchar(40) NOT NULL,
                before_json mediumtext NOT NULL,
                after_json mediumtext NOT NULL,
                created_at int unsigned NOT NULL,
                KEY record_time (record_id,id)"
        );
        foreach ($definitions as $name => $definition) {
            DB::query('CREATE TABLE IF NOT EXISTS ' . DB::table($name) . ' (' . $definition . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        }
        // Never mark a partially installed or non-transactional schema as usable.
        foreach (array_keys($definitions) as $name) {
            $row = DB::fetch_first('SHOW TABLE STATUS WHERE Name=%s', array(DB::table($name)));
            if (!$row || strtoupper($row['Engine']) !== 'INNODB') {
                throw new RuntimeException('财务表必须使用 InnoDB，初始化未完成');
            }
        }
        DB::insert('finance_meta', array('name' => 'schema_version', 'value' => (string) self::VERSION), false, true);
    }
}
