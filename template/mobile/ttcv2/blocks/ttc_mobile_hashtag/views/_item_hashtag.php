<?php use template\components\ttc\TtcHelpers;

if(!empty($list)) :
    foreach ($list as $key=>$val) :
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $TimAgo=  date('d/m/Y', $val['object_date']);
        $term= TtcHelpers::printTermObj($val['term_primary']);
        $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
        $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
        $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;"></i>');
        ?>
        <article class="art-3 mb-4">
            <h3><a href="<?=getlink($val['object_url'])?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h3>
            <div class="outer-time">
                <a class="category" href="<?=$term['slug']?>"><?=$term['name']?></a>
                <span class="time"><i class="icon icon-clock"></i><?=$TimAgo?></span>
            </div>
            <div class="outer-thumb">
                <a class="thumbs" href="<?=getlink($val['object_url'])?>">
                 <?= $icon?>
                 <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="">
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
<?php endif;?>
