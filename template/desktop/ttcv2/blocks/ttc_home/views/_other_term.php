<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use template\components\ttc\TtcHelpers;use template\constants\ttc\TtcConstants;

?>
<section class="page-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <?php if (!empty($list3)) : ?>
                    <section class="section mb-0">
                        <div class="title title-icon">
                            <div
                                <?php
                                 $termid= !empty($term3) ? $term3 : '';
                                 $title = TtcHelpers::getIconsTermid($termid, 'img');
                                ?>
                                <h3><?= $title ?></h3>
                            </div>
                        </div>
                        <?php foreach ($list3 as $key => $val) : ?>
                            <?php if ($key === 0) : ?>
                                <?php
                                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475',$val,TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                                ?>
                                <article class="art-8">
                                    <a class="thumb thumb-380x265" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-380x265" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" style="" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h3><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h3>
                                        <p><?= $val['object_excerpt'] ?></p>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <span class="border-3"></span>
                        <?php foreach ($list3 as $key => $val) : ?>
                            <?php if ($key !== 0) : ?>
                                <?php
                                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val,TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                                ?>
                                <article class="art-right art-9">
                                    <a class="thumb thumb-115x85" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-115x85" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" style="" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h4><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                                <span class="border-4"></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            </div>
            <div class="col-lg-4">
                <?php if (!empty($list2)) : ?>
                    <section class="section mb-0">
                        <div class="title title-icon">
                            <div>
                                <?php
                                $termid= !empty($term2) ? $term2 : '';
                                $title = TtcHelpers::getIconsTermid($termid, 'img');
                                ?>
                                <h3><?= $title ?></h3>
                            </div>
                        </div>
                        <?php foreach ($list2 as $key => $val) : ?>
                            <?php if ($key === 0) : ?>
                                <?php
                                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475',$val,TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                                ?>
                                <article class="art-8">
                                    <a class="thumb thumb-380x265" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-380x265" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" style="" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h3><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h3>
                                        <p><?= $val['object_excerpt'] ?></p>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <span class="border-3"></span>
                        <?php foreach ($list2 as $key => $val) : ?>
                            <?php if ($key !== 0) : ?>
                                <?php
                                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val,TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                                ?>
                                <article class="art-right art-9">
                                    <a class="thumb thumb-115x85" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-115x85" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" style="" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h4><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                                <span class="border-4"></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            </div>
            <div class="col-lg-4">
                <?php if (!empty($list1)) : ?>
                    <section class="section mb-0">
                        <div class="title title-icon">
                            <div>
                                <?php
                                $termid= !empty($term1) ? $term1 : '';
                                $title = TtcHelpers::getIconsTermid($termid, 'img');
                                ?>
                                <h3><?= $title ?></h3>
                            </div>
                        </div>
                        <?php foreach ($list1 as $key => $val) : ?>
                            <?php if ($key === 0) : ?>
                                <?php
                                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475',$val,TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                                ?>
                                <article class="art-8">
                                    <a class="thumb thumb-380x265" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-380x265" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" style="" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h3><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h3>
                                        <p><?= $val['object_excerpt'] ?></p>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <span class="border-3"></span>
                        <?php foreach ($list1 as $key => $val) : ?>
                            <?php if ($key !== 0) : ?>
                                <?php
                                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300',$val,TtcConstants::THUMB_HORIZONTAL_26X17) : getImgDefaultTtc();
                                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                                ?>
                                <article class="art-right art-9">
                                    <a class="thumb thumb-115x85" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-115x85" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" style="" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h4><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                                <span class="border-4"></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
