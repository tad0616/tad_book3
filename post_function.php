<?php
use XoopsModules\Tadtools\AccessibilityFixer;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\My97DatePicker;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_book3\Tools;

require __DIR__ . '/vendor/autoload.php';

//tad_book3_docs編輯表單
function tad_book3_docs_form($tbdsn = '', $tbsn = '')
{
    global $xoopsUser, $xoopsModule, $xoopsModuleConfig, $xoopsTpl, $tad_book3_adm;
    require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';

    if ($xoopsUser) {
        $module_id     = $xoopsModule->mid();
        $tad_book3_adm = $xoopsUser->isAdmin($module_id);
    } else {
        $tad_book3_adm = false;
    }

    //抓取預設值：編輯既有文章時（連結只帶 tbdsn），先由文章取得所屬書籍再判斷權限
    if (!empty($tbdsn)) {
        $doc_tbsn = (int) (get_tad_book3_docs($tbdsn)['tbsn'] ?? 0);
        if ($doc_tbsn) {
            $tbsn = $doc_tbsn;
        }
    }

    $book = get_tad_book3($tbsn);
    if (!$tad_book3_adm) {
        if (!chk_edit_power($book['author'])) {
            header('location:index.php');
            exit;
        }
    }

    if (!empty($tbdsn)) {
        $DBV = get_tad_book3_docs($tbdsn);
        if (empty($DBV)) {
            header('location:index.php');
            exit;
        }
        $tbsn = $DBV['tbsn'];
        $book = get_tad_book3($tbsn);
        if (!$tad_book3_adm && !chk_edit_power($book['author'] ?? '')) {
            header('location:index.php');
            exit;
        }
    } else {
        $DBV                = [];
        $DBV['read_group']  = $book['read_group'];
        $DBV['video_group'] = $book['video_group'];
    }

    $DBV['enable']          = !isset($DBV['enable']) ? '1' : $DBV['enable'];
    $DBV['read_group_arr']  = explode(',', $DBV['read_group']);
    $DBV['video_group_arr'] = explode(',', $DBV['video_group']);
    foreach ($DBV as $name => $value) {
        $xoopsTpl->assign($name, $value);
        $$name = $value;
    }

    $ck = new CkEditor('tad_book3', 'content', $content);
    $ck->setHeight(400);
    $ck->setContentCss(XOOPS_URL . '/modules/tad_book3/css/reset.css?time=' . time());
    $ck->setContentCss(XOOPS_URL . '/modules/tad_book3/css/modules.css?time=' . time());
    $editor = $ck->render();

    $op = (empty($tbdsn)) ? 'insert_tad_book3_docs' : 'update_tad_book3_docs';

    $uid = !empty($uid) ? $uid : ($xoopsUser ? $xoopsUser->uid() : 0);
    $xoopsTpl->assign('action', $_SERVER['PHP_SELF']);
    $xoopsTpl->assign('token', $GLOBALS['xoopsSecurity']->getTokenHTML());
    $xoopsTpl->assign('book_select', book_select($tbsn));
    $xoopsTpl->assign('op', $op);
    $xoopsTpl->assign('category_menu_category', category_menu($category));
    $xoopsTpl->assign('category_menu_page', category_menu($page));
    $xoopsTpl->assign('category_menu_paragraph', category_menu($paragraph));
    $xoopsTpl->assign('category_menu_sort', category_menu($sort));
    $xoopsTpl->assign('editor', $editor);
    $xoopsTpl->assign('from_tbdsn', $from_tbdsn);
    $xoopsTpl->assign('now', date("Y-m-d H:i:s"));
    $xoopsTpl->assign('groups', Utility::get_all_groups());

    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_book3/$tbsn");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_book3/$tbsn/$uid");

    $TadUpFilesMp4 = new TadUpFiles("tad_book3", "/$tbsn/$uid");
    $TadUpFilesMp4->set_var("show_tip", false); //不顯示提示
    $TadUpFilesMp4->set_col('mp4', $tbdsn); //若 $show_list_del_file ==true 時一定要有
    $upform = $TadUpFilesMp4->upform(true, 'video', 1, true, '.mp4');
    $xoopsTpl->assign('upform', $upform);

    $TadUpFilesVtt = new TadUpFiles("tad_book3", "/$tbsn/$uid");
    $TadUpFilesVtt->set_col('vtt', $tbdsn);
    $upform_vtt = $TadUpFilesVtt->upform(true, 'video_vtt', 1, true, '.vtt');
    $xoopsTpl->assign('upform_vtt', $upform_vtt);

    $TadUpFilesPic = new TadUpFiles("tad_book3", "/$tbsn/$uid");
    $TadUpFilesPic->set_col('pic', $tbdsn);
    $upform_pic = '';
    //找不到可用的 ffmpeg／ffprobe 時才讓使用者自行上傳截圖
    if ('' === tad_book3_ffprobe_path($xoopsModuleConfig['ffmpeg_path'] ?? '')) {
        $upform_pic = $TadUpFilesPic->upform(true, 'video_thumb', 1, true, '.jpg,.jpeg,.png,.gif,.webp');
    }
    $xoopsTpl->assign('upform_pic', $upform_pic);

    $SelectGroup = new \XoopsFormSelectGroup('', 'read_group', false, $read_group_arr, 5, true);
    $SelectGroup->setExtra("class='form-control'");
    $SelectGroup->addOption('', _MD_TADBOOK3_ALL_OPEN, false);
    $group_menu = $SelectGroup->render();

    $SelectGroup = new \XoopsFormSelectGroup('', 'video_group', false, $video_group_arr, 5, true);
    $SelectGroup->setExtra("class='form-control'");
    $SelectGroup->addOption('', _MD_TADBOOK3_ALL_OPEN, false);
    $video_group_menu = $SelectGroup->render();
    $xoopsTpl->assign('group_menu', $group_menu);
    $xoopsTpl->assign('video_group_menu', $video_group_menu);
    My97DatePicker::render();

    $TadDataCenter = new TadDataCenter('tad_book3');
    $TadDataCenter->set_col('video_tbdsn_date', $tbdsn);
    $xoopsTpl->assign('video_group_date', $TadDataCenter->getData());

    $TadDataCenter->set_col('read_tbdsn_date', $tbdsn);
    $xoopsTpl->assign('read_group_date', $TadDataCenter->getData());

}

