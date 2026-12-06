<?php
use template\components\ttc\TtcHelpers;

$objTitle = $detail['object_title'] ? $detail['object_title'] : '';
$resource = $detail['resources'][0][0]['resource_content'] ? $detail['resources'][0][0]['resource_content'] : '';
if ($resource) {
    foreach ($resource as $k => $v) {
        if ($v['resource_poster']) {
            $poster = echoImageRatio($v['resource_url']);
            $description = $v['resource_description'];
        }
    }
}
$objExcerpt = isset($detail['object_excerpt']) ? $detail['object_excerpt'] : '';
$Term = TtcHelpers::printTermObj($detail['term_primary']);
?>
<input type="hidden" name="hidObjectId" value="<?=$detail['id']?>">
<input type="hidden" name="hidKeyListCmNewest" value="<?=getKeyListCmNewest($detail['id'])?>">
<input type="hidden" name="hidKeyListCmSortLike" value="<?=getKeyListCmSortLike($detail['id'])?>">
<input type="hidden" name="hidObjectTitle" value="<?=b6e($objTitle)?>">
<input type="hidden" name="hidTermId" value="<?=$detail['term_primary']?>">
<script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "NewsArticle",
        "headline": "<?=addslashes($objTitle)?>",
        "description": "<?=addslashes($objExcerpt)?>",
        "image": {
            "@type": "ImageObject",
            "url": "<?= !empty($detail['object_thumbnail']) ? echoImageRatio($detail['object_thumbnail'], '475') : ''?>"
        },
        "datePublished": "<?=date('c', $detail['object_date'])?>",
        "dateModified": "<?=date('c', $detail['object_date'])?>",
        "author": {
            "@type": "Person",
            "name": "<?=$detail['object_author_name'] ? $detail['object_author_name'] : 'Tuổi trẻ cười'?>"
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
            "@id":"<?=getenv('FRONTEND_CDN_URL') . $_SERVER['REQUEST_URI']?>"
        }
    }
</script>
<div class="hightlight hightlight-content">
    <div class="container">
        <?php if ($detail['term_primary'] != 6) :?>
            <div class="title title-bottom">
                <h2>
                    <?= TtcHelpers::getIconById($detail['term_primary']);?>
                    <a title="<?= $Term['name']?>" class="collapsed" data-toggle="collapse" href="#collapseMenu" role="button" aria-expanded="false" aria-controls="collapseMenu">
                        <?= $Term['name']?>
                        <i class="fa fa-caret-down" aria-hidden="true"></i>
                    </a>
                </h2>
            </div>
            <div class="collapse item-menu" id="collapseMenu">
                <section class="bread-crumbs bread-tag swiper-menu-1">
                    <div class="bread-slide swiper-wrapper">
                        <?php if (!empty($all_term)) :?>
                            <?php foreach ($all_term as $k => $v) :?>
                                <?php if ($v['id'] != $detail['term_primary']) :?>
                                    <div class="swiper-slide"><a href="<?=$v['slug']?>" title="<?=$v['name']?>"><?=$v['name']?></a></div>
                                <?php endif;?>
                            <?php endforeach;?>
                        <?php endif;?>
                    </div>
                </section>
            </div>
        <?php else :?>
            <div class="title title-bottom">
                <h2>
                    <?= TtcHelpers::getIconById($detail['term_primary']);?>
                    <a title="<?= $Term['name']?>" href="<?=$Term['slug']?>">
                        <?= $Term['name']?>
                    </a>
                </h2>
            </div>
        <?php endif;?>
        <article id="content" class="art-nd fck">
            <h1><?=$objTitle?></h1>
            <div class="tool-date">
                <a class="link-cate" href="<?=$Term['slug']?>"><?=$Term['name']?></a>
                <span id="timeago"><i class="fa fa-clock-o" data-time="<?=$detail['object_date']?>" hidTime="<?=$detail['object_date']?>" aria-hidden="true"></i></span>
            </div>
            <?php if (isset($poster, $description)) : ?>
                <?php
                // replace src image from local assets to cdn assets
                preg_match('/https?\:\/\/(?:[^\/?#]+)/', $poster, $match);
                $poster = str_replace($match, env('VCC_RESIZE_CDN'), $poster);
                ?>
            <figure data-fancybox="gallery" href="<?=$poster?>" data-caption="<?=$description?>" class="img-full fancybox">
                <img src="<?=$poster?>" alt="<?=$description?>">
            </figure>
            <?php endif;?>
            <h2 class="summary"><?=$objExcerpt?></h2>
            <?=$detail['object_content']?>
            <?=isset($imgTracker) ? $imgTracker : ''?>
        </article>
        <p class="author"><?=$detail['object_author_name']?></p>
        <?php if(!empty($detail['tags'])): ?>
        <!--block tags-->
        <?php echo $this->render('block_tags', ['tags' => $detail['tags']]); ?>
        <!--end block tags-->
        <?php endif ?>
        <?php if (!empty($listByChar) && !empty($character)) :?>
            <?php
                $charName = !empty($character['character_name']) ? $character['character_name'] : '';
                $charUrl = !empty($character['character_slug']) ? '/nhan-vat/'. $character['character_slug'] . "-" . $character['id'] . '.html' : '';
                $charThumb = !empty($character['character_avatar_path'])
                    ? getenv('VCC_RESIZE_CDN') . '/ttc/source' . $character['character_avatar_path']
                    : getImgDefaultTtc();
                $mth = date('d/m', (int)$character['created_at']);
                $time =  $day = date(' H:i', (int)$character['created_at']);
            ?>
            <div class="hightlight hightlight-slide hightlight-slide-1">
                <div class="author-layer-1">
                    <a href="<?=$charUrl?>" title="<?=$charName?>">
                        <img src="<?=$charThumb?>" alt="<?=$charName?>">
                        <span>
                            <strong><?=$charName?></strong>
                            <?= $mth.' lúc '.$time?>
                        </span>
                    </a>
                </div>
                <div class="slider single-item-1">
                    <?php foreach ($listByChar as $k => $item) :?>
                        <?php
                            $object_thumbnail = !empty($item['object_thumbnail'])
                                ? echoImageRatio($item['object_thumbnail'], '300')
                                : getImgDefaultTtc();
                            $object_title = !empty($item['object_title']) ? $item['object_title'] : '';
                            $object_url = !empty($item['object_url']) ? getLink($item['object_url']) : '';
                        ?>
                    <div>
                        <article class="art-main"><a href="<?=$object_url?>" title="<?=$object_title?>" class="thumbs">
                                <img src="<?=$object_thumbnail?>"
                                    alt='<?=$object_title?>'
                                ></a>
                            <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                                <a data-comment="<?=$item['id']?>" href="<?=$object_url?>" title="<?=$object_title?>"><?=$object_title?></a>
                            </h3>
                        </article>
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
        <?php endif;?>
        <zone id="k2plop67"></zone>
        <script> arfAsync.push("k2plop67");</script>
        <!--block comment-->
        <?=$this->render('block_comment', ['detail' => $detail]); ?>
        <!--end block comment-->
    </div>
