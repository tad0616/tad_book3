<?php
use League\HTMLToMarkdown\HtmlConverter;
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_book3\Tools;

require_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tadbook3_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
require __DIR__ . '/vendor/autoload.php';

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$tbsn = Request::getInt('tbsn');
$tbdsn = Request::getInt('tbdsn');

switch ($op) {
    //預設動作
    default:
        global $xoopsTpl;
        $converter = new HtmlConverter();
        $html = view_page($tbdsn);
        $markdown = $converter->convert($html);
        $xoopsTpl->assign('markdown', $markdown);
        $op = 'markdown';
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign("tad_book3_adm", $tad_book3_adm);
$xoopsTpl->assign("now_op", $op);
$xoTheme->addStylesheet('modules/tad_book3/css/module.css');
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

//觀看某一頁
function view_page($tbdsn = '')
{
    global $xoopsDB, $xoopsTpl;

    $all = get_tad_book3_docs($tbdsn);
    if (empty($all)) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    }
    foreach ($all as $key => $value) {
        $$key = $value;
    }

    if (!empty($from_tbdsn)) {
        $form_page = get_tad_book3_docs($from_tbdsn);
        $content .= $form_page['content'] ?? '';
    }

    $book = get_tad_book3($tbsn);
    if (empty($book) || ('1' != $enable && !chk_edit_power($book['author'] ?? '')) || !Tools::chk_power($book['read_group'], $read_group ?? '')) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    }
    $start_ts = Tools::get_start_ts($tbdsn, 'read', $read_group ?? '');
    if ($start_ts && $start_ts > time()) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    }

    $needpasswd = tad_book3_passwd_ok($tbsn, $book['passwd']) ? 0 : 1;

    //高亮度語法
    Utility::prism();

    $book_title = htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8');
    $main = $needpasswd ? '' : "
      <h1>{$book_title}</h1>
      $content
    ";

    $doc_select = doc_select($tbsn, $tbdsn);
    $near_docs = near_docs($tbsn, $tbdsn);
    $prev = explode(';', $near_docs['prev'], 2);
    $next = explode(';', $near_docs['next'], 2);

    $p = (empty($prev[1])) ? '' : "<a href='markdown.php?tbdsn=" . (int) $prev[0] . "' style='text-decoration: none;'><img src='images/arrow_left.png' alt='' aria-hidden='true'>" . htmlspecialchars($prev[1], ENT_QUOTES, 'UTF-8') . '</a>';
    $n = (empty($next[1])) ? '' : "<a href='markdown.php?tbdsn=" . (int) $next[0] . "' style='text-decoration: none;'>" . htmlspecialchars($next[1], ENT_QUOTES, 'UTF-8') . "<img src='images/arrow_right.png' alt='' aria-hidden='true'></a>";

    $xoopsTpl->assign('p', $p);
    $xoopsTpl->assign('n', $n);
    $xoopsTpl->assign('doc_select', $doc_select);
    $xoopsTpl->assign('tbsn', $tbsn);
    $xoopsTpl->assign('token', $GLOBALS['xoopsSecurity']->getTokenHTML());
    $xoopsTpl->assign('needpasswd', $needpasswd);

    return $main;
}
