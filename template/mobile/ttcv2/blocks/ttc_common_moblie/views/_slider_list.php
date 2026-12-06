<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use template\mobile\ttcv2\blocks\ttc_common_moblie\Constants;

$term_idx = !empty($term_id) ? $term_id : '';
$ShowCate = !empty($isCate) ? $isCate : 0;
$slug = Constants::getSlugcat();
if (!empty($data)) : ?>
   <?php if($ShowCate==1) :
       $title = TtcHelpers::getIconsTermid($term_idx);
   ?>
        <div class="title text-center">
            <div class="container">
              <h3><?=$title?></h3>
            </div>
        </div>
    <?php endif; ?>
    <section class="page-section section-slider">
        <?php if($slug==Constants::DETAIL_PAGE || $slug ==Constants::DETAIL_VIDEO) : ?>
        <div class="title-2 my-2">
            <div class="container">
                <h3 class="text-uppercase">Tin Nổi Bật</h3>
            </div>
        </div>
        <?php endif; ?>
        <div class="container">
            <div class="slider-1 mt-0">
<!------------list child feature----------->
     <?php foreach ($data as $key => $val) : ?>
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
                        <a class="thumb" href="<?= $url ?>" title="<?=$val['object_title']?>">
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
                                                    <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                                    <?php if (count($listChild) - ($index + 1) > 0):?>
                                                        <span>+<?=count($listChild) - ($index + 1)?></span>
                                                    <?php endif;?>
                                                </div>
                                                <?php break;?>
                                            <?php else:?>
                                                <div class="art__thumb-item"><img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                            <?php endif;?>
                                        <?php endforeach;?>
                                    </div>
                                </div>
                            <?php else:?>
                                <img class="img-180x125 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$val['object_title']?>" style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                                <?=$icon?>
                            <?php endif;?>
                        </a>
                    </div>
                    <a href="<?= $Term['slug'] ?>" class="category"><?=$Term['name']?></a>
                    <h4><a href="<?= $url ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h4>
                </article>
            </div>
<?php endforeach; ?>
           </div>
        </div>
    </section>
<span class="border-2"></span>
<?php endif; ?>