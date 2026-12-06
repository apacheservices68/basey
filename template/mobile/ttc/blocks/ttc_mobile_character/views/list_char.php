<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 10:11
 */
?>
<?php if ($title != false):?>
    <div class="title-border title-border-1">
        <h2><?= !empty($title) ? $title : t('frontend', 'Nhân vật liên quan') ?>
        </h2>
    </div>
<?php endif;?>
<div class="container">
    <ul class="list-lq  pt-0">
        <?php if (!empty($data)):?>
            <?php foreach ($data as $key => $val):?>
                <li>
                    <a href="<?= $val['character_url']?>" title="<?= $val['character_name'] ?>">
                        <?php
                        $avatar = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $val['character_avatar_url']);
                        ?>
                        <img src="<?= !empty($val['character_avatar_url']) ? $avatar : getImgDefaultTtc(); ?>" alt="<?= $val['character_name'] ?>">
                        <span>
                    <strong><?= $val['character_name'] ?></strong>  <?= $val['character_like'] ?> yêu thích
                </span>
                    </a>
                </li>
            <?php endforeach;?>
        <?php endif;?>
    </ul>
</div>