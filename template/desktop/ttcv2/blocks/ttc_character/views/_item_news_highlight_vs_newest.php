<?php
/**
 * Created by PhpStorm.
 * User: Loi Nguyen
 * Date: 09/12/2019
 * Time: 13:52
 */

use template\components\ttc\TtcHelpers;
use yii\helpers\Html;
use common\components\constants\pageblock\PageConstant;
?>
<?php if (!empty($list)) :
    foreach ($list as $key => $val) : ?>
    <?php
        $detail =z()->dbHelper->getDetailByMappingId($val['mapping_id']);
        $thumb = !empty($detail['object_thumbnail']) ? echoImageRatio($detail['object_thumbnail'], '605') : getImgDefaultTtc();
        $timeAgo = time_elapsed_string_vi(date('Y-m-d H:i:s', $detail['object_date']));
        $detail_idx = !empty($detail['mapping_id']) ? $detail['mapping_id'] : $detail['id'];
        $listChild = !empty($detail['child_objects']) ? $detail['child_objects'] : [];
        $url = !empty($detail) ? $detail['object_url'] : '';
        $title =!empty($detail['title']) ? $detail['title'] : '';

        $character = !empty($detail['character']) ? $detail['character'] : '';

        $character_id = !empty($data[0]['character']['id']) ? $data[0]['character']['id'] : 0;
        if (empty($character_id)) {
            $character_id = !empty($data[0]['character'][0]['id']) ? $data[0]['character'][0]['id'] : 0;
        }

        $character_id = !empty($detail['character_id']) ? $detail['character_id'] : 0;
        $character = z()->dbHelper->getCharacterById($character_id);
        $avatar = !empty($character['character_avatar_path']) ? TtcHelpers::AvatarCdn($character['character_avatar_path'],"40") : '';
        $char_url = !empty($character['character_slug']) ? renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html' : '';
        $char_name = !empty($character['character_name']) ? $character['character_name'] : '';
        ?>
    <article class="art-4 mb-4" data-comment="<?=getKeyListCmNewest($detail_idx) ?>">
        <div class="box-shadow">
            <div class="author_1">
                <a class="img-author" href="<?=$char_url?>">
                    <img src="<?=$avatar?>" alt=""><strong><?=$char_name?></strong>
                </a>
                <a><?=$timeAgo?></a>
            </div>
            <h3><a href="<?= getlink($url) ?>"
                   title="<?= $title ?>"><?= $title ?></a></h3>
            <div class="outer-thumb">
                <?php if(!empty($listChild)) :
                     if (count($listChild)): ?>
                    <div class="art__thumb-3">
                        <?php foreach ($listChild as $index => $image): ?>
                            <?php
                            $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '1200') : getImgDefaultTtc();
                            $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
                            $title = !empty($image['object_title']) ? $image['object_title'] : "";
                            $detail_id = !empty($image['mapping_id']) ? $image['mapping_id'] : $image['id'];
                            ?>
                            <?php if ($index == 2): ?>
                                <figure data-childComment="<?= getKeyListCmNewest($detail_id) ?>"
                                        class="art__thumb-item" data-target="#commentModal<?=$detail_idx?>"
                                        data-toggle="modal" data-index="<?= $index?>">
                                    <img src="<?= $thumb ?>" alt="<?= $title ?>"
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
                                    <img src="<?= $thumb ?>" alt="<?= $title ?>"
                                         style="background: url(<?= $src ?>) center center no-repeat; background-size: cover;">
                                </figure>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?= $this->render('popup_comment', ['data' => $listChild,'id'=>$detail_idx]) ?>
                <?php endif; ?>
                <?php else: ?>
                    <a href="<?= getlink($detail['object_url']) ?>">
                        <img class="figer" src="<?= $thumb ?>"
                             alt="<?= !empty($detail['object_title']) ? $detail['object_title'] : '' ?>">
                    </a>
                <?php endif; ?>
                <span class="caption"><?= $detail['object_excerpt'] ?></span>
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
