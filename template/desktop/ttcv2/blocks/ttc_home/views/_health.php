<?php
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

?>
<section class="page-section page-health">
    <div class="container">
        <section class="section">
            <div class="title title-icon">
                <div class="container">
                    <?php
                    $termid= !empty($termid) ? $termid : '';
                    $title = TtcHelpers::getIconsTermid($termid, 'img');
                   ?>
                    <h3><?= $title ?></h3>
                </div>
            </div>
            <div class="row">
                <?php foreach ($data as $key =>$val) :
                    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                    $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                    $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
                ?>
                <div class="col-lg-3">
                    <article class="art-4">
                        <a class="thumb thumb-270x185" href="<?=getlink($val['object_url'])?>" title="<?=$val['object_title']?>">
                            <?=$icon?>
                            <img class="lazyload img-270x185" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?=$val['object_title']?>">
                        </a>
                        <div class="des">
                            <h4><a href="<?= getlink($val['object_url']) ?>"
                                   title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>