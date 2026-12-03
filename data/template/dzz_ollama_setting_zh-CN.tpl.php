<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:8:{s:52:"D:\code\FilePress\/./dzz/ollama/template/setting.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:80:"D:\code\FilePress\/./core/template/default/common/container/pc/header_return.htm";i:1795747101;s:68:"D:\code\FilePress\/./dzz/ollama/template/components/setting/left.htm";i:1795747102;s:73:"D:\code\FilePress\/./dzz/ollama/template/components/setting/secretkey.htm";i:1795747102;s:67:"D:\code\FilePress\/./dzz/ollama/template/components/setting/tag.htm";i:1795747102;s:0:"";b:0;}*/?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo CHARSET;?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<title><?php if(!empty($navtitle)) { ?><?php echo $navtitle;?> - <?php } ?><?php echo $_G['setting']['sitename'];?> </title>
<meta name="keywords" content="<?php if(!empty($_G['setting']['metakeywords'])) { echo htmlspecialchars($_G['setting']['metakeywords']); } ?>" />
<meta name="description" content="<?php if(!empty($_G['setting']['metadescription'])) { echo htmlspecialchars($_G['setting']['metadescription']); ?> <?php } ?>" />
<meta name="generator" content="oaooa" />
<meta name="author" content="oaooa" />
<meta name="copyright" content="2012-<?php echo dgmdate(TIMESTAMP,'Y-m-d');?> www.oaooa.com" />
<meta name="MSSmartTagsPreventParsing" content="True" />
<meta http-equiv="MSThemeCompatible" content="Yes" />
<meta name="renderer" content="webkit">
<base href="<?php echo $_G['siteurl'];?>" />

<link rel="stylesheet" href="static/element/Element-Plus/ElementPlus.css?<?php echo VERHASH;?>">
<link rel="stylesheet" href="static/scss/common.css?<?php echo VERHASH;?>">

<script type="text/javascript" src="static/vue/vue@3/vue.prod.js?<?php echo VERHASH;?>" ></script>

<script type="text/javascript" src="static/element/Element-Plus/ElementPlus.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/element/Element-Plus/zhCn.js?<?php echo VERHASH;?>" ></script>
<?php if($_G['language_list'][$_G['language']] && ($elementflag=$_G['language_list'][$_G['language']]['elementflag'])) { ?>
<script type="text/javascript" src="static/element/Element-Plus/locale/<?php echo $elementflag;?>.js?<?php echo VERHASH;?>" ></script>
<?php } ?>
<script type="text/javascript" src="static/js/qs.min.js?<?php echo VERHASH;?>" ></script>

<script type="text/javascript" src="static/element/Element-Plus/index.iife.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/axios/axios.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_ollama_setting_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/vue_components/international/pc/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript">var DZZSCRIPT='<?php echo DZZSCRIPT;?>',moreLanguageState='<?php echo $_G['moreLanguageState'];?>',language_list=<?php echo json_encode($_G['language_list'])?>,LANG='<?php echo $_G['language'];?>', STATICURL = 'static/', IMGDIR = '<?php echo $_G['setting']['imgdir'];?>', VERHASH = '<?php echo VERHASH;?>', charset = '<?php echo CHARSET;?>', dzz_uid = '<?php echo $_G['uid'];?>', cookiepre = '<?php echo $_G['config']['cookie']['cookiepre'];?>', cookiedomain = '<?php echo $_G['config']['cookie']['cookiedomain'];?>', cookiepath = '<?php echo $_G['config']['cookie']['cookiepath'];?>',attackevasive = '<?php echo $_G['config']['security']['attackevasive'];?>', disallowfloat = '<?php echo $_G['setting']['disallowfloat'];?>',  REPORTURL = '<?php echo $_G['currenturl_encode'];?>', SITEURL = '<?php echo $_G['siteurl'];?>', JSPATH = '<?php echo $_G['setting']['jspath'];?>',MOD_PATH='<?php echo MOD_PATH;?>',APP_URL='<?php echo MOD_URL;?>',MOD_URL='<?php echo MOD_URL;?>';axios.defaults.headers.post['X-Requested-With'] = 'XMLHttpRequest';axios.interceptors.request.use(function(config){if(config.method === 'post'&&config.url.indexOf('notqs')==-1){config.data = Qs.stringify(config.data);}return config;});</script>
<script>
// http response 拦截器
axios.interceptors.request.use(function (config) {
// 在发送请求之前做些什么
    if(!config.data){
config.headers['X-Requested-With']='XMLHttpRequest';
}
return config;
 }, function (error) {
// 对请求错误做些什么
return Promise.reject(error);
});
axios.interceptors.response.use(response => {
//拦截响应，做统一处理
if(response.data){
var referer = encodeURIComponent(window.location.href);
if(response.data.isuser){
window.location.href = 'user.php?mod=login&referer='+referer;
}else if(response.data.loginstatus == 0){
window.location.href = 'admin.php?mod=login&referer='+referer;
}
}
return response
});
</script>


<link rel="stylesheet" href="static/scss/default/index.css?<?php echo VERHASH;?>">
<link rel="stylesheet" href="<?php echo MOD_PATH;?>/assets/css/setting.css?<?php echo VERHASH;?>">
<script type="text/javascript" src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container class="page-main">
<el-header style="padding: 0;"><el-header class="page-header"  height="60px">
    <div class="h-left">
        <el-link :underline="false" href="index.php?mod=manage" style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon></el-link>
        <el-link :underline="false" href="index.php?mod=manage"  style="color:var(--el-text-color-primary);font-size:var(--el-font-size-large)"><?php echo $appname?$appname:lang('appname')?></el-link>
    </div>
    <div class="h-right"> 
        <el-tooltip content="切换页面配色" placement="bottom">
            <el-button 
                text 
                :icon="DocumentThemeColor=='light'?'Sunny':'Moon'" 
                style="font-size: var(--el-font-size-extra-large);" 
                circle  
                size="large"
                @click="DocumentThemeChange">
            </el-button>
        </el-tooltip>
        <international current="<?php echo $_G['language'];?>"></international>
        <comavatar
            :level="parseInt(<?php echo $_G['pichomelevel'];?>)"
            iscollect="<?php if(defined('PICHOME_LIENCE') && (!$_G['config']['pichomeclosecollect'] || $_G['adminid'])) { } ?>"
            :adminid="parseInt(<?php echo $_G['adminid'];?>)"
            PICHOME_LIENCE="<?php if(defined('PICHOME_LIENCE')) { } ?>"
            :uid="parseInt(<?php echo $_G['uid'];?>)"
            upgrade="<?php if($_G['setting']['upgrade']) { } ?>"
            version="<?php echo $_G['setting']['version'];?>"
            formhash="<?php echo FORMHASH;?>"
            :isrefresh="true">
            <el-avatar size="40">
                <?php echo avatar_block($_G['uid']);?>            </el-avatar>
        </comavatar>
    </div>
</el-header></el-header>
<el-container>
  	<el-aside width="200px" class="page-left"><el-menu :default-active="leftactive" style="border: 0;" @select="LeftSelect">
    <el-menu-item index="secretkey">
        <span>基本设置</span>
    </el-menu-item>
    <el-menu-item index="tag">
        <span>标签Prompt</span>
    </el-menu-item>
    <el-menu-item index="desc">
        <span>描述Prompt</span>
    </el-menu-item>
    <el-menu-item index="filename">
        <span>文件名Prompt</span>
    </el-menu-item>
</el-menu>
</el-aside>
<el-main>
<el-scrollbar ref="scrollbarRef">
<div v-show="leftactive == 'secretkey'"><div class="content" v-loading="btnloading">
    <el-form :model="secretkeyruleForm" :rules="secretkeyrules" ref="fsecretkeyruleForm" label-width="120px" label-suffix="：">
        <el-form-item label="API地址" prop="apiurl">
            <el-input class="maxWidth" v-model.trim="secretkeyruleForm.apiurl"></el-input>
            <el-text type="info" class="tipTxt" size="small" style="margin-bottom: 0">ollama api地址,默认为http://localhost:11434/</el-text>
        </el-form-item>

        <el-form-item label="APIKEY" prop="apikey">
            <el-input class="maxWidth" v-model.trim="secretkeyruleForm.apikey"></el-input>
            <el-text type="info" class="tipTxt" size="small" style="margin-bottom: 0">apikey,ollama没有开启密钥，这里留空</el-text>
        </el-form-item>
        <el-form-item label="图片理解模型'">

            <el-select v-model="secretkeyruleForm.chatModel">

                <el-option v-for="item2 in models" :key="item2" :label="item2" :value="item2"></el-option>
            </el-select>
            <el-text type="info" class="tipTxt" size="small" style="margin-bottom: 0">图片理解模型</el-text>
        </el-form-item>
        <el-form-item label="状态">
            <el-switch
                v-model="secretkeyruleForm.status"
                active-text="启用"
                inactive-text="关闭"
                :active-value="1"
                :inactive-value="0"
            ></el-switch>
            <el-text type="info" class="tipTxt" size="small" style="margin-bottom: 0">开启后，系统中能够使用AI标签，AI描述功能，密钥信息填写后可以开启</el-text>
        </el-form-item>
        <el-form-item>
            <el-button type="primary" @click="secretkeySubmit">保存</el-button>
        </el-form-item>
    </el-form>
</div>
<script>
    let secretkeyMixin = {
        data() {
return {
secretkeyruleForm: {
apiurl:"<?php echo $setting['apiurl'];?>",
apikey:"<?php echo $setting['apikey'];?>",
                    chatModel:"<?php echo $setting['chatModel'];?>",
status:<?php echo $setting['status'];?>
},
secretkeyrules: {
apiurl: [
{ required: true, message: '必填项不能为空', trigger: 'blur' }
]


},
}
},
        methods: {
secretkeySubmit(){
var self = this;
self.$refs.fsecretkeyruleForm.validate(async function(valid){
if (valid) {
var params = {
'settingsumbit':true,
'formhash':'<?php echo FORMHASH;?>',
'apiurl':self.secretkeyruleForm.apiurl,
'apikey':self.secretkeyruleForm.apikey,
'chatModel':self.secretkeyruleForm.chatModel,
'status':self.secretkeyruleForm.status,
};

self.btnloading = true;
const {data: res} = await axios.post('<?php echo MOD_URL;?>&op=setting',params);
if(res.success){
 self.$message({
 	message: '保存成功',
 	type: 'success'
 });
window.location.reload();
}else{
self.btnloading = false;
self.$message.error(res.msg || '提交失败');
}
    
} else {
self.$message.error('验证失败');
self.btnloading = false;
return false;
}
});
}
},
    }
</script></div>
<div  v-show="leftactive != 'secretkey'"><el-text type="info" tag="p" class="tipTxt" size="small">注：排序第一个的Prompt为默认Prompt，如果开启自动获取，会自动使用第一个Prompt</el-text>
<div class="tipTxt" style="display:inline-block;cursor: pointer;vertical-align: text-top"  @click="fold()" title="fold_tips">
    <template v-if="!isDragging">
        <el-icon><Reading /></el-icon>  <el-text>点击折叠所有</el-text>
    </template>
    <template v-else>
            <el-icon><Notebook /></el-icon>  <el-text>点击展开所有</el-text>
    </template>
</div>
<ul class="prompt-ul">
    <li class="prompt-li" v-for="(item,key) in PromptData" v-loading="item.loading" :key="item.id">
        <div class="dzz-move">
            <el-icon><Rank /></el-icon>
        </div>
        <div class="input-box">
            <el-form :model="tagForm" :rules="tagrules" ref="tagruleForm" label-width="120px" label-suffix="：">
                <el-form-item label="名称">
                    <el-input style="width: 100%;" v-model.trim="item.name"></el-input>
                </el-form-item>

                <template v-for="(item1,key1) in item.prompts">
                    <el-form-item :label="key1==0?'识图模型':'优化模型'">

                        <el-select v-model="item1.model">
                            <el-option v-if="key1>0" label="无" value=""></el-option>
                            <el-option v-for="item2 in models" :key="item2" :label="item2" :value="item2"></el-option>
                        </el-select>
                        <template v-if="key1==0" >
                            <el-text type="info" class="tipTxt" size="small" style="margin-bottom:0">识图模型必选,请选择支持识图功能的模型</el-text>
                        </template>
                        <template v-else>
                            <el-text type="info" class="tipTxt" size="small" style="margin-bottom:0">优化模型,请选择语言模型；可选，留空不使用优化模型</el-text>
                        </template>

                    </el-form-item>
                    <el-form-item :label="key1==0?'识图提示词':'优化提示词'">
                        <el-input
                                style="width: 100%;"
                                type="textarea"
                                :autosize="{ minRows: 3}"
                                v-model.trim="item1.prompt"></el-input>
                    </el-form-item>

                </template>
            </el-form>
        </div>
        <div class="operation">
            <el-switch
                v-model="item.status"
                :active-value="1"
                :inactive-value="0"
                @change="PromptDefault(key)"
            ></el-switch>
            <el-button type="primary" size="small" style="margin-left: 12px;" @click="PromptSave(key)">保存</el-button>
            <template v-if="item.type == 'new'">
                <el-button type="danger" size="small" @click="PromptDelete(key)">删除</el-button>
            </template>
            <template v-else>
                <el-popconfirm title="此操作无法恢复，确定删除？" width="300" @confirm="PromptDelete(key)">
                    <template #reference>
                        <el-button size="small" type="danger">删除</el-button>
                    </template>
                  </el-popconfirm>
            </template>
            
        </div>
    </li>

</ul>
<div class="Prompt-add">
    <el-button type="primary" size="large"  @click="PromptAdd()">
        <el-icon><Plus /></el-icon>
        添加
    </el-button>
</div>
<script>
    const PromptOtherMixin = {
        data(){
            return {
                PromptData:[],

                isDragging:false
            }
        },
        methods: {
            async PromptAdd(data){
                let self=this;
                if(!data){
                    let cate = 0;
                    switch (this.leftactive) {
                        case 'tag':
                            cate = 1;
                        break;
                        case 'desc':
                            cate = 2;
                        break;
                        case 'filename':
                            cate = 0;
                        break;
                    }
                    this.PromptData.push({
                        id:new Date().getTime(),
                        cate:cate,
                        name:'',
                        prompt:'',
                        prompts:[
                            {
                                model:'',
                                prompt:''
                            },
                            {
                                model:'',
                                prompt:''
                            }
                        ],
                        isdefault:0,
                        status:1,
                        type:'new',
                        loading:false
                    })
                    return false;
                }
                let params = {
                    name:data.name,
                    prompts:data.prompts,
                    cate:data.cate,
                    status:1
                };
                data.loading = true;
                const {data: res} = await axios.post('<?php echo MOD_URL;?>&op=setting&do=addPrompt',params); 
                data.loading = false;
                if(res.success){
                    data.id = res.id;
                    data.type = '';
                }else{
                    self.$message({
                        type:'error',
                        message:res.error || '修改失败'
                    })
                }
            },
            async PromptSave(index){

                let self = this;
                let curr = this.PromptData[index];
                if(curr.type == 'new'){
                    this.PromptAdd(curr);
                    return false;
                }
                let params = {
                    id:curr.id,
                    name:curr.name,
                    prompts:curr.prompts,
                };
                const {data: res} = await axios.post('<?php echo MOD_URL;?>&op=setting&do=editPrompt',params); 
                if(res.success){
                    self.$message({
                        type:'success',
                        message:'修改成功'
                    })
                }else{
                    self.$message({
                        type:'error',
                        message:res.error || '修改失败'
                    })
                }
            },
            PromptSortable(){//排序
var _this = this;
var tbody = document.querySelector('.prompt-ul');
Sortable.create(tbody, {
draggable: ".prompt-li",
                    handle: ".dzz-move",
                    filter: ".Prompt-add",
                    animation: 500,

onUpdate ({ newIndex, oldIndex }) {//列表内元素顺序更新的时候触发
var currRow = _this.PromptData.splice(oldIndex, 1)[0];
_this.PromptData.splice(newIndex, 0, currRow);
                        _this.PromptSortableSave();
}
});
},
            async PromptSortableSave(){
                let ids = [];
                this.PromptData.forEach(function(item,index){
                    ids.push(item.id);
                })
                const {data: res} = await axios.post('<?php echo MOD_URL;?>&op=setting&do=sortPrompt',{
                    ids:ids.join(',')
                }); 
            },
            async PromptDelete(index){
                let self = this;
                let curr = this.PromptData[index];
                if(curr.type == 'new'){
                    this.PromptData.splice(index,1);
                    return false;
                }
                let params = {
                    id:curr.id,
                }
                curr.loading = true;
                const {data: res} = await axios.post('<?php echo MOD_URL;?>&op=setting&do=delPrompt',params); 
                if(res.success){
                    this.PromptData.splice(index,1);
                }else{
                    self.$message({
                        type:'error',
                        message:res.error || '删除失败'
                    })
                }
            },
            async PromptGet(){
                let self = this;
                let cate = 0;
                switch (this.leftactive) {
                    case 'tag':
                        cate = 1;
                    break;
                    case 'desc':
                        cate = 2;
                    break;
                    case 'filename':
                        cate = 0;
                    break;
                }
                this.PromptData = [];
                const {data: res} = await axios.post('<?php echo MOD_URL;?>&op=setting&do=getPromptByCate',{
                    cate:cate
                }); 
                if(res.success){
                    if(res.data && res.data.length){
                        for (let index = 0; index < res.data.length; index++) {
                            const element = res.data[index];
                            this.PromptData.push({
                                id:element.id,
                                cate:element.cate,
                                name:element.name,

                                prompts:element.prompts,
                                isdefault:parseInt(element.isdefault),
                                status:parseInt(element.status),
                                type:'',
                                loading:false
                            })
                        }
                    }
                }
                
            },
            async PromptDefault(index){
                let curr = this.PromptData[index];
                const {data: res} = await axios.post('<?php echo MOD_URL;?>&op=setting&do=setStatus',{
                    id:curr.id,
                    status:curr.status
                }); 
                
            },
            fold(){
                if(this.isDragging){
                    let divs=document.querySelectorAll('.prompt-li');
                    for(let i in divs){
                        try{divs[i].classList.remove('dragging')}catch(e){}
                    }
                    this.isDragging = false;
                }else{
                    let divs=document.querySelectorAll('.prompt-li');
                    for(let i in divs){
                        try{divs[i].classList.add('dragging')}catch(e){}
                    }
                    this.isDragging = true;
                }
            }
        }
    }
</script></div>
</el-scrollbar>
</el-main>
</el-container>
</el-container>
</div>
<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
const dzzoffice = createApp({
data() {
return {
leftactive:'secretkey',
DocumentThemeColor:'',
btnloading:false,
models: <?php echo $models?json_encode($models,true):'[]'?>,
}
},
watch:{
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true,
// immediate:true
}
},
mixins:[secretkeyMixin,PromptOtherMixin],
created() {
 //主题颜色
 let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}

},
methods: {
LeftSelect(value){
if(this.leftactive == value)return false;
this.leftactive = value;
if(value != 'secretkey'){
this.PromptGet();
this.PromptSortable();
}
},
DocumentThemeChange(){
if(this.DocumentThemeColor=='light'){
this.DocumentThemeColor='dark';
localStorage.setItem('theme','dark');
}else{
this.DocumentThemeColor='light';
localStorage.setItem('theme','light');
}

},
},
mounted() {}
});
dzzoffice.use(ElementPlus, {
locale: <?php echo $_G['language_list'][$_G['language']]['elementflagCamel'];?>,
});
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice.component(key, component)
}
dzzoffice.component('comavatar', comavatar);
dzzoffice.component('international',international);
// 屏蔽警告信息
dzzoffice.config.warnHandler = function(){return null};
dzzoffice.mount('#dzzoffice');
</script>