<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:9:{s:55:"D:\code\FilePress\/./dzz/banner/template/page/index.htm";i:1795747101;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798385992;s:80:"D:\code\FilePress\/./core/template/default/common/container/pc/header_return.htm";i:1797991412;s:65:"D:\code\FilePress\/./dzz/banner/template/components/index/top.htm";i:1795747101;s:68:"D:\code\FilePress\/./dzz/banner/template/components/index/bottom.htm";i:1795747101;s:65:"D:\code\FilePress\/./dzz/banner/template/components/index/tip.htm";i:1795747101;s:71:"D:\code\FilePress\/./dzz/banner/template/components/index/operation.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_banner_page_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/asstes/css/index.css?<?php echo VERHASH;?>">
<!-- <link rel="stylesheet" href="static/scss/admin.css?<?php echo VERHASH;?>"> -->
<script src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_banner_page_index_381ccb7e0f87b60d9a9218b7d36b99e8_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/locale/index.js?<?php echo VERHASH;?>" ></script><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=2">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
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
        <el-main style="padding: 0px;overflow: hidden;position: relative;" v-loading="treeLoading">
            <el-scrollbar>
                <div class="page-container">
                    <div style="padding: 16px 20px;background: var(--el-bg-color);padding-top: 0;border: var(--el-border);border-radius: 12px;">
    <div style="padding: 20px 0;text-align: center;">
        <el-text tag="b" size="large">顶部导航</el-text>
    </div>
    <ul class="table_header">
        <li class="cell flex" style="min-width: 120px;">名称</li>
        <li class="cell" style="min-width: 200px;">数据来源</li>
        <li class="cell" style="min-width: 80px;text-align: center;">状态</li>
        <li class="cell" style="min-width: 230px;text-align: center;">操作</li>
    </ul>
    <el-tree 
        class="table-tree" 
        ref="treeTop"
        :data="treeData.top" 
        draggable
        default-expand-all
        node-key="id"
        :props="treeProp"
        @node-drop="TreeDrop">
        <template #default="{ node, data }">
            <div class="cell flex" style="padding-left: 0;min-width: 120px;">
                <div class="name">
                    <el-image 
                    style="min-width: 23px;width:23px; height: 23px;margin-right: 6px;border-radius: var(--el-border-radius-base);" 
                    :src="data.icon" 
                    fit="cover" >
                        <template #error><div class="el-image__placeholder"></div></template>
                    </el-image>
                    <el-text class="el-tree-node__label" truncated>{{ node.label }}</el-text>
                </div>
                <div class="btn">
                    <el-button 
                    plain
                    @click.stop="OperationTree('sibling',node,'top')"
                    icon="plus">新建同级</el-button>
                <el-button
                    plain
                    icon="plus"
                    @click.stop="OperationTree('child',node,'top')">新建子级</el-button>
                </div>
            </div>
            <div class="cell" style="min-width: 200px;">
                <el-text truncated style="display: flex;align-items: center;height: 100%;">
                    <template v-if="data.btype == 0">
                        <el-icon style="font-size: 13px;margin-right: 5px;">
                            <svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M959.9972 831.9948c0 125.055218-233.59854 191.9988-451.709177 191.9988h8.127949a30.719808 30.719808 0 0 1-0.703995 0h-7.423954a30.719808 30.719808 0 0 1-0.639996 0h8.06395C297.53734 1023.9936 64.0028 957.050018 64.0028 831.9948V210.878682c0-59.775626 49.919688-113.66329 141.439116-151.551053C287.361404 25.791839 396.928719 6.847957 512 6.847957c216.318648 0 447.9972 71.423554 447.9972 204.030725l-0.064 0.639996z m-63.9996-198.526759c-84.415472 54.39966-239.614502 83.327479-387.709577 83.327479h8.191949-8.959944 8.191949c-148.095074 0-303.358104-28.927819-387.709577-83.327479V831.9948c0 62.911607 162.174986 130.751183 383.9976 131.519178 221.886613-0.767995 383.9976-68.671571 383.9976-131.519178z m-77.439516-270.974307c-83.19948 35.007781-191.422804 53.951663-306.558084 53.951663-146.559084 0-300.158124-32.831795-383.9976-95.679402l-0.064 231.038556c21.055868 53.951663 177.790889 109.055318 384.0616 109.695315 206.270711-0.639996 363.005731-55.679652 384.0616-109.631315l-0.128-232.318548a351.677802 351.677802 0 0 1-77.439516 42.943731zM512 69.503566c-221.886613 0-383.9976 74.367535-383.9976 141.439116 0 67.007581 162.110987 141.375116 383.9976 141.375116 220.990619 0 382.717608-73.023544 383.9976-139.839126v-0.831995-0.319998c0-66.751583-162.110987-141.823114-383.9976-141.823113z" ></path></svg>
                        </el-icon>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 1">
                        <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;">
                            <svg viewBox="0 0 1041 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M511.500488 63.937561c33.104671 0 59.941463 26.836792 59.941463 59.941463 0 21.351149-11.163099 40.094845-27.971684 50.713476L543.469268 255.750244h287.719025c17.655758 0 31.96878 14.313022 31.96878 31.96878v575.438049c0 17.655758-14.313022 31.96878-31.96878 31.968781H191.812683c-17.655758 0-31.96878-14.313022-31.968781-31.968781V287.719024c0-17.655758 14.313022-31.96878 31.968781-31.96878h287.719024v-81.157744c-16.548839-10.452792-27.625022-28.781893-27.96469-49.721444L451.559024 123.879024c0-33.104671 26.836792-59.941463 59.941464-59.941463z m279.726829 263.742439H231.773659v495.516098h559.453658V327.68zM631.383415 672.343415a7.992195 7.992195 0 0 1 7.992195 7.992195v47.95317a7.992195 7.992195 0 0 1-7.992195 7.992196H391.617561a7.992195 7.992195 0 0 1-7.992195-7.992196v-47.95317a7.992195 7.992195 0 0 1 7.992195-7.992195h239.765854zM119.882927 399.609756a7.992195 7.992195 0 0 1 7.992195 7.992195v303.703415a7.992195 7.992195 0 0 1-7.992195 7.992195H71.929756a7.992195 7.992195 0 0 1-7.992195-7.992195V407.601951a7.992195 7.992195 0 0 1 7.992195-7.992195h47.953171z m831.188293 0a7.992195 7.992195 0 0 1 7.992195 7.992195v303.703415a7.992195 7.992195 0 0 1-7.992195 7.992195h-47.953171a7.992195 7.992195 0 0 1-7.992195-7.992195V407.601951a7.992195 7.992195 0 0 1 7.992195-7.992195h47.953171z m-607.40683 63.937561c30.897826 0 55.945366 25.04754 55.945366 55.945366s-25.04754 55.945366-55.945366 55.945366-55.945366-25.04754-55.945366-55.945366 25.04754-55.945366 55.945366-55.945366z m335.672195 0c30.897826 0 55.945366 25.04754 55.945366 55.945366s-25.04754 55.945366-55.945366 55.945366-55.945366-25.04754-55.945365-55.945366 25.04754-55.945366 55.945365-55.945366z" fill="currentColor"></path></svg>
                        </el-icon>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 2">
                        <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;"><Tickets /></el-icon>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 3">
                        <el-tooltip
                            effect="dark"
                            :content="data.soucresname"
                            placement="top">
                            <div style="display: flex;align-items: center;height: 100%;">
                                <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;">
                                    <svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" data-v-ea893728=""><path fill="currentColor" d="M715.648 625.152 670.4 579.904l90.496-90.56c75.008-74.944 85.12-186.368 22.656-248.896-62.528-62.464-173.952-52.352-248.96 22.656L444.16 353.6l-45.248-45.248 90.496-90.496c100.032-99.968 251.968-110.08 339.456-22.656 87.488 87.488 77.312 239.424-22.656 339.456l-90.496 90.496zm-90.496 90.496-90.496 90.496C434.624 906.112 282.688 916.224 195.2 828.8c-87.488-87.488-77.312-239.424 22.656-339.456l90.496-90.496 45.248 45.248-90.496 90.56c-75.008 74.944-85.12 186.368-22.656 248.896 62.528 62.464 173.952 52.352 248.96-22.656l90.496-90.496 45.248 45.248zm0-362.048 45.248 45.248L398.848 670.4 353.6 625.152 625.152 353.6z"></path></svg>
                                </el-icon>
                                链接
                            </div>
                        </el-tooltip>
                    </template>
                    <template v-else-if="data.btype == 4">
                        <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;">
                            <svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 40V19C6 17.8954 6.89543 17 8 17H15C16.1046 17 17 17.8954 17 19V29C17 30.1046 17.8954 31 19 31H29C30.1046 31 31 31.8954 31 33V40C31 41.1046 30.1046 42 29 42H8C6.89543 42 6 41.1046 6 40Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
                                <path d="M42 8V29C42 30.1046 41.1046 31 40 31H33C31.8954 31 31 30.1046 31 29V19C31 17.8954 30.1046 17 29 17H19C17.8954 17 17 16.1046 17 15V8C17 6.89543 17.8954 6 19 6H40C41.1046 6 42 6.89543 42 8Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
                            </svg>
                        </el-icon>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 6">
                        <template v-if="parseInt(data.ptype) == 0">
                            <!-- 全部 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6H8C6.89543 6 6 6.89543 6 8V18C6 19.1046 6.89543 20 8 20H18C19.1046 20 20 19.1046 20 18V8C20 6.89543 19.1046 6 18 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M18 28H8C6.89543 28 6 28.8954 6 30V40C6 41.1046 6.89543 42 8 42H18C19.1046 42 20 41.1046 20 40V30C20 28.8954 19.1046 28 18 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 6H30C28.8954 6 28 6.89543 28 8V18C28 19.1046 28.8954 20 30 20H40C41.1046 20 42 19.1046 42 18V8C42 6.89543 41.1046 6 40 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 28H30C28.8954 28 28 28.8954 28 30V40C28 41.1046 28.8954 42 30 42H40C41.1046 42 42 41.1046 42 40V30C42 28.8954 41.1046 28 40 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 1">
                            <!-- 单文件 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;"><Document /></el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 2">
                            <!-- 多文件 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="13" y="10" width="28" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M35 10V4H8C7.44772 4 7 4.44772 7 5V38H13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 22H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 30H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 3">
                            <!-- 库发布 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.59202 19.4667C4.29018 18.2091 5.24343 17 6.53679 17H41.4632C42.7566 17 43.7098 18.2091 43.408 19.4667L38.368 40.4667C38.1522 41.366 37.348 42 36.4232 42H11.5768C10.652 42 9.84784 41.366 9.63202 40.4667L4.59202 19.4667Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="11" y="7" width="8" height="10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 17L25.5 8L38 17" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 25H23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 5">
                            <!-- 智能数据 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M24.0002 45C27.2208 45 32.7276 40.8 32.7276 24C32.7276 7.2 27.2208 3 24.0002 3C20.7797 3 15.2729 7.48302 15.2729 24C15.2729 40.517 20.7797 45 24.0002 45Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10515 35.0001C6.71545 37.8124 13.2479 40.4211 28.364 31.6211C43.48 22.8211 44.5057 15.8124 42.8954 13.0001C41.2851 10.1878 34.4981 7.72728 19.6367 16.3791C4.77521 25.0308 3.49489 32.1878 5.10515 35.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10506 13.0001C3.4948 15.8124 4.52046 22.8211 19.6366 31.6211C34.7527 40.4211 41.285 37.8124 42.8953 35.0001C44.5056 32.1878 43.2253 25.0308 28.3638 16.3791C13.5024 7.72728 6.71537 10.1878 5.10506 13.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 4">
                            <!-- 单页 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 4H11C9.89543 4 9 4.89543 9 6V42C9 43.1046 9.89543 44 11 44H39C40.1046 44 41 43.1046 41 42V6C41 4.89543 40.1046 4 39 4Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 30L31 30" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 36H24" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="17" y="12" width="14" height="10" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 6">
                            <!-- 合集 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 7V19H7C5.89543 19 5 19.8954 5 21V41C5 42.1046 5.89543 43 7 43H27C28.1046 43 29 42.1046 29 41V29H41C42.1046 29 43 28.1046 43 27V7C43 5.89543 42.1046 5 41 5H21C19.8954 5 19 5.89543 19 7Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 7">
                            <!-- 删除 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 12L16.2 5H31.8L33 12" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M6 12H42" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M37 12L35 43H13L11 12H37Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 35H29" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                            </el-icon>
                        </template>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 5">
                        <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;"><Coin /></el-icon>
                        无数据
                    </template>
                    
                    
                </el-text>
                

            </div>
            <div @click.stop class="cell" style="min-width: 80px;text-align: center;">
                <el-switch
                    v-model="data.isshow"
                    active-value="1"
                    inactive-value="0"
                    @change="TreeStatus(data)"
                ></el-switch>
            </div>
            <div class="cell" style="min-width:230px;">
                <el-button 
                    icon="edit"
                    @click.stop="OperationTree('edit',node,'top')">编辑</el-button>
               <template v-if="!parseInt(data.issystem)">
                <el-popconfirm title="当前及当前子节点一并删除，确定删除？" @confirm="OperationTree('delete',node,'top')">
                    <template #reference>
                        <el-button
                            type="danger"
                            plain
                            icon="delete">删除</el-button>
                    </template>
                </el-popconfirm>
               </template>
            </div>
            </template>
    </el-tree>
    <div class="el-table__append-wrapper">
        <el-button 
            style="width: 100%;border-radius: 0;height: 65px;font-size: 16px;" 
            plain 
            text 
            @click="OperationAddNew('top')" 
            icon="CirclePlus">添加</el-button>
    </div>
</div>                    <div style="padding: 16px 20px;background: var(--el-bg-color);padding-top: 0;border: var(--el-border);border-radius: 12px;margin-top: 20px;">
    <div style="padding: 20px 0;text-align: center;">
        <el-text tag="b" size="large">底部导航</el-text>
    </div>
    <ul class="table_header">
        <li class="cell flex" style="min-width: 120px;">名称</li>
        <li class="cell" style="min-width: 200px;">数据来源</li>
        <li class="cell" style="min-width: 80px;text-align: center;">状态</li>
        <li class="cell" style="min-width: 230px;text-align: center;">操作</li>
    </ul>
    <el-tree 
        class="table-tree" 
        :data="treeData.bottom" 
        draggable
        default-expand-all
        node-key="id"
        :props="treeProp"
        @node-drop="TreeDrop">
        <template #default="{ node, data }">
            <div class="cell flex" style="padding-left: 0;min-width: 120px;">
                <div class="name">
                    <el-image 
                    style="min-width: 23px;width:23px; height: 23px;margin-right: 6px;border-radius: var(--el-border-radius-base);" 
                    :src="data.icon" 
                    fit="cover" >
                        <template #error><div class="el-image__placeholder"></div></template>
                    </el-image>
                    <el-text class="el-tree-node__label" truncated>{{ node.label }}</el-text>
                </div>
                <div class="btn">
                    <el-button 
                    plain
                    @click.stop="OperationTree('sibling',node,'bottom')"
                    icon="plus">新建同级</el-button>
                <el-button
                    plain
                    icon="plus"
                    @click.stop="OperationTree('child',node,'bottom')">新建子级</el-button>
                </div>
            </div>
            <div class="cell" style="min-width: 200px;">
                <el-text truncated style="display: flex;align-items: center;height: 100%;">
                    <template v-if="data.btype == 0">
                        <el-icon style="font-size: 13px;margin-right: 5px;">
                            <svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M959.9972 831.9948c0 125.055218-233.59854 191.9988-451.709177 191.9988h8.127949a30.719808 30.719808 0 0 1-0.703995 0h-7.423954a30.719808 30.719808 0 0 1-0.639996 0h8.06395C297.53734 1023.9936 64.0028 957.050018 64.0028 831.9948V210.878682c0-59.775626 49.919688-113.66329 141.439116-151.551053C287.361404 25.791839 396.928719 6.847957 512 6.847957c216.318648 0 447.9972 71.423554 447.9972 204.030725l-0.064 0.639996z m-63.9996-198.526759c-84.415472 54.39966-239.614502 83.327479-387.709577 83.327479h8.191949-8.959944 8.191949c-148.095074 0-303.358104-28.927819-387.709577-83.327479V831.9948c0 62.911607 162.174986 130.751183 383.9976 131.519178 221.886613-0.767995 383.9976-68.671571 383.9976-131.519178z m-77.439516-270.974307c-83.19948 35.007781-191.422804 53.951663-306.558084 53.951663-146.559084 0-300.158124-32.831795-383.9976-95.679402l-0.064 231.038556c21.055868 53.951663 177.790889 109.055318 384.0616 109.695315 206.270711-0.639996 363.005731-55.679652 384.0616-109.631315l-0.128-232.318548a351.677802 351.677802 0 0 1-77.439516 42.943731zM512 69.503566c-221.886613 0-383.9976 74.367535-383.9976 141.439116 0 67.007581 162.110987 141.375116 383.9976 141.375116 220.990619 0 382.717608-73.023544 383.9976-139.839126v-0.831995-0.319998c0-66.751583-162.110987-141.823114-383.9976-141.823113z" ></path></svg>
                        </el-icon>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 1">
                        <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;">
                            <svg viewBox="0 0 1041 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M511.500488 63.937561c33.104671 0 59.941463 26.836792 59.941463 59.941463 0 21.351149-11.163099 40.094845-27.971684 50.713476L543.469268 255.750244h287.719025c17.655758 0 31.96878 14.313022 31.96878 31.96878v575.438049c0 17.655758-14.313022 31.96878-31.96878 31.968781H191.812683c-17.655758 0-31.96878-14.313022-31.968781-31.968781V287.719024c0-17.655758 14.313022-31.96878 31.968781-31.96878h287.719024v-81.157744c-16.548839-10.452792-27.625022-28.781893-27.96469-49.721444L451.559024 123.879024c0-33.104671 26.836792-59.941463 59.941464-59.941463z m279.726829 263.742439H231.773659v495.516098h559.453658V327.68zM631.383415 672.343415a7.992195 7.992195 0 0 1 7.992195 7.992195v47.95317a7.992195 7.992195 0 0 1-7.992195 7.992196H391.617561a7.992195 7.992195 0 0 1-7.992195-7.992196v-47.95317a7.992195 7.992195 0 0 1 7.992195-7.992195h239.765854zM119.882927 399.609756a7.992195 7.992195 0 0 1 7.992195 7.992195v303.703415a7.992195 7.992195 0 0 1-7.992195 7.992195H71.929756a7.992195 7.992195 0 0 1-7.992195-7.992195V407.601951a7.992195 7.992195 0 0 1 7.992195-7.992195h47.953171z m831.188293 0a7.992195 7.992195 0 0 1 7.992195 7.992195v303.703415a7.992195 7.992195 0 0 1-7.992195 7.992195h-47.953171a7.992195 7.992195 0 0 1-7.992195-7.992195V407.601951a7.992195 7.992195 0 0 1 7.992195-7.992195h47.953171z m-607.40683 63.937561c30.897826 0 55.945366 25.04754 55.945366 55.945366s-25.04754 55.945366-55.945366 55.945366-55.945366-25.04754-55.945366-55.945366 25.04754-55.945366 55.945366-55.945366z m335.672195 0c30.897826 0 55.945366 25.04754 55.945366 55.945366s-25.04754 55.945366-55.945366 55.945366-55.945366-25.04754-55.945365-55.945366 25.04754-55.945366 55.945365-55.945366z" fill="currentColor"></path></svg>
                        </el-icon>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 2">
                        <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;"><Tickets /></el-icon>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 3">
                        <el-tooltip
                            effect="dark"
                            :content="data.soucresname"
                            placement="top">
                            <div style="display: flex;align-items: center;height: 100%;">
                                <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;">
                                    <svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" data-v-ea893728=""><path fill="currentColor" d="M715.648 625.152 670.4 579.904l90.496-90.56c75.008-74.944 85.12-186.368 22.656-248.896-62.528-62.464-173.952-52.352-248.96 22.656L444.16 353.6l-45.248-45.248 90.496-90.496c100.032-99.968 251.968-110.08 339.456-22.656 87.488 87.488 77.312 239.424-22.656 339.456l-90.496 90.496zm-90.496 90.496-90.496 90.496C434.624 906.112 282.688 916.224 195.2 828.8c-87.488-87.488-77.312-239.424 22.656-339.456l90.496-90.496 45.248 45.248-90.496 90.56c-75.008 74.944-85.12 186.368-22.656 248.896 62.528 62.464 173.952 52.352 248.96-22.656l90.496-90.496 45.248 45.248zm0-362.048 45.248 45.248L398.848 670.4 353.6 625.152 625.152 353.6z"></path></svg>
                                </el-icon>
                                链接
                            </div>
                        </el-tooltip>
                    </template>
                    <template v-else-if="data.btype == 4">
                        <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;">
                            <svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 40V19C6 17.8954 6.89543 17 8 17H15C16.1046 17 17 17.8954 17 19V29C17 30.1046 17.8954 31 19 31H29C30.1046 31 31 31.8954 31 33V40C31 41.1046 30.1046 42 29 42H8C6.89543 42 6 41.1046 6 40Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
                                <path d="M42 8V29C42 30.1046 41.1046 31 40 31H33C31.8954 31 31 30.1046 31 29V19C31 17.8954 30.1046 17 29 17H19C17.8954 17 17 16.1046 17 15V8C17 6.89543 17.8954 6 19 6H40C41.1046 6 42 6.89543 42 8Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
                            </svg>
                        </el-icon>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 6">
                        <template v-if="parseInt(data.ptype) == 0">
                            <!-- 全部 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6H8C6.89543 6 6 6.89543 6 8V18C6 19.1046 6.89543 20 8 20H18C19.1046 20 20 19.1046 20 18V8C20 6.89543 19.1046 6 18 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M18 28H8C6.89543 28 6 28.8954 6 30V40C6 41.1046 6.89543 42 8 42H18C19.1046 42 20 41.1046 20 40V30C20 28.8954 19.1046 28 18 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 6H30C28.8954 6 28 6.89543 28 8V18C28 19.1046 28.8954 20 30 20H40C41.1046 20 42 19.1046 42 18V8C42 6.89543 41.1046 6 40 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 28H30C28.8954 28 28 28.8954 28 30V40C28 41.1046 28.8954 42 30 42H40C41.1046 42 42 41.1046 42 40V30C42 28.8954 41.1046 28 40 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 1">
                            <!-- 单文件 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;"><Document /></el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 2">
                            <!-- 多文件 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="13" y="10" width="28" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M35 10V4H8C7.44772 4 7 4.44772 7 5V38H13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 22H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 30H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 3">
                            <!-- 库发布 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.59202 19.4667C4.29018 18.2091 5.24343 17 6.53679 17H41.4632C42.7566 17 43.7098 18.2091 43.408 19.4667L38.368 40.4667C38.1522 41.366 37.348 42 36.4232 42H11.5768C10.652 42 9.84784 41.366 9.63202 40.4667L4.59202 19.4667Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="11" y="7" width="8" height="10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 17L25.5 8L38 17" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 25H23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 5">
                            <!-- 智能数据 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M24.0002 45C27.2208 45 32.7276 40.8 32.7276 24C32.7276 7.2 27.2208 3 24.0002 3C20.7797 3 15.2729 7.48302 15.2729 24C15.2729 40.517 20.7797 45 24.0002 45Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10515 35.0001C6.71545 37.8124 13.2479 40.4211 28.364 31.6211C43.48 22.8211 44.5057 15.8124 42.8954 13.0001C41.2851 10.1878 34.4981 7.72728 19.6367 16.3791C4.77521 25.0308 3.49489 32.1878 5.10515 35.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10506 13.0001C3.4948 15.8124 4.52046 22.8211 19.6366 31.6211C34.7527 40.4211 41.285 37.8124 42.8953 35.0001C44.5056 32.1878 43.2253 25.0308 28.3638 16.3791C13.5024 7.72728 6.71537 10.1878 5.10506 13.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 4">
                            <!-- 单页 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 4H11C9.89543 4 9 4.89543 9 6V42C9 43.1046 9.89543 44 11 44H39C40.1046 44 41 43.1046 41 42V6C41 4.89543 40.1046 4 39 4Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 30L31 30" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 36H24" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="17" y="12" width="14" height="10" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 6">
                            <!-- 合集 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 7V19H7C5.89543 19 5 19.8954 5 21V41C5 42.1046 5.89543 43 7 43H27C28.1046 43 29 42.1046 29 41V29H41C42.1046 29 43 28.1046 43 27V7C43 5.89543 42.1046 5 41 5H21C19.8954 5 19 5.89543 19 7Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </el-icon>
                        </template>
                        <template v-else-if="parseInt(data.ptype) == 7">
                            <!-- 删除 -->
                            <el-icon style="font-size: 20px;vertical-align: text-bottom;margin-right:5px;">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 12L16.2 5H31.8L33 12" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M6 12H42" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M37 12L35 43H13L11 12H37Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 35H29" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                            </el-icon>
                        </template>
                        {{ data.soucresname }}
                    </template>
                    <template v-else-if="data.btype == 5">
                        <el-icon style="font-size: var(--el-font-size-medium);margin-right: 5px;"><Coin /></el-icon>
                        无数据
                    </template>
                    
                </el-text>
                

            </div>
            <div @click.stop class="cell" style="min-width: 80px;text-align: center;">
                <el-switch
                    v-model="data.isshow"
                    active-value="1"
                    inactive-value="0"
                    @change="TreeStatus(data)"
                ></el-switch>
            </div>
            <div class="cell" style="min-width:230px;text-align: center;">
                <el-button 
                    icon="edit"
                    @click="OperationTree('edit',node,'bottom')">编辑</el-button>
                <el-popconfirm title="当前及当前子节点一并删除，确定删除？" @confirm="OperationTree('delete',node,'bottom')">
                    <template #reference>
                        <el-button
                            type="danger"
                            plain
                            icon="delete">删除</el-button>
                    </template>
                </el-popconfirm>
            </div>
            </template>
    </el-tree>
    <div class="el-table__append-wrapper">
        <el-button 
            style="width: 100%;border-radius: 0;height: 65px;font-size: 16px;" 
            plain 
            text 
            @click="OperationAddNew('bottom')" 
            icon="CirclePlus">添加</el-button>
    </div>
</div><div style="padding-top: 20px;">
    <p class="tip">
        <el-text>
            <el-icon>
                <svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg"><path d="M959.9972 831.9948c0 125.055218-233.59854 191.9988-451.709177 191.9988h8.127949a30.719808 30.719808 0 0 1-0.703995 0h-7.423954a30.719808 30.719808 0 0 1-0.639996 0h8.06395C297.53734 1023.9936 64.0028 957.050018 64.0028 831.9948V210.878682c0-59.775626 49.919688-113.66329 141.439116-151.551053C287.361404 25.791839 396.928719 6.847957 512 6.847957c216.318648 0 447.9972 71.423554 447.9972 204.030725l-0.064 0.639996z m-63.9996-198.526759c-84.415472 54.39966-239.614502 83.327479-387.709577 83.327479h8.191949-8.959944 8.191949c-148.095074 0-303.358104-28.927819-387.709577-83.327479V831.9948c0 62.911607 162.174986 130.751183 383.9976 131.519178 221.886613-0.767995 383.9976-68.671571 383.9976-131.519178z m-77.439516-270.974307c-83.19948 35.007781-191.422804 53.951663-306.558084 53.951663-146.559084 0-300.158124-32.831795-383.9976-95.679402l-0.064 231.038556c21.055868 53.951663 177.790889 109.055318 384.0616 109.695315 206.270711-0.639996 363.005731-55.679652 384.0616-109.631315l-0.128-232.318548a351.677802 351.677802 0 0 1-77.439516 42.943731zM512 69.503566c-221.886613 0-383.9976 74.367535-383.9976 141.439116 0 67.007581 162.110987 141.375116 383.9976 141.375116 220.990619 0 382.717608-73.023544 383.9976-139.839126v-0.831995-0.319998c0-66.751583-162.110987-141.823114-383.9976-141.823113z" ></path></svg>
            </el-icon>
            库
        </el-text>
        <el-text style="margin-left: 8px;">
            <el-icon style="font-size: var(--el-font-size-medium);"><Tickets /></el-icon>
            单页
        </el-text>
        <el-text style="margin-left: 8px;">
            <el-icon style="font-size: var(--el-font-size-medium);">
                <svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" data-v-ea893728=""><path fill="currentColor" d="M715.648 625.152 670.4 579.904l90.496-90.56c75.008-74.944 85.12-186.368 22.656-248.896-62.528-62.464-173.952-52.352-248.96 22.656L444.16 353.6l-45.248-45.248 90.496-90.496c100.032-99.968 251.968-110.08 339.456-22.656 87.488 87.488 77.312 239.424-22.656 339.456l-90.496 90.496zm-90.496 90.496-90.496 90.496C434.624 906.112 282.688 916.224 195.2 828.8c-87.488-87.488-77.312-239.424 22.656-339.456l90.496-90.496 45.248 45.248-90.496 90.56c-75.008 74.944-85.12 186.368-22.656 248.896 62.528 62.464 173.952 52.352 248.96-22.656l90.496-90.496 45.248 45.248zm0-362.048 45.248 45.248L398.848 670.4 353.6 625.152 625.152 353.6z"></path></svg>
            </el-icon>
            链接
        </el-text>
        <el-text style="margin-left: 8px;">
            <el-icon style="font-size: var(--el-font-size-medium);">
                <svg width="24" height="24" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 40V19C6 17.8954 6.89543 17 8 17H15C16.1046 17 17 17.8954 17 19V29C17 30.1046 17.8954 31 19 31H29C30.1046 31 31 31.8954 31 33V40C31 41.1046 30.1046 42 29 42H8C6.89543 42 6 41.1046 6 40Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
                    <path d="M42 8V29C42 30.1046 41.1046 31 40 31H33C31.8954 31 31 30.1046 31 29V19C31 17.8954 30.1046 17 29 17H19C17.8954 17 17 16.1046 17 15V8C17 6.89543 17.8954 6 19 6H40C41.1046 6 42 6.89543 42 8Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
                </svg>
            </el-icon>
            tab
        </el-text>
        <el-text style="margin-left: 8px;">
            <el-icon style="font-size: var(--el-font-size-medium);"><Position /></el-icon>
            发布
        </el-text>
    </p>
</div>                </div>
               
            </el-scrollbar>		
        </el-main>
</el-container>
    <el-dialog
    v-model="DialogData.visible"
    :title="DialogData.types=='add'?'创建栏目':'编辑栏目'"
    width="60%"
    @open="OperationShow"
    @closed="OperationClose"
    :close-on-click-modal="!DialogData.loading"
    :close-on-press-escape="!DialogData.loading"
    :show-close="!DialogData.loading">
    <el-form 
        :model="DialogData" 
        label-width="120px" 
        label-suffix="："
        :rules="OperationRules"
        ref="OperationRef"
        v-loading="DialogData.loading">
        <el-form-item label="图标">
            <el-upload
                class="avatar-uploader"
                name="files"
                accept="image/gif,image/png,image/jpg,image/jpeg,image/svg"
                action="<?php echo MOD_URL;?>&op=bannerinterfcae&do=upload" 
                :show-file-list="false"
                name="files[]"
                :on-success="handleAvatarSuccess">
                <template  v-if="DialogData.img">
                    <div class="el-upload-list__item-actions">
                        <span class="el-upload-list__item-delete" @click.stop="OperationCloseImage">
                            <el-icon><Delete /></el-icon>
                        </span>
                    </div>
                </template>
                <el-image v-if="DialogData.img" :src="DialogData.img" style="width: 100px; height: 100px;"  fit="cover" >
                    <template #error><div class="el-image__placeholder"></div></template>
                </el-image>
                <el-icon v-else class="avatar-uploader-icon"><Plus /></el-icon>
            </el-upload>
        </el-form-item>
        <el-form-item label="名称" prop="bannername">
            <div class="language-box">
                <el-input style="width: 50%;" v-model="DialogData.bannername"  ></el-input>
                <language 
                v-if="DialogData.langkey&&DialogData.langkey.bannername" 
                :langkey="DialogData.langkey.bannername"
                @change="DialogDataBannernameChange"></language>
            </div>
            
        </el-form-item>


        <template v-if="(!DialogData.node || DialogData.node.level == 1) && DialogData.direction =='top'">
            <el-form-item label="显示下级" prop="showchildren">
                <div class="language-box">
                    <el-radio-group v-model="DialogData.showchildren">
                        <el-radio border :label="1" size="large">是</el-radio>
                        <el-radio border :label="0" size="large">否</el-radio>
                    </el-radio-group>
                </div>
                
            </el-form-item>
        </template>
        
        <template v-if="DialogData.types!='add' && DialogData.type != 3 && DialogData.type != 1 && DialogData.type != 6">
            <el-form-item label="访问地址">
                <div style="display: flex;flex: 1;">
                    <el-input 
                        style="max-width: 50%;"
                        v-model="DialogData.address"
                        :disabled="parseFloat(DialogData.pathinfo)?false:true"
                        @input="SettingAddressInput"
                        maxlength="30">
                        <template #prepend><?php echo $_G['siteurl'];?></template>
                    </el-input>
                    <div style="white-space: nowrap;margin-left: 12px;">
                        <el-button icon="CopyDocument" @click="RightCopyUrl(DialogData.address)" plain>复制链接</el-button>
                        <el-popover
                            placement="top"
                            popper-class="qrcode-box"
                            :width="224"
                            :teleported="false"
                            @before-enter="TableGeturlqrcode"
                            trigger="hover">
                            <div v-loading="!SettingQrcode.isqrcode" style="width: 200px;font-size: 0;">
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
            </el-form-item>
        </template>
        <el-form-item label="状态">
            <el-switch v-model="DialogData.isshow" :active-value="1" :inactive-value="0" :disabled="DialogData.notallowedit"></el-switch>
        </el-form-item>
        <el-form-item label="数据类型">
            <el-radio-group v-model="DialogData.type" @change="OperationGetTypesChange" :disabled="DialogData.notallowedit">
                <el-radio border :label="6" size="large" style="margin: 0 15px 15px 0;min-width: 110px">发布</el-radio>
                <el-radio border :label="0" size="large"  style="margin: 0 15px 15px 0;min-width: 110px">库</el-radio>
                 <el-radio border :label="1" size="large" style="margin: 0 15px 15px 0;min-width: 110px">智能数据</el-radio>
                <el-radio border :label="2" size="large" style="margin: 0 15px 15px 0;min-width: 110px">单页</el-radio>
                <el-radio border :label="3" size="large" style="margin: 0 15px 15px 0;min-width: 110px">链接</el-radio>
                <?php if(defined('LICENSE_VERSION') && LICENSE_VERSION == 'Enterprise') { ?>
                <el-radio border :label="4" size="large" style="margin: 0 15px 15px 0;min-width: 110px">专辑</el-radio>
                <?php } ?>
                <el-radio border :label="5" size="large" style="margin: 0 15px 15px 0;min-width: 110px">无数据</el-radio>
            </el-radio-group>
        </el-form-item>
        <el-form-item label="数据来源" prop="value" v-if="DialogData.type != 5">
            <template v-if="DialogData.type == 3">
                <el-input style="width: 50%;" v-model="DialogData.value" @input="SettingLinkInput"></el-input>
            </template>
            <template v-else>
                <el-select style="width: 50%;"
                           v-model="DialogData.value"
                           :disabled="DialogData.notallowedit"
                           filterable
                           remote
                           :remote-method="getSourcelist"
                           :loading="DialogData.loading"
                >

                        <template v-if="DialogData.type == 0">
                            <el-option
                                v-for="item in DialogData.dataList.ku"
                                :key="item.id"
                                :label="item.name"
                                :value="item.id"></el-option>
                        </template>
                        <template v-else-if="DialogData.type == 1">
                            <el-option
                                v-for="item in DialogData.dataList.sources"
                                :key="item.id"
                                :label="item.name"
                                :value="item.id"></el-option>
                        </template>

                        <template v-else-if="DialogData.type == 2">
                            <el-option
                                v-for="item in DialogData.dataList.alonepage"
                                :key="item.id"
                                :label="item.name"
                                :value="item.id"></el-option>
                        </template>
                    <?php if(defined('LICENSE_VERSION') && LICENSE_VERSION == 'Enterprise') { ?>
                        <template v-else-if="DialogData.type == 4">
                            <el-option
                                v-for="item in DialogData.dataList.tab"
                                :key="item.gid"
                                :label="item.name"
                                :value="item.gid"></el-option>
                        </template>
                    <?php } ?>
                        <template v-else-if="DialogData.type == 6">
                            <el-option
                                    v-for="item in DialogData.dataList.publish"
                                    :key="item.id"
                                    :label="item.name"
                                    :value="item.id">
                                <template v-if="parseInt(item.ptype) == 0">
                                    <!-- 全部 -->
                                    <el-icon style="font-size: 20px;vertical-align: text-bottom">
                                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6H8C6.89543 6 6 6.89543 6 8V18C6 19.1046 6.89543 20 8 20H18C19.1046 20 20 19.1046 20 18V8C20 6.89543 19.1046 6 18 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M18 28H8C6.89543 28 6 28.8954 6 30V40C6 41.1046 6.89543 42 8 42H18C19.1046 42 20 41.1046 20 40V30C20 28.8954 19.1046 28 18 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 6H30C28.8954 6 28 6.89543 28 8V18C28 19.1046 28.8954 20 30 20H40C41.1046 20 42 19.1046 42 18V8C42 6.89543 41.1046 6 40 6Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M40 28H30C28.8954 28 28 28.8954 28 30V40C28 41.1046 28.8954 42 30 42H40C41.1046 42 42 41.1046 42 40V30C42 28.8954 41.1046 28 40 28Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>
                                    </el-icon>
                                </template>
                                <template v-else-if="parseInt(item.ptype) == 1">
                                    <!-- 单文件 -->
                                    <el-icon style="font-size: 20px;vertical-align: text-bottom"><Document /></el-icon>
                                </template>
                                <template v-else-if="parseInt(item.ptype) == 2">
                                    <!-- 多文件 -->
                                    <el-icon style="font-size: 20px;vertical-align: text-bottom">
                                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="13" y="10" width="28" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M35 10V4H8C7.44772 4 7 4.44772 7 5V38H13" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 22H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 30H33" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </el-icon>
                                </template>
                                <template v-else-if="parseInt(item.ptype) == 3">
                                    <!-- 库发布 -->
                                    <el-icon style="font-size: 20px;vertical-align: text-bottom">
                                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.59202 19.4667C4.29018 18.2091 5.24343 17 6.53679 17H41.4632C42.7566 17 43.7098 18.2091 43.408 19.4667L38.368 40.4667C38.1522 41.366 37.348 42 36.4232 42H11.5768C10.652 42 9.84784 41.366 9.63202 40.4667L4.59202 19.4667Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="11" y="7" width="8" height="10" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 17L25.5 8L38 17" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 25H23" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                    </el-icon>
                                </template>
                                <template v-else-if="parseInt(item.ptype) == 5">
                                    <!-- 智能数据 -->
                                    <el-icon style="font-size: 20px;vertical-align: text-bottom">
                                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M24.0002 45C27.2208 45 32.7276 40.8 32.7276 24C32.7276 7.2 27.2208 3 24.0002 3C20.7797 3 15.2729 7.48302 15.2729 24C15.2729 40.517 20.7797 45 24.0002 45Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10515 35.0001C6.71545 37.8124 13.2479 40.4211 28.364 31.6211C43.48 22.8211 44.5057 15.8124 42.8954 13.0001C41.2851 10.1878 34.4981 7.72728 19.6367 16.3791C4.77521 25.0308 3.49489 32.1878 5.10515 35.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M5.10506 13.0001C3.4948 15.8124 4.52046 22.8211 19.6366 31.6211C34.7527 40.4211 41.285 37.8124 42.8953 35.0001C44.5056 32.1878 43.2253 25.0308 28.3638 16.3791C13.5024 7.72728 6.71537 10.1878 5.10506 13.0001Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </el-icon>
                                </template>
                                <template v-else-if="parseInt(item.ptype) == 4">
                                    <!-- 单页 -->
                                    <el-icon style="font-size: 20px;vertical-align: text-bottom">
                                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M39 4H11C9.89543 4 9 4.89543 9 6V42C9 43.1046 9.89543 44 11 44H39C40.1046 44 41 43.1046 41 42V6C41 4.89543 40.1046 4 39 4Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 30L31 30" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 36H24" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><rect x="17" y="12" width="14" height="10" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </el-icon>
                                </template>
                                <template v-else-if="parseInt(item.ptype) == 6">
                                    <!-- 合集 -->
                                    <el-icon style="font-size: 20px;vertical-align: text-bottom">
                                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 7V19H7C5.89543 19 5 19.8954 5 21V41C5 42.1046 5.89543 43 7 43H27C28.1046 43 29 42.1046 29 41V29H41C42.1046 29 43 28.1046 43 27V7C43 5.89543 42.1046 5 41 5H21C19.8954 5 19 5.89543 19 7Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </el-icon>
                                </template>
                                <template v-else-if="parseInt(item.ptype) == 7">
                                    <!-- 删除 -->
                                    <el-icon style="font-size: 20px;vertical-align: text-bottom">
                                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 12L16.2 5H31.8L33 12" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M6 12H42" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M37 12L35 43H13L11 12H37Z" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 35H29" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                    </el-icon>
                                </template>
                                <span style="margin-left:10px;">{{item.name}}</span>
                            </el-option>
                        </template>
                  </el-select>
            </template>
            
        </el-form-item>
    </el-form>
<template #footer>
<span class="dialog-footer">
    <el-button @click="DialogData.visible = false" :disabled="DialogData.loading">取消</el-button>
    <el-button type="primary" @click="OperationSubmit" :disabled="DialogData.loading">确定</el-button>
</span>
</template>
</el-dialog>
<script>
    const OperationMixi = {
        data(){
            return {
                DialogData:{
                    visible:false,
                    loading:true,
                    pathinfo:parseFloat('<?php echo $_G['setting']['pathinfo'];?>'),
                    types:'add',
                    direction:'top',
                    ftypes:'',
                    address:'',
                    img:'',
                    aid:0,
                    bannername:'',
                    isshow:1,
                    type:6,
                    value:'',
                    valuename:'',
                    node:null,
                    dataList:{
                        ku:[],
                        sources:[],
                        alonepage:[],
                        tab:[],
                        publish:[],

                    },
                    showchildren:0,
                    notallowedit:0,
                    langkey:''
                },
                OperationRules:{
                    bannername: [
                        { required: true, message: '栏目名称不能为空', trigger: 'blur' },
                    ],
                    value: [
                        { required: true, message: '数据来源不能为空', trigger: 'change' },
                    ],
                },
                SettingQrcode:{
isqrcode:false,
qrcodeurl:''
},
                SettingAddressOld:'',
            }
        },
        methods:{
            SettingAddressInput(value){
                const regex = /^[a-zA-Z_0-9]+$/;
                if (!regex.test(value)) {
                    this.DialogData.address = this.SettingAddressOld;
                }else{
                    this.SettingAddressOld = value;
                }
            },
            SettingLinkInput(value){
                let re = /[\u4e00-\u9fa5]/g;  // 匹配任何中文字符
                if (re.test(value)) {
                    // 如果输入中包含中文字符，将其值设置为上一个有效的值
                    this.DialogData.value = this.DialogData.value.replace(re, '');
                }
            },
            OperationAddNew(type){
                this.DialogData.direction = type;
                this.DialogData.node = '';
                this.DialogData.visible=true;
            },
            OperationClose(){
                this.DialogData = {
                    visible:false,
                    loading:true,
                    types:'add',
                    pathinfo:parseFloat('<?php echo $_G['setting']['pathinfo'];?>'),
                    direction:'top',
                    ftypes:'',
                    img:'',
                    aid:0,
                    bannername:'',
                    isshow:1,
                    type:0,
                    value:'',
                    valuename:'',
                    node:null,
                    dataList:{
                        ku:[],
                        sources:[],
                        alonepage:[],
                        tab:[],
                        publish:[],
                    }
                };
                this.SettingQrcode = {
isqrcode:false,
qrcodeurl:''
}
            },
            OperationCloseImage(){
                this.DialogData.aid = 0;
                this.DialogData.img = '';
            },
            OperationValue(){
                let value = this.DialogData.value;
                let stype = this.DialogData.type;
                switch(stype){
                    case 0://库
                        var data = this.DialogData.dataList.ku;
                    break;
                    case 1://智能数据
                        var data = this.DialogData.dataList.sources;
                    break;
                    case 6://发布
                        var data = this.DialogData.dataList.publish;
                    break;
                    case 2://单页
                        var data = this.DialogData.dataList.alonepage;
                    break;
                    case 3://链接
                        var data = [];
                    break;
                    case 4://专辑
                        var data = this.DialogData.dataList.tab;
                    break;
                }
                let curr = data.find((current) => {
                    return current.id == value;
                });
                if(curr){
                    this.DialogData.valuename = curr.name;
                }else{
                    this.DialogData.valuename = '';
                }

            },
            handleAvatarSuccess(response, uploadFile, uploadFiles){
                const self = this;
                if(response.files[0].error){
                    self.$message.error(response.files[0].error)
                }else{
                    this.DialogData.img = response.files[0].data.img;
                    this.DialogData.aid = response.files[0].data.aid;
                }
                
            },
            OperationShow(){
                if(this.DialogData.types == 'add'){
                    this.DialogData.loading = false;
                    this.OperationGetTypes();
                }else{
                    this.DialogData.loading = true;
                    this.OperationGetData();
                }
            },
            //获取二维码
async TableGeturlqrcode(){
                const self = this;
                if(this.SettingQrcode.isqrcode)return false;
var {data: res} = await axios.post(BaseUrl+'&do=geturlqrcode',{
id:self.DialogData.node.data.id
});
if(res.success){
this.SettingQrcode.isqrcode = true;
                    this.SettingQrcode.qrcodeurl = res.qrcode;
}else{
self.$message.error(res.msg || '二维码获取失败');
}

},

            async OperationGetData(){
                const self = this;
                const {data: res} = await axios.post(BaseUrl+'&do=editbannerdata',{
                    bid:this.DialogData.node.data.id,
                });
                self.DialogData.loading = false;
                if(res.success){
                    self.DialogData.showchildren = parseInt(res.data.showchildren);
                    self.DialogData.img = res.data.iconpath;
                    self.DialogData.aid = res.data.icon;
                    self.DialogData.bannername = res.data.bannername;
                    self.DialogData.type = parseInt(res.data.btype);
                    self.DialogData.isshow = parseInt(res.data.isshow);
                    self.DialogData.address = res.data.url;
                    self.SettingAddressOld = res.data.url;
                    self.DialogData.value = res.data.bdata;
                    self.DialogData.langkey = res.data.langkey || '';
                    self.DialogData.notallowedit = parseFloat(res.data.notallowedit);
                    self.OperationGetTypes();
                }else{
                    self.DialogData.visible = false;
                    self.$message.error(res.msg || '数据获取失败');
                }
            },
            OperationGetTypesChange(val){
                if(parseInt(val) == 5)return false;
                this.DialogData.value = '';
                this.DialogData.valuename = '';
                this.getSourcelist();
            },
            async OperationGetTypes(){
                const self = this;
                let stype = self.DialogData.type;
                
                if(stype == 0 && self.DialogData.dataList.ku.length){
                    self.OperationValue();
                    return false;
                }
                if(stype == 1 && self.DialogData.dataList.sources.length){
                    self.OperationValue();
                    return false;
                }
                if(stype == 6 && self.DialogData.dataList.publish.length){
                    self.OperationValue();
                   return false;
                }
                if(stype == 2 && self.DialogData.dataList.alonepage.length){
                    self.OperationValue();
                    return false;
                }
                if(stype == 4 && self.DialogData.dataList.tab.length){
                    self.OperationValue();
                    return false;
                }
                if(stype == 3){
                    return false;
                }
                let dataurl='';
                let params ={};
                if(stype == 2 ){
                    dataurl=BaseUrl+'&do=getalonepage';
                }else if(stype == 4){
                    dataurl=BaseUrl+'&do=gettabdata';
                }else if(stype == 1){
                    dataurl=BaseUrl+'&do=getIntelligentData';
                 }else if(stype == 6){
                    dataurl=BaseUrl+'&do=getPublishData';
                    params = {
                        id:this.DialogData.value
                    }
                }else{
                    dataurl=BaseUrl+'&do=getapporsources';
                    params = {
                        stype:stype,
                    }

                }

                const {data: res} = await axios.post(dataurl,params);
                if(res.success){
                    if(stype == 0){
                        self.DialogData.dataList.ku = res.data;
                    }else if(stype == 1){
                        self.DialogData.dataList.sources = res.data;
                     }else if(stype == 6){
                        self.DialogData.dataList.publish = res.data;
                    }else if(stype == 2){
                        self.DialogData.dataList.alonepage = res.data;
                    }else if(stype == 4){
                        self.DialogData.dataList.tab = res.data;
                    }
                    self.OperationValue();
                }else{
                    self.$message.error(res.msg || '数据源数据获取失败');
                }
            },
            async getSourcelist(q){
                const self = this;
                let stype = self.DialogData.type;
                let params = {
                    q:q,
                    id:this.DialogData.value,
                    stype:stype,
                };
                const {data: res} = await axios.post(BaseUrl+'&do=getSourceData',params);
                if(res.success){

                    if(stype == 0){
                        self.DialogData.dataList.ku = res.data;
                    }else if(stype == 1){
                        self.DialogData.dataList.sources = res.data;
                    }else if(stype == 6){
                        self.DialogData.dataList.publish = res.data;
                    }else if(stype == 2){
                        self.DialogData.dataList.alonepage = res.data;
                    }else if(stype == 4){
                        self.DialogData.dataList.tab = res.data;
                    }
                    self.OperationValue();
                }else{
                    self.$message.error(res.msg || '数据源数据获取失败');
                }

            },
            OperationSubmit(){
                const self = this;
                self.$refs.OperationRef.validate(function(valid){
                    if(valid){
                        if(self.DialogData.types == 'add'){
                            self.OperationAddSubmit();
                        }else{
                            self.OperationEditSubmit();
                        }
                        
                    }
                })
            },
            async OperationAddSubmit(){
                const self = this;
                self.DialogData.loading = true;
                let param = {
                    addbanner:true,
                    formhash:'<?php echo FORMHASH;?>',
                    bannername:self.DialogData.bannername,
                    btype:self.DialogData.type,
                    isbottom:self.DialogData.direction=='top'?0:1,
                    icon:self.DialogData.aid,
                    isshow:self.DialogData.isshow,
                    bdata:self.DialogData.value,
                    showchildren:self.DialogData.showchildren,
                    pid:0,
                    disp:self.DialogData.direction=='top'?self.treeData.top.length:self.treeData.bottom.length
                };
               
                if(self.DialogData.ftypes == 'child'){
                    param.pid = self.DialogData.node.data.id;
                    param.disp = self.DialogData.node.data.children.length;
                }else if(self.DialogData.ftypes == 'sibling'){
                    if(self.DialogData.node && self.DialogData.node.level > 1){
                        param.pid = self.DialogData.node.parent.data.id;
                        param.disp = self.DialogData.node.parent.data.children.length;
                    }
                }   
                const {data: res} = await axios.post(BaseUrl+'&do=addbanner',param);
                self.DialogData.loading = false;
                if(res.success){
                    let str = {
                        id:res.data.bid,
                        bannername:self.DialogData.bannername,
                        icon:self.DialogData.img,
                        soucresname:self.DialogData.valuename,
                        isshow:self.DialogData.isshow+'',
                        btype:self.DialogData.type
                    };
                    let stype = self.DialogData.type;
                    if(stype >2){
                        str.soucresname = self.DialogData.value;
                    }
                    if(self.DialogData.node){
                        if(self.DialogData.ftypes == 'child'){
                            self.DialogData.node.data.children.push(str);
                        }else if(self.DialogData.ftypes == 'sibling'){
                            if(self.DialogData.node.level > 1){
                                self.DialogData.node.parent.data.children.push(str);
                            }else{
                                self.treeData[self.DialogData.direction].push(str);
                            }
                        }
                    }else{
                        self.treeData[self.DialogData.direction].push(str);
                    }
                    self.DialogData.visible = false;
                }else{
                    self.$message.error(res.msg || '提交失败');
                }
            },
            async OperationEditSubmit(){
                const self = this;
                self.DialogData.loading = true;
                const {data: res} = await axios.post(BaseUrl+'&do=editbannerdata',{
                    editbanner:true,
                    formhash:'<?php echo FORMHASH;?>',
                    bid:self.DialogData.node.data.id,
                    address:self.DialogData.address,
                    bannername:self.DialogData.bannername,
                    btype:self.DialogData.type,
                    icon:self.DialogData.aid,
                    isshow:self.DialogData.isshow,
                    bdata:self.DialogData.value,
                    disp:self.DialogData.node.data.disp,
                    pid:self.DialogData.node.data.pid,
                    showchildren:self.DialogData.showchildren,
                    isbottom:self.DialogData.direction=='top'?0:1,
                });
                self.DialogData.loading = false;
                if(res.success){
                    let stype = self.DialogData.type;
                    self.DialogData.node.data.icon = self.DialogData.img;
                    self.DialogData.node.data.bannername = self.DialogData.bannername;
                    if(stype < 3){
                        self.DialogData.node.data.soucresname = self.DialogData.valuename;
                    }else{
                        self.DialogData.node.data.soucresname = self.DialogData.value;
                    }
                    self.DialogData.node.data.btype = self.DialogData.type;
                    self.DialogData.node.data.isshow = self.DialogData.isshow+'';
                    self.DialogData.visible = false;
                    self.$message({
                        type:'success',
                        message:'编辑成功'
                    })
                }else{
                    self.$message.error(res.msg || '编辑失败');
                }
            },
            DialogDataBannernameChange(val){
                this.DialogData.bannername = val;
                this.DialogData.node.data.bannername = val;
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
        }
    }
</script></div>
<script type="text/javascript">
    const BaseUrl = '<?php echo MOD_URL;?>&op=bannerinterfcae';
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
const dzzoffice = createApp({
data() {
return {
                treeLoading:true,
                treeData:{
                    top:[],
                    bottom:[]
                },
                treeProp:{
                    label:'bannername',
                },
                HeaderMenuIndex:'banner',
                DocumentThemeColor:''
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
            this.GetData();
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
mixins:[OperationMixi],
methods: {
            //树拖动
            async TreeDrop(before,after,inner){
                let param = {
id:before.data.id,
oid:after.data.id,
type:inner,
};
                const {data: res} = await axios.post(BaseUrl+'&do=move',param);
                if(res.success){

                }else{
                    self.$message.error(res.msg || '排序失败');
                }


            },
            async TreeStatus(data){
                const self = this;
                const {data: res} = await axios.post(BaseUrl+'&do=setstatus',{
                    id:data.id,
                    isshow:data.isshow
                });
                if(res.success){

                }else{
                    self.$message.error(res.msg || '设置失败');
                }
            },
            //树得操作
            OperationTree(type,node,direction){
                this.DialogData.direction = direction;
                if(type == 'sibling'){//添加同级
                    this.DialogData.types = 'add';
                    this.DialogData.node = node;
                    this.DialogData.ftypes = 'sibling';
                    this.DialogData.visible = true;

                }else if(type == 'child'){//添加子级
                    if(node.data && !node.data.children){
                        node.data.children = [];
                    }
                    this.DialogData.ftypes = 'child';
                    this.DialogData.types = 'add';
                    this.DialogData.node = node;
                    this.DialogData.visible = true;
                }else if(type == 'delete'){//删除
                    this.TreeDelete(node)
                }else if(type == 'edit'){
                    this.DialogData.types = 'edit';
                    this.DialogData.node = node;
                    this.DialogData.visible = true;
                }
            },
            async TreeDelete(node){
                const self = this;
                const {data: res} = await axios.post(BaseUrl+'&do=delbanner',{
                    id:node.data.id
                });
                if(res.success){
                    if(node.level == 1){
                        const index = self.treeData[this.DialogData.direction].findIndex((d) => parseInt(d.id) === parseInt(node.data.id));
                        self.treeData[this.DialogData.direction].splice(index, 1);
                    }else{
                        const parent = node.parent;
                        const children = parent.data.children;
                        const index = children.findIndex((d) => d.id === node.data.id)
                        children.splice(index, 1);
                    }
                    self.$message({
                        type:'success',
                        message:'删除成功'
                    })
                }else{
                    self.$message.error(res.msg || '删除失败');
                }
            },
            async GetData(){
                const self = this;
                const {data: res} = await axios.get(BaseUrl+'&do=bannerlist&ajax_submit=1');
                self.treeLoading = false;
                if(res.success){
                    self.treeData.top = res.data.top || [];
                    self.treeData.bottom = res.data.bottom || [];
                }else{
                    self.$message.error(res.msg || '数据获取失败');
                }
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
mounted() {
            const self = this;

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