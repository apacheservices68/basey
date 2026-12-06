<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */

use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use yii\helpers\Html;

?>
<?php if(!empty($list)) : ?>
<?php foreach ($list as $key => $val) : ?>
    <?php
    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '605') : getImgDefaultTtc();
    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
    $character = z()->dbHelper->getCharacterById($val['character_id']);
    $timeAgo = date('d/m/Y H:i', $val['object_date']);
    $detail_idx = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
    $term_id =!empty($val['object_terms'][0]['id']) ? $val['object_terms'][0]['id'] : "" ;
        ?>
    <article class="art-4 mb-4" data-comment="<?=getKeyListCmNewest($detail_idx) ?>"
             data-oid="<?=$detail_idx?>"
             data-title="<?=b6e($val['object_title']) ?>"
             data-termid="<?=$term_id ?>"
             data-ourl="<?=getlink($val['object_url'])?>">
        <div class="box-shadow">
            <?php if (!empty($character)) : ?>
                <?php
                $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                $char_name = $character['character_name'];
                $avatar = TtcHelpers::AvatarCdn($character['character_avatar_path'],"40");
                $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
                ?>
                <div class="author_1">
                    <a class="img-author" href="<?= $char_url ?>"><img src="<?= $avatar ?>"
                                                                       alt=""><strong><?= $char_name ?></strong></a>
                    <a><?= $timeAgo ?></a>
                </div>
            <?php endif; ?>
            <h3><a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h3>
            <div class="outer-thumb">
                <?php if(!empty($listChild)) :
                    if (count($listChild)): ?>
                    <div class="art__thumb-3">
                        <?php foreach ($listChild as $index => $image): ?>
                            <?php
                            $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '1200') : getImgDefaultTtc();
                            $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                            $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
                            $title = !empty($image['object_title']) ? $image['object_title'] : "";
                            $detail_id = !empty($image['mapping_id']) ? $image['mapping_id'] : $image['id'];
                            ?>
                            <?php if ($index == 2): ?>
                                <figure data-childComment="<?= getKeyListCmNewest($detail_id) ?>"
                                        class="art__thumb-item" data-target="#commentModal<?=$detail_idx?>"
                                        data-toggle="modal" data-index="<?= $index?>">
                                    <img class="lazyload" src="<?= $thumb_lazy ?>"  data-original="<?=$thumb?>" alt="<?= $title ?>"
                                         style="background: url(<?= $src ?>) center center no-repeat; background-size: cover;">
                                    <?php if (count($listChild) - ($index + 1) > 0): ?>
                                        <span>+<?= count($listChild) - ($index + 1) ?></span>
                                    <?php endif; ?>
                                </figure>
                                <?php break; ?>
                            <?php else: ?>
                                <figure data-childComment="<?= getKeyListCmNewest($detail_id) ?>"
                                        class="art__thumb-item" data-target="#commentModal<?=$detail_idx?>"
                                        data-toggle="modal" data-index="<?= $index ?>">
                                    <img class="lazyload" src="<?= $thumb_lazy ?>"  data-original="<?=$thumb?>" alt="<?= $title ?>"
                                         style="background: url(<?= $src ?>) center center no-repeat; background-size: cover;">
                                </figure>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?= $this->render('popup_comment', ['data' => $listChild,'id'=>$detail_idx]) ?>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= getlink($val['object_url']) ?>">
                      <img class="lazyload figer" src="<?= $thumb_lazy ?>"  data-original="<?=$thumb?>"
                             alt="<?= !empty($val['object_title']) ? $val['object_title'] : '' ?>">
                    </a>
                <?php endif; ?>
                <span class="caption"><?= $val['object_excerpt'] ?></span>
            </div>
            <section class="comment-container">
                <div class="detail-comment" style="padding-top: 10px;">
                    <ul class="wrapper-comment">
                    </ul>
                </div>
            </section>
        </div>
    </article>
<?php endforeach; ?>
<?php endif; ?>