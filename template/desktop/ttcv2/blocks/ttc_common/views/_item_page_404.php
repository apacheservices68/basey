<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use template\components\ttc\TtcHelpers;

if (!empty($list)) : ?>
<div class="row">
    <?php foreach ($list as $key => $val) : ?>
        <?php
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $title = TtcHelpers::limit($val['object_title'], 47, '...');
        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
        ?>
        <?php if ($key <= 3) : ?>
            <div class="col-lg-3">
                <article class="art-4">
                    <a class="thumb thumb-375x257" href="<?= getlink($val['object_url']) ?>"
                       title="<?= $val['object_title'] ?>">
                        <img class="lazyload img-375x257" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                             style="" alt="<?= $val['object_title'] ?>">
                        <?=$icon?>
                    </a>
                    <div class="des">
                        <h4><a href="<?= getlink($val['object_url']) ?>"
                               title="<?= $val['object_title'] ?>"> <?= $title ?></a></h4>
                        <ul class="bar">
                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                        </ul>
                    </div>
                </article>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<span class="border-1"></span>
<div class="row">
    <?php foreach ($list as $key => $val) : ?>
        <?php
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $title = TtcHelpers::limit($val['object_title'], 47, '...');
        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
        ?>
        <?php if ($key > 3 && $key < 8) : ?>
            <div class="col-lg-3">
                <article class="art-4">
                    <a class="thumb thumb-375x257" href="<?= getlink($val['object_url']) ?>"
                       title="<?= $val['object_title'] ?>">
                        <img class="lazyload img-375x257" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                             style="" alt="<?= $val['object_title'] ?>">
                        <?=$icon?>
                    </a>
                    <div class="des">
                        <h4><a href="<?= getlink($val['object_url']) ?>"
                               title="<?= $val['object_title'] ?>"> <?= $title ?></a></h4>
                        <ul class="bar">
                            <li><a href="javascript:void(0)" title=""><i class="icon icon-love-d"></i> </a></li>
                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                        </ul>
                    </div>
                </article>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<span class="border-1"></span>
<div class="row">
    <?php foreach ($list as $key => $val) : ?>
        <?php
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $title = TtcHelpers::limit($val['object_title'], 47, '...');
        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
        ?>
        <?php if ($key > 7) : ?>
            <div class="col-lg-3">
                <article class="art-4">
                    <a class="thumb thumb-375x257" href="<?= getlink($val['object_url']) ?>"
                       title="<?= $val['object_title'] ?>">
                        <img class="lazyload img-375x257" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                             style="" alt="<?= $val['object_title'] ?>">
                        <?=$icon?>
                    </a>
                    <div class="des">
                        <h4><a href="<?= getlink($val['object_url']) ?>"
                               title="<?= $val['object_title'] ?>"> <?= $title ?></a></h4>
                        <ul class="bar">
                            <li><a href="javascript:void(0)" title=""><i class="icon icon-love-d"></i> </a></li>
                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($val['id'])?>"></i> </a></li>
                        </ul>
                    </div>
                </article>
            </div>
        <?php endif; ?>

    <?php endforeach; ?>
</div>
<span class="border-1"></span>
<?php endif;?>