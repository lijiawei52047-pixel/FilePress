<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:41:{s:71:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/page/index.htm";i:1798517689;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798516771;s:90:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/header/index.htm";i:1798517689;s:90:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/header/right.htm";i:1795747102;s:93:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/header/rightBtn.htm";i:1795747102;s:82:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/index.htm";i:1798517689;s:80:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/tag.htm";i:1795747102;s:85:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/tabgroup.htm";i:1795747102;s:82:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/file.htm";i:1795747102;s:83:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/image.htm";i:1798517689;s:84:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/upload.htm";i:1797932632;s:83:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/index.htm";i:1798517689;s:87:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/temp.htm";i:1798372015;s:82:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/chat.htm";i:1795747102;s:93:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/color/temp.htm";i:1795747102;s:91:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/tag/temp.htm";i:1795747102;s:92:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/view/temp.htm";i:1795747102;s:94:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/folder/temp.htm";i:1795747102;s:91:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/tab/temp.htm";i:1795747102;s:84:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/Aikeys.htm";i:1795747102;s:89:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/folder/temp.htm";i:1795747102;s:88:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/other/temp.htm";i:1797991541;s:84:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/Jsindex.htm";i:1798518127;s:87:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/tabgroupjs.htm";i:1795747102;s:85:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/Jsindex.htm";i:1798370692;s:85:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/js.htm";i:1798371598;s:89:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/tag/js.htm";i:1795747102;s:91:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/color/js.htm";i:1795747102;s:92:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/folder/js.htm";i:1795747102;s:89:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/tab/js.htm";i:1795747102;s:90:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/file/view/js.htm";i:1795747102;s:84:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/chatJs.htm";i:1795747102;s:86:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/right/AikeysJs.htm";i:1795747102;s:92:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/screen/Jsindex.htm";i:1795747102;s:84:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/common.htm";i:1798517689;s:89:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/contextmenu.htm";i:1795747102;s:87:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/uploaddzz.htm";i:1795747102;s:88:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/uploadQCOS.htm";i:1795747102;s:90:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/uploadALIOSS.htm";i:1797932632;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_index_b3c9e3c6a2131e6c3c9231abc22bfab1_zh-CN.js" ></script><script type="text/javascript" src="dzz/pichome/template/librarylist/assets/js/common.js?<?php echo VERHASH;?>" ></script>
<!-- spark-md5.js 库-->
<script type="text/javascript" src="dzz/pichome/template/librarylist/assets/js/spark-md5.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_index_ab782fed8523cfe4f0caa49d3bc90d41_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/HeaderSort/index.js?<?php echo VERHASH;?>" ></script>
<!-- 对象存储上传sdk及上传js--><?php Hook::listen('cloudupload'); ?><script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_index_a614d2ba5901e12c5f50071a31b50696_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/screen/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_index_008d69f62f6633628bde809d5cac447c_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/ImageFile/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_index_ecc5bd7612dd874e448a21e2b52271ac_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/ImageLayout/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_index_d02c602beea64cf24dea90ce3b1ea472_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/collectdialog/index.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" type="text/css" href="dzz/pichome/template/librarylist/pc/assets/css/index.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" type="text/css" href="dzz/pichome/template/librarylist/pc/assets/css/files.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" type="text/css" href="static/scss/layout.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" href="static/css/filepress-media-mobile.css?v=1">
<script src="static/js/filepress-media-responsive.js?v=1" ></script>
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_index_381ccb7e0f87b60d9a9218b7d36b99e8_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/locale/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="dzz/pichome/template/librarylist/pc/assets/js/marked.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="dzz/pichome/template/librarylist/pc/assets/js/marked.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/jszip/jszip.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/jszip/FileSaver.min.js?<?php echo VERHASH;?>" ></script>
<style>
.ImageRightMenu{
z-index: 9000 !important;
}
</style><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=4">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="dzzoffice" class="filepress-gallery">
<el-container>
<el-header class="page-header" id="top_header" height="60px">	<div  class="h-left" style="justify-content: start;width: 240px;
    padding-right: 20px;">
<el-link :underline="false" href="index.php?mod=pichome&amp;op=library" style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon></el-link>
<el-link :underline="false" href="index.php?mod=pichome&amp;op=library"  style="color:var(--el-text-color-primary);font-size:var(--el-font-size-large)">{{ DocumentVapp.appname }}</el-link>
<el-button v-if="!ispc" class="mobile-panel-toggle" text circle icon="FolderOpened" title="分类" aria-label="分类" :aria-expanded="MobilePanel==='left'" @click="MobileTogglePanel('left')"></el-button>
<el-button v-if="!ispc" class="mobile-panel-toggle" text circle icon="InfoFilled" title="基本资料" aria-label="基本资料" :aria-expanded="MobilePanel==='right'" @click="MobileTogglePanel('right')"></el-button>
</div>

<div class="h-center" style="padding-left: 0px;">
<?php if($_GET['do'] != 'tags') { ?>
<el-input
style="width: 450px;z-index: 2000;"
class="headerkeyword"
ref="headerkeyword"
placeholder="搜索"
v-model="HeaderKeyword"
@keydown.enter="HeaderKeywordInput"
size="large">
<template #prefix>
<el-image v-if="searchData.img" style="width: 26px; height: 26px;border-radius: var(--el-border-radius-base);" :src="searchData.img" fit="cover" ></el-image>
</template>
<template #suffix>
<el-button v-if="HeaderKeyword || searchData.img" link icon="Close" style="font-size: 20px;" @click.stop="headerkeywordInputClear"></el-button>
<?php if(intval($_G['setting']['imageSearchFlag'])) { ?>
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
@show="SearchUploadPopoverShow"
@hide="SearchUploadPopoverHide">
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
@click="HeaderKeywordInput" 
type="primary" 
icon="Search" 
style="font-size: 20px;padding-top: 0;padding-bottom: 0;display: flex;align-items: center;justify-content: center;"></el-button>
</template>
</el-input>
<?php } ?>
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

<?php if($_GET['do'] != 'tags') { ?>
<el-tooltip :content="HeaderRightBtnScreen.active?'隐藏筛选':'显示筛选'" placement="bottom">
<el-button 
text 
icon="Filter" 
style="font-size: var(--el-font-size-extra-large);" 
circle  
size="large"
@click="HeaderRightBtnScreenClick(HeaderRightBtnScreen.active>0?0:1)"
:bg="!HeaderRightBtnScreen.active">
</el-button>
</el-tooltip>
<template v-if="DocumentVapp.type != 2">
<el-popover
placement="bottom"
trigger="click"
width="220"
@show="HeaderRightBtntaskShow(true)"
@hide="HeaderRightBtntaskHide">
<el-text tag="p" size="large" style="margin-bottom: 10px;" v-cloak>待完成的任务</el-text>
<el-space 
direction="vertical" 
alignment="flex-start"
style="width: 100%;" 
size="large"
:fill="true">
<template v-if="HeaderRightBtnTask.loading">
<div style="width: 100px;height: 100px;" v-loading="HeaderRightBtnTask.loading"></div>
</template>
<template v-else>
<template v-for="item in HeaderRightBtnTask.data" :key="item.id">
<div style="display: flex;align-items: center;justify-content: space-between;">
<el-text tag="b">{{item.lablename}}</el-text>
<el-text>{{item.data}}</el-text>
</div>
</template>
</template>
</el-space>
<template #reference>
<div style="margin-left: 12px;">
<el-tooltip content="任务列表" placement="bottom">

<button class="el-button el-button--large is-circle is-text" style="font-size: var(--el-font-size-extra-large);" >
<el-icon>
<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M6 42H42V6H32H30C28.6758 9.15854 26.6758 10.7378 24 10.7378C21.3242 10.7378 19.3242 9.15854 18 6H16H6V42Z" fill="none" stroke="var(--el-button-text-color)" stroke-width="3.5" stroke-linejoin="round"/><path d="M15 24L21 30L33 18" stroke="var(--el-button-text-color)" stroke-width="3.5" stroke-linecap="butt" stroke-linejoin="round"/></svg>
</el-icon>
</button>

</el-tooltip>
</div>
</template>
</el-popover>
</template>


<el-popover
placement="bottom"
trigger="click"
popper-class="isdropdown header-dropdown-menu"
@show="handleDocumentOverlay(true)"
    @hide="handleDocumentOverlay(false)">
<comsort
isrightcolumn
isleftcolumn
:defaultval="HeaderRightBtnShow"
issort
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
<?php } ?>





<script type="text/javascript">
var HeaderRightBtnMixin = {
data(){
return {
HeaderRightBtnScreen:{
active:1,
show:true
},
HeaderRightBtnTask:{
loading:true,
data:[],
time:'',
second:6000,
open:0,
},
HeaderRightBtnShow:{
display:[],//显示内容
other:'btime',//显示内容其它
order:'btime',//排序方式
sort:'desc',//升序、降序
column:['left','right'],//侧边栏
layout:'waterFall'//图片布局方式
},
}
},
methods:{
async HeaderShowChange(data){
const self = this;
this.HeaderRightBtnShow[data.type] = data.value;
switch(data.type){
case 'display':
let display = JSON.parse(JSON.stringify(data.value))
let index = display.indexOf('other');
if(index<0){
self.ImageProps.ShowMessage.other = '';
sessionStorage.removeItem('other');
}else{
display.splice(index,1);
self.ImageProps.ShowMessage.other = this.HeaderRightBtnShow.other; 
sessionStorage.setItem('other',this.HeaderRightBtnShow.other);
}
if(data.value && data.value.length){
sessionStorage.setItem('display',data.value.join(','));
}else{
sessionStorage.setItem('display','empty');
}
self.ImageProps.ShowMessage.display = display;
break;
case 'other':
sessionStorage.setItem('other',data.value);
self.ImageProps.ShowMessage.other = data.value;
break;
case 'sort':
case 'order':
sessionStorage.setItem(data.type,data.value);
this.HeaderRightBtnSubmit();
break;
case 'column':
self.$nextTick(function(){
self.$refs.RefImageLayout.updateImageData();
});
break;
case 'layout':
this.ImageProps.layout = data.value;
sessionStorage.setItem('layout',data.value);
break;
}
},

HeaderRightBtnScreenClick(val){//设置筛选显示或隐藏
var self = this;
if(this.HeaderRightBtnScreen.active == val){
return false;
}
sessionStorage.setItem('showscreen',val);
this.HeaderRightBtnScreen.active = val;
if(val){
this.Screenshow = true;
}else{
this.Screenshow = false;
}
},
async HeaderRightBtntaskShow(status){
let self = this;

if(status){
self.HeaderRightBtnTask.open=true;
self.HeaderRightBtnTask.loading = true;
}
if(self.HeaderRightBtnTask.time) clearInterval(self.HeaderRightBtnTask.time);
let {data :res} = await axios.post(MOD_URL+'&op=library&do=ajax&operation=getTaskByAppid',{
appid:self.DocumentAppid
});
if(res.success){
self.HeaderRightBtnTask.data = res.data;
this.HeaderRightBtnTask.second = parseFloat(res.queryInterval) * 1000;
if(self.HeaderRightBtnTask.second && self.HeaderRightBtnTask.open){
self.HeaderRightBtnTask.time = setInterval(self.HeaderRightBtntaskShow,self.HeaderRightBtnTask.second);
}
}

this.HeaderRightBtnTask.loading = false;
},
HeaderRightBtntaskHide(){
if(this.HeaderRightBtnTask.time){
clearInterval(this.HeaderRightBtnTask.time);
this.HeaderRightBtnTask.time = null;
}
this.HeaderRightBtnTask.open=false;
this.HeaderRightBtnTask.loading = true;
this.HeaderRightBtnTask.data = [];

},
HeaderRightBtnGetParam(){
var param = {
order:this.HeaderRightBtnShow.order,
asc:this.HeaderRightBtnShow.sort,
};
return param;
},
HeaderRightBtnSubmit(){
this.CommonGetImageData();
},
HeaderRightBtnCreate(){

},
HeaderRightBtnRefreshHash(){

}
}
}
</script><international></international>
<comavatar
:level="parseInt(<?php echo $_G['pichomelevel'];?>)"
iscollect="<?php if(defined('PICHOME_LIENCE') && (!$_G['config']['pichomeclosecollect'] || $_G['adminid'])) { } ?>"
:adminid="parseInt(<?php echo $_G['adminid'];?>)"
PICHOME_LIENCE="<?php if(defined('PICHOME_LIENCE')) { } ?>"
:uid="parseInt(<?php echo $_G['uid'];?>)"
upgrade="<?php if($_G['setting']['upgrade']) { } ?>"
version="<?php echo $_G['setting']['version'];?>"
formhash="<?php echo FORMHASH;?>">
<el-avatar size="40"><?php echo avatar_block($_G['uid']);?></el-avatar>
</comavatar>
<script type="text/javascript">
var HeaderRightMixin = {
data(){
return{
}
},
mixins:[HeaderRightBtnMixin],
methods:{
HeaderRightSlider(val){
const self = this;
if(!this.ImageParams.loading){
self.$refs.RefImageLayout.updateImageData();
}	
}
}
};
</script></div>
<script>
var HeaderMixins = {
data(){
return {
HeaderKeyword:'',
searchData:{
aid:0,
loading:false,
img:'',
},
CropBase:'',
searchImagePropover:false
}
},
created(){
var self = this;
var hash=location.hash;
var url=hash.replace('#','');
var arr = url.split('&');
for(var i in arr){
var farr = arr[i].split('=');
switch(farr[0]){
case 'keyword':
self.HeaderKeyword = decodeURI(farr[1]);
break;
}
}
},
mixins:[HeaderRightMixin],
methods:{
SearchUploadPopoverShow(){
let self = this;
self.searchImagePropover = true;
self.$refs.headerkeyword.blur();//失去焦点
},
SearchUploadPopoverHide(){
let self = this;
self.searchImagePropover = false;
},
HeaderKeywordInput(val){
this.CommonGetImageData();
},
SearchUploadChange(response,uploadFile){
let self = this;
if(self.searchData.loading)return false;
self.searchData.loading = true;
self.$refs.cameraPopover.hide();
let img = new Image();
// 设置图片的源（URL）
img.src = URL.createObjectURL(response.raw);
// 当图片加载完成时，获取其宽度和高度
img.onload = function() {
self.SearchUploadSubmit(img);

};
img.onerror = () => {
self.searchData.loading = false;
self.$message.error('加载失败');
};
return false;
},
SearchUploadSubmit(img){
let self = this;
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
self.searchData.aid = res.data.aid;
self.searchData.loading = false;
self.searchData.img = res.data.img;
sessionStorage.setItem('cropimg',res.data.img);
self.CommonGetImageData();
}else{
self.$message.error(res.data.msg || '上传失败');
}
}).catch(function (error) {
// console.log(error);
});
},
headerkeywordInputClearData(){
let self = this;
self.fheaderkeyword = '';
self.HeaderKeyword = '';
self.searchData.aid = 0;
self.searchData.loading = false;
self.searchData.img = '';
},
headerkeywordInputClear(){
let self = this;
self.headerkeywordInputClearData();
self.CommonGetImageData();
},
}
};
</script>
</el-header>
<el-container class="filepress-gallery-body">
<div v-if="!ispc && MobilePanel" class="mobile-panel-backdrop" @click="MobileClosePanel"></div>
<el-aside class="page-left" :width="LeftWidth+'px'" v-show="ispc ? HeaderRightBtnShow.column.indexOf('left')>-1 : MobilePanel==='left'">
<div v-if="!ispc" class="mobile-panel-header">
<span>分类</span>
<el-button text circle icon="Close" aria-label="关闭" @click="MobileClosePanel"></el-button>
</div><div class="left-main" style="height: calc(100% - 40px);">
<el-scrollbar @scroll="DocumentHideAllPop">
<ul class="el-menu el-menu--vertical">
<li 
class="el-menu-item" 
:class="{'is-active':LeftCurrenType==''}"
@click="LeftClick('')">
<el-icon class="icon"><Message-Box /></el-icon>
<el-text>全部</el-text>
<span class="num">{{LeftTreeSidebar.all}}</span>
</li>
<li 
class="el-menu-item" 
:class="{'is-active':LeftCurrenType=='notclassify'}"
@click="LeftClick('notclassify')">
<el-icon class="icon"><Discount /></el-icon>
<el-text>未分类</el-text>
<span class="num">{{LeftTreeSidebar.nocat}}</span>
</li>
<li 
class="el-menu-item" 
:class="{'is-active':LeftCurrenType=='nottag'}"
@click="LeftClick('nottag')">
<el-icon class="icon"><Price-Tag /></el-icon>
<el-text>未标签</el-text>
<span class="num">{{LeftTreeSidebar.notag}}</span>
</li>
<li 
v-if="DocumentVapp.type == 3 || DocumentVapp.type == 1"
class="el-menu-item" 
:class="{'is-active':LeftCurrenType=='tags'}"
@click="LeftClick('tags')">
<el-icon class="icon"><Collection-Tag /></el-icon>
<el-text>标签管理</el-text>
<span class="num">{{LeftTreeSidebar.tagnum}}</span>
</li>
<!-- <li 
class="el-menu-item" 
:class="{'is-active':LeftCurrenType=='member'}"
@click="LeftClick('member')">
<el-text>成员管理</el-text>
</li> -->
<li 
v-if="DocumentVapp.type == 3"
class="el-menu-item" 
:class="{'is-active':LeftCurrenType=='recycle'}"
@click="LeftClick('recycle')">
<el-icon  class="icon"><Delete /></el-icon>
<el-text>回收站</el-text>
<span class="num">{{LeftTreeSidebar.isrecycle}}</span>
</li>
</ul>
<div class="tree-tip">
<el-button text  @click="LeftTree.Visible=!LeftTree.Visible" style="padding: 8px 6px;">
<el-text type="info">
                    分类
<el-icon class="el-icon--right">
<template v-if="LeftTree.Visible">
<Caret-Bottom></Caret-Bottom>
</template>
<template v-else>
<Caret-Right></Caret-Right>
</template>
</el-icon>
</el-text>

</el-button>
<template v-if="DocumentVapp.type == 3">
<el-button text icon="Plus" @click.stop="LeftTreeOperation('addparent')" style="padding: 6px;width: 32px;"></el-button>
</template>
</div>
<div v-show="LeftTree.Visible" v-loading="LeftTree.loading" style="padding-right: 10px;">
<el-tree
v-if="LeftTree.show"
ref="LeftTreeRef"
lazy
node-key="fid"
draggable
@node-click="LeftTreeClick"
@node-contextmenu="LeftTreeContextmenu"
:load="LeftTreeGetFolder"
:current-node-key="LeftTree.Currentkey"
:expand-on-click-node="false"
:default-expanded-keys="LeftTree.defaultOpenkeys"
highlight-current
icon="ArrowRight"
:props="{label:'fname',children: 'children',isLeaf:'leaf'}"
@node-drop="LeftTreeNodeDrop">
<template #default="{ node, data }">
    <div class="custom-tree-node el-tree-node__label">
<el-icon class="icon">
<template v-if="node.expanded">
<Folder-Opened />
</template>
<template v-else>
<Folder />
</template>
</el-icon>
<!-- <template v-if="node.data.isRename">
<el-input 
v-model.trim="data.fname" 
size="small"
:ref="'treeinput'+data.fid"
maxlength="20" 
placeholder="请输入"
@keyup.enter.native="LefttreeinputRename" 
@blur="LefttreeinputRename" />
</template>
<template v-else> -->
<div class="name" :ref="'treename'+data.fid" v-cloak v-html="node.label"></div>
<div class="num" v-if="node.expanded && parseInt(data.nosubfilenum)>0">{{data.nosubfilenum}}</div>
<div class="num" v-if="!node.expanded && parseInt(data.filenum)>0">{{data.filenum}}</div>
<!-- </template> -->
    	
    </div>
  </template>

</el-tree>
</div>
</el-scrollbar>
</div>

<div class="left-search">
<el-input
v-model="LeftTree.filterText" 
placeholder="搜索分类"
prefix-icon="Search"
clearable
@input="LeftClassifyFilterInput">
</el-input>
</div>
<el-popover
popper-class="isdropdown header-dropdown-menu"
ref="treeMenu"
    v-model:visible="LeftTreePopover.show"
:popper-style="{top: LeftTreePopover.top, left: LeftTreePopover.left}"
trigger="contextmenu"
width="auto"
:show-arrow="false"
@after-enter="handleDocumentOverlay(true)"
@before-leave="handleDocumentOverlay(false)">
    <ul class="el-dropdown-menu">
<li 
v-if="this.DocumentVapp.type == 3"
class="el-dropdown-menu__item" 
@click.stop="LeftTreeOperation('rename')">
<el-icon><Edit-Pen /></el-icon>
            改名
</li>
<li
class="el-dropdown-menu__item" 
@click="LeftTreeOperation('tagging')">
<el-icon><Setting /></el-icon>
            自动标注设置
</li>
<el-divider v-if="this.DocumentVapp.type == 3" style="margin: 4px 0;"></el-divider>
<li
v-if="this.DocumentVapp.type == 3"
class="el-dropdown-menu__item" 
@click="LeftTreeOperation('addparent')">
<el-icon><Folder-Add /></el-icon>
            新增同级文件夹
</li>
<li
v-if="this.DocumentVapp.type == 3"
class="el-dropdown-menu__item" 
@click="LeftTreeOperation('addchild')">
<el-icon><Folder-Add /></el-icon>
            新增子级文件夹
</li>

<el-divider v-if="this.DocumentVapp.type == 3" style="margin: 4px 0;"></el-divider>
<li
v-if="this.DocumentVapp.type == 3"
class="el-dropdown-menu__item" 
@click="LeftTreeOperation('delete')">
<el-icon><Delete /></el-icon>
删除文件夹
</li>
</ul>
</el-popover>
<el-dialog
custom-class="LeftTreeDialog"
    v-model="LeftTreeDialog.Visible"
    title="删除文件夹"
:close-on-click-modal="false"
:close-on-press-escape="false"
:show-close="false"
    width="30%">
<p>此操作无法恢复，确认要删除文件夹 " {{LeftTreeDialog.title}} " ？</p>
 <el-checkbox v-model="LeftTreeDialog.checked" :true-label="1" :true-label="0" label="把文件夹内项目丢到回收站" ></el-checkbox>
    <template #footer>
      <span class="dialog-footer">
<el-button @click="LeftTreeDialog.Visible = false" :disabled="LeftTreeDialog.loading">取消</el-button>
<el-button type="primary" @click="LeftTreeDelete" :loading="LeftTreeDialog.loading">确定</el-button>
      </span>
    </template>
</el-dialog>
<el-dialog
    v-model="LeftTreeDialogAdd.Visible"
    :title="LeftTreeDialogAdd.title"
:close-on-click-modal="false"
:close-on-press-escape="false"
:show-close="!LeftTreeDialogAdd.loading">
<el-form @submit.native.prevent>
<el-form-item label="名称：">
<div class="language-box">
<el-input v-model="LeftTreeDialogAdd.name" clearable  @keyup.enter="LeftTreeAdd"></el-input>
<language 
v-if="LeftTreeDialogAdd.langkey" 
:langkey="LeftTreeDialogAdd.langkey" 
@change="LeftTreeDialogAddTitle"></language>
</div>
  	
</el-form-item>
</el-form>
    <template #footer>
      <span class="dialog-footer">
<el-button @click="LeftTreeDialogAdd.Visible = false" :disabled="LeftTreeDialogAdd.loading">取消</el-button>
<el-button type="primary" @click="LeftTreeAdd" :loading="LeftTreeDialogAdd.loading">确定</el-button>
      </span>
    </template>
</el-dialog>
<el-dialog
    v-model="LeftTreeTaggingDialog.Visible"
    title="自动标注设置"
@open="LeftTreeTaggingDialogOpen">

<el-form :model="form" label-width="100px" label-suffix="：">
<template v-for="(item, index) in LeftTreeTaggingDialog.fileds">
<template v-if="item.type=='tag'"><el-form-item :label="item.name">
    <el-popover
        placement="bottom"
        :ref="'RightTagPopverRef'+item.flag"
        @before-enter="RightTagPopverShow(item)"
        @hide="handleDocumentOverlay(false);"
        width="auto"
        trigger="click">
        <div style="height: 400px" v-loading="RightTagPopver.loading">
            <el-tabs 
                v-model="RightTagPopver.leftactive"
                @tab-change="RightTagRightData(item)"
                class="right-tag-tabs" 
                tab-position="left" 
                style="height: 400px">
                <el-tab-pane label="全部标签" name="all">
                    <div style="height: 44px;">
                        <el-input
                            v-model.trim="RightTagPopver.keyword" 
                            prefix-icon="Search" 
                            placeholder="搜索"
                            @keydown.enter="RightTagPopverSearchEnter(item)"
                            @input="RightTagPopverSearch"
                            clearable></el-input>
                    </div>
                    <el-scrollbar height="356px">
                        <template v-if="RightTagPopver.keyword">
                            <el-check-tag
                                v-if="!RightTagPopver.right.searchCongruent"
                                @change="RightTagPopverSearchEnter(item)">
                                创建“{{RightTagPopver.keyword}}”标签
                                </el-check-tag>
                            <el-check-tag
                                v-for="val in RightTagPopver.right.searchdata"
                                :checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
                                @change="RightTagPopverChange(item,val)"
                                :key="val.tid">
                                {{ val.tagname }}
                                </el-check-tag>
                        </template>				
                        <template v-else>
                            <div v-if="RightTagPopver.right.recent.length" style="margin-bottom: var(--el-popover-padding);">
                                <p style="padding-bottom: var(--el-popover-padding);">常用标签</p>
                                <el-check-tag 
                                    v-for="val in RightTagPopver.right.recent"
                                    :checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
                                    @change="RightTagPopverChange(item,val)"
                                    :key="val.tid">
                                    {{ val.tagname }}
                                    </el-check-tag>
                            </div>
                            <template v-for="fitem in RightTagPopver.right.data">
                                <div style="margin-bottom: var(--el-popover-padding);">
                                    <p style="padding-bottom: var(--el-popover-padding);">{{fitem.text}}({{fitem.num}})</p>
                                    <el-check-tag 
                                        v-for="val in fitem.data"
                                        :checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
                                        @change="RightTagPopverChange(item,val)"
                                        :key="val.tid">
                                        {{ val.tagname }}
                                    </el-check-tag>
                                </div>
                            </template>
                        </template>
                        
                    </el-scrollbar>
                </el-tab-pane>
                <el-tab-pane 
                    v-for="fitem in RightTagPopver.left" 
                    :label="fitem.text"
                    :name="fitem.cid">
                    <div v-loading="RightTagPopver.right.loading" style="height: 400px;">
                        <p style="padding-bottom: var(--el-popover-padding);display: flex;align-items: center;">{{fitem.text}}({{fitem.num}})<el-icon style="margin-left: 8px;cursor: pointer;" @click="RightTagPopverAddTag(item)"><Circle-Plus /></el-icon></p>
                        <el-scrollbar height="368px" v-if="!RightTagPopver.right.loading">
                            <el-check-tag
                                v-for="val in RightTagPopver.right.data"
                                :checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
                                @change="RightTagPopverChange(item,val)"
                                :key="val.tid">
                                {{ val.tagname }}
                            </el-check-tag>
                        </el-scrollbar>
                    </div>
                </el-tab-pane>
            </el-tabs>
        </div>
        <template #reference>
            <div class="el-textarea">
                <div class="el-textarea__inner tag-box" style="min-height: 31px;line-height: 31px;">
                    <span v-if="!item.data.length" style="color:var(--el-text-color-placeholder);font-size: var(--el-font-size-base);vertical-align: text-bottom;">标签</span>	
                    <el-tag
                        v-for="tag in item.data"
                        @close="RightFileTagDelete(item.flag,tag)"
                        :key="tag.tid"
                        disable-transitions
                        type="info"
                        closable>
                        {{tag.tagname}}
                    </el-tag>
                </div>
            </div>
            
        </template>
    </el-popover>
</el-form-item></template>
<template v-else-if="item.type=='tabgroup'"><el-form-item :label="item.name">
    <div class="tag-box" style="min-height: 31px;">
        <el-tag
            v-for="folder in item.data"
            :key="folder.tid"
            disable-transitions
            type="info"
            closable
            @close="LeftTabDelete(folder.tid,item.flag,index)">
            <!-- <el-icon><Folder /></el-icon> -->
            {{folder.tabname}}
        </el-tag>
        <el-popover
            placement="bottom"
            @before-enter="LeftTabPopverShow(item.flag,index)"
            @after-leave="LeftTabPopverHide(item.flag,index)"
            width="auto"
            trigger="click">
            <div class="popbox-body" style="padding: 5px 10px;width:850px;height: 480px; overflow:hidden;max-height: unset;">
                <iframe frameborder="0" width="100%" height="100%"  :src="item.iframe"></iframe>
            </div>
            <template #reference>
                <el-icon style="color: var(--el-color-info);vertical-align: middle;cursor:pointer;"><Circle-Plus-Filled /></el-icon>
            </template>
        </el-popover>
        
    </div>
</el-form-item>



</template>
</template>

</el-form>
    <template #footer>
      <span class="dialog-footer">
<el-button @click="LeftTreeTaggingDialog.Visible = false" :disabled="LeftTreeTaggingDialog.loading">取消</el-button>
<el-button type="primary" @click="LeftTabSubmit" :loading="LeftTreeTaggingDialog.loading">确定</el-button>
      </span>
    </template>
