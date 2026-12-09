const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const test = require('node:test');
const root = process.env.FILEPRESS_CRM_SOURCE || path.resolve(__dirname, '..');
const html = fs.readFileSync(path.join(root, 'dzz/crm/template/index.htm'), 'utf8');
test('Vue DOM templates have explicit closing tags and safe icon names', () => {
    assert.doesNotMatch(html, /<(?:el-[\w-]+|[A-Z][\w]*)\b(?:[^>"']|"[^"]*"|'[^']*')*\/>/);
    assert.doesNotMatch(html, /<[A-Z][A-Za-z]+(?:\s|\/|>)/);
    assert.match(html, /<arrow-left>/);
});
test('finance and CRM navigation coexist behind existing authentication', () => {
    const manage = fs.readFileSync(path.join(root, 'dzz/manage/index.php'), 'utf8');
    const personal = fs.readFileSync(path.join(root, 'user/my/index.php'), 'utf8');
    assert.match(manage, /Hook::listen\('adminlogin'\)/);
    for (const id of ['finance', 'crm']) {
        assert.ok(manage.includes("'id' => '" + id + "'"));
        assert.ok(personal.includes('filepress_' + id + '_staff'));
    }
    assert.match(personal, /Hook::listen\('check_login'\)/);
});
test('script uses isolated CRM APIs and no shared Axios POST serializer', () => {
    const script = fs.readFileSync(path.join(root, 'dzz/crm/template/crm.js'), 'utf8');
    assert.match(script, /fetch\(/);
    assert.doesNotMatch(script, /axios\./);
    assert.match(script, /getRandomValues/);
    assert.match(script, /BigInt/);
});
