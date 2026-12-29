// Exercise the real mobile details page with local assets and simulated read-only APIs.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const http = require('node:http');
const os = require('node:os');
const { execFileSync } = require('node:child_process');
const { chromium } = require(process.env.FILEPRESS_PLAYWRIGHT || 'playwright');
const root = path.resolve(__dirname, '..');
const php = process.env.FILEPRESS_PHP || 'D:/phpstudy_pro/Extensions/php/php7.3.4nts/php.exe';
const compiled = JSON.parse(execFileSync(php, [path.join(__dirname, 'mobile-details-fixture.php')], {
    encoding: 'utf8', cwd: root
}));
assert.deepEqual(compiled._errors, [], 'real PHP templates compile without warnings');
const icon = '/dzz/pichome/image/library/pichome.png';
const descriptions = [
    '\u7b2c\u4e00\u884c\u6587\u6848\nSecond line & symbols\n<img src=x onerror="window.copyInjected=1">',
    'LongUnbrokenText'.repeat(100) + '\n' + 'A paragraph of copy.\n'.repeat(80),
    '',
    undefined
];
const resources = descriptions.map((desc, index) => ({
    rid: 'image-' + index, dpath: 'image-' + index, name: 'Material ' + index, ext: 'jpg',
    ...(desc === undefined ? {} : { desc }),
    level: 0, grade: 0, fgrade: 5, username: 'Test user', width: 640, height: 480,
    fsize: '1 KB', mtime: '2026-12-01', btime: '2026-12-02', dateline: '2026-12-03',
    tag: {}, colors: {}, foldernames: {}, link: '', realfianllypath: '',
    download: true, share: false, edit: 0, collection: 0, view: true, preview: [],
    opentype: 'image', iniframe: '', icondata: icon, originalimg: icon
}));
let html = compiled.page;
for (const key of ['message', 'header', 'main', 'footer']) {
    html = html.replace(`<!-- details-include:mobile/components/details/${key} -->`, compiled[key]);
}
html = html.replace(/<!-- details-include:[\s\S]*?-->/g, '');
const scripts = [
    'static/vue/vue@3/vue.prod.js',
    'static/element/Element-Plus/ElementPlus.min.js',
    'static/element/Element-Plus/zhCn.js',
    'static/element/Element-Plus/index.iife.min.js',
    'static/axios/axios.min.js',
    'dzz/details/template/mobile/assets/js/pinchzoom.js'
];
const styles = [
    'static/element/Element-Plus/ElementPlus.css',
    'static/scss/common.css', 'static/scss/default/index.css', 'static/scss/layout.css',
    'static/css/filepress-workspace.css'
];
const documentHtml = '<!doctype html><html><head><meta charset="utf-8">' +
    '<meta name="viewport" content="width=device-width, initial-scale=1">' +
    styles.map(file => `<link rel="stylesheet" href="/${file}">`).join('') +
    scripts.map(file => `<script src="/${file}"></script>`).join('') +
    '</head><body class="filepress-ui"><script>' +
    `const MOD_URL='index.php?mod=details';
    const comavatar={template:'<span></span>'}, collect_all=comavatar, ShareAddDialogMixin={};` +
    '</script>' + html + '</body></html>';
