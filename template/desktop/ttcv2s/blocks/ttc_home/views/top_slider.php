<?php
use template\components\ttc\TtcHelpers;
?>
<div class="owl-carousel owl-carousel-1 owl-theme">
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
    ?>
    <div class="item">
        <div>
            <article class="art-5 art-black">
                <a class="thumb thumb-520x520" href="<?=$url?>" title="<?=$val['object_title']?>">
                    <img style="height: 320px" class="lazyload img-520x520" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
                </a>
                <div class="des">
                    <?php if(!empty($detail['topic'])) : ?>
                       <a class="category" href="<?=TtcHelpers::printTagLink($val['topic']['tag_slug'],$val['topic']['id'])?>" ><?=$val['topic']['tag_name']?></a>
                    <?php endif; ?>
                    <h2><a href="<?=$url?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a>
                    </h2>
                </div>
            </article>
            <a class="link-category" href="<?=$termLink?>" title="<?=$termName?>">
                <img src="<?=$iconTerm?>" alt="<?=$termName?>"> <?=$termName?>
            </a>
        </div>
    </div>
<?php endforeach; endif; ?>
</div>

