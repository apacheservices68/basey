<?php

use template\components\ttc\TtcHelpers;
use yii\helpers\Html;
$icons = $title = TtcHelpers::getIconbyTermid(getenv('TTC_TERM_VIDEO'), 'img');
?>
<section class="page-section page-section-video">
    <div class="title-head title-head-video">
        <div class="container">
            <h2><span><img src="<?= $icons ?>" alt="Video">Video</span></h2>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <?php if (!empty($main)) :
            $detail_id = !empty($main['mapping_id']) ?  $main['mapping_id'] : $main['id'];
            $chidTermVid = TtcHelpers::ChildTermVideo($main['object_terms']);
            ?>
            <div class="col-lg-7">
                <input type="hidden" name="hidObjectId" value="<?= $detail_id ?>">
                <input type="hidden" name="hidKeyListCmNewest" value="<?= getKeyListCmNewest($detail_id) ?>">
                <input type="hidden" name="hidKeyListCmSortLike" value="<?= getKeyListCmSortLike($detail_id) ?>">
                <input type="hidden" name="hidObjectTitle" value="<?= b6e($main['object_title']) ?>">
                <input type="hidden" name="hidTermId" value="<?= $main['term_primary'] ?>">
                <div class="block-video">
                    <?= !empty($media) ? $media : '' ?>
                    <?=isset($imgTracker) ? $imgTracker : ''?>
                    <div class="outer-bar outer-bar-face">
                        <ul class="bar d-flex">
                            <li class="bar-cate" data-id="<?=!empty($chidTermVid['id']) ? $chidTermVid['id'] : getenv('TTC_TERM_VIDEO') ?>"><a href="javascript:void(0)" title=""><?= !empty($chidTermVid['name']) ? $chidTermVid['name'] : 'Video Tổng hợp'?></a></li>
                            <li class="bar-like-face">
                                <iframe src="https://www.facebook.com/plugins/like.php?href=<?=$main['object_url']?>&width=140&layout=button_count&action=like&size=small&share=true&height=21&appId=567119830804487" width="140" height="21" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
                            </li>
                        </ul>
                    </div>
                    <h1><?= $main['object_title'] ?></h1>
                    <p><?= $main['object_excerpt'] ?></p>
                    <?php if (!empty($main['tags'])) : ?>
                    <div class="slide-tags">
                        <?php foreach ($main['tags'] as $value) :
                                $list = z()->dbHelper->getListByTag($value['id'], 5,1, array(-1, time()), []);
                               if(!empty($list) && is_array($list)) :
                                $rand = array_rand($list);
                                $thumb = !empty($list[$rand]['object_thumbnail']) ? echoImageRatio($list[$rand]['object_thumbnail'], '60', $list[$rand]) : getImgDefaultTtc();
                                $tag_slug = TtcHelpers::printTagLink($value['tag_slug'], $value['id']);
                                $tag_name = TtcHelpers::printTagName($value['tag_name']);
                                ?>
                        <div class="slide-tags-item">
                            <img src="<?=$thumb?>" alt="">
                            <a href="<?= !empty($tag_slug) ? $tag_slug : '' ?>"><?= !empty($tag_name) ? $tag_name : '' ?></a></div>
                             <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                    <div class="row">
                        <?php if (!empty($data)) : ?>
                        <?php foreach ($data as $key => $val) : if ($key < 3) :
                               $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
                               $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        ?>

                        <div class="col-lg-4">
                            <article class="art-4">
                                <a class="thumb thumb-213x142" href="<?= getlink($val['object_url']) ?>"
                                    title="<?= $val['object_title'] ?>">
                                    <img class="lazyload img-213x142" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                                        style="" alt="<?= $val['object_title'] ?>">
                                    <i class="icon icon-video"></i>
                                </a>
                                <div class="des">
                                    <h4><a href="<?= getlink($val['object_url']) ?>"
                                            title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a>
                                    </h4>
                                </div>
                            </article>
                        </div>
                        <?php endif;
                                endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="block-comment-video comment-container">
                    <div class="detail-comment">
                    </div>
                    <div id="write-comment"></div>
                </div>
                <div class="block-video-bar text-center">
                    <div id="ad300x250Righthot" class="block-bar block-qc">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
$js = <<<JS
$('.bar-cate').click(function() {
    let termId = $(this).attr('data-id');
     $("html, body").delay(500).animate({
        scrollTop: $('.title-video-s').offset().top -90
    }, 500);
     setTimeout(()=>{
       $(".select-video").val(termId).change();
     },1000)
});
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>
