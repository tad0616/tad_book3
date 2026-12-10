<{if $block.book|default:false}>
    <div style="width: 145px; min-height: 230px; display:inline-block; padding: 0px; border: 0px; margin: 5px 10px 10px; text-align: center;" id="book_<{$block.book.tbsn}>">
        <div class="book">
            <a class="book-container" href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$block.book.tbsn}>" rel="noreferrer noopener">
                <img alt="<{$block.book.title|default:''|escape}>" src="<{$block.book.pic|escape}>">
                <span class="visually-hidden">book:<{$block.book.title|default:''|escape}></span>
            </a>
        </div>
        <div style="margin: 10px auto;text-align:center;line-height: 1.5;margin-bottom: 10px;">
            <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$block.book.tbsn}>"><{$block.book.title|escape}></a>
        </div>
        <span style="font-size: 0.8rem; margin: 10px 0px;display: inline-block;"><{$smarty.const._MB_TADBOOK3_CREATE_DATE}> <{$block.create_date|escape}></span>
        <{if $block.description|default:false}><div class="alert alert-info"><{$block.description}></div><{/if}>
    </div>
<{/if}>


<{if $block.needpasswd|default:0}>
    <div class="alert alert-danger">
        <form action="<{$xoops_url}>/modules/tad_book3/index.php" method="post" id="myForm">
            <div class="input-group">
                <label class="input-group-text" for="tad_book3_block_passwd"><{$smarty.const._MB_TADBOOK3_INPUT_PASSWD}></label>
                <input type="password" name="passwd" id="tad_book3_block_passwd" class="form-control" autocomplete="current-password">
                <input type="hidden" name="tbsn" value="<{$block.tbsn|default:''}>">
                <input type="hidden" name="op" value="check_passwd">
                <{$block.token|default:''}>
                <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SUBMIT}></button>
            </div>
        </form>
    </div>
<{elseif $block.docs|default:false}>
    <h3 class="my"><{$block.book_content|default:''|escape}></h3>
    <table class="table table-hover">
        <caption class="visually-hidden"><{$block.book_content|default:''|escape}></caption>
        <{foreach from=$block.docs item=doc}>
            <tr>
                <td>
                    <span class="doc_sort_<{$doc.doc_sort_level}>">
                        <{if $doc.doc_sort_main==$doc.new_sort.main}>
                            <{$doc.doc_sort_main|escape}>
                        <{else}>
                            <span style="color:#b00020;" title="<{$doc.doc_sort_main|escape}>"><{$doc.new_sort.main|escape}></span>
                            <input type="hidden" name="update_sort[<{$doc.tbdsn}>]" value="<{$doc.new_sort.main|escape}>">
                        <{/if}>
                    </span>
                    <{$doc.enable_txt|escape}>
                    <{if $doc.content|default:false || $doc.from_tbdsn|default:false}>
                        <a href="<{$xoops_url}>/modules/tad_book3/page.php?tbsn=<{$block.tbsn|default:''}>&tbdsn=<{$doc.tbdsn}>"><{$doc.title|escape}></a>
                    <{else}>
                        <{$doc.title|escape}>
                    <{/if}>
                </td>
            </tr>
        <{/foreach}>
    </table>
<{/if}>
