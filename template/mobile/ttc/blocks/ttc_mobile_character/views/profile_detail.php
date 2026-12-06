<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 10:30
 */
?>
<div class="block-intro">
    <h5><?= t('frontend', 'Giới Thiệu')?></h5>
    <p>
        <?= $data['character_description']?>
<!--        <a class="link-sg" href="#">Sách: abc</a>-->
<!--        <a class="link-sg" href="#">Sách: mnb</a>-->
        <?php if (!empty($data['social_link'])): ?>
            <?php foreach ($data['social_link'] as $link): ?>
                <a class="link-social" href="<?= $link ?>"><?= $link ?></a>
            <?php endforeach;?>
        <?php endif;?>
    </p>
</div>
