<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:14:{s:69:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/page/tag.htm";i:1798385992;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798385992;s:90:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/header/index.htm";i:1795747102;s:90:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/header/right.htm";i:1795747102;s:93:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/index/header/rightBtn.htm";i:1795747102;s:82:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/index.htm";i:1795747102;s:80:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/tag.htm";i:1795747102;s:85:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/tabgroup.htm";i:1795747102;s:80:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/tag/left.htm";i:1795747102;s:83:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/tag/content.htm";i:1795747102;s:84:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/Jsindex.htm";i:1795747102;s:87:"D:\code\FilePress\/./dzz/pichome/template/librarylist/pc/components/left/tabgroupjs.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_tag_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<script src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" type="text/css" href="dzz/pichome/template/librarylist/pc/assets/css/tag.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="./data/template/dzz_pichome_librarylist_pc_page_tag_381ccb7e0f87b60d9a9218b7d36b99e8_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/locale/index.js?<?php echo VERHASH;?>" ></script>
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
</script>
<style>
.taguploader [class*=el-icon]+span{
margin:0 ;
}
</style><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=2">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="dzzoffice" class="filepress-gallery">
<el-container>
<el-header class="page-header" id="top_header" height="60px">	<div  class="h-left" style="justify-content: start;width: 240px;
    padding-right: 20px;">
<el-link :underline="false" href="index.php?mod=pichome&amp;op=library" style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon></el-link>
<el-link :underline="false" href="index.php?mod=pichome&amp;op=library"  style="color:var(--el-text-color-primary);font-size:var(--el-font-size-large)">{{ DocumentVapp.appname }}</el-link>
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
</script></el-header>
<el-container>
    <el-aside class="page-left" :width="LeftWidth+'px'"><div class="left-main" style="height: calc(100% - 40px);">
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
@mousedown.prevent="LeftdragControllerDiv"
:style="{position: 'absolute',height: '100%',width: '4px',top: '0',left: LeftWidth-2+'px',cursor: 'col-resize','z-index': 100}" 
ref="leftResize" 
id="leftResize"></div>
<div v-if="DocumentOverlay.left" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>    </el-aside>
<el-aside class="page-left" width="200px"><div class="left-main left-tag-main" style="padding-bottom:0;">
<el-scrollbar 
ref="TagLeftScroll" 
view-class="TagLeftScrollView"
@scroll="DocumentHideAllPop">
<el-menu style="border:0;padding-left: 10px;" :default-active="TagLeftActive">
<el-menu-item index="" @click="TagLeftClick('')">
<el-icon class="icon">
<Suitcase />
</el-icon>
<el-text>标签管理</el-text>
<span class="num">{{TagLeftTotal}}</span>
</el-menu-item>
<el-menu-item index="nocat" @click="TagLeftClick('nocat')">
<el-icon class="icon"><Discount /></el-icon>
<el-text>未分类</el-text>
<span class="num">{{TagLeftNocatTotal}}</span>
</el-menu-item>
</el-menu>
<div class="tree-tip" style="padding-left: 16px;margin-top: 10px;">
<span style="font-size: 14px;">
标签群组
</span>
<div class="rigth" style="opacity: 1;cursor: pointer;">
<el-tooltip content="添加" placement="top">
<el-button 
text 
icon="Plus" 
size="small" 
style="margin: 0;padding: 5px 8px;"
@click.stop="TagLeftAdd"></el-button>
</el-tooltip>
</div>
</div>
<el-menu style="border:0;padding-left: 10px;" id="TagGroupBox" :default-active="TagLeftActive">
<el-menu-item
v-for="item in TagLeftData"
:key="item.cid"
:index="item.cid"
@contextmenu.prevent="TagLeftContextmenu(item)"
@click="TagLeftClick(item.cid)">
<el-icon  class="icon"><Collection-Tag /></el-icon>
<div class="el-text">
<!-- <template v-if="item.edit">
<el-input
:ref="'tagleftinput'+item.cid" 
v-model.trim="item.text" 
maxlength="20" 
placeholder="请输入"
size="small"
@click.stop.native 
@keyup.enter.native="TagLeftinputRename"
@blur="TagLeftinputRename" />
</template>
<template v-else> -->
{{item.text}}
<!-- </template> -->
</div>
<span class="num">{{item.num}}</span>
</el-menu-item>
</el-menu>
</el-scrollbar>
<div v-if="DocumentOverlay.group" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>
</div>
<el-popover
popper-class="isdropdown header-dropdown-menu"
trigger="click"
ref="tagLeftMenu"
:popper-style="{top: tagLeftMenu.top, left: tagLeftMenu.left}"
    v-model:visible="tagLeftMenu.show"
@after-enter="handleDocumentOverlay(true,'group')"
@before-leave="handleDocumentOverlay(false,'group')"
width="auto"
:show-arrow="false">
    <ul class="el-dropdown-menu">
<li
class="el-dropdown-menu__item" 
@click="TagLeftOperation('search')">
<el-icon><Search /></el-icon>
            搜索包含群组标签的项目
</li>
<li 
class="el-dropdown-menu__item" 
@click="TagLeftOperation('rename')">
<el-icon><Edit-Pen /></el-icon>
            改名
</li>
<el-divider style="margin: 4px 0;"></el-divider>
<li
class="el-dropdown-menu__item" 
@click="TagLeftOperation('delete')">
<el-icon><Delete /></el-icon>
            删除
</li>
</ul>
</el-popover>

<el-dialog
    v-model="tagLeftAddClass.Visible"
    :title="tagLeftAddClass.title"
:close-on-click-modal="false"
:close-on-press-escape="false"
:show-close="!tagLeftAddClass.loading">
<el-form>
<el-form-item label="名称：">
<div class="language-box">
<el-input v-model="tagLeftAddClass.name" clearable></el-input>
<language 
v-if="tagLeftAddClass.langkey" 
:langkey="tagLeftAddClass.langkey"
@change="tagLeftAddClassName"></language>
</div>
  	
</el-form-item>
  	</el-form>
    <template #footer>
      <span class="dialog-footer">
<el-button @click="tagLeftAddClass.Visible = false" :disabled="tagLeftAddClass.loading">取消</el-button>
<el-button type="primary" @click="tagLeftAddClassSubmit" :loading="tagLeftAddClass.loading">确定</el-button>
      </span>
    </template>
</el-dialog>

<script>
const TagLeftMixin = {
data(){
return {
TagLeftActive:'',
TagLeftData:[],
TagLeftTotal:0,
TagLeftNocatTotal:0,
tagLeftMenu:{
show:false,
data:null,
top:0,
left:0
},
TagLeftAddloading:false,
tagLeftAddClass:{
title:'',
Visible:false,
langkey:'',
name:'',
loading:false,
},
}
},
created(){
var TagLeftData = [];
var arr = <?php echo $arr;?>;
this.TagLeftTotal = arr.all;
this.TagLeftNocatTotal = arr.nocat;
for(var i in arr.data){
TagLeftData.push({
text:arr.data[i].text,
cid:arr.data[i].cid,
ptext:arr.data[i].text,
edit:false,
num:arr.data[i].num,
langkey:arr.data[i].langkey?arr.data[i].langkey:''
})
}
this.TagLeftData = TagLeftData;
var hash = location.hash;
if(hash){
hash = hash.replace('#type=','');
this.TagLeftActive = hash;
}
this.TagCententGetData();
},
methods:{
async tagLeftAddClassSubmit(type){
let self = this;
if(!this.tagLeftAddClass.name)return false;
this.tagLeftAddClass.loading = true;
if(this.tagLeftAddClass.type == 'add'){
let {data: res} = await axios.post(MOD_URL+'&op=library&do=tags&operation=addgroup',{
formhash:'<?php echo FORMHASH;?>',
classifysubmit:true,
appid:this.DocumentAppid,
name:this.tagLeftAddClass.name,
});
if(!res.success){
self.$message.error(res.msg || '添加失败');
return false;
}
this.TagLeftData.push({
text:this.tagLeftAddClass.name,
cid:res.cid,
num:0,
langkey:res.data.langkey&&res.data.langkey.name?res.data.langkey.name:''
});
this.tagLeftAddClass.loading = false;
this.tagLeftAddClass.Visible = false;
}else{
this.TagLeftinputRename();
}
},

async TagLeftAdd(){
var self = this;
// tagLeftAddClass:{
// 	title:'',
// 	Visible:false,
// 	langkey:'',
// 	name:'',
// 	loading:false
// },

this.tagLeftAddClass.title = '添加';
this.tagLeftAddClass.langkey = '';
this.tagLeftAddClass.name = '';
this.tagLeftAddClass.type = 'add';
this.tagLeftAddClass.loading = false;
this.tagLeftAddClass.Visible = true;

},
async TagLeftinputRename(){

var self = this;
if(this.tagLeftAddClass.name == ''){
return false;
}
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=renametaggroup',{
appid:this.DocumentAppid,
catname:this.tagLeftAddClass.name,
cid:this.tagLeftMenu.data.cid,
});
this.tagLeftAddClass.loading = false;
if(res.data.success){
this.tagLeftMenu.data.text = this.tagLeftAddClass.name;
this.tagLeftAddClass.Visible = false;
}else{
self.$message.error(res.data.msg || '修改失败');
}


},
tagLeftAddClassName(val){
this.tagLeftMenu.data.text = val;
this.tagLeftAddClass.name = val;
},
async TagLeftDelete(){//群组删除
var self = this;
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=delgroup',{
appid:this.DocumentAppid,
cid:this.tagLeftMenu.data.cid,
});

