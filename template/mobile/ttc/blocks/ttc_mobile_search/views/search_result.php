<section class="content">
    <div class="hightlight hightlight-search">
        <div class="container">
            <span class="border-m"></span>
            <ul class="list-news">
            </ul>
            <?php if ($hasNextPage === true) : ?>
                <div class="tool-bar loadmore-category" style="padding-bottom: 10px">
                    <a href="javascript:void(0)" title="" id="btm-readmore1" class="btn-readmore-1">Xem thêm</a>
                    <span id="loading" style="display: none;">Loading ...</span>
                    <!--default page when page load success is one-->
                    <input type="hidden" id="page_number" value="<?php echo !empty($page_number) ? $page_number : 1?>">
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
$q = q()->get('q');
$_t = $this->context->page['slug'];
$_n = $this->context->block['block_id'];
$_r = $this->context->id;
$_token = z()->request->getCsrfToken();
$script = <<<JS
        $(document).ready(function(e){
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
                getCountComment();
            },
            error: function(e) {
                console.log(e);
            }
            }).done(function(e){
                if(e.hasNextPage === true) {
                    $(".btn-more").show();
                }
            });
        });
        $(document).on('click', '#btm-readmore1', function(){
            var o = parseInt($("#page_number").val()) + 1;
              var u = AppConfig.idDomain+"/page?slug=$_t&q=$q&ajax=$_n---$_r";
            $.ajax({
                type: "GET",
                url: u,
                data: {
                    page_number: o
                },
                beforeSend: function () {
                    $("#loading").show();
                    $("#btm-readmore1").hide();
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
                    $("#btm-readmore1").show();
                    $("#btm-readmore1").css("color","#fff");
                }
            });
        });
JS;
$this->registerJs($script, \yii\web\View::POS_READY);
?>
