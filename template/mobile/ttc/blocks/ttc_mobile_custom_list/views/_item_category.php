<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 26/03/2019
 * Time: 11:27
 */

use template\components\ttc\TtcHelpers;
use template\mobile\ttc\blocks\ttc_mobile_custom_list\Constants;

?>
<?php foreach ($list['data'][Constants::LIST_NEWEST] as $key => $item) : ?>
    <?php
    $Term = TtcHelpers::printTermObj($item['term_primary']);
    ?>
    <span class="border-m border-style"></span>
    <article class="art-feature">
        <a class="link-cat" href="<?= $Term['slug'] ?>" style=""><?= $Term['name'] ?> - <span
                    class="day"><?= time_elapsed_string_vi(date('Y-m-d H:i:s', $item['object_date'])) ?></span></a>
        <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
            <a data-comment="<?= $item['id'] ?>"
               href="<?= getLink($item["object_url"]) ?>"
               title="<?= $item["object_title"] ?>">
                <?= $item["object_title"] ?>
            </a>
        </h3>
        <a href="<?= getLink($item['object_url']) ?>"
           title="<?= $item['object_title'] ?>" class="thumbs">
            <img src="<?= !empty($item['object_thumbnail'])
                ? echoImageRatio($item['object_thumbnail'], '475')
                : getImgDefaultTtc() ?>" class="lazy"
                alt='<?= $item["object_title"] ?>'
            />
            <?php if ($item['term_primary'] == getenv('TTC_TERM_VIDEO')) : ?>
                <i class="icon icon-video-s"></i>
            <?php endif; ?>
        </a>
        <?php if (!empty($item['tags'])): ?>
            <section class="bread-crumbs bread-tag bread-tag-1 swiper-menu">
                <div class="bread-slide swiper-wrapper">
                    <?php foreach ($item['tags'] as $k => $v) : ?>
                        <div class="swiper-slide"><a href="<?= TtcHelpers::printTagLink($v['tag_slug'], $v['id']) ?>"
                                                     title="<?= TtcHelpers::printTagName($v['tag_name']) ?>"><?= TtcHelpers::printTagName($v['tag_name']) ?></a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </article>
<?php endforeach; ?>
