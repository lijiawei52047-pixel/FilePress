<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:7:{s:60:"D:\code\FilePress\/./dzz/publish/template/main/page/main.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:68:"D:\code\FilePress\/./dzz/publish/template/main/components/header.htm";i:1795747102;s:66:"D:\code\FilePress\/./dzz/publish/template/main/components/left.htm";i:1795747102;s:67:"D:\code\FilePress\/./dzz/publish/template/main/components/basic.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_publish_main_page_main_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/main/assets/css/index.css?<?php echo VERHASH;?>"/></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
    <el-container class="page-main">
        <el-header style="padding: 0;">
            <el-header class="page-header"  height="60px">
    <div class="h-left">
        <el-link :underline="false" href="index.php?mod=manage"  style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon>
            <el-text tag="b" size="large" style="color:var(--el-text-color-primary)"><?php echo $navtitle;?></el-text></el-link>
    </div>

    <div class="h-center" style="justify-content: center;">
        <el-input
            class="headerkeyword "
            v-model="keyword"
            size="large"
            style="width: 35%;"
            @clear="handleSearchClear"
            clearable
            placeholder="搜索"
            @keyup.enter.native="handleSearch"
        >
            <template #append>
                <el-button type="primary" @click="handleSearch" icon="Search"></el-button>
            </template>
        </el-input>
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
</el-header>        </el-header>
        <el-container>
            <el-aside width="200px">
                <el-menu
    :default-active="LeftActive"
    style="height: 100%;"
    @select="handleLeftSelect">
    <el-menu-item v-for="item in leftData" :index="item.flag">
        <template v-if="item.flag == 0">
            <!-- 全部 -->
            <el-icon>
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6H8C6.89543 6 6 6.89543 6 8V18C6 19.1046 6.89543 20 8 20H18C19.1046 20 20 19.1046 20 18V8C20 6.89543 19.1046 6 18 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M18 28H8C6.89543 28 6 28.8954 6 30V40C6 41.1046 6.89543 42 8 42H18C19.1046 42 20 41.1046 20 40V30C20 28.8954 19.1046 28 18 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 6H30C28.8954 6 28 6.89543 28 8V18C28 19.1046 28.8954 20 30 20H40C41.1046 20 42 19.1046 42 18V8C42 6.89543 41.1046 6 40 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 28H30C28.8954 28 28 28.8954 28 30V40C28 41.1046 28.8954 42 30 42H40C41.1046 42 42 41.1046 42 40V30C42 28.8954 41.1046 28 40 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>
            </el-icon>
        </template>
        <template v-else-if="item.flag == 1">
            <!-- 单文件 -->
            <el-icon><Document /></el-icon>
        </template>
        <template v-else-if="item.flag == 2">
            <!-- 多文件 -->
            <el-icon>
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="13" y="10" width="28" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M35 10V4H8C7.44772 4 7 4.44772 7 5V38H13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 22H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 30H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </el-icon>
        </template>
        <template v-else-if="item.flag == 3">
            <!-- 库发布 -->
            <el-icon>
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.59202 19.4667C4.29018 18.2091 5.24343 17 6.53679 17H41.4632C42.7566 17 43.7098 18.2091 43.408 19.4667L38.368 40.4667C38.1522 41.366 37.348 42 36.4232 42H11.5768C10.652 42 9.84784 41.366 9.63202 40.4667L4.59202 19.4667Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="11" y="7" width="8" height="10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 17L25.5 8L38 17" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 25H23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            </el-icon>
        </template>
        <template v-else-if="item.flag == 5">
            <!-- 智能数据 -->
            <el-icon>
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M24.0002 45C27.2208 45 32.7276 40.8 32.7276 24C32.7276 7.2 27.2208 3 24.0002 3C20.7797 3 15.2729 7.48302 15.2729 24C15.2729 40.517 20.7797 45 24.0002 45Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10515 35.0001C6.71545 37.8124 13.2479 40.4211 28.364 31.6211C43.48 22.8211 44.5057 15.8124 42.8954 13.0001C41.2851 10.1878 34.4981 7.72728 19.6367 16.3791C4.77521 25.0308 3.49489 32.1878 5.10515 35.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10506 13.0001C3.4948 15.8124 4.52046 22.8211 19.6366 31.6211C34.7527 40.4211 41.285 37.8124 42.8953 35.0001C44.5056 32.1878 43.2253 25.0308 28.3638 16.3791C13.5024 7.72728 6.71537 10.1878 5.10506 13.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </el-icon>
        </template>
        <template v-else-if="item.flag == 4">
            <!-- 单页 -->
            <el-icon>
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 4H11C9.89543 4 9 4.89543 9 6V42C9 43.1046 9.89543 44 11 44H39C40.1046 44 41 43.1046 41 42V6C41 4.89543 40.1046 4 39 4Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 30L31 30" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 36H24" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="17" y="12" width="14" height="10" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </el-icon>
        </template>
        <template v-else-if="item.flag == 6">
            <!-- 合集 -->
            <el-icon>
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 7V19H7C5.89543 19 5 19.8954 5 21V41C5 42.1046 5.89543 43 7 43H27C28.1046 43 29 42.1046 29 41V29H41C42.1046 29 43 28.1046 43 27V7C43 5.89543 42.1046 5 41 5H21C19.8954 5 19 5.89543 19 7Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </el-icon>
        </template>
        <template v-else-if="item.flag == 7">
            <!-- 删除 -->
            <el-icon>
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 12L16.2 5H31.8L33 12" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M6 12H42" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M37 12L35 43H13L11 12H37Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 35H29" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            </el-icon>
        </template>
        <a :href="'<?php echo MOD_URL;?>&op=admin#ptype='+item.flag">{{item.name}}</a>
    </el-menu-item>
</el-menu>

<script type="text/javascript">
const LightMixin = {
data(){
return {
                LeftActive:0,
                leftData:[
                    {name:'全部发布',flag:0},
                    {name:'单文件',flag:1},
                    {name:'多文件',flag:2},
                    {name:'库发布',flag:3},
                    {name:'智能数据',flag:5},
                    {name:'单页',flag:4},
                    {name:'合集',flag:6},
                    {name:'回收站',flag:7},
                ],
}
},
        created() {

        },
methods:{
            handleLeftSelect(data){
                if(data == parseInt(this.LeftActive))return false;
                this.LeftActive = data;
                this.pageData.page = 1;
                window.location.hash='#ptype='+data;
                this.GetData();
            },
}
};
</script>            </el-aside>
            <el-main style="padding: 0;">
                <el-scrollbar ref="refscrollbar" style="padding: 20px;">
                    <div style="width: 100%;overflow: hidden;">
                         
<el-table ref="multipleTableRef" row-key="id" :data="tableData"  @selection-change="handleSelectionChange" style="width: 100%">
    <el-table-column type="selection" :selectable="selectable"  width="40"></el-table-column>
    <el-table-column prop="type" label="类型" width="60px" align="center">
        <template #default="scope">
            <template v-if="parseInt(scope.row.ptype) == 0">
                <!-- 全部 -->
                <el-icon style="font-size: 20px;">
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6H8C6.89543 6 6 6.89543 6 8V18C6 19.1046 6.89543 20 8 20H18C19.1046 20 20 19.1046 20 18V8C20 6.89543 19.1046 6 18 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M18 28H8C6.89543 28 6 28.8954 6 30V40C6 41.1046 6.89543 42 8 42H18C19.1046 42 20 41.1046 20 40V30C20 28.8954 19.1046 28 18 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 6H30C28.8954 6 28 6.89543 28 8V18C28 19.1046 28.8954 20 30 20H40C41.1046 20 42 19.1046 42 18V8C42 6.89543 41.1046 6 40 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 28H30C28.8954 28 28 28.8954 28 30V40C28 41.1046 28.8954 42 30 42H40C41.1046 42 42 41.1046 42 40V30C42 28.8954 41.1046 28 40 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>
                </el-icon>
            </template>
            <template v-else-if="parseInt(scope.row.ptype) == 1">
                <!-- 单文件 -->
                <el-icon style="font-size: 20px;"><Document /></el-icon>
            </template>
            <template v-else-if="parseInt(scope.row.ptype) == 2">
                <!-- 多文件 -->
                <el-icon style="font-size: 20px;">
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="13" y="10" width="28" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M35 10V4H8C7.44772 4 7 4.44772 7 5V38H13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 22H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 30H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </el-icon>
            </template>
            <template v-else-if="parseInt(scope.row.ptype) == 3">
                <!-- 库发布 -->
                <el-icon style="font-size: 20px;">
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.59202 19.4667C4.29018 18.2091 5.24343 17 6.53679 17H41.4632C42.7566 17 43.7098 18.2091 43.408 19.4667L38.368 40.4667C38.1522 41.366 37.348 42 36.4232 42H11.5768C10.652 42 9.84784 41.366 9.63202 40.4667L4.59202 19.4667Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="11" y="7" width="8" height="10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 17L25.5 8L38 17" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 25H23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                </el-icon>
            </template>
            <template v-else-if="parseInt(scope.row.ptype) == 5">
                <!-- 智能数据 -->
                <el-icon style="font-size: 20px;">
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M24.0002 45C27.2208 45 32.7276 40.8 32.7276 24C32.7276 7.2 27.2208 3 24.0002 3C20.7797 3 15.2729 7.48302 15.2729 24C15.2729 40.517 20.7797 45 24.0002 45Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10515 35.0001C6.71545 37.8124 13.2479 40.4211 28.364 31.6211C43.48 22.8211 44.5057 15.8124 42.8954 13.0001C41.2851 10.1878 34.4981 7.72728 19.6367 16.3791C4.77521 25.0308 3.49489 32.1878 5.10515 35.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10506 13.0001C3.4948 15.8124 4.52046 22.8211 19.6366 31.6211C34.7527 40.4211 41.285 37.8124 42.8953 35.0001C44.5056 32.1878 43.2253 25.0308 28.3638 16.3791C13.5024 7.72728 6.71537 10.1878 5.10506 13.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </el-icon>
            </template>
            <template v-else-if="parseInt(scope.row.ptype) == 4">
                <!-- 单页 -->
                <el-icon style="font-size: 20px;">
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 4H11C9.89543 4 9 4.89543 9 6V42C9 43.1046 9.89543 44 11 44H39C40.1046 44 41 43.1046 41 42V6C41 4.89543 40.1046 4 39 4Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 30L31 30" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 36H24" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="17" y="12" width="14" height="10" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </el-icon>
            </template>
            <template v-else-if="parseInt(scope.row.ptype) == 6">
                <!-- 合集 -->

                <el-icon style="font-size: 20px;color:var(--el-color-primary)" title="智能合集" v-if="scope.row.flag">
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 7V19H7C5.89543 19 5 19.8954 5 21V41C5 42.1046 5.89543 43 7 43H27C28.1046 43 29 42.1046 29 41V29H41C42.1046 29 43 28.1046 43 27V7C43 5.89543 42.1046 5 41 5H21C19.8954 5 19 5.89543 19 7Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </el-icon>
                <el-icon style="font-size: 20px;"  title="手动合集" v-else>
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 7V19H7C5.89543 19 5 19.8954 5 21V41C5 42.1046 5.89543 43 7 43H27C28.1046 43 29 42.1046 29 41V29H41C42.1046 29 43 28.1046 43 27V7C43 5.89543 42.1046 5 41 5H21C19.8954 5 19 5.89543 19 7Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </el-icon>
            </template>
            <template v-else-if="parseInt(scope.row.ptype) == 7">
                <!-- 删除 -->
                <el-icon style="font-size: 20px;">
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 12L16.2 5H31.8L33 12" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M6 12H42" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M37 12L35 43H13L11 12H37Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 35H29" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                </el-icon>
            </template>
        </template>
    </el-table-column>
    <el-table-column prop="pname" label="标题" show-overflow-tooltip>
        <template #default="scope">
        <el-link :href="scope.row.url" target="_preview">{{scope.row.pname}}</el-link>
        </template>
    </el-table-column>
    <el-table-column prop="tname" label="模板名称" width="150px"></el-table-column>
    <el-table-column v-if="parseInt(LeftActive) != 6" prop="tname" label="所属合集" show-overflow-tooltip width="250px">
        <template #default="scope">
         <el-text style="padding:0 3px;" v-for="rpdata in scope.row.rpdatas">{{rpdata.pname}}</el-text>
        </template>
    </el-table-column>
    <!--<el-table-column prop="cview" label="查看次数" width="80px"></el-table-column>

    <el-table-column prop="cdownload" label="下载次数" width="80px"></el-table-column>-->
    <el-table-column prop="updatedate" label="更新时间" width="200px"></el-table-column>

    <el-table-column  prop="pstatus"  :label="parseInt(LeftActive) !== 7?'状态':'还原'"  width="100">
        <template #default="scope">
            <el-switch 
            v-model="scope.row.pstatus"
            :active-value="1"
            :inactive-value="0"
            @change="handleStatus(scope.row)"></el-switch>                             
        </template>
    </el-table-column>

    <el-table-column prop="" label="操作" width="255">
        <template #default="scope">
            <el-button title="加入合集" v-if="parseInt(LeftActive)!=6" type="primary" size="small" plain  @click="handleEditCollect(scope.row.id)"> <el-icon>
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 7V19H7C5.89543 19 5 19.8954 5 21V41C5 42.1046 5.89543 43 7 43H27C28.1046 43 29 42.1046 29 41V29H41C42.1046 29 43 28.1046 43 27V7C43 5.89543 42.1046 5 41 5H21C19.8954 5 19 5.89543 19 7Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </el-icon></el-button>
            <el-popover
                placement="top"
                popper-class="qrcode-box"
                :width="144"
                @before-enter="TableGeturlqrcode(scope.row.id)"
                trigger="hover">
                <div class="box" v-loading="!scope.row.isqrcode">
                    <el-image draggable="false" v-if="scope.row.qrcodeurl" :src="scope.row.qrcodeurl" fit="contain">
                        <template #error><div class="el-image__placeholder"></div></template>
                    </el-image>
                    <el-text tag="p" style="text-align: center;padding-top: 12px;">手机扫码 查看网站</el-text>
                    <div v-if="scope.row.qrcodeurl" class="download" @click="TableDownQrcodeurl(scope.row.qrcodeurl)">
                        <div style="text-align: center;">
                            <el-icon style="font-size: 22px;"><Download /></el-icon>
                            <el-text tag="p" style="width: 100%;">下载二维码</el-text>
                        </div>
                    </div>
                </div>
                <template #reference>
                    <el-button type="info" plain  size="small">
                        <el-icon>
                            <svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M112 195.84A83.84 83.84 0 0 1 195.84 112h202.992a83.84 83.84 0 0 1 83.84 83.84v202.992a83.84 83.84 0 0 1-83.84 83.84H195.84A83.84 83.84 0 0 1 112 398.832V195.84zM195.84 176A19.84 19.84 0 0 0 176 195.84v202.992c0 10.96 8.88 19.84 19.84 19.84h202.992a19.84 19.84 0 0 0 19.84-19.84V195.84A19.84 19.84 0 0 0 398.832 176H195.84z m345.488 19.84A83.84 83.84 0 0 1 625.168 112H828.16A83.84 83.84 0 0 1 912 195.84v202.992a83.84 83.84 0 0 1-83.84 83.84H625.184a83.84 83.84 0 0 1-83.84-83.84V195.84z m83.84-19.84a19.84 19.84 0 0 0-19.84 19.84v202.992c0 10.96 8.88 19.84 19.84 19.84H828.16A19.84 19.84 0 0 0 848 398.832V195.84A19.84 19.84 0 0 0 828.16 176H625.184zM112 625.168a83.84 83.84 0 0 1 83.84-83.84h202.992a83.84 83.84 0 0 1 83.84 83.84V828.16A83.84 83.84 0 0 1 398.832 912H195.84A83.84 83.84 0 0 1 112 828.16V625.184z m83.84-19.84a19.84 19.84 0 0 0-19.84 19.84V828.16c0 10.944 8.88 19.824 19.84 19.824h202.992a19.84 19.84 0 0 0 19.84-19.84V625.184a19.84 19.84 0 0 0-19.84-19.84H195.84z m345.488-32a32 32 0 0 1 32-32h88.16a32 32 0 0 1 32 32v86.832h49.088v-86.832a32 32 0 0 1 32-32h95.84a32 32 0 0 1 0 64h-63.84v86.832a32 32 0 0 1-32 32h-113.072a32 32 0 0 1-32-32v-86.832h-24.16v92.592a32 32 0 1 1-64 0v-124.592z m329.088 54.256a32 32 0 0 1 32 32v53.184a32 32 0 0 1-64 0v-53.184a32 32 0 0 1 32-32z m-240.912 150.832a32 32 0 0 1 32-32h134.16a32 32 0 0 1 0 64h-102.16v29.92H838.4v-21.184a32 32 0 0 1 64 0v53.184a32 32 0 0 1-32 32H661.504a32 32 0 0 1-32-32v-93.92z m-56.16-12.832a32 32 0 0 1 32 32v74.752a32 32 0 1 1-64 0v-74.752a32 32 0 0 1 32-32z"></path></svg>
                        </el-icon>
                    </el-button>
                </template>
            </el-popover>
            <el-button title="复制" type="info" size="small" plain icon="CopyDocument" @click="CopyUrl(scope.row.address)" style="margin-left: 12px;"></el-button>
            <el-button title="编辑" type="success" size="small" plain icon="EditPen" @click="handleedit(scope.row.id)"></el-button>
            <el-popconfirm :title="parseInt(LeftActive) < 7 ? '确定放入回收站吗？':'此操作为彻底删除且无法恢复，确定要删除选中的发布吗？'" @confirm="handleDelete(scope.row.id)">
                <template #reference>
                    <el-button title="删除" type="danger" size="small" plain icon="Delete"></el-button>
                </template>
            </el-popconfirm>
            
        </template>
    </el-table-column>
</el-table>

                        <div style="display: flex;justify-content:space-between; padding-top: 20px;">
                            <div v-if="parseInt(LeftActive) == 6" style="text-align: left;">
                                <el-button size="large" icon="CirclePlus" type="primary" @click="addCollection(0)">创建合集</el-button>
                                <el-button size="large" icon="CirclePlus" type="info" @click="addCollection(1)">创建智能合集</el-button>
                            </div>
                            <div  style="text-align: left;">
                                <el-dropdown v-if="checks.length>0"   @command="handleBatchCommand">
                                    <el-button type="primary" class="el-dropdown-link">
                                        批量操作
                                      <el-icon class="el-icon--right">
                                        <arrow-down />
                                      </el-icon>
                                    </el-button>
                                    <template #dropdown>
                                        <el-dropdown-menu>
                                            <template v-if="parseInt(LeftActive) == 7">
                                                <el-dropdown-item command="batchDelete">彻底删除</el-dropdown-item>
                                                <el-dropdown-item command="Restore">还原</el-dropdown-item>
                                            </template>
                                            <template v-else>
                                                <el-dropdown-item command="batchDelete">批量删除</el-dropdown-item>
                                                <el-dropdown-item v-if="parseInt(LeftActive) != 6 " command="Collect">
                                                    加入合集</el-dropdown-item>
                                                <el-dropdown-item  command="enableStatus">启用</el-dropdown-item>
                                                <el-dropdown-item  command="disableStatus">关闭</el-dropdown-item>
                                            </template>
                                        </el-dropdown-menu>
                                    </template>
                                </el-dropdown>
                            </div>
                            <el-pagination v-if="pageData.count>pageData.pagesize"
                                large
                                background
                                layout="sizes,prev, pager, next, total"
                                :page-size="pageData.pagesize"
                                :page-sizes="pageData.pagesizes"
                                :total="pageData.count"
                                :current-page="pageData.page"
                                @current-change="handlePageChange"
                                @size-change="handleSizeChange"

                            ></el-pagination>
                        </div>
                    </div>
                </el-scrollbar>
            </el-main>
        </el-container>
        
    </el-container>
    <el-dialog
            v-model="batchCollectDialog.visible"
            title="选择需要加入的合集"
            width="500"
            align-center
            @open="batchCollectDialogOpen"
    >
    <div style="padding-bottom:20px">
        <el-text tag="p" style="margin-bottom: 20px;" type="info" >已选中{{batchCollectDialog.ids.length}}个文件</el-text>
        <el-select
                v-model="batchCollectDialog.rpids"
                multiple
                filterable
                placeholder="请选择合集"
                style="width: 100%"
        >
            <el-option
                    v-for="item in batchCollectDialog.collects"
                    :key="item.id"
                    :label="item.name"
                    :value="item.id"
            />
        </el-select>
        </div>
        <template #footer>
            <div class="dialog-footer">
                <el-button @click="batchCollectDialog.visible = false">取消</el-button>
                <el-button type="primary" @click="batchCollet">
                    保存
                </el-button>
            </div>
        </template>
    </el-dialog>
</div>
<script type="text/javascript">
    const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch , onUnmounted } = Vue;
    const dzzoffice = createApp({
        data() {
            return {
                DocumentThemeColor:'',
                keyword:'',
                active:0,
                tableData:[],
                checks:[],
                pageData:{
                    pagesizes:[10,20,30,50,100],
                    pagesize:20,
                    count:0,
                    page:1
                },
                batchCollectDialog:{
                    visible:false,
                    ids:[],
                    rpids:[],
                    collects:[],

                }
            }
        },
        mixins:[LightMixin],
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
            let ptype=this.GetUrlParam('ptype');
            if(ptype) {
                this.LeftActive=parseInt(ptype);

            }
            let page=this.GetUrlParam('page');
            if(page) {
                this.pagedata.page = parseInt(page);
            }
            let keyword=this.GetUrlParam('keyword');
            if(keyword) {
                this.keyword = keyword;
            }

            this.GetData();
        },
        methods: {
            async handleBatchCommand(command){
                let self=this;
                switch (command) {
                    case 'batchDelete':
                        if(parseInt(self.LeftActive) == 7) {//彻底删除
                            self.$messageBox.confirm(
                                '此操作为彻底删除且无法恢复，确定要删除选中的发布吗？',
                                '提示信息',
                                {
                                    confirmButtonText: '确定',
                                    cancelButtonText: '取消',
                                    type: 'warning',
                                    icon:'QuestionFilled'
                                }
                            ).then(async () => {
                                let {data: res } = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=del',{
                                    ids:this.checks,
                                });
                                if(res.code == 1 && res.data.length>0){
                                    res.data.forEach(data=>{
                                        self.tableData.splice(self.tableData.findIndex(item=>item.id == data),1);
                                    });
                                    self.$message.success('操作成功');

                                }else{
                                    self.$message.error('操作失败');
                                }
                            }).catch(() => {

                            })


                        }else{//放入回收站
                            let {data: res} = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=changstatus', {
                                ids: this.checks,
                                status: 2
                            });
                            if (res.code == 1) {
                                this.checks.forEach(data=>{
                                    self.tableData.splice(self.tableData.findIndex(item=>item.id == data),1);
                                });
                                 self.$message.success('操作成功')

                            } else {
                                self.$message.error('操作失败')
                            }
                        }
                        break;
                    case 'Collect':
                        self.batchCollectDialog.ids=this.checks;
                        self.batchCollectDialog.visible=true;
                        break
                    case 'Restore':
                        let {data: res2 } = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=changstatus',{
                            ids:this.checks,
                            status:0
                        });
                        if(res2.code == 1){
                            this.checks.forEach(data=>{
                                self.tableData.splice(self.tableData.findIndex(item=>item.id == data),1);
                            });
                            self.$message.success('操作成功')
                        }else{
                            self.$message.error('操作失败')
                        }
                        break;
                    case 'enableStatus':
                        let {data: res } = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=changstatus',{
                            ids:this.checks,
                            status:1
                        });
                        if(res.code == 1){
                            this.checks.forEach(data=>{
                                self.tableData[self.tableData.findIndex(item=>item.id == data)].pstatus=1;
                            });
                            self.$message.success('操作成功')
                        }else{
                            self.$message.error( '操作失败')
                        }
                        break;
                    case 'disableStatus':
                        let {data: res1 } = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=changstatus',{
                            ids:this.checks,
                            status:0
                        });
                        if(res1.code == 1){
                            this.checks.forEach(data=>{
                                self.tableData[self.tableData.findIndex(item=>item.id == data)].pstatus=0;
                            });
                            self.$message.success('操作成功')
                        }else{
                            self.$message.error('操作失败')
                        }
                        break;
                }
                return false;
            },
            handleEditCollect(id){
                this.batchCollectDialog.ids=[id];
                this.batchCollectDialog.visible=true;
            },
            async batchCollet(){
                let self=this;
                // if(this.batchCollectDialog.rpids.length<1){
                //     self.$message.error('请选择合集');
                //     return false;
                // }
                let {data: res} = await axios.post(MOD_URL+'&op=admin&operation=batchCollect',{
                    pids:this.batchCollectDialog.ids,
                    rpids:this.batchCollectDialog.rpids
                });
                if(res.success) {
                    self.$message.success('操作成功');
                    this.batchCollectDialog.visible=false;
                    this.GetData();
                }else{
                    self.$message.error('操作失败');
                }
            },
            async batchCollectDialogOpen(){
                if(this.batchCollectDialog.collects.length<1){
                    let {data: res} = await axios.post(MOD_URL+'&op=admin&operation=getCollectList',{
                        q:''
                    });
                    if(res.success) {
                        this.batchCollectDialog.collects=res.data;
                    }
                }
                let {data: res} = await axios.post(MOD_URL+'&op=admin&operation=getCollectOptions',{
                    pids:this.batchCollectDialog.ids,
                });
                if(res.success) {
                    this.batchCollectDialog.rpids=res.data;
                }else{
                    this.batchCollectDialog.visible=false;
                }
            },
            handleSizeChange( val){
                this.pageData.pagesize = val;
                this.GetData();
            },
            selectable(row){
                let self=this;
                if(row.ptype=='6' && parseInt(self.LeftActive) != 7){
                    return false;
                }else{
                    return true;
                }
            },
            handleSelectionChange(rows){
                let self=this;
                let arr = [];
                rows.forEach((row) => {
                    arr.push(row.id);
                });
                self.checks = [...new Set(arr)];
            },
            toggleSelection(rows, ignoreSelectable) {
                let self=this;
                if (rows) {
                    rows.forEach((row) => {
                        if(self.checks.includes(row.id)){
                            self.checks.splice(self.checks.indexOf(row.id),1);
                        }else{
                            self.checks.push(row.id);
                        }
                    });
                } else {
                    this.checks=[];
                }
            },
            //获取哈希参数
            GetUrlParam(name,url){
                if(!url){
                    var hash=location.hash;
                    var url=hash.replace(/&.+$/i,'').replace('#','');
                }else{
                    var url=location.hash;
                }
                if (!name) {
                    return '';
                }
                var reg = new RegExp("(^|&)" + name + "=([^&]*)(&|$)");
                if (!url) {
                    return '';
                }
                var r = url.match(reg);
                if (r !== null) {
                    return decodeURIComponent(r[2]);
                }
            },
            addCollection(flag){
                if(flag>0){
                    location.href = MOD_URL + '&op=choose&ptype=6&flag='+flag;
                }else {
                    location.href = MOD_URL + '&op=choose&ptype=6';
                }
            },
            //获取二维码
