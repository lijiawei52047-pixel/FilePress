<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:58:"D:\code\FilePress\/./dzz/shares/template/pc/page/admin.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798385992;s:64:"D:\code\FilePress\/./dzz/shares/template/pc/componets/header.htm";i:1795747102;s:73:"D:\code\FilePress\/./dzz/shares/template/pc/componets/shareEditDialog.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_shares_pc_page_admin_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" type="text/css" href="static/scss/layout.css?<?php echo VERHASH;?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/pc/assets/index.css?<?php echo VERHASH;?>"/>
<style>

</style><?php if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=2">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="dzzoffice">
    <el-container class="page-main">
        <el-header style="padding: 0;">
            <el-header class="page-header"  height="60px">
    <div class="h-left">
        <el-link :underline="false" href="index.php?mod=manage" style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon></el-link>
        <el-text tag="b" size="large" style="color:var(--el-text-color-primary)"><?php echo $appname?$appname:$_G['setting'][sitename]?></el-text>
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
        <el-main style="padding: 0">
            <el-scrollbar ref="scrollbar" >
                <div class="container">
                    <div class="filter-box">
                            <div>
                                <span class="filter-item stype" >
                                    <el-select
                                            class="filterStype"
                                            v-model="paramData.stype"
                                            placeholder="分享类型"
                                            title="分享类型"

                                    >
                                        <el-option
                                                v-for="item in stypeData"
                                                :key="item.key"
                                                :label="item.label"
                                                :value="item.key"
                                                @click.native.prevent="filterChange(item.key,'stype')"
                                        />
                                    </el-select>
                                      <span class="delBtn" v-show="Number.isInteger(paramData.stype) && paramData.stype>=0" @click.stop="clearFilter('stype')"><el-icon><Close /></el-icon></span>
                                </span>
                                <span class="filter-item status">
                                    <el-select
                                            class="filterStatus"
                                            v-model="paramData.status"
                                            placeholder="分享状态"
                                            title="分享状态"
                                    >
                                        <el-option
                                                v-for="item in statusData"
                                                :key="item.key"
                                                :label="item.label"
                                                :value="item.key"
                                                @click.native.prevent="filterChange(item.key,'status')"
                                        />
                                    </el-select>
                                      <span class="delBtn" v-show="Number.isInteger(paramData.status)" @click.stop="clearFilter('status')"><el-icon><Close /></el-icon></span>
                                </span>
                                <span class="filter-item user">
                                    <el-select
                                            class="filteruser"
                                            v-model="paramData.uid"
                                            placeholder="分享者"
                                            title="share_user"
                                            multiple
                                            filterable
                                            remote
                                            remote-show-suffix
                                            :remote-method="getShareUser"
                                            :loading="userloading"
                                            @change="filteruserChange"
                                    >
                                        <el-option
                                                v-for="item in userData"
                                                :key="item.uid"
                                                :label="item.username"
                                                :value="item.uid"

                                        />
                                    </el-select>

                                </span>
                                <span class="filter-item date">
                                    <el-popover
                                        ref="datefilterpopover"
                                        popper-class="filter-popper"
                                        width="252"
                                        @show="dateFilterShow"
                                        @hide="dateFilterHide"
                                        trigger="click">
                                    <ul class="el-dropdown-menu">
                                        <li class="el-dropdown-menu__item"  v-for="item in actionData">
                                            <el-radio
                                                    v-model="paramData.date"
                                                    :label="item.key"
                                                    @click.native.prevent="filterChange(item.key,'date')">
                                                {{item.name}}
                                            </el-radio>
                                        </li>

                                        <li class="el-dropdown-menu__item" v-show="dateFilter.customShow">
                                            <el-date-picker
                                                    :teleported="false"
                                                    v-model="dateFilter.datelinepicker"
                                                    clearable
                                                    @change="PickerChange"
                                                    format="YYYY-MM-DD"
                                                    value-format="YYYY-MM-DD"
                                                    type="daterange"
                                                    range-separator="-"
                                                    :start-placeholder="starttime"
                                                    :end-placeholder="endtime">
                                            </el-date-picker>
                                        </li>
                                    </ul>
                                    <template #reference>
                                        <el-button class="datefilter">
                                            <template #default>

                                                <el-text type="plain"  v-if="paramData.date=='custom' && dateFilter.datelinepicker.length>0" type="info" size="small" closeable >
                                                    分享时间 : {{dateFilter.datelinepicker[0]}} _ {{dateFilter.datelinepicker[1]}}
                                                </el-text>
                                                <el-text type="plain" v-else-if="paramData.date!='all'">
                                                    分享时间 : {{actionData[paramData.date].name}}
                                                </el-text>
                                                <el-text v-else>分享时间 </el-text>
                                                <el-icon class="arrow" style="margin-left:5px;"><Arrow-Down /></el-icon>
                                                <span class="delBtn" v-show="paramData.date!='all'" @click.stop="clearFilter('date')"><el-icon><Close /></el-icon></span>
                                            </template>
                                           </el-button>
                                    </template>
                                </el-popover>
                                </span>
                            </div>
                            <div>
                                <el-input
                                        style="width: 200px;"
                                        v-model="keyword"
                                        placeholder="搜索"
                                        class="input-search"
                                        clearable
                                        @change="searchSubmit">
                                    <template #suffix>
                                        <el-icon @click="searchSubmit" style="cursor: pointer;"><Search /></el-icon>
                                    </template>
                                </el-input>
                            </div>
                        </div>
                    <div class="notification">
                        <el-table :data="tableData" style="width: 100%" :table-layout="auto"  :default-sort="{ prop: 'fdateline', order: 'descending' }" @sort-change="handleSortChange" >
                                <el-table-column  prop="title" label="分享标题"  min-width="200" >
                                    <template #default="scope">
                                        <el-link :underline="false" target="_blank" :href="scope.row.shareurl">{{scope.row.title}}</el-link>
                                    </template>
                                </el-table-column>
                                <el-table-column   label="分享条件" width="250">
                                    <template #default="props">
                                        <div class="shareinfo-wrapper" :id="'shareinfo_'+props.row.id" @click="handleExpand(props.row.id)">
                                            <template v-if="props.row.fendtime">
                                                <span class="shareinfo endtime" ><em>到期时间:</em> <b>{{ props.row.fendtime }}</b></span>
                                            </template>
                                            <template v-if="props.row.times>0">
                                                <span class="shareinfo times" ><em>分享次数:</em> <b> {{ props.row.times }}</b></span>
                                            </template>
                                            <template v-if="props.row.password!=''">
                                                <span class="shareinfo password" ><em>提取密码:</em> <b> {{ props.row.password }}</b></span>
                                            </template>
                                            <template v-if="props.row.fperm">
                                                <span class="shareinfo perm" ><em>分享权限: </em> <b>{{ props.row.fperm }}</b></span>
                                            </template>
                                        </div>
                                    </template>
                                </el-table-column>
                                <el-table-column prop="username"  label="分享者" width="80"  align="center"></el-table-column>
                                <el-table-column prop="fstatus"  label="分享状态" width="80"  align="center"></el-table-column>
                                <el-table-column  prop="fdateline" sortable="custom" label="分享时间" width="150" align="center"></el-table-column>
                                <el-table-column   label="分享地址" width="128" align="center">
                                    <template #default="props">
                                        <div style="display: flex;flex: 1;" >
                                            <div style="white-space: nowrap;margin-left: 12px;">
                                                <el-button icon="CopyDocument" title="复制链接" @click="RightCopyUrl(props.row.fshareurl)" plain></el-button>
                                                <el-popover
                                                        placement="top"
                                                        popper-class="qrcode-box"
                                                        :width="224"
                                                        :teleported="true"
                                                        @before-enter="TableGeturlqrcode(props.row.id,true)"
                                                        trigger="click">
                                                    <div v-loading="!props.row.isqrcode" style="width: 200px;font-size: 0;">
                                                        <el-image draggable="false" v-if="props.row.qrcodeurl" style="width: 200px; height: 200px" :src="props.row.qrcodeurl" fit="contain">
                                                            <template #error><div class="el-image__placeholder"></div></template>
                                                        </el-image>
                                                        <el-text tag="p" style="text-align: center;padding-top: 12px;">
                                                            手机扫码,查看链接</el-text>
                                                        <div v-if="props.row.qrcodeurl" class="download" @click="TableDownQrcodeurl(props.row.qrcodeurl)">
                                                            <div style="text-align: center;">
                                                                <el-icon style="font-size: 22px;"><Download /></el-icon>
                                                                <el-text tag="p" style="width: 100%;">下载二维码</el-text>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <template #reference>
                                                        <el-button plain title="获取二维码">
                                                            <template #icon>
                                                                <el-icon>
                                                                    <svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" ><path d="M384 64l-249.6 0c-51.2 0-89.6 41.6-89.6 89.6l0 227.2c0 51.2 41.6 89.6 89.6 89.6l249.6 0c51.2 0 89.6-41.6 89.6-89.6l0-227.2C473.6 105.6 435.2 64 384 64zM428.8 380.8c0 25.6-19.2 44.8-44.8 44.8l-249.6 0c-25.6 0-44.8-19.2-44.8-44.8l0-227.2c0-25.6 19.2-44.8 44.8-44.8l249.6 0c25.6 0 44.8 19.2 44.8 44.8L428.8 380.8z"></path><path d="M192 192l134.4 0 0 134.4-134.4 0 0-134.4Z"></path><path d="M377.6 544l-243.2 0c-48 0-86.4 38.4-86.4 89.6l0 220.8c0 48 38.4 89.6 86.4 89.6l243.2 0c48 0 86.4-38.4 86.4-89.6l0-220.8C467.2 582.4 425.6 544 377.6 544zM422.4 851.2c0 25.6-19.2 44.8-44.8 44.8l-243.2 0c-25.6 0-44.8-19.2-44.8-44.8l0-220.8c0-25.6 19.2-44.8 44.8-44.8l243.2 0c25.6 0 44.8 19.2 44.8 44.8L422.4 851.2z" ></path><path d="M192 668.8l131.2 0 0 131.2-131.2 0 0-131.2Z"></path><path d="M633.6 470.4l249.6 0c51.2 0 89.6-41.6 89.6-89.6l0-227.2c0-51.2-41.6-89.6-89.6-89.6l-249.6 0c-51.2 0-89.6 41.6-89.6 89.6l0 227.2C544 432 585.6 470.4 633.6 470.4zM588.8 153.6c0-25.6 19.2-44.8 44.8-44.8l249.6 0c25.6 0 44.8 19.2 44.8 44.8l0 227.2c0 25.6-19.2 44.8-44.8 44.8l-249.6 0c-25.6 0-44.8-19.2-44.8-44.8L588.8 153.6z"></path><path d="M700.8 192l134.4 0 0 134.4-134.4 0 0-134.4Z"></path><path d="M572.8 716.8l137.6 0c12.8 0 22.4-9.6 22.4-22.4l0-137.6c0-12.8-9.6-22.4-22.4-22.4l-137.6 0c-12.8 0-22.4 9.6-22.4 22.4l0 137.6C550.4 707.2 560 716.8 572.8 716.8z"></path><path d="M886.4 563.2l0 38.4c0 12.8 12.8 25.6 25.6 25.6l38.4 0c12.8 0 25.6-12.8 25.6-25.6l0-38.4c0-12.8-12.8-25.6-25.6-25.6l-38.4 0C899.2 537.6 886.4 547.2 886.4 563.2z"></path><path d="M582.4 944l48 0c12.8 0 22.4-9.6 22.4-22.4l0-48c0-12.8-9.6-22.4-22.4-22.4l-48 0c-12.8 0-22.4 9.6-22.4 22.4l0 48C560 934.4 569.6 944 582.4 944z"></path><path d="M944 704l-99.2 0c-16 0-28.8 12.8-28.8 28.8l0 44.8-48 0c-19.2 0-32 12.8-32 32l0 99.2c0 16 12.8 28.8 28.8 28.8l179.2 3.2c16 0 28.8-12.8 28.8-28.8l0-179.2C972.8 716.8 960 704 944 704z" ></path></svg>
                                                                </el-icon>
                                                            </template>
                                                        </el-button>
                                                    </template>
                                                </el-popover>
                                            </div>
                                        </div>
                                    </template>
                                </el-table-column>
                                <el-table-column label="操作" width="150" align="center">
                                    <template #default="scope">
                                        <el-button type="primary" @click="handleEdit(scope.row.id)"><el-icon ><Edit /></el-icon></el-button>
                                        <el-popconfirm width="250px" title="删除分享后，分享链接将不可用，确定要删除此分享吗？" @confirm="handleDelete(scope.row.id)">
                                            <template #reference>
                                                <el-button type="danger" ><el-icon ><Delete /></el-icon></el-button>
                                            </template>
                                        </el-popconfirm>

                                    </template>
                                </el-table-column>
                            </el-table>

                    </div>
                    <div style="padding: 15px 0;">
                        <el-pagination
                                v-model:current-page="paramData.page"
                                background
                                v-model:page-size="paramData.perpage"
                                :page-sizes="[50, 100, 150, 200]"
                                layout="total, sizes, prev, pager, next, jumper"
                                style="justify-content: center;"
                                :total="paramData.total"
                                @size-change="pageSizeChange"
                                @current-change="getData">
                        </el-pagination>
                    </div>
                </div>
            </el-scrollbar>
        </el-main>
    </el-container>
    <el-dialog
        v-model="editDialog.visible"
        title="分享编辑"
        align="center"
        width="600"
        @open="getShareData">
    <el-form
            ref="editFormRef"
            :model="editDialogForm"
            :rules="rules"
            >
        <el-form-item label="分享标题" prop="title">
            <el-input v-model="editDialogForm.title" placeholder="分享标题"></el-input>
        </el-form-item>
        <el-form-item label="分享次数" >
            <el-input-number v-model="editDialogForm.times" style="width:220px"></el-input-number>
            <el-text class="form-item-helper">限制分享次数，0表示不限制</el-text>
        </el-form-item>
        <el-form-item label="提取密码" prop="password">
            <el-input v-model="editDialogForm.password" placeholder="提取密码" style="width:220px"></el-input>
            <el-text class="form-item-helper">留空表示不设置密码</el-text>
        </el-form-item>
        <el-form-item label="到期时间" >
            <el-date-picker
                    v-model="editDialogForm.fendtime"
                    type="date"
                    placeholder="到期时间"></el-date-picker>
            <el-text class="form-item-helper">留空表示不限制到期时间</el-text>
        </el-form-item>
        <el-form-item label="分享权限" prop="perm" v-if="editDialogForm.allowdownload">
            <el-checkbox  v-model="editDialogForm.perm" name="perm">
                下载
            </el-checkbox>
        </el-form-item>
    </el-form>
    <template #footer>
        <div class="dialog-footer">
            <el-button @click="editDialog.visible = false">取消</el-button>
            <el-button type="primary" :loading="btnloading" @click="ShareEditSubmit">提交</el-button>
        </div>
    </template>
