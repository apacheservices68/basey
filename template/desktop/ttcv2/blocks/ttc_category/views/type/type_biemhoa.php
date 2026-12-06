<?php

use template\components\ttc\TtcHelpers;

if (!empty($list)) : ?>
    <?php foreach ($list as $key => $val) : ?>
        <?php $Term = TtcHelpers::printTermObj($val['term_primary']); ?>
        <?php if ($key === 0) : ?>
            <?php
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '720') : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img-d"></i>');
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            ?>
            <div class="col-lg-520 mt-4">
                <div class="box-shadow">
                    <article class="art-1">
                        <a class="thumb thumb-520x418" href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-520x418" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>" alt="<?= $val['object_title'] ?>">
                            <?=$icon?>
                        </a>
                        <div class="des">
                            <?php if(!empty($val['topic'])) : ?>
                                <a style="color: white" class="category" href="<?=TtcHelpers::printTagLink($val['topic']['tag_slug'],$val['topic']['id']);?>" tabindex="0"><?=$val['topic']['tag_name']?></a>
                            <?php endif; ?>
                            <h2><a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h2>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </article>
                </div>
            </div>
        <?php else: ?>
            <?php
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15',$val) : getImgDefaultTtc();
            $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img-d"></i>');
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            ?>
            <div class="col-lg-280 mt-4">
                <article class="art-1">
                    <div class="box-shadow">
                        <div class="outer-thumb">
                            <a class="thumb thumb-279x418" href="<?= getlink($val['object_url']) ?>"
                               title="<?= $val['object_title'] ?>">
                                <img class="lazyload img-279x418" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                                     style="" alt="<?= $val['object_title'] ?>">
                                <?= $icon ?>
                            </a>
                            <?php if (!empty($val['topic'])) : ?>
                                <a class="category" style="color: white"
                                   href="<?= TtcHelpers::printTagLink($val['topic']['tag_slug'], $val['topic']['id']); ?>"
                                   tabindex="0"><?= $val['topic']['tag_name'] ?></a>
                            <?php endif; ?>
                        </div>
                        <div class="des">
                            <h2>
                                <a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                                    <?= $val['object_title'] ?>
                                </a>
                            </h2>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </article>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>


