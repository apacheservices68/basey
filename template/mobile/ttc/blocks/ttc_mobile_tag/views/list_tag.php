<?php
$taglink = !empty($tag_link) ? $tag_link : '';
$tagname = !empty($tag_name['tag_name']) ? $tag_name['tag_name'] : '';
?>
<?php if (!empty($list)) : ?>
    <div class="hightlight hightlight-slide bg-gray">
        <div class="container">
            <div class="title-border">
                <h2><a href="<?= $taglink ?>" title="<?= $tagname ?>"><?= $tagname ?></a></h2>
            </div>
            <div class="slider single-item-1">
                <?php foreach ($list as $key => $item) : ?>
                    <div>
                        <article class="art-main">
                            <a href="<?= getLink($item['object_url']) ?>" title="" class="thumbs">
                                <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '226') : getImgDefaultTtc() ?>"
                                     alt='​<?= $item['object_title'] ?>'
                                >
                                <?= isset($item['icon'][0]) && $item['icon'][0] == \common\components\constants\object\Constant::OBJECT_ICON_VIDEO ? '<i class="icon icon-video"></i>' : null; ?>
                            </a>
                            <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                <a href="<?= getLink($item['object_url']) ?>"
                                   title="<?= $item['object_title'] ?>">​<?= $item['object_title'] ?></a>
                                <?php if ($list[0]['object_comment_count'] > 0) : ?>
                                    <span class="outer-icon"><span
                                                class="number"><?= $item['object_comment_count'] ?></span><span
                                                class="icon-comment"></span></span>
                                <?php endif ?>
                            </h3>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
