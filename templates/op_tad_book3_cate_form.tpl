<div class="tb3-form-panel">
<h2 class="tb3-admin-title mb-4"><{$smarty.const._MA_TADBOOK3_CATE_FORM}></h2>

<form action="main.php" method="post" id="myForm" enctype="multipart/form-data">
    <{$token|default:''}>
    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="title">
            <{$smarty.const._MA_TADBOOK3_CATE_TITLE}>
        </label>
        <div class="col-sm-10">
            <input type="text" name="title" size="20" value="<{$title|default:''|escape}>" id="title" class="validate[required] form-control">
        </div>
    </div>

    <div class="row mb-3">
        <span class="col-sm-2 col-form-label text-md-end">
            <{$smarty.const._MA_TADBOOK3_CATE_DESCRIPTION}>
        </span>
        <div class="col-sm-10">
            <{$editor|default:''}>
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="cate_sort">
            <{$smarty.const._MA_TADBOOK3_SORT}>
        </label>
        <div class="col-sm-3">
            <input type="number" name="sort" id="cate_sort" class="form-control" min="0" step="1" value="<{$sort|default:0|escape}>" aria-describedby="cate_sort_help">
            <div id="cate_sort_help" class="form-text"><{$smarty.const._MA_TADBOOK3_SORT_HELP}></div>
        </div>
    </div>

    <div class="tb3-form-actions">
        <input type="hidden" name="tbcsn" value="<{$tbcsn|default:''}>">
        <input type="hidden" name="op" value="<{$next_op|default:''}>">
        <a href="main.php" class="btn btn-outline-dark"><{$smarty.const._CANCEL}></a>
        <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
    </div>

</form>
</div>
