<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:3:{s:49:"D:\code\FilePress\/./dzz/roles/template/index.htm";i:1798385992;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798387040;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_roles_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<link rel="stylesheet" href="dzz/roles/template/roles.css?v=1"><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=3">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="roles-app" v-cloak>
    <header class="roles-header">
        <div class="roles-brand"><img src="dzz/images/app/user.png" width="28" height="28" alt=""><h1>角色管理</h1></div>
        <nav><el-link href="admin.php?mod=orguser" :underline="false">用户管理</el-link><el-link href="index.php?mod=manage" :underline="false">管理工具</el-link></nav>
    </header>
    <main class="roles-main">
        <form class="roles-search" @submit.prevent="search">
            <el-input v-model="query" clearable placeholder="搜索姓名或用户名" aria-label="搜索用户" @clear="search"></el-input>
            <el-button native-type="submit" type="primary"><el-icon><search></search></el-icon>搜索</el-button>
            <el-tooltip content="刷新"><el-button circle aria-label="刷新" :loading="loading" @click="load"><el-icon><refresh></refresh></el-icon></el-button></el-tooltip>
        </form>
        <el-alert v-if="error" :title="error" type="error" :closable="false" show-icon></el-alert>
        <el-table :data="rows" v-loading="loading" empty-text="暂无用户" class="roles-table">
            <el-table-column prop="uid" label="编号" width="80"></el-table-column>
            <el-table-column prop="username" label="姓名" min-width="150"></el-table-column>
            <el-table-column prop="nickname" label="用户名" min-width="140"></el-table-column>
            <el-table-column label="角色" width="180"><template #default="scope">
                <el-tag v-if="scope.row.role === 'admin'">管理员</el-tag>
                <el-select v-else v-model="scope.row.selected" aria-label="用户角色" :disabled="saving !== null">
                    <el-option v-for="(name,key) in options" :key="key" :value="key" :label="name"></el-option>
                </el-select>
            </template></el-table-column>
            <el-table-column label="可访问模块" min-width="160"><template #default="scope">{{ modules[scope.row.role] }}</template></el-table-column>
            <el-table-column label="状态" width="90"><template #default="scope"><el-tag :type="Number(scope.row.status) ? 'info' : 'success'">{{ Number(scope.row.status) ? '已停用' : '正常' }}</el-tag></template></el-table-column>
            <el-table-column label="操作" width="100" fixed="right"><template #default="scope">
                <el-button v-if="scope.row.role !== 'admin'" type="primary" :disabled="saving !== null || scope.row.selected === scope.row.role" :loading="saving === scope.row.uid" @click="save(scope.row)"><el-icon><check></check></el-icon>保存</el-button>
            </template></el-table-column>
        </el-table>
        <el-pagination v-model:current-page="page" :page-size="20" :total="total" layout="prev,pager,next,total" @current-change="load"></el-pagination>
    </main>
</div>
<script>window.FILEPRESS_ROLES = <?php echo $roles_bootstrap;?>;</script>
<script src="dzz/roles/template/roles.js?v=1" ></script>
</body></html>
