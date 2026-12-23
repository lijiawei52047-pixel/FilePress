const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');
const root = path.resolve(__dirname, '..');
const html = fs.readFileSync(path.join(root, 'dzz/roles/template/index.htm'), 'utf8');
const source = fs.readFileSync(path.join(root, 'dzz/roles/template/roles.js'), 'utf8');

function harness() {
    const requests = [];
    let options;
    const context = vm.createContext({
        window: { FILEPRESS_ROLES: { formhash: 'test-form-token', options: {} } },
        Vue: { createApp(value) { options = value; return { component() {}, use() {}, mount() {} }; } },
        ElementPlusIconsVue: {}, ElementPlus: { ElMessage: { success() {} } },
        axios: {
            async get(url, data) { requests.push({ url, data }); return { data: { success: true, rows: [{ uid: 2, role: 'sales' }], total: 1 } }; },
            async post(url, data) { requests.push({ url, data }); return { data: { success: true } }; },
        },
    });
    vm.runInContext(source, context);
    return { state: Object.assign(options.data(), options.methods), requests };
}

test('role UI uses safe Vue tags and keeps administrator identity read-only', () => {
    assert.doesNotMatch(html, /<(?:el-[\w-]+|[A-Z][\w]*)\b(?:[^>"']|"[^"]*"|'[^']*')*\/>/);
    assert.match(html, /scope\.row\.role === 'admin'/);
    assert.match(html, /scope\.row\.role !== 'admin'/);
});

test('mobile personal navigation hides media shortcuts for business-only roles', () => {
    const mobile = fs.readFileSync(path.join(root, 'user/my/template/mobile/page/index.htm'), 'utf8');
    assert.match(mobile, /PICHOME_LIENCE>0 && FilepressRoles::media\(\)/);
    assert.match(mobile, /LICENSE_VERSION == 'Enterprise' && FilepressRoles::current\(\) === 'admin'/);
});

test('role list loads users and preserves the current role until saved', async () => {
    const { state } = harness();
    await state.load();
    assert.equal(state.rows[0].selected, 'sales');
    assert.equal(state.total, 1);
    state.rows[0].selected = 'finance';
    assert.equal(state.rows[0].role, 'sales');
});

test('saving a role sends CSRF token and updates the displayed module', async () => {
    const { state, requests } = harness();
    const row = { uid: 2, role: 'sales', selected: 'finance' };
    await state.save(row);
    assert.equal(requests[0].data.formhash, 'test-form-token');
    assert.equal(requests[0].data.role, 'finance');
    assert.equal(row.role, 'finance');
    assert.equal(state.saving, null);
});
