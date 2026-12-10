<div class="tb3-form-panel">
<h2 class="tb3-cate-heading mb-4"><{$smarty.const._MD_INPUT_BOOK_FORM}></h2>
<form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data">
    <{$token|default:''}>
    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="tbcsn"><{$smarty.const._MD_TADBOOK3_TBCSN_MENU}></label>
        <div class="col-sm-3">
            <select name="tbcsn" id="tbcsn" size=1 class="form-select">
            <{$cate_select|default:''}>
            </select>
        </div>
        <div class="col-sm-3">
            <input type="text" name="new_tbcsn" class="form-control" placeholder="<{$smarty.const._MD_TADBOOK3_NEW_PCSN}>" aria-label="<{$smarty.const._MD_TADBOOK3_NEW_PCSN}>">
        </div>
        <span class="col-sm-1 col-form-label text-md-end" id="book_enable_label">
            <{$smarty.const._MD_TADBOOK3_STATUS}>
        </span>
        <div class="col-sm-3" role="radiogroup" aria-labelledby="book_enable_label">
            <div class="form-check-inline">
                <label class="form-check-label">
                    <input class="form-check-input" type="radio" name="enable" id="enable1" value="1" <{if $enable=="1"}>checked<{/if}>>
                    <{$smarty.const._MD_TADBOOK3_ENABLE}>
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label">
                    <input class="form-check-input" type="radio" name="enable" id="enable0" value="0" <{if $enable=="0"}>checked<{/if}>>
                    <{$smarty.const._MD_TADBOOK3_UNABLE}>
                </label>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="title">
            <{$smarty.const._MD_TADBOOK3_TITLE}>
        </label>
        <div class="col-sm-6">
            <input type="text" name="title" id="title" value="<{$title|default:''|escape}>" class="form-control" placeholder="<{$smarty.const._MD_TADBOOK3_TITLE}>">
        </div>

        <label class="col-sm-1 col-form-label text-md-end" for="pic_name">
            <{$smarty.const._MD_TADBOOK3_PIC_NAME}>
        </label>
        <div class="col-sm-3">
            <input type="file" name="pic_name" id="pic_name" class="form-control">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-12">
            <{$editor|default:''}>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <label for="author"><{$smarty.const._MD_TADBOOK3_AUTHOR}></label>
            <{$user_menu|default:''}>
        </div>
        <div class="col-md-3">
            <label for="read_group"><{$smarty.const._MD_TADBOOK3_READ_GROUP}></label>
            <{$group_menu|default:''}>
        </div>
        <div class="col-md-3">
            <label for="video_group"><{$smarty.const._MD_TADBOOK3_VIDEO_GROUP}></label>
            <{$video_group_menu|default:''}>
        </div>
        <div class="col-md-3">
            <label for="passwd"><{$smarty.const._MD_TADBOOK3_PASSWD}></label>

            <input type="password" name="passwd" id="passwd" class="form-control" value="" autocomplete="new-password"<{if $has_passwd|default:false}> aria-describedby="passwd_help"<{/if}>>
            <{if $has_passwd|default:false}>
                <div id="passwd_help" class="form-text"><{$smarty.const._MD_TADBOOK3_PASSWD_KEEP}></div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remove_passwd" id="remove_passwd" value="1">
                    <label class="form-check-label" for="remove_passwd"><{$smarty.const._MD_TADBOOK3_PASSWD_REMOVE}></label>
                </div>
            <{/if}>

            <div class="mt-2">
                <label for="book_sort"><{$smarty.const._MD_TADBOOK3_SORT}></label>
                <input type="number" name="sort" id="book_sort" class="form-control" min="0" step="1" value="<{$sort|default:0|escape}>" aria-describedby="book_sort_help">
                <div id="book_sort_help" class="form-text"><{$smarty.const._MD_TADBOOK3_SORT_HELP}></div>
            </div>

            <div class="tb3-form-actions">
                <input type="hidden" name="tbsn" value="<{$tbsn|default:''}>">
                <input type="hidden" name="op" value="<{$op|default:''}>">
                <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
            </div>
        </div>
    </div>
</form>
</div>
