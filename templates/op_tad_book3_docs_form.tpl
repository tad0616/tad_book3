<div class="tb3-form-panel">
<h2 class="tb3-cate-heading mb-4"><{$smarty.const._MD_INPUT_DOC_FORM}></h2>

<form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data">
    <{$token|default:''}>

    <div class="row mb-3">
        <label class="col-sm-1 col-form-label text-md-end" for="tbsn">
            <{$smarty.const._MD_TADBOOK3_TITLE}>
        </label>
        <div class="col-sm-5">
            <select name="tbsn" id="tbsn" class="form-select">
                <{$book_select|default:''}>
            </select>
        </div>

        <span class="col-sm-1 col-form-label text-md-end" id="doc_enable_label">
            <{$smarty.const._MD_TADBOOK3_STATUS}>
        </span>
        <div class="col-sm-2" role="radiogroup" aria-labelledby="doc_enable_label">
            <div class="form-check-inline">
                <label class="form-check-label">
                    <input class="form-check-input" type="radio" name="enable" id="enable1" value="1" <{if $enable=="1"}>checked<{/if}>>
                    <{$smarty.const._MD_TADBOOK3_ENABLE}>
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label">
                    <input class="form-check-input" type="radio" name="enable" id="enable0" value="0" <{if $enable=="0"}>checked<{/if}>>
                    <{$smarty.const._MD_TADBOOK3_UNABLE}>
                </label>
            </div>
        </div>
        <label class="col-sm-1 col-form-label text-md-end" for="from_tbdsn">
            <{if $from_tbdsn|default:false}>
                <a href="page.php?tbdsn=<{$from_tbdsn|default:''}>" target="_blank" rel="noopener noreferrer"><{$smarty.const._MD_TADBOOK3_FROM_TBDSN}><span class="visually-hidden">（另開新視窗）</span></a>
            <{else}>
                <{$smarty.const._MD_TADBOOK3_FROM_TBDSN}>
            <{/if}>
        </label>
        <div class="col-sm-2">
            <input type="text" name="from_tbdsn" id="from_tbdsn" value="<{$from_tbdsn|default:''|escape}>" class="form-control" placeholder="<{$smarty.const._MD_TADBOOK3_FROM_TBDSN_DESC}>">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-1 col-form-label text-md-end" for="title">
            <{$smarty.const._MD_TADBOOK3_DOC_TITLE}>
        </label>
        <div class="col-sm-5">
            <input type="text" name="title" id="title" value="<{$title|default:''|escape}>" class="form-control" placeholder="<{$smarty.const._MD_TADBOOK3_DOC_TITLE}>">
        </div>

        <span class="col-sm-1 col-form-label text-md-end">
        <{$smarty.const._MD_TADBOOK3_CATEGORY}>
        </span>
        <div class="col-sm-5">
            <select name="category" size=1 class="form-select" style="width: 23%; display: inline;" aria-label="<{$smarty.const._MD_TADBOOK3_CATEGORY}> 1">
                <{$category_menu_category|default:''}>
            </select>
            <input type="hidden" name="category_old" value="<{$category|default:''}>">
            <select name="page" size=1 class="form-select" style="width: 23%; display: inline;" aria-label="<{$smarty.const._MD_TADBOOK3_CATEGORY}> 2">
                <{$category_menu_page|default:''}>
            </select>
            <input type="hidden" name="page_old" value="<{$page|default:''}>">
            <select name="paragraph" size=1 class="form-select" style="width: 23%; display: inline;" aria-label="<{$smarty.const._MD_TADBOOK3_CATEGORY}> 3">
                <{$category_menu_paragraph|default:''}>
            </select>
            <input type="hidden" name="paragraph_old" value="<{$paragraph|default:''}>">
            <select name="sort" size=1 class="form-select" style="width: 23%; display: inline;" aria-label="<{$smarty.const._MD_TADBOOK3_CATEGORY}> 4">
                <{$category_menu_sort|default:''}>
            </select>
            <input type="hidden" name="sort_old" value="<{$sort|default:''}>">
        </div>
    </div>


    <div class="row mb-3">
        <div class="col-sm-12">
        <{$editor|default:''}>
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-1 col-form-label text-md-end" for="video">
            <{$smarty.const._MD_TADBOOK3_MP4}>
        </label>
        <div class="col-sm-11">
            <{$upform|default:''}>
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-1 col-form-label text-md-end" for="video_vtt">
            <{$smarty.const._MD_TADBOOK3_VTT}>
        </label>
        <div class="col-sm-11">
            <{$upform_vtt|default:''}>
        </div>
    </div>

    <{if $upform_pic|default:false}>
        <div class="row mb-3">
            <label class="col-sm-1 col-form-label text-md-end" for="video_thumb">
                <{$smarty.const._MD_TADBOOK3_SCREENSHOT}>
            </label>
            <div class="col-sm-11">
                <{$upform_pic|default:''}>
            </div>
        </div>
    <{/if}>

    <div class="row mb-3">
        <label class="col-sm-1 col-form-label text-md-end" for="read_group">
            <{$smarty.const._MD_TADBOOK3_READ_GROUP}>
        </label>
        <div class="col-md-3">
            <{$group_menu|default:''}>
        </div>
        <div class="col-md-7">
            <ol>
                <li><{$smarty.const._MD_TADBOOK3_READ_GROUP}><{$smarty.const._MD_TADBOOK3_START_DATE_SETUP}>
                    <table class="table table-sm">
                        <caption class="visually-hidden"><{$smarty.const._MD_TADBOOK3_READ_GROUP}><{$smarty.const._MD_TADBOOK3_START_DATE_SETUP}></caption>
                        <thead class="visually-hidden">
                            <tr>
                                <th scope="col"><{$smarty.const._MD_TADBOOK3_READ_GROUP}></th>
                                <th scope="col"><{$smarty.const._MD_TADBOOK3_START_DATE_SETUP}></th>
                            </tr>
                        </thead>
                        <tbody>
                            <{foreach from=$read_group_arr key=i item=gid name=read_group_arr}>
                                <{if $gid==''}>
                                    <tr>
                                        <th scope="row" class="fw-normal" style="width:30%"><{$smarty.const._MD_TADBOOK3_ALL_GROUP}></th>
                                        <td style="width:70%"><input class="form-control form-control-sm" type="text" name="read_group_date[]" aria-label="<{$smarty.const._MD_TADBOOK3_ALL_GROUP}>" onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm:ss' , startDate:'%y-%M-%d %H:%m:00}'})" value="<{if $read_group_date.0}><{$read_group_date.0.0|escape}><{else}><{$now|default:''|escape}><{/if}>"></td>
                                    </tr>
                                <{else}>
                                    <tr>
                                        <th scope="row" class="fw-normal" style="width:30%"><{$groups.$gid|escape}></th>
                                        <td style="width:70%"><input class="form-control form-control-sm" type="text" name="read_group_date[<{$gid|default:''}>]" aria-label="<{$groups.$gid|escape}>" onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm:ss' , startDate:'%y-%M-%d %H:%m:00}'})" value="<{if $read_group_date.$gid}><{$read_group_date.$gid.0|escape}><{else}><{$now|default:''|escape}><{/if}>"></td>
                                    </tr>
                                <{/if}>
                            <{/foreach}>
                        </tbody>
                    </table>
                </li>
            </ol>
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-1 col-form-label text-md-end" for="video_group">
            <{$smarty.const._MD_TADBOOK3_VIDEO_GROUP}>
        </label>
        <div class="col-md-3">
            <{$video_group_menu|default:''}>
        </div>
        <div class="col-md-7">
            <ol>
                <li><{$smarty.const._MD_TADBOOK3_VIDEO_GROUP}><{$smarty.const._MD_TADBOOK3_START_DATE_SETUP}>
                    <table class="table table-sm">
                        <caption class="visually-hidden"><{$smarty.const._MD_TADBOOK3_VIDEO_GROUP}><{$smarty.const._MD_TADBOOK3_START_DATE_SETUP}></caption>
                        <thead class="visually-hidden">
                            <tr>
                                <th scope="col"><{$smarty.const._MD_TADBOOK3_VIDEO_GROUP}></th>
                                <th scope="col"><{$smarty.const._MD_TADBOOK3_START_DATE_SETUP}></th>
                            </tr>
                        </thead>
                        <tbody>
                            <{foreach from=$video_group_arr key=i item=gid name=video_group_arr}>
                                <{if $gid==''}>
                                    <tr>
                                        <th scope="row" class="fw-normal" style="width:30%"><{$smarty.const._MD_TADBOOK3_ALL_GROUP}></th>
                                        <td style="width:70%"><input class="form-control form-control-sm" type="text" name="video_group_date[]" aria-label="<{$smarty.const._MD_TADBOOK3_ALL_GROUP}>" onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm:ss' , startDate:'%y-%M-%d %H:%m:00}'})" value="<{if $video_group_date.0}><{$video_group_date.0.0|escape}><{else}><{$now|default:''|escape}><{/if}>"></td>
                                    </tr>
                                <{else}>
                                    <tr>
                                        <th scope="row" class="fw-normal" style="width:30%"><{$groups.$gid|escape}></th>
                                        <td style="width:70%"><input class="form-control form-control-sm" type="text" name="video_group_date[<{$gid|default:''}>]" aria-label="<{$groups.$gid|escape}>" onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm:ss' , startDate:'%y-%M-%d %H:%m:00}'})" value="<{if $video_group_date.$gid}><{$video_group_date.$gid.0|escape}><{else}><{$now|default:''|escape}><{/if}>"></td>
                                    </tr>
                                <{/if}>
                            <{/foreach}>
                        </tbody>
                    </table>
                </li>
            </ol>
        </div>
    </div>

    <div class="row mb-3">
        <span class="col-sm-1 col-form-label text-md-end">
            <{$smarty.const._MD_TADBOOK3_ABOUT}>
        </span>
        <div class="col-md-10">
            <ol>
            <li><{$smarty.const._MD_TADBOOK3_ABOUT_1}></li>
            <li><{$smarty.const._MD_TADBOOK3_ABOUT_2}></li>
            <{if $tbdsn|default:false}>
                <li><{$smarty.const._MD_TADBOOK3_ABOUT_3}>
                    <div class="form-check-inline">
                        <label class="form-check-label">
                            <input class="form-check-input" type="checkbox" name="update_child_power" value="1" checked>
                            <{$smarty.const._MD_TADBOOK3_APPLY_ALL}>
                        </label>
                    </div>
                </li>
            <{/if}>
            </ol>
        </div>
    </div>


    <div class="tb3-form-actions">
        <input type="hidden" name="tbdsn" value="<{$tbdsn|default:''}>">
        <input type="hidden" name="op" value="<{$op|default:''}>">
        <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
    </div>

</form>
</div>
