<?php
/**
 * @author quocdaijr
 * @time 17:38, 21/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php if ($this->context->page['display_type'] != 'profile'):?>
    <div class="rightbar">
<?php endif;?>
    <div class="block-right sticky-top">
        <h3 class="title-style"><?= !empty($title) ? $title : '' ?></h3>
        <ul class="list-lq">
            <?php if (!empty($data)): ?>
            <?php foreach ($data as $key => $val):?>
            <li>
                <a href="<?= $val['character_url']?>" title="">
                    <?php
                    $result = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $val['character_avatar_url']);
                    ?>
                    <img src="<?= !empty($val['character_avatar_url']) ? $result : getImgDefaultTtc(); ?>" alt="">
                    <span>
                        <strong><?= $val['character_name'] ?></strong>
                        <?= $val['character_like'] ?> yêu thích
                    </span>
                </a>
            </li>
            <?php endforeach;?>
            <?php endif;?>
        </ul>
    </div>
<?php if ($this->context->page['display_type'] != 'profile'):?>
    </div>
<?php endif;?>