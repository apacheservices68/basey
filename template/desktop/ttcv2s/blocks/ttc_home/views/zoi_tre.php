<?php

use template\components\ttc\TtcHelpers;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_ZIOI_TRE'), 'img');
?>
<?php if(!empty($data)) : ?>
<div class="col-lg-4">
    <section class="section">
        <div class="title title-icon">
            <div>
                <h2 class="purple"><?= $title ?></h2>
            </div>
        </div>
        <?php  foreach ($data as $key => $val) :
        $url = getlink($val['object_url']);
        $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '720',$val) : getImgDefaultTtc();
        $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
        $mapid = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $Term =  !empty($val['term_primary']) ?  TtcHelpers::printTermObj($val['term_primary']) : '';
        $iconTerm = !empty($val['term_primary']) ? TtcHelpers::getIconbyTermid($val['term_primary'],'img') : '';
        $termName = !empty($Term['name']) ? $Term['name'] : '';
        $termLink = !empty($Term['link']) ? $Term['link'] : '';
        if($key ===0) :
        ?>
        <article class="art-8">
            <a class="thumb thumb-380x265" href="<?=$url?>" title="<?=$val['object_title']?>">
                <img class="lazyload img-16x9" ssrc="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
            </a>
            <div class="des">
                <h3><a href="<?=$url?>" title="<?=$val['object_title']?>"> <?=$val['object_title']?></a></h3>
                <p><?=$val['object_excerpt']?></p>
                <ul class="bar">
                    <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                </ul>
            </div>
        </article>
        <span class="border-3"></span>
        <?php else :
        $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val) : getImgDefaultTtc();
        ?>
        <article class="art-right art-9">
            <a class="thumb thumb-115x85" href="<?=$url?>" title="<?=$val['object_title']?>">
                <img class="lazyload img-16x9"  src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
            </a>
            <div class="des">
                <h4><a href="<?=$url?>" title="<?=$val['object_title']?>"> <?=$val['object_title']?></a></h4>
                <ul class="bar">
                    <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                </ul>
            </div>
        </article>
        <span class="border-4"></span>
        <?php endif; endforeach; ?>
    </section>
</div>
<?php endif;?>