<?php

use template\components\ttc\TtcHelpers;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_TIN_TUC'), 'img');
?>
<?php if(!empty($data)) : ?>
<section class="section">
    <div class="title title-icon">
        <div>
            <h2 class="red"><?= $title ?></h2>
        </div>
    </div>
    <div class="block-new">
        <?php foreach ($data as $key => $val) :
            $url = getlink($val['object_url']);
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852', $val) : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $mapid = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
            ?>
            <?php if ($key === 0) : ?>
            <article class="art-right art-7">
                <a class="thumb" href="<?= $url ?>" title="<?= $val['object_title'] ?>">
                    <img class="lazyload img-4x5" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                         alt="<?= $val['object_title'] ?>">
                </a>
                <div class="des">
                    <ul class="bar">
                        <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                    data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                    </ul>
                    <h4><a href="<?= $url ?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a>
                    </h4>
                    <p><?= $val['object_excerpt'] ?></p>
                </div>
            </article>
            <span class="border-1"></span>
        <?php else:
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300', $val) : getImgDefaultTtc();
            ?>
            <article class="art-right art-7">
                <a class="thumb" href="<?= $url ?>" title="<?= $val['object_title'] ?>">
                    <img class="lazyload img-16x9" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                         alt="<?= $val['object_title'] ?>">
                </a>
                <div class="des">
                    <ul class="bar">
                        <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                    data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                    </ul>
                    <h4><a href="<?= $url ?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a>
                    </h4>
                    <p><?= $val['object_excerpt'] ?></p>
                </div>
            </article>
            <span class="border-1"></span>
        <?php endif; endforeach; ?>
    </div>
</section>
<?php endif; ?>
