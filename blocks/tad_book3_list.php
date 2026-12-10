<?php
use XoopsModules\Tadtools\Utility;
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
use XoopsModules\Tad_book3\Tools;
if (!class_exists('XoopsModules\Tad_book3\Tools')) {
    require XOOPS_ROOT_PATH . '/modules/tad_book3/preloads/autoloader.php';
}

//區塊主函式 (把所有的書以文字列出)
function tad_book3_list($options)
{
    global $xoopsDB, $xoTheme;
    $xoTheme->addStylesheet('modules/tadtools/css/vertical_menu.css');

    $options = array_pad((array) $options, 6, '');
    if (empty($options[0])) {
        $options[0] = '5';
    }
    $order_by = in_array($options[1], ['counter', 'create_date', 'title', 'sort'], true) ? $options[1] : 'create_date';
    $order_dir = 'desc' === strtolower((string) $options[2]) ? 'DESC' : 'ASC';
    if ('' == $options[3]) {
        $options[3] = '1';
    }

    $cate_ids = array_filter(array_map('intval', explode(',', (string) $options[4])));
    $i = 0;
    $and_tbcsn = '';
    $params = [1];
    $types = 'i';
    if ($cate_ids) {
        $and_tbcsn = ' AND `tbcsn` IN(' . implode(',', array_fill(0, count($cate_ids), '?')) . ')';
        $params = array_merge($params, $cate_ids);
        $types .= str_repeat('i', count($cate_ids));
    }
    $sql = 'SELECT `tbsn`, `title`, `counter`, `pic_name`, `read_group` FROM `' . $xoopsDB->prefix('tad_book3') . '` WHERE `enable`=? ' . $and_tbcsn . " ORDER BY `{$order_by}` {$order_dir} LIMIT 0, ?";
    $params[] = (int) $options[0];
    $types .= 'i';

    $result = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);

    $block = [];
    while (list($tbsn, $title, $counter, $pic_name, $read_group) = $xoopsDB->fetchRow($result)) {
        if (!Tools::chk_power($read_group ?? '')) {
            continue;
        }
        $block[$i]['tbsn'] = $tbsn;
        $block[$i]['title'] = $title;
        $block[$i]['counter'] = $counter;
        $block[$i]['show_counter'] = $options[3];
        $block[$i]['pic'] = (empty($pic_name)) ? XOOPS_URL . '/modules/tad_book3/images/blank.png' : XOOPS_URL . "/uploads/tad_book3/{$pic_name}";
        $i++;
    }
    $data['books'] = isset($block) ? $block : '';
    $data['show_pic'] = isset($options[5]) ? $options[5] : '';
    $xoTheme->addStylesheet('modules/tad_book3/css/module.css');
    return $data;
}

//區塊編輯函式
function tad_book3_list_edit($options)
{
    $options = array_pad((array) $options, 6, '');
    $seled1_0 = ('counter' === $options[1]) ? 'selected' : '';
    $seled1_1 = ('create_date' === $options[1]) ? 'selected' : '';
    $seled1_2 = ('title' === $options[1]) ? 'selected' : '';
    $seled1_3 = ('sort' === $options[1]) ? 'selected' : '';

    $chked2_0 = ('' == $options[2]) ? 'checked' : '';
    $chked2_1 = ('desc' === $options[2]) ? 'checked' : '';

    $chked3_0 = ('0' == $options[3]) ? 'checked' : '';
    $chked3_1 = ('0' != $options[3]) ? 'checked' : '';

    $options4_1 = ('1' == $options[4]) ? 'checked' : '';
    $options4_0 = ('0' == $options[4]) ? 'checked' : '';
    $option = block_book_cate($options[4]);

    $chked5_0 = ('0' == $options[5]) ? 'checked' : '';
    $chked5_1 = ('0' != $options[5]) ? 'checked' : '';

    $form = "
    {$option['js']}
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TADBOOK3_TAD_BOOK3_LIST_EDIT_BITEM0 . "</label>
            <div class='my-content'>
                <input type='text' class='my-input' name='options[0]' value='{$options[0]}' size=6>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TADBOOK3_TAD_BOOK3_LIST_EDIT_BITEM1 . "</label>
            <div class='my-content'>
                <select name='options[1]' class='my-input'>
                    <option $seled1_0 value='counter'>" . _MB_TADBOOK3_COUNTER . "</option>
                    <option $seled1_1 value='create_date'>" . _MB_TADBOOK3_POST_DATE . "</option>
                    <option $seled1_2 value='title'>" . _MB_TADBOOK3_TITLE . "</option>
                    <option $seled1_3 value='sort'>" . _MB_TADBOOK3_SORT . "</option>
                </select>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TADBOOK3_TAD_BOOK3_LIST_EDIT_BITEM2 . "</label>
            <div class='my-content'>
                <input type='radio' $chked2_0 name='options[2]' value=''>" . _MB_TADBOOK3_ASC . "
                <input type='radio' $chked2_1 name='options[2]' value='desc'>" . _MB_TADBOOK3_DESC . "
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TADBOOK3_TAD_BOOK3_SHOW_COUNT . "</label>
            <div class='my-content'>
                <input type='radio' $chked3_1 name='options[3]' value='1'>" . _YES . "
                <input type='radio' $chked3_0 name='options[3]' value='0'>" . _NO . "
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TADBOOK3_SHOW_CATE . "</label>
            <div class='my-content'>
                {$option['form']}
                <input type='hidden' name='options[4]' id='bb' value='{$options[4]}'>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TADBOOK3_SHOW_PIC . "</label>
            <div class='my-content'>
                <input type='radio' $chked5_1 name='options[5]' value='1'>" . _YES . "
                <input type='radio' $chked5_0 name='options[5]' value='0'>" . _NO . '
            </div>
        </li>
    </ol>';

    return $form;
}

//取得所有類別標題
if (!function_exists('block_book_cate')) {
    function block_book_cate($selected = '')
    {
        global $xoopsDB;
        $sc = [];
        if (!empty($selected)) {
            $sc = explode(',', $selected);
        }

        $js = '<script>
            function bbv(){
                i=0;
                var arr = new Array();';
        $sql = 'SELECT `tbcsn`, `title` FROM `' . $xoopsDB->prefix('tad_book3_cate') . '` ORDER BY `sort`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $option = '';
        while (list($tbcsn, $title) = $xoopsDB->fetchRow($result)) {
            $js .= "if(document.getElementById('c{$tbcsn}').checked){
                arr[i] = document.getElementById('c{$tbcsn}').value;
                i++;
            }";
            $ckecked = (in_array($tbcsn, $sc)) ? 'checked' : '';
            $option .= "<span style='white-space:nowrap;'><input type='checkbox' id='c" . (int) $tbcsn . "' value='" . (int) $tbcsn . "' class='bbv' onChange=bbv() $ckecked><label for='c" . (int) $tbcsn . "'>" . htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8') . '</label></span> ';
        }

        $js .= "document.getElementById('bb').value=arr.join(',');
    }
    </script>";

        $main['js'] = $js;
        $main['form'] = $option;

        return $main;
    }
}