const server = http.createServer(async (req, res) => {
    try {
        const url = new URL(req.url, 'http://localhost');
        if (url.pathname === '/index.php') {
            if (req.method === 'GET') {
                res.setHeader('Content-Type', 'text/html; charset=utf-8');
                return res.end(documentHtml);
            }
            assert.equal(url.searchParams.get('operation'), 'fetch');
            let body = '';
            for await (const chunk of req) body += chunk;
            const payload = JSON.parse(body);
            const resource = resources.find(item => item.dpath === payload.path);
            assert.ok(resource, 'only known fixture resources are fetched');
            res.setHeader('Content-Type', 'application/json; charset=utf-8');
            return res.end(JSON.stringify({ status: 1, resourcesdata: resource }));
        }
        if (!/^\/(?:static\/|dzz\/(?:details\/template\/mobile\/assets\/|pichome\/image\/))/.test(url.pathname)) {
            res.writeHead(404); return res.end();
        }
        const file = path.resolve(root, '.' + decodeURIComponent(url.pathname));
        if (!file.startsWith(root + path.sep)) { res.writeHead(403); return res.end(); }
        res.setHeader('Content-Type', file.endsWith('.css') ? 'text/css' : file.endsWith('.js')
            ? 'text/javascript' : file.endsWith('.png') ? 'image/png' : 'application/octet-stream');
        res.end(await fs.promises.readFile(file));
    } catch (error) { res.writeHead(500); res.end(error.message); }
});
async function waitForMaterial(page, index) {
    await page.waitForFunction(index => {
        const vm = document.querySelector('#dzzoffice')._vnode.component.proxy;
        const current = vm.showdata[vm.showdataindex];
        return current && current.data.rid === 'image-' + index && vm.showdata.every(item => !item.loading);
    }, index);
    await page.waitForFunction(() => {
        const image = document.querySelector('.detail-popup-content.center img.max');
        return image && image.complete && image.naturalWidth > 0;
    });
}
async function swipe(page, forward) {
    await page.evaluate(forward => {
        const target = document.querySelector('.detail-popup-translate');
        for (const [type, touches] of [
            ['touchstart', [{ pageX: forward ? 250 : 40 }]],
            ['touchmove', [{ pageX: forward ? 40 : 250 }]],
            ['touchend', []]
        ]) {
            const event = new Event(type, { bubbles: true, cancelable: true });
            event.touches = touches;
            target.dispatchEvent(event);
        }
    }, forward);
}
(async () => {
    await new Promise(resolve => server.listen(0, '127.0.0.1', resolve));
    let browser;
    const output = path.join(os.tmpdir(), 'filepress-mobile-details-results');
    await fs.promises.mkdir(output, { recursive: true });
    try {
        browser = await chromium.launch({
            executablePath: process.env.FILEPRESS_CHROME || 'C:/Program Files/Google/Chrome/Application/chrome.exe',
            headless: true
        });
        for (const [width, theme] of [[320, 'light'], [390, 'light'], [430, 'light'], [768, 'light'], [390, 'dark']]) {
            const context = await browser.newContext({
                viewport: { width, height: 844 }, hasTouch: true, isMobile: true
            });
            await context.addInitScript(({ theme, paths }) => {
                localStorage.setItem('theme', theme);
                sessionStorage.setItem('imgs', paths.join(','));
                sessionStorage.setItem('selectindex', '0');
            }, { theme, paths: resources.map(item => item.dpath) });
            const page = await context.newPage();
            page.setDefaultTimeout(10000);
            const errors = [];
            page.on('pageerror', error => errors.push(error.message));
            await page.goto(`http://127.0.0.1:${server.address().port}/index.php?mod=details#path=image-0`);
            await waitForMaterial(page, 0);
            const openDetails = async () => {
                await page.locator('.header-top > div').last().click();
                await page.locator('.detail-popup-message').waitFor({ state: 'visible' });
            };
            const closeDetails = async () => {
                await page.locator('.detail-popup-message .el-drawer__close-btn').click();
                await page.locator('.detail-popup-message').waitFor({ state: 'hidden' });
            };
            const description = page.locator('.detail-popup-message .description');
            await openDetails();
            await description.waitFor();
            assert.equal(await description.textContent(), descriptions[0], 'copy matches the API, including newlines');
            assert.equal(await description.locator('img').count(), 0, 'HTML-like copy is rendered as text');
            assert.equal(await page.evaluate(() => window.copyInjected), undefined);
            assert.equal(await description.evaluate(el => getComputedStyle(el).whiteSpace), 'pre-wrap');
            assert.equal(await description.evaluate(el => getComputedStyle(el).userSelect), 'text');
            assert.equal(await page.locator('.detail-popup-message .title').allTextContents()
                .then(titles => titles.includes('\u6587\u6848\u5185\u5bb9')), true, 'copy has the expected heading');
            await page.screenshot({ path: path.join(output, `copy-${width}-${theme}.png`), fullPage: true });
            await closeDetails();
            await swipe(page, true);
            await waitForMaterial(page, 1);
            await openDetails();
            await description.waitFor();
            assert.equal(await description.textContent(), descriptions[1], 'switching loads the new material copy');
            assert.ok(await description.evaluate(el => el.scrollWidth <= el.clientWidth), 'unbroken copy wraps');
            assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), 'no horizontal overflow');
            const bottomRecord = page.locator('.detail-popup-message .basic .record').last();
            await bottomRecord.scrollIntoViewIfNeeded();
            const box = await bottomRecord.boundingBox();
            assert.ok(box.y >= 0 && box.y + box.height <= 845, 'metadata remains reachable below long copy');
            await closeDetails();
            for (const index of [2, 3]) {
                await swipe(page, true);
                await waitForMaterial(page, index);
                await openDetails();
                assert.equal(await description.count(), 0, 'empty/missing copy never shows the previous material copy');
                await closeDetails();
            }
            for (const index of [2, 1, 0]) {
                await swipe(page, false);
                await waitForMaterial(page, index);
            }
            await openDetails();
            assert.equal(await description.textContent(), descriptions[0], 'cached navigation restores the correct copy');
            await page.reload();
            await waitForMaterial(page, 0);
            await openDetails();
            assert.equal(await description.textContent(), descriptions[0], 'reload preserves saved copy');
            assert.equal(await page.locator('.detail-popup-message input, .detail-popup-message textarea').count(), 0);
            assert.deepEqual(errors, [], 'mobile details has no browser errors');
            console.log(`PASS mobile copy: ${width}px ${theme}, read-only, swipes, wrapping, empty copy and reload`);
            await context.close();
        }
        console.log('Screenshots: ' + output);
    } finally {
        if (browser) await browser.close();
        await new Promise(resolve => server.close(resolve));
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
