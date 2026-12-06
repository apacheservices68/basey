<?php use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

if(!empty($list)) : ?>
<?php foreach ($list as $key=>$val) :
    $timeAgo =  date('d/m/Y', $val['object_date']);
    $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
    $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '605') : getImgDefaultTtc();
    $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
    $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
    ?>
    <article class="art-4 mb-4 mt-4">
        <?php if(!empty($val['object_character'])) : ?>
            <?php
            $char_url = renderLink($val['object_character']['slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $val['object_character']['id'] . '.html';
            $char_name =  !empty($val['object_character']['name']) ? $val['object_character']['name'] : '';
            $avatar_path = preg_replace('/(https.*source\/)/m', '', !empty($val['object_character']['avatar']) ? $val['object_character']['avatar'] : '');
            $avatar = TtcHelpers::AvatarCdn($avatar_path,"60");
            /*-------------count like----------*/
            $count_like_char = TtcHelpers::getCountLikeChars([$val['object_character']['id'] ], getenv('TTC_APP_ID'));
            $likeOfchar = !empty($count_like_char[$val['object_character']['id'] ]) ? $count_like_char[$val['object_character']['id'] ] : 0;
            ?>
            <div class="author_1">
                <a class="img-author" href="<?=$char_url?>"><img src="<?=$avatar?>" alt=""><strong><?=$char_name?></strong></a>
                <a href="<?=$char_url?>"><?=$likeOfchar?> yêu thích</a>
            </div>
        <?php endif; ?>
        <h3><a href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
<!--        <span class="time"><i class="icon icon-clock"></i> --><?//=$timeAgo?><!--</span>-->
        <div class="outer-thumb">
            <a class="thumbs" href="<?= getlink($val['object_url']) ?>">
                <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$val['object_title']?>">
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
<?php endforeach; ?>
<?php endif; ?>