</div>
<?php
$linkIframe = getenv('EVENT_HOST_INFO') . '/vote/iframe?'
    . 'app_id=' . getenv('APP_ID_TRACKER')
    . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_OBJECT_CHARACTER
    . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
    . '&object_id=' . $detail['id']
    . '&cat_id=' .$detail['term_primary']
    . '&user_agent=' . userAgent()
    . '&ip=' . ip()
    . '&app_url='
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

$(document).on('click', '.tool-fixed a.comment-icon', function () {
    var anchor = $(this);
    $('html, body').animate({
        scrollTop: ($(anchor.attr('href')).offset().top - 200)
    }, 1500);
    $(anchor.attr('href')).focus();
    event.preventDefault();
});

$(document).on('touchstart', '.tool-fixed a.shareModal', function() {
  $('#shareModal').modal()
})

function OldFiger(){
        $('#content').find('.slide_content').each(function (e) {
            let urlImg=$(this).find('img').attr('src');
            var urlImgDefault = urlImg.replace('/i/s375', "/r");
            let caption =$(this).text();
            let str =`<figure data-fancybox="gallery" href="`+urlImgDefault+`" data-caption="`+caption+`"  class="outer-img fancybox">
            <img src="`+urlImg+`" alt="">
              <figcaption style="text-align: center;">`+caption+`</figcaption>
            </figure>`;
            $(this).replaceWith(str);
        })
    }
    function NewFiger(){
        $('#content').find('.wrapper-img').each(function (e) {
            let urlImg=$(this).find('img').attr('src');
            var urlImgDefault = urlImg.replace('/i/s375', "/r");
            let caption =$(this).text();
            let str =`<figure data-fancybox="gallery" href="`+urlImgDefault+`" data-caption="`+caption+`" class="outer-img fancybox">
            <img src="`+urlImg+`" alt="">
             <figcaption style="text-align: center;">`+caption+`</figcaption>
            </figure>`;
            $(this).replaceWith(str);
        })
    }
    let borderContent = $('#content').find('table').attr('border');
    if(borderContent === 0){
        OldFiger();
    }else {
        NewFiger();
    }
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>