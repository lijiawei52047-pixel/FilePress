(function () {
    'use strict';
    const boot = window.FILEPRESS_ROLES;
    const app = Vue.createApp({
        data() {
            return {
                options: boot.options,
                modules: { none: '个人账户', sales: '销售 CRM', finance: '财务管理、人力资源', administration: '人力资源', photographer: '素材管理', admin: '全部模块及系统后台' },
                rows: [], total: 0, page: 1, query: '', loading: false, saving: null, error: '', sequence: 0,
            };
        },
        mounted() { this.load(); },
        methods: {
            search() { this.page = 1; this.load(); },
            async load() {
                const sequence = ++this.sequence;
                this.loading = true;
                this.error = '';
                try {
                    const { data } = await axios.get('index.php?mod=roles&action=list', { params: { q: this.query, page: this.page } });
                    if (!data.success) throw new Error(data.msg || '读取用户失败');
                    if (sequence !== this.sequence) return;
                    this.rows = data.rows.map(row => ({ ...row, selected: row.role }));
                    this.total = data.total;
                } catch (error) {
                    if (sequence === this.sequence) this.error = error.response?.data?.msg || error.message;
                } finally {
                    if (sequence === this.sequence) this.loading = false;
                }
            },
            async save(row) {
                if (this.saving !== null) return;
                this.saving = row.uid;
                this.error = '';
                try {
                    const { data } = await axios.post('index.php?mod=roles&action=save',
                        { uid: row.uid, role: row.selected, formhash: boot.formhash });
                    if (!data.success) throw new Error(data.msg || '保存失败');
                    row.role = row.selected;
                    ElementPlus.ElMessage.success('角色已保存');
                } catch (error) {
                    this.error = error.response?.data?.msg || error.message;
                } finally {
                    this.saving = null;
                }
            },
        },
    });
    Object.entries(ElementPlusIconsVue).forEach(([name, component]) => app.component(name, component));
    app.use(ElementPlus, { locale: typeof ElementPlusLocaleZhCn === 'undefined' ? undefined : ElementPlusLocaleZhCn });
    app.mount('#roles-app');
}());
