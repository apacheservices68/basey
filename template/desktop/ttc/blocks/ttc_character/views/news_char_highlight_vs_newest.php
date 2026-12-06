<?php
/**
 * @author quocdaijr
 * @time 17:40, 21/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use template\desktop\ttc\blocks\ttc_character\Constants;
use template\desktop\ttc\assets\TtcDesktopAssets;
?>
<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$pslug = !empty(q()->get('pslug')) ? q()->get('pslug') : '';
$bundle = TtcDesktopAssets::register($this);
array_push($bundle->js, 'js/lib-cm.js');
array_push($bundle->js, 'js/cm-profile.js');
?>
<?php if (!empty($data['list'])): ?>
<style>
    .text-title-2{
        color: #333;
    }
</style>
    <div class="block-news">
        <?php foreach ($data['list'] as $key => $val): ?>
            <?php if (!empty($val)): ?>
                <?php if ($key == Constants::PRIMARY_LIST): ?>
                    <div class="list-tin">
                        <h4>Bài viết nổi bật</h4>
                        <article class="art-news"
                                 data-title="<?= b6e($val[0]['object_title'])?>"
                                 data-oid="<?= $val[0]['id']?>"
                                 data-comment="<?=getKeyListCmByType($val[0]['id'],\common\components\constants\comments\ConstantComments::TYPE_LIST_CM_BIEMHOA)?>"
                                 data-termid="<?= $val[0]['term_primary']?>"
                                 data-ourl="<?=getLink($val[0]["object_url"])?>">
                            <header>
                                <a href="<?= getLink($data['character']['character_url'])?>" title="<?= $data['character']['character_name']?>">
                                    <?php
                                    $avatar = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN') . '/ttc$2', $data['character']['character_avatar_url']);
                                    ?>
                                    <img src="<?= !empty($data['character']['character_avatar_url']) ? $avatar : getImgDefaultTtc(); ?>" alt="<?= $data['character']['character_name']?>">
                                    <span><strong><?= $data['character']['character_name']?></strong>&nbsp;</span>
                                </a>
                                <a class="btn-time" data-time="<?=$val[0]['object_date']?>" id="btn-time1" hidtime1="<?=$val[0]['object_date']?>" href="<?= getLink($val[0]['object_url']) ?>" title=""></a>
                            </header>
                            <section>
                                <a href="<?= getLink($val[0]['object_url']) ?>" class="text-title-2"><p><?= $val[0]['object_title']?></p></a>
                                <a href="<?= getLink($val[0]['object_url']) ?>" class="text-title-2">
                                    <div class="outer-img">
                                        <img src="<?= !empty($val[0]['object_thumbnail']) ? echoImageRatio($val[0]['object_thumbnail'],'471', $val[0]) : getImgDefaultTtc()?>" alt="">
                                    </div>
                                </a>
                                <ul class="list-social-1 list-cm">
                                    <li>
                                    <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
                                    . 'app_id=' . getenv('APP_ID_TRACKER')
                                    . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_OBJECT_CHARACTER
                                    . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
                                    . '&object_id=' . $val[0]['id']
                                    . '&cat_id=' .$val[0]['term_primary']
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
                                            <a class="facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?= getLink($val[0]['object_url'])?>&amp;display=popup&amp;ref=plugin" title=""><i class="fa fa-facebook-official" aria-hidden="true"></i> Facebook</a>
                                            <a class="facebookmes" href="http://m.me/tuoitrecuoi" title=""><i class="icon-messenger"></i> Facebook messenger</a>
                                        </div>
                                    </li>
                                </ul>
                                <?php echo $this->render('block_comment', ['detail' => $val[0]]) ?>
                            </section>
                        </article>
                    </div>
                <?php else: ?>
                    <?php if (!empty($val)): ?>
                        <div class="list-tin list-news-newest">
                            <h4>Bài mới nhất</h4>
                        <?php foreach ($val as $k =>$item): ?>
                            <article class="art-news"
                                     data-title="<?= b6e($item['object_title'])?>"
                                     data-oid="<?= $item['id']?>"
                                     data-comment="<?=getKeyListCmByType($item['id'],\common\components\constants\comments\ConstantComments::TYPE_LIST_CM_BIEMHOA)?>"
                                     data-termid="<?= $item['term_primary']?>"
                                     data-ourl="<?=getLink($item["object_url"])?>" style="margin-bottom: 10px">
                                <header>
                                    <a href="<?= getLink($data['character']['character_url'])?>" title="<?= $data['character']['character_name']?>">
                                        <?php
                                        $avatar = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN') . '/ttc$2', $data['character']['character_avatar_url']);
                                        ?>
                                        <img src="<?= !empty($data['character']['character_avatar_url']) ? $avatar : getImgDefaultTtc(); ?>" alt="<?= $data['character']['character_name']?>">
                                        <span><strong><?= $data['character']['character_name']?></strong>&nbsp;</span>
                                    </a>
                                    <a class="btn-time" data-time="<?=$item['object_date']?> " id="btn-time2" hidtime2="<?=$item['object_date']?>" href="<?= getLink( $item['object_url']) ?>" title=""></a>
                                </header>
                                <section>
                                    <a href="<?= getLink( $item['object_url']) ?>" class="text-title-2"><p><?= $item['object_title']?></p></a>
                                    <a href="<?= getLink($item['object_url']) ?>" class="text-title-2">
                                    <div class="outer-img">
                                        <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'471', $item) : getImgDefaultTtc()?>" alt="">
                                    </div>
                                    </a>
                                    <ul class="list-social-1 list-cm">
                                        <li>
                                        <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
                                        . 'app_id=' . getenv('APP_ID_TRACKER')
                                        . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_OBJECT_CHARACTER
                                        . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
                                        . '&object_id=' . $item['id']
                                        . '&cat_id=' .$item['term_primary']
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
                                                <a class="facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?= getLink($item['object_url'])?>&amp;display=popup&amp;ref=plugin" title=""><i class="fa fa-facebook-official" aria-hidden="true"></i> Facebook</a>
                                                <a class="facebookmes" href="http://m.me/tuoitrecuoi" title=""><i class="icon-messenger"></i> Facebook messenger</a>
                                            </div>
                                        </li>
                                    </ul>
                                    <?php echo $this->render('block_comment', ['detail' => $item]) ?>
                                </section>
                            </article>
                        <?php endforeach;?>
                        <?php if ($hasNextPage === true) : ?>
                            <a href="javascript:;"
                               data-slug="<?=$slug?>" data-pslug="<?=$pslug?>"
                               data-blockid="<?=$blockId?>" data-token="<?=$token?>"
                               data-blockname="<?=$blockName?>" data-page="2"
                               class="viewmore-1">
                                <i class="fa fa-angle-double-down" aria-hidden="true"></i>
                            </a>
                        <?php endif;?>
                        </div>
                    <?php endif;?>
                <?php endif;?>
            <?php endif;?>
        <?php endforeach;?>
    </div>
<?php endif;?>