</el-dialog>

<div 
class="panel-resize-handle"
@mousedown.prevent="LeftdragControllerDiv"
:style="{position: 'absolute',height: '100%',width: '4px',top: '0',left: LeftWidth-2+'px',cursor: 'col-resize','z-index': 100}" 
ref="leftResize" 
id="leftResize"></div>
<div v-if="DocumentOverlay.left" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>
</el-aside>
<el-container class="filepress-gallery-content">
<el-header v-show="Screenshow" height="50px" style="padding: 0px 8px;padding-bottom: 4px;position: relative;">
<dzz-screen
ref="ScreenBoxRef"
:resize="DocumentResize"
:props="ScreenProps"
:headerkeyword="HeaderKeyword"
:defaultparam="ScreenParam"
@submit="CommonGetImageData"
@visible="handleDocumentOverlay"
:appid="DocumentAppid"
:hassub="hassub">
</dzz-screen>
<div v-if="DocumentOverlay.screen" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>
</el-header>
<el-main 
class="dzz-container" 
style="overflow: hidden;padding: 0;position: relative;" 
ref="onloadCon">
<el-scrollbar id="main_scrollbar" class="main_scrollbar" ref="MainscrollbarRef" @scroll="HandleElScrollbar"  v-loading="main_scrollbar_loading">
<div 
v-show="DocumentDropActive"
class="drag-upload el-upload-dragger is-dragover"
style="position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: flex;justify-content: center;align-items: center;z-index: 7000;background: rgb(64,158,255,0.4);">
<div class="el-upload__text" style="color: #FFFFFF;font-size: 26px;">将文件拖到此处</div>
</div>
<div id="files_box" v-if="fileparam.show" style="padding: 0 8px;" @click="FileBoxclick">
    <div class="file-headers">
        <span class="cannot-select" style="cursor: pointer;font-size: 14px;" @click.stop="fileparam.visible = !fileparam.visible">
            子文件夹（{{filedata.total}}）
            <el-icon>
                <Caret-Bottom v-show="fileparam.visible"></Caret-Bottom>
                <Caret-Right v-show="!fileparam.visible"></Caret-Right>
            </el-icon>
        </span>
        <div @click.stop class="cannot-select">
            <el-checkbox 
                v-model="hassub" 
                :true-label="1" 
                :false-label="0" 
                label="显示子文件夹内容"
                @change="ImageDataIsExpandedChange"></el-checkbox>
        </div>
    </div>
    <div v-show="fileparam.visible">
        <Image-File
            ref="ImageFileRef"
            :layout="ImageProps.layout"
            :hassub="hassub"
            :filedata="fileparam"
            :perpage="50"
            @click="Fileclick"
            @dblclick="Filedblclick"
            @contextmenu="FileContextmenu"
            @operation="FileOperation"
            @complete="FileComplete">
        </Image-File>
    </div>
</div>
<el-popover
popper-class="isdropdown header-dropdown-menu"
trigger="click"
ref="fileMenu"
    v-model:visible="fileMunu.show"
:popper-style="{top: fileMunu.top, left: fileMunu.left}"
width="auto"
:show-arrow="false">
    <ul class="el-dropdown-menu">
<li 
class="el-dropdown-menu__item" 
@click="FileMenuOperation('rename')">
<el-icon><Edit-Pen /></el-icon>
            改名
</li>
<li
class="el-dropdown-menu__item" 
@click="FileMenuOperation('delete')">
<el-icon><Delete /></el-icon>
            删除文件夹
</li>
</ul>

</el-popover>
<script>
    const FileMixins = {
        data(){
            return {
                hassub:1,
                fileparam:{
                    visible:true,
                    //是否显示文件夹目录
show:false,
                    //文件夹目录参数
                    param:{},
                    //文件夹目录请求地址
                    url:'<?php echo MOD_URL;?>&op=library&do=filelist&operation=folderlist',
                    //重命名链接
                    renameurl:'<?php echo MOD_URL;?>&op=library&do=folder&operation=rename'
                },
                filedata:{
                    data:[],
                    total:0,
},
                fileMunu:{
show:false,
data:null,
top:0,
left:0
},
            }
        },
        methods:{
            FileComplete(data){//完成事件
                this.filedata.data = data.data;
                this.filedata.total = data.total;
            },
            Fileclick(checkeds){//点击事件
            	const self = this;
                self.$nextTick(function(){
self.$refs.RefImageLayout.EmpytCheckedKeys();
                if(checkeds && checkeds.length == 1 && self.RightActivefid.length == checkeds.length && self.RightActivefid[0] == checkeds[0]){
                    return false;
                }
                self.RightParamClean();
                self.RightType = 'folder';

self.RightActivefid = checkeds;
self.RightGetData();
                })
            },
FileBoxclick(e){//box点击事件
const self = this;
            	self.$refs.RefImageLayout.EmpytCheckedKeys();
self.$refs.ImageFileRef.EmpytActivefid();
self.RightParamClean();
if(this.LeftCurrenType == 'filelist'){
self.RightType = 'folder';
self.RightActivefid = [this.LeftTree.Currentkey];
}else{
self.RightType = this.LeftCurrenType;
}
self.$nextTick(function(){
self.RightGetData();
})

            },
            Filedblclick(item){//双击事件
                var self = this;
var pathkey = item.pathkey.split(self.DocumentAppid);
var pathkeys = [];
for(var i in pathkey){
if(pathkey[i]){
pathkeys.push(pathkey[i]+self.DocumentAppid);
}
}
if(pathkeys.length){
pathkeys.splice(pathkeys.length-1,1)
self.LeftTree.defaultOpenkeysInit = pathkeys;
self.LeftTree.defaultOpenkeys = pathkeys;
}
self.LeftTree.Currentkey = item.fid;
self.ScreenParam.fids = item.fid;
self.$refs.LeftTreeRef.setCurrentKey(item.fid);
self.LeftCurrenType = 'filelist'
self.$refs.ScreenBoxRef.DeleteAll();
self.$nextTick(function(){
self.RightParamClean();
self.RightType = 'folder';
self.RightActivefid = [item.fid];
self.CommonGetImageData();
self.RightGetData();
});
            },
            FileContextmenu(item){//右键事件
                var self = this;
this.DocumentHideAllPop();
if(this.DocumentVapp.type != 3){
self.Fileclick([item.fid]);
return false;
}
let menu = self.$refs.fileMenu.popperRef.contentRef;
var evt = event || window.event;
var clientWidth = document.documentElement.clientWidth || document.body.clientWidth ;
var scrollLeft = document.documentElement.scrollLeft || document.body.scrollLeft;
 
var clientHeight = document.documentElement.clientHeight || document.body.clientHeight ;
var scrollTop = document.documentElement.scrollTop || document.body.scrollTop ;

//给left和top分别赋值为鼠标的位置；
self.fileMunu.left = evt.pageX+"px";
self.fileMunu.top = evt.pageY+"px";
//如果鼠标右边放不下菜单，就把left的值的改了
if(evt.pageX+100>clientWidth+scrollLeft){//菜单应该在鼠标左边；
var left1 = evt.pageX-100;
self.fileMunu.left = left1+"px";
}
//如果鼠标下边放不下菜单，就把top的值的改了
if(evt.pageY+100>clientHeight+scrollTop){
var top1 = (evt.pageY-100);
self.fileMunu.top = top1+"px";
}
this.fileMunu.data = item;
self.$nextTick(function(){
                    self.fileMunu.show = true;
    self.Fileclick([item.fid]);
                });
            },
            FileOperation({type,id,text}){//重命名
                let self = this;
                if(type == 'rename'){
                    var node = self.$refs.LeftTreeRef.getNode(id);
                    if(node){
                        node.data.fname = text;
                        node.data.pfname = text;
                    }
                }
                
            },
            //设置获取文件夹参数
FileSetParam(){
var self = this;
                if(this.LeftCurrenType != 'filelist'){
                    this.fileparam.show = false;
                    return false;
                }
var param = {
appid:this.DocumentAppid,
fid:this.LeftTree.Currentkey,
};
if(this.HeaderKeyword){
param['keyword'] = this.HeaderKeyword;
}
this.fileparam.param = param;
                this.fileparam.show = true;
                self.$nextTick(function(){
                	self.$refs.ImageFileRef.Init();
                });
},
            FileMenuOperation(type){
var self = this;
this.fileMunu.show = false;
if(type == 'rename'){
self.$refs.ImageFileRef.Rename(this.fileMunu.data.fid)
}else if(type == 'delete'){
this.LeftTreeDialog.fid = JSON.parse(JSON.stringify(this.fileMunu.data.fid));
if(parseInt(this.fileMunu.data.filenum)){
this.LeftTreeDialog.title = this.fileMunu.data.fname;
this.LeftTreeDialog.Visible = true;
}else{
this.LeftTreeDelete();
}

}
},
ImageDataIsExpandedChange(val){
sessionStorage.setItem('hassub',val);
},
        }
    }
</script><Image-Layout 
ref="RefImageLayout"
:layout="ImageProps.layout"
:props="ImageProps.operation"
:showmessage="ImageProps.ShowMessage"
url="<?php echo MOD_URL;?>&op=library&do=filelist&operation=filelist"
:urlparam="ImageProps.urlparam"
:hassub="hassub"
:filedata="filedata"
@dblclick="ImageDetails"
@click="MobileImageClick"
@dragselect="Imagedragselect"
@contextmenu="ImageContextmenu"
@returnparam="Imagereturnparam"
:isborder="false"
:isdownbtn="false"
:scrollref="scrollref"
:isdown="false"
:screenshow="Screenshow"
:islikeness="true"
apptype="pichome">
<template v-slot:operation="{ data, active }">
<template  v-if="data.share || data.down">
<template v-if="ImageProps.layout=='rowGrid' || ImageProps.layout=='imageList' || ImageProps.layout=='waterFall'">
<div class="operation-box" @click.stop  :style="{opacity:data.isdropdown?1:''}">
<el-dropdown @command="ImageOperationf" @visible-change="data.isdropdown = !data.isdropdown">
<span class="operation-btn">
<el-icon><More-Filled /></el-icon>
</span>
<template #dropdown>
<el-dropdown-menu>
<el-dropdown-item 
v-if="data.share" 
:command="ImageOperationVal('share',data)">
<el-icon><Share /></el-icon>
                                    分享
</el-dropdown-item>
<el-dropdown-item 
v-if="data.download"
:command="ImageOperationVal('down',data)"
class="circulars">
<el-icon><Download /></el-icon>
下载
</el-dropdown-item>
<el-dropdown-item 
v-if="parseInt(data.collection)" 
:command="ImageOperationVal('collect',data)">
<el-icon><Collection /></el-icon>
收藏
</el-dropdown-item>
<el-dropdown-item 
v-if="parseInt(data.allowImageSearch)" 
:command="ImageOperationVal('search',data)"
@click.stop>
<el-icon><Search /></el-icon>
                                    以图搜图
</el-dropdown-item>
<el-dropdown-item 
:command="ImageOperationVal('publish',data)"
@click.stop>
<el-icon><Position /></el-icon>
                                    发布
</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>
</div>
</template>
<template v-else>
<el-dropdown @command="ImageOperationf">
<el-button :plain="active" style="margin-left: 12px;" icon="MoreFilled"></el-button>
<template #dropdown>
<el-dropdown-menu>
<el-dropdown-item 
v-if="data.share" 
:command="ImageOperationVal('share',data)">
<el-icon><Share /></el-icon>
分享
</el-dropdown-item>
<el-dropdown-item v-if="data.download" 
:command="ImageOperationVal('down',data)"
class="circulars">
<el-icon><Download /></el-icon>
下载
</el-dropdown-item>
<el-dropdown-item 
v-if="parseInt(data.collection)" 
:command="ImageOperationVal('collect',data)">
<el-icon><Collection /></el-icon>
收藏
</el-dropdown-item>
<el-dropdown-item 
v-if="parseInt(data.allowImageSearch)" 
:command="ImageOperationVal('search',data)"
@click.stop>
<el-icon><Search /></el-icon>
以图搜图
</el-dropdown-item>
<el-dropdown-item 
:command="ImageOperationVal('publish',data)"
@click.stop>
<el-icon><Position /></el-icon>
                                    发布
</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>

</template>
</template>

        
    </template>


</Image-Layout>

<el-popover
popper-class="isdropdown header-dropdown-menu"
trigger="click"
ref="ImageRightMenu"
:popper-style="{top: ImageMenu.top, left: ImageMenu.left}"
    v-model:visible="ImageMenu.show"
width="auto"
:show-arrow="false">
    <ul class="el-dropdown-menu">
<template v-if="DocumentVapp.type == 3 || DocumentVapp.type == 1">
<li 
class="el-dropdown-menu__item" 
v-show="ImageMenu.operation.cove"
@click.stop.native="ImageOperation('cover')">
<i class="el-icon">
<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" data-v-029747aa=""><path fill="currentColor" d="M160 160v704h704V160H160zm-32-64h768a32 32 0 0 1 32 32v768a32 32 0 0 1-32 32H128a32 32 0 0 1-32-32V128a32 32 0 0 1 32-32z"></path><path fill="currentColor" d="M384 288q64 0 64 64t-64 64q-64 0-64-64t64-64zM185.408 876.992l-50.816-38.912L350.72 556.032a96 96 0 0 1 134.592-17.856l1.856 1.472 122.88 99.136a32 32 0 0 0 44.992-4.864l216-269.888 49.92 39.936-215.808 269.824-.256.32a96 96 0 0 1-135.04 14.464l-122.88-99.072-.64-.512a32 32 0 0 0-44.8 5.952L185.408 876.992z"></path></svg>
</i>
设为文件夹封面
</li>
<li v-if="ImageMenu.operation.cove" class="el-dropdown-menu__item--divided"></li>
</template>

<li
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.share && ImageMenu.data.share" 
@click.stop="ImageOperation('share')">
<el-icon><Share /></el-icon>
分享
</li>
<li
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.down && ImageMenu.data.download"
@click.stop="ImageOperation('down')">
<el-icon><Download /></el-icon>
<template v-if="ImageParam.checkedKdys.length>1">
打包下载
</template>
<template v-else>
下载
</template>
</li>
<li 
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.link"
@click.stop="ImageOperation('link')">
<el-icon>
<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" data-v-029747aa=""><path fill="currentColor" d="M715.648 625.152 670.4 579.904l90.496-90.56c75.008-74.944 85.12-186.368 22.656-248.896-62.528-62.464-173.952-52.352-248.96 22.656L444.16 353.6l-45.248-45.248 90.496-90.496c100.032-99.968 251.968-110.08 339.456-22.656 87.488 87.488 77.312 239.424-22.656 339.456l-90.496 90.496zm-90.496 90.496-90.496 90.496C434.624 906.112 282.688 916.224 195.2 828.8c-87.488-87.488-77.312-239.424 22.656-339.456l90.496-90.496 45.248 45.248-90.496 90.56c-75.008 74.944-85.12 186.368-22.656 248.896 62.528 62.464 173.952 52.352 248.96-22.656l90.496-90.496 45.248 45.248zm0-362.048 45.248 45.248L398.848 670.4 353.6 625.152 625.152 353.6z"></path></svg>
</el-icon>
            链接
</li>
<li 
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.location"
@click.stop="ImageOperation('address')">
<el-icon><Location /></el-icon>
            固定地址
</li>
<li
class="el-dropdown-menu__item" 
@click.stop="ImageOperation('publish')">
<el-icon><Position /></el-icon>
发布
</li>
<li
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.allowImageSearch"
@click.stop="ImageOperation('search')">
<el-icon><search /></el-icon>
以图搜图
</li>
<template v-if="DocumentVapp.type == 3">
<li class="el-dropdown-menu__item--divided" v-if="ImageMenu.operation.share || ImageMenu.operation.down || ImageMenu.operation.link || ImageMenu.operation.location" style="margin: 4px 0;"></li>
<li 
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.delfolder"
@click.stop="ImageOperation('folderdel')">
<el-icon><Remove /></el-icon>
                从文件夹中移除
</li>
<li 
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.delete"
@click.stop="ImageOperation('delete')">
<el-icon><Milk-Tea /></el-icon>
                丢到回收站
</li>
<li
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.reduction"
@click.stop="ImageOperation('reduction')">
<el-icon><Refresh-Right /></el-icon>
还原
</li>
<li
class="el-dropdown-menu__item" 
v-if="ImageMenu.operation.permanentDelete"
@click.stop="ImageOperation('permanentDelete')">
<el-icon><Delete /></el-icon>
                永久删除
</li>
</template>

</ul>

</el-popover>
<script type="text/javascript">
var MixinImage = {
data(){
return {
islikeness:false,
recycleEmptying:false,
ImageProps:{
layout:'rowGrid',//rowGrid,imageList,waterFall
ShowMessage:{
display:[],
                    	other:null
},
urlparam:{},
operation:{
click:true,//节点是否可被选择
                    dblclick:true,//节点是否可被双击选择
                    ctrl:true,//是否开启ctrl选中
                    shift:true,//是否开启shift选中
                    contextmenu:true,//是否开启右键
                    drap:true,//是否开启拖动选中
checked:true
}
},
ImageParam:{
checkedKdys:[]
},
ImageDataParam:{
data:[]
},
ImageDataIframe:null,
ImageMenu:{
show:false,
data:null,
left:0,
top:0,
operation:{
share:false,
cove:false,
link:false,
down:false,
location:false,
delfolder:false,
delete:false,
reduction:false,
permanentDelete:false,
allowImageSearch:false
}
},
ImageIcon:{
time:'',
data:[]
},
}
},
methods:{
async ImageOperationf(data){
let self = this;
if(data.type == 'down'){

window.open(SITEURL+MOD_URL+'&op=download&dpath='+data.resourcedata.dpath);
}else if(data.type == 'collect'){
                    self.$refs.RefImageLayout.ImageQuickChangeCollect(data.resourcedata.rid)
}else if(data.type == 'search'){
self.searchData.loading = true;
let img = new Image();
// 设置图片的源（URL）
img.src = data.resourcedata.icondata;
// 当图片加载完成时，获取其宽度和高度
img.onload = function() {
self.SearchUploadSubmit(img);
};
}else if(data.type == 'publish'){
window.open('index.php?mod=publish&op=choose&ptype=1&value='+data.resourcedata.rid);
}else if(data.type == 'share'){
self.shareDialog.visible=true;
self.shareDialog.filepaths=[data.resourcedata.rid];
self.shareDialog.stype=0;
self.shareDialog.sperm=data.resourcedata.perm;
self.shareDialog.title=data.resourcedata.name;
}
},
ImageOperationVal(type,data){
return {
type:type,
resourcedata:data
};
},
ImageContextmenu(data){//右键事件
this.ImageParam.checkedKdys = data.checkedkeys;
this.RightParamClean();
this.RightType = 'file';
this.RightActiveRid = data.checkedkeys;
this.RightGetData();
const self = this;
this.DocumentHideAllPop();
let item = data.data;
let event = data.target;
if(this.fileMunu && this.fileMunu.show){
this.fileMunu.show = false;
}
if(this.LeftTreePopover && this.LeftTreePopover.show){
this.LeftTreePopover.show = false;
}
if(this.MainMenu && this.MainMenu.show){
this.MainMenu.show = false;
}
this.ImageMenu.operation = {
share:false,
cove:false,
link:false,
down:false,
location:false,
delfolder:false,
delete:false,
reduction:false,
permanentDelete:false,
allowImageSearch:false
};
if(this.LeftCurrenType == 'recycle'){
var arr = ['share','down','reduction','permanentDelete'];
}else if(this.LeftCurrenType == 'filelist'){
// if(self.RightActiveRid.length){
// 	var arr = ['delfolder','delete'];
// }else{
var arr = ['share','cove','down','location','delfolder','delete'];
if(item.link){
arr.push('link');
}

// }
}else{
// console.log(self.RightActiveRid);
// if(self.RightActiveRid.length){
// 	var arr = ['delete'];
// }else{
var arr = ['share','down','location','delete'];
if(item.link){
arr.push('link');
}
// }

}
if(parseFloat(item.allowImageSearch)){
arr.push('allowImageSearch');
}
if(!item.download){
let findex = arr.findIndex(function(current){
return current == 'down';
});
arr.splice(findex,1);
}
if(!item.share){
let findex = arr.findIndex(function(current){
return current == 'share';
});
arr.splice(findex,1);
}
for(var i in this.ImageMenu.operation){
if(arr.indexOf(i)>-1){
this.ImageMenu.operation[i] = true;
}
}

this.ImageMenu.data = item;
let status = this.RightActiveRid.length === data.checkedkeys.length && this.RightActiveRid.every((v, i) => v === data.checkedkeys[i]);
if(!status){
this.ImageClick({//单机事件
id:item.rid,
CheckedKeys:data.checkedkeys
});
}

let menu = self.$refs.ImageRightMenu.popperRef.contentRef;
var evt = event || window.event;
var clientWidth = document.documentElement.clientWidth || document.body.clientWidth ;
var scrollLeft = document.documentElement.scrollLeft || document.body.scrollLeft;

var clientHeight = document.documentElement.clientHeight || document.body.clientHeight ;
var scrollTop = document.documentElement.scrollTop || document.body.scrollTop ;
//给left和top分别赋值为鼠标的位置；
self.ImageMenu.left = evt.pageX+"px";
self.ImageMenu.top = evt.pageY+"px";
//如果鼠标右边放不下菜单，就把left的值的改了
if(evt.pageX+100>clientWidth+scrollLeft){//菜单应该在鼠标左边；
var left1 = evt.pageX-100;
self.ImageMenu.left = left1+"px";
}
//如果鼠标下边放不下菜单，就把top的值的改了
if(evt.pageY+100>clientHeight+scrollTop){
var top1 = (evt.pageY-100);
self.ImageMenu.top = top1+"px";
}

self.$nextTick(function(){
self.ImageMenu.show = true;
});
},
Imagereturnparam(data){//列表加载完成返回得参数
let self = this;
this.ImageDataParam = data;
var arr = [];
for(var i in this.ImageDataParam.data){
let index = self.ImageIcon.data.findIndex(function(current){
return current == self.ImageDataParam.data[i].rid;
});
if(!this.ImageDataParam.data[i].icondata && index < 0){
self.ImageIcon.data.push(this.ImageDataParam.data[i].rid)
}
arr.push(this.ImageDataParam.data[i].dpath)
}

if(this.ImageDataIframe){
var params = this.CommonSetParam();
params['ispage'] = this.ImageDataParam.ismore;
params['page'] = this.ImageDataParam.page;
params['total'] = this.ImageDataParam.total;
params['totalpage'] = this.ImageDataParam.totalpage;
params['perpage'] = this.ImageDataParam.perpage;
params['moreurl'] = MOD_URL+'&op=library&do=filelist&operation=filelist';
this.ImageDataIframe.sessionStorage.setItem('imgparam',JSON.stringify(params));

this.ImageDataIframe.sessionStorage.setItem('imgs',arr.join(','));
}else{
sessionStorage.setItem('imgs',arr.join(','));
}
},
ImagePageTurning(dpath){//详情翻页事件
const self = this;
self.$refs.RefImageLayout.SetScrollbarTop(dpath);
self.$refs.RefImageLayout.HandleElScrollbar();
},
ImageDetails(item){//双击事件
var arr = [];
for(var i in this.ImageDataParam.data){
arr.push(this.ImageDataParam.data[i].dpath)
}
let index = this.ImageDataParam.data.findIndex(function(current){
return current.dpath == item.dpath;
});
if(this.OpenDetailType == 'new' && this.ispc){
var params = this.CommonSetParam();
params['ispage'] = this.ImageDataParam.ismore;
params['page'] = this.ImageDataParam.page;
params['total'] = this.ImageDataParam.total;
params['totalpage'] = this.ImageDataParam.totalpage;
params['perpage'] = this.ImageDataParam.perpage;
params['moreurl'] = MOD_URL+'&op=library&do=filelist&operation=filelist';
this.ImageDataIframe = window.open('index.php?mod=details&isadmin=1#path='+item.dpath,'details');
this.ImageDataIframe.sessionStorage.setItem('imgparam',JSON.stringify(params));
this.ImageDataIframe.sessionStorage.setItem('imgs',arr.join(','));
this.ImageDataIframe.sessionStorage.setItem('selectindex',index);
this.ImageDataIframe.sessionStorage.setItem('href','<?php echo MOD_URL;?>&op=library&do=filelist#appid='+this.DocumentAppid);
}else{
sessionStorage.setItem('href','<?php echo MOD_URL;?>&op=library&do=filelist#appid='+this.DocumentAppid);
sessionStorage.setItem('selectindex', index);
sessionStorage.setItem('imgs',arr.join(','));
let div = document.createElement("div");
div.className = 'Details-Iframe';
let div1 = document.createElement("div");
div1.className = 'Details-Iframe-wrapper';
div.onclick=function(){
let div2 = document.querySelector('.Details-Iframe');
document.body.removeChild(div2);
}
div.append(div1);
document.body.appendChild(div);
let iframe = document.createElement("iframe");
iframe.style.opacity='0';
div1.append(iframe);
iframe.src = 'index.php?mod=details&opentype=current&isadmin=1#path=' + item.dpath;

}
window.removeEventListener('message', this.ImageDetailsMessage);
window.addEventListener('message', this.ImageDetailsMessage);
},
ImageDetailsMessage(event){
      	if (event.origin !== window.location.origin) {
        	return;
      	}
      	this.ImagePageTurning(event.data.dpath);
},
ImageClick({id,CheckedKeys}){//单击事件
return false;
const self = this;
if(this.LeftCurrenType == 'filelist'){
self.$refs.ImageFileRef.EmpytActivefid();
}

// if(CheckedKeys && !CheckedKeys.length){
// 	this.Imagedragselect({
// 		CheckedKeys:[]
// 	})
// 	return false;
// }
this.ImageParam.checkedKdys = CheckedKeys;
if(this.RightActiveRid.length==1 && this.RightActiveRid[0] == id){
return false;
}
this.RightParamClean();
this.RightType = 'file';
this.RightActiveRid = CheckedKeys;
this.RightGetData();
},
Imagedragselect({CheckedKeys}){
if(CheckedKeys && CheckedKeys.length){
this.ImageParam.checkedKdys = CheckedKeys;
this.RightParamClean();
this.RightType = 'file';
this.RightActiveRid = CheckedKeys;
this.RightGetData();
}else{
if(this.RightType == 'folder' && this.RightActivefid.length && this.RightActivefid[0] == this.LeftTree.Currentkey)return false;
this.RightParamClean();
if(this.LeftCurrenType == 'filelist'){
this.RightType = 'folder';
this.RightActivefid = [this.LeftTree.Currentkey];
}else{
this.RightType = JSON.parse(JSON.stringify(this.LeftCurrenType));
}
this.RightGetData();
}

},
async ImageOperation(type){
if(!this.ImageMenu.data){
return false;
}
this.ImageMenu.show = false;
let self = this;
switch(type){
case 'share'://分享

if(this.ImageParam.checkedKdys.length>1){
const result = JSON.parse(JSON.stringify(self.ImageDataParam.data.filter(item => self.ImageParam.checkedKdys.includes(item.rid))));
const element=result[0];

let title=element.name;
if(!element.ext) {
let regx = new RegExp('/\.' + element.ext + '$/i');
title = element.name.replace(regx, '') + '.'+element.ext;
}
self.shareDialog.visible=true;
self.shareDialog.filepaths=self.ImageParam.checkedKdys
self.shareDialog.stype=0;
self.shareDialog.sperm=element.perm;
self.shareDialog.title=title + '等';

}else{
self.shareDialog.visible=true;
self.shareDialog.filepaths=[self.ImageMenu.data.rid]
self.shareDialog.stype=0;
self.shareDialog.sperm=self.ImageMenu.data.perm;
self.shareDialog.title=self.ImageMenu.data.name;
}
break;
case 'cover'://设置封面
var res = await axios.post(MOD_URL+'&op=library&do=folder&operation=setfoldercover',{
fid:this.LeftTree.Currentkey,
rid:this.ImageMenu.data.rid
});
if(res.data.success){
self.$message({
  message: '设置封面成功',
  type: 'success'
});
}else{
self.$message({
  message: '设置封面失败',
  type: 'error'
});
}
break;
case 'down'://下载

if(this.ImageParam.checkedKdys.length>1){
const result = JSON.parse(JSON.stringify(self.ImageDataParam.data.filter(item => self.ImageParam.checkedKdys.includes(item.rid))));
result.forEach(element => {
element['name'] = element.name+'.'+element.ext;
});
try{self.$refs.RefImageLayout.JsZipDown(result);}catch(e){};
}else{
window.open(SITEURL+MOD_URL+'&op=download&dpath='+this.ImageMenu.data.dpath);
}

break;
case 'link'://链接
var url = this.ImageMenu.data.link;
if(url.substring(0,8)=='https://' || url.substring(0,7)=='http://'){
window.open(url);
}else{
window.open('https://'+url);
}
break;
case 'search'://以图搜图
self.searchData.loading = true;
let img = new Image();
// 设置图片的源（URL）
img.src = this.ImageMenu.data.icondata;
// 当图片加载完成时，获取其宽度和高度
img.onload = function() {
self.SearchUploadSubmit(img);
};
break;
case 'publish'://发布
let rids = '';
if(self.RightActiveRid.length > 1){
rids = self.RightActiveRid.join(',');
window.open('index.php?mod=publish&op=choose&ptype=2&value='+rids);
}else{
// let dpath = '';
// for(var i in this.ImageDataParam.data){
// 	if(self.RightActiveRid.indexOf(self.ImageDataParam.data[i].rid) > -1){
// 		dpath = this.ImageDataParam.data[i].dpath;
// 	}

// }
window.open('index.php?mod=publish&op=choose&ptype=1&value='+self.RightActiveRid[0]);
}
break;
case 'address'://固定地址
var res = await axios.post(MOD_URL+'&op=library&do=ajax&operation=realfianllypath',{path:this.ImageMenu.data.dpath});
var data = res.data;
if(data.realfianllypath){
CopyTxt(self,data.realfianllypath);
}else{
self.$message({
  message: '获取固定地址失败',
  type: 'error'
});
}
break;
case 'folderdel'://将文件从目录中移除
case 'delete'://删除文件到回收站
case 'reduction'://恢复文件
var param = {}
var operation = '';
if(self.RightActiveRid.length){
param['rids'] = self.RightActiveRid.join(',')
}else{
param['rids'] = self.ImageMenu.data.rid
}
if(type == 'folderdel'){//将文件从目录中移除
param['fid'] = this.LeftTree.Currentkey;
operation = 'removefolder';
}else if(type == 'delete'){//删除文件到回收站
operation = 'deletefile';
}else if(type == 'reduction'){//恢复文件
operation = 'recoverfile';
}
var res = await axios.post(MOD_URL+'&op=library&do=recycle&operation='+operation,param);

if(self.RightActiveRid.length){
self.$refs.RefImageLayout.DeleteData(self.RightActiveRid);
self.RightActiveRid = [];
self.Imagedragselect([]);
}else{
self.$refs.RefImageLayout.DeleteData(self.ImageMenu.data.rid);
}
self.LeftGetAllNum();
break;
case 'permanentDelete'://彻底删除
self.$messageBox.confirm(
'此操作无法恢复，确定永久删除吗?',
'永久删除',
{
confirmButtonText: '永久删除',
cancelButtonText: '取消',
type: 'warning',
icon:'QuestionFilled'
}).then(async () => {
if(self.RightActiveRid.length){
var param = {
rids:self.RightActiveRid.join(',')
}
}else{
var param = {
rids:self.ImageMenu.data.rid
}
}
var res = await axios.post(MOD_URL+'&op=library&do=recycle&operation=finallydel',param);
if(self.RightActiveRid.length){
self.$refs.RefImageLayout.DeleteData(self.RightActiveRid);
self.RightActiveRid = [];
self.Imagedragselect([]);
}else{

self.$refs.RefImageLayout.DeleteData(self.ImageMenu.data.rid);
}
self.LeftGetAllNum();
});
break;
}
},
async emptyRecycle(){//清空回收站
let self=this;

self.main_scrollbar_loading=true;
self.recycleEmptying=true;
var res = await axios.post(MOD_URL+'&op=library&do=recycle&operation=emptyrecycle',{
appid:this.DocumentAppid,
});
self.recycleEmptying=false;
if(res.data.success){
try{self.$refs.RefImageLayout.EmptyData();}catch(e){};
self.LeftGetAllNum();
}
self.main_scrollbar_loading=false;
},
async ImageGetThumb(){
let self=this;
if(!this.ImageIcon.data.length || self.ImageIcon.time){
return false;
}
self.ImageIcon.time = setInterval(async function(){
let {data: res} = await axios.post('misc.php?mod=createthumb',{
rids:self.ImageIcon.data
});
for (const key in res.data) {
const element = res.data[key];
if(element){
let index = self.ImageIcon.data.findIndex(function(current){
return current == key;
});
self.ImageIcon.data.splice(index,1);
self.$refs.RefImageLayout.UpdateData(key,'icondata',element);
}
}

if(!self.ImageIcon.data.length){
clearInterval(self.ImageIcon.time);
self.ImageIcon.time = '';
}
}, 12000);
},
},
mounted(){
var self = this;
}
};
</script>
<div class="right-toolbar">
<template v-if="DocumentVapp.type == 3 && LeftCurrenType!='recycle'">

