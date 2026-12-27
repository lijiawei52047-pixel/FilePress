const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const test = require('node:test');
const root = process.env.FILEPRESS_ROOT || path.resolve(__dirname, '..');
const html = fs.readFileSync(path.join(root, 'dzz/finance/template/index.htm'), 'utf8');
test('browser-parsed Vue templates do not use self-closing custom elements', () => {
    assert.doesNotMatch(html, /<(?:el-[\w-]+|[A-Z][\w]*)\b(?:[^>"']|"[^"]*"|'[^']*')*\/>/);
});
test('icons use browser-safe kebab-case names', () => {
    assert.doesNotMatch(html, /<[A-Z][A-Za-z]+(?:\s|\/|>)/);
    assert.match(html, /<info-filled/);
    const navigation = fs.readFileSync(path.join(root,'dzz/finance/template/navigation.js'),'utf8');
    assert.match(navigation, /<arrow-left>/);
});
test('new navigation does not change administrator-only management access', () => {
    const manage = fs.readFileSync(path.join(root,'dzz/manage/index.php'),'utf8');
    assert.match(manage, /Hook::listen\('adminlogin'\)/);
    assert.match(manage, /'id' => 'finance'/);
    const personal = fs.readFileSync(path.join(root,'user/my/index.php'),'utf8');
    assert.match(personal,/Hook::listen\('check_login'\)/);
    assert.match(personal,/'finance-my'/);
});
