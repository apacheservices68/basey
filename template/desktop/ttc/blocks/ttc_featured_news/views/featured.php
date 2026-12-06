<?php
/**
 * @author quocdaijr
 * @time 09:41, 11/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\desktop\ttc\blocks\ttc_featured_news\Constants;

?>
<div class="outer outer-top">
    <section class="content">
        <?php if (!empty($list[Constants::LIST_ORDER_1]) && !empty($list[Constants::LIST_ORDER_2])) : ?>
            <div class="block-top">
                <article class="art-top-1">
                    <a class="thumb" href="<?= getLink($list[Constants::LIST_ORDER_1][0]['object_url']) ?>"
                       title="<?= $list[Constants::LIST_ORDER_1][0]['object_title'] ?>">
                        <img style=""
                             src="<?= !empty($list[Constants::LIST_ORDER_1][0]['object_thumbnail']) ? echoImageRatio($list[Constants::LIST_ORDER_1][0]['object_thumbnail'], '471', $list[Constants::LIST_ORDER_1][0]) : getImgDefaultTtc() ?>"
                             alt='<?= $list[Constants::LIST_ORDER_1][0]['object_title'] ?>'
                        >
                        <?= isset($list[Constants::LIST_ORDER_1][0]['term_primary']) && $list[Constants::LIST_ORDER_1][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-big"></i>' : ''; ?>
                    </a>
                    <h2 class="hasComment"
                        data-linkgetcount="<?= getKeyCountCm($list[Constants::LIST_ORDER_1][0]['id']) ?>"><a
                                data-comment="<?= $list[Constants::LIST_ORDER_1][0]['id'] ?>"
                                href="<?= getLink($list[Constants::LIST_ORDER_1][0]['object_url']) ?>"
                                title="<?= $list[Constants::LIST_ORDER_1][0]['object_title'] ?>">​<?= $list[Constants::LIST_ORDER_1][0]['object_title'] ?></a>
                    </h2>
                    <p><?= minimizeSentence($list[Constants::LIST_ORDER_1][0]['object_excerpt'], 100) ?></p>
                </article>

                <article class="art-top-2">
                    <a class="thumb" href="<?= getLink($list[Constants::LIST_ORDER_2][0]['object_url']) ?>"
                       title="<?= $list[Constants::LIST_ORDER_2][0]['object_title'] ?>">
                        <img src="<?= !empty($list[Constants::LIST_ORDER_2][0]['object_thumbnail']) ? echoImageRatio($list[Constants::LIST_ORDER_2][0]['object_thumbnail'], '1852', $list[Constants::LIST_ORDER_2][0]) : getImgDefaultTtc() ?>"
                             alt='<?= $list[Constants::LIST_ORDER_2][0]['object_title'] ?>'
                        >
                        <?= isset($list[Constants::LIST_ORDER_2][0]['term_primary']) && $list[Constants::LIST_ORDER_2][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-b"></i>' : ''; ?>
                    </a>
                    <h2 class="hasComment"
                        data-linkgetcount="<?= getKeyCountCm($list[Constants::LIST_ORDER_2][0]['id']) ?>"><a
                                data-comment="<?= $list[Constants::LIST_ORDER_2][0]['id'] ?>"
                                href="<?= getLink($list[Constants::LIST_ORDER_2][0]['object_url']) ?>"
                                title="<?= $list[Constants::LIST_ORDER_2][0]['object_title'] ?>"><?= $list[Constants::LIST_ORDER_2][0]['object_title'] ?></a>
                    </h2>
                </article>
            </div>
        <?php endif; ?>
        <?php if (!empty($list[Constants::LIST_ORDER_3])) : ?>
            <div class="outer-slider">
                <div class="slider single-top">
                    <?php foreach ($list[Constants::LIST_ORDER_3] as $item) : ?>
                        <div>
                            <article class="art-slider">
                                <a class="thumb" href="<?= getLink($item['object_url']) ?>">
                                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '212', $item) : getImgDefaultTtc() ?>"
                                         alt='<?= $item['object_title'] ?>'>
                                    <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                                </a>
                                <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                            href="<?= getLink($item['object_url']) ?>" data-comment="<?= $item['id'] ?>"
                                            title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>
                                </h4>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>
    <!------------- Ads ------------->
    <aside class="sidebar">
        <div class="block-bar block-qc">
<!--            <video style="width: 300px;height: 600px;" autoplay="" muted="">-->
<!--                <source src="https://cdncuoi.tuoitre.vn/ttc/r/2019/09/02/demo-promo-1567358114.mp4" type="video/mp4">-->
<!--            </video>-->
            <zone id="k1hb5nfb"></zone>
            <script> arfAsync.push("k1hb5nfb");</script>
        </div>
    </aside>
</div>
