(function () {
    'use strict';
    const boot = window.FilePressFinance;
    document.body.classList.add('finance-page');
    const kinds = { income: '收入登记', expense: '支出登记', receivable: '应收', payable: '应付', reimbursement: '费用报销' };
    const statuses = { active: '有效', draft: '草稿', submitted: '待审核', approved: '待付款', rejected: '已退回', paid: '已付款', void: '已作废' };
    const viewNames = { overview: '财务工作台', cashflow: '收付款总台账', balances: '往来款明细', income: '收入登记', expense: '支出登记', obligations: '应收应付', reimbursement: '报销审核', reports: '统计与导出', business: '供应商与采购', earnings: '销售业绩与提成', payroll: '工资结算', my: '我的报销' };
    const actions = {
        create: '新建', edit: '编辑', submit: '提交审核', withdraw: '撤回', approve: '审核通过', reject: '退回',
        void: '作废', settle: '登记收付款', create_payment: '生成关联收支', reverse_payment: '冲回关联收支',
        upload_attachment: '添加凭证', download_attachment: '下载凭证', remove_attachment: '移除凭证'
    };
    function key() {
        const bytes = new Uint8Array(20);
        window.crypto.getRandomValues(bytes);
        return Array.from(bytes, n => n.toString(16).padStart(2, '0')).join('');
    }
    async function request(action, data, method) {
        method = method || 'GET';
        const url = new URL('index.php', document.baseURI);
        url.searchParams.set('mod', 'finance');
        url.searchParams.set('action', action);
        const options = { method, credentials: 'same-origin', cache: 'no-store', headers: { 'X-Requested-With': 'XMLHttpRequest' } };
        if (method === 'GET') {
            Object.entries(data || {}).forEach(([name, value]) => url.searchParams.set(name, value == null ? '' : String(value)));
        } else if (data instanceof FormData) {
            data.set('csrf', boot.csrf);
            options.body = data;
        } else {
            options.body = new URLSearchParams(Object.assign({}, data, { csrf: boot.csrf }));
        }
        const response = await fetch(url.toString(), options);
        let result;
        try {
            result = await response.json();
        } catch (error) {
            throw new Error('服务响应异常，请刷新页面或检查 PHP 错误日志');
        }
        if (!response.ok || !result.success) {
            throw new Error(result.msg || '操作失败');
        }
        return result.data;
    }
    const app = Vue.createApp({
        mixins: [window.FilePressFinanceNavigation.mixin],
        data() {
            return {
                boot, kinds, statuses, actions, permissions: boot.permissions,
                view: !boot.permissions.staff || boot.scope === 'my' ? 'my' : 'overview',
                dashboard: { cash: {}, open: {}, todos: {}, payroll: {}, team: [], ageing: [], trend: [], recent: [], crm_ready: true },
                dashboardRange: [boot.today.slice(0, 8) + '01', boot.today], dashboardPreset: 'month',
                cashMetrics: [{ key: 'income', label: '本期实收' }, { key: 'expense', label: '本期实付' }, { key: 'net', label: '本期净现金流' }, { key: 'balance', label: '累计收支结余' }],
                openMetrics: [{ key: 'receivable', label: '客户及其他待收款' }, { key: 'payable', label: '供应商及其他待付款' }, { key: 'customer_refund', label: '待退客户款' }, { key: 'supplier_refund', label: '待收供应商退款' }],
                trendMeasures: [{ key: 'income', label: '实收' }, { key: 'expense', label: '实付' }],
                obligationKind: 'receivable', rows: [], total: 0, page: 1, dateRange: null,
                filters: { q: '', status: '', kind: '', owner_uid: '' }, owners: [], summary: { totals: {}, categories: [] },
                metricLabels: [
                    { key: 'income', label: '实际收入' }, { key: 'expense', label: '实际支出' }, { key: 'net', label: '收支差额' },
                    { key: 'receivable', label: '未收金额' }, { key: 'payable', label: '未付金额' }, { key: 'reimbursement', label: '待审 / 待付报销' }
                ],
                roles: [], roleUid: '', userOptions: [], userLoading: false,
                loading: false, busy: false, exporting: false, uploading: false, error: '',
                editVisible: false, form: {}, settleVisible: false, settlement: {}, settlementKind: '',
                detailVisible: false, detailLoading: false, detail: { record: null, attachments: [], logs: [], payments: [] },
                loadSequence: 0, userSequence: 0, detailSequence: 0
            };
        },
        computed: {
            availableViews() {
                return Object.entries(viewNames).filter(([id]) => id === 'my' || (id === 'roles' ? this.permissions.admin : this.permissions.staff))
                    .map(([id, name]) => ({ id, name }));
            },
            viewTitle() { return viewNames[this.view]; },
            isList() { return !['overview', 'cashflow', 'balances', 'reports', 'roles'].includes(this.view); },
            workbenchKinds() { return this.view === 'cashflow' ? { income: '收入', expense: '支出' } : { receivable: '待收款', payable: '待付款', customer_refund: '待退客户款', supplier_refund: '待收供应商退款' }; },
            isReimbursement() { return ['my', 'reimbursement'].includes(this.view); },
            currentKind() { return this.isReimbursement ? 'reimbursement' : this.view === 'obligations' ? this.obligationKind : this.view; },
            filterStatuses() { return this.isReimbursement ? ['draft', 'submitted', 'approved', 'rejected', 'paid', 'void'] : ['active', 'void']; },
            ownDraft() {
                const r = this.detail.record;
                return r && r.kind === 'reimbursement' && Number(r.owner_uid) === this.permissions.uid && ['draft', 'rejected'].includes(r.status);
            },
            ownSubmitted() {
                const r = this.detail.record;
                return r && r.kind === 'reimbursement' && Number(r.owner_uid) === this.permissions.uid && r.status === 'submitted';
            },
            canAttach() {
                const r = this.detail.record;
                return r && (r.kind === 'reimbursement' ? this.ownDraft : this.permissions.staff && r.status === 'active');
            }
        },
        methods: {
            dashboardFilter() { return { start: this.dashboardRange?.[0] || boot.today.slice(0, 8) + '01', end: this.dashboardRange?.[1] || boot.today }; },
            presetChanged(value) {
                if (value === 'custom') return;
                this.dashboardRange = window.FilePressWorkbench.period(boot.today, value); this.refresh();
            },
            taskLabel(key) { return { payments: '待确认业务收款', refunds: '待处理退款', purchases: '待处理采购单', payroll_drafts: '待审核工资草稿', payroll_approved: '待发放工资', reimbursements: '待审核报销' }[key]; },
            navigate(view, filter = {}, area = '') {
                if (area) {
                    if (view === 'payroll' && filter.status === 'paid') filter.all_months = '1';
                    window.location.href = 'index.php?' + new URLSearchParams({ mod: 'finance', area, tab: view, ...filter }); return;
                }
                this.switchView(view);
                if (filter.start && filter.end) this.dateRange = [filter.start, filter.end];
                this.filters = { ...this.filters, ...filter };
                this.refresh();
            },
            openCash(key) { this.navigate('cashflow', { ...this.dashboardFilter(), all_time: key === 'balance' ? '1' : '', kind: ['income', 'expense'].includes(key) ? key : '' }); },
            openBalance(key) {
                this.navigate('balances', { kind: key });
            },
            openAgeing(row) { this.navigate('balances', { kind: 'receivable', age_bucket: row.key }); },
            showSource(row) {
                if (row.source === 'business') this.navigate('orders', { order: row.id }, 'business');
                else this.openDetail(row);
            },
            openTask(key) {
                if (key === 'payments') this.navigate('payments', { confirmed: '0', status: 'active' }, 'business');
                if (key === 'refunds') this.navigate('orders', { balance: 'refund' }, 'business');
                if (key === 'purchases') this.navigate('orders', { kind: 'procurement', status: 'draft' }, 'business');
                if (key === 'reimbursements') this.navigate('reimbursement', { status: 'submitted' });
                if (key.startsWith('payroll_')) this.navigate('payroll', { status: key === 'payroll_drafts' ? 'draft' : 'approved', all_months: '1' }, 'earnings');
            },
            showBusinessOrder(row) { this.navigate('orders', { order: row.id }, 'business'); },
            showSalesperson(row) { this.navigate('earnings', { ...this.dashboardFilter(), owner_uid: row.owner_uid }, 'earnings'); },
            timestamp(value) { return Number(value) ? new Date(Number(value) * 1000).toLocaleString('zh-CN', { hour12: false }) : '-'; },
            statusLabel(r) {
                if (['receivable', 'payable'].includes(r.kind) && r.status === 'active') {
                    return Number(r.remaining) === 0 ? '已结清' : Number(r.settled) > 0 ? '部分结算' : '未结算';
                }
                return statuses[r.status] || r.status;
            },
            statusType(r) {
                if (r.status === 'void' || r.status === 'rejected') return 'info';
                if (r.status === 'paid' || (['receivable', 'payable'].includes(r.kind) && Number(r.remaining) === 0)) return 'success';
                return ['submitted', 'approved'].includes(r.status) ? 'warning' : '';
            },
            canSettle(r) {
                return this.permissions.staff && (['receivable', 'payable'].includes(r.kind) && r.status === 'active' && Number(r.remaining) > 0 || r.kind === 'reimbursement' && r.status === 'approved');
            },
            canVoid(r) {
                if (r.payroll) return false;
                if (['paid', 'void'].includes(r.status) || Number(r.settled_cents) > 0) return false;
                return this.permissions.staff || r.kind === 'reimbursement' && this.ownDraft;
            },
            filterData() {
                return {
                    q: this.filters.q.trim(), status: this.view === 'reports' ? '' : this.filters.status,
                    kind: this.view === 'reports' ? this.filters.kind : this.currentKind,
                    start: this.dateRange && this.dateRange[0] || '', end: this.dateRange && this.dateRange[1] || '',
                    scope: this.view === 'my' ? 'my' : 'all', page: this.page,
                    owner_uid: this.view === 'my' ? '' : this.filters.owner_uid
                };
            },
            async install() {
                this.busy = true;
                try {
                    await ElementPlus.ElMessageBox.confirm('将创建独立财务数据表，不修改现有素材数据。', '初始化财务模块', { type: 'info', confirmButtonText: '初始化', cancelButtonText: '取消' });
                    await request('install', {}, 'POST');
                    window.location.reload();
                } catch (e) { this.notifyError(e); } finally { this.busy = false; }
            },
            switchView(view) {
                if (['business', 'earnings', 'payroll'].includes(view)) {
                    window.location.href = window.FilePressFinanceNavigation.url(view);
                    return;
                }
                if (!this.availableViews.some(v => v.id === view)) return;
                this.view = view;
                this.filters = { q: '', status: '', kind: '', owner_uid: '' };
                this.dateRange = null;
                this.page = 1;
                this.rows = [];
                this.total = 0;
                this.summary = { totals: {}, categories: [] };
                this.refresh();
            },
            applyFilters() { this.page = 1; this.refresh(); },
            async refresh() {
                if (!boot.ready) return;
                const sequence = ++this.loadSequence;
                this.loading = true;
                this.error = '';
                try {
                    if (this.view === 'overview') {
                        const dashboard = await request('dashboard', this.dashboardFilter());
                        if (sequence === this.loadSequence) this.dashboard = dashboard;
                    } else if (['cashflow', 'balances'].includes(this.view)) {
                        const data = await request(this.view, { ...this.filters, start: this.dateRange?.[0] || boot.today.slice(0, 8) + '01', end: this.dateRange?.[1] || boot.today, page: this.page });
                        if (sequence === this.loadSequence) { this.rows = data.rows; this.total = data.total; }
                    } else if (this.permissions.staff && this.view !== 'roles') {
                        const owners = await request('owners');
                        if (sequence === this.loadSequence) this.owners = owners;
                    }
                    if (['overview', 'cashflow', 'balances'].includes(this.view)) {
                        return;
                    } else if (this.view === 'roles') {
                        const roles = await request('roles');
                        if (sequence === this.loadSequence) this.roles = roles;
                    } else if (this.view === 'reports') {
                        const summary = await request('summary', this.filterData());
                        if (sequence === this.loadSequence) this.summary = summary;
                    } else {
                        const data = await request('list', this.filterData());
                        if (sequence === this.loadSequence) { this.rows = data.rows; this.total = data.total; }
                    }
                } catch (e) {
                    if (sequence === this.loadSequence) {
                        this.error = e.message;
                        this.rows = [];
                        this.total = 0;
                        this.summary = { totals: {}, categories: [] };
                    }
                } finally { if (sequence === this.loadSequence) this.loading = false; }
            },
            loadList() { this.refresh(); },
            openCreate() {
                this.form = { id: 0, kind: this.currentKind, title: '', party: '', amount: '', category: '', entry_date: boot.today, due_date: '', note: '', version: 0, request_key: key() };
                this.editVisible = true;
            },
            async openEdit(row) {
                try {
                    const data = await request('detail', { id: row.id });
                    if (!data.record.editable) throw new Error('记录已变化，当前不可编辑');
                    this.form = Object.assign({}, data.record);
                    this.editVisible = true;
                } catch (e) { this.notifyError(e); }
            },
            closeEditor(done) { if (!this.busy) done(); },
            closeDetail(done) { if (!this.busy && !this.uploading) { ++this.detailSequence; done(); } },
            async saveRecord() {
                if (this.busy) return;
                if (!this.form.title.trim() || !this.form.category.trim() || !this.form.amount || !this.form.entry_date) {
                    ElementPlus.ElMessage.warning('请完整填写名称、金额、类别和日期');
                    return;
                }
                this.busy = true;
                try {
                    const data = await request('save', this.form, 'POST');
                    this.editVisible = false;
                    await this.refresh();
                    await this.openDetail({ id: data.id });
                    ElementPlus.ElMessage.success(this.form.kind === 'reimbursement' ? '草稿已保存' : '记录已保存');
                } catch (e) { this.notifyError(e); } finally { this.busy = false; }
            },
            async openDetail(row) {
                const sequence = ++this.detailSequence;
                this.detailVisible = true;
                this.detailLoading = true;
                this.detail = { record: null, attachments: [], logs: [], payments: [] };
                try {
                    const detail = await request('detail', { id: row.id });
                    if (sequence === this.detailSequence) this.detail = detail;
                } catch (e) {
                    if (sequence === this.detailSequence) {
                        this.detailVisible = false;
                        this.notifyError(e);
                    }
                } finally { if (sequence === this.detailSequence) this.detailLoading = false; }
            },
            async reloadDetail() {
                if (this.detail.record) {
                    this.detail = await request('detail', { id: this.detail.record.id });
                }
            },
            async changeState(operation) {
                if (this.busy || this.uploading || !this.detail.record) return;
                this.busy = true;
                try {
                    let reason = '';
                    if (['reject', 'void'].includes(operation)) {
                        const answer = await ElementPlus.ElMessageBox.prompt('请输入处理原因', actions[operation], {
                            inputType: 'textarea', inputValidator: value => value && value.trim() && value.length <= 500 || '请输入 1 至 500 字的原因',
                            confirmButtonText: '确认', cancelButtonText: '取消'
                        });
                        reason = answer.value.trim();
                    } else {
                        await ElementPlus.ElMessageBox.confirm('确认' + actions[operation] + '这条报销记录？', actions[operation], { confirmButtonText: '确认', cancelButtonText: '取消' });
                    }
                    await request('change', { id: this.detail.record.id, version: this.detail.record.version, operation, reason }, 'POST');
                    await this.reloadDetail();
                    await this.refresh();
                    ElementPlus.ElMessage.success('操作成功');
                } catch (e) {
                    this.notifyError(e);
                    if (e instanceof Error) await this.reloadDetail().catch(() => {});
                } finally { this.busy = false; }
            },
            async openSettlement(row) {
                if (this.busy) return;
                try {
                    const data = await request('detail', { id: row.id });
                    if (!this.canSettle(data.record)) throw new Error('记录已变化，当前不可收付款');
                    this.settlementKind = data.record.kind;
                    this.settlement = { id: data.record.id, version: data.record.version, amount: data.record.remaining, entry_date: boot.today, note: '', request_key: key() };
                    this.settleVisible = true;
                } catch (e) { this.notifyError(e); }
            },
            async saveSettlement() {
                if (this.busy) return;
                this.busy = true;
                try {
                    await request('settle', this.settlement, 'POST');
                    this.settleVisible = false;
                    await this.refresh();
                    if (this.detailVisible) await this.reloadDetail();
                    ElementPlus.ElMessage.success('收付款已登记');
                } catch (e) { this.notifyError(e); } finally { this.busy = false; }
            },
            chooseFile() { if (!this.busy && !this.uploading) this.$refs.fileInput.click(); },
            async uploadFile(event) {
                const file = event.target.files[0];
                event.target.value = '';
                if (!file || this.uploading || !this.detail.record) return;
                if (file.size > 10 * 1024 * 1024 || !/\.(jpe?g|png|webp|pdf)$/i.test(file.name)) {
                    ElementPlus.ElMessage.warning('仅支持 10MB 以内的图片或 PDF');
                    return;
                }
                this.uploading = true;
                try {
                    const data = new FormData();
                    data.append('id', this.detail.record.id);
                    data.append('file', file);
                    await request('upload', data, 'POST');
                    await this.reloadDetail();
                    await this.refresh();
                    ElementPlus.ElMessage.success('凭证已添加');
                } catch (e) { this.notifyError(e); } finally { this.uploading = false; }
            },
            async removeAttachment(file) {
                if (this.busy || this.uploading) return;
                this.busy = true;
                try {
                    await ElementPlus.ElMessageBox.confirm('确认移除此附件？', '移除附件', { confirmButtonText: '移除', cancelButtonText: '取消', type: 'warning' });
                    await request('removeAttachment', { id: file.id }, 'POST');
                    await this.reloadDetail();
                    await this.refresh();
                } catch (e) { this.notifyError(e); } finally { this.busy = false; }
            },
            async searchUsers(q) {
                const sequence = ++this.userSequence;
                this.userLoading = true;
                try {
                    const users = await request('users', { q });
                    if (sequence === this.userSequence) this.userOptions = users;
                } catch (e) { this.notifyError(e); } finally { if (sequence === this.userSequence) this.userLoading = false; }
            },
            async grantRole() {
                if (this.busy || !this.roleUid) return;
                this.busy = true;
                try {
                    await ElementPlus.ElMessageBox.confirm('授权后该用户可查看、管理和导出全部财务记录。', '添加财务人员', { confirmButtonText: '确认授权', cancelButtonText: '取消', type: 'warning' });
                    await request('role', { uid: this.roleUid, grant: '1' }, 'POST');
                    this.roleUid = '';
                    await this.refresh();
                } catch (e) { this.notifyError(e); } finally { this.busy = false; }
            },
            async revokeRole(row) {
                if (this.busy) return;
                this.busy = true;
                try {
                    await ElementPlus.ElMessageBox.confirm('确认移除 ' + row.username + ' 的财务权限？', '移除财务人员', { confirmButtonText: '确认', cancelButtonText: '取消', type: 'warning' });
                    await request('role', { uid: row.uid, grant: '0' }, 'POST');
                    await this.refresh();
                } catch (e) { this.notifyError(e); } finally { this.busy = false; }
            },
            async exportCsv() {
                if (this.exporting) return;
                this.exporting = true;
                try {
                    const workbench = ['cashflow', 'balances'].includes(this.view);
                    const url = new URL('index.php?mod=finance&action=' + (workbench ? 'workbenchExport' : 'export'), document.baseURI);
                    const response = await fetch(url.toString(), { method: 'POST', credentials: 'same-origin', cache: 'no-store',
                        body: new URLSearchParams(Object.assign(workbench ? { ...this.filters, entity: this.view, start: this.dateRange?.[0] || boot.today.slice(0,8)+'01', end: this.dateRange?.[1] || boot.today } : this.filterData(), { csrf: boot.csrf })) });
                    if (!response.ok || !String(response.headers.get('content-type')).includes('text/csv')) {
                        const data = await response.json().catch(() => ({}));
                        throw new Error(data.msg || '导出失败');
                    }
                    const objectUrl = URL.createObjectURL(await response.blob());
                    const a = document.createElement('a');
                    a.href = objectUrl;
                    a.download = '财务记录-' + boot.today + '.csv';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(() => URL.revokeObjectURL(objectUrl), 1000);
                } catch (e) { this.notifyError(e); } finally { this.exporting = false; }
            },
            notifyError(error) {
                if (error === 'cancel' || error === 'close') return;
                ElementPlus.ElMessage.error(error && error.message || '操作失败');
            }
        },
        mounted() {
            const query = new URL(window.location.href).searchParams;
            const view = query.get('tab');
            if (this.permissions.staff && this.availableViews.some(row => row.id === view)) this.view = view;
            if (query.has('start') && query.has('end')) {
                this.dashboardRange = [query.get('start'), query.get('end')];
                this.dateRange = this.dashboardRange.slice();
            }
            this.refresh();
        }
    });
    app.use(ElementPlus, { locale: ElementPlusLocaleZhCn });
    Object.entries(ElementPlusIconsVue).forEach(([name, icon]) => app.component(name, icon));
    if (window.FilePressWorkbench) app.component('filepress-trend', window.FilePressWorkbench.trend);
    app.mount('#finance-app');
})();
