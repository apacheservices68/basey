<?php

use template\components\ttc\TtcHelpers;
$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_SUC_KHOE'), 'img');
?>
<section class="section page-purple">
    <div class="title title-icon">
        <div class="container">
            <h3><?= $title ?></h3>
        </div>
    </div>
    <div class="owl-carousel owl-carousel-3 owl-theme">
        <?php if(!empty($data)) :
            foreach ($data as $key => $val) :
                $url = getlink($val['object_url']);
                $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
                $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                $mapid = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                ?>
                <div class="item">
                    <article class="art-4 art-over">
                            <a class="thumb" href="<?=$url?>" title="<?=$val['object_title']?>">
                                <img style="height: 320px" class="lazyload" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
                            </a>
                            <div class="des">
                                <ul class="bar">
                                    <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                                data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                                </ul>
                                <h4><a href="<?=$url?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a>
                                </h4>
                            </div>
                        </article>
                </div>
            <?php endforeach; endif; ?>
    </div>


</section>
