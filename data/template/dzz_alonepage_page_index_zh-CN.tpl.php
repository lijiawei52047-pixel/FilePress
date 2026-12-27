<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:58:"D:\code\FilePress\/./dzz/alonepage/template/page/index.htm";i:1795747101;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798385992;s:80:"D:\code\FilePress\/./core/template/default/common/container/pc/header_return.htm";i:1797991412;s:70:"D:\code\FilePress\/./dzz/alonepage/template/components/index/right.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_alonepage_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/assets/css/index.css?<?php echo VERHASH;?>">
<script type="text/javascript" src="./data/template/dzz_alonepage_page_index_381ccb7e0f87b60d9a9218b7d36b99e8_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/locale/index.js?<?php echo VERHASH;?>" ></script><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=2">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<style>
.el-table{
overflow: unset;

}
.el-table .el-scrollbar,
.el-table .el-table__body-wrapper, 
.el-table .el-scrollbar__wrap{
overflow: unset;
}
.el-table .el-table__cell{
z-index: inherit;
}
</style>
<div id="dzzoffice">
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
<div class="page-container container">
<div class="admin-tabs-header">
<el-menu
:default-active="activeName"
mode="horizontal"
class="admin-tabs"
@select="handleTabsClick">
<el-menu-item index="list" style="width: 100px;font-size: 16px;">
列表
<el-text size="small" style="margin-left: 6px;">{{total0}}</el-text>
</el-menu-item>
<el-menu-item index="recycle" style="width: 100px;margin-left: 8px;font-size: 16px;">回收站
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
<el-button v-if="activeName!='recycle'" icon="CirclePlus" size="large" type="primary" @click="handleedit('add')">新建</el-button>
</div>
</div>
<div class="warp-box" v-loading="listloading" style="margin-bottom:20px;">
<el-table 
:data="tableData" 
row-key="id" 
:row-class-name="tableRowClassName">

<el-table-column 
label="名称"
prop="name"
class-name="table-td">
<template #default="scope">
{{ scope.row.pagename }}
</template>
</el-table-column>
<el-table-column 
label="地址"
class-name="table-td" >
<template #default="scope">
<div style="display: flex;justify-content: space-between;">
<el-text type="primary" truncated>
<a style="text-decoration: none;color: var(--el-text-color);" :href="scope.row.url" target="_blank">{{scope.row.url}}</a>
</el-text>
<div class="copy-paste">
<el-button type="info" plain @click="RightCopyUrl(scope.row.url,true)">复制</el-button>
<el-popover
placement="top"
popper-class="qrcode-box"
:width="224"
:teleported="false"
@before-enter="handleTableGeturlqrcode(scope.row.id)"
trigger="hover"
:popper-style="{'z-index':1000}">
<div style="width: 200px;font-size: 0;">
<el-image draggable="false" v-if="SettingQrcode.qrcodeurl" style="width: 200px; height: 200px" :src="SettingQrcode.qrcodeurl" fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
<el-text tag="p" style="text-align: center;padding-top: 12px;">手机扫码 查看网站</el-text>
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

</template>
</el-table-column>
<el-table-column label="更新时间" prop="dateline" width="180px" align="center"></el-table-column>
<el-table-column label="操作" width="200px">
<template #default="scope">
<el-tooltip
v-if="!parseInt(scope.row.isdelete)"
effect="dark"
content="编辑"
placement="bottom">
<el-button @click.stop="detail(scope.row)" type="info"  icon="EditPen" plain></el-button>
</el-tooltip>
<!-- <el-tooltip
effect="dark"
content="设置"
placement="bottom">
<el-button @click="handleedit('edit',scope.row)" type="info"  icon="Setting" plain></el-button>
</el-tooltip> -->
<el-tooltip
v-if="!parseInt(scope.row.isdelete)"
effect="dark"
content="发布"
placement="bottom">
<el-button @click="handlePosition(scope.row.id)" type="info"  icon="Position" plain></el-button>
</el-tooltip>
<el-tooltip
v-if="parseInt(scope.row.isdelete)"
effect="dark"
content="还原"
placement="bottom">
<el-button @click="handleRestore(scope.row.id)" type="info"  icon="refresh" plain></el-button>
</el-tooltip>
<template v-if="!parseInt(scope.row.issystem)">
<el-popconfirm title="此操作无法恢复，确定删除?" @confirm="handleDelete(scope.row.id)">
<template #reference>
<div style="display: inline-block;margin-left: 12px;">
<el-tooltip
effect="dark"
content="删除"
placement="bottom"
size="small">
<el-button type="danger" icon="Delete" plain></el-button>
</el-tooltip>
</div>
</template>
</el-popconfirm>
</template>
</template>
</el-table-column>
</el-table>

</div>
<div class="pageContainer" v-if="pageset.total>pageset.perpage" style="padding:0 0 20px 0;display:flex;justify-content: center">
<el-pagination
large
background
@size-change="handleSizeChange"
@current-change="handleCurrentChange"
:current-page="currentPage"
:page-sizes="pageset.pagesizes"
:page-size="pageset.perpage"
layout="total, sizes, prev, pager, next, jumper"
:total="pageset.total">
</el-pagination>
</div>
</div>
</el-scrollbar>