<el-popover
ref="popoverUploadBtn"
placement="left"
v-model:visible="UploaderData.visible"
width="780px"
popper-class="uploaderdrawermodal ContextMenu"
trigger="click">
<el-container>
<el-container>
<el-aside width="130px" style="border-right: 1px solid var(--el-border-color);padding: 10px 10px 10px 0;">
<!-- <p style="padding-bottom: 17px;">如果遇到重复文件</p>
<el-radio-group v-model="UploaderData.FileType" class="ml-4">
<el-radio :label="1" >采用已有文件</el-radio>
<el-radio :label="2" >不使用已有文件</el-radio>
</el-radio-group>
<el-divider></el-divider> -->

<el-button text size="large" style="width: 100%;justify-content: left;padding: 10px;margin-bottom:10px;position: relative;">
<input style="position: absolute;opacity: 0;width: 100%;height: 100%;left: 0;top: 0;" type="file" name="files" @change="UploadChange" multiple="multiple">
<el-icon class="el-icon--left"><Upload /></el-icon>
                        上传文件
</el-button>

<el-button text size="large" style="width: 100%;justify-content: left;margin: 0;padding: 10px;position: relative;">
<input style="position: absolute;opacity: 0;width: 100%;height: 100%;left: 0;top: 0;" type="file" name="files" multiple webkitdirectory="" @change="UploadFileChange">
<el-icon class="el-icon--left">
<svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M529.664 213.333333H896a42.666667 42.666667 0 0 1 42.666667 42.666667v597.333333a42.666667 42.666667 0 0 1-42.666667 42.666667H128a42.666667 42.666667 0 0 1-42.666667-42.666667V170.666667a42.666667 42.666667 0 0 1 42.666667-42.666667h316.330667l85.333333 85.333333zM170.666667 213.333333v597.333334h682.666666V298.666667h-358.997333l-85.333333-85.333334H170.666667z m384 341.333334v170.666666h-85.333334v-170.666666H341.333333l170.666667-170.666667 170.666667 170.666667h-128z"></path></svg>
</el-icon>
                        上传文件夹
</el-button>

</el-aside>
<el-container>
<el-header height="40px" style="display: flex;justify-content: space-between;padding: 0 10px;align-items: center;border-bottom: 1px solid var(--el-border-color);">
<div>正在上传[ {{UploaderData.Total}} / {{UploaderData.Already}} ]</div>
<el-button type="primary"  text style="justify-content: left;padding: 8px 12px;" @click="UploadOperation('cancelall')">
                            全部取消
</el-button>
</el-header>
<el-main style="padding: 0 10px;">
<el-table :data="UploaderData.fdata" style="width: 100%;" height="350"  empty-text="暂无上传数据">
<el-table-column fixed  show-overflow-tooltip prop="fileName" label="文件(夹)名" ></el-table-column>
<el-table-column show-overflow-tooltip label="大小" width="80">
<template #default="scope">
{{scope.row.fileSize}}
</template>
</el-table-column>
<el-table-column show-overflow-tooltip label="进度" width="90">
<template #default="scope">
{{uploadSingleProgress(scope.row.percentage,scope.row.size)}}%
</template>
</el-table-column>
<el-table-column label="状态" align="center" width="100">
<!-- 1：上传中 2：等待上传 3：已暂停 4：上传失败 5：已完成 -->
<template #default="scope">
<template v-if="scope.row.fileStatus == 0">等待中</template>
<template v-else-if="scope.row.fileStatus == 1">验证md5</template>
<template v-else-if="scope.row.fileStatus == 2">上传中</template>
<template v-else-if="scope.row.fileStatus == 3">已完成</template>
<template v-else-if="scope.row.fileStatus == 4" :title="scope.row.error">上传失败</template>
<template v-else-if="scope.row.fileStatus == 5">已取消</template>
</template>
</el-table-column>
<el-table-column label="操作" width="100">
<template #default="scope">
<div class="head_btn">
<!-- <el-button type="info" size="small" v-if="scope.row.fileStatus == 2" @click.stop="uploaderdrawerOperation('change',scope.row)">选择</el-button> -->
<!-- <el-button type="warning" size="small" v-if="scope.row.fileStatus < 3" @click.stop="uploaderdrawerOperation('cancel',scope.row)">取消</el-button> -->

<el-button type="danger" size="small" title="删除" circle v-if="scope.row.fileStatus>3 || scope.row.fileStatus<1" @click.stop="uploaderdrawerOperation('delete',scope.row)"><el-icon><Delete /></el-icon></el-button>
<el-button type="warning" size="small" title="try_agains"  circle v-if="scope.row.fileStatus>=4" @click.stop="uploaderdrawerOperation('retry',scope.row)"><el-icon><Promotion /></el-icon></el-button>
</div>
</template>
</el-table-column>
</el-table>
</el-main>
</el-container>
</el-container>
</el-container>
<template #reference>
<div class="file-uploader">
<el-button type="primary" style="box-shadow: var(--el-box-shadow-lighter);--el-button-size: 45px;font-size: 22px;" circle size="large">
<template v-if="(parseInt(UploaderData.Total) - parseInt(UploaderData.Already)) == 0">
<el-icon><Plus /></el-icon>
</template>
<template v-else>
{{parseInt(UploaderData.Total) - parseInt(UploaderData.Already)}}
</template>
</el-button>
</div>
</template>
</el-popover>
</template>

<script>
//0等待中  1验证md5 2上传中 3上传成功 4上传失败
//Md5Status: 0:未验证；1：已经有相同文件（本库）；2：已经有相同文件（非本库）；
const UploaderMinxins = {
data() {
return {
UploaderData:{
queuenumber:5,//控制上传个数
listnumber:100,//控制列表个数
Total:0,//总上传文件树
fTotal:0,//总上传文件树

TotalSize: 0,//总上传文件大小

Already:0,//已经上传文件树
AlreadySize:0,//已经上传进度

Error:0,//上传错误数量

FileType:1,//遇到重复文件的处理方式；
data:[],//储存上传数据
fdata:[],//储存上传数据
IsCancel:false,//是否全部取消
queue:[],//上传队列
fqueue:[],//上传队列
queuenid:0,//当前上传的id
folderData:[],//储存文件夹数据
visible:false
},
clouddata:{
bz:"<?php echo $_G['setting']['defaultspacesetting']['bz'];?>",
Bucket: "<?php echo $_G['setting']['defaultspacesetting']['bucket'];?>",
Region: "<?php echo $_G['setting']['defaultspacesetting']['region'];?>",
did:parseInt("<?php echo $_G['setting']['defaultspacesetting']['did'];?>"),
remoteid:parseInt("<?php echo $_G['setting']['defaultspacesetting']['remoteid'];?>"),
uid:"<?php echo $_G['uid'];?>",
}
}
},

computed:{
uploadTotalProgress(){
return (this.UploaderData.AlreadySize/this.UploaderData.TotalSize).toFixed(2)*100;
},
uploadSingleProgress(){
return (val1,val2) => {
let per=parseInt((val1/val2).toFixed(2)*100);
if(per>100) per=100;
return per;
}
}
},
methods: {
// 选择文件夹
UploadFileChange(event,type){
var self = this;
this.UploaderData.visible=true;
let fkey = Date.parse(new Date());


if(type == 'drop'){
var files = event;
}else{
var files = event.target.files;
}
let fid = this.LeftCurrenType=='filelist'?this.LeftTree.Currentkey:'';

for(let index=0;index<files.length;index++){
this.UploaderData.fTotal ++;
let fitem = files[index];
let item = {};
item['raw'] = files[index];
item['id'] = fkey+'_'+this.UploaderData.fTotal;
item['fkey'] = fkey;
item['fid'] = fid;
item['isfolder'] = true;
item['size'] = fitem['size'];
item['webkitRelativePath'] = type == 'drop'?fitem['fullPath']:fitem['webkitRelativePath'];
item['fileStatus'] = 0;
//md5状态
item['Md5Status'] = 0;
//计算大小
item['fileSize'] = handleSize(fitem.size);
this.UploaderData.TotalSize += fitem.size;
//获取文件名
item['fileName'] = fitem.name.substring(0, fitem.name.lastIndexOf("."));
item['percentage'] = 0;
item['FileData'] = '';

if(type == 'drop'){
var relativePath = item.raw.fullPath.split('/');
}else{
var relativePath = item.raw.webkitRelativePath.split('/');
}
relativePath.pop();
item['relativePath'] = relativePath.join('/');
/*let buffer;
try {
buffer = await this.fileToBuffer(item.raw)
} catch (e) {
return false;
}
// 根据文件内容生成 hash 值
const spark = new SparkMD5.ArrayBuffer()
spark.append(buffer)
item['md5'] = spark.end();*/
//分片数据
//item['burst'] = this.UploadBurst(item.raw);//文件分片

this.UploaderData.data[item.id]=item;
this.UploaderData.Total += 1;
this.UploaderData.fqueue.push(item.id);
if(this.UploaderData.fdata.length-this.UploaderData.Error<this.UploaderData.listnumber){
this.UploaderData.fdata.push(item);
}
self.UploadQueuenids();
}

},
// 选择文件
UploadChange(event,type) {
var self = this;
this.UploaderData.visible=true;
if(type == 'drop'){
var files = event;
}else{
var files = event.target.files;
}
let fkey = Date.parse(new Date());

let fid = this.LeftCurrenType=='filelist'?this.LeftTree.Currentkey:'';

for(let index=0;index<files.length;index++){
this.UploaderData.fTotal ++;
let fitem = files[index];
let item = {};
item['raw'] = files[index];
item['id'] = fkey+'_'+this.UploaderData.fTotal;
item['fkey'] = fkey;
item['isfolder'] = false;
item['fileStatus'] = 0;
item['size'] = fitem.size;
item['fid'] = fid;
item['webkitRelativePath']='';
//md5状态
item['Md5Status'] = 0;
//计算大小
item['fileSize'] = handleSize(fitem.size);
this.UploaderData.TotalSize += fitem.size;
//获取文件名
item['fileName'] = fitem.name.substring(0, fitem.name.lastIndexOf("."));
item['percentage'] = 0;
item['FileData'] = '';



this.UploaderData.data[item.id]=item;

this.UploaderData.Total += 1;
if(this.UploaderData.fdata.length-this.UploaderData.Error<this.UploaderData.listnumber){
this.UploaderData.fdata.push(item);
}
this.UploaderData.fqueue.push(item.id);
this.UploadQueuenids();
}

},
UploadList(){
let num=this.UploaderData.listnumber-(this.UploaderData.fdata.length-this.UploaderData.Error);
let p=0;
for(let i=0;i<this.UploaderData.fqueue.length;i++){
if(p>=num) break;
let findex = this.UploaderData.fdata.findIndex((current) => {
return current.id == this.UploaderData.fqueue[i];
});
if(findex<0){
this.UploaderData.fdata.push(this.UploaderData.data[this.UploaderData.fqueue[i]]);
p++;
}
}
},
UploadQueuenids(index){
let self=this;
if(!this.UploaderData.fqueue.length){
return false;
}
this.UploadList();
if(this.UploaderData.queue.length < this.UploaderData.queuenumber){
for(let i=0;i<this.UploaderData.queuenumber-this.UploaderData.queue.length;i++){
if(this.UploaderData.fqueue.length){
let id = this.UploaderData.fqueue.shift();
this.UploaderData.queue.push(id);
let findex = this.UploaderData.fdata.findIndex((current) => {
return current.id == id;
});
if(findex<0){
this.UploaderData.fdata.push(this.UploaderData.data[id]);
}
self.UploadCarryOut(id);
}
}
}
},
async UploadCarryOut(key,item){

let self = this;
item = this.UploaderData.fdata.find((current) => {
return current.id == key;
});
if(item){
if(!item['md5']){
item['fileStatus'] = 1;
item['md5'] = await this.getSparkMd5(item.raw,item.id);
}

let param = {
md5:item['md5'],
appid:this.DocumentAppid,
}

let argments = this.UploadExportLocation(this.UploaderData.folderData,item);
if(argments.fid){
param.pfid = argments.fid;
}
if(argments.relativePath){
param.relativePath = argments.relativePath;
}
axios.post(MOD_URL+'&op=library&do=upload&operation=chkmd5',param)
.then(({data: res})=>{
if(res.success){
item['rid'] = res.data.rid;
// if(res.data.rid){
// 	item['Md5Status'] = 1;
// }else if(res.data.data){
item['Md5Status'] = 2;
item['icoarr'] = [res.data]
item['FileData'] = res.data;
// }
}else if(!res.success){
item['Md5Status'] = 3;
}else{
item['Md5Status'] = 4;
}
item['fileStatus'] = 2;
item['percentage'] = 0;
switch (item.Md5Status){
// case 1:
// 	if(self.UploaderData.FileType==1){
// 		item['fileStatus']=3;
// 		self.UploadAccomplish(item);
// 		item['percentage'] += item.size;
// 	}else{
// 		self.UploadRequestCopyuploadfile(item);
// 	}
// break;
case 2:
item['fileStatus']=3;
self.UploadAccomplish(item);
item['percentage'] += item.size;
break;
default:

self.multiupload(item);
break;
}
}).catch(function(error){
self.multiupload(item);
});

}

},

UploadRequestCopyuploadfile(item){//不使用已有文件的请求
const self = this;
let param = {
rid:item.rid,
appid:this.DocumentAppid,
}
let argments = this.UploadExportLocation(self.UploaderData.folderData,item);
if(argments.fid){
param['pfid'] = argments.fid;
}
if(argments.relativePath){
param['relativePath'] = argments.relativePath;
}
axios.post(MOD_URL+'&op=library&do=upload&operation=copyuploadfile',param)
.then((res) => {
item['FileData'] = res.data;
self.UploadAccomplish(item);
item['percentage'] = item.size;
}).catch(function (error) {
item['fileStatus'] = 4;
item['error']=error;
self.UploadAccomplish(item);
});

},


UploadAccomplish(item){//完成上传
const self = this;

if(item){
if(item.fileStatus != 4){
item.fileStatus = 3;
this.UploaderData.Already += 1;
item.percentage = item.size;
}else{
this.UploaderData.Error += 1;
item.percentage = item.size;
}
//this.UploaderData.Already += 1;

let findex=self.UploaderData.fqueue.indexOf(item.id);
let findex1=self.UploaderData.queue.indexOf(item.id);
if(findex>-1) self.UploaderData.fqueue.splice(findex,1);
if(findex1>-1) self.UploaderData.queue.splice(findex1,1);
if(item.FileData){
let fdata=null;
let addnum=0;
if(item.FileData.icoarr){
fdata=item.FileData.icoarr[0];
addnum=parseInt(fdata.addnum);
}else{
fdata=item.FileData;
addnum=parseInt(fdata.addnum);
}
let node = self.$refs.LeftTreeRef.getNode(self.LeftTree.Currentkey);
if(item.isfolder){
let folder = item.FileData.folder;
if(folder && folder.length){

// 文件夹数据放到数组里面
this.UploadImportLocation(item,folder);
if(item.fid){
if(node){
node.loaded = false;
node.expand();
}

let status = true;
for(var f in folder){
if(folder[f].fid == self.LeftTree.Currentkey){
status = false;
continue;
}
if(status){
continue;
}
let curr = self.filedata.data.find(function(current){
return current.fid == folder[f].fid;
});
if(!curr){
var str1 = {
fid:folder[f].fid,
fname:folder[f].fname,
pfname:folder[f].fname,
filenum:folder[f].filenum?folder[f].filenum:0,
nosubfilenum:folder[f].nosubfilenum?folder[f].nosubfilenum:0,
children:[],
isRename:true,
pathkey:folder[f].pathkey,
icon: "dzz/images/extimg/unknow.png"
};
self.filedata.data.push(str1);
self.$refs.ImageFileRef.appendData(str1);

}

if(!parseInt(self.hassub)){
status = true;
}

}
}else{
let node = self.$refs.LeftTreeRef.getNode(folder[0].fid);
if(node){
node.loaded = false;
node.expand();
// self.$nextTick(function(){
// 	self.LeftParentFilenum(node);
// });
}else{
var str = {
fid:folder[0].fid,
fname:folder[0].fname,
pfname:folder[0].fname,
filenum:0,
nosubfilenum:0,
children:[],
leaf:true,
isRename:false,
pathkey:folder[0].pathkey,
pfid:0
};
self.$refs.LeftTreeRef.append(str,self.LeftTree.TopLevelNode);
}
}
}

if(addnum){
let index = self.ImageIcon.data.findIndex(function(current){
return current == fdata.rid;
});
if(!fdata.icondata && index < 0){
self.ImageIcon.data.push(fdata.rid)
}
if(!self.LeftCurrenType){
self.$refs.RefImageLayout.AppendData(fdata,'unshift');

}else{
if(parseInt(self.hassub)){
self.$refs.RefImageLayout.AppendData(fdata,'unshift');
}
}
self.$nextTick(() => {
let xnode = self.$refs.LeftTreeRef.getNode(folder[0].fid);
if(xnode) {
if(fdata.fids == xnode.data.fid){
xnode.data.nosubfilenum = parseInt(xnode.data.nosubfilenum) + 1;
}
xnode.data.filenum = parseInt(xnode.data.filenum) + 1;
self.LeftParentFilenum(xnode.parent);

}

});
if(!fdata.onlyfolderadd){
self.LeftTreeSidebar.all = parseInt(self.LeftTreeSidebar.all) + 1;
self.LeftTreeSidebar.notag = parseInt(self.LeftTreeSidebar.notag) + 1;
}
}
}else{
if(addnum){
let index = self.ImageIcon.data.findIndex(function(current){
return current == fdata.rid;
});
if(!fdata.icondata && index < 0){
self.ImageIcon.data.push(fdata.rid)
}

self.$refs.RefImageLayout.AppendData(fdata,'unshift');
if(self.LeftCurrenType == 'filelist'){
let node = self.$refs.LeftTreeRef.getNode(self.LeftTree.Currentkey);
if(node ){
node.data.nosubfilenum = parseInt(node.data.nosubfilenum) + 1;
node.data.filenum = parseInt(node.data.filenum) + 1;
self.LeftParentFilenum(node.parent);
}
}else{

if(item.FileData.fids==''){
self.LeftTreeSidebar.nocat = parseInt(self.LeftTreeSidebar.nocat) + 1;
}
}
if(!fdata.onlyfolderadd){
self.LeftTreeSidebar.all = parseInt(self.LeftTreeSidebar.all) + 1;
self.LeftTreeSidebar.notag = parseInt(self.LeftTreeSidebar.notag) + 1;
}
}
}
}
if(item.fileStatus != 4){
this.UploadCompleteDelete(item.id);
}
this.UploadQueuenids();
}
},
encode:function(keyword) {
const reg = /[\[\(\$\^\.\]\*\\\?\+\{\}\\|\)]/gi
return keyword.replace(reg, (key) => `\\${key}`)
},

UploadExportLocation(data,item,curr){//判断路径获取fid
let param = {
fid:null,
relativePath:null
};
if(item.isfolder){
if(data && data.length){
let frelativepath='';
if(item.fid){
fpath = data.find((curent) => {
return curent.fid == item.fid;
});

if(fpath && fpath.relativePath){
frelativepath=fpath.relativePath+'/';
}
}
let newp=frelativepath+item.relativePath;
let rarr=newp.split('/');
const newarr=[];
const max=rarr.length;
for(let i=0;i<max-1;i++){
rarr.pop();
if(rarr.length) newarr.push(rarr.join('/'));
}
for(let i=0;i<newarr.length;i++){
curr = data.find((curent) => {
return curent.relativePath == newarr[i];
});
if(curr) break;
}
if(curr){
param.fid = curr.fid;
let reg=new RegExp('^'+this.encode(curr.relativePath+'/'),'i');
param.relativePath = (frelativepath+item.webkitRelativePath).replace(reg,'');
}else{
if(item.webkitRelativePath){
relativePath = item.webkitRelativePath;
}
if(item.fullPath){
relativePath = item.fullPath;
}
param.relativePath = relativePath;
param.fid = item.fid;

}
}else{
let relativePath = '';
if(item.webkitRelativePath){
relativePath = item.webkitRelativePath;
}
if(item.fullPath){
relativePath = item.fullPath;
}
param.relativePath = relativePath;
param.fid = item.fid;
}	
}else{
param.fid = item.fid;
}

return param;
},
UploadImportLocation(item,folder,arr){//储存路径
if(Array.isArray(this.UploaderData.folderData)){

/*arr = this.UploaderData.folderData['key_'+item.fkey].find(function(current){
return current.relativePath == item.relativePath;
});
if(!arr){
var status = true;
var status = true;*/
let str = ''
for(let i in folder){
/*if(item.fid && status){
if(item.fid == folder[i].fid){
status = false;
continue;
}
if(status){
continue;
}
}*/
str += str?'/'+folder[i].fname:folder[i].fname;
let isstr = this.UploaderData.folderData.find(function(current){
return current.relativePath == str;
});

if(!isstr){
this.UploaderData.folderData.push({
fid:folder[i].fid,
relativePath:str
});
}

}
}
//}
},
UploadCompleteDelete(key,time=1000){//删除
let self=this;

 setTimeout(() => {
 	let findex = self.UploaderData.fdata.findIndex((current) => {
 		return current.id == key;
 	});
 if(findex>-1)	self.UploaderData.fdata.splice(findex,1);
 },time);
},

getSparkMd5(file,fileid) {
let self=this;
return new Promise((resolve, reject) => {
let blobSlice = File.prototype.slice || File.prototype.mozSlice || File.prototype.webkitSlice,
chunkSize = 20097152,                             // Read in chunks of 2MB
chunks = Math.ceil(file.size / chunkSize),
currentChunk = 0,
spark = new SparkMD5.ArrayBuffer(),
fileReader = new FileReader();
let item = self.UploaderData.data[fileid];
fileReader.onload = function (e) {
spark.append(e.target.result);                   // Append array buffer
currentChunk++;
if (currentChunk < chunks) {
loadNext();
if(item) item['percentage']=currentChunk*chunkSize;
} else {
let sparkmd5 = spark.end();
resolve(sparkmd5);
}
};

fileReader.onerror = function () {
reject(new Error('spark md5 error'))
};

function loadNext() {
let start = currentChunk * chunkSize,
end = ((start + chunkSize) >= file.size) ? file.size : start + chunkSize;
fileReader.readAsArrayBuffer(blobSlice.call(file, start, end));
}
loadNext();
});
},
uploaderdrawerOperation(action,item){
let self=this;
switch(action){
case 'delete':
let findex = this.UploaderData.fdata.findIndex((current) => {
return current.id == item.id;
});
if(findex>-1){

let findex1 = self.UploaderData.fqueue.findIndex((id) => {
return id == item.id;
});
self.UploaderData.fdata.splice(findex,1);
self.UploaderData.Total--;
if(findex1>-1) self.UploaderData.fqueue.splice(findex1,1); 
}
break;
case 'retry':
if (self.clouddata.bz === 'ALIOSS') {
self.UploaderData.Error = Math.max(0, self.UploaderData.Error - 1);
item.fileStatus = 0;
}
self.UploaderData.fqueue.push(item.id); 
this.UploadQueuenids();
break;
}

},
UploadOperation(action,item){
let self=this;
switch(action){
case 'cancel':
if(item.fileStatus>0) return;
item.fileStatus=5;
let findex=self.UploaderData.fqueue.indexOf(item.id);
if(findex>-1) self.UploaderData.fqueue.splice(findex,1);
break;
case 'cancelall':
this.UploaderData.fdata.forEach((item,index)=>{
if (self.CancelCloudUpload && item.fileStatus === 2) {
self.CancelCloudUpload(item);
return;
}
if(item.fileStatus>0) return;
item.fileStatus=5;
let findex=self.UploaderData.fqueue.indexOf(item.id);
if(findex>-1) self.UploaderData.fqueue.splice(findex,1);
});
this.UploaderData.data.forEach((item,index)=>{
if(item.fileStatus>0) return;
item.fileStatus=5;
});
break;
}
}
}
}
</script>
<el-backtop target=".main_scrollbar>.el-scrollbar__wrap" style="position: unset;margin-top: 10px;"></el-backtop>
</div>
</el-scrollbar>
<div v-if="DocumentOverlay.main" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>
</el-main>
</el-container>
<el-aside class="mainRight" style="overflow: hidden;" :width="RightWidth+'px'" v-show="ispc ? HeaderRightBtnShow.column.indexOf('right')>-1 : MobilePanel==='right'">
<div v-if="!ispc" class="mobile-panel-header">
<span>基本资料</span>
<el-button text circle icon="Close" aria-label="关闭" @click="MobileClosePanel"></el-button>
</div><template v-if="RightType == 'file'"><div class="answer-box-top" v-if="answerBox">
<el-popconfirm title="该操作无法恢复，确定清空聊天记录？"  @confirm="answersdeleteMessage" width="200">
<template #reference>
<el-text>
<el-icon><Delete /></el-icon>
                清空
</el-text>
</template>
</el-popconfirm>
<el-text @click="answerBox=false">
<el-icon><Close-Bold /></el-icon>
        关闭
</el-text>
</div>

