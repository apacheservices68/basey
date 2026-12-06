<?php use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

if(!empty($child_object)) :
    foreach ($child_object as $key => $val) :
        $thumb= !empty($val['resources']['images'][0]['resource_url']) ? echoImageRatio($val['resources']['images'][0]['resource_url'], '1200') : getImgDefaultTtc();
        $thumb_lazy= !empty($val['resources']['images'][0]['resource_url']) ? echoImageRatio($val['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
        $detail_id = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
            ?>
            <figure data-childComment="<?= getKeyListCmNewest($detail_id) ?>" data-index="<?=$key?>" data-target="#commentModal" data-toggle="modal">
                <img class="figer lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="">
            </figure>
    <?php endforeach; ?>
    <?= $this->render('popup_comment',['data'=>$child_object]) ?>
<?php else: ?>
    <article id="content">
        <?=$content?>
    </article>
<?php endif; ?>