if(res.data.success){
var index = this.TagLeftData.findIndex(function(current){
return current.cid == self.tagLeftMenu.data.cid;
});
this.TagLeftData.splice(index,1);
this.TagLeftHandleNum(res.data.arr);
self.$nextTick(function(){
var curr = this.TagLeftData[index];
if(curr){
self.TagLeftActive = curr.cid;
}else{
self.TagLeftActive = '';
}
self.TagCententGetData();
});
}else{
self.$message.error(res.data.msg || '删除失败');
}
},
async TagLeftOperation(type){
var self = this;
this.tagLeftMenu.show = false;
if(type == 'rename'){
// console.log(this.tagLeftMenu.data);
// this.tagLeftMenu.data.edit = true;
// self.$nextTick(function(){
// 	self.$refs['tagleftinput'+this.tagLeftMenu.data.cid][0].select();
// });

this.tagLeftAddClass.title = '改名';
this.tagLeftAddClass.langkey = this.tagLeftMenu.data.langkey&&this.tagLeftMenu.data.langkey.catname?this.tagLeftMenu.data.langkey.catname:'';
this.tagLeftAddClass.name = this.tagLeftMenu.data.text;
this.tagLeftAddClass.type = 'edit';
this.tagLeftAddClass.loading = false;
this.tagLeftAddClass.Visible = true;


}else if(type == 'search'){
var tags = [];
if(this.TagLeftActive == this.tagLeftMenu.data.cid){
for(var i in this.tagCententData){
tags.push(this.tagCententData[i].tid)
}
}else{
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=gettaggroup',{
appid:this.DocumentAppid,
cid:this.tagLeftMenu.data.cid,
});
for(var i in res.data.data){
tags.push(res.data.data[i].tid);
}
}
if(tags.length){
window.location.href = MOD_URL+'&op=library&do=filelist#appid='+this.DocumentAppid+'&tag='+tags.join(',')
}
}else{
if(parseInt(this.tagLeftMenu.data.num)){
self.$messageBox.confirm(
'确定要删除这个标签群组吗？',
'删除标签群组',
{
confirmButtonText: '删除标签群组',
cancelButtonText: '取消',
type: 'error',
icon: 'QuestionFilled',
}).then(function(){
self.TagLeftDelete();
});
}else{
self.TagLeftDelete();
}

}
},
TagLeftContextmenu(item){
var self = this;
this.DocumentHideAllPop();
if(this.LeftTreePopover && this.LeftTreePopover.show){
this.LeftTreePopover.show = false;
}
if(this.tagContextMenu && this.tagContextMenu.show){
this.tagContextMenu.show = false;
}
let menu = self.$refs.tagLeftMenu.popperRef.contentRef;
var evt = event || window.event;
var clientWidth = document.documentElement.clientWidth || document.body.clientWidth ;
var scrollLeft = document.documentElement.scrollLeft || document.body.scrollLeft;
 
var clientHeight = document.documentElement.clientHeight || document.body.clientHeight ;
var scrollTop = document.documentElement.scrollTop || document.body.scrollTop ;
//给left和top分别赋值为鼠标的位置；
this.tagLeftMenu.left = evt.pageX+"px";
this.tagLeftMenu.top = evt.pageY+"px";
//如果鼠标右边放不下菜单，就把left的值的改了
if(evt.pageX+100>clientWidth+scrollLeft){//菜单应该在鼠标左边；
var left1 = evt.pageX-100;
this.tagLeftMenu.left = left1+"px";
}
//如果鼠标下边放不下菜单，就把top的值的改了
if(evt.pageY+100>clientHeight+scrollTop){
var top1 = (evt.pageY-100);
this.tagLeftMenu.top = top1+"px";
}
this.tagLeftMenu.data = item;
self.$nextTick(function(){
self.tagLeftMenu.show = true;
});
},
TagLeftClick(val){
if(this.TagLeftActive == val){
return false;
}
this.TagLeftActive = val;
if(this.TagLeftActive){
location.hash='#type='+this.TagLeftActive;
}else{
location.hash='';
}

this.TagCententGetData();
},
async TagLeftSort(){
var cids = this.TagLeftData.map(function(item){
return item.cid;
})
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=sorttaggroup',{
appid:this.DocumentAppid,
cids:cids,
});
if(res.data.success){
}else{
self.$message.error(res.data.msg || 'sort_fail');
}
},
TagLeftHandleNum(data){//处理数量
this.TagLeftTotal = data.all;
this.TagLeftNocatTotal = data.nocat;
for(var i in this.TagLeftData){
var item = this.TagLeftData[i];
var curr = data.data.find(function(current){
return current.cid == item.cid;
});
item.num = curr.num;
}
},
},
mounted(){
var self = this;
var el = document.getElementById('TagGroupBox');
//设置配置
var ops = {
animation: 200,
//拖动结束
onEnd: function ({ newIndex, oldIndex }) {
var val = self.TagLeftData[oldIndex];
self.TagLeftData.splice(oldIndex, 1);
self.TagLeftData.splice(newIndex, 0, val);
self.TagLeftSort();
},};
//初始化
var sortable = Sortable.create(el, ops);
}
}
</script></el-aside>
<el-main style="overflow: hidden;padding: 0;position: relative;">
<el-scrollbar id="container_scroll" ref="scrollbar" @scroll="DocumentHideAllPop">
<div class="page-content"><div class="tag-group-box">
<template v-if="!TagLeftActive || TagLeftActive=='nocat'">
<el-skeleton :loading="tagCententLoading" animated>
<template #template>
<div 
v-for="item in 5" 
class="tag-group">
<div class="title">
<el-skeleton-item variant="text" style="width: 80px;height: 29px;"></el-skeleton-item>
</div>
<div class="clearfix">
<el-skeleton-item v-for="key in 6" variant="text" style="width: 55px;height: 24px;border-radius: 9999px;margin-right: 8px;"></el-skeleton-item>
</div>
</div>
</template>
<template #default>
<template v-for="(item,key) in tagCententData">
<div 
class="tag-group" 
:class="'tag-group_'+key" 
v-if="item.data.length"
:ref="'taggroup_'+key">
<el-affix :target="'.tag-group_'+key" :offset="60">
<p class="title">{{ item.text }}
<span class="num">（{{item.num}}）</span>
</p>

