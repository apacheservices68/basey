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
?>
<!-- page section -->
<!--<div class="title text-center">-->
<!--    <div class="container">-->
<!--        <h1><i class="title-video"></i><span>Video</span></h1>-->
<!--    </div>-->
<!--</div>-->
<!-- section video -->
<section class="page-section">
    <div class="container">
        <?php if (!empty($data)) : ?>
            <?php foreach($data as $key=>$value) :
                $timeAgo =  date('d/m/Y', $value['object_date']);
                $term = !empty($value['term_primary']) ? TtcHelpers::printTermObj($value['term_primary']) : "";
                $thumb = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '475') : getImgDefaultTtc();
                $thumb_lazy = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '15') : getImgDefaultTtc();
                $cm_id = !empty($value['mapping_id']) ?  $value['mapping_id'] : $value['id'];
                ?>
                    <article class="art-3 art-video-cat mt-4 list-ads">
                        <h3><a href="<?=getLink($value["object_url"])?>" title="<?=$value['object_title']?>"><?= !empty($value['object_title']) ? $value['object_title'] : ''?></a></h3>
                        <div class="outer-time">
                            <a class="category" href="<?= !empty($term['slug']) ? $term['slug'] : '' ?>"><?= !empty($term['name']) ? $term['name'] : '' ?></a>
                            <span class="time"><i class="icon icon-clock"></i> <?= $timeAgo ?></span>
                        </div>
                        <div class="outer-thumb">
                            <a class="thumb" href="<?=getLink($value["object_url"])?>" title="">
                                <i class="icon icon-video" style="top: 50%;left: 50%;width: 60px;height: 60px;margin-left: -40px;margin-top: -40px;"></i>
                                <img class="img-1x1 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?= !empty($value['object_title']) ? $value['object_title'] : ''?>"
                                     style="background: url(<?= $thumb?>) center center no-repeat; background-size: cover;">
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
                        <div class="detail-comment mt-3">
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
                <article  class="art-holder art-4 mb-4 mt-4">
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
    </div>
</section>

<?php
$js = <<<JS
  let isLoading = false ;
    $(window).scroll(scrollHandle);
    function scrollHandle() {
        if($('.footer')[0].getBoundingClientRect().top <= ($(window).height()) && !isLoading) {
           isLoading =true;
           CallAJaxLoadmoreMobile("#page_number",".add_html",".loadmore-category",'$slug', '$blockId', '$blockName', '$tslug', '', 'button.btn-more-down', 'before',() =>{
               isLoading = false;
           })
        }
    }
    $('.btn-more-down').click(()=>{
        CallAJaxLoadmoreMobile("#page_number",".add_html",".loadmore-category",'$slug', '$blockId', '$blockName', '$tslug', '', 'button.btn-more-down', 'before')
    })
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>