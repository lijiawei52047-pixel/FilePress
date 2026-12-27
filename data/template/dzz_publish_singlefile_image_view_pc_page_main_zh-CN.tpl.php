<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:7:{s:80:"D:\code\FilePress\/./dzz/publish/template/singlefile/image/view/pc/page/main.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:88:"D:\code\FilePress\/./dzz/publish/template/singlefile/image/view/pc/components/header.htm";i:1795747102;s:87:"D:\code\FilePress\/./dzz/publish/template/singlefile/image/view/pc/components/image.htm";i:1795747102;s:88:"D:\code\FilePress\/./dzz/publish/template/singlefile/image/view/pc/components/footer.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_publish_singlefile_image_view_pc_page_main_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" href="static/scss/common.css?<?php echo VERHASH;?>">
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/singlefile/image/view/pc/assets/css/index.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="<?php echo MOD_PATH;?>/template/library/default/view/pc/assets/js/navigationmenu.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_publish_singlefile_image_view_pc_page_main_92270ffb2b6c145bcb4bfab6f836439d_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/sharedialog/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/jszip/jszip.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/jszip/FileSaver.min.js?<?php echo VERHASH;?>" ></script></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container><el-header class="page-header"  height="60px">
<template v-if="pageset.topNavigation">
<a  href="<?php echo $_G['siteurl'];?>" class="h-left" style="justify-content: start;text-decoration: none;margin-right: 20px;">
<el-image class="logo" src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" title="<?php echo $_G['setting']['sitename'];?>" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<el-text class="sitename" tag="b" size="large" style="color:var(--el-text-color-primary);white-space: nowrap;"><?php echo $_G['setting']['sitename'];?></el-text>
</a>
</template>
<template v-else>
<a  href="<?php echo $data['url'];?>" class="h-left" style="text-decoration: none;margin-right: 20px;">
<template v-if="pageset._file_logo && pageset._file_logo[0] && pageset._file_logo[0]['src']">
<el-image  class="logo" :src="pageset._file_logo[0]['src']" title="<?php echo $_G['setting']['sitename'];?>" fit="contain">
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
<div class="h-center" style="overflow: hidden;padding: 0;">
<template v-if="pageset.topNavigation">
<navigationmenu
position="top"
@handleselect="handleSelect"
dataurl="<?php echo MOD_URL;?>&op=ajax&do=bannerlist&pid=<?php echo $id;?>"
></navigationmenu>
</template>
</div>
<div class="h-right">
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

<international current="<?php echo $_G['language'];?>"></international>
<comavatar
:level="parseInt(<?php echo $_G['pichomelevel'];?>)"
iscollect="<?php if(defined('PICHOME_LIENCE') && (!$_G['config']['pichomeclosecollect'] || $_G['adminid'])) { } ?>"
:adminid="parseInt(<?php echo $_G['adminid'];?>)"
PICHOME_LIENCE="PICHOME_LIENCE"
:uid="parseInt(<?php echo $_G['uid'];?>)"
upgrade="<?php if($_G['setting']['upgrade']) { } ?>"
version="<?php echo $_G['setting']['version'];?>"
formhash="<?php echo FORMHASH;?>">
<el-avatar size="40"><?php echo avatar_block($_G['uid']);?></el-avatar>
</comavatar>

</div>
</el-header>
<script>
const HeaderMixins = {
data(){
return {

}
},
created(){

},
methods:{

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
}else if(parseInt(data.btype) == 5){
return;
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
}

}
}
</script><el-main style="padding: 0;" id="ImgScroll" class="dzz-container ">
<div class="container-centent container" :class="pageset.pageWidth">
<div class="title-wrapper block" v-if="pageset.name">
<el-text class="title">{{pageset.name}}</el-text>
</div>

