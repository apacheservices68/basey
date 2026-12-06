<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_BIEM_HOA'),'img');
?>
<section class="section">
    <div class="title title-icon">
        <h3><?=$title?></h3>
        <?php if (!empty($list_char)) : ?>
            <ul class="list-author">
                <?php foreach ($list_char as $k=> $value) : if($k<6) :
                    $char_url = renderLink($value['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $value['id'] . '.html';
                    $char_name = $value['character_name'];
                    $avatar_lazy =TtcHelpers::AvatarCdn($value['character_avatar_path'],"15");
                    $avatar =TtcHelpers::AvatarCdn($value['character_avatar_path'],"60");
                    ?>
                    <li>
                        <a href="<?=$char_url?>" title="<?=$char_name?>">
                            <img class="lazyload" src="<?= $avatar_lazy ?>" data-original="<?= $avatar ?>" alt="<?=$char_name?>">
                          </a>
                    </li>
                <?php endif;endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <div class="row row-b">
        <?php foreach ($data as $key => $val) : ?>
            <?php if ($key <= 1) : ?>
                <?php
                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                $character = z()->dbHelper->getCharacterById($val['character_id']);
                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img-d"></i>');
                ?>
                <div class="col-lg-6">
                    <article class="art-4">
                        <?php if(!empty($character)) : ?>
                            <?php
                            $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                            $char_name = $character['character_name'];
                            $avatar = TtcHelpers::AvatarCdn($character['character_avatar_path'],"40");
                            /*-------------count like----------*/
                            $count_like_char = TtcHelpers::getCountLikeChars([$val['character_id']], getenv('TTC_APP_ID'));
                            $likeOfchar = !empty($count_like_char[$val['character_id']]) ? $count_like_char[$val['character_id']] : 0;
                            ?>
                            <div class="author_1">
                                <a class="img-author" href="<?=$char_url?>"><img src="<?=$avatar?>" alt=""><strong><?=$char_name?></strong></a>
                                <a href="<?=$char_url?>"><?=$likeOfchar?> yêu thích</a>
                            </div>
                        <?php endif; ?>
                        <a class="thumb thumb-375x257" href="<?= getlink($val['object_url']) ?>"
                           title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-375x257" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>" alt="<?= $val['object_title'] ?>">
                            <?=$icon?>
                        </a>
                        <div class="des">
                            <h4><a href="<?= getlink($val['object_url']) ?>"
                                   title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                            <ul class="bar">
                                <li><a href="#" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </article>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <span class="border-1"></span>
    <div class="row row-b">
        <?php foreach ($data as $key => $val) : ?>
            <?php if ($key > 1) : ?>
                <?php
                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val, TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                $character = z()->dbHelper->getCharacterById($val['character_id']);
                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img-d"></i>');
                ?>
                <div class="col-lg-6">
                    <article class="art-4">
                        <?php if(!empty($character)) : ?>
                            <?php
                            $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                            $char_name = $character['character_name'];
                            $avatar = TtcHelpers::AvatarCdn( $character['character_avatar_path'],"40");
                            /*-------------count like----------*/
                            $count_like_char = TtcHelpers::getCountLikeChars([$val['character_id']], getenv('TTC_APP_ID'));
                            $likeOfchar = !empty($count_like_char[$val['character_id']]) ? $count_like_char[$val['character_id']] : 0;
                            ?>
                            <div class="author_1">
                                <a class="img-author" href="<?=$char_url?>"><img src="<?=$avatar?>" alt=""><strong><?=$char_name?></strong></a>
                                <a href="<?=$char_url?>"><?=$likeOfchar?> yêu thích</a>
                            </div>
                        <?php endif; ?>
                        <a class="thumb thumb-375x257" href="<?= getlink($val['object_url']) ?>"
                           title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-375x257" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>" alt="<?= $val['object_title'] ?>">
                            <?=$icon?>
                        </a>
                        <div class="des">
                            <h4><a href="<?= getlink($val['object_url']) ?>"
                                   title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </article>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
