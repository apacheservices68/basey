<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 26/03/2019
 * Time: 15:31
 */
?>
<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
?>

<?php if (!empty($list)) : ?>
<div class="container">
    <div class="title-border">
        <h2><a title="">Mới nhất</a>
        </h2>
    </div>
    <?php foreach ($list as $key => $item) : ?>
        <?php if ($key > 0) : ?>
            <span class="border-m border-style"></span>
        <?php endif; ?>
        <article class="art-feature">
            <a href="<?= getLink($item['object_url']) ?>"
               title="<?= $item['object_title']?>" class="thumbs">
                <img src="<?= !empty($item['object_thumbnail'])
                    ? echoImageRatio($item['object_thumbnail'], '475')
                    : getImgDefaultTtc()?>" class="lazy"
                    alt='<?= $item['object_title'] ?>'
                />
            </a>
            <?php if (!empty($item['character_detail'])) :?>
                <div class="author-layer-1">
                    <a href="<?= $item['character_detail']['character_url']?>"
                       title="<?= $item['character_detail']['character_name']?>">
                        <?php
                        $avatar = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2',$item['character_detail']['character_avatar_url']);
                        ?>
                        <img src="<?= !empty($item['character_detail']['character_avatar_url'])
                            ? $avatar
                            : getImgDefaultTtc()?>"
                            alt=''
                        />
                        <span data-time="<?=$item['object_date']?>">
                            <strong><?= $item['character_detail']['character_name']?></strong>
                        </span>
                    </a>
                </div>
            <?php endif;?>
            <h3 class="mt-10 hasComment">
                <a data-comment="<?=$item['id']?>" href="<?=getLink($item["object_url"])?>" title="<?=$item["object_title"]?>">
                    <?=$item["object_title"]?>
                </a>
            </h3>
        </article>
    <?php endforeach;?>
    <?php if ($hasNextPage === true) : ?>
        <div class="tool-bar loadmore-category" style="padding-bottom: 10px">
            <button type="button" class="btn-readmore-1" style="width: 100%;"
                    onclick="loadMoreAjax(
                            '<?=$slug?>', '<?= $tslug?>',
                            '<?=$blockId?>', '<?=$blockName?>',
                            '<?=$token?>', '', '', '.tool-bar',
                            'button.btn-readmore', 'before',
                            '#page_number', '#loading', true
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
</div>
