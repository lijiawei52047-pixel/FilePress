const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const { execFileSync } = require('node:child_process');
const { test } = require('node:test');
const root = path.resolve(__dirname, '..');
const php = process.env.FILEPRESS_PHP || 'D:/phpstudy_pro/Extensions/php/php7.3.4nts/php.exe';
const templates = JSON.parse(execFileSync(php, [path.join(__dirname, 'media-responsive-fixture.php')], {
    encoding: 'utf8', cwd: root
}));
const responsive = fs.readFileSync(path.join(root, 'static/js/filepress-media-responsive.js'), 'utf8');

function harness(width) {
    const listeners = new Map();
    const timers = new Map();
    let timerId = 0;
    const calls = [];
    const window = {
        innerWidth: width,
        addEventListener(name, fn) { listeners.set(name, fn); },
        removeEventListener(name, fn) { if (listeners.get(name) === fn) listeners.delete(name); },
        setTimeout(fn) { timers.set(++timerId, fn); return timerId; },
        clearTimeout(id) { timers.delete(id); }
    };
    const context = vm.createContext({ window });
    vm.runInContext(responsive, context);
    const mixin = context.FilepressMediaResponsive;
    const state = Object.assign(mixin.data(), mixin.methods, {
        DocumentResize: 0,
        HeaderRightBtnShow: { column: ['left', 'right'] },
        ImageDataParam: { data: [{ rid: 'a', dpath: 'image-a' }] },
        $refs: { RefImageLayout: {
            updateImageData() { calls.push('resize'); },
            HandleElScrollbar(type) { calls.push(['visible', type]); }
        } },
        $nextTick(fn) { fn(); },
        Imagereturnparam(data) { calls.push(['loaded', data]); },
        ImageClick(event) { calls.push(['select', event.id]); },
        ImageDetails(item) { calls.push(['preview', item.dpath]); }
    });
    mixin.mounted.call(state);
    return { state, mixin, window, calls, listeners, timers };
}

test('changed media templates compile without PHP errors', () => {
    assert.deepEqual(templates._errors, []);
    for (const [name, template] of Object.entries(templates)) {
        if (name !== '_errors') assert.doesNotMatch(template, /<\?php|\bWarning:/, name);
    }
});

for (const width of [320, 360, 390, 430, 768, 769, 1024, 1440]) {
    test(`${width}px: initial viewport selects the appropriate layout`, () => {
        const { state } = harness(width);
        assert.equal(state.ispc, width > 768);
        assert.equal(state.MobilePanel, '');
        assert.deepEqual(state.HeaderRightBtnShow.column, ['left', 'right']);
    });
}

test('mobile sidebars toggle exclusively and do not change desktop preferences', () => {
    const { state } = harness(390);
    state.MobileTogglePanel('left');
    assert.equal(state.MobilePanel, 'left');
    state.MobileTogglePanel('right');
    assert.equal(state.MobilePanel, 'right');
    state.MobileTogglePanel('right');
    assert.equal(state.MobilePanel, '');
    assert.deepEqual(state.HeaderRightBtnShow.column, ['left', 'right']);
});

test('rotation updates the gallery and closes a stale mobile panel at the desktop breakpoint', () => {
    const { state, window, listeners, calls } = harness(390);
    state.MobileTogglePanel('left');
    window.innerWidth = 844;
    listeners.get('resize')();
    assert.equal(state.ispc, true);
    assert.equal(state.MobilePanel, '');
    assert.equal(state.DocumentResize, 1);
    assert.deepEqual(calls, ['resize']);
    state.MobileTogglePanel('left');
    assert.equal(state.MobilePanel, '');
    window.innerWidth = 390;
    listeners.get('resize')();
    assert.equal(state.ispc, false);
    assert.equal(state.MobilePanel, '');
    assert.deepEqual(state.HeaderRightBtnShow.column, ['left', 'right']);
});

test('opening the phone keyboard keeps the category search panel open', () => {
    const { state, listeners } = harness(390);
    state.MobileTogglePanel('left');
    listeners.get('resize')();
    assert.equal(state.MobilePanel, 'left');
});

test('Escape closes the panel and unmount removes viewport listeners', () => {
    const { state, listeners, mixin, timers } = harness(390);
    state.MobileTogglePanel('left');
    state.MediaRefreshVisibleImages();
    listeners.get('keydown')({ key: 'Escape' });
    assert.equal(state.MobilePanel, '');
    mixin.beforeUnmount.call(state);
    assert.equal(listeners.size, 0);
    assert.equal(timers.size, 0);
});

test('rapid gallery responses keep a final visibility refresh without fetching another page', () => {
    const { state, calls, timers } = harness(390);
    state.MediaImageLoaded({ total: 1 });
    state.MediaImageLoaded({ total: 2 });
    assert.equal(timers.size, 1);
    [...timers.values()][0]();
    assert.deepEqual(calls, [
        ['loaded', { total: 1 }], ['loaded', { total: 2 }], ['visible', 'complete']
    ]);
});

test('a mobile thumbnail tap opens the existing details flow', () => {
    const { state, calls } = harness(390);
    state.MobileImageClick({ id: 'a' });
    assert.deepEqual(calls, [['select', 'a'], ['preview', 'image-a']]);
});

test('desktop selection and mobile multiple selection do not open a preview', () => {
    for (const [width, keys] of [[1440, ['a']], [390, ['a', 'b']], [390, []]]) {
        const { state, calls } = harness(width);
        state.MobileImageClick({ id: 'a', CheckedKeys: keys });
        assert.deepEqual(calls, [['select', 'a']]);
    }
});

test('gallery uses overlay panels while desktop retains its column settings', () => {
    assert.match(templates.gallery, /v-show="ispc \? HeaderRightBtnShow\.column\.indexOf\('left'\)>-1 : MobilePanel==='left'"/);
    assert.match(templates.gallery, /v-show="ispc \? HeaderRightBtnShow\.column\.indexOf\('right'\)>-1 : MobilePanel==='right'"/);
    assert.match(templates.gallery, /mobile-panel-backdrop[^>]+@click="MobileClosePanel"/);
    assert.match(templates.image, /@click="MobileImageClick"/);
    assert.match(templates.image, /@returnparam="MediaImageLoaded"/);
    assert.match(templates.main, /<template v-if="!ispc">/);
    assert.match(templates.main, /do=filelist#appid=/);
    assert.match(templates.library, /:current-page="pageset\.page"/);
});
