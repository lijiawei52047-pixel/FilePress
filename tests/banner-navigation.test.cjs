const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

const root = process.env.FILEPRESS_ROOT || path.resolve(__dirname, '..');
const siteurl = 'http://127.0.0.2/';

function banner(btype, id, children = []) {
    const bdata = `content-${id}`;
    return {
        id: String(id),
        btype: String(btype),
        bdata,
        children,
        pathkey: `_${id}_`,
        url: '',
        realurl: btype === 5 ? '' :
            `index.php?mod=banner&op=index&id=${bdata}#id=${bdata}`,
    };
}

function harness(mode, top, options = {}) {
    const filename = path.join(root, 'dzz/banner/template/fashion', mode, 'page/index.htm');
    const source = fs.readFileSync(filename, 'utf8');
    const methods = ['GetFirstBanner', 'banncomplete', 'GetBannerData'].map((name) => {
        const match = source.match(new RegExp(`^\\t{3}${name}\\([\\s\\S]*?^\\t{3}\\},`, 'm'));
        if (!match && name === 'GetFirstBanner') return '';
        assert.ok(match, `Missing ${name} in ${filename}`);
        let code = match[0];
        const start = code.indexOf('<!--{if intval(');
        if (start !== -1) {
            const bodyStart = code.indexOf('-->', start) + 3;
            const otherwise = code.indexOf('<!--{else}-->', bodyStart);
            const end = code.indexOf('<!--{/if}-->', otherwise);
            assert.ok(otherwise > bodyStart && end > otherwise);
            const branch = options.pathinfo ?
                code.slice(bodyStart, otherwise) :
                code.slice(otherwise + '<!--{else}-->'.length, end);
            code = code.slice(0, start) + branch +
                code.slice(end + '<!--{/if}-->'.length);
        }
        return code.replace(
            "let param = '{$_GET['hashparams']}';",
            `let param = ${JSON.stringify(options.hashparams || '')};`,
        );
    }).join('\n');
    const helper = source.slice(source.indexOf('\tfunction obtainData('),
        source.indexOf('\tfunction CopyTxt('));
    const navigations = [];
    let href = options.href || siteurl;
    const location = {
        get href() { return href; },
        set href(value) { navigations.push(value); href = new URL(value, siteurl).href; },
        get hash() { return new URL(href).hash; },
    };
    const context = vm.createContext({
        URL, SITEURL: siteurl, location, window: { location },
    });
    const functions = vm.runInContext(`${helper}\n({${methods}})`, context);
    const state = Object.assign({
        bannerData: { data: { top }, active: null, item: '' },
        bannerActive: 0,
        headerkeyword: options.keyword || '',
        fheaderkeyword: '',
        ContentData: [],
        PageType: '',
        contentCalls: 0,
        GetUrlParam(name) {
            return new URLSearchParams(location.hash.slice(1)).get(name) || '';
        },
        GetContentData() { this.contentCalls++; },
    }, functions);
    return { state, navigations };
}

