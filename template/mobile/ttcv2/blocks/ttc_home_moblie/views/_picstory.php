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
<!--  Section truyentranh-->
<span class="border-1"></span>
<section class="page-section">
    <div class="title">
        <div class="container">
           <h3><?=$title?></h3>
        </div>
    </div>
    <div class="container">
    <div class="list-art">
 <?php  foreach ($data as $key => $val) : ?>
        <?php
            $url = getlink($val['object_url']);
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
            $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $timeAgo = date('d/m/Y H:i', $val['object_date']);
            $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
            $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
            $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-s icon-img" style="right: 5px; top: 4px;"></i>');
        ?>
                <article class="art-left">
                    <div class="outer-thumb">
                        <a class="thumb" href="<?= $url?>">
                          <?=$icon?>
                         <img class="img-1x1 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$val['object_title']?>" style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                        </a>
                    </div>
                    <div class="des">
                        <span class="time"><i class="icon icon-clock"></i><?=$timeAgo?></span>
                        <h4><a href="<?= $url ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h4>
                    </div>
                </article>
<?php endforeach; ?>
        </div>
    </div>
</section>
<span class="border-1"></span>
<?php endif; ?>