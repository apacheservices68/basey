<?php use template\components\ttc\TtcHelpers;
if(!empty($list)) : ?>
<?php foreach ($list as $key => $val) : ?>
    <?php
    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
    $time =  date('d/m/Y H:i', $val['object_date']);
    $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
    $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
        ?>
    <article class="art-right art-7">
        <a class="thumb thumb-274x172" href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>">
            <img class="lazyload img-137x99" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?=$val['object_title']?>">
            <?=$icon?>
        </a>
        <div class="des">
            <h4><a href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h4>
            <p><?=$val['object_excerpt']?></p>
            <ul class="bar">
                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
            </ul>
            <span class="time"><?=$time?></span>
        </div>
    </article>
<?php endforeach; ?>
<?php endif; ?>
