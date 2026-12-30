<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}

final class CrmSchema
{
    const VERSION = 4;

    public static function version()
    {
        if (!DB::result_first('SHOW TABLES LIKE %s', array(addcslashes(DB::table('crm_meta'), '%_\\')))) {
            return 0;
        }
        return (int) DB::result_first('SELECT value FROM %t WHERE name=%s', array('crm_meta', 'schema_version'));
    }

    public static function install()
    {
        $definitions = array(
            'crm_meta' => 'name varchar(40) PRIMARY KEY, value varchar(255) NOT NULL',
            'crm_role' => 'uid int unsigned PRIMARY KEY, created_by int unsigned NOT NULL, created_at int unsigned NOT NULL',
            'crm_request' => "request_key varchar(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
                actor_uid int unsigned NOT NULL, action varchar(30) NOT NULL, payload_hash char(64) NOT NULL,
                result_id int unsigned NOT NULL DEFAULT 0, created_at int unsigned NOT NULL",
            'crm_party' => "id int unsigned AUTO_INCREMENT PRIMARY KEY, kind varchar(15) NOT NULL,
                name varchar(150) NOT NULL, contact varchar(80) NOT NULL, phone varchar(60) NOT NULL,
                address varchar(250) NOT NULL, stage varchar(20) NOT NULL, next_date varchar(10) NOT NULL DEFAULT '',
                note text NOT NULL, active tinyint unsigned NOT NULL DEFAULT 1, owner_uid int unsigned NOT NULL,
                version int unsigned NOT NULL DEFAULT 1, created_at int unsigned NOT NULL, updated_at int unsigned NOT NULL,
                KEY kind_active (kind,active,id), KEY next_date (kind,next_date)",
            'crm_followup' => "id int unsigned AUTO_INCREMENT PRIMARY KEY, party_id int unsigned NOT NULL,
                content text NOT NULL, next_date varchar(10) NOT NULL DEFAULT '', actor_uid int unsigned NOT NULL,
                created_at int unsigned NOT NULL, KEY party_id (party_id,id)",
            'crm_product' => "id int unsigned AUTO_INCREMENT PRIMARY KEY, sku varchar(80) NOT NULL,
                name varchar(150) NOT NULL, unit varchar(20) NOT NULL, buy_cents bigint unsigned NOT NULL,
                sell_cents bigint unsigned NOT NULL, stock int unsigned NOT NULL DEFAULT 0,
                low_stock int unsigned NOT NULL DEFAULT 0, active tinyint unsigned NOT NULL DEFAULT 1,
                note text NOT NULL, version int unsigned NOT NULL DEFAULT 1, created_at int unsigned NOT NULL,
                updated_at int unsigned NOT NULL, UNIQUE KEY sku (sku), KEY active_id (active,id)",
            'crm_order' => "id int unsigned AUTO_INCREMENT PRIMARY KEY, kind varchar(20) NOT NULL,
                status varchar(12) NOT NULL DEFAULT 'draft', party_id int unsigned NOT NULL DEFAULT 0,
                party_name varchar(150) NOT NULL, source_id int unsigned NOT NULL DEFAULT 0,
                entry_date varchar(10) NOT NULL, total_cents bigint unsigned NOT NULL,
                returned_cents bigint unsigned NOT NULL DEFAULT 0, paid_cents bigint unsigned NOT NULL DEFAULT 0,
                note text NOT NULL, owner_uid int unsigned NOT NULL, version int unsigned NOT NULL DEFAULT 1,
                created_at int unsigned NOT NULL, updated_at int unsigned NOT NULL,
                KEY kind_date (kind,entry_date,id), KEY status_date (status,entry_date), KEY source_id (source_id)",
            'crm_order_line' => "id int unsigned AUTO_INCREMENT PRIMARY KEY, order_id int unsigned NOT NULL,
                product_id int unsigned NOT NULL, sku varchar(80) NOT NULL, name varchar(150) NOT NULL,
                unit varchar(20) NOT NULL, quantity int unsigned NOT NULL, price_cents bigint unsigned NOT NULL,
                total_cents bigint unsigned NOT NULL, returned_qty int unsigned NOT NULL DEFAULT 0,
                source_line_id int unsigned NOT NULL DEFAULT 0, KEY order_id (order_id,id),
                UNIQUE KEY order_product (order_id,product_id), KEY source_line_id (source_line_id)",
            'crm_stock' => "id int unsigned AUTO_INCREMENT PRIMARY KEY, product_id int unsigned NOT NULL,
                order_id int unsigned NOT NULL, line_id int unsigned NOT NULL, delta int NOT NULL,
                balance int unsigned NOT NULL, actor_uid int unsigned NOT NULL, created_at int unsigned NOT NULL,
                UNIQUE KEY line_id (line_id), KEY product_id (product_id,id), KEY order_id (order_id)",
            'crm_payment' => "id int unsigned AUTO_INCREMENT PRIMARY KEY, order_id int unsigned NOT NULL,
                direction varchar(10) NOT NULL, amount_cents bigint unsigned NOT NULL, entry_date varchar(10) NOT NULL,
                note text NOT NULL, status varchar(10) NOT NULL DEFAULT 'active', actor_uid int unsigned NOT NULL,
                created_at int unsigned NOT NULL, KEY order_id (order_id,status,id)",
            'crm_audit' => "id int unsigned AUTO_INCREMENT PRIMARY KEY, entity varchar(20) NOT NULL,
                entity_id int unsigned NOT NULL, action varchar(30) NOT NULL, actor_uid int unsigned NOT NULL,
                before_json mediumtext NOT NULL, after_json mediumtext NOT NULL, created_at int unsigned NOT NULL,
                KEY entity_id (entity,entity_id,id)"
        );
        foreach ($definitions as $table => $definition) {
            DB::query('CREATE TABLE IF NOT EXISTS ' . DB::table($table) . ' (' . $definition . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        }
        self::upgrade();
        foreach (array_keys($definitions) as $table) {
            $status = DB::fetch_first('SHOW TABLE STATUS WHERE Name=%s', array(DB::table($table)));
            if (!$status || strtoupper($status['Engine']) !== 'INNODB') {
                throw new RuntimeException('CRM 数据表必须使用 InnoDB，初始化未完成');
            }
        }
        DB::insert('crm_meta', array('name'=>'schema_version', 'value'=>(string) self::VERSION), false, true);
    }

    private static function upgrade()
    {
        $columns = array(
            'crm_party'=>array('owner_confirmed'=>'tinyint NOT NULL DEFAULT 0'),
            'crm_product'=>array('commission_mode'=>"varchar(10) NOT NULL DEFAULT 'default'", 'commission_rate'=>'int NOT NULL DEFAULT 0'),
            'crm_order'=>array('due_date'=>"varchar(10) NOT NULL DEFAULT ''", 'creator_uid'=>'int unsigned NOT NULL DEFAULT 0', 'owner_confirmed'=>'tinyint NOT NULL DEFAULT 0',
                'commission_ready'=>'tinyint NOT NULL DEFAULT 0', 'eligible_cents'=>'bigint NOT NULL DEFAULT 0'),
            'crm_order_line'=>array('cost_cents'=>'bigint unsigned NOT NULL DEFAULT 0', 'commission_mode'=>"varchar(10) NOT NULL DEFAULT 'none'",
                'commission_rate'=>'int NOT NULL DEFAULT 0'),
            'crm_payment'=>array('confirmed'=>'tinyint NOT NULL DEFAULT 0', 'confirmed_by'=>'int unsigned NOT NULL DEFAULT 0',
                'confirmed_at'=>'int unsigned NOT NULL DEFAULT 0')
        );
        foreach ($columns as $table=>$fields) {
            foreach ($fields as $field=>$definition) {
                if (!DB::fetch_first('SHOW COLUMNS FROM %t LIKE %s', array($table,$field))) {
                    DB::query('ALTER TABLE ' . DB::table($table) . ' ADD COLUMN ' . $field . ' ' . $definition);
                }
            }
        }
        // Old paid balances already include these payments. Do not apply them twice.
        DB::query('UPDATE %t SET creator_uid=owner_uid WHERE creator_uid=0', array('crm_order'));
        if (self::version() < 2) {
            DB::query('UPDATE %t SET confirmed=1 WHERE status=%s', array('crm_payment','active'));
        }
        DB::query("CREATE TABLE IF NOT EXISTS " . DB::table('crm_commission_event') . " (
            id int unsigned AUTO_INCREMENT PRIMARY KEY, order_id int unsigned NOT NULL, owner_uid int unsigned NOT NULL,
            delta_cents bigint NOT NULL, created_at int unsigned NOT NULL, KEY owner_time(owner_uid,created_at,id),
            KEY order_id(order_id,id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        DB::query("CREATE TABLE IF NOT EXISTS " . DB::table('crm_payroll') . " (
            id int unsigned AUTO_INCREMENT PRIMARY KEY, owner_uid int unsigned NOT NULL, month char(7) NOT NULL,
            status varchar(12) NOT NULL DEFAULT 'draft', base_cents bigint unsigned NOT NULL DEFAULT 0,
            bonus_cents bigint unsigned NOT NULL DEFAULT 0, supplement_cents bigint unsigned NOT NULL DEFAULT 0,
            deduction_cents bigint unsigned NOT NULL DEFAULT 0, commission_cents bigint NOT NULL DEFAULT 0,
            total_cents bigint NOT NULL DEFAULT 0, snapshot mediumtext NOT NULL, note text NOT NULL,
            version int unsigned NOT NULL DEFAULT 1, created_by int unsigned NOT NULL, approved_by int unsigned NOT NULL DEFAULT 0,
            approved_at int unsigned NOT NULL DEFAULT 0, paid_at int unsigned NOT NULL DEFAULT 0,
            expense_id int unsigned NOT NULL DEFAULT 0, created_at int unsigned NOT NULL, updated_at int unsigned NOT NULL,
            UNIQUE KEY owner_month(owner_uid,month), KEY status_month(status,month)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        DB::query("CREATE TABLE IF NOT EXISTS " . DB::table('crm_payroll_event') . " (
            event_id int unsigned PRIMARY KEY, payroll_id int unsigned NOT NULL, KEY payroll_id(payroll_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        DB::query("CREATE TABLE IF NOT EXISTS " . DB::table('crm_salary') . " (
            owner_uid int unsigned PRIMARY KEY, base_cents bigint unsigned NOT NULL DEFAULT 0,
            updated_by int unsigned NOT NULL, updated_at int unsigned NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        foreach (array('employee_id'=>'int unsigned NULL', 'payee_key'=>"varchar(40) NOT NULL DEFAULT ''",
            'payee_name'=>"varchar(100) NOT NULL DEFAULT ''", 'salary_snapshot'=>'mediumtext NULL') as $field=>$definition) {
            if (!DB::fetch_first('SHOW COLUMNS FROM %t LIKE %s',array('crm_payroll',$field))) {
                DB::query('ALTER TABLE ' . DB::table('crm_payroll') . ' ADD COLUMN ' . $field . ' ' . $definition);
            }
        }
        DB::query("UPDATE %t SET payee_key=CONCAT('u',owner_uid) WHERE payee_key=''",array('crm_payroll'));
        if (!DB::fetch_first('SHOW INDEX FROM %t WHERE Key_name=%s',array('crm_payroll','payee_month'))) {
            DB::query('ALTER TABLE ' . DB::table('crm_payroll') . ' ADD UNIQUE KEY payee_month(payee_key,month)');
        }
        if (DB::fetch_first('SHOW INDEX FROM %t WHERE Key_name=%s',array('crm_payroll','owner_month'))) {
            DB::query('ALTER TABLE ' . DB::table('crm_payroll') . ' DROP INDEX owner_month');
        }
        if (!DB::fetch_first('SHOW INDEX FROM %t WHERE Key_name=%s',array('crm_payroll','employee_month'))) {
            DB::query('ALTER TABLE ' . DB::table('crm_payroll') . ' ADD UNIQUE KEY employee_month(employee_id,month)');
        }
        foreach (array('crm_commission_event','crm_payroll','crm_payroll_event','crm_salary') as $table) {
            $status = DB::fetch_first('SHOW TABLE STATUS WHERE Name=%s', array(DB::table($table)));
            if (!$status || strtoupper($status['Engine']) !== 'INNODB') throw new RuntimeException('提成与工资表必须使用 InnoDB');
        }
    }
}
