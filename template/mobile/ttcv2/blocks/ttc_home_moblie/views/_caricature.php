<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
$title =!empty($term) ? TtcHelpers::getIconsTermid($term) : '';
if (!empty($data)) : ?>
    <!-- section biếm họa -->
<span class="border-2"></span>
<section class="page-section">
    <div class="title">
        <div class="container">
            <h3><?= $title ?></h3>
        </div>
    </div>
    <div class="container">
        <?php foreach ($data as $key => $val) : ?>
<!--------------renderListBh----------------->
           <?php if($key==0) : ?>
            <?php
                $url = getlink($val['object_url']);
                $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
                $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                $timeAgo =  date('d/m/Y H:i', $val['object_date']);
                $term = TtcHelpers::printTermObj($val['term_primary']);
                $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
                $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img" style="top: -123px;"></i>');
                ?>
                <article class="art-3 art-full ">
                    <span class="time"><i class="icon icon-clock"></i> <?=$timeAgo?></span>
                    <h3><a href="<?=$url?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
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
                                                <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                                <?=$icon?>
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
                                <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?= !empty($value['object_title']) ? $value['object_title'] : ''?>">
                            <?php endif;?>
                        </a>
                        <?php
                        $character = z()->dbHelper->getCharacterById($val['character_id']);
                        if (!empty($character)){
                            $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                            $char_name= $character['character_name'];
                            $avatar = TtcHelpers::AvatarCdn($character['character_avatar_path'],"40");
                            echo '             <a href="'.$char_url.'" class="author"><img src="'.$avatar.'" alt=""></a>';
                        }
                        ?>
<!--                        -------------count like------------>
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
                        <div class="detail-comment mt-3">
                            <div class="comment-write comment-write-1">
                                <div class="txtarea-comment">
                                    <span style="color: #00000070;">Viết bình luận</span>
                                    <span class="btn-sticker"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            <div class="row">
                <span class="border-1 mt-3 w-100"></span>
            </div>
    <?php  else: ?>
        <?php
            $url = getlink($val['object_url']);
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $timeAgo =  date('d/m/Y H:i', $val['object_date']);
            $term = TtcHelpers::printTermObj($val['term_primary']);
            $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
                /*-------------getcharacter----------*/
            $character = z()->dbHelper->getCharacterById($val['character_id']);
            $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img" style="top: -123px;"></i>');
            ?>
            <article class="art-4 mb-4 mt-4">
                <?php if(!empty($character)) : ?>
                    <?php
                        $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                        $char_name= $character['character_name'];
                        $avatar = TtcHelpers::AvatarCdn($character['character_avatar_path'],"40");
                        /*-------------count like----------*/
                        $count_like_char = TtcHelpers::getCountLikeChars([$val['character_id']], getenv('TTC_APP_ID'));
                        $likeOfchar = !empty($count_like_char[$val['character_id']]) ? $count_like_char[$val['character_id']] : 0;
                    ?>
                    <div class="author_1">
                        <a class="img-author" href="<?=$char_url?>"><img src="<?= $avatar?>" alt=""><strong><?=$char_name?></strong></a>
                        <a href="<?=$char_url?>"><?=$likeOfchar?> yêu thích</a>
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
                                            <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                            <?php if (count($listChild) - ($index + 1) > 0):?>
                                                <span>+<?=count($listChild) - ($index + 1)?></span>
                                            <?php endif;?>
                                        </div>
                                        <?php break;?>
                                    <?php else:?>
                                        <div class="art__thumb-item"><img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$title?>" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                    <?php endif;?>
                                <?php endforeach;?>
                            </div>
                        <?php else:?>
                            <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?= !empty($value['object_title']) ? $value['object_title'] : ''?>">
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
     <?php endif; ?>
   <?php endforeach; ?>
    </div>
</section>
<?php endif ;?>
<?php
$js = <<<JS

JS;

$this->registerJS($js, \yii\web\View::POS_END);
?>