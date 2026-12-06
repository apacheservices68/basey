<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_VIDEO'),'img');
?>
<style>
    .icon-status{
        color: #fff;right: 2px;position: absolute;bottom: 2px;
    }
    .box-video-index { width: 100%; height: 0; position: relative; padding-bottom: 78.9%; background:  #000;}
    .box-video-index > video { height: 100%; width: 100%; position: absolute; left: 0; top: 0;}
</style>
<?php if (!empty($data)) : ?>
    <section class="section section-black">
        <div class="title title-icon">
            <div>
                <h3><?=$title?></h3>
<!--                <h3><a href="#"><img src="img/icon-title/Icon-Video-t.png" alt=""><span>Video</span></a></h3>-->
            </div>
        </div>
        <div class="row">
            <div class="col-lg-7">
                <?php foreach ($data as $key => $val) : ?>
                    <?php if ($key === 0) : ?>
                        <?php
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                        $video= !empty($val['resources'][0][1]['resource_content'][0]['resource_url']) ? $val['resources'][0][1]['resource_content'][0]['resource_url'] : '';
                        $link_video= env('VCC_RESIZE_CDN')."/ttc/r/".$video;
                        $player =!empty($media) ?  preg_replace('/(poster="")/m', '$1 data-autoplay="false" scrolling="no" ', $media ) : '';
                        ?>
                        <article class="art-5 art-video">
                            <div class="box-video-index" data-iconid="icon_<?=$key?>">
                                <?=$player?>
                            </div>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-5">
                <?php foreach ($data as $key => $val) :
                    $video= !empty($val['resources'][0][1]['resource_content'][0]['resource_url']) ? $val['resources'][0][1]['resource_content'][0]['resource_url'] : '';
                    $link_video= env('VCC_RESIZE_CDN')."/ttc/r/".$video;
                    ?>
                    <?php if ($key == 0) : ?>
                        <?php
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                        ?>
                        <article class="art-right art-6">
                            <a class="thumb thumb-137x99" href="javascript:void(0)"
                               title=" <?= $val['object_title'] ?>">
                                <img class="lazyload img-137x99" src="<?= $thumb_lazy ?>"
                                     data-original="<?= $thumb ?>" data-video="<?=$link_video?>" data-iconid="icon_<?=$key?>" style="" alt="<?= $val['object_title'] ?>">
                                <i id="icon_<?=$key?>" class="fa fa-play icon-status" aria-hidden="true"></i>
                            </a>
                            <div class="des">
                                <h4><a href="<?= getlink($val['object_url']) ?>"
                                       title=" <?= $val['object_title'] ?>"> <?= $val['object_title'] ?></a></h4>
                                <ul class="bar">
                                    <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                </ul>
                            </div>
                        </article>
                    <?php endif; ?>
                    <?php if ($key !== 0) : ?>
                        <?php
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                        ?>
                        <article class="art-right art-6">
                            <a class="thumb thumb-137x99" href="javascript:void(0)"
                               title=" <?= $val['object_title'] ?>">
                                <img class="lazyload img-137x99" src="<?= $thumb_lazy ?>"
                                     data-original="<?= $thumb ?>"  data-video="<?=$link_video?>"  data-iconid="icon_<?=$key?>" style="" alt="<?= $val['object_title'] ?>">
                                <i id="icon_<?=$key?>" class="fa fa-play icon-status" aria-hidden="true"></i>
                            </a>
                            <div class="des">
                                <h4><a href="<?= getlink($val['object_url']) ?>"
                                       title=" <?= $val['object_title'] ?>"> <?= $val['object_title'] ?></a></h4>
                                <ul class="bar">
                                    <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                </ul>
                            </div>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php
$js = <<<JS
function onTrackedVideoFrame(currentTime,duration){
    var minutes = parseInt(duration / 60, 10);
    var seconds = parseInt(duration % 60);
    var secondsnew = ("0" + seconds).slice(-2);
    $('.duration-display').text(minutes+":"+secondsnew)
    let current =(currentTime/duration)*100
    $('.TuoiTreCuoiPlayer-play-progress').css("width",current+'%')
}
setTimeout(()=>{
   $('.vjs-tech').on('pause', function() {
       let ispause= $('#context-stats').hasClass('paused');
        if(ispause){
         $('.icon-status').removeClass('fa-pause').addClass('fa-play');
     }
   })
     $('.vjs-tech').on('play', function() {
         let isplay= $('#context-stats').hasClass('playing');
         if(isplay){
            let ids =$('.box-video-index').attr('data-iconid');
            $('#'+ids).removeClass('fa-play').addClass('fa-pause'); 
         }
    });  
},1000)
$('.img-137x99').click(function() {
    XMLHttpRequest.prototype.send = function() {
      return false;
    }
    let link_video = $(this).attr('data-video');
    let icon_id =$(this).attr('data-iconid');
    $('.vjs-tech').attr('src',link_video)
    $('.box-video-index').attr('data-iconid',icon_id)
    $('.icon-status').removeClass('fa-pause').addClass('fa-play');
    $(this).parents('.thumb-137x99').find('.icon-status').removeClass('fa-play').addClass('fa-pause');
    $('.vjs-tech')[0].play();
    $(".vjs-tech").on("timeupdate",  function(event){
      onTrackedVideoFrame(this.currentTime,this.duration);
    });
})
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>

