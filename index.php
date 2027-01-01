<?php
use Xmf\Request;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_book3\Tools;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tadbook3_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op          = Request::getString('op');
$tbsn        = Request::getInt('tbsn');
$tbdsn       = Request::getInt('tbdsn');
$enable      = Request::getInt('enable');
$tbcsn       = Request::getInt('tbcsn');
$update_sort = Request::getArray('update_sort');

switch ($op) {
    case 'check_passwd':
        check_passwd($tbsn);
        break;

    case 'list_docs':
        list_docs($tbsn);
        break;

    case 'change_enable':
        change_enable($enable, $tbdsn);
        header("location: {$_SERVER['PHP_SELF']}?op=list_docs&tbsn=$tbsn");
        exit;

    //新增資料
    case 'insert_tad_book3':
        insert_tad_book3();
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //輸入表格
    case 'tad_book3_form':
        tad_book3_form($tbsn, $tbcsn);
        break;

    //匯入表格
    case 'import_form':
        import_form($tbsn);
        break;

    case 'import_book':
        $tbsn = import_book($tbcsn);
        header("location: index.php?op=list_docs&tbsn=$tbsn");
        exit;

    case 'update_tad_book3':
        update_tad_book3($tbsn);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //刪除文章
    case 'delete_tad_book3_docs':
        delete_tad_book3_docs($tbdsn);
        header("location: {$_SERVER['PHP_SELF']}?tbsn={$tbsn}");
        exit;

    //匯出書籍
    case 'tad_book3_export':
        tad_book3_export($tbsn);
        break;

    case 'update_docs_sort':
        update_docs_sort($update_sort, $tbsn);
        header("location: {$_SERVER['PHP_SELF']}?tbsn={$tbsn}");
        exit;

    default:
        if (!empty($tbsn)) {
            list_docs($tbsn);
            $op = 'list_docs';
        } else {
            list_all_cate_book();
            $op = 'list_all_cate_book';
        }
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign("tad_book3_adm", $tad_book3_adm);
$xoopsTpl->assign("now_op", $op);
$xoTheme->addStylesheet('modules/tad_book3/css/module.css?v=' . filemtime(__DIR__ . '/css/module.css'));
$xoTheme->addStylesheet('modules/tad_book3/css/ui.css?v=' . filemtime(__DIR__ . '/css/ui.css'));
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

//更新狀態
function change_enable($enable, $tbdsn)
{
    global $xoopsDB, $tad_book3_adm;
    tad_book3_check_token();
    $doc  = get_tad_book3_docs($tbdsn);
    $book = get_tad_book3($doc['tbsn'] ?? 0);
    if (!$tad_book3_adm && !chk_edit_power($book['author'] ?? '')) {
        redirect_header('index.php', 3, _MD_TADBOOK3_NEED_AUTHOR);
    }
    $enable = 1 === (int) $enable ? '1' : '0';
    $sql    = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `enable` = ? WHERE `tbdsn` = ?';
    Utility::query($sql, 'si', [$enable, $tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//tad_book3編輯表單
function import_form($tbsn = '')
{
    global $xoopsDB, $xoopsUser, $xoopsTpl, $tad_book3_adm;
    if (!$tad_book3_adm) {
        redirect_header('index.php', 3, _MD_TADBOOK3_NEED_AUTHOR);
    }
    require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';

    //抓取預設值
    if (!empty($tbsn)) {
        $DBV = get_tad_book3($tbsn);
    } else {
        $DBV = [];
    }

    //預設值設定

    $tbsn        = (!isset($DBV['tbsn'])) ? '' : $DBV['tbsn'];
    $tbcsn       = (!isset($DBV['tbcsn'])) ? '' : $DBV['tbcsn'];
    $sort        = (!isset($DBV['sort'])) ? get_max_doc_sort($tbcsn) : $DBV['sort'];
    $title       = (!isset($DBV['title'])) ? '' : $DBV['title'];
    $description = (!isset($DBV['description'])) ? '' : $DBV['description'];
    $author      = (!isset($DBV['author'])) ? '' : $DBV['author'];
    $read_group  = (!isset($DBV['read_group'])) ? '' : $DBV['read_group'];
    $video_group = (!isset($DBV['video_group'])) ? '' : $DBV['video_group'];
    $passwd      = (!isset($DBV['passwd'])) ? '' : $DBV['passwd'];
    $enable      = (!isset($DBV['enable'])) ? '1' : $DBV['enable'];
    $pic_name    = (!isset($DBV['pic_name'])) ? '' : $DBV['pic_name'];
    $counter     = (!isset($DBV['counter'])) ? '' : $DBV['counter'];
    $create_date = (!isset($DBV['create_date'])) ? '' : $DBV['create_date'];

    $ck = new CkEditor('tad_book3', 'description', $description);
    $ck->setHeight(400);
    $editor = $ck->render();

    $author_arr = (empty($author)) ? [$xoopsUser ? $xoopsUser->uid() : 0] : explode(',', $author);

    $cate_select = cate_select($tbcsn);

    $memberHandler = xoops_getHandler('member');
    $usercount     = $memberHandler->getUserCount(new \Criteria('level', 0, '>'));

    if ($usercount < 1000) {
        $select = new \XoopsFormSelect('', 'author', $author_arr, 5, true);
        $select->setExtra("class='form-control'");
        $memberHandler = xoops_getHandler('member');
        $criteria      = new \CriteriaCompo();
        $criteria->setSort('uname');
        $criteria->setOrder('ASC');
        $criteria->setLimit(1000);
        $criteria->setStart(0);

        $select->addOptionArray($memberHandler->getUserList($criteria));
        $user_menu = $select->render();
    } else {
        $user_menu = "<textarea name='author_str' style='width:100%;'>" . htmlspecialchars(implode(',', $author_arr), ENT_QUOTES, 'UTF-8') . "</textarea>
    <div>user uid, ex:\"1,27,103\"</div>";
    }

    $group_arr   = (empty($read_group)) ? [''] : explode(',', $read_group);
    $SelectGroup = new \XoopsFormSelectGroup('', 'read_group', false, $group_arr, 5, true);
    $SelectGroup->addOption('', _MD_TADBOOK3_ALL_OPEN, false);
    $SelectGroup->setExtra("class='form-control'");
    $group_menu = $SelectGroup->render();

    $video_group_arr = (empty($video_group)) ? [''] : explode(',', $video_group);
    $SelectGroup     = new \XoopsFormSelectGroup('', 'video_group', false, $video_group_arr, 5, true);
    $SelectGroup->setExtra("class='form-control'");
    $SelectGroup->addOption('', _MD_TADBOOK3_ALL_OPEN, false);
    $video_group_menu = $SelectGroup->render();

    $xoopsTpl->assign('action', $_SERVER['PHP_SELF']);
    $xoopsTpl->assign('tbsn', $tbsn);
    $xoopsTpl->assign('cate_select', $cate_select);
    $xoopsTpl->assign('user_menu', $user_menu);
    $xoopsTpl->assign('group_menu', $group_menu);
    $xoopsTpl->assign('video_group_menu', $video_group_menu);
    $xoopsTpl->assign('token', $GLOBALS['xoopsSecurity']->getTokenHTML());
    $xoopsTpl->assign('now_op', 'import_form');
    $xoopsTpl->assign('upload_note', sprintf(_MD_TADBOOK3_UL_FILE, XOOPS_ROOT_PATH . '/uploads/tad_book3/'));
    $xoopsTpl->assign('new_path', sprintf(_MD_TADBOOK3_ABS_PATH, XOOPS_URL));
    $XOOPS_URL = str_replace('//', '', XOOPS_URL);

    if (false !== mb_strpos('/', $XOOPS_URL)) {
        $xoopsTpl->assign('checked', '');
    } else {
        $xoopsTpl->assign('checked', 'checked');
    }
}

//匯入書籍
function import_book($tbcsn)
{
    global $xoopsDB, $tad_book3_adm;
    tad_book3_check_token();
    if (!$tad_book3_adm) {
        redirect_header('index.php', 3, _MD_TADBOOK3_NEED_AUTHOR);
    }
    if (empty($_FILES['book']['tmp_name']) || !is_uploaded_file($_FILES['book']['tmp_name']) || empty($_FILES['docs']['tmp_name']) || !is_uploaded_file($_FILES['docs']['tmp_name'])) {
        redirect_header('index.php', 3, _MD_TADBOOK3_NEED_AUTHOR);
    }
    if (!empty($_POST['new_tbcsn'])) {
        $tbcsn = add_tad_book3_cate();
    } else {
        $tbcsn = (int) ($_POST['tbcsn'] ?? 0);
    }

    $tadbook3_dir = XOOPS_ROOT_PATH . '/uploads/tad_book3';
    if (!empty($_POST['author_str'])) {
        $author = (string) $_POST['author_str'];
    } else {
        $author = implode(',', array_map('intval', (array) ($_POST['author'] ?? [])));
    }
    $read_group_arr  = (array) ($_POST['read_group'] ?? ['']);
    $video_group_arr = (array) ($_POST['video_group'] ?? ['']);
    $read_group      = in_array('', $read_group_arr) ? '' : implode(',', array_map('intval', $read_group_arr));
    $video_group     = in_array('', $video_group_arr) ? '' : implode(',', array_map('intval', $video_group_arr));

    $book_sql = file_get_contents($_FILES['book']['tmp_name']);
    $book_sql = str_replace('`tad_book3`', '`' . $xoopsDB->prefix('tad_book3') . '`', $book_sql);
    $book_sql = str_replace('{{tbcsn}}', $tbcsn, $book_sql);
    $book_sql = str_replace('{{author}}', $author, $book_sql);
    $book_sql = str_replace('{{read_group}}', $read_group, $book_sql);
    $book_sql = str_replace('{{video_group}}', $video_group, $book_sql);
    $xoopsDB->queryF($book_sql) or Utility::web_error($book_sql, __FILE__, __LINE__);
    //取得最後新增資料的流水編號
    $tbsn = $xoopsDB->getInsertId();

    //取出亂數資料夾內容
    $sql    = 'SELECT `pic_name` FROM `' . $xoopsDB->prefix('tad_book3') . '` WHERE `tbsn`=?';
    $result = Utility::query($sql, 'i', [$tbsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($rand) = $xoopsDB->fetchRow($result);

    //修改書籍封面圖
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3') . '`
    SET `pic_name` = ?
    WHERE `tbsn` = ?';

    $params = ["book_{$tbsn}.png", $tbsn];
    $result = Utility::query($sql, 'si', $params) or Utility::web_error($sql, __FILE__, __LINE__);

    //產生書籍封面圖（亂數資料夾名稱只允許英數字，避免路徑穿越）
    $rand = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $rand);
    if ('' !== $rand && file_exists("{$tadbook3_dir}/file/{$rand}/book.png")) {
        copy("{$tadbook3_dir}/file/{$rand}/book.png", "{$tadbook3_dir}/book_{$tbsn}.png");
    }

    $docs_sql = file_get_contents($_FILES['docs']['tmp_name']);
    $docs_sql = str_replace('`tad_book3_docs`', '`' . $xoopsDB->prefix('tad_book3_docs') . '`', $docs_sql);
    $docs_sql = str_replace('{{tbsn}}', $tbsn, $docs_sql);

    if ('1' == ($_POST['abs_path'] ?? '')) {
        $docs_sql = str_replace('{{path}}', XOOPS_URL, $docs_sql);
    } else {
        $docs_sql = str_replace('{{path}}', '', $docs_sql);
    }

    $docs_sql_arr = explode('--tad_book3_import_doc--', $docs_sql);
    foreach ($docs_sql_arr as $docs_sql) {
        $sql = trim($docs_sql);
        if (!empty($sql)) {
            $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        }
    }

    return $tbsn;
}

function tad_book3_export($tbsn = '')
{
    global $xoopsDB, $xoopsUser;
    if ($xoopsUser) {
        $uid = $xoopsUser->uid();
    } else {
        $uid = 0;
    }

    //輸出書籍設定
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_book3') . '` WHERE `tbsn`=?';
    $result = Utility::query($sql, 'i', [$tbsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $book = $xoopsDB->fetchArray($result);
    if (false === $book) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADBOOK3_NEED_AUTHOR);
    }

    //共同編輯者
    $author_arr = array_map('intval', explode(',', $book['author']));
    if (!in_array((int) $uid, $author_arr, true)) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADBOOK3_NEED_AUTHOR);
    }

    $tbsn = (int) $tbsn;
    //匯入後圖片／檔案的亂數資料夾名稱（pic_name 欄位亦存此值，匯入端據此找封面圖）
    $rand = bin2hex(random_bytes(8));

    $tadbook3_dir = XOOPS_ROOT_PATH . '/uploads/tad_book3';
    //匯出暫存放在不可公開存取的位置（優先 xoops_data），目錄名含 32 碼隨機值，
    //打包下載後即刪除；zip 內部仍維持 import_{tbsn}/... 結構以相容匯入流程
    $export_token = bin2hex(random_bytes(16));
    $tmp_base     = (defined('XOOPS_VAR_PATH') && is_dir(XOOPS_VAR_PATH) && is_writable(XOOPS_VAR_PATH))
        ? XOOPS_VAR_PATH
        : sys_get_temp_dir();
    $export_root      = rtrim($tmp_base, '/\\') . '/tad_book3_export_' . $export_token;
    $import_dir       = "{$export_root}/import_{$tbsn}";
    $from_file_dir    = "{$tadbook3_dir}/file";
    $from_image_dir   = "{$tadbook3_dir}/image";
    $import_file_dir  = "{$import_dir}/file/{$rand}";
    $import_image_dir = "{$import_dir}/image/{$rand}";
    $bookfile         = "{$import_dir}/1_book.sql";
    $docsfile         = "{$import_dir}/2_docs.sql";
    $zip_name         = $export_root . '.zip';

    foreach ([$import_dir, $import_dir . '/file', $import_dir . '/image', $import_file_dir, $import_image_dir] as $dir) {
        if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
            tad_book3_export_cleanup($export_root, $zip_name);
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADBOOK3_NEED_AUTHOR);
        }
    }

    $pic_name = basename((string) ($book['pic_name'] ?? ''));
    if ('' !== $pic_name && is_file("{$tadbook3_dir}/{$pic_name}")) {
        copy("{$tadbook3_dir}/{$pic_name}", $import_file_dir . '/book.png');
    }

    $cols = $vals = '';
    foreach ($book as $col => $val) {
        if ('tbsn' === $col) {
            continue;
        }

        if ('tbcsn' === $col) {
            $val = '{{tbcsn}}';
        } elseif ('author' === $col) {
            $val = '{{author}}';
        } elseif ('read_group' === $col) {
            $val = '{{read_group}}';
        } elseif ('video_group' === $col) {
            $val = '{{video_group}}';
        } elseif ('passwd' === $col) {
            $val = '';
        } elseif ('pic_name' === $col) {
            $val = $rand;
        } else {
            $val = $xoopsDB->escape($val);
        }
        $cols .= "`{$col}`, ";
        $vals .= "'{$val}', ";
    }
    $cols    = mb_substr($cols, 0, -2);
    $vals    = mb_substr($vals, 0, -2);
    $current = "insert into `tad_book3` ({$cols}) values({$vals});\n";

    file_put_contents($bookfile, $current);

    //把文章內容引用的圖片／檔案複製到匯出暫存目錄（相對路徑含 .. 者不複製）
    $copy_export_file = static function ($rel_path, $from_dir, $import_type_dir) {
        $rel_path = '/' . ltrim(str_replace('\\', '/', (string) $rel_path), '/');
        foreach (explode('/', $rel_path) as $segment) {
            if ('..' === $segment) {
                return;
            }
        }
        $from_file = $from_dir . $rel_path;
        $real_from = realpath($from_file);
        $real_dir  = realpath($from_dir);
        if (false === $real_from || false === $real_dir || !is_file($real_from)
            || 0 !== strpos(str_replace('\\', '/', $real_from), rtrim(str_replace('\\', '/', $real_dir), '/') . '/')) {
            return;
        }
        $new_file = $import_type_dir . $rel_path;
        $new_dir  = dirname($new_file);
        if (!is_dir($new_dir)) {
            mkdir($new_dir, 0700, true);
        }
        if (is_dir($new_dir)) {
            copy($real_from, $new_file);
        }
    };

    //輸出文章設定
    $current = '';
    $sql     = 'SELECT * FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE `tbsn`=? ORDER BY `category`, `page`, `paragraph`, `sort`';
    $result  = Utility::query($sql, 'i', [$tbsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    while (false !== ($doc = $xoopsDB->fetchArray($result))) {
        $cols = $vals = '';
        foreach ($doc as $col => $val) {
            if ('tbdsn' === $col) {
                continue;
            }

            if ('tbsn' === $col) {
                $val = '{{tbsn}}';
            } else {
                $val = (string) $val;
                if (false !== mb_strpos($val, '/uploads/tad_book3/image')) {
                    preg_match_all('/src="([^"]+)/', $val, $match);
                    foreach ($match[1] as $image_url) {
                        $strpos = mb_strpos($image_url, '/uploads/tad_book3/image');
                        if (false !== $strpos) {
                            $image = '{{path}}' . mb_substr($image_url, $strpos);

                            $val = str_replace($image_url, str_replace('tad_book3/image', "tad_book3/image/{$rand}", $image), $val);

                            $copy_export_file(mb_substr($image, mb_strlen('{{path}}/uploads/tad_book3/image')), $from_image_dir, $import_image_dir);
                        }
                    }
                }

                if (false !== mb_strpos($val, '/uploads/tad_book3/file')) {
                    preg_match_all('/href="([^"]+)/', $val, $match2);
                    foreach ($match2[1] as $file_url) {
                        $strpos = mb_strpos($file_url, '/uploads/tad_book3/file');
                        if (false !== $strpos) {
                            $file = '{{path}}' . mb_substr($file_url, $strpos);

                            $val = str_replace($file_url, str_replace('tad_book3/file', "tad_book3/file/{$rand}", $file), $val);

                            $copy_export_file(mb_substr($file, mb_strlen('{{path}}/uploads/tad_book3/file')), $from_file_dir, $import_file_dir);
                        }
                    }
                }

                $val = $xoopsDB->escape($val);
            }
            $cols .= "`{$col}`, ";
            $vals .= "'{$val}', ";
        }
        $cols = mb_substr($cols, 0, -2);
        $vals = mb_substr($vals, 0, -2);
        $current .= "insert into `tad_book3_docs` ({$cols}) values({$vals});\n--tad_book3_import_doc--\n";
    }

    file_put_contents($docsfile, $current);

    require_once __DIR__ . '/class/pclzip.lib.php';
    $zipfile = new \XoopsModules\Tad_book3\PclZip($zip_name);
    $v_list  = $zipfile->create($import_dir, PCLZIP_OPT_REMOVE_PATH, $export_root);

    if (0 == $v_list || !is_file($zip_name)) {
        $error = $zipfile->errorInfo(true);
        tad_book3_export_cleanup($export_root, $zip_name);
        die('Error : ' . $error);
    }

    //直接串流下載給已通過作者權限檢查的使用者，不留下公開可存取的匯出檔
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="import_' . $tbsn . '.zip"');
    header('Content-Length: ' . filesize($zip_name));
    header('Cache-Control: no-store, private');
    header('X-Content-Type-Options: nosniff');
    readfile($zip_name);

    tad_book3_export_cleanup($export_root, $zip_name);
    exit;
}

//刪除匯出暫存目錄與 zip（刪除失敗不影響已完成的下載，僅記錄）
function tad_book3_export_cleanup($export_root, $zip_name)
{
    if (is_file($zip_name) && !@unlink($zip_name)) {
        error_log('tad_book3 export cleanup failed: ' . $zip_name);
    }

    if (!is_dir($export_root)) {
        return;
    }

    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($export_root, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $path = $item->getPathname();
        $ok   = $item->isDir() ? @rmdir($path) : @unlink($path);
        if (!$ok) {
            error_log('tad_book3 export cleanup failed: ' . $path);
        }
    }
    if (!@rmdir($export_root)) {
        error_log('tad_book3 export cleanup failed: ' . $export_root);
    }
}

//更新排序
function update_docs_sort($update_sort = [], $tbsn = 0)
{
    global $xoopsDB, $tad_book3_adm;
    tad_book3_check_token();
    $book = get_tad_book3($tbsn);
    if (!$tad_book3_adm && !chk_edit_power($book['author'] ?? '')) {
        redirect_header('index.php', 3, _MD_TADBOOK3_NEED_AUTHOR);
    }
    foreach ((array) $update_sort as $tbdsn => $doc_sort) {
        $doc_sort_arr = decode_category((string) $doc_sort);
        $sql          = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `category` = ?, `page` = ?, `paragraph` = ?, `sort` = ? WHERE `tbdsn` = ? AND `tbsn` = ?';
        Utility::query($sql, 'iiiiii', [(int) $doc_sort_arr['category'], (int) $doc_sort_arr['page'], (int) $doc_sort_arr['paragraph'], (int) $doc_sort_arr['sort'], (int) $tbdsn, (int) $tbsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    }
}
