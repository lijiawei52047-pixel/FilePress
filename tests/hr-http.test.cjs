const assert=require('node:assert/strict');
const fs=require('node:fs');
const os=require('node:os');
const path=require('node:path');
const net=require('node:net');
const crypto=require('node:crypto');
const {spawn,execFileSync}=require('node:child_process');
const {setTimeout:delay}=require('node:timers/promises');
const root=path.resolve(__dirname,'..');
const php=process.env.FILEPRESS_PHP || 'D:/phpstudy_pro/Extensions/php/php7.3.4nts/php.exe';
const router=path.join(__dirname,'hr-http-fixture.php');
const directory=fs.mkdtempSync(path.join(os.tmpdir(),'filepress-hr-http-'));
const env={...process.env,FILEPRESS_HR_HTTP_TEST:'1',FILEPRESS_HR_HTTP_PREFIX:'fp_hr_http_'+crypto.randomBytes(6).toString('hex')+'_',FILEPRESS_HR_HTTP_STORAGE:directory};
const token=role=>crypto.createHmac('sha256','hr-http-test-only').update('hr:'+({admin:1,sales:2,finance:3,administration:4,photographer:5}[role] || 0)+':'+Math.floor(Date.now()/1000/43200)).digest('hex');
(async()=>{
    let server;let checks=0;
    const check=(condition,label)=>{assert.ok(condition,label);checks++;};
    try{
        execFileSync(php,[router,'seed'],{env,encoding:'utf8'});
        const probe=net.createServer();await new Promise(resolve=>probe.listen(0,'127.0.0.1',resolve));
        const port=probe.address().port;await new Promise(resolve=>probe.close(resolve));
        server=spawn(php,['-S','127.0.0.1:'+port,'-t',root,router],{cwd:root,env,windowsHide:true,stdio:['ignore','pipe','pipe']});
        let stderr='';server.stderr.on('data',chunk=>{stderr+=chunk;});
        const origin='http://127.0.0.1:'+port;
        const request=(action,role='administration',input,options={})=>{
            const write=input!==undefined;
            const body=input instanceof FormData?input:write?new URLSearchParams({...input,csrf:options.csrf ?? token(role)}):undefined;
            if(body instanceof FormData)body.set('csrf',options.csrf ?? token(role));
            return fetch(origin+'/index.php?mod=hr&action='+action,{method:write?'POST':'GET',headers:{'X-Test-Role':role},body,redirect:'manual'});
        };
        let ready=false;
        for(let index=0;index<50;index++){
            try{const response=await request('settings','admin');if(response.ok){ready=true;break;}}catch{}
            await delay(100);
        }
        check(ready,'HTTP test server starts: '+stderr);
        for(const role of ['sales','photographer','guest']){
            const response=await request('list',role);
            check(response.status===(role==='guest'?401:403),role+' cannot read personnel');
            check((await request('download&id=1',role)).status===(role==='guest'?401:403),role+' cannot download private personnel files');
        }
        check((await request('save','administration')).status===405,'mutations reject GET');
        const input={employee_no:'HTTP001',name:'HR upload employee',employment_type:'全职',hire_date:new Date().toISOString().slice(0,10),status:'active'};
        check((await request('save','administration',input,{csrf:'wrong'})).status===403,'CSRF blocks writes');
        check((await request('install','administration',{})).status===403,'administration cannot migrate database');
        const create=await request('save','administration',input);
        const created=await create.json();
        check(create.ok&&created.success,'administration creates employee: '+JSON.stringify(created));
        const id=created.data.id;
        check((await request('detail&id='+id,'finance')).ok,'finance reads employee');
        const png=fs.readFileSync(path.join(root,'dzz/images/app/user.png'));
        const body=new FormData();body.set('employee_id',id);body.set('category','入职登记表');
        body.set('file',new Blob([png],{type:'image/png'}),'onboarding.png');
        const upload=await request('upload','administration',body);
        const uploaded=await upload.json();
        check(upload.ok&&uploaded.success,'actual multipart upload: '+JSON.stringify(uploaded));
        const attachment=uploaded.data.id;
        const downloaded=await request('download&id='+attachment,'finance');
        check(downloaded.ok&&Buffer.from(await downloaded.arrayBuffer()).equals(png),'finance downloads exact original bytes');
        check(downloaded.headers.get('cache-control')==='no-store','private attachment is not cached');
        const preview=await request('preview&id='+attachment,'administration');
        check(preview.ok&&preview.headers.get('content-type').includes('image/png'),'private image preview type');
        check(preview.headers.get('content-security-policy')==='sandbox','preview sandbox response');
        check((await request('review','finance',{id:attachment,review_status:'complete',note:'Checked'})).ok,'finance reviews onboarding document');
        const detail=await (await request('detail&id='+id)).json();
        check(!JSON.stringify(detail).includes(directory)&&!JSON.stringify(detail).includes('"token"'),'private locations and tokens excluded from API');
        check((await request('archive','administration',{id:attachment})).ok,'administration archives attachment');
        check((await request('download&id='+attachment,'finance')).ok,'historical attachment retained');
        const bad=new FormData();bad.set('employee_id',id);bad.set('category','入职登记表');
        bad.set('file',new Blob(['<?php echo "wrong";'],{type:'image/png'}),'fake.png');
        check((await request('upload','administration',bad)).status===422,'file extension and MIME must match');
        check((await request('download&id[]=1','finance')).status===422,'malformed attachment identifier rejected');
        console.log(`PASS: ${checks} real HR HTTP, role, CSRF, multipart upload and private download checks`);
    }finally{
        if(server){const closed=new Promise(resolve=>server.once('close',resolve));server.kill();await closed;}
        execFileSync(php,[router,'cleanup'],{env,encoding:'utf8'});
        const resolved=path.resolve(directory);
        if(path.dirname(resolved)!==path.resolve(os.tmpdir())||!path.basename(resolved).startsWith('filepress-hr-http-'))throw new Error('Unexpected temporary directory');
        fs.rmSync(resolved,{recursive:true,force:true});
    }
})().catch(error=>{console.error(error);process.exitCode=1;});
