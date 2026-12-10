<?php
use Xmf\Request;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tad_book3\Tools;

require_once __DIR__ . '/header.php';
// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

if (!$xoopsUser) {
    http_response_code(403);
    exit;
}

$op = Request::getString('op');
$mod = Request::getString('mod');
$time = Request::getString('time');
$length = Request::getString('length');
$col_name = Request::getString('col_name');
$col_sn = Request::getInt('col_sn');

if ('tad_book3' !== $mod) {
    http_response_code(403);
    exit;
}

switch ($op) {
    case 'video_log':
        //觀看進度只能寫入自己的紀錄（col_name 為 uid，col_sn 為 tbdsn）
        if ((int) $col_name !== (int) $xoopsUser->uid() || !is_numeric($time) || $time < 0) {
            http_response_code(403);
            exit;
        }
        video_log($mod, $col_name, $col_sn, $time);
        exit;

    case 'video_length':
        //影片長度：col_name 為 tbsn，須確認文章屬於該書且使用者有影片觀看權限
        $doc = get_tad_book3_docs($col_sn);
        $book = get_tad_book3((int) $col_name);
        if (empty($doc) || empty($book) || (int) $doc['tbsn'] !== (int) $col_name || !Tools::chk_power($book['video_group'] ?? '', $doc['video_group'] ?? '') || !is_numeric($length) || $length <= 0) {
            http_response_code(403);
            exit;
        }
        video_length($mod, $col_name, $col_sn, $length);
        exit;

    default:
        break;
}

function video_log($module_dirname, $col_name, $col_sn, $time)
{
    $TadDataCenter = new TadDataCenter($module_dirname);
    $TadDataCenter->set_col($col_name, $col_sn);
    $data_arr = [
        'currentTime' => [0 => $time],
    ];
    $TadDataCenter->saveCustomData($data_arr);
}

function video_length($module_dirname, $col_name, $col_sn, $length)
{
    $TadDataCenter = new TadDataCenter($module_dirname);
    $TadDataCenter->set_col($col_name, $col_sn);
    $data_arr = [
        'length' => [0 => $length],
    ];
    $TadDataCenter->saveCustomData($data_arr);
}
