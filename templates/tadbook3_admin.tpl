<div class="container-fluid">
    <div id="save_msg"></div>
    <div class="row">
        <div class="col-sm-3">
            <{$ztree_code|default:''}>

            <{if $tbcsn!="" and $now_op!="tad_book3_cate_form"}>
                <div>
                    <h3 class="my"><{$cate.title|escape}></h3>
                    <ul>
                        <li style="line-height:2;"><{$smarty.const._MA_TADBOOK3_COUNT}><{$smarty.const._TAD_FOR}><{$total|default:''}></li>
                    </ul>
                </div>
            <{/if}>

            <div class="text-center d-grid gap-2">
                <a href="main.php?op=tad_book3_cate_form" class="btn btn-info w-100"><{$smarty.const._MA_TADBOOK3_ADD_CATE}></a>
            </div>
        </div>
        <div class="col-sm-9">
            <{if $tbcsn!="" and $now_op!="tad_book3_cate_form"}>
                <div class="row">
                    <div class="col-sm-4">
                    <h3>
                        <{$cate.title|escape}>
                    </h3>
                    </div>
                    <div class="col-sm-8 text-end">
                    <div style="margin-top: 10px;">
                        <{if $now_op!="tad_book3_cate_form" and $tbcsn}>
                        <a href="javascript:delete_tad_book3_cate_func(<{$cate.tbcsn}>);" class="btn btn-sm btn-danger <{if $cate.count > 0}>disabled<{/if}>"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                        <a href="main.php?op=tad_book3_cate_form&tbcsn=<{$tbcsn|default:''}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i>  <{$smarty.const._TAD_EDIT}></a>
                        <{/if}>
                    </div>
                    </div>
                </div>

                <{if $cate.description|default:false}>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="alert alert-success"><{$cate.description}></div>
                        </div>
                    </div>
                <{/if}>
            <{/if}>

            <{if $now_op=="tad_book3_cate_form"}>
                <{include file="$xoops_rootpath/modules/tad_book3/templates/op_`$now_op`.tpl"}>
            <{elseif $books}>
                <form action="main.php" method="post" role="form">
                    <table class="table table-striped table-bordered">
                    <caption class="visually-hidden"><{$smarty.const._MA_TADBOOK3_TITLE}></caption>
                    <thead>
                    <tr>
                        <th scope="col" class="text-nowrap"><{$smarty.const._MA_TADBOOK3_TITLE}></th>
                        <th scope="col" class="text-nowrap"><{$smarty.const._MA_TADBOOK3_READ_GROUP}></th>
                        <th scope="col" class="text-nowrap"><{$smarty.const._MA_TADBOOK3_VIDEO_GROUP}></th>
                        <th scope="col" class="text-nowrap"><{$smarty.const._MA_TADBOOK3_AUTHOR}></th>
                        <th scope="col" class="text-nowrap"><{$smarty.const._TAD_FUNCTION}></th>
                    </tr>
                    </thead>
                    <tbody>
                        <{foreach from=$books item=book}>
                        <tr>
                            <td>
                            <a href="<{$xoops_url}>/modules/tad_book3/index.php?tbsn=<{$book.tbsn}>"><{$book.title|escape}></a>
                            <span style="color:#595959;font-size: 75%;"> (<{$book.counter|escape}>)</span>
                            <{$book.create_date|escape}>
                            </td>
                            <td><{$book.read_groups|escape}></td>
                            <td><{$book.video_groups|escape}></td>
                            <td><{$book.author|escape}></td>
                            <td>
                            <a href="javascript:delete_tad_book3_func(<{$book.tbsn}>);" class="btn btn-sm btn-danger" id="del<{$book.tbsn}>"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                            <a href="<{$xoops_url}>/modules/tad_book3/index.php?op=tad_book3_form&tbsn=<{$book.tbsn}>" class="btn btn-sm btn-info" id="update<{$book.tbsn}>"><i class="fa fa-pencil" aria-hidden="true"></i>  <{$smarty.const._TAD_EDIT}></a>
                            </td>
                        </tr>
                        <{/foreach}>
                    </tbody>
                    </table>
                    <{$bar|default:''}>
                </form>
            <{else}>
                <div class="alert alert-danger text-center">
                    <h3><{$smarty.const._MA_TADBOOK3_NO_BOOKS}></h3>
                </div>
            <{/if}>
        </div>
    </div>
</div>