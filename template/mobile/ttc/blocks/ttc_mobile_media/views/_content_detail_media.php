<?php

use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use template\mobile\ttc\blocks\ttc_mobile_media\Constants;
use common\components\zyz\ZyzHelpers;

?>
<style>
    .media-content-iframe {
        padding-bottom: 56.25%;
        position: relative;
        width: 100%;
        height: 0px;
        background-color: #f6f6f6;
    }

    .description {
        padding-left: 10px;
        padding-right: 10px;
        display: block;
        font-size: 15px;
        width: ;
        background-color: black;
        color: #FFF;
    }
</style>

<?php if (!empty($list)): ?>
    <input type="hidden" name="hidObjectId" value="<?= $list['data']['id'] ?>">
    <input type="hidden" name="hidKeyListCmNewest" value="<?=getKeyListCmNewest($list['data']['id'])?>">
    <input type="hidden" name="hidKeyListCmSortLike" value="<?=getKeyListCmSortLike($list['data']['id'])?>">
    <input type="hidden" name="hidObjectTitle" value="<?= b6e($list['data']['object_title']) ?>">
    <input type="hidden" name="hidTermId" value="<?= $list['data']['term_primary'] ?>">
    <script type="application/ld+json">
        {
            "@context": "http://schema.org",
            "@type": "NewsArticle",
            "headline": "<?= addslashes($list['data']['object_title']) ?>",
            "description": "<?= addslashes($list['data']['object_excerpt']) ?>",
            "image": {
                "@type": "ImageObject",
                "url": "<?= !empty($list['data']['object_thumbnail']) ? echoImageRatio($list['data']['object_thumbnail'], '475') : '' ?>"
            },
            "datePublished": "<?= date('c', $list['data']['object_date']) ?>",
            "dateModified": "<?= date('c', $list['data']['object_date']) ?>",
            "author": {
                "@type": "Person",
                "name": "<?= $list['data']['object_author_name'] ? $list['data']['object_author_name'] : 'Tuổi trẻ cười' ?>"
            },
            "publisher": {
                "@type": "Organization",
                "name": "Tuổi trẻ cười",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://cdncuoi.tuoitre.vn/ttc/source/img/logo-pc.png",
                    "width": 125,
                    "height": 40
                }
            },
            "mainEntityOfPage":{
                "@type":"WebPage",
                "@id":"<?= getenv('FRONTEND_CDN_URL') . $_SERVER['REQUEST_URI'] ?>"
            }
        }


    </script>
    <div class="hightlight">
        <div class="container">
            <div class="title title-bottom">
                <h2><i class="icon icon-title-video"></i><a href="/video" class="video-title">Video</a>
                </h2>
            </div>
        </div>
    </div>
    <div class="hightlight hightlight-dark">
        <div class="container">
            <article class="art-feature">
                <br>
                <p><?php echo $list['content'] ?></p>
                <h1><a href="#" title="<?= $list['data']['object_title'] ?>"><?= $list['data']['object_title'] ?></a>
                </h1>
            </article>
            <ul class="nav nav-tabs tabs-bh tabs-bh-2" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-item nav-link" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab"
                       aria-controls="nav-home" aria-selected="false">Video tiếp theo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-item nav-link active show" id="nav-profile-tab" data-toggle="tab" href="#nav-profile"
                       role="tab" aria-controls="nav-profile" aria-selected="true">Bình luận</a>
                </li>
                <li class="nav-item">
                    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab"
                       aria-controls="nav-contact" aria-selected="false">Thông tin</a>
                </li>
            </ul>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <ul class="list-news list-news-1">
                        <?php foreach ($list['list2'] as $item): ?>
                            <li>
                                <article class="art art-video-new">
                                    <a href="<?= getLink($item['object_url']) ?>" title="" class="thumbs">
                                        <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '226', $item) : getImgDefaultTtc() ?>"
                                             class="lazy" style=""
                                             alt='<?= $item['object_title'] ?>'
                                        >
                                        <?php
                                        if (true) {
                                            $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                                            if (isset($video[0]['resource_id'])) {
                                                echo '<span class="time">' .
                                                    getDurationVideoNoRandom($video[0]['resource_id']) .
                                                    '</span>';
                                            }
                                        }
                                        ?>
                                    </a>
                                    <div class="des">
                                        <h3><a href="<?= getLink($item['object_url']) ?>"
                                               title="<?= $item['object_title'] ?>">​<?= $item['object_title'] ?></a>
                                        </h3>
                                    </div>
                                </article>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="tab-pane fade  show active" id="nav-profile" role="tabpanel"
                     aria-labelledby="nav-profile-tab">
                    <zone id="k2plop67"></zone>
                    <script> arfAsync.push("k2plop67");</script>
                    <?= $this->render('block_comment', ['detail' => $list['data']]); ?>
                </div>
                <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                    <section class="bread-crumbs bread-tag">
                        <div class="bread-slide swiper-wrapper">
                            <?php foreach ($list['data']['tags'] as $tag): ?>
                                <div class="swiper-slide">
                                    <div class="swiper-slide"><a
                                                href="<?= TtcHelpers::printTagLink($tag['tag_slug'], $tag['id']) ?>"
                                                title="<?= TtcHelpers::printTagName($tag['tag_name']) ?>"><?= TtcHelpers::printTagName($tag['tag_name']) ?></a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <div class="tool-date">
                        <a class="link-cate" href="javascript:void(0)"><?= $list['data']['object_author_name'] ?></a>
                        <span id="timeago"><i class="fa fa-clock-o" hidTime="<?= $list['data']['object_date'] ?>"
                                              aria-hidden="true"></i> <?= time_elapsed_string_vi(date('Y-m-d H:i:s', $list['data']['object_date'])) ?></span>
                    </div>
                    <p class="detail"></p>
                </div>
            </div>
        </div>
    </div>
    <span class="border-m"></span>
    <?php if (!empty($list['listdiff'])) : ?>
        <div id="modalReadmore" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"
             class="modal fade">
            <div role="document" class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                        <h2>Xem thêm</h2>
                        <ul class="list-news">
                            <?php foreach ($list['listdiff'] as $key => $value): ?>
                                <?php
                                $objThumbnail = isset($value['object_thumbnail']) ? echoImageApi($value['object_thumbnail'], 's475') : getImgDefaultTtc();
                                $objTitle = isset($value['object_title']) ? $value['object_title'] : '';
                                ?>
                                <li>
                                    <article class="art-feature"><a href="<?= getLink($value['object_url']) ?>"
                                                                    title="<?= $objTitle ?>" class="thumbs">
                                            <img src="<?= $objThumbnail ?>" class="lazy" style=""
                                                 alt='<?= $objTitle ?>'
                                            >
                                            <i class="icon icon-video-b"></i>
                                        </a>
                                        <h3><a href="<?= getLink($value['object_url']) ?>"
                                               title="<?= $objTitle ?>"><?= $objTitle ?></a></h3>
                                    </article>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <di id="tracker">
        <?= $list['imgTracker'] ?>
    </di>