<div class="actions">
<div class="left">
<el-text type="info" ><el-icon><Calendar /></el-icon> {{pdata.fdateline}}</el-text>
<el-text type="info" style="margin-left:0.5em"><el-icon><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 36C35.0457 36 44 24 44 24C44 24 35.0457 12 24 12C12.9543 12 4 24 4 24C4 24 12.9543 36 24 36Z" fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/><path d="M24 29C26.7614 29 29 26.7614 29 24C29 21.2386 26.7614 19 24 19C21.2386 19 19 21.2386 19 24C19 26.7614 21.2386 29 24 29Z" fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/></svg></el-icon> {{pdata.hots}}</el-text>
</div>
<div class="right">

<el-button v-if="parseInt(pdata.download)>0" type="text" link  @click="handleDown"><el-icon><Download /></el-icon> 下载</el-button>
<el-button v-if="parseInt(pdata.share)>0" type="text" link   @click="handleShare"><el-icon><Share /></el-icon> 分享</el-button>
</div>
</div>
<div class="content-wrapper" :class="imagesData.iniframe?'inframe':''"><div class="details-top"  style="padding:0;">

    <div class="floating-layer clearfix"  v-cloak>
        <div class="picture-box el-container is-vertical">

            <template v-if="imagesData.iniframe">
                <template v-if="DocumentThemeColor == 'dark'">
                    <iframe
                        style="border: 0px;"
                        :src="imagesData.iniframe+'&theme=dark'"
                        width="100%"
                        height="100%"></iframe>
                </template>
                <template v-else>
                    <iframe
                        style="border: 0px;"
                        :src="imagesData.iniframe"
                        width="100%"
                        height="100%"></iframe>
                </template>

            </template>
            <template v-else>
                <div class="el-carousel" >
                    <div class="page-component__scroll" >
                        <el-image
                            style="display: block;"
                            :src="previews.icondata"
                            class="image-viewer_img thumbnail"
                            fit="contain" ></el-image>

                        <el-image
                                :src="previews.originalimg"
                                class="image-viewer_img max"
                                :zoom-rate="1.2"
                                :max-scale="7"
                                :min-scale="0.2"
                                :hide-on-click-modal="true"
                                :preview-teleported="true"
                                :preview-src-list="previews.originals"
                                :initial-index="previews.active"
                                fit="contain" ></el-image>
                    </div>

                    <template v-if="previews.data.length">
                        <el-button
                            v-if="previews.active > 0"
                            style="left: 0;"
                            class="el-carousel__arrow"
                            @click="previewClick(previews.active - 1 )"
                            icon="ArrowLeftBold"></el-button>
                        <el-button
                            v-if="previews.active + 1 < previews.data.length"
                            class="el-carousel__arrow"
                            style="right: 0;"
                            @click="previewClick(previews.active + 1)"
                            icon="ArrowRightBold"></el-button>
                    </template>
                </div>
            </template>
            <div class="album-box" v-if="previews.data.length">
                <el-button
                    v-if="previews.size"
                    class="slider-btn slider-btn-prev"
                    @click="previewSwitch('left')"
                    text
                    icon="ArrowLeftBold"></el-button>
                <div class="album-imgs" ref="previewBox">
                    <ul
                        class="album-imglist"
                        ref="previewChild"
                        :style="{transform: 'translate('+previews.transform+'px, 0px)'}">
                        <li
                            v-for="(item,index) in previews.data"
                            :key="index"
                            :ref="'previewImage'+index"
                            @click="previewClick(index)">
                            <div class="album-img" :class="{'active':index==previews.active}" >
                                <el-image  :src="item.spath?item.spath:'dzz/images/extimg/'+imagesData.filetype+'.png'" fit="cover" ><template #error><div class="el-image__placeholder"></div></template></el-image>
                            </div>
                        </li>
                    </ul>
                </div>
                <el-button
                    v-if="previews.size"
                    class="slider-btn slider-btn-next"
                    @click="previewSwitch('right')"
                    text
                    icon="ArrowRightBold"></el-button>
            </div>
        </div>
    </div>

</div>


