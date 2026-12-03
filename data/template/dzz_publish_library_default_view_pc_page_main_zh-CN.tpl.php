<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:12:{s:79:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/page/main.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:93:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/components/index/header.htm";i:1795747102;s:95:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/components/index/rightBtn.htm";i:1795747102;s:91:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/components/left/index.htm";i:1795747102;s:92:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/components/index/image.htm";i:1795747102;s:93:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/components/index/footer.htm";i:1795747102;s:93:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/components/left/Jsindex.htm";i:1795747102;s:101:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/components/index/screen/Jsindex.htm";i:1795747102;s:93:"D:\code\FilePress\/./dzz/publish/template/library/default/view/pc/components/index/common.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_publish_library_default_view_pc_page_main_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<script type="text/javascript" src="./data/template/dzz_publish_library_default_view_pc_page_main_b3c9e3c6a2131e6c3c9231abc22bfab1_zh-CN.js" ></script><script type="text/javascript" src="dzz/pichome/template/librarylist/assets/js/common.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" href="static/scss/default/index.css?<?php echo VERHASH;?>">
<script type="text/javascript" src="./data/template/dzz_publish_library_default_view_pc_page_main_a614d2ba5901e12c5f50071a31b50696_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/screen/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_publish_library_default_view_pc_page_main_459cfd8d48d7eedd5b29629abfa8fe3d_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/screendir/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_publish_library_default_view_pc_page_main_ecc5bd7612dd874e448a21e2b52271ac_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/ImageLayout/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_publish_library_default_view_pc_page_main_d02c602beea64cf24dea90ce3b1ea472_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/collectdialog/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_publish_library_default_view_pc_page_main_ab782fed8523cfe4f0caa49d3bc90d41_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/HeaderSort/index.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" type="text/css" href="static/scss/layout.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/library/default/view/pc/assets/css/index.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="static/jszip/jszip.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/jszip/FileSaver.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="<?php echo MOD_PATH;?>/template/library/default/view/pc/assets/js/navigationmenu.js?<?php echo VERHASH;?>" ></script></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container>
        <el-header class="page-header"  height="60px" style="--el-header-padding: 0 8px;">
            <template v-if="DataPageset.topNavigation">
<a  href="<?php echo $_G['siteurl'];?>" class="h-left" style="text-decoration: none;margin-right: 20px;">
<el-image class="logo" src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" title="<?php echo $_G['setting']['sitename'];?>" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<el-text class="sitename" tag="b" size="large" style="color:var(--el-text-color-primary);white-space: nowrap;"><?php echo $_G['setting']['sitename'];?></el-text>
</a>
</template>
<template v-else>
<a  href="<?php echo $data['url'];?>" class="h-left" style="text-decoration: none;margin-right: 20px;">
<template v-if="DataPageset._file_logo && DataPageset._file_logo[0] && DataPageset._file_logo[0]['src']">
<el-image  class="logo" :src="DataPageset._file_logo[0]['src']" title="<?php echo $_G['setting']['sitename'];?>" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else>
<el-image class="logo" src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" title="<?php echo $_G['setting']['sitename'];?>" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>

<el-text class="sitename" tag="b" size="large" style="color:var(--el-text-color-primary);white-space: nowrap;"><?php echo $data['pname'];?></el-text>
</a>
</template>
<div class="h-center" style="display: flex;align-items: center;justify-content: flex-end;">
<template v-if="DataPageset.topNavigation">
<navigationmenu
position="top"
@handleselect="handleNavgationSelect"
dataurl="<?php echo MOD_URL;?>&op=ajax&do=bannerlist&pid=<?php echo $id;?>"
></navigationmenu>
</template>
        <el-input
v-if="parseInt(DataPageset.search)"
            ref="headerkeyword"
class="headerkeyword"
v-model="HeaderKeyword"
@keydown.enter="HeaderKeywordInput"
            style="z-index: 100;position: relative;width: 250px;"
            placeholder="搜索"
size="large">
            <template #prefix>
                <el-image v-if="searchdata.img" style="width: 26px; height: 26px;border-radius: var(--el-border-radius-base);" :src="searchdata.img" fit="cover" ></el-image>
            </template>
            <template #suffix>
<el-button v-if="HeaderKeyword || searchdata.img" link icon="Close" style="font-size: 20px;" @click.stop="clearkeyword"></el-button>

<el-popover v-if="parseInt(DataPageset.picture)"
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

</template>
<template #append>
<el-button 
@click="HeaderKeywordInput" 
type="primary" 
icon="Search" 
style="font-size: 20px;padding-top: 0;padding-bottom: 0;display: flex;align-items: center;justify-content: center;"></el-button>
</template>
        </el-input>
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

<el-popover
placement="bottom"
trigger="click"
popper-class="isdropdown header-dropdown-menu"
@show="handleDocumentOverlay(true)"
@hide="handleDocumentOverlay(false)">
<comsort
:issort="true"
:isleftcolumn="classifyType"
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


<script type="text/javascript">
var HeaderRightBtnMixin = {
data(){
return {
HeaderRightBtnScreen:{
active:1,
show:true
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
</script>    <international current="<?php echo $_G['language'];?>"></international>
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
    
</div>

<script>
    const HeaderMixin = {
        data(){
            return {
                HeaderKeyword:'',
                keywordpopper:false,
                searchdata:{
aid:0,
loading:false,
img:'',
},
searchImagePropover:false
            }
        },
        watch:{

        },
        mixins:[HeaderRightBtnMixin],
        methods:{
handleNavgationSelect(data){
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
}else if(parseInt(data.btype) == 5){
return;
}

if(data.url){
window.location.href = data.url;
}else{
window.location.href = data.realurl;

}

},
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
            keywordsuggestions(value,cb){
                var host = window.sessionStorage.getItem('HostKeyword');
                var HeaderSearchList = [];
if(value){
if(host){
host = host.split(',');
var index = host.indexOf(value);

if(index>-1){
host.splice(index,1);
}else{
if(host.length>9){
host.pop();
}
}

for(var i in host){
if(host[i].indexOf(value)>-1){
HeaderSearchList.push({
value:host[i]
});
}
}

host.unshift(value);
var newhost = host.join(',');

if(host){
window.sessionStorage.setItem("HostKeyword",newhost);
}else{
window.sessionStorage.removeItem("HostKeyword");
}
}else{
window.sessionStorage.setItem("HostKeyword",value);
}

}else{
if(host){
var HeaderSearchList = [];
var newhost = host.split(',');
for(var i in newhost){
HeaderSearchList.push({
value:newhost[i]
});
}
}
}
                if(HeaderSearchList.length){
                    this.keywordpopper = true;
                }else{
                    this.keywordpopper = false;
                }
                // console.log(HeaderSearchList);
                cb(HeaderSearchList);
            },

            handleHighlight(item){
            },
            clearkeyword(){
                let self = this;
                this.HeaderKeyword = '';
this.searchdata.aid = 0;
this.searchdata.loading = false;
this.searchdata.img = '';
self.$nextTick(() => {
self.CommonGetImageData();
})
            },
            SearchUploadChange(response,uploadFile){

let self = this;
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
sessionStorage.setItem('cropimg'+self.DocumentAppid,res.data.img);
self.$nextTick(() => {
self.CommonGetImageData();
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
        mounted(){
            const self = this;
        }
    }
</script>        </el-header>
        <el-container>
            <template v-if="classifyType">
<el-aside class="page-left" :width="LeftWidth+'px'" v-show="HeaderRightBtnShow.column.indexOf('left')>-1"><div class="left-main" style="height: calc(100% - 40px);">
<el-scrollbar>
<el-menu style="border:0;" :default-active="LeftCurrenType">
<el-menu-item index="" @click="LeftClick('')">
<el-text>全部</el-text>
<span class="num">{{ letnumber.all }}</span>
</el-menu-item>
<el-menu-item index="notclassify" @click="LeftClick('notclassify')">
<el-text>未分类</el-text>
<span class="num">{{ letnumber.nocat }}</span>
</el-menu-item>
<!-- <el-menu-item index="nottag" @click="LeftClick('nottag')">
<el-text>未标签</el-text>
</el-menu-item> -->
</el-menu>

<!-- <div class="tree-tip">
<el-button text  @click="LeftTree.Visible=!LeftTree.Visible">
分类
<el-icon class="el-icon--right">
<template v-if="LeftTree.Visible">
<Caret-Bottom></Caret-Bottom>
</template>
<template v-else>
<Caret-Right></Caret-Right>
</template>
</el-icon>
</el-button>
</div> -->
<div v-show="LeftTree.Visible" v-loading="LeftTree.loading" style="padding-right: 10px;">
<el-tree
v-if="LeftTree.show"
ref="LeftTreeRef"
lazy
node-key="fid"
@node-click="LeftTreeClick"
:load="LeftTreeGetFolder"
:current-node-key="LeftTree.Currentkey"
:expand-on-click-node="false"
:default-expanded-keys="LeftTree.defaultOpenkeys"
highlight-current
icon="ArrowRight"
:props="{label:'fname',children: 'children',isLeaf:'leaf'}">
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
    	<div class="name" :ref="'treename'+data.fid" v-cloak v-html="node.label"></div>
<div class="num" v-if="node.expanded && parseInt(data.nosubfilenum)>0">{{data.nosubfilenum}}</div>
<div class="num" v-if="!node.expanded && parseInt(data.filenum)>0">{{data.filenum}}</div>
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
<div 
@mousedown.prevent="LeftdragControllerDiv"
:style="{position: 'fixed',height: '100%',width: '4px',top: '0',left: LeftWidth-2+'px',cursor: 'col-resize','z-index': 100}" 
ref="leftResize" 
id="leftResize"></div>
<div v-if="DocumentOverlay.left" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div></el-aside>
</template>

<el-container>
<el-header v-if="(screenType.show && !screenType.type) || !ispc" v-show="Screenshow" height="auto" style="padding: 0px 8px;padding-bottom: 4px;position: relative;">
<div :class="{container:DataPageset.full}" style="height: 100%;">
<dzz-screen
ref="ScreenBoxRef"
:resize="DocumentResize"
:props="ScreenProps"
:headerkeyword="HeaderKeyword"
:defaultparam="ScreenParam"
@submit="CommonGetImageData"
@visible="handleDocumentOverlay"
:hassub="hassub"
:defauldata="ScreenData"
@handlehassub="handlehassub">
</dzz-screen>
</div>
</el-header>
<el-main class="dzz-container" style="padding: 0px;overflow: hidden;position: relative;">
<el-scrollbar 
id="main_scrollbar" 
class="main_scrollbar" 
ref="MainscrollbarRef" 
@scroll="HandleElScrollbar">
<div  :class="{container:DataPageset.full}">
<div v-if="screenType.show && screenType.type && ispc" v-show="Screenshow" style="padding: 10px 0;">
<div style="border-radius: 8px;background: var(--el-bg-color);border: var(--el-border);">
<dzz-screendir
ref="ScreenBoxRef"
:resize="DocumentResize"
:props="ScreenProps"
:headerkeyword="HeaderKeyword"
:defaultparam="ScreenParam"
:appid="DocumentAppid"
:defauldata="ScreenData"
@submit="CommonGetImageData"
:hassub="hassub">
</dzz-screendir>
</div>

</div><div style="padding: 0 8px;" v-if="classifyType && LeftCurrenType =='filelist'">
    <div class="file-headers">
<div></div>
        <div @click.stop class="cannot-select">
            <el-checkbox 
                v-model="hassub" 
                :true-label="1" 
                :false-label="0" 
                label="显示子文件夹内容"></el-checkbox>
        </div>
    </div>
</div>
<div :class="{'table-block':ImageProps.layout=='tabeven' || ImageProps.layout=='details' || ImageProps.layout=='details'}">
<Image-Layout 
ref="RefImageLayout"
:layout="ImageProps.layout"
:props="ImageProps.operation"
:showmessage="ImageProps.ShowMessage"
url="index.php?mod=publish&amp;op=ajax&amp;do=getappdatalist"
:urlparam="ImageProps.urlparam"
@click="ImageDetails"
@returnparam="Imagereturnparam"
:scrollref="scrollref"
:isborder="false"
:screenshow="Screenshow"
:islikeness="true"
:hassub="hassub">
<template v-slot:operation="{ data }">
<template v-if="data.share || data.down">
<template v-if="ImageProps.layout=='rowGrid' || ImageProps.layout=='imageList' || ImageProps.layout=='waterFall'">
<div class="operation-box" @click.stop :style="{opacity:data.isdropdown?1:''}">
<el-dropdown @command="ImageOperation" @visible-change="data.isdropdown = !data.isdropdown">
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
<el-dropdown-item v-if="data.download" 
:command="ImageOperationVal('down',data)"
@click.stop>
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
</el-dropdown-menu>
</template>
</el-dropdown>
</div>
</template>
<template v-else>
<el-dropdown @command="ImageOperation">
<el-button style="margin-left: 12px;" icon="MoreFilled"></el-button>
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
</el-dropdown-menu>
</template>
</el-dropdown>
</template>
</template>


</template>
</Image-Layout>
</div>

<script type="text/javascript">
var MixinImage = {
data(){
return {
hassub:1,
ImageProps:{
layout:'rowGrid',//rowGrid,imageList,waterFall
ShowMessage:{
display:[],
                    	other:null
},
urlparam:{},
operation:{
click:true,//节点是否可被选择
                    dblclick:false,//节点是否可被双击选择
                    ctrl:false,//是否开启ctrl选中
                    shift:false,//是否开启shift选中
                    contextmenu:false,//是否开启右键
                    drap:false,//是否开启拖动选中
checked:false,
allowImageSearch:false
}
},
ImageParam:{
checkedKdys:[]
},
ImageDataParam:{},
ImageDataIframe:null,
}
},

methods:{
ImageOperationVal(type,val){
return {
type:type,
val:val
};
},
async ImageOperation(data){
let self = this;
if(data.type == 'down'){
window.open('<?php echo MOD_URL;?>&op=download&dpath='+data.val.dpath);
}else if(data.type == 'collect'){
                    self.$refs.RefImageLayout.ImageQuickChangeCollect(data.val.rid)
}else if(data.type == 'share'){
self.shareDialog.visible=true;
self.shareDialog.filepaths=[data.val.rid];
self.shareDialog.stype=0;
self.shareDialog.sperm=data.val.perm;
self.shareDialog.title=data.val.name;

}else if(data.type == 'search'){


self.$nextTick(() => {
self.CommonGetImageData();
})
let img = new Image();
// 设置图片的源（URL）

img.src = data.val.icondata;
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
sessionStorage.setItem('cropimg'+self.DocumentAppid,res.data.img);
self.$nextTick(() => {
self.CommonGetImageData();
})
}else{
self.$message.error(res.data.msg || '上传失败');
}
}).catch(function (error) {
// console.log(error);
});
};
}
},
Imagereturnparam(data){//列表加载完成返回得参数
this.ImageDataParam = data;
var arr = [];
for(var i in this.ImageDataParam.data){
arr.push(this.ImageDataParam.data[i].dpath)
}
if(this.ImageDataIframe){
var params = this.CommonSetParam();
params['ispage'] = this.ImageDataParam.ismore;
params['page'] = this.ImageDataParam.page;
params['total'] = this.ImageDataParam.total;
params['totalpage'] = this.ImageDataParam.totalpage;
params['perpage'] = this.ImageDataParam.perpage;
params['pagetab'] = 'pichome';
params['moreurl'] = '<?php echo MOD_URL;?>&op=ajax&do=getappdatalist';
this.ImageDataIframe.sessionStorage.setItem('imgparam',JSON.stringify(params));

this.ImageDataIframe.sessionStorage.setItem('imgs',arr.join(','));
}else{
sessionStorage.setItem('imgs',arr.join(','));
}

},
ImagePageTurning(dpath){//详情翻页事件
const self = this;
self.$refs.RefImageLayout.SetScrollbarTop(dpath);
self.HandleElScrollbar();
},
HandleElScrollbar(){
var self = this;
self.$refs.RefImageLayout.HandleElScrollbar();
},
ImageDetails(item){//双击事件
const self = this;
var arr = [];
for(var i in this.ImageDataParam.data){
arr.push(this.ImageDataParam.data[i].dpath)
}
let curr = this.ImageDataParam.data.find(function(current){
return current.rid == item.id;
});
let index = this.ImageDataParam.data.findIndex(function(current){
return current.rid == item.id;
});

if(this.OpenDetailType == 'new' && this.ispc){
var params = this.CommonSetParam();
params['ispage'] = this.ImageDataParam.ismore;
params['page'] = this.ImageDataParam.page;
params['total'] = this.ImageDataParam.total;
params['totalpage'] = this.ImageDataParam.totalpage;
params['perpage'] = this.ImageDataParam.perpage;
params['moreurl'] = '<?php echo MOD_URL;?>h&op=ajax&do=getappdatalist';
this.ImageDataIframe = window.open('index.php?mod=details#path='+curr.dpath,'details');
this.ImageDataIframe.sessionStorage.setItem('imgparam',JSON.stringify(params));
this.ImageDataIframe.sessionStorage.setItem('imgs',arr.join(','));
this.ImageDataIframe.sessionStorage.setItem('selectindex',index);
this.ImageDataIframe.sessionStorage.setItem('href','<?php echo MOD_URL;?>&id=<?php echo $pid;?>');
this.ImageDataIframe.sessionStorage.setItem('fidname','classify');
}else{


sessionStorage.setItem('href','<?php echo MOD_URL;?>&id=<?php echo $pid;?>');
sessionStorage.setItem('imgs',arr.join(','));
sessionStorage.setItem('selectindex', index);
sessionStorage.setItem('fidname','classify');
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
iframe.src =  'index.php?mod=details&opentype=current#path='+curr.dpath;

}
window.removeEventListener('message', this.ImageDetailsMessage)
window.addEventListener('message', this.ImageDetailsMessage)
},
ImageDetailsMessage(event){
      	if (event.origin !== window.location.origin) {
        	return;
      	}
      	this.ImagePageTurning(event.data.dpath);
},
},
mounted(){
var self = this;
}
};
</script></div>
<div class="right-toolbar">
<el-backtop target=".main_scrollbar>.el-scrollbar__wrap" style="position: unset;margin-top: 10px;"></el-backtop>
</div>
<el-footer v-if="DataPageset.bottomEnable" style="margin-top:20px;"><div class="page-footer" >
    <template v-if="DataPageset.bottomNavigation">
    <navigationmenu
            style="justify-content: center"
            position="bottom"
            @handleselect="handleNavgationSelect"
            dataurl="<?php echo MOD_URL;?>&op=ajax&do=bannerlist&pid=<?php echo $id;?>"
    ></navigationmenu>
    </template>
    <el-text v-if="DataPageset._textarea_bottomtitle" v-html="DataPageset._textarea_bottomtitle" tag="p" style="display: flex;align-items: center;justify-content: center;margin-top: 0.5em;"></el-text>
    <div  style="display: flex;align-items: center;justify-content: center;margin-top:0.5em">
     <el-link v-if="DataPageset.beian" href="https://beian.miit.gov.cn/" title="ICP备案号" target="_blank">{{DataPageset.beian}}</el-link>
     <el-link v-if="DataPageset.beianmps" title="公安备案号" style="margin-left:1em;" href="https://beian.mps.gov.cn/" target="_blank">{{DataPageset.beianmps}}</el-link>
    </div>
</div></el-footer>
</el-scrollbar>
<div v-if="DocumentOverlay.main" class="el-overlay dzz-overlay" style="z-index: 1001;background: transparent;"></div>
</el-main>

</el-container>

        </el-container>
</el-container><script>
const leftMixins = {
data(){
return {
LeftTreePathKeys:[],
LeftCurrenType:'',
LeftWidth:260,
leftsearch:'',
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

letnumber: {
all:0,
nocat:0
}
}
},
watch:{
'LeftTree.Currentkey':{
handler(val){
this.ScreenParam.pfids = val
},
deep:true,
},
},
created(){
let self = this;
let fid = this.CommonGetHashParam('fid');
let type = this.CommonGetHashParam('type');
if(fid){
this.LeftCurrenType = 'filelist';
this.LeftTree.Currentkey = fid;
}else{
this.LeftCurrenType = type || '';
}

},
methods:{
LeftInit(){//在获取偏好设置后执行
this.LeftTree.show = true;
},
LeftClick(type){//左侧点击
var self = this;
if(this.screenType.type && this.LeftCurrenType == 'filelist'){
self.screenType.show = false;
}
if(this.LeftCurrenType == type) return false;
this.LeftCurrenType = type;
this.LeftTree.Currentkey = '';
this.ScreenParam.fids = '';
if(self.$refs.LeftTreeRef){
self.$refs.LeftTreeRef.setCurrentKey()
}
self.$refs.ScreenBoxRef.DeleteAll();
this.HeaderKeyword = '';
this.CommonGetImageData();
self.$nextTick(function(){
self.screenType.show = true;
})
},
async getleftnum(){
                let {data: res} = await axios.post('<?php echo MOD_URL;?>&op=ajax&do=getleftnum',{
                    appid:this.DocumentAppid,
pid:'<?php echo $id;?>',
                });
                if(res.success){
                    this.letnumber.all = res.data.all;
                    this.letnumber.nocat = res.data.nocat;
                }
                
            },
LeftTreeClick(node){//左侧树点击
var self = this;
if(this.LeftCurrenType == 'filelist'){
self.$refs.LeftTreeRef.setCurrentKey(this.LeftTree.Currentkey)
}
if(this.LeftCurrenType == 'filelist' && this.LeftTree.Currentkey == node.fid){
return false;
}
if(this.screenType.type){
this.screenType.show = false;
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
this.HeaderKeyword = '';
this.LeftTree.Currentkey = node.fid;
this.LeftCurrenType = 'filelist'
self.$refs.ScreenBoxRef.DeleteAll();
this.CommonGetImageData();
self.$nextTick(function(){
self.screenType.show = true;
})

},
async LeftTreeGetFolder(node,resolve){
var self = this;
var level = node.level;
var param = {
appid:this.DocumentAppid,
pid:'<?php echo $id;?>'
};
if(level>0){
param['pfids'] = node.data.fid;
}else{
this.LeftTree.TopLevelNode = node;
}
var res = await axios.post('index.php?mod=publish&op=ajax&do=getfolderdata',param);
var new_data = res.data.folderdatanum;
var arr = [];
for(var i in new_data){
let item = new_data[i];
item['isRename'] = false;
item['pfname'] = item.fname;
if(self.LeftTree.filterText){
item['pfname'] = self.CommonHighlight(item['fname'],self.LeftTree.filterText);
if(self.LeftTree.defaultOpenkeys.indexOf(item.fid)>-1 || self.LeftTree.arrangementLast.indexOf(item.fid)>-1){
item['fname'] = self.CommonHighlight(item['fname'],self.LeftTree.filterText);
arr.push(item);
}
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
fid:item.fid
})
}
// this.LeftTree.defaultOpenkeysSearch.push(new_data[i].fid);
}
resolve(arr);
self.$nextTick(function(){
if(level == 0){
this.getleftnum();
}
self.LeftTreeGetFolderNum();
})

},
async LeftTreeGetFolderNum(){
let self = this;
if(!self.LeftTreePathKeys.length)return false;
let pathkeys = [];

self.LeftTreePathKeys.forEach(element => {
pathkeys.push(element.pathkey)
});		

let {data: res} = await axios.post('<?php echo MOD_URL;?>&op=ajax&do=getsearchfoldernum',{
pid:'<?php echo $id;?>',
appid:this.DocumentAppid,
pathkeys:pathkeys.join(',')
});
if(res.data && res.data.length){
for (let index = 0; index < res.data.length; index++) {
const element = res.data[index];
let curr = self.LeftTreePathKeys.find(function(current){
return current.pathkey == element.pathkey;
});
let findex = self.LeftTreePathKeys.findIndex(function(current){
return current.pathkey == element.pathkey;
});
if(findex>-1){
self.LeftTreePathKeys.splice(findex,1);
}
if(!curr)continue;
let node = self.$refs.LeftTreeRef.getNode(curr.fid);
if(node){
node.data.filenum = element.filenum;
}
}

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
var res = await axios.post('<?php echo MOD_URL;?>&op=ajax&do=searchfolderbyname', {
pid:'<?php echo $id;?>',
keyword:val
});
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
}
}
</script>    <script type="text/javascript">
var ScreenMixin = {
data(){
return {
Screenshow:true,
ScreenData:[],
ScreenParam:{
appid:'',
pfids:'',
fids:''
},
ScreenProps:{
optionload:'index.php?mod=publish&op=ajax&do=getscreen&pid=<?php echo $id;?>',
contentload:'index.php?mod=publish&op=ajax&do=searchmenu_num&pid=<?php echo $id;?>',
classifyload:'index.php?mod=publish&op=ajax&do=getfolderdata&pid=<?php echo $id;?>',//分类url
tagload:'index.php?mod=publish&op=ajax&do=search_menu&pid=<?php echo $id;?>',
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
}
},
methods:{
async CommonGetImageData(type){
var self = this;
self.CommonSetHash();//设置hash
self.ImageProps.urlparam = self.CommonSetParam();//获取提交参数
self.$nextTick(function(){
self.$refs.RefImageLayout.restart()
});
},
CommonSetHash(){
var self = this;
var ScreenParam = self.$refs.ScreenBoxRef.GetParam('hash');
var OrderParam = self.HeaderRightBtnGetParam();
                // var OrderParam = {};
var Params = {}
if(self.DocumentAppid){
Params['appid'] = self.DocumentAppid;
}
if(self.searchdata.aid){
Params['aid'] = self.searchdata.aid;
}
if(self.HeaderKeyword){
Params['keyword'] = self.HeaderKeyword;
}
if(self.classifyType){
if(self.LeftCurrenType == 'notclassify'){
Params['type'] = 'notclassify';
}else if(self.LeftCurrenType == 'nottag'){
Params['type'] = 'nottag';
}else if(self.LeftCurrenType == 'filelist'){
Params['fid'] = this.LeftTree.Currentkey;
}
}
Params = {...Params,...ScreenParam,...OrderParam,};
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
Params['pid'] = '<?php echo $id;?>';
if(self.DocumentAppid){
Params['appid'] = self.DocumentAppid;
}
if(self.searchdata.aid){
Params['aid'] = self.searchdata.aid;
}
if(self.HeaderKeyword){
Params['keyword'] = self.HeaderKeyword;
}
if(ScreenParam && ScreenParam.classify){
this.ScreenParam.fids = ScreenParam.classify
}
if(self.classifyType){
if(self.LeftCurrenType == 'notclassify'){
Params['fids'] = 'notclassify';
}else if(self.LeftCurrenType == 'nottag'){
Params['tag'] = 'nottag';
}else if(self.LeftCurrenType == 'filelist'){
Params['fids'] = this.LeftTree.Currentkey;
if(!ScreenParam.classify){
this.ScreenParam.fids = this.LeftTree.Currentkey;
}
}
}
// Params['hassub'] = self.ImageDataIsExpanded;

return {...Params,...ScreenParam,...OrderParam};
},
CommonGetHashParam(name,url){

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
CommonDeleteAll(){
const self = this;
this.HeaderKeyword = '';
self.$refs.ScreenBoxRef.DeleteAll();
this.CommonGetImageData();

},
async CommonInit(){
const self = this;
//主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
// const {data: res} = await axios.post('index.php?mod=banner&op=appajax&do=getpagesetting',{
// 	appid:this.DocumentAppid,
// 	fids:this.LeftTree.Currentkey || ''
// });
// if(res.data){
// 	var getpagesetting = res.data;
// }
// this.DocumentVapp = res.vappdata?res.vappdata:{appname:'',type:0};
// this.DocumentVapp = res.vappdata?res.vappdata:{appname:'',type:0};

this.screenType.type = this.DataPageset && this.DataPageset.filterstyle?parseInt(this.DataPageset.filterstyle):0;

this.screenType.show = true;
if(this.classifyType){
this.LeftInit();
}else{
this.LeftTree.Currentkey = '';
}

this.OpenDetailType = this.DataPageset && this.DataPageset.opentype?this.DataPageset.opentype:'new';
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
this.HeaderRightBtnShow.layout = this.DataPageset && this.DataPageset.layout || 'waterFall';
this.ImageProps.layout = this.DataPageset && this.DataPageset.layout || 'waterFall';
}
//其它信息
let other = sessionStorage.getItem('other');
if(other){
this.HeaderRightBtnShow.other = other;
this.ImageProps.ShowMessage.other = other;
}else{
if(this.DataPageset && this.DataPageset.display && this.DataPageset.display.indexOf('other') > -1){
this.HeaderRightBtnShow.other = this.DataPageset && this.DataPageset.other || '';
this.ImageProps.ShowMessage.other = this.DataPageset && this.DataPageset.other || '';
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
this.HeaderRightBtnShow.display = this.DataPageset && this.DataPageset.display || [];
this.ImageProps.ShowMessage.display = this.DataPageset && this.DataPageset.display || [];
}
//排序方式
let sort = sessionStorage.getItem('sort');
if(sort){
this.HeaderRightBtnShow.sort = sort;
}else{
this.HeaderRightBtnShow.sort = this.DataPageset && this.DataPageset.desc || 'desc';
}
let order = sessionStorage.getItem('order');
if(order){
this.HeaderRightBtnShow.order = order;
}else{
this.HeaderRightBtnShow.order = this.DataPageset && this.DataPageset.sort || 'btime';
}
// if(res.folderdata){
// 	let keys = Object.keys(res.folderdata);
// 	if(keys.length){
// 		let pathkey = res.folderdata[keys[0]].pathkey;
// 		let pathkeys = pathkey.split(this.DocumentAppid);
// 		pathkeys.pop();
// 		pathkeys.pop();
// 		if(pathkeys && pathkeys.length){
// 			for (let index = 0; index < pathkeys.length; index++) {
// 				const item = pathkeys[index];
// 				this.LeftTree.defaultOpenkeys.push(item+this.DocumentAppid);
// 			}
// 		}

// 	}
// }
self.$nextTick(function(){
self.CommonGetImageData();
})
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
</script><!--分享对话框加载--><?php include template('shareAddDialog','./dzz/shares/template/')?></div>
<script>
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch, computed, onBeforeUpdate , onUnmounted } = Vue;
var dzzoffice = createApp({
data(){
return {
pdata:<?php echo $json_data;?>,
DocumentResize:0,
DocumentAppid:'<?php echo $data['pval'];?>',
DocumentCtrl:false,
DocumentDropActive:false,
DocumentDropActive1:false,
OpenDetailType:'new',
DocumentThemeColor:'',//dark
scrollref:null,
DocumentVapp:{appname:'',type:0},
ispc:true,
classifyType:0,
screenType:{
type:0,
show:false
},
DocumentOverlay:{
left:false,
screen:false,
main:false,
},
DataPageset:<?php echo $json_pageset;?>
}
},
watch:{
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true,
// immediate:true
},

},
created(){
this.handleIsPc();
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
this.GetData();

},
mixins:[leftMixins,CommonMixin,HeaderMixin,ScreenMixin,MixinImage,ShareAddDialogMixin],
methods:{
async GetData(){
let self = this;

this.classifyType = this.DataPageset && this.DataPageset.aside?parseInt(this.DataPageset.aside):0;
if(this.ispc && this.classifyType){
this.ScreenProps.isclassify = false;
}else{
this.ScreenProps.isclassify = true;
}

let keyword = this.CommonGetHashParam('keyword');
if(keyword){
this.HeaderKeyword = decodeURI(keyword);
}
let aid = this.CommonGetHashParam('aid');
if(aid){
let cropImg = sessionStorage.getItem('cropimg'+this.DocumentAppid);
this.searchdata.aid = parseFloat(aid);
this.searchdata.img = cropImg;
}
this.ScreenParam.appid = this.DocumentAppid;
let ShowScreen = sessionStorage.getItem('showscreen')? sessionStorage.getItem('showscreen'):1;
if(parseInt(ShowScreen)){
this.Screenshow = true;
}else{
this.Screenshow = false;
}
self.CommonInit();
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
handleIsPc(){
                let innerWidth = window.innerWidth;
                if(innerWidth > 768){
                    this.ispc = true;
                }else{
                    this.ispc = false;
                }
            },
handlehassub(status){
this.hassub = parseInt(status);
},
handleDocumentOverlay(status,type){
for (const key in this.DocumentOverlay) {
this.DocumentOverlay[key] = status;
}
if(this.DocumentOverlay[type]){
this.DocumentOverlay[type] = false;
}
},
},
mounted(){
var self = this;
dzzoffice.WindowThis = this;

this.scrollref = self.$refs.MainscrollbarRef;
window.onresize = function(){
self.DocumentResize += 1;
};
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
comsort,
navigationmenu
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
dzzoffice.component('international',international);
dzzoffice.use(ImageLayout);
dzzoffice.use(DzzScreen);
dzzoffice.use(DzzScreendir);
dzzoffice.use(DzzCollectdialog);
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