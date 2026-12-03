<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:55:"D:\code\FilePress\/./dzz/manage/template/page/index.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:61:"D:\code\FilePress\/./dzz/manage/template/componets/header.htm";i:1795747102;s:61:"D:\code\FilePress\/./dzz/manage/template/componets/footer.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_manage_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/assets/index.css?<?php echo VERHASH;?>">
<style>


</style></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container class="page-main">
        <el-header class="page-header"  height="60px">
<a  href="<?php echo $_G['siteurl'];?>" class="h-left" style="text-decoration: none;margin-right: 20px;">
<el-image class="logo" src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" title="<?php echo $_G['setting']['sitename'];?>" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<el-text class="sitename" tag="b" size="large" style="color:var(--el-text-color-primary);white-space: nowrap;">管理中心</el-text>
</a>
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
<el-avatar size="40"><?php echo avatar_block($_G['uid']);?></el-avatar>
</comavatar>
</div>
</el-header><el-main style="padding: 0">
            <el-scrollbar ref="scrollbar" >
                <div class="container" >
                    <div class="container-piece">
                        <p class="title">
                            <el-text tag="b" size="large" style="color: var(--el-text-color-primary);">系统信息</el-text>
                        </p>
                        <el-row :gutter="20">
                            <el-col :lg="6" :md="8" :sm="12" :xs="24">
                                <el-card shadow="never" class="system-card">
                                    <template #header>
                                        <div class="card-header">
                                            <span>版本信息：</span>
                                        </div>
                                        </template>
                                        <p class="card__center">{{formdata.versions}}</p>
                                        <p style="text-align: center"><?php echo $version;?></p>
                                        <p class="card__footer" v-if="upgrade">
                                        <el-link type="primary" :underline="false" href="admin.php?mod=system#/systemupgrade">有新版本可更新，请点击升级</el-link>
                                        </p>
                                </el-card>
                            </el-col>
                            <el-col :lg="6" :md="8" :sm="12" :xs="24">
                                <el-card shadow="never" class="system-card">
                                    <template #header>
                                        <div class="card-header">
                                          <span>授权用户数：</span>
                                        </div>
                                      </template>
                                      <p class="card__center">{{formdata.num}}</p>
                                      <p class="card__footer">
                                        <el-link type="primary" :href="'https://oaooa.com/index.php?mod=member&op=buy&id=1&mcode='+formdata.code" target="_blank" :underline="false">
                                            增购用户</el-link>
                                      </p>
                                </el-card>
                            </el-col>
                            <el-col :lg="6" :md="8" :sm="12" :xs="24">
                                <el-card shadow="never" class="system-card">
                                    <template #header>
                                        <div class="card-header">
                                          <span>机器识别码：</span>
                                        </div>
                                      </template>
                                      <p class="card__center" style="text-align: left;position: relative;padding-right: 26px;">
                                        <template v-if="isview">
                                            {{formdata.code}}
                                        </template>
                                        <template v-else>
                                            ***************
                                        </template>
                                        <el-icon style="cursor: pointer;position: absolute;right: 0;top: 4.6px;" @click="isview=!isview">
                                            <template v-if="isview">
                                                <svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 36C35.0457 36 44 24 44 24C44 24 35.0457 12 24 12C12.9543 12 4 24 4 24C4 24 12.9543 36 24 36Z" fill="none" stroke="#333" stroke-width="4" stroke-linejoin="round"/><path d="M24 29C26.7614 29 29 26.7614 29 24C29 21.2386 26.7614 19 24 19C21.2386 19 19 21.2386 19 24C19 26.7614 21.2386 29 24 29Z" fill="none" stroke="#333" stroke-width="4" stroke-linejoin="round"/></svg>
                                            </template>
                                            <template v-else>
                                                <svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 16C6.63472 17.2193 7.59646 18.3504 8.82276 19.3554C12.261 22.1733 17.779 24 24 24C30.221 24 35.739 22.1733 39.1772 19.3554C40.4035 18.3504 41.3653 17.2193 42 16" stroke="#333" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M28.9775 24L31.048 31.7274" stroke="#333" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M37.3535 21.3536L43.0103 27.0104" stroke="#333" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.00004 27.0103L10.6569 21.3534" stroke="#333" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.9278 31.7276L18.9983 24.0001" stroke="#333" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </template>
                                            

                                        </el-icon>
                                        </p>
                                      <p class="card__footer">
                                        <el-link type="primary" :underline="false" @click="handleCopyCode">复制识别码</el-link>
                                      </p>
                                </el-card>
                            </el-col>
                            <el-col :lg="6" :md="8" :sm="12" :xs="24">
                                <el-card shadow="never" class="system-card">
                                    <template #header>
                                        <div class="card-header">
                                          <span>授权时间：</span>
                                        </div>
                                    </template>
                                    <el-text tag="p" class="card__center" truncated>{{formdata.time}}</el-text>
                                    <p class="card__footer">
                                        <el-link type="primary" :underline="false" @click="dialogVisible = true;">
                                            在线获取授权</el-link>
                                        <el-link type="success" class="card__upload" style="margin-left: 8px;" :underline="false">
                                            上传授权文件
                                            <el-upload
                                            class="upload"
                                            :show-file-list="false"
                                            accept=".lic"
                                            action="<?php echo MOD_URL;?>&do=authorize&operation=upload"
                                            :on-success="handleUploadSuccess">
                                            <el-button type="success" ><el-icon><Upload /></el-icon>上传授权文件</el-button>
                                        </el-upload>
                                        </el-link>
                                    </p>
                                </el-card>
                            </el-col>
                        </el-row>
                    </div>
                    <div class="container-piece" v-for="nav in lists">
                        <p class="title">
                            <el-text tag="b" size="large" style="color: var(--el-text-color-primary);">{{nav.title}}</el-text>
                        </p>
                        <el-row :gutter="20">
                            <template v-for="item in nav.lists">
                                <el-col class="content-li" :lg="6" :md="8" :sm="12" :xs="24">
                                    <el-card :key="i"  shadow="hover">
                                        <el-link  :underline="false" :href="item.url">
                                            <div class="item">
                                                <el-image
                                                :src="item.img" 
                                                fit="contain">
                                                <template #error><div class="el-image__placeholder"></div></template>
                                            </el-image>
                                                <el-text tag="h3" class="title" >{{item.name}}</el-text>
                                                <el-text tag="p" type="info"   class="desc is-line-clamp" line-clamp="2">{{item.desc}}</el-text>
                                            </div>
                                        </el-link>
                                    </el-card>
                                </el-col>
                            </template>
                            
                        </el-row>
                    </div>
                    <div class="page-footer" >
    <el-text tag="p" style="display: flex;align-items: center;justify-content: center;"> Powered By&nbsp;<el-link href="https://www.oaooa.com" target="_blank" >FilePress</el-link>&nbsp;<?php echo $version_name;?> <?php echo $version;?></el-text>
    <el-text v-if="'<?php echo $_G['setting']['sitebeiantxt'];?>' || '<?php echo $_G['setting']['sitebeian'];?>'" tag="p" style="display: flex;align-items: center;justify-content: center;margin-top: 10px;"><?php echo $_G['setting']['sitebeiantxt'];?> <el-link href="https://beian.miit.gov.cn/" target="_blank"><?php echo $_G['setting']['sitebeian'];?></el-link></el-text>
