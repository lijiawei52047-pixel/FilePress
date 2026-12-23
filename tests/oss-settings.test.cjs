// Run: node tests/oss-settings.test.cjs
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const {spawnSync} = require('node:child_process');
const root = path.join(__dirname, '..');
const file = 'dzz/pichome/template/admin/pc/components/storage/ossDialog.htm';
const template = fs.readFileSync(path.join(root, file), 'utf8');
const script = /<script>([\s\S]*?)<\/script>/.exec(template)[1];
const requests = [];
const errors = [];
let fail = false;
let reloaded = false;
const context = vm.createContext({
    MOD_URL:'index.php?mod=pichome',
    axios:{async post(url, data) {
        requests.push({url, data});
        if (fail) return {data:{success:false, msg:'connection test failed'}};
        if (url.includes('getsettingdata')) return {data:{
            cloudname:'Video OSS', bucket:'test-bucket', region:'cn-hongkong',
            internalhostname:'https://oss-cn-hongkong-internal.aliyuncs.com', host:''
        }};
        return {data:{success:true, id:2}};
    }},
    window:{location:{reload() { reloaded = true; }}}
});
vm.runInContext(script + '\nthis.mixin = OssDialogMixin;', context);
const app = Object.assign(context.mixin.data(), context.mixin.methods, {
    $refs:{OssForm:{clearValidate() {}, async validate() { return true; }}},
    $message:{error(message) { errors.push(message); }}
});
function checkCompiledStoragePage() {
    const result = spawnSync(process.env.PHP_BINARY || 'php', [path.join(__dirname, 'storage-template-fixture.php')], {
        cwd:root, encoding:'utf8'
    });
    assert.ifError(result.error);
    assert.equal(result.status, 0, result.stderr);
    const page = JSON.parse(result.stdout);
    assert.doesNotMatch(page.compiled, /<\?php echo \$(?:refs|message);/, 'Vue instance properties must survive PHP compilation');
    let appOptions;
    let mountTarget;
    const runtime = vm.createContext({
        Vue:{createApp(options) {
            appOptions = options;
            return {use() {}, component() {}, config:{}, mount(target) { mountTarget = target; }};
        }},
        ElementPlus:{}, ElementPlusLocaleZhCn:{}, ElementPlusIconsVue:{}, comavatar:{}, international:{},
        MOD_URL:context.MOD_URL, axios:context.axios, window:context.window
    });
    let count = 0;
    for (const match of page.html.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/gi)) {
        new vm.Script(match[1], {filename:`storage-inline-${++count}.js`}).runInContext(runtime);
    }
    assert.equal(count, 6, 'all five storage mixins and the page bootstrap are checked');
    assert.equal(mountTarget, '#dzzoffice');
    assert.equal(appOptions.mixins.length, 5);
    const compiledApp = Object.assign(runtime.OssDialogMixin.data(), runtime.OssDialogMixin.methods, {
        $refs:app.$refs, $message:app.$message
    });
    return {page, compiledApp};
}
(async () => {
    await app.OssOpen(2);
    assert.equal(app.OssDialog.bucket, 'test-bucket');
    assert.equal(app.OssDialog.use_internal, true);
    assert.equal(app.OssDialog.access_id, '');
    assert.equal(app.OssDialog.access_key, '');
    await app.OssSave();
    assert.equal(reloaded, true);
    const saved = requests.at(-1).data;
    assert.equal(saved.bz, 'ALIOSS');
    assert.equal(saved.formhash, '{FORMHASH}');
    assert.equal(saved.access_key, '', 'editing retains secret on server');
    reloaded = false; fail = true;
    await app.OssSave();
    assert.equal(reloaded, false);
    assert.equal(app.OssDialog.loading, false);
    assert.equal(errors.at(-1), 'connection test failed');
    fail = false;
    await app.OssOpen(0);
    assert.equal(app.OssDialog.id, 0);
    assert.equal(app.OssDialog.bucket, '', 'new connection clears previous state');
    assert.equal(app.OssDialog.use_internal, false);

    const compiler = vm.createContext({console, setTimeout, clearTimeout});
    vm.runInContext(fs.readFileSync(path.join(root, 'static/vue/vue@3/vue.prod.js'), 'utf8'), compiler);
    const markup = template.replace(/<script>[\s\S]*?<\/script>/, '').replace(/\{lang\s+\w+\}/g, 'Label');
    compiler.Vue.compile(markup);
    const {page, compiledApp} = checkCompiledStoragePage();
    compiler.Vue.compile(page.html.replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, ''));
    reloaded = false;
    await compiledApp.OssOpen(2);
    assert.equal(compiledApp.OssDialog.bucket, 'test-bucket');
    await compiledApp.OssSave();
    assert.equal(reloaded, true);
    fail = true;
    await compiledApp.OssOpen(2);
    assert.equal(compiledApp.OssDialog.loading, false);
    assert.equal(errors.at(-1), 'connection test failed');
    fail = false;
    await compiledApp.OssOpen(0);
    assert.equal(compiledApp.OssDialog.visible, true);
    assert.equal(compiledApp.OssDialog.loading, false);
    console.log('PASS: OSS settings add/edit, blank credentials, save errors and PHP-compiled storage page bootstrap');
})().catch(error => { console.error(error); process.exitCode = 1; });
