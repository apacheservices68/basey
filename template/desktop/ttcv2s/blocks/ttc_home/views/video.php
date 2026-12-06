<?php

use template\components\ttc\TtcHelpers;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_VIDEO'), 'img');
$childTermVideo = TtcHelpers::getListTermsByParent(getenv('TTC_TERM_VIDEO'));
?>
<?php if(!empty($data)) : ?>
<section class="section section-yellow">
    <div class="title title-icon">
        <div>
            <h2 class="yellow">
                <?= $title ?>
                <div class="list-title">
                    <?php foreach ($childTermVideo as $key => $val) :
                        if($key<5) :
                        ?>
                    <a href="<?=$val['slug']?>" title="<?=$val['name']?>"><?=$val['name']?></a>
                    <?php endif;endforeach; ?>
                    <a class="link-more-1" href="/video" title="">Xem thêm</a>
                </div>
            </h2>
        </div>
    </div>
<?php foreach ($data as $key => $val) : ?>
    <?php if ($key === 0) :
    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
    $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
    $video= !empty($val['resources'][0][1]['resource_content'][0]['resource_url']) ? $val['resources'][0][1]['resource_content'][0]['resource_url'] : '';
    $link_video= env('VCC_RESIZE_CDN')."/ttc/r/".$video;
    $player =!empty($media) ?  preg_replace('/(poster="")/m', '$1 data-autoplay="false" scrolling="no" ', $media ) : '';
    ?>
    <article class="art-video-b">
        <div class="thumb-video">
                <?=$player?>
        </div>
        <div class="des">
            <ul class="bar">
                <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                            data-linkgetcount="<?= getKeyCountCm($detail_id) ?>"></i> </a></li>
            </ul>
            <h3><a href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
            <p><?= $val['object_excerpt'] ?></p>
        </div>
    </article>
    <?php endif; ?>
<?php endforeach; ?>
    <div class="owl-carousel owl-carousel-2 owl-theme">
        <?php foreach ($data as $key => $val) :
          if ($key != 0) :
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            ?>
        <div class="item">
            <div>
                <article class="art-5 border art-black">
                    <a class="thumb" href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>">
                        <img style="height: 144px" class="lazyload img-4x3" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
                    </a>
                    <div class="des">
                        <h2><a href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h2>
                    </div>
                </article>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
