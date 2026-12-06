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
$topic = !empty($detail['topic']) ? $detail['topic'] : "" ;
$objExcerpt = isset($detail['object_excerpt']) ? $detail['object_excerpt'] : '';
$Term = TtcHelpers::printTermObj($detail['term_primary']);
$titleIcon =!empty($detail['term_primary']) ? TtcHelpers::getIconsTermid($detail['term_primary']) : '';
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
        <div class="container">
            <div class="title-detail"><?= $titleIcon ?></div>
            <?php if ($topic):?>
                <a class="seri-tag" href="<?=TtcHelpers::printTagLink($topic['tag_slug'],$topic['id'])?>"><?= $topic['tag_name']?></a>
            <?php endif;?>
            <h1 class="detail-title"><?= $objTitle ?></h1>
            <div class="outer-time">
                <a class="detail-author" href="javascript:void(0)"><?=!empty($detail['object_author_name']) ? $detail['object_author_name'] : '...'?></a>
                <span class="time" ><i class="icon icon-clock"></i><?=date('d/m/Y H:i', $detail['object_date'])?></span>
            </div>
            <p><strong><?=$objExcerpt?></strong></p>
            <?=isset($imgTracker) ? $imgTracker : ''?>
            <?php
            if(!empty($data['child_objects'])){
                #check number image
                    if($data['term_primary']==getenv('TTC_TERM_BIEM_HOA')){
                        #render to view biemhoa one pic
                        echo $this->render('type/' . Constants::BIEM_HOA_MUTIPLE, ['child_objects' => $detail['child_objects']]);
                    }else if ($data['term_primary']== getenv('TTC_TERM_TRUYEN_TRANH')){
                        #render to view truyentranh one pic
                        echo $this->render('type/' . Constants::COMIC_VIEWS, ['child_objects' => $detail['child_objects']]);
                    }else{
                        echo $this->render('type/' . Constants::BIEM_HOA_MUTIPLE, ['child_objects' => $detail['child_objects']]);
                    }
            }else {
                    #normal detail
                    echo $this->render('type/' . Constants::VIEWS_DEFAULT, ['content' => $content]);
            }
            ?>
            <?php
            $check_comic= false;
            if(!empty($data['object_terms'])) {
                foreach ($data['object_terms'] as $term) {
                    if (!empty($term['id']) && $term['id'] == getenv('TTC_TERM_TRUYEN_TRANH')) {
                        $check_comic = true;
                        break;
                    }
                }
            }
            if ($check_comic==true) : ?>
            <?php if (!empty($chapter)) : ?>
                <div class="slide-comic-chap text-center">
                    <?php if (!empty($chapter['left'][0]['object_url'])) : ?>
                        <a href="<?= getLink($chapter['left'][0]['object_url']) ?>"
                           title=""><span class="btn-comic-prev"></span></a>
                    <?php else : ?>
                        <a href="javascript:void(0)"
                           title=""><span class="btn-comic-prev disabled"></span></a>
                    <?php endif; ?>
                    <strong><?= !empty($chapter['order']) ? (int)$chapter['order'] : 1; ?></strong>
                    <?php if (!empty($chapter['right'][0]['object_url'])) : ?>
                        <a href="<?= getLink($chapter['right'][0]['object_url']) ?>"
                           title=""><span class="btn-comic-next"></span></a>
                    <?php else : ?>
                        <a href="javascript:void(0)"
                           title=""><span class="btn-comic-next disabled"></span></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php endif; ?>
            <div class="outer-border">
            <?php if(!empty($detail['tags'])): ?>
                <ul class="slide-tags">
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
                                <a href="<?= !empty($tag_slug) ? $tag_slug : '' ?>"> <?= !empty($tag_name) ? $tag_name : '' ?></a></li>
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
                        <span class="btn-sticker"></span></div>
                </div>
            </div>
        </div>
    </article>
    <span class="border-1"></span>