<?php
$slug = q()->get('slug');
$cat = !empty($cat) ? $cat : false;
$Title = !empty($arrTitle) ? $arrTitle : '';
$patchs = !empty($patch) ? $patch : '';
$childTerm = !empty($child) ? $child : '';

use template\components\ttc\TtcHelpers;

?>
<?php if ($slug !== null): ?>
<div class="title">
    <?= $Title['icon'] ?>
    <div class="inner-title">
        <?php if ($cat): ?>
            <h1 class="active">
                <a href="<?= $Title['link'] ?>" title=""><?= $Title['name'] ?></a>
            </h1>
        <?php else: ?>
            <h2 class="active">
                <a href="<?= $Title['link'] ?>" title=""><?= $Title['name'] ?></a>
            </h2>
        <?php endif; ?>

        <ul class="list-cat">
            <?php if (!empty($list)): ?>
                <?php foreach ($list as $key => $value): ?>
                    <?php $taglink = stripVietnamese($value['tag_link']); ?>
                    <li><a href="<?= $taglink ?>" title="<?= $value['tag_name'] ?>"><span
                                    style="text-transform: capitalize;"><?= TtcHelpers::printTagName($value['tag_name']) ?></span></a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php else: ?>
    <div class="title">
        <?= $Title['icon'] ?>
        <div class="inner-title">
            <h2 class="active"><a href="<?= $Title['link'] ?>" title=""><?= $Title['name'] ?></a>
            </h2>
            <ul class="list-cat">
                <?php if (!empty($list)): ?>
                    <?php foreach ($list as $key => $value): ?>
                        <?php $taglink = stripVietnamese($value['tag_link']); ?>
                        <li><a href="<?= $taglink ?>" title="<?= $value['tag_name'] ?>"><span
                                        style="text-transform: capitalize;"><?= TtcHelpers::printTagName($value['tag_name']) ?></span></a>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
