<?php
if (!defined('IN_OAOOA')) {
    exit('Access Denied');
}
require_once __DIR__ . '/domain.php';
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/commission.php';
require_once dirname(__DIR__, 2) . '/core/function/function_roles.php';

final class CrmService
{
    private $uid;
    private $admin;
    private $staff;
    private $finance;

    public function __construct($uid, $admin, $financeContext = false)
    {
        $this->uid = (int) $uid;
        $this->admin = (bool) $admin;
        $this->finance = $financeContext && ($this->admin || FilepressRoles::role($this->uid) === 'finance');
        $this->staff = $this->admin || $this->finance || FilepressRoles::role($this->uid) === 'sales';
    }

    public function permissions()
    {
        return array('uid'=>$this->uid, 'admin'=>$this->admin, 'staff'=>$this->staff, 'finance'=>$this->finance,
            'manager'=>$this->admin || $this->finance);
    }

    private function manager()
    {
        $this->access();
        if (!$this->finance) throw new RuntimeException('请到财务模块处理此业务', 403);
    }

    private function visible($table, $row)
    {
        if (!$this->finance && (($table === 'crm_party' && $row['kind'] !== 'customer') ||
            ($table === 'crm_order' && !in_array($row['kind'], array('sale','sale_return'), true)))) {
            throw new RuntimeException('此业务请在财务模块查看', 404);
        }
        if ($this->admin || $this->finance) return;
        $allowed = true;
        if ($table === 'crm_party') $allowed = $row['kind'] === 'customer' && $row['owner_confirmed'] && (int) $row['owner_uid'] === $this->uid;
        if ($table === 'crm_order') $allowed = in_array($row['kind'], array('sale','sale_return'), true) && $row['owner_confirmed'] && (int) $row['owner_uid'] === $this->uid;
        if ($table === 'crm_payment' || $table === 'crm_order_line') $this->row('crm_order', $row['order_id']);
        if (!$allowed) throw new RuntimeException('记录不存在或无权访问', 404);
    }

    private function salesWrite($kind)
    {
        $this->access();
        $purchase = in_array($kind, array('supplier','purchase','purchase_return'), true);
        if ($purchase || strpos($kind, 'adjust_') === 0) $this->manager();
        if ($this->finance && !$purchase && strpos($kind, 'adjust_') !== 0) throw new RuntimeException('销售客户或销售订单请在销售 CRM 处理', 403);
    }

    private function owner($input, $old = array())
    {
        if (!$this->admin) return $old ? (int) $old['owner_uid'] : $this->uid;
        $uid = CrmRules::integer(isset($input['owner_uid']) ? $input['owner_uid'] : ($old ? $old['owner_uid'] : $this->uid), '归属销售', 4294967295, 1);
        if (!DB::result_first('SELECT uid FROM %t WHERE uid=%d', array('user',$uid))) throw new InvalidArgumentException('归属用户不存在');
        if ($old && (int) $old['owner_uid'] === $uid && $old['owner_confirmed']) return $uid;
        if ($uid !== $this->uid && FilepressRoles::role($uid) !== 'sales') throw new InvalidArgumentException('请选择销售人员');
        return $uid;
    }

    private function access($admin = false)
    {
        if (!$this->uid || !$this->staff || ($admin && !$this->admin)) {
            throw new RuntimeException($admin ? '仅管理员可执行此操作' : '没有销售 CRM 权限，请联系管理员授权', 403);
        }
    }

