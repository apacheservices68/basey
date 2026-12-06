<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 27/03/2019
 * Time: 11:20
 */
use template\mobile\ttc\blocks\ttc_mobile_featured_news\Constants;
?>
<?php foreach ($list[Constants::LIST_NEWEST] as $key => $item): ?>
    <span class="border-m border-style"></span>
    <article class="art-feature">
        <a href="<?= getLink($item['object_url']) ?>"
           title="<?= $item['object_title']?>" class="thumbs">
            <img src="<?= !empty($item['object_thumbnail'])
                ? echoImageRatio($item['object_thumbnail'], '475')
                : getImgDefaultTtc()?>" class="lazy"
                alt='<?= $item['object_title'] ?>'
            />
        </a>
        <span class="timeset"><?= time_elapsed_string_vi(date('Y-m-d H:i:s',$item['object_date'])) ?></span>
         <h2 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                <a data-comment="<?=$item['id']?>" href="<?=getLink($item["object_url"])?>" title="<?=$item["object_title"]?>">
                    <?=$item["object_title"]?>
                </a>
            </h2>
            <?php if (!empty($item['character_detail'])) :?>
                <div class="author-layer-1 author-layer-2">
                    <a href="<?= $item['character_detail']['character_url']?>" title="<?= $item['character_detail']['character_name']?>">
                        <?php
                        $avarta = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $item['character_detail']['character_avatar_url']);
                        ?>
                        <img src="<?= !empty($item['character_detail']['character_avatar_url'])
                            ? $avarta
                            : getImgDefaultTtc()?>" />
                        <span>
                  <strong><?= $item['character_detail']['character_name']?></strong>
                  <?=$item['like_character']?> yêu thích
                </span>
                    </a>
                </div>
            <?php endif;?>
    </article>
<?php endforeach;?>
