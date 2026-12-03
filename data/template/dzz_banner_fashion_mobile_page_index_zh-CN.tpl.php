<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:70:"D:\code\FilePress\/./dzz/banner/template/fashion/mobile/page/index.htm";i:1795828096;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:77:"D:\code\FilePress\/./dzz/banner/template/fashion/mobile/components/header.htm";i:1795747101;s:77:"D:\code\FilePress\/./dzz/banner/template/fashion/mobile/components/footer.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_84f1eebab4620e35dc436ec71cd34c38_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/theme/default/index.js?<?php echo VERHASH;?>" ></script> 

<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_a614d2ba5901e12c5f50071a31b50696_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/screen/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="<?php echo MOD_PATH;?>/template/fashion/pc/assets/js/menu.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_ecc5bd7612dd874e448a21e2b52271ac_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/ImageLayout/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_2f50f7c19040b971bd8c34d05bee19bc_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/ImageLayoutlimit/index.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" type="text/css" href="static/scss/layout.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_ab782fed8523cfe4f0caa49d3bc90d41_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/HeaderSort/index.js?<?php echo VERHASH;?>" ></script>

<?php if(defined('LICENSE_VERSION') && LICENSE_VERSION == 'Enterprise') { ?>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_b40c608ba873d07dc0abc79615a760a7_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/TabMessage/index.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" media="noexist" onload="this.media='all'" href="static/vue_components/TabMessage/index.css?<?php echo VERHASH;?>">
<link rel="stylesheet" media="noexist" onload="this.media='all'" href="static/vue_components/TabExport/index.css?<?php echo VERHASH;?>">
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_cd969867670291e1ee13bf85905bdb84_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/TabExport/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="dzz/tab/template/assets/js/fulltext.js?<?php echo VERHASH;?>" ></script>
<?php } ?>


<link href="static/prismjs/index.css?<?php echo VERHASH;?>" rel="stylesheet">
<script src="static/prismjs/index.js?<?php echo VERHASH;?>" ></script>
<script src="static/prismjs/prism-autoloader.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/fashion/mobile/assets/css/index.css?<?php echo VERHASH;?>">
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_d02c602beea64cf24dea90ce3b1ea472_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/collectdialog/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_92270ffb2b6c145bcb4bfab6f836439d_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/sharedialog/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_fashion_mobile_page_index_459cfd8d48d7eedd5b29629abfa8fe3d_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/screendir/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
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
if(arr[0].realurl == realurl) return arr[0];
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
</script></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container>
<el-header class="page-header"  height="50px" style="border:0;"><a href="<?php echo $_G['siteurl'];?>" class="h-left" style="justify-content: start;padding-right: 20px;overflow: hidden;">
<el-text tag="b" size="large" truncated style="color:var(--el-text-color-primary);">{{bannerData.item.bannername}}</el-text>
</a>
<div class="h-right" style="min-width: 52px;"> 
    <comavatar
        :level="parseInt(<?php echo $_G['pichomelevel'];?>)"
        iscollect="<?php if(defined('PICHOME_LIENCE') && (!$_G['config']['pichomeclosecollect'] || $_G['adminid'])) { } ?>"
        :adminid="parseInt(<?php echo $_G['adminid'];?>)"
        PICHOME_LIENCE="<?php if(defined('PICHOME_LIENCE')) { } ?>"
        :uid="parseInt(<?php echo $_G['uid'];?>)"
        upgrade="<?php if($_G['setting']['upgrade']) { } ?>"
        version="<?php echo $_G['setting']['version'];?>"
        formhash="<?php echo FORMHASH;?>">
        <el-avatar size="40">
            <?php echo avatar_block($_G['uid']);?>        </el-avatar>
    </comavatar>
    
</div>        </el-header>
<el-container class="page-main is-vertical">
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
:issearchimage="<?php echo $_G['setting']['imageSearchFlag'];?>"
:keyword="headerkeyword"
:headeralldata="headeralldata"></theme-default>
</el-container>
<el-header class="page-header page-footer_m"  height="60px" style="border:0;border-top: var(--el-border);padding: 0px 10px;"><div ref="headerscrollbar" class="filters-row hidden-scrollbar" style="display: flex;gap: 8px;">
<template  v-for="item in bannerData.data.top">
<div class="dropdown-filter" :class="{'is-active':bannerActive==item.id}">
<el-button size="large"  text style="flex: 1;" @click.stop="handleParentSelect(item)" :type="bannerActive==item.id?'primary':''" :bg="bannerActive==item.id">
<el-text 
size="large" 
tag="b" 
style="color: var(--el-button-text-color);">{{item.bannername}}</el-text>
<template v-if="item.children && item.children.length">
<el-icon style="margin-left: 5px;"><Arrow-Down /></el-icon>
</template>
</el-button>
</div>
</template>
    
</div>

<el-drawer
    v-model="headerDrawer.visble"
    direction="btt"
size="85%"
title="导航"
custom-class="m-header-munu">
<el-menu
        v-if="headerDrawer.visble"
