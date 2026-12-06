<?php
/**
 * @author quocdaijr
 * @time 11:10, 13/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

?>
<?php if (!empty($list['data'])): ?>
    <?php
    $result = array();
    if (!empty($list['data'][0]) && is_array($list['data'][0])) {
        foreach ($list['data'][0]['object_terms'] as $term) {
            if ($list['term_select'] == $term['id']) {
                $result = $term;
            }
        }
    }
    $termName = !empty($result['name']) ? getNameTerm($result['name']) : '';
    $termLink = !empty($result['slug']) ? TtcHelpers::getLinkTermBySlug($result['slug']) : '';
    $termId = !empty($result['id']) ? $result['id'] : '';
    ?>
    <div class="block-bar<?= ($termId == getenv('TTC_TERM_BIEM_HOA')) ? ' sticky-top' : '' ?>">
        <h3 class="title-note"><a href="<?= $termLink ?>" title="<?= $termName ?>"><?= $termName ?></a></h3>
        <div class="bg-gray">
            <?php foreach ($list['data'] as $key => $item) : ?>
                <?php if ($key == 0): ?>
                    <article class="art-bar-b">
                        <a href="<?= getLink($item['object_url']) ?>">
                            <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '280', $item) : getImgDefaultTtc() ?>"
                                 alt='<?= $item['object_title'] ?>'
                            >
                            <?php if ($termId == getenv('TTC_TERM_VIDEO')) : ?>
                                <?php
                                if (true) {
                                    $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                                    if (isset($video[0]['resource_id'])) {
                                        echo '<span class="tit time">' .
                                            getDurationVideoNoRandom($video[0]['resource_id']) .
                                            '</span>';
                                    }
                                }
                                ?>
                            <?php endif; ?>
                        </a>
                        <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                    data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                    title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h4>
                    </article>
                <?php else: ?>
                    <article class="art-bar-s art-hori">
                        <a href="<?= getLink($item['object_url']) ?>">
                            <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '122', $item) : getImgDefaultTtc() ?>"
                                 alt='<?= $item['object_title'] ?>'>
                            <?php if ($termId == getenv('TTC_TERM_VIDEO')) : ?>
                                <?php
                                if (true) {
                                    $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                                    if (isset($video[0]['resource_id'])) {
                                        echo '<span class="tit time">' .
                                            getDurationVideoNoRandom($video[0]['resource_id']) .
                                            '</span>';
                                    }
                                }
                                ?>
                            <?php endif; ?>
                        </a>
                        <div class="des">
                            <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                        data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                        title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h4>
                        </div>
                    </article>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>