</el-affix>
<div style="padding-top: 1px;display: flex;flex-wrap: wrap;gap: 8px;">
<template v-for="fitem in item.data">
<el-button 
:class="['tagcontent'+fitem.tid]"
@contextmenu.prevent="TagContentContextmenu(fitem)"
@dblclick="TagContentSearch(fitem.tid)"
style="margin: 0;"
:key="fitem.tid"
>
<span class="text">{{ fitem.tagname }}</span>
({{fitem.hots}})
</el-button>
</template>
</div>
</div>
</template>

<div id="WordList_box">
<ul class="WordList">
<li v-for="(item,key) in tagContextWordList" @click="tagWordListClick(key)">{{item}}</li>
</ul>
</div>
</template>
</el-skeleton>
</template>
<template v-else>
<el-skeleton :loading="tagCententLoading" animated>
<template #template>
<div class="tag-group" style="border: 0;padding-right: 0;">
<div class="title">
<el-skeleton-item variant="text" style="width: 80px;height: 29px;"></el-skeleton-item>
</div>
<div class="clearfix">
<el-skeleton-item v-for="key in 6" variant="text" style="width: 55px;height: 24px;border-radius: 9999px;margin-right: 8px;"></el-skeleton-item>
</div>
</div>
</template>
<template #default>
<div class="tag-group tag-group-single" style="border: 0;padding-right: 0;">
<template v-for="item in TagLeftData">
<el-affix target=".tag-group-single" :offset="60">
<p 
v-if="item.cid == TagLeftActive" 
class="title">{{ item.text }}
<span class="num">（{{item.num}}）</span>
<!-- <el-icon 
style="vertical-align: middle;margin-left: 8px;cursor: pointer;"><Upload /></el-icon>
<el-icon 
@click="TagContextDownload"
style="vertical-align: middle;margin-left: 8px;cursor: pointer;"><Download /></el-icon>
<el-icon 
@click="TagContextAddTag" 
style="vertical-align: middle;margin-left: 8px;cursor: pointer;"><Plus /></el-icon> -->
</p>
</el-affix>
</template>
<el-tag
v-for="item in tagCententData"
disable-transitions
:class="['tagcontent'+item.tid]"
@dblclick="TagContentSearch(fitem.tid)"
@contextmenu.prevent="TagContentContextmenu(item)"
style="margin-right: 8px;"
effect="plain"
round>
<span class="text">{{ item.tagname }}</span>
<span style="margin-left: 3px;">({{ item.hots }})</span>
</el-tag>
</div>
</template>
</el-skeleton>
</template>
<div v-if="DocumentOverlay.main" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>
</div>
<el-popover
popper-class="isdropdown header-dropdown-menu"
trigger="click"
ref="tagContextMenu"
:popper-style="{top: tagContextMenu.top, left: tagContextMenu.left}"
    v-model:visible="tagContextMenu.show"
