<div class="container-fluid mod-tad-book3 mod-tad-book3-admin">
    <div id="save_msg" role="status" aria-live="polite"></div>
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="tb3-admin-sidebar">
                <h2 class="tb3-admin-sidebar-title"><{$smarty.const._MA_TADBOOK3_TBCSN_MENU}></h2>
                <{$ztree_code|default:''}>

                <div class="d-grid gap-2 mt-3">
                    <a href="main.php?op=tad_book3_cate_form" class="btn btn-primary w-100">
                        <i class="fa fa-folder-plus" aria-hidden="true"></i> <{$smarty.const._MA_TADBOOK3_ADD_CATE}>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-9">
            <{if $now_op=="tad_book3_cate_form"}>
                <{include file="$xoops_rootpath/modules/tad_book3/templates/op_`$now_op`.tpl"}>
            <{else}>
                <div class="tb3-admin-header">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h2 class="tb3-admin-title">
                                <{if $tbcsn && $cate.title|default:'' != ''}>
                                    <{$cate.title|escape}>
                                <{else}>
                                    <{$smarty.const._MA_TADBOOK3_ALL_BOOKS}>
                                <{/if}>
                            </h2>
                            <span class="tb3-badge tb3-badge-soft">
                                <{$smarty.const._MA_TADBOOK3_TOTAL_COUNT|sprintf:$book_count|default:0}>
                            </span>
                        </div>
                        <{if $tbcsn && $cate.title|default:'' != '' && $cate.count|default:0 > 0}>
                            <p id="del_cate_reason" class="tb3-hint mb-0 mt-1">
                                <i class="fa fa-circle-info" aria-hidden="true"></i> <{$smarty.const._MA_TADBOOK3_DEL_CATE_DISABLED}>
                            </p>
                        <{/if}>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=tad_book3_form" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MA_TADBOOK3_ADD_BOOK}>
                        </a>
                        <{if $tbcsn && $cate.title|default:'' != ''}>
                            <a href="main.php?op=tad_book3_cate_form&tbcsn=<{$tbcsn|default:''}>" class="btn btn-sm btn-warning" aria-label="<{$smarty.const._TAD_EDIT}> <{$cate.title|escape}>">
                                <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                            </a>
                            <{if $cate.count|default:0 > 0}>
                                <span class="d-inline-block" title="<{$smarty.const._MA_TADBOOK3_DEL_CATE_DISABLED}>">
                                    <button type="button" class="btn btn-sm btn-danger" disabled aria-describedby="del_cate_reason" aria-label="<{$smarty.const._TAD_DEL}> <{$cate.title|escape}>">
                                        <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                    </button>
                                </span>
                            <{else}>
                                <a href="javascript:delete_tad_book3_cate_func(<{$cate.tbcsn}>);" class="btn btn-sm btn-danger" aria-label="<{$smarty.const._TAD_DEL}> <{$cate.title|escape}>">
                                    <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                </a>
                            <{/if}>
                        <{/if}>
                    </div>
                </div>

                <{if $tbcsn && $cate.description|default:false}>
                    <div class="tb3-admin-desc"><{$cate.description}></div>
                <{/if}>

                <{if $books}>
                    <table id="tad_book3_admin_table"
                        class="table"
                        data-toggle="table"
                        data-pagination="true"
                        data-page-size="20"
                        data-page-list="[10, 20, 50, 100, All]"
                        data-search="true"
                        data-mobile-responsive="true"
                        data-sticky-header="true">
                        <caption class="visually-hidden"><{$smarty.const._MA_TADBOOK3_TITLE}></caption>
                        <thead>
                            <tr>
                                <th scope="col" data-sortable="true" class="text-nowrap"><{$smarty.const._MA_TADBOOK3_TITLE}></th>
                                <th scope="col" data-sortable="true" class="text-nowrap"><{$smarty.const._MA_TADBOOK3_READ_GROUP}></th>
                                <th scope="col" data-sortable="true" class="text-nowrap"><{$smarty.const._MA_TADBOOK3_VIDEO_GROUP}></th>
                                <th scope="col" data-sortable="true" class="text-nowrap"><{$smarty.const._MA_TADBOOK3_AUTHOR}></th>
                                <th scope="col" data-sortable="false" class="text-nowrap"><{$smarty.const._TAD_FUNCTION}></th>
                            </tr>
                        </thead>
                        <tbody>
                            <{foreach from=$books item=book}>
                                <tr>
                                    <td>
                                        <a href="<{$xoops_url}>/modules/tad_book3/index.php?tbsn=<{$book.tbsn}>" class="fw-semibold text-decoration-none"><{$book.title|escape}></a>
                                        <div class="small tb3-muted mt-1">
                                            <{$smarty.const._MA_TADBOOK3_COUNTER}>: <{$book.counter|escape}> &middot; <{$book.create_date|escape}>
                                        </div>
                                    </td>
                                    <td><{$book.read_groups|escape}></td>
                                    <td><{$book.video_groups|escape}></td>
                                    <td><{$book.author|escape}></td>
                                    <td>
                                        <div class="tb3-action-group">
                                            <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=tad_book3_form&tbsn=<{$book.tbsn}>" class="btn btn-sm btn-outline-dark" id="update<{$book.tbsn}>" aria-label="<{$smarty.const._TAD_EDIT}> <{$book.title|escape}>">
                                                <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                                            </a>
                                            <a href="javascript:delete_tad_book3_func(<{$book.tbsn}>);" class="btn btn-sm btn-danger" id="del<{$book.tbsn}>" aria-label="<{$smarty.const._TAD_DEL}> <{$book.title|escape}>">
                                                <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <{/foreach}>
                        </tbody>
                    </table>
                <{else}>
                    <div class="tb3-admin-desc text-center py-4">
                        <p class="mb-0 fw-semibold"><{$smarty.const._MA_TADBOOK3_NO_BOOKS}></p>
                    </div>
                <{/if}>
            <{/if}>
        </div>
    </div>
</div>
