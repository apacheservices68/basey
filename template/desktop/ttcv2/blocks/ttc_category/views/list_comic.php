<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
//$token = Yii::$app->request->getCsrfToken();
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;

?>
<section class="content">
<!--    <ul class="list-filter-comic">-->
<!--        <li class="active">-->
<!--            <a href="#" title="">Tất cả</a>-->
<!--        </li>-->
<!--        <li>-->
<!--            <a href="#" title="">Truyện 4 khung</a>-->
<!--        </li>-->
<!--        <li>-->
<!--            <a href="#" title="">Truyện dài</a>-->
<!--        </li>-->
<!--    </ul>-->
 <?php if(!empty($data)) : ?>
    <section class="section-comic none-bgd">
        <div class="row">
            <?php foreach ($data as $key => $val) :
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15',$val) : getImgDefaultTtc();
            $character = z()->dbHelper->getCharacterById($val['character_id']);
            $timeAgo = date('d/m/Y H:i', $val['object_date']);
            $title= TtcHelpers::limit($val['object_title'],47,'...');
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img-d"></i>');
                ?>
            <div class="col-lg-4">
                <article class="art-1 art-comic-list">
                    <div class="box-shadow">
                        <a class="thumb thumb-253x380" href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-253x380" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?= $val['object_title'] ?>">
                            <?=$icon?>
                        </a>
                        <div class="des">
                            <?php if (!empty($character)) : ?>
                            <?php
                            $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                            $char_name = $character['character_name'];
                            $avatar =  TtcHelpers::AvatarCdn($character['character_avatar_path'],"60");
                            ?>
                            <a class="icon-author" href="<?=$char_url?>" tabindex="0"><img src="<?=$avatar?>" alt="<?=$char_name?>"></a>
                            <?php endif; ?>
                            <span class="date"><?=$timeAgo?></span>
                            <h3><a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>"><?= $title ?></a></h3>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
            <input type="hidden" class="add_html" value="">
        </div>
        <?php if ($hasNextPage === true) : ?>
            <div class="loading-1 mt-3" style="display: none">
                <img class="loading" src="<?= getenv('VCC_ASSET_CDN'). '/' . getenv('RESOURCE_ALIAS').'/sources/img/loading-2.png';?>" alt="">
            </div>
            <div class="outer-btn text-center mt-3">
                <a class="btn-more" title="Xem thêm">Xem thêm</a>
            </div>
            <input type="hidden" class="page_number2" value="1">
        <?php endif; ?>
    </section>
 <?php endif; ?>
</section>
<?php
$js = <<<JS
    let isloading = false;
    $(window).scroll(function() {
     let number= $('.page_number2').val();   
     if(number<2){
       $('.btn-more').hide();
       var end = $(".footer").offset().top; 
       var viewEnd = $(window).scrollTop() + $(window).height();
       var distance = end - viewEnd;
       if (distance < 0 && !isloading){
           isloading =true
         setTimeout(function () {
                CallAJaxLoadmore('.page_number2','.add_html','.loading-1','$slug','$blockId','$blockName','$tslug','','.btn-more')
            }, 500);
        }
    }else {
        $('.btn-more').show();  
    }
});
 $('.btn-more').click(()=>{
          CallAJaxLoadmore('.page_number2','.add_html','.loading-1','$slug','$blockId','$blockName','$tslug','','.btn-more')
    })
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>