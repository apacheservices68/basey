<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 10:31
 */
?>
<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$pslug = !empty(q()->get('pslug')) ? q()->get('pslug') : '';
?>
<?php if (!empty($data['list'])): ?>
    <h4 class="title-nb"><?= t('frontend', 'Bài Viết Mới Nhất')?></h4>
    <?php foreach ($data['list'] as $key => $item) :?>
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
        <span class="border-m border-style"></span>
    <?php endforeach;?>
    <?php if ($hasNextPage === true) : ?>
        <div class="tool-bar loadmore-category" style="padding-bottom: 10px">
            <button type="button" class="btn-readmore-1" style="width: 100%;"
                    onclick="loadMoreProfileAjax(
                            '<?=$slug?>', '<?= $pslug?>', '<?=$blockId?>', '<?=$blockName?>', '<?=$token?>', '', '', '.tool-bar', 'button.btn-readmore', 'before'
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