width="auto"
@after-enter="handleDocumentOverlay(true)"
@before-leave="handleDocumentOverlay(false)"
:show-arrow="false">
    <ul class="el-dropdown-menu">
<li
class="el-dropdown-menu__item" 
@click="TagContentOperation('search')">
<el-icon><Search /></el-icon>
            搜索包含标签的项目
</li>
<el-divider style="margin: 4px 0;"></el-divider>
<el-popover v-if="TagLeftData.length>0"
popper-class="isdropdown header-dropdown-menu"
ref="TagContentMenuChildMove"
:offset="-5"
    placement="left-start"
    :width="auto">
<el-scrollbar max-height="260px">
    <ul class="el-dropdown-menu">
<li 
v-for="item in TagLeftData" 
:key="item.cid"
class="el-dropdown-menu__item"
@click="TagContentOperationMove(item.cid)">
{{item.text}}
</li>
    </ul>
</el-scrollbar>
    <template #reference>
<li
class="el-dropdown-menu__item" >
<el-icon><Rank /></el-icon>
                    移动至群组
<el-icon style="margin: 0;position: absolute;right: 3px;"><Caret-Right /></el-icon>
</li>
    </template>
</el-popover>
<el-popover v-if="TagLeftData.length>0"
popper-class="isdropdown header-dropdown-menu"
ref="TagContentMenuChildAdd"
:offset="-5"
    placement="left-start"
    :width="auto">
