<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:7:{s:82:"D:\code\FilePress\/./dzz/publish/template/singlefile/default/view/pc/page/main.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:90:"D:\code\FilePress\/./dzz/publish/template/singlefile/default/view/pc/components/header.htm";i:1795747102;s:89:"D:\code\FilePress\/./dzz/publish/template/singlefile/default/view/pc/components/image.htm";i:1795747102;s:89:"D:\code\FilePress\/./dzz/publish/template/singlefile/default/view/pc/components/right.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_publish_singlefile_default_view_pc_page_main_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<!-- <?php echo MOD_PATH;?>/template/singlefile/default/view/assets/css/index.css?<?php echo VERHASH;?> -->
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/singlefile/default/view/pc/assets/css/header.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/singlefile/default/view/pc/assets/css/details.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/singlefile/default/view/pc/assets/css/xuanzhuan/index.css?<?php echo VERHASH;?>"/>
<script>
function CopyTxt(item,text){
var input = document.createElement('input'); input.setAttribute('id', 'copyInput');
input.setAttribute('value', text);
document.getElementsByTagName('body')[0].appendChild(input);
document.getElementById('copyInput').select();
document.execCommand('copy');
item.$message({
  message: '成功复制到剪切板',
  type: 'success'
});
document.getElementById('copyInput').remove();
};
</script></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container>
<el-header class="page-header" height="70px" style="padding: 0;z-index: 10;">
<div id="top_header"><div class="header-content" style="padding:0 16px;" v-if="!HtmlLoading">

<div class="h-left">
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

</div>


<div class="h-center">
<div class="imgoperation" v-if="!imagesData.iniframe" v-cloak>
<div class="proportion" style="width: 170px;">
<div class="el-slider">
<div class="el-slider__runway">
<div class="el-slider__bar" :style="{width: ImgParam.slider+'px','left': '0%'}"></div>
<div class="el-slider__button-wrapper" :style="{left: ImgParam.slider+'px'}" @mousedown="headerSliderDrag">
<div class="el-tooltip el-slider__button"></div>
</div>
</div>
</div>
</div>
 
<el-dropdown trigger="click" @command="headerImgScale" v-cloak>
<span class="text proportionnum">{{ImgParam.fproportion}}%</span>
<template #dropdown>
<el-dropdown-menu style="width: 125px;" class="proportionnum-box">
<el-dropdown-item v-for="item in headerScales" :command="item">{{item}}%</el-dropdown-item>
<el-divider></el-divider>
<el-dropdown-item command="size">原始大小</el-dropdown-item>
<el-dropdown-item command="adaption">自适应</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>
<el-tooltip effect="dark" content="原始大小" placement="bottom">
<span class="text" @click="headerImgOperation(1)">1:1</span>
</el-tooltip>


<el-tooltip effect="dark" content="自适应" placement="bottom">
<span class="text" @click="headerImgOperation(2)">
<el-icon class="icon"><Crop /></el-icon>
</span>
</el-tooltip>

<el-tooltip effect="dark" content="旋转" placement="bottom">
<span class="text" @click="headerImgOperation(3)">
<el-icon class="icon"><Refresh-Right /></el-icon>
</span>
</el-tooltip>

<el-tooltip effect="dark" content="左右镜像" placement="bottom">
<span class="text" @click="headerImgOperation(4)">
<i class="iconfont icon-zuoyoufanzhuan_huaban1 icon" style="font-size: 21px;font-weight: 500;"></i>
</span>
</el-tooltip>
<el-tooltip effect="dark" content="上下镜像" placement="bottom">
<span class="text">
<i class="iconfont icon-chuizhifanzhuan_huaban1 icon" @click="headerImgOperation(5)" style="font-size: 21px;font-weight: 500;"></i>
</span>
</el-tooltip>

</div>
</div>
<div class="h-right">

<div class="r-option">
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
<el-tooltip effect="dark" :content="IsFullScreen?'退出':'全屏'" placement="bottom">
<div class="right-block" @click="headerFullScreen(IsFullScreen?false:true)">
<el-icon v-if="IsFullScreen" v-cloak><Scale-To-Original /></el-icon>
<el-icon v-else><Full-Screen /></el-icon>

</div>
</el-tooltip>
<el-tooltip effect="dark" :content="HideInformation?'显示信息':'隐藏信息'" placement="bottom">
<div class="right-block" @click="headerHideInformation(HideInformation?false:true)">
<el-icon v-if="HideInformation" v-cloak>
<svg t="1683384536257" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M120.470588 963.764706h60.235294v60.235294H120.470588v-60.235294z m481.882353 60.235294h60.235294v-60.235294h-60.235294v60.235294z m120.470588 0h60.235295v-60.235294h-60.235295v60.235294z m-481.882353 0h60.235295v-60.235294H240.941176v60.235294z m120.470589 0h60.235294v-60.235294H361.411765v60.235294z m120.470588 0h60.235294v-60.235294H481.882353v60.235294z m361.411765 0h60.235294v-60.235294h-60.235294v60.235294z m0-843.294118h60.235294V120.470588h-60.235294v60.235294z m0 120.470589h60.235294V240.941176h-60.235294v60.235295z m0 481.882353h60.235294v-60.235295h-60.235294v60.235295z m0-361.411765h60.235294V361.411765h-60.235294v60.235294z m0 120.470588h60.235294V481.882353h-60.235294v60.235294z m0 361.411765h60.235294v-60.235294h-60.235294v60.235294z m0-240.941177h60.235294v-60.235294h-60.235294v60.235294z m0-662.588235v60.235294h60.235294V0h-60.235294z m-120.470589 60.235294h60.235295V0h-60.235295v60.235294zM361.411765 60.235294h60.235294V0H361.411765v60.235294z m120.470588 0h60.235294V0H481.882353v60.235294z m120.470588 0h60.235294V0h-60.235294v60.235294zM240.941176 60.235294h60.235295V0H240.941176v60.235294zM120.470588 60.235294h60.235294V0H120.470588v60.235294z m0 722.82353h60.235294v-60.235295H120.470588v60.235295z m0 120.470588h60.235294v-60.235294H120.470588v60.235294z m0-240.941177h60.235294v-60.235294H120.470588v60.235294z m0-481.882353h60.235294V120.470588H120.470588v60.235294z m0 120.470589h60.235294V240.941176H120.470588v60.235295z m0 120.470588h60.235294V361.411765H120.470588v60.235294z m0 120.470588h60.235294V481.882353H120.470588v60.235294z"></path></svg>
</el-icon>
<el-icon v-else>
<svg t="1683384506841" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M1024 0v1024h-301.176471V0h301.176471zM542.117647 1024h60.235294v-60.235294H542.117647v60.235294z m-107.038118 0h53.549177v-60.235294h-53.549177v60.235294z m-321.295058 0h53.549176v-60.235294h-53.549176v60.235294z m107.098353 0h53.549176v-60.235294h-53.549176v60.235294z m107.098352 0h53.549177v-60.235294h-53.549177v60.235294zM0 1024h60.235294v-60.235294H0v60.235294z m0-481.882353h60.235294V481.882353H0v60.235294z m0-361.411765h60.235294V120.470588H0v60.235294z m0 481.882353h60.235294v-60.235294H0v60.235294z m0-240.941176h60.235294V361.411765H0v60.235294z m0 361.411765h60.235294v-60.235295H0v60.235295z m0 120.470588h60.235294v-60.235294H0v60.235294zM0 301.176471h60.235294V240.941176H0v60.235295z m0-240.941177h60.235294V0H0v60.235294z m488.568471-60.235294h-53.549177v60.235294h53.549177V0zM381.470118 0h-53.549177v60.235294h53.549177V0zM167.273412 0h-53.488941v60.235294h53.549176V0z m107.098353 0h-53.488941v60.235294h53.549176V0zM542.117647 60.235294h60.235294V0H542.117647v60.235294z m0 843.294118h60.235294v-60.235294H542.117647v60.235294z m0-120.470588h60.235294v-60.235295H542.117647v60.235295z m0-240.941177h60.235294V481.882353H542.117647v60.235294z m0 120.470588h60.235294v-60.235294H542.117647v60.235294z m0-361.411764h60.235294V240.941176H542.117647v60.235295z m0 120.470588h60.235294V361.411765H542.117647v60.235294z m0-240.941177h60.235294V120.470588H542.117647v60.235294z" ></path></svg>
</el-icon>
</div>
</el-tooltip>

</div>
<international current="<?php echo $_G['language'];?>"></international>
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
</div>
</div>
<script type="text/javascript">
var HeaderMixin = {
data(){
return {
headerScales:[5,10,25,50,100,125,150,200,300,400,800]
}
},
methods:{
headerSliderDrag(even){//滑块移动
var self = this;
var box = document.querySelector('.el-slider__button-wrapper');
box.classList.add = 'grabbing';
even = even ? even : window.event;
var fx = even.clientX;
var originX = fx - box.offsetLeft;
var sliderWidth = document.querySelector('.el-slider').clientWidth;
document.onmousemove = function(e){
var  x = e.clientX;
var moveX = e.clientX - originX;
var fmoveX = (sliderWidth/2)*(5/100);
if(moveX<=fmoveX){
moveX = fmoveX;
}
if(moveX>=sliderWidth){
moveX = sliderWidth;
}

var proportion = 0;
if(moveX<=(sliderWidth/2)){
proportion = Math.round((moveX-(sliderWidth/2))/(((sliderWidth/2))*0.1)*10)+100;
}else{
proportion = Math.round((moveX-(sliderWidth/2))/(((sliderWidth/2)/7)*0.1)*10)+100;
}

self.ImgParam.slider = moveX;
self.ImgParam.proportion = proportion/100;
self.imageproportion();

return false; //阻止默认事件或冒泡 
}
document.onmouseup = function(){
box.classList.remove('grabbing');
document.onmousemove = null;
document.onmouseup = null;
};

},
headerImgScale(type){//比例选择
var self = this;
if(type == 'size'){
this.headerImgOperation(1);
}else if(type == 'adaption'){
this.headerImgOperation(2);
}else{
var num = parseInt(type)/100;
this.ImgParam.scale = num;
var proportion = parseInt(type);
self.ImgParam.proportion = proportion/100;
// var img = $('.image-viewer__img');
var slider = document.querySelector('.el-slider');
var fslider = 0;
if(proportion>100){
fslider = ((slider.clientWidth/2)/7)*(proportion/100)+(slider.clientWidth/2)-12;
}else{
fslider = (slider.clientWidth/2)*(proportion/100);
}
this.ImgParam.slider = fslider;
this.imageproportion();
}
},
headerFullScreen(status){//F11
this.IsFullScreen = status;
if(status){
this.headergofullScreen();
}else{
this.headerexitFullScreen();
}
},
headergofullScreen(){
var el = document.getElementById('dzzoffice');
var rfs = el.requestFullScreen || el.webkitRequestFullScreen || el.mozRequestFullScreen || el.msRequestFullScreen, 
          wscript; 
      if(typeof rfs != "undefined" && rfs) { 
          rfs.call(el); 
          return; 
      } 
      if(typeof window.ActiveXObject != "undefined") { 
          wscript = new ActiveXObject("WScript.Shell"); 
          if(wscript) { 
              wscript.SendKeys("F11");
          } 
      } 
},
headerexitFullScreen(){
var el= document, 
          cfs = el.cancelFullScreen || el.webkitCancelFullScreen || el.mozCancelFullScreen || el.exitFullScreen, 
          wscript; 
      
      if (typeof cfs != "undefined" && cfs) { 
        cfs.call(el); 
        return; 
      } 
      
      if (typeof window.ActiveXObject != "undefined") { 
          wscript = new ActiveXObject("WScript.Shell"); 
          if (wscript != null) { 
              wscript.SendKeys("F11");
          } 
    } 
},
headerHideInformation(status){//隐藏图片信息
this.HideInformation = status;
},
}
};
</script></div>
</el-header>
<el-main>
<div class="page-content" v-loading="HtmlLoading" style="display: flex;flex-direction: column;height: 100%;overflow: hidden;">
<div class="details-top" style="padding-right: 0;" v-if="!HtmlLoading">
<div class="details-maincontainer">
<div class="floating-layer clearfix" :class="HideInformation?'HideInformation':''"><div class="picture-box el-container is-vertical">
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
<div class="el-carousel" style="position: relative;flex: 1;overflow: hidden;">
<el-scrollbar class="page-component__scroll" id="ImgScroll" ref="scrollImg" @mousedown.native="imageDrag">
<!-- <img
:src="imagesData.icondata"
class="image-viewer__img thumbnail" /> -->
<img
@load="imageload"
v-show="imagesSize.show"
:src="imagesData.originalimg?imagesData.originalimg:imagesData.icondata"
class="image-viewer__img max" />

</el-scrollbar>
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
<el-image  :src="item.spath?item.spath:'dzz/images/extimg/'+imagesData.filetype+'.png'" fit="contain" ><template #error><div class="el-image__placeholder"></div></template></el-image>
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
<script type="text/javascript">
var ImageMixin = {
watch:{
'previews.active':function(val){
this.imageSet();
},
},
methods:{
imageTransform(){
var self = this;
var str = '';
if(self.ImgParam.rotate != 0){
str += ' rotate('+self.ImgParam.rotate+'deg)';
}
if(self.ImgParam.scaleX != 0){
str += ' scaleX('+self.ImgParam.scaleX+')';
}
if(self.ImgParam.scaleY != 0){
str += ' scaleY('+self.ImgParam.scaleY+')';
}
var img = document.querySelector('.image-viewer__img');
img.style.transform=str;

},
imageSize(proportion){
var self = this;
// if(self.ImgParam.LoadFirst){
// 	self.ImgParam.LoadFirst = false;
// 	return false;
// }
var ImgScroll = document.getElementById('ImgScroll');
var img = document.querySelector('.image-viewer__img');
var wrap = document.querySelector('#ImgScroll .el-scrollbar__wrap');
var canva = document.querySelector('#ImgScroll .el-scrollbar__view');

if(this.imagesData.opentype == 'other'){
var width = parseFloat(this.imagesData.iconwidth);
var height = parseFloat(this.imagesData.iconheight);
}else{
var width = parseFloat(this.imagesSize.width);
var height = parseFloat(this.imagesSize.height);
}


if(this.imagesData.opentype == 'other'){
var width = parseFloat(this.imagesData.iconwidth);
var height = parseFloat(this.imagesData.iconheight);
}else{
var width = parseFloat(this.imagesSize.width);
var height = parseFloat(this.imagesSize.height);
}
var fwidth = width*proportion;
var fheight = height*proportion;

var owidth = fwidth-img.clientWidth;
var oheight = fheight-img.clientHeight;
var pwidth = ImgScroll.clientWidth-(ImgScroll.clientWidth/5);
var pheight = ImgScroll.clientHeight-(ImgScroll.clientHeight/5);

canva.style.lineHeight = ImgScroll.clientHeight+'px';
if(fwidth>ImgScroll.clientWidth){
img.style.cssText = 'max-width: "";width:'+fwidth+'px';
wrap.scrollLeft += owidth/2;

}else{
img.style.cssText = 'max-width: "";width:'+fwidth+'px';
}
if(fheight>ImgScroll.clientHeight){
img.style.cssText = 'max-height: "";height:'+fheight+'px';
wrap.scrollTop += oheight/2;
}else{
img.style.cssText = 'max-height: "";height:'+fheight+'px';
}
if(fheight>ImgScroll.clientHeight || fwidth>ImgScroll.clientWidth){

ImgScroll.classList.add = 'move';
}else{
ImgScroll.classList.remove('move');
}
img.classList.remove('max');
if(self.$refs.scrollImg){
self.$refs.scrollImg.update();
}
},
imageproportion(){
var self = this;
var val = self.ImgParam.proportion;
this.ImgParam.fproportion = Math.round(val*100);
self.$nextTick(function(){
self.imageSize(val);
});
},
imageload(){
let img = document.querySelector('.image-viewer__img.max');
if(img){
img.classList.remove('opacity');
}
},
imageSet(){
var self = this;
let imagewidth = 0;
let imageheight = 0;
this.getImageSizeByUrl( function(param){
let imageswidth = param.width;
let imagesheight = param.height;
if(imageswidth == 0 && imagesheight == 0){
imageswidth = self.imagesData.width;
imagesheight = self.imagesData.height;
}
self.imagesSize.width = imageswidth;
self.imagesSize.height = imagesheight;
var Bw = document.getElementById('ImgScroll').clientWidth;
var Bh = document.getElementById('ImgScroll').clientHeight;
var slider = document.querySelector('.el-slider').clientWidth;
var Lw = 0;
var Lh = 0;
var proportion = 0;
if(self.imagesData.opentype == 'other'){
var Lw = parseFloat(self.imagesData.iconwidth);
var Lh = parseFloat(self.imagesData.iconheight);
}else{
var Lw = parseFloat(self.imagesSize.width);
var Lh = parseFloat(self.imagesSize.height);
}
if(Bw < Lw || Bh < Lh){
var rateW =  Bw/Lw;
var rateH = Bh/Lh;
if(rateW>rateH){
num = rateH;
}else{
num = rateW;
}
proportion = num;
}else{
proportion = 1;
}
self.ImgParam.proportion = proportion;
var fproportion = Math.round(proportion*100);
self.ImgParam.slider = (slider/2)*(fproportion/100);
self.imagesSize.show = true;
self.imageproportion();
});
},
async getImageSizeByUrl(callback){
let image = new Image();
image.src = this.imagesData.originalimg;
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
imageDrag(e){//图片移动
var self = this;
var oDiv = document.getElementById('ImgScroll');
var oImg = document.querySelector('.image-viewer__img');
var wrap = oDiv.querySelector('.el-scrollbar__wrap');
e = e ? e : window.event;
e.preventDefault();
oDiv.classList.add = 'activemove';
var lastClientX = e.clientX;
var lastClientY = e.clientY;
document.onmousemove = function(e){
e = e ? e : window.event;
var ClientX = e.clientX;
var ClientY = e.clientY;

if(oImg.clientWidth>oDiv.clientWidth){
wrap.scrollLeft -=(- lastClientX + (lastClientX=ClientX));
}
if(oImg.clientHeight>oDiv.clientHeight){
var num  = (- lastClientY + (lastClientY=ClientY));
wrap.scrollTop -=num;
}
return false; //阻止默认事件或冒泡  
}
document.onmouseup = function(){
oDiv.classList.remove('activemove');
document.onmousemove = null;
document.onmouseup = null;
};



},
previewClick(index){
let self = this;
if(this.previews.active == index || this.previews.data.length <= index || index <= -1)return false;
this.previews.active = index;
this.imagesData.originalimg = this.previews.data[index].lpath;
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
}
};
</script><div class="information-box">
<el-scrollbar class="page-component__scroll">
<div style="padding-right: 20px;">
<div class="title"><span v-cloak>{{imagesData.name}}</span><span v-cloak>.{{imagesData.ext}}</span></div>
<div class="operation clearfix">
<el-button 
plain 
v-cloak 
size="large"
v-if="parseInt(imagesData.download)"
@click="rightDown"
style="width: 100%;">立即下载</el-button>
<el-tooltip v-if="(imagesData.iniframe || imagesData.icondata || imagesData.originalimg) && parseInt(imagesData.download)" class="item" effect="dark" content="查看原图" placement="bottom">
<el-button 
plain 
circle 
icon="View" 
@click="rightView"
size="large"></el-button>
</el-tooltip>
<el-tooltip v-if="parseInt(imagesData.share)" class="item" effect="dark" content="分享" placement="bottom">
<el-button 
plain 
@click="rightShare"  
size="large" 
v-if="parseInt(imagesData.share)" 
circle 
icon="Share"></el-button>
</el-tooltip>
</div>

<div class="message">
<div class="thesis-wrap" v-if="imagesData.colors && imagesData.colors.length">
<el-text v-cloak truncated tag="b" size="large" class="tip-title" style="color: var(--el-text-color-primary);">
                        颜色</el-text>
<ul class="color clearfix" v-cloak>
<li class="color-list" v-for="citem in imagesData.colors">
<el-dropdown v-cloak trigger="click" @visible-change="rightShowPopoverColor(citem)" @command="rightCommandColor" placement="bottom">
<div style="width: 100%;">
<el-tooltip :content="'#'+citem" effect="light" placement="top" popper-class="color-top">
<div class="bg" :style="{background: '#'+citem}"></div>
</el-tooltip>
</div>
<template #dropdown>
<el-dropdown-menu class="el-popover-color">
<!-- <el-dropdown-item command="common">搜索相似颜色的项目</el-dropdown-item>
<el-divider></el-divider> -->
<el-dropdown-item :command="ColorPopver.base">复制&nbsp;{{ColorPopver.base}}</el-dropdown-item>
<el-dropdown-item :command="ColorPopver.rgb">复制&nbsp;{{ColorPopver.rgb}}</el-dropdown-item>
<el-dropdown-item :command="ColorPopver.rgba">复制&nbsp;{{ColorPopver.rgba}}</el-dropdown-item>
<el-dropdown-item :command="ColorPopver.hsl">复制&nbsp;{{ColorPopver.hsl}}</el-dropdown-item>
<el-divider></el-divider>
<el-dropdown-item :command="ColorPopver.hsv">复制&nbsp;{{ColorPopver.hsv}}</el-dropdown-item>
<el-dropdown-item :command="ColorPopver.cmyk">复制&nbsp;{{ColorPopver.cmyk}}</el-dropdown-item>
</el-dropdown-menu>
</template>

</el-dropdown>
</li>
</ul>
</div>

<div class="thesis-wrap" v-if="imagesData.tag && imagesData.tag.length">
<el-text v-cloak truncated tag="b" class="tip-title" style="color: var(--el-text-color-primary);" size="large">
                        标签</el-text>
<div v-if="imagesData.tag" class="label clearfix" v-cloak>
<el-tag v-for="item in imagesData.tag" size="large" effect="light" type="info">{{item}}</el-tag>
</div>
</div>
<div class="thesis-wrap" v-if="imagesData.link" v-cloak>
<el-text v-cloak truncated tag="b" class="tip-title" style="color: var(--el-text-color-primary);" size="large">
                        链接</el-text>
<p class="link">
<el-link :underline="false" :href="imagesData.link" truncated style="font-size: 12px;" target="_blank">{{imagesData.link}}</el-link>

<el-icon size="small" @click="rightcopyText(imagesData.link)"><Copy-Document /></el-icon>
</p>
</div>


<div class="thesis-wrap" v-if="imagesData.foldernames && imagesData.foldernames.length">
<el-text v-cloak truncated tag="b" class="tip-title" style="color: var(--el-text-color-primary);" size="large">
                        分类</el-text>
<div class="label clearfix" style="padding: 0;" v-cloak>
<el-tag v-for="item in imagesData.foldernames" effect="light" type="info" size="large">
{{item.fname}}</el-tag>
</div>
</div>
</div>
<div class="information">
<el-text v-cloak truncated tag="b" class="tip" style="color: var(--el-text-color-primary);" size="large">
                    基本信息</el-text>
<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">评分 {{parseFloat(imagesData.grade)}}</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<div class="record" v-cloak>
<div class="el-rate el-rate--small">
<span class="el-rate__item" v-for="s in parseFloat(imagesData.grade)" style="cursor: default;">
<el-icon class="el-rate__icon is-active"><Star-Filled></Star-Filled></el-icon>
</span>
<span class="el-rate__item" v-for="s in 5 - parseFloat(imagesData.grade)" style="cursor: default;">
<el-icon class="el-rate__icon"><Star></Star></el-icon>
</span>
</div>
</div>
</el-col>
</el-row>

<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">尺寸</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<el-text size="small" style="color: var(--el-text-color-primary);">{{imagesData.width}}×{{imagesData.height}}</el-text>
</el-col>
</el-row>


<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">文件大小</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<el-text size="small" style="color: var(--el-text-color-primary);">{{imagesData.fsize}}</el-text>
</el-col>
</el-row>
<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">类型</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<el-text size="small" style="color: var(--el-text-color-primary);">{{imagesData.ext}}</el-text>
</el-col>
</el-row>
<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">创建时间</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<el-text size="small" style="color: var(--el-text-color-primary);">{{imagesData.mtime}}</el-text>
</el-col>
</el-row>
<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">添加时间</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<el-text size="small" style="color: var(--el-text-color-primary);">{{imagesData.btime}}</el-text>
</el-col>
</el-row>
<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">修改时间</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<el-text size="small" style="color: var(--el-text-color-primary);">{{imagesData.dateline}}</el-text>
</el-col>
</el-row>
</div>
</div>
</el-scrollbar>

</div>

<script type="text/javascript">
var RightMixin = {
data() {
return {
ColorPopver: {},
ImageCollect: {
visible: false,
rid: ''
}
}
},
methods:{
rightcopyText(val) {
CopyTxt(this, val);
},
rightShowPopoverColor(val) {
var rgb = this.righthexToRgb('#' + val);
var hsl = this.rightrgbToHsl(rgb.r, rgb.g, rgb.b);
var cmyk = this.rightRgbToCmyk(rgb.r, rgb.g, rgb.b);
var hsv = this.rightrgbToHsv(rgb.r, rgb.g, rgb.b);
this.ColorPopver = {
base: '#' + val,
rgb: 'rgb(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ')',
rgba: 'rgba(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ', 1)',
hsl: hsl,
hsv: hsv,
cmyk: cmyk
};
},
rightCommandColor(val){
if(val == 'common'){
window.location.href = MOD_URL + '#appid=' + this.imagesData.appid + '&color=' + this.ColorPopver.base;
}else{
CopyTxt(this,val)
}
},
rightView(){
if(this.imagesData.realfianllypath){
window.open(this.imagesData.realfianllypath);
}else if(this.imagesData.iniframe){
window.open(this.imagesData.iniframe);
}else if(this.imagesData.originalimg){
window.open(this.imagesData.originalimg);
}else{
window.open(this.imagesData.icondata);
}
},
async rightShare() {
var self = this;
self.shareDialog.title=self.imagesData.name;
self.shareDialog.visible=true;
self.shareDialog.filepaths=[self.imagesData.rid];
self.shareDialog.stype=0;
self.shareDialog.sperm=self.imagesData.perm;
},
async rightDown() {
let self = this;
if(this.previews.data && this.previews.data.length && this.previews.active > 0){
if(self.isadmin){
window.open('index.php?mod=pichome&op=download&dpath=' + this.previews.data[this.previews.active].dpath);
}else{
window.open('index.php?mod=banner&op=download&dpath=' + this.previews.data[this.previews.active].dpath);
}
}else{
if (self.imagesData.dpath) {
if(self.isadmin){
window.open('index.php?mod=pichome&op=download&dpath=' + self.imagesData.dpath);
}else{
window.open('index.php?mod=banner&op=download&dpath=' + self.imagesData.dpath);
}
} else {
self.$message({
message: '数据错误！请稍候重试',
type: 'error'
});
}
}
},

rightClickLink(val){
window.open(val);
// window.location.href = MOD_URL + '#appid=' + this.imagesData.appid + '&link=1&linkval=' + val;
},
righthexToRgb(hex) {
var str = {
r: parseInt('0x' + hex.slice(1, 3)),
g: parseInt('0x' + hex.slice(3, 5)),
b: parseInt('0x' + hex.slice(5, 7))
};
return str;
},
rightrgbToHsl(r, g, b) {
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
rightrgbToHsv(R, G, B) {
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
rightRgbToCmyk(R, G, B) {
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
},
};
</script></div>
</div>

</div>

</div>

</el-main>
</el-container>
<!--分享对话框加载--><?php include template('shareAddDialog','./dzz/shares/template/')?></div>

<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch, computed, onBeforeUpdate , onUnmounted } = Vue;
const dzzoffice = createApp({
el: '#dzzoffice',
data() {
return {
rid:'',
ColorPopver: {
base: '',
rgb: '',
rgba: '',
hsl: '',
hsv: '',
cmyk: ''
},
HtmlLoading:true,
DocumentAdminId:'<?php echo $_G['adminid'];?>',
HideInformation:false,
IsFullScreen:false,
imagesData:{} ,
ImgParam:{
slider:0,
proportion:0,
fproportion:0,
scaleX:0,
scaleY:0,
rotate:0,
total:0,
index:0,
LoadFirst:false
},
imagesSize:{
width:0,
height:0,
show:false
},
DocumentThemeColor:'',//dark,
previews:{
data:[],
transform:0,
active:0,
size:false
},
pageset:<?php echo $json_pageset;?>
}
},
watch: {
'ImgParam.proportion':function(val){
// this.ImgParam.fproportion = Math.round(val*100);
// this.imageSize(val);
},
'ImgParam.rotate':function(val){
this.imageTransform();
},
'ImgParam.scaleX':function(val){
this.imageTransform();
},
'ImgParam.scaleY':function(val){
this.imageTransform();
},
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
this.GetDetailsData("<?php echo $data['pval'];?>");

},
mixins:[HeaderMixin,RightMixin,ImageMixin,ShareAddDialogMixin],
methods: {

async GetDetailsData(val){
let self = this;
if(!val)return false;
let {data: res} = await axios.post('<?php echo MOD_URL;?>&op=ajax&do=getfiledetails',{
pid:'<?php echo $id;?>',
path:val
})
if(res.status == 2){
self.$message.error(res.error)
return false;
}
this.imagesData = res.resourcesdata;
this.previews.data = res.resourcesdata.preview;
self.$nextTick(function(){
self.HtmlLoading = false;
if(self.imagesData.opentype=='image' || self.imagesData.opentype=='other'){
self.imageSet();
}

});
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
var self = this;
window.onresize = function(){
var h = document.getElementById('ImgScroll').clientHeight;
document.querySelector('#ImgScroll .el-scrollbar__view').style.lineHeight = h+'px';
}
self.$nextTick(function () {
self.previewSize()
});
//禁止鼠标右击
// document.oncontextmenu = function() {
// 	event.returnValue = false;
// 	// alert('请不要右击');
// 	return false;
// };
//禁用开发者工具F12
// document.onkeydown = document.onkeyup = document.onkeypress = function(event) {
// 	let e = event || window.event || arguments.callee.caller.arguments[0];
// 	if (e && e.keyCode == 123) {
// 		e.returnValue = false;
// 		// alert('F12是不礼貌的');
// 		return false;
// 	}
// };
},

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