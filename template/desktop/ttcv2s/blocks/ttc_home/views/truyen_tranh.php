<?php

use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_TRUYEN_TRANH'), 'img');
?>
<section class="section">
    <div class="title title-icon">
        <div>
            <h2 class="blue"><?= $title ?></h2>
        </div>
    </div>
    <div class="outer-comic">
        <div class="slider-comic owl-carousel owl-theme">
            <?php
            if(!empty($data)) :
            foreach ($data as $key => $val) :
            $url = getlink($val['object_url']);
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
            $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $mapid = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            $Term =  !empty($val['term_primary']) ?  TtcHelpers::printTermObj($val['term_primary']) : '';
            $iconTerm = !empty($val['term_primary']) ? TtcHelpers::getIconbyTermid($val['term_primary'],'img') : '';
            $termName = !empty($Term['name']) ? $Term['name'] : '';
            $termLink = !empty($Term['link']) ? $Term['link'] : '';
            $character = z()->dbHelper->getCharacterById($val['character_id']);
            ?>
                <div class="item">
                    <article class="art-comic">
                        <a class="thumb"  href="<?=$url?>" title="<?=$val['object_title']?>">
                            <img height="381px" width="305px" class="lazyload 3x4" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
                            <?php if(!empty($character)) : ?>
                            <?php
                            $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                            $char_name = $character['character_name'];
                            $avatar = TtcHelpers::AvatarCdn($character['character_avatar_path'],"40");
                            ?>
                            <a class="icon-author" href="<?=$char_url?>"><img src="<?=$avatar?>" alt="<?=$char_name?>"></a>
                            <?php endif;?>
                        </a>
                        <div class="des">
                            <?php if(!empty($detail['topic'])) : ?>
                                <a class="category" href="<?=TtcHelpers::printTagLink($val['topic']['tag_slug'],$val['topic']['id'])?>" ><?=$val['topic']['tag_name']?></a>
                            <?php endif; ?>
                            <ul class="bar">
                                <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                            data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                            </ul>
                            <h3><a  href="<?=$url?>" title="<?=$val['object_title']?>"> <?=$val['object_title']?></a></h3>
                        </div>
                    </article>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>
