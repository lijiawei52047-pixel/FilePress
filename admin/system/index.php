<?php
/*
 * @copyright   QiaoQiaoShiDai Internet Technology(Shanghai)Co.,Ltd
 * @license     https://www.oaooa.com/licenses/
 *
 * @link        https://www.oaooa.com
 * @author      zyx(zyx@oaooa.com)
 */
if (!defined('IN_OAOOA') || !defined('IN_ADMIN')) {
	exit('Access Denied');
}
$html = file_get_contents(__DIR__ . '/dist/index.html');
$html = str_replace('</head>', '<link rel="stylesheet" href="static/css/filepress-workspace.css?v=4"></head>', $html);
$html = str_replace('<body>', '<body class="filepress-ui filepress-legacy">', $html);
echo $html;
exit();
?>