</el-main>
</el-container><el-drawer 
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
<el-text class="title" tag="b" truncated size="large">{{SettingForm.pagename}}</el-text>
<div style="flex: 1 1 auto;width: 100%;overflow: hidden;">
<el-tabs v-model="SettingDialog.active">
<el-tab-pane label="基本信息" name="basic"></el-tab-pane>
</el-tabs>
</div>
<div style="min-width: 160px;max-width: 160px;text-align: right;">
<el-button @click="SettingEightClosed" :disabled="SettingForm.loading">关闭</el-button>
<el-button type="primary" @click="SettingSubmit" :loading="SettingForm.loading" :disabled="!SettingDialog.edit">
                保存</el-button>
</div>
    </template>
    <template #default>
        <el-form 
            :model="SettingForm" 
            label-width="140px" 
            label-suffix="：">
            <el-form-item label="名称">
                <div class="language-box">
                    <el-input v-model="SettingForm.pagename" @input="SettingEditStatus"></el-input>
                    <language 
                    v-if="SettingForm.langkey&&SettingForm.langkey.pagename" 
                    :langkey="SettingForm.langkey.pagename"
                    @change="SettingFormPagenameChange"></language>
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
                            @before-enter="TableGeturlqrcode"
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
        </el-form>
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
                    pagename:'',
address:'',
                    id:0,
                    langkey:''
                },
                SettingDialog:{
Visible:false,
                    loading:false,
edit:false,
active:'basic',
pathinfo:parseFloat('<?php echo $_G['setting']['pathinfo'];?>'),
},
                SettingQrcode:{
isqrcode:false,
qrcodeurl:''
},
                SettingAddressOld:''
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
            async SettingGetData(){
                if(!this.SettingForm.id)return false;
                const {data: res} = await axios.post(BasicUrl+'addpage',{
                    id:this.SettingForm.id
                });
                this.SettingAddressOld = res.data.url || '';
                this.SettingForm.address = res.data.url || '';
                this.SettingForm.langkey = res.data.langkey || '';
            },
            SettingEightClosed(){
                this.SettingDialog.Visible = false;
                this.SettingDialog.loading = false;
                this.SettingDialog.edit = false;
                this.SettingQrcode.isqrcode = false;
                this.SettingQrcode.qrcodeurl = '';
            },
            RightCopyUrl(url,issiteurl){
const self = this;
var input = document.createElement('input'); input.setAttribute('id', 'copyInput');
                let furl = '<?php echo $_G['siteurl'];?>'+url;
                if(issiteurl){
                    furl = url;
                }
input.setAttribute('value', furl);
document.getElementsByTagName('body')[0].appendChild(input);
document.getElementById('copyInput').select();
document.execCommand('copy')
self.$message({
message: '成功复制到剪切板',
type: 'success'
});
document.getElementById('copyInput').remove();
},
            TableDownQrcodeurl(url){
let a = document.createElement('a')
a.href = url;
a.download = '二维码'
a.click()
},
            //获取二维码
async TableGeturlqrcode(){
                const self = this;
                if(this.SettingQrcode.isqrcode)return false;
var {data: res} = await axios.post(BasicUrl+'geturlqrcode',{
id:this.SettingForm.id
});
if(res.success){
this.SettingQrcode.isqrcode = true;
                    this.SettingQrcode.qrcodeurl = res.qrcode;
}else{
self.$message.error(res.msg || '失败');
}

},
            SettingEditStatus(){
this.SettingDialog.edit = true;
},
            async SettingSubmit(){
                const self = this;
                let param = {
                    addpage:true,
                    formhash:'<?php echo FORMHASH;?>',
                    id:this.SettingForm.id,
                    address:this.SettingForm.address,
                    pagename:this.SettingForm.pagename
                };
                const {data: res} = await axios.post(BasicUrl+'addpage',param);
                if(res.success){
                    let curr = this.tableData.find(function(current){
                        return parseFloat(current.id) == parseFloat(self.SettingForm.id);
                    });
                    if(curr){
                        curr.pagename = this.SettingForm.pagename;
                    }
                    self.$message({
                        type:'success',
                        message:'编辑成功'
                    });
                    this.SettingDialog.Visible = false;
                }else{
                    self.$message.error(res.msg || 'add_error');
                }
            },
            SettingFormPagenameChange(val){
                this.SettingForm.pagename = val;
            }
}
    }
