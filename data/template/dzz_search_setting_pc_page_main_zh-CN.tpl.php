<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:8:{s:65:"D:\code\FilePress\/./dzz/search/template/setting/pc/page/main.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:80:"D:\code\FilePress\/./core/template/default/common/container/pc/header_return.htm";i:1795747101;s:71:"D:\code\FilePress\/./dzz/search/template/setting/pc/components/main.htm";i:1795747102;s:74:"D:\code\FilePress\/./dzz/search/template/setting/pc/components/created.htm";i:1795747102;s:72:"D:\code\FilePress\/./dzz/search/template/setting/pc/components/right.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_search_setting_pc_page_main_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/setting/pc/assets/css/library.css?<?php echo VERHASH;?>">
<script type="text/javascript" src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_search_setting_pc_page_main_381ccb7e0f87b60d9a9218b7d36b99e8_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/locale/index.js?<?php echo VERHASH;?>" ></script>
<style>
.notification{
position: relative;
background: var(--el-bg-color);
border: var(--el-border);
border-radius: 5px;

}
.hidden{
display: none;
}
</style>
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
</script></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container class="page-main"><el-header class="page-header"  height="60px">
    <div class="h-left">
        <el-link :underline="false" href="index.php?mod=manage" style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon></el-link>
        <el-link :underline="false" href="index.php?mod=manage"  style="color:var(--el-text-color-primary);font-size:var(--el-font-size-large)"><?php echo $appname?$appname:lang('appname')?></el-link>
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
</el-header>    <el-main>
<div class="container">

<div class="notification"><div class="content" style="padding: 16px 25px;">
<el-table
v-loading="HtmlLoading"
:data="tableData"
style="width: 100%">
<el-table-column
label="模板名称"
show-overflow-tooltip>
<template #default="scope">
<span style="margin-left: 8px;">{{scope.row.title}}</span>
</template>
</el-table-column>
<el-table-column
label="搜索范围"
show-overflow-tooltip>
<template #default="scope">
<span style="margin-left: 8px;">{{scope.row.searchRange_names}}</span>
</template>
</el-table-column>
<el-table-column
label="搜索后缀名"
show-overflow-tooltip>
<template #default="scope">
<span style="margin-left: 8px;">{{scope.row.exts}}</span>
</template>
</el-table-column>
<el-table-column
label="列表模式"
width="120">
<template #default="scope">
<span >{{scope.row.flayout}}</span>
</template>
</el-table-column>
<el-table-column
label="操作"
width="160">
<template #default="scope">
<el-button type="info" size="small" @click="TableEdit(scope.row)">设置</el-button>
<template v-if="scope.row.tid">
<el-popconfirm
@confirm="TableDelete(scope.row)"
title="此操作无法恢复，确定删除？">
<template #reference>
<el-button type="danger"  size="small">删除</el-button></template>
</el-popconfirm>
</template>

</template>
</el-table-column>
</el-table>
<div style="margin-top: 16px;" v-show="!HtmlLoading">
<el-button icon="plus" type="primary" size="large" @click="handleTemplateAdd">添加</el-button>
</div>
<!--<div style="margin-top: 24px;font-size: 18px;color: var(--content-textHover);">注释：<el-link style="vertical-align: text-top;font-weight: 700;" type="primary" :underline="false" href="https://www.yuque.com/pichome/np87ue/ge3lgm" target="_blank">操作说明详见说明文档</el-link></div>
<div class="tipTxt" style="line-height: 25px;font-size: 14px;">
<p class="">1、默认存储位置的图片处理、媒体处理和文档处理为关闭状态</p>
<p class="">2、图片处理关闭时，不执行普通目录的图片信息获取和缩略图生成</p>
<p class="">3、媒体处理关闭时，不执行媒体文件的信息获取、缩略图生成和音视频转码</p>
<p class="">4、文档处理关闭时，不执行文档缩略图获取，不支持在线预览</p>
<p class="">5、如需开启，可开启对应位置的设置项，当设置开启时每次更新库后将尝试执行未完成的相关操作</p>
<p class="">6、目前能够支持的存储位置管理有本地存储、腾讯云COS。后续还会继续增加更多的存储位置支持</p>
</div>-->
</div>
<script type="text/javascript">
var MainMixin = {
data(){
return {

}
},
created() {

},
methods:{

async TableDelete(item){
var self = this;
self.loading = true;
var res = await axios.post(MOD_URL+'&op=setting&do=delete',{tid:item.tid});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
let index=self.tableData.findIndex(function(val){
return  item.tid == val.tid;
});
if(index>-1) self.tableData.splice(index,1);
self.$message({
message:'删除成功',
type:'success'
});
}else{
self.$message.error(json.msg);
}
self.loading = false;
},

TableEdit(item){
this.SettingDialog.Visible=true;
this.SettingForm.tid=item.tid;
this.SettingForm.title=item.title;

},
handleTemplateAdd() {
this.Catalogue.dialogVisible = true;
},
}
};
</script></div>
</div>
</el-main>
  </el-container>
