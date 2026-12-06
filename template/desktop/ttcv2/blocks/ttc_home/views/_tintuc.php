<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

$icon = TtcHelpers::getIconbyTermid(getenv('TTC_TERM_TIN_TUC'),'img');
$term = TtcHelpers::printTermObj(getenv('TTC_TERM_TIN_TUC'));
?>
<?php if(!empty($data)) : ?>
<section class="section">
    <div class="title title-icon">
        <div>
            <h3><a href="<?=$term['slug']?>"><img src="<?=$icon?>" alt=""><span><?=$term['name']?></span></a></h3>
        </div>
    </div>
    <div class="block-new">
        <?php foreach ($data as $key => $val) : ?>
            <?php
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $character = z()->dbHelper->getCharacterById($val['character_id']);
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
            ?>
        <article class="art-right art-7">
            <a class="thumb thumb-274x172" href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>">
                <img class="lazyload img-137x99" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?= $val['object_title'] ?>">
                <?=$icon?>
            </a>
            <div class="des">
                <h4><a href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h4>
                <p><?=$val['object_excerpt']?></p>
                <ul class="bar">
                    <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                </ul>
            </div>
        </article>
        <span class="border-1"></span>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
