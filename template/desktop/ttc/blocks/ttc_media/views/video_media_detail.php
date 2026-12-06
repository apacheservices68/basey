<?php
?>
<?php

use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use template\desktop\ttc\assets\TtcDesktopAssets;
use template\desktop\ttc\blocks\ttc_media\Constants;
use yii\helpers\Html;

?>

<?php if (!empty($list)): ?>
    <div class="hightlight-media hightlight-dark">
        <div class="container-1">
            <?php foreach ($list

            as $key => $value): ?>
            <?php if ($key == Constants::LIST_PRIMARY): ?>
            <?php
            $result = array();
            if (!empty($value['data'][0]) && is_array($value['data'][0])) {
                foreach ($value['data'][0]['object_terms'] as $term) {
                    if ($value['data'][0]['term_primary'] == $term['id']) {
                        $result = $term;
                    }
                }
            }
            $termName = !empty($result['name']) ? getNameTerm($result['name']) : '';
            $termLink = !empty($result['slug']) ? TtcHelpers::getLinkTermBySlug($result['slug']) : '';
            $title = !empty($value['data'][0]['object_title']) ? $value['data'][0]['object_title'] : '';
            $thumb = !empty($value['data'][0]['object_thumbnail']) ? echoImageRatio($value['data'][0]['object_thumbnail'], '626', $value) : getImgDefaultTtc();
            $url = !empty($value['data'][0]['object_url']) ? $value['data'][0]['object_url'] : '';
            $logo = getenv('VCC_RESIZE_CDN') . '/ttc/source/img/logo-pc.png';
            $domain = getenv('FRONTEND_CDN_URL');
            ?>
            <script type="application/ld+json">
                {
                    "@context": "http://schema.org",
                    "@type": "NewsArticle",
                    "headline": "<?= addslashes($title) ?>",
                    "description": "<?= addslashes($value['data'][0]['object_excerpt']) ?>",
                    "image": {
                        "@type": "ImageObject",
                        "url": "<?= $thumb ?>"
                    },
                    "datePublished": "<?= date('c', $value['data'][0]['object_date']) ?>",
                    "dateModified": "<?= date('c', $value['data'][0]['object_date']) ?>",
                    "author": {
                        "@type": "Person",
                        "name": "<?= $value['data'][0]['object_author_name'] ? $value['data'][0]['object_author_name'] : 'Tuổi trẻ cười' ?>"
                    },
                    "publisher": {
                        "@type": "Organization",
                        "name": "Tuổi trẻ cười",
                        "logo": {
                            "@type": "ImageObject",
                            "url": "<?= $logo ?>",
                            "width": 125,
                            "height": 40
                        }
                    },
                    "mainEntityOfPage":{
                        "@type":"WebPage",
                        "@id":"<?= $domain . $_SERVER['REQUEST_URI'] ?>"
                    }
                }


            </script>
            <div class="outer-media scrollToOne">
                <section class="content">
                    <div class="inner-media">
                        <div class="video-wrap">
                            <div class="video">
                                <?= $value['content'] ?>
                            </div>
                        </div>
                    </div>
                    <div class="des">
                        <h1><?= $value['data'][0]['object_title'] ?></h1>
                        <div class="scrollToTwo" style="">
                            <div class="tool-date">
                                <a class="author" href="#"><?= $value['data'][0]['object_author_name'] ?></a>
                                <span id="timeago" data-time="<?= $value['data'][0]['object_date'] ?>"><i
                                            class="fa fa-clock-o"
                                            hidTime="<?= $value['data'][0]['object_date'] ?>"
                                            aria-hidden="true"></i></span>
                            </div>
                            <p><?= !empty($value['data'][0]['object_excerpt']) ? $value['data'][0]['object_excerpt'] : '' ?></p>
                            <div class="tag-bar">
                                <?php if (!empty($value['data'][0]['tags'])): ?>
                                    <div class="tag">
                                        <?php foreach ($value['data'][0]['tags'] as $tag): ?>
                                            <a href="<?= TtcHelpers::printTagLink($tag['tag_slug'], $tag['id']) ?>"
                                               title="<?= $tag['tag_name'] ?>"><?= TtcHelpers::printTagName($tag['tag_name']) ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <input type="hidden" name="hidObjectId" value="<?= $value['data'][0]['id'] ?>">
                            <input type="hidden" name="hidKeyListCmNewest"
                                   value="<?= getKeyListCmNewest($value['data'][0]['id']) ?>">
                            <input type="hidden" name="hidKeyListCmSortLike"
                                   value="<?= getKeyListCmSortLike($value['data'][0]['id']) ?>">
                            <input type="hidden" name="hidObjectTitle"
                                   value="<?= b6e($value['data'][0]['object_title']) ?>">
                            <input type="hidden" name="hidTermId" value="<?= $value['data'][0]['term_primary'] ?>">
                            <zone id="k2pjzk0f"></zone>
                            <script> arfAsync.push("k2pjzk0f");</script>
                            <?php echo $this->render('block_comment') ?>
                            <div class="tool">
                                <ul class="sticky-top" style="top:45px;z-index: 100">
                                <?php
                                $domain = (env('APP_ENV') == 'production') ? getenv('FRONTEND_CDN_URL') : getenv('FRONTEND_URL');
                                $url = $domain . '/' . stripVietnamese($value['data'][0]['object_slug']) . '-' . $value['data'][0]['id'] . '.html';
                                ?>
                                <li><a target="_blank"
                                       href="http://www.facebook.com/sharer.php?u=<?= $url ?>&amp;title=<?= Html::encode($title) ?>"
                                       onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;"
                                       rel="nofollow" title="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                                </li>
                                <li><a target="_blank"
                                       href="http://twitter.com/share?url=<?= $url ?>&amp;title=<?= Html::encode($title) ?>"
                                       onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;"
                                       rel="nofollow"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                <li><a href="mailto:ToEmail@gmail.com?&amp;subject=$title&amp;body=<?= $url ?>"><i
                                                class="fa fa-envelope" aria-hidden="true"></i></a></li>
                                <li><a><i class="fa fa-print" aria-hidden="true"
                                          onclick="window.print();return false;"></i></a></li>
                                <li class="border-t">
                                    <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
                                    . 'app_id=' . getenv('APP_ID_TRACKER')
                                    . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_OBJECT
                                    . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
                                    . '&object_id=' . $value['data'][0]['id']
                                    . '&cat_id=' . $value['data'][0]['term_primary']
                                    . '&user_agent=' . userAgent()
                                    . '&ip=' . ip()
                                    . '&app_url='
                                    . '&dark_skin=1'
                                    ?>"></iframe>
                                </li>
                                <?= isset($value['imgTracker']) ? $value['imgTracker'] : '' ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>
                <?php else: ?>
                    <aside class="sidebar">
                        <h3 class="title-style">VIDEO TIẾP THEO</h3>
                        <div class="scroll-media">
                            <div class="inner-scroll">
                                <?php if (!empty($value)): ?>
                                    <?php foreach ($value as $item): ?>
                                        <article class="art-bar-s art-hori">
                                            <a href="<?= getLink($item['object_url']) ?>">
                                                <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '122', $item) : getImgDefaultTtc() ?>"
                                                     alt='<?= $item['object_title'] ?>' class="mCS_img_loaded">
                                                <?php
                                                if (true) {
                                                    $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                                                    if (isset($video[0]['resource_id'])) {
                                                        echo '<span class="tit time">' .
                                                            getDurationVideoNoRandom($video[0]['resource_id']) .
                                                            '</span>';
                                                    }
                                                }
                                                ?>
                                            </a>
                                            <div class="des">
                                                <h2 class="hasComment"
                                                    data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                                            data-comment="<?= $item['id'] ?>"
                                                            href="<?= getLink($item['object_url']) ?>"
                                                            title=""><?= $item['object_title'] ?></a></h2>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </aside>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