<!-- <el-scrollbar ref="rightscrollbar"> -->
<div  ref="rightscrollbar" style="padding: 8px 18px;overflow: auto;position: relative;flex: 1;">
<div class="top-image " :class="{'top-images':RightActiveRid.length>1}">
<template v-for="img in RightData.img">
<el-image :src="img?img:'dzz/images/extimg/'+RightData.filetype+'.png'">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<div class="upload-box" v-if="Rightallowcover">
<el-upload
action=""
name="files[]"
:auto-upload="false"
accept=".gif,.jpeg,.jpg,.png,.svg,.webp"
:show-file-list="false"
:on-change="RightCoverUploadChange">
<template #trigger>
<el-button type="primary" size="small">更换封面</el-button>
</template>

</el-upload>
<el-tooltip content="恢复默认封面">
<el-button type="primary" icon="RefreshRight" @click="RightCoverRecovery" size="small"></el-button>
</el-tooltip>

</div>

</div>
<div v-show="answerBox" class="marginTop"><div class="questions-answers" ref="questions">
    <template v-for="item in answerData">
        <div class="single" :class="{'questions':item.type=='user','answers':item.type=='assistant'}">
            <div class="time">
                <el-text size="small" :type="item.type=='user'?'primary':'success'">{{item.name}}</el-text>
                <el-text size="small" :type="item.type=='user'?'primary':'success'">{{item.time}}</el-text>
            </div>
            <div class="message">
                <template v-if="item.loading">
                    <el-text tag="p">
                        <span class="dot"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </el-text>
                </template>
                <template v-else>
                    <div v-html="item.content"></div>
                </template>
            </div>
        </div>
    </template>
</div></div>
<div v-show="!answerBox">
<template v-if="RightActiveRid.length == 1"><div class="color-sequence" :gutter="2" style="margin-top: 20px;">
<template v-for="(item,key) in RightData.color">
<el-col>
<el-dropdown 
style="width: 100%;height: 100%;" 
trigger="click"
@command="RightColorCommand"
@visible-change="RightColorDropdown(item)">
<div class="color-item">
<el-tooltip
effect="dark"
:content="item"
placement="top">
<div style="width: 100%;height: 100%;" :style="{'background-color': item}"></div>
</el-tooltip>
</div>
<template #dropdown>
<el-dropdown-menu class="el-popover-color">
<el-dropdown-item  command="common">搜索相似颜色的项目</el-dropdown-item>
<el-dropdown-item divided :command="RightColorParam.base">复制&nbsp;{{RightColorParam.base}}</el-dropdown-item>
<el-dropdown-item :command="RightColorParam.rgb">复制&nbsp;{{RightColorParam.rgb}}</el-dropdown-item>
<el-dropdown-item :command="RightColorParam.rgba">复制&nbsp;{{RightColorParam.rgba}}</el-dropdown-item>
<el-dropdown-item :command="RightColorParam.hsl">复制&nbsp;{{RightColorParam.hsl}}</el-dropdown-item>
<el-dropdown-item divided :command="RightColorParam.hsv">复制&nbsp;{{RightColorParam.hsv}}</el-dropdown-item>
<el-dropdown-item :command="RightColorParam.cmyk">复制&nbsp;{{RightColorParam.cmyk}}</el-dropdown-item>
   </el-dropdown-menu>
</template>
</el-dropdown>

</el-col>
</template>
</div><p class="marginTop title">
                    文件名称
<template v-if="RightData.filenamewirte && RightActiveRid.length < 2 && RightData.Aikey.length>0 && RightData.Aikey[0].filedkey && RightData.Aikey[0].filedkey.name">
<template v-if="RightData.Aikey.length>1 || RightData.Aikey[0].filedkey.name.tpls.length > 1">
<el-popover
placement="left"
:width="150"
popper-class="isdropdown"
popper-style="padding: 0"
:disabled="RightNameaiload">
<template v-for="vitem in RightData.Aikey">
<li class="el-dropdown-menu__group" style="padding:5px 10px;color:var(--el-disabled-text-color);">{{vitem.name}}</li>
<li class="el-dropdown-menu__item" v-for="hitem in vitem.filedkey.name.tpls"  @click="!item.aiload && RightFileAikeyChange(hitem,vitem.key,item.flag);">{{hitem.name}}</li>
</template>

<template #reference>
<el-icon style="float: right;--el-loading-spinner-size:18px;"  size="large" v-loading="RightNameaiload">
<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 6H9C7.34315 6 6 7.34315 6 9V39C6 40.6569 7.34315 42 9 42H39C40.6569 42 42 40.6569 42 39V9C42 7.34315 40.6569 6 39 6Z" fill="none" stroke="currentColor" stroke-width="4"/><path d="M20 15L14 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 33V25" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 20V19" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 15L26 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 27H24" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
</el-icon>
</template>
</el-popover>
</template>
<template v-else>
<el-icon style="float: right;--el-loading-spinner-size:18px;cursor: pointer;" v-loading="RightNameaiload" @click="!RightNameaiload && RightFileAikeyChange(RightData.Aikey[0].filedkey.name.tpls[0],RightData.Aikey[0].key,'name')" size="large">
<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 6H9C7.34315 6 6 7.34315 6 9V39C6 40.6569 7.34315 42 9 42H39C40.6569 42 42 40.6569 42 39V9C42 7.34315 40.6569 6 39 6Z" fill="none" stroke="currentColor" stroke-width="4"/><path d="M20 15L14 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 33V25" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 20V19" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 15L26 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 27H24" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
</el-icon>
</template>

</template>
</p>
<div class="marginTop">
<div class="language-box">
<el-input
v-model="RightData.title"
type="textarea"
:disabled="!RightData.filenamewirte"
@change="RightFileNameChange"
:autosize="{  maxRows: 8 }"
placeholder="文件名称"></el-input>
<language 
v-if="RightData.langkey&&RightData.langkey.name" 
:langkey="RightData.langkey.name"
@change="RightDataTitleChange"></language>
</div>
</div>
</template>
<div 
v-if="RightActiveRid.length>1" 
class="marginTop" 
style="text-align: center;font-size: 12px;color: var(--el-text-color-regular);">
{{RightActiveRid.length}}个文件已选
</div>

<template v-for="(item,key) in RightData.filedsData">
<p class="marginTop title">
{{item.flag == 'desc' ? '文案内容' : item.name}}
<template v-if="RightActiveRid.length < 2 &&  RightData.Aikey.length>0 && RightData.Aikey[0].filedkey[item.flag]">
<template v-if="RightData.Aikey.length > 1  || RightData.Aikey[0].filedkey[item.flag].tpls.length>1">
<el-popover
placement="left"
:width="150"
popper-class="isdropdown"
popper-style="padding: 0"
:disabled="item.aiload">
<ul class="el-dropdown-menu" >
<template v-for="vitem in RightData.Aikey">
<template v-if="vitem['filedkey'][item.flag] && vitem['filedkey'][item.flag].tpls.length>0">
<li class="el-dropdown-menu__group" style="padding:5px 10px;color:var(--el-disabled-text-color);">{{vitem.name}}</li>
<li class="el-dropdown-menu__item" v-for="hitem in vitem['filedkey'][item.flag].tpls"   @click="!item.aiload && RightFileAikeyChange(hitem,vitem.key,item.flag)">{{hitem.name}}</li>
</template>
</template>
</ul>
<template #reference>
<el-icon style="float: right;--el-loading-spinner-size:18px;"  size="large" v-loading="item.aiload">
<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 6H9C7.34315 6 6 7.34315 6 9V39C6 40.6569 7.34315 42 9 42H39C40.6569 42 42 40.6569 42 39V9C42 7.34315 40.6569 6 39 6Z" fill="none" stroke="currentColor" stroke-width="4"/><path d="M20 15L14 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 33V25" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 20V19" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 15L26 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 27H24" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
</el-icon>
</template>
</el-popover>
</template>
<template v-else>
<el-icon style="float: right;--el-loading-spinner-size:18px;cursor: pointer;" v-loading="item.aiload" @click="!item.aiload && RightFileAikeyChange(RightData.Aikey[0].filedkey[item.flag].tpls[0],RightData.Aikey[0].key,item.flag)" size="large">
<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 6H9C7.34315 6 6 7.34315 6 9V39C6 40.6569 7.34315 42 9 42H39C40.6569 42 42 40.6569 42 39V9C42 7.34315 40.6569 6 39 6Z" fill="none" stroke="currentColor" stroke-width="4"/><path d="M20 15L14 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 33V25" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M32 20V19" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 15L26 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 27H24" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
</el-icon>
</template>

</template>
</p>
<template v-if="item.flag == 'tag'">
<div class="marginTop"><template v-if="!RightData.allowedit">
<div class="el-textarea is-disabled">
<div class="el-textarea__inner tag-box" style="min-height: 31px;line-height: 31px;">
<span v-if="!item.value.length" style="color:var(--el-text-color-placeholder);font-size: var(--el-font-size-base);vertical-align: text-bottom;">{{ item.name }}</span>	
<el-tag
v-for="tag in item.data"
:key="tag.tid"
disable-transitions
type="info">
{{tag.tagname}}
</el-tag>
</div>
</div>
</template>
<template v-else>
<el-popover
placement="left"
:ref="'RightTagPopverRef'+item.flag"
@before-enter="RightTagPopverShow(item)"
@hide="handleDocumentOverlay(false);"
width="auto"
trigger="click">
<div style="height: 400px" v-loading="RightTagPopver.loading">
<el-tabs 
v-model="RightTagPopver.leftactive"
@tab-change="RightTagRightData(item)"
class="right-tag-tabs" 
tab-position="left" 
style="height: 400px">
<el-tab-pane label="全部标签" name="all">
<div style="height: 44px;">
<el-input
v-model.trim="RightTagPopver.keyword" 
prefix-icon="Search" 
placeholder="搜索"
@keydown.enter="RightTagPopverSearchEnter(item)"
@input="RightTagPopverSearch"
clearable></el-input>
</div>
<el-scrollbar height="356px">
<template v-if="RightTagPopver.keyword">
<el-check-tag
v-if="!RightTagPopver.right.searchCongruent"
@change="RightTagPopverSearchEnter(item)">
创建“{{RightTagPopver.keyword}}”标签
</el-check-tag>
<el-check-tag
v-for="val in RightTagPopver.right.searchdata"
:checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
@change="RightTagPopverChange(item,val,key)"
:key="val.tid">
{{ val.tagname }}
</el-check-tag>
</template>				
<template v-else>
<div v-if="RightTagPopver.right.recent.length" style="margin-bottom: var(--el-popover-padding);">
<p style="padding-bottom: var(--el-popover-padding);">常用标签</p>
<el-check-tag 
v-for="val in RightTagPopver.right.recent"
:checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
@change="RightTagPopverChange(item,val,key)"
:key="val.tid">
{{ val.tagname }}
</el-check-tag>
</div>
<template v-for="fitem in RightTagPopver.right.data">
<div style="margin-bottom: var(--el-popover-padding);">
<p style="padding-bottom: var(--el-popover-padding);">{{fitem.text}}({{fitem.num}})</p>
<el-check-tag 
v-for="val in fitem.data"
:checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
@change="RightTagPopverChange(item,val,key)"
:key="val.tid">
{{ val.tagname }}
</el-check-tag>
</div>
</template>
</template>

</el-scrollbar>
</el-tab-pane>
<el-tab-pane 
v-for="fitem in RightTagPopver.left" 
:label="fitem.text"
:name="fitem.cid">
<div v-loading="RightTagPopver.right.loading" style="height: 400px;">
<p style="padding-bottom: var(--el-popover-padding);display: flex;align-items: center;">{{fitem.text}}({{fitem.num}})<el-icon style="margin-left: 8px;cursor: pointer;" @click="RightTagPopverAddTag(item)"><Circle-Plus /></el-icon></p>
<el-scrollbar height="368px" v-if="!RightTagPopver.right.loading">
<el-check-tag
v-for="val in RightTagPopver.right.data"
:checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
@change="RightTagPopverChange(item,val)"
:key="val.tid">
{{ val.tagname }}
</el-check-tag>
</el-scrollbar>
</div>
</el-tab-pane>
</el-tabs>
</div>
<template #reference>
<div class="el-textarea">
<div class="el-textarea__inner tag-box" style="min-height: 31px;line-height: 31px;">
<span v-if="!item.data.length" style="color:var(--el-text-color-placeholder);font-size: var(--el-font-size-base);vertical-align: text-bottom;">标签</span>	
<el-tag
v-for="tag in item.data"
@close="RightFileTagDelete(item.flag,tag)"
:key="tag.tid"
disable-transitions
type="info"
closable>
{{tag.tagname}}
</el-tag>
</div>
</div>

</template>
</el-popover>
</template>


</div>
</template>
<template v-if="item.flag == 'preview'"><div class="marginTop Preview-image-box">
    <div class="el-space el-space--horizontal" ref="PreviewRef" style="flex-wrap: wrap;margin-bottom: -8px;align-items: center;">
        <div class="el-space__item add" v-if="RightData.allowedit" style="padding-bottom: 8px;margin-right: 8px;">
            <el-upload
                class="upload"
                action=""
                multiple
                :auto-upload="false"
                name="files[]"
                accept=".gif,.jpeg,.jpg,.png,.svg,.webp"
                :show-file-list="false"
                :disabled="item.num?true:false"
                :on-change="RightPreviewUploadChange">
                <template #trigger>
                    <el-button style="width: 50px;height: 50px;overflow: hidden;" plain icon="Plus" v-loading="item.num?true:false"></el-button>
                </template>
            </el-upload>
        </div>
        <div class="el-space__item" style="padding-bottom: 8px;margin-right: 8px;" v-for="fitem in item.value" :key="fitem.id">
            <div class="image" :style="{cursor: RightData.allowedit?'move':'default'}">
                <el-image style="width: 50px; height: 50px;border-radius: var(--el-border-radius-base);" :src="fitem.spath" fit="cover" >
                    <template #error><div class="el-image__placeholder"></div></template>
                </el-image>
                <el-icon v-if="RightData.allowedit" class="delete" @click="RightPreviewDelete(fitem.id)"><Circle-Close-Filled /></el-icon>
            </div>
        </div>
        
    </div>
</div></template>

<template v-else-if="item.flag == 'level'">
<div class="marginTop">
<el-dropdown
:disabled="!RightData.allowedit"
@command="RightFileLevelChange">
<el-image style="width: 24px; height: 24px" :src="'static/vue_components/avatar/image/'+parseInt(RightData.level)+'.png'" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<template #dropdown>
<el-dropdown-menu>
<el-dropdown-item v-for="(item,key) in 6" :command="key">
<el-image style="width: 24px; height: 24px" :src="'static/vue_components/avatar/image/'+parseInt(key)+'.png'" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>
</div>
</template>
<template v-else-if="item.flag == 'grade'">
<div class="marginTop">
<template v-if="!RightData.allowedit">
<div class="el-rate">
<span class="el-rate__item" v-for="s in parseInt(RightData.grade)" style="cursor: default;">
<el-icon class="el-rate__icon is-active"><Star-Filled></Star-Filled></el-icon>
</span>
<span class="el-rate__item" v-for="s in 5-parseInt(RightData.grade)" style="cursor: default;">
<el-icon class="el-rate__icon"><Star></Star></el-icon>
</span>
</div>
</template>
<template v-else>
<el-rate
v-model="RightData.grade"
@change="RightFileGradeChange"
clearable></el-rate>
</template>
</div>
</template>
<template v-else-if="item.flag == 'desc'">
<div class="language-box marginTop">
<el-input
v-model="item.value"
:disabled="!RightData.allowedit"
@input="RightFileDescInput"
@change="RightFileFlushDrafts"
type="textarea"
:autosize="{  maxRows: 8 }"
:placeholder="item.name"></el-input>
<language
v-if="RightData.langkey&&RightData.langkey.desc"
:langkey="RightData.langkey.desc"
@change="RightDataDescChange"></language>
</div>
</template>
<template v-else-if="item.flag == 'fid'">
<div class="ascription-file"><div class="marginTop">
<div class="tag-box" style="min-height: 31px;">
<el-tag
v-for="folder in RightData.folder"
:key="folder.fid"
disable-transitions
type="info"
:closable="RightData.allowedit"
@close="RightFolderDelete(folder.fid)">
<!-- <el-icon><Folder /></el-icon> -->
{{folder.fname}}
</el-tag>
<template v-if="RightData.allowedit">
<el-popover
placement="left"
@before-enter="RightFolderPopverShow"
@after-leave="RightFolderPopverHide"
width="auto"
trigger="click">
<div v-loading="RightFolderPopverParam.loading" style="height:356px;">
<el-scrollbar height="356px" v-if="!RightFolderPopverParam.loading">
<el-tree
:props="{label:'fname',children: 'children',isLeaf:'leaf'}"
:load="RightFolderPopverTreeLoad" 
:default-checked-keys="RightFolderPopverParam.CheckedKeys"
:default-expanded-keys="RightFolderPopverParam.ExpandedKeys"
node-key="fid"
check-strictly
lazy 
show-checkbox
@check="RightFolderPopverTreeChange"></el-tree>
</el-scrollbar>
</div>	
<template #reference>
<el-icon style="color: var(--el-color-info);vertical-align: middle;cursor:pointer;"><Circle-Plus-Filled /></el-icon>
</template>
</el-popover>
</template>

</div>
</div></div>
</template>
<template v-else-if="item.flag == 'lang'">
<div class="marginTop">
<el-select v-model="item.value" @change="RightFileLangChange" style="width: 100%;" :disabled="!RightData.allowedit">
<el-option
v-for="fitem in item.data"
:key="fitem.name"
:label="fitem.value"
:value="fitem.name"
/>
</el-select>

</div>
</template>
<template v-else-if="item.flag == 'link'">
<div class="marginTop">
<el-input
:disabled="!RightData.allowedit"
v-model="item.value"
@input="RightFileLinkInput"
@change="RightFileFlushDrafts"
:placeholder="item.name">
<!-- <template #suffix>
<el-icon style="cursor: pointer;" class="el-input__icon"><Connection /></el-icon>
</template> -->
</el-input>
</div>
</template>

<template v-else-if="item.flag.indexOf('tabgroup')>-1"><div class="marginTop">
<div class="tag-box" style="min-height: 31px;">
<el-tag
v-for="folder in item.data"
:key="folder.tid"
disable-transitions
type="info"
:closable="RightData.allowedit"
@close="RightTabDelete(folder.tid,item.flag)">
{{folder.tabname}}
</el-tag>
<template v-if="RightData.allowedit">
<el-popover
placement="left"
@before-enter="RightTabPopverShow(item.flag)"
@after-leave="RightTabPopverHide(item.flag)"
width="auto"
trigger="click">
<div class="popbox-body" style="padding: 5px 10px;width:850px;height: 480px; overflow:hidden;max-height: unset;">
<iframe frameborder="0" width="100%" height="100%"  :src="item.iframe"></iframe>
</div>
<template #reference>
<el-icon style="color: var(--el-color-info);vertical-align: middle;cursor:pointer;"><Circle-Plus-Filled /></el-icon>
</template>
</el-popover>
</template>

</div>
</div></template>
</template>

<div class="basic-file marginTop">
<p class="marginTop" style="font-size: var(--el-font-size-base);font-weight: 700;color: var(--el-text-color-regular);">
                    基本信息</p>
<div class="marginTop">
<el-row v-if="RightActiveRid.length == 1" class="single" :gutter="12">
<el-col :span="8">格式</el-col>
<el-col :span="16" class="message">{{RightData.format}}</el-col>
</el-row>
<el-row v-if="RightActiveRid.length == 1" class="single" :gutter="12">
<el-col :span="8">上传者</el-col>
<el-col :span="16" class="message">{{RightData.username}}</el-col>
</el-row>
<el-row v-if="RightActiveRid.length == 1" class="single" :gutter="12">
<el-col :span="8">尺寸</el-col>
<el-col :span="16" class="message">{{RightData.size}}</el-col>
</el-row>
<el-row class="single" :gutter="12">
<el-col :span="8">文件大小</el-col>
<el-col :span="16" class="message">{{RightData.foldersize}}</el-col>
</el-row>
<el-row v-if="RightActiveRid.length == 1" class="single" :gutter="12">
<el-col :span="8">添加时间</el-col>
<el-col :span="16" class="message">{{RightData.btime}}</el-col>
</el-row>
<el-row v-if="RightActiveRid.length == 1" class="single" :gutter="12">
<el-col :span="8">创建时间</el-col>
<el-col :span="16" class="message">{{RightData.mtime}}</el-col>
</el-row>
<el-row v-if="RightActiveRid.length == 1" class="single" :gutter="12">
<el-col :span="8">修改时间</el-col>
<el-col :span="16" class="message">{{RightData.dateline}}</el-col>
</el-row>
</div>
</div>
</div>
</div>
<!-- </el-scrollbar>	 -->

<div class="answer-box" v-if="RightData.Aichat.length>0">
<div class="case">
<div class="grade" style="align-items:flex-start ;margin-right:auto;margin-left:0" >
<template v-if="RightData.Aichat.length>1">
<el-dropdown placement="top-start" @command="handleAIchatChange" size="large" >
<span class="el-dropdown-link" style="padding:8px">
  {{answerParam.name}}
  <el-icon class="el-icon--right">
<arrow-down />
  </el-icon>
</span>
<template #dropdown>
<el-dropdown-menu>
<el-dropdown-item v-for="aitem in RightData.Aichat" :command="aitem.key">{{aitem.name}}</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>

</template>
</div>
<div class="textarea-box">
<el-input
class="textarea-input"
v-model.trim="answer"
autosize
type="textarea"
@focus="answerFocus"
@input="answerInput"
@keydown.enter.native="sendMessage"
placeholder="Enter Submit"
></el-input>
<div class="textarea-copy el-textarea">
<div class="el-textarea__inner" style="min-height: 32px;opacity: 0;">{{answer}}</div>
</div>

</div>
<div class="grade">
<div class="icon">
<el-icon class="promotion" :class="{'disabled':answerdisabled}" @click="sendMessage"><Promotion /></el-icon>
</div>
</div>

</div>
</div><template v-if="RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'files'">
    <div style="padding: 8px 18px;">
        <template v-if="RightData.Aikey.length>1">
            <el-dropdown placement="top-start" @command="handleAIBatch">
                <el-button plain style="width: 100%;">AI批量标注</el-button>
                <template #dropdown>
                    <el-dropdown-menu>
                        <el-dropdown-item v-for="aitem in RightData.Aikey" :command="aitem.key">{{aitem.name}}</el-dropdown-item>
                    </el-dropdown-menu>
                </template>
            </el-dropdown>

        </template>
        <template v-else>
            <el-button plain style="width: 100%;" @click="Aikeys.visible=true;Aikeys.key=RightData.Aikey[0].key">AI批量标注</el-button>
        </template>
</div>
</template>
<template v-if="(RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'folder') || (RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'vapp')">
<div style="padding: 8px 18px;">
        <template v-if="RightData.Aikey.length>1">
            <el-dropdown placement="top-start" @command="handleAIBatch">
                <el-button plain style="width: 100%;">AI批量标注整个文件夹图片</el-button>
                <template #dropdown>
                    <el-dropdown-menu>
                        <el-dropdown-item v-for="aitem in RightData.Aikey" :command="aitem.key">{{aitem.name}}</el-dropdown-item>
                    </el-dropdown-menu>
                </template>
            </el-dropdown>

        </template>
        <template v-else>
            <el-button plain style="width: 100%;" @click="Aikeys.visible=true;Aikeys.key=RightData.Aikey[0].key">AI批量标注整个文件夹图片</el-button>
        </template>

</div>
</template>

<el-dialog
    v-model="Aikeys.visible"
    title="AI批量标注"
    width="500"
    @open="AikeysOpen">
    <p class="tipTxt" v-if="RightData.Aikey.length>0 && RightData.Aikey[0].type == 'files'" style="margin: 0;margin-bottom: 12px;">
        已选中
        <el-text type="warning" size="large" tag="b">{{RightActiveRid.length}}</el-text>
         个图片，选择要进行以下哪些批量操作</p>
    <el-form 
        :model="AikeysForm[Aikeys.key]"
        style="max-width: 600px" 
        label-position="top">
        <template v-for="item in this.AikeysForm[Aikeys.key]">
            <el-form-item :label="item.title">
                <el-select v-model="item.value" placeholder=" 留空则不会修改" style="width: 100%">
                    <el-option
                        v-for="fitem in item.data"
                        :key="fitem.tplid"
                        :label="fitem.name"
                        :value="fitem.tplid"
                    />
                </el-select>
            </el-form-item>
        </template>
        
    </el-form>
    <template #footer>
        <div class="dialog-footer">
            <el-button @click="Aikeys.visible = false">取消</el-button>
            <el-button type="primary" @click="AikeysSubmit">提交</el-button>
        </div>
    </template>
</el-dialog>
</template>
<template v-else-if="RightType=='folder'"><el-scrollbar>
<div style="padding: 8px 18px;">
<template v-if="RightActivefid.length == 1">
<p class="marginTop" style="font-size: var(--el-font-size-base); font-weight: 700; color: var(--el-text-color-regular);display: flex;justify-content: space-between;align-items: center;cursor: pointer;">
                文件名称
</p>
<div class="marginTop">
<div class="language-box">
<el-input
class=""
v-model="RightData.title"
type="textarea"
@change="RightFolderNameChange"
:autosize="{  maxRows: 8 }"
placeholder="文件名称"></el-input>
<language 
v-if="RightData.langkey&&RightData.langkey.fname" 
:langkey="RightData.langkey.fname"
@change="RightFolderNameLanguageChange"></language>
</div>
</div>
</template>

<p class="marginTop" style="font-size: var(--el-font-size-base); font-weight: 700; color: var(--el-text-color-regular);display: flex;justify-content: space-between;align-items: center;cursor: pointer;">
            描述
</p>
<div class="marginTop">

<div class="language-box">
<el-input
v-model="RightData.message"
@change="RightFileDescChange"
type="textarea"
:autosize="{  maxRows: 8 }"
placeholder="描述"></el-input>
<language 
v-if="RightData.langkey&&RightData.langkey.desc" 
:langkey="RightData.langkey.desc"
@change="RightDataDescChange"></language>
</div>
</div>



<template v-for="(item,key) in RightData.filedsData">
<template v-if="item.flag == 'tag'">
<p class="marginTop" style="font-size: var(--el-font-size-base); font-weight: 700; color: var(--el-text-color-regular);display: flex;justify-content: space-between;align-items: center;cursor: pointer;">
{{item.name}}
</p>
<div class="marginTop"><template v-if="!RightData.allowedit">
<div class="el-textarea is-disabled">
<div class="el-textarea__inner tag-box" style="min-height: 31px;line-height: 31px;">
<span v-if="!item.value.length" style="color:var(--el-text-color-placeholder);font-size: var(--el-font-size-base);vertical-align: text-bottom;">{{ item.name }}</span>	
<el-tag
v-for="tag in item.data"
:key="tag.tid"
disable-transitions
type="info">
{{tag.tagname}}
</el-tag>
</div>
</div>
</template>
<template v-else>
<el-popover
placement="left"
:ref="'RightTagPopverRef'+item.flag"
@before-enter="RightTagPopverShow(item)"
@hide="handleDocumentOverlay(false);"
width="auto"
trigger="click">
<div style="height: 400px" v-loading="RightTagPopver.loading">
<el-tabs 
v-model="RightTagPopver.leftactive"
@tab-change="RightTagRightData(item)"
class="right-tag-tabs" 
tab-position="left" 
style="height: 400px">
<el-tab-pane label="全部标签" name="all">
<div style="height: 44px;">
<el-input
v-model.trim="RightTagPopver.keyword" 
prefix-icon="Search" 
placeholder="搜索"
@keydown.enter="RightTagPopverSearchEnter(item)"
@input="RightTagPopverSearch"
clearable></el-input>
</div>
<el-scrollbar height="356px">
<template v-if="RightTagPopver.keyword">
<el-check-tag
v-if="!RightTagPopver.right.searchCongruent"
@change="RightTagPopverSearchEnter(item)">
创建“{{RightTagPopver.keyword}}”标签
</el-check-tag>
<el-check-tag
v-for="val in RightTagPopver.right.searchdata"
:checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
@change="RightTagPopverChange(item,val,key)"
:key="val.tid">
{{ val.tagname }}
</el-check-tag>
</template>				
<template v-else>
<div v-if="RightTagPopver.right.recent.length" style="margin-bottom: var(--el-popover-padding);">
<p style="padding-bottom: var(--el-popover-padding);">常用标签</p>
<el-check-tag 
v-for="val in RightTagPopver.right.recent"
:checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
@change="RightTagPopverChange(item,val,key)"
:key="val.tid">
{{ val.tagname }}
</el-check-tag>
</div>
<template v-for="fitem in RightTagPopver.right.data">
<div style="margin-bottom: var(--el-popover-padding);">
<p style="padding-bottom: var(--el-popover-padding);">{{fitem.text}}({{fitem.num}})</p>
<el-check-tag 
v-for="val in fitem.data"
:checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
@change="RightTagPopverChange(item,val,key)"
:key="val.tid">
{{ val.tagname }}
</el-check-tag>
</div>
</template>
</template>

