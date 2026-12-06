<?php
?>
<?php use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
if(!empty($data)) : ?>
<section class="author-detail">
    <?php
    $char_url = renderLink($data['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $data['id'] . '.html';
    $char_name = $data['character_name'];
    $avatar =TtcHelpers::AvatarCdn($data['character_avatar_path'],"100");
    $count_like_char = TtcHelpers::getCountLikeChars([$data['id']], getenv('TTC_APP_ID'));
    $likeOfchar =  $count_like_char[$data['id']];
    ?>
    <div class="d-flex align-items-center justify-content-center flex-column">
        <div class="position-relative">
            <img class="author-avatar" src="<?=$avatar?>" alt="">
            <span class="author-like" data-id="<?=$data['id']?>"></span>
        </div>
        <h1 class="author-name"><?=$char_name?></h1>
    </div>
    <div class="author-tool">
        <div class="author-item author-count"><i class="icon-author-count"></i><?=$likeOfchar?> lượt thích</div>
        <div class="author-item"><i class="icon-author-user"></i> <?=$data['count_post']?> bài viết</div>
    </div>
</section>
<?php endif;?>
<?php
$js = <<<JS
 numcount =0
$(document).on('click','.author-like',function() {
    numcount+=1
    if(numcount>=2){alert('Bạn đã thích nhân vật này rồi !')}
    let idx = $(this).attr('data-id');
    helper.setCookie("like-Char",idx, 1440)
     $(this).css('background','none')
     $(this).html(`<i class="fa fa-heart" style="font-size:27px;color:red"></i>`)
})
checkLiked();
function checkLiked(){
     let id =$('.author-like').attr('data-id')
     let idxLike= helper.getCookie("like-Char");
     if (idxLike.indexOf(id) > -1) {
       $('.author-like').css('background','none')  
       $('.author-like').html(`<i class="fa fa-heart" style="font-size:27px;color:red"></i>`)
     }       
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>


