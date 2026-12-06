<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use template\components\ttc\TtcHelpers;
use template\mobile\ttcv2\blocks\ttc_common_moblie\Constants;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_BIEM_HOA'));
if (!empty($data)) : ?>
<!-- page section -->
<div class="title text-center">
    <div class="container">
        <h3><?=$title?></h3>
    </div>
</div>
<section class="section-slider">
    <div class="container">
        <div class="slide-authors">
  <?php foreach ($data as $key=>$val) : ?>
      <?php
          $avatar_path = preg_replace('/(https.*source\/)/m', '', $val['character_avatar_url']);
          $avatar = TtcHelpers::AvatarCdn($avatar_path,"100");
          $avatar_lazy = TtcHelpers::AvatarCdn($avatar_path,"15");
          ?>
            <a href="<?= getlink($val['character_url'])?>" class="slide-authors-item">
                <img  class="lazyload" src="<?=$avatar_lazy?>" data-original="<?=$avatar?>" alt="<?=$val['character_name']?>">
                <h6><?=$val['character_name']?></h6>
            </a>
  <?php endforeach; ?>
        </div>
      </div>
   </section>
<span class="border-2"></span>
<?php endif; ?>