<?php

use template\components\ttc\TtcHelpers;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_DOI_CUOI'), 'img');
?>
<div class="col-lg-8">
    <section class="section">
        <div class="title title-icon">
            <div>
                <h2 class="green"><?= $title ?></h2>
            </div>
        </div>
        <?php if (!empty($data[0])) :
        $url = getlink($data[0]['object_url']);
        $thumb= !empty($data[0]['object_thumbnail']) ? echoImageRatio($data[0]['object_thumbnail'], '720',$data[0]) : getImgDefaultTtc();
        $thumb_lazy= !empty($data[0]['object_thumbnail']) ? echoImageRatio($data[0]['object_thumbnail'], '15') : getImgDefaultTtc();
        $mapid = !empty($data[0]['mapping_id']) ?  $data[0]['mapping_id'] : $data[0]['id'];
        ?>
        <article class="art-new-bh">
            <a class="thumb" href="<?=$url?>" title="<?=$data[0]['object_title']?>">
                <img class="lazyload img-4x3" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $data[0]['object_title'] ?>">
            </a>
            <div class="des">
                <ul class="bar">
                    <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                </ul>
                <h3><a href="<?=$url?>" title="<?=$data[0]['object_title']?>"><?=$data[0]['object_title']?></a></h3>
                <p><?=$data[0]['object_excerpt']?></p>
                <ul class="list-s">
                    <?php foreach ($data as $key => $val) :
                        $url = getlink($val['object_url']);
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300', $val) : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $mapid = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
                        if ($key > 1) :
                            ?>
                            <li>
                                <article class="art-new-small">
                                    <a class="thumb" href="<?= $url ?>" title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-1x1" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h5><a href="<?= $url ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h5>
                                    </div>
                                </article>
                            </li>
                        <?php endif; endforeach; ?>
                </ul>
            </div>
        </article>
        <?php endif;?>
        <span class="border-1"></span>
        <?php if (!empty($data[1])) :
        $url = getlink($data[1]['object_url']);
        $thumb= !empty($data[1]['object_thumbnail']) ? echoImageRatio($data[1]['object_thumbnail'], '300',$data[1]) : getImgDefaultTtc();
        $thumb_lazy= !empty($data[1]['object_thumbnail']) ? echoImageRatio($data[1]['object_thumbnail'], '15') : getImgDefaultTtc();
        $mapid = !empty($data[1]['mapping_id']) ?  $data[1]['mapping_id'] : $data[1]['id'];
        ?>
        <article class="art-right art-7">
            <a class="thumb" href="<?=$url?>" title="<?=$data[1]['object_title']?>">
                <img class="lazyload img-4x3" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $data[1]['object_title'] ?>">
            </a>
            <div class="des">
                <ul class="bar">
                    <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                </ul>
                <h4><a href="<?=$url?>" title="<?=$data[1]['object_title']?>"><?=$data[1]['object_title']?></a></h4>
                <p><?=$data[1]['object_excerpt']?></p>
            </div>
        </article>
        <?php endif;?>
    </section>
</div>
