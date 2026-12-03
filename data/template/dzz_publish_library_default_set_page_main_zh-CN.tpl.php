<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:75:"D:\code\FilePress\/./dzz/publish/template/library/default/set/page/main.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:82:"D:\code\FilePress\/./dzz/publish/template/library/default/set/componets/header.htm";i:1795747102;s:81:"D:\code\FilePress\/./dzz/publish/template/library/default/set/componets/right.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_publish_library_default_set_page_main_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/library/default/set/assets/css/index.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
<script type="text/javascript" src="./data/template/dzz_publish_library_default_set_page_main_1a1273d25d084cc166ae2fdd8f86212e_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/OrguserSelect/index.js?<?php echo VERHASH;?>" ></script></head>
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
            <el-aside v-loading="DataLoading" width="400px" class="right-set">
                <el-tabs v-model="RightactiveName" v-if="!DataLoading" style="width: 100%;" @tab-click="handleClick">
    <el-tab-pane label="基本设置" name="tool">
        <el-scrollbar>
            <el-form 
                :model="RightformBasic" 
ref="formRef"
                label-position="top" 
                label-suffix=":"
                style="width: 100%;">
<el-form-item label="页面标题" prop="pname" :rules="[{ required: true, message: '内容不能为空' }]">
<el-input v-model="RightformBasic.pname"></el-input>
</el-form-item>
                <el-form-item label="LOGO">
                    <el-upload
                            class="avatar-uploader"
                            action="<?php echo MOD_URL;?>&op=admin&operation=uploadimg"
                            :show-file-list="false"
                            name="files"
                            accept="image/*"
                            :on-success="handleUploaLogodSuccess">
                        <template v-if="RightformLick._file_logo.src">
                            <img :src="RightformLick._file_logo.src" class="avatar" />
                            <el-icon class="close-img" @click.stop="handleCloseImg('logo')"><Close-Bold /></el-icon>
                        </template>
                        <template v-else>
                            <el-icon class="avatar-uploader-icon"><Plus /></el-icon>
                        </template>
                    </el-upload>
                </el-form-item>
                <el-form-item label="封面">
                    <el-upload
                            class="avatar-uploader cover"
                            action="<?php echo MOD_URL;?>&op=admin&operation=uploadimg"
                            :show-file-list="false"
                            name="files"
                            accept="image/*"
                            :on-success="handleCoverUploaLogodSuccess">
                        <template v-if="RightformLick._file_cover.src">
                            <img :src="RightformLick._file_cover.src" class="avatar" />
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
                class="like-form"
                :model="RightformLick" 
                label-position="top" 
                label-suffix=":"
                style="width: 100%;">
                <el-form-item label="默认布局">
                    <el-radio-group v-model="RightformLick.layout"  style="width: 100%;">
                        <el-radio label="waterFall" style="margin-bottom: 6px;width: 40%;" border>瀑布流</el-radio>
                        <el-radio label="rowGrid" style="margin-bottom: 6px;width: 40%;" border>自适应</el-radio>
                        <el-radio label="imageList" style="margin-bottom: 6px;width: 40%;" border>网格</el-radio>
                        <el-radio label="tabodd" style="margin-bottom: 6px;width: 40%;" border>列表单列</el-radio>
                        <el-radio label="tabeven" style="margin-bottom: 6px;width: 40%;" border>列表双列</el-radio>
                        <el-radio label="details" style="margin-bottom: 6px;width: 40%;" border>详情</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="默认显示信息">
                    <el-checkbox-group v-model="RightformLick.display"  style="width: 100%;">
                        <el-checkbox border style="margin-bottom: 6px;width: 40%;" label="name" name="type">文件名称</el-checkbox>
                        <!-- <el-checkbox border style="margin-bottom: 6px;" label="tagging" name="type">标注数</el-checkbox> -->
                        <el-checkbox border style="margin-bottom: 6px;width: 40%;" label="extension" name="type">扩展名</el-checkbox>
                        <el-checkbox border style="margin-bottom: 6px;width: 40%;" label="other" name="type">其它信息</el-checkbox>
                    </el-checkbox-group>
                </el-form-item>
                <el-form-item v-if="RightformLick.display.indexOf('other')>-1" label="其它信息">
                    <el-radio-group v-model="RightformLick.other"  style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="size">尺寸</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="filesize">文件大小</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="tag">标签</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="grade">评分</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="btime">添加时间</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="dateline">修改时间</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="mtime">创建时间</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="默认排序方式">
                    <el-radio-group v-model="RightformLick.sort"  style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="btime">添加时间</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="dateline">修改时间</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="mtime">创建时间</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="name">标题</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="filesize">文件大小</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="whsize">尺寸</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="grade">评分</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="duration">时长</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="屏幕尺寸">
                    <el-radio-group v-model="RightformLick.full" style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">满屏</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">窄屏</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="默认排序">
                    <el-radio-group v-model="RightformLick.desc" style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="desc">降序</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="asc">升序</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="打开文件窗口方式">
                    <el-radio-group v-model="RightformLick.opentype" style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="current">当前窗口</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" label="new">新窗口</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="筛选器样式">
                    <el-radio-group v-model="RightformLick.filterstyle"  style="width: 100%;">
                        <el-radio border :label="0" style="width: 40%;">下拉菜单</el-radio>
                        <el-radio border :label="1" style="width: 40%;">平铺列表</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="侧边显示分类栏">
                    <el-radio-group v-model="RightformLick.aside"  style="width: 100%;">
                        <el-radio border :label="1" style="width: 40%;">启用</el-radio>
                        <el-radio border :label="0" style="width: 40%;">关闭</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="搜索功能">
                    <el-radio-group v-model="RightformLick.search" style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">启用</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">关闭</el-radio>
                    </el-radio-group>
                </el-form-item>
                <?php if($_G['setting']['imageSearchFlag']) { ?>
                <el-form-item label="以图搜图" v-if="RightformLick.search">
                    <el-radio-group v-model="RightformLick.picture" style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">启用</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">关闭</el-radio>
                    </el-radio-group>
                </el-form-item>
                <?php } ?>
                <el-form-item label="顶部导航" >
                    <el-radio-group v-model="RightformLick.topNavigation" style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">启用</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">关闭</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="页面底部">
                    <el-radio-group v-model="RightformLick.bottomEnable" style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">启用</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">关闭</el-radio>
                    </el-radio-group>
                </el-form-item>

                <el-form-item label="底部导航" v-if="RightformLick.bottomEnable">
                    <el-radio-group v-model="RightformLick.bottomNavigation" style="width: 100%;">
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="1">启用</el-radio>
                        <el-radio border style="margin-bottom: 6px;width: 40%;" :label="0">关闭</el-radio>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="底部信息" v-if="RightformLick.bottomEnable">
                    <el-input
                            v-model="RightformLick._textarea_bottomtitle"
                            :autosize="{ minRows: 2, maxRows: 4 }"
                            type="textarea"></el-input>
                </el-form-item>
                <el-form-item label="ICP备案号" v-if="RightformLick.bottomEnable">
                    <el-input v-model="RightformLick.beian"></el-input>
                </el-form-item>
                <el-form-item label="公安备案号" v-if="RightformLick.bottomEnable">
                    <el-input v-model="RightformLick.beianmps"></el-input>
                </el-form-item>
            </el-form>
        </el-scrollbar>
        
    </el-tab-pane>
    <el-tab-pane label="筛选设置" name="screen">
        <div class="screen-box" style="display: flex;flex-direction: column;">
            <el-scrollbar class="top" style="padding-bottom: 10px;">
                <el-tree
                    v-if="SettingScreens.show"
                    ref="SettingTreeRef"
                    style="padding: 10px;"
                    show-checkbox
                    default-expand-all
                    :data="SettingScreens.data"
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
            <el-scrollbar class="bottom" style="padding: 10px 0;border-top: var(--el-border);">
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
                RightformLick:{
                    search:1,
                    picture:1,
                    layout: 'waterFall',
                    display: [],
                    other:'btime',
                    sort: 'btime',
                    desc: 'desc',
                    opentype:'current',
aside:0,
filterstyle:0,
                    full:0,
                    _file_logo:{src:'',aid:0},
                    _file_cover:{src:'',aid:0},
                    bottomEnable:0,
                    bottomNavigation:0,
                    topNavigation:0,
                    _textarea_bottomtitle:'',
                    beian:'',
                    beianmps:'',
                    issearch:0,
                },
                RightformScreen:[],
                SettingFormvisit:{
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
},
                SettingFormdown:{
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
},
                SettingFormshare:{
groups:[],
uids:[],
data:[],
checked:[],
expanded:[],
status:0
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
collectData:[]
}
},
        watch:{

},
created() {
        },
