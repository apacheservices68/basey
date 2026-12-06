<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */

use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

?>
<?php if(!empty($data)) : ?>
<section class="section">
    <div class="row">
        <div class="col-lg-8">
        <?php foreach ($data as $key=>$val) : ?>
        <?php if($key===0) : ?>
        <?php
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '471',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
            $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
        ?>
            <article class="art-2">
                <a class="thumb thumb-520x340" href="<?=getlink($val['object_url'])?>" title="<?=$val['object_title']?>">
                    <img class="lazyload img-520x340" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?=$val['object_title']?>">
                    <?=$icon?>
                </a>
                <div class="des">
                    <h3><a href="<?=getlink($val['object_url'])?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
                    <p><?=$val['object_excerpt']?></p>
                    <ul class="bar">
                        <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                    </ul>
                </div>
            </article>
        <?php endif; ?>
        <?php endforeach; ?>
        </div>
        <div class="col-lg-4">
        <?php foreach ($data as $key=>$val) : ?>
            <?php if($key!==0) : ?>
            <?php
             $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '320',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
             $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
             $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
             $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
            ?>
            <article class="art-3">
                <a class="thumb thumb-274x172" href="<?=getlink($val['object_url'])?>" title="<?=$val['object_title']?>">
                    <img class="lazyload img-274x172" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
                    <?=$icon?>
                </a>
                <div class="des">
                    <h4><a href="<?=getlink($val['object_url'])?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h4>
                    <ul class="bar">
                        <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                    </ul>
                </div>
            </article>
            <?php endif; ?>
        <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>