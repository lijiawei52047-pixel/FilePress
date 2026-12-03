<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:6:{s:56:"D:\code\FilePress\/./dzz/stats/template/pc/page/down.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:81:"D:\code\FilePress\/./core/template/default/common/container/pc/header_default.htm";i:1795747101;s:81:"D:\code\FilePress\/./core/template/default/common/container/pc/ucenter_header.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_stats_pc_page_down_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<style>
    .filter-item:not(.is-checked) {
        background-color: var(--el-bg-color);
    }
    .el-image__placeholder{
        border-radius: 8px;
    }
    .image .el-image__inner{
        border-radius: 8px;
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
    }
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
</el-header><el-main style="padding: 0">
            <el-scrollbar ref="scrollbar" style="padding: var(--el-main-padding);">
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
</script>                    <div class="notification">
                        <div style="padding-bottom: 20px;border-bottom: var(--el-border); display: flex;justify-content: space-between;">
                            <div> 
                                <template  v-for="item in actionData">
                                    <el-check-tag style="margin-right: 6px;"  class="filter-item" :checked="dataActive==item.key"  @change="filterChange(item.key)" >{{item.name}}</el-check-tag>
                                </template>
                            </div>
                            <div> 
                                <el-input
                                    style="width: 260px;"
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
                        <el-table :data="tableData" style="width: 100%">
                            <el-table-column prop="name" label="文件名称" show-overflow-tooltip>
                                <template #default="scope">
                                    <el-link :underline="false"> <el-image 
                                        class="image" 
                                        style="width: 140px; height: 100px;vertical-align: middle;margin-right: 10px;display: inline-flex;justify-content: center;align-items: center;" 
                                        :src="scope.row.icondata" 
                                        fit="contain"
                                        @click="ImageClick(scope.row)">
                                        <template #error>
                                            <div class="el-image__placeholder"></div>
                                        </template>
                                    </el-image></el-link>
                                    <span> <el-link :underline="false" @click="ImageClick(scope.row)">{{ scope.row.name }}</el-link></span>
                                </template>
                            </el-table-column>
                            <el-table-column prop="fdate" label="下载时间" width="180" align="center"></el-table-column>
                            <el-table-column label="操作" width="160" align="center">
                                <template #default="scope">
                                    <el-popconfirm title="该操作无法恢复，确定删除？" @confirm="handleDelete(scope.row.id)">
                                        <template #reference>
                                            <el-button type="danger">删除</el-button>
                                        </template>
                                    </el-popconfirm>
                                </template>
                            </el-table-column>
                        </el-table>
                        <div style="padding-top: 20px;">
                            <el-pagination 
                            v-model:current-page="paramData.page" 
                            background 
                            v-model:page-size="paramData.perpage"
                            :page-sizes="[50, 100, 150, 200]"
                            layout="total, sizes, prev, pager, next, jumper" 
                            style="justify-content: center;" 
                            :total="paramData.total"
                            @size-change="pageSizeChange"
                            @current-change="getData"></el-pagination>
                            <!-- hide-on-single-page -->
                        </div>
                    </div>
                </div>
            </el-scrollbar>

</el-main>
</el-container>
</div>

<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch } = Vue;
const dzzoffice = createApp({
data() {
return {
DocumentThemeColor:'',
UcenterHeaderMenuIndex:'downloads',
                tableData:[],
                paramData:{
                    page:1,
                    perpage:50,
                    total:0
                },
                actionData:<?php echo json_encode(array_values($actionData))?>,
                keyword:'',
                dataActive:'',
                PostParam:''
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
            this.getData();
            //this.setTime()
},
methods: {
            searchSubmit(){
                this.paramData.page = 1;
                this.getData();
            },
            filterChange(key){
                if(this.dataActive == key)return false;
                this.dataActive = key;
                this.paramData.page = 1;
                this.getData();
            },
            pageSizeChange(){
                this.paramData.page = 1;
                this.getData();
            },
            ImageClick(data){
if(data.isdelete>0) return;
                sessionStorage.removeItem('href');
                var arr = [];

                for(var i in this.tableData){
arr.push(this.tableData[i].dpath)
}
                if(!data){
                    sessionStorage.setItem('imgs',arr.join(','));
                    return false;
                }
                let curr = this.tableData.find(function(current){
return current.id == data.id;
});
let index = this.tableData.findIndex(function(current){
return current.id == data.id;
});
                sessionStorage.setItem('imgs',arr.join(','));
                sessionStorage.setItem('selectindex', index);
                let div = document.createElement("div");
                div.className = 'Details-Iframe';
                let div1 = document.createElement("div");
                div1.className = 'Details-Iframe-wrapper';
                div.onclick=function(){
                    let div2 = document.querySelector('.Details-Iframe');
                    document.body.removeChild(div2);
                }
                div.append(div1);
                document.body.appendChild(div);
                let iframe = document.createElement("iframe");
                iframe.style.opacity=0;
                div1.append(iframe);
                iframe.src =  'index.php?mod=details&opentype=current#path='+curr.dpath;
            },
            getData(){ 
                let self = this;
                let param = {
                    page:this.paramData.page,
                    perpage:this.paramData.perpage,
                };
                if(this.dataActive != 'all'){
                    param['date'] = this.dataActive;
                }
                if(this.keyword){
                    param['keyword'] = this.keyword;
                }

                if(this.PostParam){
this.PostParam();
}
                let CancelToken = axios.CancelToken;
                axios.post('<?php echo MOD_URL;?>&op=downloads&do=filelist',param,{
cancelToken: new CancelToken(function executor(c) {
    self.PostParam = c;
})
}).then(function ({data:res}) {
if(res.success){
                        self.tableData = res.data.data || [];
                        self.paramData.total = parseInt(res.data.total);
                    }else{
                        self.$message.error(res.msg || '数据获取失败');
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
self.$message({
message: 'this is a message.',
type: 'success',
  });
},
GetDateVal(type){//根据文字获取时间
                var str = '';
                var start = new Date();
                var end = new Date();
                switch(type){
                    case 3:
                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 2);
                    break;
                    case 7:
                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 6);
                    break;
                    case 30:
                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 29);
                    break;
                    case 365:
                        start.setTime(start.getTime() - 3600 * 1000 * 24 * 364);
                    break;
                }
                str = start.getFullYear()+'-'+(start.getMonth()+1)+'-'+start.getDate()+'_'+end.getFullYear()+'-'+(end.getMonth()+1)+'-'+end.getDate();
                return str;
            },
setTime(){//设置时间
                let date = '<?php echo $date;?>';
                if(!date)return false;
                date = date.split('_');
                // 获取当前时间
                var now = new Date(date[1]);

                // 获取目标时间
                var target = new Date(date[0]);

                // 计算时间间隔（毫秒）
                var interval = now - target;
                // 将毫秒转换为其他时间单位
                this.dataActive = Math.floor(interval / (1000 * 60 * 60 * 24)) + 1;
            },
handleDelete(id){
let self=this;
axios.post('<?php echo MOD_URL;?>&op=downloads&do=delete', {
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

  
}
},
mounted() {}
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