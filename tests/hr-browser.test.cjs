// Real PHP-compiled template, Vue and Element Plus; isolated APIs do not touch site data.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const os = require('node:os');
const http = require('node:http');
const { execFileSync } = require('node:child_process');
const { chromium } = require(process.env.FILEPRESS_PLAYWRIGHT || 'playwright');
const root = path.resolve(__dirname, '..');
const php = process.env.FILEPRESS_PHP || 'D:/phpstudy_pro/Extensions/php/php7.3.4nts/php.exe';
const fixture = JSON.parse(execFileSync(php, [path.join(__dirname, 'hr-template-fixture.php')], {encoding:'utf8'}));
assert.deepEqual(fixture.errors, [], 'PHP template compilation');
const copy = value => JSON.parse(JSON.stringify(value));
let employees, settings, attachments, salaries, logs, requests;
function reset() {
    employees = [{
        id:1, employee_no:'EMP001', name:'Lin', uid:null, username:'', department:'Operations', position:'Designer',
        manager:'', location:'', phone:'', employment_type:'全职', status:'trial', hire_date:'2026-12-01',
        probation_end:'2026-12-30', regular_date:'', planned_leave:'', leave_date:'', contract_type:'',
        contract_start:'', contract_end:'2026-12-31', profile:{}, version:1
    }];
    settings = {types:['全职','兼职'],remind_days:30,documents:[{name:'入职登记表',required_types:['全职']},{name:'其他资料',required_types:[]}]};
    attachments=[];salaries=[];logs=[];requests=[];
}
reset();
const assets = [
    'static/vue/vue@3/vue.prod.js','static/element/Element-Plus/ElementPlus.min.js',
    'static/element/Element-Plus/zhCn.js','static/element/Element-Plus/index.iife.min.js'
];
const styles=['static/element/Element-Plus/ElementPlus.css','static/scss/common.css','static/scss/default/index.css','static/scss/layout.css','static/css/filepress-workspace.css'];
const documentHtml = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">' +
    styles.map(file=>`<link rel="stylesheet" href="/${file}">`).join('')+
    assets.map(file=>`<script src="/${file}"></script>`).join('')+'</head><body class="filepress-ui">'+fixture.html+
    '<script src="/dzz/hr/template/hr.js"></script></body></html>';
