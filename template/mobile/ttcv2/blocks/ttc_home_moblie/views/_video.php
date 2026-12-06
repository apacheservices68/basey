<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */

use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
$title =!empty($term) ? TtcHelpers::getIconsTermid($term) : '';
if (!empty($data)) : ?>
<style>
    .video_play{
        object-fit: cover;
        width: 100%;
    }
    .slider-nav{
        margin-top:0
    }
</style>
<section class="page-section">
    <div class="title">
        <div class="container">
            <h3><?= $title ?></h3>
        </div>
    </div>
    <div class="slider slider-for">
<?php foreach ($data as $key => $val) : ?>
    <?php
        $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
        $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
        $Term = TtcHelpers::printTermObj($val['term_primary']);
        $video= !empty($val['resources'][0][1]['resource_content'][0]['resource_url']) ? $val['resources'][0][1]['resource_content'][0]['resource_url'] : '';
        $link_video= env('VCC_RESIZE_CDN')."/ttc/r/".$video;
        $isVid =!empty($val['term_primary']== getenv('TTC_TERM_VIDEO'))? '<i class="icon icon-play"></i>' : '';
        $sub = 'poster="'.$thumb.'" data-autoplay="false"';
        $player = preg_replace('/(poster="")/m', $sub,  TemplateHelpers::getContentVideo($val) );
        ?>
         <div>
            <article class="art-3 art-video-slide" style="position: relative">
                <div class="outer-thumb">
                    <?=$player?>
                </div>
                <div class="des" style="padding: 0 15px">
<!--                    <a  href="--><?//=$Term['slug']?><!--" class="category">--><?//= $Term['name']?><!--</a>-->
                    <h3><a  href="<?=getlink($val['object_url'])?>" title="<?= $val['object_title']?>"><?= $val['object_title']?></a></h3>
                </div>
            </article>
        </div>
<?php endforeach; ?>
    </div>
    <div class="slider slider-nav">
    <?php foreach ($data as $key => $val) : ?>
    <?php
    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
    $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
    ?>
    <div>
        <article class="art-video-nav">
            <div class="outer-thumb">
                <a class="thumb" href="javascript:void(0)" title="<?=$val['object_title']?>">
                    <img class="img-1x1 lazyload img-video" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$val['object_title']?>" style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                </a>
            </div>
        </article>
    </div>
<?php endforeach;?>
   </div>
</section>
<?php endif; ?>
<?php
$js = <<<JS
setTimeout(()=>{
       $('.TuoiTreCuoiPlayer-border-animation').css('top','25px')
  },3000)
$('.vjs-tech').on('play', function() {
    let t =   $(this)[0];
     $('.vjs-tech').each(function (e) {
         if( $(this)[0] ==t){
             t.play(); 
         }else {
             $(this)[0].pause();     
         }
       })
});
$('.img-video').click(function(e) {
   $('video').each(function (e) {
    let isactive = $(this).parents('.slick-slide').hasClass('slick-active');
       if(isactive==true){
            $(this)[0].play();   
       }
            $(this)[0].pause();     
       })
});

JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>


