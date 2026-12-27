<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:76:"D:\code\FilePress\/./dzz/publish/template/singlefile/image/set/page/main.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:84:"D:\code\FilePress\/./dzz/publish/template/singlefile/image/set/components/header.htm";i:1795747102;s:83:"D:\code\FilePress\/./dzz/publish/template/singlefile/image/set/components/right.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_publish_singlefile_image_set_page_main_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/singlefile/image/set/assets/css/index.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="./data/template/dzz_publish_singlefile_image_set_page_main_1a1273d25d084cc166ae2fdd8f86212e_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/OrguserSelect/index.js?<?php echo VERHASH;?>" ></script>
<script src="static/wangeditor/index.js?<?php echo VERHASH;?>" ></script>
<link rel="stylesheet" href="static/wangeditor/style.css?<?php echo VERHASH;?>"></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
    <el-container class="page-main">
        <el-header class="page-header"  height="60px">
    <div class="h-left">
        <el-link :underline="false" href="index.php?mod=publish&amp;op=admin" style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon>
            <el-text tag="b" size="large" style="color:var(--el-text-color-primary)">发布设置-{{RightformBasic.pname}}</el-text></el-link>
    </div>

    <div class="h-right">
        <el-button type="info" plain @click="addPosition('save')">保存</el-button>
        <el-button type="primary" @click="addPosition">发布</el-button>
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
</el-header>        <el-container>
            <el-main style="padding: 0;overflow: hidden;" class="dzz-container">
                <iframe v-if="IsIframe" src="<?php echo MOD_URL;?>&id=<?php echo $id;?>" frameborder="0" style="width: 100%;height: 100%;"></iframe>
            </el-main>
            <el-aside width="400px" class="page-left right-set" v-loading="DataLoading">
                <el-tabs 
v-model="RightactiveName" 
v-if="!DataLoading"
style="width: 100%;" 
@tab-click="handleClick">
    <el-tab-pane label="基本设置" name="tool">
        <el-scrollbar>
            <el-form 
                :model="RightformBasic" 
                label-position="top" 
                label-suffix=":"
                style="width: 100%;">
<el-form-item label="页面标题">
<el-input v-model="RightformBasic.pname"></el-input>
</el-form-item>
<el-form-item label="封面">
<el-upload
class="avatar-uploader cover"
action="<?php echo MOD_URL;?>&op=admin&operation=uploadimg"
:show-file-list="false"
name="files"
accept="image/*"
:on-success="handleCoverUploaLogodSuccess">
<template v-if="RightformLike._file_cover.src">
<img :src="RightformLike._file_cover.src" class="avatar" />
<el-icon class="close-img" @click.stop="handleCloseImg('cover')"><Close-Bold /></el-icon>
</template>
<template v-else>
<el-icon class="avatar-uploader-icon"><Plus /></el-icon>
</template>
</el-upload>
</el-form-item>
<el-form-item label="合集">
<el-select
v-model="RightformBasic.collection"
multiple
style="width: 100%">
<el-option
v-for="item in RightformBasic.options"
:key="item.value"
:label="item.label"
:value="item.value"
></el-option>
</el-select>
</el-form-item>
<el-form-item label="描述">
<el-input v-model="RightformBasic.metadescription"  :autosize="{ minRows: 2, maxRows: 4 }"  type="textarea"></el-input>
</el-form-item>
<el-form-item label="关键词">
<el-input v-model="RightformBasic.metakeywords" :autosize="{ minRows: 2, maxRows: 4 }"  type="textarea"></el-input>
</el-form-item>

<el-form-item label="链接地址">
<div style="display: flex;width: 100%;">
<el-input v-model="RightformBasic.address" style="flex: 1;"></el-input>
<!-- <el-button style="margin-left: 6px;" icon="CopyDocument"></el-button> -->
</div>
</el-form-item>
<el-form-item label="浏览权限">
<orguser-select 
defaulttype="view" 
@change="SettingUserChange" 
:defaultheckeds="SettingFormvisit.checked" 
:defaultexpanded="SettingFormvisit.expanded" 
:defaultdata="SettingFormvisit.data"></orguser-select>
</el-form-item>
<el-form-item label="下载权限">
<orguser-select 
defaulttype="down" 
@change="SettingUserChange" 
:defaultheckeds="SettingFormdown.checked" 
:defaultexpanded="SettingFormdown.expanded" 
:defaultdata="SettingFormdown.data"></orguser-select>
</el-form-item>
<el-form-item label="分享权限">
<orguser-select 
defaulttype="share" 
@change="SettingUserChange" 
:defaultheckeds="SettingFormshare.checked" 
:defaultexpanded="SettingFormshare.expanded" 
:defaultdata="SettingFormshare.data"></orguser-select>
</el-form-item>

