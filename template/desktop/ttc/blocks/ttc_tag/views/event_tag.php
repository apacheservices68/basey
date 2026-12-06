<?php
/**
 * Created by QuocHoi.
 * Date: 15/03/2019
 * Time: 10:13
 */

use common\components\constants\pageblock\PageConstant;

$tagLink = !empty($tag_name) ? renderLink(toSlug($tag_name['tag_name']), PageConstant::PAGE_PREFIX_TAG) . '-' . $tag_name['id'] . '.html' : '';
?>
<?php if (!empty($list)) : ?>
    <span class="line-border"></span>

    <div class="block block-hot">
        <?php if (isset($title) && $title != "") : ?>
            <h3 class="title-style"><?= $title; ?></h3>
        <?php else : ?>
            <h3 class="title-style"><?= !empty($tag_name['tag_name']) ? $tag_name['tag_name'] : ''; ?><a
                        class="btn-viewmore" href="<?= stripVietnamese($tagLink) ?>">Xem thêm</a></h3>
        <?php endif; ?>
        <div class="row">
            <?php foreach ($list as $key => $item) : ?>
                <div class="col-sm-4">
                    <article class="art-hot">
                        <a class="thumb" href="<?= isset($item['object_url']) ? getLink($item['object_url']) : ''; ?>">
                            <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '320', $item) : getImgDefaultTtc() ?>"
                                 alt='<?= isset($item['object_title']) ? $item['object_title'] : ''; ?>'>
                                 </a>
                        <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-b"></i>' : ''; ?>
                        <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                    data-comment="<?= $item['id'] ?>"
                                    href="<?= isset($item['object_url']) ? getLink($item['object_url']) : ''; ?>"
                                    title="<?= isset($item['object_title']) ? $item['object_title'] : ''; ?>"><?= isset($item['object_title']) ? $item['object_title'] : ''; ?></a>
                        </h4>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>