<el-scrollbar max-height="260px">
    <ul class="el-dropdown-menu">
<li 
v-for="item in TagLeftData" 
:key="item.cid"
class="el-dropdown-menu__item"
@click="TagContentOperationAdd(item.cid)">
{{item.text}}
</li>
    </ul>
</el-scrollbar>
    <template #reference>
<li
class="el-dropdown-menu__item">
<el-icon><Circle-Plus /></el-icon>
                    添加至群组
<el-icon style="margin: 0;position: absolute;right: 3px;"><Caret-Right /></el-icon>
</li>
    </template>
</el-popover>
<li
v-if="tagContextMenu.data&&tagContextMenu.data.langkey&&tagContextMenu.data.langkey.tagname"
class="el-dropdown-menu__item" 
@click="TagContentOperation('lang',tagContextMenu.data.langkey.tagname)">
<el-icon>
<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M28.2857 37H39.7143M42 42L39.7143 37L42 42ZM26 42L28.2857 37L26 42ZM28.2857 37L34 24L39.7143 37H28.2857Z" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 6L17 9" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 11H28" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 16C10 16 11.7895 22.2609 16.2632 25.7391C20.7368 29.2174 28 32 28 32" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M24 11C24 11 22.2105 19.2174 17.7368 23.7826C13.2632 28.3478 6 32 6 32" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
</el-icon>
            语言编辑
</li>
<li
v-show="tagContextMenu.remove"
class="el-dropdown-menu__item" 
@click="TagContentOperation('remove')">
<el-icon><Remove /></el-icon>
            从标签群组移除
</li>
<el-divider style="margin: 4px 0;" v-if="TagLeftData.length>0"></el-divider>
<li
class="el-dropdown-menu__item" 
@click="TagContentOperation('delete')">
<el-icon><Delete /></el-icon>
            删除标签
