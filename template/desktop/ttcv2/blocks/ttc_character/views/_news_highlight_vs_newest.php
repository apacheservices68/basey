<?php
/**
 * Created by PhpStorm.
 * User: Loi Nguyen
 * Date: 09/12/2019
 * Time: 13:52
 */

use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use yii\helpers\Html;
use template\constants\ttc\TtcConstants;

$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$pslug = !empty(q()->get('pslug')) ? q()->get('pslug') : '';

$character_id = !empty($data[0]['character']['id']) ? $data[0]['character']['id'] : 0;
if (empty($character_id)) {
    $character_id = !empty($data[0]['character'][0]['id']) ? $data[0]['character'][0]['id'] : 0;
}
$character = z()->dbHelper->getCharacterById($character_id);
$avatar = !empty($character['character_avatar_path']) ? TtcHelpers::AvatarCdn($character['character_avatar_path'],"130") : '';
$count_like_char = !empty($character['id']) ? TtcHelpers::getCountLikeChars([$character['id']], getenv('TTC_APP_ID')) : [];
$likeOfchar = !empty($character['id']) ? $count_like_char[$character['id']] : 0;
$char_url = !empty($character['character_slug']) ? renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html' : '';

$cat = env('ANALYSIS_CCHARACTERPAGE');
$id = $cat . q()->get('id');
$size_post = !empty($size) ? $size : 0;
echo $imageTracker = echoImageTracker($cat, $id);
?>
<style>
    .outer-bar-fck .tool-bar li a{
        height: 25px;
        line-height: 25px;
        margin-top: 5px;
    }
