# 财务导航整合更新

本次更新统一财务工作台、供应商采购、业绩提成和工资结算的标题与主导航。

## 页面变化

- 所有财务业务页面统一显示“财务管理”，使用相同的左侧菜单和移动端模块选择器。
- “供应商与采购”右侧使用页签管理供应商、采购与业务单据、采购退货、商品资料、库存预警和库存流水。
- 采购退货仍从原采购单办理；采购退货页签用于查看和处理退货单。
- 业务收付款明细归属“收付款总台账”，保留确认收款和单据收付款操作。
- 业绩提成、工资结算、管理员历史订单核定保留原有业务操作。
- 销售角色仍不能进入财务模块；没有新增权限或数据库变更。

## 云端部署

使用项目外的 `FilePress-finance-navigation-update.zip`，在网站根目录解压覆盖以下文件：

```text
dzz/crm/index.php
dzz/crm/template/index.htm
dzz/crm/template/crm.js
dzz/crm/template/earnings.htm
dzz/crm/template/earnings.js
dzz/finance/template/index.htm
dzz/finance/template/finance.js
dzz/finance/template/finance.css
dzz/finance/template/navigation.js
docs/finance-navigation-update.md
```

部署前保留这几个文件的备份。部署后在网站“系统工具 → 更新缓存”中更新模板缓存，
再用 Ctrl+F5 刷新财务页面。不需要执行 SQL。

## 验证范围

已在本地隔离页面中检查供应商页签、采购退货筛选、商品新增表单、业绩和工资导航，
并检查桌面及 390 像素手机布局。自动测试覆盖统一导航、角色入口及原有销售页面边界。
隔离页面使用模拟业务数据；没有在真实业务数据上提交采购、退货或工资发放。
