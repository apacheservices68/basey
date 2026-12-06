<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 10:54
 */
?>
<?php if (!empty($data['list'])) : ?>
    <?php foreach ($data['list'] as $key => $item) :?>
        <span class="border-m border-style"></span>
        <article class="art-feature">
            <a href="<?= getLink($item['object_url']) ?>"
               title="<?= $item['object_title']?>" class="thumbs">
                <img src="<?= !empty($item['object_thumbnail'])
                    ? echoImageRatio($item['object_thumbnail'], '475')
                    : getImgDefaultTtc()?>" class="lazy" />
            </a>
            <?php if (!empty($item['character_detail'])) :?>
                <div class="author-layer-1">
                    <a href="<?= $item['character_detail']['character_url']?>"
                       title="<?= $item['character_detail']['character_name']?>">
                        <?php
                        $avarta = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $item['character_detail']['character_avatar_url']);
                        ?>
                        <img src="<?= !empty($item['character_detail']['character_avatar_url'])
                            ? $avarta
                            : getImgDefaultTtc()?>" />
                        <span>
                    <strong><?= $item['character_detail']['character_name']?></strong>
                    <?= time_elapsed_string_vi(date('Y-m-d H:i:s', $item['object_date'])) ?>
                </span>
                    </a>
                </div>
            <?php endif;?>
            <h1 class="mt-10 hasComment">
                <a data-comment="<?=$item['id']?>" href="<?=getLink($item["object_url"])?>" title="<?=$item["object_title"]?>">
                    <?=$item["object_title"]?>
                </a>
            </h1>
        </article>
    <?php endforeach;?>
<?php endif ?>