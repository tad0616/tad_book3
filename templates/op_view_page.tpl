<{if $needpasswd=='1'}>
    <h3 class="visually-hidden">Need Password</h3>
    <div class="alert alert-danger">
        <form action="page.php" method="post" id="myForm">
            <div class="input-group">
                <label class="input-group-text" for="tad_book3_passwd"><{$smarty.const._MD_TADBOOK3_INPUT_PASSWD}></label>
                <input type="password" name="passwd" id="tad_book3_passwd" class="form-control" autocomplete="current-password">
                <input type="hidden" name="tbsn" value="<{$tbsn|default:''}>">
                <input type="hidden" name="op" value="check_passwd">
                <{$token|default:''}>
                <button type="submit" class="btn btn-primary">
                <i class="fa fa-floppy-disk" aria-hidden="true"></i>  <{$smarty.const._TAD_SUBMIT}>
                </button>
            </div>
        </form>
    </div>

<{else}>

    <div class="row" style="background-image: url('images/relink_bg.gif'); padding: 10px 0px;">
        <div class="col-sm-4 text-start">
            <{$p|default:''}>
        </div>
        <div class="col-sm-4 text-center">
            <span id="select_hint" class="visually-hidden">選擇後會自動跳轉頁面</span>
            <select aria-describedby="select_hint" onChange="window.location.href='page.php?tbsn=<{$tbsn|default:''}>&tbdsn='+this.value" class="form-select" title="請選擇文件，選擇後會自動跳轉頁面" aria-label="Select Document">
                <{$doc_select|default:''}>
            </select>
        </div>
        <div class="col-sm-4 text-end">
            <{$n|default:''}>
        </div>
    </div>


    <div class="row page">
        <div class="col-sm-12">
            <div class="page_title">
                <{if $book_title|default:false}>
                    <a href="index.php?op=list_docs&tbsn=<{$tbsn|default:''}>"><{$book_title|default:''|escape}></a>
                <{else}>
                    <a href="index.php?op=list_docs&tbsn=<{$tbsn|default:''}>"><{$tbsn|default:''}></a>
                <{/if}>
            </div>
            <div class="page_content">
                <{if $doc_sort_level|default:false}>
                    <h<{$doc_sort_level|default:''}>>
                        <{$doc_sort_main|default:''|escape}>
                        <{$title|default:''|escape}>
                    </h<{$doc_sort_level|default:''}>>
                <{else}>
                    <h3 class="visually-hidden">Empty Title</h3>
                <{/if}>

                <{if $player|default:false}>
                    <{if $now_uid|default:false}>
                        <{if $view_video|default:false}>
                            <{if $view_video_ts && $view_video_ts > $now}>
                                <div class="card bg-dark text-white">
                                    <img class="card-img" src="<{$video_thumb|default:''}>" alt="<{$smarty.const._MD_TADBOOK3_CANT_VIEW_VIDEO}>">
                                    <div class="card-img-overlay row align-items-center justify-content-center text-center">
                                        <div class="alert alert-danger">
                                            <h2 class="card-title"><{$smarty.const._MD_TADBOOK3_VIDEO_DATE|sprintf:$view_video_date}></h2>
                                        </div>
                                    </div>
                                </div>
                            <{else}>
                                <{$player|default:''}>
                            <{/if}>
                        <{else}>
                            <div class="card bg-dark text-white">
                                <img class="card-img" src="<{$video_thumb|default:''}>" alt="<{$smarty.const._MD_TADBOOK3_CANT_VIEW_VIDEO}>">
                                <div class="card-img-overlay row align-items-center justify-content-center text-center">
                                    <div class="alert alert-danger">
                                        <h2 class="card-title"><{$smarty.const._MD_TADBOOK3_CANT_VIEW_VIDEO}></h2>
                                        <p class="card-text"><{$smarty.const._MD_TADBOOK3_NOT_VIEW_VIDEO_GROUP|sprintf:$video_group_txt}></p>
                                    </div>
                                </div>
                            </div>
                        <{/if}>
                    <{else}>
                        <div class="card bg-dark text-white">
                            <img class="card-img" src="<{$video_thumb|default:''}>" alt="<{$smarty.const._MD_TADBOOK3_CANT_VIEW_VIDEO}>">
                            <div class="card-img-overlay row align-items-center justify-content-center text-center">
                                <div class="alert alert-danger">
                                    <h2 class="card-title"><{$smarty.const._MD_TADBOOK3_CANT_VIEW_VIDEO}></h2>
                                    <p class="card-text"><{$smarty.const._MD_TADBOOK3_LOGIN_TO_VIEW_VIDEO}></p>
                                </div>
                            </div>
                        </div>
                    <{/if}>
                <{/if}>
                <{$content|default:''}>
            </div>
        </div>
    </div>

    <div class="row" style="background-image: url(images/relink_bg.gif); padding: 10px 0px;">
        <div class="col-sm-4 text-start">
            <{$p|default:''}>
        </div>
        <div class="col-sm-4 text-center">
            <span id="select_hint2" class="visually-hidden">選擇後會自動跳轉頁面</span>
            <select aria-describedby="select_hint2" onChange="window.location.href='page.php?tbsn=<{$tbsn|default:''}>&tbdsn='+this.value" class="form-select" title="請選擇文件，選擇後會自動跳轉頁面" aria-label="Select Document">
                <{$doc_select|default:''}>
            </select>
        </div>
        <div class="col-sm-4 text-end">
            <{$n|default:''}>
        </div>
    </div>

    <br>

    <div class="row">
        <div class="col-sm-6" style="text-align:left;vertical-align:bottom;">
            <a href="https://www.addtoany.com/add_to/printfriendly?linkurl=<{$xoops_url}>%2Fmodules%2Ftad_book3%2Fhtml.php%3Ftbdsn%3D<{$tbdsn|default:''}>&amp;linkname="
                target="_blank" rel="noopener noreferrer">
                <i class="fa fa-file-pdf" aria-hidden="true"></i><span class="visually-hidden">（另開新視窗）</span>
                <{$smarty.const._MD_TADBOOK3_DL_HTML}> &
                <{$smarty.const._MD_TADBOOK3_DL_PDF}>
            </a>

            <a href="<{$xoops_url}>/modules/tad_book3/markdown.php?tbdsn=<{$tbdsn|default:''}>">
                <i class="fa fa-github-alt" aria-hidden="true"></i>
                <{$smarty.const._MD_TADBOOK3_DL_MARKDOWN}>
            </a>
        </div>
        <div class="col-sm-6" style="text-align:right;vertical-align:bottom;">
            <{if $use_social_tools|default:false}>
                <{$push_url|default:''}>
            <{/if}>
        </div>
    </div>
<{/if}>