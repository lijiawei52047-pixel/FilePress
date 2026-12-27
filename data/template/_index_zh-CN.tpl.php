<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:4:{s:47:"D:\code\FilePress\/./dzz/crm/template/index.htm";i:1798385992;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1798385992;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/_index_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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


<link rel="stylesheet" href="dzz/crm/template/crm.css?v=3">
<link rel="stylesheet" href="dzz/crm/template/workbench.css?v=3">
<?php if($crmFinanceContext) { ?><link rel="stylesheet" href="dzz/finance/template/finance.css?v=4"><?php } if(!empty($filepressWorkspaceUi)) { ?>
<link rel="stylesheet" href="static/css/filepress-workspace.css?v=2">
<?php } ?>
</head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?><?php if(!empty($filepressWorkspaceUi)) { ?> filepress-ui<?php } ?>">
<div id="crm-app" class="<?php if($crmFinanceContext) { ?>finance-shell<?php } ?>" v-cloak>
    <finance-shell-header v-if="boot.finance" :home="boot.home" :permissions="permissions"></finance-shell-header>
    <header v-else class="crm-header">
        <div class="crm-brand"><el-tooltip content="返回站点"><a :href="boot.home" aria-label="返回站点" class="crm-back"><el-icon><arrow-left></arrow-left></el-icon></a></el-tooltip><img src="dzz/images/app/library.png" alt="" width="28" height="28"><h1>销售 CRM</h1></div>
        <nav><el-link href="user.php?mod=my" :underline="false">个人中心</el-link><el-link v-if="permissions.admin" href="index.php?mod=manage" :underline="false">管理工具</el-link></nav>
    </header>
    <main v-if="!boot.ready || !permissions.staff" class="crm-setup">
        <el-icon :size="40"><shop></shop></el-icon>
        <h2>{{ !boot.ready ? (boot.upgrade ? '销售业务需要升级' : '销售业务尚未初始化') : '尚未获得销售 CRM 权限' }}</h2>
        <el-button v-if="!boot.ready && permissions.admin" type="primary" :loading="busy" @click="install">{{ boot.upgrade ? '升级业务数据结构' : '初始化销售 CRM' }}</el-button>
        <p v-else>请联系管理员{{ !boot.ready ? '初始化模块' : '授权' }}</p>
    </main>
    <div v-else :class="boot.finance ? 'finance-layout' : 'crm-layout'">
        <finance-shell-sidebar v-if="boot.finance" :items="financeViews" :active="financeSection" @navigate="financeNavigate"></finance-shell-sidebar>
        <aside v-else class="crm-sidebar"><el-menu :default-active="view" @select="switchView"><el-menu-item v-for="item in views" :key="item.id" :index="item.id"><el-icon><component :is="item.icon"></component></el-icon><span>{{ item.name }}</span></el-menu-item></el-menu></aside>
        <main class="crm-content">
            <finance-shell-mobile v-if="boot.finance" :items="financeViews" :active="financeSection" @navigate="financeNavigate"></finance-shell-mobile>
            <el-select v-else class="crm-mobile-nav" :model-value="view" @change="switchView" aria-label="销售模块"><el-option v-for="item in views" :key="item.id" :value="item.id" :label="item.name"></el-option></el-select>
            <div class="crm-title-row"><h2>{{ boot.finance && view !== 'payments' ? '供应商与采购' : viewTitle }}</h2><div class="crm-commands">
                <el-tooltip content="刷新"><el-button circle :loading="loading" @click="refresh" aria-label="刷新"><el-icon><refresh></refresh></el-icon></el-button></el-tooltip>
                <el-button v-if="entity" :loading="exporting" @click="exportCsv"><el-icon><download></download></el-icon>导出</el-button>
                <el-button v-if="canCreate" type="primary" @click="openCreate"><el-icon><plus></plus></el-icon>{{ view === 'orders' ? '新建单据' : '新增' }}</el-button>
                <el-button v-if="boot.finance && view === 'payments'" @click="financeNavigate('cashflow')"><el-icon><back></back></el-icon>收付款总台账</el-button>
            </div></div>
            <el-tabs v-if="boot.finance && view !== 'payments'" class="finance-business-tabs" :model-value="businessTab" @tab-change="switchBusinessTab" aria-label="供应商与采购">
                <el-tab-pane v-for="tab in businessTabs" :key="tab.id" :name="tab.id" :label="tab.name"></el-tab-pane>
            </el-tabs>
            <el-alert v-if="error" :title="error" type="error" :closable="false" show-icon class="crm-error"></el-alert>
            <template v-if="view === 'overview'">
                <div class="workbench-filters">
                    <el-radio-group v-model="dashboardPreset" @change="presetChanged" aria-label="工作台统计期间"><el-radio-button label="month">本月</el-radio-button><el-radio-button label="last">上月</el-radio-button><el-radio-button label="custom">自定义</el-radio-button></el-radio-group>
                    <el-date-picker v-model="dashboardRange" type="daterange" value-format="YYYY-MM-DD" :clearable="false" start-placeholder="开始日期" end-placeholder="结束日期" aria-label="工作台日期范围" @change="dashboardPreset='custom';refresh()"></el-date-picker>
                    <el-select v-if="permissions.admin" v-model="dashboardOwner" clearable filterable placeholder="全部销售人员" aria-label="工作台销售人员" @change="refresh"><el-option v-for="person in peopleOptions" :key="person.uid" :value="String(person.uid)" :label="person.username"></el-option></el-select>
                </div>
                <div class="workbench-metrics" v-loading="loading"><button v-for="metric in metrics" :key="metric.key" class="workbench-metric" @click="openTask(metric.key)"><span>{{ metric.name }}</span><strong>{{ dashboard.metrics[metric.key] || (metric.unit ? 0 : '0.00') }}</strong><small>{{ metric.unit || '元' }}</small></button></div>
                <section class="workbench-section">
                    <div class="workbench-section-title"><h3>{{ permissions.admin ? '业务提成' : '我的业务提成' }}</h3><el-tooltip content="按所选日期内销售订单统计当前提成状态，包含后续回款、退货和退款调整"><el-icon tabindex="0" aria-label="提成统计口径"><info-filled></info-filled></el-icon></el-tooltip></div>
                    <div class="workbench-metrics workbench-commission"><button v-for="item in commissionMetrics" :key="item.key" class="workbench-metric" @click="openCommission(item.key)"><span>{{ item.name }}</span><strong>{{ dashboard.commissions[item.key] || '0.00' }}</strong><small>元</small></button></div>
                    <el-alert v-if="dashboard.commission_pending" :title="'有 '+dashboard.commission_pending+' 笔历史订单待管理员核定提成'" type="warning" :closable="false"></el-alert>
                </section>
                <div class="workbench-tasks"><button v-for="(value,key) in dashboard.counts" :key="key" class="workbench-task" @click="openTask(key)"><span>{{ taskLabel(key) }}</span><strong>{{ value }}</strong></button></div>
                <div class="workbench-shortcuts"><el-button @click="createCustomer"><el-icon><user></user></el-icon>新建客户</el-button><el-button @click="openTask('today')"><el-icon><edit-pen></edit-pen></el-icon>记录跟进</el-button><el-button type="primary" @click="newOrder"><el-icon><plus></plus></el-icon>新建销售订单</el-button><el-button @click="openCommission()"><el-icon><trend-charts></trend-charts></el-icon>提成明细</el-button></div>
                <div class="workbench-grid">
                    <section class="workbench-section"><h3>近六个月业绩趋势</h3><filepress-trend :rows="dashboard.trend" :measures="trendMeasures"></filepress-trend></section>
                    <section class="workbench-section"><h3>待跟进客户</h3><el-table :data="dashboard.followups" empty-text="暂无待跟进客户"><el-table-column label="客户" min-width="130"><template #default="scope"><el-button link type="primary" @click="showDetail('party',scope.row.id)">{{ scope.row.name }}</el-button></template></el-table-column><el-table-column prop="contact" label="联系人" min-width="100"></el-table-column><el-table-column prop="next_date" label="计划跟进" width="120"></el-table-column></el-table></section>
                </div>
                <section class="workbench-section"><h3>近期销售订单与退货</h3>
                    <el-table :data="dashboard.recent" empty-text="暂无销售单据" @row-click="showOrderRow"><el-table-column prop="number" label="单号" min-width="150"></el-table-column><el-table-column label="类型" width="120"><template #default="scope">{{ kinds[scope.row.kind] }}</template></el-table-column><el-table-column prop="party_name" label="客户" min-width="170"></el-table-column><el-table-column prop="entry_date" label="业务日期" width="120"></el-table-column><el-table-column prop="total" label="金额（元）" width="140" align="right"></el-table-column><el-table-column label="状态" width="100"><template #default="scope">{{ statuses[scope.row.status] }}</template></el-table-column></el-table>
                </section>
                <div class="workbench-grid">
                    <section class="workbench-section"><h3>最近客户跟进</h3><el-empty v-if="!dashboard.activities.length" description="暂无跟进记录" :image-size="50"></el-empty><div v-for="item in dashboard.activities" :key="item.id" class="workbench-activity"><el-button link type="primary" @click="showDetail('party',item.party_id)">{{ item.party_name }}</el-button><p>{{ item.content }}</p><small>{{ timestamp(item.created_at) }}</small></div></section>
                    <section class="workbench-section"><h3>库存预警</h3><el-table :data="dashboard.stock" empty-text="暂无库存预警"><el-table-column prop="sku" label="编码" min-width="100"></el-table-column><el-table-column prop="name" label="商品" min-width="140"></el-table-column><el-table-column prop="stock" label="可售库存" width="90"></el-table-column></el-table></section>
                </div>
            </template>
            <template v-else-if="view === 'roles'">
                <div class="crm-role-form"><el-select v-model="roleUid" filterable remote :remote-method="searchUsers" placeholder="搜索站内用户名" aria-label="销售人员" :loading="lookupLoading"><el-option v-for="user in userOptions" :key="user.uid" :value="String(user.uid)" :label="user.username + '（' + user.uid + '）'"></el-option></el-select><el-button type="primary" :disabled="!roleUid" :loading="busy" @click="grantRole">添加销售人员</el-button></div>
                <el-table :data="rows" empty-text="暂无额外销售人员"><el-table-column prop="uid" label="编号" width="100"></el-table-column><el-table-column prop="username" label="用户名" min-width="170"></el-table-column><el-table-column label="授权时间" min-width="180"><template #default="scope">{{ timestamp(scope.row.created_at) }}</template></el-table-column><el-table-column label="操作" width="90"><template #default="scope"><el-button link type="danger" :disabled="busy" @click="revokeRole(scope.row)">移除</el-button></template></el-table-column></el-table>
            </template>
            <template v-else>
                <el-form inline class="crm-filters" @submit.prevent="applyFilters">
                    <el-form-item><el-input v-model="filters.q" placeholder="名称 / 编码 / 往来单位" clearable aria-label="关键词" @clear="applyFilters"></el-input></el-form-item>
                    <el-form-item v-if="view === 'orders'"><el-select v-model="filters.kind" clearable placeholder="全部单据类型" aria-label="单据类型" @change="applyFilters"><el-option v-for="(name,key) in filterKinds" :key="key" :label="name" :value="key"></el-option></el-select></el-form-item>
                    <el-form-item v-if="view === 'customers'"><el-select v-model="filters.stage" clearable placeholder="全部客户阶段" aria-label="客户阶段筛选" @change="applyFilters"><el-option v-for="(name,key) in stages" :key="key" :label="name" :value="key"></el-option></el-select></el-form-item>
                    <el-form-item v-if="view === 'orders' || view === 'payments'"><el-select v-model="filters.status" clearable placeholder="全部状态" aria-label="状态" @change="applyFilters"><el-option v-for="(name,key) in (view === 'orders' ? orderStatuses : paymentStatuses)" :key="key" :label="name" :value="key"></el-option></el-select></el-form-item>
                    <el-form-item v-if="['products','inventory','customers','suppliers'].includes(view)"><el-select v-model="filters.active" clearable placeholder="启用 / 停用" aria-label="启用状态筛选" @change="applyFilters"><el-option label="启用" value="1"></el-option><el-option label="停用" value="0"></el-option></el-select></el-form-item>
                    <el-form-item v-if="['orders','stock','payments'].includes(view)"><el-date-picker v-model="filters.start" type="date" value-format="YYYY-MM-DD" placeholder="开始日期" aria-label="开始日期"></el-date-picker></el-form-item>
                    <el-form-item v-if="['orders','stock','payments'].includes(view)"><el-date-picker v-model="filters.end" type="date" value-format="YYYY-MM-DD" placeholder="结束日期" aria-label="结束日期"></el-date-picker></el-form-item>
                    <el-form-item v-if="view === 'inventory'"><el-checkbox v-model="warningOnly" @change="applyFilters">仅库存预警</el-checkbox></el-form-item>
                    <el-form-item v-if="view === 'customers'"><el-checkbox v-model="overdueOnly" @change="applyFilters">仅待跟进</el-checkbox></el-form-item>
                    <el-form-item><el-button native-type="submit"><el-icon><search></search></el-icon>查询</el-button></el-form-item>
                </el-form>
                <el-table v-if="entity === 'parties'" :data="rows" v-loading="loading" empty-text="暂无往来单位" class="crm-table">
                    <el-table-column prop="name" label="名称" min-width="200"><template #default="scope"><el-button link type="primary" @click="showDetail('party',scope.row.id)">{{ scope.row.name }}</el-button></template></el-table-column>
                    <el-table-column prop="contact" label="联系人" min-width="130"></el-table-column><el-table-column prop="phone" label="电话" min-width="160"></el-table-column>
                    <el-table-column v-if="view === 'customers'" label="阶段" width="110"><template #default="scope">{{ stages[scope.row.stage] }}</template></el-table-column><el-table-column v-if="view === 'customers'" prop="next_date" label="下次跟进" width="135"></el-table-column>
                    <el-table-column label="状态" width="90"><template #default="scope"><el-tag :type="Number(scope.row.active) ? 'success' : 'info'">{{ Number(scope.row.active) ? '启用' : '停用' }}</el-tag></template></el-table-column>
                    <el-table-column label="操作" width="100"><template #default="scope"><el-button v-if="canWriteKind(scope.row.kind)" link type="primary" @click="editParty(scope.row)">{{ Number(scope.row.owner_confirmed) ? '编辑' : '核定归属' }}</el-button></template></el-table-column>
                </el-table>
                <el-table v-else-if="entity === 'products'" :data="rows" v-loading="loading" empty-text="暂无商品" class="crm-table">
                    <el-table-column prop="sku" label="商品编码" min-width="150"></el-table-column><el-table-column prop="name" label="商品名称" min-width="180"></el-table-column><el-table-column prop="unit" label="单位" width="75"></el-table-column>
                    <el-table-column prop="stock" label="当前库存" width="120" align="right"><template #default="scope"><span :class="{ 'crm-warning': scope.row.warning }">{{ scope.row.stock }}</span></template></el-table-column><el-table-column prop="low_stock" label="预警库存" width="110" align="right"></el-table-column><el-table-column v-if="boot.finance" prop="buy_price" label="标准成本" width="130" align="right"></el-table-column><el-table-column prop="sell_price" label="参考销售价" width="130" align="right"></el-table-column>
                    <el-table-column label="操作" width="150"><template #default="scope"><el-button v-if="view === 'products' && boot.finance" link type="primary" @click="editProduct(scope.row)">编辑</el-button><el-button v-if="boot.finance" link type="primary" @click="showStock(scope.row)">流水</el-button><el-tag v-if="!Number(scope.row.active)" type="info">停用</el-tag></template></el-table-column>
                </el-table>
                <el-table v-else-if="entity === 'orders'" :data="rows" v-loading="loading" empty-text="暂无单据" class="crm-table">
                    <el-table-column v-if="filters.receipts === '1'" prop="period_receipts" label="本期确认净回款" min-width="155" align="right"></el-table-column>
                    <el-table-column prop="number" label="单号" min-width="160"><template #default="scope"><el-button link type="primary" @click="showDetail('order',scope.row.id)">{{ scope.row.number }}</el-button></template></el-table-column><el-table-column label="类型" width="125"><template #default="scope">{{ kinds[scope.row.kind] }}</template></el-table-column><el-table-column v-if="permissions.manager" prop="owner_name" label="归属人员" min-width="130"></el-table-column><el-table-column prop="party_name" label="往来单位" min-width="180"></el-table-column><el-table-column prop="entry_date" label="日期" width="120"></el-table-column><el-table-column prop="total" label="金额（元）" width="130" align="right"></el-table-column><el-table-column prop="remaining" label="未结金额" width="130" align="right"></el-table-column><el-table-column prop="refund_due" label="待退款" width="130" align="right"></el-table-column><el-table-column label="状态" width="100"><template #default="scope"><el-tag :type="scope.row.status === 'posted' ? 'success' : 'info'">{{ statuses[scope.row.status] }}</el-tag></template></el-table-column>
                </el-table>
                <el-table v-else-if="entity === 'stock'" :data="rows" v-loading="loading" empty-text="暂无库存流水" class="crm-table">
                    <el-table-column prop="sku" label="商品编码" min-width="150"></el-table-column><el-table-column prop="name" label="商品名称" min-width="180"></el-table-column><el-table-column label="单号" min-width="155"><template #default="scope"><el-button link type="primary" @click="showDetail('order',scope.row.order_id)">{{ number(scope.row.order_id) }}</el-button></template></el-table-column><el-table-column label="类型" width="120"><template #default="scope">{{ kinds[scope.row.kind] }}</template></el-table-column><el-table-column prop="delta" label="变动数量" width="110" align="right"></el-table-column><el-table-column v-if="permissions.manager" prop="balance" label="变动后库存" width="130" align="right"></el-table-column><el-table-column prop="entry_date" label="业务日期" width="120"></el-table-column><el-table-column label="过账时间" min-width="180"><template #default="scope">{{ timestamp(scope.row.created_at) }}</template></el-table-column>
                </el-table>
                <el-table v-else-if="entity === 'payments'" :data="rows" v-loading="loading" empty-text="暂无收付款" class="crm-table">
                    <el-table-column prop="id" label="编号" width="90"></el-table-column><el-table-column label="单号" min-width="155"><template #default="scope"><el-button link type="primary" @click="showDetail('order',scope.row.order_id)">{{ number(scope.row.order_id) }}</el-button></template></el-table-column><el-table-column prop="party_name" label="往来单位" min-width="180"></el-table-column><el-table-column prop="cash_direction" label="收支" width="85"></el-table-column><el-table-column label="款项" width="90"><template #default="scope">{{ scope.row.direction === 'refund' ? '退款' : '正常款项' }}</template></el-table-column><el-table-column prop="amount" label="金额（元）" width="140" align="right"></el-table-column><el-table-column prop="entry_date" label="日期" width="120"></el-table-column><el-table-column label="状态" width="130"><template #default="scope">{{ paymentStatus(scope.row) }}</template></el-table-column>
                    <el-table-column v-if="boot.finance" label="操作" width="120"><template #default="scope"><el-button v-if="scope.row.status === 'active' && !Number(scope.row.confirmed)" link type="primary" :disabled="busy" @click="confirmPayment(scope.row)">确认收款</el-button></template></el-table-column>
                </el-table>
                <el-pagination class="crm-pagination" small background layout="prev, pager, next, total" :total="total" :page-size="30" :current-page="page" @current-change="changePage"></el-pagination>
            </template>
        </main>
    </div>

    <el-dialog v-model="partyDialog" :title="partyForm.kind === 'customer' ? '客户资料' : '供应商资料'" width="640px" :close-on-click-modal="false" class="crm-dialog">
        <el-form label-position="top" @submit.prevent="saveParty"><div class="crm-form-grid">
            <el-form-item label="名称"><el-input v-model="partyForm.name" maxlength="150" aria-label="名称"></el-input></el-form-item><el-form-item label="联系人"><el-input v-model="partyForm.contact" maxlength="80" aria-label="联系人"></el-input></el-form-item><el-form-item label="电话"><el-input v-model="partyForm.phone" maxlength="60" aria-label="电话"></el-input></el-form-item>
            <el-form-item v-if="partyForm.kind === 'customer'" label="客户阶段"><el-select v-model="partyForm.stage" aria-label="客户阶段"><el-option v-for="(name,key) in stages" :key="key" :label="name" :value="key"></el-option></el-select></el-form-item>
            <el-form-item v-if="partyForm.kind === 'customer'" label="下次跟进"><el-date-picker v-model="partyForm.next_date" type="date" value-format="YYYY-MM-DD" aria-label="下次跟进"></el-date-picker></el-form-item>
            <el-form-item v-if="permissions.admin && partyForm.kind === 'customer'" label="归属销售"><el-select v-model="partyForm.owner_uid" filterable aria-label="客户归属销售"><el-option v-for="person in peopleOptions" :key="person.uid" :value="String(person.uid)" :label="person.username"></el-option></el-select></el-form-item>
            <el-form-item label="启用状态"><el-switch v-model="partyForm.active" active-value="1" inactive-value="0" aria-label="启用状态"></el-switch></el-form-item>
            <el-form-item label="地址" class="crm-form-wide"><el-input v-model="partyForm.address" maxlength="250" aria-label="地址"></el-input></el-form-item><el-form-item label="备注" class="crm-form-wide"><el-input v-model="partyForm.note" type="textarea" :rows="3" maxlength="2000" aria-label="备注"></el-input></el-form-item>
        </div></el-form><template #footer><el-button @click="partyDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="saveParty">保存</el-button></template>
    </el-dialog>
    <el-dialog v-model="productDialog" title="商品资料" width="640px" :close-on-click-modal="false" class="crm-dialog">
        <el-form label-position="top" @submit.prevent="saveProduct"><div class="crm-form-grid">
            <el-form-item label="商品编码"><el-input v-model="productForm.sku" maxlength="80" aria-label="商品编码"></el-input></el-form-item><el-form-item label="商品名称"><el-input v-model="productForm.name" maxlength="150" aria-label="商品名称"></el-input></el-form-item><el-form-item label="单位"><el-input v-model="productForm.unit" maxlength="20" aria-label="单位"></el-input></el-form-item>
            <el-form-item label="预警库存"><el-input-number v-model="productForm.low_stock" :min="0" :max="999999999" :precision="0" aria-label="预警库存"></el-input-number></el-form-item><el-form-item label="参考采购价（元）"><el-input v-model="productForm.buy_price" inputmode="decimal" aria-label="参考采购价（元）"></el-input></el-form-item><el-form-item label="参考销售价（元）"><el-input v-model="productForm.sell_price" inputmode="decimal" aria-label="参考销售价（元）"></el-input></el-form-item>
            <el-form-item label="启用状态"><el-switch v-model="productForm.active" active-value="1" inactive-value="0" aria-label="启用状态"></el-switch></el-form-item><el-form-item label="备注" class="crm-form-wide"><el-input v-model="productForm.note" type="textarea" :rows="3" maxlength="2000" aria-label="备注"></el-input></el-form-item>
            <el-form-item v-if="permissions.admin" label="商品提成方式"><el-select v-model="productForm.commission_mode" aria-label="商品提成方式"><el-option label="继承全局规则" value="default"></el-option><el-option label="不计提成" value="none"></el-option><el-option label="按营业额" value="revenue"></el-option><el-option label="按利润" value="profit"></el-option></el-select></el-form-item>
            <el-form-item v-if="permissions.admin && ['revenue','profit'].includes(productForm.commission_mode)" label="提成比例（%）"><el-input v-model="productForm.commission_percent" inputmode="decimal" aria-label="商品提成比例"></el-input></el-form-item>
        </div></el-form><template #footer><el-button @click="productDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="saveProduct">保存</el-button></template>
    </el-dialog>
    <el-dialog v-model="orderDialog" :title="orderForm.id ? '编辑草稿' : kinds[orderForm.kind]" width="980px" :close-on-click-modal="false" class="crm-dialog crm-order-dialog">
        <el-form label-position="top"><div class="crm-form-grid">
            <el-form-item label="单据类型"><el-select v-model="orderForm.kind" :disabled="!!orderForm.id || isReturn" @change="orderKindChanged" aria-label="单据类型"><el-option v-for="key in newOrderKinds" :key="key" :value="key" :label="kinds[key]"></el-option><el-option v-if="isReturn" :value="orderForm.kind" :label="kinds[orderForm.kind]"></el-option></el-select></el-form-item>
            <el-form-item label="业务日期"><el-date-picker v-model="orderForm.entry_date" type="date" value-format="YYYY-MM-DD" aria-label="业务日期"></el-date-picker></el-form-item>
            <el-form-item v-if="['sale','purchase'].includes(orderForm.kind)" :label="orderForm.kind === 'sale' ? '约定回款日期' : '约定付款日期'"><el-date-picker v-model="orderForm.due_date" type="date" value-format="YYYY-MM-DD" aria-label="约定收付款日期"></el-date-picker></el-form-item>
            <el-form-item v-if="permissions.admin && orderForm.kind === 'sale'" label="归属销售"><el-select v-model="orderForm.owner_uid" filterable aria-label="订单归属销售"><el-option v-for="person in peopleOptions" :key="person.uid" :value="String(person.uid)" :label="person.username"></el-option></el-select></el-form-item>
            <el-form-item v-if="['sale','purchase'].includes(orderForm.kind)" :label="orderForm.kind === 'sale' ? '客户' : '供应商'"><el-select v-model="orderForm.party_id" filterable remote :remote-method="searchParties" @visible-change="loadParties" :loading="lookupLoading" aria-label="往来单位"><el-option v-for="party in partyOptions" :key="party.id" :value="String(party.id)" :label="party.name"></el-option></el-select></el-form-item>
            <el-form-item v-if="isReturn" label="关联原单"><el-input :model-value="number(orderForm.source_id)" disabled aria-label="关联原单"></el-input></el-form-item>
            <el-form-item label="备注 / 调整原因" class="crm-form-wide"><el-input v-model="orderForm.note" maxlength="2000" aria-label="备注 / 调整原因"></el-input></el-form-item>
        </div></el-form>
        <div class="crm-line-editor">
            <div v-for="(line,index) in orderForm.lines" :key="line.key" class="crm-line">
                <div class="crm-line-product"><label>商品 {{ index + 1 }}</label><el-select v-if="!isReturn" v-model="line.product_id" filterable remote :remote-method="searchProducts" @visible-change="loadProducts" @change="productChanged(line)" :loading="lookupLoading" :aria-label="'商品 ' + (index+1)"><el-option v-for="product in productOptionsFor(line)" :key="product.id" :value="String(product.id)" :label="product.sku + ' · ' + product.name"></el-option></el-select><span v-else class="crm-line-name">{{ line.sku }} · {{ line.name }}</span><small v-if="isReturn">可退 {{ line.returnable }} {{ line.unit }}</small></div>
                <div><label>数量</label><el-input-number v-model="line.quantity" :min="1" :max="isReturn ? Number(line.returnable) : 1000000" :precision="0" :label="'数量 ' + (index+1)"></el-input-number></div>
                <div><label>单价（元）</label><el-input v-model="line.price" :disabled="isReturn" inputmode="decimal" :label="'单价 ' + (index+1)"></el-input></div>
                <div class="crm-line-total"><label>小计（元）</label><strong>{{ lineAmount(line) }}</strong></div>
                <el-tooltip content="移除此行"><el-button circle :disabled="orderForm.lines.length === 1" @click="removeLine(index)" :aria-label="'移除第 ' + (index+1) + ' 行'"><el-icon><delete></delete></el-icon></el-button></el-tooltip>
            </div>
        </div>
        <div class="crm-order-total"><el-button v-if="!isReturn" :disabled="orderForm.lines.length >= 50" @click="addLine"><el-icon><plus></plus></el-icon>添加商品</el-button><span>合计 <strong>{{ draftTotal }}</strong> 元</span></div>
        <template #footer><el-button @click="orderDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="saveOrder">保存草稿</el-button></template>
    </el-dialog>

    <el-drawer v-model="drawer" :title="detailTitle" size="860px" class="crm-drawer" :close-on-click-modal="false">
        <template v-if="detail.record">
            <template v-if="detailEntity === 'order'">
                <div class="crm-detail-commands"><el-tag>{{ statuses[detail.record.status] }}</el-tag>
                    <template v-if="detail.record.status === 'draft' && canEditOrder && (permissions.admin || !detail.record.kind.startsWith('adjust_'))"><el-button :disabled="busy" @click="editOrder">编辑</el-button><el-button type="primary" :loading="busy" @click="postOrder">确认过账</el-button><el-button type="danger" plain :disabled="busy" @click="cancelOrder">取消单据</el-button></template>
                    <template v-if="detail.record.status === 'posted' && ['sale','purchase'].includes(detail.record.kind)"><el-button v-if="canEditOrder" :disabled="busy" @click="createReturn">办理退货</el-button><el-button v-if="boot.finance && detail.record.remaining !== '0.00'" type="primary" :disabled="busy" @click="openPayment('normal')">{{ detail.record.kind === 'sale' ? '登记收款' : '登记付款' }}</el-button><el-button v-if="boot.finance && detail.record.refund_due !== '0.00'" type="warning" :disabled="busy" @click="openPayment('refund')">{{ detail.record.kind === 'sale' ? '退还客户' : '收供应商退款' }}</el-button></template>
                </div>
                <el-descriptions :column="detailColumns" border><el-descriptions-item label="归属人员">{{ detail.record.owner_name || detail.record.owner_uid }}</el-descriptions-item><el-descriptions-item label="录入人">{{ detail.record.creator_name || detail.record.creator_uid }}</el-descriptions-item><el-descriptions-item label="约定收付款日期">{{ detail.record.due_date || '未约定' }}</el-descriptions-item><el-descriptions-item v-if="!Number(detail.record.owner_confirmed)" label="归属状态"><el-tag type="warning">待管理员核定</el-tag></el-descriptions-item></el-descriptions>
                <el-descriptions :column="detailColumns" border><el-descriptions-item label="类型">{{ kinds[detail.record.kind] }}</el-descriptions-item><el-descriptions-item label="业务日期">{{ detail.record.entry_date }}</el-descriptions-item><el-descriptions-item label="往来单位">{{ detail.record.party_name || '—' }}</el-descriptions-item><el-descriptions-item label="原单金额">{{ detail.record.total }} 元</el-descriptions-item><el-descriptions-item label="已退金额">{{ detail.record.returned }} 元</el-descriptions-item><el-descriptions-item label="净收付款">{{ detail.record.paid }} 元</el-descriptions-item><el-descriptions-item label="未结金额">{{ detail.record.remaining }} 元</el-descriptions-item><el-descriptions-item label="待退款">{{ detail.record.refund_due }} 元</el-descriptions-item><el-descriptions-item v-if="Number(detail.record.source_id)" label="关联原单"><el-button link type="primary" @click="showDetail('order',detail.record.source_id)">{{ number(detail.record.source_id) }}</el-button></el-descriptions-item><el-descriptions-item label="备注">{{ detail.record.note || '—' }}</el-descriptions-item></el-descriptions>
                <h3>商品明细</h3><el-table :data="detail.lines"><el-table-column prop="sku" label="编码" min-width="120"></el-table-column><el-table-column prop="name" label="商品" min-width="160"></el-table-column><el-table-column prop="quantity" label="数量" width="90" align="right"></el-table-column><el-table-column prop="unit" label="单位" width="70"></el-table-column><el-table-column prop="price" label="单价" width="110" align="right"></el-table-column><el-table-column prop="total" label="金额" width="120" align="right"></el-table-column><el-table-column prop="returned_qty" label="已退数量" width="110" align="right"></el-table-column></el-table>
                <template v-if="detail.payments && detail.payments.length"><h3>收付款记录</h3><el-table :data="detail.payments"><el-table-column prop="id" label="编号" width="75"></el-table-column><el-table-column prop="entry_date" label="日期" width="120"></el-table-column><el-table-column label="类型" width="100"><template #default="scope">{{ scope.row.direction === 'refund' ? '退款' : '正常款项' }}</template></el-table-column><el-table-column prop="amount" label="金额" width="120" align="right"></el-table-column><el-table-column label="状态" width="130"><template #default="scope">{{ paymentStatus(scope.row) }}</template></el-table-column><el-table-column v-if="boot.finance" label="操作" width="160"><template #default="scope"><el-button v-if="scope.row.status === 'active' && !Number(scope.row.confirmed)" link type="primary" :disabled="busy" @click="confirmPayment(scope.row)">确认</el-button><el-button v-if="scope.row.status === 'active'" link type="danger" :disabled="busy" @click="voidPayment(scope.row)">作废</el-button></template></el-table-column></el-table></template>
                <template v-if="detail.returns && detail.returns.length"><h3>退货单据</h3><div v-for="item in detail.returns" :key="item.id" class="crm-return-row"><el-button link type="primary" @click="showDetail('order',item.id)">{{ number(item.id) }}</el-button><span>{{ statuses[item.status] }}</span><span>{{ item.entry_date }}</span></div></template>
            </template>
            <template v-else-if="detailEntity === 'party'">
                <div class="crm-detail-commands"><el-button v-if="canWriteKind(detail.record.kind)" @click="editParty(detail.record)" :disabled="busy">编辑资料</el-button></div><el-descriptions :column="detailColumns" border><el-descriptions-item label="名称">{{ detail.record.name }}</el-descriptions-item><el-descriptions-item label="联系人">{{ detail.record.contact || '—' }}</el-descriptions-item><el-descriptions-item label="电话">{{ detail.record.phone || '—' }}</el-descriptions-item><el-descriptions-item label="客户阶段">{{ stages[detail.record.stage] }}</el-descriptions-item><el-descriptions-item label="下次跟进">{{ detail.record.next_date || '—' }}</el-descriptions-item><el-descriptions-item label="地址">{{ detail.record.address || '—' }}</el-descriptions-item><el-descriptions-item label="备注">{{ detail.record.note || '—' }}</el-descriptions-item></el-descriptions>
                <template v-if="detail.record.kind === 'customer'"><h3>客户跟进</h3><el-form v-if="Number(detail.record.active) && canWriteKind('customer')" label-position="top"><el-form-item label="跟进内容"><el-input v-model="followForm.content" type="textarea" :rows="3" maxlength="2000" aria-label="跟进内容"></el-input></el-form-item><el-form-item label="下次跟进日期"><el-date-picker v-model="followForm.next_date" type="date" value-format="YYYY-MM-DD" aria-label="下次跟进日期"></el-date-picker></el-form-item><el-button type="primary" :loading="busy" @click="saveFollowup">添加跟进</el-button></el-form><div v-for="item in detail.followups" :key="item.id" class="crm-followup"><p>{{ item.content }}</p><small>{{ item.actor_name }} · {{ timestamp(item.created_at) }}<span v-if="item.next_date"> · 下次 {{ item.next_date }}</span></small></div></template>
            </template>
            <h3>操作记录</h3><div v-for="log in detail.logs" :key="log.id" class="crm-log"><span>{{ actionLabels[log.action] || log.action }} · {{ log.actor_name }}</span><small>{{ timestamp(log.created_at) }}</small><p v-if="log.reason">{{ log.reason }}</p></div>
        </template>
    </el-drawer>
    <el-dialog v-model="paymentDialog" :title="paymentTitle" width="460px" :close-on-click-modal="false" class="crm-dialog">
        <el-form label-position="top"><el-form-item label="金额（元）"><el-input v-model="paymentForm.amount" inputmode="decimal" aria-label="金额（元）"></el-input></el-form-item><el-form-item label="款项日期"><el-date-picker v-model="paymentForm.entry_date" type="date" value-format="YYYY-MM-DD" aria-label="款项日期"></el-date-picker></el-form-item><el-form-item label="款项备注"><el-input v-model="paymentForm.note" type="textarea" :rows="3" maxlength="1000" aria-label="款项备注"></el-input></el-form-item></el-form><template #footer><el-button @click="paymentDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="savePayment">确认登记</el-button></template>
    </el-dialog>
</div>
<script>window.FilePressCrm = <?php echo $crm_bootstrap;?>;</script>
<script src="dzz/crm/template/workbench.js?v=3" ></script>
<?php if($crmFinanceContext) { ?><script src="dzz/finance/template/navigation.js?v=4" ></script><?php } ?>
<script src="dzz/crm/template/crm.js?v=4" ></script><?php output();?><?php if(debuginfo()) { ?>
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