<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_book3\Tools;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
set_time_limit(0);
ini_set('memory_limit', '150M');

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$tbdsn = Request::getInt('tbdsn');
$header = Request::getInt('header', 1);

$artical = get_tad_book3_docs($tbdsn);
if (empty($artical)) {
    redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
}
foreach ($artical as $key => $value) {
    $$key = $value;
}
$doc_sort = Tools::mk_category($category, $page, $paragraph, $sort);
$book = get_tad_book3($tbsn);
if (empty($book)) {
    redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
}
//高亮度語法
$prism = Utility::prism('return');
$bootstrap = Utility::get_bootstrap('return');

$html = '<!DOCTYPE html>
<html lang="zh-Hant-TW">
<head>
  <meta charset="utf-8">
  <title>' . htmlspecialchars($book['title'] . '-' . $doc_sort['main'] . '-' . $title, ENT_QUOTES, 'UTF-8') . '</title>
  ' . $bootstrap . '
  <link rel="stylesheet" type="text/css" href="' . XOOPS_URL . '/modules/tad_book3/css/reset.css" >
  <style type="text/css">
    body{
      font-size: 100%;
    }

    .page{
      font-size: 100%;
      line-height:2;
      padding: 2cm;
      background-image: url(' . XOOPS_URL . '/modules/tad_book3/images/paper_bg.jpg);
      background-repeat: repeat-x;
    }

    .page_content{
      font-size: 100%;
    }

    .page_title{
      border-bottom: 1px solid black;
      text-align:right;
      color:black;
      margin-bottom:20px;
    }
  </style>
  </head>
  <body>' . $prism;

$html .= view_page($tbdsn, $header);
$html .= '
  </body>
</html>';
die($html);

//觀看某一頁
function view_page($tbdsn = '', $header = 1)
{
    global $book, $artical, $doc_sort;

    foreach ($artical as $key => $value) {
        $$key = $value;
    }

    if (!empty($from_tbdsn)) {
        $form_page = get_tad_book3_docs($from_tbdsn);
        $content .= $form_page['content'] ?? '';
    }

    if ('1' != $enable && !chk_edit_power($book['author'] ?? '')) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    }
    if (!Tools::chk_power($book['read_group'], $read_group ?? '')) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    }
    $start_ts = Tools::get_start_ts($tbdsn, 'read', $read_group ?? '');
    if ($start_ts && $start_ts > time()) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    }

    if (!tad_book3_passwd_ok($book['tbsn'], $book['passwd'])) {
        return _MD_TADBOOK3_INPUT_PASSWD;
    }
    $book_title = htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8');
    $doc_title  = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $page_title = $header ? "<div class='page_title'>{$book_title}</div>" : '';

    $main = "
    <div class='page'>
      $page_title
      <div class='page_content'>
        <h{$doc_sort['level']}>{$doc_sort['main']} {$doc_title}</h{$doc_sort['level']}>
        $content
      </div>
    </div>
    ";

    return $main;
}
