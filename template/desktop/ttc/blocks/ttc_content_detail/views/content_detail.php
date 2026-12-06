<?php
/**
 * @author quocdaijr
 * @time 08:25, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;
use yii\helpers\Html;
$domain = (env('APP_ENV') == 'production') ? getenv('FRONTEND_CDN_URL') : getenv('FRONTEND_URL');
?>
<article class="art-body fck scrollToTwo">
    <h2 class="summary"><?=$detail['object_excerpt']?></h2>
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
        ? echoImageRatio($relatedObject['object_thumbnail'], '226')
        :getImgDefaultTtc();
    $title = !empty($relatedObject['object_title']) ? $relatedObject['object_title'] :'';
    $excerpt = !empty($relatedObject['object_excerpt']) ? minimizeSentence($relatedObject['object_excerpt'],100) : '';
    $relink = TtcHelpers::getLinkObject($relatedObject);
    ?>
    <div class="block-related">
        <ul>
            <li>
                <a href="<?= getLink($relink)?>"><img src="<?= $thumbnail ?>" alt=""></a>
                <div class="des">
                    <h3><a href="<?= getLink($relink)?>" title="<?= $title?>"><?= $title?></a></h3>
                    <p><?= $excerpt?></p>
                </div>
            </li>
        </ul>
    </div>
    <?php endif;?>
    <?php
     $title = !empty($detail['object_title']) ? $detail['object_title'] : '';
     $domain = (env('APP_ENV') == 'production') ? getenv('FRONTEND_CDN_URL') : getenv('FRONTEND_URL');
     $url =$domain.'/' . stripVietnamese($detail['object_slug']) . '-' . $detail['id'] . '.html';
    ?>
    <div class="tool">
        <ul class="sticky-top" style="top:45px;z-index: 100">
        <li><a  target="_blank" href="http://www.facebook.com/sharer.php?u=<?=$url?>&amp;title=<?=Html::encode($title)?>" onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;" rel="nofollow"  title="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
        <li><a  target="_blank"  href="http://twitter.com/share?url=<?=$url?>&amp;title=<?=Html::encode($title)?>" onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;" rel="nofollow"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
        <li><a  href="mailto:ToEmail@gmail.com?&amp;subject=$title&amp;body=<?=$url?>"><i class="fa fa-envelope" aria-hidden="true"></i></a></li>
        <li><a><i class="fa fa-print" aria-hidden="true" onclick="window.print();return false;"></i></a></li>
        <li class="border-t">
        <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
        . 'app_id=' . getenv('APP_ID_TRACKER')
        . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_OBJECT
        . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
        . '&object_id=' . $detail['id']
        . '&cat_id=' . $detail['term_primary']
        . '&user_agent=' . userAgent()
        . '&ip=' . ip()
        . '&app_url=' . ''
        ?>"></iframe>
        </li>
        </ul>
    </div>
</article>