</el-dialog>
<script>
    let ShareEditDialogMixin = {
        data() {
            return {
                editDialog: {
                    title:'',
                    sid:'',
                    visible: false,
                },
                btnloading:false,
                editDialogForm: {
                    sid:'',
                    title:'',
                    times:0,
                    password:'',
                    fendtime:'',
                    perm:false,
                    sperm:0,
                    allowdownload:0
                },
                rules: {
                    title: [
                        { required: true, message: '分享标题不能为空', trigger: 'blur' }
                    ]
                }
            }
        },
        methods: {
            getShareData() {
                let self = this;
                if(self.editDialog.sid==''){
                    return false;
                }
                axios.post(MOD_URL + '&op=ajax&do=getShareData', {
                    sid: self.editDialog.sid
                }).then(function (response) {
                    if (response.data.success) {
                        self.editDialogForm = response.data.data;

                    } else {
                        self.$message(response.data.msg);
                    }
                });
            },
            ShareEditSubmit() {
                let self = this;
                self.$refs.editFormRef.validate(async function(valid){
                    if (valid) {
                        self.btnloading = true;
                        let param={
                            sid: self.editDialogForm.sid,
                            stype: self.editDialogForm.stype,
                            title: self.editDialogForm.title,
                            times: self.editDialogForm.times,
                            password: self.editDialogForm.password,
                            fendtime: self.editDialogForm.fendtime,
                            perm: (self.editDialogForm.perm && self.editDialogForm.allowdownload)?true:false,


                        }
                        axios.post(MOD_URL + '&op=ajax&do=shareEditSubmit', param).then(function (response) {
                            if (response.data.success) {
                                let index = self.tableData.findIndex((current) => {
                                    return current.id === response.data.data.id;
                                });
                                if (index > -1) self.tableData[index] = response.data.data;
                                self.editDialog.visible = false;

                            } else {
                                self.$message(response.data.msg);
                            }
                            self.btnloading = false;
                        });

                    }else{
                        self.$message.error('submit_invalid_msg');
                        return false;
                    }
                });
            }
        }
    }

