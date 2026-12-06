<?php
/**
 * Created by QuocHoi.
 * Date: 18/03/2019
 * Time: 15:57
 */
?>
<?php if (!empty($list)) : ?>
    <div class="title-border">
        <h2 class="title-style"><?= $title; ?></h2>
    </div>
    <ul class="list-video row">
        <?php foreach ($list as $key => $item) : ?>
            <li class="col-6">
                <?php $taglus = stripVietnamese($item['tag_link']); ?>
                <article class="art-video"><a href="<?= $taglus ?>"
                                              title="<?= !empty($tag_name['tag_name']) ? $tag_name['tag_name'] : ''; ?>"
                                              class="thumbs">
                        <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '475') : getImgDefaultTtc() ?>"
                             class="lazy" style=""
                             alt='<?= !empty($item['tag_name']) ? $item['tag_name'] : ''; ?>'
                        >
                        <?= isset($item['icon'][0]) && $item['icon'][0] == \common\components\constants\object\Constant::OBJECT_ICON_VIDEO ? '<i class="icon icon-video-b"></i>' : null; ?>
                    </a>
                    <div class="des">
                        <h3 class="hasComment"><a href="<?= $taglus ?>"
                                                  title="<?= !empty($item['tag_name']) ? $item['tag_name'] : ''; ?>"><?= !empty($item['tag_name']) ? $item['tag_name'] : ''; ?></a>
                    </div>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
