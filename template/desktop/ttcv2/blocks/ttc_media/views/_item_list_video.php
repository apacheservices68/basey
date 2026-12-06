<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */

use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;

$t = !empty($type) ? $type : 0;
?>
<?php if($t == 1) : ?>
    <div class="row">
    <?php if(!empty($list)) :
        foreach ($list as $key=>$val) :
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $timeAgo =  date('d/m/Y', $val['object_date']);
        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        ?>
            <div class="col-lg-4">
                <article class="art-4">
                    <div class="box-shadow">
                        <a class="thumb thumb-254x173" href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-253x154" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?= $val['object_title'] ?>">
                            <?php
                            $video = ZyzHelpers::recurFetchMedia($val['resources']);
                            if(isset($video[0]['resource_id'])) {
                                echo ' <span class="load">'.
                                    getDurationVideoNoRandom($video[0]['resource_id']).
                                    '</span>';
                            }
                            ?>
                        </a>
                        <div class="des">
                            <span class="date"><?=$timeAgo?></span>
                            <h4><a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                            <ul class="bar">
                                <li><?= TtcHelpers::renderLinkIframe($val['id'],$val['term_primary'])?></li>
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </article>
            </div>
    <?php endforeach; endif; ?>
    </div>
<?php else : ?>
    <?php if(!empty($list)) :?>
        <?php foreach ($list as $key=>$val) :
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $timeAgo = date('d/m/Y', $val['object_date']);
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            ?>
            <div class="col-lg-4">
                <article class="art-4">
                    <div class="box-shadow">
                        <a class="thumb thumb-254x173" href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-253x154" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?= $val['object_title'] ?>">
                            <i class="icon icon-video"></i>
                            <?php
                            $video = ZyzHelpers::recurFetchMedia($val['resources']);
                            if(isset($video[0]['resource_id'])) {
                                echo ' <span class="load">'.
                                    getDurationVideoNoRandom($video[0]['resource_id']).
                                    '</span>';
                            }
                            ?>
                        </a>
                        <div class="des">
                            <span class="date"><?=$timeAgo?></span>
                            <h4><a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-love-d"></i> </a></li>
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; endif; ?>
<?php endif;?>