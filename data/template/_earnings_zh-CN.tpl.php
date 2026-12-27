<?php if(!defined('IN_OAOOA')) exit('Access Denied'); /*a:4:{s:50:"D:\code\FilePress\/./dzz/crm/template/earnings.htm";i:1798212954;s:79:"D:\code\FilePress\/./core/template/default/common/container/pc/header_start.htm";i:1797483383;s:77:"D:\code\FilePress\/./core/template/default/common/container/pc/header_end.htm";i:1795747101;s:73:"D:\code\FilePress\/./core/template/default/common/container/pc/footer.htm";i:1795747101;}*/?>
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
<script type="text/javascript" src="./data/template/_earnings_b49c94f4783ea5028313ccf5adc9d9f3_zh-CN.js" ></script><script type="text/javascript" src="static/vue_components/avatar/pc/index.js?<?php echo VERHASH;?>" ></script>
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
<?php if($crmFinanceContext) { ?><link rel="stylesheet" href="dzz/finance/template/finance.css?v=4"><?php } ?></head>
<body class="<?php echo !empty($ismobile)?('mobile '.$ismobile):''?>"><div id="crm-app" class="<?php if($crmFinanceContext) { ?>finance-shell<?php } ?>" v-cloak>
    <finance-shell-header v-if="boot.finance" :home="boot.home" :permissions="permissions"></finance-shell-header>
    <header v-else class="crm-header">
        <div class="crm-brand"><a :href="workspace" class="crm-back" aria-label="返回业务模块"><el-icon><arrow-left></arrow-left></el-icon></a><img src="dzz/images/app/library.png" alt="" width="28" height="28"><h1>{{ permissions.manager ? '业绩与工资' : '我的业绩与工资' }}</h1></div>
        <nav><el-link :href="workspace" :underline="false">{{ boot.finance ? '供应商与采购' : '销售 CRM' }}</el-link><el-link v-if="boot.finance" href="index.php?mod=finance" :underline="false">财务工作台</el-link><el-link href="user.php?mod=my" :underline="false">个人中心</el-link></nav>
    </header>
    <main v-if="!boot.ready" class="crm-setup">
        <h2>{{ boot.upgrade ? '销售业务需要升级' : '销售业务尚未初始化' }}</h2>
        <el-button v-if="permissions.admin" type="primary" :loading="busy" @click="install">{{ boot.upgrade ? '升级业务数据结构' : '初始化销售业务' }}</el-button>
        <p v-else>请联系管理员升级销售业务</p>
    </main>
    <div v-else :class="boot.finance ? 'finance-layout' : 'crm-layout'">
        <finance-shell-sidebar v-if="boot.finance" :items="financeViews" :active="financeSection" @navigate="financeNavigate"></finance-shell-sidebar>
        <aside v-else class="crm-sidebar"><el-menu :default-active="view" @select="switchView"><el-menu-item v-for="item in views" :key="item.id" :index="item.id"><span>{{ item.name }}</span></el-menu-item></el-menu></aside>
        <main class="crm-content">
            <finance-shell-mobile v-if="boot.finance" :items="financeViews" :active="financeSection" @navigate="financeNavigate"></finance-shell-mobile>
            <el-select v-else class="crm-mobile-nav" :model-value="view" @change="switchView" aria-label="业绩与工资模块"><el-option v-for="item in views" :key="item.id" :value="item.id" :label="item.name"></el-option></el-select>
            <div class="crm-title-row"><h2>{{ title }}</h2><div class="crm-commands">
                <el-tooltip content="刷新"><el-button circle :loading="loading" @click="refresh" aria-label="刷新"><el-icon><refresh></refresh></el-icon></el-button></el-tooltip>
                <el-button v-if="view !== 'history'" :loading="busy" @click="exportCsv()"><el-icon><download></download></el-icon>导出</el-button>
                <el-button v-if="view === 'earnings'" :loading="busy" @click="exportCsv('commissions')"><el-icon><download></download></el-icon>导出提成明细</el-button>
                <el-button v-if="boot.finance && permissions.admin && view === 'earnings'" @click="editRule"><el-icon><setting></setting></el-icon>提成规则</el-button>
                <el-button v-if="boot.finance && view === 'payroll'" @click="editSalary"><el-icon><setting></setting></el-icon>底薪设置</el-button>
                <el-button v-if="boot.finance && view === 'payroll'" type="primary" @click="editPayroll()"><el-icon><plus></plus></el-icon>生成工资草稿</el-button>
                <el-button v-if="boot.finance && permissions.admin && view === 'earnings'" @click="switchView('history')">历史订单核定</el-button>
                <el-button v-if="boot.finance && view === 'history'" @click="switchView('earnings')">返回销售业绩</el-button>
            </div></div>
            <el-alert v-if="error" :title="error" type="error" show-icon :closable="false" class="crm-error"></el-alert>
            <el-form v-if="view !== 'history'" inline class="crm-filters" @submit.prevent="refresh">
                <el-form-item v-if="view === 'earnings'" label="订单日期"><el-date-picker v-model="dateRange" type="daterange" value-format="YYYY-MM-DD" :clearable="false" aria-label="提成统计日期" @change="commissionPage=1;refresh()"></el-date-picker></el-form-item>
                <el-form-item v-else label="月份"><el-date-picker v-model="month" type="month" value-format="YYYY-MM" :clearable="false" aria-label="统计月份" @change="allMonths=false;refresh()"></el-date-picker></el-form-item>
                <el-form-item v-if="view === 'payroll'" label="状态"><el-select v-model="payrollStatus" clearable aria-label="工资状态" @change="refresh"><el-option v-for="(label,key) in statuses" :key="key" :value="key" :label="label"></el-option></el-select></el-form-item>
                <el-form-item v-if="view === 'payroll' && boot.finance"><el-checkbox v-model="allMonths" @change="refresh">全部月份</el-checkbox></el-form-item>
                <el-form-item v-if="permissions.manager" label="销售"><el-select v-model="owner" clearable filterable placeholder="全部销售人员" aria-label="筛选销售人员" @change="refresh"><el-option v-for="person in people" :key="person.uid" :value="String(person.uid)" :label="person.username"></el-option></el-select></el-form-item>
            </el-form>
            <template v-if="view === 'earnings'">
                <div class="workbench-metrics workbench-commission"><button v-for="item in commissionMetrics" :key="item.key" class="workbench-metric" @click="selectBucket(item.key)"><span>{{ item.name }}</span><strong>{{ commission.totals[item.key] || '0.00' }}</strong><small>元</small></button></div>
                <section class="workbench-section">
                    <div class="workbench-section-title"><h3>订单提成与结算状态</h3><el-button v-if="bucket" link type="primary" @click="selectBucket('')">全部状态</el-button></div>
                    <el-table :data="commission.rows" v-loading="loading" empty-text="暂无对应提成">
                        <el-table-column label="订单" min-width="145"><template #default="scope"><el-link :href="orderUrl(scope.row.id)" type="primary">{{ number(scope.row.id) }}</el-link></template></el-table-column>
                        <el-table-column prop="party_name" label="客户" min-width="140"></el-table-column><el-table-column prop="sales" label="销售净额" min-width="125" align="right"></el-table-column>
                        <el-table-column label="提成规则" min-width="200"><template #default="scope"><div v-for="rule in scope.row.rules" :key="rule.sku">{{ rule.name }} · {{ modes[rule.mode] || '待核定' }} {{ rule.mode === 'none' ? '' : rule.percent+'%' }}</div></template></el-table-column>
                        <el-table-column label="预计总提成" min-width="120" align="right"><template #default="scope">{{ scope.row.total === null ? '待核定' : scope.row.total }}</template></el-table-column>
                        <el-table-column v-for="item in commissionMetrics" :key="item.key" :prop="item.key" :label="item.name" min-width="160" align="right"></el-table-column>
                        <el-table-column prop="adjustment" label="累计退货冲回" min-width="135" align="right"></el-table-column>
                    </el-table>
                    <el-pagination class="crm-pagination" layout="prev,pager,next,total" :total="commission.total" :page-size="30" v-model:current-page="commissionPage" @current-change="refresh"></el-pagination>
                </section>
                <h3>期间业绩与提成变动</h3>
                <el-table :data="report.team" v-loading="loading" show-summary :summary-method="teamSummary" empty-text="暂无业绩" class="crm-table">
                    <el-table-column prop="owner_name" label="销售人员" min-width="130" fixed></el-table-column>
                    <el-table-column prop="sales" label="期间原单净销售额" min-width="165" align="right"></el-table-column>
                    <el-table-column prop="receipts" label="本期确认净回款" min-width="155" align="right"></el-table-column>
                    <el-table-column v-if="boot.finance" prop="profit" label="期间原单毛利润" min-width="155" align="right"></el-table-column>
                    <el-table-column prop="expected" label="期间原单预计提成" min-width="165" align="right"></el-table-column>
                    <el-table-column prop="eligible" label="本期提成增加" min-width="145" align="right"></el-table-column>
                    <el-table-column prop="adjustment" label="本期提成冲回" min-width="145" align="right"></el-table-column>
                    <el-table-column v-if="permissions.manager" prop="pending" label="待核定订单" width="115" align="right"></el-table-column>
                </el-table>
                <h3>期间回款与提成变动明细</h3>
                <el-table :data="report.rows" v-loading="loading" empty-text="暂无订单" class="crm-table">
                    <el-table-column label="订单" min-width="145"><template #default="scope"><el-link :href="orderUrl(scope.row.id)" type="primary">{{ number(scope.row.id) }}</el-link></template></el-table-column>
                    <el-table-column prop="owner_name" label="销售人员" min-width="120"></el-table-column><el-table-column prop="party_name" label="客户" min-width="160"></el-table-column><el-table-column prop="entry_date" label="原单日期" width="120"></el-table-column>
                    <el-table-column prop="sales" label="当前净销售额" min-width="140" align="right"></el-table-column>
                    <el-table-column v-if="boot.finance" label="当前毛利润" min-width="140" align="right"><template #default="scope">{{ scope.row.profit === null ? '待核定' : scope.row.profit }}</template></el-table-column>
                    <el-table-column label="预计提成" min-width="130" align="right"><template #default="scope">{{ scope.row.expected === null ? '待核定' : scope.row.expected }}</template></el-table-column>
                    <el-table-column prop="eligible" label="累计达标提成" min-width="140" align="right"></el-table-column><el-table-column prop="released" label="本期提成变动" min-width="140" align="right"></el-table-column>
                </el-table>
            </template>
            <template v-else-if="view === 'payroll'">
                <el-table :data="payrolls" v-loading="loading" empty-text="暂无工资结算" class="crm-table">
                    <el-table-column prop="owner_name" label="销售人员" min-width="130" fixed></el-table-column><el-table-column prop="month" label="月份" width="105"></el-table-column>
                    <el-table-column label="状态" width="115"><template #default="scope"><el-tag :type="scope.row.status === 'paid' ? 'success' : 'info'">{{ statuses[scope.row.status] }}</el-tag></template></el-table-column>
                    <el-table-column prop="base" label="底薪" min-width="120" align="right"></el-table-column><el-table-column prop="commission" label="提成" min-width="120" align="right"></el-table-column><el-table-column prop="bonus" label="奖金" min-width="120" align="right"></el-table-column><el-table-column prop="supplement" label="补发" min-width="120" align="right"></el-table-column><el-table-column prop="deduction" label="扣款" min-width="120" align="right"></el-table-column><el-table-column prop="total" label="应发工资" min-width="140" align="right"></el-table-column>
                    <el-table-column label="操作" min-width="250"><template #default="scope">
                        <el-button link type="primary" @click="showPayroll(scope.row)">明细</el-button>
                        <el-button v-if="boot.finance && scope.row.status === 'draft'" link type="primary" :disabled="busy" @click="editPayroll(scope.row)">编辑并重算</el-button>
                        <el-button v-if="boot.finance && permissions.admin && scope.row.status === 'draft'" link type="primary" :disabled="busy" @click="approve(scope.row)">审核</el-button>
                        <el-button v-if="boot.finance && scope.row.status === 'approved'" link type="primary" :disabled="busy" @click="openPay(scope.row)">登记发放</el-button>
                    </template></el-table-column>
                </el-table>
            </template>
            <template v-else-if="view === 'history' && permissions.admin">
                <el-table :data="history.rows" v-loading="loading" empty-text="无待核定历史订单">
                    <el-table-column label="订单" min-width="145"><template #default="scope"><el-link :href="orderUrl(scope.row.id)" type="primary">{{ number(scope.row.id) }}</el-link></template></el-table-column><el-table-column prop="party_name" label="客户" min-width="170"></el-table-column><el-table-column prop="entry_date" label="原单日期" width="130"></el-table-column><el-table-column label="操作" width="130"><template #default="scope"><el-button link type="primary" :disabled="busy" @click="editHistory(scope.row)">核定归属与成本</el-button></template></el-table-column>
                </el-table>
                <el-pagination class="crm-pagination" layout="prev,pager,next,total" :total="history.total" :page-size="30" v-model:current-page="historyPage" @current-change="refresh"></el-pagination>
            </template>
        </main>
    </div>
    <el-dialog v-model="ruleDialog" title="全局默认提成" width="440px" class="crm-dialog" :close-on-click-modal="false">
        <el-form label-position="top"><el-form-item label="提成方式"><el-select v-model="rule.commission_mode" aria-label="全局提成方式"><el-option v-for="(label,key) in modes" :key="key" :value="key" :label="label"></el-option></el-select></el-form-item><el-form-item v-if="rule.commission_mode !== 'none'" label="比例（%）"><el-input v-model="rule.commission_percent" inputmode="decimal" aria-label="全局提成比例"></el-input></el-form-item></el-form>
        <template #footer><el-button @click="ruleDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="saveRule">保存</el-button></template>
    </el-dialog>
    <el-dialog v-model="salaryDialog" title="底薪设置" width="440px" class="crm-dialog" :close-on-click-modal="false">
        <el-form label-position="top"><el-form-item label="销售人员"><el-select v-model="salary.owner_uid" filterable @change="salaryOwnerChanged" aria-label="底薪人员"><el-option v-for="person in people" :key="person.uid" :value="String(person.uid)" :label="person.username"></el-option></el-select></el-form-item><el-form-item label="默认月薪（元）"><el-input v-model="salary.base" inputmode="decimal" aria-label="默认月薪"></el-input></el-form-item></el-form>
        <template #footer><el-button @click="salaryDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="saveSalary">保存</el-button></template>
    </el-dialog>
    <el-dialog v-model="payrollDialog" title="工资草稿" width="620px" class="crm-dialog" :close-on-click-modal="false">
        <el-form label-position="top"><div class="crm-form-grid">
            <el-form-item label="销售人员"><el-select v-model="form.owner_uid" filterable :disabled="!!form.id" @change="payrollOwnerChanged" aria-label="工资人员"><el-option v-for="person in people" :key="person.uid" :value="String(person.uid)" :label="person.username"></el-option></el-select></el-form-item>
            <el-form-item label="工资月份"><el-date-picker v-model="form.month" type="month" value-format="YYYY-MM" :disabled="!!form.id" :clearable="false" aria-label="工资月份"></el-date-picker></el-form-item>
            <el-form-item v-for="field in payFields" :key="field.key" :label="field.name + '（元）'"><el-input v-model="form[field.key]" inputmode="decimal" :aria-label="field.name"></el-input></el-form-item>
            <el-form-item label="备注" class="crm-form-wide"><el-input v-model="form.note" type="textarea" :rows="3" maxlength="2000" aria-label="工资备注"></el-input></el-form-item>
        </div></el-form>
        <template #footer><el-button @click="payrollDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="savePayroll">保存并核算提成</el-button></template>
    </el-dialog>
    <el-dialog v-model="detailDialog" title="工资结算明细" width="850px" class="crm-dialog" :close-on-click-modal="false">
        <template v-if="detail">
            <el-descriptions :column="1" border><el-descriptions-item label="销售人员">{{ detail.owner_name }}</el-descriptions-item><el-descriptions-item label="工资月份">{{ detail.month }}</el-descriptions-item><el-descriptions-item label="状态">{{ statuses[detail.status] }}</el-descriptions-item><el-descriptions-item v-for="field in detailFields" :key="field.key" :label="field.name">{{ detail[field.key] }} 元</el-descriptions-item><el-descriptions-item label="审核时间">{{ timestamp(detail.approved_at) }}</el-descriptions-item><el-descriptions-item label="发放时间">{{ timestamp(detail.paid_at) }}</el-descriptions-item><el-descriptions-item v-if="Number(detail.expense_id)" label="财务支出编号">#{{ detail.expense_id }}</el-descriptions-item><el-descriptions-item label="备注">{{ detail.note || '-' }}</el-descriptions-item></el-descriptions>
            <h3>提成结算记录</h3>
            <el-table :data="detail.events || []" empty-text="无提成记录"><el-table-column prop="id" label="流水编号" width="110"></el-table-column><el-table-column label="关联订单" min-width="145"><template #default="scope"><el-link :href="orderUrl(scope.row.order_id)" type="primary">{{ number(scope.row.order_id) }}</el-link></template></el-table-column><el-table-column label="提成变动（元）" min-width="140" align="right"><template #default="scope">{{ money(scope.row.delta_cents) }}</template></el-table-column><el-table-column label="发生时间" min-width="175"><template #default="scope">{{ timestamp(scope.row.created_at) }}</template></el-table-column></el-table>
        </template>
    </el-dialog>
    <el-dialog v-model="payDialog" title="登记工资发放" width="440px" class="crm-dialog" :close-on-click-modal="false">
        <el-form label-position="top"><el-form-item label="实际发放日期"><el-date-picker v-model="payDate" type="date" value-format="YYYY-MM-DD" :clearable="false" aria-label="实际发放日期"></el-date-picker></el-form-item></el-form>
        <template #footer><el-button @click="payDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="pay">确认已发放</el-button></template>
    </el-dialog>
    <el-dialog v-model="historyDialog" title="历史订单核定" width="900px" class="crm-dialog" :close-on-click-modal="false">
        <el-form label-position="top"><el-form-item label="原订单归属销售"><el-select v-model="qualification.owner_uid" filterable aria-label="历史订单归属销售"><el-option v-for="person in people" :key="person.uid" :value="String(person.uid)" :label="person.username"></el-option></el-select></el-form-item>
            <div v-for="line in qualification.lines" :key="line.id" class="crm-history-line">
                <h3>{{ line.sku }} · {{ line.name }}</h3><div class="crm-form-grid">
                    <el-form-item label="原单标准单位成本（元）"><el-input v-model="line.cost" inputmode="decimal" :aria-label="'原单成本 ' + line.sku"></el-input></el-form-item>
                    <el-form-item label="原单提成方式"><el-select v-model="line.commission_mode" :aria-label="'原单提成方式 ' + line.sku"><el-option v-for="(label,key) in modes" :key="key" :label="label" :value="key"></el-option></el-select></el-form-item>
                    <el-form-item v-if="line.commission_mode !== 'none'" label="原单提成比例（%）"><el-input v-model="line.commission_percent" inputmode="decimal" :aria-label="'原单提成比例 ' + line.sku"></el-input></el-form-item>
                </div>
            </div>
        </el-form>
        <template #footer><el-button @click="historyDialog=false">取消</el-button><el-button type="primary" :loading="busy" @click="qualify">确认归属、成本与提成</el-button></template>
    </el-dialog>
</div>
<script>window.FilePressCrm = <?php echo $crm_bootstrap;?>;</script>
<?php if($crmFinanceContext) { ?><script src="dzz/finance/template/navigation.js?v=4" ></script><?php } ?>
<script src="dzz/crm/template/earnings.js?v=4" ></script><?php output();?><?php if(debuginfo()) { ?>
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