async TableGeturlqrcode(id){
const self = this;
                let curr = this.tableData.find((current) => {
                    return parseFloat(current.id) == parseFloat(id);
                });
                if(curr && curr.isqrcode){
                    return false;
                }
let {data: res} = await axios.post(MOD_URL+'&op=ajax&do=geturlqrcode',{
pid:id
});
if(res.success){
                    curr.isqrcode = true;
                    curr.qrcodeurl = res.qrcode;
}else{
self.$message.error(res.msg || '二维码获取失败');
}

},
            async handleStatus(data){
                let self = this;

                let {data: res } = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=changstatus',{
                    ids:[data.id],
                    status:parseInt(self.LeftActive) == 7?0:1
                });
                if(res.code == 1){
                    if(parseInt(self.LeftActive) == 7){
                        self.tableData.splice(self.tableData.findIndex(item=>item.id == data.id),1);
                    }
                    self.$message.success('操作成功')
                }else{
                    self.$message.error('操作失败')
                }
            },
            handleSearchClear(){
                this.pageData.page = 1;
                this.keyword='';
                this.GetData();
            },
            handleSearch(){
                this.pageData.page = 1;
                this.GetData();
            },
            handlePageChange(page){
                let self = this;
                this.pageData.page=page;
              //  self.$nextTick(()=>{
                    self.$refs.refscrollbar.scrollTo({top:0});
           //     });
                this.GetData();

            },
            handleedit(id){
                window.location.href = '<?php echo MOD_URL;?>&op=mould&id='+id;
            },
            async handleDelete(id){
                let self = this;
                let {data: res } = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=del',{
                    ids:[id]
                });
                if(res.code == 1){

                    let index = self.tableData.findIndex(item => parseInt(item.id) == parseInt(id));
                    self.tableData.splice(index,1);
                }else{
                    self.$message.error('操作失败')
                }
            },
            async GetData(){
                let self = this;
                let param = {
                    page:this.pageData.page,
                    perpage:this.pageData.pagesize,
                    ptype:this.LeftActive,
                    keyword:this.keyword
                }
                let {data: res } = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=list',param);
                this.tableData = res.data.data;
                this.pageData.count = parseInt(res.data.total);
                this.checks=[];

            },
            DocumentThemeChange(){
                if(this.DocumentThemeColor=='light'){
                    this.DocumentThemeColor='dark';
                    localStorage.setItem('theme','dark');
                }else{
                    this.DocumentThemeColor='light';
                    localStorage.setItem('theme','light');
                }
                let self=this;
            },
            CopyUrl(url){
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
        },
        mounted() {
            dzzoffice.WindowThis = this;
  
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