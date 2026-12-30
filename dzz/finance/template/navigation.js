/* global window */
(() => {
    'use strict';
    const items = [
        { id: 'overview', name: '财务工作台', icon: 'DataAnalysis' },
        { id: 'cashflow', name: '收付款总台账', icon: 'Coin' },
        { id: 'balances', name: '往来款明细', icon: 'Tickets' },
        { id: 'income', name: '收入登记', icon: 'TopRight' },
        { id: 'expense', name: '支出登记', icon: 'BottomLeft' },
        { id: 'obligations', name: '应收应付', icon: 'Switch' },
        { id: 'reimbursement', name: '报销审核', icon: 'Tickets' },
        { id: 'reports', name: '统计与导出', icon: 'DataAnalysis' },
        { id: 'business', name: '供应商与采购', icon: 'OfficeBuilding' },
        { id: 'earnings', name: '销售业绩与提成', icon: 'TrendCharts' },
        { id: 'payroll', name: '工资结算', icon: 'Wallet' },
        { id: 'my', name: '我的报销', icon: 'Document' }
    ];
    function url(view) {
        const params = new URLSearchParams({ mod: 'finance' });
        if (view === 'business') {
            params.set('area', 'business');
            params.set('tab', 'suppliers');
        } else if (['earnings', 'payroll'].includes(view)) {
            params.set('area', 'earnings');
            params.set('tab', view);
        } else if (items.some(item => item.id === view)) {
            params.set('tab', view);
        }
        return 'index.php?' + params;
    }
    const props = { items: Array, active: String };
    window.FilePressFinanceNavigation = {
        url,
        mixin: {
            components: {
                'finance-shell-header': {
                    props: { home: String, permissions: Object },
                    template: `<header class="finance-header">
                        <div class="finance-brand">
                            <el-tooltip content="返回站点" placement="bottom"><a :href="home" class="finance-back" aria-label="返回站点"><el-icon><arrow-left></arrow-left></el-icon></a></el-tooltip>
                            <h1>{{ permissions.staff ? '财务管理' : '我的报销' }}</h1>
                        </div>
                        <div class="finance-header-actions">
                            <el-link v-if="permissions.staff" href="index.php?mod=hr" :underline="false"><el-icon><user></user></el-icon><span>人力资源</span></el-link>
                            <el-link href="user.php?mod=my" :underline="false"><el-icon><user></user></el-icon><span>个人中心</span></el-link>
                            <el-link v-if="permissions.admin" href="index.php?mod=manage" :underline="false">管理工具</el-link>
                        </div>
                    </header>`
                },
                'finance-shell-sidebar': {
                    props, emits: ['navigate'],
                    template: `<aside class="finance-sidebar">
                        <el-menu :default-active="active" @select="$emit('navigate',$event)">
                            <el-menu-item v-for="item in items" :key="item.id" :index="item.id"><el-icon><component :is="item.icon"></component></el-icon><span>{{ item.name }}</span></el-menu-item>
                        </el-menu>
                    </aside>`
                },
                'finance-shell-mobile': {
                    props, emits: ['navigate'],
                    template: `<div class="finance-mobile-nav">
                        <el-select :model-value="active" @change="$emit('navigate',$event)" aria-label="财务模块">
                            <el-option v-for="item in items" :key="item.id" :label="item.name" :value="item.id"></el-option>
                        </el-select>
                    </div>`
                }
            },
            computed: {
                financeViews() { return items.filter(item => this.permissions.staff || item.id === 'my'); },
                financeSection() {
                    if (this.boot.area === 'business') return this.view === 'payments' ? 'cashflow' : 'business';
                    if (this.boot.area === 'earnings') return this.view === 'payroll' ? 'payroll' : 'earnings';
                    return this.view;
                }
            },
            methods: {
                financeNavigate(view) {
                    if (!this.financeViews.some(item => item.id === view)) return;
                    if (!this.boot.area) { this.switchView(view); return; }
                    if (this.boot.area === 'business' && view === 'business') {
                        if (this.view === 'payments') this.switchBusinessTab('suppliers');
                        return;
                    }
                    if (this.boot.area === 'earnings' && ['earnings', 'payroll'].includes(view)) {
                        this.switchView(view);
                        return;
                    }
                    window.location.href = url(view);
                }
            }
        }
    };
})();