<script>
const ImageViewMixin = {
data(){
return {
                imagesData:{},
                previews:{
data:[],
                    originals:[],
transform:0,
active:0,
                    icondata:'',
                    orginalimg:'',
size:false
},
                PostParam:null,
                HtmlLoading:true
}
},

created(){

},
methods:{

            async GetImgData(data){
                if(!data) return ;
let self = this;
self.HtmlLoading = true;
if(self.PostParam){
self.PostParam();
}
let CancelToken = axios.CancelToken;

if(data && data.iniframe){
self.imagesData = data;
self.HtmlLoading = false;
return false;
}

axios.post('<?php echo MOD_URL;?>&op=ajax&do=getfiledetails',{
pid:'<?php echo $id;?>',
path:data.dpath,
},{
cancelToken: new CancelToken(function executor(c) {
    self.PostParam = c;
})
}).then(function (res) {
                    self.HtmlLoading = false;
if(res == 'intercept'){
return false;
}
let json = res.data;
let item = json.resourcesdata;

self.previews.data = item.preview || [];
                    self.previews.data.forEach((it,index)=>{
                        self.previews.originals.push(it.lpath);
                    });
                    if(!item.preview.length) {
                        self.previews.icondata = item.icondata;
                        self.previews.originalimg = item.originalimg;
                        self.previews.originals.push(item.originalimg);
                        self.$nextTick(function () {
                            self.toggleImage(0);
                        });

                    }else {
                        self.previews.icondata = item.preview[0].spath;
                        self.previews.originalimg = item.preview[0].lpath;
                        self.$nextTick(function () {
                            self.imageSet();
                            self.previewSize()
                        });
                    }
                    self.imagesData = item;

                    self.PostParam = null;
}).catch(function (error) {
    console.log(error);
});
},

async getImageSizeByUrl(img,callback){
let image = new Image();
image.src = img.lpath;
image.onload = await function () {

callback({
width: image.width,
height: image.height
});
};
image.onerror = await function () {
callback({
width: 0,
height: 0
});
};

},
imageSet(){
var self = this;
                let current= self.previews.data[this.previews.active];
                self.toggleImage(1);

this.getImageSizeByUrl(current, function(param){

if(param.width){
                        self.previews.originalimg=current.lpath;
                        self.toggleImage(0);
                        window.setTimeout(function(){
                            self.previews.icondata=current.spath;
                        },100);

                    }
});

},
            toggleImage(flag) {
                if(flag){
                    document.querySelector('.image-viewer_img.max').classList.remove('opacity');
                }else{
                    document.querySelector('.image-viewer_img.max').classList.add('opacity');


                }
            },
previewClick(index){
let self = this;
if(this.previews.active == index || this.previews.data.length <= index || index <= -1)return false;
this.previews.active = index;
self.imageSet();
self.previewPosition();
},
previewPosition(){
let self = this;
if(!self.previews.size)return false;
let index = this.previews.active;
let WBox = self.$refs.previewBox.offsetWidth;
let fWBox = self.$refs.previewBox.offsetWidth / 2;
let WChild = self.$refs.previewChild.offsetWidth;
let offsetLeft = self.$refs['previewImage'+index][0].offsetLeft - 34;
if(offsetLeft < fWBox){
self.previews.transform = 0;
}else if(offsetLeft > (WChild - WBox)){
self.previews.transform = -(WChild - WBox);
}else{
self.previews.transform = -(offsetLeft - fWBox);
}
},
previewSwitch(type){
let self = this;
let WBox = self.$refs.previewBox.offsetWidth;
let WChild = self.$refs.previewChild.offsetWidth;
if(type == 'left'){
if(self.previews.transform == 0){
return;
}else{
let fw = this.previews.transform + WBox;
if(fw > 0){
self.previews.transform = 0;
}else{
this.previews.transform = fw;
}
}	
}else{
let fw = self.previews.transform - WBox;
if(fw < -(WChild - WBox)){
self.previews.transform = -(WChild - WBox);
}else{
self.previews.transform = fw;
}
}

},
previewSize(){
let self = this;
if(!self.$refs.previewBox || !self.$refs.previewChild)return false;
let WBox = self.$refs.previewBox.offsetWidth;
let WChild = self.$refs.previewChild.offsetWidth;
if(WChild > WBox){
self.previews.size = true;
}else{
self.previews.size = false;
}
},

        },
mounted(){
}
}
</script></div>
<div class="desc-wrapper block" v-if="pageset._html_desc" >
<div class="content editor-content-view" v-html="pageset._html_desc"></div>
</div>

