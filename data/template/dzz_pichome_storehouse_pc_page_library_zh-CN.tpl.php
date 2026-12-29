<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:9:{s:72:"D:\code\FilePress\/./dzz/pichome/template/storehouse/pc/page/library.htm";i:1798517689;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798516771;s:80:"D:\code\FilePress\/./core/template/default/common/container/pc/header_return.htm";i:1797991412;s:83:"D:\code\FilePress\/./dzz/pichome/template/storehouse/pc/components/library/main.htm";i:1798517689;s:86:"D:\code\FilePress\/./dzz/pichome/template/storehouse/pc/components/library/created.htm";i:1795747102;s:84:"D:\code\FilePress\/./dzz/pichome/template/storehouse/pc/components/library/grade.htm";i:1795747102;s:84:"D:\code\FilePress\/./dzz/pichome/template/storehouse/pc/components/library/right.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_pichome_storehouse_pc_page_library_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<link rel="stylesheet" href="dzz/pichome//template/storehouse/pc/assets/css/library.css?<?php echo VERHASH;?>">
<link rel="stylesheet" href="static/scss/default/index.css?<?php echo VERHASH;?>">
<link rel="stylesheet" href="static/css/filepress-media-mobile.css?v=1">
<script src="static/js/filepress-media-responsive.js?v=1" ></script>
<script type="text/javascript" src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_pichome_storehouse_pc_page_library_1a1273d25d084cc166ae2fdd8f86212e_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/OrguserSelect/index.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_pichome_storehouse_pc_page_library_381ccb7e0f87b60d9a9218b7d36b99e8_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/locale/index.js?<?php echo VERHASH;?>" ></script>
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
</script><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=4">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="dzzoffice" class="filepress-libraries">
<el-container class="page-main"><el-header class="page-header"  height="60px">
    <div class="h-left">
        <el-link :underline="false" href="<?php echo FilepressRoles::home();?>" style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon></el-link>
        <el-link :underline="false" href="<?php echo FilepressRoles::home();?>"  style="color:var(--el-text-color-primary);font-size:var(--el-font-size-large)"><?php echo $appname?$appname:lang('appname')?></el-link>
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
</el-header>
<el-main style="overflow: hidden;position: relative;padding: 0;">
<el-scrollbar>
<div class="page-container container" style="padding-top: 20px;">
<div class="admin-tabs-header">
<el-menu
:default-active="activeName"
mode="horizontal"
:ellipsis="ispc"
class="admin-tabs"
@select="handleTabsClick">
<el-menu-item index="list" style="width: 100px;font-size: 16px;">
列表
<el-text size="small" style="margin-left: 6px;">{{total0}}</el-text>
</el-menu-item>
<el-menu-item index="recycle" style="width: 100px;margin-left: 8px;font-size: 16px;">
回收站
<el-text size="small" style="margin-left: 6px;">{{total1}}</el-text>
</el-menu-item>
</el-menu>
<div class="admin-tabs-action">
<el-input
size="large"
placeholder="搜索"
style="width: 200px;margin-right: 10px;"
class="el-input__inner"
clearable
v-model="keyword"
@keyup.enter="handleSearch"
@clear="handleSearch"
@change="handleSearch"
>
</el-input>
<div class="admin-tabs-icon" v-if="ispc">
<el-icon :class="{'active':style=='icon'}" @click="changeStyle('icon')">
<svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6H8C6.89543 6 6 6.89543 6 8V18C6 19.1046 6.89543 20 8 20H18C19.1046 20 20 19.1046 20 18V8C20 6.89543 19.1046 6 18 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M18 28H8C6.89543 28 6 28.8954 6 30V40C6 41.1046 6.89543 42 8 42H18C19.1046 42 20 41.1046 20 40V30C20 28.8954 19.1046 28 18 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 6H30C28.8954 6 28 6.89543 28 8V18C28 19.1046 28.8954 20 30 20H40C41.1046 20 42 19.1046 42 18V8C42 6.89543 41.1046 6 40 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 28H30C28.8954 28 28 28.8954 28 30V40C28 41.1046 28.8954 42 30 42H40C41.1046 42 42 41.1046 42 40V30C42 28.8954 41.1046 28 40 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>
</el-icon>
<el-icon :class="{'active':style=='list'}" @click="changeStyle('list')">
<svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.94971 11.9497H39.9497" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.94971 23.9497H39.9497" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.94971 35.9497H39.9497" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
</el-icon>
</div>

<el-dropdown 
v-if="activeName == 'list'"
@command="TableAdd">
<el-button icon="CirclePlus" size="large" type="primary">新建</el-button>
<template #dropdown>
<el-dropdown-menu>
<el-dropdown-item command="3">
<img style="height:30px;vertical-align: middle;margin-right:10px;" src="dzz/pichome/image/library/pichome.png" /> PicHome 库
</el-dropdown-item>
<el-dropdown-item command="1">
<img style="height:30px;vertical-align: middle;margin-right:10px;" src="dzz/pichome/image/library/file.png" /> 普通目录
</el-dropdown-item>
<el-dropdown-item command="0">
<img style="height:30px;vertical-align: middle;margin-right:10px;" src="dzz/pichome/image/library/eagle.png" /> Eagle&nbsp;库
</el-dropdown-item>
<el-dropdown-item command="2">
<img style="height:30px;vertical-align: middle;margin-right:10px;" src="dzz/pichome/image/library/billfish.png" /> Billfish&nbsp;库
</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>
</div>
</div>
<div ><template v-if="!ispc">
<div class="library-mobile-list" v-loading="Table.loading">
<el-empty v-if="!Table.loading && !Table.data.length"></el-empty>
<article v-for="item in Table.data" :key="item.appid" class="library-mobile-item">
<a
class="library-mobile-entry"
:href="parseInt(item.isdelete)>0 ? null : '<?php echo MOD_URL;?>&op=library&do=filelist#appid='+item.appid">
<img :src="'dzz/pichome/image/library/'+({1:'file',2:'billfish',3:'pichome'}[parseInt(item.type)] || 'eagle')+'.png'" alt="">
<span class="library-mobile-copy">
<strong>{{item.appname}}</strong>
<small>文件数：{{item.filenum}}</small>
<el-text v-if="parseInt(item.state)==-1" size="small" type="warning">更新失败</el-text>
<el-text v-else-if="parseInt(item.state)==1" size="small" type="info">准备中</el-text>
<el-text v-else-if="parseInt(item.state)==2" size="small" type="info">导入中 {{item.donum}} / {{item.filenum}}</el-text>
<el-text v-else-if="parseInt(item.state)==3" size="small" type="info">校验中</el-text>
</span>
</a>
<el-dropdown v-if="parseInt(item.isdelete)==0" @command="TableMoreOpertion" trigger="click">
<el-button text circle icon="MoreFilled" title="操作" aria-label="操作"></el-button>
<template #dropdown>
<el-dropdown-menu>
<el-dropdown-item icon="Setting" :command="{item:item,type:'set'}">设置</el-dropdown-item>
<el-dropdown-item icon="Share" :command="{item:item,type:'share'}">分享</el-dropdown-item>
<el-dropdown-item icon="Position" :command="{item:item,type:'publish'}">发布</el-dropdown-item>
<template v-if="parseInt(item.connect)==1">
<el-dropdown-item icon="Refresh" :command="{item:item,type:'renew'}">更新</el-dropdown-item>
<el-dropdown-item icon="Refresh" :command="{item:item,type:'reload'}">校验更新</el-dropdown-item>
</template>
<el-dropdown-item icon="Delete" :command="{item:item,type:'delete'}">删除</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>
<template v-else>
<el-button text circle icon="RefreshRight" title="恢复" aria-label="恢复" @click="RecycleOperation('recovery',item.appid)"></el-button>
<el-button text circle type="danger" icon="Delete" title="彻底删除" aria-label="彻底删除" @click="RecycleOperation('delete',item.appid)"></el-button>
</template>
</article>
</div>
</template>
<template v-else-if="style=='icon'">
<ul class="wrap-content" v-loading="Table.loading">
<li 
v-for="item in Table.data"
class="piece" 
:class="{'piece-add':item.type == 'add'}"
:key="item.appid" 
:class="{'is-progress':parseInt(item.state)==1||parseInt(item.state)==2||parseInt(item.state)==3}" >
<el-card shadow="hover"> 
<template v-if="parseInt(item.state)==1||parseInt(item.state)==2||parseInt(item.state)==3">
<div class="progress">
<el-progress type="circle" :percentage="item.percent"></el-progress>



</div>
</template>
<a 
:href="item.url"
class="box-images" 
:style="{'--background-image-url': 'url('+(item.icon?item.icon:'<?php echo $_G['siteurl'];?>dzz/images/b.gif')+')'}">
<el-image v-if="item.icon" style="width: 100%; height: 100%;" :src="item.icon" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</a>
<div class="layer">
<div style="height: 96px;padding-top: 24px;">
<p class="name">
<template v-if="parseInt(item.type)==1">
<el-image
style="width: 22px; height: 22px;margin-right: 8px;"
src="dzz/pichome/image/library/file.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(item.type)==2">
<el-image
style="width: 22px; height: 22px;margin-right: 8px;"
src="dzz/pichome/image/library/billfish.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(item.type)==3">
<el-image
style="width: 22px; height: 22px;margin-right: 8px;"
src="dzz/pichome/image/library/pichome.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else>
<el-image
style="width: 22px; height: 22px;margin-right: 8px;"
src="dzz/pichome/image/library/eagle.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<el-text class="el-text--default" truncated style="font-size: 20px;font-weight: 700;
color: var(--el-text-color-primary);">{{item.appname}}</el-text>

</p>
<div>
<el-link 
class="link" 
type="primary" 
:href="item.url" 
target="_blank"
:underline="false"
><?php echo $_G['siteurl'];?>{{item.url}}</el-link>
</div>
</div>
<template v-if="item.isdelete>0">
<div class="operation">
<div
class="el-button edit el-button--info"
@click="RecycleOperation('recovery',item.appid)">
<span>恢复</span>
</div>
<div
class="el-button edit el-button--danger"
@click="RecycleOperation('delete',item.appid)">
<span>彻底删除</span>
</div>
</div>
</template>
<template v-else>
<div class="operation">
<a class="el-button el-button--success edit" :href="'<?php echo MOD_URL;?>&op=library&do=filelist#appid='+item.appid" target="_blank">
<span>编辑</span>
</a>
<el-popover
placement="top"
popper-class="qrcode-box"
:width="144"
:teleported="false"
data-container='body'
@before-enter="TableGeturlqrcode(item.appid)"
trigger="hover">
<div class="box" v-loading="!item.isqrcode">
<el-image draggable="false" v-if="item.qrcodeurl" :src="item.qrcodeurl" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<el-text tag="p" style="text-align: center;padding-top: 12px;">手机扫码 查看网站</el-text>
<div v-if="item.qrcodeurl" class="download" @click="TableDownQrcodeurl(item.qrcodeurl)">
<div style="text-align: center;">
<el-icon style="font-size: 22px;"><Download /></el-icon>
<el-text tag="p" style="width: 100%;">下载二维码</el-text>
</div>
</div>
</div>
<template #reference>
<el-button type="info" plain>
<el-icon style="font-size: 24px;" >
<svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M112 195.84A83.84 83.84 0 0 1 195.84 112h202.992a83.84 83.84 0 0 1 83.84 83.84v202.992a83.84 83.84 0 0 1-83.84 83.84H195.84A83.84 83.84 0 0 1 112 398.832V195.84zM195.84 176A19.84 19.84 0 0 0 176 195.84v202.992c0 10.96 8.88 19.84 19.84 19.84h202.992a19.84 19.84 0 0 0 19.84-19.84V195.84A19.84 19.84 0 0 0 398.832 176H195.84z m345.488 19.84A83.84 83.84 0 0 1 625.168 112H828.16A83.84 83.84 0 0 1 912 195.84v202.992a83.84 83.84 0 0 1-83.84 83.84H625.184a83.84 83.84 0 0 1-83.84-83.84V195.84z m83.84-19.84a19.84 19.84 0 0 0-19.84 19.84v202.992c0 10.96 8.88 19.84 19.84 19.84H828.16A19.84 19.84 0 0 0 848 398.832V195.84A19.84 19.84 0 0 0 828.16 176H625.184zM112 625.168a83.84 83.84 0 0 1 83.84-83.84h202.992a83.84 83.84 0 0 1 83.84 83.84V828.16A83.84 83.84 0 0 1 398.832 912H195.84A83.84 83.84 0 0 1 112 828.16V625.184z m83.84-19.84a19.84 19.84 0 0 0-19.84 19.84V828.16c0 10.944 8.88 19.824 19.84 19.824h202.992a19.84 19.84 0 0 0 19.84-19.84V625.184a19.84 19.84 0 0 0-19.84-19.84H195.84z m345.488-32a32 32 0 0 1 32-32h88.16a32 32 0 0 1 32 32v86.832h49.088v-86.832a32 32 0 0 1 32-32h95.84a32 32 0 0 1 0 64h-63.84v86.832a32 32 0 0 1-32 32h-113.072a32 32 0 0 1-32-32v-86.832h-24.16v92.592a32 32 0 1 1-64 0v-124.592z m329.088 54.256a32 32 0 0 1 32 32v53.184a32 32 0 0 1-64 0v-53.184a32 32 0 0 1 32-32z m-240.912 150.832a32 32 0 0 1 32-32h134.16a32 32 0 0 1 0 64h-102.16v29.92H838.4v-21.184a32 32 0 0 1 64 0v53.184a32 32 0 0 1-32 32H661.504a32 32 0 0 1-32-32v-93.92z m-56.16-12.832a32 32 0 0 1 32 32v74.752a32 32 0 1 1-64 0v-74.752a32 32 0 0 1 32-32z"></path></svg>
</el-icon>
</el-button>
</template>
</el-popover>
<!-- <el-button type="info" plain icon="share" @click="RightCopyUrl(item.url)" style="font-size: 24px;margin-left: 12px;"></el-button> -->
<el-button type="info" plain icon="Position" @click="handlePosition(item)" style="font-size: 24px;margin-left: 12px;"></el-button>
<el-dropdown 
:teleported="false"
placement="top-start"
style="margin-left: 12px;" 
@command="TableMoreOpertion">
<el-button type="info" plain icon="MoreFilled" style="font-size: 24px;"></el-button>
<template #dropdown>
<el-dropdown-menu>
<template v-if="parseInt(item.connect) == 1">
<el-dropdown-item icon="Refresh" :command="{item:item,type:'renew'}">更新</el-dropdown-item>
<el-dropdown-item icon="Refresh" :command="{item:item,type:'reload'}">校验更新</el-dropdown-item>
</template>
<el-dropdown-item icon="Setting" :command="{item:item,type:'set'}">设置</el-dropdown-item>
<el-dropdown-item icon="Delete" :command="{item:item,type:'delete'}">删除</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>

</div>
</template>
</div>
</el-card>
</li>
</ul>
</template>
<template v-else>
<div class="filepress-library-table" style="padding: 0px 20px 16px;background: var(--el-bg-color);border: var(--el-border);border-radius: 12px;" v-loading="Table.loading">
<el-table :data="Table.data" style="width: 100%">
<el-table-column prop="appname" label="名称">
<template #default="scope">
<div style="min-width:250px">
<template v-if="parseInt(scope.row.type)==1">
<el-image
style="width: 22px; height: 22px;margin-right: 8px;vertical-align: bottom;display:inline-block"
src="dzz/pichome/image/library/file.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(scope.row.type)==2">
<el-image
style="width: 22px; height: 22px;margin-right: 8px;vertical-align: bottom;display:inline-block"
src="dzz/pichome/image/library/billfish.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(scope.row.type)==3">
<el-image
style="width: 22px; height: 22px;margin-right: 8px;vertical-align: bottom;display:inline-block"
src="dzz/pichome/image/library/pichome.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else>
<el-image
style="width: 22px; height: 22px;margin-right: 8px;vertical-align: bottom;display:inline-block"
src="dzz/pichome/image/library/eagle.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<el-link :href="'<?php echo MOD_URL;?>&op=library&do=filelist#appid='+scope.row.appid" :underline="false" plain class="el-text--default"  @click="TableMoreOpertion({item:scope.row,type:'edit'})">{{scope.row.appname}}</el-link>
</div>
</template>

</el-table-column>
<el-table-column prop="filenum" label="文件数" width="180" align="center">
<template #default="scope">
<template v-if="scope.row.state!='2' && scope.row.state!='3'">
<el-text  size="small" title="导入数">{{scope.row.filenum}}</el-text>
</template>
<template v-else>
<el-text size="small" title="导入数">{{scope.row.donum}}</el-text>
<el-text size="small" type="info"> / </el-text>
<el-text size="small" title="文件数">{{scope.row.filenum}}</el-text>
</template>
</template>
</el-table-column>

<el-table-column prop="state" label="状态" width="100" align="center">
<!-- // -1更新失败,0未导入,1准备中,2导入中,3校验中,4完成 -->
<template #default="scope">
<template v-if="parseInt(scope.row.state)==-1">
<el-text size="small" type="warning">更新失败</el-text>
</template>
<template v-else-if="parseInt(scope.row.state)==0 ">
<el-text v-if="scope.row.type=='3'" size="small" type="info">---</el-text>
<el-text v-else size="small" >未导入</el-text>
</template>

<template v-else-if="parseInt(scope.row.state)==1">
<el-text size="small" type="info">准备中</el-text>
</template>
<template v-else-if="parseInt(scope.row.state)==2">
<el-text size="small" type="info">导入中</el-text>
</template>
<template v-else-if=" parseInt(scope.row.state)==3">
<el-text size="small" type="info">校验中</el-text>
</template>
<template v-else-if="parseInt(scope.row.state)==4">
<el-text size="small" type="success">已完成</el-text>
</template>
</template>
</el-table-column>
<el-table-column label="操作" width="360" align="center">
  <template #default="scope">
  <template v-if="parseInt(scope.row.isdelete)==0">

<div style="width: 100%;text-align: right;">
<el-dropdown 
style="margin-right: 12px;"  
@command="TableMoreOpertion" 
v-if="parseInt(scope.row.connect) == 1"
:disabled="parseInt(scope.row.state)==1 || parseInt(scope.row.state)==2 || parseInt(scope.row.state)==3">
<el-button plain :disabled="parseInt(scope.row.state)==1 || parseInt(scope.row.state)==2 || parseInt(scope.row.state)==3">
<el-icon :class="{'el-icon-loading':parseInt(scope.row.state)==2 || parseInt(scope.row.state)==3}">
<svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M42 8V24" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 24L6 40" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M42 24C42 14.0589 33.9411 6 24 6C18.9145 6 14.3216 8.10896 11.0481 11.5M6 24C6 33.9411 14.0589 42 24 42C28.8556 42 33.2622 40.0774 36.5 36.9519" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
</el-icon>
<el-icon style="margin-left: 6px;"><Caret-Bottom></Caret-Bottom></el-icon>
</el-button>
<template #dropdown>
<el-dropdown-menu>
<el-dropdown-item icon="Refresh" :command="{item:scope.row,type:'renew'}">更新</el-dropdown-item>
<el-dropdown-item icon="Refresh" :command="{item:scope.row,type:'reload'}">校验更新</el-dropdown-item>
</el-dropdown-menu>
</template>
</el-dropdown>


<el-tooltip content="分享" placement="top">
<el-button plain @click="RightCopyUrl(scope.row.url)">
<el-icon><Share /></el-icon>
</el-button>
</el-tooltip>
<el-tooltip content="发布" placement="top">
<el-button plain icon="Position" @click="handlePosition(scope.row)" ></el-button>
</el-tooltip>
<!--<el-tooltip content="编辑" placement="top">
<el-button plain  @click="TableMoreOpertion({item:scope.row,type:'edit'})">
<el-icon><Edit-Pen /></el-icon>
</el-button>
</el-tooltip>-->
<el-tooltip content="设置" placement="top">
<el-button plain  @click="TableMoreOpertion({item:scope.row,type:'set'})">
<el-icon><Setting /></el-icon>
</el-button>
</el-tooltip>
<el-tooltip content="删除" placement="top">
<el-button type="danger" plain  @click="TableMoreOpertion({item:scope.row,type:'delete'})">
<el-icon><Delete /></el-icon>
</el-button>
</el-tooltip>
</div>
  </template>
  <template v-else>
  <div style="width: 100%;text-align: right;">
  <el-tooltip content="恢复" placement="top">
  <el-button plain @click="RecycleOperation('recovery',scope.row.appid)">
  <el-icon><Refresh-Right /></el-icon>
  </el-button>
  </el-tooltip>
  <el-tooltip content="删除" placement="top">
  <el-button plain type="danger"  @click="RecycleOperation('delete',scope.row.appid)">
  <el-icon><Delete /></el-icon>
  </el-button>
  </el-tooltip>
  </div>
  </template>
  </template>
</el-table-column>
</el-table>
</div>

</template>


<script>
// -1更新失败,0未导入,1准备中,2导入中,3校验中,4完成
    const MainMixin = {
        data(){
            return{
drawer2:false,
                Table:{
data:[],
loading:true,
getinfonumNum:0,
GetFetachNum:0,
GetFetachAppids:[],
},
style:'icon'
            }
        },
        methods:{
handlePosition(data){//发布
window.open('index.php?mod=publish&op=choose&ptype=3&value='+data.appid)
},
            TableMoreOpertion(data){//库操作
                const self = this;
                switch(data.type){
                    case 'renew'://更新
                    case 'reload'://校验更新
                        self.TableRefresh(data.item,data.type);
                    break;
                    case 'set'://设置
this.SettingDialog.Visible = true;
this.SettingForm.appname = data.item.appname;
this.SettingForm.appid = data.item.appid;
                    break;
case 'share':
this.RightCopyUrl(data.item.url);
break;
case 'publish':
this.handlePosition(data.item);
break;
case 'edit'://编辑
window.location.href = MOD_URL+'&op=library&do=filelist#appid='+data.item.appid;
                    break;
                    case 'grade'://密钥
this.GradeDialogShow(data.item);
                    break;
                    case 'delete'://删除
                        this.TableDelete(data.item.appid)
                    break;
                }
            },
TableDownQrcodeurl(url){
let a = document.createElement('a')
a.href = url;
a.download = '二维码'
a.click()
},
//获取二维码
async TableGeturlqrcode(appid,type){
const self = this;
let curr = '';
if(type){
this.SettingQrcode.isqrcode = false;
this.SettingQrcode.qrcodeurl = '';
}else{
curr = this.Table.data.find((current) => {
return current.appid == appid;
});
if(curr && curr.isqrcode){
return false;
}
}
var {data: res} = await axios.post(MOD_URL+'&op=library&operation=geturlqrcode',{
appid:appid
});
if(res.success){
if(type){
this.SettingQrcode.isqrcode = true;
this.SettingQrcode.qrcodeurl = res.qrcode;
}else{
curr.isqrcode = true;
curr.qrcodeurl = res.qrcode;
}

}else{
self.$message.error(res.msg || '二维码获取失败');
}

},


async TableDelete(appid,index){//删除库
                var self = this;
                self.$messageBox.confirm('确定删除到回收站？', '提示', {
                    confirmButtonText: '确定',
                    cancelButtonText: '取消',
                    type: 'warning',
                    icon:'QuestionFilled'
                }).then(async function(){
                    var res = await axios.post(MOD_URL+'&op=library&operation=dellibrary',{
                        appid:appid
                    });
                    if(res == 'intercept'){
                        return false;
                    }
                    var data = res.data;
                    if(data.success){
                        self.$message({
                            type:'success',
                            message:'删除成功'
                        });
                        index = self.Table.data.findIndex((current) => {
                            return current.appid == appid;
                        });
                        if(self.Table.GetFetachAppids.indexOf(appid)>-1){
                            self.Table.GetFetachAppids.splice(self.Table.GetFetachAppids.indexOf(appid),1);
                        }
                        self.Table.data.splice(index,1);
self.total1++;
self.total0--;
                    }else{
                        self.$message.error('删除失败');
                    }
                }).catch(function(){});



},
async TableGetData(){//获取数据
var self = this;
                self.Table.loading = true;//获取中
var {data: res} = await axios.post(MOD_URL+'&op=library&operation=getdata',{
isdelete:self.activeName=='list'?0:1,
keyword:self.keyword,
page:self.pageset.page,
perpage:self.pageset.perpage
});
if(res == 'intercept'){
return false;
}

if(res.success) {
self.pageset.total=parseInt(res.total);
let arr = [];
for (let i in res.data) {
res.data[i]['icon'] = '';
res.data[i]['isqrcode'] = false;
res.data[i]['qrcodeurl'] = '';
arr.push(res.data[i]);
}
self.Table.data = arr;//添加数据
self.Table.loading = false;//获取完成
for (var i in self.Table.data) {//在更新的需要继续更新
if (parseInt(self.Table.data[i].state) == 1 || parseInt(self.Table.data[i].state) == -1 || parseInt(self.Table.data[i].state) == 2 || parseInt(self.Table.data[i].state) == 3) {
if (self.Table.GetFetachAppids.indexOf(self.Table.data[i].appid) < 0) {
self.Table.GetFetachAppids.push(self.Table.data[i].appid);
}
}
}

if (self.Table.GetFetachNum == 0) {
self.TableRefreshLoading();//执行更新队列
}
self.TableGeVappico();//获取图片
}
// self.TableDataForEach();//执行缩略图队列
},
async TableGeVappico(){//获取库图片
var self = this;
let isdelete = 1;
if(self.activeName == 'list'){
isdelete = 0;
}
if(self.style=='list') return false;
let vappids = [];
for (let index = 0; index < self.Table.data.length; index++) {
if(self.Table.data[index]){
vappids.push(self.Table.data[index]['appid']);
}
}
const {data: res} = await axios.post(MOD_URL+'&op=library&operation=getvappico',{
appids:vappids,
});
if(res.success){
for (let index in res.data) {
const element = res.data[index];
let curr = self.Table.data.find(function(current){
return current.appid == element.appid;
});
if(curr){
curr['icon'] = element.icon;
}
}
}

},
TableDataForEach(){//缩略图队列
var self = this;
var isInterval = false;

// for(var i in self.Table.data){
// 	var item = self.Table.data[i];
// 	if(parseInt(item.state) == 4 && parseInt(item.type) == 1 && parseInt(item.getinfo) == 1 && parseInt(item.getinfonum)<parseInt(item.filenum)){
// 		isInterval = true;
// 		break;
// 	}
// }
if(self.Table.getinfonumNum == 0){
self.Tablegetinfonumtime();
}
},
Tablegetinfonumtime(){//获取缩略图
var self = this;
self.Table.getinfonumNum = 1;
setTimeout(async function(){
var res = await axios.post(MOD_URL+'&op=library&operation=getinfonum');
if(res == 'intercept'){
return false;
}
var data = res.data;

var status = true;
for(var i in self.Table.data){
for(var a in data.data){
if(self.Table.data[i].appid == a){
if(parseInt(data.data[a])>0){
self.Table.data[i].getinfonum = data.data[a];
}else{
self.Table.data[i].getinfonum = 0;
}
}
}
}
for(var x in self.Table.data){
var breal = false;
for(var t in data.data){
if(self.Table.data[x].appid == t){
if(parseInt(self.Table.data[x].filenum) != parseInt(data.data[t])){
status = false;
breal = true;
break;
}
}
}
if(breal){
break;
}
}
if(!status){
self.Tablegetinfonumtime();
}else{
self.Table.getinfonumNum = 0;
}
},5000);

},
async TableRefresh(data,type){//更新提交
const self = this;
let status = parseInt(data.state);//当前状态
if(status == 0 || status == 4 || status == -1){
var param = {
appid:data.appid,
};
if(type == 'reload'){//校验更新
param['force'] = 1;
}
data.state = 1;//准备中...
const {data: res} = await axios.post('misc.php?mod=initexport',param);
                    if(res.success){
                        data.percent = 0;//加载数量
if(self.Table.GetFetachAppids.indexOf(data.appid)<0){
self.Table.GetFetachAppids.push(data.appid);
}
if(self.Table.GetFetachNum == 0){
self.TableRefreshLoading();//执行更新队列
}
                    }else{
                        data = status;//返回原先状态
self.$notify.error({//错误提示
title: '错误',
message: res.error || '操作失败'
});

                    }
}
},
TableRefreshLoading(){//更新队列
const self = this;
self.Table.GetFetachNum++;
if(!self.Table.GetFetachAppids.length){
self.Table.GetFetachNum = 0;
return false;
}
setTimeout(async function(){
if(!self.Table.GetFetachAppids.length){
self.Table.GetFetachNum = 0;
return false;
}
let res = await axios.post(MOD_URL+'&op=library&operation=getexportstatus',{
appids:self.Table.GetFetachAppids.join(',')
});
if(res == 'intercept'){
return false;
}
let json = res.data;
for(let i in json.data){
let item = json.data[i];
let xtem = self.Table.data.find((current) => {
return current.appid == item.appid;
});
if(xtem){
if(parseInt(item.state)==4){//完成
xtem.filenum = item.filenum;
xtem.donum = item.donum;
xtem.percent = 100;

if(self.Table.GetFetachAppids.indexOf(xtem.appid)>-1){
self.Table.GetFetachAppids.splice(self.Table.GetFetachAppids.indexOf(xtem.appid),1);
}
self.$message({
type:'success',
message:xtem.appname+'更新成功'
});
setTimeout(function(){
xtem.state = parseInt(item.state);
},800)
}else if(parseInt(item.state)==-1){//更新失败
xtem.state = parseInt(item.state);
if(self.Table.GetFetachAppids.indexOf(xtem.appid)>-1){
self.Table.GetFetachAppids.splice(self.Table.GetFetachAppids.indexOf(xtem.appid),1);
}
self.$message.error(xtem.appname+'更新失败');
}else{//2导入中，3校验中
if(parseInt(item.state) != xtem.state){
xtem.percent = 100;
}
xtem.filenum = item.filenum;
xtem.donum = item.donum;
xtem.percent = parseInt(item.percent);
xtem.state = parseInt(item.state);
if(parseInt(item.state)==0){
if(self.Table.GetFetachAppids.indexOf(xtem.appid)>-1){
self.Table.GetFetachAppids.splice(self.Table.GetFetachAppids.indexOf(xtem.appid),1);
}
self.$message.error(xtem.appname+'更新中断，请刷新重试');
}
}
break;
}
}
self.$nextTick(function(){
self.TableRefreshLoading();
});
},2000);
},
        },
        mounted(){

        }
    }
</script>
</div>
<div class="pageContainer" v-if="pageset.total>pageset.perpage" style="padding:20px 0 10px 0;display:flex;justify-content: center">
<el-pagination
large
background
@size-change="handleSizeChange"
@current-change="handleCurrentChange"
:current-page="pageset.page"
:page-sizes="pageset.pagesizes"
:page-size="pageset.perpage"
:layout="ispc ? 'total, sizes, prev, pager, next' : 'prev, pager, next'"
:pager-count="ispc ? 7 : 5"
:total="pageset.total">
</el-pagination>
</div>
                </div>
</el-scrollbar>
</el-main>
</el-container>
<!-- 创建文件 --><el-dialog
title="选择目录"
:close-on-click-modal="false"
v-model="Catalogue.dialogVisible"
@open="cataloguedialogOpen">
<div style="padding-bottom:16px">
<span style="color: var(--header-text);padding-right: 12px;">库类型：</span>
<el-radio-group v-model="Catalogue.type" :disabled="Catalogue.dialogtype=='add'?false:true" @change="catalogTypeChange">
<el-radio label="3">PicHome 库</el-radio>
<el-radio label="0">Eagle 库</el-radio>
<el-radio label="2">Billfish 库</el-radio>
<el-radio label="1">普通目录</el-radio>
</el-radio-group>
</div>
<template v-if="parseInt(Catalogue.type)==3">
<el-form label-width="auto" :model="Catalogue" ref="catalogueFormSearch">
<el-form-item label="库名称:" prop="search" :rules="[{ required: true, message: '库名称不能为空'}]">
<el-input v-model="Catalogue.search" placeholder="请输入"></el-input>
</el-form-item>
</el-form>
</template>
<template v-else>
<div style="padding-bottom:16px">
<el-input placeholder="输入快捷路径" clearable v-model="Catalogue.search" @input="cataloguesearch" class="input-with-select">
<template #append>
<el-select class="auto-scroll" v-model="Catalogue.select" placeholder="快捷路径" clearable style="width: 120px;" @change="catalogueselect">
<template v-for="(item,index) in Catalogue.selectData">
<template v-if="item.type == 1">
<el-option label="站点Library目录" :value="index" :key="index"></el-option>
</template>
<template v-else>
<el-option :label="item.path" :value="index" :key="index"></el-option>
</template>
</template>

</el-select>
</template>

</el-input>
</div>
<div style="color: var(--header-text);">路径选择：</div>
<el-scrollbar class="page-component__scroll h350">
<div style="padding-left: 16px;">
<el-tree
class="border"
highlight-current 
:load="CatalogueLoadNodeTree" 
lazy 
node-key="id"
ref="tree_catalogue"
accordion
@current-change="CatalogueTreeCurrentChange">
                    <template #default="{ node, data }">
                        <span class="custom-tree-node">
                            <span>
                                <i class="ri-folder-2-line"></i><span style="margin-left: 6px;">{{ node.label }}</span>
                            </span>              
                        </span>
                    </template>

</el-tree>
</div>
</el-scrollbar>
<div style="color: var(--header-text);padding-top: 16px;">已选择路径：{{Catalogue.showVal}}</div>
</template>
<template #footer>
        <span class="dialog-footer">
            <el-button @click="Catalogue.dialogVisible = false">取消</el-button>
            <el-button type="primary" @click="CatalogueSubmit">确定</el-button>
        </span>
    </template>

</el-dialog>
<script type="text/javascript">
var CreatedMixin = {
data(){
return {
Catalogue:{
appid:'',
dialogtype:'',
search:'',
defaultsearch:'',
searchStatus:false,
select:'',
type:'3',
parentresolve:'',
parentnode:'',
selectData:[],
nodeId:0,
parent:[],
dialogVisible:false,
defaultVal:[],
showVal:'',
charset:'utf8',
force:0,
gettype:null
},
}
},
methods:{
catalogTypeChange(val){
this.Catalogue.search = '';
},
cataloguedialogOpen(){
if(this.Catalogue.dialogtype == 'setting'){
return false;
}
var dzzroot = '<?php echo $dzzroot;?>';
var defaultVal = [];
var showVal = '';
if(dzzroot){
var str = dzzroot+'library';
defaultVal = str.split('/');
showVal = defaultVal.join('/');
}

this.Catalogue.search = '';
this.Catalogue.defaultsearch = '';
this.Catalogue.searchStatus = '';
this.Catalogue.select = '';
// this.Catalogue.type = '3';
this.Catalogue.nodeId = 0;
this.Catalogue.parent = [];
this.Catalogue.showVal = '';
this.Catalogue.charset = 'utf8';
this.Catalogue.force = 0;
this.Catalogue.gettype = 1;
// if(this.Catalogue.parentnode){
// 	this.Catalogue.parentnode.childNodes = [];

// 	this.CatalogueLoadNodeTree(this.Catalogue.parentnode,this.Catalogue.parentresolve);
// }
this.Catalogue.parentnode.childNodes = [];
this.GetCatalogueSelect();
},
cataloguesearch:debounce(function(val){//输入
var self = this;
self.Catalogue.select = '';
if(val){
self.Catalogue.searchStatus = true;
}else{ 
for(var i in self.Catalogue.selectData){
if(self.Catalogue.selectData[i].type == 1){
self.Catalogue.charset = self.Catalogue.selectData[i].charset;
}
}
self.Catalogue.searchStatus = false;
}
this.Catalogue.defaultsearch = val;
self.Catalogue.parentnode.childNodes = []
this.CatalogueLoadNodeTree(self.Catalogue.parentnode,self.Catalogue.parentresolve);
},800),
async CatalogueLoadNodeTree(node, resolve){
var self = this;
var param = {};
var fparam = '';
if(self.Catalogue.searchStatus){
if(node.level > 0){
if(node.level > 1){
self.Catalogue.parent = [];
this.GetTreeParens(node.parent);
var oparam = self.Catalogue.parent.reverse();
fparam = oparam.join('/');
fparam += '/'+node.data.label;
param['path'] = self.Catalogue.defaultsearch+'/'+fparam;

}else{
param['path'] = self.Catalogue.defaultsearch+'/'+node.data.label;
}

}else{
param['path'] = self.Catalogue.search;
}
if(self.Catalogue.gettype){
param['gettype'] = self.Catalogue.gettype;
}
}else{
if(node.level > 0){
if(node.level > 1){
self.Catalogue.parent = [];
this.GetTreeParens(node.parent);
var oparam = self.Catalogue.parent.reverse();
fparam = oparam.join('/');
fparam += '/'+node.data.label;
param['path'] = self.Catalogue.defaultVal.join('/')+'/'+fparam;

}else{
param['path'] = self.Catalogue.defaultVal.join('/')+'/'+node.data.label;

}
if(self.Catalogue.gettype){
param['gettype'] = self.Catalogue.gettype;
}
}else{
// param['path'] = self.Catalogue.defaultVal.join('/');
self.Catalogue.showVal = self.Catalogue.defaultVal.join('/');
}

}

if(node.level == 0){
self.Catalogue.parentresolve = resolve;
self.Catalogue.parentnode = node;
}else{
param['charset'] = node.data && node.data.charset?node.data.charset:'';
}
var res = await axios.post(MOD_URL+'&op=library&operation=getpath',param);
if(res == 'intercept'){
return false;
}
var data = res.data;
var fdata = [];
for(var i in data.data){
self.Catalogue.nodeId++;
var item  = data.data[i];
fdata.push({
label:item.path,
id:self.Catalogue.nodeId,
charset:item.charset
});
}
if(self.Catalogue.searchStatus){
resolve(fdata);
if(fdata.length){
self.Catalogue.showVal = self.Catalogue.search;
}
}else{
resolve(fdata);
}

},
GetTreeParens(node){
var self = this;
var data = self.$refs.tree_catalogue.getNode(node);
self.Catalogue.parent.push(data.data.label);
if(node.level > 1){
self.GetTreeParens(node.parent);
}
},
CatalogueTreeCurrentChange(data,node){
var self = this;
self.Catalogue.parent = [];
var path = '';
if(node.level>1){
self.GetTreeParens(node.parent);
var oparam = self.Catalogue.parent.reverse();
var fparam = oparam.join('/');
path = fparam+'/'+data.label;
}else{
path = data.label;
}
if(self.Catalogue.defaultsearch){
self.Catalogue.searchStatus = true;
this.Catalogue.showVal = self.Catalogue.defaultsearch+'/'+path;
this.Catalogue.search = self.Catalogue.defaultsearch+'/'+path;
}else{
self.Catalogue.showVal = self.Catalogue.defaultVal.join('/')+'/'+path;
// self.Catalogue.showVal = path;
self.Catalogue.searchStatus = false;
}
this.Catalogue.charset = data.charset;
},
async CatalogueSubmit(){
var self = this;
var url = MOD_URL+'&op=library&operation=addlibrary';
if(parseInt(this.Catalogue.type) == 3){
self.$refs.catalogueFormSearch.validate(function(valid){
if (valid) {

var param = {
appname:self.Catalogue.search,
type:self.Catalogue.type,
}
self.CatalogueSubmitPost(url,param);
} else {
// console.log('error submit!!');
return false;
}

});
}else{

if(!self.Catalogue.showVal){
self.$message.error('请选择路径');
return false;
}

if(this.Catalogue.dialogtype == 'setting'){
url = MOD_URL+'&op=library&operation=changePath';
var param = {
appid:self.Catalogue.appid,
path:self.Catalogue.showVal,
type:self.Catalogue.type,
gettype:self.Catalogue.gettype,
charset:self.Catalogue.charset
}
}else{
var param = {
path:self.Catalogue.showVal,
type:self.Catalogue.type,
gettype:self.Catalogue.gettype,
charset:self.Catalogue.charset
}
}

if(self.Catalogue.type == 1 && self.Catalogue.force){
param['force'] = 1;
}
self.CatalogueSubmitPost(url,param);
}

},
async CatalogueSubmitPost(url,param){
var self = this;
var res = await axios.post(url,param);
if(res == 'intercept'){
return false;
}
var data = res.data;
if(data.tips){
self.$message.error(data.tips);
return false;
}
if(data.error){
self.$message.error(data.error);
}else{
if(self.Catalogue.dialogtype == 'setting'){
// for(var a in self.tableData){
// 	if(self.tableData[a].appid == param.appid){
// 		self.tableData[a].path = param.path;
// 	}
// }
// self.$message({
// 	message: '修改成功',
// 	type: 'success'
// });
window.location.reload();
}else{
self.$message({
message: '添加成功',
type: 'success'
});
var fdata = data.data;
fdata['state'] = 0;
fdata['isdelete'] = 0;
fdata['filenum'] = 0;
fdata['percent'] = 0;
fdata['connect'] = parseInt(self.Catalogue.type) == 3?4:1;
fdata['type'] = self.Catalogue.type;
fdata['getinfonum'] = 0;
self.Table.data.unshift(fdata);
}

self.Catalogue.dialogVisible = false;
}
},
async GetCatalogueSelect(){
var self = this;
var res = await axios.post(MOD_URL+'&op=library&operation=getpath',{gettype:1});
if(res == 'intercept'){
return false;
}
var data = res.data;
var fdata = data.data;
self.Catalogue.selectData = [];
for(var i in fdata){
if(fdata[i].type==1){
var path = fdata[i].path.split('\\');
self.Catalogue.defaultVal = path;
self.Catalogue.gettype = fdata[i].type;
var str = {
path:path.join('/'),
charset:fdata[i].charset,
type:fdata[i].type,
}
}else{
var str = {
path:fdata[i].path,
charset:fdata[i].charset,
type:fdata[i].type,
}
}
self.Catalogue.selectData.push(str);
}

},
catalogueselect(val){
var self = this;
var path = '';
self.Catalogue.gettype = null;
if(self.Catalogue.selectData[val]){
self.Catalogue.searchStatus = true;
var item = self.Catalogue.selectData[val];
path = item.path;
self.Catalogue.charset = item.charset;
self.Catalogue.gettype = item.type;
}else{
for(var i in self.Catalogue.selectData){
if(self.Catalogue.selectData[i].type==1){
self.Catalogue.charset = self.Catalogue.selectData[i].charset;
self.Catalogue.gettype = self.Catalogue.selectData[i].type;
}
}
self.Catalogue.searchStatus = false;
}

this.Catalogue.defaultsearch = path;
self.Catalogue.search = path;
self.Catalogue.parentnode.childNodes = [];
this.CatalogueLoadNodeTree(self.Catalogue.parentnode,self.Catalogue.parentresolve);
},
}
}
</script><!-- 文件密级 --><el-dialog
:title="Grade.title+'文件密级'"
v-model="Grade.dialogVisible"
:close-on-click-modal="false">
<el-table
v-if="Grade.dialogVisible"
:ref="'grade_'+Grade.appid"
class="grade-table"
style="width: 100%"
:data="Grade.tableData"
row-key="fid"
lazy
:load="GradeloadData"
:tree-props="{children: 'children', hasChildren: 'hasChildren'}">
<el-table-column prop="fname" label="目录"></el-table-column>
<el-table-column prop="perm" label="密级" width="100" align="center">
<template #default="scope">
<template v-if="parseInt(scope.row.perm)==0">
<el-image style="width: 25px; height: 25px;" src="dzz/pichome/image/grade/0.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(scope.row.perm)==1">
<el-image style="width: 25px; height: 25px;" src="dzz/pichome/image/grade/1.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(scope.row.perm)==2">
<el-image style="width: 25px; height: 25px;" src="dzz/pichome/image/grade/2.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(scope.row.perm)==3">
<el-image style="width: 25px; height: 25px;" src="dzz/pichome/image/grade/3.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(scope.row.perm)==4">
<el-image style="width: 25px; height: 25px;" src="dzz/pichome/image/grade/4.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="parseInt(scope.row.perm)==5">
<el-image style="width: 25px; height: 25px;" src="dzz/pichome/image/grade/5.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
</template>
</el-table-column>
<el-table-column prop="operation" label="操作" width="60" align="center">
<template #default="scope">
<el-popover
width="505"
:ref="'GradePopover_'+scope.row.fid"
@show="GradePopoverShow(scope.row)"
trigger="click">
<el-form label-width="170px" class="grade-table-form">
<el-form-item label="密级：">
<el-radio-group v-model="Grade.setting.perm">
<el-radio style="margin-bottom: 5px;" :label="0" border  size="medium">
<el-image style="width: 25px; height: 25px;vertical-align: middle;" src="dzz/pichome/image/grade/0.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</el-radio>
<el-radio style="margin-bottom: 5px;" :label="1" border  size="medium">
<el-image style="width: 25px; height: 25px;vertical-align: middle;" src="dzz/pichome/image/grade/1.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</el-radio>
<el-radio style="margin-bottom: 5px;" :label="2" border  size="medium">
<el-image style="width: 25px; height: 25px;vertical-align: middle;" src="dzz/pichome/image/grade/2.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</el-radio>
<br>
<el-radio style="margin-bottom: 5px;" :label="3" border  size="medium">
<el-image style="width: 25px; height: 25px;vertical-align: middle;" src="dzz/pichome/image/grade/3.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</el-radio>
<el-radio style="margin-bottom: 5px;" :label="4" border  size="medium">
<el-image style="width: 25px; height: 25px;vertical-align: middle;" src="dzz/pichome/image/grade/4.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</el-radio>
<el-radio style="margin-bottom: 5px;" :label="5" border  size="medium">
<el-image style="width: 25px; height: 25px;vertical-align: middle;" src="dzz/pichome/image/grade/5.png" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="设置下级目录默认密级：">
<el-switch v-model="Grade.setting.ischild" :active-value="1" :inactive-value="0"></el-switch>
</el-form-item>
<el-form-item label="更新文件密级：：">
<el-switch v-model="Grade.setting.isforcechild" :active-value="1" :inactive-value="0"></el-switch>
</el-form-item>
<div class="notes-box" style="padding: 0;margin-bottom: 22px;">
<p class="title">注释：</p>
<div class="block">
<div class="message" style="width: 100%;">1.当仅选择设置下级目录默认密级时，不会修改当前所有文件的密级，只有新增文件时，会自动使用该密级</div>
</div>
<div class="block">
<div class="message" style="width: 100%;">2.当仅选择更新文件密级时，只会修改当前目录下所有文件密级，子级不做修改</div>
</div>
<div class="block">
<div class="message" style="width: 100%;">3.如果两项都选择 则会修改所有子级目录默认密级（即新增文件，自动使用该密级），及其下所有文件密级</div>
</div>
</div>
<el-form-item style="margin-bottom: 0;">
<el-button type="primary" @click="GradePopoverSubmit(scope.row)"  :loading="Grade.setting.loading">确定</el-button>
<el-button @click="GradePopoverCancel" :loading="Grade.setting.loading">取消</el-button>
</el-form-item>
</el-form>
                    <template #reference>
                        <el-icon :size="18" style="cursor:pointer"><Edit-Pen /></el-icon>
                    </template>
</el-popover>

</template>
</el-table-column>
  </el-table>
</el-dialog>
<script type="text/javascript">
var GradeMixin = {
data(){
return {
Grade:{
title:'',
appid:'',
dialogVisible:false,
tableData: [],
setting:{
fid:'',
perm:0,
ischild:0,
isforcechild:0,
loading:false,
}
},
}
},
methods:{
async GradePopoverSubmit(data){
var self = this
if(!self.Grade.appid || !self.Grade.setting.fid){
self.$message.error('参数错误！');
}
self.Grade.setting.loading = true;
var param = {
settingsubmit:true,
formhash:'<?php echo FORMHASH;?>',
appid:self.Grade.appid,
perm:self.Grade.setting.perm,
hassub:self.Grade.setting.ischild,
forceset:self.Grade.setting.isforcechild
};
if(self.Grade.setting.fid != 'topperm'){
param['fid'] = self.Grade.setting.fid;
}
var res = await axios.post(MOD_URL+'&op=library&operation=setfolderperm',param);
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
if(self.Grade.setting.ischild){
self.GradeSettingPerm(self.Grade.tableData,self.Grade.setting.fid,self.Grade.setting.perm);
}else{
data.perm = self.Grade.setting.perm;
}
if(self.Grade.setting.fid == 'topperm'){
for(var t in self.Table.data){
var titem = self.Table.data[t];
if(titem.appid == self.Grade.appid){
titem.perm = self.Grade.setting.perm;
}
}
}
}else{
self.$message.error('设置失败');
}
self.Grade.setting.loading = false;
self.GradePopoverCancel();
},
GradePopoverCancel(){
var self = this;
self.$refs['GradePopover_'+self.Grade.setting.fid].hide();
},
GradeDialogShow(item){

this.Grade.title = item.appname;
this.Grade.appid = item.appid;
this.Grade.tableData = [
{
fid: 'topperm',
perm: parseInt(item.perm),
fname: item.appname,
hasChildren: true,
children:[]
}
];
this.Grade.dialogVisible = true;
},
GradePopoverShow(data){
this.Grade.setting = {
fid:data.fid,
perm:parseInt(data.perm),
ischild:false,
isforcechild:false
}
},
GradeSettingPerm(data,fid,perm){
for(var i in data){
var item = data[i];
if(item.fid == fid){
item.perm = perm;
if(item.children && item.children.length){
this.GradeSettingPermChild(item.children,perm)

}
break;
}
if(item.children && item.children.length){
this.GradeSettingPerm(item.children,fid,perm)
}
}
},
GradeSettingPermChild(data,perm){
for(var i in data){
var item = data[i];
item.perm = perm;
if(item.children && item.children.length){
this.GradeSettingPermChild(item.children,perm)
}
}
},
async GradeloadData(tree, treeNode, resolve){
var self = this;
var param = {
appid:self.Grade.appid
}
if(tree.fid != 'topperm'){
param['pfids'] = tree.fid;
}
var res = await axios.post(MOD_URL+'&op=library&do=ajax&operation=getsearchfolder',param);
if(res == 'intercept'){
return false;
}
var data = res.data;
var arr = [];
for(var i in data.folderdatanum){
var item = data.folderdatanum[i];
arr.push({
fid:item.fid,
fname:item.fname,
hasChildren: !item.leaf,
perm:parseInt(item.perm),
children:[]
});
if(tree.children){
tree.children = arr;
}else{
tree['children'] = arr;
}
}
resolve(arr);
},
}
};
</script><!-- 设置 --><el-drawer 
ref="rightdrawer"
    v-model="SettingDialog.Visible" 
    direction="rtl"
    :show-close="false"
    size="66%"
    :append-to-body="true"
    :close-on-press-escape="false"
    :close-on-click-modal="false"
    destroy-on-close
    @open="SettingGetData"
