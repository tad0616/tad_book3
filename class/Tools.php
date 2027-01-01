<?php
namespace XoopsModules\Tad_book3;

use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Utility;

/**
 * Class Update
 */
class Tools
{
    /**
     * 富文本儲存前淨化（非模組管理員的共同編輯者使用）
     * XOOPS 2.7.x 用 HTMLPurifier（放行 YouTube／Vimeo 嵌入、class 與常用 style）；
     * 找不到 HTMLPurifier（如 2.5.x）時改用 Xmf\FilterInput 白名單，會移除 iframe 與 style。
     */
    public static function purify($html = '')
    {
        static $purifier = null;
        $html = (string) $html;
        if ('' === $html) {
            return '';
        }

        if (null === $purifier) {
            if (!class_exists('HTMLPurifier')) {
                foreach ([
                    XOOPS_TRUST_PATH . '/vendor/ezyang/htmlpurifier/library/HTMLPurifier.auto.php',
                    XOOPS_TRUST_PATH . '/modules/protector/library/HTMLPurifier.auto.php',
                ] as $file) {
                    if (is_file($file)) {
                        require_once $file;
                        break;
                    }
                }
            }
            if (class_exists('HTMLPurifier')) {
                $config = \HTMLPurifier_Config::createDefault();
                $config->set('Core.Encoding', 'UTF-8');
                $config->set('Cache.DefinitionImpl', null);
                $config->set('Attr.AllowedFrameTargets', ['_blank']);
                $config->set('Attr.EnableID', true);
                $config->set('HTML.SafeIframe', true);
                $config->set('URI.SafeIframeRegexp', '%^(https?:)?//(www\.youtube(-nocookie)?\.com/embed/|player\.vimeo\.com/video/)%');
                $purifier = new \HTMLPurifier($config);
            } else {
                $purifier = false;
            }
        }

        if ($purifier) {
            return $purifier->purify($html);
        }

        if (class_exists('\Xmf\FilterInput')) {
            $tags = ['p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'span', 'div', 'a', 'img', 'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code', 'table', 'caption', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td'];
            $attrs = ['href', 'src', 'alt', 'title', 'class', 'target', 'rel', 'width', 'height', 'colspan', 'rowspan', 'scope', 'id'];

            return \Xmf\FilterInput::getInstance($tags, $attrs, 0, 0, 1)->process($html);
        }

        // 兩者都沒有時全部跳脫，寧可顯示原始碼也不存入未過濾的 HTML
        return htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
    }


    //判斷本文是否允許該用戶之所屬群組觀看
    public static function chk_power($book_enable_group = '', $page_enable_group = '')
    {
        global $xoopsUser;

        // 如果兩個群組都為空，直接返回 true
        if (empty($book_enable_group) && empty($page_enable_group)) {
            return true;
        }

        // 獲取用戶群組，如果用戶未登錄則為空數組
        $userGroups = $xoopsUser ? $xoopsUser->getGroups() : [];

        // 如果用戶沒有群組，直接返回 false
        if (empty($userGroups)) {
            return false;
        }

        // 將字符串轉換為數組，並過濾掉空值
        $bookGroups = array_filter(explode(',', $book_enable_group));
        $pageGroups = array_filter(explode(',', $page_enable_group));

        // 檢查用戶是否在允許的群組中
        $inBookGroup = empty($bookGroups) || array_intersect($userGroups, $bookGroups);
        $inPageGroup = empty($pageGroups) || array_intersect($userGroups, $pageGroups);

        // 同時滿足兩個條件才返回 true
        return $inBookGroup && $inPageGroup;
    }