</li>
</ul>
</el-popover>
<language 
:isbtn="false"
:visible="languageVisible.show" 
:langkey="languageVisible.langkey"
@change="tagContentAddClassName"
@modelvalue="tagContentmodelvalue"></language>
<script>
var TagContentMixin = {
data(){
return {
languageVisible:{
show:false,
langkey:null
},
tagCententLoading:true,
tagCententData:[],
tagContextMenu:{
show:false,
data:null,
remove:true,
top:0,
left:0
},
tagContextWordList:[]
}
},
methods:{
TagContextAddTag(){
const self = this;
self.$messageBox.prompt('', '添加标签', {
confirmButtonText: '确定',
cancelButtonText: '取消',
inputPattern:/\S/,
inputErrorMessage: '内容不能为空',
validator: (value) => {
return !!value.trim();
} 
}).then(async ({ value }) => {
value = value.replace(/，/g, ',');
let {data: res} = await axios.post(MOD_URL+'&op=library&do=lable&operation=label_add',{
appid:self.DocumentAppid,
tags:value,
cid:self.TagLeftActive
});
if(res.success){

for (let index = 0; index < res.data.length; index++) {
const element = res.data[index];
let domtag = document.querySelector('.tagcontent'+element.tid);
if(domtag){
self.$message.error('标签已存在');
continue;
}
self.TagLeftTotal = parseInt(self.TagLeftTotal) + 1;
if(self.TagLeftActive){
self.tagCententData.push(element);
}else{
let curr = self.tagCententData.find(function(current){
return current.text == element.initial;
});
if(curr){
curr.data.push(element)
}else{
var str = {
text:element.initial,
num:1,
data:[element]
}
if(str.data.length){
self.tagCententData.push(str);
this.tagContextWordList.push(element.initial);
}
}
}
}
let curr = self.TagLeftData.find(function(current){
return current.cid == self.TagLeftActive;
});
if(curr){
curr.num = parseInt(curr.num) + 1;
}
}else{
self.$message.error(res.data.msg || '标签添加失败');
}
}).catch(() => {

})
},
async TagContentOperationMove(cid){//移动标签到群组
var self = this;
this.tagContextMenu.show = false;
self.$refs.TagContentMenuChildMove.hide();
if(cid == this.TagLeftActive){
return false;
}
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=movetagtogroup',{
appid:this.DocumentAppid,
cid:cid,
tid:this.tagContextMenu.data.tid,
});
if(res.data.success){
if(this.TagLeftActive){
var tag = document.querySelector('.tagcontent'+this.tagContextMenu.data.tid);
if(tag){
tag.remove();
}
}
this.TagLeftHandleNum(res.data.arr);
}else{
self.$message.error(res.data.msg || '移动群组失败')
}
},
async TagContentOperationAdd(cid){//添加标签到群组
var self = this;
this.tagContextMenu.show = false;
self.$refs.TagContentMenuChildAdd.hide();
if(cid == this.TagLeftActive){
return false;
}
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=addtagtogroup',{
appid:this.DocumentAppid,
cid:cid,
tid:this.tagContextMenu.data.tid,
});
if(res.data.success){
if(this.TagLeftActive == 'nocat'){
var tag = document.querySelector('.tagcontent'+this.tagContextMenu.data.tid);
if(tag){
tag.remove();
}
}
this.TagLeftHandleNum(res.data.arr);
}else{
self.$message.error(res.data.msg || '添加群组失败')
}
},
async TagContentOperation(type,val){
var self = this;
this.tagContextMenu.show = false;
switch(type){
case 'search':
self.TagContentSearch(this.tagContextMenu.data.tid)
break;
case 'lang':
this.languageVisible.langkey = val;
this.languageVisible.show = true;

break;
case 'remove':
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=removetagfromgroup',{
appid:this.DocumentAppid,
cid:this.TagLeftActive,
tid:this.tagContextMenu.data.tid,
});
if(res.data.success){
var index = this.tagCententData.findIndex(function(current){
return current.tid == self.tagContextMenu.data.tid;
});
this.tagCententData.splice(index,1);
this.TagLeftHandleNum(res.data.arr);
}else{
self.$message.error(res.data.msg || '删除群组失败')
}
break;
case 'delete':
self.$messageBox.confirm(
    '确定要删除标签?',
    'delete_tag',
    {
confirmButtonText: 'delete_tag',
cancelButtonText: '取消',
type: 'warning',
icon:'QuestionFilled'
    }).then(async () => {
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=deltag',{
appid:this.DocumentAppid,
tid:this.tagContextMenu.data.tid,
});
if(res.data.success){
var tag = document.querySelector('.tagcontent'+this.tagContextMenu.data.tid);
if(tag){
tag.remove();
}
this.TagLeftHandleNum(res.data.arr)
}else{
self.$message.error(res.data.msg || '删除失败')
}
    });
