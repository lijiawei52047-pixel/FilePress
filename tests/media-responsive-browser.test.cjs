// Uses an isolated browser profile and simulated APIs; production data is untouched.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const http = require('node:http');
const os = require('node:os');
const { execFileSync } = require('node:child_process');
const { chromium } = require(process.env.FILEPRESS_PLAYWRIGHT || 'playwright');
const root = path.resolve(__dirname, '..');
const php = process.env.FILEPRESS_PHP || 'D:/phpstudy_pro/Extensions/php/php7.3.4nts/php.exe';
const compiled = JSON.parse(execFileSync(php, [path.join(__dirname, 'media-responsive-fixture.php')], {
    encoding: 'utf8', cwd: root
}));
assert.deepEqual(compiled._errors, []);
const scripts = html => [...html.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/g)].map(match => match[1]).join('\n');
const noScripts = html => html.replace(/<script\b[^>]*>[\s\S]*?<\/script>/g, '');
const icon = '/dzz/pichome/image/library/pichome.png';
const libraries = Array.from({ length: 23 }, (_, index) => ({
    appid: index === 0 ? 'test-library' : 'library-' + index,
    appname: index === 0 ? 'Alpha library' : index === 1 ? 'Empty library'
        : index === 2 ? 'A very long library name that must wrap correctly on a small mobile screen' : 'Library ' + index,
    type: 3, state: 0, isdelete: 0, connect: 0, filenum: index === 1 ? 0 : 3,
    url: '/index.php?mod=pichome&op=library&do=filelist#appid=test-library'
}));
const images = ['Alpha.jpg', 'Beta.jpg', 'Gamma.jpg'].map((name, index) => ({
    rid: 'image-' + index, dpath: 'encoded-image-' + index, name, ext: 'jpg', type: 'image',
    width: 640, height: 480, size: 1024, icondata: [icon], realpath: icon,
    download: true, share: true, down: true, btime: 1, grade: 0
}));
let requests = [];
const include = (html, name, value) => html.replace(`<!-- media-include:${name} -->`, value);
const stripIncludes = html => html.replace(/<!-- media-include:[\s\S]*?-->/g, '');
const assets = [
    'static/vue/vue@3/vue.prod.js',
    'static/element/Element-Plus/ElementPlus.min.js',
    'static/element/Element-Plus/zhCn.js',
    'static/element/Element-Plus/index.iife.min.js',
    'static/axios/axios.min.js', 'static/js/qs.min.js',
    'static/js/filepress-media-responsive.js',
    'static/vue_components/ImageFile/index.js',
    'static/vue_components/ImageLayout/index.js',
    'static/vue_components/HeaderSort/index.js'
];
const styles = [
    'static/element/Element-Plus/ElementPlus.css', 'static/scss/common.css',
    'static/scss/default/index.css', 'static/scss/layout.css',
    'dzz/pichome/template/storehouse/pc/assets/css/library.css',
    'dzz/pichome/template/librarylist/pc/assets/css/index.css',
    'dzz/pichome/template/librarylist/pc/assets/css/files.css',
    'static/css/filepress-media-mobile.css', 'static/css/filepress-workspace.css'
];
function page(gallery) {
    let template = gallery ? compiled.gallery : compiled.library;
    if (gallery) {
        let header = include(noScripts(compiled.header), 'librarylist/pc/components/index/header/right',
            include(noScripts(compiled.header_right), 'librarylist/pc/components/index/header/rightBtn',
                noScripts(compiled.header_buttons)));
        template = include(template, 'librarylist/pc/components/index/header/index', header);
        template = include(template, 'librarylist/pc/components/left/index',
            `<div class="left-main"><button data-testid="all-files" @click="testFolder('')">All files</button>
            <button data-testid="folder-files" @click="testFolder('folder-a')">Category A</button></div><div class="left-search">Search categories</div>`);
        template = include(template, 'librarylist/pc/components/right/index', '<div>File information</div>');
        template = include(template, 'librarylist/pc/components/index/image',
            compiled.image.match(/<Image-Layout[\s\S]*?>/)[0] + '</Image-Layout>');
    } else {
        template = include(template, 'storehouse/pc/components/library/main', noScripts(compiled.main));
        template = include(template, 'common/container/pc/header_return',
            '<el-header class="page-header"><div class="h-left">Library management</div></el-header>');
    }
    const start = template.indexOf('<div id="dzzoffice"');
    const end = template.indexOf('</div>\n<script', start);
    let body = end === -1 ? template.slice(start).split(/<script\b/)[0] : template.slice(start, end + 6);
    body = stripIncludes(noScripts(body));
    const bootstrap = `
        const MOD_URL = 'index.php?mod=pichome', SITEURL = '/';
        const __lang = new Proxy({}, {get:(_target,key)=>String(key)});
        axios.interceptors.request.use(config => {
            if(config.method==='post') config.data=Qs.stringify(config.data);
            return config;
        });
        const international = {template:'<span style="display:none"></span>'};
        const comavatar = {template:'<span><slot></slot></span>'};
        const language = international, orguserselect = international;
        const CreatedMixin = {}, GradeMixin = {};
        const RightMixin = {
            data(){return {RightWidth:300,RightType:'',RightActiveRid:[],RightActivefid:[],SettingForm:{},SettingDialog:{Visible:false}}},
            methods:{RightGetData(){},RightParamClean(){},RightCopyUrl(){}}
        };
        const leftMixins = {data(){return {
            LeftWidth:260,LeftCurrenType:'',LeftTree:{Currentkey:'',show:false,defaultOpenkeys:[]},LeftTreePopover:{show:false}
        }}};
        const ScreenMixin = {data(){return {Screenshow:true,ScreenParam:{},ScreenProps:{}}}};
        const UploaderMinxins = {}, FiledMixin = {}, UploaddzzMinxins = {}, ShareAddDialogMixin = {};
        const FileMixins = {data(){return {filedata:[],fileMunu:{show:false}}}, methods:{FileSetParam(){}}};
        const ScreenComponent = {template:'<div>Filters</div>',methods:{GetParam(){return {}},DeleteAll(){},hidePopover(){}}};
        const DzzScreen = {install(app){app.component('dzz-screen',ScreenComponent)}};
        const DzzCollectdialog = {install(){}};
    `;
    const production = gallery
        ? [scripts(compiled.header_buttons), scripts(compiled.header_right), scripts(compiled.header),
            scripts(compiled.image), scripts(compiled.common),
            `const MainMixins={mixins:[HeaderRightMixin],methods:{testFolder(fid){
                this.LeftTree.Currentkey=fid;this.LeftCurrenType=fid?'filelist':'';this.CommonGetImageData();
            }}};`,
            scripts(compiled.gallery)].join('\n')
        : scripts(compiled.main) + '\n' + scripts(compiled.library);
    return '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">' +
        styles.map(file => `<link rel="stylesheet" href="/${file}">`).join('') +
        assets.map(file => `<script src="/${file}"></script>`).join('') +
        '</head><body class="filepress-ui">' + body + '<script>' + bootstrap + production + '</script></body></html>';
}
const server = http.createServer(async (req, res) => {
    try {
        const url = new URL(req.url, 'http://localhost');
        if (url.pathname === '/index.php') {
            if (req.method === 'GET') {
                res.setHeader('Content-Type', 'text/html; charset=utf-8');
                if (url.searchParams.get('mod') === 'details') return res.end(`<img src="${icon}" alt="Material preview">`);
                return res.end(page(url.searchParams.get('do') === 'filelist'));
            }
            let body = '';
            for await (const chunk of req) body += chunk;
            const params = new URLSearchParams(body);
            requests.push({ operation: url.searchParams.get('operation'), params });
            res.setHeader('Content-Type', 'application/json; charset=utf-8');
            if (url.searchParams.get('operation') === 'getdata') {
                const keyword = params.get('keyword') || '';
                const filtered = libraries.filter(item => item.appname.toLowerCase().includes(keyword.toLowerCase()));
                const size = Number(params.get('perpage') || 20), number = Number(params.get('page') || 1);
                return res.end(JSON.stringify({ success: true, total: filtered.length,
                    data: filtered.slice((number - 1) * size, number * size) }));
            }
            if (url.searchParams.get('operation') === 'getpagesetting') {
                return res.end(JSON.stringify({ data: { layout: 'waterFall', display: ['name'], sort: 'btime', desc: 'desc' },
                    vappdata: { appname: libraries.find(item => item.appid === params.get('appid')).appname, type: 3 }, folderdata: {} }));
            }
            if (url.searchParams.get('operation') === 'filelist') {
                const keyword = params.get('keyword') || '';
                const filtered = (params.get('appid') === 'library-1' ? [] : images)
                    .filter(item => item.name.toLowerCase().includes(keyword.toLowerCase()))
                    .slice(0, params.get('fids') ? 2 : images.length);
                return res.end(JSON.stringify({ data: { appid: 'test-library', data: filtered,
                    total: filtered.length, next: false,
                    param: { page: 1, total: filtered.length, perpage: 100, order: 1, asc: 'desc', keyword } } }));
            }
            return res.end(JSON.stringify({ success: true, data: [] }));
        }
        if (!/^\/(?:static\/|dzz\/pichome\/(?:image\/|template\/))/.test(url.pathname)) {
            res.writeHead(404); return res.end();
        }
        const file = path.resolve(root, '.' + decodeURIComponent(url.pathname));
        if (!file.startsWith(root + path.sep)) { res.writeHead(403); return res.end(); }
        res.setHeader('Content-Type', file.endsWith('.css') ? 'text/css' : file.endsWith('.js')
            ? 'text/javascript' : file.endsWith('.png') ? 'image/png' : 'application/octet-stream');
        res.end(await fs.promises.readFile(file));
    } catch (error) { res.writeHead(500); res.end(error.message); }
});

