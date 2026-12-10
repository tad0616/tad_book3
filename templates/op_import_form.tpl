<div class="row">
    <h2 class="my"><{$smarty.const._MD_INPUT_BOOK_FORM}></h2>
    <div class="alert alert-info">
        <{$upload_note|default:''}>
    </div>
    <form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data">

        <div class="row">
            <div class="col-sm-3">
                <label for="tbcsn">
                    <{$smarty.const._MD_TADBOOK3_TBCSN_MENU}>
                </label>
                <select name="tbcsn" id="tbcsn" size=1 class="form-control form-select">
                    <{$cate_select|default:''}>
                </select>
                <input type="text" name="new_tbcsn" id="new_tbcsn" class="form-control" placeholder="<{$smarty.const._MD_TADBOOK3_NEW_PCSN}>" aria-label="<{$smarty.const._MD_TADBOOK3_NEW_PCSN}>">
            </div>

            <div class="col-sm-3">
                <label><{$smarty.const._MD_TADBOOK3_AUTHOR}></label>
                <div aria-label="<{$smarty.const._MD_TADBOOK3_AUTHOR}>">
                    <{$user_menu|default:''}>
                </div>
            </div>
            <div class="col-sm-3">
                <label><{$smarty.const._MD_TADBOOK3_READ_GROUP}></label>
                <div aria-label="<{$smarty.const._MD_TADBOOK3_READ_GROUP}>">
                    <{$group_menu|default:''}>
                </div>
            </div>
            <div class="col-sm-3">
                <label for="book"><{$smarty.const._MD_TADBOOK3_IMPORT1}></label>
                <input type="file" name="book" id="book" class="form-control" aria-label="<{$smarty.const._MD_TADBOOK3_IMPORT1}>">
                <label for="docs-file"><{$smarty.const._MD_TADBOOK3_IMPORT2}></label>
                <input type="file" name="docs" id="docs-file" class="form-control" aria-label="<{$smarty.const._MD_TADBOOK3_IMPORT2}>">
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <label class="checkbox">
                    <input type="checkbox" name="abs_path" id="abs_path" value="1" <{$checked|default:''}>>
                    <{$new_path|default:''}>
                </label>

                <input type="hidden" name="tbsn" value="<{$tbsn|default:''}>">
                <input type="hidden" name="op" value="import_book">
                <button type="submit" class="btn btn-primary" aria-label="<{$smarty.const._MD_TADBOOK3_IMPORT}>"><{$smarty.const._MD_TADBOOK3_IMPORT}></button>
            </div>
        </div>

    </form>
</div>