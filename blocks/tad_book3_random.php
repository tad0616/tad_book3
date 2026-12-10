<?php
use XoopsModules\Tadtools\Utility;
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
use XoopsModules\Tad_book3\Tools;
if (!class_exists('XoopsModules\Tad_book3\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_book3/preloads/autoloader.php';
}

//區塊主函式 (會隨機出現書的封面)
function tad_book3_random($options)
{
    global $xoopsDB, $xoTheme;
    $block = [];

    $options = array_pad((array) $options, 2, '');
    $limit = max(1, (int) ($options[0] ?: 5));

    //先只取判斷權限所需的欄位，在 PHP 端過濾後隨機挑選，避免 ORDER BY RAND() 對整張表排序
    $sql = 'SELECT `tbsn`, `read_group`, `passwd` FROM `' . $xoopsDB->prefix('tad_book3') . '` WHERE `enable`=1';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
    $ok_tbsn = [];
    while (list($tbsn, $read_group, $passwd) = $xoopsDB->fetchRow($result)) {
        if (empty($passwd) && Tools::chk_power($read_group ?? '')) {
            $ok_tbsn[] = (int) $tbsn;
        }
    }
    if (empty($ok_tbsn)) {
        return $block;
    }
    shuffle($ok_tbsn);
    $ok_tbsn = array_slice($ok_tbsn, 0, $limit);

    $sql = 'SELECT `tbsn`, `title`, `counter`, `pic_name` FROM `' . $xoopsDB->prefix('tad_book3') . '` WHERE `tbsn` IN (' . implode(',', array_fill(0, count($ok_tbsn), '?')) . ')';
    $result = Utility::query($sql, str_repeat('i', count($ok_tbsn)), $ok_tbsn) or Utility::web_error($sql, __FILE__, __LINE__);
    $rows = [];
    while (list($tbsn, $title, $counter, $pic_name) = $xoopsDB->fetchRow($result)) {
        $rows[(int) $tbsn] = [$tbsn, $title, $counter, $pic_name];
    }

    $i = 0;
    //依隨機順序輸出
    foreach ($ok_tbsn as $sn) {
        if (!isset($rows[$sn])) {
            continue;
        }
        [$tbsn, $title, $counter, $pic_name] = $rows[$sn];

        $pic = (empty($pic_name)) ? XOOPS_URL . '/modules/tad_book3/images/blank.png' : XOOPS_URL . "/uploads/tad_book3/{$pic_name}";

        $block[$i]['tbsn'] = $tbsn;
        $block[$i]['show_title'] = $options[1];
        $block[$i]['counter'] = $counter;
        $block[$i]['pic'] = $pic;
        $block[$i]['title'] = $title;
        $i++;
    }
    $xoTheme->addStylesheet('modules/tad_book3/css/module.css');
    return $block;
}

//區塊編輯函式
function tad_book3_random_edit($options)
{
    $options = array_pad((array) $options, 2, '');
    $chked1_0 = ('1' == $options[1]) ? 'checked' : '';
    $chked1_1 = ('0' == $options[1]) ? 'checked' : '';

    $form = "
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TADBOOK3_TAD_BOOK3_RANDOM_EDIT_BITEM0 . "</label>
            <div class='my-content'>
                <input type='text' class='my-input' name='options[0]' value='{$options[0]}' size=6>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TADBOOK3_TAD_BOOK3_RANDOM_EDIT_BITEM1 . "</label>
            <div class='my-content'>
                <INPUT type='radio' $chked1_0 name='options[1]' value='1'>" . _YES . "
                <INPUT type='radio' $chked1_1 name='options[1]' value='0'>" . _NO . '
            </div>
        </li>
    </ol>';

    return $form;
}
