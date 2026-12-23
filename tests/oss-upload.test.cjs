// Run: node tests/oss-upload.test.cjs
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const root = path.join(__dirname, '..');
function script(file) {
    return [...fs.readFileSync(path.join(root, file), 'utf8').matchAll(/<script[^>]*>([\s\S]*?)<\/script>/g)].map(match => match[1]).join('\n');
}
const source = script('dzz/pichome/template/librarylist/pc/components/index/uploadALIOSS.htm');
const common = script('dzz/pichome/template/librarylist/pc/components/index/upload.htm');
const requests = [];
let failPart = 0;
let failFinish = false;
let cancelPut = false;
let active;
class Xhr {
    constructor() { this.upload = {}; }
    open(method, url) { this.part = Number(new URL(url).searchParams.get('part')); }
    setRequestHeader(name, value) { assert.equal(name, 'Content-Type'); assert.equal(value, 'application/octet-stream'); }
    send(body) {
        requests.push(['PUT', this.part]);
        if (cancelPut) { active.CancelCloudUpload(active.item); return; }
        this.upload.onprogress({loaded:body.length});
        this.status = this.part === failPart ? 503 : 200;
        this.onload();
    }
    abort() { this.onabort(); }
}
const axios = {async post(url, data) {
    assert.equal(data.formhash, '{FORMHASH}');
    const action = /operation=oss_(\w+)/.exec(url)[1];
    requests.push([action, data.part]);
    if (action === 'finish' && failFinish) return {data:{success:false, msg:'database temporarily unavailable'}};
    const result = action === 'start' ? {token:'fake-session', partSize:4}
        : action === 'sign' ? {url:'https://oss.example.test/key?part=' + data.part}
        : action === 'finish' ? {icoarr:[{rid:'resource', addnum:1}]} : {};
    return {data:{success:true, data:result}};
}};
const context = vm.createContext({axios, MOD_URL:'index.php?mod=pichome', XMLHttpRequest:Xhr, Date, Error, Object, Math});
vm.runInContext(source + '\nthis.methods = UploadALIOSSMinxins.methods;', context);
vm.runInContext(common + '\nthis.commonMethods = UploaderMinxins.methods;', context);
function setup() {
    requests.length = 0;
    failPart = 0; failFinish = false; cancelPut = false;
    const raw = Buffer.from('123456789');
    raw.name = 'video.mp4';
    const item = {id:'file', size:raw.length, raw, fid:'folder', fileStatus:0};
    active = Object.assign({
        item, DocumentAppid:'library',
        UploaderData:{fdata:[item], queue:['file'], Already:0, Error:0},
        UploadAccomplish(file) {
            this.UploaderData.queue = [];
            if (file.fileStatus === 4) this.UploaderData.Error++;
            else { file.fileStatus = 3; this.UploaderData.Already++; }
        },
        UploadQueuenids() { this.advanced = true; }
    }, context.methods);
    return active;
}
(async () => {
    let app = setup();
    await app.multiupload(app.item);
    assert.equal(app.item.fileStatus, 3);
    assert.equal(app.item.percentage, 9);
    assert.equal(app.UploaderData.Already, 1);
    assert.deepEqual(requests.filter(r => r[0] === 'PUT').map(r => r[1]), [1,2,3]);

    app = setup(); failPart = 2;
    await app.multiupload(app.item);
    assert.equal(app.item.fileStatus, 4);
    assert.equal(app.item.ossUpload.nextPart, 2);
    assert.deepEqual(requests.filter(r => r[0] === 'PUT').map(r => r[1]), [1,2,2,2]);
    failPart = 0;
    await app.multiupload(app.item);
    assert.equal(requests.filter(r => r[0] === 'start').length, 1, 'retry reuses session');
    assert.deepEqual(requests.filter(r => r[0] === 'PUT').map(r => r[1]), [1,2,2,2,2,3], 'retry resumes at failed part');

    app = setup(); failFinish = true;
    await app.multiupload(app.item);
    assert.equal(app.item.fileStatus, 4);
    assert.equal(app.item.ossUpload.nextPart, 4);
    failFinish = false;
    await app.multiupload(app.item);
    assert.equal(app.item.fileStatus, 3);
    assert.equal(requests.filter(r => r[0] === 'PUT').length, 3, 'registration retry does not resend file');

    app = setup(); cancelPut = true;
    await app.multiupload(app.item);
    assert.equal(app.item.fileStatus, 5);
    assert.equal(requests.filter(r => r[0] === 'abort').length, 1);
    assert.equal(app.UploaderData.queue.length, 0);
    assert.equal(app.advanced, true);
    assert.equal(requests.filter(r => r[0] === 'finish').length, 0);

    app = setup(); app.item.ossFinalizing = true;
    app.CancelCloudUpload(app.item);
    assert.equal(app.item.ossCancelled, undefined, 'completion cannot be cancelled midway');
    app.clouddata = {bz:'ALIOSS'};
    app.UploaderData.Error = 1;
    app.UploaderData.fqueue = [];
    app.item.fileStatus = 4;
    context.commonMethods.uploaderdrawerOperation.call(app, 'retry', app.item);
    assert.equal(app.UploaderData.Error, 0);
    assert.equal(app.item.fileStatus, 0);
    assert.equal(app.UploaderData.fqueue[0], 'file');
    console.log('PASS: browser multipart progress, part retries, registration retries, cancellation and queue state');
})().catch(error => { console.error(error); process.exitCode = 1; });