    /**
     * 目前使用者是否可閱讀指定文章（引用文章儲存與顯示共用，純判斷不查資料庫）
     *
     * 規則比照 page.php view_page()：文章未啟用時僅共同編輯者／模組管理員可看，
     * 書籍與文章的閱讀群組須同時符合，未到群組可觀看起始日期不可看，
     * 書籍有密碼時須已通過密碼檢查。
     *
     * @param array $doc       文章資料（enable、read_group）
     * @param array $book      來源書籍資料（read_group）
     * @param array $user_groups 目前使用者的群組編號
     * @param bool  $is_editor 是否為來源書籍共同編輯者或模組管理員
     * @param bool  $passwd_ok 是否已通過來源書籍密碼檢查（無密碼為 true）
     * @param int   $start_ts  群組可觀看起始時間（0 表示無限制）
     * @param int   $now       目前時間（0 表示以 time() 取得）
     */
    public static function can_read_doc($doc, $book, $user_groups, $is_editor, $passwd_ok, $start_ts = 0, $now = 0)
    {
        if (empty($doc) || empty($book) || !is_array($doc) || !is_array($book)) {
            return false;
        }

        if ('1' != ($doc['enable'] ?? '') && !$is_editor) {
            return false;
        }

        $book_groups = array_filter(explode(',', (string) ($book['read_group'] ?? '')));
        $doc_groups  = array_filter(explode(',', (string) ($doc['read_group'] ?? '')));
        if (!empty($book_groups) || !empty($doc_groups)) {
            $user_groups = array_map('intval', (array) $user_groups);
            if (empty($user_groups)) {
                return false;
            }
            $in_book_group = empty($book_groups) || array_intersect($user_groups, array_map('intval', $book_groups));
            $in_doc_group  = empty($doc_groups) || array_intersect($user_groups, array_map('intval', $doc_groups));
            if (!$in_book_group || !$in_doc_group) {
                return false;
            }
        }

        $now = $now > 0 ? (int) $now : time();
        if ((int) $start_ts > $now) {
            return false;
        }

        return (bool) $passwd_ok;
    }

