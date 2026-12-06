<?php
/**
 * @author quocdaijr
 * @time 11:22, 18/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\desktop\ttc\assets\TtcDesktopAssets;
use template\desktop\ttc\blocks\ttc_media\Constants;
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use yii\helpers\Html;

$bundle = TtcDesktopAssets::register($this);
array_push($bundle->js, 'js/cm-video.js');
?>

<?php if (!empty($list)): ?>
    <div class="hightlight hightlight-media">
        <?php foreach ($list as $key => $value): ?>
            <?php if ($key == Constants::LIST_PRIMARY && !empty($value['data'])): ?>
                <?php
                if (isset($value['is_detail']))
                    echo isset($value['imgTracker']) ? $value['imgTracker'] : '';
                ?>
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
                $url = !empty($value['data'][0]['object_url']) ? getLink($value['data'][0]['object_url']) : '';
                ?>
                <article class="art-media"
                         data-title="<?= b6e($value['data'][0]['object_title']) ?>"
                         data-oid="<?= $value['data'][0]['id'] ?>"
                         data-termid="<?= $value['data'][0]['term_primary'] ?>"
                         data-ourl="<?= getLink($value['data'][0]['object_url']) ?>">
                    <div class="inner-media">
                        <div class="video-wrap">
                            <div class="video">
                                <div class="media-content">
                                    <?= $value['content'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="des">
                        <div class="outer-des-scroll">
                            <div class="inner-des-scroll">
                                <h2>
                                    <a href="<?= getLink($value['data'][0]['object_url']) ?>"><?= $value['data'][0]['object_title'] ?>
                                    </a></h2>
                                <ul class="list-tool">
                                    <li><a href="<?= $termLink ?>" title="<?= $termName ?>"><?= $termName ?></a></li>
                                    <?php if (!empty($value['data'][0]['object_author_name'])) : ?>
                                        <li><a><?= $value['data'][0]['object_author_name'] ?></a></li>
                                    <?php endif; ?>
                                    <li class="day" data-time="<?=$value['data'][0]['object_date']?>"></li>
                                </ul>
                                <p><?= minimizeSentence($value['data'][0]['object_excerpt'], 100) ?></p>
                                <?php if (!empty($value['data'][0]['tags'])): ?>
                                    <div class="tag">
                                        <?php foreach ($value['data'][0]['tags'] as $tag): ?>
                                            <a href="<?= TtcHelpers::printTagLink($tag['tag_slug'], $tag['id']) ?>"
                                               title="<?= $tag['tag_name'] ?>"><?= TtcHelpers::printTagName($tag['tag_name']) ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <ul class="list-social-1 list-cm">
                                    <li>
                                        <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
                                        . 'app_id=' . getenv('APP_ID_TRACKER')
                                        . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_OBJECT_CHARACTER
                                        . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
                                        . '&object_id=' . $value['data'][0]['id']
                                        . '&cat_id=' . $value['data'][0]['term_primary']
                                        . '&user_agent=' . userAgent()
                                        . '&ip=' . ip()
                                        . '&app_url=' . ''
                                        ?>"></iframe>
                                    </li>
                                    <li>
                                        <span class="icon">&#61704</span>
                                    </li>
                                    <li class="outer-share">
                                        <i class="icon icon-share" aria-hidden="true"></i>
                                        <div class="block-share">
                                            <h5>Chia sẻ trên</h5>
                                            <a target="_blank" class="facebook"
                                               href="http://www.facebook.com/sharer.php?u=<?= $_SERVER['FRONT_SITE_PATH'] . getLink($value['data'][0]['object_url']) ?>?>&amp;title=<?= Html::encode($value['data'][0]['object_title']) ?>"
                                               onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;"
                                               rel="nofollow" title="<?= $value['data'][0]['object_title'] ?>"><i
                                                        class="fa fa-facebook-official" aria-hidden="true"></i> Facebook</a>
                                            <a target="_blank" class="facebookmes" href="http://m.me/tuoitrecuoi"
                                               title=""><i class="icon-messenger"></i> Facebook messenger</a>
                                        </div>
                                    </li>
                                </ul>
                                <input type="hidden" name="hidKeyListCmSortLike" value="<?=getKeyListCmSortLike($value['data'][0]['id'])?>">
                                <?php echo $this->render('block_comment', ['detail' => $value['data'][0]]) ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php else: ?>
                <div class="list-media-1">
                    <div class="row">
                        <?php if (!empty($value)): ?>
                            <?php foreach ($value as $item): ?>
                            <?php if (!empty($item)) : ?>
                                <div class="col-sm-3">
                                    <article class="art-video-top">
                                        <a class="thumb" href="<?= getLink($item['object_url']) ?>"
                                           title="<?= $item['object_title'] ?>">
                                            <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '234', $item) : getImgDefaultTtc() ?>"
                                                alt='<?= $item['object_title'] ?>'
                                            >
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
                                        <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                                    data-comment="<?= $item['id'] ?>"
                                                    href="<?= getLink($item['object_url']) ?>"><?= $item['object_title'] ?></a>
                                        </h4>
                                    </article>
                                </div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
