const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

const root = process.env.FILEPRESS_ROOT || path.resolve(__dirname, '..');
const html = fs.readFileSync(path.join(root, 'admin/system/dist/index.html'), 'utf8');
const entry = html.match(/<script src="(admin\/system\/dist\/js\/index\.[^"]+)"><\/script>/);
assert.ok(entry, 'System tools must load their entry bundle');
const source = fs.readFileSync(path.join(root, entry[1].split('?')[0]), 'utf8');
const initializer = source.match(/\binitDataLeft\(\w+\)\s*\{[\s\S]*?\b\w+\.DataLeft=\w+\s*\}/);
assert.ok(initializer, 'System tools must initialize their navigation');

for (const language of ['zh', 'en']) {
    test(`${language}: system tools only show the cache menu after initialization`, () => {
        const context = vm.createContext({
            $: { t: (key) => `${language}:${key}` },
        });
        const { initDataLeft } = vm.runInContext(`({${initializer[0]}})`, context);
        const state = { DataLeft: [] };
        initDataLeft(state);
        assert.deepEqual(Array.from(state.DataLeft, (item) => ({
            name: item.name,
            text: item.text,
            icon: item.icon,
        })), [{
            name: 'updatecache',
            text: `${language}:updatecache`,
            icon: 'el-icon-refresh',
        }]);

        state.DataLeft.push({ name: 'cron' }, { name: 'systemupgrade' });
        initDataLeft(state);
        assert.deepEqual(Array.from(state.DataLeft, (item) => item.name), ['updatecache']);
    });
}

test('the menu bundle has a cache version shared by preload and script', () => {
    assert.match(entry[1], /\?v=system-tools-menu-1$/);
    assert.ok(html.includes(`<link href="${entry[1]}" rel="preload" as="script">`));
});