methods:{
            handleCloseImg(type){
                if(type == 'logo'){
                    this.RightformLick._file_logo = {src:'',aid:0};
                }else{
                    this.RightformLick._file_cover = {src:'',aid:0};
                }
            },
            handleUploaLogodSuccess(data){
                let self = this;
                if(data.files && data.files.length && data.files[0].data){
                    this.RightformLick._file_logo = {src:data.files[0].data.img,aid:data.files[0].data.aid};
                }else if(data.files && data.files.length && data.files[0].error){
                    self.$message.error(data.files[0].error);
                }else{
                    self.$message.error('上传失败');
                }

            },
            handleCoverUploaLogodSuccess(data){
                let self = this;
                if(data.files && data.files.length && data.files[0].data){
                    this.RightformLick._file_cover = {src:data.files[0].data.img,aid:data.files[0].data.aid};
                }else if(data.files && data.files.length && data.files[0].error){
                    self.$message.error(data.files[0].error);
                }else{
                    self.$message.error('上传失败');
                }

            },

async GetCollectData(){
                let param = {
                    ptype:6,
                }
                let {data: res } = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=list',param);
                this.collectData = res.data.data;
            },
            async addPosition(type){
                let self = this;
self.$refs.formRef.validate(async (valid) => {
if (valid) {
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
let pageset = JSON.parse(JSON.stringify(self.RightformLick));
                        if(this.RightformLick._file_logo.aid > 0){
                            pageset['_file_logo'] = {aid:this.RightformLick._file_logo.aid,src:''};
                        }else{
                            pageset['_file_logo'] = {aid:0,src:this.RightformLick._file_logo.src};
                        }
                        if(this.RightformLick._file_cover.aid > 0){
                            pageset['_file_cover'] = {aid:this.RightformLick._file_cover.aid,src:''};
                        }else{
                            pageset['_file_cover'] = {aid:0,src:this.RightformLick._file_cover.src};
                        }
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
let param = {
formhash:'<?php echo FORMHASH;?>',
submit:true,
id:<?php echo $id;?>,
ptype:'<?php echo $data['ptype'];?>',
pval:'<?php echo $data['pval'];?>',
pname:self.RightformBasic.pname,
metadescription:self.RightformBasic.metadescription,
metakeywords:self.RightformBasic.metakeywords,
rpids:self.RightformBasic.rpids&&self.RightformBasic.rpids.length?self.RightformBasic.rpids:this.RightformBasic.collection,
address:self.RightformBasic.address,
view:visit,
download:download,
share:share,
pageset:pageset,
filter:screen
};
                        if(type!=='save'){
param['pstatus'] = 1;
}
self.IsIframe = false;
let {data: res} = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=basic',param);
self.IsIframe = true;
}
})
                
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
this.SettingScreens.defaultKeys = checkedNodes.checkedKeys;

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

},
            //筛选项加载
async TreeloadNode(node,resolve){
let self = this;
let param = {
pid:'<?php echo $id;?>',
appid:self.appid
}
var {data: res} = await axios.post('<?php echo MOD_URL;?>&op=ajax&do=gettagcat',param);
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
}
});
},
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
                scrollref:'',
                menuData:{
                    data:[],
                    active:0
                },
                appid:'',
                IsIframe:true,
                DataLoading:true,
                DocumentThemeColor:'',//dark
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
                this.RightformBasic.metakeywords = res.metakeywords?res.metakeywords:'';
                this.RightformBasic.metadescription = res.metadescription?res.metadescription:'';
                this.RightformBasic.address = res.address?res.address:'';
                this.RightformLick.bottomEnable = res['pageset'].bottomEnable?parseInt(res['pageset'].bottomEnable):0;
                this.RightformLick.bottomNavigation = res['pageset'].bottomNavigation?parseInt(res['pageset'].bottomNavigation):0;
                this.RightformLick.topNavigation = res['pageset'].topNavigation?parseInt(res['pageset'].topNavigation):0;
                this.RightformLick._textarea_bottomtitle = res['pageset']._textarea_bottomtitle?res['pageset']._textarea_bottomtitle:"<?php echo $_G['setting']['sitename'];?> All rights reserved.";
                this.RightformLick.beian = (res['pageset'].beian)?res['pageset'].beian:"<?php echo $_G['setting']['sitebeian'];?>";
                this.RightformLick.beianmps = res['pageset'].beianmps?res['pageset'].beianmps:"";
                this.RightformLick._file_logo = res['pageset']&&res['pageset']['_file_logo']&&res['pageset']['_file_logo'].length?{src:res['pageset']['_file_logo'][0]['src'],aid:res['pageset']['_file_logo'][0]['aid']}:{src:'',aid:0};
                this.RightformLick._file_cover = res['pageset']&&res['pageset']['_file_cover']&&res['pageset']['_file_cover'].length?{src:res['pageset']['_file_cover'][0]['src'],aid:res['pageset']['_file_cover'][0]['aid']}:{src:'',aid:0};

                this.RightformBasic.collection = res.collection?res.collection:[];
                this.RightformBasic.options = res.collection_options?res.collection_options:[];
                if(res.pageset){
                    this.RightformLick.aside = res.pageset.aside?parseInt(res.pageset.aside):0;
                    this.RightformLick.full = res.pageset.full?parseInt(res.pageset.full):0;
                    this.RightformLick.search = res.pageset.search?parseInt(res.pageset.search):1;
                    this.RightformLick.picture = res.pageset.picture?parseInt(res.pageset.picture):1;
                    this.RightformLick.layout = res.pageset.layout?res.pageset.layout:'waterFall';
                    this.RightformLick.display = res.pageset.display?res.pageset.display:[];
                    this.RightformLick.other = res.pageset.other?res.pageset.other:'btime';
                    this.RightformLick.sort = res.pageset.sort?res.pageset.sort:'btime';
                    this.RightformLick.desc = res.pageset.desc?res.pageset.desc:'desc';
                    this.RightformLick.opentype = res.pageset.opentype?res.pageset.opentype:'current';
                    this.RightformLick.filterstyle = res.pageset.filterstyle?parseInt(res.pageset.filterstyle):0;

                }


                this.SettingFormvisit = this.handleUser(res.view);
                this.SettingFormdown = this.handleUser(res.download);
                this.SettingFormshare = this.handleUser(res.share);

                // this.SettingScreens.data = res.filter
                if(res.screens && res.screens.length){
                    self.SettingScreens.data=res.screens;
                }
                self.SettingScreens.defaultKeys = [];
                if(res.filter && res.filter.length){
                    for (let index = 0; index < res.filter.length; index++) {
                        const fitem = res.filter[index];
                        self.SettingScreens.defaultKeys.push(fitem.key);
                        self.SettingTreeVal(fitem,true);
                    }
                }

                this.appid = res.pval;

                self.DataLoading = false;
                self.GetCollectData();
                self.$nextTick(function(){
                    self.TreeloadNode();
                });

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