</el-scrollbar>
</el-tab-pane>
<el-tab-pane 
v-for="fitem in RightTagPopver.left" 
:label="fitem.text"
:name="fitem.cid">
<div v-loading="RightTagPopver.right.loading" style="height: 400px;">
<p style="padding-bottom: var(--el-popover-padding);display: flex;align-items: center;">{{fitem.text}}({{fitem.num}})<el-icon style="margin-left: 8px;cursor: pointer;" @click="RightTagPopverAddTag(item)"><Circle-Plus /></el-icon></p>
<el-scrollbar height="368px" v-if="!RightTagPopver.right.loading">
<el-check-tag
v-for="val in RightTagPopver.right.data"
:checked="RightTagPopver.right.active.indexOf(val.tid)>-1"
@change="RightTagPopverChange(item,val)"
:key="val.tid">
{{ val.tagname }}
</el-check-tag>
</el-scrollbar>
</div>
</el-tab-pane>
</el-tabs>
</div>
<template #reference>
<div class="el-textarea">
<div class="el-textarea__inner tag-box" style="min-height: 31px;line-height: 31px;">
<span v-if="!item.data.length" style="color:var(--el-text-color-placeholder);font-size: var(--el-font-size-base);vertical-align: text-bottom;">标签</span>	
<el-tag
v-for="tag in item.data"
@close="RightFileTagDelete(item.flag,tag)"
:key="tag.tid"
disable-transitions
type="info"
closable>
{{tag.tagname}}
</el-tag>
</div>
</div>

</template>
</el-popover>
</template>


</div>
</template>
</template>



<div class="basic-file marginTop" v-if="RightData.foldenum || RightData.foldersize || RightData.dateline">
<p class="marginTop" style="font-size: var(--el-font-size-base);font-weight: 700;color: var(--el-text-color-regular);">基本信息</p>
<div class="marginTop">
<el-row v-if="RightData.foldenum" class="single" :gutter="12">
<el-col :span="8">文件数</el-col>
<el-col :span="16" class="message">{{RightData.foldenum}}</el-col>
</el-row>
<el-row v-if="RightData.foldersize" class="single" :gutter="12">
<el-col :span="8">文件大小</el-col>
<el-col :span="16" class="message">{{RightData.foldersize}}</el-col>
</el-row>
<el-row class="single" :gutter="12" v-if="RightData.dateline">
<el-col :span="8">修改时间</el-col>
<el-col :span="16" class="message">{{RightData.dateline}}</el-col>
</el-row>
</div>
</div>
</div>
</el-scrollbar><template v-if="RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'files'">
    <div style="padding: 8px 18px;">
        <template v-if="RightData.Aikey.length>1">
            <el-dropdown placement="top-start" @command="handleAIBatch">
                <el-button plain style="width: 100%;">AI批量标注</el-button>
                <template #dropdown>
                    <el-dropdown-menu>
                        <el-dropdown-item v-for="aitem in RightData.Aikey" :command="aitem.key">{{aitem.name}}</el-dropdown-item>
                    </el-dropdown-menu>
                </template>
            </el-dropdown>

        </template>
        <template v-else>
            <el-button plain style="width: 100%;" @click="Aikeys.visible=true;Aikeys.key=RightData.Aikey[0].key">AI批量标注</el-button>
        </template>
</div>
</template>
<template v-if="(RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'folder') || (RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'vapp')">
<div style="padding: 8px 18px;">
        <template v-if="RightData.Aikey.length>1">
            <el-dropdown placement="top-start" @command="handleAIBatch">
                <el-button plain style="width: 100%;">AI批量标注整个文件夹图片</el-button>
                <template #dropdown>
                    <el-dropdown-menu>
                        <el-dropdown-item v-for="aitem in RightData.Aikey" :command="aitem.key">{{aitem.name}}</el-dropdown-item>
                    </el-dropdown-menu>
                </template>
            </el-dropdown>

        </template>
        <template v-else>
            <el-button plain style="width: 100%;" @click="Aikeys.visible=true;Aikeys.key=RightData.Aikey[0].key">AI批量标注整个文件夹图片</el-button>
        </template>

</div>
</template>

<el-dialog
    v-model="Aikeys.visible"
    title="AI批量标注"
    width="500"
    @open="AikeysOpen">
    <p class="tipTxt" v-if="RightData.Aikey.length>0 && RightData.Aikey[0].type == 'files'" style="margin: 0;margin-bottom: 12px;">
        已选中
        <el-text type="warning" size="large" tag="b">{{RightActiveRid.length}}</el-text>
         个图片，选择要进行以下哪些批量操作</p>
    <el-form 
        :model="AikeysForm[Aikeys.key]"
        style="max-width: 600px" 
        label-position="top">
        <template v-for="item in this.AikeysForm[Aikeys.key]">
            <el-form-item :label="item.title">
                <el-select v-model="item.value" placeholder=" 留空则不会修改" style="width: 100%">
                    <el-option
                        v-for="fitem in item.data"
                        :key="fitem.tplid"
                        :label="fitem.name"
                        :value="fitem.tplid"
                    />
                </el-select>
            </el-form-item>
        </template>
        
    </el-form>
    <template #footer>
        <div class="dialog-footer">
            <el-button @click="Aikeys.visible = false">取消</el-button>
            <el-button type="primary" @click="AikeysSubmit">提交</el-button>
        </div>
    </template>
</el-dialog>
</template>
<template v-else><el-scrollbar>
<div style="padding: 8px 18px;">
<div class="marginTop">
<template v-if="RightType=='notclassify'">
<el-input
readonly
model-value="未分类"></el-input>
</template>
<template v-else-if="RightType=='nottag'">
<el-input
readonly
model-value="未标签"></el-input>
</template>
<template v-else-if="RightType=='recycle'">
<el-input
readonly
model-value="回收站"></el-input>
</template>
<template v-else>
<el-input
readonly
model-value="全部"></el-input>
</template>
</div>


<div class="basic-file marginTop">
<p class="marginTop" style="font-size: var(--el-font-size-base);font-weight: 700;color: var(--el-text-color-regular);">基本信息</p>
<div class="marginTop">
<el-row class="single" :gutter="12">
<el-col :span="8">文件数</el-col>
<el-col :span="16" class="message">{{RightData.foldenum}}</el-col>
</el-row>
<el-row class="single" :gutter="12">
<el-col :span="8">文件大小</el-col>
<el-col :span="16" class="message">{{RightData.foldersize}}</el-col>
</el-row>
</div>
<div class="marginTop" v-if="LeftCurrenType == 'recycle' && ImageDataParam.data && ImageDataParam.data.length">
 	<el-button type="danger" :disabled="recycleEmptying" style="width:100%;display:block" @click="emptyRecycle">
                    清空回收站</el-button>
</div>
</div>
</div>
</el-scrollbar><template v-if="RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'files'">
    <div style="padding: 8px 18px;">
        <template v-if="RightData.Aikey.length>1">
            <el-dropdown placement="top-start" @command="handleAIBatch">
                <el-button plain style="width: 100%;">AI批量标注</el-button>
                <template #dropdown>
                    <el-dropdown-menu>
                        <el-dropdown-item v-for="aitem in RightData.Aikey" :command="aitem.key">{{aitem.name}}</el-dropdown-item>
                    </el-dropdown-menu>
                </template>
            </el-dropdown>

        </template>
        <template v-else>
            <el-button plain style="width: 100%;" @click="Aikeys.visible=true;Aikeys.key=RightData.Aikey[0].key">AI批量标注</el-button>
        </template>
</div>
</template>
<template v-if="(RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'folder') || (RightData.Aikey.length>0 && RightData.Aikey[0]['type'] == 'vapp')">
<div style="padding: 8px 18px;">
        <template v-if="RightData.Aikey.length>1">
            <el-dropdown placement="top-start" @command="handleAIBatch">
                <el-button plain style="width: 100%;">AI批量标注整个文件夹图片</el-button>
                <template #dropdown>
                    <el-dropdown-menu>
                        <el-dropdown-item v-for="aitem in RightData.Aikey" :command="aitem.key">{{aitem.name}}</el-dropdown-item>
                    </el-dropdown-menu>
                </template>
            </el-dropdown>

        </template>
        <template v-else>
            <el-button plain style="width: 100%;" @click="Aikeys.visible=true;Aikeys.key=RightData.Aikey[0].key">AI批量标注整个文件夹图片</el-button>
        </template>

</div>
</template>

<el-dialog
    v-model="Aikeys.visible"
    title="AI批量标注"
    width="500"
    @open="AikeysOpen">
    <p class="tipTxt" v-if="RightData.Aikey.length>0 && RightData.Aikey[0].type == 'files'" style="margin: 0;margin-bottom: 12px;">
        已选中
        <el-text type="warning" size="large" tag="b">{{RightActiveRid.length}}</el-text>
         个图片，选择要进行以下哪些批量操作</p>
    <el-form 
        :model="AikeysForm[Aikeys.key]"
        style="max-width: 600px" 
        label-position="top">
        <template v-for="item in this.AikeysForm[Aikeys.key]">
            <el-form-item :label="item.title">
                <el-select v-model="item.value" placeholder=" 留空则不会修改" style="width: 100%">
                    <el-option
                        v-for="fitem in item.data"
                        :key="fitem.tplid"
                        :label="fitem.name"
                        :value="fitem.tplid"
                    />
                </el-select>
            </el-form-item>
        </template>
        
    </el-form>
    <template #footer>
        <div class="dialog-footer">
            <el-button @click="Aikeys.visible = false">取消</el-button>
            <el-button type="primary" @click="AikeysSubmit">提交</el-button>
        </div>
    </template>
</el-dialog>
</template>

<div 
class="panel-resize-handle"
v-show="HeaderRightBtnShow.column.indexOf('right')>-1" 
@mousedown.prevent="RightdragControllerDiv"
:style="{position: 'absolute',height: '100%',width: '4px',top: '0',right: RightWidth-2+'px',cursor: 'col-resize','z-index': 100}"></div>

<div v-if="DocumentOverlay.right" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>
</el-aside>

</el-container>