//新增資料到tad_book3_docs中
function insert_tad_book3_docs()
{
    global $xoopsDB, $xoopsUser, $xoopsModuleConfig, $tad_book3_adm;
    tad_book3_check_token();
    $time = time();

    $title      = (string) ($_POST['title'] ?? '');
    $content    = (string) ($_POST['content'] ?? '');
    //非模組管理員儲存時先淨化 HTML，再做無障礙修正（順序相反會把修正加上的屬性濾掉）
    if (!$tad_book3_adm) {
        $content = Tools::purify($content);
    }
    $content    = AccessibilityFixer::of($content);
    $from_tbdsn = (int) ($_POST['from_tbdsn'] ?? 0);

    $category  = (int) ($_POST['category'] ?? 0);
    $page      = (int) ($_POST['page'] ?? 0);
    $paragraph = (int) ($_POST['paragraph'] ?? 0);
    $sort      = (int) ($_POST['sort'] ?? 0);
    $tbsn      = (int) ($_POST['tbsn'] ?? 0);

    $book = get_tad_book3($tbsn);
    if (!$tad_book3_adm && !chk_edit_power($book['author'] ?? '')) {
        redirect_header('index.php', 3, _MD_TADBOOK3_NEED_AUTHOR);
    }

    check_update_cpps_add($tbsn, $category, $page, $paragraph, $sort);

    $read_group_arr  = (array) ($_POST['read_group'] ?? ['']);
    $video_group_arr = (array) ($_POST['video_group'] ?? ['']);
    $read_group      = in_array('', $read_group_arr) ? '' : implode(',', array_map('intval', $read_group_arr));
    $video_group     = in_array('', $video_group_arr) ? '' : implode(',', array_map('intval', $video_group_arr));
    $enable          = '1' === (string) ($_POST['enable'] ?? '1') ? '1' : '0';

    $uid = $xoopsUser ? $xoopsUser->uid() : 0;
    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_book3_docs') . '` (`tbsn`,`category`,`page`,`paragraph`,`sort`,`title`,`content`,`add_date`,`last_modify_date`,`uid`,`count`,`enable`,`read_group`,`video_group`,`from_tbdsn`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
    Utility::query($sql, 'iiiiissssiisssi', [$tbsn, $category, $page, $paragraph, $sort, $title, $content, $time, $time, $uid, 0, $enable, $read_group, $video_group, $from_tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $tbdsn = $xoopsDB->getInsertId();
    update_view_date($tbdsn, (array) ($_POST['read_group_date'] ?? []), (array) ($_POST['video_group_date'] ?? []));

    tad_book3_upload_media($tbsn, $uid, $tbdsn, $title);
    return $tbdsn;
}

//更新tad_book3_docs某一筆資料
function update_tad_book3_docs($tbdsn = '')
{
    global $xoopsDB, $xoopsUser, $xoopsModuleConfig, $tad_book3_adm;
    tad_book3_check_token();
    $time = time();

    $title      = (string) ($_POST['title'] ?? '');
    $content    = (string) ($_POST['content'] ?? '');
    //非模組管理員儲存時先淨化 HTML，再做無障礙修正（順序相反會把修正加上的屬性濾掉）
    if (!$tad_book3_adm) {
        $content = Tools::purify($content);
    }
    $content    = AccessibilityFixer::of($content);
    $from_tbdsn = (int) ($_POST['from_tbdsn'] ?? 0);

    $category           = (int) ($_POST['category'] ?? 0);
    $page               = (int) ($_POST['page'] ?? 0);
    $paragraph          = (int) ($_POST['paragraph'] ?? 0);
    $sort               = (int) ($_POST['sort'] ?? 0);
    $tbsn               = (int) ($_POST['tbsn'] ?? 0);
    $update_child_power = (int) ($_POST['update_child_power'] ?? 0);

    //原書籍與目標書籍都須有編輯權限，避免把文章搬到他人書籍
    $doc       = get_tad_book3_docs($tbdsn);
    $old_book  = get_tad_book3($doc['tbsn'] ?? 0);
    $new_book  = get_tad_book3($tbsn);
    if (!$tad_book3_adm && (!chk_edit_power($old_book['author'] ?? '') || !chk_edit_power($new_book['author'] ?? ''))) {
        redirect_header('index.php', 3, _MD_TADBOOK3_NEED_AUTHOR);
    }

    check_update_cpps_add($tbsn, $category, $page, $paragraph, $sort, $tbdsn);
    $read_group_arr  = (array) ($_POST['read_group'] ?? ['']);
    $video_group_arr = (array) ($_POST['video_group'] ?? ['']);
    $read_group      = in_array('', $read_group_arr) ? '' : implode(',', array_map('intval', $read_group_arr));
    $video_group     = in_array('', $video_group_arr) ? '' : implode(',', array_map('intval', $video_group_arr));
    $enable          = '1' === (string) ($_POST['enable'] ?? '1') ? '1' : '0';

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `tbsn` = ?, `category` = ?, `page` = ?, `paragraph` = ?, `sort` = ?, `title` = ?, `content` = ?, `last_modify_date` = ?, `enable` = ?, `read_group` = ?, `video_group` = ?, `from_tbdsn` = ? WHERE `tbdsn` = ?';
    Utility::query($sql, 'iiiiissssssii', [$tbsn, $category, $page, $paragraph, $sort, $title, $content, $time, $enable, $read_group, $video_group, $from_tbdsn, $tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    // 修改子文件權限
    if ($update_child_power) {
        update_child_power($tbsn, $category, $page, $paragraph, $read_group, $video_group);
    }

    // 修改可觀看日期
    update_view_date($tbdsn, (array) ($_POST['read_group_date'] ?? []), (array) ($_POST['video_group_date'] ?? []));
    if ($update_child_power) {
        update_child_date($tbsn, $category, $page, $paragraph, (array) ($_POST['read_group_date'] ?? []), (array) ($_POST['video_group_date'] ?? []));
    }

    $uid           = $xoopsUser ? $xoopsUser->uid() : 0;
    tad_book3_upload_media($tbsn, $uid, $tbdsn, $title);

    return $tbdsn;
}

//檢查是否有相同的章節數，若有其他章節往後移動（插入之意）
function check_update_cpps_add($tbsn = 0, $category = 0, $page = 0, $paragraph = 0, $sort = 0, $tbdsn = 0)
{
    global $xoopsDB;
    $and_tbdsn = $tbdsn ? 'AND `tbdsn` != ?' : '';
    $sql       = 'SELECT `tbdsn` FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE `tbsn` = ? AND `category` = ? AND `page` = ? AND `paragraph` = ? AND `sort` = ? ' . $and_tbdsn;
    $params    = $tbdsn ? [$tbsn, $category, $page, $paragraph, $sort, $tbdsn] : [$tbsn, $category, $page, $paragraph, $sort];
    $types     = $tbdsn ? 'iiiiii' : 'iiiii'; // 根據 tbdsn 是否存在決定類型字串和參數数量
    $result    = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);

    list($tbdsn) = $xoopsDB->fetchRow($result);

    if (!empty($tbdsn)) {
        $updateField     = '';
        $whereConditions = ["`tbsn` = ?"];
        $params          = [$tbsn];

        if (!empty($category)) {
            if (!empty($page)) {
                if (!empty($paragraph)) {
                    $updateField       = '`sort` = `sort` + 1';
                    $whereConditions[] = "`category` = ? AND `page` = ? AND `paragraph` = ? AND `sort` >= ?";
                    $params            = array_merge($params, [$category, $page, $paragraph, $sort]);
                } else {
                    $updateField       = '`paragraph` = `paragraph` + 1';
                    $whereConditions[] = "`category` = ? AND `page` = ? AND `paragraph` >= ?";
                    $params            = array_merge($params, [$category, $page, $paragraph]);
                }
            } else {
                $updateField       = '`category` = `category` + 1';
                $whereConditions[] = "`category` >= ?";
                $params[]          = $category;
            }
        } else {
            $updateField       = '`page` = `page` + 1';
            $whereConditions[] = "`page` >= ?";
            $params[]          = $page;
        }

        if ($updateField) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '`
                    SET ' . $updateField . '
                    WHERE ' . implode(' AND ', $whereConditions);

            $result = Utility::query($sql, str_repeat('i', count($params)), $params) or Utility::web_error($sql, __FILE__, __LINE__);
        }
    }

}