@closed="SettingEightClosed">
    <template #header>
<el-text class="title" tag="b" truncated size="large">{{SettingForm.appname}}</el-text>
<div style="flex: 1 1 auto;width: 100%;overflow: hidden;">
<el-tabs v-model="SettingDialog.active">
<el-tab-pane label="基本信息" name="basic"></el-tab-pane>
<el-tab-pane label="偏好设置" name="preference"></el-tab-pane>
<el-tab-pane label="信息栏设置" name="information"></el-tab-pane>
<el-tab-pane label="筛选器设置" name="screen"></el-tab-pane>
</el-tabs>
</div>
<div style="min-width: 160px;max-width: 160px;text-align: right;">
<el-button @click="SettingEightClosed" :disabled="SettingForm.loading">关闭</el-button>
<el-button type="primary" @click="SettingSubmit" :loading="SettingForm.loading" :disabled="!SettingDialog.edit">
                保存</el-button>
</div>
    </template>
    <template #default>
<template v-if="SettingDialog.active == 'basic'">
<el-form 
:model="SettingForm" 
label-width="140px" 
label-suffix="：">
<el-form-item label="库名称">
<div class="language-box">
<el-input v-model="SettingForm.appname" @input="SettingEditStatus"></el-input>
<language 
v-if="langkey" 
:langkey="langkey" 
@change="LanguageChange"></language>
</div>
</el-form-item>
<el-form-item label="访问地址" style="flex-wrap: unset;">
<div style="display: flex;flex: 1;">
<el-input 
v-model="SettingForm.address"
:disabled="parseFloat(SettingDialog.pathinfo)?false:true"
@input="SettingAddressInput"
                        	maxlength="30">
