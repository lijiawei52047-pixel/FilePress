const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const source = fs.readFileSync(path.join(__dirname, '..',
    'dzz/pichome/template/librarylist/pc/components/index/image.htm'), 'utf8');
const method = source.match(/async ImageGetThumb\(\)\s*\{[\s\S]*?\n\t\t\t\},/);
assert.ok(method, 'thumbnail polling method exists');
const timers = new Map();
const requests = [];
const rendered = [];
let nextTimer = 0;
const methods = vm.runInNewContext(`({${method[0]}})`, {
    setInterval(callback, delay) {
        assert.equal(delay, 12000);
        timers.set(++nextTimer, callback);
        return nextTimer;
    },
    clearInterval(id) { timers.delete(id); },
    axios: { async post(url, data) {
        requests.push({ url, rids: [...data.rids] });
        return { data: { success: true, data: Object.fromEntries(
            data.rids.map(rid => [rid, [`/thumbs/${rid}.jpg`]])) } };
    } },
});
const app = Object.assign({
    ImageIcon: { time: '', data: ['first-upload'] },
    $refs: { RefImageLayout: { UpdateData(...args) { rendered.push(args); } } },
}, methods);

(async () => {
    await app.ImageGetThumb();
    await app.ImageGetThumb();
    assert.equal(timers.size, 1, 'repeated watchers share one timer');
    await timers.get(app.ImageIcon.time)();
    assert.equal(timers.size, 0, 'completed queue stops polling');
    assert.equal(app.ImageIcon.time, '', 'completed queue clears its timer marker');
    assert.equal(app.ImageIcon.data.length, 0);
    app.ImageIcon.data.push('second-upload');
    await app.ImageGetThumb();
    assert.equal(timers.size, 1, 'later uploads restart thumbnail polling');
    await timers.get(app.ImageIcon.time)();
    assert.equal(timers.size, 0);
    assert.equal(requests.length, 2);
    assert.equal(requests[0].url, 'misc.php?mod=createthumb');
    assert.deepEqual(requests[1].rids, ['second-upload']);
    assert.deepEqual(rendered.map(args => args[0]), ['first-upload', 'second-upload']);
    console.log('PASS: thumbnail polling restarts for consecutive uploads');
})().catch(error => { console.error(error); process.exitCode = 1; });
