<?php use common\components\constants\object\Constant;
use template\components\ttc\TtcHelpers; ?>
<?php
?>

<?php if (!empty($dataProvider)) : ?>
    <?php foreach ($dataProvider as $k => $item): ?>
        <?php $icon_media = isset($item['icon'][0]) ? $item['icon'][0] : null; ?>
        <?php $url = '/' . stripVietnamese($item['slug']) . '-' . $item['id'] . '.html' ?>
        <?php
        $termid = !empty($item['terms'][0]['id']) ? $item['terms'][0]['id'] : '';
        $Term = TtcHelpers::printTermObj($termid);
        ?>
        <?php if ($icon_media == Constant::OBJECT_ICON_VIDEO): ?>
            <li>
                <article class="art art-video-new no-border">
                    <a href="<?php echo $url ?>" title="<?php echo $item['title'] ?>" class="thumbs">
                        <img src="<?= echoImageRatio(isset($item['thumbnail']) ? $item['thumbnail'] : null, '226'); ?>"
                             alt='<?php echo $item['title'] ?>'
                        >
                        <i class="icon icon-video"></i>
                    </a>
                    <div class="des">
                        <h3>
                            <a style="color: #1c1c1a" href="<?php echo $url ?>"
                               title="<?php echo $item['title'] ?>"><?php echo $item['title'] ?></a>
                        </h3>

                        <a class="link-cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?> - <span
                                    class="day"><?= time_elapsed_string_vi(date('Y-m-d H:i:s', $item['date'])) ?></span></a>
                        <a class="link-1"><?= $item['author'] ?></a>
                    </div>
                </article>
            </li>
        <?php else: ?>
            <li>
                <article class="art art-video-new">
                    <a href="<?php echo $url ?>" title="<?php echo $item['title'] ?>" class="thumbs">
                        <img src="<?= echoImageRatio(isset($item['thumbnail']) ? $item['thumbnail'] : null, '226'); ?>"
                            alt='<?php echo $item['title'] ?>'
                        >
                    </a>
                    <div class="des">
                        <h3>
                            <a style="color: #1c1c1a" href="<?php echo $url ?>"
                               title="<?php echo $item['title'] ?>"><?php echo $item['title'] ?></a>
                        </h3>
                        <a class="link-cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?> - <span
                                    class="day"><?= time_elapsed_string_vi(date('Y-m-d H:i:s', $item['date'])) ?></span></a>
                        <a class="link-1"><?= $item['author'] ?></a>
                    </div>
                </article>
            </li>
        <?php endif ?>
    <?php endforeach ?>
<?php endif ?>
