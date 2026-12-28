<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_book3\Tools;
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(__DIR__ . '/preloads/autoloader.php')) {
    require_once __DIR__ . '/preloads/autoloader.php';
}
//判斷是否對該模組有管理權限
if (!isset($tad_book3_adm)) {
    $tad_book3_adm = isset($xoopsUser) && \is_object($xoopsUser) ? $xoopsUser->isAdmin() : false;
}
$interface_menu[_MD_TADBOOK3_HOMEPAGE] = 'index.php';
$interface_icon[_MD_TADBOOK3_HOMEPAGE] = "fa-book";

//管理員可以新增書籍
if ($tad_book3_adm) {
    $interface_menu[_MD_TADBOOK3_ADD_BOOK] = 'index.php?op=tad_book3_form';
    $interface_icon[_MD_TADBOOK3_ADD_BOOK] = "fa-plus-circle";
}

$tbdsn = Request::getInt('tbdsn', 0, 'GET');
$tbsn = Request::getInt('tbsn', 0, 'GET');

if (!empty($tbdsn)) {
    $sql = 'SELECT a.tbsn, a.title, b.author, a.category, a.page, a.paragraph, a.sort FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` AS a LEFT JOIN `' . $xoopsDB->prefix('tad_book3') . '` AS b ON a.tbsn=b.tbsn WHERE a.tbdsn=?';
    $result = Utility::query($sql, 'i', [$tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $row = $xoopsDB->fetchRow($result);
    if ($row) {
        list($tbsn, $title, $author, $category, $page, $paragraph, $sort) = $row;

        $all_books = all_books();
        $txt = sprintf(_MD_TADBOOK3_BOOK_CONTENT, $all_books[$tbsn] ?? '');
        $interface_menu[$txt] = "index.php?op=list_docs&tbsn={$tbsn}";
        $interface_icon[$txt] = "fa-list";

        if (chk_edit_power($author ?? '')) {
            $interface_menu[_MD_TADBOOK3_ADD_DOC] = "post.php?op=tad_book3_docs_form&tbsn={$tbsn}";
            $interface_icon[_MD_TADBOOK3_ADD_DOC] = "fa-square-plus";
            $interface_menu[_MD_TADBOOK3_MODIFY_DOC] = "post.php?op=tad_book3_docs_form&tbsn={$tbsn}&tbdsn={$tbdsn}";
            $interface_icon[_MD_TADBOOK3_MODIFY_DOC] = "fa-pencil";
        }

        $category = Tools::mk_category($category, $page, $paragraph, $sort);
    }
} elseif (!empty($tbsn)) {
    $sql = 'SELECT `tbsn`, `author` FROM `' . $xoopsDB->prefix('tad_book3') . '` WHERE `tbsn` = ?';
    $result = Utility::query($sql, 'i', [$tbsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $row = $xoopsDB->fetchRow($result);
    if ($row) {
        list($tbsn, $author) = $row;
        if (chk_edit_power($author ?? '')) {
            $interface_menu[_MD_TADBOOK3_ADD_DOC] = "post.php?op=tad_book3_docs_form&tbsn={$tbsn}";
            $interface_icon[_MD_TADBOOK3_ADD_DOC] = "fa-plus";
        }
    }
}