<template #prepend><?php echo $_G['siteurl'];?></template>
</el-input>
<div style="white-space: nowrap;margin-left: 12px;">
<el-button icon="CopyDocument" @click="RightCopyUrl(SettingForm.address)" plain>复制链接</el-button>
<el-popover
placement="bottom"
popper-class="qrcode-box"
:width="224"
:teleported="false"
@before-enter="TableGeturlqrcode(SettingForm.appid,true)"
trigger="hover">
<div v-loading="!SettingQrcode.isqrcode" style="width: 200px;font-size: 0;">
<el-image draggable="false" v-if="SettingQrcode.qrcodeurl" style="width: 200px; height: 200px" :src="SettingQrcode.qrcodeurl" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<el-text tag="p" style="text-align: center;padding-top: 12px;">手机扫码,查看链接</el-text>
<div v-if="SettingQrcode.qrcodeurl" class="download" @click="TableDownQrcodeurl(SettingQrcode.qrcodeurl)">
<div style="text-align: center;">
<el-icon style="font-size: 22px;"><Download /></el-icon>
<el-text tag="p" style="width: 100%;">下载二维码</el-text>
</div>
</div>
</div>
<template #reference>
<el-button plain>
<template #icon>
<el-icon>
<svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" ><path d="M384 64l-249.6 0c-51.2 0-89.6 41.6-89.6 89.6l0 227.2c0 51.2 41.6 89.6 89.6 89.6l249.6 0c51.2 0 89.6-41.6 89.6-89.6l0-227.2C473.6 105.6 435.2 64 384 64zM428.8 380.8c0 25.6-19.2 44.8-44.8 44.8l-249.6 0c-25.6 0-44.8-19.2-44.8-44.8l0-227.2c0-25.6 19.2-44.8 44.8-44.8l249.6 0c25.6 0 44.8 19.2 44.8 44.8L428.8 380.8z"></path><path d="M192 192l134.4 0 0 134.4-134.4 0 0-134.4Z"></path><path d="M377.6 544l-243.2 0c-48 0-86.4 38.4-86.4 89.6l0 220.8c0 48 38.4 89.6 86.4 89.6l243.2 0c48 0 86.4-38.4 86.4-89.6l0-220.8C467.2 582.4 425.6 544 377.6 544zM422.4 851.2c0 25.6-19.2 44.8-44.8 44.8l-243.2 0c-25.6 0-44.8-19.2-44.8-44.8l0-220.8c0-25.6 19.2-44.8 44.8-44.8l243.2 0c25.6 0 44.8 19.2 44.8 44.8L422.4 851.2z" ></path><path d="M192 668.8l131.2 0 0 131.2-131.2 0 0-131.2Z"></path><path d="M633.6 470.4l249.6 0c51.2 0 89.6-41.6 89.6-89.6l0-227.2c0-51.2-41.6-89.6-89.6-89.6l-249.6 0c-51.2 0-89.6 41.6-89.6 89.6l0 227.2C544 432 585.6 470.4 633.6 470.4zM588.8 153.6c0-25.6 19.2-44.8 44.8-44.8l249.6 0c25.6 0 44.8 19.2 44.8 44.8l0 227.2c0 25.6-19.2 44.8-44.8 44.8l-249.6 0c-25.6 0-44.8-19.2-44.8-44.8L588.8 153.6z"></path><path d="M700.8 192l134.4 0 0 134.4-134.4 0 0-134.4Z"></path><path d="M572.8 716.8l137.6 0c12.8 0 22.4-9.6 22.4-22.4l0-137.6c0-12.8-9.6-22.4-22.4-22.4l-137.6 0c-12.8 0-22.4 9.6-22.4 22.4l0 137.6C550.4 707.2 560 716.8 572.8 716.8z"></path><path d="M886.4 563.2l0 38.4c0 12.8 12.8 25.6 25.6 25.6l38.4 0c12.8 0 25.6-12.8 25.6-25.6l0-38.4c0-12.8-12.8-25.6-25.6-25.6l-38.4 0C899.2 537.6 886.4 547.2 886.4 563.2z"></path><path d="M582.4 944l48 0c12.8 0 22.4-9.6 22.4-22.4l0-48c0-12.8-9.6-22.4-22.4-22.4l-48 0c-12.8 0-22.4 9.6-22.4 22.4l0 48C560 934.4 569.6 944 582.4 944z"></path><path d="M944 704l-99.2 0c-16 0-28.8 12.8-28.8 28.8l0 44.8-48 0c-19.2 0-32 12.8-32 32l0 99.2c0 16 12.8 28.8 28.8 28.8l179.2 3.2c16 0 28.8-12.8 28.8-28.8l0-179.2C972.8 716.8 960 704 944 704z" ></path></svg>
</el-icon>
</template>
                                        获取二维码
