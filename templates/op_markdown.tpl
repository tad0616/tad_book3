<h2 class="visually-hidden">MarkDown</h2>

<{if $needpasswd=='1'}>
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
        <div class="col-sm-4 text-start"><{$p|default:''}></div>
        <div class="col-sm-4 text-center">
            <span id="select_hint" class="visually-hidden">選擇後會自動跳轉頁面</span>
            <select aria-describedby="select_hint" onChange="window.location.href='markdown.php?tbdsn='+this.value" class="form-select" title="請選擇文件，選擇後會自動跳轉頁面" aria-label="Select Document">
            <{$doc_select|default:''}>
            </select>
        </div>
        <div class="col-sm-4 text-end"><{$n|default:''}></div>
    </div>

    <label class="visually-hidden" for="markdown">markdown code</label>
    <textarea name="markdown" id="markdown" rows="50" class="form-control"><{$markdown|default:''|escape}></textarea>
<{/if}>