</div>                </div>

            </el-scrollbar>
</el-main>

</el-container>
    <el-dialog
v-model="dialogVisible"
custom-class="register-dialog"
:show-close="false"
@closed="registerdialogClose"
width="410px">
<div class="main-title">输入<a href="https://oaooa.com/member" target="_blank">欧奥官网用户中心</a>的账号密码</div>
<div class="sub-title">验证后自动更新授权文件</div>
<el-form :model="registerform" @submit.native.prevent style="width: 350px;margin: 0 auto;padding-top: 30px;" :rules="rules" ref="ruleForm">
<el-form-item label="" prop="username">
<el-input v-model="registerform.username" type="text" placeholder="欧奥用户中心账号"></el-input>
</el-form-item>
<el-form-item label="" prop="password">
<el-input v-model="registerform.password" type="password" placeholder="欧奥用户中心密码" autocomplete="new-password"></el-input>
</el-form-item>
<el-form-item style="margin: 0;">
<el-button type="primary" native-type="submit" style="width: 100%;" @click="registerSubmit()">提交获取</el-button>
</el-form-item>
</el-form>
<a class="tip" href="https://oaooa.com/user.php?mod=login&amp;op=logging&amp;action=lostpasswd" target="_blank">如忘记密码可在欧奥用户中心使用找回密码</a>
</el-dialog>
</div>

