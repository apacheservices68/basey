<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
$term_id= !empty($term) ? $term : '';
$icons = $title = TtcHelpers::getIconbyTermid($term_id,'img');
?>
<div class="outer-slider-author">
    <h2 class="title-hoasy"><img src="<?=$icons?>" alt=""> Họa sỹ</h2>
    <div class="outer-slider">
        <div class="slider-author">
            <?php if(!empty($data)) : ?>
                <?php foreach ($data as $key => $val) : ?>
                    <?php
                    $char_url = renderLink($val['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $val['id'] . '.html';
                    $char_name = $val['character_name'];
                    $avatar_lazy =TtcHelpers::AvatarCdn($val['character_avatar_path'],"15");
                    $avatar =TtcHelpers::AvatarCdn($val['character_avatar_path'],"100");
                    ?>
                    <div>
                        <a href="<?=$char_url?>" title="<?=$char_name?>">
                            <img class="lazyload" src="<?= $avatar_lazy ?>" data-original="<?= $avatar ?>" alt="<?=$char_name?>">
                            <span><?=$char_name?></span></a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
