<?php
/*
 * @copyright   QiaoQiaoShiDai Internet Technology(Shanghai)Co.,Ltd
 * @license     https://www.oaooa.com/licenses/
 *
 * @link        https://www.oaooa.com
 * @author      zyx(zyx@oaooa.com)
 */
if (!defined('IN_OAOOA') || !defined('IN_ADMIN') || !filepress_multiuser_enabled()) {
    @header( 'HTTP/1.1 404 Not Found' );
    @header( 'Status: 404 Not Found' );
    exit('File not found');
}
$navtitle= lang('appname');
$html = file_get_contents(__DIR__ . '/dist/index.html');
$toolbar = '<style>.filepress-user-toolbar{height:44px;display:flex;align-items:center;gap:20px;padding:0 20px;border-bottom:1px solid #e4e7ec;background:#fff;font:14px sans-serif}.filepress-user-toolbar a{color:#14776b;text-decoration:none}#app{height:calc(100vh - 44px)}</style>';
$html = str_replace('</head>', $toolbar . '</head>', $html);
$html = str_replace('</head>', '<link rel="stylesheet" href="static/css/filepress-workspace.css?v=2"></head>', $html);
$html = str_replace('<body>', '<body><nav class="filepress-user-toolbar"><a href="index.php?mod=manage">管理工具</a><strong>用户管理</strong><a href="index.php?mod=roles">角色管理</a></nav>', $html);
$html = str_replace('<body>', '<body class="filepress-ui filepress-legacy">', $html);
echo $html;
exit();
