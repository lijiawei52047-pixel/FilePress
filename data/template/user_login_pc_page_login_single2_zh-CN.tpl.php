<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:5:{s:66:"D:\code\FilePress\/./user/login/template/pc/page/login_single2.htm";i:1797517843;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798516771;s:68:"D:\code\FilePress\/./user/login/template/pc/page/login_copyright.htm";i:1797483314;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<meta name="copyright" content="2012-<?php echo dgmdate(TIMESTAMP,'Y-m-d');?> 未来世界" />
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
<script type="text/javascript" src="./data/template/user_login_pc_page_login_single2_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/pc/assets/login_single2.css?<?php echo VERHASH;?>">
<?php if($_G['setting']['pwdsafety']) { ?> 
<script type="text/javascript" src="user/scripts/md5.js?<?php echo VERHASH;?>"  reload="1"></script> 
<?php } ?> <?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=4">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="dzzoffice">
<div id="wrapper_div" style="width: 100%;height:100%;  position: absolute; top: 0px; left: 0px; margin: 0px; padding: 0px; overflow: hidden;z-index:0;  font-size: 0px; background:<?php echo $_G['setting']['loginset']['bcolor']?$_G['setting']['loginset']['bcolor']:'#76838f';?>;"> 

<img src="<?php echo $_G['setting']['loginset']['img']?$_G['setting']['loginset']['img']:MOD_PATH.'/template/pc/assets/login.jpg';?>" name="imgbg" id="imgbg" style="right: 0px; bottom: 0px; top: 0px; left: 0px; z-index:1;margin:0;padding:0;overflow:hidden; position: absolute;" @load="handleImgLoad(this)">


<iframe v-if="loginset.url"  id="wrapper_frame" name="wrapper_frame" src="<?php echo $_G['setting']['loginset']['url'];?>" frameborder="0" marginheight="0" marginwidth="0" width="100%" height="100%" allowtransparency="true" style="z-index:2;position:absolute;width:100%;height:100%;background:url(dzz/images/b.gif);"></iframe>

</div>
<div class="mainContainer" id="main_message">
<div class="modal-content">
<div class="mask"></div>
<el-tooltip content="切换主题配色" placement="bottom">
            <el-button 
                text 
 class="themebtn"
                :icon="DocumentThemeColor=='light'?'Sunny':'Moon'" 
                style="font-size: var(--el-font-size-extra-large);" 
                circle  
                size="large"
                @click="DocumentThemeChange">
            </el-button>
        </el-tooltip>
 <div class="brand"> <img src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" /> </div>
<div v-if="loginset.subtitle" class="sub-title"><?php echo $_G['setting']['loginset']['subtitle'];?></div>
<el-text v-if="bbclosed" type="error" >站点关闭中，请联系管理员</el-text>
      	
<el-form :model="ruleForm" class="loginForm" :rules="rules" ref="ruleForm" label-width="0" @keydown.enter.prevent="handleSubmit()">

<input type="hidden" name="formhash" value="<?php echo FORMHASH;?>" />
<input type="hidden" v-model="ruleForm.referer" />
<el-form-item  prop="email">
<el-input class="maxWidth" size="large" v-model.trim="ruleForm.email" placeholder="邮箱或用户名"></el-input>

</el-form-item>
<el-form-item  prop="password">
<el-input class="maxWidth" size="large" show-password v-model.trim="ruleForm.password" placeholder="登录密码"></el-input>

</el-form-item>
<el-form-item>
<el-col :span="11" style="text-align:left">
<!--<el-checkbox label="30天内自动登录" v-model="ruleForm.cookietime" value="1" />-->
<el-link type="text"  :underline="false" href="user.php?mod=login&amp;action=lostpasswd<?php echo $referer?'&amp;referer='.urlencode($referer):''?>">忘记密码</el-link>
</el-col>
<el-col :span="2"></el-col>

<el-col v-if="regstatus" :span="11" style="text-align:right"><el-link type="text"  :underline="false" href="user.php?mod=register"><?php echo $_G['setting']['reglinkname'];?></el-link></el-col>

</el-form-item>

<el-form-item style="margin-bottom:0;">
<el-button type="primary" size="large" @click="handleSubmit" style="width:100%">登&nbsp;&nbsp;&nbsp;录</el-button>
</el-form-item>

<div class="third-wrapper"><?php Hook::listen('third_login'); ?></div>
 
</el-form>
<div class="copyright-container"><footer class="page-copyright page-copyright-inverse">
<p>Powered By 未来世界&nbsp;V<?php echo CORE_DISPLAY_VERSION?></p>
<?php if($_G['setting']['sitebeian']) { ?>
<p><a href="https://beian.miit.gov.cn/" target="_blank"><?php echo $_G['setting']['sitebeian'];?></a></p>
<?php } ?>
</footer>
</div>
</div>
</div>

<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
const dzzoffice = createApp({
data() {
let self = this;

return {
DocumentThemeColor:'',
pwdsafety:parseInt("<?php echo $_G['setting']['pwdsafety'];?>"),
regstatus:parseInt("<?php echo $_G['setting']['regstatus'];?>"),
bbclosed:parseInt("<?php echo $_G['setting']['bbclosed'];?>"),
loginset:{
title:"<?php echo $_G['setting']['loginset']['title'];?>",
subtitle:"<?php echo $_G['setting']['loginset']['subtitle'];?>",
url:"<?php echo $_G['setting']['loginset']['url'];?>",
bcolor:"<?php echo $_G['setting']['loginset']['bcolor'];?>",
img:"<?php echo $_G['setting']['loginset']['img'];?>",
},
bgimg: {
width:0,
height:0
},
ruleForm: {
email:'',
password:'',
cookietime:0,
referer:"<?php echo $referer;?>"
},
rules: {
email: [
{ required: true, message: '请输入邮箱或用户名', trigger: 'blur' }
],
password: [
{ required: true, message: '请输入密码！', trigger: 'blur' }
]
}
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
DocumentThemeChange(){
if(this.DocumentThemeColor=='light'){
this.DocumentThemeColor='dark';
localStorage.setItem('theme','dark');
}else{
this.DocumentThemeColor='light';
localStorage.setItem('theme','light');
}
},
handleImgLoad(){
let img=document.getElementById('imgbg');

this.bgimg.width=img.width;
this.bgimg.height=img.height;
this.setImageSize();
},

setImageSize(){
let width=this.bgimg.width;
let height=this.bgimg.height;
var clientWidth=document.documentElement.clientWidth;
var clientHeight=document.documentElement.clientHeight;
var r0=clientWidth/clientHeight;
var r1=width/height;
if(r0>r1){//width充满
w=clientWidth;
h=w*(height/width);
}else{
h=clientHeight;
w=h*(width/height);
}
if(document.getElementById('imgbg')){
  document.getElementById('imgbg').style.width=w+'px';
  document.getElementById('imgbg').style.height=h+'px';
}
},


handleSubmit(){
var self = this;
self.$refs.ruleForm.validate(async function(valid){
if (valid) {
var params = {
'loginsubmit':true,
'formhash':'<?php echo FORMHASH;?>',
'email':self.ruleForm.email,
'password':self.pwdsafety?hex_md5(self.ruleForm.password):self.ruleForm.password,
'cookietime':self.ruleForm.cookietime?30*60*60*24:0,
'referer':self.ruleForm.referer
};

self.btnloading = true;
const {data: res} = await axios.post('user.php?mod=login&op=logging&action=login&loginsubmit=yes&returnType=json',params);

if(res.success){
 self.$message({
 	message: res.success.message,
center: true,
 	duration:1000,
onClose:function(){
window.location.href=res.success.url_forward;
 	}
 });
}else{
self.btnloading = false;
self.$message.error(res.error );
}
} else {
self.$message.error('请先解决错误，再提交');
self.btnloading = false;
return false;
}
});
}
},
mounted() {
window.onresize = () =>{
this.setImageSize();
}
}
});
dzzoffice.use(ElementPlus, {
locale: <?php echo $_G['language_list'][$_G['language']]['elementflagCamel'];?>,
});
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice.component(key, component)
}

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