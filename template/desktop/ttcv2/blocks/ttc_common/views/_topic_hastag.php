<?php
use template\components\ttc\TtcHelpers;
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
//$token = Yii::$app->request->getCsrfToken();
$token = '';
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$id = q()->get('id', 0);
$rand = !empty($data) ? array_rand($data) : '';
$img = !empty($data[$rand]) ? echoImageRatio($data[$rand]['object_thumbnail'], '60') : getImgDefaultTtc();
?>
<section class="content">
    <div class="title-style-1 title-search">
    <?php
    if(!empty($tag)) : ?>
        <?php
        $tag_option = !empty($tag['tag_option']) ? $tag['tag_option'] : 0;
        if($tag['tag_option'] ==1) : ?>
        <span class="s-txt">Theo từ khóa</span>
        <div class="slide-tags">
            <div class="slide-tags-item"><img src="<?=$img?>" alt=""><a href="<?=TtcHelpers::printTagLink($tag['tag_slug'],$tag['id'])?>"><?=$tag['tag_name']?></a></div>
        </div>
    <?php else : ?>
        <span class="s-txt">Chủ Đề</span>
        <div class="slide-tags">
            <div class="slide-tags-item"><img src="<?=$img?>" alt=""><a href="<?=TtcHelpers::printTagLink($tag['tag_slug'],$tag['id'])?>"><?=$tag['tag_name']?></a></div>
        </div>
    <?php endif;endif;?>
    </div>
<?php if(!empty($data)) : ?>
    <section class="section section-1 none-bgd">
        <div class="block-new">
            <?php foreach ($data as $key => $val) : ?>
            <?php
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $time =  date('d/m/Y H:i', $val['object_date']);
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
                ?>
            <article class="art-right art-7">
                <a class="thumb thumb-274x172" href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>">
                    <img class="lazyload img-137x99" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?=$val['object_title']?>">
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
    <?php endif; ?>
</section>
<?php
$js = <<<JS
function  loadTagAjax(slug,id,blockId,blockName, token)
{
    var o = parseInt($(".page_number2").val()) + 1;
    var u = AppConfig.idDomain + "/page?slug="+slug+"&id="+id+"&ajax="+blockId+"---"+blockName;
    $.ajax({
        type: "GET",
        url: u,
        data: {
            page_number: o,
        },
        beforeSend: function () {
            $(".loading-1").fadeIn("slow");
        },
        success: function (e) {
            $('.loading-1').before(e.data);
            $('.page_number2').val(e.page_number);
             $(".lazyload").lazyload({
                            threshold : 200,
                    });
        },
        error: function (e) {
            console.log(e);
        }
    }).done(function (e) {
          $(".loading-1").fadeOut("slow");
            if(e.hasNextPage===false || e.data==""){
            var particles = new Particles('.btn-more');
            particles.disintegrate({
                color:'red',
                direction:'top',
                type:'triangle',
            });
        }
    });
}
$('.btn-more').click(function(){
    loadTagAjax('$slug','$id', '$blockId', '$blockName', '$token');
})
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>