    public static function get_start_ts($tbdsn = '', $type = 'read', $ok_group = '')
    {
        global $xoopsUser;

        $TadDataCenter = new TadDataCenter('tad_book3');
        if ($type == 'video') {
            $TadDataCenter->set_col('video_tbdsn_date', $tbdsn);
        } else {
            $TadDataCenter->set_col('read_tbdsn_date', $tbdsn);
        }
        $start_date_arr = $TadDataCenter->getData();

        //取得目前使用者的所屬群組
        if ($xoopsUser) {
            $User_Groups = $xoopsUser->getGroups();
        } else {
            $User_Groups = [];
        }

        $ok_group_arr = explode(',', $ok_group);
        $start_time = 0;
        $view = false;
        foreach ($User_Groups as $gid) {
            if (in_array($gid, $ok_group_arr) && isset($start_date_arr[$gid])) {
                $view = true;
                $new_start_time = strtotime($start_date_arr[$gid][0]);
                if ($start_time == 0 || $new_start_time < $start_time) {
                    $start_time = $new_start_time;
                }
            }
        }

        if ($view) {
            return $start_time;
        } else {
            return false;
        }
    }

//更新書籍計數器
    public static function add_book_counter($tbsn = '')
    {
        global $xoopsDB;
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_book3') . '` SET `counter` = `counter`+1 WHERE `tbsn` = ?';
        Utility::query($sql, 'i', [$tbsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    }

//取得所有分類
    public static function all_cate()
    {
        global $xoopsDB;
        $sql = 'SELECT `tbcsn`, `title` FROM `' . $xoopsDB->prefix('tad_book3_cate') . '` ORDER BY `sort`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $main = [];
        while (list($tbcsn, $title) = $xoopsDB->fetchRow($result)) {
            $main[$tbcsn] = $title;
        }

        return $main;
    }

//章節格式化
    public static function mk_category($category = '', $page = '', $paragraph = '', $sort = '')
    {
        if (!empty($sort)) {
            $main = "{$category}-{$page}-{$paragraph}-{$sort}";
            $ttid = "{$category}0{$page}0{$paragraph}0{$sort}";
            $parent = "{$category}0{$page}0{$paragraph}";
            $level = 4;
        } elseif (!empty($paragraph)) {
            $main = "{$category}-{$page}-{$paragraph}";
            $ttid = "{$category}0{$page}0{$paragraph}";
            $parent = "{$category}0{$page}";
            $level = 3;
        } elseif (!empty($page)) {
            $main = "{$category}-{$page}";
            $ttid = "{$category}0{$page}";
            $parent = "{$category}";
            $level = 2;
        } elseif (!empty($category)) {
            $main = "{$category}.";
            $ttid = "{$category}";
            $parent = '';
            $level = 1;
        } else {
            $main = '';
            $ttid = '';
            $level = 0;
            $parent = '';
        }
        $all['main'] = $main;
        $all['level'] = $level;
        $all['ttid'] = $ttid;
        $all['parent'] = $parent;

        return $all;
    }

//檢查有無底下文章（回傳同一章／節／段底下其他文章數）
    //每本書只查詢一次章節編號並在記憶體計數，避免目錄每篇文章各查一次（N+1）
    public static function have_sub($tbsn = 0, $category = 0, $page = 0, $paragraph = 0, $sort = 0)
    {
        if (!empty($sort)) {
            return 0;
        }

        $map = self::sub_count_map((int) $tbsn);
        $key = self::sub_count_key($category, $page, $paragraph);

        return ($map[$key] ?? 0) - 1;
    }

    //建立某書各章節組合的文章數（未指定的層級以 * 表示，與原本「該層為 0 時不篩選」相同）
    private static function sub_count_map(int $tbsn): array
    {
        global $xoopsDB;
        static $maps = [];
        if (isset($maps[$tbsn])) {
            return $maps[$tbsn];
        }

        $sql = 'SELECT `category`, `page`, `paragraph` FROM `' . $xoopsDB->prefix('tad_book3_docs') . '` WHERE `tbsn` = ?';
        $result = Utility::query($sql, 'i', [$tbsn]) or Utility::web_error($sql, __FILE__, __LINE__);

        $map = [];
        while (list($category, $page, $paragraph) = $xoopsDB->fetchRow($result)) {
            // 每篇文章計入它符合的各種組合；某層本身為 0 時兩種寫法相同，以鍵去重避免重複計數
            $keys = [];
            foreach ([(int) $category, 0] as $c) {
                foreach ([(int) $page, 0] as $p) {
                    foreach ([(int) $paragraph, 0] as $q) {
                        $keys[self::sub_count_key($c, $p, $q)] = true;
                    }
                }
            }
            foreach (array_keys($keys) as $key) {
                $map[$key] = ($map[$key] ?? 0) + 1;
            }
        }

        return $maps[$tbsn] = $map;
    }

    private static function sub_count_key($category, $page, $paragraph): string
    {
        return ($category ? (int) $category : '*') . '|' . ($page ? (int) $page : '*') . '|' . ($paragraph ? (int) $paragraph : '*');
    }

    //book陰影
    public static function book_shadow($books = [])
    {
        global $xoopsUser, $tad_book3_adm;

        $uid = $xoopsUser ? $xoopsUser->uid() : 0;

        $authors = explode(',', $books['author']);
        $tool = ((!empty($uid) && in_array($uid, $authors)) || $tad_book3_adm) ? true : false;
        $books['tool'] = $tool;

        $pic = (empty($books['pic_name'])) ? XOOPS_URL . '/modules/tad_book3/images/blank.png' : XOOPS_URL . "/uploads/tad_book3/{$books['pic_name']}";
        $books['pic'] = $pic;

        $pic_fb = (empty($books['pic_name'])) ? XOOPS_URL . '/modules/tad_book3/images/blank.png' : XOOPS_URL . "/uploads/tad_book3/fb_{$books['pic_name']}";
        $books['pic_fb'] = $pic_fb;

        $books['description'] = isset($books['description']) ? strip_tags((string) $books['description']) : '';

        return $books;
    }

}