</el-container><script type="text/javascript">
let LeftTabMixin = {
data(){
return {

}
},
methods:{
LeftTabGroup(data,flag){
let curr = this.LeftTreeTaggingDialog.fileds.find(item=>item.flag==flag);
if(!curr)return false;
let val = [];

for (let index = 0; index < data.length; index++) {
const element = data[index];
                    if(!element.tabname){
element.tabname = '未命名';
}
val.push(element.tid);
}
curr.value = val;
curr.data = data;
},
async LeftTabDelete(id,flag,index){
let curr = this.LeftTreeTaggingDialog.fileds[index];
if(!curr || !curr.data.length)return false;

let tindex = curr.data.findIndex(function(current){
return parseInt(current.tid) == parseInt(id);
});
curr.data.splice(tindex,1);
let findex = curr.value.findIndex(function(current){
return parseInt(current) == parseInt(id);
});
curr.value.splice(findex,1);
},
LeftTabPopverShow(flag,index){
let curr = this.LeftTreeTaggingDialog.fileds[index];
curr.iframe = 'index.php?mod=tab&op=OutPopover&isall=1&gid='+curr.id+'&ids='+curr.value.join(',')+'&callback=lefttabgroup_callback&cacheflag='+curr.flag;
this.handleDocumentOverlay(true);
},
LeftTabPopverHide(flag,index){
let curr = this.LeftTreeTaggingDialog.fileds[index];
curr.iframe = '';
this.handleDocumentOverlay(false);
},

}
}
</script><script>
const leftMixins = {
data(){
return {
LeftCurrenType:'',
LeftWidth:260,
leftsearch:'',
LeftTreePathKeys:[],
                foldenumTimer:null,
LeftTree:{
Visible:true,
loading:false,
show:false,
filterText:'',
defaultOpenkeys:[],
Currentkey:'',
arrangement:[],
arrangementLast:[],
defaultOpenkeysSearch:[],
defaultOpenkeysInit:[],
TopLevelNode:null,
},
LeftTreePopover:{
show:false,
node:null,
renameFid:null,
left:0,
top:0
},
LeftTreeDialog:{
fid:null,
Visible:false,
title:'',
checked:1,
loading:false
},
LeftTreeDialogAdd:{
type:'',
title:'',
name:'',
langkey:'',
Visible:false,
loading:false
},
LeftTreeSidebar:{
all:0,
isrecycle:0,
nocat:0,
notag:0
},
LeftTreeTaggingDialog:{
Visible:false,
loading:false,
fileds:[]
},
}
},
mixins:[LeftTabMixin],
watch:{
'LeftTree.Currentkey':{
handler(val){
this.ScreenParam.pfids = val
},
deep:true,
},
},
created(){
var self = this;

<?php if($_GET['do'] == 'tags' ||  $_GET['do'] == 'member') { ?>
this.LeftCurrenType = '<?php echo $_GET['do'];?>';
<?php } else { ?>
var type = this.CommonGetHashParam('type',1);
var fid = this.CommonGetHashParam('fid',1);
if(fid){
this.ScreenParam.fids = fid;
this.LeftCurrenType = 'filelist';
this.LeftTree.Currentkey = fid;
this.RightType = 'folder';
this.RightActivefid = [fid];
}else{
this.LeftCurrenType = type || '';
this.RightType = type;
}

self.$nextTick(function(){
this.RightGetData();
});
<?php } ?>
},
methods:{
LeftTreeContextmenu(event,data,node){
const self = this;
this.DocumentHideAllPop();
self.LeftTreePopover.node = node;
let menu = self.$refs.treeMenu.popperRef.contentRef;
var evt = event || window.event;
var clientWidth = document.documentElement.clientWidth || document.body.clientWidth ;
var scrollLeft = document.documentElement.scrollLeft || document.body.scrollLeft;

var clientHeight = document.documentElement.clientHeight || document.body.clientHeight ;
var scrollTop = document.documentElement.scrollTop || document.body.scrollTop ;

//给left和top分别赋值为鼠标的位置；
// menu.style.left = evt.pageX+"px";
// menu.style.top = evt.pageY+"px";
this.LeftTreePopover.left = evt.pageX+"px";
this.LeftTreePopover.top = evt.pageY+"px";
//如果鼠标右边放不下菜单，就把left的值的改了
if(evt.pageX+100>clientWidth+scrollLeft){//菜单应该在鼠标左边；
var left1 = evt.pageX-100;
// menu.style.left = left1+"px";
this.LeftTreePopover.left = left1+"px";
}
//如果鼠标下边放不下菜单，就把top的值的改了
if(evt.pageY+100>clientHeight+scrollTop){
var top1 = (evt.pageY-100);
// menu.style.top = top1+"px";
this.LeftTreePopover.top = top1+"px";
}
self.$nextTick(function(){
self.LeftTreePopover.show = true;
});
},
async LeftTreeOperation(type){
var self = this;
this.LeftTreePopover.show = false;
if(type == 'rename'){
this.LeftTreeDialogAdd.langkey = this.LeftTreePopover.node.data.langkey&&this.LeftTreePopover.node.data.langkey.fname?this.LeftTreePopover.node.data.langkey.fname:'';
this.LeftTreeDialogAdd.type = type;
this.LeftTreeDialogAdd.title = '改名';
this.LeftTreeDialogAdd.name = this.LeftTreePopover.node.data.fname;
this.LeftTreeDialogAdd.Visible = true;
}else if(type == 'delete'){
this.LeftTreeDialog.fid = this.LeftTreePopover.node.data.fid;
if(parseInt(this.LeftTreePopover.node.data.filenum)){
this.LeftTreeDialog.title = this.LeftTreePopover.node.data.fname;
this.LeftTreeDialog.Visible = true;
}else{
this.LeftTreeDelete();
}
}else if(type == 'tagging'){
this.LeftTreeTaggingDialog.Visible = true;
}else if(type == 'addparent'){

this.LeftTreePopover.node = this.LeftTree.TopLevelNode;
this.LeftTreeDialogAdd.langkey = '';
this.LeftTreeDialogAdd.type = type;
this.LeftTreeDialogAdd.title = '新增同级文件夹';
this.LeftTreeDialogAdd.name = '';
this.LeftTreeDialogAdd.Visible = true;
}else if(type == 'addchild'){
this.LeftTreeDialogAdd.langkey = '';
this.LeftTreeDialogAdd.type = type;
this.LeftTreeDialogAdd.title = '新增子级文件夹';
this.LeftTreeDialogAdd.name = '';
this.LeftTreeDialogAdd.Visible = true;
}
},
async LeftGetAllNum(){
var self = this;
var {data:res} = await axios.post(MOD_URL+'&op=library&do=ajax&operation=getleftnum',{
appid:this.DocumentAppid,
});
this.LeftTreeSidebar = {
all:res.data.all,
isrecycle:res.data.isrecycle,
nocat:res.data.nocat,
notag:res.data.notag,
tagnum:res.data.tagname
};
},
async LeftTreeDelete(){
var self = this;
this.LeftTreeDialog.loading = true;
var res = await axios.post(MOD_URL+'&op=library&do=folder&operation=deletefolder',{
fid:this.LeftTreeDialog.fid,
isdelfile:this.LeftTreeDialog.checked,
});
if(res.data.success){
if(self.$refs.ImageFileRef){
self.$refs.ImageFileRef.Delete();
}
self.$refs.LeftTreeRef.remove(this.LeftTreeDialog.fid);
if(this.LeftCurrenType == 'filelist' && this.LeftTreeDialog.fid == this.LeftTree.Currentkey){
this.LeftClick('');
}
// self.$message({
// 	type:'success',
// 	message:'删除成功'
// });
window.location.reload();
}else{
self.$message({
type:'error',
message:'删除失败'
});
}
this.LeftTreeDialog.Visible = false;
this.LeftTreeDialog.loading = false;
},
LeftTreeAdd(){
let type = this.LeftTreeDialogAdd.type;
switch (type) {
case 'rename':
this.LefttreeinputRename();
break;
case 'addparent':
case 'addchild':
this.LeftTreeAddNode(type);
break;
}
},
async LeftTreeAddNode(type){
let self = this;
if(this.LeftTreeDialogAdd.name == '')return false;
if(this.LeftTreePopover.node.level>=1){
var pfid = this.LeftTreePopover.node.data.pfid;
if(type == 'addchild'){
pfid = this.LeftTreePopover.node.data.fid;
}
}else{
var pfid = '';
}
this.LeftTreeDialogAdd.loading = true;
var {data: res} = await axios.post('<?php echo MOD_URL;?>&op=library&do=folder&operation=newfolder',{
appid:this.DocumentAppid,
pfid:pfid,
foldername:this.LeftTreeDialogAdd.name
});
this.LeftTreeDialogAdd.loading = false;

var str = {
fid:res.data.fid,
fname:this.LeftTreeDialogAdd.name,
pfname:this.LeftTreeDialogAdd.name,
filenum:0,
nosubfilenum:0,
children:[],
leaf:true,
// isRename:true,
pathkey:res.data.pathkey,
pfid:pfid
};
if(this.LeftCurrenType == 'filelist' && type == 'addchild' && this.hassub){
var str1 = {
fid:res.data.fid,
fname:this.LeftTreeDialogAdd.name,
pfname:this.LeftTreeDialogAdd.name,
filenum:0,
nosubfilenum:0,
children:[],
leaf:true,
isRename:true,
pathkey:res.data.pathkey,
pfid:pfid,
icon: ""
};
self.$refs.ImageFileRef.appendData(str1);
}
if(type == 'addchild'){
if(this.LeftTreePopover.node.loaded){
this.LeftTreePopover.node.expanded = true;
self.$refs.LeftTreeRef.append(str,pfid);
}else{
this.LeftTreePopover.node.expand();
}
}else{
if(this.LeftTreePopover.node.level>0){
self.$refs.LeftTreeRef.insertAfter(str,this.LeftTreePopover.node.data.fid);
}else{
self.$refs.LeftTreeRef.append(str,this.LeftTreePopover.node);
}
}
this.LeftTreeDialogAdd.Visible = false;
},

async LefttreeinputRename(){
var self = this;
if(this.LeftTreeDialogAdd.name == ''){
this.LeftTreeDialogAdd.name = this.LeftTreePopover.node.data.fname;
return false;
}

if(this.LeftTreePopover.node.data.fname != this.LeftTreeDialogAdd.name){
this.LeftTreeDialogAdd.loading = true;
var res = await axios.post('<?php echo MOD_URL;?>&op=library&do=folder&operation=rename',{
fid:this.LeftTreePopover.node.data.fid,
name:this.LeftTreeDialogAdd.name
});
this.LeftTreeDialogAdd.loading = false;
if(res.data.success){
this.LeftTreePopover.node.data.fname = this.LeftTreeDialogAdd.name;
if(self.$refs.ImageFileRef){
self.$refs.ImageFileRef.EditData({
fid:self.LeftTreePopover.node.data.fid,
type:'fname',
value:this.LeftTreeDialogAdd.name
});
}
this.LeftTreeDialogAdd.Visible = false;
}else{
self.$message({
type:'error',
message:'修改失败'
});
}
}else{
this.LeftTreeDialogAdd.Visible = false;
}

},
LeftTreeDialogAddTitle(val){
let self = this;
this.LeftTreePopover.node.data.fname = val;
this.LeftTreeDialogAdd.name = val;
if(self.$refs.ImageFileRef){
self.$refs.ImageFileRef.EditData({
fid:self.LeftTreePopover.node.data.fid,
type:'fname',
value:val
});
}
},
LeftClick(type){
var self = this;
if (!this.ispc && this.MobileClosePanel) this.MobileClosePanel();
if(this.LeftCurrenType == type) return false;
<?php if($_GET['do'] == 'tags' ||  $_GET['do'] == 'member') { ?>
if(type == 'tags' || type == 'member'){
window.location.href = MOD_URL+`&op=library&do=${type}&appid=${this.DocumentAppid}`;
}else{

if(type){
window.location.href = MOD_URL+`&op=library&do=filelist#appid=${this.DocumentAppid}&type=${type}`;
}else{
window.location.href = MOD_URL+`&op=library&do=filelist#appid=${this.DocumentAppid}`;
}

}
<?php } else { ?>
if(type == 'tags' || type == 'member'){
window.location.href = MOD_URL+`&op=library&do=${type}&appid=${this.DocumentAppid}`;
}else{
this.LeftCurrenType = type;
this.LeftTree.Currentkey = '';
this.ScreenParam.fids = '';
if(self.$refs.LeftTreeRef){
self.$refs.LeftTreeRef.setCurrentKey();
}
self.$refs.ScreenBoxRef.DeleteAll();
this.RightParamClean();
self.headerkeywordInputClearData();
this.RightType = type;

this.CommonGetImageData();
this.RightGetData();
}
<?php } ?>
},
async LeftTreeNodeDrop(before,after,inner){
let param = {
fid:before.data.fid,
ofid:after.data.fid,
type:inner,
};
const {data: res} = await axios.post(MOD_URL+'&op=library&do=folder&operation=foldersort',param);
},
LeftTreeClick(node){
var self = this;
// if(self.DocumentIsPop){
// 	if(this.LeftCurrenType == 'filelist'){
// 		self.$refs.LeftTreeRef.setCurrentKey(this.LeftTree.Currentkey)
// 	}else{
// 		self.$refs.LeftTreeRef.setCurrentKey();
// 	}
// 	return false;
// }
if(this.LeftCurrenType == 'filelist'){
self.$refs.LeftTreeRef.setCurrentKey(this.LeftTree.Currentkey)
}
if(node.isRename){
return false;
}
if (!this.ispc && this.MobileClosePanel) this.MobileClosePanel();
<?php if($_GET['do'] == 'tags' ||  $_GET['do'] == 'member') { ?>
window.location.href = MOD_URL+`&op=library&do=filelist#appid=${this.DocumentAppid}&fid=${node.fid}`;
<?php } else { ?>
if(this.LeftCurrenType == 'filelist' && this.LeftTree.Currentkey == node.fid){
return false;
}
this.ScreenParam.fids = node.fid;
var pathkey = node.pathkey.split(this.DocumentAppid);
var pathkeys = [];

for(var i in pathkey){
if(pathkey[i]){
pathkeys.push(pathkey[i]+this.DocumentAppid);
}
}
pathkeys.splice(pathkeys.length-1,1)
this.LeftTree.defaultOpenkeysInit = pathkeys;
self.headerkeywordInputClearData();
this.LeftTree.Currentkey = node.fid;
this.LeftCurrenType = 'filelist'
self.$refs.ScreenBoxRef.DeleteAll();
this.RightParamClean();
this.RightType = 'folder';
this.RightActivefid = [node.fid];
this.CommonGetImageData();
this.RightGetData();
<?php } ?>

},

async LeftTreeGetFolder(node,resolve){
var self = this;
                if(self.foldenumTimer){
                    window.clearTimeout(self.foldenumTimer);
                }
var level = node.level;
var param = {
appid:this.DocumentAppid
};
if(level>0){
param['pfids'] = node.data.fid;
}else{
this.LeftTree.TopLevelNode = node;
}
var res = await axios.post(MOD_URL+'&op=library&do=ajax&operation=getsearchfolder',param);
var new_data = res.data.folderdatanum;
var arr = [];
for(var i in new_data){
var item = new_data[i];
item['isRename'] = false;
item['pfname'] = item.fname;
if(self.LeftTree.filterText){
item['pfname'] = self.CommonHighlight(item['fname'],self.LeftTree.filterText);
if(self.LeftTree.defaultOpenkeys.indexOf(item.fid)>-1 || self.LeftTree.arrangementLast.indexOf(item.fid)>-1){
item['fname'] = self.CommonHighlight(item['fname'],self.LeftTree.filterText);
arr.push(item);
}
// this.LeftTree.defaultOpenkeysSearch.push(new_data[i].fid);
}else{
item['pfname'] = item['fname'];
arr.push(item);
}
let folderVal = self.LeftTreePathKeys.findIndex(function(current){
return current.fid == item.fid;
});
if(folderVal < 0){
self.LeftTreePathKeys.push({
pathkey:item.pathkey,
fid:item.fid,
                            filenum:0,
                            isgetnum:0
})
}
}
resolve(arr);

self.$nextTick(function(){
                    self.LeftTreeGetFolderNum();
for(var v in arr){
if(self.LeftTreePopover.renameFid && arr[v].fid == self.LeftTreePopover.renameFid){
var node = self.$refs.LeftTreeRef.getNode(arr[v].fid);
node.data.isRename = true;
self.LeftTreePopover.node = node;
self.LeftTreePopover.renameFid = '';
setTimeout(function() {
self.$refs['treeinput'+arr[v].fid].select();
}, 300);
}

if(self.LeftTree.Currentkey == arr[v].fid){
self.$refs.LeftTreeRef.setCurrentKey(arr[v].fid);
}
}

// self.LeftGetTreeDataSubstringFinish();
});
},
async LeftTreeGetFolderNum(){
let self = this;
                if (!self.LeftTreePathKeys.length) return false;
                if(self.foldenumTimer){
                    window.clearTimeout(self.foldenumTimer);
                }
                self.foldenumTimer=window.setTimeout(async function() {
                    let pathkeys = [];
                    self.LeftTreePathKeys.forEach(element => {
                        if (element.isgetnum < 1) {
                            pathkeys.push(element.pathkey);
                        } else {
                            let node = self.$refs.LeftTreeRef.getNode(element.fid);
                            if (node) {
                                node.data.filenum = element.filenum;
                            }
                        }
                    });
                    if (pathkeys.length < 1) return;
                    let {data: res} = await axios.post(MOD_URL + '&op=library&do=ajax&operation=getsearchfoldernum', {
                        appid: this.DocumentAppid,
                        pathkeys: pathkeys.join(',')
                    });
                    if (res.data && res.data.length) {
                        for (let index = 0; index < res.data.length; index++) {
                            const element = res.data[index];
                            let curr = self.LeftTreePathKeys.find(function (current) {
                                return current.pathkey == element.pathkey;
                            });
                            curr.isgetnum = 1;
                            curr.filenum = element.filenum;

                            if (!curr) continue;
                            let node = self.$refs.LeftTreeRef.getNode(curr.fid);
                            if (node) {
                                node.data.filenum = element.filenum;
                            }
                        }
                    }
                },1000);
},
LeftGetTreeDataSubstringFinish(){
var self = this;
if(self.LeftTree.defaultOpenkeys.length){
var status = false;
for(var i in self.LeftTree.defaultOpenkeys){
var id = self.LeftTree.defaultOpenkeys[i];
if(self.LeftTree.defaultOpenkeysSearch.indexOf(id)>-1){
status = true;
}else{
return false;
}
}
if(status){
self.LeftTree.loading = false;
}
}else{
self.LeftTree.loading = false;
}
},
LeftClassifyFilterInput:debounce(async function(val){//输入
var self = this;
// self.LeftTree.loading = true;
self.LeftTree.show = false;
self.LeftTree.defaultOpenkeys = [];
// self.LeftTree.defaultOpenkeysSearch = [];
self.LeftTree.arrangementLast = [];
if(val){
var res = await axios.post(MOD_URL+'&op=library&do=ajax&operation=searchfolderbyname', {keyword:val});
var data = res.data;
for(var b in data.folderdata){
var bitem = data.folderdata[b];
var pathkey = [];
if(self.LeftTree.arrangementLast.indexOf(bitem.fid)<0){
self.LeftTree.arrangementLast.push(bitem.fid);
}
self.LeftTree.arrangement = [];
if(bitem.pathkey){
self.LeftGetTreeDataSubstring(bitem.pathkey,bitem.appid);
}
for(var p in self.LeftTree.arrangement){
if(self.LeftTree.defaultOpenkeys.indexOf(self.LeftTree.arrangement[p])<0){
self.LeftTree.defaultOpenkeys.push(self.LeftTree.arrangement[p])
}
}
}

}else{
this.LeftTree.defaultOpenkeys = this.LeftTree.defaultOpenkeysInit
}
self.$nextTick(function(){
self.LeftTree.show = true;
})
},800),
LeftGetTreeDataSubstring(str,appid){
var self = this;
var farr = str.split(appid);
var arr = [];
for(var f in farr){
if(farr[f]){
arr.push(farr[f]);
}
}
arr.pop();
for(var i in arr){
var pathkey = arr[i]+appid;
if(self.LeftTree.arrangement.indexOf(pathkey) == -1){
self.LeftTree.arrangement.push(pathkey);
}
}

},
LeftdragControllerDiv () {
var self = this;
var boxw = document.body.clientWidth;
boxw = parseInt(boxw/3);
// 鼠标按下事件
document.onmousemove = function(e) {
var DocumentLeftWidth = e.clientX+1;
if(DocumentLeftWidth>boxw){
DocumentLeftWidth = boxw;
}else if(DocumentLeftWidth<260){
DocumentLeftWidth = 260;
}
self.LeftWidth = DocumentLeftWidth;
return false;
};
document.onmouseup = function() {
document.onmousemove = null;
document.onmouseup = null;
if(self.LeftCurrenType != 'tags' && self.LeftCurrenType != 'member'){
self.$refs.RefImageLayout.updateImageData();
}
return false;
};
return false;
},
LeftParentFilenum(node){//循环给父节点添加文件数量
let self = this;
if(node && node.level > 0){
let fnode = self.$refs.LeftTreeRef.getNode(node.data.fid);
fnode.data.filenum = parseInt(fnode.data.filenum) + 1;
self.LeftParentFilenum(fnode.parent);
}

},
async LeftTreeTaggingDialogOpen(){
this.LeftTreeTaggingDialog.fileds = [];
let {data: res} = await axios.post('index.php?mod=pichome&op=library&do=folder&operation=setFolderDefaultAttr',{
fid:this.LeftTreePopover.node.data.fid,
});

if(!res.allowfileds || !res.allowfileds.length)return false;
for (let index = 0; index < res.allowfileds.length; index++) {
const element = res.allowfileds[index];
if(!parseInt(element.checked))continue;
if(element.flag == 'tag'){
let values = [];
let datas = [];
if(res.data.tag){
for (let tindex = 0; tindex < res.data.tag.length; tindex++) {
const telement = res.data.tag[tindex];
values.push(telement.tid);
datas.push(telement);
}
}
this.LeftTreeTaggingDialog.fileds.push({
value:values,
flag:'lefttreetag',
name:element.name,
data:datas,
type:'tag'
});
}else if(element.type == 'tabgroup'){
let values = [];
let datas = [];
if(res.data[element.flag]){
for (const key in res.data[element.flag]) {
const telement = res.data[element.flag][key];
if(!telement.tabname){
telement.tabname = '未命名';
}
values.push(telement.tid);
datas.push(telement);
}
}
this.LeftTreeTaggingDialog.fileds.push({
value:values,
flag:element.flag,
id:element.flag.replace('tabgroup_',''),
name:element.name,
iframe:'',
data:datas,
type:'tabgroup'
});
}

}
},
async LeftTabSubmit(){
let self = this;
let attr = {};
for (let index = 0; index < this.LeftTreeTaggingDialog.fileds.length; index++) {
const element = this.LeftTreeTaggingDialog.fileds[index];

if(element.value.length){
if(element.flag == 'lefttreetag'){
attr['tag'] = element.value.join(',');
}else{
attr[element.flag] = element.value.join(',');
}

}
}
this.LeftTreeTaggingDialog.loading = true;
let param = {
setFolderDefaultAttr:true,
formhash:'<?php echo FORMHASH;?>',
fid:this.LeftTreePopover.node.data.fid,
attr:attr
};
let {data: res} = await axios.post('index.php?mod=pichome&op=library&do=folder&operation=setFolderDefaultAttr',param);
if(res.success){
this.LeftTreeTaggingDialog.Visible = false;
}else{
self.$message.error(res.msg || '设置失败');
}
this.LeftTreeTaggingDialog.loading = false;

},
},
mounted(){
this.LeftGetAllNum();
}
}
</script><script>
let RightTagMixin = {
data(){
return {
RightTagPopver:{
leftactive:'all',
loading:true,
keyword:'',
left:[],
right:{
loading:true,
recent:[],
data:[],
arr:[],
searchdata:[],
searchCongruent:false,
active:[]
},
}
}
},
methods:{
RightTagPopverSearch(val){
const self = this;
this.RightTagPopver.right.searchdata = [];
this.RightTagPopver.right.searchCongruent = true;
let Congruent = false;
if(val &&  this.RightTagPopver.right.arr.length){
let countData = this.RightTagPopver.right.arr.filter(item => {
if(item.tagname){
if(item.tagname == val){
Congruent = true;
}
return item.tagname.indexOf(val)>-1;
}
});
this.RightTagPopver.right.searchdata = countData;
}
self.RightTagPopver.right.searchCongruent = Congruent;

},
async RightTagPopverChange(item,data,key){//标签点击
var self = this;
var txtDel = '';
var index = this.RightTagPopver.right.active.indexOf(data.tid);
if(index>-1){
this.RightTagPopver.right.active.splice(index,1);
}else{
this.RightTagPopver.right.active.push(data.tid);
}
if(item.flag == 'lefttreetag'){
let currIndex = item.data.findIndex(function(current,index){return current.tid == data.tid})
if(currIndex > -1){
item.data.splice(currIndex,1);
}else{
item.data.push(data);
}
item.value = JSON.parse(JSON.stringify(this.RightTagPopver.right.active));
return false;
}



if(this.RightType == 'folder'){
var param = {
flag:item.flag,
val:this.RightTagPopver.right.active.join(','),
fid:this.RightActivefid.join(','),
appid:this.DocumentAppid,
}
}else{
var param = {
flag:item.flag,
val:this.RightTagPopver.right.active.join(','),
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid,
}
}
let {data: res} = await axios.post(MOD_URL+'&op=library&do=lable&operation=save',param);
if(res.success){
if(self.LeftCurrenType == 'nottag'){
self.$refs.RefImageLayout.DeleteData(self.RightActiveRid);
return false;
}
let text = [];
let val = [];
for (let findex = 0; findex < res.data.tag.length; findex++) {
const element = res.data.tag[findex];
text.push(element.tagname);
val.push(element.tid);
}
if(this.RightType == 'folder'){

}else{
for (let index = 0; index < res.data.rid.length; index++) {
const element = res.data.rid[index];
let curr = this.ImageDataParam.data.find(function(current){
return current.rid == element;
});
if(curr){
self.$refs.RefImageLayout.UpdateData(element,'tags',text);
curr.tags = text;
}
}
}

item.data = res.data.tag;
item.value = val;
}else{
self.$message.error(res.msg || '操作失败');
}
},
async RightTagPopverSearchEnter(item){
var self = this;
if(!this.RightTagPopver.right.searchCongruent && this.RightTagPopver.keyword){
if(!this.RightTagPopver.right.searchCongruent){
let {data: res} = await axios.post(MOD_URL+'&op=library&do=lable&operation=label_add',{
appid:self.DocumentAppid,
tags:this.RightTagPopver.keyword,

});res.data.tag
if(res.success){
for (let index = 0; index < res.data.length; index++) {
const element = res.data[index];
element['tid'] = element.tid + '';
let domtag = document.querySelector('.tagcontent'+element.tid);
if(domtag){
self.$message.error('标签已存在');
continue;
}
this.RightTagPopver.right.arr.push(element);
var curr = this.RightTagPopver.right.data.find(function(current){
return current.text == element.initial;
});
if(curr){
curr.data.push(element);
}
if(item.flag == 'lefttreetag'){
item.value.push(element.tid);
item.data.push(element);
this.RightTagPopver.right.active.push(element.tid);
}else{
this.RightTagPopverChange(item,element);
}

}
this.RightTagPopver.right.searchdata = [];
this.RightTagPopver.right.searchCongruent = false;
this.RightTagPopver.keyword = '';

}else{
self.$message.error(data.msg || '添加失败');
}
}
}else{
if(this.RightTagPopver.right.searchdata.length){
this.RightTagPopverChange(item,this.RightTagPopver.right.searchdata[0]);
this.RightTagPopver.right.searchdata = [];
this.RightTagPopver.right.searchCongruent = false;
this.RightTagPopver.keyword = '';
}
}
},
RightTagPopverAddTag(data){
var self = this;
if(data.flag == 'lefttreetag'){
var dom = self.$refs['RightTagPopverRef'+data.flag].popperRef.contentRef;
}else{
var dom = self.$refs['RightTagPopverRef'+data.flag][0].popperRef.contentRef;
}

self.$messageBox.prompt('', '添加标签', {
confirmButtonText: '确定',
cancelButtonText: '取消',
inputPattern:/\S/,
inputErrorMessage: '名称不能为空',
appendTo:dom,
validator: (value) => {
return !!value.trim();
} 
}).then(async ({ value }) => {
const {data: res} = await axios.post(MOD_URL+'&op=library&do=lable&operation=label_add',{
appid:self.DocumentAppid,
tags:value,
cid:self.RightTagPopver.leftactive,
});
if(res.success){
let fdata = res.data;
for (let index = 0; index < fdata.length; index++) {
const element = fdata[index];
element['tid'] = element.tid+'';

let domtag = document.querySelector('.tagcontent'+element.tid);
if(domtag){
self.$message.error('标签已存在');
continue;
}
console.log(element);
let findex = self.RightTagPopver.right.data.findIndex(function(current){
return parseInt(current.tid) == parseInt(element.tid);
});
if(findex < 0){
self.RightTagPopver.right.data.push(element);
let curr = self.RightTagPopver.left.find(function(current){
return current.cid == self.RightTagPopver.leftactive;
});
if(curr)curr.num = parseInt(curr.num) + 1;
}
}
}else{
self.$message.error(data.msg || '添加失败');
}
}).catch(() => {

})
},
async RightTagPopverShow(value){
let self = this;
this.handleDocumentOverlay(true);
self.RightTagPopver = {
leftactive:'all',
loading:true,
keyword:'',
left:[],
right:{
loading:true,
recent:[],
data:[],
arr:[],
searchdata:[],
searchCongruent:false,
active:[]
},
};
var res = await axios.post(MOD_URL+'&op=library&do=lable&operation=label_popbox',{
appid:self.DocumentAppid
});

this.RightTagRightData(value);
let data = res.data;
if(data.success){
self.RightTagPopver.left = data.arr;
}else{
self.$message.error(data.msg || '数据获取失败');
}
self.RightTagPopver.loading = false;
},
async RightTagRightData(value){
let self = this;
self.RightTagPopver.right.loading = true;
let tids = [];

for(var j in value.data){
tids.push(value.data[j].tid)
}
self.RightTagPopver.right.active = tids;
let param = {
appid:this.DocumentAppid,
tids:tids.join(',')
}
if(this.RightTagPopver.leftactive != 'all'){
param['cid'] = this.RightTagPopver.leftactive
}
var res = await axios.post(MOD_URL+'&op=library&do=lable&operation=getRigehtdata',param);
let data = res.data;
if(data.success){
if(this.RightTagPopver.leftactive == 'all'){

let arr = [];
let recent = [];
let fdata = [];
for(var i in data.arr){
arr.push(data.arr[i]);
}
this.RightTagPopver.right.arr = arr;
for(var x in data.recent){
recent.push(data.recent[x]);
}
this.RightTagPopver.right.recent = recent;
for(var t in data.data){
let item  = data.data[t];
var str = {
text:t,
num:0,
data:[]
}
for(var b in item){
str.data.push(item[b]);
}
str.num = str.data.length;
fdata.push(str);
}
this.RightTagPopver.right.data = fdata;
}else{
this.RightTagPopver.right.data = data.arr;
}
self.RightTagPopver.right.loading = false;
}else{
self.$message.error(data.msg || '数据获取失败');
}

},
}
}
</script><script>
let RightColorMixin = {
data(){
return {
RightColorParam: {
base: '',
rgb: '',
rgba: '',
hsl: '',
hsv: '',
cmyk: ''
},
}
},
methods:{
RightColorCommand(val){
var self = this;
if(val == 'common'){
self.$refs.ScreenBoxRef.setScreenValue('color',this.RightColorParam.base)
}else{
CopyTxt(this,val)
}
},
RightColorDropdown(val) {
var rgb = this.RightColorHexToRgb( val);
var hsl = this.RightColorRgbToHsl(rgb.r, rgb.g, rgb.b);
var cmyk = this.RightColorRgbToCmyk(rgb.r, rgb.g, rgb.b);
var hsv = this.RightColorRgbToHsv(rgb.r, rgb.g, rgb.b);
this.RightColorParam = {
base: val,
rgb: 'rgb(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ')',
rgba: 'rgba(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ', 1)',
hsl: hsl,
hsv: hsv,
cmyk: cmyk
};
},
RightColorHexToRgb(hex) {
var str = {
r: parseInt('0x' + hex.slice(1, 3)),
g: parseInt('0x' + hex.slice(3, 5)),
b: parseInt('0x' + hex.slice(5, 7))
};
return str;
},
RightColorRgbToHsl(r, g, b) {
r /= 255, g /= 255, b /= 255;
var max = Math.max(r, g, b),
min = Math.min(r, g, b);
var h, s, l = (max + min) / 2;
if (max == min) {
h = s = 0; // achromatic
} else {
var d = max - min;
s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
switch (max) {
case r:
h = (g - b) / d + (g < b ? 6 : 0);
break;
case g:
h = (b - r) / d + 2;
break;
case b:
h = (r - g) / d + 4;
break;
}
h *= 6;
}
return 'hsl(' + Math.round(parseInt(h * 100) / 10) + ', ' + Math.round(parseInt(s * 1000) / 10) +
'%, ' + Math.round(parseInt(l * 1000) / 10) + '%)';
},
RightColorRgbToHsv(R, G, B) {
R /= 255
G /= 255
B /= 255
var max = Math.max(R, G, B)
var min = Math.min(R, G, B)
var range = max - min
var V = max
var S = V === 0 ? 0 : range / V
var H = 0
if (R === V) H = (60 * (G - B)) / range
if (G === V) H = 120 + (60 * (B - R)) / range
if (B === V) H = 240 + (60 * (R - G)) / range
if (range === 0) H = 0
if (H < 0) H += 360
return 'hsv(' + Math.round(H) + ', ' + Math.round(parseInt(S * 1000) / 10) + '%, ' + Math.round(
parseInt(V * 1000) / 10) + '%)';
},
RightColorRgbToCmyk(R, G, B) {
if ((R == 0) && (G == 0) && (B == 0)) {
return [0, 0, 0, 1];
} else {
var calcR = 1 - (R / 255),
calcG = 1 - (G / 255),
calcB = 1 - (B / 255);

var K = Math.min(calcR, Math.min(calcG, calcB)),
C = (calcR - K) / (1 - K),
M = (calcG - K) / (1 - K),
Y = (calcB - K) / (1 - K);

return 'cmyk(' + Math.round(parseInt(C * 1000) / 10) + '%, ' + Math.round(parseInt(M * 1000) /
10) + '%, ' + Math.round(parseInt(Y * 1000) / 10) + '%, ' + Math.round(parseInt(K *
1000) / 10) + '%)';
}
},
}
}
</script><script type="text/javascript">
let RightFolderMixin = {
data(){
return {
RightFolderPopverParam:{
loading:true,
CheckedKeys:[],
ExpandedKeys:[],
activeNodes:[]
}
}
},
methods:{
async RightFolderPopverTreeLoad(node,resolve){

var self = this;
var level = node.level;
var param = {
appid:this.DocumentAppid
};
if(level>0){
param['pfids'] = node.data.fid;
}
var res = await axios.post(MOD_URL+'&op=library&do=ajax&operation=getsearchfolder',param);
var new_data = res.data.folderdatanum;
var arr = [];
for(var i in new_data){
var item = new_data[i];
arr.push(item);
}
resolve(arr);
},
RightFolderPopverTreeChange(data,CheckedKeys){
var arr = [];
var checkedNodes = CheckedKeys.checkedNodes;
for(var i in checkedNodes){
arr.push({
fid:checkedNodes[i].fid,
fname:checkedNodes[i].fname,
pathkey:checkedNodes[i].pathkey,
});
}
this.RightFolderPopverParam.activeNodes = arr;

},
async RightFolderDelete(fid){
var self = this;
var old = JSON.parse(JSON.stringify(this.RightData.folder));
var vals = [];
for(var x in old){
vals.push(old[x].fid);
}
var index = vals.indexOf(fid);
vals.splice(index,1);
var res = await axios.post(MOD_URL+'&op=library&do=lable&operation=save',{
flag:'fid',
val:vals.join(','),
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid
});
if(res.data.success){
var currIndex = this.RightData.folder.findIndex(function(current){
return current.fid == fid;
});
this.RightData.folder.splice(currIndex,1);
if(this.LeftCurrenType == 'filelist' && this.LeftTree.Currentkey == fid){
self.$refs.RefImageLayout.DeleteData(self.RightActiveRid);
}
}else{
self.$message.error(res.data.msg || '保存失败');
}

},
async RightFolderPopverHide(){
var self = this;
this.handleDocumentOverlay(false);
var fnew = JSON.parse(JSON.stringify(this.RightFolderPopverParam.activeNodes));
var old = JSON.parse(JSON.stringify(this.RightData.folder));
if(JSON.stringify(fnew) != JSON.stringify(old)){
var vals = [];
for(var x in fnew){
vals.push(fnew[x].fid);
}
var res = await axios.post(MOD_URL+'&op=library&do=lable&operation=save',{
flag:'fid',
val:vals.join(','),
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid
});
if(res.data.success){
this.RightData.folder = fnew;
if(this.LeftCurrenType == 'filelist' && vals.indexOf(this.LeftTree.Currentkey)<0){
self.$refs.RefImageLayout.DeleteData(self.RightActiveRid);
}

}else{
self.$message.error(res.data.msg || '保存失败');
}
}
this.RightFolderPopverParam.loading = true;
},
RightFolderPopverShow(){
var expanded = [];
var checked = [];
this.RightFolderPopverParam.loading = true;
this.handleDocumentOverlay(true);

if(this.RightData.folder.length){
for(var i in this.RightData.folder){
var item = this.RightData.folder[i];
checked.push(item.fid);
var path = item.pathkey.split(this.DocumentAppid).filter(function(item){
return item != '';
});
if(path.length>1){
path.splice(path.length-1,1);
for(var p in path){
var key = path[p]+this.DocumentAppid;
if(expanded.indexOf(key)<0){
expanded.push(key);
}
}
}
}
}

this.RightFolderPopverParam.CheckedKeys = checked;
this.RightFolderPopverParam.ExpandedKeys = expanded;
this.RightFolderPopverParam.activeNodes = JSON.parse(JSON.stringify(this.RightData.folder));
this.RightFolderPopverParam.loading = false;
}

}
}
</script><script type="text/javascript">
let RightTabMixin = {
data(){
return {

}
},
methods:{
async RightTabGroup(data,flag){
let curr = this.RightData.filedsData.find(function(current){
return current.flag == flag;
});
if(!curr)return false;
let val = [];
for (let index = 0; index < data.length; index++) {
const element = data[index];
val.push(element.tid);
}
curr.value = val;
curr.data = data;
var self = this;
await axios.post('<?php echo MOD_URL;?>&op=library&do=lable&operation=save',{
val:val.join(','),
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid,
flag:flag
});
},
async RightTabDelete(id,flag){
let curr = this.RightData.filedsData.find(function(current){
return current.flag == flag;
});
if(!curr || !curr.data.length)return false;

let index = curr.data.findIndex(function(current){
return parseInt(current.tid) == parseInt(id);
});
curr.data.splice(index,1);
let findex = curr.data.findIndex(function(current){
return parseInt(current) == parseInt(id);
});
curr.value.splice(findex,1);
await axios.post('<?php echo MOD_URL;?>&op=library&do=lable&operation=save',{
val:curr.value.join(','),
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid,
flag:flag
});
},
RightTabPopverShow(flag){
let curr = this.RightData.filedsData.find(function(current){
return current.flag == flag;
});
if(!curr)return false;
curr.iframe = 'index.php?mod=tab&op=OutPopover&isall=1&gid='+curr.id+'&ids='+curr.value.join(',')+'&callback=tabgroup_callback&cacheflag='+curr.flag;
this.handleDocumentOverlay(true);
},
RightTabPopverHide(flag){
let curr = this.RightData.filedsData.find(function(current){
return current.flag == flag;
});
if(!curr)return false;
curr.iframe = '';
this.handleDocumentOverlay(false);
},

}
}
</script><script>
let RightPreviewMixin = {
data(){
return {
maxChunkSize:parseFloat('<?php echo $maxChunkSize;?>')
}
},
methods:{
async RightPreviewUploadChange(uploadFile){
let self = this;
let curr = this.RightData.filedsData.find(function(current){
return current.flag == 'preview';
});
if(!curr)return false;
curr.num ++;
let fileName = uploadFile.name;
const fileSize = uploadFile.size || 0;
const chunkSize=this.maxChunkSize;
let chunkTotals = Math.ceil(fileSize / chunkSize);
if (chunkTotals>0){
for(let chunkNumber = 0, start = 0; chunkNumber < chunkTotals;chunkNumber++,start+=chunkSize){
  let end = Math.min(fileSize,start + chunkSize);
  const filedata = uploadFile.raw.slice(start, end);
  const result = await this.uploadFileToServer(uploadFile,filedata,start,end);
  	if(chunkNumber == chunkTotals-1){
let res=result.data['files'][0];
if(res.error){
curr.num --;
self.$message.error(res.error || '上传失败');
return false;
}
let {data: fres} = await axios.post('index.php?mod=pichome&op=library&do=preview&operation=addPreview',{
rid:this.RightActiveRid[0],
aid:res.data.aid,
});

curr.num --;
if(curr.num == 0){
curr.num = 0;
}
let index = curr.value.findIndex(function(current){
return parseInt(current.id) == parseInt(fres.id);
});
if(index > -1)return false;
curr.value.push({
id:fres.data,
spath:res.data.img,
});
  
  	}
}
}


},
async uploadFileToServer(uploadFile, filedata,start,end){
  const formdata = new FormData();
 
  formdata.append('files[]', filedata);
//   formdata.append('cid', this.cid);
  formdata.append('filename', uploadFile.name);
  
return await axios({
url: 'index.php?mod=pichome&op=library&do=upload&operation=upload&notqs=1',
method: 'post',
headers: {
'Content-Disposition':'attachment; filename="'+encodeURI(uploadFile.name)+'"',
'Content-Type': 'multipart/form-data',
'Content-Range':'bytes '+start+'-'+(end-1)+'/'+uploadFile.size
},
data:formdata
});
},
RightPreviewSortable(){//排序
let self = this;
let curr = self.RightData.filedsData.find(function(current){
return current.flag == 'preview';
});
if(!curr)return false;
let body = self.$refs.PreviewRef[0];

Sortable.create(body, {
draggable: '.el-space__item',
filter:'.add',
                    animation: 150,
onUpdate ({ newIndex, oldIndex }) {//列表内元素顺序更新的时候触发
var currRow = curr.value.splice(oldIndex - 1 , 1)[0];
curr.value.splice(newIndex - 1, 0, currRow);
self.RightPreviewSortableSubmit(curr);
}
});
},
async RightPreviewSortableSubmit(data){
let self = this;
let ids = [];
for (let index = 0; index < data.value.length; index++) {
const element = data.value[index];
ids.push(element.id);
}
let {data: res} = await axios.post('index.php?mod=pichome&op=library&do=preview&operation=sortPreview',{
ids:ids,
});
if(res.success){
}else{
self.$message.error(res.msg || '排序失败');
}
},
async RightPreviewDelete(id){
let self = this;
if(!id)return false;
let {data: res} = await axios.post('index.php?mod=pichome&op=library&do=preview&operation=delPreview',{
id:id,
});
if(res.success){
let curr = this.RightData.filedsData.find(function(current){
return current.flag == 'preview';
});
if(!curr)return false;
let index = curr.value.findIndex(function(current){
return parseInt(current.id) == parseInt(id);
});
if(index < 0)return false;
curr.value.splice(index,1)
self.$message({
type:'success',
message:'删除成功'
})
}else{
self.$message.error(res.msg || '删除失败');
}
}
}
}
</script><script type="text/javascript">
let RightFileMixin = {
mixins:[RightTagMixin,RightColorMixin,RightFolderMixin,RightTabMixin,RightPreviewMixin],
data(){
return {
RightFileSaving:null,
RightFileDrafts:[],
RightFileDraftTimer:null,
RightFileUnloadHandler:null
};
},
mounted(){
this.RightFileUnloadHandler = (event) => {
this.RightFileFlushDrafts();
if(this.RightFileSaving){
event.preventDefault();
event.returnValue = '';
}
};
window.addEventListener('beforeunload',this.RightFileUnloadHandler);
},
beforeUnmount(){
this.RightFileFlushDrafts();
window.removeEventListener('beforeunload',this.RightFileUnloadHandler);
},
methods:{
RightFileDescInput(val){
this.RightFileMetadataInput('desc',val);
},
RightFileLinkInput(val){
this.RightFileMetadataInput('link',val);
},
RightFileMetadataInput(flag,val){
const param = {
val:val,
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid
};
const key = flag+':'+param.appid+':'+param.rid;
const draft = this.RightFileDrafts.find(item => item.key === key);
if(draft){
draft.param = param;
}else{
this.RightFileDrafts.push({key:key,flag:flag,param:param});
}
++this.RightRequestId;
clearTimeout(this.RightFileDraftTimer);
this.RightFileDraftTimer = setTimeout(() => this.RightFileFlushDrafts(),300);
},
RightFileFlushDrafts(){
clearTimeout(this.RightFileDraftTimer);
this.RightFileDraftTimer = null;
const drafts = this.RightFileDrafts.splice(0);
for(const draft of drafts){
this.RightFileSave(draft.flag,draft.param);
}
return this.RightFileSaving;
},
RightFileSave(flag,param){
const self = this;
const previous = this.RightFileSaving || Promise.resolve();
const saving = previous.then(async () => {
try{
const {data:res} = await axios.post('<?php echo MOD_URL;?>&op=library&do=lable&operation=save&flag='+flag,param);
if(!res || !res.success){
self.$message.error((res && res.msg) || '保存失败');
return false;
}
if(param.rid){
const rids = param.rid.split(',');
const rows = this.ImageDataParam.data || [];
for(const row of rows){
if(rids.indexOf(row.rid)>-1) row[flag] = param.val;
}
if(flag == 'grade'){
for(const rid of rids){
self.$refs.RefImageLayout.UpdateData(rid,flag,param.val);
}
}
}
return true;
}catch(error){
self.$message.error('保存失败');
return false;
}
});
this.RightFileSaving = saving;
saving.then(() => {
if(this.RightFileSaving === saving) this.RightFileSaving = null;
});
return saving;
},
async RightCoverUploadChange(uploadFile){
let self = this;
let fileName = uploadFile.name;
const fileSize = uploadFile.size || 0;
const chunkSize=this.maxChunkSize;
let chunkTotals = Math.ceil(fileSize / chunkSize);
if (chunkTotals>0){
for(let chunkNumber = 0, start = 0; chunkNumber < chunkTotals;chunkNumber++,start+=chunkSize){
  let end = Math.min(fileSize,start + chunkSize);
  const filedata = uploadFile.raw.slice(start, end);
  const result = await this.uploadFileToServer(uploadFile,filedata,start,end);
  	if(chunkNumber == chunkTotals-1){
let fres=result.data['files'][0];
if(fres.error){
self.$message.error(fres.error || '上传失败');
return false;
}
let {data: res} = await axios.post('index.php?mod=pichome&op=library&do=preview&operation=editCover',{
rid:this.RightActiveRid[0],
aid:fres.data.aid
});
if(res.success){
this.RightData.img[0] = res.data;
let img = new Image();
img.src = res.data;
img.onload = function() {
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[0],'hasthumb',1);
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[0],'icondata',res.data);
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[0],'thumbwidth',this.width);
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[0],'thumbheight',this.height);
self.$nextTick(function(){
self.$refs.RefImageLayout.updateImageData()
})
}
self.$message({
type:'success',
message:'更换成功'
})
}else{
self.$message.error(res.msg || '更换失败');
}
  
  	}
}
}
},
async RightCoverRecovery(){//恢复封面
let self = this;
let {data: res} = await axios.post('index.php?mod=pichome&op=library&do=preview&operation=delCover',{
rid:this.RightActiveRid[0],
});
if(res.success){
this.RightData.img[0] = res.data;
let img = new Image();
img.src = res.data;
img.onload = function() {
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[0],'hasthumb',1);
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[0],'icondata',res.data);
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[0],'thumbwidth',this.width);
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[0],'thumbheight',this.height);
self.$nextTick(function(){
self.$refs.RefImageLayout.updateImageData()
})
}