</el-form>
        </el-scrollbar>
        
    </el-tab-pane>
<el-tab-pane label="偏好设置" name="like">
        <el-scrollbar>
            <el-form 
                :model="RightformLike" 
                label-position="top" 
                label-suffix=":"
                style="width: 100%;">

<el-form-item label="标题">
<el-input v-model="RightformLike.name"></el-input>
</el-form-item>
<el-form-item label="描述">
<div class="editor—wrapper" style="border: var(--el-border);z-index: 10000">
<div class="toolbar-container" style="border-bottom: var(--el-border);" ref="DomToolbar"><!-- 工具栏 --></div>
<div class="editor-container" ref="DomEditor"><!-- 编辑器 --></div>
</div>
</el-form-item>
<el-form-item label="页面宽度" >
<el-radio-group v-model="RightformLike.pageWidth" style="width: 100%;">
<el-radio border style="width: 25%;" label="w1440">宽</el-radio>
<el-radio border style="width: 25%;" label="w800">窄</el-radio>
<el-radio border style="width: 25%;" label="auto">自动</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="顶部导航" >
<el-radio-group v-model="RightformLike.topNavigation" style="width: 100%;">
<el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">启用</el-radio>
<el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">关闭</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="页面底部">
<el-radio-group v-model="RightformLike.bottomEnable" style="width: 100%;">
<el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">启用</el-radio>
<el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">关闭</el-radio>
</el-radio-group>
</el-form-item>

<el-form-item label="底部导航" v-if="RightformLike.bottomEnable">
<el-radio-group v-model="RightformLike.bottomNavigation" style="width: 100%;">
<el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">启用</el-radio>
<el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">关闭</el-radio>
</el-radio-group>
</el-form-item>
<el-form-item label="底部信息" v-if="RightformLike.bottomEnable">
<el-input
v-model="RightformLike._textarea_bottomtitle"
:autosize="{ minRows: 2, maxRows: 4 }"
type="textarea"></el-input>
</el-form-item>
<el-form-item label="ICP备案号" v-if="RightformLike.bottomEnable">
<el-input v-model="RightformLike.beian"></el-input>
</el-form-item>
<el-form-item label="公安备案号" v-if="RightformLike.bottomEnable">
<el-input v-model="RightformLike.beianmps"></el-input>
</el-form-item>
</el-form>
        </el-scrollbar>
        
    </el-tab-pane>

