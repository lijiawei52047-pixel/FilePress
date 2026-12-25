/* global Vue */
(() => {
    'use strict';
    window.FilePressWorkbench = {
        period(today, preset) {
            const month = new Date(today.slice(0, 7) + '-01T12:00:00');
            if (preset === 'last') month.setMonth(month.getMonth() - 1);
            const start = month.getFullYear() + '-' + String(month.getMonth() + 1).padStart(2, '0') + '-01';
            const last = new Date(month.getFullYear(), month.getMonth() + 1, 0);
            const end = preset === 'last' ? start.slice(0, 8) + String(last.getDate()).padStart(2, '0') : today;
            return [start, end];
        },
        trend: {
            props: { rows: { type: Array, default: () => [] }, measures: { type: Array, required: true } },
            data() { return { selected: this.measures[0].key }; },
            computed: {
                bars() {
                    const max = Math.max(1, ...this.rows.map(row => Math.abs(Number(row[this.selected] || 0))));
                    return this.rows.map(row => ({ month: row.month, value: row[this.selected] || '0.00',
                        negative: Number(row[this.selected]) < 0, size: Math.abs(Number(row[this.selected] || 0)) / max * 48 }));
                }
            },
            template: `<div class="workbench-trend">
                <el-radio-group v-model="selected" size="small" aria-label="趋势指标"><el-radio-button v-for="item in measures" :key="item.key" :label="item.key">{{ item.label }}</el-radio-button></el-radio-group>
                <div class="workbench-chart" role="img" aria-label="近六个月金额趋势">
                    <div v-for="bar in bars" :key="bar.month" class="workbench-chart-column">
                        <strong>{{ bar.value }}</strong><div class="workbench-chart-track"><div :class="['workbench-chart-bar', {negative:bar.negative}]" :style="{height:bar.size+'%'}"></div></div><span>{{ bar.month }}</span>
                    </div>
                </div>
            </div>`
        }
    };
})();