class="dzz-menu-m"
:default-openeds="headerDrawer.defaultopeneds"
:default-active="bannerActive">
            <el-sub-menu 
            :index="headerDrawer.data.id" 
            :class="{'is-active':bannerActive==headerDrawer.data.id}"
            popper-class="dzz-sub-menu">
                <template #title>
                    <el-image  v-if="headerDrawer.data.icon" class="icon" :src="headerDrawer.data.icon" fit="cover">
                        <template #error><div class="el-image__placeholder"></div></template>
                    </el-image>
                    {{headerDrawer.data.bannername}}
                    <div class="title-text" @click.stop="parseInt(headerDrawer.data.btype) != 5 && handleSelect(headerDrawer.data)"></div>
                </template>
                <menuitem 
                    :datalist="headerDrawer.data.children" 
                    @handleselect="handleSelect"
                    :active="bannerActive"></menuitem>
            </el-sub-menu>
</el-menu>
  </el-drawer>

  <script>
const HeaderMixins = {
data(){
return {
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
                headerDrawer:{
                    visble:false,
                    data:[],
defaultopeneds:[]
                },
headerCollect:{
                    visble:false,
                },
headerTabmessage:{
gid:0,
visible:false
}
}
},
methods:{
querySearch(queryString, cb) {
// const results = queryString
// 	? restaurants.value.filter(createFilter(queryString))
// 	: restaurants.value
// call callback function to return suggestions
cb([])
},
            handleParentSelect(data){
let self = this;

this.headerDrawer.defaultopeneds = [data.id];
                if(data.children && data.children.length){
this.getAllIds(data.children);
self.$nextTick(function(){
self.headerDrawer.data = data;
                    	self.headerDrawer.visble = true;
});
                }else{
                    this.handleSelect(data);
                }

},
getAllIds(tree) {
//遍历树  获取id数组
for (const i in tree) {
this.headerDrawer.defaultopeneds.push(tree[i].id); // 遍历项目满足条件后的操作
if (tree[i].children) {
//存在子节点就递归
this.getAllIds(tree[i].children);
}
}
},
handleSelect(data){
let self = this;
self.headerDrawer.visble = false;
self.$nextTick(function(){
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
});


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
if(data.type == 'tab'){
this.headerTabmessage.gid = data.value;
this.headerTabmessage.visible = true;
}else{
window.open(data.value);
}
},
headerkeywordInput(){
let self = this;
this.headerkeyword = JSON.parse(JSON.stringify(this.fheaderkeyword));
if(this.PageType != 'ku' && this.PageType != 'tab'){
this.bannerData.active = 0;
                    this.bannerActive = 0;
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
},
}
</script>        </el-header>
</el-container>

</div>
<script>
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch,defineAsyncComponent, onBeforeUpdate, defineProps  } = Vue;
var dzzoffice = createApp({
data(){
return {
bannerData:{
data:{},
active:null,
item:'',
show:false
}, 
bannerActive:0,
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
topLevelId:0,
// scrollref:'',
// rollingdire:'up',
// beforeScrollTop:0
}
},
created(){
const self = this;
let data = '<?php echo $bannerdata;?>';

let childdata = <?php echo $tilebanner;?>;
for (const key in childdata) {
const element = childdata[key];
this.tilebanner.push(element);
}
if(!data){
return false;
}
this.bannerData.data = JSON.parse(data);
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
},
bannerActive:{
handler(newval){
this.HeaderActiveScroll();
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
this.bannerActive = data.pathkey ? data.pathkey.replace(/_/g, "").split("-")[0] : data.id;
let keyword = this.GetUrlParam('keyword');
if(keyword){
this.headerkeyword = keyword;
this.fheaderkeyword = keyword;
}
let btype = parseInt(this.bannerData.item.btype);
if(this.headerkeyword && btype != 0 && btype != 4){
this.bannerData.active = 0;
this.bannerActive = 0;
this.ContentData = [];
this.PageType = 'search';
return false;
}
if(btype == 0){//库
this.ContentData = [];
this.PageType = 'ku';
}else if(btype == 1){//智能数据
this.ContentData = [];
this.PageType = 'sources';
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
//ipv6中含有 []的处理
let reg1 = new RegExp(SITEURL.replace('[','\\[').replace(']','\\]'),"g");
let active = href.replace(reg1,"");
let curr;
if(active){
<?php if(intval($_G['setting']['pathinfo'])) { ?>
let param = '<?php echo $_GET['hashparams'];?>';
if(param){
param = JSON.parse(param);
let url = 'index.php?mod=banner&op=index&id='+param.id+'#id='+param.id;
curr = obtainData(this.bannerData.data.top,url);
if(curr){

this.banncomplete(curr);
}
}else{
curr = obtainData(this.bannerData.data.top,active);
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

curr = obtainData(this.bannerData.data.top,active);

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

if(curr){

let newStr = curr.pathkey.replace(/_/g, "");
let arrActive = newStr.split("-");
if(arrActive.length > 1){
this.bannerActive = arrActive[0];
}
}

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
HeaderActiveScroll(){
const self = this;
nextTick(function(){
let child = self.$refs.headerscrollbar.querySelector('.is-active');
if(self.$refs.headerscrollbar && child){
let Boxw = self.$refs.headerscrollbar.offsetWidth / 2;
let childW = child.offsetWidth / 2;
self.$refs.headerscrollbar.scrollLeft = child.offsetLeft - Boxw + childW;
}

});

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


<?php if(defined('LICENSE_VERSION') && LICENSE_VERSION == 'Enterprise') { ?>
dzzoffice.component('fulltext', fulltext);
dzzoffice.component('tab_message', tab_message);
dzzoffice.component('tabExport', tabExport);
<?php } ?>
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