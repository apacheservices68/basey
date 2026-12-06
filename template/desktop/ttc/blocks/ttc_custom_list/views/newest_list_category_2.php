<?php
/**
 * @author quocdaijr
 * @time 10:09, 19/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\desktop\ttc\assets\TtcDesktopAssets;

?>
<?php
$slug = $this->context->page['slug'];
//print_r($slug);exit();
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$bundle = TtcDesktopAssets::register($this);
array_push($bundle->js, 'js/lib-cm.js');
array_push($bundle->js, 'js/cm-profile.js');
?>
<?php if (!empty($list)): ?>
    <style>
        .text-title-2 {
            color: #333;
        }
    </style>
    <div class="block-news">
        <!---------------------------Page NEWS LIST BIẾM HỌA-------------------------->
        <?php foreach ($list as $key => $item): ?>
            <article class="art-news"
                     data-title="<?= b6e($item['object_title']) ?>"
                     data-oid="<?= $item['id'] ?>"
                     data-comment="<?=getKeyListCmByType($item['id'],\common\components\constants\comments\ConstantComments::TYPE_LIST_CM_BIEMHOA)?>"
                     data-termid="<?= $item['term_primary'] ?>"
                     data-ourl="<?= getLink($item["object_url"]) ?>" style="margin-bottom: 10px">
                <header>
                    <?php if (!empty($item['character_detail'])): ?>
                        <a href="<?= $item['character_detail']['character_url'] ?>"
                           title="<?= $item['character_detail']['character_name'] ?>">
                            <?php $avatar = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN') . '/ttc$2', $item['character_detail']['character_avatar_url']); ?>
                            <img src="<?= !empty($item['character_detail']['character_avatar_url']) ? $avatar : getImgDefaultTtc() ?>"
                                 alt="">
                            <span><strong><?= $item['character_detail']['character_name'] ?></strong>&nbsp;</span>
                        </a>
                        <a class="btn-time" hidtime="<?= $item['object_date'] ?>"
                           href="<?= getLink($item['object_url']) ?>"
                           title="" data-time="<?=$item['object_date']?>"></a>
                    <?php endif; ?>
                </header>
                <section>
                    <a href="<?= getLink($item['object_url']) ?>" class="text-title-2">
                        <p><?= $item['object_title'] ?></p></a>
                    <a href="<?= getLink($item['object_url']) ?>">
                        <div class="outer-img">
                            <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '471', $item) : getImgDefaultTtc() ?>"
                                 alt='<?= $item['object_title'] ?>'>
                        </div>
                    </a>
                    <ul class="list-social-1 list-cm">
                        <li>
                            <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
                            . 'app_id=' . getenv('APP_ID_TRACKER')
                            . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_OBJECT_CHARACTER
                            . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
                            . '&object_id=' . $item['id']
                            . '&cat_id=' . $item['term_primary']
                            . '&user_agent=' . userAgent()
                            . '&ip=' . ip()
                            . '&app_url=' . ''
                            ?>"></iframe>
                        </li>
                        <li>
                            <span class="icon" id="icon-comment-b">&#61704</span>
                        </li>
                        <li class="outer-share">
                            <i class="icon icon-share" aria-hidden="true"></i> 0
                            <div class="block-share">
                                <h5>Chia sẻ trên</h5>
                                <a class="facebook"
                                   href="https://www.facebook.com/sharer/sharer.php?u=<?= $item['object_url'] ?>&amp;display=popup&amp;ref=plugin"
                                   title=""><i class="fa fa-facebook-official" aria-hidden="true"></i> Facebook</a>
                                <a class="facebookmes" href="http://m.me/tuoitrecuoi" title=""><i
                                            class="icon-messenger"></i> Facebook messenger</a>
                            </div>
                        </li>
                    </ul>
                    <?php echo $this->render('block_comment', ['detail' => $item]) ?>
                </section>
            </article>
        <?php endforeach; ?>
        <?php if ($hasNextPage === true) : ?>
            <a href="javascript:;"
               data-slug="<?= $slug ?>" data-tslug="<?= $tslug ?>"
               data-blockid="<?= $blockId ?>" data-token="<?= $token ?>"
               data-blockname="<?= $blockName ?>" data-page="2"
               class="viewmore-1">
                <i class="fa fa-angle-double-down" aria-hidden="true"></i>
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>
