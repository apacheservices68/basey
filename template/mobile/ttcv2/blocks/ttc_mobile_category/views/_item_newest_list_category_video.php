<?php
/**
 * @author : Loi Nguyen
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
use template\components\ttc\TtcHelpers;
?>
<?php if (!empty($list)) : ?>
    <?php foreach($list as $value) :
        $term = !empty($value['term_primary']) ? TtcHelpers::printTermObj($value['term_primary']) : "";
        $thumb = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '475') : getImgDefaultTtc();
        $thumb_lazy = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '15') : getImgDefaultTtc();
        $timeAgo =  date('d/m/Y', $value['object_date']);
        $cm_id = !empty($value['mapping_id']) ?  $value['mapping_id'] : $value['id'];
        ?>
        <article class="art-3 art-video-cat mt-4 list-ads   ">
            <h3><a href="<?=getLink($value["object_url"])?>" title="<?=$value['object_title']?>"><?= !empty($value['object_title']) ? $value['object_title'] : ''?></a></h3>
            <div class="outer-time">
                <a class="category" href="<?= !empty($term['slug']) ? $term['slug'] : '' ?>"><?= !empty($term['name']) ? $term['name'] : '' ?></a>
                <span class="time"><i class="icon icon-clock"></i> <?= $timeAgo ?></span>
            </div>
            <div class="outer-thumb">
                <a class="thumb" href="<?=getLink($value["object_url"])?>" title="<?=$value['object_title']?>">
                    <i class="icon icon-video" style="top: 50%;left: 50%;width: 60px;height: 60px;margin-left: -40px;margin-top: -40px;"></i>
                    <img class="img-1x1 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?= !empty($value['object_title']) ? $value['object_title'] : ''?>"
                         style="background: url(<?= $thumb?>) center center no-repeat; background-size: cover;">
                </a>
            </div>
            <?php if (!empty($value['tags'])): ?>
                <ul class="slide-tags">
                    <?php foreach ($value['tags'] as $v) :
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