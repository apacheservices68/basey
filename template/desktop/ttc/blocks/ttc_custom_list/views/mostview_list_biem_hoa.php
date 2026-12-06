<?php
/**
 * @author quocdaijr
 * @time 15:09, 19/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php if (!empty($list)): ?>
    <div class="block-bar">
        <div class="bg-gray">
            <h3 class="title-style">Top Biếm Họa</h3>
            <?php foreach ($list as $key => $item) : ?>
                <?php if ($key == 0): ?>
                    <article class="art-bar-s art-hori no-border">
                        <a href="<?= getLink($item['object_url']) ?>"><img
                                    src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '122', $item) : getImgDefaultTtc() ?>"
                                    alt='<?= $item['object_title'] ?>'></a>
                        <div class="des">
                            <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                        data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                        title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h4>
                            <?php if (!empty($item['character_detail'])): ?>
                                <a class="author"
                                   href="<?= $item['character_detail']['character_url'] ?>"><?= $item['character_detail']['character_name'] ?></a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="art-bar-s art-hori">
                        <a href="<?= getLink($item['object_url']) ?>"><img
                                    src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '226', $item) : getImgDefaultTtc() ?>"
                                    alt='<?= $item['object_title'] ?>'></a>
                        <div class="des">
                            <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                        data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                        title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h4>
                            <?php if (!empty($item['character_detail'])): ?>
                                <a class="author"
                                   href="<?= $item['character_detail']['character_url'] ?>"><?= $item['character_detail']['character_name'] ?></a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
