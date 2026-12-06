<?php
/**
 * @author : Loi Nguyen
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
use template\components\ttc\TtcHelpers;
$title =!empty($term) ? TtcHelpers::getIconsTermid($term['id']) : '';
?>
<!-- page section -->
<div class="title text-center">
    <div class="container">
        <h3><?= $title ?></h3>
    </div>
</div>
<!-- page section multi slide -->
<section class="page-section">
    <div class="slider slider-nav slider-nav-top">
        <?php if(!empty($data)) : ?>
            <?php foreach($data as $value) : ?>
                <?php
                $thumb = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '475') : getImgDefaultTtc();
                $thumb_lazy = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '15') : getImgDefaultTtc();
                ?>
                <div>
                    <article class="art-news-nav">
                        <div class="outer-thumb">
                            <a class="thumb" href="javascript:void(0)" title="">
                                <img class="img-1x1 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?= !empty($value['object_title']) ? $value['object_title'] : ''?>"
                                     style="background: url(<?= $thumb?>) center center no-repeat; background-size: cover;">
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach;?>
        <?php endif; ?>
    </div>

    <div class="slider slider-for">
        <?php if(!empty($data)) : ?>
            <?php foreach($data as $value) : ?>
                <?php
                $thumb = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '475') : getImgDefaultTtc();
                $thumb_lazy = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '15') : getImgDefaultTtc();
                $timeAgo = date('d/m/Y', $value['object_date']);
                $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
                $listChild = !empty($value['child_objects']) ? $value['child_objects'] : [];
                $cm_id = !empty($value['mapping_id']) ?  $value['mapping_id'] : $value['id'];
                $icon = TtcHelpers::checkIcon($value,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;"></i>');
                ?>
                <div>
                    <article class="art-1 art-full-slide">
                        <div class="outer-thumb">
                            <a class="thumb" href="<?=getlink($value['object_url'])?>" title="<?=$value['object_title']?>">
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
                                                    <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                                    <?php if (count($listChild) - ($index + 1) > 0):?>
                                                        <span>+<?=count($listChild) - ($index + 1)?></span>
                                                    <?php endif;?>
                                                </div>
                                                <?php break;?>
                                            <?php else:?>
                                                <div class="art__thumb-item"><img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                            <?php endif;?>
                                        <?php endforeach;?>
                                    </div>
                                <?php else:?>
                                    <?=$icon?>
                                    <img class="img-68x100 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt=""
                                         style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                                <?php endif;?>
                            </a>
                        </div>
                        <div class="px-3">
                            <?= TtcHelpers::renderBarLi("none-border",$cm_id,$timeAgo); ?>
                            <h2 class="pt-0 pb-3"><a href="<?=getlink($value['object_url'])?>" title="<?=$value['object_title']?>"><?= !empty($value['object_title']) ? $value['object_title'] : ''?></a></h2>
                        </div>
                    </article>
                </div>
            <?php endforeach;?>
        <?php endif; ?>
    </div>
</section>