</el-button>
</template>
</el-popover>

</div>
</div>
</el-form-item>
<el-form-item label="库位置" v-if="SettingDialog.type != 3">
<el-input 
v-model="SettingForm.path" 
readonly 
style="border: 0;"
@input="SettingEditStatus">
<i slot="suffix" style="cursor: pointer;" class="el-input__icon el-icon-edit" @click="SettingFormPathClick"></i>
</el-input>
</el-form-item>
<el-form-item label="访问权限">
<orguser-select 
v-if="SettingDialog.loading" 
:defaulttype="'view_'+SettingForm.appid" 
@change="SettingTreeVisitChange" 
:defaultheckeds="SettingFormvisit.checked" 
:defaultexpanded="SettingFormvisit.expanded" 
:defaultdata="SettingFormvisit.data"></orguser-select>
<el-text tag="p" type="info" size="small" truncated>没有访问权限的人在库列表中看不到本库</el-text>
</el-form-item>
<el-form-item label="下载权限">
<orguser-select 
v-if="SettingDialog.loading" 
:defaulttype="'down_'+SettingForm.appid" 
@change="SettingTreeDownChange" 
:defaultheckeds="SettingFormdownload.checked"
:defaultexpanded="SettingFormdownload.expanded" 
:defaultdata="SettingFormdownload.data"></orguser-select>
<el-text tag="p" type="info" size="small" truncated>没有下载权限的人同时无法查看原图，浏览时仅能查看缩略图，也无法下载文件</el-text>
</el-form-item>
<el-form-item label="分享权限">
<orguser-select 
v-if="SettingDialog.loading" 
:defaulttype="'share_'+SettingForm.appid" 
@change="SettingTreeShareChange" 
:defaultheckeds="SettingFormshare.checked" 
:defaultexpanded="SettingFormshare.expanded" 
:defaultdata="SettingFormshare.data"></orguser-select>
<el-text tag="p" type="info" size="small" truncated>没有分享权限的人员无法使用分享功能</el-text>
</el-form-item>
<el-form-item label="管理权限">
<orguser-select 
v-if="SettingDialog.loading" 
:defaulttype="'manage_'+SettingForm.appid" 
@change="SettingTreeManageChange" 
:defaultheckeds="SettingFormmanage.checked" 
:defaultexpanded="SettingFormmanage.expanded" 
:defaultdata="SettingFormmanage.data"
:isunlimit="false"
:defaultcheckedtype="['user']"></orguser-select>
<el-text tag="p" type="info" size="small" truncated>没有管理权限的人员无法使用库编辑功能</el-text>
</el-form-item>
<template v-if="parseFloat(SettingForm.eagle)==1">
<el-form-item label="允许导入文件">
<el-input type="textarea" v-model="SettingForm.allowext" @input="SettingEditStatus"></el-input>
<el-text tag="p" type="info" size="small" truncated>多个使用英文 " , " 隔开。1、"*.png" 代表所有png文件，2、"风景*.jpg"代表所有风景开头的png文件</el-text>
</el-form-item>
<el-form-item label="禁止导入文件">
<el-input type="textarea" v-model="SettingForm.notallowext"> @input="SettingEditStatus"</el-input>
<el-text tag="p" type="info" size="small" truncated>多个使用英文 " , " 隔开。1、"*.png" 代表所有png文件，2、"风景*.jpg"代表所有风景开头的png文件</el-text>
</el-form-item>
</template>
<el-form-item label="定时任务"  v-if="SettingDialog.type != 3">
<el-radio-group v-model="SettingForm.cron" @change="SettingEditStatus">
<el-radio :label="0" border>关闭</el-radio>
<el-radio :label="1" border>开启</el-radio>
</el-radio-group>
<el-text 
tag="p" 
type="info" 
size="small" 
style="line-height: 18px;margin-top: 5px;width: 100%;">计划任务用于定时更新库，如果库不经常更新建议关闭，偶尔有更新时手动进行更新。计划任务更新会比较消耗服务器资源，如果开启可以查看
<el-link 
type="primary" 
:underline="false" 
target="_blank" 
style="vertical-align: top;">开启教程</el-link>
</el-text>
</el-form-item>
<template v-if="SettingDialog.type != 3 && SettingForm.cron > 0">
<el-form-item label="执行时间">
<el-select v-model="SettingForm.crontype" style="width: 115px"  @change="SettingCrontypeChange">
<el-option label="每天" :value="0"></el-option>
<el-option label="运行频率" :value="1"></el-option>
</el-select>
<template v-if="SettingForm.crontype == 0">
<el-select v-model="SettingForm.crontime" style="margin-left: 12px;" multiple @change="SettingEditStatus">
<el-option v-for="key in 24" :label="key+'时'" :value="key"></el-option>
</el-select>
</template>
<template v-else>
<el-select v-model="SettingForm.crontime" style="margin-left: 12px;" @change="SettingEditStatus">
<el-option label="每30分钟" :value="0.5"></el-option>
<el-option label="每1小时" :value="1"></el-option>
<el-option label="每24小时" :value="24"></el-option>
</el-select>
</template>
</el-form-item>
</template>

