const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

const root = process.env.FILEPRESS_ROOT || path.resolve(__dirname, '..');
const brand = '\u7855\u4ebf\u516c\u53f8';
const previousBrand = '\u672a\u6765\u4e16\u754c';
const read = (filename) => fs.readFileSync(path.join(root, filename), 'utf8');

const brandedFiles = [
    'admin/login/login.php',
    'admin/system/intsystemupgrade.php',
    'core/template/default/common/about.htm',
    'core/template/default/common/container/pc/header_start.htm',
    'core/template/default/common/header_common.htm',
    'core/template/default/common/header_simple.htm',
    'core/template/default/common/header_simple_start.htm',
    'core/template/default/common/header_simple_start_none.htm',
    'core/template/default/common/header_start.htm',
    'core/template/default/common/mobile_about.htm',
    'core/template/default/common/mobile_simple_start.htm',
    'core/template/default/common/robot/header_simple_start_none.htm',
    'core/template/default/common/showmessage.htm',
    'dzz/collection/template/mobile/frame/header_simple_start.htm',
    'dzz/lang/updatelangvaldata.php',
    'dzz/manage/template/componets/footer.htm',
    'dzz/pichome/attrupgrade.php',
    'dzz/pichome/template/libraryview/pc/components/index/header.htm',
    'dzz/pichome/test.php',
    'dzz/pichome/upgradeFolderData.php',
    'dzz/pichome/upgradeFolderDataNum.php',
    'dzz/systeminfo/template/componets/footer.htm',
    'install/data/install_data.sql',
    'install/include/install_var.php',
    'install/language/zh-cn/lang.php',
    'user/login/template/pc/page/login_copyright.htm',
    'user/space/about.php',
];

for (const filename of brandedFiles) {
    test(`${filename}: uses the company brand`, () => {
        const source = read(filename);
        assert.ok(source.includes(brand));
        assert.ok(!source.includes(previousBrand));
    });
}

const header = read('dzz/pichome/template/libraryview/pc/components/index/header.htm');

test('the library header brands default names without changing custom library names', () => {
    const expression = header.match(/\{\{(DocumentVapp\.appname[\s\S]*?)\}\}/);
    assert.ok(expression);
    for (const appname of ['FilePress', 'filepress', 'FILEPRESS', brand, 'Custom Library', '']) {
        const actual = vm.runInNewContext(expression[1], { DocumentVapp: { appname } });
        const expected = appname.toLowerCase() === 'filepress' ? brand : appname;
        assert.equal(actual, expected);
    }
});

test('desktop and mobile logos share the company cache version', () => {
    const logos = [...header.matchAll(/src="(data\/attachment\/sitelogo\/[^"]+)"/g)];
    assert.equal(logos.length, 2);
    for (const [, src] of logos) {
        assert.equal(src, 'data/attachment/sitelogo/sitelogo.png?{VERHASH}-shouyi');
    }
});

test('the installer login subtitle preserves PHP serialized string lengths', () => {
    const sql = read('install/data/install_data.sql');
    const setting = sql.match(/VALUES \('loginset', '([^']+)'\)/);
    assert.ok(setting);
    const subtitle = setting[1].match(/s:8:"subtitle";s:(\d+):"([^"]*)";/);
    assert.ok(subtitle);
    assert.equal(subtitle[2], brand);
    for (const [, length, value] of setting[1].matchAll(/s:(\d+):"([^"]*)";/g)) {
        assert.equal(Buffer.byteLength(value, 'utf8'), Number(length), value);
    }
});
