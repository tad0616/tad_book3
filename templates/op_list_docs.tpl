<div class="tb3-book-hero">
    <div class="row g-4 align-items-center">
        <div class="col-md-3">
            <{if $book|default:false}>
                <div class="text-center">
                    <{include file="$xoops_rootpath/modules/tad_book3/templates/sub_tadbook3_book_shadow.tpl"}>
                </div>
            <{/if}>
        </div>

        <div class="col-md-9">
            <{if $title|default:false}>
                <h2 class="tb3-cate-heading mb-2"><{$title|default:''|escape}></h2>
            <{else}>
                <h2 class="visually-hidden">Contents</h2>
            <{/if}>
            <div class="tb3-book-meta">
                <span class="tb3-badge"><{$cate|default:''|escape}></span>
                <span><i class="fa fa-calendar" aria-hidden="true"></i> <{$smarty.const._MD_TADBOOK3_CREATE_DATE}> <{$create_date|default:''|escape}></span>
            </div>

            <{if $description|default:false}>
                <div class="tb3-book-desc"><{$description|default:''}></div>
            <{/if}>

            <div class="text-end">
                <{if $use_social_tools|default:false}>
                    <{$push_url|default:''}>
                <{/if}>
            </div>
        </div>
    </div>
</div>


<{if $needpasswd=='1'}>
    <div class="alert alert-danger">
        <form action="index.php" method="post" id="myForm">
            <div class="input-group">
                <label class="input-group-text" for="tad_book3_passwd"><{$smarty.const._MD_TADBOOK3_INPUT_PASSWD}></label>
                <input type="password" name="passwd" id="tad_book3_passwd" class="form-control" autocomplete="current-password">
                <input type="hidden" name="tbsn" value="<{$tbsn|default:''}>">
                <input type="hidden" name="op" value="check_passwd">
                <{$token|default:''}>
                <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SUBMIT}></button>
            </div>
        </form>
    </div>
<{elseif $docs}>
    <div class="tb3-section-bar">
        <h3>
            <{$book_content|default:''|escape}>
        </h3>
        <div class="tb3-toolbar-actions">
            <{if $tad_book3_adm|default:false}>
                <a href="page.php?tbsn=<{$tbsn|default:''}>&op=view_log" class="btn btn-sm btn-primary">
                    <i class="fa fa-pie-chart" aria-hidden="true"></i>
                    <{$smarty.const._MD_TADBOOK3_READING_STATUS}>
                </a>
            <{/if}>
            <a href="#" onclick="jQuery('#content_tbl').treetable('expandAll'); return false;" class="btn btn-sm tb3-btn-subtle"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADBOOK3_EXPAND_ALL}></a>
            <a href="#" onclick="jQuery('#content_tbl').treetable('collapseAll'); return false;" class="btn btn-sm tb3-btn-subtle"><i class="fa fa-square-minus" aria-hidden="true"></i> <{$smarty.const._MD_TADBOOK3_CLOSED_ALL}></a>
            <a href="https://www.addtoany.com/add_to/printfriendly?linkurl=<{$xoops_url}>%2Fmodules%2Ftad_book3%2Fhtml_all.php%3Ftbsn%3D<{$tbsn|default:''}>&amp;linkname=" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success">
                <i class="fa fa-file-pdf" aria-hidden="true"></i><span class="visually-hidden">（另開新視窗）</span>
                <{$smarty.const._MD_TADBOOK3_DL_HTML}> &amp;
                <{$smarty.const._MD_TADBOOK3_DL_PDF}>
            </a>
        </div>
    </div>

    <{if $total_time|default:false}>
        <div class="alert alert-success">
            <{$view_info|default:''}>
        </div>
    <{/if}>
    <form action="index.php" method="post">
        <div class="table-responsive" tabindex="0" role="region" aria-label="<{$book_content|default:''|escape}>">
        <table id="content_tbl" class="table tb3-table">
            <caption class="visually-hidden"><{$book_content|default:''|escape}></caption>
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

                            <a href="<{$xoops_url}>/modules/tad_book3/page.php?tbsn=<{$tbsn|default:''}>&tbdsn=<{$doc.tbdsn}>"><{$doc.title|escape}></a>
                        </span>
                    </td>
                    <td style="font-size: 0.8rem; color: #444444; text-align: right;white-space: nowrap;">
                        <{if $doc.time|default:false}>
                            <{if $doc.percentage==100}>
                                <span style="padding: 0 0.125rem; color: #188038;"><i class="fa fa-check-circle" aria-hidden="true"></i></span>
                            <{/if}>
                            <{if $doc.percentage|default:false}>
                                <span style="padding:0px;color: <{if $doc.percentage==100}>#1a73e8<{elseif $doc.percentage >= 75}>#007b83<{elseif $doc.percentage >= 50}>#856404<{elseif $doc.percentage >= 25}>#a52a2a<{else}>#555555<{/if}>;">
                                    <i class="fa fa-chart-column" aria-hidden="true"></i>
                                    <{$doc.percentage}>%
                                </span>
                            <{/if}>
                            <i class="fa fa-clock" aria-hidden="true"></i>
                            <{$doc.time}>
                        <{/if}>
                    </td>
                    <td style="font-size: 0.8rem; color: #444444; text-align: right;white-space: nowrap;">
                        <{$doc.count|escape}>
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <{$doc.last_modify_date|escape}>
                    </td>

                    <{if $my|default:false}>
                        <td style="white-space: nowrap;">
                            <a href="<{$xoops_url}>/modules/tad_book3/post.php?op=tad_book3_docs_form&tbdsn=<{$doc.tbdsn}>" class="btn btn-sm btn-warning" aria-label="<{$smarty.const._TAD_EDIT}> <{$doc.title|escape}>"><i class="fa fa-pencil" aria-hidden="true"></i>  <{$smarty.const._TAD_EDIT}></a>

                            <button type="submit" formaction="index.php" formmethod="post" name="op" value="change_enable" class="btn btn-sm <{if $doc.enable=='1'}>btn-secondary<{else}>btn-success<{/if}>" aria-label="<{if $doc.enable=='1'}><{$smarty.const._TAD_UNABLE}><{else}><{$smarty.const._TAD_ENABLE}><{/if}> <{$doc.title|escape}>" onclick="this.form.enable.value='<{if $doc.enable=='1'}>0<{else}>1<{/if}>';this.form.tbdsn.value='<{$doc.tbdsn}>';"><{if $doc.enable=='1'}><{$smarty.const._TAD_UNABLE}><{else}><{$smarty.const._TAD_ENABLE}><{/if}></button>

                            <{if $doc.have_sub == 0}>
                                <a href="javascript:delete_tad_book3_docs_func(<{$doc.tbdsn}>);" class="btn btn-sm btn-danger" aria-label="<{$smarty.const._TAD_DEL}> <{$doc.title|escape}>"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                            <{/if}>
                        </td>
                    <{/if}>

                </tr>
            <{/foreach}>
            </tbody>
        </table>
        </div>
        <{if $my|default:false}>
            <div class="bar">
                <input type="hidden" name="tbsn" value="<{$tbsn|default:''}>">
                <input type="hidden" name="enable" value="">
                <input type="hidden" name="tbdsn" value="">
                <{$token|default:''}>
                <button type="submit" name="op" value="update_docs_sort" class="btn btn-primary"><{$smarty.const._MD_TADBOOK3_MODIFY_ORDER}></button>
            </div>
        <{/if}>
    </form>
<{/if}>