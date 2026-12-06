<?php
/**
 * @author quocdaijr
 * @time 09:56, 22/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>

<?php foreach ($list as $item): ?>
    <div class="col-sm-4">
        <article class="art-video-top">
            <a class="thumb" href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>">
                <img
                    src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '234', $item) : getImgDefaultTtc() ?>"
                    alt='<?= $item['object_title'] ?>'
                >
                <?php
                $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                if (isset($video[0]['resource_id'])) {
                    echo '<span class="tit time">' .
                        getDurationVideoNoRandom($video[0]['resource_id']) .
                        '</span>';
                }
                ?>
            </a>
            <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                <a
                        data-comment="<?= $item['id'] ?>"
                        href="<?= getLink($item['object_url']) ?>"><?= $item['object_title'] ?>
                </a>
            </h4>
        </article>
    </div>
<?php endforeach; ?>