//檢查底下的章節數，若有父編號要跟著變觀看起始日期
function update_child_date($tbsn, $category, $page, $paragraph, $read_group_date = [], $video_group_date = [])
{
    global $xoopsDB;
    $conditions = ["`tbsn` = ?"];
    $params     = [$tbsn];

    if (!empty($category)) {
        $conditions[] = "`category` = ?";
        $params[]     = $category;

        if (!empty($page)) {
            $conditions[] = "`page` = ?";
            $params[]     = $page;

            if (!empty($paragraph)) {
                $conditions[] = "`paragraph` = ?";
                $params[]     = $paragraph;
            }
        }
    }

    $sql    = 'SELECT `tbdsn` FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE ' . implode(' AND ', $conditions);
    $result = Utility::query($sql, str_repeat('i', count($params)), $params) or Utility::web_error($sql, __FILE__, __LINE__);

    while (list($tbdsn) = $xoopsDB->fetchRow($result)) {
        update_view_date($tbdsn, $read_group_date, $video_group_date);
    }

}

//更新觀看起始日期
function update_view_date($tbdsn, $read_group_date = [], $video_group_date = [])
{
    $TadDataCenter = new TadDataCenter('tad_book3');
    $TadDataCenter->set_col('read_tbdsn_date', $tbdsn);
    $read_group_date_arr = [];
    foreach ((array) $read_group_date as $gid => $read_start_date) {
        $read_group_date_arr[$gid] = [$read_start_date];
    }
    $TadDataCenter->saveCustomData($read_group_date_arr);

    $TadDataCenter->set_col('video_tbdsn_date', $tbdsn);
    $video_group_date_arr = [];
    foreach ((array) $video_group_date as $gid => $video_start_date) {
        $video_group_date_arr[$gid] = [$video_start_date];
    }
    $TadDataCenter->saveCustomData($video_group_date_arr);
}

