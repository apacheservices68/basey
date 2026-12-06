<?php
use template\components\ttc\TtcHelpers;
if (!empty($list)) : ?>
    <?php foreach ($list as $key => $val) : ?>
        <?php
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15',$val) : getImgDefaultTtc();
        $Term= TtcHelpers::printTermObj($val['term_primary']);
        $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img-d"></i>');
        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];

        ?>
        <?php if($key===0) : ?>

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
                            <a href="<?=getlink($val['object_url'])?>" title="<?= $val['object_title'] ?>">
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
        <?php elseif($key===1) :
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '720') : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        ?>
            <div class="col-lg-520 mt-4">
                <div class="box-shadow">
                    <article class="art-5 art-black">
                        <a class="thumb thumb-520x520" href="<?=getlink($val['object_url'])?>" title="<?= $val['object_title'] ?>">
                            <img style="height: 520px;" class="lazyload img-520x520" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
                        </a>
                        <div class="des">
                            <?php if(!empty($val['topic'])) : ?>
                                <a class="category" href="<?=TtcHelpers::printTagLink($val['topic']['tag_slug'],$val['topic']['id']);?>" tabindex="0"><?=$val['topic']['tag_name']?></a>
                            <?php endif; ?>
                            <h2><a href="<?=getlink($val['object_url'])?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h2>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </article>
                </div>
            </div>
        <?php else:
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15',$val) : getImgDefaultTtc();
        ?>
            <div class="col-lg-280 mt-4">
                <article class="art-1">
                    <div class="box-shadow">
                        <a class="thumb thumb-279x418" href="<?=getlink($val['object_url'])?>" title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-279x418" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?= $val['object_title'] ?>">
                        </a>
                        <div class="des">
                            <h2>
                                <a href="<?=getlink($val['object_url'])?>" title="<?= $val['object_title'] ?>">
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


