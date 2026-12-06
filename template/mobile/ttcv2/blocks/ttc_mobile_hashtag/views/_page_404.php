<!-- About Section -->
<section class="404 text-center my-5">
    <?php  $pic_err = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/error-404%201.png';

    use template\components\ttc\TtcHelpers; ?>
    <img src="<?=$pic_err?>"  alt="">
</section>
<?php if (!empty($data)) : ?>
<!--  Section tintuccuoi-->
<section class="page-section section-slider mb-2">
    <div class="title-2">
        <div class="container">
            <h3>Xem tin khác</h3>
        </div>
    </div>
    <div class="container">
        <div class="slide-4thumbs">
            <div>
                <?php foreach ($data as $key => $val) : ?>
                    <?php if($key<4) : ?>
                        <?php
                        $url = getlink($val['object_url']);
                        $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
                        $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
                        $timeAgo = date('d/m/Y', $val['object_date']);
                        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-s icon-video"></i>','<i class="icon icon-s icon-img" style="top: -86px;"></i>');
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
            <div>
                <?php foreach ($data as $key => $val) : ?>
                    <?php if($key>3) : ?>
                        <?php
                        $url = getlink($val['object_url']);
                        $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
                        $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
                        $timeAgo = date('d/m/Y', $val['object_date']);
                        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-s icon-video"></i>','<i class="icon icon-s icon-img" style="top: -86px;"></i>');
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