<?php

use template\components\ttc\TtcHelpers;

$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
//$token = Yii::$app->request->getCsrfToken();
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
?>
<section class="page-section">
    <div class="container">
        <div class="d-flex">
            <section class="content">
                <div class="title-style-1">
                    Tin mới nhất
                </div>
                <?php if (!empty($data)) : ?>
                    <section class="section section-1 none-bgd">
                        <div class="block-new">
                            <?php foreach ($data as $key => $val) :
                                $url = getlink($val['object_url']);
                                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300', $val) : getImgDefaultTtc();
                                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15', $val) : getImgDefaultTtc();
                                $TimAgo = date('d/m/Y H:i', $val['object_date']);
                                $detail_id = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
                                $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
                                ?>
                                <article class="art-right art-7">
                                    <a class="thumb thumb-274x172" href="<?= $url ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-137x99"
                                             src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>"
                                             style="" alt="<?= $val['object_title'] ?>">
                                        <?=$icon?>
                                    </a>
                                    <div class="des">
                                        <h4><a href="<?= $url ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                                        <p><?= $val['object_excerpt'] ?></p>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d"
                                                                                         data-linkgetcount="<?= getKeyCountCm($detail_id) ?>"></i>
                                                </a></li>

                                        </ul>
                                        <span class="time"><?= $TimAgo ?></span>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                            <input type="hidden" class="add_html" value="">
                            <?php if ($hasNextPage === true) : ?>
                                <div class="loading-1 mt-3" style="display: none">
                                    <img class="loading"
                                         src="<?= getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources'; ?>/img/loading-1.png"
                                         alt="">
                                </div>
                                <div class="outer-btn text-center mt-3">
                                    <a class="button btn-more" title="Xem thêm">Xem thêm</a>
                                </div>
                                <input type="hidden" class="page_number2" value="1">
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </section>
            <aside class="sidebar">
<!--                <div id="ad300x250-details" class="block-bar block-qc">-->
<!--                </div>-->
                <div id="ad300x600Right3" class="block-bar block-qc sticky-top">
                </div>
            </aside>
        </div>
    </div>
</section>
<?php
$id = (q()->get('id')) ? (int)q()->get('id') : 0;
$js = <<<JS
    let isloading = false;
    $(window).scroll(function() {
     let number= $('.page_number2').val();
     if(number<2){
       $('.btn-more').hide();
       var end = $(".btn-price-ads").offset().top; 
       var viewEnd = $(window).scrollTop() + $(window).height();
       var distance = end - viewEnd;
       if (distance < 0 && !isloading){
           isloading =true
           CallAJaxLoadmore('.page_number2','.add_html','.loading-1','$slug','$blockId','$blockName','$tslug','$id','.btn-more')
           setTimeout(()=>{
                  checkTrungTin()
           },1200)
        }
    }else {
      $('.btn-more').show();  
    }
    checkTrungTin()
});

 $('.btn-more').click(()=>{
          CallAJaxLoadmore('.page_number2','.add_html','.loading-1','$slug','$blockId','$blockName','$tslug','$id','.btn-more')
           checkTrungTin();
    })
 checkTrungTin=()=>{
     let arr=[];
     $('.art-7').each(function (e) {
        let url1 = $(this).find('.thumb-274x172').attr('href');
        arr.push(url1)
       let result = arr.filter((e, i, a) => a.indexOf(e) !== i);
        if(result==url1){
          $(this).hide();
        }
     })
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>
