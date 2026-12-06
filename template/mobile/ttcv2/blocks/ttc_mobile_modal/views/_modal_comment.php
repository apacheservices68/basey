<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
?>
<!--Modal comment-->
<div class="modal" id="commentModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content animate-bottom"> <!-- class gọi animation nè -->
            <div class="modal-header">
                <h4 class="modal-title"> Bình luận</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                        class="icon icon-close-popup"></i></button>
            </div>
            <div class="modal-body">
                <article class="detail comment--main" id="detail-content">
                    <div class="detail-comment mt">
                        <div class="comment-write mb-3">

                        </div>
                        <ul class="wrapper-comment">
                        </ul>
                    </div>
                </article>
                <div class="list-in-term">
                    <?= $this->render('news_list_popup',['data'=>$data])?>
                    <?php if ($hasNextPage === true) : ?>
                     <article class="detail detail-holder">
                                    <div class="author_1">
                                        <a class="img-author" href="#"><img src="" alt=""><strong></strong></a>
                                        <a href="#"></a>
                                    </div>
                                    <div class="detail-image-outer">
                                    </div>
                                    <ul class="bar d-flex">
                                        <li class="bar-love"><span></span></li>
                                        <li class="bar-comment"><span></span> <span></span></li>
                                    </ul>
                                    <ul class="tool-bar tool-full justify-content-around">
                                        <li></li>
                                        <li></li>
                                        <li></li>
                                    </ul>
                                    <div class="detail-comment">
                                        <ul class="wrapper-comment">
                                            <li class="comment">
                                                <span class="comment-avatar"></span>
                                                <div class="comment-media">
                                                    <div class="comment-content">
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="comment">
                                                <span class="comment-avatar"></span>
                                                <div class="comment-media">
                                                    <div class="comment-content">
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </article>
                        <button class="btn-more-down" style="display: none; background-size: 55px;"></button>
                      <input type="hidden" class="page_number2" value="1">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Modal child comment-->
<div class="modal" id="commentChildModal">
<div class="modal-dialog" role="document">
    <div class="modal-content animate-bottom"> <!-- class gọi animation nè -->
        <div class="modal-header">
            <h4 class="modal-title"> Bình luận</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                        class="icon icon-close-popup"></i></button>
        </div>
        <div class="modal-body">
            <article class="detail comment--image">
                <div class="detail-comment">
                    <div class="comment-write mb-3">
                    </div>
                    <div class="wrapper-comment"></div>
                </div>
            </article>
            <div class="list-in-term">
                <?= $this->render('news_list_popup',['data'=>$data])?>
                <?php if ($hasNextPage === true) : ?>
                    <article class="detail detail-holder">
                        <div class="author_1">
                            <a class="img-author" href="#"><img src="" alt=""><strong></strong></a>
                            <a href="#"></a>
                        </div>
                        <div class="detail-image-outer">
                        </div>
                        <ul class="bar d-flex">
                            <li class="bar-love"><span></span></li>
                            <li class="bar-comment"><span></span> <span></span></li>
                        </ul>
                        <ul class="tool-bar tool-full justify-content-around">
                            <li></li>
                            <li></li>
                            <li></li>
                        </ul>
                        <div class="detail-comment">
                            <ul class="wrapper-comment">
                                <li class="comment">
                                    <span class="comment-avatar"></span>
                                    <div class="comment-media">
                                        <div class="comment-content">
                                        </div>
                                    </div>
                                </li>
                                <li class="comment">
                                    <span class="comment-avatar"></span>
                                    <div class="comment-media">
                                        <div class="comment-content">
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </article>
                    <button class="btn-more-down" style="display: none; background-size: 55px;"></button>
                    <input type="hidden" class="page_number2" value="1">
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</div>
<?php
$js = <<<JS
let isLoadingCm = false;
function loadMoreCommentAjax(target,callback){
    let o = parseInt($(target+' .page_number2').val()) + 1;
    let u = AppConfig.idDomain + "/page?slug="+ "$slug" +"&ajax="+ "$blockId" +"---"+ "$blockName" + "&tslug=" + "$tslug"+"&id="+$id;
    let data = {page_number: o};

    $.ajax({
        type: "GET",
        url: u,
        data: data,
        beforeSend: function (e) {
            $(target+' .btn-more-down').hide();
             $(target+' .detail-holder').fadeIn()
        },
        success: function (e) {
               setTimeout(()=>{
                    $(target+' .detail-holder').before(e.data);
                    $(target+' .page_number2').val(e.page_number);
                    if (e.data) {
                        new CountComment();
                        new CommentInTerm(target)
                          $(".modal-content .slide-tags,.slide-tags").not('.slick-initialized').slick({
                            variableWidth: true,
                            slidesToScroll: 3
                        })
                    }
                     if ($(target+' .page_number2').val() >= 3 ){
                            $(target+' .detail-holder').hide()
                            $(target+' .modal-body').unbind('scroll');
                            if(e.hasNextPage===true) {
                            $(target+' .btn-more-down').show();
                        }else {
                            $(target+' .btn-more-down').hide();
                        }
                    }
                    callback()
               },500)
        },
        error: function(e) {
           $(target+' .detail-holder').hide();
        }
    })
}
 $("#commentModal .modal-body").scroll(function() {
     if( $('#commentModal .detail-holder')[0].getBoundingClientRect().top <= ($(window).height() - 250) && !isLoadingCm) {
        isLoadingCm = true;
        loadMoreCommentAjax("#commentModal",()=>{
            isLoadingCm =false;
        });
    }
});
$('#commentModal .btn-more-down').click(()=>{
    isLoadingCm =true
    loadMoreCommentAjax("#commentModal",()=>{
            isLoadingCm =false;
        });
})
$("#commentChildModal .modal-body").scroll(function() {
      if( $('#commentChildModal .detail-holder')[0].getBoundingClientRect().top <= ($(window).height() - 250) && !isLoadingCm) {
        isLoadingCm = true;
        loadMoreCommentAjax("#commentChildModal",()=>{
            isLoadingCm =false;
        });
    }
});
$('#commentChildModal .btn-more-down').click(()=>{
        isLoadingCm =true
    loadMoreCommentAjax("#commentChildModal",()=>{
            isLoadingCm =false;
        });
})
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>