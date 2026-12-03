<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:54:"D:\code\FilePress\/./admin/systemlog/template/list.htm";i:1795747101;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:62:"D:\code\FilePress\/./admin/systemlog/template/header/index.htm";i:1795747101;s:54:"D:\code\FilePress\/./admin/systemlog/template/left.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/admin_systemlog_list_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<style type="text/css">
:root{
--el-color-primary: #1c3676; 
}
body {
background: transparent;
}
.page-left .el-menu-item.is-active{
background-color: #e8ebf1;
}
.el-page-header__left {
margin-right: 8px;
color: #FFFFFF;
}
.el-page-header__content {
color: #fff;
}
</style></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container>
<el-header class="page-header"  height="60px" style="--el-header-padding: 0 8px;background: var(--el-color-primary);"><!-- 
<div class="h-left">
<div class="el-page-header">

<el-page-header v-if="!hideBack"  @back="goBack" title=" " content="登录日志">

      </el-page-header>
</div>
</div>
<div class="h-center">
</div>
<div class="h-right">
<comavatar
:level="parseInt(<?php echo $_G['pichomelevel'];?>)"
iscollect="<?php if(defined('PICHOME_LIENCE') && (!$_G['config']['pichomeclosecollect'] || $_G['adminid'])) { } ?>"
:adminid="parseInt(<?php echo $_G['adminid'];?>)"
PICHOME_LIENCE="<?php if(defined('PICHOME_LIENCE')) { } ?>"
:uid="parseInt(<?php echo $_G['uid'];?>)"
upgrade="<?php if($_G['setting']['upgrade']) { } ?>"
version="<?php echo $_G['setting']['version'];?>"
>
<el-avatar size="40"><?php echo avatar_block($_G['uid']);?></el-avatar>
</comavatar>
</div> -->

    <a  href="<?php echo $_G['siteurl'];?>" class="h-left" style="text-decoration: none;">
        <el-image class="logo" src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" fit="contain">
            <template #error><div class="el-image__placeholder"></div></template>
        </el-image>
        <el-text tag="b" size="large" style="color:#FFFFFF">登录日志</el-text>
    </a>
<div class="h-center">
</div>
    <div class="h-right"> 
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
    </div></el-header>
<el-container>
<el-aside width="300px" class="page-left"><el-menu :default-active="leftdata.activeIndex" @select="leftSelectMenu" style="height: 100%;">
<el-menu-item v-for="item in leftdata.data" :index="item.index">{{item.text}}</el-menu-item>
</el-menu>
<script type="text/javascript">
var LeftMixin = {
data(){
return {
leftdata:{
activeIndex:'',
data:[
{
text:'日志列表',
index:0
},
{
text:'设置',
index:1
}
],
}
}
},
created(){
<?php if($_GET['op']!="admin" ) { ?>
this.leftdata.activeIndex = 0;
<?php } else { ?>
this.leftdata.activeIndex = 1;
<?php } ?>
},
methods:{
leftSelectMenu(key){
if(this.leftdata.activeIndex == key){
return false;
}
if(key){
window.location.href = '<?php echo MOD_URL;?>&op=admin';
}else{
window.location.href = '<?php echo MOD_URL;?>';
}
}
}
};
</script></el-aside>
<el-container>
    <el-header height="56px" style="--el-header-padding: 0;border-bottom: var(--el-border);">
<el-menu :default-active="contentTop.activeIndex" class="list-menu" mode="horizontal" @select="contentTopSelect" style="height: 100%;border: 0;">
<el-menu-item style="height: 100%;line-height: 56px;" v-for="item in contentTop.data"  :index="item.active">{{item.text}}</el-menu-item>
</el-menu>
</el-header>
    <el-main style="padding: 0;">
<el-scrollbar style="height: 100%;">
<div style="padding: 20px;">
<el-table
:data="contentCenter.tableData"
style="width: 100%">
<el-table-column
        prop="operator"
        label="操作者"
        width="100">
</el-table-column>
<el-table-column
    prop="usergroup"
    label="用户组"
    width="100">
</el-table-column>
<el-table-column
    prop="ip"
    label="IP 地址"
    width="120">
</el-table-column>
<el-table-column
    prop="time"
    label="时间"
    width="120">
</el-table-column>
<el-table-column
    prop="os"
    label="设备">
</el-table-column>
<?php if($operation != 'cplog') { ?>
<el-table-column
    prop="info"
    label="信息">
</el-table-column>
<?php } ?>
</el-table>
<div style="text-align: center;padding: 20px 0;">
<el-pagination
background
@size-change="handleSizeChange"
@current-change="handleCurrentChange"
:current-page.sync="currentPage2"
:page-sizes="[15,20, 40, 80]"
:page-size="currentPage"
layout="total,sizes, prev, pager, next"
:total="<?php echo $count;?>">
</el-pagination>
</div>
</div>

</el-scrollbar>

</el-main>

  </el-container>
</el-container>
</el-container>
<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch, computed, onBeforeUpdate } = Vue;
const dzzoffice = createApp({
data() {
return {
contentTop:{
activeIndex:null,
data:[]
},
contentCenter:{
tableData:[]
},
currentPage:<?php echo $lpp;?>,
currentPage2:<?php echo $page;?>
};
},
mixins:[LeftMixin],
watch:{

},
computed:{

},
created() {
var self = this;
this.handleForEachTop();
this.handleForEachCenter();
},
methods: {
handleSizeChange(val){
window.location.href = MOD_URL+'&type=list&operation=<?php echo $operation;?>&lpp='+val+'&page='+this.currentPage2;
},
handleCurrentChange(val){
window.location.href = MOD_URL+'&type=list&operation=<?php echo $operation;?>&lpp='+this.currentPage+'&page='+val;
},
handleForEachCenter(){<?php if(is_array($list)) foreach($list as $key => $log) { ?>this.contentCenter.tableData.push({
operator:'<?php echo $log['2'];?>',
usergroup:'<?php echo $log['3'];?>',
ip:'<?php echo $log['4'];?>',
time:'<?php echo $log['1'];?>',
os:'<?php echo $log['5'];?>',
<?php if($operation != 'cplog') { ?>
info:'<?php echo $log['6'];?>',
<?php } ?>
});
<?php } ?>
},
handleForEachTop(){<?php if(is_array($systemlog_setting)) foreach($systemlog_setting as $mark => $info) { if($info['is_open']==1 ) { if($operation==$mark ) { ?>
this.contentTop.activeIndex = '<?php echo $mark;?>';
<?php } ?>
this.contentTop.data.push({
text:"<?php echo $info['title'];?>",
route:'<?php echo BASESCRIPT;?>?mod=systemlog&type=list&operation=<?php echo $mark;?>',
active:'<?php echo $mark;?>'
})
<?php } } ?>
},
contentTopSelect(key) {
var data = this.contentTop.data.find(function(item){
return item.active == key;
});
window.location.href = data.route;
}
},
mounted() {
var self = this;
},
components:{
comavatar,
}
})
dzzoffice.use(ElementPlus, {
locale: ElementPlusLocaleZhCn,
});
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice.component(key, component)
}
// 屏蔽警告信息
dzzoffice.config.warnHandler = function(){return null};
dzzoffice.mount('#dzzoffice');
</script>
</div><?php output();?><?php if(debuginfo()) { ?>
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