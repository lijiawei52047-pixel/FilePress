/* global Vue, ElementPlus, ElementPlusIconsVue, ElementPlusLocaleZhCn */
(() => {
    'use strict';
    const boot = window.FilePressHr;
    const copy = value => JSON.parse(JSON.stringify(value));
    const editFields = [
        ['employee_no','员工编号',40],['name','姓名',80],['department','部门',80],['position','岗位',80],
        ['manager','直属负责人',80],['location','工作地点',120],['phone','手机号',40],['contract_type','合同类型',80]
    ].map(([key,label,max]) => ({key,label,max}));
    const profileFields = [
        ['gender','性别',20],['birthday','出生日期',10],['id_card','身份证明号码',40],['address','联系地址',250],
        ['emergency_name','紧急联系人',80],['emergency_phone','紧急联系电话',40],['bank_name','开户行',100],
        ['bank_account','收款账号',100],['note','备注',2000]
    ].map(([key,label,max]) => ({key,label,max}));
    const salaryFields = [['probation','试用期工资'],['base','转正工资'],['position','岗位工资'],['allowance','固定补贴']].map(([key,label])=>({key,label}));
    const views = [
        ['overview','人事工作台','DataAnalysis'],['employees','员工档案','User'],['changes','人事变动','Switch'],
        ['salaries','薪酬档案','Wallet'],['documents','入职资料','FolderOpened'],['contracts','合同与提醒','Calendar'],
        ['reports','人事报表','TrendCharts'],['settings','人事设置','Setting']
    ].map(([key,label,icon])=>({key,label,icon}));
    const app = Vue.createApp({
        data() {
            const requested = new URL(location.href).searchParams.get('tab');
            return {boot,views,view:views.some(view=>view.key===requested)?requested:'overview',loading:false,busy:false,error:'',
                settings:{types:[],documents:[],remind_days:30},filters:{q:'',status:'',employment_type:'',department:'',position:''},
                hireRange:null,month:boot.today.slice(0,7),page:1,total:0,rows:[],serial:0,detailSerial:0,
                dashboard:{counts:{},todos:[],types:{},departments:{}},detail:null,detailVisible:false,detailTab:'profile',
                employeeVisible:false,form:{profile:{}},editFields,profileFields,salaryFields,userOptions:[],userSerial:0,
                salaryVisible:false,salaryForm:{},changeVisible:false,changeForm:{},reviewVisible:false,reviewForm:{},
                uploadCategory:'',showArchived:false,documentStatuses:{pending:'待核对',complete:'已齐全',supplement:'需补充'},
                actions:{create:'入职建档',update:'档案调整',regularize:'办理转正',notice:'登记待离职',cancel_notice:'撤销待离职',
                    leave:'办理离职',rehire:'再次入职',salary:'薪酬调整',upload:'上传资料',review:'核对资料',archive:'归档资料',
                    preview:'预览资料',download:'下载资料',export:'导出花名册',settings:'修改人事设置'},
                metrics:[['headcount','当前在职'],['trial','试用员工'],['leaving','待离职'],['joined','本月入职'],
                    ['departed','本月离职'],['missing','资料待补'],['contracts','合同到期'],['left','已离职']].map(([key,label])=>({key,label}))
            };
        },
        computed:{
            title(){return this.views.find(view=>view.key===this.view)?.label;},
            visibleAttachments(){return (this.detail?.attachments || []).filter(file=>this.showArchived || !Number(file.is_deleted));},
            employeeFields(){return [...editFields,...[['hire_date','入职日期'],['probation_end','试用结束'],['regular_date','转正日期'],
                ['planned_leave','预计离职'],['leave_date','实际离职'],['contract_start','合同开始'],['contract_end','合同结束']].map(([key,label])=>({key,label}))];}
        },
        async mounted(){
            const theme = localStorage.getItem('theme');
            if (theme==='dark') document.documentElement.classList.add('dark');
            if (boot.ready) {
                try { this.settings=await this.api('settings'); await this.refresh(); }
                catch(error){this.error=error.message;}
            }
        },
        methods:{
            endpoint(action){return 'index.php?mod=hr&action='+encodeURIComponent(action);},
            async api(action,data={},write=false){
                const body=data instanceof FormData?data:new URLSearchParams(data);
                if(write)body.set('csrf',boot.csrf);
                const response=await fetch(this.endpoint(action)+(write?'':'&'+body),{
                    method:write?'POST':'GET',credentials:'same-origin',cache:'no-store',body:write?body:undefined
                });
                let result;
                try{result=await response.json();}catch{throw new Error('服务响应异常，请检查登录状态');}
                if(!response.ok || !result.success)throw new Error(result.msg || '操作失败');
                return result.data;
            },
            async run(task){
                if(this.busy)return;
                this.busy=true;
                try{await task();}
                catch(error){if(error!=='cancel' && error!=='close')ElementPlus.ElMessage.error(error.message || '操作失败');}
                finally{this.busy=false;}
            },
            install(){this.run(async()=>{await this.api('install',{},true);location.reload();});},
            navigate(view){
                if(!views.some(item=>item.key===view))return;
                this.view=view;this.page=1;this.error='';
                const url=new URL(location.href);url.searchParams.set('tab',view);history.replaceState(null,'',url);
                this.refresh();
            },
            filter(){return {...this.filters,page:this.page,start:this.hireRange?.[0] || '',end:this.hireRange?.[1] || ''};},
            applyFilters(){this.page=1;this.refresh();},
            async refresh(){
                if(!boot.ready)return;
                const serial=++this.serial;
                this.loading=true;this.error='';
                try{
                    if(['overview','reports'].includes(this.view)){
                        const result=await this.api('dashboard',{month:this.month});
                        if(serial===this.serial)this.dashboard=result;
                    }else if(this.view==='settings'){
                        const result=await this.api('settings');
                        if(serial===this.serial)this.settings=result;
                    }else{
                        const result=await this.api(this.view==='changes'?'changes':'list',this.filter());
                        if(serial===this.serial){this.rows=result.rows;this.total=result.total;}
                    }
                }catch(error){if(serial===this.serial)this.error=error.message;}
                finally{if(serial===this.serial)this.loading=false;}
            },
            async showEmployee(id,tab='profile'){
                const serial=++this.detailSerial;
                try{
                    const detail=await this.api('detail',{id});
                    if(serial!==this.detailSerial)return;
                    this.detail=detail;this.detailTab=tab;this.detailVisible=true;this.showArchived=false;
                }catch(error){ElementPlus.ElMessage.error(error.message);}
            },
            async reloadDetail(){
                if(this.detail)this.detail=await this.api('detail',{id:this.detail.employee.id});
                await this.refresh();
            },
            async editEmployee(id){
                try{
                    if(id){
                        const detail=await this.api('detail',{id});
                        this.form=copy(detail.employee);this.form.uid=this.form.uid?String(this.form.uid):'';
                        this.userOptions=detail.employee.uid?[{uid:detail.employee.uid,username:detail.username}]:[];
                    }else{
                        this.form={id:0,employee_no:'',name:'',uid:'',department:'',position:'',manager:'',location:'',phone:'',
                            employment_type:this.settings.types[0] || '',status:'trial',hire_date:boot.today,probation_end:'',
                            contract_type:'',contract_start:'',contract_end:'',profile:{avatar_id:''}};
                        for(const field of profileFields)this.form.profile[field.key]='';
                        this.userOptions=[];
                    }
                    this.employeeVisible=true;
                }catch(error){ElementPlus.ElMessage.error(error.message);}
            },
            saveEmployee(){this.run(async()=>{
                const result=await this.api('save',{...this.form,uid:this.form.uid || '0',
                    probation_end:this.form.probation_end || '',contract_start:this.form.contract_start || '',contract_end:this.form.contract_end || '',
                    profile:JSON.stringify({...this.form.profile,birthday:this.form.profile.birthday || ''})},true);
                this.employeeVisible=false;await this.refresh();await this.showEmployee(result.id);
                ElementPlus.ElMessage.success('员工档案已保存');
            });},
            async searchUsers(q){
                const serial=++this.userSerial;
                try{const users=await this.api('users',{q});if(serial===this.userSerial)this.userOptions=users;}
                catch(error){ElementPlus.ElMessage.error(error.message);}
            },
            editSalary(){
                const latest=this.detail.salaries[0] || {};
                this.salaryForm={employee_id:this.detail.employee.id,version:this.detail.employee.version,
                    effective_date:boot.today,base:latest.base || '0.00',probation:latest.probation || '0.00',
                    position:latest.position || '0.00',allowance:latest.allowance || '0.00',reason:''};
                this.salaryVisible=true;
            },
            saveSalary(){this.run(async()=>{
                await this.api('salary',this.salaryForm,true);this.salaryVisible=false;await this.reloadDetail();
                ElementPlus.ElMessage.success('薪酬标准已保存');
            });},
            editChange(operation){
                this.changeForm={id:this.detail.employee.id,version:this.detail.employee.version,operation,date:boot.today,
                    reason:'',probation_end:'',handover:false,assets_returned:false,salary_checked:false};
                this.changeVisible=true;
            },
            saveChange(){this.run(async()=>{
                const data={...this.changeForm,probation_end:this.changeForm.probation_end || ''};
                for(const key of ['handover','assets_returned','salary_checked'])data[key]=data[key]?'1':'0';
                await this.api('change',data,true);this.changeVisible=false;await this.reloadDetail();
                ElementPlus.ElMessage.success('人事变动已登记');
            });},
            uploadAttachment(event){
                const file=event.target.files[0];event.target.value='';
                if(!file)return;
                this.run(async()=>{
                    const data=new FormData();data.set('file',file);data.set('employee_id',this.detail.employee.id);data.set('category',this.uploadCategory);
                    await this.api('upload',data,true);await this.reloadDetail();ElementPlus.ElMessage.success('资料已上传');
                });
            },
            selectAttachment(){this.$refs.attachmentInput.click();},
            removeCategory(row){this.settings.documents.splice(this.settings.documents.indexOf(row),1);},
            attachmentUrl(id,action='download'){return this.endpoint(action)+'&id='+encodeURIComponent(id);},
            editReview(row){this.reviewForm={id:row.id,review_status:row.review_status,note:row.note};this.reviewVisible=true;},
            saveReview(){this.run(async()=>{await this.api('review',this.reviewForm,true);this.reviewVisible=false;await this.reloadDetail();});},
            archiveAttachment(row){this.run(async()=>{
                await ElementPlus.ElMessageBox.confirm('归档后该资料保留在历史资料中。','归档资料',{confirmButtonText:'归档',cancelButtonText:'取消'});
                await this.api('archive',{id:row.id},true);await this.reloadDetail();
            });},
            setAvatar(id){this.run(async()=>{
                const employee=this.detail.employee;
                await this.api('save',{...employee,uid:employee.uid || '0',profile:JSON.stringify({...employee.profile,avatar_id:String(id)})},true);
                await this.reloadDetail();
            });},
            saveSettings(){this.run(async()=>{
                this.settings=await this.api('saveSettings',{settings:JSON.stringify(this.settings)},true);
                ElementPlus.ElMessage.success('人事设置已保存');
            });},
            exportEmployees(){this.run(async()=>{
                const response=await fetch(this.endpoint('export'),{method:'POST',credentials:'same-origin',
                    body:new URLSearchParams({...this.filter(),csrf:boot.csrf})});
                if(!response.ok){const result=await response.json();throw new Error(result.msg || '导出失败');}
                const url=URL.createObjectURL(await response.blob());const link=document.createElement('a');
                link.href=url;link.download='employees-'+boot.today+'.csv';document.body.appendChild(link);link.click();link.remove();
                setTimeout(()=>URL.revokeObjectURL(url),1000);
            });},
            distribution(data){return Object.entries(data || {}).map(([name,count])=>({name,count}));},
            statusColor(status){return {trial:'warning',active:'success',leaving:'danger',left:'info'}[status];},
            timestamp(value){return Number(value)?new Date(Number(value)*1000).toLocaleString('zh-CN',{hour12:false}):'-';},
            payrollUrl(id){return 'index.php?mod=finance&area=earnings&tab=payroll&employee_id='+encodeURIComponent(id);},
            logSummary(log){
                let after={},before={};
                try{after=JSON.parse(log.after_json || '{}');before=JSON.parse(log.before_json || '{}');}catch{return '';}
                if(after.reason)return after.reason+(after.checklist?' · '+['handover','assets_returned','salary_checked'].map((key,index)=>['工作交接','物品归还','工资核对'][index]+(after.checklist[key]?'已完成':'未完成')).join('；'):'');
                if(after.filename)return after.filename;
                if(after.note)return after.note;
                if(log.action==='update')return [...editFields,{key:'employment_type',label:'用工类型'}].filter(field=>after[field.key]!==undefined && after[field.key]!==before[field.key]).map(field=>field.label+'：'+(before[field.key] || '未填写')+' → '+after[field.key]).join('；') || '员工档案已更新';
                return after.attachment_id?'附件 #'+after.attachment_id:'';
            },
            metricClick(key){
                if(key==='headcount'){this.filters.status='';this.navigate('employees');}
                else if(['trial','leaving','left'].includes(key)){this.filters.status=key;this.navigate('employees');}
                else if(key==='missing')this.navigate('documents');
                else if(key==='contracts')this.navigate('contracts');
                else if(key==='joined'){this.hireRange=[this.month+'-01',this.month+'-31'];this.hireRange[1]=new Date(Number(this.month.slice(0,4)),Number(this.month.slice(5,7)),0).toLocaleDateString('sv-SE');this.navigate('employees');}
                else this.navigate('changes');
            }
        }
    });
    app.use(ElementPlus,{locale:ElementPlusLocaleZhCn});
    for(const [key,component] of Object.entries(ElementPlusIconsVue))app.component(key,component);
    app.mount('#hr-app');
})();