</div>
<el-footer v-if="pageset.bottomEnable" style="margin-top:20px;"><div class="page-footer" >
    <template v-if="pageset.bottomNavigation">
    <navigationmenu
            style="justify-content: center"
            position="bottom"
            @handleselect="handleSelect"
            dataurl="<?php echo MOD_URL;?>&op=ajax&do=bannerlist&pid=<?php echo $id;?>"
    ></navigationmenu>
    </template>
    <el-text v-if="pageset._textarea_bottomtitle" v-html="pageset._textarea_bottomtitle" tag="p" style="display: flex;align-items: center;justify-content: center;margin-top: 0.5em;"></el-text>
    <div  style="display: flex;align-items: center;justify-content: center;margin-top:0.5em">
     <el-link v-if="pageset.beian" href="https://beian.miit.gov.cn/" title="ICP备案号" target="_blank">{{pageset.beian}}</el-link>
     <el-link v-if="pageset.beianmps" title="公安备案号" style="margin-left:1em;" href="https://beian.mps.gov.cn/" target="_blank">{{pageset.beianmps}}</el-link>
    </div>
</div></el-footer>
</el-main>

</el-container>
<!--分享对话框加载--><?php include template('shareAddDialog','./dzz/shares/template/')?></div>

<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch, computed, onBeforeUpdate , onUnmounted } = Vue;
const dzzoffice = createApp({
el: '#dzzoffice',
data() {
return {
DocumentThemeColor:'',//dark,

ispc:parseInt('<?php echo $ispc;?>'),
pdata:<?php echo $json_data;?>,
pageset:<?php echo $json_pageset;?>,
content:''
}
},
watch: {

DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true,
// immediate:true
}
},
created() {
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
this.GetImgData(this.pdata.resourcesdata);
},
mixins:[HeaderMixins,ShareAddDialogMixin,ImageViewMixin],
methods: {
handleDown(){
if(this.previews.length>0){
this.JsZipDown();
}else {
window.open('<?php echo MOD_URL;?>&op=download&dpath=' + this.pdata.resourcesdata.dpath);
}
},
JsZipDown(){
let self = this;
const names = [];
let ZipName = this.pdata.pname;
const imageUrls = [];

this.previews.data.forEach((data,key) => {
imageUrls.push(data.originalimg);
names.push({
ext:data.ext,
name:data.name
});
});

// // 创建一个新的JSZip实例
const zip = new JSZip();
// // 异步处理每个图片地址
Promise.all(imageUrls.map(url => self.fetchImage(url))).then(images => {
// 将每个图片的Blob对象添加到JSZip实例中
images.forEach((image, index) => {
const fileName = names[index].name+'.'+names[index].ext; // 假设文件名从image1.jpg开始
zip.file(fileName, image);
});

// 生成ZIP文件并触发下载
return zip.generateAsync({ type: 'blob' });
}).then(content => {
saveAs(content, ZipName+'.zip');
}).catch(error => {
console.error('Error downloading images:', error);
});

},
fetchImage(url) {
return fetch(url).then(response => {
if (!response.ok) {
throw new Error('HTTP error! status: 200');
}
return response.blob();
});
},
handleShare(){
this.shareDialog.title = this.pdata.resourcesdata.name;
this.shareDialog.filepaths =[this.pdata.resourcesdata.rid];
this.shareDialog.visible=true;
this.shareDialog.stype=0;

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
mounted() {

},
components: {
comavatar,
international,
navigationmenu,
DzzShareDialog
},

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