break;
}
},
tagContentmodelvalue(val){
this.languageVisible.show = val;
},
tagContentAddClassName(val){
this.tagContextMenu.data.tagname = val
},
TagContentSearch(tid){
window.location.href = MOD_URL+'&op=library&do=filelist#appid='+this.DocumentAppid+'&tag='+tid;
},
async TagCententGetData(){
this.tagCententLoading = true;
var param = {
appid:this.DocumentAppid
}
if(this.TagLeftActive && this.TagLeftActive!='nocat'){
param['cid'] = this.TagLeftActive;
}
if(this.TagLeftActive && this.TagLeftActive=='nocat'){
param['nocat'] = 1;
}
this.tagContextWordList = [];
var res = await axios.post(MOD_URL+'&op=library&do=tags&operation=gettaggroup',param);
var data = res.data.data;
var arr = [];
if(!this.TagLeftActive || this.TagLeftActive=='nocat'){
for(var i in data){
if(!i)continue;
var str = {
text:i,
num:0,
data:[]
}
var item = data[i];
for(var x in item){
str.data.push(item[x])
}

if(str.data.length){
str.num = str.data.length;
arr.push(str);
this.tagContextWordList.push(i);
}
}
}else{
for(var i in data){
arr.push(data[i]);
}
}
this.tagCententData = arr;
this.tagCententLoading = false;
},
TagContentContextmenu(item){
var self = this;
this.DocumentHideAllPop();
if(this.LeftTreePopover && this.LeftTreePopover.show){
this.LeftTreePopover.show = false;
}
if(this.tagLeftMenu && this.tagLeftMenu.show){
this.tagLeftMenu.show = false;
}
let menu = self.$refs.tagContextMenu.popperRef.contentRef;
var evt = event || window.event;
var clientWidth = document.documentElement.clientWidth || document.body.clientWidth ;
var scrollLeft = document.documentElement.scrollLeft || document.body.scrollLeft;
 
var clientHeight = document.documentElement.clientHeight || document.body.clientHeight ;
var scrollTop = document.documentElement.scrollTop || document.body.scrollTop ;
//给left和top分别赋值为鼠标的位置；
self.tagContextMenu.left = evt.pageX+"px";
self.tagContextMenu.top = evt.pageY+"px";
//如果鼠标右边放不下菜单，就把left的值的改了
if(evt.pageX+100>clientWidth+scrollLeft){//菜单应该在鼠标左边；
var left1 = evt.pageX-100;
self.tagContextMenu.left = left1+"px";
}
//如果鼠标下边放不下菜单，就把top的值的改了
if(evt.pageY+100>clientHeight+scrollTop){
var top1 = (evt.pageY-100);
self.tagContextMenu.top = top1+"px";
}
this.tagContextMenu.data = item;
this.tagContextMenu.remove = true;
if(!this.TagLeftActive || this.TagLeftActive =='nocat'){
this.tagContextMenu.remove = false;
}
self.$nextTick(function(){
self.tagContextMenu.show = true;
});

},
tagWordListClick(val){
const self = this;
let offsetTop = self.$refs['taggroup_'+val][0].offsetTop;
self.$refs.scrollbar.setScrollTop(offsetTop+1);
},
}
}
</script></div>
</el-scrollbar>
<div class="right-toolbar" style="width: 45px;">

<el-tooltip
content="添加标签"
placement="left">
<el-button type="primary" 
style="box-shadow: var(--el-box-shadow-lighter);--el-button-size: 45px;font-size: 22px;margin: 0;" 
circle 
icon="Plus" 
size="large" 
@click="TagContextAddTag"></el-button>
</el-tooltip>

  
<el-tooltip
content="导入标签"
placement="left">
<el-button type="primary" 
style="position:relative;box-shadow: var(--el-box-shadow-lighter);--el-button-size: 45px;font-size: 22px;margin: 0;margin-top: 6px;"
circle 
icon="Upload"
class="taguploader"
size="large">
<input type="file" @change="TagImport" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel " style="position: absolute;width: 100%;height: 100%;opacity: 0;left: 0;top: 0;" />
</el-button>
</el-tooltip>

<el-tooltip
content="下载标签"
placement="left">
<el-button type="primary" 
style="box-shadow: var(--el-box-shadow-lighter);--el-button-size: 45px;font-size: 22px;margin: 0;margin-top: 6px;" 
circle 
icon="Download" 
size="large" 
@click="TagExport"></el-button>
</el-tooltip>
<template v-if="tagCententData && tagCententData.length">
<el-tooltip
content="删除当前所有标签"
placement="left">
<el-popconfirm title="确定删除当前所有标签？此操作无法恢复！" width="200" @confirm="TagDelAll">
<template #reference>
<el-button type="primary" 
:loading="deleteallload"
style="box-shadow: var(--el-box-shadow-lighter);--el-button-size: 45px;font-size: 22px;margin: 0;margin-top: 6px;" 
circle 
icon="Delete" 
size="large" ></el-button>
</template>
</el-popconfirm>
</el-tooltip>
</template>



