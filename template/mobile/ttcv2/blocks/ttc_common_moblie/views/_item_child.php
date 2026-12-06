<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

$ishow= !empty($charshow) ? 1 : 0;
if (!empty($list)) : ?>
    <?php foreach ($list as $key => $val) : ?>
        <?php
        $url = getlink($val['object_url']);
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $tetmid= !empty($val['term_primary']) ? $val['term_primary'] : '';
        /*-------------getcharacter----------*/
        $character = !empty($val['character_id']) ? z()->dbHelper->getCharacterById($val['character_id']) : '';
        $timeAgo =  date('d/m/Y', $val['object_date']);
        $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
        $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;"></i>');
        $topic = !empty($val['topic']) ? $val['topic'] : "" ;
        ?>
                <article class="art-4 mb-4 mt-4 list-ads">
                    <?php if(!empty($character)) : ?>
                    <?php
                    $char_url = !empty($character) ? renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html' : '';
                    $char_name = !empty($character) ? $character['character_name'] : '';
                    $avatar = !empty($character) ? TtcHelpers::AvatarCdn($character['character_avatar_path'],"40") : '';
                    /*-------------count like----------*/
                    $count_like_char = TtcHelpers::getCountLikeChars([$val['character_id']], getenv('TTC_APP_ID'));
                    $likeOfchar = !empty($count_like_char[$val['character_id']]) ? $count_like_char[$val['character_id']] : 0;
                    ?>
                    <div class="author_1">
                        <a class="img-author" href="<?=$char_url?>"><img src="<?=$avatar?>" alt=""><strong><?=$char_name?></strong></a>
                        <a href="<?=$char_url?>"><?= $likeOfchar?> Yêu thích</a>
                    </div>
                    <?php endif;?>
                <h3><a href="<?=$url?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
                <span class="time"><i class="icon icon-clock"></i> <?=$timeAgo?></span>
                <div class="outer-thumb">
                    <a class="thumbs" href="<?=$url?>">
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
                                            <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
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
                            <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$val['object_title']?>">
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
                            <span class="border-radius"></span>
                        </div>
                    </div>
                </article>
      <?php endforeach;?>
<?php endif; ?>

