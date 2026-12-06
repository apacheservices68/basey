<?php

use template\components\ttc\TtcHelpers;
use template\mobile\ttcv2\blocks\ttc_mobile_modal\Constants;

$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
?>
    <!--Modal content 2-->
    <div class="modal fade animate" id="contentModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content animate-bottom"> <!-- class gọi animation nè -->
                <div class="modal-header">
                    <h4 class="modal-title"> Tin Mới Nhất</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                                class="icon icon-close-popup"></i></button>
                </div>
                <div class="modal-body mt-3">
                    <?php if (!empty($data)) : ?>
                        <?php foreach ($data as $key => $value) : ?>
                            <?php
                            $timeAgo =date('d/m/Y', $value['object_date']);
                            $term = !empty($value['term_primary']) ? TtcHelpers::printTermObj($value['term_primary']) : "";
                            $base_url = getenv('VCC_RESIZE_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/r/';
                            $thumb = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '475') : getImgDefaultTtc();
                            $thumb_lazy = !empty($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '15') : getImgDefaultTtc();
                            $listChild = !empty($value['child_objects']) ? $value['child_objects'] : [];
                            $cm_id = !empty($value['mapping_id']) ? $value['mapping_id'] : $value['id'];
                            $icon = TtcHelpers::checkIcon($value,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;position: absolute;right: 15px;"></i>');
                            ?>
                            <article class="art-3 mb-4 pop">
                                <h3><a href="<?= getLink($value["object_url"]) ?>"
                                       title=""><?= !empty($value['object_title']) ? $value['object_title'] : '' ?></a>
                                </h3>
                                <div class="outer-time">
                                    <a class="category"
                                       href="<?= !empty($term['slug']) ? $term['slug'] : '' ?>"><?= !empty($term['name']) ? $term['name'] : '' ?></a>
<!--                                    <span class="time"><i class="icon icon-clock"></i> --><?//= $timeAgo ?><!--</span>-->
                                </div>
                                <div class="outer-thumb">
                                    <a class="thumbs" href="<?= getLink($value["object_url"]) ?>">
                                        <?php if (count($listChild)): ?>
                                            <div class="art__thumb-3">
                                                <?php foreach ($listChild as $index => $image): ?>
                                                    <?php
                                                    $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '475') : getImgDefaultTtc();
                                                    $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                                                    $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
                                                    $title = !empty($image['object_title']) ? $image['object_title'] : "";
                                                    ?>
                                                    <?php if ($index == 2): ?>
                                                        <div class="art__thumb-item">
                                                            <?=$icon?>
                                                            <img class="lazyload" src="<?=$thumb?>"  data-original="<?= $thumb ?>"
                                                                                          alt="<?= $title ?>"
                                                                                          style="background: url(<?= $src ?>) center center no-repeat; background-size: cover;">
                                                            <?php if (count($listChild) - ($index + 1) > 0): ?>
                                                                <span>+<?= count($listChild) - ($index + 1) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php break; ?>
                                                    <?php else: ?>
                                                        <div class="art__thumb-item"><img class="lazyload" src="<?=$thumb?>"  data-original="<?= $thumb ?>"
                                                                                          alt="<?= $title ?>"
                                                                                          style="background: url(<?= $src ?>) center center no-repeat; background-size: cover;">
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <?=$icon?>
                                            <img class="lazyload" src="<?=$thumb?>"  data-original="<?= $thumb ?>"
                                                 alt="<?= !empty($value['object_title']) ? $value['object_title'] : '' ?>">
                                        <?php endif; ?>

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
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php if ($hasNextPage === true) : ?>
                        <article class="detail detail-holder">
                            <div class="author_1">
                                <a class="img-author" href="#"><img src="" alt=""><strong></strong></a>
                                <a href="#"></a>
                            </div>
                            <div class="detail-image-outer">
                            </div>
                            <ul class="bar d-flex">
                                <li class="bar-love"><span></span></li>
                                <li class="bar-comment"><span></span> <span></span></li>
                            </ul>
                            <ul class="tool-bar tool-full justify-content-around">
                                <li></li>
                                <li></li>
                                <li></li>
                            </ul>
                        </article>
                        <button class="btn-more-down" style="display: none; background-size: 55px;"></button>
                        <input type="hidden" class="page_number2" value="1">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php
$js = <<<JS

function loadMoreListAjax(){
    let o = parseInt($('#contentModal2 .page_number2').val()) + 1;
    let u = AppConfig.idDomain + "/page?slug="+ "$slug" +"&ajax="+ "$blockId" +"---"+ "$blockName" + "&tslug=" + "$tslug"+"&id=";
    let data = {page_number: o};
    $.ajax({
        type: "GET",
        url: u,
        data: data,
        success: function (e) {
             $('#contentModal2 .detail-holder').show();
            setTimeout(function() {
                $('#contentModal2 .detail-holder').before(e.data);
                $('#contentModal2 .page_number2').val(e.page_number);
                isLoadings = false
                if (e.data) {
                    new CountComment();
                    new CommentAllpage();
                    $(".modal-content .slide-tags,.slide-tags").not('.slick-initialized').slick({
                        variableWidth: true,
                        slidesToScroll: 3
                    })
                 }
                    if ($('#contentModal2 .page_number2').val() >= 3 ){
                        $('#contentModal2 .detail-holder').hide();
                        $('#contentModal2 .modal-body').unbind('scroll');
                        if(e.hasNextPage===true) {
                        $('#contentModal2 .btn-more-down').show();
                        }else {
                        $('#contentModal2 .btn-more-down').hide();
                        }
                     }
            },500)
        },
        error: function(e) {
            console.log(e);
        }
    }).done(function(e){
                      
    }).fail(err=>{
         $('#contentModal2 .detail-holder').hide();
    })
}
    let isLoadings = false;
     $("#contentModal2 .modal-body").scroll(function() {
        if( $('#contentModal2 .detail-holder')[0].getBoundingClientRect().top <= ($(window).height() - 250) && !isLoadings) {
            isLoadings = true;
            setTimeout(function() {
               loadMoreListAjax();
            },500)
        }
    });
    $('#contentModal2 .btn-more-down').click(()=>{
         loadMoreListAjax();
    })
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>