(async () => {
    await new Promise(resolve => server.listen(0, '127.0.0.1', resolve));
    const origin = `http://127.0.0.1:${server.address().port}`;
    const browser = await chromium.launch({
        executablePath: process.env.FILEPRESS_CHROME || 'C:/Program Files/Google/Chrome/Application/chrome.exe',
        headless: true
    });
    const output = path.join(os.tmpdir(), 'filepress-mobile-ui-results');
    await fs.promises.mkdir(output, { recursive: true });
    let checks = 0;
    try {
        for (const width of [320, 390, 430, 768, 1024, 1440]) {
            const mobile = width <= 768;
            const context = await browser.newContext({ viewport: { width, height: 900 }, hasTouch: mobile, isMobile: mobile });
            const page = await context.newPage();
            page.setDefaultTimeout(10000);
            const errors = [];
            page.on('pageerror', error => {
                errors.push(error.message);
                console.error('BROWSER:', error.message);
            });
            await page.goto(origin + '/index.php?mod=pichome&op=library');
            const rows = page.locator(mobile ? '.library-mobile-item' : '.el-table__body .el-table__row');
            await rows.first().waitFor();
            assert.equal(await rows.count(), 20, `${width}: initial library page`);
            if (mobile) {
                assert.ok(await page.locator('.library-mobile-list').evaluate(element =>
                    element.getBoundingClientRect().width) >= width - 32, `${width}: library list uses the screen width`);
            }
            await page.locator('.el-pagination .btn-next').click();
            await page.waitForFunction(() => (document.querySelectorAll('.library-mobile-item').length ||
                document.querySelectorAll('.el-table__body .el-table__row').length) === 3);
            await page.locator('.el-pagination .btn-prev').click();
            await page.waitForFunction(() => (document.querySelectorAll('.library-mobile-item').length ||
                document.querySelectorAll('.el-table__body .el-table__row').length) === 20);
            await page.screenshot({ path: path.join(output, `libraries-${width}.png`), fullPage: true });
            const search = page.locator('.admin-tabs-action input');
            await search.fill('Alpha');
            await search.press('Enter');
            await page.waitForFunction(() => (document.querySelectorAll('.library-mobile-item').length ||
                document.querySelectorAll('.el-table__body .el-table__row').length) === 1);
            assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `${width}: library overflow`);
            await page.locator(mobile ? '.library-mobile-entry' : '.el-table__body .el-link').first().click();
            await page.waitForURL(/do=filelist/);
            await page.locator('.image-single').first().waitFor();
            await page.waitForFunction(() => [...document.querySelectorAll('.image-single img')]
                .some(image => image.complete && image.naturalWidth > 0));
            const galleryWidth = await page.locator('.dzz-container').evaluate(element => element.getBoundingClientRect().width);
            assert.ok(galleryWidth > (mobile ? width - 24 : 200), `${width}: gallery has visible width ${galleryWidth}`);
            if (mobile) {
                assert.ok(await page.locator('#top_header .h-left').evaluate(element =>
                    element.getBoundingClientRect().width) >= width - 32, `${width}: full-width library title`);
                assert.equal(await page.locator('.page-left').isVisible(), false);
                assert.equal(await page.locator('.mainRight').isVisible(), false);
                await page.locator('.mobile-panel-toggle').first().click();
                assert.equal(await page.locator('.page-left').isVisible(), true);
                await page.getByTestId('folder-files').click();
                assert.equal(await page.locator('.page-left').isVisible(), false);
                await page.waitForFunction(() => document.querySelectorAll('.image-single').length === 2);
                assert.ok(requests.some(item => item.operation === 'filelist' && item.params.get('fids') === 'folder-a'));
                await page.locator('.mobile-panel-toggle').nth(1).click();
                assert.equal(await page.locator('.mainRight').isVisible(), true);
                await page.locator('.mainRight .mobile-panel-header button').click();
                assert.equal(await page.locator('.mainRight').isVisible(), false);
            } else {
                assert.equal(await page.locator('.page-left').isVisible(), true);
                assert.equal(await page.locator('.mainRight').isVisible(), true);
            }
            const gallerySearch = page.locator('.headerkeyword input');
            await gallerySearch.fill('Alpha');
            await gallerySearch.press('Enter');
            await page.waitForFunction(() => document.querySelectorAll('.image-single').length === 1);
            assert.ok(requests.some(item => item.operation === 'filelist' && item.params.get('keyword') === 'Alpha'));
            await gallerySearch.fill('');
            await gallerySearch.press('Enter');
            try {
                await page.waitForFunction(expected => document.querySelectorAll('.image-single').length === expected,
                    mobile ? 2 : 3);
            } catch (error) {
                console.error('SEARCH STATE', await page.evaluate(() => ({
                    keyword: dzzoffice.WindowThis.HeaderKeyword,
                    leftType: dzzoffice.WindowThis.LeftCurrenType,
                    folder: dzzoffice.WindowThis.LeftTree.Currentkey,
                    params: dzzoffice.WindowThis.ImageProps.urlparam,
                    data: dzzoffice.WindowThis.ImageDataParam,
                    count: document.querySelectorAll('.image-single').length
                })), requests.slice(-6).map(item => ({ operation: item.operation, params: Object.fromEntries(item.params) })));
                throw error;
            }
            for (const layout of ['rowGrid', 'imageList', 'waterFall']) {
                await page.evaluate(value => dzzoffice.WindowThis.HeaderShowChange({ type: 'layout', value }), layout);
                await page.waitForFunction(() => [...document.querySelectorAll('.image-single')]
                    .some(element => element.getBoundingClientRect().width > 0));
                assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth),
                    `${width}: ${layout} layout overflow`);
            }
            if (width === 390) {
                await page.setViewportSize({ width: 844, height: 390 });
                await page.waitForFunction(() => dzzoffice.WindowThis.ispc);
                await page.setViewportSize({ width: 390, height: 900 });
                await page.waitForFunction(() => !dzzoffice.WindowThis.ispc);
                assert.equal(await page.locator('.page-left').isVisible(), false);
                assert.ok(await page.locator('.dzz-container').evaluate(element => element.getBoundingClientRect().width) > 366);
            }
            await page.locator('.h-right button').first().click();
            assert.equal(await page.locator('html').getAttribute('class'), 'dark');
            await page.mouse.move(width - 5, 890);
            await page.screenshot({ path: path.join(output, `gallery-dark-${width}.png`), fullPage: true });
            assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `${width}: gallery overflow`);
            if (mobile) {
                await page.locator('.image-single').first().tap();
                await page.locator('.Details-Iframe iframe').waitFor();
            }
            requests = [];
            await page.goto(origin + '/index.php?mod=pichome&op=library');
            const emptyResponse = page.waitForResponse(response =>
                response.url().includes('operation=filelist') &&
                new URLSearchParams(response.request().postData()).get('appid') === 'library-1');
            await page.locator('a[href$="#appid=library-1"]').first().click();
            await emptyResponse;
            await page.waitForFunction(() => window.dzzoffice && dzzoffice.WindowThis &&
                dzzoffice.WindowThis.ImageDataParam.total === 0);
            await page.locator('.dzz-container .el-empty').waitFor();
            assert.equal(await page.locator('.image-single').count(), 0, `${width}: empty library`);
            if (mobile) {
                await page.goto(origin + '/index.php?mod=pichome&op=library');
                await page.locator('a[href$="#appid=library-2"]').first().click();
                await page.locator('.image-single').first().waitFor();
                const title = page.locator('#top_header .h-left > .el-link').nth(1);
                assert.equal(await title.getAttribute('title'), libraries[2].appname);
                assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth),
                    `${width}: long gallery title overflow`);
            }
            assert.deepEqual(errors, [], `${width}: browser runtime errors`);
            await context.close();
            checks++;
            console.log(`PASS: ${width}px library pagination, search, navigation, real thumbnails, sidebars, theme and preview`);
        }
        console.log(`PASS: ${checks} browser viewport workflows; screenshots: ${output}`);
    } finally {
        await browser.close();
        server.closeAllConnections();
        await new Promise(resolve => server.close(resolve));
    }
})().catch(error => { console.error(error); process.exitCode = 1; server.closeAllConnections(); server.close(); });
