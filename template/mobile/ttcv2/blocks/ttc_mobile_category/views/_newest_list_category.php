<?php
/**
 * @author : Loi Nguyen
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
use template\components\ttc\TtcHelpers;

$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$pslug = q()->get('slug') ? q()->get('slug') : '';
$set_class = $pslug == 'post' ? '' : 'list-ads';
?>
<?php if($slug != 'ttc-post-mobile' && $slug != 'ttc-post-video-mobile'):?>
<span class="border-1"></span>
<!--  Section tin tuc cuoi-->
<section class="page-section">
    <div class="container mt-4">
<?php endif; ?>
        <?php if (!empty($data)) : ?>
            <?php foreach($data as $key => $value) : ?>
                <?php
                    $timeAgo =  date('d/m/Y', $value['object_date']);
                    $term = !empty($value['term_primary']) ? TtcHelpers::printTermObj($value['term_primary']) : "";
                    $thumb = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '475') : getImgDefaultTtc();
                    $thumb_lazy = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '15') : getImgDefaultTtc();
                    $listChild = !empty($value['child_objects']) ? $value['child_objects'] : [];
                    $cm_id = !empty($value['mapping_id']) ?  $value['mapping_id'] : $value['id'];
                    $icon = TtcHelpers::checkIcon($value,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;"></i>');
                    ?>
                <article class="art-3 mb-4 <?=$set_class?>">
                    <h3><a href="<?=getLink($value["object_url"])?>" title="<?=$value['object_title']?>"><?= !empty($value['object_title']) ? $value['object_title'] : ''?></a></h3>
                    <div class="outer-time">
                        <a class="category" href="<?= !empty($term['slug']) ? $term['slug'] : '' ?>"><?= !empty($term['name']) ? $term['name'] : '' ?></a>
                        <span class="time"><i class="icon icon-clock"></i> <?= $timeAgo ?></span>
                    </div>
                    <div class="outer-thumb">
                        <a class="thumbs" href="<?=getLink($value["object_url"])?>">
                            <?php if (count($listChild)):?>
                                <div class="art__thumb-3">
                                    <?php foreach ($listChild as $index => $image):?>
                                        <?php
                                        $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '475') : getImgDefaultTtc();
                                        $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                                        $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';?>
                                        <?php if ($index==2):?>
                                            <div class="art__thumb-item">
                                                <?=$icon?>
                                                <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                                <?php if (count($listChild) - ($index + 1) > 0):?>
                                                    <span>+<?=count($listChild) - ($index + 1)?></span>
                                                <?php endif;?>
                                            </div>
                                            <?php break;?>
                                        <?php else:?>
                                            <div class="art__thumb-item"><img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                        <?php endif;?>
                                    <?php endforeach;?>
                                </div>
                            <?php else:?>
                                <?= $icon?>
                                <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?= !empty($value['object_title']) ? $value['object_title'] : ''?>">
                            <?php endif;?>
                        </a>
                    </div>
                    <?php if (!empty($value['tags'])): ?>
                        <ul class="slide-tags">
                            <?php foreach ($value['tags'] as $v) :
                                $list = z()->dbHelper->getListByTag($v['id'], 5,1, array(-1, time()), []);
                                if(!empty($list) && is_array($list)) :
                                    $rand = array_rand($list);
                                    $thumb = !empty($list[$rand]['object_thumbnail']) ? echoImageRatio($list[$rand]['object_thumbnail'], '60', $list[$rand]) : getImgDefaultTtc();
                                    $tag_slug = TtcHelpers::printTagLink($v['tag_slug'], $v['id']);
                                    $tag_name = TtcHelpers::printTagName($v['tag_name']);
                                    ?>
                                    <li class="slide-tags-item">
                                        <img src="<?=$thumb?>>" alt="">
                                        <a href="<?= !empty($tag_slug) ? $tag_slug : '' ?>"> <?= !empty($tag_name) ? $tag_name : '' ?></a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="detail-comment mt-3" data-termid="<?=$value['term_primary']?>">
                        <ul class="wrapper-comment cm-wrap" data-cm="<?=getKeyListCmNewest($cm_id)?>">
                        </ul>
                        <div class="comment-write comment-write-1">
                            <div class="txtarea-comment">
                                <span style="color: #00000070;">Viết bình luận</span>
                                <span class="btn-sticker"></span>
                            </div>
                            <span class="border-radius"></span>
                        </div>
                    </div>
                </article>
            <?php endforeach;?>
        <?php endif; ?>
        <input type="hidden" class="add_html" value="">
        <?php if ($hasNextPage === true) : ?>
        <div class="loadmore-category" id="tool">
            <article class="art-holder art-4 mb-4 mt-4">
                <div class="author_1">
                    <a class="img-author" href="#">
                        <img src="" size="" alt="">
                        <strong></strong>
                    </a>
                    <span></span>
                </div>
                <h3></h3>
                <h3></h3>
                <span class="time"></span>
                <div class="outer-thumb">
                </div>
                <ul class="bar d-flex">
                    <li></li>
                    <li></li>
                    <li></li>
                </ul>
                <ul class="tool-bar tool-bar-border">
                    <li></li>
                    <li></li>
                    <li></li>
                </ul>
            </article>
            <!--default page when page load success is one-->
            <input type="hidden" id="page_number" value="1">
        </div>
        <button class="btn-more-down" style="display: none; background-size: 55px;"></button>
        <?php endif; ?>
<?php if($slug != 'ttc-post-mobile' && $slug != 'ttc-post-video-mobile'):?>
    </div>
</section>
<?php endif; ?>
<?php
$id = (q()->get('id')) ? (int)q()->get('id') : 0;
$js = <<<JS

let isLoading = false ;
    $(window).scroll(scrollHandle);
    function scrollHandle() {
        if($('.footer')[0].getBoundingClientRect().top <= ($(window).height()) && !isLoading) {
           isLoading =true;
           CallAJaxLoadmoreMobile("#page_number",".add_html",".loadmore-category",'$slug', '$blockId', '$blockName', '$tslug', '$id', 'button.btn-more-down', 'before',() =>{
               isLoading = false;
           })
        }
    }
    $('.btn-more-down').click(()=>{
        CallAJaxLoadmoreMobile("#page_number",".add_html",".loadmore-category",'$slug', '$blockId', '$blockName', '$tslug', '$id', 'button.btn-more-down', 'before')
    })
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>
