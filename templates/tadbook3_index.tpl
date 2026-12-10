<{$toolbar|default:''}>
<{include file="$xoops_rootpath/modules/tad_book3/templates/op_`$now_op`.tpl"}>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.bootstrap && bootstrap.Tooltip) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                new bootstrap.Tooltip(el);
            });
        }
    });
</script>