</el-tabs>
<script type="text/javascript">
var RightMixin = {
data(){
return {
RightactiveName:'tool',
                RightformBasic:{
                    pname:'',
                    metakeywords:'',
                    metadescription:'',
                    address:'',
collection:[],
options: []
                },
RightformLike:{

name:'',
_html_desc:'',
bottomEnable:0,
bottomNavigation:0,
topNavigation:0,
_textarea_bottomtitle:'',
beian:'',
beianmps:'',
_file_cover:{src:'',aid:0},
pageWidth:'w800'
                },
imageUrl:'',
editorCreated:false

}
},
        watch:{

},
created() {

        },
methods:{
handleCloseImg(type){
if(type == 'cover'){
this.RightformLike._file_cover = {src:'',aid:0};
}else{
this.RightformLike._file_carousel = {src:'',aid:0};
}
},

handleCoverUploaLogodSuccess(data){
let self = this;
if(data.files && data.files.length && data.files[0].data){
this.RightformLike._file_cover = {src:data.files[0].data.img,aid:data.files[0].data.aid};
}else if(data.files && data.files.length && data.files[0].error){
self.$message.error(data.files[0].error);
}else{
self.$message.error('上传失败');
}

},
handleClick(tab,e){

if(tab.paneName == 'like' && !this.editorCreated) {
this.handleEditor();
}
},

handleUploadChange(rawFile){
if (rawFile.type !== 'image/jpeg' && rawFile.type !== 'image/png' && rawFile.type !== 'image/gif' && rawFile.type !== 'image/webp'  && rawFile.type !== 'image/jpg') {

ElementPlus.ElMessage.error('Must be picture format!');
return false
}
return true
},


            async addPosition(type){
                let self = this;
                let visit = {};
let share = {};
let download = {};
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

if(parseFloat(self.SettingFormdown.status)){
download = 0;
}else if(self.SettingFormdown.groups && self.SettingFormdown.groups.length && self.SettingFormdown.groups.indexOf('unlimit')>-1){
download = 1;
}else{
if(self.SettingFormdown.groups && self.SettingFormdown.groups.length){
download['groups'] = self.SettingFormdown.groups;
}
if(self.SettingFormdown.uids && self.SettingFormdown.uids.length){
download['uids'] = self.SettingFormdown.uids;
}
}
this.IsIframe = false;
let pageset = JSON.parse(JSON.stringify(this.RightformLike));

if(this.RightformLike._file_cover.aid > 0){
pageset['_file_cover'] = {aid:this.RightformLike._file_cover.aid,src:''};
}else{
pageset['_file_cover'] = {aid:0,src:this.RightformLike._file_cover.src};
}
let param = {
formhash:'<?php echo FORMHASH;?>',
submit:true,
                    id:this.documentid,
ptype:'<?php echo $data['ptype'];?>',
pval:'<?php echo $data['pval'];?>',
                    pname:this.RightformBasic.pname,
                    metakeywords:this.RightformBasic.metakeywords,
                    metadescription:this.RightformBasic.metadescription,
                    address:this.RightformBasic.address,
rpids:this.RightformBasic.collection,
                    view:visit,
                    download:download,
                    share:share,
pageset:pageset
                };
if(type!=='save'){
param['pstatus'] = 1;
}
let {data: res} = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=basic',param);
this.IsIframe = true;
            },
            SettingUserChange(data,type){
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
}else{
str.status = 1;
}
                if(type == 'view'){
                    this.SettingFormvisit = str;
                }else if(type == 'down'){
                    this.SettingFormdown = str;
                }else if(type == 'share'){
                    this.SettingFormshare = str;
                }
},
handleEditor(){
let self = this;
let DomToolbar = self.$refs.DomToolbar;
let DomEditor = self.$refs.DomEditor;
let { createEditor, createToolbar } = window.wangEditor;
let uploadImage = {
server: '<?php echo MOD_URL;?>&op=admin&operation=uploadimg',
timeout: 5 * 1000, // 5s
maxNumberOfFiles: 1,
allowedFileTypes: ['image/*'],
fieldName: 'files',
meta: {},
headers: { Accept: 'text/x-json' },
maxFileSize: 10 * 1024 * 1024, // 10M
base64LimitSize: 5 * 1024, // insert base64 format, if file's size less than 5kb
onBeforeUpload(file) {
var tt = '';
for(var x in file){
var formData = new FormData();
formData.append('files', file[x].data);
file[x].meta = formData
}
return file; // prevent upload
},
customInsert(res, insertFn) {
if( res.files && res.files[0].error){
ElementPlus.ElMessage.error(res.files[0].error);
}else {
let url = res.files[0].data.img || '';
let alt = res.files[0].name || '';
let href = res.files[0].href || '';
insertFn(url, alt, href)
}
},
onFailed(file, res) {
ElementPlus.ElMessage.error('上传失败');
},
onError(file, err, res) {
ElementPlus.ElMessage.error('上传错误');
},
};
let editorConfig = {
placeholder: '内容',
MENU_CONF:{
uploadImage:uploadImage,
},
onChange(editor) {
var html = editor.getHtml();
self.RightformLike._html_desc = html;
}
};

let editor = createEditor({
selector: DomEditor,
html: self.RightformLike._html_desc,
config: editorConfig,
mode:'simple',
});
createToolbar({
editor,
selector: DomToolbar,
config: {
insertKeys :{
index: 25, // 插入的位置，基于当前的 toolbarKeys
keys: ['divider']
},
excludeKeys:[
'blockquote',
'group-more-style',
'through',
'color',
'bgColor',
'clearStyle',
'todo',
'justifyLeft',
'justifyRight',
'justifyCenter',
'insertVideo',
'insertTable',
'codeBlock'
]
},
mode:'simple',
});
this.editorCreated=true;
}

}
};
</script>            </el-aside>
        </el-container>
    </el-container>
