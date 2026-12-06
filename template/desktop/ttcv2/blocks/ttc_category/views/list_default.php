<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */

use template\components\ttc\TtcHelpers;

$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
//$token = Yii::$app->request->getCsrfToken();
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
?>
<?php if(!empty($data)) : ?>
    <section class="content">
    <section class="section section-1 none-bgd">
        <div class="block-new">
            <?php foreach ($data as $key => $val) : ?>
                <?php
                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                $time = date('d/m/Y H:i', $val['object_date']);
                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
                ?>
            <article class="art-right art-7">
                <a class="thumb thumb-274x172" href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>">
                    <img class="lazyload img-274x172" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?= $val['object_title'] ?>">
                    <?=$icon?>
                </a>
                <div class="des">
                    <h4><a href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h4>
                    <p><?=$val['object_excerpt']?></p>
                    <ul class="bar">
                        <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                    </ul>
                    <span class="time"><?=$time?></span>
                </div>
            </article>
            <?php endforeach; ?>
            <input type="hidden" class="add_html" value="">
            <?php if ($hasNextPage === true) : ?>
                <div class="loading-1 mt-3" style="display: none">
                    <img class="loading" src="<?= getenv('VCC_ASSET_CDN'). '/' . getenv('RESOURCE_ALIAS').'/sources/img/loading-1.png';?>" alt="">
                </div>
                <div class="outer-btn text-center mt-3">
                    <a class="btn-more" title="Xem thêm">Xem thêm</a>
                </div>
                <input type="hidden" class="page_number2" value="1">
            <?php endif; ?>
        </div>
    </section>
    </section>
<?php endif; ?>
<?php
$js = <<<JS
    let isloading = false;
    $(window).scroll(function() {
     let number= $('.page_number2').val();
     if(number==1){
          console.log('num :' +number)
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