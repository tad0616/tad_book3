<h2 class="my"><{$smarty.const._MD_INPUT_BOOK_FORM}></h2>
<form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data" role="form" class="form-horizontal">
    <div class="form-group row mb-3">
        <label class="col-sm-2 control-label col-form-label text-md-right text-md-end" for="tbcsn"><{$smarty.const._MD_TADBOOK3_TBCSN_MENU}></label>
        <div class="col-sm-3">
            <select name="tbcsn" id="tbcsn" size=1 class="form-control form-select">
            <{$cate_select|default:''}>
            </select>
        </div>
        <div class="col-sm-3">
            <input type="text" name="new_tbcsn" id="new_tbcsn" class="form-control" placeholder="<{$smarty.const._MD_TADBOOK3_NEW_PCSN}>" aria-label="<{$smarty.const._MD_TADBOOK3_NEW_PCSN}>">
        </div>
        <label class="col-sm-1 control-label col-form-label text-md-right text-md-end">
            <{$smarty.const._MD_TADBOOK3_STATUS}>
        </label>
        <div class="col-sm-3">
            <div class="form-check-inline radio-inline">
                <label class="form-check-label" for="enable1">
                    <input class="form-check-input" type="radio" name="enable" id="enable1" value="1" <{if $enable=="1"}>checked<{/if}>>
                    <{$smarty.const._MD_TADBOOK3_ENABLE}>
                </label>
            </div>
            <div class="form-check-inline radio-inline">
                <label class="form-check-label" for="enable0">
                    <input class="form-check-input" type="radio" name="enable" id="enable0" value="0" <{if $enable=="0"}>checked<{/if}>>
                    <{$smarty.const._MD_TADBOOK3_UNABLE}>
                </label>
            </div>
        </div>
    </div>

    <div class="form-group row mb-3">
        <label class="col-sm-2 control-label col-form-label text-md-right text-md-end" for="title">
            <{$smarty.const._MD_TADBOOK3_TITLE}>
        </label>
        <div class="col-sm-6">
            <input type="text" name="title" id="title" value="<{$title|default:''}>" class="form-control" placeholder="<{$smarty.const._MD_TADBOOK3_TITLE}>" aria-label="<{$smarty.const._MD_TADBOOK3_TITLE}>">
        </div>

        <label class="col-sm-1 control-label col-form-label text-md-right text-md-end" for="pic_name">
            <{$smarty.const._MD_TADBOOK3_PIC_NAME}>
        </label>
        <div class="col-sm-3">
            <input type="file" name="pic_name" id="pic_name" class="form-control" placeholder="<{$smarty.const._MD_TADBOOK3_PIC_NAME}>" aria-label="<{$smarty.const._MD_TADBOOK3_PIC_NAME}>">
        </div>
    </div>

    <div class="form-group row mb-3">
        <div class="col-sm-12" aria-label="editor">
            <{$editor|default:''}>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <label for="author"><{$smarty.const._MD_TADBOOK3_AUTHOR}></label>
            <div id="author_menu" aria-label="author menu">
                <{$user_menu|default:''}>
            </div>
        </div>
        <div class="col-md-3">
            <label for="group"><{$smarty.const._MD_TADBOOK3_READ_GROUP}></label>
            <div id="group_menu" aria-label="read group menu">
                <{$group_menu|default:''}>
            </div>
        </div>
        <div class="col-md-3">
            <label for="video_group"><{$smarty.const._MD_TADBOOK3_VIDEO_GROUP}></label>
            <div id="video_group_menu" aria-label="video group menu">
                <{$video_group_menu|default:''}>
            </div>
        </div>
        <div class="col-md-3">
            <label for="passwd"><{$smarty.const._MD_TADBOOK3_PASSWD}></label>

            <input type="text" name="passwd" id="passwd" class="form-control" value="<{$passwd|default:''}>">

            <div class="bar">
                <input type="hidden" name="sort"  value="<{$sort|default:''}>">
                <input type="hidden" name="tbsn" value="<{$tbsn|default:''}>">
                <input type="hidden" name="op" value="<{$op|default:''}>">
                <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SAVE}></button>
            </div>
        </div>
    </div>
</form>