</style>
    <div class="d-flex">
        <div class="block-left">
            <div class="box-tacgia" style="margin-bottom: 0px!important;">
                <img src="<?= $avatar ?>" alt="">
                <h3><?=$character['character_name']?></h3>
                <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
                . 'app_id=' . getenv('APP_ID_TRACKER')
                . '&layout=' . TtcConstants::LAYOUT_TTC_CHARACTER_SUBSCRIBE_NOT_USER_V2
                . '&cat_id=' . getenv('TTC_TERM_BIEM_HOA')
                . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
                . '&character_id=' . $id
                . '&user_agent=' . userAgent()
                . '&ip=' . ip()
                . '&app_url=' . ''
                ?>" style="width: 150px; border: 0; height: 80px"></iframe>
                <!--            <a class="btn-yeuthich" href="#" title=""><i class="icon-heart-s-w"></i> Yêu thích</a>-->
            </div>
            <div class="box-left" id="ad160x600">
                <img src="img/qc-3.jpg" alt="">
            </div>
        </div>
        <section class="content-s">
            <div class="outer-bar outer-bar-fck outer-bar-fck-style">
                <ul class="bar d-flex">
                    <li class="bar-love">
                        <a href="#" title=""><i class="icon icon-love-d"></i><?= $likeOfchar ?></a>
                    </li>
                    <li class="bar-write"><a href="#" title=""><i
                                    class="icon icon-write"></i><?= $size_post ?> bài viết</a>
                    </li>
                </ul>
                <ul class="tool-bar">
                    <li class="dropdown dropdown-share">
                        <a class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                           href="javascript:void(0)" title=""><i class="icon icon-share"></i> Chia sẻ</a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink">
                            <ul class="list-share-1">
                                <li><a class="list-share-facebook"
                                       href="http://www.facebook.com/sharer.php?u=<?= getenv('FRONTEND_URL').$char_url ?>&amp;title=<?= Html::encode(!empty($character['character_name']) ? $character['character_name'] : '') ?>"
                                       onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;">Chia
                                        sẻ Facebook</a></li>
                                <li><a class="list-share-messenger" href="http://m.me/tuoitrecuoi">Gửi messenger
                                        Facebook</a></li>
                                <li><a class="list-share-twitter" href="https://twitter.com/intent/tweet?text=<?=!empty($character['character_name']) ? $character['character_name'] : ''?> <?=getenv('FRONTEND_URL').$char_url?>">Chia sẻ twitter</a></li>
                                <li><a class="list-share-link" href="javascript:void(0)" link-copy="<?= getenv('FRONTEND_URL').$char_url ?>">Sao
                                        chép link</a></li>
                                <input type="hidden" id="copy_link"/>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
            <?php if (!empty($data)) : ?>
            <section class="section-img">
                <input type="text" id="cat-biemhoa" hidden aria-label="">
                <?php foreach ($data as $key => $val) : ?>
                    <?php
                    $detail =z()->dbHelper->getDetailByMappingId($val['mapping_id']);
                    if (!empty($detail)) {
                        $thumb = !empty($detail['object_thumbnail']) ? echoImageRatio($detail['object_thumbnail'], '605') : getImgDefaultTtc();
                        $timeAgo = time_elapsed_string_vi(date('Y-m-d H:i:s', $detail['object_date']));
                        $detail_idx = !empty($detail['mapping_id']) ? $detail['mapping_id'] : $detail['id'];
                        $listChild = !empty($detail['child_objects']) ? $detail['child_objects'] : [];
                        $url = !empty($detail) ? $detail['object_url'] : '';
                        $title =!empty($detail['title']) ? $detail['title'] : '';
                        ?>
                        <article class="art-4 mb-4" data-comment="<?=getKeyListCmNewest($detail_idx) ?>">
                            <div class="box-shadow">
                                <div class="author_1">
                                    <a class="img-author" href="<?= $char_url ?>">
                                        <img src="<?= $avatar ?>" alt=""><strong><?= !empty($character['character_name']) ? $character['character_name'] : '' ?></strong></a>
                                    <a><?=$timeAgo?></a>
                                </div>
                                <h3><a href="<?= getlink($url) ?>"
                                       title="<?= $title ?>"><?= $title ?></a></h3>
                                <div class="outer-thumb">
                                    <?php if(!empty($listChild)) :
                                        if (count($listChild)): ?>
                                        <div class="art__thumb-3">
                                            <?php foreach ($listChild as $index => $image): ?>
                                                <?php
                                                $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '1200') : getImgDefaultTtc();
                                                $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
                                                $title = !empty($image['object_title']) ? $image['object_title'] : "";
                                                $detail_id = !empty($image['mapping_id']) ? $image['mapping_id'] : $image['id'];
                                                ?>
                                                <?php if ($index == 2): ?>
                                                    <figure data-childComment="<?= getKeyListCmNewest($detail_id) ?>"
                                                            class="art__thumb-item" data-target="#commentModal<?=$detail_idx?>"
                                                            data-toggle="modal" data-index="<?= $index?>">
                                                        <img src="<?= $thumb ?>" alt="<?= $title ?>"
                                                             style="background: url(<?= $src ?>) center center no-repeat; background-size: cover;">
                                                        <?php if (count($listChild) - ($index + 1) > 0): ?>
                                                            <span>+<?= count($listChild) - ($index + 1) ?></span>
                                                        <?php endif; ?>
                                                    </figure>
                                                    <?php break; ?>
                                                <?php else: ?>
                                                    <figure data-childComment="<?= getKeyListCmNewest($detail_id) ?>"
                                                            class="art__thumb-item" data-target="#commentModal<?=$detail_idx?>"
                                                            data-toggle="modal" data-index="<?= $index ?>">
                                                        <img src="<?= $thumb ?>" alt="<?= $title ?>"
                                                             style="background: url(<?= $src ?>) center center no-repeat; background-size: cover;">
                                                    </figure>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                        <?= $this->render('popup_comment', ['data' => $listChild,'id'=>$detail_idx]) ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php if (!empty($detail['is_child_object'])) : ?>
                                            <?php $thumb= !empty($detail['resources']['images'][0]['resource_url']) ? echoImageRatio($detail['resources']['images'][0]['resource_url'], '605') : getImgDefaultTtc(); ?>
                                            <a href="<?= getlink($detail['object_url']) ?>">
                                                <img class="figer" src="<?= $thumb ?>"
                                                     alt="<?= !empty($detail['object_title']) ? $detail['object_title'] : '' ?>">
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= getlink($detail['object_url']) ?>">
                                                <img class="figer" src="<?= $thumb ?>"
                                                     alt="<?= !empty($detail['object_title']) ? $detail['object_title'] : '' ?>">
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <span class="caption"><?= $detail['object_excerpt'] ?></span>
                                </div>
                                <section class="comment-container">
                                    <div class="detail-comment" style="padding-top: 10px;">
                                        <ul class="wrapper-comment">
                                        </ul>
                                    </div>
                                </section>
                            </div>
                        </article>
                    <?php } ?>
                <?php endforeach; ?>
                <?php endif; ?>
                <input type="hidden" class="add_html" value="">
                <?php if ($hasNextPage === true) : ?>
                    <div class="loading-1" style="display: none">
                        <img style="width: 100%" class="loading"
                             src="<?= getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/img/loading-3.png'; ?>"
                             alt="">
                    </div>
                    <div class="outer-btn text-center mt-3">
                        <a class="button btn-more" title="Xem thêm">Xem thêm</a>
                    </div>
                    <input type="hidden" class="page_number2" value="1">
                <?php endif; ?>
            </section>
        </section>
    </div>
<?php
$js = <<<JS
 $('.btn-more').click(()=>{
          CallAJaxLoadmoreCharacter('.page_number2','.add_html','.loading-1','$slug','$blockId','$blockName','$pslug','','.btn-more')
    })
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>