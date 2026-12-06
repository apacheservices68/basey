<?php
/**
 * @author quocdaijr
 * @time 16:50, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php
use template\components\ttc\TtcHelpers;
use template\mobile\ttc\blocks\ttc_mobile_custom_list\Constants;
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$termName = !empty($list['term']['name']) ? ((strcasecmp(trim(getNameTerm($list['term']['name'])), 'Tin Tức') != 0) ? getNameTerm($list['term']['name']) : 'Tin ...Tức Cười') : '';
$termLink = !empty($list['term']['slug']) ? TtcHelpers::getLinkTermBySlug($list['term']['slug']) : '';
$termId = !empty($list['term']['id']) ? $list['term']['id'] : '';
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
?>

<div class="hightlight">
    <div class="container">
        <div class="title title-bottom">
            <h1>
                <?= TtcHelpers::getIconById($termId);?>
                <a title="<?= $termName?>" class="collapsed" data-toggle="collapse" href="#collapseMenu" role="button" aria-expanded="false" aria-controls="collapseMenu">
                    <?= $termName?>
                </a>
            </h1>
        </div>
        <?php if (!empty($list['data'])) : ?>
            <?php if (!empty($list['data'][Constants::LIST_NEWEST])) : ?>
                <?php foreach ($list['data'][Constants::LIST_NEWEST] as $key => $item) : ?>
                    <?php if ($key > 0) : ?>
                        <span class="border-m border-style"></span>
                    <?php endif; ?>
                    <article class="art-feature">
                        <?php
                        $Term = TtcHelpers::printTermObj($item['term_primary']);
                        ?>
                        <a class="link-cat" href="<?=$Term['slug']?>" style=""><?= $Term['name']?> - <span class="day" data-time="<?=$item['object_date']?>"></span></a>
                        <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                            <a data-comment="<?=$item['id']?>"
                               href="<?=getLink($item["object_url"])?>"
                               title="<?=$item["object_title"]?>">
                                <?=$item["object_title"]?>
                            </a>
                        </h3>
                        <a href="<?= getLink($item['object_url']) ?>"
                           title="<?= $item['object_title']?>" class="thumbs">
                            <img src="<?= !empty($item['object_thumbnail'])
                                ? echoImageRatio($item['object_thumbnail'], '475')
                                : getImgDefaultTtc()?>" class="lazy"
                                alt='<?= $item['object_title'] ?>'
                            />
                            <?php if($item['term_primary']== getenv('TTC_TERM_VIDEO')) : ?>
                            <i class="icon icon-video-s"></i>
                            <?php endif;?>
                        </a>
                        <?php if (!empty($item['tags'])): ?>
                        <section class="bread-crumbs bread-tag bread-tag-1 swiper-menu">
                            <div class="bread-slide swiper-wrapper">
                                <?php foreach ($item['tags'] as $k => $v) : ?>
                                    <div class="swiper-slide"><a href="<?=TtcHelpers::printTagLink($v['tag_slug'],$v['id'])?>" title="<?=TtcHelpers::printTagName($v['tag_name'])?>"><?=TtcHelpers::printTagName($v['tag_name'])?></a></div>
                                <?php endforeach;?>
                            </div>
                        </section>
                        <?php endif; ?>
                    </article>
                    <?php if ($key == 2):?>
                        <div class="ads-gray"  style="margin:0 -15px">
                            <!--    <img src="https://i.imgur.com/m2QZSTs.jpg">-->
                            <zone id="k1hb8i2p"></zone>
                            <script> arfAsync.push("k1hb8i2p");</script>
                        </div>
                    <?php endif;?>
                <?php endforeach;?>
            <?php endif; ?>
            <?php if ($hasNextPage == true) : ?>
                <div class="tool-bar loadmore-category" style="padding-bottom: 10px">
                    <button type="button" class="btn-readmore-1" style="width: 100%;"
                            onclick="loadMoreAjax(
                                    '<?=$slug?>', '<?= $tslug?>',
                                    '<?=$blockId?>', '<?=$blockName?>',
                                    '<?=$token?>', '', '', '.loadmore-category',
                                    'button.btn-readmore-1', 'before',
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
</div>
