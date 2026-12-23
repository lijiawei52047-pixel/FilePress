// Run: node tests/oss-integration.test.cjs /path/to/php
const assert = require('node:assert/strict');
const http = require('node:http');
const {spawn} = require('node:child_process');
const path = require('node:path');

const objects = new Map();
const uploads = new Map();
const calls = [];
let sequence = 0;
const xml = value => String(value).replace(/[<>&"]/g, char => ({'<':'&lt;', '>':'&gt;', '&':'&amp;', '"':'&quot;'}[char]));
const server = http.createServer(async (req, res) => {
    try {
        const url = new URL(req.url, 'http://localhost');
        const key = decodeURIComponent(url.pathname).replace(/^\/test-bucket\/?/, '');
        const chunks = [];
        for await (const chunk of req) chunks.push(chunk);
        const body = Buffer.concat(chunks);
        const query = url.searchParams;
        calls.push({method:req.method, key, query});
        res.setHeader('x-oss-request-id', 'offline-test');
        const reply = (status, content = '') => {
            res.statusCode = status;
            res.end(content);
        };
        if (req.method === 'POST' && query.has('uploads')) {
            const id = 'upload-' + ++sequence;
            uploads.set(id, {key, parts:new Map()});
            return reply(200, `<InitiateMultipartUploadResult><Bucket>test-bucket</Bucket><Key>${xml(key)}</Key><UploadId>${id}</UploadId></InitiateMultipartUploadResult>`);
        }
        if (query.has('uploadId')) {
            const upload = uploads.get(query.get('uploadId'));
            if (!upload || upload.key !== key) return reply(404, '<Error><Code>NoSuchUpload</Code><Message>Missing upload</Message></Error>');
            if (req.method === 'PUT') {
                upload.parts.set(Number(query.get('partNumber')), body);
                res.setHeader('ETag', '"offline-part-' + query.get('partNumber') + '"');
                return reply(200);
            }
            if (req.method === 'GET') {
                const marker = Number(query.get('part-number-marker') || 0);
                const numbers = [...upload.parts.keys()].sort((a, b) => a - b).filter(n => n > marker);
                const page = numbers.slice(0, 2);
                return reply(200, `<ListPartsResult><Bucket>test-bucket</Bucket><Key>${xml(key)}</Key><UploadId>${query.get('uploadId')}</UploadId><IsTruncated>${numbers.length > 2}</IsTruncated><NextPartNumberMarker>${page.at(-1) || 0}</NextPartNumberMarker>${page.map(n => `<Part><PartNumber>${n}</PartNumber><LastModified>2026-12-22T00:00:00Z</LastModified><ETag>"offline-part-${n}"</ETag><Size>${upload.parts.get(n).length}</Size></Part>`).join('')}</ListPartsResult>`);
            }
            if (req.method === 'POST') {
                const numbers = [...body.toString().matchAll(/<PartNumber>(\d+)<\/PartNumber>/g)].map(match => Number(match[1]));
                assert.equal(numbers.length, upload.parts.size);
                objects.set(key, Buffer.concat(numbers.map(number => upload.parts.get(number))));
                uploads.delete(query.get('uploadId'));
                return reply(200, `<CompleteMultipartUploadResult><Bucket>test-bucket</Bucket><Key>${xml(key)}</Key><ETag>"complete"</ETag></CompleteMultipartUploadResult>`);
            }
            if (req.method === 'DELETE') {
                uploads.delete(query.get('uploadId'));
                return reply(204);
            }
        }
        if (req.method === 'GET' && !key) {
            const prefix = query.get('prefix') || '';
            const keys = [...objects.keys()].filter(item => item.startsWith(prefix));
            return reply(200, `<ListBucketResult><Name>test-bucket</Name><IsTruncated>false</IsTruncated><NextMarker></NextMarker>${keys.map(item => `<Contents><Key>${xml(item)}</Key><Size>${objects.get(item).length}</Size><LastModified>2026-12-22T00:00:00Z</LastModified><ETag>"object"</ETag><Type>Normal</Type><StorageClass>Standard</StorageClass></Contents>`).join('')}</ListBucketResult>`);
        }
        if (req.method === 'PUT') {
            objects.set(key, body);
            res.setHeader('ETag', '"object"');
            return reply(200);
        }
        if (req.method === 'DELETE') {
            objects.delete(key);
            return reply(204);
        }
        if (!objects.has(key)) return reply(404, '<Error><Code>NoSuchKey</Code><Message>Missing object</Message></Error>');
        res.setHeader('Content-Length', objects.get(key).length);
        res.setHeader('Last-Modified', 'Tue, 22 Dec 2026 00:00:00 GMT');
        if (req.method === 'HEAD') return reply(200);
        return reply(200, objects.get(key));
    } catch (error) {
        console.error(error);
        res.statusCode = 500;
        res.end('mock failed');
    }
});

(async () => {
    await new Promise(resolve => server.listen(0, '127.0.0.1', resolve));
    const endpoint = `http://127.0.0.1:${server.address().port}`;
    const child = spawn(process.argv[2] || process.env.PHP_BINARY || 'php',
        [path.join(__dirname, 'oss-integration.test.php'), endpoint], {
            cwd:path.join(__dirname, '..'),
            env:{...process.env, HTTP_PROXY:'', HTTPS_PROXY:'', ALL_PROXY:'', http_proxy:'', https_proxy:'', all_proxy:'', NO_PROXY:'*'}
        });
    child.stdout.pipe(process.stdout);
    child.stderr.pipe(process.stderr);
    const timer = setTimeout(() => child.kill(), 60000);
    try {
        const code = await new Promise((resolve, reject) => { child.on('error', reject); child.on('close', resolve); });
        assert.equal(code, 0, 'PHP integration tests');
        assert.ok(calls.some(call => call.method === 'GET' && Number(call.query.get('part-number-marker')) > 0), 'multipart pagination exercised');
        assert.equal(uploads.size, 0, 'no active test multipart uploads');
        console.log('PASS: real OSS SDK HTTP integration and multipart pagination');
    } finally {
        clearTimeout(timer);
        server.closeAllConnections();
        server.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