self.$message({
type:'success',
message:'恢复成功'
})
}else{
self.$message({
type:'error',
message:res.msg || '已经是默认封面'
});
}
},
async RightFileLangChange(val){//文件名称修改
var self = this;
var res = await axios.post('<?php echo MOD_URL;?>&op=library&do=lable&operation=save&flag=lang',{
val:val,
rid:this.RightActiveRid[0],
appid:this.DocumentAppid
});
// let curr = this.ImageDataParam.data.find(function(current){
// 	return current.rid == self.RightActiveRid[0];
// });
// if(res.data.success){
// 	// curr.name = val;
// 	self.$refs.RefImageLayout.UpdateData(curr.rid,'name',val);
// }else{
// 	self.$message.error(res.data.msg || '保存失败');
// }

},
async RightFileNameChange(val){//文件名称修改
var self = this;
var res = await axios.post('<?php echo MOD_URL;?>&op=library&do=lable&operation=save&flag=name',{
val:val,
rid:this.RightActiveRid[0],
appid:this.DocumentAppid
});
let curr = this.ImageDataParam.data.find(function(current){
return current.rid == self.RightActiveRid[0];
});
if(res.data.success){
// curr.name = val;
self.$refs.RefImageLayout.UpdateData(curr.rid,'name',val);
}else{
self.$message.error(res.data.msg || '保存失败');
}

},
RightDataTitleChange(val){
var self = this;
let curr = this.ImageDataParam.data.find(function(current){
return current.rid == self.RightActiveRid[0];
});
self.RightData.title = val;
self.$refs.RefImageLayout.UpdateData(curr.rid,'name',val);

},
async RightFileDescChange(val){//描述修改
var self = this;
if(this.RightType == 'folder'){
var param = {
val:val,
fid:this.LeftTree.Currentkey,
appid:this.DocumentAppid,
}
if(self.RightActivefid && self.RightActivefid.length){
param['fid'] = self.RightActivefid.join(',');
}else{
param['fid'] = self.LeftTree.Currentkey;
}
}else{
var param = {
val:val,
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid,
}
}
return this.RightFileSave('desc',param);
},
RightDataDescChange(val){
let self = this;
if(this.RightType == 'folder'){
this.RightData.message = val;
}else{
let curr = this.ImageDataParam.data.find(function(current){
return current.rid == self.RightActiveRid[0];
});
if(curr){
curr.desc = val;
}

let fcurr = this.RightData.filedsData.find(function(current){
return current.flag == 'desc';
});
if(fcurr){
fcurr.value = val;
}

}

},
async RightFileLinkChange(val){//链接修改
return this.RightFileSave('link',{
val:val,
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid
});
},
async RightFileTagDelete(flag,data){//标签删除
var self = this;
if(flag == 'lefttreetag'){
let curr = this.LeftTreeTaggingDialog.fileds.find(function(current){
return current.type == 'tag';
});
let findex = curr.data.findIndex(function(current){
return current.tid == data.tid;
});
let ffindex = curr.value.findIndex(function(current){
return current.tid == data.tid;
});
curr.data.splice(findex,1);
curr.value.splice(ffindex,1);
return false;
}



let curr = this.RightData.filedsData.find(function(current){
return current.flag == flag;
});
if(!curr)return false;

let currIndex = curr.value.indexOf(data.tid);
curr.value.splice(currIndex,1);


let tcurr = curr.data.findIndex(function(current){
return current.tid == data.tid;
});
curr.data.splice(tcurr,1);

var vals = [];
var texts = [];
for(var n in curr.data){
texts.push(curr.data[n].tagname);
vals.push(curr.data[n].tid);
}


if(this.RightType == 'folder'){
var param = {
flag:'tag',
val:vals.join(','),
fid:this.RightActivefid.join(','),
appid:this.DocumentAppid,
}
}else{
var param = {
flag:'tag',
val:vals.join(','),
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid,
}
}

var {data: res} = await axios.post(MOD_URL+'&op=library&do=lable&operation=save',param);
if(res.success){
let text = [];
let val = [];
for (let findex = 0; findex < res.data.tag.length; findex++) {
const element = res.data.tag[findex];
text.push(element.tagname);
val.push(element.tid);
}
for (let index = 0; index < res.data.rid.length; index++) {
const element = res.data.rid[index];
let curr = this.ImageDataParam.data.find(function(current){
return current.rid == element;
});
if(curr){
self.$refs.RefImageLayout.UpdateData(element,'tags',text);
curr.tags = text;
}
}
}else{
self.$message.error(res.data.msg || '删除失败');
}
},
async RightFileGradeChange(val){//评分修改
return this.RightFileSave('grade',{
val:val,
rid:this.RightActiveRid.join(','),
appid:this.DocumentAppid
});
},
async RightFileLevelChange(val){//密级修改
var self = this;
let dpaths = [];
if(this.ImageDataParam.data){
dpaths = this.ImageDataParam.data.filter(function(current){
return self.RightActiveRid.indexOf(current.rid)>-1;
})
}
let paths = [];
for (let index = 0; index < dpaths.length; index++) {
const element = dpaths[index];
paths.push(element.dpath);
}
paths = paths.join(',');
var res = await axios.post('<?php echo MOD_URL;?>&op=library&do=ajax&operation=setfilelevel',{
level:val,
paths:paths,
appid:this.DocumentAppid
});
if(res.data.success){
this.RightData.level = val;
for(var r in self.RightActiveRid){
self.$refs.RefImageLayout.UpdateData(self.RightActiveRid[r],'level',val);
}
}else{
self.$message.error(res.data.msg || '保存失败');
}
},

}
}
</script><script type="text/javascript">
let RightChatMixin = {
        data(){
            return {

                answer:'',
                answerBox:false,
                answerloading:false,
                answerdisabled:false,

                answerParam:{
                    name:'',
                    key:'',
                    params:'',
                    recordurl:'',
                    type:'',
                    url:'',
                    delhistoryurl:''
                },
                answerData: [],
                Chatparameter:{
                    typingTimer:null,
                    typing:false,
                    typingIdx:0,
                    contentIdx:0,
                    contentEnd:false,
                    codeStart:false,
                    lastWord:'',
                    lastLastWord:'',
                    qaIdx : 0,
                    answerContent:'',
                    answerWords:[]
                },

            }
        },
methods:{
            async answerOlddata(){
                let self = this;
                let param = {
                    type:this.answerParam.type
                };
                this.answerData=[];
                param[this.answerParam.params] = this.RightActiveRid.join(',');
                let {data :res} = await axios.post(this.answerParam.recordurl,param);
                if(res.success){
                    for (const key in res.data) {
                        const element = res.data[key];
                        if(element.role == 'user'){
                            this.answerData.push({
                                type:element.role,
                                name:'我',
                                time:element.dateline,
                                content:marked.parse(element.content),
                                loading:false,
                                id:'question'+this.Chatparameter.qaIdx
                            });
                        } else{
                            this.answerData.push({
                                type:element.role,
                                name:'AI助手',
                                time:element.dateline,
                                content:marked.parse(element.content),
                                loading:false,
                                id:'question'+this.Chatparameter.qaIdx
                            });
                        }
                        this.Chatparameter.qaIdx++;
                    }
                    self.$nextTick(function(){
                        this.answerScrollbar()
                    })
                }
            },
sendMessage(e){
                // 浏览器阻止默认事件兼容
                if (e && e.preventDefault) {
                    if(e.keyCode == 13 && !e.shiftKey){
                        e.preventDefault();
                    }
                    if(e.keyCode == 13 && e.shiftKey){
                        return false;
                    }
                }
                if (!this.answer || this.answerdisabled) {
                    return;
                }
                marked.setOptions({
                    highlight: function (code, language) {
                        const validLanguage = hljs.getLanguage(language) ? language : 'javascript';
                        return hljs.highlight(code, { language: validLanguage }).value;
                    },
                });
                this.answerData.push({
                    type:'user',
                    name:'我',
                    time:this.answerTime(),
                    content:this.answer,
                    loading:false,
                    id:'question'+this.Chatparameter.qaIdx
                });
                this.answerData.push({
                    type:'assistant',
                    name:'AI助手',
                    time:'',
                    content:'',
                    loading:true,
                    id:'answer'+this.Chatparameter.qaIdx
                });
                this.Chatparameter.typingTimer = setInterval(this.typingWords, 50);
                this.getAnswer(this.answer,this.Chatparameter.qaIdx);
                
},
            getAnswer(inputValue,qaIdx){
                let self = this;
                inputValue = encodeURIComponent(inputValue.replace(/\+/g, '{[<?php echo $add;?>$]}'));
                const url = this.answerParam.url+'&q='+inputValue+'&type='+this.answerParam.type+'&'+this.answerParam.params+'='+this.RightActiveRid.join(',');
                this.answer = '';
                this.answerdisabled = true;
                const eventSource = new EventSource(url);
                eventSource.addEventListener("open", (event) => {
                    console.log("Connection established", JSON.stringify(event));
                });

                eventSource.addEventListener("message", (event) => {
                    //console.log("接收数据：", event);
                    try {
                        var result = JSON.parse(event.data);
                        if(result.time && result.content ){
                            let curr = this.answerData.find(function(current){
                                return current.id == 'answer'+self.Chatparameter.qaIdx;
                            });
                            if(curr){
                                curr.time = result.time 
                            }
                            this.Chatparameter.answerWords.push(result.content);
                            this.Chatparameter.contentIdx += 1;
                        }
                    } catch (error) {
                        console.log(error);
                    }
                });

                eventSource.addEventListener("error", (event) => {
                    console.error("An error occurred:", JSON.stringify(event));
                    this.answerdisabled=false;
                });

                eventSource.addEventListener("close", (event) => {
                    console.log("Connection closed", JSON.stringify(event.data));
                    eventSource.close();
                    this.Chatparameter.contentEnd = true;
                    this.answerdisabled=false;
                });
            },
            typingWords(){
                let self = this;
                if(this.Chatparameter.contentEnd && this.Chatparameter.contentIdx==this.Chatparameter.typingIdx){
                    let qaIdx = this.Chatparameter.qaIdx + 1;
                    
                    this.Chatparameter = {
                        typingTimer:null,
                        typing:false,
                        typingIdx:0,
                        contentIdx:0,
                        contentEnd:false,
                        codeStart:false,
                        lastWord:'',
                        lastLastWord:'',
                        qaIdx : qaIdx,
                        answerContent:'',
                        answerWords:[]
                    }
                    clearInterval(this.Chatparameter.typingTimer);
                    return;
                }
                if(this.Chatparameter.contentIdx<=this.Chatparameter.typingIdx){
                    return;
                }
                if(this.Chatparameter.typing){
                    return;
                }
                this.Chatparameter.typing = true;

                const content = this.Chatparameter.answerWords[this.Chatparameter.typingIdx];
                if(content.indexOf('`') != -1){
                    if(content.indexOf('```') != -1){
                        this.Chatparameter.codeStart = !this.Chatparameter.codeStart;
                    }else if(content.indexOf('``') != -1 && (this.Chatparameter.lastWord + content).indexOf('```') != -1){
                        this.Chatparameter.codeStart = !this.Chatparameter.codeStart;
                    }else if(content.indexOf('`') != -1 && (this.Chatparameter.lastLastWord + this.Chatparameter.lastWord + content).indexOf('```') != -1){
                        this.Chatparameter.codeStart = !this.Chatparameter.codeStart;
                    }
                }

                this.Chatparameter.lastLastWord = this.Chatparameter.lastWord;
                this.Chatparameter.lastWord = content;

                this.Chatparameter.answerContent += content;


                let curr = this.answerData.find(function(current){
                    return current.id == 'answer'+self.Chatparameter.qaIdx;
                });
                if(curr){
                    curr.content = marked.parse(this.Chatparameter.answerContent+(this.Chatparameter.codeStart?'\n\n```':''));
                    curr.loading = false;
                }
                this.Chatparameter.typingIdx += 1;
                this.Chatparameter.typing = false;
                self.$nextTick(function(){
                    this.answerScrollbar()
                })
            },
            answerScrollbar(){
                let self = this;
                self.$nextTick(function(){
                    let H = self.$refs.rightscrollbar.scrollHeight;
                    self.$refs.rightscrollbar.scrollTop = H;
                });
            },
            
            answerTime(){
                const now = new Date();
                const year = now.getFullYear();
                const month = ('0' + (now.getMonth() + 1)).slice(-2);
                const day = ('0' + now.getDate()).slice(-2);
                const hours = ('0' + now.getHours()).slice(-2);
                const minutes = ('0' + now.getMinutes()).slice(-2);
                const seconds = ('0' + now.getSeconds()).slice(-2);
                return  year +'-'+ month +'-'+ day +' '+ hours +':'+ minutes+':'+seconds;
                
            },
            async answersdeleteMessage(){
                if(!this.answerParam.delhistoryurl)return false;
                let self = this;
                let param = {
                    type:this.answerParam.type
                };
                param[this.answerParam.params] = this.RightActiveRid.join(',');
                let {data :res} = await axios.post(this.answerParam.delhistoryurl,param);
                if(res.success){
                    this.answerData = [];
                }else{
                    self.$message.error(res.msg || '清空失败');
                }
            },
            handleAIchatChange(key){
                let self = this;
                console.log(this.answerdisabled);
                if( this.answerdisabled) return;
                let item=self.RightData.Aichat.find(function(current){
                    return current.key == key;
                });
                if(!item){
                   return;
                }

                self.answerParam = {
                    name:item.name?item.name:'',
                    key:item.key?item.key:'',
                    params:item.params?item.params:'',
                    recordurl:item.recordurl?item.recordurl:'',
                    type:item.type?item.type:'',
                    url:item.url?item.url:'',
                    delhistoryurl:item.delhistoryurl?item.delhistoryurl:''
                }
                this.answerloading=false;
                this.answerFocus();
            },
            answerFocus(){
                this.answerBox = true;
                if(!this.answerloading){
                    this.answerloading = true;
                    this.answerOlddata();
                }
            },
            answerInput(){
                if(this.answer){
                    this.answerdisabled = false;
                }else{
                    this.answerdisabled = true;
                }
            }
}
}
</script><script>
    let AikeysMixin = {
        data(){
            return {
                Aikeys:{
                    visible:false,
                    key:''
                },
                AikeysForm:[]
            }
        },
        methods:{
            handleAIBatch(key){
                this.Aikeys.visible = true;
                this.Aikeys.key = key;
            },
            AikeysOpen(){
                this.AikeysForm = [];
                for (const i in this.RightData.Aikey) {
                    const vitem = this.RightData.Aikey[i];
                    this.AikeysForm[vitem.key]=[];
                    for (const key in vitem.filedkey) {
                        if (Object.hasOwnProperty.call(vitem.filedkey, key)) {
                            const element = vitem.filedkey[key];
                            this.AikeysForm[vitem.key].push({
                                data: element.tpls,
                                flag: element.flag,
                                value: '',
                                title: element.lablename,
                            });
                        }
                    }
                }
            },
            async AikeysSubmit(){
                let self = this;
                let getContent = [];
                for (let index = 0; index < this.AikeysForm[this.Aikeys.key].length; index++) {
                    const element = this.AikeysForm[this.Aikeys.key][index];
                    if(!element.value)continue;
                    getContent.push({
                        flag:element.flag,
                        tplid:element.value,
                        key:this.Aikeys.key
                    });
                }
                let param = {
                    getContent:getContent,
                };
               
                if(this.RightType == 'file'){
param['rid'] = this.RightActiveRid.join(',');
}else if(this.RightType == 'folder'){
param['fid'] = this.RightActivefid.join(',');
}else{
                    param['appid'] = this.DocumentAppid;
                }
                const {data :res} = await axios.post(MOD_URL+'&op=library&do=ajax&operation=getImageAiData',param);
                if(res.success){
                    self.$message({
                        type:'success',
                        message:'提交成功'
                    });
                    this.Aikeys.visible = false;
                }else{
                    self.$message({
                        type:'error',
                        message:res.msg || '提交失败'
                    })
                }
            }
        }
    }
</script><script>
let RightMixin = {
data(){
return {
RightWidth:320,
RightType:'',
RightActiveRid:[],
RightActivefid:[],
RightData:{
img:[],
color:[],
title:'',
message:'',
link:'',
level:0,
format:'',
size:'',
foldersize:'',
foldenum:'',
grade:0,
btime:'',
mtime:'',
dateline:'',
fileds:[],
filedsData:[],
folder:[],
langkey:null,
Aikey:{},
Aichat:[],
filetype:'',
filenamewirte:false,
allowedit:false,
username:'',
},
Rightallowcover:0,
RightNameaiload:false,
RightPostParam:null,
RightRequestId:0,
RightAikey:0
}
},
mixins:[RightFileMixin,RightChatMixin,AikeysMixin],
methods:{
async RightFileAikeyChange(data,key,flag){
let self = this;
let param = {
rid:this.RightActiveRid.join(','),
aiKey:key,
tplid:data.tplid
}
if(flag == 'name'){
this.RightNameaiload = true;
}else{
var curr = this.RightData.filedsData.find(function(current){
return current.flag == flag;
});
if(!curr)return false;
curr.aiload = true;
}
let {data :res} = await axios.post(MOD_URL+'&op=library&do=ajax&operation=imageAiData',param);
if(flag == 'tag'){
curr.aiload = false;
}else if(flag == 'name'){
this.RightNameaiload = false;
}else{
curr.aiload = false;
}
if(res.success){
if(res.data.flag == 'tag'){
curr.data = res.data.value;
curr.value = res.data.value.map(function(item,index){
return item.tid;
}).join(',').split(',');
}else if(flag == 'name'){
this.RightData.title = res.data.value;
self.$refs.RefImageLayout.UpdateData(this.RightActiveRid[0],'name',res.data.value);

}else{
curr.value = res.data.value;
}

}else{
self.$message({
dangerouslyUseHTMLString:true,
message:res.msg,
type:'error'
});
}

},
async RightGetData(){
let self = this;
this.RightFileFlushDrafts();
const requestId = ++this.RightRequestId;
if(this.RightPostParam){
this.RightPostParam();
this.RightPostParam = null;
}
let url = '';
let param = {
appid:this.DocumentAppid,
hassub:this.hassub
};

if(this.RightType == 'file'){
url = MOD_URL+'&op=library&do=rightdata&operation=getfiledata';
}else{
url = MOD_URL+'&op=library&do=rightdata&operation=getfolderdata';
}
if(this.RightType == 'file'){
param['rids'] = this.RightActiveRid.join(',');
}else if(this.RightType == 'notclassify'){
param['nofolder'] = 1;
}else if(this.RightType == 'nottag'){
param['notag'] = 1;
}else if(this.RightType == 'folder'){
param['fid'] = this.RightActivefid.join(',');
}else if(this.RightType == 'recycle'){
param['isrecycle'] = 1;
}
this.answerloading = false;

// A quick return to a material must wait for its pending metadata saves.
while(this.RightFileSaving){
await this.RightFileSaving;
if(requestId !== this.RightRequestId) return;
}
let CancelToken = axios.CancelToken;
return axios.post(url, param,{
cancelToken: new CancelToken(function executor(c) {
    self.RightPostParam = c;
})
}).then(function ({data :res}) {
if(requestId !== self.RightRequestId) return;
                    console.log(res);
self.RightPostParam = '';
if(res.Aichat && res.Aichat.length>0){
self.RightData.Aichat = res.Aichat;
                        self.answerParam = {
                            name:res.Aichat[0].name?res.Aichat[0].name:'',
                            key:res.Aichat[0].key?res.Aichat[0].key:'',
                            params:res.Aichat[0].params?res.Aichat[0].params:'',
                            recordurl:res.Aichat[0].recordurl?res.Aichat[0].recordurl:'',
                            type:res.Aichat[0].type?res.Aichat[0].type:'',
                            url:res.Aichat[0].url?res.Aichat[0].url:'',
                            delhistoryurl:res.Aichat[0].delhistoryurl?res.Aichat[0].delhistoryurl:''
                        }
}else{
self.RightData.Aichat = [];
}
self.RightData.filenamewirte = res.filenamewirte?res.filenamewirte:false;
self.RightData.allowedit = res.allowedit?res.allowedit:false;
self.RightData.username = res.username?res.username:'';
self.Rightallowcover = parseFloat(res.allowcover)?res.allowcover:0;
self.RightData.filetype = res.filetype?res.filetype:'';
self.RightData.langkey = res.langkey?res.langkey:'';
self.RightData.Aikey = res.Aikey?res.Aikey:{};
if(self.RightType == 'file'){
if(res){
self.RightData.fileds = res.fileds || [];
self.RightData.filedsData = [];
if(self.RightData.fileds.length){
for (let index = 0; index < self.RightData.fileds.length; index++) {
const element = self.RightData.fileds[index];
if(parseInt(element.checked) == 0 || !element.flag)continue;
if(element.type == "tabgroup"){
let tval = [];
let tdata = [];
for (const key in res[element.flag]) {
const felement = res[element.flag][key];
tval.push(felement.tid);
tdata.push(felement);
}
self.RightData.filedsData.push({
value:tval,
flag:element.flag,
id:element.flag.replace('tabgroup_',''),
name:element.name,
iframe:'',
data:tdata,
aiload:false
})

}else if(element.flag == "fid"){
let data = [];
for(let f in res.foldernames){
data.push({
fid:f,
fname:res.foldernames[f]['fname'],
pathkey:res.foldernames[f]['pathkey'],
});
}
self.RightData.filedsData.push({
value:data,
flag:element.flag,
name:element.name,
aiload:false
});
self.RightData.folder=data;
}else if(element.flag == "tag"){
let data = [];
let val = [];
if(res[element.flag]){
for (const key in res[element.flag]) {
if (Object.hasOwnProperty.call(res[element.flag], key)) {
const helement = res[element.flag][key];
data.push({
tid:key,
tagname:helement
});
val.push(key)
}
}

}
self.RightData.filedsData.push({
value:val,
flag:element.flag,
name:element.name,
data:data,
aiload:false
})
}else if(element.flag == "multiselect"){
self.RightData.filedsData.push({
value:res[element.flag] || [],
flag:element.flag,
name:element.name,
aiload:false
});
}else if(element.flag == "preview"){
self.RightData.filedsData.push({
value:res[element.flag] || [],
flag:element.flag,
name:element.name,
num:0
});
if(self.RightData.allowedit){
self.$nextTick(function(){
self.RightPreviewSortable()
});
}

}else if(element.flag == "lang"){
self.RightData.filedsData.push({
value:res[element.flag] || '',
flag:element.flag,
name:element.name,
data:element.options,
})
}else if(element.flag == "sys"){
let values = [];
if(res[element.flag]){
values = res[element.flag].split(',');
}
self.RightData.filedsData.push({
value:values,
flag:element.flag,
name:element.name,
data:values,
})
}else{
self.RightData.filedsData.push({
value:res[element.flag] || '',
flag:element.flag,
name:element.name,
data:[],
aiload:false
})
}

}
}
if(self.RightActiveRid.length>1){
self.RightData.img = [];
for(var t in res.icondata){
if(t>=6){
continue;
}
self.RightData.img.push(res.icondata[t]);
}
self.RightData.level = res.level?parseInt(res.level):0;
self.RightData.foldersize = res.size;
self.RightData.link = res.link;
self.RightData.message = res.desc;
}else{
self.RightData.img = [res.icondata];
self.RightData.color = [];
for(var i in res.colors){
self.RightData.color.push('#'+res.colors[i]);
}
self.RightData.title = res.name;
self.RightData.message = res.desc;
self.RightData.link = res.link;
self.RightData.format = res.ext;
self.RightData.size = res.width+'×'+res.height;
self.RightData.foldersize = res.fsize;
self.RightData.grade = parseInt(res.grade);
self.RightData.level = res.level?parseInt(res.level):0;
self.RightData.btime = res.btime;
self.RightData.mtime = res.mtime;
self.RightData.dateline = res.dateline;
}

}
}else if(self.RightType == 'folder'){
if(res){

if(res.num){
self.RightData.foldenum = res.num;
}
if(res.size){
self.RightData.foldersize = res.size;
}
if(res.dateline){
self.RightData.dateline = res.dateline;
}
self.RightData.title = res.fname;
self.RightData.message = res.desc;
let data = [];
let val = [];
if(res['tagdata']){
for (const key in res['tagdata']) {
const helement = res['tagdata'][key];
data.push({
tid:key,
tagname:helement
});
val.push(key)
}

}
self.RightData.filedsData.push({
value:val,
flag:'tag',
name:'标签',
data:data
})
}
}else{
if(res){
if(res.num){
self.RightData.foldenum = res.num;
}else{
self.RightData.foldenum = 0;
}
if(res.size){
self.RightData.foldersize = res.size;
}else{
self.RightData.foldersize = 0;
}
}
}
}).catch(function (error) {
    console.log(error);
});
},
async RightFolderNameChange(val){
let self = this;
let res = await axios.post(MOD_URL+'&op=library&do=folder&operation=rename',{
fid: this.RightActivefid[0],
name:val
});
if(self.$refs.ImageFileRef){
self.$refs.ImageFileRef.EditData({
fid:this.RightActivefid[0],
type:'fname',
value:val
});
}
let node = self.$refs.LeftTreeRef.getNode(this.RightActivefid[0]);
if(node){
node.data.fname = val;
node.data.pfname = val;
}
},
RightFolderNameLanguageChange(val){
let self = this;
if(self.$refs.ImageFileRef){
self.$refs.ImageFileRef.EditData({
fid:this.RightActivefid[0],
type:'fname',
value:val
});
}
this.RightData.title = val;
let node = self.$refs.LeftTreeRef.getNode(this.RightActivefid[0]);
if(node){
node.data.fname = val;
node.data.pfname = val;
}
},
RightParamClean(type){
this.RightFileFlushDrafts();
++this.RightRequestId;
if(this.RightPostParam){
this.RightPostParam();
this.RightPostParam = null;
}
this.answer = '';
                this.answerBox = false;
                this.answerData = [];
this.answerParam = {
                    params:'',
                    recordurl:'',
                    type:'',
                    url:'',
delhistoryurl:''
                };
this.RightNameaiload = false;
if(type){
this.RightData = {
img:[],
color:[],
title:'',
message:'',
link:'',
level:0,
format:'',
size:'',
foldersize:'',
foldenum:'',
grade:0,
btime:'',
mtime:'',
dateline:'',
fileds:[],
filedsData:[],
folder:[],
langkey:null,
Aikey:{},
Aichat : false,
filetype:'',
filenamewirte:false
}

return false;
}
this.RightType = '';
this.RightActiveRid = [];
this.RightActivefid = [];
this.RightData = {
img:[],
color:[],
title:'',
message:'',
link:'',
level:0,
format:'',
size:'',
foldersize:'',
foldenum:'',
grade:0,
btime:'',
mtime:'',
dateline:'',
fileds:[],
filedsData:[],
folder:[],
langkey:null,
Aikey:{},
Aichat : false,
filetype:'',
filenamewirte:false
}
},
RightdragControllerDiv(){
var self = this;
var boxw = document.body.clientWidth;
var fboxw = parseInt(boxw/3);
// 鼠标按下事件
document.onmousemove = function(e) {
var DocumentLeftWidth = e.clientX+1;
DocumentLeftWidth = boxw-DocumentLeftWidth;
if(DocumentLeftWidth>fboxw){
DocumentLeftWidth = fboxw;
}else if(DocumentLeftWidth<260){
DocumentLeftWidth = 260;
}
self.RightWidth = DocumentLeftWidth;
return false;
};
document.onmouseup = function() {
document.onmousemove = null;
document.onmouseup = null;
if(self.LeftCurrenType != 'tags' && self.LeftCurrenType != 'member'){
self.$refs.RefImageLayout.updateImageData();
}
return false;
};
return false;
}
}
};
</script><script type="text/javascript">
var ScreenMixin = {
data(){
return {
Screenshow:true,
ScreenParam:{
appid:'',
fids:'',
pfids:''
},
ScreenProps:{
optionload:'index.php?mod=pichome&op=library&do=ajax&operation=getscreen',
contentload:'index.php?mod=pichome&op=library&do=ajax&operation=searchmenu_num',
classifyload:'index.php?mod=pichome&op=library&do=ajax&operation=getsearchfolder',//分类url
tagload:'index.php?mod=pichome&op=library&do=ajax&operation=search_menu',
isclassify:false,//分类是否显示
}
}
},
methods:{

}
};


