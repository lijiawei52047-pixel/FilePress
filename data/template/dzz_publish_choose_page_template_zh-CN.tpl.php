<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:5:{s:66:"D:\code\FilePress\/./dzz/publish/template/choose/page/template.htm";i:1795747102;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1795747101;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:78:"D:\code\FilePress\/./dzz/publish/template/choose/componets/template/header.htm";i:1795747102;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_publish_choose_page_template_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<link rel="stylesheet" type="text/css" href="<?php echo MOD_PATH;?>/template/choose/assets/css/index.css?<?php echo VERHASH;?>"/>
<script type="text/javascript" src="<?php echo MOD_PATH;?>/template/choose/assets/js/template/ScrollableTabs.js?<?php echo VERHASH;?>" ></script></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="dzzoffice">
    <el-container class="page-main">
        <el-header style="padding: 0;">
            <el-header class="page-header"  height="60px">
    <div class="h-left">
        <el-link :underline="false" href="index.php?mod=manage"  style="margin-right: 8px;"><el-icon style="color: var(--el-text-color-primary);"><Arrow-Left-Bold /></el-icon>
            <el-text tag="b" size="large" style="color:var(--el-text-color-primary)">选择模板</el-text></el-link>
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
            <el-header  height="auto" v-if="labels">
                <div class="tabs-container">
                    <el-button plain icon="ArrowLeft" class="scroll-btn prev-btn"></el-button>
                    <div class="tabs-wrapper">
                        <el-button
                                v-for="item in labels"
                                class="tab-item"
                        >{{ item }}</el-button>
                    </div>
                    <el-button plain icon="ArrowRight" class="scroll-btn next-btn"></el-button>
                </div>
            </el-header>
            <el-main style="padding: 20px;">
                <el-scrollbar ref="scrollbar" >
                    <div style="width: 100%;overflow: hidden;">
                        <el-row :gutter="20" class="content-card">
                            <el-col :xs="24" :sm="12" :md="8" :lg="6" :xl="4" v-for="item in temData">
                                <el-card style="width: 100%;"  shadow="hover" >

                                    <div class="img">
                                        <el-image  :src="item.cover"
                                                   :zoom-rate="1.2"
                                                   :max-scale="7"
                                                   :min-scale="0.2"
                                                   :initial-index="0"
                                                   :preview-src-list="[item.cover]"
                                                   lazy="true"
                                                   :hide-on-click-modal="true"
                                                   class="scroll-image"
                                                   @load="imageLoaded"
                                        ></el-image>
                                        <el-button class="content-button"  size="large" type="primary" @click="addnew(item)">使用此模板</el-button>
                                    </div>

                                   <div class="card-footer">
                                        <el-text tag="h3" truncated style="color: var(--el-text-color-primary);">{{item.tname}}</el-text>
                                        <el-text tag="p" class="footer-txt">{{item.tdesc}}</el-text>
                                   </div>

                                </el-card>
                            </el-col>
                        </el-row>
                    </div>
                </el-scrollbar>
            </el-main>
        </el-container>
        
    </el-container>
</div>
<script type="text/javascript">
    const { createApp, reactive, toRefs, toRef, ref, onMounted, nextTick, watch , onUnmounted } = Vue;
    const dzzoffice = createApp({
        data() {
            return {
                labels:[],
                DocumentThemeColor:'',
                keyword:'',
                active:0,
                temData:[],
            }
        },
        mixins:[],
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
            let tdata = <?php echo $tdata;?>;
            for (const key in tdata) {
                const element = tdata[key];
                this.temData.push(element);
            }
            //主题颜色
            let theme = localStorage.getItem('theme');
            if(theme){
                this.DocumentThemeColor=theme;
            }else{
                this.DocumentThemeColor = 'light'
            }
        },
        methods: {
            async addnew(data){
                let self = this;
                let ptype = <?php echo $ptype;?>;
                let value = '<?php echo $value;?>';
                let pdata = this.temData.find(item=>parseInt(item.id)==parseInt(data.id));

                let {data: res} = await axios.post('<?php echo MOD_URL;?>&op=admin&operation=basic',{
                    formhash:'<?php echo FORMHASH;?>',
                    submit:true,
                    pname:ptype==6?pdata.tname:"<?php echo $navtitle;?>",
                    flag:<?php echo $flag;?>,
                    ptype:ptype,
                    pval:value,
                    tid:data.id,
                });

                if(parseInt(res.code)){
                    window.location.href = '<?php echo MOD_URL;?>&op=mould&id='+res.id;
                }else{
                    self.$message.error(res.msg || '创建失败')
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
                let self=this;
            },
            imageLoaded(e){
                const img=e.target;
                const container = img.closest('.img');
                const moveDistance = img.offsetHeight - container.offsetHeight;
                // 鼠标移入事件：图片上移至底部对齐
                container.addEventListener('mouseenter', () => {
                    img.style.top ='-'+moveDistance+'px';
                });

                // 鼠标移出事件：图片恢复初始位置（可选）
                container.addEventListener('mouseleave', () => {
                    img.style.top = '0px';
                });
            }

        },
        mounted() {
            dzzoffice.WindowThis = this;
            // 获取元素
            const container = document.querySelector('.tabs-container');
            const tabsWrapper = container.querySelector('.tabs-wrapper');
            const prevBtn = container.querySelector('.prev-btn');
            const nextBtn = container.querySelector('.next-btn');

            // 初始化控制器
            const tabScroller = new TabScrollController({
            container: container,
            tabsWrapper: tabsWrapper,
            prevButton: prevBtn,
            nextButton: nextBtn,
            disabledClass: 'disabled',
            scrollOffset: 200
            });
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