<div style="width: 9.0625rem; height: 15.625rem; display:inline-block; padding: 0; border: 0; margin: 0.3125rem 0.625rem 2.5rem; text-align: center;" id="book_<{$book.tbsn}>" class="pull-left float-left">

    <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$book.tbsn}>" rel="noreferrer noopener" aria-label="<{$book.title}>">
        <div class="book-container">
            <div class="book">
                <img alt="<{$book.title}>" src="<{$book.pic}>"><span class="sr-only visually-hidden">book:<{$book.title}></span>
            </div>
        </div>

        <div style="margin: 0.625rem auto; line-height: 1.5; margin-bottom: 0.625rem;">
            <{if $book.title|default:false}>
                <{$book.title}>
            <{else}>
                <{$book.tbsn}>
            <{/if}>
        </div>
    </a>

    <{if $book.tool|default:false}>
        <div style="margin: 0.625rem auto;">
            <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=tad_book3_form&tbsn=<{$book.tbsn}>" class="btn btn-sm btn-warning" title="<{$smarty.const._TAD_EDIT}>" aria-label="edit <{$book.title}>"><i class="fa fa-pencil" aria-hidden="true"></i></a>
            <a href="javascript:delete_tad_book3_func(<{$book.tbsn}>);" class="btn btn-sm btn-danger" title="<{$smarty.const._TAD_DEL}>" aria-label="delete <{$book.title}>"><i class="fa fa-times" aria-hidden="true"></i></a>
            <a href="<{$xoops_url}>/modules/tad_book3/post.php?tbsn=<{$book.tbsn}>&op=tad_book3_docs_form" class="btn btn-sm btn-primary" title="<{$smarty.const._MD_TADBOOK3_ADD_DOC}>" aria-label="add document to <{$book.title}>"><i class="fa fa-plus" aria-hidden="true"></i></a>
        </div>
    <{/if}>
</div>