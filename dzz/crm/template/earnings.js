/* global Vue, ElementPlus, ElementPlusLocaleZhCn, ElementPlusIconsVue */
(() => {
    'use strict';
    const boot = window.FilePressCrm;
    const copy = value => JSON.parse(JSON.stringify(value));
    const money = value => {
        const n = BigInt(value);
        const magnitude = n < 0n ? -n : n;
        return (n < 0n ? '-' : '') + (magnitude / 100n) + '.' + String(magnitude % 100n).padStart(2, '0');
    };
    const app = Vue.createApp({
        mixins: boot.finance ? [window.FilePressFinanceNavigation.mixin] : [],
        data() {
            return {
                boot, permissions: boot.permissions,
                view: boot.finance && boot.permissions.admin && new URL(window.location.href).searchParams.get('tab') === 'history' ? 'history'
                    : new URL(window.location.href).searchParams.get('tab') === 'payroll' ? 'payroll' : 'earnings',
                month: boot.today.slice(0, 7), owner: new URL(window.location.href).searchParams.get('owner_uid') || '', employeeFilter: new URL(window.location.href).searchParams.get('employee_id') || '', payrollRecipient: new URL(window.location.href).searchParams.get('employee_id') ? 'e' + new URL(window.location.href).searchParams.get('employee_id') : '', people: [], report: { team: [], rows: [] }, payrolls: [],
                dateRange: [new URL(window.location.href).searchParams.get('start') || boot.today.slice(0, 8) + '01', new URL(window.location.href).searchParams.get('end') || boot.today],
                commission: { rows: [], totals: {}, total: 0 }, commissionPage: 1, bucket: new URL(window.location.href).searchParams.get('bucket') || '',
                commissionMetrics: [{ key: 'expected', name: '预计提成（未达结算）' }, { key: 'available', name: '可结算提成' }, { key: 'approved', name: '已结算待发放' }, { key: 'paid', name: '已发放提成' }],
                payrollStatus: new URL(window.location.href).searchParams.get('status') || '', allMonths: new URL(window.location.href).searchParams.get('all_months') === '1',
                history: { rows: [], total: 0 }, historyPage: 1, loading: false, busy: false, error: '', serial: 0,
                statuses: { draft: '草稿', approved: '待发放', paid: '已发放' },
                modes: { none: '不计提成', revenue: '按营业额', profit: '按利润' },
                payFields: [{ key: 'base', name: '底薪' }, { key: 'bonus', name: '奖金' }, { key: 'supplement', name: '补发' }, { key: 'deduction', name: '扣款' }],
                ruleDialog: false, rule: {}, salaryDialog: false, salary: {}, payrollDialog: false, form: {}, payees: [],
                detailDialog: false, detail: null, payDialog: false, payDate: boot.today, paying: null,
                historyDialog: false, qualification: { lines: [] }
            };
        },
        computed: {
            workspace() { return 'index.php?mod=' + boot.module + (boot.finance ? '&area=business' : ''); },
            views() {
                const rows = [{ id: 'workspace', name: boot.finance ? '财务工作台' : '销售工作台' }, { id: 'earnings', name: this.permissions.manager ? '销售业绩与提成' : '我的业绩与提成' }, { id: 'payroll', name: boot.finance ? '工资结算' : '结算记录' }];
                if (this.permissions.admin && boot.finance) rows.push({ id: 'history', name: '历史订单核定' });
                return rows;
            },
            title() { return this.views.find(row => row.id === this.view)?.name || ''; },
            detailFields() { return [this.payFields[0], { key: 'commission', name: '提成' }, ...this.payFields.slice(1), { key: 'total', name: '应发工资' }]; }
        },
        mounted() {
            if (boot.ready) this.run(async () => { this.people = await this.api('people'); await this.refresh(); });
        },
        methods: {
            money,
            number(id) { return 'CRM-' + String(id).padStart(6, '0'); },
            timestamp(value) { return Number(value) ? new Date(Number(value) * 1000).toLocaleString('zh-CN', { hour12: false }) : '-'; },
            orderUrl(id) { return this.workspace + '&order=' + encodeURIComponent(id); },
            endpoint(action) { return 'index.php?mod=' + boot.module + '&area=earnings&action=' + action; },
            async api(action, data = {}, write = false) {
                const params = new URLSearchParams(data);
                if (write) params.set('csrf', boot.csrf);
                const response = await fetch(this.endpoint(action) + (write ? '' : '&' + params), {
                    method: write ? 'POST' : 'GET', credentials: 'same-origin', cache: 'no-store', body: write ? params : undefined
                });
                let result;
                try { result = await response.json(); } catch { throw new Error('服务响应异常，请检查登录状态'); }
                if (!response.ok || !result.success) throw new Error(result.msg || '操作失败');
                return result.data;
            },
            async run(task) {
                if (this.busy) return;
                this.busy = true;
                try { await task(); }
                catch (e) { if (e !== 'cancel' && e !== 'close') ElementPlus.ElMessage.error(e.message || '操作失败'); }
                finally { this.busy = false; }
            },
            filter() { return { month: this.month || boot.today.slice(0, 7), owner_uid: this.owner || '0',
                ...(this.view === 'earnings' || this.payrollStatus === 'paid' && this.allMonths ? { start: this.dateRange[0], end: this.dateRange[1] } : {}),
                ...(this.view === 'payroll' ? { status: this.payrollStatus, all_months: this.allMonths ? '1' : '0', employee_id: this.employeeFilter } : {}) }; },
            async refresh() {
                const serial = ++this.serial;
                this.loading = true; this.error = '';
                try {
                    const [data, commission, payees] = await Promise.all([
                        this.api(this.view === 'history' ? 'history' : this.view === 'payroll' ? 'payrolls' : 'earnings', this.view === 'history' ? { page: this.historyPage } : this.filter()),
                        this.view === 'earnings' ? this.api('commissions', { ...this.filter(), bucket: this.bucket, page: this.commissionPage }) : null,
                        this.view === 'payroll' && boot.finance ? this.api('payees', { month: this.month }) : null
                    ]);
                    if (serial !== this.serial) return;
                    if (payees) this.payees = payees;
                    if (this.view === 'history') this.history = data;
                    else if (this.view === 'payroll') this.payrolls = data;
                    else { this.report = data; this.commission = commission; }
                } catch (e) {
                    if (serial === this.serial) { this.error = e.message; this.report = { team: [], rows: [] }; this.payrolls = []; this.history = { rows: [], total: 0 }; }
                } finally { if (serial === this.serial) this.loading = false; }
            },
            switchView(view) {
                if (view === 'workspace') { window.location.href = boot.finance ? 'index.php?mod=finance' : this.workspace; return; }
                if (!this.views.some(row => row.id === view)) return;
                if (boot.finance) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('mod', 'finance');
                    url.searchParams.set('area', 'earnings');
                    url.searchParams.set('tab', view);
                    window.history.replaceState(null, '', url);
                }
                this.view = view; this.refresh();
            },
            selectBucket(value) { this.bucket = value; this.commissionPage = 1; this.refresh(); },
            teamSummary({ columns, data }) {
                return columns.map((column, index) => {
                    if (index === 0) return '合计';
                    if (column.property === 'pending') return data.reduce((sum, row) => sum + Number(row.pending), 0);
                    return money(data.reduce((sum, row) => sum + BigInt(String(row[column.property] || '0.00').replace('.', '')), 0n));
                });
            },
            install() { this.run(async () => { await this.api('install', {}, true); window.location.reload(); }); },
            editRule() { this.run(async () => { this.rule = await this.api('commissionRule'); this.ruleDialog = true; }); },
            saveRule() { this.run(async () => { await this.api('commissionRuleSave', { ...this.rule, commission_percent: this.rule.commission_mode === 'none' ? '0' : this.rule.commission_percent }, true); this.ruleDialog = false; ElementPlus.ElMessage.success('已保存，后续过账订单生效'); }); },
            editSalary() { this.salary = { owner_uid: this.owner || String(this.people[0]?.uid || ''), base: '0.00' }; this.salaryOwnerChanged(); this.salaryDialog = true; },
            salaryOwnerChanged() { this.salary.base = this.people.find(person => String(person.uid) === this.salary.owner_uid)?.base || '0.00'; },
            saveSalary() { this.run(async () => { await this.api('salarySave', this.salary, true); this.people = await this.api('people'); this.salaryDialog = false; ElementPlus.ElMessage.success('已保存'); }); },
            editPayroll(row) {
                this.run(async () => {
                    const month = row?.month || this.month;
                    this.payees = await this.api('payees', { month });
                    const selected = this.employeeFilter ? this.payees.find(person => String(person.employee_id) === this.employeeFilter)
                        : this.owner ? this.payees.find(person => String(person.uid) === this.owner) : this.payees[0];
                    this.form = row ? { ...copy(row), payee: row.employee_id ? 'e' + row.employee_id : 'u' + row.owner_uid }
                        : { payee: selected?.key || '', month, base: '0.00', bonus: '0.00', supplement: '0.00', deduction: '0.00', note: '' };
                    if (!row) this.payrollOwnerChanged();
                    this.payrollDialog = true;
                });
            },
            payrollOwnerChanged() {
                const person = this.payees.find(person => person.key === this.form.payee);
                this.form.owner_uid = person?.uid || 0;
                this.form.employee_id = person?.employee_id || 0;
                this.form.base = person?.base || '0.00';
            },
            changePayrollFilter() {
                const person = this.payees.find(person => person.key === this.payrollRecipient);
                this.employeeFilter = person?.employee_id ? String(person.employee_id) : '';
                this.owner = person && !person.employee_id ? String(person.uid) : '';
                this.refresh();
            },
            async payrollMonthChanged() {
                try { this.payees = await this.api('payees', { month: this.form.month }); this.payrollOwnerChanged(); }
                catch (e) { ElementPlus.ElMessage.error(e.message); }
            },
            savePayroll() {
                this.run(async () => {
                    const { owner_uid, employee_id, month, version, base, bonus, supplement, deduction, note } = this.form;
                    await this.api('payrollSave', { owner_uid, employee_id: employee_id || 0, month, version: version || 0, base, bonus, supplement, deduction, note }, true);
                    this.month = month; this.payrollDialog = false; await this.refresh(); ElementPlus.ElMessage.success('工资草稿已核算');
                });
            },
            showPayroll(row) { this.detail = copy(row); this.detailDialog = true; },
            approve(row) {
                this.run(async () => {
                    await ElementPlus.ElMessageBox.confirm('确认工资与提成明细无误并审核？审核后结算金额固定。', '审核工资', { type: 'warning', confirmButtonText: '审核通过', cancelButtonText: '取消' });
                    await this.api('payrollChange', { id: row.id, version: row.version, operation: 'approve' }, true); await this.refresh();
                });
            },
            openPay(row) { this.paying = copy(row); this.payDate = boot.today; this.payDialog = true; },
            pay() {
                this.run(async () => {
                    await this.api('payrollChange', { id: this.paying.id, version: this.paying.version, operation: 'pay', entry_date: this.payDate }, true);
                    this.payDialog = false; await this.refresh(); ElementPlus.ElMessage.success('已登记发放');
                });
            },
            editHistory(row) {
                this.run(async () => {
                    const data = await this.api('detail', { entity: 'order', id: row.id });
                    this.qualification = { id: row.id, version: data.record.version, owner_uid: '',
                        lines: data.lines.map(line => ({ id: line.id, sku: line.sku, name: line.name, cost: '', commission_mode: '', commission_percent: '' })) };
                    this.historyDialog = true;
                });
            },
            qualify() {
                this.run(async () => {
                    await ElementPlus.ElMessageBox.confirm('确认原订单归属、历史成本与提成比例？已收款对应的可结提成将计入本次核定月份。', '核定历史订单', { type: 'warning', confirmButtonText: '确认核定', cancelButtonText: '取消' });
                    await this.api('qualify', { id: this.qualification.id, version: this.qualification.version, owner_uid: this.qualification.owner_uid,
                        lines: JSON.stringify(this.qualification.lines.map(line => ({ ...line, commission_percent: line.commission_mode === 'none' ? '0' : line.commission_percent }))) }, true);
                    this.historyDialog = false; await this.refresh(); ElementPlus.ElMessage.success('已核定');
                });
            },
            exportCsv(type) {
                this.run(async () => {
                    const result = await fetch(this.endpoint('earningsExport'), { method: 'POST', credentials: 'same-origin', body: new URLSearchParams({ ...this.filter(), bucket: this.bucket, type: type || (this.view === 'payroll' ? 'payroll' : 'team'), csrf: boot.csrf }) });
                    if (!result.ok) { const error = await result.json(); throw new Error(error.msg || '导出失败'); }
                    const blob = await result.blob(); const url = URL.createObjectURL(blob);
                    const a = document.createElement('a'); a.href = url; a.download = this.view + '-' + this.month + '.csv';
                    document.body.appendChild(a); a.click(); a.remove(); setTimeout(() => URL.revokeObjectURL(url), 3000);
                });
            }
        }
    });
    Object.entries(ElementPlusIconsVue).forEach(([name, component]) => app.component(name, component));
    app.use(ElementPlus, { locale: ElementPlusLocaleZhCn });
    app.mount('#crm-app');
})();
