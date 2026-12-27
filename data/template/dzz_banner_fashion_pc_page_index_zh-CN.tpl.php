<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:5:{s:66:"D:\code\FilePress\/./dzz/banner/template/fashion/pc/page/index.htm";i:1795828096;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798385992;s:73:"D:\code\FilePress\/./dzz/banner/template/fashion/pc/components/header.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_84f1eebab4620e35dc436ec71cd34c38_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/theme/default/index.js?<?php echo VERHASH;?>" ></script> 

<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_a614d2ba5901e12c5f50071a31b50696_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/screen/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="<?php echo MOD_PATH;?>/template/fashion/pc/assets/js/menu.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_ecc5bd7612dd874e448a21e2b52271ac_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/ImageLayout/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_2f50f7c19040b971bd8c34d05bee19bc_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/ImageLayoutlimit/index.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" type="text/css" href="static/scss/layout.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_ab782fed8523cfe4f0caa49d3bc90d41_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/HeaderSort/index.js?<?php echo VERHASH;?>" ></script>
<?php if(defined('PICHOME_VERSION') && PICHOME_VERSION=='Enterprise') { ?>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_b40c608ba873d07dc0abc79615a760a7_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/TabMessage/index.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" media="noexist" onload="this.media='all'" href="static/vue_components/TabMessage/index.css?<?php echo VERHASH;?>">
<link rel="stylesheet" media="noexist" onload="this.media='all'" href="static/vue_components/TabExport/index.css?<?php echo VERHASH;?>">
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_cd969867670291e1ee13bf85905bdb84_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/TabExport/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="dzz/tab/template/assets/js/fulltext.js?<?php echo VERHASH;?>" ></script>
<?php } ?>


<link href="static/prismjs/index.css?<?php echo VERHASH;?>" rel="stylesheet">
<script src="static/prismjs/index.js?<?php echo VERHASH;?>" ></script>
<script src="static/prismjs/prism-autoloader.js?<?php echo VERHASH;?>" ></script>

<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/fashion/pc/assets/css/index.css?<?php echo VERHASH;?>">
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_d02c602beea64cf24dea90ce3b1ea472_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/collectdialog/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_92270ffb2b6c145bcb4bfab6f836439d_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/sharedialog/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_pc_page_index_459cfd8d48d7eedd5b29629abfa8fe3d_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/screendir/index.js?<?php echo VERHASH;?>" ></script>
<script src="static/wangeditor/index.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" href="static/wangeditor/style.css?<?php echo VERHASH;?>">

<script type="text/javascript" src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/jszip/jszip.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/jszip/FileSaver.min.js?<?php echo VERHASH;?>" ></script>
<script src="static/vue-cropper/index.js?<?php echo VERHASH;?>" ></script>
<script>
function debounce(fun, delay) {
var time;
return function(args) {
var that = this;
var _args = args;
if (time) clearTimeout(time);
time = setTimeout(function() {
fun.call(that, _args)
}, delay)
}
};
function obtainData(arr,realurl){
if(!arr.length)return false;
if(arr[0].realurl == realurl) {
return arr[0];
}
return obtainData(arr.slice(1), realurl) || obtainData(arr[0].children, realurl);
}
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
function tabgroup_callback(data,flag){
dzzoffice.WindowThis.CreatTabGroup(data,flag)
}
</script><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=2">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="dzzoffice">
<el-container>
<el-header  class="page-header"  height="60px" :class="{ku:PageType == 'ku' || PageType == 'search'}"><a  href="<?php echo $_G['siteurl'];?>" class="h-left" style="text-decoration: none;margin-right: 20px;">
<el-image class="logo" src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" title="<?php echo $_G['setting']['sitename'];?>" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<el-text class="sitename" tag="b" size="large" style="color:var(--el-text-color-primary);white-space: nowrap;"><?php echo $_G['setting']['sitename'];?></el-text>
</a>
<div class="h-center" style="overflow: hidden;padding: 0;">
<el-menu
class="dzz-menu"
:default-active="bannerData.active"
mode="horizontal"
:collapse-transition="false"
style="border:0;height: 100%;max-width: 100%;">
<template v-for="item in bannerData.data.top">
<template v-if="item.children && item.children.length">
<el-sub-menu 
:index="item.id" 
:class="{'is-active':bannerData.active==item.id}">
<template #title>
<el-image v-if="item.icon" class="icon" :src="item.icon" fit="cover">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>{{item.bannername}}
<template  v-if="parseInt(item.btype) != 5">
<el-link class="title-text" :href="item.url" :underline="false" @click.stop="parseInt(item.btype) != 5 && handleSelect(item)"  ></el-link>
</template>
<template v-else>
<div class="title-text"></div>
</template>
</template>
<menuitem 
:datalist="item.children" 
@handleselect="handleSelect"
:active="bannerData.active"></menuitem>
</el-sub-menu>
</template>
<template v-else>
<el-menu-item :index="item.id" :disabled="parseInt(item.btype) == 3 || parseInt(item.btype) == 5">
<template #title>
<el-image  v-if="item.icon" class="icon" :src="item.icon" fit="cover">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
{{item.bannername}}
<template  v-if="parseInt(item.btype) != 5">
<el-link class="title-text" :href="item.url" :underline="false" @click.stop="parseInt(item.btype) != 5 && handleSelect(item)"  ></el-link>
</template>
<template v-else>
<div class="title-text"></div>
</template>

</template>
</el-menu-item>

</template>
</template>
</el-menu>

</div>
<div class="h-right"> 
<template v-if="PageType == 'ku'">
<el-autocomplete
ref="headerkeyword"
class="headerkeyword"
style="width: 250px;padding-right: 20px;z-index: 100;"
v-model="fheaderkeyword"
:fetch-suggestions="querySearch"
@keydown.enter="headerkeywordInput"
placeholder="搜索"
size="large">
<template #prefix>
<el-image v-if="searchdata.img" style="width: 26px; height: 26px;border-radius: var(--el-border-radius-base);" :src="searchdata.img" fit="cover" ></el-image>
</template>
<template #suffix>
<el-button v-if="fheaderkeyword || searchdata.img" link icon="Close" style="font-size: 20px;" @click.stop="clearkeyword"></el-button>
<?php if(intval($_G['setting']['imageSearch_setting']['status'])) { ?>
<el-popover
ref="cameraPopover"
popper-class="camera-popover"
placement="bottom"
width="100%"
:show-arrow="false"
trigger="click"
popper-style="{let:0}"
:teleported="false"
:tabindex="1000"
@show="SearchUploadPopoverShow">
<div class="camera-dropdown">
<el-upload
class="camera-upload"
drag
:show-file-list="false"
:on-change="SearchUploadChange"
:on-progress="SearchUploadProgress"
:auto-upload="false"
accept="image/png, image/jpeg,image/jpg, image/webp">
<div 
style="display: flex;align-items: center;justify-content: center;flex-direction: column;">
<el-icon class="el-icon--upload"><upload-filled /></el-icon>
<div class="el-upload__text">
<el-text tag="p" style="
font-size: 14px;
line-height: 20px;">或拖拽图片 ，或截图后 Ctrl + V 上传图片</el-text>
<el-text tag="p" type="info" size="small" style="line-height: 20px;margin-top: 8px;">图片格式支持 jpg、jpeg、png、webp</el-text>
</div>
</div>
</el-upload>
</div>
<template #reference>
<el-button link icon="Camera" style="font-size: 20px;"></el-button>
</template>
</el-popover>
<?php } ?>
</template>
<template #append>
<el-button 
@click="headerkeywordInput" 
type="primary" 
icon="Search" 
style="font-size: 20px;padding-top: 0;padding-bottom: 0;display: flex;align-items: center;justify-content: center;"></el-button>
</template>

</el-autocomplete>
</template>
<template v-else-if="PageType == 'tab'">
<el-autocomplete
ref="headerkeyword"
class="headerkeyword"
style="width: 450px;padding-right: 20px;z-index: 1000;"
v-model="fheaderkeyword"
:fetch-suggestions="querySearch"
@keydown.enter="headerkeywordInput"
placeholder="搜索"
size="large">
<template #suffix>
<el-button v-if="fheaderkeyword" link icon="Close" style="font-size: 20px;" @click.stop="clearkeyword"></el-button>
</template>
<template #append>
<el-button 
@click="headerkeywordInput" 
type="primary" 
icon="Search" 
style="font-size: 20px;padding-top: 0;padding-bottom: 0;display: flex;align-items: center;justify-content: center;"></el-button>
</template>

</el-autocomplete>
</template>
<?php if(defined('PICHOME_VERSION') && PICHOME_VERSION=='Enterprise') { ?>
<el-dropdown v-if="(tabarr && tabarr.length) || (collectlisarr && collectlisarr.length)" @command="handleCollectCommand" style="margin-left: 12px;" max-height="300">
<el-button 
text 
style="font-size: var(--el-font-size-extra-large);outline:0;;outline-offset:0;" 
circle  
size="large">
<el-icon>
<svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect x="6" y="6" width="36" height="36" rx="3" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
<path d="M24 16V32" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
<path d="M16 24L32 24" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
</svg>
</el-icon>
</el-button>
<template #dropdown>
<el-dropdown-menu>
<el-dropdown-item v-for="(item,key) in tabarr" :command="CollectCommand('tab',key)">{{item.name}}</el-dropdown-item>
<template v-if="tabarr && tabarr.length">
<div class="el-divider el-divider--horizontal adjust-divider"></div>
</template>
<el-dropdown-item v-for="(item,key) in collectlisarr" :command="CollectCommand('collect',key)">{{item.name}}</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>
<?php } ?>
<el-tooltip content="切换页面配色" placement="bottom">
<el-button 
text 
:icon="DocumentThemeColor=='light'?'Sunny':'Moon'" 
style="font-size: var(--el-font-size-extra-large);margin-left: 12px;" 
circle  
size="large"
@click="DocumentThemeChange">
</el-button>
</el-tooltip>
<template v-if="PageType != 'page' && PageType != 'tab'">
<el-tooltip :content="Screenshow?'隐藏筛选':'显示筛选'" placement="bottom">
<el-button 
text 
icon="Filter" 
style="font-size: var(--el-font-size-extra-large);" 
circle  
size="large"
@click="Screenshow = !Screenshow"
:bg="!Screenshow">
</el-button>
</el-tooltip>
</template>
<template v-if="PageType != 'page' && PageType != 'tab'">
<el-popover
placement="bottom"
trigger="click"
popper-class="isdropdown header-dropdown-menu">
<comsort
:iscolumn="false"
:defaultval="HeaderRightBtnShow"
@change.self="HeaderShowChange">
</comsort>
<template #reference>
<div style="margin-left: 12px;">
<el-tooltip content="偏好设置" placement="bottom">
<el-button text icon="Sort" style="font-size: var(--el-font-size-extra-large);" circle  size="large"></el-button>
</el-tooltip>
</div>
</template>
</el-popover>
</template>
<international current="<?php echo $_G['language'];?>"></international>
<comavatar
:level="parseInt(<?php echo $_G['pichomelevel'];?>)"
iscollect="<?php if(defined('PICHOME_LIENCE') && (!$_G['config']['pichomeclosecollect'] || $_G['adminid'])) { } ?>"
:adminid="parseInt(<?php echo $_G['adminid'];?>)"
PICHOME_LIENCE="license"
:uid="parseInt(<?php echo $_G['uid'];?>)"
upgrade="<?php if($_G['setting']['upgrade']) { } ?>"
version="<?php echo $_G['setting']['version'];?>"
formhash="<?php echo FORMHASH;?>">
<el-avatar size="40"><?php echo avatar_block($_G['uid']);?></el-avatar>
</comavatar>
<el-dialog 
v-model="headerTabmessage.visible" 
width="50%"
@open="OpenHeaderMessage"
custom-class="tabmessage-dialog"
:close-on-press-escape="false"
:close-on-click-modal="false">
<template #header>
<span role="heading" class="el-dialog__title">编辑信息和封面</span>
<div style="padding-right: 16px;" v-if="manageperm">
<el-button plain icon="Lock" type="info" size="small" @click="AllLocked(1)">全部锁定</el-button>
<el-button plain icon="Unlock" type="danger" size="small" @click="AllLocked(0)">全部解锁</el-button>
</div>
</template>
<tab_message 
ref="tabheadermessage"
:allsubmit="true"
icotype="1"
formhash="<?php echo FORMHASH;?>"
:create="true"
:gid="headerTabmessage.gid"></tab_message>
<template #footer>
<div class="dialog-footer">
<el-button @click="headerTabmessage.visible = false">关闭</el-button>
<el-button type="primary" @click="tabheadermessageSave">确定</el-button>
</div>
</template>
</el-dialog>
</div>
<script>
const HeaderMixins = {
data(){
return {
headerdrawer_m:false,
headerkeyword:'',
fheaderkeyword:'',
Screenshow:true,
imagereload:false,
HeaderRightBtnShow:{
display:[],//显示内容
other:'btime',//显示内容其它
order:'btime',//排序方式
sort:'desc',//升序、降序
layout:'waterFall'//图片布局方式
},
HeaderActive:'',
collectlisarr:<?php echo $collectlisarr;?>,
tabarr:<?php echo $tabarr;?>,
headerTabmessage:{
gid:0,
visible:false
},
searchdata:{
aid:0,
loading:false,
img:'',
},
CropBase:'',
searchImagePropover:false
}
},
methods:{
SearchUploadPopoverShow(){
let self = this;
self.$refs.headerkeyword.blur();//失去焦点
self.searchImagePropover = true;
},
SearchUploadPopoverHide(){
let self = this;
self.searchImagePropover = false;
},
querySearch(queryString, cb) {
// const results = queryString
// 	? restaurants.value.filter(createFilter(queryString))
// 	: restaurants.value
// call callback function to return suggestions
cb([])
},
handleSelect(data){
let self = this;
if(parseInt(data.btype) == 3){
if(data.realurl){
window.open(data.realurl)
}else if(data.url){
window.open(data.url)
}else{
self.$message.error('没有链接地址');
}

return false;
}

if(data.url){
window.location.href = data.url;
}else{
window.location.href = data.realurl;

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
handlepreference(data){
if(!data instanceof Object) return false;
for (const key in data) {
this.HeaderShowChange({
type:key,
value:data[key]
},true);
}
},
HeaderShowChange(data,load){
const self = this;
if(data.type == 'show'){
this.HeaderRightBtnShow.display = data.value;
}else{
this.HeaderRightBtnShow[data.type] = data.value;
}
switch(data.type){
case 'display':
case 'show':
let display = JSON.parse(JSON.stringify(data.value))
let index = display.indexOf('other');
if(index<0){
sessionStorage.removeItem('app_'+this.bannerData.item.bdata+'other');
}else{
display.splice(index,1);
sessionStorage.setItem('app_'+this.bannerData.item.bdata+'other',this.HeaderRightBtnShow.other);
}
if(data.value && data.value.length){
sessionStorage.setItem('app_'+this.bannerData.item.bdata+'display',data.value.join(','));
}else{
sessionStorage.setItem('app_'+this.bannerData.item.bdata+'display','empty');
}
break;
case 'other':
sessionStorage.setItem('app_'+this.bannerData.item.bdata+'other',data.value);
break;
case 'sort':
case 'order':
sessionStorage.setItem('app_'+this.bannerData.item.bdata+data.type,data.value);
this.imagereload = true;
break;
case 'column':
self.$nextTick(function(){
self.$refs.RefImageLayout.updateImageData();
});
break;
case 'layout':

sessionStorage.setItem('app_'+this.bannerData.item.bdata+'layout',data.value);
break;
}
if(!load){
self.$refs.MainDomRef.settingpreference(data.type,data.value)
}

},
handleCollectCommand(data){
let self = this;
if(data.type == 'collect'){
var curr = this.collectlisarr[data.key];
}else{
var curr = this.tabarr[data.key];
}
if(data.type == 'tab'){
this.headerTabmessage.gid = curr.value;
this.headerTabmessage.visible = true;
}else{
window.open(curr.value);
}
},
CollectCommand(type,key){
return {type,key}
},
headerkeywordInput(){
let self = this;
if(this.fheaderkeyword == this.headerkeyword)return false;
this.headerkeyword = JSON.parse(JSON.stringify(this.fheaderkeyword));
if(this.PageType != 'ku' && this.PageType != 'tab'){
this.bannerData.active = 0;
this.ContentData = [];
this.PageType = 'search';
}
self.$nextTick(() => {
self.$refs.MainDomRef.Init();
})
},
tabheadermessageSave(val){
                let self = this;
                self.$refs.tabheadermessage.SaveAllData();
            },
OpenHeaderMessage(type,key){
let self = this;
                self.$refs.tabheadermessage.CreateData();
},
CreatTabGroup(data,flag){
let self = this;
let flags = flag.split('__');
flag = flags[0];
let index = flags[1];
self.$refs.tabheadermessage.handTabVal(data,flag,index);
},
SearchUploadChange(response,uploadFile){
let self = this;
if(self.searchdata.loading)return;
self.searchdata.loading = true;
self.$refs.cameraPopover.hide();
let img = new Image();
// 设置图片的源（URL）
img.src = URL.createObjectURL(response.raw);
// 当图片加载完成时，获取其宽度和高度
img.onload = function() {
// 创建 canvas 并将图片绘制到 canvas 上
const canvas = document.createElement('canvas');
const ctx = canvas.getContext('2d');

// // 设置 canvas 的宽高为图片的宽高
canvas.width = img.width;
canvas.height = img.height;

// // 将图片绘制到 canvas 上
ctx.drawImage(img, 0, 0);
// 将 canvas 内容转换为 JPG 格式的 Base64
const jpgBase64 = canvas.toDataURL('image/jpeg', 0.8); // 0.8 是图片质量

if(self.CropBase){
self.CropBase();
}
let CancelToken = axios.CancelToken;
axios.post('index.php?mod=io&op=getAidByBase64', {
base64:jpgBase64
},{
cancelToken: new CancelToken(function executor(c) {
self.CropBase = c;
})
}).then(function (res) {
if(res.data.success){
self.searchdata.aid = res.data.aid;
self.searchdata.loading = false;
self.searchdata.img = res.data.img;
sessionStorage.setItem('cropimg',res.data.img);
self.$nextTick(() => {
self.$refs.MainDomRef.Init();
})
}else{
self.$message.error(res.data.msg || '上传失败');
}
}).catch(function (error) {
// console.log(error);
});

};
img.onerror = () => {
self.searchdata.loading = false;
self.$message.error('加载失败');
};
return false;
},

},
}
</script>        </el-header>
<el-container class="page-main is-vertical">

<!-- <el-scrollbar 
id="main_scrollbar" 
ref="scrollref" 
@scroll="HandleElScrollbar"> -->
<theme-default 
ref="MainDomRef"
:tilebanner="tilebanner"
:pagetype="PageType"
:contentdata="ContentData"
:screenshow="Screenshow"
:preference="HeaderRightBtnShow"
:itemdata="bannerData.item"
@handlepreference="handlepreference"
@clearkeyword="clearkeyword"
:keyword="headerkeyword"
:headeralldata="headeralldata"
:issearchimage="<?php echo $_G['setting']['imageSearchFlag'];?>"
:searchdata="searchdata"></theme-default>
<!-- </el-scrollbar> -->
</el-container>
</el-container>

</div>
<script>
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch,defineAsyncComponent, onBeforeUpdate, onUnmounted  } = Vue;
var dzzoffice = createApp({
data(){
return {
bannerData:{
data:{},
active:null,
item:'',
show:false
}, 
license:"<?php echo $license;?>",
PageType:'',
DocumentThemeColor:'',
ContentData:[],
headeralldata:{
data:[],
message:{
sitebeiantxt:'<?php echo $_G['setting']['sitebeiantxt'];?>',
sitebeian:'<?php echo $_G['setting']['sitebeian'];?>',
}
},
tilebanner:[],
issearchimage:"<?php echo $_G['setting']['imageSearchFlag'];?>",
searchdata:{
aid:0,
img:'',
loading:false
}
// scrollref:'',
// rollingdire:'up',
// beforeScrollTop:0
}
},
created(){
const self = this;
let data = <?php echo $bannerdata;?>;
let childdata = <?php echo $tilebanner;?>;
for (const key in childdata) {
const element = childdata[key];
this.tilebanner.push(element);
}
if(!data){
return false;
}
let aid = this.GetUrlParam('aid',location.hash);
if(parseFloat(aid)){
let cropImg = sessionStorage.getItem('cropimg');
this.searchdata.aid = parseFloat(aid);
this.searchdata.img = cropImg;
}
this.bannerData.data = data;
this.headeralldata.data = this.bannerData.data.bottom?this.bannerData.data.bottom:[];
let keys = Object.keys(this.bannerData.data);
if(keys && keys.length){
this.GetBannerData();
}
},
mixins:[HeaderMixins],
watch:{
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval;
},
deep:true,
// immediate:true
}
},
methods:{
GetFirstBanner(items){
if(!Array.isArray(items))return false;
for(const item of items){
let btype = parseInt(item.btype);
if(btype == 3)continue;
if(btype == 5){
let child = this.GetFirstBanner(item.children);
if(child)return child;
}else{
return item;
}
}
return false;
},
banncomplete(data,type){
if(data && parseInt(data.btype) == 5){
data = this.GetFirstBanner(data.children);
}
if(!data)return false;
this.bannerData.item = data;
this.bannerData.active = data.id;
let keyword = this.GetUrlParam('keyword',location.hash);
if(keyword){
this.headerkeyword = keyword;
this.fheaderkeyword = keyword;
}
let btype = parseInt(this.bannerData.item.btype);
if(this.headerkeyword && btype != 0 && btype != 4){
this.bannerData.active = 0;
this.ContentData = [];
this.PageType = 'search';
return false;
}
if(btype == 0){//库
this.ContentData = [];
this.PageType = 'ku';

}else if(btype == 4){//专辑
this.ContentData = [];
this.PageType = 'tab';
}else if(btype == 2){//单页
this.ContentData = [];
this.PageType = 'page';
this.GetContentData();
}else{

let target = (data.url || data.realurl || '').trim();
if(target && new URL(target,SITEURL).href !== window.location.href){
location.href = target;
}
return false;
}
},
//获取栏目数据
GetBannerData(){
const self = this;
let href = window.location.href;
let reg1 = new RegExp(SITEURL.replace('[','\\[').replace(']','\\]'),"g");
let active = href.replace(reg1,"");
if(active){
<?php if(intval($_G['setting']['pathinfo'])) { ?>
let param = '<?php echo $_GET['hashparams'];?>';
if(param){
param = JSON.parse(param);
let url = 'index.php?mod=banner&op=index&id='+param.id+'#id='+param.id;
let curr = obtainData(this.bannerData.data.top,url);
if(curr){
this.banncomplete(curr);
}
}else{
let curr = obtainData(this.bannerData.data.top,active);

if(curr){
this.banncomplete(curr);
}else{
let pageid = this.GetUrlParam('id');
if(pageid){
let url = 'index.php?mod=banner&op=index&id='+pageid+'#id='+pageid
let curr = obtainData(this.bannerData.data.top,url);
if(curr){
this.banncomplete(curr);
}
}
}
}
<?php } else { ?>
let curr = obtainData(this.bannerData.data.top,active);

if(curr){
this.banncomplete(curr);
}else{
let pageid = this.GetUrlParam('id');
if(pageid){
let url = 'index.php?mod=banner&op=index&id='+pageid+'#id='+pageid
let curr = obtainData(this.bannerData.data.top,url);
if(curr){
this.banncomplete(curr);
}
}
}
<?php } ?>
}else{
let curr = this.GetFirstBanner(this.bannerData.data.top);
if(curr){
this.banncomplete(curr);
}
}
},
clearkeyword(){
let self = this;
                this.headerkeyword = '';
                this.fheaderkeyword = '';
this.searchdata.aid = 0;
this.searchdata.loading = false;
this.searchdata.img = '';
self.$nextTick(() => {
self.$refs.MainDomRef.Init();
})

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
//获取栏目内容
async GetContentData(){
const {data: res} = await axios.get('index.php?mod=alonepage&op=view&do=getdata&id='+this.bannerData.item.bdata);
this.ContentData = res.data;
},
//获取哈希参数
GetUrlParam(name,url){
if(!url){
url=location.hash;
}
if (!name) {
return '';
}
var reg = new RegExp("(^#|&)" + name + "=([^&]*)(&|$)");
if (!url) {
return '';
}
var r = url.match(reg);
if (r !== null) {
return decodeURIComponent(r[2]);
}
},
ImagePageTurning(path){
const self = this;
self.$refs.MainDomRef.ImagePageTurning(path);
},
hideIframe(){
const self = this;
self.$refs.MainDomRef.hideIframe();
},
},

mounted(){
const self = this;
dzzoffice.WindowThis = this;
//主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
//筛选显示隐藏
let showscreen = sessionStorage.getItem('showscreen');
if(parseInt(showscreen) > -1){
this.Screenshow = parseInt(showscreen)?true:false;
}
document.addEventListener('keydown', (e) => {
if ((e.ctrlKey || e.metaKey) && e.key === 'v') {
if(!self.searchImagePropover)return false;
// 确保页面已加载完成
setTimeout(() => {
// 获取剪贴板内容
if (window.isSecureContext && navigator.clipboard) {
navigator.clipboard.read().then(clipboardItems => {
for (const clipboardItem of clipboardItems) {
for (const type of clipboardItem.types) {
if (type.startsWith('image/')) {
clipboardItem.getType(type).then(blob => {
// 处理图片文件...
self.SearchUploadChange({raw: blob})
});
}
}
}
});
}
}, 100);
}
});
},
components:{
comavatar,
menuitem
}
});

dzzoffice.use(ElementPlus, {
locale: <?php echo $_G['language_list'][$_G['language']]['elementflagCamel'];?>,
});
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice.component(key, component)
}
dzzoffice.component('international',international);
dzzoffice.use(ThemeDefault);
dzzoffice.use(DzzScreen);
dzzoffice.use(DzzScreendir);
dzzoffice.component('comsort', comsort);
dzzoffice.use(ImageLayout);

dzzoffice.use(ImageLayoutlimit);
dzzoffice.use(DzzCollectdialog);
dzzoffice.use(DzzShareDialog);
<?php if(defined('PICHOME_VERSION') && PICHOME_VERSION=='Enterprise') { ?>
dzzoffice.component('fulltext', fulltext);
dzzoffice.component('tab_message', tab_message);
dzzoffice.component('tabExport', tabExport);
<?php } ?>
dzzoffice.component('vue-cropper', window['vue-cropper'].VueCropper);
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