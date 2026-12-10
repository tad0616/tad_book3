<?php
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';

if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check(false)) {
    http_response_code(403);
    exit;
}

$tbcsn = (int) ($_POST['tbcsn'] ?? 0);
$sort = (int) ($_POST['sort'] ?? 0);
$sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_cate') . '` SET `sort`=? WHERE `tbcsn`=?';
Utility::query($sql, 'ii', [$sort, $tbcsn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

echo _TAD_SORTED . "(" . date("Y-m-d H:i:s") . ")";
