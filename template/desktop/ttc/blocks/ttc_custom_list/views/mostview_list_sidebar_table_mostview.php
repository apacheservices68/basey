<?php
/**
 * @author quocdaijr
 * @time 15:33, 15/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php if (!empty($list)): ?>
<?php if ($this->context->page['display_type'] == 'detail' || $this->context->page['display_type'] == 'main' || $this->context->page['display_type'] == 'search' || $this->context->page['display_type'] == 'trending'): ?>
<div class="block-bar">
    <zone id="k1hb5nfb"></zone>
    <script> arfAsync.push("k1hb5nfb");</script>
</div>
<div class="block-bar sticky-top">
    <?php else: ?>
    <div class="block-bar">
        <?php endif; ?>
        <h3 class="title-note"><a><?= $title != '' ? $title : 'Đáng Chú Ý' ?></a></h3>
        <div class="bg-gray">
            <?php foreach ($list as $key => $item) : ?>
                <?php if ($key == 0): ?>
                    <article class="art-bar-b">
                        <a href="<?= getLink($item['object_url']) ?>"><img
                                    src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '280', $item) : getImgDefaultTtc() ?>"
                                    alt='<?= $item['object_title'] ?>'>
                            <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-b"></i>' : ''; ?>
                        </a>
                        <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                    data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                    title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h4>
                    </article>
                <?php else: ?>
                    <article class="art-bar-s art-hori">
                        <a href="<?= getLink($item['object_url']) ?>"><img
                                    src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '122', $item) : getImgDefaultTtc() ?>"
                                    alt='<?= $item['object_title'] ?>'>
                            <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-b"></i>' : ''; ?>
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