</div>
<div v-if="DocumentOverlay.main" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>
</el-main>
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
</script></div>
<script>
const { createApp, reactive, toRefs, toRef, ref, onMounted, watch } = Vue;
const dzzoffice = createApp({
data(){
return {
DocumentResize:0,
DocumentAppid:'<?php echo $_GET['appid'];?>',
DocumentThemeColor:'',//dark
DocumentVapp:{appname:'',type:0},
deleteallload:false,
DocumentOverlay:{
left:false,
group:false,
main:false,
},
}
},
mixins:[leftMixins,HeaderMixins,TagLeftMixin,TagContentMixin],
created(){
var self = this;
//主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
this.LeftTree.show = true;
this.CommonInit()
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
methods:{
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
//标签隐藏
this.tagContextMenu.show = false;
//标签群组隐藏
this.tagLeftMenu.show = false;
},
handleDocumentOverlay(status,type){
for (const key in this.DocumentOverlay) {
this.DocumentOverlay[key] = status;
}
if(this.DocumentOverlay[type]){
this.DocumentOverlay[type] = false;
}
},
async CommonInit(){
const {data: res} = await axios.post(MOD_URL+'&op=library&do=ajax&operation=getpagesetting',{
appid:this.DocumentAppid,
fids:this.LeftTree.Currentkey || ''
});
this.DocumentVapp = res.vappdata?res.vappdata:{appname:0,type:0};

},
async TagDelAll(){
const self = this;
this.deleteallload = true;
const {data: res} = await axios.post(MOD_URL+'&op=library&do=tags&operation=delalltag',{
appid:this.DocumentAppid,
cid:this.TagLeftActive
});
this.deleteallload = false;
if(res.success){
this.tagCententData = [];
if(!this.TagLeftActive){
this.TagLeftTotal = 0;
this.TagLeftNocatTotal = 0;
for (let index = 0; index < this.TagLeftData.length; index++) {
const element = this.TagLeftData[index];
element.num = 0;
}
}else if(this.TagLeftActive == 'nocat'){
this.TagLeftTotal = this.TagLeftTotal - this.TagLeftNocatTotal;
this.TagLeftNocatTotal = 0;
}else{
let curr = this.TagLeftData.find(v=>v.cid == this.TagLeftActive);
if(!curr)return false;
this.TagLeftTotal = this.TagLeftTotal - parseInt(curr.num);
curr.num = 0;
}
}else{
self.$message.error(res.msg || '删除失败');
}

},
async TagImport(event){
const self = this;
var formData = new FormData();
formData.append('appid',this.DocumentAppid);
formData.append('formhash','<?php echo FORMHASH;?>');
if(!this.TagLeftActive){
// window.open(MOD_URL+'&op=library&do=exporttag&appid='+this.DocumentAppid);

}else if(this.TagLeftActive == 'nocat'){
// window.open(MOD_URL+'&op=library&do=exporttag&appid='+this.DocumentAppid+'&nocat=1');
formData.append('nocat',1);
}else{
// window.open(MOD_URL+'&op=library&do=exporttag&appid='+this.DocumentAppid+'&cid='+this.TagLeftActive);
formData.append('cid',this.TagLeftActive);
}



formData.append('importfilesubmit',true);
formData.append('file',event.target.files[0]);
const { data: res } = await axios.post(MOD_URL+'&op=library&do=importtag&notqs=1',formData);
if(res.success){
window.open(res.url)
}else{
self.$message.error(res.msg || '上传失败');
}


},
TagExport(){
if(!this.TagLeftActive){
window.open(MOD_URL+'&op=library&do=exporttag&appid='+this.DocumentAppid);
}else if(this.TagLeftActive == 'nocat'){
window.open(MOD_URL+'&op=library&do=exporttag&appid='+this.DocumentAppid+'&nocat=1');
}else{
window.open(MOD_URL+'&op=library&do=exporttag&appid='+this.DocumentAppid+'&cid='+this.TagLeftActive);
}

},
},

components: {
language
},

mounted(){
var self = this;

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
dzzoffice.component('language',language);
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