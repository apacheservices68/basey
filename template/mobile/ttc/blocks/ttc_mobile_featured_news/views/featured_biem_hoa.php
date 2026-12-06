<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 27/03/2019
 * Time: 10:45
 */
use template\mobile\ttc\blocks\ttc_mobile_featured_news\Constants;
use template\constants\ttc\TtcConstants;
?>
<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
?>
<div class="container">
    <div class="title title-bottom borderb-0">
        <h1>
            <i class="icon icon-caricature"></i>
            <a href="/biem-hoa" title=" Biếm Họa"> Biếm Họa</a>
        </h1>
    </div>
<?php if (!empty($list[Constants::LIST_PRIOR][0])): ?>
    <article class="art-feature">
        <a href="<?= getLink($list[Constants::LIST_PRIOR][0]['object_url']) ?>"
           title="<?= $list[Constants::LIST_PRIOR][0]['object_title']?>" class="thumbs">
            <img src="<?= !empty($list[Constants::LIST_PRIOR][0]['object_thumbnail'])
                ? echoImageRatio($list[Constants::LIST_PRIOR][0]['object_thumbnail'], '475')
                : getImgDefaultTtc()?>" class="lazy"
                alt='<?= $list[Constants::LIST_PRIOR][0]['object_title']?>'
            />
        </a>
        <span class="timeset" data-time="<?=$list[Constants::LIST_PRIOR][0]['object_date']?>"></span>
        <h2 class="hasComment" data-linkgetcount="<?=getKeyCountCm($list[Constants::LIST_PRIOR][0]['id'])?>">
            <a data-comment="<?=$list[Constants::LIST_PRIOR][0]["id"]?>"
               href="<?=getLink($list[Constants::LIST_PRIOR][0]["object_url"])?>"
               title="<?=$list[Constants::LIST_PRIOR][0]["object_title"]?>">​<?=$list[Constants::LIST_PRIOR][0]["object_title"]?>
            </a>
        </h2>
        <?php if (!empty($list[Constants::LIST_PRIOR][0]['character_detail'])): ?>
        <div class="author-layer-1 author-layer-2">
            <a href="<?= getLink($list[Constants::LIST_PRIOR][0]['character_detail']['character_url'])?>" title="<?= $list[Constants::LIST_PRIOR][0]['character_detail']['character_name']?>">
                <?php
                $avarta = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $list[Constants::LIST_PRIOR][0]['character_detail']['character_avatar_url']);
                ?>
                <img src="<?= !empty($list[Constants::LIST_PRIOR][0]['character_detail']['character_avatar_url'])
                    ? $avarta
                    : getImgDefaultTtc()?>" />
                <span>
                  <strong><?= $list[Constants::LIST_PRIOR][0]['character_detail']['character_name']?></strong>
                   <?=$list[Constants::LIST_PRIOR][0]['like_character']?> yêu thích
                </span>
            </a>
        </div>
        <?php endif;?>
    </article>
    <span class="border-m border-style"></span>
<?php endif; ?>
<?php if (!empty($list[Constants::LIST_NEWEST])) : ?>
    <?php foreach ($list[Constants::LIST_NEWEST] as $key => $item) : ?>
        <?php if ($key > 0) : ?>
            <span class="border-m border-style"></span>
        <?php endif; ?>
        <article class="art-feature">
            <a href="<?= getLink($item['object_url']) ?>"
               title="<?= $item['object_title']?>" class="thumbs">
                <img src="<?= !empty($item['object_thumbnail'])
                    ? echoImageRatio($item['object_thumbnail'], '475')
                    : getImgDefaultTtc()?>" class="lazy"
                    alt='<?= $item['object_title']?>'
                />
            </a>
            <span class="timeset" data-time="<?=$item['object_date']?>"></span>
            <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                <a data-comment="<?=$item['id']?>" href="<?=getLink($item["object_url"])?>" title="<?=$item["object_title"]?>">
                    <?=$item["object_title"]?>
                </a>
            </h3>
            <?php if (!empty($item['character_detail'])) :?>
                <div class="author-layer-1 author-layer-2">
                    <a href="<?= $item['character_detail']['character_url']?>" title="<?= $item['character_detail']['character_name']?>">
                        <?php
                        $avarta = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $item['character_detail']['character_avatar_url']);
                        ?>
                        <img src="<?= !empty($item['character_detail']['character_avatar_url'])
                            ? $avarta
                            : getImgDefaultTtc()?>" />
                        <span>
                  <strong><?= $item['character_detail']['character_name']?></strong>
                  <?=$item['like_character']?> yêu thích
                </span>
                    </a>
                </div>
            <?php endif;?>
        </article>
        <?php if ($key == 2):?>
            <div class="ads-gray"  style="margin:0 -15px">
                <!--    <img src="https://i.imgur.com/m2QZSTs.jpg">-->
                <zone id="k1hb8i2p"></zone>
                <script> arfAsync.push("k1hb8i2p");</script>
            </div>
        <?php endif;?>
    <?php endforeach;?>
    <?php if ($hasNextPage === true) : ?>
        <div class="tool-bar loadmore-category" style="padding-bottom: 10px">
            <button type="button" class="btn-readmore-1" style="width: 100%;"
                    onclick="loadMoreAjax(
                            '<?=$slug?>', '<?= $tslug?>', '<?=$blockId?>', '<?=$blockName?>', '<?=$token?>', '', '', '.tool-bar', 'button.btn-readmore-1', 'before', '#page_number', '#loading', true
                            )" > Xem thêm
                <i aria-hidden="true" class="fa fa-angle-down"></i>
            </button>
            <span id="loading" style="display: none;">Loading ...</span>
            <!--default page when page load success is one-->
            <input type="hidden" id="page_number" value="1">
            <!--<button type="button" class="btn-date">Form time to time <i aria-hidden="true" class="fa fa-angle-down"></i></button>-->
        </div>
    <?php endif;?>
<?php endif; ?>
</div>