//檢查底下的章節數，若有父編號要跟著變
function update_child_power($tbsn, $category, $page, $paragraph, $read_group, $video_group)
{
    global $xoopsDB;
    $conditions = ["`tbsn` = ?"];
    $params     = [$tbsn];

    if (!empty($category)) {
        $conditions[] = "`category` = ?";
        $params[]     = $category;

        if (!empty($page)) {
            $conditions[] = "`page` = ?";
            $params[]     = $page;

            if (!empty($paragraph)) {
                $conditions[] = "`paragraph` = ?";
                $params[]     = $paragraph;
            }
        }
    }

    $sql    = 'SELECT `tbdsn` FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE ' . implode(' AND ', $conditions);
    $result = Utility::query($sql, str_repeat('i', count($params)), $params) or Utility::web_error($sql, __FILE__, __LINE__);

    while (list($tbdsn) = $xoopsDB->fetchRow($result)) {
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `read_group` = ?, `video_group` = ? WHERE `tbdsn` = ?';
        Utility::query($sql, 'ssi', [$read_group, $video_group, $tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);
    }
}

//檢查底下的章節數，若有父編號要跟著變
function check_update_child($tbsn, $category, $page, $paragraph, $category_old, $page_old, $paragraph_old)
{
    global $xoopsDB;

    if ($category == $category_old && $page == $page_old && $paragraph != $paragraph_old) {
        // 2-5-4 改為 2-5-5（要把 2-5-4-1 改為 2-5-5-1）
        $sql    = 'SELECT `tbdsn` FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE `tbsn`=? AND `category`=? AND `page`=? AND `paragraph`=?';
        $result = Utility::query($sql, 'iiii', [$tbsn, $category, $page, $paragraph_old]) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($tbdsn) = $xoopsDB->fetchRow($result)) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `paragraph` =? WHERE `tbdsn` =?';
            Utility::query($sql, 'ii', [$paragraph, $tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

        }
    } elseif ($category == $category_old && $page != $page_old && $paragraph == $paragraph_old) {
        // 2-5-4 改為 2-6-4（要把 2-5-4-1 改為 2-6-4-1）
        $sql    = 'SELECT `tbdsn` FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE `tbsn`=? AND `category`=? AND `page`=?';
        $result = Utility::query($sql, 'iii', [$tbsn, $category, $page_old]) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($tbdsn) = $xoopsDB->fetchRow($result)) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `page` = ? WHERE `tbdsn` = ?';
            Utility::query($sql, 'ii', [$page, $tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

        }
    } elseif ($category != $category_old && $page == $page_old && $paragraph == $paragraph_old) {
        // 2-5-4 改為 3-5-4（要把 2-5-4-1 改為 3-5-4-1）
        $sql    = 'SELECT `tbdsn` FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE `tbsn`=? AND `category`=?';
        $result = Utility::query($sql, 'ii', [$tbsn, $category_old]) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($tbdsn) = $xoopsDB->fetchRow($result)) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `category` = ? WHERE `tbdsn` = ?';
            Utility::query($sql, 'ii', [$category, $tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

        }
    } elseif ($category != $category_old && $page != $page_old && $paragraph == $paragraph_old) {
        // 2-5-4 改為 3-6-4（要把 2-5-4-1 改為 3-5-4-1）
        $sql    = 'SELECT `tbdsn` FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE `tbsn`=? AND `category`=? AND `page`=?';
        $result = Utility::query($sql, 'iii', [$tbsn, $category_old, $page_old]) or Utility::web_error($sql, __FILE__, __LINE__);

        while (list($tbdsn) = $xoopsDB->fetchRow($result)) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `category` = ?, `page` = ? WHERE `tbdsn` = ?';
            Utility::query($sql, 'iii', [$category, $page, $tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

        }
    }
}

//上傳影片、字幕與截圖：模組層限定副檔名（TadUpFiles 再依副檔名檢查 MIME）
function tad_book3_upload_media($tbsn, $uid, $tbdsn, $title)
{
    global $xoopsModuleConfig;

    $TadUpFilesMp4 = new TadUpFiles('tad_book3', "/$tbsn/$uid");
    $TadUpFilesMp4->set_col('mp4', $tbdsn);
    $TadUpFilesMp4->upload_file('video', null, null, null, $title, true, true, 'file_name', 'mp4');

    //字幕須為 .vtt 且內容以 WEBVTT 開頭，否則不收
    if (tad_book3_valid_vtt_upload('video_vtt')) {
        $TadUpFilesVtt = new TadUpFiles('tad_book3', "/$tbsn/$uid");
        $TadUpFilesVtt->set_col('vtt', $tbdsn);
        $TadUpFilesVtt->upload_file('video_vtt', null, null, null, $title, true, true, 'file_name', 'vtt');
    }

    $ffmpeg_path  = (string) ($xoopsModuleConfig['ffmpeg_path'] ?? '');
    $ffprobe_path = tad_book3_ffprobe_path($ffmpeg_path);
    if ('' === $ffprobe_path) {
        $TadUpFilesPic = new TadUpFiles('tad_book3', "/$tbsn/$uid");
        $TadUpFilesPic->set_col('pic', $tbdsn);
        $TadUpFilesPic->upload_file('video_thumb', 1920, 480, null, $title, true, false, 'file_name', 'jpg;jpeg;png;gif;webp');
    } elseif ($mp4_path = $TadUpFilesMp4->get_pic_file('file', 'dir', '', true)) {
        //以 ffmpeg 擷取第 10 秒畫面當截圖，失敗時略過，不中斷存檔
        try {
            $ffmpeg = FFMpeg\FFMpeg::create([
                'ffmpeg.binaries'  => $ffmpeg_path,
                'ffprobe.binaries' => $ffprobe_path,
                'timeout'          => 3600,
                'ffmpeg.threads'   => 12,
            ]);
            $video = $ffmpeg->open($mp4_path);
            $video
                ->frame(FFMpeg\Coordinate\TimeCode::fromSeconds(10))
                ->save(XOOPS_ROOT_PATH . "/uploads/tad_book3/{$tbsn}/{$uid}/image/{$tbdsn}.jpg");
        } catch (\Throwable $e) {
            // 截圖失敗不影響文章儲存
        }
    }
}

//依作業系統找出 ffmpeg 同目錄的 ffprobe，找不到或不可執行時回傳空字串
function tad_book3_ffprobe_path($ffmpeg_path)
{
    $ffmpeg_path = (string) $ffmpeg_path;
    if ('' === $ffmpeg_path || !is_file($ffmpeg_path)) {
        return '';
    }
    $is_windows = 'Windows' === PHP_OS_FAMILY;
    $ffprobe    = dirname($ffmpeg_path) . '/ffprobe' . ($is_windows ? '.exe' : '');
    if (!is_file($ffprobe) || (!$is_windows && !is_executable($ffprobe))) {
        return '';
    }

    return $ffprobe;
}

//檢查字幕上傳：有上傳且每個檔案都是 .vtt、內容以 WEBVTT 開頭才回傳 true（沒有上傳回傳 false，不需處理）
function tad_book3_valid_vtt_upload($name)
{
    if (empty($_FILES[$name]['name'])) {
        return false;
    }
    $names = (array) $_FILES[$name]['name'];
    $tmps  = (array) $_FILES[$name]['tmp_name'];
    $has   = false;
    foreach ($names as $i => $file_name) {
        if ('' === (string) $file_name) {
            continue;
        }
        $tmp = (string) ($tmps[$i] ?? '');
        if ('vtt' !== strtolower(pathinfo((string) $file_name, PATHINFO_EXTENSION)) || '' === $tmp || !is_uploaded_file($tmp)) {
            return false;
        }
        $head = (string) file_get_contents($tmp, false, null, 0, 16);
        if (0 !== strpos(ltrim($head, "\xEF\xBB\xBF"), 'WEBVTT')) {
            return false;
        }
        $has = true;
    }

    return $has;
}
