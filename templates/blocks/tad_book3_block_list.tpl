<{if isset($block.books) && $block.books|is_array}>
    <{if $block.show_pic=='1'}>
        <{foreach from=$block.books item=book}>
            <div style="width: 145px; min-height: 230px; display:inline-block; padding: 0px; border: 0px; margin: 5px 10px 10px; text-align: center;" id="book_<{$book.tbsn}>" class="float-start">

                <a class="book-container" href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$book.tbsn}>" rel="noreferrer noopener">
                    <div class="book">
                        <img alt="<{$book.title|escape}>" src="<{$book.pic|escape}>"><span class="visually-hidden">book:<{$book.title|escape}></span>
                    </div>
                </a>
                <div style="margin: 10px auto;text-align:center;line-height: 1.5;margin-bottom: 10px;">
                    <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$book.tbsn}>"><{$book.title|escape}></a><{if $book.show_counter|default:false}> (<{$book.counter|escape}>)<{/if}>
                </div>
            </div>
        <{/foreach}>
        <div class="clearfix"></div>
    <{else}>
        <ul class="vertical_menu">
            <{foreach from=$block.books item=book}>
                <li>
                    <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$book.tbsn}>"><{$book.title|escape}></a><{if $book.show_counter|default:false}> (<{$book.counter|escape}>)<{/if}>
                </li>
            <{/foreach}>
        </ul>
    <{/if}>
<{/if}>
