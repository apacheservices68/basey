<?php

use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
$title =TtcHelpers::getIconsTermid(getenv('TTC_TERM_TRUYEN_TRANH'));
?>
<!-- page section -->
<div class="title text-center">
    <div class="container">
        <h3><?= $title ?></h3>
    </div>
</div>
<?php if(!empty($data)) : ?>
<section class="page-section section-slider">
    <div class="container">
        <div class="slider-1">
            <?php
            foreach ($data as $key => $val) : ?>
                <?php if($key<7) : ?>
                    <?php
                    $url = getlink($val['object_url']);
                    $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
                    $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                    $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS').'/sources/mimg/transparent.png';
                    $Term = TtcHelpers::printTermObj($val['term_primary']);
                    $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
                    $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-s icon-video"></i>','<i class="icon icon-s icon-img" style="top: -86px;"></i>');
                    $timeAgo =  date('d/m/Y', $val['object_date']);
                    ?>
                    <div>
                        <article class="art-slide">
                            <div class="outer-thumb">
                                <a class="thumb" href="<?= $url ?>" title="<?=$val['object_title']?>">
                                    <?php if (count($listChild)):?>
                                        <div class="img-180x125" style="height: 0;position: relative">
                                            <div class="art__thumb-3 art__thumb-slide">
                                                <?php foreach ($listChild as $index => $image):?>
                                                    <?php
                                                    $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '1852',$image) : getImgDefaultTtc();
                                                    $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                                                    $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
                                                    $title = !empty($image['object_title']) ? $image['object_title'] : "";
                                                    ?>
                                                    <?php if ($index==2):?>
                                                        <div class="art__thumb-item">
                                                            <?=$icon?>
                                                            <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                                            <?php if (count($listChild) - ($index + 1) > 0):?>
                                                                <span>+<?=count($listChild) - ($index + 1)?></span>
                                                            <?php endif;?>
                                                        </div>
                                                        <?php break;?>
                                                    <?php else:?>
                                                        <div class="art__thumb-item"><img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                                    <?php endif;?>
                                                <?php endforeach;?>
                                            </div>
                                        </div>
                                    <?php else:?>
                                        <?=$icon?>
                                        <img class="img-180x125 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$val['object_title']?>" style="background: url(<?=$thumb?>) center center no-repeat; background-size: cover;">
                                    <?php endif;?>
                                </a>
                            </div>
                            <span class="time"><?=$timeAgo?></span>
                            <?php if(!empty($val['topic'])) :  ?>
                                <a class="seri-tag" href="<?=TtcHelpers::printTagLink($val['topic']['tag_slug'],$val['topic']['id'])?>" tabindex="0"><?=$val['topic']['tag_name']?></a>
                            <?php endif; ?>
                            <h4><a href="<?= $url ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h4>
                        </article>
                    </div>
                <?php endif; ?>
            <?php endforeach;?>
        </div>
    </div>
</section>
<span class="border-2"></span>
<!-- section first comic -->
<section class="page-section">
    <div class="container">
        <?php   foreach ($data as $key => $val) : ?>
        <?php if ($key > 6) : ?>
        <?php
        $url = getlink($val['object_url']);
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        /*-------------getcharacter----------*/
        $character = z()->dbHelper->getCharacterById($val['character_id']);
        $timeAgo =  date('d/m/Y', $val['object_date']);
        $term = !empty($val['term_primary']) ? TtcHelpers::printTermObj($val['term_primary']) : "";
        $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
        $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-s icon-video"></i>','<i class="icon icon-s icon-img" style="top: -86px;"></i>');
        $topic = !empty($val['topic']) ? $val['topic'] : "" ;
        ?>
        <article class="art-3 art-full mt-4 ">
            <?php if(!empty($character)) : ?>
                <?php
                $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                $char_name = $character['character_name'];
                $avatar = !empty($character) ? TtcHelpers::AvatarCdn($character['character_avatar_path'],"40") : '';
                /*-------------count like----------*/
                $count_like_char = TtcHelpers::getCountLikeChars([$val['character_id']], getenv('TTC_APP_ID'));
                $likeOfchar = !empty($count_like_char[$val['character_id']]) ? $count_like_char[$val['character_id']] : 0;
                ?>
                <div class="author_1">
                    <a class="img-author" href="<?=$char_url?>"><img src="<?=$avatar?>" alt=""><strong><?=$char_name?></strong></a>
                    <a href="javascript:void(0)"><?=$likeOfchar?> yêu thích</a>
                </div>
            <?php endif; ?>
            <h3><a href="<?= $url ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
            <span class="time"><i class="icon icon-clock"></i> <?=$timeAgo?></span>
            <div class="outer-thumb">
                <a class="thumbs" href="<?= $url ?>">
                    <?php if (count($listChild)):?>
                        <div class="art__thumb-3">
                            <?php foreach ($listChild as $index => $image):?>
                                <?php
                                $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '475') : getImgDefaultTtc();
                                $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                                $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
                                $title = !empty($image['object_title']) ? $image['object_title'] : "";
                                ?>
                                <?php if ($index==2):?>
                                    <div class="art__thumb-item">
                                        <?=$icon?>
                                        <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                        <?php if (count($listChild) - ($index + 1) > 0):?>
                                            <span>+<?=count($listChild) - ($index + 1)?></span>
                                        <?php endif;?>
                                    </div>
                                    <?php break;?>
                                <?php else:?>
                                    <div class="art__thumb-item"><img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                <?php endif;?>
                            <?php endforeach;?>
                        </div>
                    <?php else:?>
                        <?=$icon?>
                        <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$val['object_title']?>">
                        <?php if ($topic):?>
                            <a class="link-category" href="<?=TtcHelpers::printTagLink($topic['tag_slug'],$topic['id'])?>"><?= $topic['tag_name']?></a>
                        <?php endif;?>
                    <?php endif;?>
                </a>
            </div>
            <?php if (!empty($val['tags'])): ?>
                <ul class="slide-tags">
                    <?php foreach ($val['tags'] as $v) :
                        $list = z()->dbHelper->getListByTag($v['id'], 5,1, array(-1, time()), []);
                        if(!empty($list) && is_array($list)) :
                            $rand = array_rand($list);
                            $thumb = !empty($list[$rand]['object_thumbnail']) ? echoImageRatio($list[$rand]['object_thumbnail'], '60', $list[$rand]) : getImgDefaultTtc();
                            $tag_slug = TtcHelpers::printTagLink($v['tag_slug'], $v['id']);
                            $tag_name = TtcHelpers::printTagName($v['tag_name']);
                            ?>
                            <li class="slide-tags-item">
                                <img src="<?=$thumb?>>" alt="">
                                <a href="<?= !empty($tag_slug) ? $tag_slug : '' ?>"> <?= !empty($tag_name) ? $tag_name : '' ?></a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <div class="detail-comment mt-3">
                <ul class="wrapper-comment cm-wrap" data-cm="<?=getKeyListCmNewest($cm_id)?>">
                </ul>
                <div class="comment-write comment-write-1">
                    <div class="txtarea-comment">
                        <span style="color: #00000070;">Viết bình luận</span>
                        <span class="btn-sticker"></span>
                    </div>
                </div>
            </div>
        </article>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
<span class="border-1"></span>
<?php endif; ?>