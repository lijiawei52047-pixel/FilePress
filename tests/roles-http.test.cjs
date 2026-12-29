const assert = require('node:assert/strict');
const http = require('node:http');
const { spawn } = require('node:child_process');
const { once } = require('node:events');
const path = require('node:path');

(async () => {
    const listener = http.createServer();
    await new Promise(resolve => listener.listen(0, '127.0.0.1', resolve));
    const port = listener.address().port;
    await new Promise(resolve => listener.close(resolve));
    const root = path.resolve(__dirname, '..');
    const child = spawn(process.argv[2] || process.env.PHP_BINARY || 'php',
        ['-S', `127.0.0.1:${port}`, '-t', root, path.join(__dirname, 'roles-http-fixture.php')],
        { cwd: root, env: { ...process.env, FILEPRESS_ROLE_HTTP_TEST: '1' }, windowsHide: true });
    let errors = '';
    child.stderr.on('data', data => { errors += data; });
    const exit = once(child, 'exit');
    const origin = `http://127.0.0.1:${port}`;
    let checks = 0;
    const request = (url, role, options = {}) => fetch(origin + url,
        { redirect: 'manual', ...options, headers: { 'X-Test-Role': role, ...options.headers } });
    try {
        for (let attempt = 0; attempt < 40; attempt++) {
            try { await request('/user.php?mod=my', 'none'); break; }
            catch (error) {
                if (attempt === 39 || child.exitCode !== null) throw new Error(errors || error.message);
                await new Promise(resolve => setTimeout(resolve, 50));
            }
        }
        const modules = { sales: 'crm', finance: 'finance', photographer: 'pichome', none: null };
        for (const [role, module] of Object.entries(modules)) {
            for (const target of ['crm', 'finance', 'pichome', 'manage', 'roles']) {
                const response = await request(`/index.php?mod=${target}`, role);
                assert.equal(response.status, target === module ? 200 : 403, `${role}: ${target}`);
                checks++;
            }
            for (const url of ['/index.php?mod=finance&action=export', '/index.php?mod=crm&action=export',
                '/index.php?mod=io&op=download', '/admin.php?mod=orguser&op=interface']) {
                const response = await request(url, role, { method: 'POST' });
                const own = module && (url.includes(`mod=${module}&`) || role === 'photographer' && url.includes('mod=io'));
                assert.equal(response.status, own ? 200 : 403, `${role}: POST ${url}`);
                checks++;
            }
            for (const mod of ['createthumb', 'getthumb']) {
                for (const method of ['GET', 'POST']) {
                    const response = await request(`/misc.php?mod=${mod}`, role, {
                        method, headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    assert.equal(response.status, 200, `${role}: ${method} ${mod}`);
                    assert.equal((await response.json()).success, true);
                    checks++;
                }
            }
            for (const mod of ['getinfo', 'convert', 'addfileafter', 'thumbconvertrecord']) {
                const response = await request(`/misc.php?mod=${mod}`, role, { method: 'POST' });
                assert.equal(response.status, 403, `${role}: unrelated worker ${mod}`);
                checks++;
            }
            const home = await request('/', role);
            assert.equal(home.status, 302);
            assert.ok(home.headers.get('location').includes(module ? `mod=${module}` : 'user.php?mod=my'));
            assert.equal((await request('/user.php?mod=my', role)).status, 200);
            assert.equal((await request('/user.php?mod=login&op=logging&action=logout', role, { method: 'POST' })).status, 200);
            const ajax = await request('/index.php?mod=roles&action=save', role,
                { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            assert.equal((await ajax.json()).success, false);
            checks += 4;
        }
        for (const op of ['library', 'fileview', 'download', 'details']) {
            assert.equal((await request(`/index.php?mod=pichome&op=${op}`, 'photographer')).status, 200);
            checks++;
        }
        for (const op of ['admin', 'setting', 'storagesetting', 'install']) {
            assert.equal((await request(`/index.php?mod=pichome&op=${op}`, 'photographer')).status, 403);
            checks++;
        }
        const ui = await request('/index.php?mod=roles', 'admin');
        assert.equal(ui.status, 200);
        assert.match(await ui.text(), /id="roles-app"/);
        checks++;
        const saveUrl = '/index.php?mod=roles&action=save';
        assert.equal((await request(saveUrl, 'admin')).status, 405);
        assert.equal((await request(saveUrl, 'admin', { method: 'POST' })).status, 403);
        const save = body => request(saveUrl, 'admin',
            { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ formhash: 'fixture-only', ...body }) });
        assert.equal((await save({ uid: '1', role: 'sales' })).status, 403);
        assert.equal((await save({ uid: '99', role: 'sales' })).status, 404);
        assert.equal((await save({ uid: '2', role: 'admin' })).status, 422);
        assert.equal((await save({ uid: '2', role: 'photographer' })).status, 200);
        const list = await request('/index.php?mod=roles&action=list&real_api=1', 'admin');
        assert.equal((await list.json()).total, 5);
        checks += 7;
        console.log(`PASS: ${checks} HTTP role, page, API, redirect and export checks`);
    } finally {
        child.kill();
        await exit;
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
