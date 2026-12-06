<?php
/**
 * Created by QuocHoi.
 * Date: 18/03/2019
 * Time: 15:57
 */
?>
<?php if (!empty($list)) : ?>
    <div class="block-bar sticky-top">
    <h3 class="title-note"><?= isset($title) ? $title : ''; ?></h3>
    <div class="bg-gray">
        <?php foreach ($list as $key => $item) : ?>
        <?php if (!empty($item)) : ?>
            <article class="art-bar-m">
                <a href="<?= isset($item['object_url']) ? getLink($item['object_url']) : ''; ?>">
                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '226', $item) : getImgDefaultTtc() ?>"
                         alt='<?= isset($item['object_title']) ? $item['object_title'] : ''; ?>'
                    >
                </a>
                <h4 class="hasComment" data-linkgetcount="<?= !empty($item['id']) ? getKeyCountCm($item['id']) : 0 ?>"><a
                            data-comment="<?= isset($item['id']) ? $item['id'] : ''; ?>"
                            href="<?= isset($item['object_url']) ? getLink($item['object_url']) : ''; ?>"
                            title="<?= isset($item['object_title']) ? $item['object_title'] : ''; ?>"><?= isset($item['object_title']) ? $item['object_title'] : ''; ?></a>
                </h4>
                <a class="author" href="<?= isset($item['object_url']) ? getLink($item['object_url']) : ''; ?>">
                    <!--                <img src="-->
                    <? //= !empty($item['object_thumbnail']) ? echoImageApi($item['object_thumbnail'],'s325') : getImgDefaultTtc()?><!--" alt="">-->
                    <?php $author = !empty($item['object_author_name']) ? $item['object_author_name'] : ''; ?>
                    <span><?= isset($item['character_detail']['character_name']) ? $item['character_detail']['character_name'] : $author; ?></span>
                </a>
            </article>
        <?php endif ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>