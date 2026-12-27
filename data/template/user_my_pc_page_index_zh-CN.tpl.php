<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:8:{s:55:"D:\code\FilePress\/./user/my/template/pc/page/index.htm";i:1798385992;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798385992;s:81:"D:\code\FilePress\/./core/template/default/common/container/pc/header_default.htm";i:1795747101;s:81:"D:\code\FilePress\/./core/template/default/common/container/pc/ucenter_header.htm";i:1795747101;s:54:"D:\code\FilePress\/./user/my/template/avatar_input.htm";i:1797482546;s:53:"D:\code\FilePress\/./user/my/template/avatar_form.htm";i:1797482546;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
<?php $filepressWorkspaceUi = true;?><!DOCTYPE html>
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
<script type="text/javascript" src="./data/template/user_my_pc_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/pc/assets/index.css?<?php echo VERHASH;?>">
<style>
.tipTxt{
margin-left: 10px;
}
</style><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=2">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="dzzoffice" class="filepress-personal">
<el-container class="page-main"><el-header class="page-header"  height="60px">
    <a  href="<?php echo $_G['siteurl'];?>" class="h-left" style="text-decoration: none;">
        <el-image class="logo" src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" fit="contain">
            <template #error><div class="el-image__placeholder"></div></template>
        </el-image>
        <el-link :underline="false" href="<?php echo $_G['siteurl'];?>"><el-text tag="b" size="large" style="color:var(--el-text-color-primary)"><?php echo $appname?$appname:$_G['setting']['sitename']?></el-text></el-link>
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
            <el-avatar size="40">
                <?php echo avatar_block($_G['uid']);?>            </el-avatar>
        </comavatar>
    </div>
</el-header><el-main >
<div class="container">
<div class="ucenter-header">
<el-space  class="uinfo" alignment="center">
<el-avatar :size="120"  alt="<?php echo $_G['username'];?>"><?php echo avatar_block($_G['uid']);?></el-avatar>
<div class="utitle">
<div><el-text size="large" tag="b"><?php echo $_G['username'];?></el-text></div>
<div><el-text type="info" size="small"><?php echo $_G['group']['grouptitle'];?></el-text></div>
</div>
</el-space>
<div class="uedit hide" >
<?php if($_GET['mod'] != 'my') { ?>
<el-link href="user.php?mod=my"><el-icon :size="20"><Edit /></el-icon></el-link>
<?php } ?>
</div>
<div class="unav" style="height:58px">
<el-menu
:default-active="UcenterHeaderMenuIndex"
class="el-menu-userCenterHeader"
mode="horizontal"
@select="handleSelectUserCenterMenu"
  >
<template  v-for="(item,index) in UcenterNavigations">
<el-menu-item  :Index="item.id" :path="item.url"><a :href="item.url">{{item.name}}</a></el-menu-item>
</template>
  </el-menu>
</div>
</div>

<script>
// -1更新失败,0未导入,1准备中,2导入中,3校验中,4完成
    const UcenterHeader = {
data(){
return {
UcenterNavigations:null
};
},
created(){
let self=this;
axios.get('user.php?mod=my&do=getNavigation').then(function(res){
self.UcenterNavigations=res.data;
}).catch(function (error) {
    console.log(error);
});
},
 methods:{
 handleSelectUserCenterMenu:function(index,indexPath,item){
let url='';
this.UcenterNavigations.map((item)=>{
if(item.id==index) url=item.url;
return;
});
location.href=url;
 }
 },
 mounted(){
            
        }
}
</script><div class="notification">
<el-form :model="ruleForm" :rules="rules" ref="ruleForm" label-width="150px" >
<el-form-item label="头像："><el-upload
    class="avatar-uploader"
    ref="avatarInput"
    accept="image/png,image/jpeg,image/gif"
    :auto-upload="false"
    :show-file-list="false"
    :disabled="btnloading"
    :on-change="selectAvatar">
    <el-image v-if="avatarPreview || avatarstatus == '1'" class="avatarimg profile-avatar" fit="contain"
        :src="avatarPreview || '<?php echo avatar($uid, 'middle', true);?>'"
        style="width:120px;height:120px;"></el-image>
    <el-icon v-else class="avatar-uploader-icon"><plus></plus></el-icon>
</el-upload>
</el-form-item>
<el-form-item label="邮箱：" prop="email">
<el-input class="maxWidth" v-model.trim="ruleForm.email"></el-input>
<el-text type="info" class="tipTxt" size="small">用于登录</el-text>
</el-form-item>
<el-form-item label="用户名：" prop="nickname">
<el-input class="maxWidth" v-model.trim="ruleForm.nickname"></el-input>
<el-text type="info" class="tipTxt" size="small">用于登录，站点中不显示</el-text>
</el-form-item>
<el-form-item label="姓名：" prop="username">
<el-input class="maxWidth" v-model.trim="ruleForm.username"></el-input>
<el-text type="info" class="tipTxt" size="small">用户界面中显示，不能用于登录</el-text>
</el-form-item>
<el-form-item label="手机号码：" prop="phone">
<el-input class="maxWidth" v-model.trim="ruleForm.phone"></el-input>
</el-form-item>
<el-form-item label="微信号：" prop="weixinid">
<el-input class="maxWidth" v-model.trim="ruleForm.weixinid"></el-input>
</el-form-item>
<el-form-item label="原密码：" prop="password0">
<el-input class="maxWidth" v-model.trim="ruleForm.password0"></el-input>
</el-form-item>
<el-form-item label="新密码：" prop="password">
<el-input class="maxWidth" v-model.trim="ruleForm.password"></el-input>
</el-form-item>
<el-form-item label="确认新密码：" prop="password2">
<el-input class="maxWidth" v-model.trim="ruleForm.password2"></el-input>
</el-form-item>
<el-form-item label="时区：" prop="timezone">

<el-select
v-model="ruleForm.timezone"
placeholder="时区"
size="large"
class="maxWidth">
<el-option
v-for="item in timezones"
:key="item.key"
:label="item.value"
:value="item.key"
/>
</el-select>
<el-text type="info" class="tipTxt">如果发现当前显示的时间与您本地时间相差几个小时，那么您需要更改自己的时区设置 </el-text>
</el-form-item>
<el-form-item label="语言：" prop="lang">

<el-select
v-model="ruleForm.lang"
placeholder="语言"
size="large"
class="maxWidth">

<el-option
v-for="item in langlist"
:key="item.langflag"
:label="item.langval"
:value="item.langflag"
/>
</el-select>
<el-text type="info" class="tipTxt">自动选择会根据您的浏览器语言自动选择，如未找到匹配的语言则使用默认语言</el-text>
</el-form-item>
<el-form-item>
<el-button type="primary" :loading="btnloading" @click="handleSubmit">保存</el-button>
</el-form-item>
</el-form>
</div>
</div>
</el-main>
</el-container>
</div><style>
    .avatar-uploader .profile-avatar .el-image__inner {
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
</style>
<script>
const profileAvatarForm = {
    data() {
        return { avatarFile: null, avatarPreview: '' };
    },
    methods: {
        selectAvatar(upload) {
            const self = this;
            const file = upload.raw;
            self.$refs.avatarInput.clearFiles();
            if (!['image/jpeg', 'image/jpg', 'image/png', 'image/gif'].includes(file.type) || file.size >= 2 * 1024 * 1024) {
                self.$message.error('请选择小于 2 MB 的 JPG、PNG 或 GIF 图片。');
                return;
            }
            if (self.avatarPreview) URL.revokeObjectURL(self.avatarPreview);
            self.avatarFile = file;
            self.avatarPreview = URL.createObjectURL(file);
        },
        async prepareAvatar() {
            const image = new Image();
            await new Promise((resolve, reject) => {
                image.onload = resolve;
                image.onerror = reject;
                image.src = this.avatarPreview;
            });
            // Browser decoding also applies the orientation used by the preview.
            const canvas = document.createElement('canvas');
            canvas.width = canvas.height = 200;
            const scale = Math.min(200 / image.naturalWidth, 200 / image.naturalHeight);
            const width = Math.max(1, Math.round(image.naturalWidth * scale));
            const height = Math.max(1, Math.round(image.naturalHeight * scale));
            canvas.getContext('2d').drawImage(image, Math.floor((200 - width) / 2),
                Math.floor((200 - height) / 2), width, height);
            return new Promise((resolve, reject) => {
                canvas.toBlob(blob => blob ? resolve(blob) : reject(new Error('Invalid avatar')), 'image/png');
            });
        },
        async saveProfile(url, params) {
            const self = this;
            if (self.btnloading) return;
            self.btnloading = true;
            try {
                let body = params;
                if (self.avatarFile) {
                    body = new FormData();
                    Object.keys(params).forEach(key => body.append(key, params[key]));
                    body.append('avatar', await self.prepareAvatar(), 'avatar.png');
                    // The site's Axios interceptor skips URL encoding for multipart requests with notqs.
                    url += '&notqs=1';
                }
                const response = await axios.post(url, body);
                if (response.data.success) {
                    window.location.reload();
                } else {
                    self.$message.error(response.data.msg || '保存失败');
                }
            } catch (error) {
                self.$message.error('保存失败');
            } finally {
                self.btnloading = false;
            }
        }
    },
    beforeUnmount() {
        if (this.avatarPreview) URL.revokeObjectURL(this.avatarPreview);
    }
};
</script>
<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
const dzzoffice = createApp({
mixins: [UcenterHeader, profileAvatarForm],
data() {
var self = this;
var inputpassword = function(rule, value, callback){
if (value) {
if (self.ruleForm.password2 !== '') {
self.$refs.ruleForm.validateField('password2');
}
callback();
}else{
callback();
}
};
var inputpassword2 = function(rule, value, callback){
if (value !== self.ruleForm.password) {
callback(new Error('两次密码不匹配！'));
} else {
callback();
}
};
return {
DocumentThemeColor:'',
UcenterHeaderMenuIndex:'home',
btnloading:false,
avatarstatus:'<?php echo $userdata['avatarstatus'];?>',
langlist:[],
timezones:[],
ruleForm: {
email:'<?php echo $userdata['email'];?>',
nickname:'<?php echo $userdata['nickname'];?>',
username:'<?php echo $userdata['username'];?>',
phone:'<?php echo $userdata['phone'];?>',
weixinid:'<?php echo $userdata['weixinid'];?>',
password0:'',
password:'',
password2:'',
timezone:'<?php echo $userdata['timeoffset'];?>',
lang:'<?php echo $userdata['language'];?>',
},
rules: {
email: [
{ required: true, message: '请输入邮箱地址！', trigger: 'blur' },
{ type: 'email', message: '请输入有效的邮箱地址', trigger: ['blur', 'change'] }
],
nickname: [
{ required: true, message: '请输入用户名！', trigger: ['blur', 'change'] }
],
username: [
{ required: true, message: '请输入姓名！', trigger: ['blur', 'change'] }

],

password: [
{ validator: inputpassword, trigger: ['blur', 'change'] }
],
password2: [
{ validator: inputpassword2, trigger: ['blur', 'change'] }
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
//转化timezones值
let timezoneArray=<?php echo json_encode(array(
		'9999' => '使用系统默认',
		'-12' => '(GMT -12:00) 埃尼威托克岛, 夸贾林环礁',
		'-11' => '(GMT -11:00) 中途岛, 萨摩亚群岛',
		'-10' => '(GMT -10:00) 夏威夷',
		'-9' => '(GMT -09:00) 阿拉斯加',
		'-8' => '(GMT -08:00) 太平洋时间(美国和加拿大), 提华纳',
		'-7' => '(GMT -07:00) 山区时间(美国和加拿大), 亚利桑那',
		'-6' => '(GMT -06:00) 中部时间(美国和加拿大), 墨西哥城',
		'-5' => '(GMT -05:00) 东部时间(美国和加拿大), 波哥大, 利马, 基多',
		'-4' => '(GMT -04:00) 大西洋时间(加拿大), 加拉加斯, 拉巴斯',
		'-3.5' => '(GMT -03:30) 纽芬兰',
		'-3' => '(GMT -03:00) 巴西利亚, 布宜诺斯艾利斯, 乔治敦, 福克兰群岛',
		'-2' => '(GMT -02:00) 中大西洋, 阿森松群岛, 圣赫勒拿岛',
		'-1' => '(GMT -01:00) 亚速群岛, 佛得角群岛 [格林尼治标准时间] 都柏林, 伦敦, 里斯本, 卡萨布兰卡',
		'0' => '(GMT) 卡萨布兰卡，都柏林，爱丁堡，伦敦，里斯本，蒙罗维亚',
		'1' => '(GMT +01:00) 柏林, 布鲁塞尔, 哥本哈根, 马德里, 巴黎, 罗马',
		'2' => '(GMT +02:00) 赫尔辛基, 加里宁格勒, 南非, 华沙',
		'3' => '(GMT +03:00) 巴格达, 利雅得, 莫斯科, 奈洛比',
		'3.5' => '(GMT +03:30) 德黑兰',
		'4' => '(GMT +04:00) 阿布扎比, 巴库, 马斯喀特, 特比利斯',
		'4.5' => '(GMT +04:30) 坎布尔',
		'5' => '(GMT +05:00) 叶卡特琳堡, 伊斯兰堡, 卡拉奇, 塔什干',
		'5.5' => '(GMT +05:30) 孟买, 加尔各答, 马德拉斯, 新德里',
		'5.75' => '(GMT +05:45) 加德满都',
		'6' => '(GMT +06:00) 阿拉木图, 科伦坡, 达卡, 新西伯利亚',
		'6.5' => '(GMT +06:30) 仰光',
		'7' => '(GMT +07:00) 曼谷, 河内, 雅加达',
		'8' => '(GMT +08:00) 北京, 香港, 帕斯, 新加坡, 台北',
		'9' => '(GMT +09:00) 大阪, 札幌, 首尔, 东京, 雅库茨克',
		'9.5' => '(GMT +09:30) 阿德莱德, 达尔文',
		'10' => '(GMT +10:00) 堪培拉, 关岛, 墨尔本, 悉尼, 海参崴',
		'11' => '(GMT +11:00) 马加丹, 新喀里多尼亚, 所罗门群岛',
		'12' => '(GMT +12:00) 奥克兰, 惠灵顿, 斐济, 马绍尔群岛'))?>;
for(let i in timezoneArray){
this.timezones.push({'key':i,'value':timezoneArray[i]});
}

//转化timezones值

let langlist=<?php echo json_encode($langList)?>;
this.langlist.push({langflag:'auto',langval:'自动'});
for(let i in langlist){
this.langlist.push({langflag:i,langval:langlist[i].langval});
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

handleSubmit(){
var self = this;
self.$refs.ruleForm.validate(async function(valid){
if (valid) {
var params = {
'accountedit':true,
'formhash':'<?php echo FORMHASH;?>',
'email':self.ruleForm.email,
'nickname':self.ruleForm.nickname,
'username':self.ruleForm.username,
'phone':self.ruleForm.phone,
'weixinid':self.ruleForm.weixinid,
'password0':self.ruleForm.password0,
'password':self.ruleForm.password,
'password2':self.ruleForm.password2,
'timeoffset':self.ruleForm.timezone,
'lang':self.ruleForm.lang,

};
await self.saveProfile('user.php?mod=my&do=personal', params);
} else {
self.$message.error('必填项不能为空');
self.btnloading = false;
return false;
}
});
}

},
mounted() {}
});
dzzoffice.use(ElementPlus, {
        locale: <?php echo $_G['language_list'][$_G['language']]['elementflagCamel'];?>,
});
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice.component(key, component)
}
dzzoffice.component('international',international);
dzzoffice.component('comavatar', comavatar)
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