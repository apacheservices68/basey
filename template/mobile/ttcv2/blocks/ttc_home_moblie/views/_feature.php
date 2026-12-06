<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use template\components\ttc\TtcHelpers;
if (!empty($data)) : ?>
<!-------------list firt feature----------->
<?php foreach ($data as $key => $val) : ?>
   <?php if($key==0) : ?>
       <?php
        $url = getlink($val['object_url']);
        $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
        $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
        $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
        $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $timeAgo =  date('d/m/Y', $val['object_date']);
        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;"></i>');
        ?>
        <!-- page section -->
            <section class="page-section">
                <div class="container">
                    <article class="art-1 art-full">
                        <div class="outer-thumb">
                            <a class="thumb" href="<?= $url ?>" title="<?=$val['object_title']?>">
                                <?php if (count($listChild)):?>
                                <div class="art__thumb-3">
                                    <?php foreach ($listChild as $index => $image):?>
                                        <?php
                                        $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '475') : getImgDefaultTtc();
                                        $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                                        $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
                                        $title = !empty($image['object_title']) ? $image['object_title'] : "";
                                        ?>
                                        <?php if ($index==2):?>
                                            <div class="art__thumb-item">
                                                <?=$icon?>
                                                <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                                <?php if (count($listChild) - ($index + 1) > 0):?>
                                                <span>+<?=count($listChild) - ($index + 1)?></span>
                                                <?php endif;?>
                                            </div>
                                            <?php break;?>
                                        <?php else:?>
                                            <div class="art__thumb-item"><img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                        <?php endif;?>
                                    <?php endforeach;?>
                                </div>
                                <?php else:?>
                                    <?=$icon?>
                                    <img class="img-68x100 lazyload"  src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="" style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                                <?php endif;?>
                            </a>
                        </div>
                        <?php if(!empty($val['topic'])) :  ?>
                            <a style="margin-top: 5px;" class="seri-tag" href="<?=TtcHelpers::printTagLink($val['topic']['tag_slug'],$val['topic']['id'])?>" tabindex="0"><?=$val['topic']['tag_name']?></a>
                        <?php endif; ?>
                        <h2 class="title-border-b"><a href="<?= $url ?>" title=""><?=$val['object_title']?></a></h2>
                        <?= TtcHelpers::renderBarLi("",$cm_id,$timeAgo); ?>
                    </article>
                </div>
            </section>
        <span class="border-1"></span>
  <?php endif; ?>
<?php endforeach; ?>
    <section class="page-section section-slider">
       <div class="container">
          <div class="slider-1">
<!-------------list child feature----------->
   <?php foreach ($data as $key => $val) : ?>
      <?php if($key!=0) : ?>
           <?php
            $url = getlink($val['object_url']);
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
            $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
            $Term = TtcHelpers::printTermObj($val['term_primary']);
            $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
            $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-s icon-video"></i>','<i class="icon icon-s icon-img" style="top: -86px;"></i>');
           ?>
            <div>
                <article class="art-slide">
                    <div class="outer-thumb">
                        <a class="thumb" href="<?= $url?>" title="<?=$val['object_title']?>">
                            <?php if (count($listChild)):?>
                               <div class="img-180x125" style="height: 0;position: relative">
                                   <div class="art__thumb-3 art__thumb-slide">
                                       <?php foreach ($listChild as $index => $image):?>
                                           <?php
                                           $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '1852',$image) : getImgDefaultTtc();
                                           $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                                           $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
                                           $title = !empty($image['object_title']) ? $image['object_title'] : "";
                                           ?>
                                           <?php if ($index==2):?>
                                               <div class="art__thumb-item">
                                                   <?=$icon?>
                                                   <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                                   <?php if (count($listChild) - ($index + 1) > 0):?>
                                                       <span>+<?=count($listChild) - ($index + 1)?></span>
                                                   <?php endif;?>
                                               </div>
                                               <?php break;?>
                                           <?php else:?>
                                               <div class="art__thumb-item"><img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                           <?php endif;?>
                                       <?php endforeach;?>
                                   </div>
                               </div>
                            <?php else:?>
                                <?=$icon?>
                                <img class="img-180x125 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$val['object_title']?>" style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                            <?php endif;?>
                        </a>
                     </div>
                    <a href="<?= $Term['slug']?>"class="category"><?=$Term['name']?></a>
                  <h4><a href="<?= $url?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h4>
                </article>
            </div>
    <?php endif; ?>
<?php endforeach; ?>
         </div>
       </div>
    </section>
    <span class="border-2"></span>
<?php endif; ?>