</script></div>
<script>
const BasicUrl = MOD_URL+'&op=alonepageinterface&do=';
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
const dzzoffice = createApp({
data() {
return {
DocumentThemeColor: '',
activeName:'list',
tableData: [],
total1:parseInt('<?php echo $total1;?>'),
total0:parseInt('<?php echo $total0;?>'),
keyword:'',
listloading:false,
pageset:{
page:1,
perpage:20,
total:0,
pagesizes:[10,20,50,100]
}
}
},
mixins:[RightMixin],
created() {
//主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
let  alonepage_tab= localStorage.getItem('alonepage_tab');
if(alonepage_tab){
this.activeName = alonepage_tab;
}else{
this.activeName = 'list';
}
this.getData();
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
methods: {

handleSizeChange(perpage){
this.pageset.perpage = perpage;
this.getData();
},
handleCurrentChange(page){
this.pageset.page = page;
this.getData();
},
//获取二维码
async handleTableGeturlqrcode(id) {
const self = this;
var {data: res} = await axios.post(BasicUrl + 'geturlqrcode', {
id: id
});
if (res.success) {
this.SettingQrcode.qrcodeurl = res.qrcode;
} else {
ElementPlus.ElMessage.error(res.msg || '二维码获取失败');
}
},
handleedit(type, item) {//编辑、添加
if (type == 'edit') {
this.SettingForm.id = item.id
this.SettingDialog.Visible = true;
this.SettingForm.pagename = item.pagename;
return false;
}
let text = '';
let title = '新建';
let start = true;
let self=this;
ElementPlus.ElMessageBox.prompt('名称', title, {
confirmButtonText: '确定',
cancelButtonText: '取消',
inputValue: text,
inputValidator: function (val) {
if (start) {
start = false;
return true;
}
if (val) {
let status = false;
for (let index = 0; index < self.tableData.length; index++) {
const element = self.tableData[index];
if (type == 'edit' && element.id == item.id) {
continue;
}
if (element.pagename == val) {
status = true;
break;
}
}
if (status) {
return '名称不能相同'
} else {
return true;
}
} else {
return '名称不能为空';
}

},
inputPlaceholder: '请输入名称'
}).then(async ({value}) => {
var param = {};
if (type == 'edit') {
param = {
addpage: true,
formhash: '<?php echo FORMHASH;?>',
id: item.id,
pagename: value
}
} else {
param = {
addpage: true,
formhash: '<?php echo FORMHASH;?>',
pagename: value
}
}
const {data: res} = await axios.post(BasicUrl + 'addpage', param);
if (res.success) {
if (type == 'edit') {
item.pagename = value;
ElementPlus.ElMessage({
type: 'success',
message: '编辑成功'
});
} else {
self.tableData.unshift({
id: res.data.id,
url: SITEURL + res.data.url,
pagename: res.data.pagename,
dateline:res.data.dateline
});
this.total0++;
ElementPlus.ElMessage({
type: 'success',
message: '添加成功'
});
}
} else {
ElementPlus.ElMessage.error(res.msg || 'add_error');
}
}).catch(() => {

})
},
detail(data) {//设置单页
window.location.href = MOD_URL + '&op=setting&id=' + data.id
},
handleTabsClick(val) {
if (this.activeName == val) return false;
this.activeName = val;
window.localStorage.setItem('alonepage_tab', val);
this.pageset.page = 1;
this.getData();
},
async handleDelete(id) {//删除
index = this.tableData.findIndex(current => current.id == id);
const {data: res} = await axios.post(BasicUrl + 'pageDelete', {
id: id
});
if (res.success) {
this.tableData.splice(index, 1);
ElementPlus.ElMessage({
type: 'success',
message: '删除成功'
});
if(this.activeName=='list'){
this.total0--;
this.total1++;
}else{
this.total0++;
this.total1--;
}

} else {
ElementPlus.ElMessage.error(res.msg || '删除错误');
}
},
async handleRestore(id) {//删除
index = this.tableData.findIndex(current => current.id == id);
const {data: res} = await axios.post(BasicUrl + 'pageRestore', {
id: id
});
if (res.success) {
this.tableData.splice(index, 1);
ElementPlus.ElMessage({
type: 'success',
message: '删除成功'
});
this.total0++;
this.total1--;
} else {
ElementPlus.ElMessage.error(res.msg || '删除错误');
}
},
async handlePosition(data) {//发布
window.open('index.php?mod=publish&op=choose&ptype=4&value=' + data)
},
handleSearch(){
this.pageset.page = 1;
this.getData();
},
async getData() {//获取数据
const self=this;
this.tableData=[];
this.listloading=true;
const {data: res} = await axios.post(BasicUrl + 'pagelist', {
isdelete: self.activeName=='recycle' ?1:0,
page: self.pageset.page,
perpage: self.pageset.perpage,
keyword: self.keyword,
});
this.listloading=false;
this.tableData = res.data;
this.pageset.total = parseInt(res.total);
},
tableRowClassName(data){
let row = data.row;
if(parseFloat(row.issystem)){
return 'tr-disabled';
}else{
return '';
}
}
},
onMounted(){


}
});
dzzoffice.use(ElementPlus, {
locale: <?php echo $_G['language_list'][$_G['language']]['elementflagCamel'];?>,
});
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice.component(key, component)
}
dzzoffice.component('comavatar', comavatar);
dzzoffice.component('language', language);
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