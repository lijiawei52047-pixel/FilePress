<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:74:"D:\code\FilePress\/./dzz/pichome/template/storehouseview/pc/page/index.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:81:"D:\code\FilePress\/./core/template/default/common/container/pc/header_default.htm";i:1795747101;s:81:"D:\code\FilePress\/./core/template/default/common/container/pc/ucenter_header.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_pichome_storehouseview_pc_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" href="user/my/template/pc/assets/index.css?<?php echo VERHASH;?>">
<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/storehouse/pc/assets/css/library.css?<?php echo VERHASH;?>">
<style>

</style></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
<el-container class="page-main"><el-header class="page-header"  height="60px">
    <a  href="<?php echo $_G['siteurl'];?>" class="h-left" style="text-decoration: none;">
        <el-image class="logo" src="data/attachment/sitelogo/sitelogo.png?<?php echo VERHASH;?>" fit="contain">
            <template #error><div class="el-image__placeholder"></div></template>
        </el-image>
        <el-link :underline="false" href="<?php echo $_G['siteurl'];?>"><el-text tag="b" size="large" style="color:var(--el-text-color-primary)"><?php echo $appname?$appname:$_G['setting']['sitename']?></el-text></el-link>
    </a>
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
</el-header><el-main>
<div class="container">
<div class="ucenter-header">
<el-space  class="uinfo" alignment="center">
<el-avatar :size="120"  alt="<?php echo $_G['username'];?>"><?php echo avatar_block($_G['uid']);?></el-avatar>
<div class="utitle">
<div><el-text size="large" tag="b"><?php echo $_G['username'];?></el-text></div>
<div><el-text type="info" size="small"><?php echo $_G['group']['grouptitle'];?></el-text></div>
</div>
</el-space>
<div class="uedit hide" >
<?php if($_GET['mod'] != 'my') { ?>
<el-link href="user.php?mod=my"><el-icon :size="20"><Edit /></el-icon></el-link>
<?php } ?>
</div>
<div class="unav" style="height:58px">
<el-menu
:default-active="UcenterHeaderMenuIndex"
class="el-menu-userCenterHeader"
mode="horizontal"
@select="handleSelectUserCenterMenu"
  >
<template  v-for="(item,index) in UcenterNavigations">
<el-menu-item  :Index="item.id" :path="item.url"><a :href="item.url">{{item.name}}</a></el-menu-item>
</template>
  </el-menu>
</div>
</div>

<script>
// -1更新失败,0未导入,1准备中,2导入中,3校验中,4完成
    const UcenterHeader = {
data(){
return {
UcenterNavigations:null
};
},
created(){
let self=this;
axios.get('user.php?mod=my&do=getNavigation').then(function(res){
self.UcenterNavigations=res.data;
}).catch(function (error) {
    console.log(error);
});
},
 methods:{
 handleSelectUserCenterMenu:function(index,indexPath,item){
let url='';
this.UcenterNavigations.map((item)=>{
if(item.id==index) url=item.url;
return;
});
location.href=url;
 }
 },
 mounted(){
            
        }
}
</script><div class="notification" style="border: 0;background: transparent;padding: 20px 0;">

                <ul class="wrap-content">
                    <?php if(is_array($data)) foreach($data as $val) { ?>                    <li 
                        class="piece" style="cursor: default;">
                        <el-card shadow="hover"> 
                            <a 
href="<?php echo $val['url'];?>"
class="box-images" 
style="--background-image-url:url(<?php echo $val['icon'];?>)">
                                <el-image style="width: 100%; height: 100%;" src="<?php echo $val['icon'];?>" fit="contain">
                                    <template #error><div class="el-image__placeholder"></div></template>
                                </el-image>
                            </a>
                            <div class="layer">
                                <div style="height: 96px;padding-top: 24px;">
                                    <p class="name">
                                        <?php if($val['type'] == 1) { ?>
                                        <el-image
                                            style="width: 22px; height: 22px;margin-right: 8px;"
                                            src="dzz/pichome/image/library/file.png"
                                            fit="contain">
                                            <template #error><div class="el-image__placeholder"></div></template>
                                        </el-image>
                                        <?php } elseif($val['type'] == 2) { ?>
                                            <el-image
                                            style="width: 22px; height: 22px;margin-right: 8px;"
                                                src="dzz/pichome/image/library/billfish.png"
                                                fit="contain">
                                                <template #error><div class="el-image__placeholder"></div></template>
                                            </el-image>
                                        <?php } else { ?>
                                        <el-image
                                        style="width: 22px; height: 22px;margin-right: 8px;"
                                            src="dzz/pichome/image/library/eagle.png"
                                            fit="contain">
                                            <template #error><div class="el-image__placeholder"></div></template>
                                        </el-image>
                                        <?php } ?>
                                        <el-text class="el-text--default" truncated style="font-size: 20px;font-weight: 700;
                                        color: var(--el-text-color-primary);"><?php echo $val['appname'];?></el-text>
                                    </p>
                                    <div>
                                        <el-link 
                                            class="link" 
                                            type="primary" 
                                            href="<?php echo $val['url'];?>"
                                            target="_blank"
                                            :underline="false"
                                        ><?php echo $_G['siteurl'];?><?php echo $val['url'];?></el-link>
                                    </div>
                                </div>
<div class="operation">
<a class="el-button el-button--success edit" :href="'<?php echo MOD_URL;?>&op=library&do=filelist#appid=<?php echo $val['appid'];?>'" target="_blank">
<span>编辑</span>
</a>
</div>
                            </div>
                            </template>
                        </el-card>
                    </li>
                    <?php } ?>
                </ul>
</div>
</div>
</el-main>
</el-container>
</div>

<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
const dzzoffice = createApp({
data() {
return {
DocumentThemeColor:'',
UcenterHeaderMenuIndex:'library',
}
},
        mixins:[UcenterHeader],
watch:{
DocumentThemeColor:{
handler(newval){
document.querySelector('html').className = newval
},
deep:true,
// immediate:true
}


},
created() {
 //主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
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



},
mounted() {}
});
dzzoffice.use(ElementPlus, {
        locale: <?php echo $_G['language_list'][$_G['language']]['elementflagCamel'];?>,
});
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
dzzoffice.component(key, component)
}
dzzoffice.component('international',international);
dzzoffice.component('comavatar', comavatar);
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