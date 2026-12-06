<?php
/**
 * @author quocdaijr
 * @time 08:25, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use template\components\ttc\TtcHelpers; ?>
<?php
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
<div class="outer-body outer-body-2" style="margin-top: 0">
    <article class="art-body fck scrollToTwo" style="width: 100%">
     <p class="summary"><?=$detail['object_excerpt']?></p>
    <?php if (isset($poster, $description)) : ?>
    <figure data-fancybox="gallery" href="<?=$poster?>" data-caption="<?=$description?>" class="fancybox">
        <img src="<?=$poster?>" alt="<?=$description?>">
    </figure>
    <?php endif;?>
    <!--Start Content Object-->
    <?php if (isset($detail['player_audio'])){
        echo $detail['player_audio'];
    }?>
    <?php
    if (strpos($detail['object_slug'], 'gallery') == false) {
        echo $detail['object_content'];
    } else {
        foreach ($detail['resources'][0] as $k => $v) {
            foreach ($v['resource_content'] as $k => $v) {
                echo renderContentGallary($v['resource_description'], $v['resource_url']);
            }
        }
    }
    ?>
    <!--End Content Object-->
    <!--related object detail 1 at position left-->
    <?php if (!empty($detail['related_objects'])) :
        $relatedObject = $detail['related_objects'][0];
        $thumbnail = !empty($relatedObject['object_thumbnail'])
            ? echoImageRatio($relatedObject['object_thumbnail'])
            : '';
//        $link = !empty($relatedObject['object_url']) ? $relatedObject['object_url'] :'';
        $link = TtcHelpers::getLinkObject($relatedObject);
        $title = !empty($relatedObject['object_title']) ? $relatedObject['object_title'] :'';
        $excerpt = !empty($relatedObject['object_excerpt']) ? minimizeSentence($relatedObject['object_excerpt'],100) : '';
        ?>
        <div class="block-related">
            <ul>
                <li>
                    <a href="<?= getLink($link)?>"><img src="<?= $thumbnail ?>" alt=""></a>
                    <div class="des">
                        <h3><a href="<?= getLink($link)?>" title="<?= $title?>"><?= $title?></a></h3>
                        <p><?= $excerpt?></p>
                    </div>
                </li>
            </ul>
        </div>
    <?php endif;?>
    <?php  $url = !empty($detail['object_url']) ? getLink($detail['object_url']) : ''?>
    <ul class="tool sticky-top">
        <li>
            <a class="" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?= $url ?>&amp;display=popup&amp;ref=plugin" title="Facebook">
                <span><i class="fa fa-facebook" aria-hidden="true"></i></span>
            </a>
        </li>
        <li>
            <a class="" target="_blank" href="https://twitter.com/intent/tweet?text=<?= $url ?>" title="twitter">
                <span><i class="fa fa-twitter" aria-hidden="true"></i></span>
            </a>
        </li>
        <li>
            <a class="" target="_blank" href="" title="">
                <span><i class="fa fa-envelope" aria-hidden="true"></i></span>
            </a>
        </li>
        <li>
            <span><i class="fa fa-print" aria-hidden="true" onclick="window.print();return false;"></i></span>
        </li>
        <li class="border-t"><span><i class="fa fa-heart-o" aria-hidden="true"></i> </span>100</li>
    </ul>
</article>
</div>
<?php if (!empty($detail['object_author_name'])):?>
    <p class="author"><?=$detail['object_author_name']?></p>
<?php endif;?>