</el-form>
</template>
<template v-else-if="SettingDialog.active=='information'">
<el-table ref="righttable" :data="SettingForm.fileds" style="width: 100%" row-key="flag">
<el-table-column label="排序" width="60" >
<el-icon class="dzz-move"><Rank /></el-icon>
</el-table-column>
<el-table-column  prop="name" label="名称"></el-table-column>
<el-table-column label="状态" width="100" >
<template #default="scope">
<el-switch @input="SettingEditStatus" v-model="scope.row.checked" :active-value="1" :inactive-value="0">
</el-switch>
</template>
</el-table-column>
</el-table>
</template>
<template v-else-if="SettingDialog.active=='preference'">
<el-form 
:model="SettingForm" 
label-width="140px" 
label-suffix="：">
<el-form-item label="默认布局">
<el-radio-group v-model="SettingForm.layout" @change="SettingEditStatus">
<el-radio label="waterFall" style="margin-bottom: 6px;" border>瀑布流</el-radio>
<el-radio label="rowGrid" style="margin-bottom: 6px;" border>自适应</el-radio>
<el-radio label="imageList" style="margin-bottom: 6px;" border>网格</el-radio>
<el-radio label="tabodd" style="margin-bottom: 6px;" border>列表单列</el-radio>
<el-radio label="tabeven" style="margin-bottom: 6px;" border>列表双列</el-radio>
<el-radio label="details" style="margin-bottom: 6px;" border>详情</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="默认显示信息">
<el-checkbox-group v-model="SettingForm.display" @change="SettingEditStatus">
<el-checkbox border style="margin-bottom: 6px;" label="name" name="type">文件名称</el-checkbox>
<!-- <el-checkbox border style="margin-bottom: 6px;" label="tagging" name="type">标注数</el-checkbox> -->
<el-checkbox border style="margin-bottom: 6px;" label="extension" name="type">扩展名</el-checkbox>
<el-checkbox border style="margin-bottom: 6px;" label="other" name="type">其它信息</el-checkbox>
</el-checkbox-group>
</el-form-item>
<el-form-item v-if="SettingForm.display.indexOf('other')>-1" label="其它信息">
<el-radio-group v-model="SettingForm.other" @change="SettingEditStatus">
<el-radio border style="margin-bottom: 6px;" label="size">尺寸</el-radio>
<el-radio border style="margin-bottom: 6px;" label="filesize">文件大小</el-radio>
<el-radio border style="margin-bottom: 6px;" label="tag">标签</el-radio>
<el-radio border style="margin-bottom: 6px;" label="grade">评分</el-radio>
<el-radio border style="margin-bottom: 6px;" label="btime">添加时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="dateline">修改时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="mtime">创建时间</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="默认排序方式">
<el-radio-group v-model="SettingForm.sort" @change="SettingEditStatus">
<el-radio border style="margin-bottom: 6px;" label="btime">添加时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="dateline">修改时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="mtime">创建时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="name">标题</el-radio>
<el-radio border style="margin-bottom: 6px;" label="filesize">文件大小</el-radio>
<el-radio border style="margin-bottom: 6px;" label="whsize">尺寸</el-radio>
<el-radio border style="margin-bottom: 6px;" label="grade">评分</el-radio>
<el-radio border style="margin-bottom: 6px;" label="duration">时长</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="默认排序">
<el-radio-group v-model="SettingForm.desc" @change="SettingEditStatus">
<el-radio border style="margin-bottom: 6px;" label="desc">降序</el-radio>
<el-radio border style="margin-bottom: 6px;" label="asc">升序</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="打开文件窗口方式">
<el-radio-group v-model="SettingForm.opentype" @change="SettingEditStatus">
<el-radio border style="margin-bottom: 6px;" label="current">当前窗口</el-radio>
<el-radio border style="margin-bottom: 6px;" label="new">新窗口</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="筛选器样式">
<el-radio-group v-model="SettingForm.filterstyle" @change="SettingEditStatus">
<el-radio border :label="0">下拉菜单</el-radio>
<el-radio border :label="1">平铺列表</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="侧边显示分类栏">
<el-radio-group v-model="SettingForm.aside" @change="SettingEditStatus">
<el-radio border :label="1">开启</el-radio>
<el-radio border :label="0">关闭</el-radio>
</el-radio-group>
</el-form-item>
</el-form>
</template>
<template v-else-if="SettingDialog.active=='screen'">
<el-row v-if="SettingScreens.show" class="drawer-screen-box" :gutter="20">
<el-col :span="8">
<div class="el-transfer">
<div class="el-transfer-panel">
<p class="el-transfer-panel__header">
                                可选筛选项