<script type="text/javascript">
    function CopyTxt(item,text){
var input = document.createElement('input'); input.setAttribute('id', 'copyInput');
input.setAttribute('value', text);
document.getElementsByTagName('body')[0].appendChild(input);
document.getElementById('copyInput').select();
document.execCommand('copy')
item.$message({
  message: '成功复制到剪切板',
  type: 'success'
});
document.getElementById('copyInput').remove();
};
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
const dzzoffice = createApp({
data() {
return {
DocumentThemeColor:'',
                upgrade:parseInt("<?php echo $_G['setting']['upgrade']?1:0?>"),
                lists:<?php echo $list_json;?>,
                formdata:{
versions:'<?php echo $version_name;?>',//版本信息
num:'<?php echo $limitusernum;?>',//授权用户数
code:'<?php echo $_G['setting']['machinecode'];?>',//机器识别码
time:'<?php echo $authdate;?>',//授权时间
},
                isview:false,
                dialogVisible:false,
registerform:{
username:'',
password:''
},
rules: {
username: [
{ required: true, message: '请输入账号', trigger: 'blur' },
],
password: [
{ required: true, message: '请输入密码', trigger: 'blur' },
],
},
}
},
        mixins:[],
watch:{
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true,
// immediate:true
}


},
created() {
 //主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
           // this.setTime()
},
methods: {
DocumentThemeChange(){
if(this.DocumentThemeColor=='light'){
this.DocumentThemeColor='dark';
localStorage.setItem('theme','dark');
}else{
this.DocumentThemeColor='light';
localStorage.setItem('theme','light');
}
let self=this;

},
            handleCopyCode(){
CopyTxt(this,this.formdata.code);
},
            registerSubmit(){
var self = this;
self.$refs['ruleForm'].validate(async function(valid){
if (valid) {
var res = await axios.post(MOD_URL+'&do=updateauth',{
submit:true,
formhash:'<?php echo FORMHASH;?>',
username:self.registerform.username,
password:self.registerform.password
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
window.location.reload();
}else{
self.$message.error(json.error);
}
self.dialogVisible = false;
} else {
console.log('error submit!!');
return false;
}
});
},
            handleUploadSuccess(response){
var self = this;
if(response.success){
window.location.reload();
}else{
self.$message.error('上传文件失败');
}
},
},
mounted() {
            dzzoffice.WindowThis = this;
        }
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
</script><?php output();?><?php if(debuginfo()) { ?>
<script type="text/javascript">
try{
if(console && console.log){
console.log("Processed in <?php echo $_G['debuginfo']['time'];?> second(s), <?php echo $_G['debuginfo']['queries'];?> queries <?php if($_G['gzipcompress']) { ?>, Gzip On<?php } if(C::memory()->type) { ?>, <?php echo ucwords(C::memory()->type); ?> On<?php } ?>.");
}
}catch(e){}
_notice ={};
_notice.flashStep = 1;
_notice.checkurl = 'user.php?mod=my&op=notification&filter=checknew';
_notice.normalTitle = document.title;
_notice.getNotificationCount = function (){
axios.get(_notice.checkurl).then((json) => {
let sum = parseInt(json.data.sum);
// _notice.showTips(sum);
if (json.data.timeout > 0) window.setTimeout(function(){_notice.getNotificationCount();}, json.data.timeout);
});
}
_notice.showTips = function (sum){
return;
if(sum>0){
//  jQuery('#dzz_notification>span.badge').html(sum).removeClass('hide');
//  jQuery('#dzz_notification>span.dzz').hide();
//_notice.flashTitle();
}else{
//  jQuery('#dzz_notification>span.badge').addClass('hide');
//  jQuery('#dzz_notification>span.dzz').show();
//_notice.flashTitle(1);
}
}
_notice.flashTitle = function (flag){
//仅窗口不在焦点时闪烁title，回到焦点时停止闪烁并将title恢复正常
if(flag || CurrentActive){//当前处于焦点
document.title=_notice.normalTitle;
_notice.flashTitleRun = false;
return;//退出循环
}
_notice.flashTitleRun = true;
_notice.flashStep++;
if (_notice.flashStep==3) {_notice.flashStep=1;}
if (_notice.flashStep==1) {document.title="【您有新的通知】";}
if (_notice.flashStep==2) {document.title="【　　　　　　】";}
setTimeout(function(){_notice.flashTitle();},500);  //循环
}
_notice.getNotificationCount();
</script>
<?php } updatesession();?><?php if(!$_G['setting']['bbclosed']) { if(!isset($_G['cookie']['sendmail'])) { ?>
<script type="text/javascript" src="misc.php?mod=sendmail&rand=<?php echo $_G['timestamp'];?>" ></script>
<?php } } if($_G['uid']) { if(!isset($_G['cookie']['checkupgrade']) || !isset($_G['cookie']['checkauthlic'])) { ?>
 <script type="text/javascript" src="misc.php?mod=upgrade&action=checkupgrade&rand=<?php echo $_G['timestamp'];?>" ></script>
<?php } } if($_G['setting']['statcode']) { ?>
<?php echo $_G['setting']['statcode'];?>
<?php } ?>
</body>
</html>