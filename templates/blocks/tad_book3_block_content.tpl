<{if $block.book|default:false}>
    <div style="width: 9.0625rem; height: 14.375rem; display:inline-block; padding: 0; border: 0; margin: 0.3125rem 0.625rem 0.625rem; text-align: center;" id="book_<{$block.book.tbsn}>">
        <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=list_docs&tbsn=<{$block.book.tbsn}>" rel="noreferrer noopener" aria-label="<{$block.book.title|default:''}>">
            <div class="book">
                <div class="book-container">
                    <img alt="<{$block.book.title|default:''}>" src="<{$block.book.pic}>">
                    <span class="sr-only visually-hidden">book:<{$block.book.title|default:''}></span>
                </div>
            </div>
            <div style="margin: 0.625rem auto;text-align:center;line-height: 1.5;margin-bottom: 0.625rem;">
                <{$block.book.title}>
            </div>
        </a>
        <span style="font-size: 0.8rem; margin: 0.625rem 0;display: inline-block;"><{$smarty.const._MB_TADBOOK3_CREATE_DATE}> <{$block.create_date}></span>
        <{if $block.description|default:false}><div class="alert alert-info"><{$block.description}></div><{/if}>
    </div>
<{/if}>


<{if $block.needpasswd|default:''=='1'}>
    <div class="alert alert-danger">
        <form action="<{$xoops_url}>/modules/tad_book3/index.php" method="post" id="myForm">
            <div class="input-group">
                <div class="input-group-prepend input-group-addon">
                    <span class="input-group-text"><{$smarty.const._MB_TADBOOK3_INPUT_PASSWD}></span>
                </div>
                <input type="text" name="passwd" class="form-control" aria-label="<{$smarty.const._MB_TADBOOK3_INPUT_PASSWD}>">
                <div class="input-group-append input-group-btn">
                    <input type="hidden" name="tbsn" value=<{$tbsn|default:''}>>
                    <input type="hidden" name="op" value="check_passwd">
                    <button type="submit" class="btn btn-primary" aria-label="<{$smarty.const._TAD_SUBMIT}>"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SUBMIT}></button>
                </div>
            </div>
        </form>
    </div>
<{elseif $block.docs|default:false}>
    <h3 class="my"><{$block.book_content|default:''}></h3>
    <table class="table table-hover">
        <caption class="sr-only visually-hidden"><{$block.book_content|default:''}></caption>
        <tbody>
            <{foreach from=$block.docs item=doc}>
                <tr>
                    <td>
                        <span class="doc_sort_<{$doc.doc_sort_level}>">
                            <{if $doc.doc_sort_main==$doc.new_sort.main}>
                                <{$doc.doc_sort_main}>
                            <{else}>
                                <span style="color: #D93025;" title="<{$doc.doc_sort_main}>"><{$doc.new_sort.main}></span>
                                <input type="hidden" name="update_sort[<{$doc.tbdsn}>]" value="<{$doc.new_sort.main}>">
                            <{/if}>
                        </span>
                        <{$doc.enable_txt}>
                        <{if $doc.content|default:false || $doc.from_tbdsn|default:false}>
                            <a href="<{$xoops_url}>/modules/tad_book3/page.php?tbsn=<{$tbsn|default:''}>&tbdsn=<{$doc.tbdsn}>" aria-label="<{$doc.title}>"><{$doc.title}></a>
                        <{else}>
                            <{$doc.title}>
                        <{/if}>
                    </td>
                </tr>
            <{/foreach}>
        </tbody>
    </table>
<{/if}>