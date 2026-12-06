<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use template\components\ttc\TtcHelpers;
$title =!empty($term) ? TtcHelpers::getIconsTermid($term) : '';

if (!empty($data)) : ?>
    <!--  Section tintuccuoi-->
<span class="border-2"></span>
    <section class="page-section section-slider">
        <div class="title">
            <div class="container">
               <h3><?=$title?></h3>
            </div>
        </div>
        <div class="container">
            <div class="slide-4thumbs">
                <div>
<!-----------------render 4 article first--------------->
   <?php foreach ($data as $key => $val) : ?>
       <?php if($key<4) : ?>
          <?php
            $url = getlink($val['object_url']);
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
            $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
            $timeAgo = date('d/m/Y H:i', $val['object_date']);
            $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
            $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-s icon-video"></i>','<i class="icon icon-s icon-img"></i>');
           ?>
                <article class="art-right">
                    <div class="des">
                        <h4><a href="<?= $url ?>" title=""><?=$val['object_title']?></a></h4>
                        <span class="time"><i class="icon icon-clock"></i> <?=$timeAgo?></span>
                    </div>
                    <div class="outer-thumb">
                        <a class="thumb" href="<?= $url ?>" title="<?=$val['object_title']?>">
                                <?=$icon?>
                                <img class="img-1x1 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$val['object_title']?>" style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                        </a>
                    </div>
                </article>
         <?php endif; ?>
    <?php endforeach; ?>
        </div>
        <div>
<!--  ---------------render 4 article secon--------------->
    <?php foreach ($data as $key => $val) : ?>
         <?php if($key>3) : ?>
            <?php
            $url = getlink($val['object_url']);
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
            $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
            $timeAgo =  date('d/m/Y H:i', $val['object_date']);
            $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
            $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-s icon-video"></i>','<i class="icon icon-s icon-img"></i>');
            ?>
             <article class="art-right">
                    <div class="des">
                        <h4><a href="<?= $url ?>" title=""><?=$val['object_title']?></a></h4>
                        <span class="time"><i class="icon icon-clock"></i> <?=$timeAgo?></span>
                    </div>
                    <div class="outer-thumb">
                        <a class="thumb" href="<?= $url ?>" title="<?=$val['object_title']?>">
                                <?=$icon?>
                                <img class="img-1x1 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$val['object_title']?>" style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                        </a>
                    </div>
              </article>
          <?php endif; ?>
      <?php endforeach; ?>
         </div>
       </div>
     </div> 
</section>
<?php endif; ?>