</script></div>
<script type="text/javascript">
    const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
    const dzzoffice = createApp({
        data() {
            return {
                DocumentThemeColor:'',
                UcenterHeaderMenuIndex:'myshares',
                tableData:[],
                keyword:'',
                dataActive:'all',
                status:0,
                stype:'',
                paramData:{
                    page:1,
                    perpage:20,
                    keyword:'',
                    stauts:0,
                    stype:'',
                    date:'all',
                    order:'desc',
                    orderby:'fdateline',
                    uid:[]
                },
                dateFilter:{
                    customShow:false,
                    datelinepicker:[]
                },
                PostParam:'',
                userData:[],
                actionData:<?php echo json_encode(($actionData))?>,
                statusData:<?php echo json_encode(($statusData))?>,
                stypeData:<?php echo json_encode(($stypeData))?>,
            }
        },
        mixins:[ShareEditDialogMixin],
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
            this.getData();
        },
        methods: {
            searchSubmit(){
                this.paramData.page = 1;
                this.paramData.keyword = this.keyword;
                this.getData();
            },
            pageSizeChange(){
                this.paramData.page = 1;
                this.getData();
            },
            clearFilter(key){
                let self=this;
                if(key=='date'){
                    this.paramData.date='all';
                    this.dateFilter.customShow=false;
                    this.dateFilter.datelinepicker=[];
                    this.dataActive = 'all';
                    self.$refs.datefilterpopover.doClose();
                }else if(key=='status'){
                    this.paramData.status='';
                    this.status='';
                }else if(key=='stype'){
                    this.paramData.stype='';
                    this.stype='';
                }
                this.getData();
            },
            filterChange(val,key){
                if(key=='date' && val=='custom'){
                    this.paramData.date=val;
                    this.dateFilter.customShow=true;
                }else if(key=='date') {
                    if (this.dataActive == val) return false;
                    this.dataActive = val;
                    this.dateFilter.customShow=false;
                    this.dateFilter.datelinepicker=[];
                    this.paramData.page = 1;
                    this.paramData.date = val;
                    this.getData();
                }else if(key=='status'){
                    if(this.status==val) return false;
                    this.paramData.page = 1;
                    this.paramData.status = val;
                    this.status=val;
                    this.getData();
                }else if(key=='stype'){
                    if(this.stype==val) return false;
                    this.paramData.page = 1;
                    this.paramData.stype = val;
                    this.stype=val;
                    this.getData();
                }
            },
            filteruserChange(value){
                this.paramData.page = 1;
                this.paramData.uid = value;
                this.getData();
            },
            PickerChange(value){
                // if(value && value.length){
                //     this.dateFilter.datelinepicker = value;
                // }else{
                //     this.dateFilter.datelinepicker = [];
                // }
                this.paramData.page = 1;
                this.paramData.date = 'custom';
                this.paramData.starttime=value[0];
                this.paramData.endtime=value[1];
                this.getData();
            },
            handleSortChange(column){

                this.paramData.orderby=column.prop;
                if(column.order=='ascending'){
                    this.paramData.order = 'asc';
                }else if(column.order=='descending'){
                    this.paramData.order = 'desc';
                }else{
                    this.paramData.order = '';
                }
                this.getData();
            },
            TableDownQrcodeurl(url){
                let a = document.createElement('a')
                a.href = url;
                a.download = '二维码'
                a.click()
            },
            async getShareUser(q) {
                const self = this;
                self.userloading = true;
                const {data: res} = await axios.post(MOD_URL + '&op=ajax&do=getShareUser', {
                    q: q
                });
                if (res.success) {
                    self.userloading = false;
                    self.userData = res.data;
                } else {
                    self.userloading = false;
                    self.$message.error(res.msg || '失败');
                }
            },
            //获取二维码
            async TableGeturlqrcode(sid){
                const self = this;
                let curr = '';
                curr = this.tableData.find((current) => {
                    return current.id == sid;
                });
                if(curr && curr.isqrcode){
                    return false;
                }
                const {data: res} = await axios.post(MOD_URL+'&op=ajax&do=geturlqrcode',{
                    sid:sid
                });
                if(res.success){
                    curr.isqrcode = true;
                    curr.qrcodeurl = res.qrcode;
                }else{
                    self.$message.error(res.msg || '失败');
                }
            },
            RightCopyUrl(url){
                const self = this;
                var input = document.createElement('input'); input.setAttribute('id', 'copyInput');
                input.setAttribute('value', url);
                document.getElementsByTagName('body')[0].appendChild(input);
                document.getElementById('copyInput').select();
                document.execCommand('copy')
                self.$message({
                    message: '成功复制到剪切板',
                    type: 'success'
                });
                document.getElementById('copyInput').remove();
            },
            getData(){
                let self = this;
                let param = {
                    page:this.paramData.page,
                    perpage:this.paramData.perpage,
                    date:this.paramData.date,
                    keyword:this.paramData.keyword,
                    status:this.paramData.status,
                    orderby:this.paramData.orderby,
                    order:this.paramData.order,
                    starttime:this.paramData.starttime,
                    endtime:this.paramData.endtime,
                    uids:this.paramData.uid,
                    stype:this.paramData.stype,
                };

                if(this.PostParam){
                    this.PostParam();
                }
                let CancelToken = axios.CancelToken;
                axios.post('<?php echo MOD_URL;?>&op=admin&do=filelist',param,{
                    cancelToken: new CancelToken(function executor(c) {
                        self.PostParam = c;
                    })
                }).then(function ({data:res}) {
                    if(res.success){
                        self.tableData = res.data.data || [];
                        self.paramData.total = parseInt(res.data.total);
                    }else{
                        self.$message.error(res.msg || '失败');
                    }
                }).catch(function (error) {
                    console.log(error);
                });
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

            handleDelete(id){
                let self=this;

                axios.post('<?php echo MOD_URL;?>&op=ajax&do=delete', {
                    id:id
                }).then(function(res){
                    //window.location.reload();
                    if(res.data.success){
                        let index=self.tableData.findIndex((item)=>{
                            if(item.id==id) return true;
                        });
                        if(index>-1) self.tableData.splice(index,1);
                        if(self.tableData.length<1) window.location.reload();
                    }else{
                        self.$message({
                            message: res.data.msg,
                            type: 'error',
                        });
                    }
                }).catch(function (error) {
                    console.log(error);
                });


            },
            handleEdit(sid){
                let self=this;

                self.editDialog.sid=sid;
                self.editDialog.visible=true;
            },
            handleExpand(id){
                let obj=document.getElementById('shareinfo_'+id);
                if(obj.className == 'shareinfo-wrapper'){
                    obj.className = 'shareinfo-wrapper expand';
                }else{
                    obj.className = 'shareinfo-wrapper';
                }
            }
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