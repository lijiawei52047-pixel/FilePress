/* global Vue, ElementPlus, ElementPlusLocaleZhCn, ElementPlusIconsVue */
(() => {
    'use strict';
    const boot = window.FilePressCrm;
    const newKey = () => {
        const bytes = new Uint8Array(20);
        window.crypto.getRandomValues(bytes);
        return Array.from(bytes, byte => byte.toString(16).padStart(2, '0')).join('');
    };
    const clone = value => JSON.parse(JSON.stringify(value));
    const money = cents => {
        const value = BigInt(cents);
        return (value < 0n ? '-' : '') + ((value < 0n ? -value : value) / 100n) + '.' +
            String((value < 0n ? -value : value) % 100n).padStart(2, '0');
    };
    const cents = value => {
        const match = /^(0|[1-9][0-9]{0,8})(?:\.([0-9]{1,2}))?$/.exec(String(value));
        if (!match) throw new Error('金额最多两位小数，且小于十亿元');
        return BigInt(match[1]) * 100n + BigInt((match[2] || '').padEnd(2, '0'));
    };
    const app = Vue.createApp({
        data() {
            return {
                boot, permissions: boot.permissions, view: 'overview', busy: false, loading: false, exporting: false,
                error: '', rows: [], total: 0, page: 1, summary: {}, recent: [], loadSerial: 0, detailSerial: 0,
                filters: {}, warningOnly: false, overdueOnly: false, keys: {},
                kinds: { purchase: '采购入库', sale: '销售出库', purchase_return: '采购退货', sale_return: '销售退货', adjust_in: '其他入库', adjust_out: '其他出库' },
                stages: { lead: '潜在客户', contacted: '已联系', quoted: '已报价', won: '已成交', lost: '已流失' },
                orderStatuses: { draft: '草稿', posted: '已过账', cancelled: '已取消' },
                paymentStatuses: { active: '有效', void: '已作废' },
                statuses: { draft: '草稿', posted: '已过账', cancelled: '已取消', active: '有效', void: '已作废' },
                actionLabels: { create: '新建', edit: '编辑', followup: '客户跟进', post: '确认过账', cancel: '取消单据', return: '退货过账', payment: '登记款项', voidPayment: '作废款项' },
                metrics: [{ key: 'sales', name: '销售净额' }, { key: 'purchases', name: '采购净额' }, { key: 'receivable', name: '待收客户款' }, { key: 'payable', name: '待付供应商款' }, { key: 'customer_refund', name: '待退客户款' }, { key: 'supplier_refund', name: '待收供应商退款' }],
                drawer: false, detailEntity: '', detail: {}, partyDialog: false, productDialog: false,
                orderDialog: false, paymentDialog: false, partyForm: {}, productForm: {}, orderForm: { lines: [], kind: 'sale' },
                paymentForm: {}, followForm: {}, partyOptions: [], productOptions: [], userOptions: [], roleUid: '',
                lookupLoading: false, lookupSerial: { parties: 0, products: 0, users: 0 },
                screenWidth: window.innerWidth, resizeHandler: null
            };
        },
        computed: {
            views() {
                const items = [{ id: 'overview', name: '销售工作台', icon: 'DataAnalysis' }, { id: 'customers', name: '客户与跟进', icon: 'User' },
                    { id: 'suppliers', name: '供应商', icon: 'OfficeBuilding' }, { id: 'products', name: '商品资料', icon: 'Goods' },
                    { id: 'orders', name: '采购与销售', icon: 'Tickets' }, { id: 'inventory', name: '库存与预警', icon: 'Box' },
                    { id: 'stock', name: '库存流水', icon: 'Sort' }, { id: 'payments', name: '收付款台账', icon: 'Coin' }];
                if (this.permissions.admin) items.push({ id: 'roles', name: '销售人员', icon: 'UserFilled' });
                return items;
            },
            viewTitle() { return this.views.find(item => item.id === this.view)?.name || ''; },
            entity() { return { customers: 'parties', suppliers: 'parties', products: 'products', inventory: 'products', orders: 'orders', stock: 'stock', payments: 'payments' }[this.view] || ''; },
            canCreate() { return ['customers', 'suppliers', 'products', 'orders'].includes(this.view); },
            isReturn() { return ['sale_return', 'purchase_return'].includes(this.orderForm.kind); },
            newOrderKinds() { return this.permissions.admin ? ['sale', 'purchase', 'adjust_in', 'adjust_out'] : ['sale', 'purchase']; },
            detailTitle() { return this.detail.record ? (this.detailEntity === 'order' ? this.detail.record.number : this.detail.record.name) : '详情'; },
            detailColumns() { return this.screenWidth < 600 ? 1 : 2; },
            paymentTitle() {
                const sale = this.detail.record?.kind === 'sale';
                return this.paymentForm.direction === 'refund' ? (sale ? '退还客户' : '收供应商退款') : (sale ? '登记收款' : '登记付款');
            },
            draftTotal() {
                try { return money(this.orderForm.lines.reduce((sum, line) => sum + cents(line.price) * BigInt(line.quantity || 0), 0n)); }
                catch { return '--'; }
            }
        },
        mounted() {
            this.resizeHandler = () => { this.screenWidth = window.innerWidth; };
            window.addEventListener('resize', this.resizeHandler);
            if (boot.ready && this.permissions.staff) this.refresh();
        },
        beforeUnmount() { window.removeEventListener('resize', this.resizeHandler); },
        methods: {
            number(id) { return 'CRM-' + String(id).padStart(6, '0'); },
            timestamp(value) { return Number(value) ? new Date(Number(value) * 1000).toLocaleString('zh-CN', { hour12: false }) : '-'; },
            async api(action, data = {}, write = false) {
                const url = new URL('index.php', window.location.href);
                url.searchParams.set('mod', 'crm');
                url.searchParams.set('action', action);
                const body = new URLSearchParams();
                for (const [key, value] of Object.entries(data)) {
                    if (value !== undefined && value !== null) (write ? body : url.searchParams).set(key, String(value));
                }
                if (write) body.set('csrf', boot.csrf);
                const response = await fetch(url.toString(), { method: write ? 'POST' : 'GET', credentials: 'same-origin', cache: 'no-store', body: write ? body : undefined });
                let json;
                try { json = await response.json(); } catch { throw new Error('服务返回异常，请检查登录状态或服务器日志'); }
                if (!response.ok || !json.success) throw new Error(json.msg || '操作失败');
                return json.data;
            },
            async run(callback) {
                if (this.busy) return;
                this.busy = true;
                try { await callback(); }
                catch (error) { if (error !== 'cancel' && error !== 'close') ElementPlus.ElMessage.error(error.message || '操作失败'); }
                finally { this.busy = false; }
            },
            params() {
                const data = { ...this.filters, entity: this.entity, page: this.page };
                if (this.view === 'customers' || this.view === 'suppliers') data.kind = this.view === 'customers' ? 'customer' : 'supplier';
                if (this.view === 'inventory' && this.warningOnly) data.warning = '1';
                if (this.view === 'customers' && this.overdueOnly) data.overdue = '1';
                return data;
            },
            async refresh() {
                const serial = ++this.loadSerial;
                this.loading = true;
                this.error = '';
                try {
                    if (this.view === 'overview') {
                        const [summary, recent] = await Promise.all([this.api('summary'), this.api('list', { entity: 'orders' })]);
                        if (serial !== this.loadSerial) return;
                        this.summary = summary; this.recent = recent.rows.slice(0, 10);
                    } else if (this.view === 'roles') {
                        const rows = await this.api('roles');
                        if (serial !== this.loadSerial) return;
                        this.rows = rows;
                    } else {
                        const result = await this.api('list', this.params());
                        if (serial !== this.loadSerial) return;
                        this.rows = result.rows; this.total = result.total;
                    }
                } catch (error) { if (serial === this.loadSerial) this.error = error.message; }
                finally { if (serial === this.loadSerial) this.loading = false; }
            },
            switchView(value) {
                this.view = value; this.filters = {}; this.page = 1; this.rows = []; this.warningOnly = false; this.overdueOnly = false;
                this.refresh();
            },
            applyFilters() { this.page = 1; this.refresh(); },
            changePage(page) { this.page = page; this.refresh(); },
            openOverdue() { this.view = 'customers'; this.filters = {}; this.page = 1; this.overdueOnly = true; this.refresh(); },
            openWarning() { this.view = 'inventory'; this.filters = {}; this.page = 1; this.warningOnly = true; this.refresh(); },
            showStock(product) { this.view = 'stock'; this.filters = { product_id: product.id }; this.page = 1; this.refresh(); },
            install() { this.run(async () => { await this.api('install', {}, true); window.location.reload(); }); },
            openCreate() {
                if (this.view === 'products') this.editProduct();
                else if (this.view === 'orders') this.newOrder();
                else this.editParty();
            },
            editParty(row) {
                this.partyForm = { id: 0, kind: this.view === 'suppliers' ? 'supplier' : 'customer', name: '', contact: '', phone: '', address: '', note: '', stage: 'lead', next_date: '', active: '1', ...clone(row || {}), request_key: newKey() };
                this.partyForm.active = String(this.partyForm.active);
                this.partyDialog = true;
            },
            saveParty() {
                this.run(async () => {
                    const data = await this.api('partySave', { ...this.partyForm, next_date: this.partyForm.next_date || '' }, true);
                    this.partyDialog = false; await this.refresh();
                    if (this.drawer && this.detailEntity === 'party') await this.showDetail('party', data.id);
                    ElementPlus.ElMessage.success('已保存');
                });
            },
            editProduct(row) {
                this.productForm = { id: 0, sku: '', name: '', unit: '件', buy_price: '0.00', sell_price: '0.00', low_stock: 0, active: '1', note: '', ...clone(row || {}), request_key: newKey() };
                this.productForm.low_stock = Number(this.productForm.low_stock);
                this.productForm.active = String(this.productForm.active);
                this.productDialog = true;
            },
            saveProduct() {
                this.run(async () => {
                    await this.api('productSave', this.productForm, true); this.productDialog = false;
                    await this.refresh(); ElementPlus.ElMessage.success('已保存');
                });
            },
            async showDetail(entity, id) {
                const serial = ++this.detailSerial;
                try {
                    const detail = await this.api('detail', { entity, id });
                    if (serial !== this.detailSerial) return;
                    this.detailEntity = entity; this.detail = detail;
                    this.followForm = { id, content: '', next_date: detail.record.next_date || '', request_key: newKey() };
                    this.drawer = true;
                } catch (error) { ElementPlus.ElMessage.error(error.message); }
            },
            showOrderRow(row) { this.showDetail('order', row.id); },
            saveFollowup() {
                this.run(async () => {
                    await this.api('followup', { ...this.followForm, next_date: this.followForm.next_date || '' }, true);
                    await this.showDetail('party', this.followForm.id); await this.refresh();
                    ElementPlus.ElMessage.success('已添加跟进');
                });
            },
            newOrder() {
                this.orderForm = { id: 0, kind: 'sale', party_id: '', source_id: 0, entry_date: boot.today, note: '', lines: [], request_key: newKey() };
                this.partyOptions = []; this.productOptions = []; this.addLine(); this.orderDialog = true;
            },
            addLine() { this.orderForm.lines.push({ key: newKey(), product_id: '', quantity: 1, price: '0.00' }); },
            removeLine(index) { this.orderForm.lines.splice(index, 1); },
            orderKindChanged() {
                this.orderForm.party_id = ''; this.partyOptions = []; this.orderForm.request_key = newKey();
                for (const line of this.orderForm.lines) this.productChanged(line);
            },
            async lookup(type, q) {
                const serial = ++this.lookupSerial[type];
                this.lookupLoading = true;
                try {
                    let result;
                    if (type === 'users') result = await this.api('users', { q });
                    else result = (await this.api('list', { entity: type, q, active: '1', ...(type === 'parties' ? { kind: this.orderForm.kind === 'sale' ? 'customer' : 'supplier' } : {}) })).rows;
                    if (serial !== this.lookupSerial[type]) return;
                    if (type === 'users') this.userOptions = result;
                    else if (type === 'products') this.productOptions = result;
                    else this.partyOptions = result;
                } catch (error) { ElementPlus.ElMessage.error(error.message); }
                finally { if (serial === this.lookupSerial[type]) this.lookupLoading = false; }
            },
            searchParties(q) { this.lookup('parties', q); },
            searchProducts(q) { this.lookup('products', q); },
            searchUsers(q) { this.lookup('users', q); },
            loadParties(visible) { if (visible) this.searchParties(''); },
            loadProducts(visible) { if (visible) this.searchProducts(''); },
            productOptionsFor(line) {
                const list = this.productOptions.slice();
                if (line.product && !list.some(item => String(item.id) === String(line.product.id))) list.unshift(line.product);
                return list;
            },
            productChanged(line) {
                const product = this.productOptionsFor(line).find(item => String(item.id) === String(line.product_id));
                if (product) {
                    line.product = clone(product);
                    line.price = this.orderForm.kind === 'sale' ? product.sell_price : product.buy_price;
                }
            },
            lineAmount(line) { try { return money(cents(line.price) * BigInt(line.quantity || 0)); } catch { return '--'; } },
            editOrder() {
                const record = this.detail.record;
                this.orderForm = { ...clone(record), party_id: String(record.party_id), request_key: newKey(),
                    lines: this.detail.lines.map(line => ({ ...clone(line), product_id: String(line.product_id), quantity: Number(line.quantity), key: newKey(),
                        product: { id: line.product_id, name: line.name, sku: line.sku, buy_price: line.price, sell_price: line.price } })) };
                this.partyOptions = record.party_id ? [{ id: record.party_id, name: record.party_name }] : [];
                this.productOptions = [];
                if (this.isReturn) {
                    this.run(async () => {
                        const source = await this.api('detail', { entity: 'order', id: record.source_id });
                        for (const line of this.orderForm.lines) {
                            line.returnable = Number(source.lines.find(item => String(item.id) === String(line.source_line_id))?.returnable || 0);
                        }
                        this.drawer = false; this.orderDialog = true;
                    });
                } else { this.drawer = false; this.orderDialog = true; }
            },
            createReturn() {
                const record = this.detail.record;
                const lines = this.detail.lines.filter(line => Number(line.returnable) > 0);
                if (!lines.length) { ElementPlus.ElMessage.warning('该单据已全部退货'); return; }
                this.orderForm = { id: 0, kind: record.kind === 'sale' ? 'sale_return' : 'purchase_return', party_id: record.party_id, source_id: record.id,
                    entry_date: boot.today, note: '', request_key: newKey(), lines: lines.map(line => ({ ...clone(line), source_line_id: line.id, quantity: Number(line.returnable), key: newKey() })) };
                this.drawer = false; this.orderDialog = true;
            },
            saveOrder() {
                this.run(async () => {
                    if (!this.orderForm.lines.length || this.orderForm.lines.some(line => !Number.isInteger(line.quantity) || line.quantity < 1)) throw new Error('商品数量必须为正整数');
                    const lines = this.orderForm.lines.map(line => this.isReturn ? { source_line_id: line.source_line_id, quantity: line.quantity } :
                        { product_id: line.product_id, quantity: line.quantity, price: line.price });
                    const data = await this.api('orderSave', { ...this.orderForm, lines: JSON.stringify(lines) }, true);
                    this.orderDialog = false; await this.refresh(); await this.showDetail('order', data.id);
                    ElementPlus.ElMessage.success('草稿已保存');
                });
            },
            actionKey(action, record) {
                const name = action + ':' + record.id + ':' + record.version;
                if (!this.keys[name]) this.keys[name] = newKey();
                return this.keys[name];
            },
            async confirm(message, title) {
                await ElementPlus.ElMessageBox.confirm(message, title, { confirmButtonText: '确认', cancelButtonText: '取消', type: 'warning' });
            },
            postOrder() {
                this.run(async () => {
                    const record = clone(this.detail.record);
                    await this.confirm('确认过账并变更库存？过账后不能直接编辑。', '确认过账');
                    await this.api('post', { id: record.id, version: record.version, request_key: this.actionKey('post', record) }, true);
                    await this.showDetail('order', record.id); await this.refresh(); ElementPlus.ElMessage.success('已过账');
                });
            },
            async reason(title) {
                const result = await ElementPlus.ElMessageBox.prompt('原因', title, { confirmButtonText: '确认', cancelButtonText: '取消', inputValidator: value => !!value?.trim() || '请填写原因' });
                return result.value;
            },
            cancelOrder() {
                this.run(async () => {
                    const record = clone(this.detail.record);
                    const reason = await this.reason('取消单据');
                    await this.api('cancel', { id: record.id, version: record.version, reason, request_key: this.actionKey('cancel', record) }, true);
                    await this.showDetail('order', record.id); await this.refresh();
                });
            },
            openPayment(direction) {
                const record = this.detail.record;
                this.paymentForm = { id: record.id, version: record.version, direction, amount: direction === 'refund' ? record.refund_due : record.remaining,
                    entry_date: boot.today, note: '', request_key: newKey() };
                this.paymentDialog = true;
            },
            savePayment() {
                this.run(async () => {
                    await this.api('payment', this.paymentForm, true); this.paymentDialog = false;
                    await this.showDetail('order', this.paymentForm.id); await this.refresh(); ElementPlus.ElMessage.success('款项已登记');
                });
            },
            voidPayment(payment) {
                this.run(async () => {
                    const reason = await this.reason('作废款项');
                    await this.api('voidPayment', { id: payment.id, reason, request_key: this.actionKey('voidPayment', payment) }, true);
                    await this.showDetail('order', this.detail.record.id); await this.refresh();
                });
            },
            grantRole() {
                this.run(async () => {
                    await this.api('role', { uid: this.roleUid, grant: '1', request_key: newKey() }, true);
                    this.roleUid = ''; await this.refresh(); ElementPlus.ElMessage.success('已授权');
                });
            },
            revokeRole(user) {
                this.run(async () => {
                    await this.confirm('移除该用户的销售 CRM 权限？', '移除授权');
                    await this.api('role', { uid: user.uid, grant: '0', request_key: newKey() }, true); await this.refresh();
                });
            },
            async exportCsv() {
                if (this.exporting) return;
                this.exporting = true;
                try {
                    const body = new URLSearchParams({ ...this.params(), csrf: boot.csrf });
                    const response = await fetch('index.php?mod=crm&action=export', { method: 'POST', credentials: 'same-origin', body });
                    if (!response.ok) {
                        const result = await response.json(); throw new Error(result.msg || '导出失败');
                    }
                    const blob = await response.blob();
                    const url = URL.createObjectURL(blob);
                    const anchor = document.createElement('a');
                    anchor.href = url; anchor.download = 'crm-' + this.view + '-' + boot.today + '.csv';
                    document.body.appendChild(anchor); anchor.click(); anchor.remove();
                    setTimeout(() => URL.revokeObjectURL(url), 3000);
                } catch (error) { ElementPlus.ElMessage.error(error.message); }
                finally { this.exporting = false; }
            }
        }
    });
    Object.entries(ElementPlusIconsVue).forEach(([name, component]) => app.component(name, component));
    app.use(ElementPlus, { locale: ElementPlusLocaleZhCn });
    app.mount('#crm-app');
})();
