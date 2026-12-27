const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const { test } = require('node:test');
const { execFileSync } = require('node:child_process');
const root = path.resolve(__dirname, '..');
const php = process.env.FILEPRESS_PHP || 'D:/phpstudy_pro/Extensions/php/php7.3.4nts/php.exe';
const compiledTemplates = JSON.parse(execFileSync(php, [path.join(__dirname, 'material-template-fixture.php')], { encoding: 'utf8', cwd: root }));
function deferred() {
    let resolve, reject;
    const promise = new Promise((yes, no) => { resolve = yes; reject = no; });
    return { promise, resolve, reject };
}
const tick = () => new Promise(resolve => setImmediate(resolve));
function sidebar(post) {
    const listeners = {};
    const context = vm.createContext({
        axios: { post, CancelToken: function (executor) { executor(() => {}); } },
        MOD_URL: 'index.php?mod=pichome', console: { log() {} },
        setTimeout, clearTimeout,
        window: { addEventListener: (name, callback) => listeners[name] = callback,
            removeEventListener: name => delete listeners[name] },
        RightTagMixin: {}, RightColorMixin: {}, RightFolderMixin: {}, RightTabMixin: {},
        RightPreviewMixin: {}, RightChatMixin: {}, AikeysMixin: {}
    });
    for (const file of ['file/js.htm', 'Jsindex.htm']) {
        const text = compiledTemplates[file];
        vm.runInContext(text.match(/<script[^>]*>([\s\S]*?)<\/script>/)[1], context);
    }
    const mixins = vm.runInContext('[RightFileMixin, RightMixin]', context);
    const errors = [], updates = [];
    const instance = { DocumentAppid: 'library', hassub: 0, LeftTree: { Currentkey: 'folder-a' },
        ImageDataParam: { data: [{ rid: 'a', desc: '', link: '', grade: 0 }, { rid: 'b', desc: '', link: '', grade: 0 }] },
        $message: { error: message => errors.push(message) },
        $refs: { RefImageLayout: { UpdateData: (...args) => updates.push(args) } },
        $nextTick(callback) { callback.call(this); } };
    for (const mixin of mixins) {
        if (mixin.data) Object.assign(instance, mixin.data());
        Object.assign(instance, mixin.methods);
    }
    instance.RightType = 'file';
    instance.RightActiveRid = ['a'];
    return { instance, errors, updates, listeners, mixins };
}
function inputFromTemplate(instance, flag, value) {
    const html = compiledTemplates['file/temp.htm'];
    const section = html.slice(html.indexOf("item.flag == '" + flag + "'"));
    const input = section.match(/<el-input\b[^>]*>/)[0];
    const expression = input.match(/@input="([^"]+)"/)[1];
    const scope = { $event: value };
    for (const [key, method] of Object.entries(instance)) {
        if (typeof method === 'function') scope[key] = method.bind(instance);
    }
    const context = vm.createContext(scope);
    vm.runInContext(/^\w+$/.test(expression) ? expression + '($event)' : expression, context);
}
test('the input template compiles without PHP variable warnings', () => {
    assert.deepEqual(compiledTemplates._errors, []);
    assert.doesNotMatch(compiledTemplates['file/temp.htm'], /<\?php/);
});
for (const [flag, value] of [['desc', 'Description from the input'], ['link', 'https://example.test/?a=1&b=2']]) {
    test('compiled ' + flag + ' input forwards its text to the save request', async () => {
        const calls = [];
        const { instance } = sidebar((url, data) => {
            calls.push({ url, data });
            return Promise.resolve({ data: { success: true } });
        });
        inputFromTemplate(instance, flag, value);
        await instance.RightFileFlushDrafts();
        assert.equal(calls.length, 1);
        assert.match(calls[0].url, new RegExp('flag=' + flag + '$'));
        assert.equal(calls[0].data.val, value);
        assert.equal(calls[0].data.rid, 'a');
        assert.equal(instance.ImageDataParam.data[0][flag], value);
        assert.equal(instance.ImageDataParam.data[1][flag], '');
    });
}
test('compiled input preserves its value and original selection when switching immediately', async () => {
    const calls = [];
    const { instance } = sidebar((url, data) => {
        calls.push({ url, data });
        return Promise.resolve({ data: url.includes('rightdata') ? { name: 'B', grade: 0, colors: {}, fileds: [] } : { success: true } });
    });
    inputFromTemplate(instance, 'desc', 'Before switching');
    inputFromTemplate(instance, 'link', 'https://example.test/original');
    instance.RightActiveRid = ['b'];
    await instance.RightGetData();
    assert.equal(calls.length, 3);
    assert.equal(calls[0].data.val, 'Before switching');
    assert.equal(calls[1].data.val, 'https://example.test/original');
    assert.equal(calls[0].data.rid, 'a');
    assert.equal(calls[1].data.rid, 'a');
    assert.equal(calls[2].data.rids, 'b');
});
test('compiled input allows deliberately clearing descriptions and links', async () => {
    const calls = [];
    const { instance } = sidebar((url, data) => {
        calls.push({ url, data });
        return Promise.resolve({ data: { success: true } });
    });
    for (const flag of ['desc', 'link']) inputFromTemplate(instance, flag, '');
    await instance.RightFileFlushDrafts();
    assert.equal(calls.length, 2);
    assert.equal(calls[0].data.val, '');
    assert.equal(calls[1].data.val, '');
});
test('production template compilation preserves Vue message and ref calls', () => {
    const script = compiledTemplates['file/js.htm'];
    assert.match(script, /self\.\$message\.error/);
    assert.match(script, /self\.\$refs\.RefImageLayout\.UpdateData/);
    assert.doesNotMatch(script, /\bthis\.\.(?:error|RefImageLayout)/);
    assert.doesNotMatch(script, /<\?php|\bWarning:/);
});
test('saving a rating updates the original selection after switching materials', async () => {
    const response = deferred();
    let payload;
    const { instance, updates } = sidebar((_url, data) => { payload = data; return response.promise; });
    const saving = instance.RightFileGradeChange(5);
    await tick();
    instance.RightActiveRid = ['b'];
    response.resolve({ data: { success: true } });
    await saving;
    assert.equal(payload.rid, 'a');
    assert.deepEqual(updates, [['a', 'grade', 5]]);
});
test('description and link changes serialize saves and preserve their target IDs', async () => {
    const first = deferred(), calls = [];
    const { instance } = sidebar((url, data) => {
        calls.push({ url, data });
        return calls.length === 1 ? first.promise : Promise.resolve({ data: { success: true } });
    });
    const desc = instance.RightFileDescChange('description');
    await tick();
    const link = instance.RightFileLinkChange('https://example.test/');
    instance.RightActiveRid = ['b'];
    await tick();
    assert.equal(calls.length, 1);
    first.resolve({ data: { success: true } });
    await Promise.all([desc, link]);
    assert.equal(calls[1].data.rid, 'a');
    assert.equal(instance.ImageDataParam.data[0].desc, 'description');
    assert.equal(instance.ImageDataParam.data[0].link, 'https://example.test/');
    assert.equal(instance.ImageDataParam.data[1].link, '');
});
test('switching back waits for pending metadata before reading details', async () => {
    const response = deferred(), calls = [];
    const { instance } = sidebar((url, data) => {
        calls.push({ url, data });
        return url.includes('rightdata') ? Promise.resolve({ data: { name: 'saved', grade: 3, desc: 'saved', colors: {}, fileds: [] } }) : response.promise;
    });
    const saving = instance.RightFileDescChange('saved');
    await tick();
    const reading = instance.RightGetData();
    await tick();
    assert.equal(calls.length, 1);
    response.resolve({ data: { success: true } });
    await Promise.all([saving, reading]);
    assert.equal(calls.length, 2);
    assert.equal(instance.RightData.message, 'saved');
});
test('a delayed response for an older selection cannot replace the current sidebar', async () => {
    const first = deferred(), second = deferred();
    const { instance } = sidebar((_url, data) => data.rids === 'a' ? first.promise : second.promise);
    const older = instance.RightGetData();
    await tick();
    instance.RightActiveRid = ['b'];
    const newer = instance.RightGetData();
    await tick();
    second.resolve({ data: { name: 'B', grade: 2, colors: {}, fileds: [] } });
    await newer;
    first.resolve({ data: { name: 'A', grade: 5, colors: {}, fileds: [] } });
    await older;
    assert.equal(instance.RightData.title, 'B');
    assert.equal(instance.RightData.grade, 2);
});
test('save errors are visible and do not block subsequent saves', async () => {
    let count = 0;
    const { instance, errors } = sidebar(() => ++count === 1 ? Promise.reject(new Error('offline')) : Promise.resolve({ data: { success: true } }));
    assert.equal(await instance.RightFileDescChange('failed'), false);
    assert.equal(errors.length, 1);
    assert.equal(await instance.RightFileLinkChange('retry'), true);
    assert.equal(instance.ImageDataParam.data[0].link, 'retry');
});
test('typing auto-saves without requiring blur and coalesces repeated edits', async () => {
    const calls = [];
    const { instance } = sidebar((url, data) => { calls.push({ url, data }); return Promise.resolve({ data: { success: true } }); });
    instance.RightFileMetadataInput('desc', 'f');
    instance.RightFileMetadataInput('desc', 'final');
    await new Promise(resolve => setTimeout(resolve, 350));
    assert.equal(calls.length, 1);
    assert.equal(calls[0].data.val, 'final');
    assert.equal(instance.ImageDataParam.data[0].desc, 'final');
});
test('switching flushes a draft to the original material before reading the new one', async () => {
    const calls = [];
    const { instance } = sidebar((url, data) => {
        calls.push({ url, data });
        return Promise.resolve({ data: url.includes('rightdata') ? { name: 'B', grade: 0, colors: {}, fileds: [] } : { success: true } });
    });
    instance.RightFileMetadataInput('link', 'https://example.test/a');
    instance.RightActiveRid = ['b'];
    await instance.RightGetData();
    assert.equal(calls.length, 2);
    assert.equal(calls[0].data.rid, 'a');
    assert.equal(calls[1].data.rids, 'b');
    assert.equal(instance.ImageDataParam.data[1].link, '');
});
test('refreshing flushes focused input and protects an unfinished save', async () => {
    const response = deferred();
    const { instance, listeners, mixins } = sidebar(() => response.promise);
    mixins[0].mounted.call(instance);
    instance.RightFileMetadataInput('desc', 'focused draft');
    const event = { prevented: false, preventDefault() { this.prevented = true; } };
    listeners.beforeunload(event);
    assert.equal(event.prevented, true);
    assert.equal(event.returnValue, '');
    assert.equal(instance.RightFileDrafts.length, 0);
    response.resolve({ data: { success: true } });
    await instance.RightFileSaving;
    const savedEvent = { prevented: false, preventDefault() { this.prevented = true; } };
    listeners.beforeunload(savedEvent);
    assert.equal(savedEvent.prevented, false);
    mixins[0].beforeUnmount.call(instance);
    assert.equal(listeners.beforeunload, undefined);
});
test('blank drafts and batch selections keep their captured values', async () => {
    const calls = [];
    const { instance } = sidebar((url, data) => { calls.push({ url, data }); return Promise.resolve({ data: { success: true } }); });
    instance.RightActiveRid = ['a', 'b'];
    instance.RightFileMetadataInput('desc', '');
    instance.RightActiveRid = [];
    await instance.RightFileFlushDrafts();
    assert.equal(calls[0].data.rid, 'a,b');
    assert.equal(calls[0].data.val, '');
});
test('closing the sidebar invalidates a pending read', async () => {
    const response = deferred();
    const { instance } = sidebar(() => response.promise);
    const reading = instance.RightGetData();
    await tick();
    instance.RightParamClean();
    response.resolve({ data: { name: 'old material', grade: 5, colors: {}, fileds: [] } });
    await reading;
    assert.equal(instance.RightData.title, '');
    assert.equal(instance.RightActiveRid.length, 0);
});
