<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 16:14
 */
?>
<?php if (!empty($list)): ?>
<div class="hightlight">
    <div class="container">
        <div class="block-other bg-gray">
            <div class="title-noborder title-white">
                <h2><a><?= !empty($title) ? $title : t('frontend', 'Top Biếm Họa')?></a>
                </h2>
            </div>
            <ul class="list-news">
            <?php foreach ($list as $key => $item) : ?>
                <li>
                    <article class="art art-video-new no-border">
                        <a href="<?= getLink($item['object_url']) ?>">
                            <img src="<?= !empty($item['object_thumbnail'])
                                ? echoImageRatio($item['object_thumbnail'], '325')
                                : getImgDefaultTtc()?>"
                                alt='<?= $item['object_title'] ?>'
                            />
                        </a>
                        <div class="des">
                            <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                                <a href="<?= getLink($item['object_url']) ?>"
                                   title="<?= $item['object_title'] ?>"
                                    data-comment="<?=$item['id']?>">
                                    <?= $item['object_title'] ?></a>
                            </h3>
                            <?php if (!empty($item['character_detail'])) : ?>
                                <a class="author" href="<?= $item['character_detail']['character_url']?>">
                                    <?= $item['character_detail']['character_name']?>
                                </a>
                            <?php endif;?>
                        </div>
                    </article>
                </li>
            <?php endforeach;?>
            </ul>
        </div>
    </div>
</div>
<?php endif;?>