</p>
<div class="el-transfer-panel__body">
<el-scrollbar :height="SettingScreensHeight">
<el-tree
ref="SettingTreeRef"
style="padding: 10px;"
:data="SettingScreens.data"
show-checkbox
default-expand-all
check-strictly
node-key="key"
:expand-on-click-node="false"
check-on-click-node
@check="SettingTreeChange"
:default-checked-keys="SettingScreens.defaultKeys"
:props="{
children: 'children',
label: 'label',
isLeaf:'isLeaf'
}"
></el-tree>
</el-scrollbar>
</div>
</div>
</div>
</el-col>
<el-col :span="8" v-if="SettingScreens.checkedVals.length">
<div class="el-transfer">
<div class="el-transfer-panel">
<p class="el-transfer-panel__header">
已选筛选项
</p>
<div class="el-transfer-panel__body">
<el-scrollbar :height="SettingScreensHeight">
<div class="el-checkbox-group checkedkeys-checkbox-group">
<label 
class="el-checkbox" 
v-for="item in SettingScreens.checkedVals"
:class="{checked:item.key == 'tag' || item.group,'is-active':SettingScreens.tagvaldata.active == item.key}"
:key="item.key"
@click.stop="SettingTagVal(item)">
<span class="el-checkbox__label">{{item.label}}</span>
<el-icon class="move move-handle"><Rank></Rank></el-icon>
</label>
</div>
</el-scrollbar>
</div>
</div>
</div>
</el-col>
<el-col :span="8" v-if="SettingScreens.tagvaldata.active">
<div class="el-transfer">
<div class="el-transfer-panel">
<p class="el-transfer-panel__header">
{{SettingScreens.tagvaldata.title}}设置
</p>
<div class="el-transfer-panel__body">
<el-scrollbar :height="SettingScreensHeight">
<el-radio-group 
@change="SettingDialog.edit = true"
v-model="SettingScreens.tagvaldata.data[SettingScreens.tagvaldata.active].auto" 
style="padding:10px;">
<el-radio label="0">自动标签</el-radio>
<el-radio label="1">自定义标签</el-radio>
</el-radio-group>
<el-divider style="margin:0;"></el-divider>
<template v-if="SettingScreens.tagvaldata.data[SettingScreens.tagvaldata.active].auto == '0'">
<el-radio-group 
@change="SettingDialog.edit = true"
v-model="SettingScreens.tagvaldata.data[SettingScreens.tagvaldata.active].sort"
style="padding:10px;">
<el-radio label="hot">热度排序</el-radio>
<el-radio label="name">名称排序</el-radio>
</el-radio-group>
</template>
<template v-else>
<div class="el-checkbox-group">
<el-autocomplete
v-model="SettingScreens.tagvaldata.keyword"
style="width: 100%;"
:fetch-suggestions="SettingTagGet"
@select="SettingTagAdd">
<template #default="{ item }">
<div 
class="value"
:class="{active:item.checked}">
{{ item.tagname }}
<el-icon v-if="item.checked" class="Check"><Check ></Check></el-icon>
</div>

</template>
</el-autocomplete>
<div class="tag-checkbox-group">
<label 
class="el-checkbox" 
v-for="item in SettingScreens.tagvaldata.data[SettingScreens.tagvaldata.active].data"
:key="item.tid">
<span class="el-checkbox__label">{{item.tagname}}</span>
<el-icon class="delete" @click="SettingDeleteTag(item)"><Close></Close></el-icon>
<el-icon class="move move-handle"><Rank></Rank></el-icon>
</label>
</div>
</div>
</template>
</el-scrollbar>
</div>
</div>
</div>
</el-col>
</el-row>
</template>
    </template>
    <template #footer>
      <div style="flex: auto">
        <el-button @click="SettingEightClosed" :disabled="SettingForm.loading">关闭</el-button>
        <el-button type="primary" @click="SettingSubmit" :loading="SettingForm.loading" :disabled="!SettingDialog.edit">
            保存</el-button>
      </div>
    </template>