<?php endif; ?>
<?php
$linkIframe = getenv('EVENT_HOST_INFO') . '/vote/iframe?'
    . 'app_id=' . getenv('APP_ID_TRACKER')
    . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_OBJECT_CHARACTER
    . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
    . '&object_id=' . $list['data']['id']
    . '&cat_id=' . $list['data']['term_primary']
    . '&user_agent=' . userAgent()
    . '&ip=' . ip()
    . '&app_url=' . ''
    . '&device=mobile';
$js = <<<JS
$("body").append(`<div class="tool-fixed">
            <ul class="tool-n">
                <li><a href="/"><span class="icon">&#61713</span></a></li>
                <li class="li-vote-iframe">
                    <iframe class="vote-iframe" src='$linkIframe'></iframe>
                </li>
                <li><a href="#box-reply-cmt" class="comment-icon"><span class="icon">&#61704</span> <small>0</small></a></li>
                <li><a class="shareModal"><span class="icon">&#61723</span></a></li>
                <li class="more-news"><a href="javascript:void(0)" data-toggle="modal" data-target="#modalReadmore"><span class="icon">&#61703</span></a></li>
            </ul>
        </div>`);

$(document).on('touchstart', '.tool-fixed a.shareModal', function() {
  $('#shareModal').modal()
})

$(document).on('click', '.tool-fixed a.comment-icon', function () {
    $("#myTab li.nav-item a.nav-link").removeClass('active show');
    $("#nav-tabContent div.tab-pane.fade").removeClass('active');
    console.log($("#myTab #nav-profile"));
    $("#myTab #nav-profile-tab").addClass('active show');
    $("#nav-tabContent #nav-profile").addClass('active show');
    var anchor = $(this);
    $('html, body').animate({
        scrollTop: ($(anchor.attr('href')).offset().top - 200)
    }, 1500);
    $(anchor.attr('href')).focus();
    event.preventDefault();
});


$("#tracker").hide();
JS;
$this->registerJs($js, \yii\web\View::POS_END);
?>
