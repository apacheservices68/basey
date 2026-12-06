<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 10:34
 */
use template\mobile\ttc\blocks\ttc_mobile_character\Constants;
use template\constants\ttc\TtcConstants;
?>
<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$pslug = !empty(q()->get('pslug')) ? q()->get('pslug') : '';
?>

<?php if (!empty($data['list'])) : ?>
    <?php foreach ($data['list'] as $key => $val) :?>
        <?php if ($key == Constants::PRIMARY_LIST) : ?>
            <?php if (!empty($val[0])): ?>
                <h4 class="title-nb"><?= t('frontend', 'Bài Viết Nổi Bật')?></h4>
                <article class="art-feature">
                    <a href="<?= getLink($val[0]['object_url']) ?>"
                       title="<?= $val[0]['object_title']?>" class="thumbs">
                        <img src="<?= !empty($val[0]['object_thumbnail'])
                            ? echoImageRatio($val[0]['object_thumbnail'], '475')
                            : getImgDefaultTtc()?>" class="lazy" />
                    </a>
                    <?php if (!empty($val[0]['character_detail'])) :?>
                        <div class="author-layer-1">
                            <a href="<?= $val[0]['character_detail']['character_url']?>"
                               title="<?= $val[0]['character_detail']['character_name']?>">
                                <?php
                                $avatar = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $val[0]['character_detail']['character_avatar_url']);
                                ?>
                                <img src="<?= !empty($val[0]['character_detail']['character_avatar_url'])
                                    ? $avatar
                                    : getImgDefaultTtc()?>" />
                                <span data-time="<?=$val[0]['object_date']?>">
                                    <strong><?= $val[0]['character_detail']['character_name']?></strong>
                                </span>
                            </a>
                        </div>
                    <?php endif;?>
                    <h1 class="mt-10 hasComment">
                        <a data-comment="<?=$val[0]['id']?>" href="<?=getLink($val[0]["object_url"])?>" title="<?=$val[0]["object_title"]?>">
                            <?=$val[0]["object_title"]?>
                        </a>
                    </h1>
                </article>
                <span class="border-m border-style"></span>
            <?php endif;?>
        <?php else :?>
            <h4 class="title-nb" style="margin-top: 15px"><?= t('frontend', 'Bài Viết Mới Nhất')?></h4>
            <?php if (!empty($val)) : ?>
                <?php foreach ($val as $k => $item) : ?>
                    <?php if ($k > 0) : ?>
                        <span class="border-m border-style"></span>
                    <?php endif; ?>
                    <article class="art-feature">
                        <a href="<?= getLink($item['object_url']) ?>"
                           title="<?= $item['object_title']?>" class="thumbs">
                            <img src="<?= !empty($item['object_thumbnail'])
                                ? echoImageRatio($item['object_thumbnail'], '475')
                                : getImgDefaultTtc()?>" class="lazy" />
                        </a>
                        <?php if (!empty($item['character_detail'])) :?>
                            <div class="author-layer-1">
                                <a href="<?= $item['character_detail']['character_url']?>"
                                   title="<?= $item['character_detail']['character_name']?>">
                                    <?php
                                    $avarta = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $item['character_detail']['character_avatar_url']);
                                    ?>
                                    <img src="<?= !empty($item['character_detail']['character_avatar_url'])
                                        ? $avarta
                                        : getImgDefaultTtc()?>" />
                                    <span data-time="<?=$item['object_date']?>">
                                        <strong><?= $item['character_detail']['character_name']?></strong>
                                    </span>
                                </a>
                            </div>
                        <?php endif;?>
                        <h1 class="mt-10 hasComment">
                            <a data-comment="<?=$item['id']?>" href="<?=getLink($item["object_url"])?>" title="<?=$item["object_title"]?>">
                                <?=$item["object_title"]?>
                            </a>
                        </h1>
                    </article>
                <?php endforeach;?>
            <?php endif;?>
        <?php endif;?>
    <?php endforeach;?>
    <?php if ($hasNextPage === true) : ?>
        <div class="tool-bar loadmore-category" style="padding-bottom: 10px">
            <button type="button" class="btn-readmore-1" style="width: 100%;"
                    onclick="loadMoreProfileAjax(
                            '<?=$slug?>', '<?= $pslug?>', '<?=$blockId?>', '<?=$blockName?>', '<?=$token?>', '', '', '.tool-bar', 'button.btn-readmore-1', 'before'
                            )" > Xem thêm
                <i aria-hidden="true" class="fa fa-angle-down"></i>
            </button>
            <span id="loading" style="display: none;">Loading ...</span>
            <!--default page when page load success is one-->
            <input type="hidden" id="page_number" value="1">
            <!--<button type="button" class="btn-date">Form time to time <i aria-hidden="true" class="fa fa-angle-down"></i></button>-->
        </div>
    <?php endif;?>
<?php endif;?>