</el-drawer>
<script>
    const RightMixin = {
        data(){
            return {
SettingForm:{
appname:'',
loading:false,
address:'',
appid:'',
path:'',
getinfo:'0',
eagle:0,
allowext:'',
notallowext:'',
cron:0,
crontype:0,
crontime:[1],
charset:'',
                    layout: 'waterFall',
                    display: [],
                    other:'btime',
                    sort: 'btime',
                    desc: 'desc',
                    opentype:'current',
fileds:[],
aside:0,
filterstyle:0
},
SettingDialog:{
Visible:false,
                    loading:false,
edit:false,
active:'basic',
type:'',
pathinfo:parseFloat('<?php echo $_G['setting']['pathinfo'];?>'),
},
SettingFormvisit:{
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
},
SettingFormshare:{
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
},
SettingFormdownload:{
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
},
SettingFormmanage:{
uids:[],
data:[],
checked:[],
expanded:[],
},
SettingScreens:{
defaultKeys:[],
data:[],
tagchilds:[],
checkedVals:[],
tagvaldata:{
data:{},
title:'',
active:'',
keyword:''
},
show:false
},
SettingScreensHeight:'0px',
SettingQrcode:{
isqrcode:false,
qrcodeurl:''
},
SettingAddressOld:'',
langkey:{}
            }
        },
watch:{
'SettingDialog.active':{
handler(val){
let self = this;
if(val == 'screen'){
this.TreeloadNode();
}else if(val == 'information'){
self.$nextTick(function(){
self.RightTableSortable();
})

}
},
deep:true
}
},
        methods:{
SettingAddressInput(value){
                const regex = /^[a-zA-Z_0-9]+$/;
                if (!regex.test(value)) {
                    this.SettingForm.address = this.SettingAddressOld;
                }else{
                    this.SettingAddressOld = value;
this.SettingEditStatus();
                }
            },
//删除标签
SettingDeleteTag(data){
let index = this.SettingScreens.tagvaldata.data[this.SettingScreens.tagvaldata.active].data.findIndex(function(current){
return parseFloat(data.tid) == parseFloat(current.tid);
});
if(index>-1){
this.SettingScreens.tagvaldata.data[this.SettingScreens.tagvaldata.active].data.splice(index,1);
}
this.SettingDialog.edit = true;
},
RightCopyUrl(url){
const self = this;
var input = document.createElement('input'); input.setAttribute('id', 'copyInput');
input.setAttribute('value', '<?php echo $_G['siteurl'];?>'+url);
document.getElementsByTagName('body')[0].appendChild(input);
document.getElementById('copyInput').select();
document.execCommand('copy')
self.$message({
message: '成功复制到剪切板',
type: 'success'
});
document.getElementById('copyInput').remove();
},
async SettingTagGet(keyword,cd){
if(!keyword){
cd([]);
return false;
}
let param = {
appid:this.SettingForm.appid,
keyword:keyword,
}
if(this.SettingScreens.tagvaldata.active != 'tag'){
param['cid'] = this.SettingScreens.tagvaldata.active;
}
var {data: res} = await axios.post(MOD_URL+'&op=library&do=ajax&operation=gettag',param);
if(res){
let data = [];
for (let index = 0; index < res.tag.length; index++) {
const item = res.tag[index];
let ind = this.SettingScreens.tagvaldata.data[this.SettingScreens.tagvaldata.active].data.findIndex(function(current){
return parseFloat(item.tid) == parseFloat(current.tid);
});
if(ind < 0){
item['checked'] = false;
}else{
item['checked'] = true;
}
data.push(item)
}
cd(data);
}else{
cd([]);
}
},
SettingTagAdd(data){
let index = this.SettingScreens.tagvaldata.data[this.SettingScreens.tagvaldata.active].data.findIndex(function(current){
return parseFloat(data.tid) == parseFloat(current.tid);
})
if(index<0){
this.SettingScreens.tagvaldata.data[this.SettingScreens.tagvaldata.active].data.push(data);
}else{
this.SettingScreens.tagvaldata.data[this.SettingScreens.tagvaldata.active].data.splice(index,1);
}
this.SettingDialog.edit = true;
},
SettingTagVal(data){
const self = this;
this.SettingScreens.tagvaldata.title = '';
this.SettingScreens.tagvaldata.active = '';
this.SettingScreens.tagvaldata.keyword = '';
if(data.key != 'tag' && !data.group){
return false;
}
this.SettingScreens.tagvaldata.title = data.label;
this.SettingScreens.tagvaldata.active = data.key;
self.$nextTick(function(){
self.SettingScrrenThreeSortable();
})
},

//筛选项change
SettingTreeChange(data,checkedNodes){
const self = this;

if(data.group && checkedNodes.checkedKeys.indexOf(data.key) > -1){
self.$refs.SettingTreeRef.setChecked('tag',false);
this.SettingTreeVal({key:'tag'},false);
}else if(data.key == 'tag' && checkedNodes.checkedKeys.indexOf(data.key) > -1){
for (let index = 0; index < this.SettingScreens.tagchilds.length; index++) {
const item = this.SettingScreens.tagchilds[index];
if(checkedNodes.checkedKeys.indexOf(item.key) > -1){
self.$refs.SettingTreeRef.setChecked(item.key,false);
this.SettingTreeVal({key:item.key},false);
}
}
}
this.SettingTreeVal(data,checkedNodes.checkedKeys.indexOf(data.key)>-1);
this.SettingScreens.defaultKeys = checkedNodes.checkedKeys;
},
//处理筛选的值
SettingTreeVal(data,status){
if(status){
let obj = {
key:data.key,
label:data.label?data.label:data.text,
}
if(data.group || data.key == 'tag'){
obj['group'] = data.group || false;
obj['data'] = data.data || [];
obj['auto'] = data.auto || '0';
obj['sort'] = data.sort || 'hot';
this.SettingScreens.tagvaldata.data[data.key] = obj;
}
this.SettingScreens.checkedVals.push(obj);
}else{
let index = this.SettingScreens.checkedVals.findIndex(function(current){
return current.key == data.key;
});
if(index > -1){
this.SettingScreens.checkedVals.splice(index,1);
if(data.group || data.key == 'tag'){
delete this.SettingScreens.tagvaldata.data[data.key];
if(this.SettingScreens.tagvaldata.active == data.key){
this.SettingScreens.tagvaldata.active = '';
this.SettingScreens.tagvaldata.title = '';
this.SettingScreens.tagvaldata.keyword = '';
}
}
}
}
// this.SettingScreenChange();
this.SettingDialog.edit = true;

},
//筛选项加载
async TreeloadNode(node,resolve){
var self = this;
/*this.SettingScreens.data = [
{key:'classify',label:'分类'},
{key:'tag',label:'标签',children:[]},
{key:'color',label:'颜色'},
{key:'link',label:'链接'},
{key:'desc',label:'注释'},
{key:'duration',label:'时长'},
{key:'size',label:'尺寸'},
{key:'ext',label:'类型'},
{key:'shape',label:'形状'},
{key:'grade',label:'评分'},
{key:'level',label:'密级'},
{key:'btime',label:'添加时间'},
{key:'dateline',label:'修改日期'},
{key:'mtime',label:'创建日期'},
]*/
let param = {
appid:this.SettingForm.appid
}
var {data: res} = await axios.post(MOD_URL+'&op=library&do=ajax&operation=gettagcat',param);
let data = [];
if(res.success){
for(let i in res.data){
data.push({
key:i,
label:res.data[i],
group:true,
});
}

}
if(data.length){

let tagIndex=this.SettingScreens.data.findIndex((item)=>{
return item.key=='tag';
});
if(tagIndex>-1) this.SettingScreens.data[tagIndex].children = data;
}
this.SettingScreens.tagchilds = data;
self.SettingScreens.show = true;
self.$nextTick(function(){
self.SettingScrrenTwoSortable();
});
},
async SettingGetData(){
var self = this;
self.SettingScreensHeight = self.$refs.rightdrawer.drawerRef.querySelector('.el-drawer__body').offsetHeight - 80 +'px';
                self.SettingDialog.loading = false;
var res = await axios.post(MOD_URL+'&op=library&operation=fetch',{
                    appid:this.SettingForm.appid
                });
if(res == 'intercept'){
return false;
}
var data = res.data;
if(data.success){
var ditem = data.data;
self.langkey = ditem.langkey&&ditem.langkey.appname?ditem.langkey.appname:'';
var showVal = ditem.convertpath.replace(/\\/g,"/");
var view = {
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
};
var download = {
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
};
var share = {
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
};
var manage = {
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
};
if(ditem.view){
if(parseFloat(ditem.view) == 1){
view.groups.push('unlimit');
view.checked.push('unlimit');
view.data = [{
id: "unlimit",
text: "任何人",
type: "unlimit"
}];
}else{
if(ditem.view.expanded){
for(let v in ditem.view.expanded){
view.expanded.push(parseFloat(ditem.view.expanded[v]));
}
}
if(ditem.view.groups && ditem.view.groups.length){
for (let index = 0; index < ditem.view.groups.length; index++) {
const element = ditem.view.groups[index];
view.data.push({
id:element.orgid=='other'?'other':parseFloat(element.orgid),
text:element.text,
type: 'organization'
});
view.checked.push(element.orgid=='other'?'other':parseFloat(element.orgid));
view.groups.push(parseFloat(element.orgid=='other'?'other':parseFloat(element.orgid)))
}
}
if(ditem.view.uids && ditem.view.uids.length){
for (let index = 0; index < ditem.view.uids.length; index++) {
const element = ditem.view.uids[index];
view.data.push({
id:parseFloat(element.uid),
text:element.text,
type: "user"
});
// view.checked.push('uid_'+element.uid);
view.uids.push(parseFloat(element.uid));
}
}
}

}else{
view.status = 1;
}
if(ditem.download){
if(parseFloat(ditem.download) == 1){
download.groups.push('unlimit');
download.checked.push('unlimit');
download.data = [{
id: "unlimit",
text: "任何人",
type: "unlimit"
}];
}else{
if(ditem.download.expanded){
for(let v in ditem.download.expanded){
download.expanded.push(parseFloat(ditem.download.expanded[v]));
}
}
if(ditem.download.groups && ditem.download.groups.length){
for (let index = 0; index < ditem.download.groups.length; index++) {
const element = ditem.download.groups[index];
download.data.push({
id:element.orgid=='other'?'other':parseFloat(element.orgid),
text:element.text,
type: 'organization'
});
download.checked.push(element.orgid=='other'?'other':parseFloat(element.orgid));
download.groups.push(element.orgid=='other'?'other':parseFloat(element.orgid))
}
}
if(ditem.download.uids && ditem.download.uids.length){
for (let index = 0; index < ditem.download.uids.length; index++) {
const element = ditem.download.uids[index];
download.data.push({
id:parseFloat(element.uid),
text:element.text,
type: "user"
});
// download.checked.push('uid_'+element.uid);
download.uids.push(parseFloat(element.uid));
}
}
}

}else{
download.status = 1;
}

if(ditem.share){

if(parseFloat(ditem.share) == 1){
share.groups.push('unlimit');
share.checked.push('unlimit');
share.data = [{
id: "unlimit",
text: "任何人",
type: "unlimit"
}];
}else{
if(ditem.share.expanded){
for(let v in ditem.share.expanded){
share.expanded.push(parseFloat(ditem.share.expanded[v]));
}
}
if(ditem.share.groups && ditem.share.groups.length){
for (let index = 0; index < ditem.share.groups.length; index++) {
const element = ditem.share.groups[index];
share.data.push({
id:element.orgid=='other'?'other':parseFloat(element.orgid),
text:element.text,
type: 'organization'
});
share.checked.push(parseFloat(element.orgid=='other'?'other':parseFloat(element.orgid)));
share.groups.push(parseFloat(element.orgid=='other'?'other':parseFloat(element.orgid)))
}
}
if(ditem.share.uids && ditem.share.uids.length){
for (let index = 0; index < ditem.share.uids.length; index++) {
const element = ditem.share.uids[index];
share.data.push({
id:parseFloat(element.uid),
text:element.text,
type: "user"
});
// share.checked.push('uid_'+element.uid);
share.uids.push(parseFloat(element.uid));
}
}
}

}else{
share.status = 1;
}
if(ditem.manage){
if(parseFloat(ditem.manage) == 1){
manage.groups.push('unlimit');
manage.checked.push('unlimit');
manage.data = [{
id: "unlimit",
text: "任何人",
type: "unlimit"
}];
}else{
if(ditem.manage.expanded){
for(let v in ditem.manage.expanded){
manage.expanded.push(parseFloat(ditem.manage.expanded[v]));
}
}
if(ditem.manage.groups && ditem.manage.groups.length){
for (let index = 0; index < ditem.manage.groups.length; index++) {
const element = ditem.manage.groups[index];
manage.data.push({
id:element.orgid=='other'?'other':parseFloat(element.orgid),
text:element.text,
type: 'organization'
});
manage.checked.push(element.orgid=='other'?'other':parseFloat(element.orgid));
manage.groups.push(element.orgid=='other'?'other':parseFloat(element.orgid))
}
}
if(ditem.manage.uids && ditem.manage.uids.length){
for (let index = 0; index < ditem.manage.uids.length; index++) {
const element = ditem.manage.uids[index];
manage.data.push({
id:parseFloat(element.uid),
text:element.text,
type: "user"
});
// manage.checked.push('uid_'+element.uid);
manage.uids.push(parseFloat(element.uid));
}
}
}

}else{
manage.status = 1;
}
let layout = 'waterFall';
let display = [];
let other = 'btime';
let sort = 'btime';
let desc = 'desc';
let opentype = 'current';
let aside = 0;
let filterstyle = 0;
if(ditem.pagesetting){
layout = ditem.pagesetting.layout || 'waterFall';
display = ditem.pagesetting.display || [];
other = ditem.pagesetting.other || 'btime';
sort = ditem.pagesetting.sort || 'btime';
desc = ditem.pagesetting.desc || 'desc';
opentype = ditem.pagesetting.opentype || 'current';
aside = parseInt(ditem.pagesetting.aside) || 0;
filterstyle = parseInt(ditem.pagesetting.filterstyle) || 0;
}
if(ditem.filter && ditem.filter.length){
self.SettingScreens.data=ditem.filter;
}
self.SettingScreens.defaultKeys = [];
if(ditem.screen && ditem.screen.length){
for (let index = 0; index < ditem.screen.length; index++) {
const fitem = ditem.screen[index];
self.SettingScreens.defaultKeys.push(fitem.key);
self.SettingTreeVal(fitem,true);
}
}else{
for (let index = 0; index < ditem.filter.length; index++) {
const fitem = ditem.filter[index];
if(fitem.checked){
self.SettingScreens.defaultKeys.push(fitem.key);
self.SettingTreeVal(fitem,true);
}
}
}
self.SettingDialog.type = parseFloat(data.data.type);
let crontype = parseFloat(data.data.crontype);
let crontime = [1];
if(crontype == 0){
if(data.data.crontime){
let fcrontime = data.data.crontime.split(',');
crontime = [];
for (let index = 0; index < fcrontime.length; index++) {
const element = fcrontime[index];
crontime.push(parseFloat(element))
}
}
}else{
crontime = parseFloat(data.data.crontime);
}

let fileds = [];
if(data.data.fileds){
for (const key in data.data.fileds) {
fileds.push(data.data.fileds[key]);
}
}
this.SettingAddressOld = data.data.url?data.data.url:'';
self.SettingForm = {
appid:this.SettingForm.appid,
appname:data.data.appname,
path:showVal,
address:data.data.url?data.data.url:'',
getinfo:data.data.getinfo,
charset:data.data.charset,
eagle:parseFloat(data.data.type),
allowext:data.data.allowext,
notallowext:data.data.notallowext,
cron:data.data.cron?parseFloat(data.data.cron):0,
crontype:crontype,
crontime:crontime,
loading:false,
                        layout: layout,
                        display: display,
                        other:other,
                        sort: sort,
                        desc: desc,
                        opentype:opentype,
fileds:fileds,
aside:aside,
filterstyle:filterstyle,
};
self.SettingFormvisit = view;
self.SettingFormshare = share;
self.SettingFormdownload = download;
self.SettingFormmanage = manage;
                    self.SettingDialog.loading = true;
self.SettingDialog.edit = false;
self.SettingDialog.active = 'basic';

}else{
self.$message.error('数据获取失败');
}
},
//执行时间修改
SettingCrontypeChange(value){
if(value == 1){
this.SettingForm.crontime = 0.5;
}else{
this.SettingForm.crontime = [1];
}
this.SettingEditStatus();
},
SettingScreenChange(){
for (let index = 0; index < this.SettingForm.fileds.length; index++) {
const item = this.SettingForm.fileds[index];
let status = 0;
for (let findex = 0; findex < this.SettingScreens.checkedVals.length; findex++) {
const element = this.SettingScreens.checkedVals[findex];
if(item.flag == element.key){
status = 1;
}
}
item.checked = status;
}
},
SettingScrrenThreeSortable(){//标签设置排序
var _this = this;
var tbody = document.querySelector('.tag-checkbox-group');
Sortable.create(tbody, {
                    animation: 150,
draggable: ".el-checkbox",
handle: ".move",
onUpdate ({ newIndex, oldIndex }) {//列表内元素顺序更新的时候触发
var val = _this.SettingScreens.tagvaldata.data[_this.SettingScreens.tagvaldata.active].data[oldIndex];
_this.SettingScreens.tagvaldata.data[_this.SettingScreens.tagvaldata.active].data.splice(oldIndex, 1);
_this.SettingScreens.tagvaldata.data[_this.SettingScreens.tagvaldata.active].data.splice(newIndex, 0, val);
_this.SettingDialog.edit = true;
}
});
},
            SettingScrrenTwoSortable(){//已选筛选排序
var _this = this;
var tbody = document.querySelector('.checkedkeys-checkbox-group');
Sortable.create(tbody, {
                    animation: 150,
draggable: ".el-checkbox",
handle: ".move",
onUpdate ({ newIndex, oldIndex }) {//列表内元素顺序更新的时候触发
var val = _this.SettingScreens.checkedVals[oldIndex];
_this.SettingScreens.checkedVals.splice(oldIndex, 1);
_this.SettingScreens.checkedVals.splice(newIndex, 0, val);
_this.SettingDialog.edit = true;
}
});
},
SettingFormPathClick(){
this.Catalogue.dialogtype = 'setting';
this.Catalogue.type = this.SettingForm.type;
this.Catalogue.appid = this.SettingForm.appid;
var showVal = this.SettingForm.path;
showVal = showVal.split('/');
showVal.pop();
var newshowVal = showVal.join('/');
this.Catalogue.showVal = '';
this.Catalogue.search = newshowVal;
this.Catalogue.defaultsearch = newshowVal;
this.Catalogue.searchStatus = true;
this.Catalogue.charset = this.SettingForm.charset;
this.SettingDialog.Visible = false;
this.Catalogue.dialogVisible = true;
},
async SettingSubmit(){
var self = this;
self.SettingForm.loading = true;
var visit = {};
var share = {};
var download = {};
var manage = {};
if(parseFloat(self.SettingFormvisit.status)){
visit = 0;
}else if(self.SettingFormvisit.groups && self.SettingFormvisit.groups.length && self.SettingFormvisit.groups.indexOf('unlimit')>-1){
visit = 1;
}else{
if(self.SettingFormvisit.groups && self.SettingFormvisit.groups.length){
visit['groups'] = self.SettingFormvisit.groups;
}
if(self.SettingFormvisit.uids && self.SettingFormvisit.uids.length){
visit['uids'] = self.SettingFormvisit.uids;
}
}

if(parseFloat(self.SettingFormshare.status)){
share = 0;
}else if(self.SettingFormshare.groups && self.SettingFormshare.groups.length && self.SettingFormshare.groups.indexOf('unlimit')>-1){
share = 1;
}else{
if(self.SettingFormshare.groups && self.SettingFormshare.groups.length){
share['groups'] = self.SettingFormshare.groups;
}
if(self.SettingFormshare.uids && self.SettingFormshare.uids.length){
share['uids'] = self.SettingFormshare.uids;
}
}

if(parseFloat(self.SettingFormdownload.status)){
download = 0;
}else if(self.SettingFormdownload.groups && self.SettingFormdownload.groups.length && self.SettingFormdownload.groups.indexOf('unlimit')>-1){
download = 1;
}else{
if(self.SettingFormdownload.groups && self.SettingFormdownload.groups.length){
download['groups'] = self.SettingFormdownload.groups;
}
if(self.SettingFormdownload.uids && self.SettingFormdownload.uids.length){
download['uids'] = self.SettingFormdownload.uids;
}
}




if(self.SettingFormmanage.uids && self.SettingFormmanage.uids.length){
manage['uids'] = self.SettingFormmanage.uids;
}


let screen = [];
for (let s = 0; s < this.SettingScreens.checkedVals.length; s++) {
const item = JSON.parse(JSON.stringify(this.SettingScreens.checkedVals[s]));
if(item.group || item.key == 'tag'){
if(this.SettingScreens.tagvaldata.data[item.key]){
let fitem = this.SettingScreens.tagvaldata.data[item.key];
item['group'] = fitem.group ? true : '';
item['sort'] = fitem.sort;
item['auto'] = fitem.auto;
item['data'] = fitem.data || [];
}
}
screen.push(item)
}
let crontime = self.SettingForm.crontime;
let crontype = parseFloat(self.SettingForm.crontype)
if(crontype == 0){
crontime = self.SettingForm.crontime.join(',');
}

var param = {
settingsubmit:true,
formhash:'<?php echo FORMHASH;?>',
appid:self.SettingForm.appid,
appname:self.SettingForm.appname,
getinfo:self.SettingForm.getinfo,
address:self.SettingForm.address,
share:share,
download:download,
manage:manage,
cron:self.SettingForm.cron,
crontype:crontype,
crontime:crontime,
visit:visit,
allowext:self.SettingForm.allowext,
notallowext:self.SettingForm.notallowext,
pagesetting:{
layout:self.SettingForm.layout,
display:self.SettingForm.display,
other:self.SettingForm.other,
sort:self.SettingForm.sort,
desc:self.SettingForm.desc,
opentype:self.SettingForm.opentype,
aside:self.SettingForm.aside,
filterstyle:self.SettingForm.filterstyle,
},
screen:screen,
fileds:self.SettingForm.fileds,
};

var res = await axios.post(MOD_URL+'&op=library&operation=fetch',param);
if(res == 'intercept'){
return false;
}
var data = res.data;
// self.SettingDialog.Visible = false;
if(data.success){
for(var x in self.Table.data){
if(self.Table.data[x].appid == self.SettingForm.appid){
self.Table.data[x].getinfo = self.SettingForm.getinfo;
self.Table.data[x].appname = self.SettingForm.appname;
self.Table.data[x].url = self.SettingForm.address;
}
}
self.TableDataForEach();
self.$message({
type:'success',
message:'设置成功'
});
self.SettingDialog.edit = false;
}else{
self.$message.error('设置失败');
}
self.SettingForm.loading = false;
},
RightTableSortable(){//排序
let self = this;
if(!self.$refs.righttable){
return false;
}
let tbody = self.$refs.righttable.scrollBarRef.wrapRef.querySelector('tbody');
Sortable.create(tbody, {
handle: ".dzz-move",
animation: 150, // ms, number 单位：ms，定义排序动画的时间
onUpdate: function(/**Event*/evt) {
const currentRow = self.SettingForm.fileds.splice(evt.oldIndex, 1)[0];
self.SettingForm.fileds.splice(evt.newIndex, 0, currentRow);
self.SettingEditStatus();
}
})
},
SettingTreeVisitChange(data){
this.SettingEditStatus();
var str = {
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
}
if(data && data.length){
for(var i in data){
var item = data[i];
if(item.type == 'unlimit'){
str.groups.push('unlimit');
break;
}
if(item.type == 'user'){
str.uids.push(item.id);
}else{
str.groups.push(item.id);
}
str.data.push(item);
}
this.SettingFormvisit = str;
}else{
str.status = 1;
this.SettingFormvisit = str;
}
},
SettingTreeDownChange(data){
this.SettingEditStatus();
var str = {
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
}
if(data && data.length){
for(var i in data){
var item = data[i];
if(item.type == 'unlimit'){
str.groups.push('unlimit');
break;
}
if(item.type == 'user'){
str.uids.push(item.id);
}else{
str.groups.push(item.id);
}
str.data.push(item);
}
this.SettingFormdownload = str;
}else{
str.status = 1;
this.SettingFormdownload = str;
}
},
SettingTreeShareChange(data){
this.SettingEditStatus();
var str = {
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
}
if(data && data.length){
for(var i in data){
var item = data[i];
if(item.type == 'unlimit'){
str.groups.push('unlimit');
break;
}
if(item.type == 'user'){
str.uids.push(item.id);
}else{
str.groups.push(item.id);
}
str.data.push(item);
}
this.SettingFormshare = str;
}else{
str.status = 1;
this.SettingFormshare = str;
}
},
SettingTreeManageChange(data){
this.SettingEditStatus();
var str = {
uids:[],
data:[],
checked:[],
expanded:[],
}
if(data && data.length){
for(var i in data){
var item = data[i];
if(item.type == 'user'){
str.uids.push(item.id);
}
str.data.push(item);
}
this.SettingFormmanage = str;
}else{
str.status = 1;
this.SettingFormmanage = str;
}
},
SettingEditStatus(){
this.SettingDialog.edit = true;
},
SettingEightClosed(){
const self = this;
if(this.SettingDialog.edit){
self.$messageBox.confirm(
'有未保存的数据,是否保存后在关闭？',
'提示',
{
confirmButtonText: '确定保存',
cancelButtonText: '取消保存',
type: 'warning',
                            icon:'QuestionFilled'
}
).then(() => {
self.SettingSubmit();
this.SettingDialog.Visible = false;
}).catch(() => {
this.SettingEmptyData();
this.SettingDialog.Visible = false;
})
}else{
this.SettingEmptyData();
this.SettingDialog.Visible = false;
}

},
SettingEmptyData(){

this.SettingDialog.edit = false;
this.SettingScreens = {
defaultKeys:[],
data:[],
tagchilds:[],
checkedVals:[],
tagvaldata:{
data:{},
title:'',
active:'',
keyword:''
},
show:false
};
},
LanguageChange(val){
this.SettingForm.appname = val;
}
}
    }
