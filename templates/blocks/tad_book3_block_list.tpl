<{if isset($block.books) && $block.books|is_array}>
    <{if $block.show_pic=='1'}>
        <{foreach from=$block.books item=book}>
            <div style="width: 9.0625rem; height: 14.375rem; display:inline-block; padding: 0; border: 0; margin: 0.3125rem 0.625rem 0.625rem; text-align: center;" id="book_<{$book.tbsn}>" class="pull-left float-left">

                <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$book.tbsn}>" rel="noreferrer noopener" aria-label="<{$book.title}>">
                    <div class="book-container">
                        <div class="book">
                            <img alt="<{$book.title}>" src="<{$book.pic}>"><span class="sr-only visually-hidden">book:<{$book.title}></span>
                        </div>
                    </div>
                    <div style="margin: 0.625rem auto;text-align:center;line-height: 1.5;margin-bottom: 0.625rem;">
                        <{$book.title}>
                    </div>
                </a>
                <{if $book.show_counter|default:false}> (<{$book.counter}>)<{/if}>
            </div>
        <{/foreach}>
        <div class="clearfix"></div>
    <{else}>
        <ul class="vertical_menu">
            <{foreach from=$block.books item=book}>
                <li>
                    <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$book.tbsn}>" aria-label="<{$book.title}>"><{$book.title}></a><{if $book.show_counter|default:false}> (<{$book.counter}>)<{/if}>
                </li>
            <{/foreach}>
        </ul>
    <{/if}>
<{/if}>