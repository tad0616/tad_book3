<{if $block|default:false}>
    <{foreach from=$block item=book}>
        <div style="width: 9.0625rem; height: 14.375rem; display:inline-block; padding: 0; border: 0; margin: 0.3125rem 0.625rem 0.625rem; text-align: center;" id="book_<{$book.tbsn}>" class="pull-left float-left">

            <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$book.tbsn}>" rel="noreferrer noopener" aria-label="<{$book.title}>">
                <div class="book-container">
                    <div class="book">
                        <img alt="<{$book.title}>" src="<{$book.pic}>"><span class="sr-only visually-hidden">book:<{$book.title}></span>
                    </div>
                </div>

                <{if $book.show_title|default:false}>
                    <div style="margin: 0.625rem auto;text-align:center;line-height: 1.5;margin-bottom: 0.625rem;">
                        <{$book.title}>
                    </div>
                <{/if}>
            </a>

            <{if $book.show_title|default:false}>
                (<{$book.counter}>)
            <{/if}>
        </div>
    <{/foreach}>
    <div class="clearfix"></div>
<{/if}>