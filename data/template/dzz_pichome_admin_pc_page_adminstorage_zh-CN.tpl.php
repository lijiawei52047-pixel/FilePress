<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:10:{s:72:"D:\code\FilePress\/./dzz/pichome/template/admin/pc/page/adminstorage.htm";i:1797932632;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:80:"D:\code\FilePress\/./core/template/default/common/container/pc/header_return.htm";i:1797991412;s:79:"D:\code\FilePress\/./dzz/pichome/template/admin/pc/components/storage/table.htm";i:1797932632;s:83:"D:\code\FilePress\/./dzz/pichome/template/admin/pc/components/storage/addDialog.htm";i:1795747102;s:83:"D:\code\FilePress\/./dzz/pichome/template/admin/pc/components/storage/ossDialog.htm";i:1798019907;s:87:"D:\code\FilePress\/./dzz/pichome/template/admin/pc/components/storage/editDialogDzz.htm";i:1795747102;s:89:"D:\code\FilePress\/./dzz/pichome/template/admin/pc/components/storage/editDialogOther.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_pichome_admin_pc_page_adminstorage_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<style type="text/css">
.title .el-form-item__label{
color: var(--starsActive);
font-size: 18px;
}
.maxWidth {
width: 100%;
}
.el-tag{
background: transparent !important;
border: 0;
}
.el-tooltip__popper .popper__arrow {
    display: none;
}
.notification{
position: relative;
background: var(--el-bg-color);
border: var(--el-border);
border-radius: 5px;

}
</style></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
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
<el-main>
<div class="container">

<div class="notification "><div class="content" style="padding: 16px 25px;">
<el-table
v-loading="HtmlLoading"
:data="tableData"
style="width: 100%">
<el-table-column
label="存储位置"
show-overflow-tooltip>
<template #default="scope">
<!-- tableData: [{
img: 'dzz/images/default/system/ALIOSS.png',
name: '阿里云',
value:1
}, {
img: 'dzz/images/default/system/baiduPCS.png',
name: '百度云',
value:1
}, {
img: 'dzz/images/default/system/bucket.png',
name: '本地',
value:1
}, {
img: 'dzz/images/default/system/OneDrive.png',
name: 'OneDrive',
value:1
}], -->
<template v-if="scope.row.bz == 'dzz'">
<el-image
style="height: 30px;vertical-align: middle;"
src="dzz/images/default/system/bucket.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<template v-else-if="scope.row.bz == 'QCOS'">
<el-image
style="height: 30px;vertical-align: middle;"
src="dzz/images/default/system/QCOS.png"
fit="contain">
<template #error><div class="el-image__placeholder"></div></template>
</el-image>
</template>
<el-image v-if="scope.row.bz == 'ALIOSS'" style="height:30px;vertical-align:middle"
src="dzz/images/default/system/ALIOSS.png" fit="contain"></el-image>
<span style="margin-left: 8px;">{{scope.row.cloudname}}</span>
</template>
</el-table-column>
<el-table-column
label="默认位置"
align="center">
<template #default="scope">
<template v-if="parseInt(scope.row.isdefault)">
<el-tag size="small" type="success">默认位置</el-tag>
</template>
<template v-else>
<el-button size="small" @click="setDefault(scope.row.id)">设为默认</el-button>
</template>
</template>
</el-table-column>
<el-table-column
label="图片处理"
align="center">
<template #default="scope">
<template v-if="parseInt(scope.row.imagestatus)">
<el-tag size="small">开启</el-tag>
</template>
<template v-else>
<el-tag size="small" type="danger">关闭</el-tag>
</template>
</template>
</el-table-column>
<el-table-column
prop="address"
label="媒体处理"
align="center">
<template #default="scope">
<template v-if="parseInt(scope.row.mediastatus)">
<el-tag size="small">开启</el-tag>
</template>
<template v-else>
<el-tag size="small" type="danger">关闭</el-tag>
</template>
</template>
</el-table-column>
<el-table-column
label="文档处理"
align="center">
<template #default="scope">
<template v-if="parseInt(scope.row.docstatus)">
<el-tag size="small">开启</el-tag>
</template>
<template v-else>
<el-tag size="small" type="danger">关闭</el-tag>
</template>
</template>
</el-table-column>
<el-table-column
label="操作"
width="160">
<template #default="scope">
<el-button type="info" size="small" @click="TableEdit(scope.row.id,scope.row.bz)">编辑</el-button>
<template v-if="scope.row.bz != 'dzz'">
<el-popconfirm width="250px"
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
<el-dropdown trigger="click" @command="BtnAddCommand">
<el-button icon="plus" size="large"></el-button>
<template #dropdown>
<el-dropdown-menu><?php if(is_array($storagelist)) foreach($storagelist as $val) { ?><el-dropdown-item command="<?php echo $val['bz'];?>"><?php echo $val['name'];?></el-dropdown-item>
<?php } ?>
</el-dropdown-menu>
</template>

</el-dropdown>

</div>
<div style="margin-top: 24px;font-size: 18px;color: var(--content-textHover);">注释：<el-link style="vertical-align: text-top;font-weight: 700;" type="primary" :underline="false" href="https://www.yuque.com/pichome/np87ue/ge3lgm" target="_blank">操作说明详见说明文档</el-link></div>
<div class="tipTxt" style="line-height: 25px;font-size: 14px;">
        <p class="">1、默认存储位置的图片处理、媒体处理和文档处理为关闭状态</p>
		<p class="">2、图片处理关闭时，不执行普通目录的图片信息获取和缩略图生成</p>
		<p class="">3、媒体处理关闭时，不执行媒体文件的信息获取、缩略图生成和音视频转码</p>
		<p class="">4、文档处理关闭时，不执行文档缩略图获取，不支持在线预览</p>
		<p class="">5、如需开启，可开启对应位置的设置项，当设置开启时每次更新库后将尝试执行未完成的相关操作</p>
		<p class="">6、目前能够支持的存储位置管理有本地存储、腾讯云COS。后续还会继续增加更多的存储位置支持</p>
</div>
</div>
<script type="text/javascript">
var TableMixin = {
data(){
return {
tableData: [],
}
},
created() {
this.tableData = [];
this.TableGetData();
},
methods:{
async TableGetData(){
var that = this;
this.HtmlLoading = true;
var res = await axios.post(MOD_URL+'&op=storagesetting&do=getstoragelist');
if(res == 'intercept'){
return false;
}
var json = res.data;
json.forEach(function(item){
that.tableData.push(item)
});
that.HtmlLoading = false;
},
async TableDelete(item){
var self = this;
self.loading = true;
var res = await axios.post(MOD_URL+'&op=storagesetting&do=deletespace',{id:item.id});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
let index=self.tableData.findIndex(function(val){
return  item.id == val.id;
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
async setDefault(id){
var self = this;
self.loading = true;
var res = await axios.post(MOD_URL+'&op=storagesetting&do=setdefault',{id:id});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){

self.tableData.find(function(val,inx){
if(id == val.id){
self.tableData[inx]['isdefault']=1;
}else{
self.tableData[inx]['isdefault']=0;
}
});
}else{
self.$message.error(json.msg);
}
self.loading = false;
},
TableEdit(id,bz){
if (bz === 'ALIOSS') {
this.OssOpen(id);
return;
}
if(bz == 'dzz'){
this.EditDialogDzz.id = id;
this.EditDialogDzzGetData();
}else{
this.EditDialogOther.id = id;
this.EditDialogOtherGetData();
}
},
BtnAddCommand(val) {
if (val === 'ALIOSS') {
this.OssOpen(0);
return;
}
this.AddDialog.bz = val;
this.AddDialog.dialogVisible = true;
},
}
};
</script>
</div>
</div>
</el-main>
</el-container>
<!-- 添加弹窗 --><el-dialog
title="添加存储位置"
:close-on-click-modal="false"
@closed="AddDialogClose"
width="100%"
style="max-width:600px"
v-model="AddDialog.dialogVisible">
<el-form ref="AddDialogref" :model="AddDialog" label-width="200px">
<el-form-item class="title" label="腾讯云API"></el-form-item>
<el-form-item
prop="coludname"
label="存储位置：" >
<el-input class="maxWidth " v-model="AddDialog.coludname"></el-input>
</el-form-item>
<el-form-item
prop="appid"
label="appid："
:rules="{required: true, message: 'appid 不能为空', trigger: 'blur'}">
<el-input class="maxWidth " v-model="AddDialog.appid"></el-input>
</el-form-item>
<el-form-item
prop="appkey"
label="secretid："
:rules="{required: true, message: 'secretid 不能为空', trigger: 'blur'}">
<el-input class="maxWidth " v-model="AddDialog.appkey"></el-input>
</el-form-item>
<el-form-item
prop="appsecret"
label="sercertkey："
:rules="{required: true, message: 'sercertkey 不能为空', trigger: 'blur'}">
<el-input class="maxWidth " v-model="AddDialog.appsecret"></el-input>
</el-form-item>
<el-form-item class="title" label="存储桶设置"></el-form-item>
<el-form-item
prop="bucket"
label="存储桶名称："
:rules="{required: true, message: '存储桶名称不能为空', trigger: 'blur'}">
<el-input class="maxWidth " v-model="AddDialog.bucket"></el-input>
</el-form-item>
<el-form-item
prop="region"
label="存储桶地域："
:rules="{required: true, message: '存储桶地域不能为空', trigger: 'blur'}">
<el-input class="maxWidth " v-model="AddDialog.region"></el-input>
<p class="tipTxt" style="margin: 0;">例如：ap-beijing</p>
</el-form-item>
<el-form-item
prop="realmname"
label="访问域名："
:rules="{required: true, message: '访问域名不能为空', trigger: 'blur'}">
<el-input class="maxWidth " v-model="AddDialog.realmname"></el-input>
</el-form-item>
</el-form>
<template #footer>
<span  class="dialog-footer" style="display:block;text-align: right">
<el-button :loading="AddDialog.btnloading" @click="AddDialog.dialogVisible = false;">取消</el-button>
<el-button type="primary" @click="AddDialogSubmit" :loading="AddDialog.btnloading">确定</el-button>
</span>
</template>
</el-dialog>
<script type="text/javascript">
var AddDialogMixin = {
data(){
return {
AddDialog:{
btnloading:false,
dialogVisible:false,
bz:'',
coludname:'腾讯云QCOS',
appid:'',
appkey:'',
appsecret:'',
bucket:'',
region:'',
realmname:''
},
}
},
methods:{
AddDialogSubmit(){
var self = this;
self.$refs.AddDialogref.validate(async function(valid){
if(valid){
self.AddDialog.btnloading = true;
var res = await axios.post(MOD_URL+'&op=storagesetting&do=addspace',{
addspace:true,
formhash:'<?php echo FORMHASH;?>',
bz:self.AddDialog.bz,
extra:self.AddDialog.appid,
access_id:self.AddDialog.appkey,
access_key:self.AddDialog.appsecret,
bucket:self.AddDialog.bucket,
region:self.AddDialog.region,
host:self.AddDialog.realmname,
coludname:self.AddDialog.coludname,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
window.location.reload();
}else{
self.$message.error(json.msg);
self.AddDialog.btnloading = false;
}
}
})
},
AddDialogClose(){
var self = this;
self.$refs.AddDialogref.resetFields();
}
}
}
</script><el-dialog :title="OssDialog.id ? '编辑 OSS' : '添加存储位置 OSS'"
    v-model="OssDialog.visible" :close-on-click-modal="false" width="94%" style="max-width:640px">
    <el-form ref="OssForm" :model="OssDialog" label-position="top" @submit.prevent>
        <el-form-item label="存储位置">
            <el-input v-model="OssDialog.cloudname" maxlength="80"></el-input>
        </el-form-item>
        <el-form-item label="Bucket" prop="bucket" :rules="{required:true, message:'Bucket 不能为空', trigger:'blur'}">
            <el-input v-model="OssDialog.bucket" maxlength="30" :disabled="!!OssDialog.id"></el-input>
        </el-form-item>
        <el-form-item label="存储桶地域" prop="region" :rules="{required:true, message:'Region 不能为空', trigger:'blur'}">
            <el-input v-model="OssDialog.region" :disabled="!!OssDialog.id" placeholder="cn-hongkong"></el-input>
        </el-form-item>
        <el-form-item label="AccessKey ID" prop="access_id" :rules="{required:!OssDialog.id, message:'AccessKey ID 不能为空', trigger:'blur'}">
            <el-input v-model="OssDialog.access_id" autocomplete="off"></el-input>
        </el-form-item>
        <el-form-item label="AccessKey Secret" prop="access_key" :rules="{required:!OssDialog.id, message:'AccessKey Secret 不能为空', trigger:'blur'}">
            <el-input v-model="OssDialog.access_key" type="password" show-password autocomplete="new-password"></el-input>
        </el-form-item>
        <el-form-item label="服务器使用同地域 OSS 内网">
            <el-switch v-model="OssDialog.use_internal"></el-switch>
        </el-form-item>
        <el-form-item label="OSS 自定义 HTTPS 域名（可选）">
            <el-input v-model="OssDialog.host" placeholder="https://media.example.com"></el-input>
        </el-form-item>
    </el-form>
    <template #footer>
        <el-button @click="OssDialog.visible=false" :disabled="OssDialog.loading">取消</el-button>
        <el-button type="primary" @click="OssSave" :loading="OssDialog.loading">测试连接并保存</el-button>
    </template>
</el-dialog>
<script>
var OssDialogMixin = {
    data() {
        return {OssDialog:{visible:false, loading:false, id:0, cloudname:'', bucket:'', region:'',
            access_id:'', access_key:'', use_internal:false, host:''}};
    },
    methods: {
        async OssOpen(id) {
            var self = this;
            this.OssDialog = {visible:true, loading:false, id:id || 0, cloudname:'OSS', bucket:'',
                region:'cn-hongkong', access_id:'', access_key:'', use_internal:false, host:''};
            if (self.$refs.OssForm) self.$refs.OssForm.clearValidate();
            if (!id) return;
            this.OssDialog.loading = true;
            try {
                const {data} = await axios.post(MOD_URL+'&op=storagesetting&do=getsettingdata', {id});
                if (!data || data.success === false) throw new Error(data && data.msg || '操作失败');
                Object.assign(this.OssDialog, {
                    cloudname:data.cloudname, bucket:data.bucket, region:data.region,
                    host:data.host || '', use_internal:!!data.internalhostname
                });
            } catch (error) { self.$message.error(error.message); }
            finally { this.OssDialog.loading = false; }
        },
        async OssSave() {
            var self = this;
            if (!await self.$refs.OssForm.validate().catch(() => false)) return;
            this.OssDialog.loading = true;
            try {
                const {data} = await axios.post(MOD_URL+'&op=storagesetting&do=addspace',
                    Object.assign({}, this.OssDialog, {bz:'ALIOSS', addspace:true, formhash:'<?php echo FORMHASH;?>'}));
                if (!data || !data.success) throw new Error(data && data.msg || '操作失败');
                window.location.reload();
            } catch (error) { self.$message.error(error.message); }
            finally { this.OssDialog.loading = false; }
        }
    }
};
</script>
<!-- 本地编辑弹窗 --><el-dialog
v-loading="EditDialogDzz.loading"
:title="EditDialogDzz.cloudname"
width="100%"
style="max-width:600px"
v-model="EditDialogDzz.dialogVisible">
<el-form ref="EditDialogDzzref" :model="EditDialogDzz" label-width="110px" label-position="top">
<el-form-item class="title">
<template #label>
                图片处理设置
<el-tooltip 
effect="light"
placement="right-start">
<template  #content>
<div style="max-width: 300px;">
<p class="tipTxt" style="margin: 0;">
1、开启GD库能够支持，<?php echo $_G['config']['gdgetcolorextlimit'];?>，生成缩略图
<br>
2、开启imagemagick能够支持，<?php echo $_G['config']['imageickallowextlimit'];?>，文件生成缩略图
</p>
</div>
</template>
<el-icon style="margin-left: 8px;cursor: pointer;font-size: 16px;color: var(--content-text);"><Warning-Filled /></el-icon>
</el-tooltip>

</template>

<el-radio-group v-model="EditDialogDzz.imageval" @change="EditDialogDzzImageChange">
<el-radio border label="0">关闭</el-radio>
<el-radio border label="gd" :disabled="EditDialogDzz.gdstatus?false:true">GD</el-radio>
<el-radio border label="imagick" :disabled="EditDialogDzz.imagickstatus?false:true">imagemagick</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item class="title">
<template #label>
                媒体处理设置
<el-tooltip 
effect="light"
placement="right-start">
<template #content>
<div style="max-width: 300px;">
<p class="tipTxt" style="margin: 0;">开启后能够支持，视频格式：<?php echo $_G['config']['pichomeconvertext'];?>，生成缩略图，实现在线预览</p>
</div>
</template>
<el-icon style="margin-left: 8px;cursor: pointer;font-size: 16px;color: var(--content-text);"><Warning-Filled /></el-icon>
</el-tooltip>

</template>

<el-radio-group v-model="EditDialogDzz.mediastatus" @change="EditDialogDzzMediaChange">
<el-radio border :label="0">关闭</el-radio>
<el-radio border :disabled="EditDialogDzz.mediastate?false:true" :label="1">ffmpeg</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="生成预览视频尺寸" v-if="parseInt(EditDialogDzz.mediastatus)">
<template #label>
                生成预览视频尺寸：<?php if(is_array($_G['config']['videoquality'])) foreach($_G['config']['videoquality'] as $key => $val) { if($key==$_G['config']['defaultvideoquality']) { ?>
<?php echo $val['name'];?> <?php echo $val['width'];?>*<?php echo $val['height'];?> 比特率：<?php echo $val['bitrate'];?>
<?php } } ?>
</template>
</el-form-item>
<el-form-item class="title">
<template #label>
                office文档处理设置
<el-tooltip
effect="light"
placement="right-start">
<template #content>
<div style="max-width: 300px;">
<p class="tipTxt" style="margin: 0;">开启后能够支持，文档格式：<?php echo $_G['config']['onlyofficeviewextlimit'];?>，生成缩略图，实现在线预览</p>
</div>
</template>
<el-icon style="margin-left: 8px;cursor: pointer;font-size: 16px;color: var(--content-text);"><Warning-Filled /></el-icon>
</el-tooltip>
<el-button v-if="EditDialogDzz.docstatus" style="margin-left: 16px;vertical-align: middle;" type="primary" size="mini" @click="EditDialogDzzDocChange('submit')">保存</el-button>

</template>

<el-radio-group v-model="EditDialogDzz.docstatus" @change="EditDialogDzzDocChange">
<el-radio border :label="0">关闭</el-radio>
<el-radio border :label="1">OnlyOffice</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item 
prop="onlyofficeurl"
label="OnlyOffice Document Server API地址" 
v-if="EditDialogDzz.docstatus" required
:rules="{required: true, message: 'OnlyOffice Document Server API地址不能为空', trigger: 'blur'}">
<el-input v-model="EditDialogDzz.onlyofficeurl" class="maxWidth"></el-input>
<p class="tipTxt" style="margin: 0;font-size:12px;line-height: 1.5">填写您的onlyoffice Document Server API地址，如:http://192.168.0.2:90/ 根据你的文档服务器填写</p>
</el-form-item>
<el-form-item 
prop="jwtSecret"
label="JWTSecret" 
v-if="EditDialogDzz.docstatus"
>
<el-input v-model="EditDialogDzz.jwtSecret" class="maxWidth"></el-input>
<p class="tipTxt" style="margin: 0;font-size:12px;line-height: 1.5">填文档服务JWTSecret。7.2版本后，默认开启JWTSecret,这里必须填写。获取方法查看文档服务器欢迎页</p>
</el-form-item>
<el-form-item 
prop="onlyofficedocurl"
label="文件服务器地址"
v-if="EditDialogDzz.docstatus" required>
<el-input v-model="EditDialogDzz.onlyofficedocurl" class="maxWidth"></el-input>
<p class="tipTxt" style="margin: 0;font-size:12px;line-height: 1.5">文件服务器地址，如:http://example.com/,根据你的pichome服务器地址填写,留空使用当前地址。<br>tips:设置内网地址可以提高文件传输速度</p>
</el-form-item>
<el-form-item 
prop="exts"
label="缩略图后缀列表"
v-if="EditDialogDzz.docstatus"
>
<el-input v-model="EditDialogDzz.exts" class="maxWidth"></el-input>
<p class="tipTxt" style="margin: 0;font-size:12px;line-height: 1.5">支持生成缩略图的后缀列表，用小写字母。多个用英文逗号隔开，如：pdf,wps,doc,docx,rtf,odt,htm,html,mht,txt,ppt,pptx,pps,ppsx,ppsm,dps,dpt,odp,xls,xlsx,et,ots,ods,csv,md,vsdm,vsdx,vssm,vssx,vstm,vstx,epub</p>
</el-form-item>
</el-form>
</el-dialog>
<script type="text/javascript">
var EditDialogDzzMixin = {
data(){
return {
EditDialogDzz:{
loading:false,
dialogVisible:false,
cloudname:'',
id:0,

imagestatus:0,
imageval:'0',
gdstatus:0,
imagickstatus:0,

mediastatus:0,
mediastate:0,

docstatus:0,
onlyofficeurl:'http://127.0.0.1:90/',
onlyofficedocurl:'',
jwtSecret:'',
exts:'',
videoquality:parseInt(<?php echo $_G['config']['videoquality'];?>) || 1

}
}
},
created() {
},
methods:{
async EditDialogDzzDocChange(val){
var self = this;
if(val == 0){
var res = await axios.post(MOD_URL+'&op=storagesetting&do=docsetting',{
id:self.EditDialogDzz.id,
docstatus:0,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
self.$message({
type:'success',
message:'设置成功'
});
var tab = self.tableData.find(function(item){
return parseInt(item.id) == parseInt(self.EditDialogDzz.id);
});
tab.docstatus = 0;
}else{
self.$message.error('设置失败');
}	
}
if(val == 'submit'){
self.$refs.EditDialogDzzref.validate(async function(valid){
if(valid){
var res = await axios.post(MOD_URL+'&op=storagesetting&do=docsetting',{
id:self.EditDialogDzz.id,
docstatus:1,
onlyofficeurl:self.EditDialogDzz.onlyofficeurl,
fileurl:self.EditDialogDzz.onlyofficedocurl,
secret:self.EditDialogDzz.jwtSecret,
exts:self.EditDialogDzz.exts,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
self.$message({
type:'success',
message:'设置成功'
});
var tab = self.tableData.find(function(item){
return parseInt(item.id) == parseInt(self.EditDialogDzz.id);
});
tab.docstatus = 1;
}else{
self.$message.error(json.msg);
}	
}
});
}
},
async EditDialogDzzImageChange(val){
var self = this;
if(!self.EditDialogDzz.id){
self.$message.error('参数错误，请刷新后重试');
return false;
}
var res = await axios.post(MOD_URL+'&op=storagesetting&do=imagesetting',{
id:self.EditDialogDzz.id,
imagestatus:parseInt(val)==0?0:1,
imagelib:val,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
self.$message({
type:'success',
message:'设置成功'
});
var tab = self.tableData.find(function(item){
return parseInt(item.id) == parseInt(self.EditDialogDzz.id);
});
tab.imagestatus = parseInt(val)==0?0:1;
}else{
self.$message.error('设置失败');
}	
},
async EditDialogDzzMediaChange(val){
var self = this;
if(!self.EditDialogDzz.id){
self.$message.error('参数错误，请刷新后重试');
return false;
}
var res = await axios.post(MOD_URL+'&op=storagesetting&do=videosetting',{
id:self.EditDialogDzz.id,
mediastatus:val,
videoquality:self.EditDialogDzz.videoqualite,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
self.$message({
type:'success',
message:'设置成功'
});
var tab = self.tableData.find(function(item){
return parseInt(item.id) == parseInt(self.EditDialogDzz.id);
});
tab.mediastatus = val;
}else{
self.$message.error('设置失败');
}	
},
async EditDialogDzzGetData(){
var self = this;
if(!self.EditDialogDzz.id){
self.$message.error('参数错误，请刷新后重试');
return false;
}
this.EditDialogDzz.loading = true;
this.EditDialogDzz.dialogVisible = true;

var res = await axios.post(MOD_URL+'&op=storagesetting&do=getsettingdata',{
id:self.EditDialogDzz.id,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
self.EditDialogDzz.cloudname = json.cloudname;
self.EditDialogDzz.imagestatus = parseInt(json.imagestatus);
self.EditDialogDzz.gdstatus = parseInt(json.gdstatus);
self.EditDialogDzz.imagickstatus = parseInt(json.imagickstatus);
self.EditDialogDzz.imageval = (json.imagelib);

if(!self.EditDialogDzz.imagestatus){
self.EditDialogDzz.imageval = '0';
}

self.EditDialogDzz.mediastatus = parseInt(json.mediastatus);
self.EditDialogDzz.mediastate = parseInt(json.mediastate);
if(!self.EditDialogDzz.mediastate){
self.EditDialogDzz.mediastatus = 0;
}


self.EditDialogDzz.docstatus = parseInt(json.docstatus);
self.EditDialogDzz.loading = false;

self.EditDialogDzz.onlyofficeurl=json.officedata.DocumentUrl;
self.EditDialogDzz.onlyofficedocurl=json.officedata.FileUrl;
self.EditDialogDzz.exts=json.officedata.exts;
self.EditDialogDzz.jwtSecret=json.officedata.secret;


}
}
};
</script><!-- 其他编辑弹窗 --><el-dialog
v-loading="EditDialogOther.loading"
:title="EditDialogOther.cloudname"
width="80%"
style="max-width:600px"
v-model="EditDialogOther.dialogVisible">
<el-form ref="EditDialogOtherref" :model="EditDialogOther" label-width="110px" label-position="top">
<!-- <el-form-item class="title" label="图片处理设置"></el-form-item> -->
<el-form-item class="title">
<template #label>
图片处理设置
<el-tooltip 
effect="light"
placement="right-start">
<template #content>
<div style="max-width: 300px;">
<p class="tipTxt" style="margin: 0;">开启后能够支持，视频格式，<?php echo $_G['config']['qcosimage'];?>，生成缩略图</p>
</div>
</template>
<el-icon style="margin-left: 8px;cursor: pointer;font-size: 16px;color: var(--content-text);"><Warning-Filled /></el-icon>
</el-tooltip>

</template>
<el-radio-group v-model="EditDialogOther.imagestatus" @change="EditDialogOtherImageChange">
<el-radio border :label="0">关闭</el-radio>
<el-radio border :label="1">开启</el-radio>

</el-radio-group>
</el-form-item>
<el-form-item class="title" label="媒体处理设置">
<template #label>
媒体处理设置
<el-tooltip
effect="light"
placement="right-start">
<template #content>
<div style="max-width: 300px;">
<p class="tipTxt" style="margin: 0;">开启后能够支持，视频格式：<?php echo $_G['config']['qcosmedia'];?>，生成缩略图，实现在线预览</p>
</div>
</template>
<el-icon style="margin-left: 8px;cursor: pointer;font-size: 16px;color: var(--content-text);"><Warning-Filled /></el-icon>
</el-tooltip>

</template>
<el-radio-group v-model="EditDialogOther.mediastatus" :disabled="EditDialogOther.mediastate?false:true" @change="EditDialogOtherMediaChange">
<el-radio border :label="0">关闭</el-radio>
<el-radio border :label="1">开启</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item v-if="parseInt(EditDialogOther.mediastatus)">
<template #label>
生成预览视频尺寸：<?php if(is_array($_G['config']['videoquality'])) foreach($_G['config']['videoquality'] as $key => $val) { if($key==$_G['config']['defaultvideoquality']) { ?>
<?php echo $val['name'];?> <?php echo $val['width'];?>*<?php echo $val['height'];?> 比特率：<?php echo $val['bitrate'];?>
<?php } } ?>
</template>
</el-form-item>
<el-form-item class="title">
<template #label>
office文档处理设置
<el-tooltip
effect="light"
placement="right-start">
<template #content>
<div style="max-width: 300px;">
<p class="tipTxt" style="margin: 0;">开启后能够支持，文档格式：<?php echo $_G['config']['qcosoffice'];?>，生成缩略图，实现在线预览</p>
</div>
</template>
<el-icon style="margin-left: 8px;cursor: pointer;font-size: 16px;color: var(--content-text);"><Warning-Filled /></el-icon>
</el-tooltip>

</template>
<el-radio-group v-model="EditDialogOther.docstatus" :disabled="EditDialogOther.docstate?false:true" @change="EditDialogOtherDocChange">
<el-radio border :label="0">关闭</el-radio>
<el-radio border :label="1">开启</el-radio>
</el-radio-group>
</el-form-item>
</el-form>
</el-dialog>
<script type="text/javascript">
var EditDialogOtherMixin = {
data(){
return {
EditDialogOther:{
loading:false,
dialogVisible:false,
id:0,
cloudname:'',
imagestatus:0,

mediastatus:0,
mediastate:0,

docstatus:0,
docstate:0,
videoquality:parseInt(<?php echo $_G['config']['videoquality'];?>) || 1
},
}
},
created() {

},
methods:{
async EditDialogOtherDocChange(val){
var self = this;
if(!self.EditDialogOther.id){
self.$message.error('参数错误，请刷新后重试');
return false;
}
var res = await axios.post(MOD_URL+'&op=storagesetting&do=docsetting',{
id:self.EditDialogOther.id,
docstatus:val,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
self.$message({
type:'success',
message:'设置成功'
});
var tab = self.tableData.find(function(item){
return parseInt(item.id) == parseInt(self.EditDialogOther.id);
});
tab.docstatus = val;
}else{
self.EditDialogOther.docstatus = self.EditDialogOther.docstatus?0:1;
self.$message.error(json.msg);
}	
},
async EditDialogOtherMediaChange(val){
var self = this;
if(!self.EditDialogOther.id){
self.$message.error('参数错误，请刷新后重试');
return false;
}
var res = await axios.post(MOD_URL+'&op=storagesetting&do=videosetting',{
id:self.EditDialogOther.id,
mediastatus:val,
videoquality:self.EditDialogOther.videoqualite,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
self.$message({
type:'success',
message:'设置成功'
});
var tab = self.tableData.find(function(item){
return parseInt(item.id) == parseInt(self.EditDialogOther.id);
});
tab.mediastatus = val;
}else{
self.EditDialogOther.mediastatus = self.EditDialogOther.mediastatus?0:1;
self.$message.error(json.msg);
}	
},
async EditDialogOtherImageChange(val){
var self = this;
if(!self.EditDialogOther.id){
self.$message.error('参数错误，请刷新后重试');
return false;
}
var res = await axios.post(MOD_URL+'&op=storagesetting&do=imagesetting',{
id:self.EditDialogOther.id,
imagestatus:val,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
if(json.success){
self.$message({
type:'success',
message:'设置成功'
});
var tab = self.tableData.find(function(item){
return parseInt(item.id) == parseInt(self.EditDialogOther.id);
});
tab.imagestatus = val;
}else{
self.$message.error(json.msg);
}	
},
async EditDialogOtherGetData(){
var self = this;
if(!self.EditDialogOther.id){
self.$message.error('参数错误，请刷新后重试');
return false;
}
self.EditDialogOther.loading = true;
self.EditDialogOther.dialogVisible = true;

var res = await axios.post(MOD_URL+'&op=storagesetting&do=getsettingdata',{
id:self.EditDialogOther.id,
});
if(res == 'intercept'){
return false;
}
var json = res.data;
self.EditDialogOther.cloudname = json.cloudname;

self.EditDialogOther.imagestatus = parseInt(json.imagestatus);

self.EditDialogOther.mediastatus = parseInt(json.mediastatus);
self.EditDialogOther.mediastate = json.mediastate?1:0;

self.EditDialogOther.docstatus = parseInt(json.docstatus);
self.EditDialogOther.docstate = json.docstate?1:0;
self.EditDialogOther.loading = false;
}
}
};
</script></div>
<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch, computed, onBeforeUpdate } = Vue;
const dzzoffice = createApp({
data(){
return {
HtmlLoading:true,
DocumentThemeColor:'',
FormEdit:{
dialogVisible:false,
name:'',
radio:1,
select:''
},
}
},
watch: {
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true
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
mixins:[TableMixin,AddDialogMixin,OssDialogMixin,EditDialogDzzMixin,EditDialogOtherMixin],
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
},
components: {
},
mounted(){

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