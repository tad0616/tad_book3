<?php
use XoopsModules\Tad_book3\Tools;

function tadbook3_search($queryarray, $andor, $limit, $offset, $userid)
{
    global $xoopsDB;
    if (!class_exists('XoopsModules\Tad_book3\Tools')) {
        require XOOPS_ROOT_PATH . '/modules/tad_book3/preloads/autoloader.php';
    }
    if (!class_exists('XoopsModules\Tadtools\Utility')) {
        require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
    }

    $andor = 'OR' === strtoupper((string) $andor) ? 'OR' : 'AND';
    $terms = [];
    if (is_array($queryarray)) {
        foreach ($queryarray as $v) {
            $terms[] = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $v) . '%';
        }
    }

    $sql = 'SELECT a.tbsn, a.tbdsn, a.title, a.last_modify_date, a.uid, a.read_group AS doc_read_group, b.read_group AS book_read_group, b.passwd, b.enable AS book_enable FROM ' . $xoopsDB->prefix('tad_book3_docs') . ' AS a LEFT JOIN ' . $xoopsDB->prefix('tad_book3') . " AS b ON a.tbsn = b.tbsn WHERE a.enable='1' AND b.enable='1'";
    $params = [];
    $types = '';
    if (0 != $userid) {
        $sql .= ' AND a.uid=?';
        $params[] = (int) $userid;
        $types .= 'i';
    }
    if ($terms) {
        $conditions = [];
        foreach ($terms as $term) {
            $conditions[] = '(a.title LIKE ? OR a.content LIKE ?)';
            $params[] = $term;
            $params[] = $term;
            $types .= 'ss';
        }
        $sql .= ' AND (' . implode(" $andor ", $conditions) . ')';
    }
    $sql .= ' ORDER BY a.last_modify_date DESC';
    $result = $params ? \XoopsModules\Tadtools\Utility::query($sql, $types, $params) : \XoopsModules\Tadtools\Utility::query($sql);

    $ret = [];
    $skipped = 0;
    while (false !== ($myrow = $xoopsDB->fetchArray($result))) {
        //不揭露無閱讀權限或有密碼保護的書籍內容
        if (!empty($myrow['passwd']) || !Tools::chk_power($myrow['book_read_group'] ?? '', $myrow['doc_read_group'] ?? '')) {
            continue;
        }
        //群組可閱讀起始日期未到的文章也不列出
        $start_ts = Tools::get_start_ts($myrow['tbdsn'], 'read', $myrow['doc_read_group'] ?? '');
        if ($start_ts && $start_ts > time()) {
            continue;
        }
        if ($skipped < (int) $offset) {
            $skipped++;
            continue;
        }
        if (count($ret) >= (int) $limit) {
            break;
        }
        $ret[] = [
            'image' => 'images/copy.png',
            'link' => 'page.php?tbsn=' . (int) $myrow['tbsn'] . '&tbdsn=' . (int) $myrow['tbdsn'],
            'title' => $myrow['title'],
            'time' => xoops_getUserTimestamp($myrow['last_modify_date']),
            'uid' => $myrow['uid'],
        ];
    }

    return $ret;
}
