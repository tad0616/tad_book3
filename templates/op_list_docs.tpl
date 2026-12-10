<div class="row">
    <div class="col-sm-3">
        <{if $book|default:false}>
            <div class="text-center">
                <{include file="$xoops_rootpath/modules/tad_book3/templates/sub_tadbook3_book_shadow.tpl"}>
            </div>
        <{/if}>
    </div>

    <div class="col-sm-9">
        <{if $title|default:false}>
            <h2 class="my"><{$title|default:''}></h2>
        <{else}>
            <h2 class="sr-only visually-hidden">Contents</h2>
        <{/if}>
        <div style="font-size: 0.8rem; margin: 10px 0px;">
            <span class="badge badge-success bg-success"><{$cate|default:''}></span>
            <{$smarty.const._MD_TADBOOK3_CREATE_DATE}> <{$create_date|default:''}>
        </div>

        <{if $description|default:false}>
            <div class="alert alert-info"><{$description|default:''}></div>
        <{/if}>

        <div class="text-right text-end">
            <{if $my|default:false}>
                <!--a href="index.php?op=tad_book3_export&tbsn=<{$tbsn|default:''}>" class="btn btn-sm btn-info"><{$smarty.const._MD_TADBOOK3_EXPORT}></a-->
            <{/if}>
            <{if $use_social_tools1|default:false}>
                <{$push_url|default:''}>
            <{/if}>
        </div>
    </div>
</div>


<{if $needpasswd=='1'}>
    <div class="alert alert-danger">
        <form action="index.php" method="post" id="myForm">
            <div class="input-group">
                <div class="input-group-prepend input-group-addon">
                    <span class="input-group-text"><{$smarty.const._MD_TADBOOK3_INPUT_PASSWD}></span>
                </div>
                <input type="text" name="passwd" class="form-control" aria-label="<{$smarty.const._MD_TADBOOK3_INPUT_PASSWD}>">
                <div class="input-group-append input-group-btn">
                    <input type="hidden" name="tbsn" value=<{$tbsn|default:''}>>
                    <input type="hidden" name="op" value="check_passwd">
                    <button type="submit" class="btn btn-primary" aria-label="<{$smarty.const._TAD_SUBMIT}>"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SUBMIT}></button>
                </div>
            </div>
        </form>
    </div>
