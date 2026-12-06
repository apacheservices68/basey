<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 27/03/2019
 * Time: 11:35
 */
?>
<?php foreach ($list as $key => $item) : ?>
    <article class="art-feature">
        <a href="<?= getLink($item['object_url']) ?>"
           title="<?= $item['object_title']?>" class="thumbs">
            <img src="<?= !empty($item['object_thumbnail'])
                ? echoImageRatio($item['object_thumbnail'], '475')
                : getImgDefaultTtc()?>" class="lazy"
                alt='<?= $item['object_title']?>'
            />
        </a>
        <?php if (!empty($item['character_detail'])) :?>
            <div class="author-layer-1">
                <a href="<?= $item['character_detail']['character_url']?>"
                   title="<?= $item['character_detail']['character_name']?>">
                    <?php
                    $avatar = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $item['character_detail']['character_avatar_url']);
                    ?>
                    <img src="<?= !empty($item['character_detail']['character_avatar_url'])
                        ? $avatar
                        : getImgDefaultTtc()?>"
                        alt=''
                    />
                    <span>
                    <strong><?= $item['character_detail']['character_name']?></strong>
                    <?= time_elapsed_string_vi(date('Y-m-d H:i:s', $item['object_date'])) ?>
                </span>
                </a>
            </div>
        <?php endif;?>
        <h3 class="mt-10 hasComment">
            <a data-comment="<?=$item['id']?>" href="<?=getLink($item["object_url"])?>" title="<?=$item["object_title"]?>">
                <?=$item["object_title"]?>
            </a>
        </h3>
    </article>
    <span class="border-m border-style"></span>
<?php endforeach;?>