    private function transaction($callback)
    {
        DB::query('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
        DB::query('START TRANSACTION');
        try {
            $result = $callback();
            DB::query('COMMIT');
            return $result;
        } catch (Throwable $e) {
            DB::query('ROLLBACK');
            throw $e;
        }
    }

    private function audit($entity, $id, $action, $before, $after)
    {
        DB::insert('crm_audit', array('entity'=>$entity, 'entity_id'=>$id, 'action'=>$action, 'actor_uid'=>$this->uid,
            'before_json'=>json_encode($before, JSON_UNESCAPED_UNICODE), 'after_json'=>json_encode($after, JSON_UNESCAPED_UNICODE), 'created_at'=>time()));
    }

    // The unique request row serializes concurrent retries in the same transaction as the business write.
    private function execute($action, $input, $payload, $callback)
    {
        $this->access();
        $key = CrmRules::key(isset($input['request_key']) ? $input['request_key'] : '');
        $hash = hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE));
        return $this->transaction(function () use ($action, $key, $hash, $callback) {
            DB::query('INSERT IGNORE INTO %t (request_key,actor_uid,action,payload_hash,result_id,created_at) VALUES (%s,%d,%s,%s,0,%d)',
                array('crm_request', $key, $this->uid, $action, $hash, time()));
            $request = DB::fetch_first('SELECT * FROM %t WHERE request_key=%s FOR UPDATE', array('crm_request', $key));
            if ((int) $request['actor_uid'] !== $this->uid || $request['action'] !== $action || $request['payload_hash'] !== $hash) {
                throw new RuntimeException('同一提交标识的内容已变化，请关闭表单后重试', 409);
            }
            if ((int) $request['result_id']) {
                return (int) $request['result_id'];
            }
            $id = (int) $callback();
            DB::update('crm_request', array('result_id'=>$id), array('request_key'=>$key));
            return $id;
        });
    }

    private function row($table, $id, $lock = false)
    {
        $id = CrmRules::integer($id, '记录编号', 4294967295, 1);
        $row = DB::fetch_first('SELECT * FROM %t WHERE id=%d' . ($lock ? ' FOR UPDATE' : ''), array($table, $id));
        if (!$row) {
            throw new RuntimeException('记录不存在', 404);
        }
        $this->visible($table, $row);
        return $row;
    }

    private function version($row, $input)
    {
        $version = CrmRules::integer(isset($input['version']) ? $input['version'] : 0, '版本号', 4294967295, 1);
        if ((int) $row['version'] !== $version) {
            throw new RuntimeException('记录已变化，请刷新后重试', 409);
        }
    }

    private function id($input)
    {
        return CrmRules::integer(isset($input['id']) ? $input['id'] : 0, '记录编号', 4294967295);
    }

    public function partySave($input)
    {
        $this->access();
        $id = $this->id($input);
        $kind = CrmRules::choice(isset($input['kind']) ? $input['kind'] : '', array('customer','supplier'), '往来单位类型');
        $this->salesWrite($kind);
        $data = array('kind'=>$kind,
            'name'=>CrmRules::text(isset($input['name']) ? $input['name'] : '', '名称', 150, true),
            'contact'=>CrmRules::text(isset($input['contact']) ? $input['contact'] : '', '联系人', 80),
            'phone'=>CrmRules::text(isset($input['phone']) ? $input['phone'] : '', '电话', 60),
            'address'=>CrmRules::text(isset($input['address']) ? $input['address'] : '', '地址', 250),
            'stage'=>CrmRules::choice(isset($input['stage']) ? $input['stage'] : 'lead', array('lead','contacted','quoted','won','lost'), '客户阶段'),
            'next_date'=>CrmRules::date(isset($input['next_date']) ? $input['next_date'] : '', false),
            'note'=>CrmRules::text(isset($input['note']) ? $input['note'] : '', '备注', 2000),
            'active'=>CrmRules::integer(isset($input['active']) ? $input['active'] : 1, '启用状态', 1));
        return $this->execute('partySave', $input, array($id, isset($input['version']) ? $input['version'] : 0, $data, isset($input['owner_uid']) ? $input['owner_uid'] : null), function () use ($id, $input, $data) {
            $old = $id ? $this->row('crm_party', $id, true) : array();
            if ($old) {
                $this->version($old, $input);
                if ($old['kind'] !== $data['kind']) {
                    throw new InvalidArgumentException('客户与供应商类型不可互换');
                }
            }
            $data['updated_at'] = time();
            $data['owner_uid'] = $data['kind'] === 'customer' ? $this->owner($input, $old) : ($old ? $old['owner_uid'] : $this->uid);
            $data['owner_confirmed'] = 1;
            $data['version'] = $old ? (int) $old['version'] + 1 : 1;
            if ($old) {
                DB::update('crm_party', $data, array('id'=>$id));
            } else {
                $data['created_at'] = time();
                $id = (int) DB::insert('crm_party', $data, true);
            }
            $this->audit('party', $id, $old ? 'edit' : 'create', $old, $data);
            return $id;
        });
    }

    public function followup($input)
    {
        $this->salesWrite('customer');
        $id = $this->id($input);
        $data = array('content'=>CrmRules::text(isset($input['content']) ? $input['content'] : '', '跟进内容', 2000, true),
            'next_date'=>CrmRules::date(isset($input['next_date']) ? $input['next_date'] : '', false));
        return $this->execute('followup', $input, array($id, $data), function () use ($id, $data) {
            $party = $this->row('crm_party', $id, true);
            if ($party['kind'] !== 'customer' || !$party['active']) {
                throw new InvalidArgumentException('仅可跟进启用中的客户');
            }
            $follow = $data + array('party_id'=>$id, 'actor_uid'=>$this->uid, 'created_at'=>time());
            $result = (int) DB::insert('crm_followup', $follow, true);
            DB::update('crm_party', array('next_date'=>$data['next_date'], 'updated_at'=>time(), 'version'=>(int) $party['version'] + 1), array('id'=>$id));
            $this->audit('party', $id, 'followup', array(), $follow);
            return $result;
        });
    }

    public function productSave($input)
    {
        $this->manager();
        $id = $this->id($input);
        $data = array('sku'=>CrmRules::text(isset($input['sku']) ? $input['sku'] : '', '商品编码', 80, true),
            'name'=>CrmRules::text(isset($input['name']) ? $input['name'] : '', '商品名称', 150, true),
            'unit'=>CrmRules::text(isset($input['unit']) ? $input['unit'] : '', '单位', 20, true),
            'buy_cents'=>CrmRules::money(isset($input['buy_price']) ? $input['buy_price'] : ''),
            'sell_cents'=>CrmRules::money(isset($input['sell_price']) ? $input['sell_price'] : ''),
            'low_stock'=>CrmRules::integer(isset($input['low_stock']) ? $input['low_stock'] : 0, '预警库存'),
            'active'=>CrmRules::integer(isset($input['active']) ? $input['active'] : 1, '启用状态', 1),
            'note'=>CrmRules::text(isset($input['note']) ? $input['note'] : '', '备注', 2000));
        $rule = CrmCommission::rule(isset($input['commission_mode']) ? $input['commission_mode'] : 'default', isset($input['commission_percent']) ? $input['commission_percent'] : '0');
        if (!$this->admin) {
            $current = $id ? $this->row('crm_product',$id) : array('commission_mode'=>'default','commission_rate'=>0);
            if ($rule !== array('commission_mode'=>$current['commission_mode'],'commission_rate'=>(int) $current['commission_rate'])) throw new RuntimeException('仅管理员可修改提成规则',403);
        }
        $data += $rule;
        return $this->execute('productSave', $input, array($id, isset($input['version']) ? $input['version'] : 0, $data), function () use ($id, $input, $data) {
            $old = $id ? $this->row('crm_product', $id, true) : array();
            if ($old) {
                $this->version($old, $input);
                if ($old['unit'] !== $data['unit'] && DB::result_first('SELECT id FROM %t WHERE product_id=%d LIMIT 1', array('crm_stock',$id))) {
                    throw new InvalidArgumentException('已有库存流水的商品不可变更计量单位');
                }
            }
            if (DB::result_first('SELECT id FROM %t WHERE sku=%s AND id<>%d', array('crm_product', $data['sku'], $id))) {
                throw new RuntimeException('商品编码已存在', 409);
            }
            // Never accept stock from a master-data edit.
            $data['updated_at'] = time();
            $data['version'] = $old ? (int) $old['version'] + 1 : 1;
            if ($old) {
                DB::update('crm_product', $data, array('id'=>$id));
            } else {
                $data['created_at'] = time();
                $id = (int) DB::insert('crm_product', $data, true);
            }
            $this->audit('product', $id, $old ? 'edit' : 'create', $old, $data);
            return $id;
        });
    }

    public function orderSave($input)
    {
        $this->access();
        $id = $this->id($input);
        $kind = CrmRules::choice(isset($input['kind']) ? $input['kind'] : '', array_keys(CrmRules::kinds()), '单据类型');
        $this->salesWrite($kind);
        if (in_array($kind, array('adjust_in','adjust_out'), true)) {
            $this->access(true);
        }
        $data = array('kind'=>$kind,
            'party_id'=>CrmRules::integer(isset($input['party_id']) ? $input['party_id'] : 0, '往来单位', 4294967295),
            'source_id'=>CrmRules::integer(isset($input['source_id']) ? $input['source_id'] : 0, '原单编号', 4294967295),
            'entry_date'=>CrmRules::date(isset($input['entry_date']) ? $input['entry_date'] : ''),
            'due_date'=>in_array($kind, array('sale','purchase'), true) ? CrmRules::date($input['due_date'] ?? '', false) : '',
            'note'=>CrmRules::text(isset($input['note']) ? $input['note'] : '', '备注 / 调整原因', 2000, strpos($kind, 'adjust_') === 0));
        if ($data['due_date'] && $data['due_date'] < $data['entry_date']) throw new InvalidArgumentException('约定收付款日期不能早于业务日期');
        if (!isset($input['lines']) || !is_string($input['lines']) || strlen($input['lines']) > 65536) {
            throw new InvalidArgumentException('商品明细格式不正确');
        }
        $lines = json_decode($input['lines'], true);
        if (!is_array($lines) || count($lines) < 1 || count($lines) > 50 || array_keys($lines) !== range(0, count($lines) - 1)) {
            throw new InvalidArgumentException('每张单据需要 1 至 50 行商品');
        }
        return $this->execute('orderSave', $input, array($id, isset($input['version']) ? $input['version'] : 0, $data, $lines, isset($input['owner_uid']) ? $input['owner_uid'] : null), function () use ($id, $input, $data, $lines, $kind) {
            $return = CrmRules::isReturn($kind);
            $source = $return ? $this->row('crm_order', $data['source_id'], true) : array();
            if ($return && ($source['status'] !== 'posted' || $source['kind'] !== ($kind === 'sale_return' ? 'sale' : 'purchase'))) {
                throw new InvalidArgumentException('请选择已过账的对应原单');
            }
            if (!$return && $data['source_id']) {
                throw new InvalidArgumentException('普通单据不能关联退货原单');
            }
            $old = $id ? $this->row('crm_order', $id, true) : array();
            if ($old) {
                $this->version($old, $input);
                if ($old['status'] !== 'draft' || $old['kind'] !== $kind || (int) $old['source_id'] !== $data['source_id']) {
                    throw new InvalidArgumentException('仅草稿可编辑，单据类型和原单不能变更');
                }
            }
            if ($return) {
                $data['party_id'] = (int) $source['party_id'];
                $data['party_name'] = $source['party_name'];
            } elseif (in_array($kind, array('purchase','sale'), true)) {
                $party = $this->row('crm_party', $data['party_id']);
                if (!$party['active'] || $party['kind'] !== ($kind === 'sale' ? 'customer' : 'supplier')) {
                    throw new InvalidArgumentException('请选择启用中的对应客户或供应商');
                }
                $data['party_name'] = $party['name'];
            } else {
                $data['party_id'] = 0;
                $data['party_name'] = '';
            }
            $normalized = array();
            $seen = array();
            $total = 0;
            foreach ($lines as $line) {
                if (!is_array($line)) {
                    throw new InvalidArgumentException('商品明细格式不正确');
                }
                $qty = CrmRules::integer(isset($line['quantity']) ? $line['quantity'] : '', '商品数量', 1000000, 1);
                $sourceLine = $return ? $this->row('crm_order_line', isset($line['source_line_id']) ? $line['source_line_id'] : 0) : array();
                if ($return && ((int) $sourceLine['order_id'] !== (int) $source['id'] || $qty > (int) $sourceLine['quantity'] - (int) $sourceLine['returned_qty'])) {
                    throw new InvalidArgumentException('退货商品不属于原单或数量超过可退数量');
                }
                $product = $return ? $sourceLine : $this->row('crm_product', isset($line['product_id']) ? $line['product_id'] : 0);
                if (!$return && !$product['active']) {
                    throw new InvalidArgumentException('商品已停用');
                }
                $pid = $return ? (int) $product['product_id'] : (int) $product['id'];
                if (isset($seen[$pid])) {
                    throw new InvalidArgumentException('同一单据内商品不可重复，请合并数量');
                }
                $seen[$pid] = true;
                $price = $return ? (int) $sourceLine['price_cents'] : CrmRules::money(isset($line['price']) ? $line['price'] : '');
                $amount = CrmRules::lineTotal($qty, $price);
                $total += $amount;
                if ($total > CrmRules::MAX_MONEY) {
                    throw new InvalidArgumentException('单据总金额不能达到十亿元');
                }
                $normalized[] = array('product_id'=>$pid, 'sku'=>$product['sku'], 'name'=>$product['name'], 'unit'=>$product['unit'],
                    'quantity'=>$qty, 'price_cents'=>$price, 'total_cents'=>$amount, 'source_line_id'=>$return ? (int) $sourceLine['id'] : 0);
            }
            $data['total_cents'] = $total;
            $data['owner_uid'] = $return ? $source['owner_uid'] : $this->owner($input, $old);
            $data['owner_confirmed'] = $return ? $source['owner_confirmed'] : 1;
            $data['updated_at'] = time();
            $data['version'] = $old ? (int) $old['version'] + 1 : 1;
            if ($old) {
                DB::update('crm_order', $data, array('id'=>$id));
                DB::delete('crm_order_line', array('order_id'=>$id));
            } else {
                $data['created_at'] = time();
                $data['creator_uid'] = $this->uid;
                $id = (int) DB::insert('crm_order', $data, true);
            }
            foreach ($normalized as $line) {
                DB::insert('crm_order_line', array('order_id'=>$id) + $line);
            }
            $this->audit('order', $id, $old ? 'edit' : 'create', $old, array('record'=>$data, 'lines'=>$normalized));
            return $id;
        });
    }

    public function post($input)
    {
        $this->access();
        $id = $this->id($input);
        $expected = CrmRules::integer(isset($input['version']) ? $input['version'] : 0, '版本号', 4294967295, 1);
        return $this->execute('post', $input, array($id, $expected), function () use ($id, $input) {
            $preview = $this->row('crm_order', $id);
            $source = CrmRules::isReturn($preview['kind']) ? $this->row('crm_order', $preview['source_id'], true) : array();
            $order = $this->row('crm_order', $id, true);
            $this->salesWrite($order['kind']);
            $this->version($order, $input);
            if ($order['status'] !== 'draft') {
                throw new InvalidArgumentException('仅草稿可过账');
            }
            if ($order['kind'] === 'sale' && !$order['owner_confirmed']) throw new RuntimeException('请先编辑草稿并核定归属销售',409);
            if (strpos($order['kind'], 'adjust_') === 0) {
                $this->access(true);
            }
            if (!$source && (int) $order['party_id']) {
                $party = $this->row('crm_party', $order['party_id']);
                if (!$party['active']) {
                    throw new InvalidArgumentException('往来单位已停用');
                }
            }
            $lines = DB::fetch_all('SELECT * FROM %t WHERE order_id=%d ORDER BY product_id', array('crm_order_line', $id));
            if (!$lines) {
                throw new InvalidArgumentException('单据没有商品明细');
            }
            foreach ($lines as $line) {
                $product = $this->row('crm_product', $line['product_id'], true);
                if (!$source && (!$product['active'] || $product['unit'] !== $line['unit'])) {
                    throw new InvalidArgumentException('商品已停用或单位已变更，请重新编辑单据');
                }
                if ($source) {
                    $origin = $this->row('crm_order_line', $line['source_line_id'], true);
                    if ($source['status'] !== 'posted' || (int) $origin['order_id'] !== (int) $source['id'] ||
                        (int) $line['quantity'] > (int) $origin['quantity'] - (int) $origin['returned_qty']) {
                        throw new RuntimeException('原单可退数量已变化，请重新编辑退货单', 409);
                    }
                    if ($product['unit'] !== $line['unit']) {
                        throw new InvalidArgumentException('商品计量单位已变化，不能按旧单位退货');
                    }
                    DB::update('crm_order_line', array('returned_qty'=>(int) $origin['returned_qty'] + (int) $line['quantity']), array('id'=>$origin['id']));
                }
                $delta = CrmRules::direction($order['kind']) * (int) $line['quantity'];
                $stock = (int) $product['stock'] + $delta;
                if ($stock < 0 || $stock > CrmRules::MAX_STOCK) {
                    throw new InvalidArgumentException($product['name'] . ($stock < 0 ? '：库存不足，不能出库' : '：库存超过上限'));
                }
                DB::update('crm_product', array('stock'=>$stock, 'version'=>(int) $product['version'] + 1, 'updated_at'=>time()), array('id'=>$product['id']));
                DB::insert('crm_stock', array('product_id'=>$product['id'], 'order_id'=>$id, 'line_id'=>$line['id'],
                    'delta'=>$delta, 'balance'=>$stock, 'actor_uid'=>$this->uid, 'created_at'=>time()));
            }
            if ($source) {
                DB::update('crm_order', array('returned_cents'=>(int) $source['returned_cents'] + (int) $order['total_cents'],
                    'version'=>(int) $source['version'] + 1, 'updated_at'=>time()), array('id'=>$source['id']));
            }
            DB::update('crm_order', array('status'=>'posted', 'version'=>(int) $order['version'] + 1, 'updated_at'=>time()), array('id'=>$id));
            if ($order['kind'] === 'sale') CrmCommission::snapshot($id);
            CrmCommission::sync($source ? $source['id'] : $id);
            $this->audit('order', $id, 'post', $order, array('status'=>'posted', 'source_id'=>$order['source_id']));
            if ($source) {
                $this->audit('order', $source['id'], 'return', array(), array('return_id'=>$id, 'amount_cents'=>$order['total_cents']));
            }
            return $id;
        });
    }

    public function cancel($input)
    {
        $id = $this->id($input);
        $reason = CrmRules::text(isset($input['reason']) ? $input['reason'] : '', '取消原因', 500, true);
        return $this->execute('cancel', $input, array($id, isset($input['version']) ? $input['version'] : 0, $reason), function () use ($id, $input, $reason) {
            $order = $this->row('crm_order', $id, true);
            $this->salesWrite($order['kind']);
            $this->version($order, $input);
            if ($order['status'] !== 'draft') {
                throw new InvalidArgumentException('仅草稿可取消，已过账单据请办理退货');
            }
            if (strpos($order['kind'], 'adjust_') === 0) {
                $this->access(true);
            }
            DB::update('crm_order', array('status'=>'cancelled', 'version'=>(int) $order['version'] + 1, 'updated_at'=>time()), array('id'=>$id));
            $this->audit('order', $id, 'cancel', $order, array('reason'=>$reason));
            return $id;
        });
    }

    public function payment($input)
    {
        $this->manager();
        $id = $this->id($input);
        $data = array('direction'=>CrmRules::choice(isset($input['direction']) ? $input['direction'] : '', array('normal','refund'), '收付款方向'),
            'amount_cents'=>CrmRules::money(isset($input['amount']) ? $input['amount'] : '', false),
            'entry_date'=>CrmRules::date(isset($input['entry_date']) ? $input['entry_date'] : ''),
            'note'=>CrmRules::text(isset($input['note']) ? $input['note'] : '', '收付款备注', 1000));
        return $this->execute('payment', $input, array($id, isset($input['version']) ? $input['version'] : 0, $data), function () use ($id, $input, $data) {
            $order = $this->row('crm_order', $id, true);
            if ($order['kind'] === 'purchase' || $data['direction'] === 'refund') $this->manager();
            $this->version($order, $input);
            if ($order['status'] !== 'posted' || !in_array($order['kind'], array('sale','purchase'), true)) {
                throw new InvalidArgumentException('仅已过账采购 / 销售原单可登记款项');
            }
            $balance = CrmRules::balance($order['total_cents'], $order['returned_cents'], $order['paid_cents']);
            $refund = $data['direction'] === 'refund';
            if ($data['amount_cents'] > $balance[$refund ? 'refund_due' : 'remaining']) {
                throw new InvalidArgumentException('金额超过待收付或待退款余额');
            }
            $confirmed = $this->admin || $this->finance;
            if (!$confirmed) {
                $pending = (int) DB::result_first("SELECT COALESCE(SUM(amount_cents),0) FROM %t WHERE order_id=%d AND status='active' AND confirmed=0",array('crm_payment',$id));
                if ($pending + $data['amount_cents'] > $balance['remaining']) throw new InvalidArgumentException('待确认收款已占用余额，请先由财务核对');
            }
            $payment = (int) DB::insert('crm_payment', $data + array('order_id'=>$id, 'actor_uid'=>$this->uid, 'created_at'=>time(),
                'confirmed'=>$confirmed ? 1 : 0, 'confirmed_by'=>$confirmed ? $this->uid : 0, 'confirmed_at'=>$confirmed ? time() : 0), true);
            DB::update('crm_order', array('paid_cents'=>(int) $order['paid_cents'] + ($confirmed ? ($refund ? -1 : 1) * $data['amount_cents'] : 0),
                'version'=>(int) $order['version'] + 1, 'updated_at'=>time()), array('id'=>$id));
            CrmCommission::sync($id);
            $this->audit('order', $id, 'payment', array(), array('payment_id'=>$payment) + $data);
            return $payment;
        });
    }

    public function voidPayment($input)
    {
        $this->manager();
        $id = $this->id($input);
        $reason = CrmRules::text(isset($input['reason']) ? $input['reason'] : '', '作废原因', 500, true);
        return $this->execute('voidPayment', $input, array($id, $reason), function () use ($id, $reason) {
            $preview = $this->row('crm_payment', $id);
            $order = $this->row('crm_order', $preview['order_id'], true);
            $payment = $this->row('crm_payment', $id, true);
            if ($payment['status'] !== 'active') {
                throw new InvalidArgumentException('该款项已作废');
            }
            $paid = (int) $order['paid_cents'] - ($payment['confirmed'] ? ($payment['direction'] === 'refund' ? -1 : 1) * (int) $payment['amount_cents'] : 0);
            if ($paid < 0 || $paid > (int) $order['total_cents']) {
                throw new InvalidArgumentException('款项已有后续退款关联，请先作废后续款项');
            }
            DB::update('crm_payment', array('status'=>'void'), array('id'=>$id));
            DB::update('crm_order', array('paid_cents'=>$paid, 'version'=>(int) $order['version'] + 1, 'updated_at'=>time()), array('id'=>$order['id']));
            CrmCommission::sync($order['id']);
            $this->audit('order', $order['id'], 'voidPayment', $payment, array('reason'=>$reason, 'payment_id'=>$id));
            return $id;
        });
    }

    private function decorate($entity, $row)
    {
        if ($entity === 'products') {
            $row['buy_price'] = CrmRules::decimal($row['buy_cents']);
            $row['sell_price'] = CrmRules::decimal($row['sell_cents']);
            $row['warning'] = (int) $row['active'] === 1 && (int) $row['stock'] <= (int) $row['low_stock'];
            $row['commission_percent'] = CrmRules::decimal($row['commission_rate']);
            if (!$this->finance) {
                foreach (array('buy_cents','buy_price','commission_mode','commission_rate','commission_percent','note') as $field) unset($row[$field]);
            }
        } elseif ($entity === 'orders') {
            $row['owner_name'] = DB::result_first('SELECT username FROM %t WHERE uid=%d',array('user',$row['owner_uid']));
            $row['creator_name'] = DB::result_first('SELECT username FROM %t WHERE uid=%d',array('user',$row['creator_uid']));
            $balance = CrmRules::balance($row['total_cents'], $row['returned_cents'], $row['paid_cents']);
            if (!in_array($row['kind'], array('sale','purchase'), true)) {
                $balance['remaining'] = 0;
                $balance['refund_due'] = 0;
            }
            foreach (array('total'=>'total_cents','returned'=>'returned_cents','paid'=>'paid_cents') as $key=>$field) {
                $row[$key] = CrmRules::decimal($row[$field]);
            }
            foreach ($balance as $key=>$value) {
                $row[$key] = CrmRules::decimal($value);
            }
            $row['number'] = 'CRM-' . str_pad((string) $row['id'], 6, '0', STR_PAD_LEFT);
            if (!$this->finance) unset($row['eligible_cents']);
        }
        return $row;
    }

    public function listing($entity, $filter, $export = false)
    {
        $this->access();
        $entity = CrmRules::choice($entity, array('parties','products','orders','stock','payments'), '列表');
        $tables = array('parties'=>'crm_party','products'=>'crm_product','orders'=>'crm_order','stock'=>'crm_stock','payments'=>'crm_payment');
        $where = array('1=1');
        if (!$this->finance) {
            if ($entity === 'payments') throw new RuntimeException('收付款台账请在财务模块查看',403);
            if ($entity === 'parties') $where[] = "r.kind='customer'";
            if ($entity === 'orders') $where[] = "r.kind IN ('sale','sale_return')";
            if ($entity === 'stock') $where[] = "o.kind IN ('sale','sale_return')";
        }
        if ($this->admin && !empty($filter['owner_uid']) && in_array($entity,array('parties','orders','stock','payments'),true)) {
            $where[] = DB::format((in_array($entity,array('stock','payments'),true) ? 'o' : 'r') . '.owner_uid=%d',
                array(CrmRules::integer($filter['owner_uid'],'销售人员',4294967295,1)));
        }
        if (!$this->admin && !$this->finance) {
            if ($entity === 'parties') $where[] = DB::format("r.kind='customer' AND r.owner_confirmed=1 AND r.owner_uid=%d",array($this->uid));
            if ($entity === 'orders') $where[] = DB::format("r.kind IN ('sale','sale_return') AND r.owner_confirmed=1 AND r.owner_uid=%d",array($this->uid));
            if (in_array($entity,array('stock','payments'),true)) $where[] = DB::format("o.kind IN ('sale','sale_return') AND o.owner_confirmed=1 AND o.owner_uid=%d",array($this->uid));
        }
        $q = CrmRules::text(isset($filter['q']) ? $filter['q'] : '', '关键词', 100);
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $fields = array('parties'=>array('r.name','r.contact','r.phone'), 'products'=>array('r.name','r.sku'),
                'orders'=>array('r.party_name','r.note'), 'stock'=>array('p.name','p.sku'), 'payments'=>array('o.party_name','r.note'));
            $search = array();
            foreach ($fields[$entity] as $field) {
                $search[] = DB::format($field . ' LIKE %s', array($like));
            }
            $where[] = '(' . implode(' OR ', $search) . ')';
        }
        foreach (array('kind','status','active','product_id','order_id','stage') as $key) {
            $allowed = array('parties'=>array('kind','active','stage'), 'products'=>array('active'), 'orders'=>array('kind','status'),
                'stock'=>array('product_id','order_id'), 'payments'=>array('order_id','status'));
            if (in_array($key, $allowed[$entity], true) && isset($filter[$key]) && $filter[$key] !== '') {
                if ($entity === 'orders' && $key === 'kind' && $filter[$key] === 'procurement') {
                    $where[] = "r.kind IN ('purchase','purchase_return')";
                } else {
                    $where[] = DB::format('r.' . $key . '=%s', array(CrmRules::text($filter[$key], '筛选条件', 30)));
                }
            }
        }
        if ($entity === 'products' && isset($filter['warning']) && $filter['warning'] === '1') {
            $where[] = 'r.stock<=r.low_stock AND r.active=1';
        }
        if ($entity === 'parties' && !empty($filter['followup'])) {
            $where[] = DB::format("r.kind='customer' AND r.active=1 AND r.next_date<>'' AND r.next_date" .
                ($filter['followup'] === 'today' ? '=' : '<') . '%s', array(date('Y-m-d')));
        } elseif ($entity === 'parties' && isset($filter['overdue']) && $filter['overdue'] === '1') {
            $where[] = DB::format("r.kind='customer' AND r.active=1 AND r.next_date<>'' AND r.next_date<=%s", array(date('Y-m-d')));
        }
        if ($entity === 'orders' && !empty($filter['balance'])) {
            $balance = CrmRules::choice($filter['balance'],array('remaining','refund','overdue'),'款项筛选');
            $where[] = "r.status='posted' AND r.kind IN ('sale','purchase')";
            $where[] = $balance === 'refund' ? 'CAST(r.paid_cents AS SIGNED)>CAST(r.total_cents AS SIGNED)-CAST(r.returned_cents AS SIGNED)' :
                'CAST(r.total_cents AS SIGNED)-CAST(r.returned_cents AS SIGNED)>CAST(r.paid_cents AS SIGNED)';
            if ($balance === 'overdue') $where[] = DB::format("r.due_date<>'' AND r.due_date<%s",array(date('Y-m-d')));
        }
        if ($entity === 'payments' && isset($filter['confirmed']) && $filter['confirmed'] !== '') {
            $where[] = DB::format('r.confirmed=%d',array(CrmRules::integer($filter['confirmed'],'确认状态',1)));
        }
        $start = CrmRules::date(isset($filter['start']) ? $filter['start'] : '', false);
        $end = CrmRules::date(isset($filter['end']) ? $filter['end'] : '', false);
        if ($start && $end && $start > $end) {
            throw new InvalidArgumentException('开始日期不能晚于结束日期');
        }
        $receiptDates = '';
        $receiptOrders = $entity === 'orders' && ($filter['receipts'] ?? '') === '1';
        if ($receiptOrders) {
            if ($start) $receiptDates .= DB::format(' AND rp.entry_date>=%s',array($start));
            if ($end) $receiptDates .= DB::format(' AND rp.entry_date<=%s',array($end));
            $where[] = "r.kind='sale' AND r.status='posted'";
            $where[] = "EXISTS(SELECT 1 FROM " . DB::table('crm_payment') . " rp WHERE rp.order_id=r.id AND rp.status='active' AND rp.confirmed=1" . $receiptDates . ")";
        } elseif (in_array($entity, array('orders','stock','payments'), true)) {
            $field = $entity === 'stock' ? 'o.entry_date' : 'r.entry_date';
            if ($start) $where[] = DB::format($field . '>=%s', array($start));
            if ($end) $where[] = DB::format($field . '<=%s', array($end));
        }
        $join = '';
        $select = 'r.*';
        if ($receiptOrders) {
            $select .= ",(SELECT COALESCE(SUM(CASE WHEN rp.direction='normal' THEN rp.amount_cents ELSE -CAST(rp.amount_cents AS SIGNED) END),0) FROM " .
                DB::table('crm_payment') . " rp WHERE rp.order_id=r.id AND rp.status='active' AND rp.confirmed=1" . $receiptDates . ") period_receipts_cents";
        }
        if ($entity === 'stock') {
            $join = ' LEFT JOIN ' . DB::table('crm_product') . ' p ON p.id=r.product_id LEFT JOIN ' . DB::table('crm_order') . ' o ON o.id=r.order_id';
            $select .= ',p.name,p.sku,p.unit,o.kind,o.entry_date';
        } elseif ($entity === 'payments') {
            $join = ' LEFT JOIN ' . DB::table('crm_order') . ' o ON o.id=r.order_id';
            $select .= ',o.kind,o.party_name';
        }
        $where = implode(' AND ', $where);
        $from = DB::table($tables[$entity]) . ' r' . $join;
        $total = (int) DB::result_first('SELECT COUNT(*) FROM ' . $from . ' WHERE %i', array($where));
        if ($export && $total > 20000) {
            throw new InvalidArgumentException('单次最多导出 20000 条，请缩小筛选范围');
        }
        $page = CrmRules::integer(isset($filter['page']) ? $filter['page'] : 1, '页码', 1000000, 1);
        $size = $export ? 20000 : 30;
        $offset = $export ? 0 : ($page - 1) * $size;
        $rows = DB::fetch_all('SELECT ' . $select . ' FROM ' . $from . ' WHERE %i ORDER BY r.id DESC LIMIT ' . $offset . ',' . $size, array($where));
        foreach ($rows as &$row) {
            $row = $this->decorate($entity, $row);
            if ($receiptOrders) $row['period_receipts'] = CrmRules::decimal($row['period_receipts_cents']);
            if ($entity === 'payments') {
                $row['amount'] = CrmRules::decimal($row['amount_cents']);
                $row['cash_direction'] = (($row['kind'] === 'sale') !== ($row['direction'] === 'refund')) ? '收入' : '支出';
            }
            if ($entity === 'stock' && !$this->finance) unset($row['balance']);
        }
        unset($row);
        if ($export) $this->audit('export', 0, $entity, array(), array('count'=>$total, 'filter'=>$filter));
        return array('rows'=>$rows, 'total'=>$total, 'page_size'=>30);
    }

    public function detail($entity, $id)
    {
        $this->access();
        $entity = CrmRules::choice($entity, array('party','product','order'), '详情');
        $row = $this->row('crm_' . $entity, $id);
        $data = array('record'=>$this->decorate($entity === 'party' ? 'parties' : $entity . 's', $row));
        if ($entity === 'party') {
            $data['followups'] = DB::fetch_all('SELECT f.*,u.username AS actor_name FROM %t f LEFT JOIN %t u ON u.uid=f.actor_uid WHERE f.party_id=%d ORDER BY f.id DESC LIMIT 100', array('crm_followup','user',$id));
        } elseif ($entity === 'order') {
            $data['lines'] = DB::fetch_all('SELECT * FROM %t WHERE order_id=%d ORDER BY id', array('crm_order_line',$id));
            foreach ($data['lines'] as &$line) {
                $line['price'] = CrmRules::decimal($line['price_cents']);
                $line['total'] = CrmRules::decimal($line['total_cents']);
                $line['returnable'] = (int) $line['quantity'] - (int) $line['returned_qty'];
                $line['cost'] = CrmRules::decimal($line['cost_cents']);
                $line['commission_percent'] = CrmRules::decimal($line['commission_rate']);
                if (!$this->finance) {
                    foreach (array('cost_cents','cost') as $field) unset($line[$field]);
                }
            }
            unset($line);
            $data['payments'] = DB::fetch_all('SELECT * FROM %t WHERE order_id=%d ORDER BY id DESC', array('crm_payment',$id));
            foreach ($data['payments'] as &$payment) $payment['amount'] = CrmRules::decimal($payment['amount_cents']);
            unset($payment);
            $data['returns'] = DB::fetch_all('SELECT id,kind,status,total_cents,entry_date FROM %t WHERE source_id=%d ORDER BY id DESC', array('crm_order',$id));
        }
        $data['logs'] = DB::fetch_all('SELECT a.id,a.action,a.created_at,a.after_json,u.username AS actor_name FROM %t a LEFT JOIN %t u ON u.uid=a.actor_uid WHERE a.entity=%s AND a.entity_id=%d ORDER BY a.id DESC LIMIT 100', array('crm_audit','user',$entity,$id));
        foreach ($data['logs'] as &$log) {
            $after = json_decode($log['after_json'], true);
            $log['reason'] = isset($after['reason']) ? $after['reason'] : '';
            unset($log['after_json']);
        }
        return $data;
    }

    public function summary()
    {
        $this->access();
        $totals = DB::fetch_first("SELECT
            COALESCE(SUM(CASE WHEN kind='sale' THEN total_cents-returned_cents ELSE 0 END),0) sales,
            COALESCE(SUM(CASE WHEN kind='purchase' THEN total_cents-returned_cents ELSE 0 END),0) purchases,
            COALESCE(SUM(CASE WHEN kind='sale' THEN GREATEST(0,CAST(total_cents AS SIGNED)-CAST(returned_cents AS SIGNED)-CAST(paid_cents AS SIGNED)) ELSE 0 END),0) receivable,
            COALESCE(SUM(CASE WHEN kind='purchase' THEN GREATEST(0,CAST(total_cents AS SIGNED)-CAST(returned_cents AS SIGNED)-CAST(paid_cents AS SIGNED)) ELSE 0 END),0) payable,
            COALESCE(SUM(CASE WHEN kind='sale' THEN GREATEST(0,CAST(paid_cents AS SIGNED)-CAST(total_cents AS SIGNED)+CAST(returned_cents AS SIGNED)) ELSE 0 END),0) customer_refund,
            COALESCE(SUM(CASE WHEN kind='purchase' THEN GREATEST(0,CAST(paid_cents AS SIGNED)-CAST(total_cents AS SIGNED)+CAST(returned_cents AS SIGNED)) ELSE 0 END),0) supplier_refund
            FROM %t WHERE status='posted' AND %i", array('crm_order', $this->admin || $this->finance ? '1=1' :
                DB::format("kind IN ('sale','sale_return') AND owner_confirmed=1 AND owner_uid=%d",array($this->uid))));
        foreach ($totals as &$value) $value = CrmRules::decimal($value);
        unset($value);
        $totals['products'] = (int) DB::result_first('SELECT COUNT(*) FROM %t WHERE active=1', array('crm_product'));
        $totals['low_stock'] = (int) DB::result_first('SELECT COUNT(*) FROM %t WHERE active=1 AND stock<=low_stock', array('crm_product'));
        $scope = $this->admin || $this->finance ? '1=1' : DB::format('owner_confirmed=1 AND owner_uid=%d',array($this->uid));
        $totals['customers'] = (int) DB::result_first("SELECT COUNT(*) FROM %t WHERE kind='customer' AND active=1 AND %i", array('crm_party',$scope));
        $totals['followups'] = (int) DB::result_first("SELECT COUNT(*) FROM %t WHERE kind='customer' AND active=1 AND next_date<>'' AND next_date<=%s AND %i", array('crm_party',date('Y-m-d'),$scope));
        if (!$this->finance) {
            unset($totals['purchases'],$totals['payable'],$totals['supplier_refund']);
        }
        return $totals;
    }

    public function confirmPayment($input)
    {
        $this->manager();
        return $this->execute('confirmPayment',$input,$input,function () use ($input) {
            $preview = $this->row('crm_payment',$this->id($input));
            $order = $this->row('crm_order',$preview['order_id'],true);
            $payment = $this->row('crm_payment',$preview['id'],true);
            if ($payment['status'] !== 'active') throw new RuntimeException('款项已作废',409);
            if ($payment['confirmed']) return $payment['id'];
            $balance = CrmRules::balance($order['total_cents'],$order['returned_cents'],$order['paid_cents']);
            if ($order['status'] !== 'posted' || $payment['amount_cents'] > $balance[$payment['direction'] === 'refund' ? 'refund_due' : 'remaining']) throw new RuntimeException('余额已变化，请核对款项',409);
            DB::update('crm_payment',array('confirmed'=>1,'confirmed_by'=>$this->uid,'confirmed_at'=>time()),array('id'=>$payment['id']));
            DB::update('crm_order',array('paid_cents'=>(int) $order['paid_cents'] + ($payment['direction'] === 'refund' ? -1 : 1) * $payment['amount_cents'],
                'version'=>(int) $order['version']+1,'updated_at'=>time()),array('id'=>$order['id']));
            CrmCommission::sync($order['id']);
            $this->audit('order',$order['id'],'confirmPayment',array(),array('payment_id'=>$payment['id']));
            return $payment['id'];
        });
    }

    public function roles()
    {
        $this->access(true);
        return FilepressRoles::members('sales');
    }

    public function users($q)
    {
        $this->access(true);
        $q = CrmRules::text($q, '用户名', 100);
        return DB::fetch_all('SELECT uid,username FROM %t WHERE username LIKE %s ORDER BY uid LIMIT 30', array('user','%' . addcslashes($q,'%_\\') . '%'));
    }

    public function role($input)
    {
        $this->access(true);
        $uid = CrmRules::integer(isset($input['uid']) ? $input['uid'] : 0, '用户编号', 4294967295, 1);
        $grant = CrmRules::integer(isset($input['grant']) ? $input['grant'] : '', '授权状态', 1);
        return $this->execute('role', $input, array($uid,$grant), function () use ($uid,$grant) {
            if (!DB::result_first('SELECT uid FROM %t WHERE uid=%d', array('user',$uid))) {
                throw new InvalidArgumentException('用户不存在');
            }
            $previousRole = FilepressRoles::role($uid);
            if ($grant) {
                DB::insert('crm_role', array('uid'=>$uid,'created_by'=>$this->uid,'created_at'=>time()), false, true);
            } else {
                DB::delete('crm_role', array('uid'=>$uid));
            }
            if ($grant || $previousRole === 'sales') {
                FilepressRoles::assign($uid, $grant ? 'sales' : 'none');
            }
            $this->audit('role', $uid, $grant ? 'grant' : 'revoke', array(), array());
            return $uid;
        });
    }
}