</script></div>
<script>
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch,defineAsyncComponent, onBeforeUpdate } = Vue;
const dzzoffice = Vue.createApp({
data(){
return {
DocumentThemeColor:'',
activeName:'list',
total0:parseInt('<?php echo $total0;?>'),
total1:parseInt('<?php echo $total1;?>'),
keyword:'',
pageset:{
page:parseInt('<?php echo $page;?>'),
perpage:parseInt('<?php echo $perpage;?>'),
total:0,
pagesizes:[10,20,50,100]
}
}
},

created(){
let librarystyle = localStorage.getItem('librarystyle');
if(librarystyle){
this.style = librarystyle;
}else{
this.style = 'list';
}
let libraryActiveName = localStorage.getItem('libraryActiveName');
if(libraryActiveName){
this.activeName = libraryActiveName;
}else{
this.activeName = 'list';
}

//主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
this.TableGetData();
},
mixins:[FilepressMediaResponsive,CreatedMixin,MainMixin,GradeMixin,RightMixin],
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
handleSizeChange(perpage){
this.pageset.perpage = perpage;
this.TableGetData();
},
handleCurrentChange(page){
this.pageset.page = page;
this.TableGetData();
},
handleSearch(){
this.pageset.page = 1;
this.TableGetData();
},
handleTabsClick(val){
if(this.activeName == val) return false;
this.activeName = val;

localStorage.setItem('libraryActiveName',val);
this.Table.Data=[];
this.TableGetData();

},
TableAdd(type){
this.Catalogue.type = type;
this.Catalogue.dialogtype = 'add';
this.Catalogue.dialogVisible = true;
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
changeStyle(val){
if(this.style == val)return false;
this.style = val;
localStorage.setItem('librarystyle',val);
},
async RecycleOperation(type,id){
let self = this;
if(type == 'recovery'){
const {data: res} = await axios.post(MOD_URL+'&op=library&operation=recover',{
appid:id
});
if(res.success){
let index = this.Table.data.findIndex(item => item.appid == id);
if(index != -1){
self.Table.data.splice(index,1);
self.total1--;
self.total0++;
}

self.$message({
type:'success',
message:'恢复成功'
});
}else{
self.$message.error(res.msg || 'recovery_unsuccess');
}
}else{
self.$messageBox.confirm(
'此操作无法恢复，确定删除?',
'提示信息',
{
confirmButtonText: '确定',
cancelButtonText: '取消',
type: 'warning',
icon:'QuestionFilled'
}
).then(async () => {
const {data: res} = await axios.post(MOD_URL+'&op=library&operation=finallydel',{appid:id});
if(res.success){
let index = this.Table.data.findIndex(item => item.appid == id);
if(index != -1){
this.Table.data.splice(index,1);
this.total1--;
}
self.$message({
type:'success',
message:'删除成功'
});
}else{
self.$message.error(res.msg || '删除失败');
}
}).catch(() => {

})
}
},
},
components: {
'orguser-select':orguserselect,
language
},
mounted(){

}
});
dzzoffice.component('comavatar',comavatar);
dzzoffice.component('international',international);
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