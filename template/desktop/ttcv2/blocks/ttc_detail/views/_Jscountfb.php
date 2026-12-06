<?php
$js = <<<JS
let token_fb='496029644264668%7C_wKha-gerLigNalu_5D51_44AEk';
let url =`https://graph.facebook.com/?ids=`+location.origin + location.pathname+`&fields=engagement&access_token=`+token_fb;
 $.ajax({
        type: "GET",
        url: url,
        success: function (data) {
            localStorage.setItem("countfb", JSON.stringify(data));
            let countfb= localStorage.getItem("countfb");
            let da =JSON.parse(countfb);
            $.each(da, function(k, item) {
            let count_like= item.engagement.reaction_count;
            let count_share= item.engagement.share_count;  
            $('.count-like-share').append(`<li class="bar-love" style="margin-right: auto"><a href="#" title=""><i class="icon icon-heart-s"></i>`+count_like+`</a></li>`);
            getCountcmDetail();
            setTimeout(function() { 
                 $('.count-like-share').find('.bar-comment').append(`<a href="javascript:void(0)" title="">`+count_share+` Chia sẻ</a>`)
                }, 500);
            });
        },
        error: function(e) {
            let countfb= localStorage.getItem("countfb");
            let da =JSON.parse(countfb);
            $.each(da, function(k, item) {
            let count_like= item.engagement.reaction_count;
            let count_share= item.engagement.share_count;  
            $('.count-like-share').append(`<li class="bar-love" style="margin-right: auto"><a href="#" title=""><i class="icon icon-heart-s"></i>`+count_like+`</a></li>`);
            getCountcmDetail();
            setTimeout(function() { 
                 $('.count-like-share').find('.bar-comment').append(`<a href="javascript:void(0)" title="">`+count_share+` Chia sẻ</a>`)
                }, 500);
        });
        }
 });
 
 function getCountcmDetail(){
      let url = 'https://ttc_comment-ss-hn-1-vccloud.cdn.vccloud.vn' + '/' + $('.count-like-share').attr('data-countcm');
            $.getJSON(url, function (numberComment) {
                if (numberComment > 0) {
                    $('.count-like-share').append(`<li class="bar-comment"><a href="javascript:void(0)" title="">`+numberComment+` Bình luận</a></li>`);
                } else {
                     $('.count-like-share').append(`<li class="bar-comment"><a href="javascript:void(0)" title="">0 Bình luận</a></li>`);
                }
            }).fail(err =>{
                $('.count-like-share').append(`<li class="bar-comment"><a href="javascript:void(0)" title="">0 Bình luận</a></li>`);
            })
 }
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>