<?php
    use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

?>
<?php if (!empty($tags)):?>
<section class="bread-crumbs bread-tag swiper-container">
    <div class="bread-slide swiper-wrapper">
        <?php foreach ($tags as $k => $v) : ?>
            <div class="swiper-slide"><a href="<?=TtcHelpers::printTagLink($v['tag_slug'],$v['id'])?>" title="<?=TtcHelpers::printTagName($v['tag_name'])?>"><?=TtcHelpers::printTagName($v['tag_name'])?></a></div>
        <?php endforeach;?>
    </div>
</section>
<?php endif;?>