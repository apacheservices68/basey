<?php

/**
 * @author duynn
 * @time 15:46, 01/10/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;

if (!empty($list)) :?>
    <?php foreach ($list as $key => $item) : ?>
        <?php $title = !empty($item["object_title"]) ? $item["object_title"] : "" ?>
        <li>
            <article class="art-main--detail">
                <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                    <a data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>" title='<?= $title ?>'>
                        <?= $title ?>
                    </a>
                </h3>
                <a href="<?= getLink($item['object_url']) ?>" title='<?= $title ?>'
                    class="thumbs">
                    <img class="lazy" src="<?= !empty($item['object_thumbnail'])
                        ? echoImageRatio($item['object_thumbnail'], '475')
                        : getImgDefaultTtc() ?>" alt='<?= $title ?>'></a>
                <?php
                $term = TtcHelpers::printTermObj($item['term_primary']);
                ?>
                <?php if (!empty($term)): ?>
                    <a class="link-cat py-2" href="<?= $term['slug'] ?>"><span
                                class="day"> <?= time_elapsed_string_vi(date('Y-m-d H:i:s', $item['object_date'])) ?></span>
                        - <?= $term['name'] ?></a>
                <?php else : ?>
                    <p class="py-2"></p>
                <?php endif; ?>
            </article>
        </li>
    <?php endforeach; ?>
<?php endif; ?>