for (const mode of ['pc', 'mobile']) {
    test(`${mode}: empty no-data homepage never reloads`, () => {
        const { state, navigations } = harness(mode, [banner(5, 1)]);
        state.GetBannerData();
        assert.deepEqual(navigations, []);
        assert.equal(state.bannerData.active, null);
        assert.equal(state.PageType, '');
    });

    test(`${mode}: skip external links and empty groups before content`, () => {
        const { state, navigations } = harness(mode,
            [banner(3, 1), banner(5, 2), banner(0, 3)]);
        state.GetBannerData();
        assert.equal(state.bannerData.active, '3');
        assert.equal(state.PageType, 'ku');
        assert.deepEqual(navigations, []);
    });

    test(`${mode}: select content inside nested groups`, () => {
        const leaf = banner(0, 3);
        leaf.pathkey = '_1_-_2_-_3_';
        const { state, navigations } = harness(mode,
            [banner(5, 1, [banner(5, 2, [leaf])])]);
        state.GetBannerData();
        assert.equal(state.bannerData.active, '3');
        assert.equal(state.PageType, 'ku');
        if (mode === 'mobile') assert.equal(state.bannerActive, '1');
        assert.deepEqual(navigations, []);
    });

    test(`${mode}: continue after an empty nested group`, () => {
        const { state } = harness(mode,
            [banner(5, 1, [banner(5, 2)]), banner(2, 3)]);
        state.GetBannerData();
        assert.equal(state.bannerData.active, '3');
        assert.equal(state.PageType, 'page');
        assert.equal(state.contentCalls, 1);
    });

    test(`${mode}: never auto-open external-only menus`, () => {
        const { state, navigations } = harness(mode, [banner(3, 1), banner(3, 2)]);
        state.GetBannerData();
        assert.equal(state.bannerData.active, null);
        assert.deepEqual(navigations, []);
    });

    for (const top of [undefined, [], [banner(5, 1, [banner(3, 2)])]]) {
        test(`${mode}: empty or link-only groups remain idle (${JSON.stringify(top)})`, () => {
            const { state, navigations } = harness(mode, top);
            state.GetBannerData();
            assert.equal(state.bannerData.active, null);
            assert.deepEqual(navigations, []);
        });
    }

    test(`${mode}: direct selection of a no-data item is safe`, () => {
        const { state, navigations } = harness(mode, []);
        state.banncomplete(banner(5, 1));
        state.banncomplete(undefined);
        assert.equal(state.bannerData.active, null);
        assert.deepEqual(navigations, []);
    });

    test(`${mode}: direct selection of a group resolves its child`, () => {
        const { state, navigations } = harness(mode, []);
        state.banncomplete(banner(5, 1, [banner(0, 2)]));
        assert.equal(state.bannerData.active, '2');
        assert.equal(state.PageType, 'ku');
        assert.deepEqual(navigations, []);
    });

    test(`${mode}: missing and whitespace-only redirect targets are ignored`, () => {
        for (const target of ['', '   ', undefined]) {
            const { state, navigations } = harness(mode, []);
            state.banncomplete({ ...banner(6, 1), url: target, realurl: '' });
            assert.deepEqual(navigations, []);
        }
    });

    test(`${mode}: equivalent relative and absolute URLs never reload`, () => {
        for (const target of ['/', siteurl, 'index.php?mod=publish&id=1']) {
            const href = new URL(target, siteurl).href;
            const { state, navigations } = harness(mode, [], { href });
            state.banncomplete({ ...banner(6, 1), url: target });
            assert.deepEqual(navigations, []);
        }
    });

    test(`${mode}: valid redirects retain their destination`, () => {
        for (const useRealurl of [false, true]) {
            const { state, navigations } = harness(mode, []);
            const target = 'index.php?mod=publish&id=1';
            state.banncomplete({ ...banner(6, 1),
                url: useRealurl ? '' : target, realurl: target });
            assert.deepEqual(navigations, [target]);
        }
    });

    for (const [type, page] of [[0, 'ku'], [2, 'page'], [4, 'tab']]) {
        test(`${mode}: preserve content type ${type}`, () => {
            const { state, navigations } = harness(mode, [banner(type, 1)]);
            state.GetBannerData();
            assert.equal(state.PageType, page);
            assert.equal(state.contentCalls, type === 2 ? 1 : 0);
            assert.deepEqual(navigations, []);
        });
    }

    test(`${mode}: preserve keyword searches`, () => {
        const { state, navigations } = harness(mode, [banner(2, 1)],
            { keyword: 'example' });
        state.GetBannerData();
        assert.equal(state.PageType, 'search');
        assert.equal(state.contentCalls, 0);
        assert.deepEqual(navigations, []);
    });

    test(`${mode}: preserve explicit content URLs`, () => {
        const leaf = banner(0, 2);
        const { state, navigations } = harness(mode, [banner(0, 1), leaf],
            { href: siteurl + leaf.realurl });
        state.GetBannerData();
        assert.equal(state.bannerData.active, '2');
        assert.equal(state.PageType, 'ku');
        assert.deepEqual(navigations, []);
    });

    test(`${mode}: preserve rewritten content URLs`, () => {
        const leaf = banner(0, 2);
        const { state, navigations } = harness(mode, [banner(0, 1), leaf],
            { href: siteurl + 'library', pathinfo: true,
                hashparams: JSON.stringify({ id: leaf.bdata }) });
        state.GetBannerData();
        assert.equal(state.bannerData.active, '2');
        assert.equal(state.PageType, 'ku');
        assert.deepEqual(navigations, []);
    });
}
