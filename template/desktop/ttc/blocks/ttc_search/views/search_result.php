<?php
/**
 * @author quocdaijr
 * @time 16:19, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<div class="list-news">
</div>
<?php if($hasNextPage === true): ?>
    <div class="tool-bar">
        <button type="button" class="btn-date btn-more">Xem thêm <i aria-hidden="true" class="fa fa-angle-down"></i></button>
        <span id="loading" style="display: none;">Loading ...</span>
        <input type="hidden" id="page_number" value="<?php echo !empty($page_number) ? $page_number : 1;?>">
    </div>
<?php endif; ?>
<?php
$q = q()->get('q');
$_t = $this->context->page['slug'];
$_n = $this->context->block['block_id'];
$_r = $this->context->id;
$_token = z()->request->getCsrfToken();
$script = <<<JS
        $(document).ready(function(e){
            $('input[name="q"]').val('$q');
             var u = AppConfig.idDomain+"/page?slug=$_t&q=$q&ajax=$_n---$_r";
               $.ajax({
            type: "GET",
            url: u,
            data: {
                page_number: 1,
                _csrf: "$_token"
            },
            beforeSend: function () {
              $('#modalSuccess').modal('show');
            setTimeout(function() {
                $('#modalSuccess').modal('hide');
            }, 2000);
            },
            success: function (e) {
                $('.list-news').html(e.data);
            },
            error: function(e) {
                console.log(e);
            }
        }).done(function(e){
            if(e.hasNextPage === true) {
                $(".btn-more").show();
            }
        });
       $(document).on('click', 'button.btn-more', function(){
            var o = parseInt($("#page_number").val()) + 1;
            var u = AppConfig.idDomain+"/page?slug=$_t&q=$q&ajax=$_n---$_r";
            $.ajax({
                type: "GET",
                url: u,
                data: {
                    page_number: o,
                    _csrf: "$_token"
                },
                beforeSend: function () {
                    $("#loading").show();
                    $(".btn-more").hide();
                },
                success: function (e) {
                    $('.list-news').append(e.data);
                    $('#page_number').val(e.page_number);
                },
                error: function(e) {
                    console.log(e);
                }
            }).done(function(e){
                $("#loading").hide();
                if(e.hasNextPage === true) {
                    $(".btn-more").show();
                }
            });
    });
});
JS;
$this->registerJs($script, \yii\web\View::POS_READY);
?>
