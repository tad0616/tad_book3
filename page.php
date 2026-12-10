<?php
use Xmf\Request;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tadtools\VideoJs;
use XoopsModules\Tad_book3\Tools;

/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tadbook3_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op    = Request::getString('op');
$tbsn  = Request::getInt('tbsn');
$tbdsn = Request::getInt('tbdsn');

switch ($op) {
    case 'check_passwd':
        check_passwd($tbsn);
        break;

    case 'view_log':
        view_log($tbsn);
        break;

    default:
        view_page($tbdsn);
        $op = 'view_page';
        break;
}

/*-----------秀出結果區--------------*/

$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign("tad_book3_adm", $tad_book3_adm);
$xoopsTpl->assign("now_op", $op);
$xoTheme->addStylesheet('modules/tad_book3/css/reset.css?v=' . filemtime(__DIR__ . '/css/reset.css'));
$xoTheme->addStylesheet('modules/tad_book3/css/module.css?v=' . filemtime(__DIR__ . '/css/module.css'));
$xoTheme->addStylesheet('modules/tad_book3/css/ui.css?v=' . filemtime(__DIR__ . '/css/ui.css'));
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

//觀看某一頁
function view_page($tbdsn = '')
{
    global $xoopsModuleConfig, $xoopsTpl, $xoopsUser;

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
    if (empty($book)) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    }
    add_counter($tbdsn);

    if ($enable != 1 && !chk_edit_power($book['author'])) {
        redirect_header("index.php?op=list_docs&tbsn=$tbsn#doc{$tbdsn}", 3, _MD_TADBOOK3_CANT_READ);
    }
    if (!Tools::chk_power($book['read_group'], $read_group)) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    } else {
        $now      = time();
        $start_ts = Tools::get_start_ts($tbdsn, 'read', $read_group);
        if ($start_ts && $start_ts > $now) {
            $start_time = date('Y-m-d H:i:s', $start_ts);
            redirect_header('index.php', 3, sprintf(_MD_TADBOOK3_READ_DATE, $start_time));
        }
    }

    $needpasswd = tad_book3_passwd_ok($tbsn, $book['passwd']) ? 0 : 1;
    //尚未通過書籍密碼時，內文不得進入模板或 og:description，也不載入影片
    if ($needpasswd) {
        $content = '';
    }

    $doc_select = doc_select($tbsn, $tbdsn);
    $near_docs  = near_docs($tbsn, $tbdsn);
    $prev       = explode(';', $near_docs['prev'], 2);
    $next       = explode(';', $near_docs['next'], 2);

    $p = (empty($prev[1])) ? '' : "<a href='page.php?tbsn={$tbsn}&tbdsn=" . (int) $prev[0] . "' style='text-decoration: none;'><img src='images/arrow_left.png' alt='' aria-hidden='true'>" . htmlspecialchars($prev[1], ENT_QUOTES, 'UTF-8') . '</a>';
    $n = (empty($next[1])) ? '' : "<a href='page.php?tbsn={$tbsn}&tbdsn=" . (int) $next[0] . "' style='text-decoration: none;'>" . htmlspecialchars($next[1], ENT_QUOTES, 'UTF-8') . "<img src='images/arrow_right.png' alt='' aria-hidden='true'></a>";

    $doc_sort = Tools::mk_category($category, $page, $paragraph, $sort);

    //高亮度語法
    Utility::prism();

    $xoopsTpl->assign('tbsn', $tbsn);
    $xoopsTpl->assign('book_title', $book['title']);
    $xoopsTpl->assign('doc_sort_main', $doc_sort['main']);
    $xoopsTpl->assign('title', $title);
    $xoopsTpl->assign('doc_sort_level', $doc_sort['level']);
    $xoopsTpl->assign('content', $content);
    $xoopsTpl->assign('p', $p);
    $xoopsTpl->assign('n', $n);
    $xoopsTpl->assign('doc_select', $doc_select);
    $xoopsTpl->assign('push_url', Utility::push_url());
    $xoopsTpl->assign('tbdsn', $tbdsn);
    $xoopsTpl->assign('token', $GLOBALS['xoopsSecurity']->getTokenHTML());
    $xoopsTpl->assign('needpasswd', $needpasswd);
    $xoopsTpl->assign('view_video', Tools::chk_power($book['video_group'], $video_group));
    $video_start_ts = Tools::get_start_ts($tbdsn, 'video', $video_group);
    $xoopsTpl->assign('view_video_ts', $video_start_ts);
    $xoopsTpl->assign('view_video_date', date('Y-m-d H:i:s', $video_start_ts));
    $xoopsTpl->assign('now', time());
    $xoopsTpl->assign('video_group_txt', Utility::txt_to_group_name($book['video_group'], '', _MD_TADBOOK3_AND_SYMBOL));
    $xoopsTpl->assign('use_social_tools', $xoopsModuleConfig['use_social_tools']);

    //佈景直接輸出這三個變數（<title>、og 標籤），須先跳脫
    $xoopsTpl->assign('fb_title', htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8'));
    $xoopsTpl->assign('fb_description', htmlspecialchars(mb_substr(strip_tags((string) $content), 0, 150), ENT_QUOTES, 'UTF-8', false));
    $xoopsTpl->assign('xoops_pagetitle', htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8'));

    $now_uid = $xoopsUser ? $xoopsUser->uid() : 0;
    $xoopsTpl->assign('now_uid', $now_uid);

    $TadUpFilesMp4 = new TadUpFiles("tad_book3", "/$tbsn/$uid");
    $TadUpFilesMp4->set_col('mp4', $tbdsn);
    $mp4_path = $TadUpFilesMp4->get_pic_file('file', 'url', '', true);
    if ($mp4_path && !$needpasswd) {
        $TadUpFilesPic = new TadUpFiles("tad_book3", "/$tbsn/$uid");
        $TadUpFilesPic->set_col('pic', $tbdsn);
        $video_thumb = $TadUpFilesPic->get_pic_file('images', 'url');

        if (empty($video_thumb)) {
            $video_thumb = XOOPS_URL . "/uploads/tad_book3/{$tbsn}/{$uid}/image/{$tbdsn}.jpg";
        }
        $xoopsTpl->assign('video_thumb', $video_thumb);
        $VideoJs = new VideoJs('tad_book3_video', $mp4_path, $video_thumb, '', false, false);

        // 找出字幕
        $TadUpFilesVtt = new TadUpFiles("tad_book3", "/$tbsn/$uid");
        $TadUpFilesVtt->set_col('vtt', $tbdsn);
        $video_vtt = $TadUpFilesVtt->get_pic_file('file', 'url', '', true);

        if ($video_vtt) {
            $VideoJs->set_var('vtt', $video_vtt);
        }
        $length['col_name'] = $tbsn;
        $length['col_sn']   = $tbdsn;
        $log['col_name']    = $now_uid;
        $log['col_sn']      = $tbdsn;

        $start_from = get_video_start($tbdsn);
        $VideoJs->set_var('start', $start_from);
        $player = $VideoJs->render('tad_book3', XOOPS_URL . "/modules/tad_book3/ajax_file.php", $length, $log);
    } else {
        $player = '';
    }
    $xoopsTpl->assign('player', $player);

}

//更新頁面計數器
function add_counter($tbdsn = '')
{
    global $xoopsDB;
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3_docs') . '` SET `count` = `count`+1 WHERE `tbdsn` = ?';
    Utility::query($sql, 'i', [$tbdsn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//觀看紀錄
function view_log($tbsn = '')
{
    global $xoopsTpl, $tad_book3_adm;

    $book = get_tad_book3($tbsn);
    if (empty($book) || (!$tad_book3_adm && !chk_edit_power($book['author'] ?? ''))) {
        redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
    }
    $xoopsTpl->assign('book', $book);

    // 找出可閱讀群組及使用者
    $logs = [];
    if ($book['video_group']) {
        $video_group_arr = explode(',', $book['video_group']);
        $member_handler  = xoops_gethandler('member');
        $group_handler   = xoops_getHandler('group');
        $group_users     = $logs     = [];
        foreach ($video_group_arr as $group_id) {
            $group = $group_handler->get($group_id);
            if (!$group) {
                continue;
            }
            $group_name = $group->name('n');
            $users_uid  = $member_handler->getUsersByGroup($group_id);
            foreach ($users_uid as $uid) {
                $user = $member_handler->getUser($uid);
                $group_users[$group_name][$uid]['name'] = $user ? $user->name('n') : '';
                $group_users[$group_name][$uid]['log']  = $logs[$group_name][$uid]  = get_user_logs($tbsn, $uid);
            }

        }
    } else {
        $group_users = [];
    }

    $xoopsTpl->assign('group_users', $group_users);

    // 紀錄哪個單元被誰讀過
    $tbdsn_log = $uids_times = [];
    foreach ($logs as $group_name => $group_uids) {
        foreach ($group_uids as $uid => $log) {
            foreach ($log as $tbdsn => $time) {
                $tbdsn_log[$tbdsn][$group_name][$uid] = $time;
                $uids_times[$uid] = ($uids_times[$uid] ?? 0) + (int) $time;
            }
        }
    }

    // 找出所本書所有單元
    $category_log                         = [];
    list($docs, $total_time, $total_view) = get_docs($tbsn);

    $xoopsTpl->assign('docs', $docs);
    $level = $count1 = $count2 = [];
    foreach ($docs as $doc) {
        $tbdsn                                      = $doc['tbdsn'];
        $category                                   = $doc['category'];
        $page                                       = $doc['page'];
        $paragraph                                  = $doc['paragraph'];
        $sort                                       = $doc['sort'];
        $level[$category][$page][$paragraph][$sort] = $doc;

        if (!Tools::chk_power($book['read_group'], $doc['read_group'])) {
            // redirect_header('index.php', 3, _MD_TADBOOK3_CANT_READ);
            continue;
        } else {
            $now      = time();
            $start_ts = Tools::get_start_ts($tbdsn, 'read', $doc['read_group']);
            if ($start_ts && $start_ts > $now) {
                $start_time = date('Y-m-d H:i:s', $start_ts);
                // redirect_header('index.php', 3, sprintf(_MD_TADBOOK3_READ_DATE, $start_time));
                continue;
            }
        }

        if (!empty($tbdsn_log[$tbdsn])) {
            foreach ($tbdsn_log[$tbdsn] as $group_name => $group_uids) {
                foreach ($group_uids as $uid => $time) {
                    $category_log[$group_name][$category][$uid] = $time;
                }
            }
        }

        $count1[$category]        = ($count1[$category] ?? 0) + 1;
        $count2[$category][$page] = ($count2[$category][$page] ?? 0) + 1;
    }

    //每個群組、每一章都要有陣列，避免模板 count() 收到 null（PHP 8 會拋出 TypeError）
    foreach (array_keys($group_users) as $group_name) {
        foreach (array_keys($level) as $category) {
            $category_log[$group_name][$category] = $category_log[$group_name][$category] ?? [];
        }
    }

    rsort($uids_times);

    $xoopsTpl->assign('level', $level);
    $xoopsTpl->assign('count1', $count1);
    $xoopsTpl->assign('count2', $count2);
    $xoopsTpl->assign('category_log', $category_log);

}
