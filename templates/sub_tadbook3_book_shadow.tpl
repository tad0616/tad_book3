<div id="book_<{$book.tbsn}>" class="tb3-book-card">
    <a class="book-container" href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$book.tbsn}>" rel="noreferrer noopener">
        <div class="book">
            <img alt="<{$book.title|escape}>" src="<{$book.pic|escape}>"><span class="visually-hidden">book:<{$book.title|escape}></span>
        </div>
    </a>

    <div class="tb3-book-title">
        <{if $book.title|default:false}>
            <a href="index.php?op=list_docs&tbsn=<{$book.tbsn}>"><{$book.title|escape}></a>
        <{else}>
            <a href="index.php?op=list_docs&tbsn=<{$book.tbsn}>"><{$book.tbsn}></a>
        <{/if}>
    </div>

    <{if $book.tool|default:false}>
        <div class="tb3-book-actions">
            <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=tad_book3_form&tbsn=<{$book.tbsn}>" class="btn btn-sm btn-warning" title="<{$smarty.const._TAD_EDIT}>" aria-label="<{$smarty.const._TAD_EDIT}> <{$book.title|escape}>"><i class="fa fa-pencil" aria-hidden="true"></i></a>
            <a href="javascript:delete_tad_book3_func(<{$book.tbsn}>);" class="btn btn-sm btn-danger" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}> <{$book.title|escape}>"><i class="fa fa-times" aria-hidden="true"></i></a>
            <a href="<{$xoops_url}>/modules/tad_book3/post.php?tbsn=<{$book.tbsn}>&op=tad_book3_docs_form" class="btn btn-sm btn-primary" title="<{$smarty.const._MD_TADBOOK3_ADD_DOC}>" aria-label="<{$smarty.const._MD_TADBOOK3_ADD_DOC}> <{$book.title|escape}>"><i class="fa fa-plus" aria-hidden="true"></i></a>
        </div>
    <{/if}>
</div>
