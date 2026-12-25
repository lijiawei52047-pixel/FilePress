<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:4:{s:51:"D:\code\FilePress\/./dzz/finance/template/index.htm";i:1798164684;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/dzz_finance_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<link rel="stylesheet" href="<?php echo MOD_PATH;?>/template/finance.css?v=3">
<link rel="stylesheet" href="dzz/crm/template/workbench.css?v=3"></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="finance-app" v-cloak>
    <header class="finance-header">
        <div class="finance-brand">
            <el-tooltip content="返回站点" placement="bottom"><a :href="boot.home" class="finance-back" aria-label="返回站点"><el-icon><arrow-left></arrow-left></el-icon></a></el-tooltip>
            <h1>{{ permissions.staff ? '财务管理' : '我的报销' }}</h1>
        </div>
        <div class="finance-header-actions">
            <el-link href="user.php?mod=my" :underline="false"><el-icon><user></user></el-icon><span>个人中心</span></el-link>
            <el-link v-if="permissions.admin" href="index.php?mod=manage" :underline="false">管理工具</el-link>
        </div>
    </header>

    <main v-if="!boot.ready" class="finance-setup">
        <el-icon :size="40"><coin></coin></el-icon>
        <h2>财务模块尚未初始化</h2>
        <el-button v-if="permissions.admin" type="primary" :loading="busy" @click="install"><el-icon><check></check></el-icon>初始化财务模块</el-button>
        <el-text v-else>请联系管理员初始化财务模块</el-text>
    </main>

    <div v-else class="finance-layout">
        <aside class="finance-sidebar">
            <el-menu :default-active="view" @select="switchView">
                <template v-if="permissions.staff">
                    <el-menu-item index="overview"><el-icon><data-analysis></data-analysis></el-icon><span>财务工作台</span></el-menu-item>
                    <el-menu-item index="cashflow"><el-icon><coin></coin></el-icon><span>收付款总台账</span></el-menu-item>
                    <el-menu-item index="balances"><el-icon><tickets></tickets></el-icon><span>往来款明细</span></el-menu-item>
                    <el-menu-item index="income"><el-icon><top-right></top-right></el-icon><span>收入登记</span></el-menu-item>
                    <el-menu-item index="expense"><el-icon><bottom-left></bottom-left></el-icon><span>支出登记</span></el-menu-item>
                    <el-menu-item index="obligations"><el-icon><switch></switch></el-icon><span>应收应付</span></el-menu-item>
                    <el-menu-item index="reimbursement"><el-icon><tickets></tickets></el-icon><span>报销审核</span></el-menu-item>
                    <el-menu-item index="reports"><el-icon><data-analysis></data-analysis></el-icon><span>统计与导出</span></el-menu-item>
                    <el-menu-item index="business"><el-icon><office-building></office-building></el-icon><span>供应商与采购</span></el-menu-item>
                    <el-menu-item index="earnings"><el-icon><trend-charts></trend-charts></el-icon><span>销售业绩与提成</span></el-menu-item>
                    <el-menu-item index="payroll"><el-icon><wallet></wallet></el-icon><span>工资结算</span></el-menu-item>
                </template>
                <el-menu-item index="my"><el-icon><document></document></el-icon><span>我的报销</span></el-menu-item>
            </el-menu>
        </aside>
        <main class="finance-content">
            <div class="finance-mobile-nav">
                <el-select :model-value="view" @change="switchView" aria-label="财务模块">
                    <el-option v-for="item in availableViews" :key="item.id" :label="item.name" :value="item.id"></el-option>
                </el-select>
            </div>
            <div class="finance-title-row">
                <h2>{{ viewTitle }}</h2>
                <div class="finance-command-bar">
                    <el-tooltip content="刷新" placement="bottom"><el-button circle :loading="loading" @click="refresh" aria-label="刷新"><el-icon><refresh></refresh></el-icon></el-button></el-tooltip>
                    <el-button v-if="!['roles','overview'].includes(view)" :loading="exporting" @click="exportCsv"><el-icon><download></download></el-icon>导出 CSV</el-button>
                    <el-button v-if="isList" type="primary" @click="openCreate"><el-icon><plus></plus></el-icon>{{ isReimbursement ? '新建报销' : '新增记录' }}</el-button>
                </div>
            </div>
            <el-alert v-if="error" :title="error" type="error" show-icon :closable="false" class="finance-error"></el-alert>

            <template v-if="view === 'overview'">
                <div class="workbench-filters">
                    <el-radio-group v-model="dashboardPreset" @change="presetChanged" aria-label="财务工作台期间"><el-radio-button label="month">本月</el-radio-button><el-radio-button label="last">上月</el-radio-button><el-radio-button label="custom">自定义</el-radio-button></el-radio-group>
                    <el-date-picker v-model="dashboardRange" type="daterange" value-format="YYYY-MM-DD" :clearable="false" start-placeholder="开始日期" end-placeholder="结束日期" aria-label="财务工作台日期范围" @change="dashboardPreset='custom';refresh()"></el-date-picker>
                </div>
                <el-alert v-if="!dashboard.crm_ready" title="销售业务需要初始化或升级，当前仅展示独立财务账簿数据" type="warning" :closable="false"></el-alert>
                <div class="workbench-section-title"><h3>资金概览</h3><el-tooltip content="汇总已确认业务收付款和有效财务账簿收支；累计收支结余不含未录入的期初资金，也不代表银行余额"><el-icon tabindex="0" aria-label="资金统计口径"><info-filled></info-filled></el-icon></el-tooltip></div>
                <div class="workbench-metrics" v-loading="loading"><button v-for="item in cashMetrics" :key="item.key" class="workbench-metric" @click="openCash(item.key)"><span>{{ item.label }}</span><strong>{{ dashboard.cash[item.key] || '0.00' }}</strong><small>元</small></button></div>
                <section class="workbench-section"><h3>当前应收、应付与退款</h3><div class="workbench-metrics"><button v-for="item in openMetrics" :key="item.key" class="workbench-metric" @click="openBalance(item.key)"><span>{{ item.label }}</span><strong>{{ dashboard.open[item.key] || '0.00' }}</strong><small>元</small></button></div></section>
                <section class="workbench-section"><h3>财务待办</h3><div class="workbench-tasks"><button v-for="(count,key) in dashboard.todos" :key="key" class="workbench-task" @click="openTask(key)"><span>{{ taskLabel(key) }}</span><strong>{{ count }}</strong></button></div></section>
                <div class="workbench-shortcuts"><el-button @click="switchView('business')"><el-icon><office-building></office-building></el-icon>供应商与采购</el-button><el-button @click="navigate('payments',{},'business')"><el-icon><coin></coin></el-icon>业务收付款</el-button><el-button @click="switchView('obligations')"><el-icon><tickets></tickets></el-icon>其他应收应付</el-button><el-button @click="switchView('payroll')"><el-icon><wallet></wallet></el-icon>工资结算</el-button></div>
                <div class="workbench-grid">
                    <section class="workbench-section"><h3>近六个月收支趋势</h3><filepress-trend :rows="dashboard.trend" :measures="trendMeasures"></filepress-trend></section>
                    <section class="workbench-section"><div class="workbench-section-title"><h3>当前应收账龄</h3><strong>{{ dashboard.open.overdue || '0.00' }} 元逾期</strong></div><el-table :data="dashboard.ageing" empty-text="暂无应收"><el-table-column label="账龄" min-width="145"><template #default="scope"><el-button link type="primary" @click="openAgeing(scope.row)">{{ scope.row.label }}</el-button></template></el-table-column><el-table-column prop="count" label="笔数" width="70" align="right"></el-table-column><el-table-column prop="amount" label="待收金额（元）" min-width="140" align="right"></el-table-column></el-table></section>
                </div>
                <section class="workbench-section"><div class="workbench-section-title"><h3>销售人员业绩与提成</h3><el-button link type="primary" @click="navigate('earnings',dashboardFilter(),'earnings')">查看全部明细</el-button></div>
                    <el-table :data="dashboard.team" empty-text="暂无销售业绩" @row-click="showSalesperson"><el-table-column prop="owner_name" label="销售人员" min-width="130"></el-table-column><el-table-column prop="sales" label="销售净额（元）" min-width="150" align="right"></el-table-column><el-table-column prop="receipts" label="确认净回款（元）" min-width="160" align="right"></el-table-column><el-table-column prop="expected" label="预计总提成（元）" min-width="160" align="right"></el-table-column><el-table-column prop="eligible" label="本期提成增加（元）" min-width="165" align="right"></el-table-column><el-table-column prop="adjustment" label="本期提成冲回（元）" min-width="165" align="right"></el-table-column></el-table>
                </section>
                <div class="workbench-grid">
                    <section class="workbench-section"><h3>工资结算</h3><div class="workbench-tasks"><button class="workbench-task" @click="openTask('payroll_drafts')"><span>待审核工资</span><strong>{{ dashboard.payroll.draft || '0.00' }}</strong></button><button class="workbench-task" @click="openTask('payroll_approved')"><span>已审核待发放</span><strong>{{ dashboard.payroll.approved || '0.00' }}</strong></button><button class="workbench-task" @click="navigate('payroll',{...dashboardFilter(),status:'paid'},'earnings')"><span>本期已发工资</span><strong>{{ dashboard.payroll.paid || '0.00' }}</strong></button></div></section>
                    <section class="workbench-section"><div class="workbench-section-title"><h3>待处理采购订单</h3><el-button link type="primary" @click="navigate('suppliers',{},'business')">供应商 {{ dashboard.suppliers || 0 }}</el-button></div><el-table :data="dashboard.recent" empty-text="暂无待处理采购单" @row-click="showBusinessOrder"><el-table-column prop="number" label="单号" min-width="135"></el-table-column><el-table-column prop="party_name" label="供应商" min-width="130"></el-table-column><el-table-column prop="total" label="金额（元）" min-width="115" align="right"></el-table-column></el-table></section>
                </div>
            </template>
            <template v-else-if="['cashflow','balances'].includes(view)">
                <el-form inline class="finance-filters" @submit.prevent="applyFilters">
                    <el-form-item><el-select v-model="filters.kind" clearable placeholder="全部款项类型" aria-label="款项类型" @change="applyFilters"><el-option v-for="(label,key) in workbenchKinds" :key="key" :value="key" :label="label"></el-option></el-select></el-form-item>
                    <el-form-item><el-input v-model="filters.q" clearable placeholder="名称 / 往来单位" aria-label="款项关键词"></el-input></el-form-item>
                    <el-form-item v-if="view === 'balances'"><el-select v-model="filters.age_bucket" clearable placeholder="全部账龄" aria-label="应收账龄" @change="applyFilters">
                        <el-option label="未约定到期日" value="undated"></el-option><el-option label="未逾期" value="current"></el-option>
                        <el-option label="逾期 1-30 天" value="30"></el-option><el-option label="逾期 31-60 天" value="60"></el-option>
                        <el-option label="逾期 61-90 天" value="90"></el-option><el-option label="逾期 90 天以上" value="older"></el-option>
                    </el-select></el-form-item>
                    <el-form-item v-if="view === 'cashflow'"><el-date-picker v-model="dateRange" type="daterange" value-format="YYYY-MM-DD" :clearable="false" @change="filters.all_time='';applyFilters()" aria-label="收付款日期"></el-date-picker></el-form-item>
                    <el-form-item v-if="view === 'cashflow'"><el-checkbox v-model="filters.all_time" true-label="1" false-label="" @change="applyFilters">全部日期</el-checkbox></el-form-item>
                    <el-form-item><el-button native-type="submit"><el-icon><search></search></el-icon>查询</el-button></el-form-item>
                </el-form>
                <el-table :data="rows" v-loading="loading" empty-text="暂无款项"><el-table-column label="来源" width="110"><template #default="scope">{{ scope.row.source === 'business' ? '业务单据' : '财务账簿' }}</template></el-table-column>
                    <el-table-column label="名称 / 单号" min-width="180"><template #default="scope"><el-button link type="primary" @click="showSource(scope.row)">{{ scope.row.title }}</el-button></template></el-table-column>
                    <el-table-column prop="party" label="往来单位" min-width="160"></el-table-column><el-table-column label="类型" min-width="135"><template #default="scope">{{ workbenchKinds[scope.row.kind] }}</template></el-table-column>
                    <el-table-column prop="amount" label="金额（元）" min-width="140" align="right"></el-table-column><el-table-column prop="entry_date" label="业务日期" width="120"></el-table-column><el-table-column v-if="view === 'balances'" label="约定日期" width="120"><template #default="scope">{{ scope.row.due_date || '未约定' }}</template></el-table-column>
                </el-table>
                <el-pagination class="finance-pagination" layout="prev,pager,next,total" :total="total" :page-size="30" v-model:current-page="page" @current-change="refresh"></el-pagination>
            </template>
            <template v-else-if="view === 'roles'">
                <div class="finance-role-form">
                    <el-select v-model="roleUid" filterable remote :remote-method="searchUsers" :loading="userLoading" placeholder="搜索站内用户名" aria-label="搜索财务人员">
                        <el-option v-for="user in userOptions" :key="user.uid" :value="user.uid" :label="user.username + '（' + user.uid + '）'"></el-option>
                    </el-select>
                    <el-button type="primary" :disabled="!roleUid" :loading="busy" @click="grantRole"><el-icon><plus></plus></el-icon>添加财务人员</el-button>
                </div>
                <el-table :data="roles" v-loading="loading" empty-text="暂无额外财务人员">
                    <el-table-column prop="uid" label="用户编号" width="130"></el-table-column>
                    <el-table-column prop="username" label="用户名" min-width="160"></el-table-column>
                    <el-table-column label="授权时间" min-width="180"><template #default="scope">{{ timestamp(scope.row.created_at) }}</template></el-table-column>
                    <el-table-column label="操作" width="100"><template #default="scope"><el-button link type="danger" :disabled="busy" @click="revokeRole(scope.row)">移除</el-button></template></el-table-column>
                </el-table>
            </template>

            <template v-else>
                <el-form class="finance-filters" inline @submit.prevent="applyFilters">
                    <el-form-item v-if="view === 'obligations'">
                        <el-radio-group v-model="obligationKind" @change="applyFilters"><el-radio-button label="receivable">应收</el-radio-button><el-radio-button label="payable">应付</el-radio-button></el-radio-group>
                    </el-form-item>
                    <el-form-item v-if="view === 'reports'">
                        <el-select v-model="filters.kind" placeholder="全部类型" clearable @change="applyFilters" aria-label="记录类型">
                            <el-option v-for="(label,key) in kinds" :key="key" :value="key" :label="label"></el-option>
                        </el-select>
                    </el-form-item>
                    <el-form-item><el-input v-model="filters.q" clearable placeholder="名称 / 往来单位 / 类别" @clear="applyFilters" @keyup.enter="applyFilters" aria-label="关键词"></el-input></el-form-item>
                    <el-form-item v-if="permissions.staff && view !== 'my'">
                        <el-select v-model="filters.owner_uid" clearable filterable placeholder="全部经办人" @change="applyFilters" aria-label="经办人">
                            <el-option v-for="owner in owners" :key="owner.uid" :value="owner.uid" :label="owner.username || ('用户 ' + owner.uid)"></el-option>
                        </el-select>
                    </el-form-item>
                    <el-form-item><el-date-picker v-model="dateRange" type="daterange" value-format="YYYY-MM-DD" start-placeholder="开始日期" end-placeholder="结束日期" range-separator="至" @change="applyFilters"></el-date-picker></el-form-item>
                    <el-form-item v-if="view !== 'reports'">
                        <el-select v-model="filters.status" clearable placeholder="全部状态" @change="applyFilters" aria-label="记录状态">
                            <el-option v-for="status in filterStatuses" :key="status" :label="statuses[status]" :value="status"></el-option>
                        </el-select>
                    </el-form-item>
                    <el-form-item><el-button native-type="submit"><el-icon><search></search></el-icon>查询</el-button></el-form-item>
                </el-form>

                <template v-if="view === 'reports'">
                    <div class="finance-metrics" v-loading="loading">
                        <div v-for="metric in metricLabels" :key="metric.key" class="finance-metric">
                            <span>{{ metric.label }}</span><strong :class="metric.key">{{ summary.totals[metric.key] || '0.00' }}</strong><small>元</small>
                        </div>
                    </div>
                    <h3 class="finance-section-title">收支类别汇总</h3>
                    <el-table :data="summary.categories" empty-text="当前筛选范围内暂无实际收支">
                        <el-table-column label="类型" width="140"><template #default="scope">{{ kinds[scope.row.kind] }}</template></el-table-column>
                        <el-table-column prop="category" label="类别" min-width="160"></el-table-column>
                        <el-table-column prop="count" label="笔数" width="100" align="right"></el-table-column>
                        <el-table-column prop="amount" label="金额（元）" min-width="160" align="right"></el-table-column>
                    </el-table>
                </template>
                <template v-else>
                    <el-table :data="rows" v-loading="loading" empty-text="暂无记录" row-key="id" @row-dblclick="openDetail" class="finance-table">
                        <el-table-column prop="id" label="编号" width="85"></el-table-column>
                        <el-table-column label="名称" min-width="210" show-overflow-tooltip><template #default="scope"><el-button link type="primary" @click="openDetail(scope.row)">{{ scope.row.title }}</el-button></template></el-table-column>
                        <el-table-column prop="party" label="往来单位" min-width="150" show-overflow-tooltip></el-table-column>
                        <el-table-column prop="category" label="类别" min-width="110" show-overflow-tooltip></el-table-column>
                        <el-table-column label="金额（元）" width="150" align="right"><template #default="scope"><span class="finance-money" :class="scope.row.kind">{{ scope.row.amount }}</span></template></el-table-column>
                        <el-table-column prop="entry_date" label="日期" width="120"></el-table-column>
                        <el-table-column v-if="view === 'obligations'" prop="due_date" label="到期日" width="120"></el-table-column>
                        <el-table-column v-if="view === 'obligations'" prop="remaining" label="未结（元）" width="140" align="right"></el-table-column>
                        <el-table-column label="状态" width="110"><template #default="scope"><el-tag :type="statusType(scope.row)" size="small">{{ statusLabel(scope.row) }}</el-tag></template></el-table-column>
                        <el-table-column prop="owner_name" label="经办人" width="120" show-overflow-tooltip></el-table-column>
                        <el-table-column label="操作" width="180" fixed="right">
                            <template #default="scope">
                                <el-button link type="primary" @click="openDetail(scope.row)">详情</el-button>
                                <el-button v-if="scope.row.editable" link type="primary" @click="openEdit(scope.row)">编辑</el-button>
                                <el-button v-if="canSettle(scope.row)" link type="success" @click="openSettlement(scope.row)">{{ scope.row.kind === 'receivable' ? '收款' : '付款' }}</el-button>
                            </template>
                        </el-table-column>
                    </el-table>
                    <div class="finance-pagination"><el-pagination layout="total, prev, pager, next" :total="total" :page-size="30" v-model:current-page="page" @current-change="loadList"></el-pagination></div>
                </template>
            </template>
        </main>
    </div>

    <el-dialog v-model="editVisible" :title="form.id ? '编辑记录' : (isReimbursement ? '新建报销' : '新增记录')" width="640px" :close-on-click-modal="false" :before-close="closeEditor" destroy-on-close>
        <el-form :model="form" label-position="top" @submit.prevent="saveRecord">
            <div class="finance-form-grid">
                <el-form-item label="名称" required class="finance-wide"><el-input v-model="form.title" maxlength="150"></el-input></el-form-item>
                <el-form-item label="金额（元）" required><el-input v-model="form.amount" inputmode="decimal" maxlength="12"></el-input></el-form-item>
                <el-form-item label="类别" required><el-input v-model="form.category" maxlength="60"></el-input></el-form-item>
                <el-form-item label="往来单位"><el-input v-model="form.party" maxlength="150"></el-input></el-form-item>
                <el-form-item label="日期" required><el-date-picker v-model="form.entry_date" type="date" value-format="YYYY-MM-DD" :clearable="false"></el-date-picker></el-form-item>
                <el-form-item v-if="['receivable','payable'].includes(form.kind)" label="到期日" required><el-date-picker v-model="form.due_date" type="date" value-format="YYYY-MM-DD" :clearable="false"></el-date-picker></el-form-item>
                <el-form-item label="备注" class="finance-wide"><el-input v-model="form.note" type="textarea" :rows="3" maxlength="2000" show-word-limit></el-input></el-form-item>
            </div>
        </el-form>
        <template #footer><el-button :disabled="busy" @click="editVisible=false">取消</el-button><el-button type="primary" :loading="busy" @click="saveRecord"><el-icon><check></check></el-icon>{{ form.kind === 'reimbursement' ? '保存草稿' : '保存' }}</el-button></template>
    </el-dialog>

    <el-dialog v-model="settleVisible" :title="settlementKind === 'receivable' ? '登记收款' : '登记付款'" width="480px" :close-on-click-modal="false" :show-close="!busy">
        <el-form label-position="top" @submit.prevent="saveSettlement">
            <el-form-item label="金额（元）" required><el-input v-model="settlement.amount" inputmode="decimal" :disabled="settlementKind === 'reimbursement'"></el-input></el-form-item>
            <el-form-item label="收付日期" required><el-date-picker v-model="settlement.entry_date" type="date" value-format="YYYY-MM-DD" :clearable="false"></el-date-picker></el-form-item>
            <el-form-item label="备注"><el-input v-model="settlement.note" type="textarea" :rows="3" maxlength="2000"></el-input></el-form-item>
        </el-form>
        <template #footer><el-button :disabled="busy" @click="settleVisible=false">取消</el-button><el-button type="primary" :loading="busy" @click="saveSettlement"><el-icon><check></check></el-icon>确认登记</el-button></template>
    </el-dialog>

    <el-drawer v-model="detailVisible" :title="detail.record ? detail.record.title : '记录详情'" size="680px" class="finance-drawer" :before-close="closeDetail">
        <div v-loading="detailLoading">
            <template v-if="detail.record">
                <div class="finance-detail-actions">
                    <el-button v-if="detail.record.editable" :disabled="busy" @click="openEdit(detail.record)"><el-icon><edit></edit></el-icon>编辑</el-button>
                    <el-button v-if="ownDraft" type="primary" :loading="busy" @click="changeState('submit')">提交审核</el-button>
                    <el-button v-if="ownSubmitted" :loading="busy" @click="changeState('withdraw')">撤回</el-button>
                    <template v-if="detail.record.status === 'submitted' && detail.record.reviewable">
                        <el-button type="success" :loading="busy" @click="changeState('approve')">审核通过</el-button>
                        <el-button type="warning" :disabled="busy" @click="changeState('reject')">退回</el-button>
                    </template>
                    <el-button v-if="canSettle(detail.record)" type="primary" :disabled="busy" @click="openSettlement(detail.record)">{{ detail.record.kind === 'receivable' ? '登记收款' : '登记付款' }}</el-button>
                    <el-button v-if="canVoid(detail.record)" type="danger" plain :disabled="busy" @click="changeState('void')">作废</el-button>
                </div>
                <el-descriptions :column="2" border>
                    <el-descriptions-item label="编号">{{ detail.record.id }}</el-descriptions-item>
                    <el-descriptions-item label="类型">{{ kinds[detail.record.kind] }}</el-descriptions-item>
                    <el-descriptions-item label="金额">{{ detail.record.amount }} 元</el-descriptions-item>
                    <el-descriptions-item label="状态">{{ statusLabel(detail.record) }}</el-descriptions-item>
                    <el-descriptions-item label="往来单位">{{ detail.record.party || '—' }}</el-descriptions-item>
                    <el-descriptions-item label="类别">{{ detail.record.category }}</el-descriptions-item>
                    <el-descriptions-item label="日期">{{ detail.record.entry_date }}</el-descriptions-item>
                    <el-descriptions-item label="到期日">{{ detail.record.due_date || '—' }}</el-descriptions-item>
                    <el-descriptions-item label="经办人">{{ detail.record.owner_name }}</el-descriptions-item>
                    <el-descriptions-item label="来源编号">{{ detail.record.source_id || '—' }}</el-descriptions-item>
                    <el-descriptions-item label="备注" :span="2"><div class="finance-note">{{ detail.record.note || '—' }}</div></el-descriptions-item>
                </el-descriptions>
                <h3 class="finance-section-title">凭证附件</h3>
                <div class="finance-attachments">
                    <div v-for="file in detail.attachments" :key="file.id" class="finance-attachment">
                        <el-icon><document></document></el-icon>
                        <a :href="'index.php?mod=finance&action=download&id='+file.id">{{ file.filename }}</a>
                        <span>{{ Math.ceil(file.size/1024) }} KB</span>
                        <el-tooltip v-if="canAttach" content="移除附件" placement="top"><el-button text circle :disabled="busy" @click="removeAttachment(file)" aria-label="移除附件"><el-icon><delete></delete></el-icon></el-button></el-tooltip>
                    </div>
                    <el-empty v-if="!detail.attachments.length" :image-size="48" description="暂无附件"></el-empty>
                </div>
                <div v-if="canAttach" class="finance-upload">
                    <el-button :loading="uploading" :disabled="busy || uploading || detail.attachments.length >= 10" @click="chooseFile"><el-icon><upload></upload></el-icon>添加凭证</el-button>
                    <input ref="fileInput" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" hidden @change="uploadFile">
                    <span>JPG / PNG / WebP / PDF，单个不超过 10MB</span>
                </div>
                <template v-if="detail.payments.length">
                    <h3 class="finance-section-title">关联收支</h3>
                    <el-table :data="detail.payments" size="small">
                        <el-table-column prop="id" label="编号" width="80"></el-table-column>
                        <el-table-column prop="entry_date" label="日期" min-width="110"></el-table-column>
                        <el-table-column prop="amount" label="金额（元）" min-width="120" align="right"></el-table-column>
                        <el-table-column label="状态" width="90"><template #default="scope">{{ statuses[scope.row.status] }}</template></el-table-column>
                    </el-table>
                </template>
                <h3 class="finance-section-title">操作记录</h3>
                <div class="finance-log" v-for="log in detail.logs" :key="log.id"><time>{{ timestamp(log.created_at) }}</time><span>{{ log.actor_name || '用户' }} · {{ actions[log.action] || log.action }}</span><span v-if="log.reason" class="finance-log-reason">{{ log.reason }}</span></div>
            </template>
        </div>
    </el-drawer>
</div>
<script>window.FilePressFinance = <?php echo $finance_bootstrap;?>;</script>
<script src="dzz/crm/template/workbench.js?v=3" ></script>
<script src="<?php echo MOD_PATH;?>/template/finance.js?v=3" ></script><?php output();?><?php if(debuginfo()) { ?>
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