function employeeDetail(employee) {
    const own = attachments.filter(file=>file.employee_id===employee.id);
    const records = salaries.filter(salary=>salary.employee_id===employee.id);
    const latest = records[0];
    const base = latest ? (Number(employee.status==='trial'?latest.probation:latest.base)+Number(latest.position)+Number(latest.allowance)).toFixed(2) : '0.00';
    return {employee:copy(employee),username:'',salaries:records,attachments:own,
        salary:{base,effective_date:latest?.effective_date || ''},
        missing_documents:own.some(file=>file.review_status==='complete'&&!file.is_deleted)?[]:['入职登记表'],
        employments:[{hire_date:employee.hire_date,leave_date:employee.leave_date,regular_date:employee.regular_date,probation_end:employee.probation_end}],
        logs:logs.filter(log=>log.employee_id===employee.id)};
}
const server=http.createServer(async(req,res)=>{
    try{
        const url=new URL(req.url,'http://localhost');
        if(url.pathname==='/index.php'){
            const action=url.searchParams.get('action');
            if(!action){res.setHeader('Content-Type','text/html; charset=utf-8');res.end(documentHtml);return;}
            if(['preview','download'].includes(action)){
                res.setHeader('Content-Type','image/png');res.end(await fs.promises.readFile(path.join(root,'dzz/images/app/user.png')));return;
            }
            let input={};
            if(req.method==='POST'){
                const chunks=[];for await(const chunk of req)chunks.push(chunk);
                const request=new Request('http://localhost'+req.url,{method:'POST',headers:req.headers,body:Buffer.concat(chunks)});
                input=Object.fromEntries(await request.formData());
                assert.equal(input.csrf,'test-only','write uses the module CSRF token');
            }else input=Object.fromEntries(url.searchParams);
            requests.push({action,input});
            let data;
            if(action==='settings')data=settings;
            else if(action==='dashboard')data={counts:{headcount:employees.filter(item=>item.status!=='left').length,trial:1,contracts:1,missing:1,joined:employees.length,left:0},todos:[{employee_id:1,name:'Lin',type:'资料待补',date:'',content:'入职登记表'}],types:{全职:employees.length},departments:{Operations:1},fixed_salary:'0.00'};
            else if(action==='list'){
                const filtered=employees.filter(item=>(!input.q||item.name.includes(input.q)||item.employee_no.includes(input.q))&&(!input.status||item.status===input.status));
                data={rows:filtered.map(employee=>({...employee,...{salary:employeeDetail(employee).salary,missing_documents:employeeDetail(employee).missing_documents}})),total:filtered.length};
            }else if(action==='detail')data=employeeDetail(employees.find(item=>item.id===Number(input.id)));
            else if(action==='users')data=[];
            else if(action==='changes')data={rows:logs.map(log=>({...log,name:employees.find(item=>item.id===log.employee_id)?.name})),total:logs.length};
            else if(action==='save'){
                const existing=employees.find(item=>item.id===Number(input.id));
                const employee={...(existing || employees[0]),...input,id:existing?.id || employees.length+1,profile:JSON.parse(input.profile),version:Number(existing?.version || 0)+1};
                if(existing)employees[employees.indexOf(existing)]=employee;else employees.push(employee);
                data={id:employee.id};
            }else if(action==='salary'){
                salaries.unshift({...input,id:salaries.length+1,employee_id:Number(input.employee_id)});
                data=true;
            }else if(action==='upload'){
                assert.ok(input.file.size>0);
                attachments.push({id:attachments.length+1,employee_id:Number(input.employee_id),category:input.category,filename:input.file.name,
                    mime:input.file.type,size:input.file.size,review_status:'pending',note:'',is_deleted:0});
                data={id:attachments.length};
            }else if(action==='review'){
                Object.assign(attachments.find(file=>file.id===Number(input.id)),{review_status:input.review_status,note:input.note});data=true;
            }else if(action==='archive'){
                attachments.find(file=>file.id===Number(input.id)).is_deleted=1;data=true;
            }else if(action==='change'){
                const employee=employees.find(item=>item.id===Number(input.id));
                Object.assign(employee,input.operation==='regularize'?{status:'active',regular_date:input.date}:input.operation==='notice'?{status:'leaving',planned_leave:input.date}:{status:'left',leave_date:input.date});
                data=true;
            }else if(action==='saveSettings'){settings=JSON.parse(input.settings);data=settings;}
            else throw new Error('Unexpected fixture API: '+action);
            if(req.method==='POST')logs.unshift({id:logs.length+1,employee_id:Number(input.employee_id || input.id || data?.id || 0),
                action,actor_name:'Admin',created_at:1,before_json:'{}',after_json:JSON.stringify({reason:input.reason || input.note || ''})});
            res.setHeader('Content-Type','application/json; charset=utf-8');res.end(JSON.stringify({success:true,data}));return;
        }
        if(!/^\/(?:static\/|dzz\/(?:hr\/template\/|finance\/template\/|images\/))/.test(url.pathname)){res.writeHead(404);res.end();return;}
        const file=path.resolve(root,'.'+decodeURIComponent(url.pathname));
        if(!file.startsWith(root+path.sep)){res.writeHead(403);res.end();return;}
        res.setHeader('Content-Type',file.endsWith('.css')?'text/css':file.endsWith('.js')?'text/javascript':file.endsWith('.png')?'image/png':'application/octet-stream');
        res.end(await fs.promises.readFile(file));
    }catch(error){res.writeHead(500);res.end(error.message);}
});
(async()=>{
    await new Promise(resolve=>server.listen(0,'127.0.0.1',resolve));
    let browser;
    const output=path.join(os.tmpdir(),'filepress-hr-results');
    await fs.promises.mkdir(output,{recursive:true});
    try{
        browser=await chromium.launch({headless:true,executablePath:process.env.FILEPRESS_CHROME || 'C:/Program Files/Google/Chrome/Application/chrome.exe'});
        for(const [width,theme] of [[1440,'light'],[390,'light'],[320,'dark']]){
            reset();
            const context=await browser.newContext({viewport:{width,height:900},hasTouch:width<900,isMobile:width<900});
            await context.addInitScript(theme=>localStorage.setItem('theme',theme),theme);
            const page=await context.newPage();page.setDefaultTimeout(10000);
            const errors=[];page.on('pageerror',error=>errors.push(error.message));
            await page.goto(`http://127.0.0.1:${server.address().port}/index.php?mod=hr`);
            await page.locator('.hr-metric strong').first().waitFor();
            await page.waitForFunction(()=>document.querySelector('.hr-metric strong')?.textContent==='1');
            assert.ok(await page.locator('.finance-brand img').evaluate(image=>image.complete&&image.naturalWidth>0),'header asset renders');
            await page.screenshot({path:path.join(output,`dashboard-${width}-${theme}.png`),fullPage:true});
            const navigate=async label=>{
                if(width>=900)await page.locator('.finance-sidebar .el-menu-item').filter({hasText:label}).click();
                else{
                    await page.locator('.hr-mobile-nav').click();
                    await page.locator('.el-select-dropdown__item:visible').filter({hasText:new RegExp('^'+label+'$')}).click();
                }
                await page.waitForFunction(()=>!document.querySelector('#hr-app')._vnode.component.proxy.loading);
            };
            await navigate('员工档案');
            await page.getByRole('button',{name:'新增员工',exact:true}).click();
            const dialog=page.locator('.el-dialog:visible').last();
            const field=(label)=>dialog.locator('.el-form-item').filter({has:page.locator('.el-form-item__label',{hasText:new RegExp('^'+label+'$')})}).locator('input,textarea').first();
            await field('员工编号').fill('EMP002');
            await field('姓名').fill('A long employee name for mobile layout');
            await field('部门').fill('Operations');
            await field('岗位').fill('Designer');
            await page.screenshot({path:path.join(output,`employee-form-${width}.png`),fullPage:true});
            assert.ok(await dialog.evaluate(element=>element.getBoundingClientRect().width<=innerWidth),'employee dialog fits');
            await dialog.getByRole('button',{name:'保存档案',exact:true}).click();
            const drawer=page.locator('.hr-drawer');
            await drawer.waitFor({state:'visible'});
            await drawer.getByRole('button',{name:'调整薪酬',exact:true}).click();
            await field('转正工资（元/月）').fill('5000');
            await field('试用期工资（元/月）').fill('4000');
            await field('岗位工资（元/月）').fill('300');
            await field('固定补贴（元/月）').fill('200');
            await field('调整原因').fill('Initial salary');
            await dialog.getByRole('button',{name:'保存标准',exact:true}).click();
            await drawer.getByRole('tab',{name:'薪酬档案',exact:true}).click();
            await page.waitForFunction(()=>document.querySelector('.hr-drawer .hr-salary-total')?.textContent.includes('4500.00'));
            await drawer.getByRole('tab',{name:'入职资料',exact:true}).click();
            await drawer.locator('.hr-upload-bar .el-select').click();
            await page.locator('.el-select-dropdown__item:visible').filter({hasText:'入职登记表'}).click();
            await page.locator('input[type=file]').setInputFiles(path.join(root,'dzz/images/app/user.png'));
            await drawer.getByRole('button',{name:'核对',exact:true}).waitFor();
            await drawer.getByRole('button',{name:'核对',exact:true}).click();
            await dialog.getByText('已齐全',{exact:true}).click();
            await dialog.getByRole('button',{name:'保存核对',exact:true}).click();
            await page.waitForFunction(()=>!document.querySelector('.hr-drawer .el-alert'));
            await page.screenshot({path:path.join(output,`documents-${width}.png`),fullPage:true});
            await drawer.getByRole('button',{name:'人事变动'}).click();
            await page.getByText('办理转正',{exact:true}).click();
            await field('原因 / 交接备注').fill('Probation passed');
            await dialog.getByRole('button',{name:'确认办理',exact:true}).click();
            await drawer.getByRole('tab',{name:'员工档案',exact:true}).click();
            await page.waitForFunction(()=>document.querySelector('.hr-profile-heading')?.textContent.includes('在职'));
            await drawer.locator('.el-drawer__close-btn').click();
            await drawer.waitFor({state:'hidden'});
            for(const label of ['人事变动','薪酬档案','入职资料','合同与提醒','人事报表','人事设置'])await navigate(label);
            await page.getByRole('button',{name:'保存设置',exact:true}).click();
            await page.waitForFunction(()=>!document.querySelector('#hr-app')._vnode.component.proxy.busy);
            assert.ok(requests.some(request=>request.action==='saveSettings'),'settings save works');
            assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'page has no horizontal overflow');
            assert.deepEqual(errors,[],'no browser exceptions');
            console.log(`PASS HR browser ${width}px ${theme}: navigation, create, salary, upload, review, regularization, settings`);
            await context.close();
        }
        console.log('Screenshots: '+output);
    }finally{
        if(browser)await browser.close();
        await new Promise(resolve=>server.close(resolve));
    }
})().catch(error=>{console.error(error);process.exitCode=1;});
