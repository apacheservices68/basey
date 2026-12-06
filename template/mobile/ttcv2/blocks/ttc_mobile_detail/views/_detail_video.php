<?php

use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use template\mobile\ttcv2\blocks\ttc_mobile_detail\Constants;

$detail = !empty($data) ? $data : '';
$content = !empty($content) ? $content : '';
$objTitle = $detail['object_title'] ? $detail['object_title'] : '';
$resource = $detail['resources'][0][0]['resource_content'] ? $detail['resources'][0][0]['resource_content'] : '';
$character = z()->dbHelper->getCharacterById($detail['character_id']);
if ($resource) {
    foreach ($resource as $k => $v) {
        if ($v['resource_poster']) {
            $poster = echoImageRatio($v['resource_url']);
            $description = $v['resource_description'];
        }
    }
}
$art_tags = !empty($list_tags) ? $list_tags : [];
$objExcerpt = isset($detail['object_excerpt']) ? $detail['object_excerpt'] : '';
$Term = TtcHelpers::printTermObj($detail['term_primary']);
$titleIcon =!empty($detail['term_primary']) ? TtcHelpers::getIconsTermid(getenv('TTC_TERM_VIDEO')) : '';
$detail_id = !empty($detail['mapping_id']) ? $detail['mapping_id'] : $detail['id'];
?>

<input type="hidden" name="hidObjectId" value="<?=$detail_id?>">
<input type="hidden" name="hidKeyListCmNewest" value="<?=getKeyListCmNewest($detail_id)?>">
<input type="hidden" name="hidKeyListCmSortLike" value="<?=getKeyListCmSortLike($detail_id)?>">
<input type="hidden" name="hidObjectTitle" value="<?=b6e($objTitle)?>">
<input type="hidden" name="hidTermId" value="<?=$detail['term_primary']?>">
<script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "NewsArticle",
        "headline": "<?=htmlentities($objTitle,ENT_QUOTES)?>",
        "description": "<?=htmlentities($objExcerpt,ENT_QUOTES)?>",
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

<article class="detail" id="detail-post">
        <div class="title text-center">
               <?= $titleIcon?><span><?= $Term["name"]?></span>
        </div>
        <?php  if (count($art_tags)): ?>
        <div class="detail-video-inTag">
            <?php foreach ($art_tags as $key => $art_tag):
                if($key <3) :
                $thumb = !empty($art_tag['object_thumbnail']) ? echoImageRatio($art_tag['object_thumbnail'], '475') : getImgDefaultTtc();
                $thumb_lazy = !empty($art_tag['object_thumbnail']) ? echoImageRatio($art_tag['object_thumbnail'], '15') : getImgDefaultTtc();
                ?>
                <div class="art-video-tag">
                    <div class="outer-thumb">
                        <a class="thumb" href="<?=getLink($art_tag["object_url"])?>" title="">
                            <img class="img-1x1 lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?= !empty($art_tag['object_title']) ? $art_tag['object_title'] : ''?>"
                                 style="background: url(<?= $thumb?>) center center no-repeat; background-size: cover;background-color: gray;">
                        </a>
                    </div>
                </div>
                <?php endif;?>
            <?php endforeach; ?>
        </div>
        <?php endif;?>
        <div id="content">
            <?=$content?>
            <?=isset($imgTracker) ? $imgTracker : ''?>
        </div>
    <div class="container">
        <h1 class="detail-title py-3">
            <a style="color: black" href="<?=getLink($detail['object_url'])?>" title=""><?= $objTitle ?></a>
        </h1>
        <p style="color: #696969;"><?=$objExcerpt?></p>
        <style>
            .tt-vplayer-content{
                height :315px
            }
        </style>
        <div class="outer-border">
        <?php if(!empty($detail['tags'])): ?>
            <ul class="slide-tags" >
                <?php foreach ($detail['tags'] as $v) :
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
            <div class="outer-likeface">
                <iframe src="https://www.facebook.com/plugins/like.php?href=<?=$data['object_url']?>&width=174&layout=button_count&action=like&size=small&share=true&height=21&appId=567119830804487" style="border: none; visibility: visible; width: 156px; height: 22px;" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
            </div>
        </div>
        <div class="detail-comment mt-3">
            <ul class="wrapper-comment cm-wrap" data-detail="true" data-cm="<?=getKeyListCmNewest($detail_id)?>">
            </ul>
            <div class="comment-write comment-write-1">
                <div class="txtarea-comment">
                    <span style="color: #00000070;">Viết bình luận</span>
                    <span class="btn-sticker"></span>
                </div>
                <span class="border-radius full-bottom"></span>
            </div>
        </div>
    </div>
</article>
<span class="border-1"></span>