</script><script type="text/javascript">
const CommonMixin = {
data(){
return {
PostParam:'',
}
},
methods:{
async CommonGetImageData(type){
var self = this;
if (!this.ispc && this.MobileClosePanel) this.MobileClosePanel();
self.CommonSetHash();//设置hash
self.ImageProps.urlparam = self.CommonSetParam();//获取提交参数
self.$nextTick(function(){
self.FileSetParam();
self.$refs.RefImageLayout.restart();
});
// if(type != 'scroll'){
// 	await self.FileGetData();
// }
},
CommonSetHash(){
var self = this;
var ScreenParam = self.$refs.ScreenBoxRef.GetParam('hash');
var OrderParam = self.HeaderRightBtnGetParam();
var LeftParam = {};
var Params = {}
if(self.DocumentAppid){
Params['appid'] = self.DocumentAppid;
}
if(self.LeftCurrenType == 'notclassify'){
Params['type'] = 'notclassify';
}else if(self.LeftCurrenType == 'nottag'){
Params['type'] = 'nottag';
}else if(self.LeftCurrenType == 'filelist'){
Params['fid'] = this.LeftTree.Currentkey;
}else if(self.LeftCurrenType == 'recycle'){
Params['type'] = 'recycle';
}
if(self.HeaderKeyword){
Params['keyword'] = self.HeaderKeyword;
}
if(parseFloat(self.searchData.aid)){
Params['aid'] = parseFloat(self.searchData.aid);
}
Params = {...Params,...ScreenParam,...OrderParam,...LeftParam};
var arr = [];
for(var key in Params){
arr.push(key+'='+Params[key]);
}
var hash = arr.join('&');
location.hash=hash;
},
CommonSetParam(){
var self = this;
var Params = {};
var ScreenParam = self.$refs.ScreenBoxRef.GetParam();
var OrderParam = self.HeaderRightBtnGetParam();
if(self.DocumentAppid){
Params['appid'] = self.DocumentAppid;
}
if(ScreenParam && ScreenParam.classify){
this.ScreenParam.fids = ScreenParam.classify
}
if(self.LeftCurrenType == 'notclassify'){
Params['fids'] = 'not';
}else if(self.LeftCurrenType == 'nottag'){
Params['tag'] = '-1';
}else if(self.LeftCurrenType == 'filelist'){
Params['fids'] = this.LeftTree.Currentkey;
if(!ScreenParam.classify){
this.ScreenParam.fids = this.LeftTree.Currentkey;
}
}else if(self.LeftCurrenType == 'recycle'){
Params['isrecycle'] = 1;
}
                
 if(parseFloat(self.searchData.aid)){
 	Params['aid'] = parseFloat(self.searchData.aid);
// 	this.islikeness = true;
 }else{
// 	this.islikeness = false;
 }
if(self.HeaderKeyword){
Params['keyword'] = self.HeaderKeyword;
}
Params['hassub'] = self.hassub;
// if(JSON.stringify(ScreenParam) == '{}'){
// 	this.Filehandle();
// }else{
// 	this.Filehandle(1);
// }
return {...Params,...ScreenParam,...OrderParam};
},
CommonGetHashParam(name,url){
if(!url){
var hash=location.hash;
var url=hash.replace(/&.+$/i,'').replace('#','');
}else{
var url=location.hash;
}
if (!name) {
return '';
}
var reg = new RegExp("(^|&)" + name + "=([^&]*)(&|$)");
if (!url) {
return '';
}
var r = url.match(reg);
if (r !== null) {
return decodeURIComponent(r[2]);
}
},
CommonDeleteAll(){
const self = this;
this.headerkeywordInputClearData();
self.$refs.ScreenBoxRef.DeleteAll();
this.CommonGetImageData();
},
async CommonInit(){
//主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}

let aid = this.CommonGetHashParam('aid',location.hash);
if(parseFloat(aid)){
let cropImg = sessionStorage.getItem('cropimg');
this.searchData.aid = parseFloat(aid);
this.searchData.img = cropImg;
}


const {data: res} = await axios.post(MOD_URL+'&op=library&do=ajax&operation=getpagesetting',{
appid:this.DocumentAppid,
fids:this.LeftTree.Currentkey || ''
});
if(res.data){
var getpagesetting = res.data;
}

this.DocumentVapp = res.vappdata?res.vappdata:{appname:'',type:0};
<?php if($_G['setting']['sitename']) { ?>
document.title = this.DocumentVapp.appname+'-<?php echo $_G['setting']['sitename'];?>';
<?php } else { ?>
document.title = this.DocumentVapp.appname;
<?php } ?>

this.OpenDetailType = getpagesetting && getpagesetting.opentype || 'new';
//筛选显示隐藏
let showscreen = sessionStorage.getItem('showscreen');
if(parseInt(showscreen) > -1){
this.Screenshow = parseInt(showscreen)?true:false;
this.HeaderRightBtnScreen.active = parseInt(showscreen);
}


//布局方式
let layout = sessionStorage.getItem('layout');
if(layout){
this.HeaderRightBtnShow.layout = layout;
this.ImageProps.layout = layout;
}else{
this.HeaderRightBtnShow.layout = getpagesetting && getpagesetting.layout || 'waterFall';
this.ImageProps.layout = getpagesetting && getpagesetting.layout || 'waterFall';
}

//其它信息
let other = sessionStorage.getItem('other');
if(other){
this.HeaderRightBtnShow.other = other;
this.ImageProps.ShowMessage.other = other;
}else{
if(getpagesetting && getpagesetting.display && getpagesetting.display.indexOf('other') > -1){
this.HeaderRightBtnShow.other = getpagesetting && getpagesetting.other || '';
this.ImageProps.ShowMessage.other = getpagesetting && getpagesetting.other || '';
}else{
this.ImageProps.ShowMessage.other = '';
}

}
//显示信息
let display = sessionStorage.getItem('display');
if(display && display != 'empty'){
display = display.split(',');
this.HeaderShowChange({
type:'display',
value:display
});
}else{
this.HeaderRightBtnShow.display = getpagesetting && getpagesetting.display || [];
this.ImageProps.ShowMessage.display = getpagesetting && getpagesetting.display || [];
}
//排序方式
let sort = sessionStorage.getItem('sort');
if(sort){
this.HeaderRightBtnShow.sort = sort;
}else{
this.HeaderRightBtnShow.sort = getpagesetting && getpagesetting.desc || 'desc';
}
let order = sessionStorage.getItem('order');
if(order){
this.HeaderRightBtnShow.order = order;
}else{
this.HeaderRightBtnShow.order = getpagesetting && getpagesetting.sort || 'btime';
}
let hassub = sessionStorage.getItem('hassub');
this.hassub = hassub?parseInt(hassub):1;

if(res.folderdata){
let keys = Object.keys(res.folderdata);
if(keys.length){
let pathkey = res.folderdata[keys[0]].pathkey;
let pathkeys = pathkey.split(this.DocumentAppid);
pathkeys.pop();
pathkeys.pop();
if(pathkeys && pathkeys.length){
for (let index = 0; index < pathkeys.length; index++) {
const item = pathkeys[index];
this.LeftTree.defaultOpenkeys.push(item+this.DocumentAppid);
}
}

}
}
this.LeftTree.show = true;
this.CommonGetImageData();
},
CommonHighlight(text,words){
// 默认的标签，如果没有指定，使用span
var i, len = words.length,
re;
//匹配每一个特殊字符 ，进行转义
var specialStr = ["*", ".", "?", "+", "$", "^", "[", "]", "{", "}", "|", "\\", "(", ")", "/", "%"]; 
for (let index = 0; index < specialStr.length; index++) {
const item = specialStr[index];
if(words.indexOf(item) != -1) {
words = words.replace(new RegExp("\\" + item, 'g'), "\\" + item);
}
}
// $.each(specialStr, function(i, item) {

// });
//匹配整个关键词
re = new RegExp(words, 'g');
if(re.test(text)) {
text = text.replace(re, '<span class="highlight">$&</span>');
}
return text;
},
}
}
</script><el-popover
popper-class="MainMenu isdropdown header-dropdown-menu"
trigger="click"
    v-model:visible="MainMenu.show"
:persistent="false"
:show-arrow="false">
<comsort
iscolumn
:defaultval="HeaderRightBtnShow"
placement="right-start"
@change.self="HeaderShowChange">
<template #centent>
<li class="el-dropdown-menu__item--divided"></li>
<el-popover
placement="right-start"
popper-class="isdropdown header-dropdown-menu"
:hide-after="0"
:teleported="false"
trigger="hover">
<ul class="el-dropdown-menu">
<li class="el-dropdown-menu__item">
<label 
class="el-checkbox" 
@click.stop="MainMenuOperation('uploadfolder')">
<span class="el-checkbox__label">上传文件夹</span>
</label>
</li>
<li class="el-dropdown-menu__item">
<label 
class="el-checkbox" 
@click.stop="MainMenuOperation('uploadfile')">
<span class="el-checkbox__label">上传文件</span>
</label>
</li>
<li class="el-dropdown-menu__item" v-if="LeftCurrenType == 'filelist'">
<label 
class="el-checkbox" 
@click.stop="MainMenuOperation('addchild')">
<span class="el-checkbox__label">新增子级文件夹</span>
</label>
</li>
<li class="el-dropdown-menu__item" v-if="LeftCurrenType != 'filelist'">
<label 
class="el-checkbox" 
@click.stop="MainMenuOperation('add')">
<span class="el-checkbox__label">新增文件夹</span>
</label>
</li>
</ul>
<template #reference>
<li class="el-dropdown-menu__item">
<label class="el-checkbox">
<span class="el-checkbox__input">
<span class="el-checkbox__inner" style="opacity:0;"></span>
</span>
<span class="el-checkbox__label">creates</span>
<el-icon :size="size" class="el-icon--right">
<Arrow-Right/>
</el-icon>
</label>
</li>
</template>
</el-popover>
</template>
</comsort>
</el-popover>
<script>
const MainMixins = {
data(){
return {
MainMenu:{
show:false
}
}
},
methods:{
MainMenuShow(){
var self = this;
if(this.ImageMenu && this.ImageMenu.show){
this.ImageMenu.show = false;
}
if(this.fileMunu && this.fileMunu.show){
this.fileMunu.show = false;
}
if(this.LeftTreePopover && this.LeftTreePopover.show){
this.LeftTreePopover.show = false;
}
this.MainMenu.show = true;
self.$nextTick(function(){
let menu = document.querySelector('.MainMenu')
var evt = event || window.event;
var clientWidth = document.documentElement.clientWidth || document.body.clientWidth ;
var scrollLeft = document.documentElement.scrollLeft || document.body.scrollLeft;

var clientHeight = document.documentElement.clientHeight || document.body.clientHeight ;
var scrollTop = document.documentElement.scrollTop || document.body.scrollTop ;
//给left和top分别赋值为鼠标的位置；
menu.style.left = evt.pageX+"px";
menu.style.top = evt.pageY+"px";
//如果鼠标右边放不下菜单，就把left的值的改了
if(evt.pageX+100>clientWidth+scrollLeft){//菜单应该在鼠标左边；
var left1 = evt.pageX-100;
menu.style.left = left1+"px";
}
//如果鼠标下边放不下菜单，就把top的值的改了
if(evt.pageY+100>clientHeight+scrollTop){
var top1 = (evt.pageY-100);
menu.style.top = top1+"px";
}
})

},
MainMenuOperation(type){
var self = this;
self.$refs.popoverUploadBtn.hide();
if(type == 'addchild'){
this.MainMenu.show = false;
var node = self.$refs.LeftTreeRef.getNode(this.LeftTree.Currentkey);
this.LeftTreePopover.node = node;
this.LeftTreeOperation('addchild')
}else if(type == 'add'){
this.LeftTreeOperation('addparent')
}else if(type == 'uploadfolder'){

}else if(type == 'uploadfile'){

}

}
}
};
</script><?php if($_G['setting']['defaultspacesetting']['bz']=='dzz') { ?>
<script>
const UploaddzzMinxins = {
data() {
return {

}
},

methods: {

    multiupload(item){
//分片数据
let self=this;
if(item.size<=0){
item['fileStatus'] = 4;
item['error']='文件内容错误';
self.UploadAccomplish(item);
return ;
}else{
let bursts = this.UploadBurst(item.raw);//文件分片
if(bursts.length){
let argments = this.UploadExportLocation(self.UploaderData.folderData,item);
item['percentage']=0;
this.UploadRequest(bursts,item,argments,0);
}else{
item['fileStatus'] = 4;
item['error']='文件内容错误';
self.UploadAccomplish(item);
}
}
},


UploadBurst(fileObj){//文件分片
// 将文件按固定大小（2M）进行切片，注意此处同时声明了多个常量
const chunkSize = <?php echo $_G['setting']['maxChunkSize'];?>,
chunkList = [], // 保存所有切片的数组
chunkListLength = Math.ceil(fileObj.size / chunkSize),// 计算总共多个切片
suffix = fileObj.name.slice(fileObj.name.lastIndexOf('.') + 1)// 文件后缀名
let curChunk = 0 // 切片时的初始位置
for (let i = 0; i < chunkListLength; i++) {
let start = i * chunkSize;
let end = start + chunkSize;

if(end >= fileObj.size){
end = fileObj.size;
}

const _chunkFile = fileObj.slice(start, end) // 分片文件
let relativePath = '';
if(fileObj.webkitRelativePath){
relativePath = fileObj.webkitRelativePath;
}
if(fileObj.fullPath){
relativePath = fileObj.fullPath;
}
chunkList.push({
range:start+'-'+(end - 1),
// file:formdata,
size:fileObj.size,
                        chunksize:end-start+1,
formdata:{
chunkFile:_chunkFile,
relativePath:relativePath,
},
name:encodeURIComponent(fileObj.name)
})
curChunk += chunkSize
}
return chunkList;
},
            UploadRequest(bursts,item,argments,uploaded){//请求上传
const self = this;
const burst=bursts.shift();
const formdata = new FormData();
formdata.append('files[]', burst.formdata.chunkFile);
formdata.append('container', this.DocumentAppid);
formdata.append('chunkSize', <?php echo $_G['setting']['maxChunkSize'];?>);

if(argments.fid){
formdata.append('pfid', argments.fid);
}
if(argments.relativePath){
formdata.append('relativePath', argments.relativePath);
}
axios({
url: MOD_URL+'&op=library&do=upload&operation=uploads&notqs=1',
method: 'post',
headers: {
'Content-Disposition':'attachment; filename="'+burst.name+'"',
'Content-Type': 'multipart/form-data',
'Content-Range':'bytes '+burst.range+'/'+burst.size
},
data: formdata,
onUploadProgress: (progressEvent) => {
item['percentage'] =  uploaded+progressEvent.loaded;
}

}).then((res)=>{
let data=res.data.files;
console.log(bursts);
if(data && data.length){
if(data[0].error){//分块上传失败
item['fileStatus'] = 4;
item['error']=data[0].error;
self.UploadAccomplish(item);
}else if(data[0].data){//分块上传完成

item['fileStatus'] = 3;
item['FileData'] = data[0].data;
self.UploadAccomplish(item);
}else{
if(bursts.length>0){
self.UploadRequest(bursts,item,argments,uploaded+burst.chunksize);
}else{
item['fileStatus'] = 4;
item['error']='上传错误';
self.UploadAccomplish(item);
}
}
}
}).catch(function(error){
item['fileStatus'] = 4;
item['error']=error;
self.UploadAccomplish(item);
});

}
}
}
</script>
<?php } elseif($_G['setting']['defaultspacesetting']['bz']=='QCOS') { ?><script type="text/javascript" src="dzz/qcos/api/cos-js-sdk-v5-master/dist/cos-js-sdk-v5.js" ></script>
<script>
 const getAuthorization=(options, callback) => {
var url ='dzz/qcos/api/cos-js-sdk-v5-master/server/sts.php';
var xhr = new XMLHttpRequest();
xhr.open('GET', url, true);
xhr.onload = function (e) {
try {
var data = JSON.parse(e.target.responseText);
if(data.error){
console.log(data.error);
}else{
var credentials = data.credentials;
callback({
TmpSecretId: credentials.tmpSecretId,
TmpSecretKey: credentials.tmpSecretKey,
XCosSecurityToken: credentials.sessionToken,
ExpiredTime: data.expiredTime, // SDK 在 ExpiredTime 时间前，不会再次调用 getAuthorization
});
}
} catch (error) {
console.log(error);
return false;
}

};
xhr.send();
};
const UploadQCOSMinxins = {
data() {
return {
cos:null,

}
},
created(){

 this.cos = new COS({
getAuthorization: getAuthorization,//获取签名
FileParallelLimit: 3,    // 控制文件上传并发数
ChunkParallelLimit: 16,   // 控制单个文件下分片上传并发数
ChunkSize: 1024*1024*2,  // 控制分片大小，单位 B
ProgressInterval: 1,  // 控制 onProgress 回调的间隔
ChunkRetryTimes: 3,   // 控制文件切片后单片上传失败后重试次数
UploadCheckContentMd5: true,   // 上传过程计算 Content-MD5
});
},
methods: {

multiupload(item){
//分片数据
let self=this;

item.Key = 'tmpupload/' + self.clouddata.uid + '/' + ((item.webkitRelativePath!='') ? item.webkitRelativePath : item.raw.name);
if(!item.size) {
item['fileStatus'] = 4;
item['error']='文件内容错误';
let findex=self.UploaderData.fqueue.indexOf(item.id);
let findex1=self.UploaderData.queue.indexOf(item.id);
if(findex>-1) self.UploaderData.fqueue.splice(findex,1);
if(findex1>-1) self.UploaderData.queue.splice(findex1,1);
return;
}
self.cos.sliceUploadFile({
Bucket: self.clouddata.Bucket, /* 必须 */
Region: self.clouddata.Region,     /* 存储桶所在地域，必须字段 */
Key: item.Key,              /* 必须 */
Body: item.raw,                /* 必须 */
onTaskReady: function (taskId) {
item.taskid=taskId;
},
onProgress: function (info) {           /* 非必须 */
var percent = parseInt(info.percent * 10000) / 100;
var speed = parseInt(info.speed / 1024 / 1024 * 100) / 100;
item['percentage'] = info.loaded;
}
}, function (err, data) {
item.taskid=null;
if (err) {

item['fileStatus'] = 4;
item['error']=err;
let findex=self.UploaderData.fqueue.indexOf(item.id);
let findex1=self.UploaderData.queue.indexOf(item.id);
if(findex>-1) self.UploaderData.fqueue.splice(findex,1);
if(findex1>-1) self.UploaderData.queue.splice(findex1,1);
} else {
// 获取到文件的md5,添加到data中
data.md5 = item.md5;
data.size = item.size;
data.remoteid = self.clouddata.remoteid;
data.appid = self.DocumentAppid;
data.bz = self.clouddata.bz;
data.did = self.clouddata.did;
if (!data.Key && data.statusCode == 200) {
data.Key = item.Key;
data.Bucket = clouddata.Bucket;
}
let argments = self.UploadExportLocation(self.UploaderData.folderData,item);
if(argments.fid){
data.pfid=argments.fid;
}
if(argments.relativePath){
data.relativePath= argments.relativePath;
}
 axios({
url: MOD_URL+'&op=library&do=upload&operation=cloudupload',
method: 'post',
data: data,
}).then(res=>{

if(res.data.success){
item['FileData'] = res.data.data;
item['FileData']['folder'] = res.data.data.folder;

self.UploadAccomplish(item);
}else{
item['fileStatus'] = 4;
item['error']=res.data.msg;
self.UploadAccomplish(item);
}
}).catch(function(error){
 item['fileStatus'] = 4;
item['error']='上传失败';
self.UploadAccomplish(item);
 });

}
});
}
}
}
</script>
<?php } elseif($_G['setting']['defaultspacesetting']['bz']=='ALIOSS') { ?><script>
const UploadALIOSSMinxins = {
    methods: {
        UploadCarryOut(key) {
            const item = this.UploaderData.fdata.find(current => current.id == key);
            if (item) this.multiupload(item);
        },
        async OssRequest(action, data) {
            const response = await axios.post(MOD_URL + '&op=library&do=upload&operation=oss_' + action,
                Object.assign({oss_submit: true, formhash: '<?php echo FORMHASH;?>'}, data));
            if (!response || !response.data || !response.data.success) {
                throw new Error(response && response.data && response.data.msg || '上传失败');
            }
            return response.data.data;
        },
        async multiupload(item) {
            item.fileStatus = 2;
            item.error = '';
            item.ossCancelled = false;
            try {
                if (!item.ossUpload) {
                    const relative = item.isfolder ? (item.webkitRelativePath || '') : '';
                    const slash = relative.lastIndexOf('/');
                    const session = await this.OssRequest('start', {
                        appid: this.DocumentAppid, pfid: item.fid || '', name: item.raw.name,
                        size: item.size, relativePath: slash >= 0 ? relative.slice(0, slash) : ''
                    });
                    item.ossUpload = Object.assign(session, {nextPart: 1, expires: Date.now() + 86400000});
                }
                const session = item.ossUpload;
                if (item.ossCancelled) throw new Error('Cancelled');
                const count = Math.ceil(item.size / session.partSize);
                for (let part = session.nextPart; part <= count; part++) {
                    if (item.ossCancelled) throw new Error('Cancelled');
                    const start = (part - 1) * session.partSize;
                    const end = Math.min(part * session.partSize, item.size);
                    let uploaded = false;
                    let lastError;
                    for (let attempt = 0; attempt < 3 && !uploaded; attempt++) {
                        if (item.ossCancelled) throw new Error('Cancelled');
                        try {
                            const signed = await this.OssRequest('sign', {token: session.token, part});
                            if (item.ossCancelled) throw new Error('Cancelled');
                            await new Promise((resolve, reject) => {
                                const xhr = new XMLHttpRequest();
                                item.ossXhr = xhr;
                                xhr.open('PUT', signed.url, true);
                                xhr.setRequestHeader('Content-Type', 'application/octet-stream');
                                xhr.upload.onprogress = event => { item.percentage = start + event.loaded; };
                                xhr.onload = () => xhr.status >= 200 && xhr.status < 300 ? resolve() : reject(new Error('OSS HTTP ' + xhr.status));
                                xhr.onerror = () => reject(new Error('OSS network/CORS error'));
                                xhr.onabort = () => reject(new Error('Cancelled'));
                                xhr.send(item.raw.slice(start, end));
                            });
                            uploaded = true;
                        } catch (error) { lastError = error; }
                    }
                    if (!uploaded) throw lastError;
                    session.nextPart = part + 1;
                    item.percentage = end;
                }
                item.ossFinalizing = true;
                item.FileData = await this.OssRequest('finish', {token: session.token});
                item.ossUpload = null;
                this.UploadAccomplish(item);
            } catch (error) {
                if (item.ossCancelled) {
                    if (item.ossUpload) await this.OssRequest('abort', {token: item.ossUpload.token}).catch(() => {});
                    item.ossUpload = null;
                    item.fileStatus = 5;
                    this.UploaderData.queue = this.UploaderData.queue.filter(id => id !== item.id);
                    this.UploadQueuenids();
                } else {
                    if (item.ossUpload && Date.now() >= item.ossUpload.expires) item.ossUpload = null;
                    item.fileStatus = 4;
                    item.error = error.message || '上传失败';
                    this.UploadAccomplish(item);
                }
            } finally {
                item.ossXhr = null;
                item.ossFinalizing = false;
            }
        },
        CancelCloudUpload(item) {
            if (item.ossFinalizing) return;
            item.ossCancelled = true;
            if (item.ossXhr) item.ossXhr.abort();
        }
    }
};
</script>
<?php } ?>
    <!--分享对话框加载--><?php include template('shareAddDialog','./dzz/shares/template/')?></div>
<script>
function tabgroup_callback(data,flag){
dzzoffice.WindowThis.RightTabGroup(data,flag)
}
function lefttabgroup_callback(data,flag){
dzzoffice.WindowThis.LeftTabGroup(data,flag)
}
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch, computed, onBeforeUpdate } = Vue;
var dzzoffice = createApp({
data(){
return {
DocumentOverlay:{
left:false,
screen:false,
main:false,
right:false
},
fMOD_URL:MOD_URL,
DocumentResize:0,
DocumentAppid:'',
DocumentCtrl:false,
DocumentDropActive:false,
DocumentDropActive1:false,
OpenDetailType:'new',
scrollref:null,
DocumentThemeColor:'',//dark
DocumentVapp:{appname:'',type:0},
main_scrollbar_loading:false
}
},
watch: {
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true,
// immediate:true
},
'ImageIcon.data':{
handler(newval){
this.ImageGetThumb();
},
deep:true
}
},
created(){
this.handleIsPc();
<?php if($_GET['do'] == 'tags' ||  $_GET['do'] == 'user') { ?>
this.DocumentAppid = '<?php echo $appid;?>';
<?php } else { ?>
this.DocumentAppid = this.CommonGetHashParam('appid');
if(this.DocumentAppid){
this.ScreenParam.appid = this.DocumentAppid;
var ShowScreen = sessionStorage.getItem('showscreen')? sessionStorage.getItem('showscreen'):1;
if(parseInt(ShowScreen)){
this.Screenshow = true;
}else{
this.Screenshow = false;
}
}
<?php } ?>
},

mixins:[FilepressMediaResponsive,leftMixins,HeaderMixins,ScreenMixin,CommonMixin,MixinImage,UploaderMinxins,RightMixin,MainMixins,FileMixins,Upload<?php echo $_G['setting']['defaultspacesetting']['bz'];?>Minxins,ShareAddDialogMixin],

methods:{
DocumentPageContentNotChecked(){
if(this.RightType == 'folder'){
if(this.RightActivefid[0] != this.LeftTree.Currentkey){
this.RightParamClean();
this.RightType = 'folder';
this.RightActivefid = [this.LeftTree.Currentkey];
this.RightGetData();
}
}else if(this.RightType == 'file'){
this.RightParamClean();
if(this.LeftCurrenType == 'filelist'){
this.RightType = 'folder';
this.RightActivefid = [this.LeftTree.Currentkey];

}else{
this.RightType = JSON.parse(JSON.stringify(this.LeftCurrenType));
}
this.RightGetData();
}
},
async ImageUploadDropEvent(e) {
const self = this;
if(this.LeftCurrenType == 'recycle' || this.DocumentVapp.type != 3){
return false;
}
e.preventDefault();
const dataTransfer = e.dataTransfer;

if(dataTransfer.items && dataTransfer.items.length){

for (let index = 0; index < dataTransfer.items.length; index++) {
const element = dataTransfer.items[index];
const folder = element.webkitGetAsEntry();
if (folder && folder.isDirectory) {
readFolder(folder).then(files=>{
this.UploadFileChange(files,'drop');
});
}else{
if(element.getAsFile()){
this.UploadChange([element.getAsFile()],'drop');
}

}
}
}

this.DocumentDropActive = false;
async function readFolder(folder) {
const files = [];
const reader = folder.createReader();
while(true) {
const entries = await new Promise(resolve => {
reader.readEntries(resolve); 
});

if(!entries.length) break;
const promises = entries.map(async item => {
if(item.isFile) {
let entry = await doSomethingAsync(item);
files.push(entry); // 获取文件对象
} else if(item.isDirectory) {
files.push(...await readFolder(item)); // 递归读取子文件夹
}
});

// 并发执行所有promise
await Promise.all(promises);
}

return files;
}
async function doSomethingAsync(entry) {
let data = '';
let promises = await new Promise(resolve => {
entry.file(file => {
let rawurl = entry.fullPath;
rawurl = rawurl.substr(rawurl.indexOf('/') + 1);
file['fullPath'] = rawurl;
// 获取文件成功  
resolve(file)
}, error => {
// 获取文件失败
console.log('数据获取失败');
});
});
return promises;
}
},
HandleElScrollbar(){
var self = this;
self.$refs.RefImageLayout.HandleElScrollbar();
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
DocumentHideAllPop(){
const self = this;
//左侧树隐藏
self.LeftTreePopover.show = false;
//筛选隐藏
if(self.$refs.ScreenBoxRef){
self.$refs.ScreenBoxRef.hidePopover();
}
//文件隐藏
self.fileMunu.show = false;
//图片隐藏
self.ImageMenu.show = false;
//筛选隐藏
if(self.$refs.cameraPopover){
self.$refs.cameraPopover.hide();
}


},
handleDocumentOverlay(status,type){
for (const key in this.DocumentOverlay) {
this.DocumentOverlay[key] = status;
}
if(this.DocumentOverlay[type]){
this.DocumentOverlay[type] = false;
}
}
},
components: {
},
mounted(){
var self = this;
<?php if($_GET['do'] == 'tags' ||  $_GET['do'] == 'user') { } else { ?>
if(this.DocumentAppid){
this.HeaderRightBtnCreate()
// this.CommonGetImageData();
this.CommonInit();
}
<?php } ?>
// 
this.scrollref = self.$refs.MainscrollbarRef;

const dropArea = document.querySelector('.dzz-container');
dropArea.addEventListener("drop", self.ImageUploadDropEvent, false);
dropArea.addEventListener("dragover", function(e){
if(self.LeftCurrenType == 'recycle' || self.DocumentVapp.type != 3){
return false;
}
// e.dataTransfer.dropEffect = 'copy';
e.stopPropagation();
e.preventDefault();
self.DocumentDropActive = true;
}, false);
document.addEventListener("dragleave", function(e){
if(self.LeftCurrenType == 'recycle' || self.DocumentVapp.type != 3){
return false;
}
e.stopPropagation()
e.preventDefault()
var dropbox = e.target.closest('.dzz-container');
if(!dropbox){
self.DocumentDropActive = false;
}
}, false);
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
dzzoffice.WindowThis = this;
}
});
dzzoffice.use(ElementPlus, {
<?php if($_G['language']=='zh-CN') { ?>
locale: <?php echo $_G['language_list'][$_G['language']]['elementflagCamel'];?>,
<?php } ?>
});

for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice.component(key, component)
}
// 屏蔽警告信息
dzzoffice.config.warnHandler = function(){return null};
dzzoffice.use(DzzScreen);
dzzoffice.component('comavatar', comavatar);
dzzoffice.component('international',international);
dzzoffice.use(ImageLayout);
dzzoffice.use(DzzCollectdialog);
dzzoffice.use(ImageFile);
dzzoffice.component('language',language);
dzzoffice.component('comsort', comsort);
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