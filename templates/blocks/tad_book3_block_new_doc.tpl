<{if $block|default:false}>
    <{foreach from=$block item=book}>
        <div>
            <div>
                <span class="badge bg-success">
                    <a href="<{$xoops_url}>/modules/tad_book3/index.php?tbsn=<{$book.tbsn}>" style="color: white;"><{$book.book_title|escape}></a>
                </span>
            </div>
            <p>
                <{$book.doc_sort|escape}>
                <a href="<{$xoops_url}>/modules/tad_book3/page.php?tbsn=<{$book.tbsn}>&tbdsn=<{$book.tbdsn}>"><{$book.title|escape}></a>
            </p>
        </div>
    <{/foreach}>
<{/if}>