</el-container>
<!-- 创建 --><el-dialog
title="创建模板"
:close-on-click-modal="false"
v-model="Catalogue.dialogVisible"
>


<el-form label-width="auto" :model="Catalogue" ref="catalogueFormSearch">
<el-form-item label="模板名称" prop="title" :rules="[{ required: true, message: '模板名称不能为空'}]">
<el-input v-model="Catalogue.title" placeholder="模板名称"></el-input>
</el-form-item>
<el-form-item label="排序" >
<el-input v-model="Catalogue.disp" type="number" placeholder="请输入数字，越大越靠后"></el-input>
</el-form-item>
<el-form-item label="搜索范围" >
 <el-select style="width:100%"  v-model="Catalogue.searchRange" multiple>
<el-option
     v-for="item in kus"
:key="item.id"
:label="item.name"
:value="item.id"></el-option>
 </el-select>
<el-text tag="p" type="info" size="small" truncated>搜索范围，可以选择多个库,留空不限制</el-text>
</el-form-item>

<el-form-item label="搜索后缀名">
<el-input type="textarea" v-model="Catalogue.searchExts" @input="SettingEditStatus"></el-input>
<el-text tag="p" type="info" size="small" truncated>多个使用英文 " , " 隔开</el-text>
</el-form-item>
</el-form>


<template #footer>
        <span class="dialog-footer">
            <el-button @click="Catalogue.dialogVisible = false">取消</el-button>
            <el-button type="primary" @click="CatalogueSubmit">提交</el-button>
        </span>
    </template>

