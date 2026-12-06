<?php
use template\components\ttc\TtcHelpers; ?>
<div id="ad980x250Center1" class="banner-middle">
</div>
<div class="title-style-1">
    Tin mới nhất
</div>
<?php if(!empty($data)) : ?>
<div class="row row-style">
    <?php foreach ($data as $key=>$val) :
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15',$val) : getImgDefaultTtc();
        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video-d"></i>','<i class="icon icon-img-d"></i>');
        ?>
    <div class="col-lg-5-2">
        <article class="art-1">
            <div class="box-shadow">
                <a class="thumb thumb-200x300" href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                    <img class="lazyload img-200x300" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?= $val['object_title'] ?>">
                </a>
                <div class="des">
                    <h3><a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>"> <?=$icon?><?= $val['object_title'] ?></a></h3>
                    <ul class="bar">
                        <li><?= TtcHelpers::renderLinkIframe($val['id'],$val['term_primary'])?></li>
                        <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                    </ul>
                </div>
            </div>
        </article>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