</div>
<script type="text/javascript">
    const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch , onUnmounted } = Vue;
    const dzzoffice = createApp({
        data() {
            return {
                keyword:'',
                active:0,
                documentid:'<?php echo $id;?>',
                scrollref:'',
                menuData:{
                    data:[],
                    active:0
                },
                IsIframe:true,
                DocumentThemeColor:'',//dark
                DataLoading:true
            }
        },
        mixins:[RightMixin],
        watch:{
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true,
// immediate:true
},
},
        created() {
            let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}
            this.GetData();
        },
        methods: {
            async GetData(){
                let self = this;
                let {data: res} = await axios.post('<?php echo MOD_URL;?>&op=mould&operation=basic',{
                    id:'<?php echo $id;?>'
                });
                this.RightformBasic.pname = res.pname?res.pname:'';
                this.RightformBasic.metadescription = res.metadescription?res.metadescription:'';
                this.RightformBasic.metakeywords = res.metakeywords?res.metakeywords:'';
                this.RightformBasic.address = res.address?res.address:'';
                this.RightformBasic.collection = res.collection?res.collection:[];
                this.RightformBasic.options = res.collection_options?res.collection_options:[];

                this.RightformLike._html_desc = (res['pageset'] && res['pageset']['_html_desc'])?res['pageset']['_html_desc']:'';
                this.RightformLike.name = (res['pageset'] && res['pageset']['name'])?res['pageset']['name']:'';
                this.RightformLike.pageWidth = (res['pageset'] && res['pageset']['pageWidth'])?res['pageset']['pageWidth']:'w800';
                this.RightformLike._file_cover = res['pageset']&&res['pageset']['_file_cover']&&res['pageset']['_file_cover'].length?{src:res['pageset']['_file_cover'][0]['src'],aid:res['pageset']['_file_cover'][0]['aid']}:{src:'',aid:0};
                this.RightformLike.bottomEnable = res['pageset']&&res['pageset'].bottomEnable?parseInt(res['pageset'].bottomEnable):0;
                this.RightformLike.bottomNavigation = res['pageset']&&res['pageset'].bottomNavigation?parseInt(res['pageset'].bottomNavigation):0;
                this.RightformLike.topNavigation = res['pageset']&&res['pageset'].topNavigation?parseInt(res['pageset'].topNavigation):0;
                this.RightformLike._textarea_bottomtitle = res['pageset']&&res['pageset']._textarea_bottomtitle?res['pageset']._textarea_bottomtitle:"<?php echo $_G['setting']['sitename'];?> All rights reserved.";
                this.RightformLike.beian = (res['pageset']&&res['pageset'].beian)?res['pageset'].beian:"<?php echo $_G['setting']['sitebeian'];?>";
                this.RightformLike.beianmps = res['pageset']&&res['pageset'].beianmps?res['pageset'].beianmps:"";

                this.SettingFormvisit = this.handleUser(res.view);
                this.SettingFormdown = this.handleUser(res.download);
                this.SettingFormshare = this.handleUser(res.share);
                this.DataLoading = false;
            },
            handleUser(data){
                let returnData = {
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
};
                if(parseFloat(data) == 1 || !data){
                    returnData.groups.push('unlimit');
                    returnData.checked.push('unlimit');
                    returnData.data = [{
                        id: "unlimit",
                        text: "任何人",
                        type: "unlimit"
                    }];
                }else{
                    if(data.expanded){
                        for(let v in data.expanded){
                            returnData.expanded.push(parseFloat(data.expanded[v]));
                        }
                    }
                    if(data.groups && data.groups.length){
                        for (let index = 0; index < data.groups.length; index++) {
                            const element = data.groups[index];
                            returnData.data.push({
                                id:element.orgid=='other'?'other':parseFloat(element.orgid),
                                text:element.text,
                                type: 'organization'
                            });
                            returnData.checked.push(element.orgid=='other'?'other':parseFloat(element.orgid));
                            returnData.groups.push(parseFloat(element.orgid=='other'?'other':parseFloat(element.orgid)))
                        }
                    }
                    if(data.uids && data.uids.length){
                        for (let index = 0; index < data.uids.length; index++) {
                            const element = data.uids[index];
                            returnData.data.push({
                                id:parseFloat(element.uid),
                                text:element.text,
                                type: "user"
                            });
                            returnData.uids.push(parseFloat(element.uid));
                        }
                    }
                }
                return returnData;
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
            let self = this;
            dzzoffice.WindowThis = this;
        },
        components: {
'orguser-select':orguserselect,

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