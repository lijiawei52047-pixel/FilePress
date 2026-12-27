const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const { test } = require('node:test');
const root = path.resolve(__dirname, '..');
function component(file, permissions, finance = false, href = 'http://localhost/index.php') {
    let options;
    const app = { component() {}, use() {}, mount() {} };
    const window = { FilePressCrm: { permissions, module: finance ? 'finance' : 'crm', finance, area: finance ? 'business' : '', today: '2026-12-24' },
        FilePressFinance: { permissions, today: '2026-12-24' }, location: { href }, innerWidth: 1280,
        history: { replaceState(_state, _unused, url) { window.location.href = String(url); } } };
    const context = vm.createContext({
        window, document: { body: { classList: { add() {} } } }, Vue: { createApp(value) { options = value; return app; } },
        ElementPlus: {}, ElementPlusIconsVue: {}, ElementPlusLocaleZhCn: {}, URL, URLSearchParams
    });
    vm.runInContext(fs.readFileSync(path.join(root, 'dzz/finance/template/navigation.js'), 'utf8'), context);
    vm.runInContext(fs.readFileSync(path.join(root, file), 'utf8'), context);
    const mixins = options.mixins || [];
    const instance = { ...options.data(), ...Object.assign({}, ...mixins.map(mixin => mixin.methods)), ...options.methods };
    const computed = Object.assign({}, ...mixins.map(mixin => mixin.computed), options.computed);
    for (const [name, get] of Object.entries(computed)) Object.defineProperty(instance, name, { get: () => get.call(instance) });
    return { instance, window };
}
test('sales UI exposes own workflow without suppliers, purchases, cost editing or other payroll', () => {
    const { instance } = component('dzz/crm/template/crm.js', { uid: 2, staff: true, admin: false, manager: false });
    assert.ok(!instance.views.some(row => row.id === 'suppliers'));
    assert.deepEqual(Array.from(instance.newOrderKinds), ['sale']);
    assert.deepEqual(Object.keys(instance.filterKinds), ['sale', 'sale_return']);
    instance.view = 'products';
    assert.equal(instance.canCreate, false);
    assert.equal(instance.canWriteKind('sale'), true);
    assert.equal(instance.canWriteKind('purchase'), false);
    assert.ok(!instance.metrics.some(row => row.key === 'purchases'));
    assert.equal(instance.paymentStatus({ status: 'active', confirmed: 0 }), '待财务确认');
});
test('finance shell keeps the same navigation across business, earnings and payroll', () => {
    const role = { uid: 4, staff: true, finance: true, manager: true };
    const business = component('dzz/crm/template/crm.js', role, true);
    const earnings = component('dzz/crm/template/earnings.js', role, true);
    const main = component('dzz/finance/template/finance.js', role);
    assert.deepEqual(Array.from(business.instance.financeViews, item => item.id), Array.from(main.instance.financeViews, item => item.id));
    business.instance.view = 'suppliers';
    assert.equal(business.instance.financeSection, 'business');
    business.instance.financeNavigate('income');
    assert.equal(new URL(business.window.location.href, 'http://localhost').searchParams.get('tab'), 'income');
    business.instance.view = 'payments';
    assert.equal(business.instance.financeSection, 'cashflow');
    business.window.location.href = 'http://localhost/index.php?mod=finance&area=business&tab=payments';
    business.instance.refresh = () => {};
    business.instance.financeNavigate('business');
    assert.equal(business.instance.view, 'suppliers', 'business menu returns from payment details to suppliers');
    earnings.instance.boot.area = 'earnings';
    earnings.instance.refresh = () => {};
    earnings.instance.financeNavigate('payroll');
    assert.equal(earnings.instance.view, 'payroll');
    assert.equal(earnings.instance.financeSection, 'payroll');
    earnings.instance.financeNavigate('business');
    assert.match(earnings.window.location.href, /area=business&tab=suppliers/);
});
test('business tabs isolate procurement returns and retain product and stock operations', () => {
    const { instance, window } = component('dzz/crm/template/crm.js', { uid: 4, staff: true }, true);
    let refreshed = 0;
    instance.refresh = () => refreshed++;
    instance.switchBusinessTab('purchase_returns');
    assert.equal(instance.view, 'orders');
    assert.equal(instance.filters.kind, 'purchase_return');
    assert.equal(instance.businessTab, 'purchase_returns');
    assert.equal(instance.canCreate, false, 'returns are created from their original purchase order');
    assert.equal(instance.financeSection, 'business');
    assert.match(window.location.href, /tab=purchase_returns/);
    instance.switchBusinessTab('orders');
    assert.equal(instance.filters.kind, 'procurement');
    instance.switchBusinessTab('stock');
    assert.equal(instance.entity, 'stock');
    assert.equal(Object.keys(instance.filters).length, 0);
    instance.switchBusinessTab('products');
    assert.equal(instance.canCreate, true);
    assert.equal(refreshed, 4);
});
test('sales pages do not receive finance navigation and personal finance shows only reimbursements', () => {
    const { instance } = component('dzz/crm/template/crm.js', { uid: 2, staff: true }, false);
    assert.equal(instance.financeViews, undefined);
    const { instance: personal } = component('dzz/finance/template/finance.js', { uid: 2, staff: false });
    assert.deepEqual(Array.from(personal.financeViews, item => item.id), ['my']);
});
test('history qualification deep links remain restricted to financial administrators', () => {
    const href = 'http://localhost/index.php?mod=finance&area=earnings&tab=history';
    const admin = component('dzz/crm/template/earnings.js', { uid: 1, staff: true, admin: true }, true, href).instance;
    assert.equal(admin.view, 'history');
    const staff = component('dzz/crm/template/earnings.js', { uid: 4, staff: true, admin: false }, true, href).instance;
    assert.equal(staff.view, 'earnings');
});
test('finance business UI keeps sales read-only and navigates inside finance module', () => {
    const { instance, window } = component('dzz/crm/template/crm.js', { uid: 4, staff: true, finance: true, manager: true }, true);
    assert.ok(instance.views.some(row => row.id === 'suppliers'));
    assert.deepEqual(Array.from(instance.newOrderKinds), ['purchase']);
    assert.equal(instance.canWriteKind('sale'), false);
    assert.equal(instance.canWriteKind('purchase_return'), true);
    instance.switchView('payroll');
    assert.match(window.location.href, /mod=finance&area=earnings&tab=payroll/);
});
test('finance main navigation reaches business and payroll workspaces', () => {
    const { instance, window } = component('dzz/finance/template/finance.js', { uid: 4, staff: true });
    instance.switchView('business');
    assert.match(window.location.href, /mod=finance&area=business/);
    instance.switchView('payroll');
    assert.match(window.location.href, /mod=finance&area=earnings&tab=payroll/);
    assert.equal(instance.canVoid({ payroll: true, status: 'active' }), false);
});
test('sales earnings menus and money totals handle signed commission using integer cents', () => {
    const { instance } = component('dzz/crm/template/earnings.js', { uid: 2, staff: true, manager: false });
    assert.ok(!instance.views.some(row => row.id === 'history'));
    assert.equal(instance.orderUrl(7), 'index.php?mod=crm&order=7');
    assert.equal(instance.money(-110), '-1.10');
    assert.deepEqual(Array.from(instance.teamSummary({ columns: [{ property: 'owner_name' }, { property: 'sales' }],
        data: [{ sales: '100.01' }, { sales: '-0.02' }] })), ['合计', '99.99']);
});
test('administrator sales workspace keeps finance and procurement outside sales', () => {
    const { instance } = component('dzz/crm/template/crm.js', { uid: 1, staff: true, admin: true, manager: true });
    assert.ok(!instance.views.some(row => ['suppliers', 'payments', 'payroll', 'roles', 'finance'].includes(row.id)));
    assert.deepEqual(Array.from(instance.newOrderKinds), ['sale']);
    assert.equal(instance.canWriteKind('purchase'), false);
    instance.view = 'products';
    assert.equal(instance.canCreate, false);
    assert.equal(instance.commissionMetrics.length, 4);
});
test('commission drilldown preserves period, owner and settlement stage', () => {
    const { instance, window } = component('dzz/crm/template/crm.js', { uid: 1, staff: true, admin: true });
    instance.dashboardRange = ['2026-11-01', '2026-11-30']; instance.dashboardOwner = '3';
    instance.openCommission('available');
    const url = new URL(window.location.href, 'http://localhost');
    assert.equal(url.searchParams.get('owner_uid'), '3');
    assert.equal(url.searchParams.get('start'), '2026-11-01');
    assert.equal(url.searchParams.get('bucket'), 'available');
});
test('finance starts at the workbench and opens pending payroll across months', () => {
    const { instance, window } = component('dzz/finance/template/finance.js', { uid: 4, staff: true });
    assert.equal(instance.view, 'overview');
    assert.equal(instance.isList, false);
    instance.openTask('payroll_approved');
    assert.match(window.location.href, /all_months=1/);
    assert.match(window.location.href, /status=approved/);
});
test('sales receipt drilldown filters payment dates without excluding older orders', () => {
    const { instance } = component('dzz/crm/template/crm.js', { uid: 1, staff: true, admin: true });
    instance.refresh = () => {};
    instance.dashboardRange = ['2026-11-01', '2026-11-30']; instance.dashboardOwner = '3';
    instance.openTask('receipts');
    assert.equal(instance.view, 'orders');
    assert.equal(instance.filters.receipts, '1');
    assert.equal(instance.filters.owner_uid, '3');
    assert.equal(instance.filters.start, '2026-11-01');
    instance.openTask('orders');
    assert.equal(instance.filters.kind, 'sale');
    assert.equal(instance.filters.status, 'posted');
});
