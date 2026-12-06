<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
//$token = Yii::$app->request->getCsrfToken();
$token = '';
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
?>
    <section class="page-404">
        <div class="container">
            <section class="section">
                <div class="block-404">
                    <?php $pic_err = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/img/404.gif'; ?>
                    <img src="<?= $pic_err ?>" alt="">
                    <p>Không tìm thấy đường dẫn này</p>
                </div>
                <?php if (!empty($data)) : ?>
                <div class="title-404">
                    Tin khác
                </div>
                <div class="row">
                    <?php foreach ($data as $key => $val) : ?>
                        <?php
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $title = TtcHelpers::limit($val['object_title'], 47, '...');
                        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
                        ?>
                        <?php if ($key <= 3) : ?>
                            <div class="col-lg-3">
                                <article class="art-4">
                                    <a class="thumb thumb-375x257" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-375x257" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>"
                                             style="" alt="<?= $val['object_title'] ?>">
                                        <?=$icon?>
                                    </a>
                                    <div class="des">
                                        <h4><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"> <?= $title ?></a></h4>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <span class="border-1"></span>
                <div class="row">
                    <?php foreach ($data as $key => $val) : ?>
                        <?php
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $title = TtcHelpers::limit($val['object_title'], 47, '...');
                        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
                        ?>
                        <?php if ($key > 3 && $key < 8) : ?>
                            <div class="col-lg-3">
                                <article class="art-4">
                                    <a class="thumb thumb-375x257" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-375x257" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>"
                                             style="" alt="<?= $val['object_title'] ?>">
                                        <?=$icon?>
                                    </a>
                                    <div class="des">
                                        <h4><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"> <?= $title ?></a></h4>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <span class="border-1"></span>
                <div class="row">
                    <?php foreach ($data as $key => $val) : ?>
                        <?php
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $title = TtcHelpers::limit($val['object_title'], 47, '...');
                        $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
                        ?>
                        <?php if ($key > 7) : ?>
                            <div class="col-lg-3">
                                <article class="art-4">
                                    <a class="thumb thumb-375x257" href="<?= getlink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-375x257" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>"
                                             style="" alt="<?= $val['object_title'] ?>">
                                        <?=$icon?>
                                    </a>
                                    <div class="des">
                                        <h4><a href="<?= getlink($val['object_url']) ?>"
                                               title="<?= $val['object_title'] ?>"> <?= $title ?></a></h4>
                                        <ul class="bar">
                                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($val['id'])?>"></i> </a></li>
                                        </ul>
                                    </div>
                                </article>
                            </div>
                        <?php endif; ?>

                    <?php endforeach; ?>
                </div>
                <span class="border-1"></span>
                <input type="hidden" class="add_html" value="">
                <?php if ($hasNextPage === true) : ?>
                    <div class="loading-1 mt-3" style="display: none">
                        <img class="loading"
                             src="<?= getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/img/loading-4.png'; ?>"
                             alt="">
                    </div>
                    <div class="outer-btn text-center mt-3">
                        <a class="btn-more" title="Xem thêm">Xem thêm</a>
                    </div>
                    <input type="hidden" class="page_number2" value="1">
                <?php endif; ?>
        </div>
        <?php endif; ?>
    </section>
<?php
$js = <<<JS
 $('.btn-more').click(()=>{
          CallAJaxLoadmore('.page_number2','.add_html','.loading-1','$slug','$blockId','$blockName','$tslug','',50,'.btn-more')
    })
$('.sidebar').remove();    
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>