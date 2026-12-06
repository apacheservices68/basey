<?php if (!empty($list['data'])): ?>
    <?php foreach ($list['data'] as $item): ?>
        <li>
            <article class="art art-video-new no-border">
                <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>" class="thumbs">
                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '226') : getImgDefaultTtc() ?>"
                         class="lazy" style=""
                         alt='<?= $item['object_title'] ?>'
                    >
                    <?php
                    if (true) {
                        $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                        if (isset($video[0]['resource_id'])) {
                            echo '<span class="time">' .
                                getDurationVideoNoRandom($video[0]['resource_id']) .
                                '</span>';
                        }
                    }
                    ?></a>
                <div class="des">
                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                        <a href="<?= getLink($item['object_url']) ?>"
                           title="<?= $item['object_title'] ?>"
                           data-comment="<?= $item['id'] ?>">
                            <?= $item['object_title'] ?>
                        </a>
                    </h3>
                </div>
            </article>
        </li>
    <?php endforeach; ?>
<?php endif; ?>