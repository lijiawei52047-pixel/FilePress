<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:59:"D:\code\FilePress\/./dzz/details/template/pc/page/index.htm";i:1798385992;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798516771;s:66:"D:\code\FilePress\/./dzz/details/template/pc/components/header.htm";i:1795747101;s:65:"D:\code\FilePress\/./dzz/details/template/pc/components/image.htm";i:1797516221;s:65:"D:\code\FilePress\/./dzz/details/template/pc/components/right.htm";i:1798372419;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_details_pc_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/pc/assets/css/header.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/pc/assets/css/details.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/pc/assets/css/xuanzhuan/index.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="./data/template/dzz_details_pc_page_index_d02c602beea64cf24dea90ce3b1ea472_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/collectdialog/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="<?php echo MOD_PATH;?>/template/pc/assets/js//tag.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="static/js/watermark.js?<?php echo VERHASH;?>" ></script>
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

</script>
<style>
body{
background: var(--el-bg-color);
}
</style><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=4">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="dzzoffice" class="filepress-detail">
<el-container>
<el-header class="page-header" height="70px" style="padding: 0;z-index: 10;"><div id="top_header">
<div class="header-content" style="padding: 0 16px;">

<div class="h-left" style="min-width: auto;">
<?php if($opentype=='current') { ?>
<el-button plain  @click="headergoBack"  circle >
<el-icon  class="icon"><Close /></el-icon>
</el-button>
<?php } else { ?>
<a href="<?php echo $_G['siteurl'];?>" style="width: 100%;position: relative;padding-left: 41px;text-decoration: none;">
<el-image src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<span class="text"><?php echo $_G['setting']['sitename'];?></span>
</a>
<?php } ?>
</div>
<div class="h-center">
<!-- <span v-cloak>{{ImgParam.index}}&nbsp;&nbsp;/&nbsp;&nbsp;{{ImgParam.total}}</span> -->
<?php if($_GET['from']!=='page') { ?>
<div class="carousel__arrow-box clearfix" >
<el-tooltip effect="dark" content="上一张" placement="bottom">
<div @click="headerCarouselArrow('left')" class="carousel__arrow carousel__arrow--left">
<el-icon class="icon"><Arrow-Left /></el-icon>
</div>
</el-tooltip>
<el-tooltip effect="dark" content="下一张" placement="bottom">
<div @click="headerCarouselArrow('right')" class="carousel__arrow carousel__arrow--right">
<el-icon class="icon"><Arrow-Right /></el-icon>
</div>
</el-tooltip>
</div>
<?php } ?>
<div class="imgoperation" v-if="!imagesData.iniframe&&!HtmlLoading" v-cloak>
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
<?php if($opentype!='current') { ?>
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
<?php } ?>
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
<?php if($opentype!='current') { ?>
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
<?php } ?>
</div>
</div>
</div>
<script type="text/javascript">
var headerMixin = {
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
headerCarouselArrow(type){//图片箭头
var self = this;
this.DocumentBack = false;
if(type == 'left'){
if(this.ImgParam.index == 1){
self.$message.error('已经是第一张了！');
return false;
}
var num = self.ImgParam.index - 1;
self.path = self.paths[num- 1];
self.ImgParam.index = num;

}else{

<?php if($opentype=='current') { ?>

if(window.parent.dzzoffice && window.parent.dzzoffice.WindowThis && window.parent.dzzoffice.WindowThis.ImageDataParam && window.parent.dzzoffice.WindowThis.ImageDataParam.ismore){
if(this.ImgParam.index == this.ImgParam.total){
self.$message .error('已经是最后一张了！');
return false;
}
}else{
if(this.ImgParam.index == this.ImgParam.total){
self.$message .error('已经是最后一张了！');
// self.ImgParam.iswait = true;
// self.HtmlLoading = true;
return false;
}
}

<?php } else { ?>
if(this.ImgParam.index == this.ImgParam.total){
self.$message .error('已经是最后一张了！');
return false;
}
<?php } ?>
self.path = self.paths[this.ImgParam.index];
self.ImgParam.index = this.ImgParam.index + 1;
}
<?php if($opentype=='current') { ?>
if(window.parent.dzzoffice && window.parent.dzzoffice.WindowThis && window.parent.dzzoffice.WindowThis.ImagePageTurning){
window.parent.dzzoffice.WindowThis.ImagePageTurning(self.path);
}

<?php } else { } ?>

sessionStorage.setItem('selectindex',this.ImgParam.index-1);
this.GetData();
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
headerImgOperation(type){//图片快捷点击
var type = parseInt(type);
var self = this;
if(type==1){
var proportion = 1;
self.ImgParam.proportion = proportion;

// var img = $('.image-viewer__img');
var slider = document.querySelector('.el-slider');
this.ImgParam.slider = (slider.clientWidth/2)*proportion;
this.imageproportion();
}else if(type==2){
this.imageSet();
}else if(type==3){
var num = this.ImgParam.rotate + 90;
if(num>=360){
num=0;
}
this.ImgParam.rotate = num;
}else if(type==4){
var scaleX = this.ImgParam.scaleX;
if(scaleX == 0){
this.ImgParam.scaleX = -1;
}else{
this.ImgParam.scaleX = 0;
}
}else if(type==5){
var scaleY = this.ImgParam.scaleY;
if(scaleY == 0){
this.ImgParam.scaleY = -1;
}else{
this.ImgParam.scaleY = 0;
}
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
headergoBack(){
let div = window.parent.document.querySelector('.Details-Iframe');
if(div){
div.remove();
}
},
}
};
</script></el-header>
<el-main>
<div class="page-content" v-loading="HtmlLoading" style="display: flex;flex-direction: column;height: 100%;overflow: hidden;">
<div class="details-top" v-if="!HtmlLoading" style="padding:0;">
<div class="details-maincontainer">
<div class="floating-layer clearfix" :class="HideInformation?'HideInformation':''"  v-cloak><div class="picture-box el-container is-vertical">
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
<img
:src="imagesData.icondata"
class="image-viewer__img thumbnail" />
<img
@load="imageload"
:src="imagesData.originalimg?imagesData.originalimg:imagesData.icondata"
class="image-viewer__img max opacity" />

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
this.previewPosition();
},
},
methods:{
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
document.querySelector('.image-viewer__img').style.transform = str;
},
imageDrag(e){//图片移动
var self = this;
e.preventDefault();
var oDiv = document.getElementById('ImgScroll');
var oImg = document.querySelector('.image-viewer__img');
var wrap = oDiv.querySelector('.el-scrollbar__wrap');
e = e ? e : window.event;
oDiv.classList.add = 'activemove';
var lastClientX = e.clientX;
var lastClientY = e.clientY;

document.onmousemove = function(e){
e = e ? e : window.event;
var ClientX = e.clientX;
var ClientY = e.clientY;
console.log(ClientX,ClientY);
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
imageload(){
document.querySelector('.image-viewer__img.thumbnail').remove();
document.querySelector('.image-viewer__img.max').classList.remove('opacity');


// let img = document.querySelector('.image-viewer__img.max');
// if(img){
// 	img.classList.remove('opacity');
// }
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
previewClick(index){
let self = this;
if(this.previews.active == index || this.previews.data.length <= index || index <= -1)return false;
this.previews.active = index;
this.imagesData.originalimg = this.previews.data[index].lpath;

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
}
};
</script><div class="information-box">
<el-scrollbar class="page-component__scroll">
<div style="padding-right: 20px;">
<div class="title">
<template v-if="parseInt(imagesData.level)==1">
<el-image style="width: 25px; height: 25px;vertical-align: bottom;" src="dzz/pichome/image/grade/1.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(imagesData.level)==2">
<el-image style="width: 25px; height: 25px;vertical-align: bottom;" src="dzz/pichome/image/grade/2.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(imagesData.level)==3">
<el-image style="width: 25px; height: 25px;vertical-align: bottom;" src="dzz/pichome/image/grade/3.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(imagesData.level)==4">
<el-image style="width: 25px; height: 25px;vertical-align: bottom;" src="dzz/pichome/image/grade/4.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(imagesData.level)==5">
<el-image style="width: 25px; height: 25px;vertical-align: bottom;" src="dzz/pichome/image/grade/5.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<span v-cloak>{{imagesData.name}}.{{imagesData.ext}}</span>
</div>

<div class="operation clearfix" >
<el-button 
plain 
v-cloak 
size="large"
v-if="imagesData.download"
@click="rightDown"
style="width: 100%;">立即下载</el-button>
<el-tooltip 
v-if="parseInt(imagesData.showoriginal) && (imagesData.iniframe || imagesData.icondata || imagesData.originalimg) && imagesData.download" 
class="item" 
effect="dark" 
content="查看原图" 
placement="bottom">
<el-button plain circle icon="View" size="large" @click="rightView"></el-button>
</el-tooltip>

<el-tooltip v-if="imagesData.share" class="item" effect="dark" content="分享" placement="bottom">
<el-button plain @click="rightShare" size="large" v-if="imagesData.share" circle icon="Share"></el-button>
</el-tooltip>
<el-tooltip v-if="parseInt(imagesData.collection)" class="item" effect="dark" content="收藏" placement="bottom">
<el-button plain @click="rightCollection" size="large" v-if="parseInt(imagesData.collection)" circle icon="Star"></el-button>
</el-tooltip>
</div>

<div class="message">
<div class="thesis-wrap" v-if="imagesData.colors && imagesData.colors.length">
<el-text v-cloak truncated tag="b" class="tip-title" size="large" style="color: var(--el-text-color-primary);">
                        颜色</el-text>
<ul class="color clearfix" v-cloak>
<li class="color-list" v-for="citem in imagesData.colors">
<el-dropdown v-cloak trigger="click" @visible-change="rightShowPopoverColor(citem.val)" @command="rightCommandColor" placement="bottom">
<div style="width: 100%;">
<el-tooltip :content="'#'+citem.val" effect="light" placement="top" popper-class="color-top">
<div class="bg" :style="{background: '#'+citem.val}"></div>
</el-tooltip>
</div>
<template #dropdown>
<el-dropdown-menu class="el-popover-color">
<el-dropdown-item command="common" v-if="DocumentHref">搜索相似颜色的项目</el-dropdown-item>
<el-dropdown-item :divided="DocumentHref" :command="ColorPopver.base">复制&nbsp;{{ColorPopver.base}}</el-dropdown-item>
<el-dropdown-item :command="ColorPopver.rgb">复制&nbsp;{{ColorPopver.rgb}}</el-dropdown-item>
<el-dropdown-item :command="ColorPopver.rgba">复制&nbsp;{{ColorPopver.rgba}}</el-dropdown-item>
<el-dropdown-item :command="ColorPopver.hsl">复制&nbsp;{{ColorPopver.hsl}}</el-dropdown-item>
<el-dropdown-item divided :command="ColorPopver.hsv">复制&nbsp;{{ColorPopver.hsv}}</el-dropdown-item>
<el-dropdown-item :command="ColorPopver.cmyk">复制&nbsp;{{ColorPopver.cmyk}}</el-dropdown-item>
</el-dropdown-menu>
</template>

</el-dropdown>
</li>
</ul>
</div>

<div class="thesis-wrap" v-if="(imagesData.tag && imagesData.tag.length) || parseFloat(imagesData.edit)">
<div class="between">
<el-text v-cloak truncated tag="b" class="tip-title" size="large" style="color: var(--el-text-color-primary);">标签</el-text>

<tem_tag v-if="!HtmlLoading && parseFloat(imagesData.edit)" :appid="imagesData.appid" :dpath="imagesData.dpath" :value="imagesData.tag" :lang="{All_labels:'全部标签',search:'搜索'}" @change="RightTagChange"></tem_tag>
</div>
<div v-if="imagesData.tag" class="label clearfix" v-cloak>
<el-tag 
v-for="item in imagesData.tag" 
:closable="parseFloat(imagesData.edit)"  
size="large" 
effect="light" 
type="info" 
@click="rightClickTag(item.tid)"
@close.stop="RightFileTagDelete(item.tid)">{{item.tagname}} </el-tag>
</div>
</div>
<div class="thesis-wrap" v-if="parseInt(imagesData.edit)">
<el-text  truncated tag="b" class="tip-title" size="large" style="color: var(--el-text-color-primary);">
名称</el-text>
<el-input v-model="imagesData.name" @change="handleRightFieldChange('name')" type="text" placeholder="名称"   style="width: 100%;"></el-input>

</div>
<div class="thesis-wrap" v-if="imagesData.desc || parseInt(imagesData.edit)">
<el-text v-cloak truncated tag="b" class="tip-title" size="large" style="color: var(--el-text-color-primary);">
                        文案内容</el-text>
<template v-if="parseInt(imagesData.edit)">
<el-input v-model="imagesData.desc" @change="handleRightFieldChange('desc')" type="textarea" rows="4" placeholder="描述" :autosize="{ minRows: 2, maxRows: 20 }" style="width: 100%;"></el-input>
</template>
<template v-else>
<div v-if="imagesData.desc" class="notes" style="white-space: pre-wrap;">{{imagesData.desc}}</div>
</template>

</div>

<div class="thesis-wrap" v-if="imagesData.link || parseInt(imagesData.edit)">
<el-text v-cloak truncated tag="b" size="large" class="tip-title" style="color: var(--el-text-color-primary);">
                        链接</el-text>
<template v-if="parseInt(imagesData.edit)">
<el-input v-model="imagesData.link" @change="handleRightFieldChange('link')" type="text"  placeholder="链接"  style="width: 100%;"></el-input>
</template>
<template v-else-if="imagesData.link">
<p class="link">
<el-link :underline="false" :href="imagesData.link" truncated style="font-size: 12px;" target="_blank">{{imagesData.link}}</el-link>
<el-icon @click="rightcopyText(imagesData.link)"><Copy-Document /></el-icon>
</p>
</template>

</div>
<div class="thesis-wrap" v-if="imagesData.realfianllypath" v-cloak>
<el-text v-cloak truncated tag="b" size="large" class="tip-title" style="color: var(--el-text-color-primary);">
                        固定地址</el-text>
<p class="link">
<el-text v-cloak truncated size="small">{{imagesData.realfianllypath}}</el-text>
<el-icon @click="rightrealfianllypath(imagesData.realfianllypath)"><Copy-Document /></el-icon>
</p>
</div>
<div class="thesis-wrap" v-if="imagesData.foldernames && imagesData.foldernames.length">
<el-text v-cloak truncated tag="b" size="large" class="tip-title" style="color: var(--el-text-color-primary);">
                        分类</el-text>
<div class="label clearfix" style="padding: 0;" v-cloak>
<el-tag v-for="item in imagesData.foldernames" size="large" effect="light" type="info" @click="rightClickClass(item.key)">
{{item.val.fname}}</el-tag>
</div>
</div>

</div>
<div class="information">
<el-text v-cloak truncated tag="b" class="tip" size="large" style="color: var(--el-text-color-primary);">
                    基本信息</el-text>
<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">评分</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<div class="record" v-cloak>
<div class="el-rate el-rate--small">
<span class="el-rate__item" v-for="s in parseInt(imagesData.grade)" style="cursor: default;">
<el-icon class="el-rate__icon is-active"><Star-Filled></Star-Filled></el-icon>
</span>
<span class="el-rate__item" v-for="s in 5-parseInt(imagesData.grade)" style="cursor: default;">
<el-icon class="el-rate__icon"><Star></Star></el-icon>
</span>
</div>
</div>
</el-col>
</el-row>
<el-row type="flex" class="field">
<el-col :span="12">
<el-text v-cloak truncated size="small">上传者</el-text>
</el-col>
<el-col :span="12" style="text-align: right;">
<el-text size="small" style="color: var(--el-text-color-primary);">{{imagesData.username}}</el-text>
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
<Dzz-Collectdialog 
        :visible="ImageCollect.visible" 
        :rids="ImageCollect.rid"
@success="ImageCollectClose"
        @close="ImageCollectClose"></Dzz-Collectdialog>
</div>
<script type="text/javascript">
var rightMixin = {
data(){
return {
ImageCollect:{
visible:false,
rid:[],
},
}
},
methods:{
RightTagChange(data){
this.imagesData.tag = data.data;
},
async handleRightFieldChange(flag){
let param = {
flag:flag,
val:this.imagesData[flag],
appid:this.imagesData.appid,
path:this.imagesData.dpath
}
let {data: res} = await axios.post(MOD_URL+'&op=fileinterface&operation=save',param);

if(res.success){
this.imagesData[flag] = res.data[0][flag];
}else{
self.$message.error(res.data.msg);
}
},
rightShowPopoverColor(val) {
var rgb = this.rightColorHexToRgb('#' + val);
var hsl = this.rightColorRgbToHsl(rgb.r, rgb.g, rgb.b);
var cmyk = this.rightColorRgbToCmyk(rgb.r, rgb.g, rgb.b);
var hsv = this.rightColorRgbToHsv(rgb.r, rgb.g, rgb.b);
this.ColorPopver = {
base: '#' + val,
rgb: 'rgb(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ')',
rgba: 'rgba(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ', 1)',
hsl: hsl,
hsv: hsv,
cmyk: cmyk
};
},

async rightCommandColor(val){
var self = this;
if(val == 'common'){
if(!this.DocumentHref)return false;
<?php if($opentype=='current') { ?>
window.parent.location.href = this.DocumentHref+'&color=' + this.ColorPopver.base;
window.parent.location.reload()
<?php } else { ?>
window.location.href = this.DocumentHref+'&color=' + this.ColorPopver.base;
<?php } ?>
}else{
CopyTxt(this,val)
}
},
rightView(){
let url = '';
let self = this;
if(this.previews.data && this.previews.data.length && this.previews.active > 0){
url = this.previews.data[this.previews.active].realfianllypath;
}else{
if(this.imagesData.realfianllypath){
url = this.imagesData.realfianllypath;
}else if(this.imagesData.iniframe){
url = this.imagesData.iniframe;
}else if(this.imagesData.originalimg){
url = this.imagesData.originalimg;
}else{
url = this.imagesData.icondata;
}
}
window.open(url);
},
async rightShare() {
var self = this;
self.shareDialog.title=self.imagesData.name;
self.shareDialog.visible=true;
self.shareDialog.filepaths=[self.imagesData.rid];
self.shareDialog.stype=0;
self.shareDialog.sperm=self.imagesData.perm;
},
rightCollection(){
this.ImageCollect.rid = [this.imagesData.rid]
this.ImageCollect.visible = true;
},
ImageCollectClose(){//收藏关闭
                this.ImageCollect.visible = false;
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
async rightClickTag(tid){
var self = this;
if(!this.DocumentHref)return false;
<?php if($opentype=='current') { ?>
window.parent.location.href = this.DocumentHref+'&tag=' + tid;
window.parent.location.reload()
<?php } else { ?>
window.location.href = this.DocumentHref+'&tag=' + tid;
<?php } ?>
},
async RightFileTagDelete(tid){//标签删除
var self = this;
let data = JSON.parse(JSON.stringify(this.imagesData.tag));
let currIndex = this.imagesData.tag.findIndex(function(item){
return parseInt(item.tid) == parseInt(tid);
})
data.splice(currIndex,1);
let vals = [];
for(var n in data){
vals.push(data[n].tid);
}
let param = {
flag:'tag',
val:vals.join(','),
appid:self.imagesData.appid,
path:self.imagesData.dpath
}
let {data: res} = await axios.post(MOD_URL+'&op=fileinterface&operation=save',param);
if(res.success){
this.imagesData.tag = data;
}else{
self.$message.error(res.data.msg || '删除失败');
}
},
async rightClickClass(cid){
var self = this;
if(!this.DocumentHref)return false;
let fidname = sessionStorage.getItem('fidname');
if(!fidname){
fidname = 'fid';
}
<?php if($opentype=='current') { ?>
window.parent.location.href = this.DocumentHref+'&'+fidname+'=' + cid;
window.parent.location.reload()
<?php } else { ?>
window.location.href = this.DocumentHref+'&'+fidname+'=' + cid;
<?php } ?>

},
rightcopyText(val) {
CopyTxt(this, val);
},
rightrealfianllypath(val) {
CopyTxt(this, val);
},
rightColorHexToRgb(hex) {
var str = {
r: parseInt('0x' + hex.slice(1, 3)),
g: parseInt('0x' + hex.slice(3, 5)),
b: parseInt('0x' + hex.slice(5, 7))
};
return str;
},
rightColorRgbToHsl(r, g, b) {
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
rightColorRgbToHsv(R, G, B) {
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
rightColorRgbToCmyk(R, G, B) {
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
};
</script>
</div>
</div>
</div>
</div>
</el-main>
</el-container>
<!--分享对话框加载--><?php include template('shareAddDialog','./dzz/shares/template/')?></div>

<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch, computed, onBeforeUpdate } = Vue;
const dzzoffice_details = createApp({
el: '#dzzoffice',
data() {
return {
path:'',
HtmlLoading:true,
ColorPopver: {
base: '',
rgb: '',
rgba: '',
hsl: '',
hsv: '',
cmyk: ''
},
DocumentBack:true,
DocumentRefresh:1,
DocumentHref:'',
DocumentAdminId:'<?php echo $_G['adminid'];?>',
HideInformation: false,
IsFullScreen:false,
imagesData: {},
currentData:[],
paths:[],
selectindex:0,
ImgParam:{
slider:0,
proportion:0,
fproportion:0,
index:0,
LoadFirst:false,
scaleX:0,
scaleY:0,
rotate:0,
total:0,
iswait:false
},
imagesSize:{
width:0,
height:0,
show:false
},
GetParam:null,
DocumentThemeColor:'',//dark,
PostParam:null,
isadmin:'<?php echo $isadmin;?>',
previews:{
data:[],
transform:0,
active:0,
size:false
}
}
},
watch: {
path:{
handler(val){
if(val){
sessionStorage.setItem('detailpath',self.path);
}
window.location.hash = 'path='+val;

},
deep:true,
},

'ImgParam.proportion':function(val){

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
paths:{
handler(data){
if(data && data.length){
this.ImgParam.total = data.length;
// this.ImgParam.index = data.indexOf(this.path)+1;
}else{
this.ImgParam.total = 1;
// this.ImgParam.index = 1;
}
},
deep:true,
immediate:true
},
imagesData:{
handler(dasta){
var self = this;
self.$nextTick(function(){
if(!dasta.iniframe){
self.imageSet();
}
});
},
deep:true,
},
'ImgParam.iswait':{
handler(val){
<?php if($opentype=='current') { ?>
if(!val){
this.headerCarouselArrow('right');
}
<?php } ?>
},
deep:true
},
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true,
// immediate:true
}
},
mixins:[headerMixin,rightMixin,ImageMixin,ShareAddDialogMixin],
created() {
var self = this;
//主题颜色
let theme = localStorage.getItem('theme');

if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
axios.interceptors.response.use(function(response){
if(response.data && response.data.isuser && parseInt(response.data.loginstatus)==0){
self.LoginFormhash = response.data.hash;
self.LoginVisible = true;
return 'intercept';
}
return response;
});
let url = sessionStorage.getItem('href');
this.DocumentHref = url;

var arr = (location.hash || "").replace(/^\?/,'').split("&");
if(arr.length){
path=arr[0].replace("#","").split('=')[1];
this.path = path;
}
if(!this.path){
var storpath = sessionStorage.getItem('detailpath');
if(storpath){
this.path = storpath;
}
}
let paths = sessionStorage.getItem('imgs');
if(paths){
this.paths = paths.split(',');
}
this.ImgParam.index = parseInt(sessionStorage.getItem('selectindex'))+1;
<?php if($opentype=='current') { ?>
if(window.parent.dzzoffice && window.parent.dzzoffice.WindowThis && window.parent.dzzoffice.WindowThis.ImageDataParam){
var StoreImgdatas = JSON.parse(JSON.stringify(window.parent.dzzoffice.WindowThis.ImageDataParam.data));
for(var i in StoreImgdatas){
let data = StoreImgdatas[i];
this.currentData.push(data);
}
}
<?php } else { ?>

var imgparam = JSON.parse(sessionStorage.getItem('imgparam'));
this.GetParam = imgparam;

<?php } ?>	
if(this.path){
this.GetData();
}else{
self.$message.error('页面错误');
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
async GetData(){
var self = this;
// self.imagesData.icondata = '';
// self.imagesData.originalimg = '';
self.HtmlLoading = true;
if(self.DocumentRefresh == 1){
self.LoginFunc = 'refresh';
}else{
self.LoginFunc = self.GetData;
}
self.DocumentRefresh ++;
self.LoginParam = null;
if(self.PostParam){
self.PostParam();
}
var CancelToken = axios.CancelToken;

axios.post(MOD_URL+'&operation=fetch',{
path:self.path,
isadmin:self.isadmin
},{
cancelToken: new CancelToken(function executor(c) {
    self.PostParam = c;
})
}).then(function (res) {
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.error){
self.$confirm(json.error, '提示', {
closeOnPressEscape:false,
confirmButtonText: '确定',
showCancelButton:false,
showConfirmButton:parseInt(json.status)==2?false:true,
type: 'warning'
}).then(function(){
if(parseInt(json.status) == 2){
// window.location.href = MOD_URL;
}else if(parseInt(json.status) == 0){
sessionStorage.setItem('detailpath',self.path);
window.location.href = 'user.php?mod=login';
}
});          

return false;
}
var item = json.resourcesdata;
// if(item.opentype=='image' || item.opentype=='other'){
// 	item['icondata'] = (item['icondata']);
// 	item['realpath'] = (item['realpath']);
// 	item['originalimg'] = (item['originalimg']);
// }
document.title = item.name+'-'+json.sitename;
self.ImageCollect.rid = [item.rid];
self.previews.data = item.preview || [];
var colors = [];
if(item.colors){
for(var c in item.colors){
var cstr = {
key:c,
val:item.colors[c]
};
colors.push(cstr);
}
}
item.colors = colors;

var tags = [];
if(item.tag){
for(var t in item.tag){
var tstr = {
tid:t,
tagname:item.tag[t]
};
tags.push(tstr);
}
}
item.tag = tags;

item['level'] = parseInt(item.level);
var foldernames = [];
if(item.foldernames){
for(var f in item.foldernames){
var fstr = {
key:f,
val:item.foldernames[f]
};
foldernames.push(fstr);
}
}
item.foldernames = foldernames;
self.imagesData = item;
self.HtmlLoading = false;
var paths = sessionStorage.getItem('imgs');
if(paths){
paths = paths.split(',');
if(self.paths.length != paths.length){
self.paths = paths;
var imgparam = sessionStorage.getItem('imgparam');
self.GetParam = imgparam;
}

}
<?php if($opentype!='current') { ?>
if(window.opener){
window.opener.postMessage({
dpath: self.path,
}, window.location.origin);

}else{
if(self.GetParam && self.GetParam.ispage && (parseInt(self.ImgParam.total)-parseInt(self.ImgParam.index))<=5){
self.GetDatafilelist();
}
}
<?php } ?>
self.PostParam = null;	
self.$nextTick(function () {
self.previewSize()
});
}).catch(function (error) {
    console.log(error);
});
},
async GetDatafilelist(param1,param2){
var self = this;
if(self.GetParam && !self.GetParam.moreurl)return false;

var params = JSON.parse(JSON.stringify(self.GetParam));
delete params.ispage;
delete params.moreurl;
self.LoginFunc = self.GetDatafilelist;
self.LoginParam = null;
var res = await axios.post(self.GetParam.moreurl,params);
if(res == 'intercept'){
return false;
}
if(param2 != 'login' && parseInt(self.GetParam.page)){
self.GetParam.page += 1;
}
var json = res.data.data;
for(var i in json.data){
self.paths.push(json.data[i].dpath);
}
self.GetParam.ispage = json.next;
sessionStorage.setItem('imgparam',JSON.stringify(self.GetParam));
sessionStorage.setItem('imgs',self.paths.join(','));

},
},
mounted() {
var self = this;
if(document.body.clientWidth>992){

}else{
this.HideInformation = true;
}
window.onkeydown = function(event){ //event可以简写成 e
var code = event.keyCode
if(code == 37){//左边
self.headerCarouselArrow('left')
}else if(code == 39){//右边
self.headerCarouselArrow('right')
}
}

// $(document).on('click', '.copy-share-btn', function() {
// 	var txt = $(this).parent().siblings('.address').text()
// 	CopyTxt(self, txt);
// });


window.onresize = function(){
if(!document.getElementById('ImgScroll')) return ;
var h = document.getElementById('ImgScroll').clientHeight;
document.querySelector('#ImgScroll .el-scrollbar__view').style.lineHeight = h+'px';
self.previewSize();
}


//禁止鼠标右击
document.oncontextmenu = function() {
event.returnValue = false;
// alert('请不要右击');
return false;
};
//禁用开发者工具F12
// document.onkeydown = document.onkeyup = document.onkeypress = function(event) {
// 	let e = event || window.event || arguments.callee.caller.arguments[0];
// 	if (e && e.keyCode == 123) {
// 		e.returnValue = false;
// 		// alert('F12是不礼貌的');
// 		return false;
// 	}
// };
<?php if($opentype=='current') { ?>
window.addEventListener('message',function(event){

var data = event.data.data;
                if(!data) return;
var paths = [];
var currentData = [];
for(var i in data){
paths.push(data[i].dpath);
currentData.push(data[i]);
}
self.paths = paths;
self.currentData = currentData;
self.ImgParam.iswait = false;
self.HtmlLoading = false;
});
try{window.parent.document.querySelector('.Details-Iframe-wrapper').lastChild.style.opacity  = "1";}catch(e){}
<?php } else { ?>
window.onhashchange = function(){
if(self.DocumentBack){
var arr = (location.hash || "").replace(/^\?/,'').split("&");
if(arr.length){
path=arr[0].replace("#","").split('=')[1];
var index = self.paths.indexOf(path);
sessionStorage.setItem('selectindex',index);
}
document.location.reload();
return false;
}
self.DocumentBack = true;
}
<?php } ?>
// if(window.__canvasWM){
// 	window.__canvasWM({
// 		width:'300px',
// 		height:'220px',
// 		content: "<?php echo $_G['username'].' '.dgmdate($_G['timestamp'],'Y-m-d H:i')?>",
// 	});
// }
},

});
dzzoffice_details.use(ElementPlus, {
locale: <?php echo $_G['language_list'][$_G['language']]['elementflagCamel'];?>,
});
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice_details.component(key, component)
}
dzzoffice_details.component('comavatar', comavatar);
dzzoffice_details.component('tem_tag', tem_tag);
dzzoffice_details.component('international',international);
dzzoffice_details.use(DzzCollectdialog);
// 屏蔽警告信息
dzzoffice_details.config.warnHandler = function(){return null};
dzzoffice_details.mount('#dzzoffice');

</script>
</body></html>