<{elseif $docs}>
    <div class="row">
        <div class="col-sm-7">
            <h3 class="my">
                <{$book_content|default:''}>
            </h3>
        </div>
        <div class="col-sm-5">
            <div class="text-right text-end">
                <{if $tad_book3_adm|default:false}>
                    <a href="page.php?tbsn=<{$tbsn|default:''}>&op=view_log" class="btn btn-sm btn-primary" aria-label="<{$smarty.const._MD_TADBOOK3_READING_STATUS}>">
                        <i class="fa fa-pie-chart" aria-hidden="true"></i>
                        <{$smarty.const._MD_TADBOOK3_READING_STATUS}>
                    </a>
                <{/if}>
                <a href="#" onclick="jQuery('#content_tbl').treetable('expandAll'); return false;" class="btn btn-sm btn-info" aria-label="<{$smarty.const._MD_TADBOOK3_EXPAND_ALL}>"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADBOOK3_EXPAND_ALL}></a>
                <a href="#" onclick="jQuery('#content_tbl').treetable('collapseAll'); return false;" class="btn btn-sm btn-warning" aria-label="<{$smarty.const._MD_TADBOOK3_CLOSED_ALL}>"><i class="fa fa-square-minus" aria-hidden="true"></i> <{$smarty.const._MD_TADBOOK3_CLOSED_ALL}></a>
                <a href="https://www.addtoany.com/add_to/printfriendly?linkurl=<{$xoops_url}>%2Fmodules%2Ftad_book3%2Fhtml_all.php%3Ftbsn%3D<{$tbsn|default:''}>&amp;linkname=" target="_blank" class="btn btn-sm btn-success" aria-label="Download HTML or PDF">
                    <i class="fa fa-file-pdf"></i>
                    <{$smarty.const._MD_TADBOOK3_DL_HTML}> &
                    <{$smarty.const._MD_TADBOOK3_DL_PDF}>
                </a>
            </div>
        </div>
    </div>

    <{if $total_time|default:false}>
        <div class="alert alert-success">
            <{$view_info|default:''}>
        </div>
    <{/if}>
    <form action="index.php" method="post">
        <table id="content_tbl" class="table table-hover">
            <caption class="sr-only visually-hidden"><{$book_content|default:''}></caption>
            <thead>
                <tr>
                    <th scope="col" style="text-align: left;"><{$smarty.const._MD_TADBOOK3_DOC_TITLE}></th>
                    <th scope="col" style="text-align: right;"><{$smarty.const._MD_TADBOOK3_READING_STATUS}></th>
                    <th scope="col" style="text-align: right;"><{$smarty.const._MD_TADBOOK3_LAST_MODIFY}></th>
                    <{if $my|default:false}>
                        <th scope="col" style="text-align: center;"><{$smarty.const._TAD_FUNCTION}></th>
                    <{/if}>
                </tr>
            </thead>
            <tbody>
                <{foreach from=$docs item=doc}>
                    <tr id="doc<{$doc.tbdsn}>" <{if $doc.ttid|default:false}>data-tt-id="<{$doc.ttid}>"<{/if}> <{if $doc.doc_sort_parent|default:false}>data-tt-parent-id="<{$doc.doc_sort_parent}>"<{/if}>>
                        <td>
                            <span class="doc_sort_<{$doc.doc_sort_level}>">
                                <{if $doc.doc_sort_main != $doc.new_sort.main && $tad_book3_adm}>
                                    <span style="color: #D93025;" title="<{$doc.doc_sort_main}>"><{$doc.new_sort.main}></span>
                                    <input type="hidden" name="update_sort[<{$doc.tbdsn}>]" value="<{$doc.new_sort.main}>">
                                <{else}>
                                    <{$doc.new_sort.main}>
                                <{/if}>
                                <{$doc.enable_txt}>

                                <a href="<{$xoops_url}>/modules/tad_book3/page.php?tbsn=<{$tbsn|default:''}>&tbdsn=<{$doc.tbdsn}>" aria-label="<{$doc.title}>"><{$doc.title}></a>
                            </span>
                        </td>
                        <td style="font-size: 0.8rem; color: #444444; text-align: right;white-space: nowrap;">
                            <{if $doc.time|default:false}>
                                <{if $doc.percentage==100}>
                                    <span style="padding: 0 0.125rem; color: #188038;" aria-label="completed"><i class="fa fa-check-circle" aria-hidden="true"></i></span>
                                <{/if}>
                                <{if $doc.percentage|default:false}>
                                    <span style="padding: 0; color: <{if $doc.percentage==100}>#1a73e8<{elseif $doc.percentage >= 75}>#007b83<{elseif $doc.percentage >= 50}>#856404<{elseif $doc.percentage >= 25}>#a52a2a<{else}>#555555<{/if}>;">
                                        <i class="fa fa-chart-column" aria-hidden="true"></i>
                                        <{$doc.percentage}>%
                                    </span>
                                <{/if}>
                                <i class="fa fa-clock" aria-hidden="true" title="time"></i>
                                <span aria-label="reading time: <{$doc.time}>"><{$doc.time}></span>
                            <{/if}>
                        </td>
                        <td style="font-size: 0.8rem; color: #444444; text-align: right;white-space: nowrap;">
                            <span aria-label="views: <{$doc.count}>"><{$doc.count}></span>
                            <i class="fa fa-user" aria-hidden="true" title="views"></i>
                            <span aria-label="last modify date: <{$doc.last_modify_date}>"><{$doc.last_modify_date}></span>
                        </td>

                        <{if $my|default:false}>
                            <td style="white-space: nowrap; text-align: center;">
                                <a href="<{$xoops_url}>/modules/tad_book3/post.php?op=tad_book3_docs_form&tbdsn=<{$doc.tbdsn}>" class="btn btn-sm btn-xs btn-warning" aria-label="edit <{$doc.title}>"><i class="fa fa-pencil" aria-hidden="true"></i>  <{$smarty.const._TAD_EDIT}></a>

                                <{if $doc.enable=='1'}>
                                    <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=change_enable&enable=0&tbdsn=<{$doc.tbdsn}>&tbsn=<{$tbsn|default:''}>" class="btn btn-sm btn-xs btn-secondary btn-default" aria-label="disable <{$doc.title}>"><{$smarty.const._TAD_UNABLE}></a>
                                <{else}>
                                    <a href="<{$xoops_url}>/modules/tad_book3/post.php?op=change_enable&enable=1&tbdsn=<{$doc.tbdsn}>&tbsn=<{$tbsn|default:''}>" class="btn btn-sm btn-xs btn-success" aria-label="enable <{$doc.title}>"><{$smarty.const._TAD_ENABLE}></a>
                                <{/if}>

                                <{if $doc.have_sub == 0}>
                                    <a href="javascript:delete_tad_book3_docs_func(<{$doc.tbdsn}>);" class="btn btn-sm btn-xs btn-danger" aria-label="delete <{$doc.title}>"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                                <{/if}>
                            </td>
                        <{/if}>
                    </tr>
                <{/foreach}>
            </tbody>
        </table>
        <{if $my|default:false}>
            <div class="bar">
                <input type="hidden" name="tbsn" value="<{$tbsn|default:''}>">
                <input type="hidden" name="op" value="update_docs_sort">
                <button type="submit" class="btn btn-primary" aria-label="<{$smarty.const._MD_TADBOOK3_MODIFY_ORDER}>"><{$smarty.const._MD_TADBOOK3_MODIFY_ORDER}></button>
            </div>
        <{/if}>
    </form>
<{/if}>
