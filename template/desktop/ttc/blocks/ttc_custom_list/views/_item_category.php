<?php
/**
 * @author quocdaijr
 * @time 08:24, 22/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;

?>
<?php if (!empty($list)): ?>
    <?php foreach ($list as $key => $item): ?>
        <?php
        $Term = TtcHelpers::printTermObj($item['term_primary']);
        ?>
        <article class="art-lastest">
            <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>">
                <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '205', $item) : getImgDefaultTtc() ?>"
                     style=""
                     alt='<?= $item['object_title'] ?>'/>
                <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
            </a>
            <div class="des">
                <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                            data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                            title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h3>
                <p><?= minimizeSentence($item['object_excerpt'], 100) ?></p>
                <a class="cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?> - <span
                            class="day"><?= time_elapsed_string_vi(date('Y-m-d H:i:s', $item['object_date'])) ?></span></a>
                <?php if (!empty($item['tags'])): ?>
                    <section class="bread-crumbs bread-tag swiper-menu">
                        <div class="bread-slide swiper-wrapper">
                            <?php foreach ($item['tags'] as $k => $v) : ?>
                                <div class="swiper-slide"><a
                                            href="<?= TtcHelpers::printTagLink($v['tag_slug'], $v['id']) ?>"
                                            title="<?= TtcHelpers::printTagName($v['tag_name']) ?>"><?= TtcHelpers::printTagName($v['tag_name']) ?></a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
