<?php
/**
 * @author quocdaijr
 * @time 14:54, 18/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php if (!empty($list)): ?>
    <span class="line-border"></span>
    <div class="hightlight">
        <h3 class="title-style"><?= $title != '' ? $title : 'Các bài xem nhiều' ?></h3>
        <div class="list-media-1">
            <div class="row">
                <?php foreach ($list as $item): ?>
                    <div class="col-sm-3">
                        <article class="art-video-top">
                            <a class="thumb" href="<?= getLink($item['object_url']) ?>"
                               title="<?= $item['object_title'] ?>">
                                <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '234', $item) : getImgDefaultTtc() ?>"
                                     alt='<?= $item['object_title'] ?>'>
                                <?php
                                if (true) {
                                    $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                                    if (isset($video[0]['resource_id'])) {
                                        echo '<span class="tit time">' .
                                            getDurationVideoNoRandom($video[0]['resource_id']) .
                                            '</span>';
                                    }
                                }
                                ?>                        </a>
                            <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                        data-comment="<?= $item['id'] ?>"
                                        href="<?= getLink($item['object_url']) ?>"><?= $item['object_title'] ?></a></h4>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
