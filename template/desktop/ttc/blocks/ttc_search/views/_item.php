<?php
/**
 * @author quocdaijr
 * @time 16:57, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php
use yii\helpers\Html;
use template\components\ttc\TtcHelpers;
//$url = \common\content\content_type\article\Article::buildPublicUrl($val['slug'], $val['id']);
$url ='/' . stripVietnamese($val['slug']) . '-' . $val['id'] . '.html';
$detail = z()->dbHelper->getObjectDetailById($val['id']);
?>
<article class="art-lastest">
    <a href="<?= $url ?>" title="<?=$val['title']?>">
        <img src="<?= !empty($val['thumbnail']) ? echoImageRatio($val['thumbnail'], '226',$val) : getImgDefaultTtc() ?>" style=""
        alt='<?=$val['title']?>'
        >
        <?=@echo13Icons($val['icon'])?>
    </a>
    <div class="des">
        <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($val['id'])?>">
            <a data-comment="<?=$val['id']?>" href="<?= $url ?>" title="<?= $val['name'] ?>">
                <?php if(isset($val['isLive'])):?>
                    <?=echo13Icons($val['live'] , 'Live')?>
                <?php endif;?>
                <?=$val['name']?>
            </a>
            <?php if (isset($val['comment_count'])) :?>
                <span class="outer-icon">
                    <span class="number"><?=$val['comment_count']?></span>
                    <i class="icon icon-comment"></i>
                </span>
            <?php endif;?>
        </h3>
        <?php
        $termid = !empty($val['terms'][0]['id']) ? $val['terms'][0]['id'] : '';
        $Term = TtcHelpers::printTermObj($termid);
        ?>
        <a class="cat" href="<?= $Term['slug']?>"><?= $Term['name']?></a>
        <p><?=$val['excerpt']?></p>
<!--        --><?php //if(!empty($detail['related_objects'])):?>
<!--            --><?php
//            $related = $detail['related_objects'][0];
//            $related_link = \common\content\content_type\article\Article::buildPublicUrl($related['object_slug'], $related['id']);
//            ?>
<!--            <article class="art-s">-->
<!--                <a href="--><?//=$related_link?><!--" title="--><?//=$related['object_title']?><!--">-->
<!--                    --><?php //if(isset($related['object_thumbnail'])):?>
<!--                        <img src="--><?//= !empty($related['object_thumbnail']) ? echoImageRatio($related['object_thumbnail'], '226',$related) : getImgDefaultTtc() ?><!--" >-->
<!--                    --><?php //endif;?>
<!--                </a>-->
<!--                <h4>-->
<!--                    <a href="--><?//=$related_link?><!--" title="--><?//=$related['object_title']?><!--">--><?//=$related['object_title']?><!--</a>-->
<!--                </h4>-->
<!--            </article>-->
<!---->
<!--        --><?php //endif;?>
    </div>
</article>
