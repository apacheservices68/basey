<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 10/01/2019
 * Time: 17:47
 */
use template\components\ttc\TtcHelpers;
use template\desktop\ttc\blocks\ttc_custom_list\Constants;

?>
<?php
$objTitle = isset($detail['object_title'])? $detail['object_title'] : '';
$resource = isset($detail['resources'][0][0]['resource_content']) ? $detail['resources'][0][0]['resource_content'] : '';
if ($resource) {
    foreach ($resource as $k => $v) {
        if ($v['resource_poster']) {
            $poster = echoImageApi($v['resource_url']);
            $description = $v['resource_description'];
        }
    }
}

?>
<?php $domain = getenv('FRONTEND_CDN_URL'); ?>
<script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "NewsArticle",
        "headline": "<?=addslashes($objTitle)?>",
        "description": "<?=addslashes($detail['object_excerpt'])?>",
        "image": {
            "@type": "ImageObject",
            "url": "<?= !empty($detail['object_thumbnail']) ? echoImageRatio($detail['object_thumbnail']) : ''?>"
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
            "@id":"<?=$domain . $_SERVER['REQUEST_URI']?>"
        }
    }
</script>
<input type="hidden" name="hidObjectId" value="<?=$detail['id']?>">
<input type="hidden" name="hidKeyListCmNewest" value="<?=getKeyListCmNewest($detail['id'])?>">
<input type="hidden" name="hidKeyListCmSortLike" value="<?=getKeyListCmSortLike($detail['id'])?>">
<input type="hidden" name="hidObjectTitle" value='<?=b6e($objTitle)?>'>
<input type="hidden" name="hidTermId" value="<?=$detail['term_primary']?>">
<?=isset($imgTracker) ? $imgTracker : ''?>

<?php if (isset($poster, $description)) : ?>
    <?php
    // replace src image from local assets to cdn assets
    preg_match('/https?\:\/\/(?:[^\/?#]+)/', $poster, $match);
    $poster = str_replace($match, env('VCC_RESIZE_CDN'), $poster);
    preg_match('/ttc\/r/', $poster, $match);
    $poster = str_replace($match, 'ttc/i/s605', $poster);
    ?>
    <figure data-fancybox="gallery" href="<?=$poster?>" data-caption="<?=$description?>" class="img-cover fancybox">
        <img src="<?=$poster?>" alt="<?=$description?>">
    </figure>
<span class="line-border-solid"></span>
<div id="cont2" class="outer-body outer-body-2" >
<?php else:?>
<div id="cont2" class="outer-body outer-body-2" style="margin-top: 0">
<?php endif;?>
    <!--Start block content detail-->
    <?php echo $this->render('content_detail', ['detail' => $detail]); ?>
    <!--End block content detail-->
</div>
<?php if (!empty($detail['object_author_name'])):?>
    <p class="author"><?=$detail['object_author_name']?></p>
<?php endif;?>
<?php if (!empty($detail['tags'])): ?>
    <div class="tag-bar">
        <!--Start block tag-->
        <div class="tag">
            <?php foreach ($detail['tags'] as $k => $v) : ?>
                <a href="<?=TtcHelpers::printTagLink($v['tag_slug'],$v['id'])?>" title="<?=$v['tag_name']?>"><?=TtcHelpers::printTagName($v['tag_name'])?></a>
            <?php endforeach;?>
        </div>
        <!--End block tag-->
    </div>
<?php endif;?>
    <?php if (!empty($detail['character']['char_post'])): ?>
    <?php $name = isset($detail['character']['character_name']) ? $detail['character']['character_name'] : ""?>
    <div class="list-enter list-enter-1">
        <?php if (!empty($detail['character'])): ?>
        <div class="author-biemhoa">
            <a href="<?=!empty($detail['character']['character_url']) ? getLink($detail['character']['character_url']) : ''?>" title="<?=$name?>">
                <img src="<?=$detail['character']['avarta']?>" >
                <span>
                    <strong><?=$name?></strong>
                    <?=$detail['character']['like_character']?> Yêu thích
                </span>
            </a>
        </div>
        <?php endif;?>
        <div class="row">
            <?php if (!empty($detail['character']['char_post'])): ?>
            <?php foreach ($detail['character']['char_post'] as $val) : ?>
            <div class="col-4">
                <article class="art-enter-s">
                    <a href="<?=getLink($val['object_url'])?>" title="<?=$val['object_title']?>">
                        <img src="<?= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'],'226',$val) : getImgDefaultTtc()?>">
                    </a>
                    <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($val['id'])?>">
                        <a data-comment="<?= $val['id'] ?>" href="<?=getLink($val['object_url'])?>"><?=$val['object_title']?></a>
                    </h4>
                </article>
            </div>
                <?php endforeach;?>
            <?php endif;?>
        </div>
    </div>
    <?php endif;?>
    <zone id="k2pjzk0f"></zone>
    <script> arfAsync.push("k2pjzk0f");</script>
<!--Start block content detail-->
<?php echo $this->render('block_comment', ['detail' => $detail]); ?>
<!--End block content detail-->
