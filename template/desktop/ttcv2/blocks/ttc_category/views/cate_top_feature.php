<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use template\components\ttc\TtcHelpers;
$term_id= !empty($term) ? $term : '';
$icons = $title = TtcHelpers::getIconbyTermid($term_id,'img');
$Term= TtcHelpers::printTermObj($term_id);
$style = $term_id == getenv('TTC_TERM_BIEM_HOA') ? 'title-yellow' : '';
?>
<div class="title-head">
    <div class="container">
        <h1 class="<?=$style?>"><span><img src="<?=$icons?>" alt="<?=$Term['name']?>"><?=$Term['name']?></span></h1>
    </div>
</div>
<!-- page section -->
<section class="page-section page-section-top">
    <div class="container">
        <div class="row row-style">
            <?php if (!empty($list1)) : ?>
                <?php foreach ($list1 as $key => $val) : ?>
                    <?php
                    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
                    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15',$val) : getImgDefaultTtc();
                    $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                    $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video-d"></i>','<i class="icon icon-img-d"></i>');
                    ?>
                    <div class="col-lg-5-2">
                        <article class="art-1">
                            <div class="box-shadow">
                                <div class="outer-thumb">
                                    <a class="thumb thumb-200x300" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-200x300" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <?php if (!empty($val['topic'])) : ?>
                                        <a class="category" style="color: white"
                                           href="<?= TtcHelpers::printTagLink($val['topic']['tag_slug'], $val['topic']['id']); ?>"
                                           tabindex="0"><?= $val['topic']['tag_name'] ?></a>
                                    <?php endif; ?>
                                    </div>
                                <div class="des">
                                    <h3><a href="<?= getlink($val['object_url']) ?>"
                                           title="<?= $val['object_title'] ?>">
                                            <?=$icon?>
                                            <?= $val['object_title'] ?></a></h3>
                                    <ul class="bar">
                                        <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                    </ul>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
           <?php if($term_id == getenv('TTC_TERM_BIEM_HOA')) : ?>
               <?= $this->render('type/type_biemhoa',['list'=>!empty($list2) ? $list2 : '']) ?>
           <?php elseif ($term_id ==getenv('TTC_TERM_TRUYEN_TRANH')) : ?>
               <?= $this->render('type/type_comic',['list'=>!empty($list2) ? $list2 : '']) ?>
           <?php else : ?>
               <?= $this->render('type/type_default',['list'=>!empty($list2) ? $list2 : '']) ?>
           <?php endif; ?>
        </div>
    </div>
</section>
