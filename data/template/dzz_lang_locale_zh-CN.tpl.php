<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:5:{s:49:"D:\code\FilePress\/./dzz/lang/template/locale.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:81:"D:\code\FilePress\/./core/template/default/common/container/pc/header_default.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_lang_locale_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<script type="text/javascript" src="static/js/sortable.min.js?<?php echo VERHASH;?>" ></script>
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
    .cell-display .cell{
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .table-add{
        height: 49px;

        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
    }
    
    .table-add:hover{
        background-color: var(--el-fill-color-light);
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
</el-header>        <el-main>
            <div class="container">
                <div style="display: flex;">
                    <div class="breadcrumb-wrapper" style="margin:15px 0;flex: 1;">
                        <el-breadcrumb separator-icon="ArrowRight">
                        <el-breadcrumb-item><el-link href="/index.php?mod=manage">系统工具</el-link></el-breadcrumb-item>
                        <el-breadcrumb-item>语言管理</el-breadcrumb-item>
                        </el-breadcrumb>
                    </div>
                    <el-text type="danger">注：开启多个语言会自动启用多语言功能</el-text>
                </div>
                <div class="notification ">
                    <el-table 
                        :data="tableData" 
                        style="width: 100%"
                        ref="BoxRef"
                        row-key="langflag">
                        <el-table-column label="排序" width="60px">
                            <template #default="scope">
                                <el-icon class="dzz-move"><Rank /></el-icon>
                            </template>
                        </el-table-column>
                        <el-table-column prop="icon" label="图标" align="center" width="80px" class-name="cell-display">
                            <template #default="scope">
                                <el-image style="width: 28px; height: 23px" :src="scope.row.icon" fit="contain" ></el-image>
                            </template>
                        </el-table-column>
                        <el-table-column prop="langval" label="名称" ></el-table-column>
                        <el-table-column 
                            prop="address" 
                            align="center" 
                            label="默认语言"
                            width="80px">
                            <template #default="scope">
                                <el-checkbox 
                                    v-model="scope.row.isdefault" 
                                    true-label="1"
                                    false-label="0"
                                    :disabled="!parseInt(scope.row.state)"
                                    @change="isdefaultChange(scope.row.langflag)"></el-checkbox>
                            </template>
                        </el-table-column>
                        <el-table-column 
                            prop="address" 
                            align="center" 
                            label="状态"  
                            width="80px">
                            <template #default="scope">
                                <el-switch 
                                    v-model="scope.row.state" 
                                    active-value="1" 
                                    inactive-value="0"
                                    @change="stateChange(scope.row.langflag,scope.row.state)"></el-switch>
                            </template>
                        </el-table-column>
                    </el-table>

                </div>
            </div>
        </el-main>
        <el-dialog
            title="添加"
            width="500"
            @closed="FormEditClose"
            v-model="FormEdit.dialogVisible">
            <el-select v-model="FormEdit.value" filterable style="width: 100%">
                <el-option
                  v-for="item in LanguageList"
                  :key="item.langflag"
                  :label="item.langval"
                  :value="item.langflag"

                >
                    <span style="display: inline-block;width:50px" style="text-align: center"><img :src="item.icon" style="width:40px;vertical-align: middle" /></span>
                    <span style="display: inline-block;margin-left:5px;line-height: 30px;">{{item.langval}}</span>


                </el-option>
            </el-select>
            <template #footer>
                <div class="dialog-footer">
                    <el-button @click="FormEdit.dialogVisible = false">取消</el-button>
                    <el-button type="primary" @click="FormEditSubmit">确定</el-button>
                </div>
            </template>
        </el-dialog>
</el-container>
</div>
<script type="text/javascript">
const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch, computed, onBeforeUpdate } = Vue;
const dzzoffice = createApp({
data(){
return {
                fLanguageList:<?php echo $LanguageList;?>,
                LanguageList:{},
tableData:<?php echo $langlist;?>,
DocumentThemeColor:'',
FormEdit:{
dialogVisible:false,
value:''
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
            for (const key in this.fLanguageList) {
                const element = this.fLanguageList[key];
                element['langflag']=key;
                let curr = this.tableData.find(function(current){
                    return key == current.langflag;
                });
                if(!curr){
                    this.LanguageList[key] = element;    
                }
                
            }
 //主题颜色
let theme = localStorage.getItem('theme');
if(theme){
this.DocumentThemeColor=theme;
}else{
this.DocumentThemeColor = 'light'
}

},
methods:{
            async isdefaultChange(flag){
                let self = this;
                let curr = this.tableData.find(function(current){
                    return flag == current.langflag;
                });
                if(curr){
                    if(parseInt(curr.isdefault) == 0){
                        curr.isdefault = '1'
                        return false;
                    }
                }
                const {data: res} = await axios.post('index.php?mod=lang&op=admin&operation=setDefaultLanguage',{langflag:flag });
                if(res.success){
                    this.tableData.forEach(element => {
                        if(element.langflag != flag){
                            element.isdefault = '0';
                        }
                    });
                }else{
                    self.$message.error(res.msg || '操作失败');
                }
            },
            async stateChange(flag,value){
                let self = this;
                if(parseFloat(value)){
                    var url = 'index.php?mod=lang&op=admin&operation=enableLanguage';
                }else{

                    let num = 0;
                    for (const key in this.tableData) {
                        const element = this.tableData[key];
                        if(parseInt(element.state)){
                            num ++;
                        }
                    }
                    let curr = this.tableData.find(function(current){
                        return flag == current.langflag;
                    });
                    if(num < 1 || parseInt(curr.isdefault)){
                        curr.state = '1';
                        return false;
                    }
                    
                    var url = 'index.php?mod=lang&op=admin&operation=unEnableLanguage';
                }
                const {data: res} = await axios.post(url,{langflag:flag });
                if(res.success){
                    if(res.refresh=='needrefresh'){
                        window.location.reload();
                    }
                }else{
                    self.$message.error(res.msg || '操作失败');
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
},

            async FormEditSubmit(){
                let self = this;
                if(!this.FormEdit.value)return false;
                let data = this.LanguageList[this.FormEdit.value];
                const {data: res} = await axios.post('index.php?mod=lang&op=admin&operation=addLanguage',{langflag:this.FormEdit.value });
                if(res.success){
                    self.FormEdit.dialogVisible = false;
                    this.tableData.push({
                        langflag:data.langflag,
                        langval:data.langval,
                        langname:data.name,
                        icon:data.icon,
                        isdefault:'0',
                        state:'0',
                        elementflag:data.elementflag,
                    });
                }else{
                    self.$message.error(res.msg || '添加失败')
                }
            },
            FormEditClose(){
                this.FormEdit.value = ''
            },
            handleSortable(id){//字段拖动
                let self = this;
                const tbody = self.$refs.BoxRef.scrollBarRef.wrapRef.querySelector('tbody');
                Sortable.create(tbody, {
                    handle:'.dzz-move',
                    forcefallback:"true",
                    //  指定父元素下可被拖拽的子元素
                    draggable: ".el-table__row",
                    animation: 150,
                    onUpdate ({ newIndex, oldIndex }) {
                        const currRow = self.tableData.splice(oldIndex, 1)[0]
                        self.tableData.splice(newIndex, 0, currRow);
                    }
                });
            }
},
components: {
},
mounted(){
            this.handleSortable();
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