</el-dialog>
<script type="text/javascript">
var CreatedMixin = {
data(){
return {
Catalogue:{
title:'',
disp:0,
searchRange:'',
searchExts:'',
dialogVisible:false
},
}
},
methods:{

async CatalogueSubmit(){
var self = this;
self.loading = true;
var res = await axios.post(MOD_URL+'&op=setting&do=create',{
title:this.Catalogue.title,
disp:this.Catalogue.disp,
searchRange:this.Catalogue.searchRange,
exts:this.Catalogue.searchExts
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
//self.tableData.push(json.data);;
this.Catalogue={
title:'',
disp:0,
searchRange:'',
searchExts:'',
dialogVisible:false
}
window.location.reload();
}else{
self.$message.error(json.msg);
}
self.loading = false;
},
}
}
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
@closed="SettingRightClosed">
    <template #header>
<el-text class="title" tag="b" truncated size="large">设置{{SettingForm.title}}</el-text>
<div style="flex: 1 1 auto;width: 100%;overflow: hidden;">
<el-tabs v-model="SettingDialog.active">
<el-tab-pane label="基础设置" name="basic"></el-tab-pane>
<el-tab-pane label="偏好设置" name="preference"></el-tab-pane>
<el-tab-pane label="筛选器设置" name="screen"></el-tab-pane>
</el-tabs>
</div>
<div style="min-width: 160px;max-width: 160px;text-align: right;">
<el-button @click="SettingRightClosed" :disabled="SettingForm.loading">关闭</el-button>
<el-button type="primary" @click="SettingSubmit" :loading="SettingForm.loading" :disabled="!SettingDialog.edit">
                保存</el-button>
</div>
    </template>
    <template #default>
<template v-if="SettingDialog.active == 'basic'">
<el-form 
:model="SettingForm" 
label-width="140px" 
:label-position="'<?php echo $_G["language"];?>' == 'zh-CN'?'left':'top'"
label-suffix="：">
<el-form-item label="模板名称" >
<div class="language-box">
<el-input v-model="SettingForm.title" @input="SettingEditStatus"></el-input>
<language 
v-if="SettingForm.langkey" 
:langkey="SettingForm.langkey.title" 
@change="SettingFormTitleChange"></language>
</div>
</el-form-item>
<el-form-item label="排序" >
<el-input v-model="SettingForm.disp" type="number" @input="SettingEditStatus" placeholder="请输入数字，越大越靠后"></el-input>
<el-text tag="p" type="info" size="small" truncated>请输入数字，越大越靠后</el-text>
</el-form-item>
<el-form-item label="搜索范围" >
 <el-select style="width:100%"  v-model="SettingForm.searchRange" multiple @change="SettingEditStatus">
<el-option
     v-for="item in SettingForm.kus"
:key="item.id"
:label="item.name"
:value="item.id"></el-option>
 </el-select>
<el-text tag="p" type="info" size="small" truncated>搜索范围，可以选择多个库,留空不限制</el-text>
</el-form-item>

<el-form-item label="搜索后缀名">
<el-input type="textarea" v-model="SettingForm.searchExts" @input="SettingEditStatus"></el-input>
<el-text tag="p" type="info" size="small" truncated>多个使用英文 " , " 隔开</el-text>
</el-form-item>

</el-form>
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
<el-form-item label="显示信息">
<el-checkbox-group v-model="SettingForm.display" @change="SettingEditStatus">
<el-checkbox border style="margin-bottom: 6px;" label="name" name="type">文件名</el-checkbox>
<!-- <el-checkbox border style="margin-bottom: 6px;" label="tagging" name="type">标注数</el-checkbox> -->
<el-checkbox border style="margin-bottom: 6px;" label="extension" name="type">扩展名</el-checkbox>
<el-checkbox border style="margin-bottom: 6px;" label="other" name="type">其他信息</el-checkbox>
</el-checkbox-group>
</el-form-item>
<el-form-item v-if="SettingForm.display.indexOf('other')>-1" label="其他信息">
<el-radio-group v-model="SettingForm.other" @change="SettingEditStatus">
<el-radio border style="margin-bottom: 6px;" label="size">尺寸</el-radio>
<el-radio border style="margin-bottom: 6px;" label="filesize">文件大小</el-radio>
<el-radio border style="margin-bottom: 6px;" label="tag">标签</el-radio>
<el-radio border style="margin-bottom: 6px;" label="grade">评分</el-radio>
<el-radio border style="margin-bottom: 6px;" label="btime">添加时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="dateline">创建时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="mtime">修改时间</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="默认排序方式">
<el-radio-group v-model="SettingForm.sort" @change="SettingEditStatus">
<el-radio border style="margin-bottom: 6px;" label="btime">添加日期</el-radio>
<el-radio border style="margin-bottom: 6px;" label="dateline">创建时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="mtime">修改时间</el-radio>
<el-radio border style="margin-bottom: 6px;" label="name">文件名</el-radio>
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
<div :class="SettingScreens.tagvaldata.data[SettingScreens.tagvaldata.active].auto == '0'?'show':'hidden'">
<el-radio-group 
@change="SettingDialog.edit = true"
v-model="SettingScreens.tagvaldata.data[SettingScreens.tagvaldata.active].sort"
style="padding:10px;">
<el-radio label="hot">热度排序</el-radio>
<el-radio label="name">名称排序</el-radio>
</el-radio-group>
</div>
<div :class="SettingScreens.tagvaldata.data[SettingScreens.tagvaldata.active].auto == '1'?'show':'hidden'">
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
</div>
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
        <el-button @click="SettingRightClosed" :disabled="SettingForm.loading">关闭</el-button>
        <el-button type="primary" @click="SettingSubmit" :loading="SettingForm.loading" :disabled="!SettingDialog.edit">保存</el-button>
      </div>
    </template>
</el-drawer>
<script>
    const RightMixin = {
        data(){
            return {
SettingForm:{
tid:'',
title:'',
disp:0,
searchRange:[],
searchExts:'',
loading:false,
charset:'',
                    layout: 'waterFall',
                    display: [],
                    other:'btime',
langkey:'',
                    sort: 'btime',
                    desc: 'desc',
                    opentype:'current',
filterstyle:0,
kus:[]
},
SettingDialog:{
Visible:false,
                    loading:false,
edit:false,
active:'basic',
type:'',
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
SettingScreensHeight:'0px'

            }
        },
watch:{
'SettingDialog.active':{
handler(val){
let self = this;
if(val == 'screen'){
this.TreeloadNode();
}
},
deep:true
}
},
        methods:{
SettingFormTitleChange(value){
let self = this;
this.SettingForm.title = value;
let curr = this.tableData.find(function(current){
return parseFloat(current.tid) == parseFloat(self.SettingForm.tid);
});
if(curr){
curr.title = value;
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

async SettingTagGet(keyword,cd){
if(!keyword){
cd([]);
return false;
}
let param = {
keyword:keyword,
}

var {data: res} = await axios.post(MOD_URL+'&op=setting&do=gettag',param);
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
var {data: res} = await axios.post(MOD_URL+'&op=setting&do=gettagcat',param);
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
var res = await axios.post(MOD_URL+'&op=setting&do=fetch',{
                    tid:this.SettingForm.tid
                });
if(res == 'intercept'){
return false;
}
var data = res.data;
if(data.success){
var ditem = data.data;

let layout = 'waterFall';
let display = [];
let other = 'btime';
let sort = 'btime';
let desc = 'desc';
let opentype = 'current';
let filterstyle = 0;
if(ditem.pagesetting){
layout = ditem.pagesetting.layout || 'waterFall';
display = ditem.pagesetting.display || [];
other = ditem.pagesetting.other || 'btime';
sort = ditem.pagesetting.sort || 'btime';
desc = ditem.pagesetting.desc || 'desc';
opentype = ditem.pagesetting.opentype || 'current';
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
}



self.SettingForm = {
tid:data.data.tid,
title:data.data.title,
disp:data.data.disp,
searchRange:data.data.searchRange,
searchExts:data.data.exts,
loading:false,
                        layout: layout,
                        display: display,
                        other:other,
langkey:data.data.langkey || '',
                        sort: sort,
                        desc: desc,
                        opentype:opentype,
kus:data.data.kus,
filterstyle:filterstyle,
};



                    self.SettingDialog.loading = true;
self.SettingDialog.edit = false;
self.SettingDialog.active = 'basic';

}else{
self.$message.error('数据获取失败');
}
},

SettingScreenChange(value){
for (let index = 0; index < this.SettingScreens.length; index++) {
const item = this.SettingScreens[index];
if(value.indexOf(item.key)<0){
item.checked = 0;
}else{
item.checked = 1;
}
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

async SettingSubmit(){
var self = this;
self.SettingForm.loading = true;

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

var param = {
settingsubmit:true,
formhash:'<?php echo FORMHASH;?>',
tid:self.SettingForm.tid,
title:self.SettingForm.title,
disp:self.SettingForm.disp,
searchRange:self.SettingForm.searchRange,
exts:self.SettingForm.searchExts,
pagesetting:{
layout:self.SettingForm.layout,
display:self.SettingForm.display,
other:self.SettingForm.other,
sort:self.SettingForm.sort,
desc:self.SettingForm.desc,
opentype:self.SettingForm.opentype,
filterstyle:self.SettingForm.filterstyle,
},
screen:screen
};

var res = await axios.post(MOD_URL+'&op=setting&do=fetch',param);
if(res == 'intercept'){
return false;
}
var data = res.data;
if(data.success){
//self.TableDataForEach();
self.$message({
type:'success',
message:'保存成功'
});
self.SettingDialog.edit = false;
window.location.reload();
}else{
self.$message.error('保存失败');
}
self.SettingForm.loading = false;
},


SettingEditStatus(){
this.SettingDialog.edit = true;
},
SettingRightClosed(){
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
tableData:eval('(<?php echo $data_json;?>)'),
kus:eval('(<?php echo $kus_json;?>)'),
}
},

created(){
//主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}

},
mixins:[CreatedMixin,MainMixin,RightMixin],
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

}
},
components: {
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