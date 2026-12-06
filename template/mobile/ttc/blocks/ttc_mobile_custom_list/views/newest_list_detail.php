<?php

/**
 * @author duynn
 * @time 15:46, 01/10/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;


$slugs = q()->get('slug');
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$termId = !empty($list['term']['id']) ? $list['term']['id'] : '';
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($list['next_page']) ? $list['next_page'] : true;

?>
<div class="hightlight">
    <ul class="list-new--details list-news" id="#list_news">
        <?php if (!empty($list['list'])) : ?>
            <?php foreach ($list['list'] as $key => $item) : ?>
                <?php $title = !empty($item["object_title"]) ? $item["object_title"] : "" ?>
                <li>
                    <article class="art-main--detail">
                        <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                            <a data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>" title='<?= $title ?>' >
                                <?= $title ?>
                            </a>
                        </h3>
                        <a href="<?= getLink($item['object_url']) ?>" title='<?= $title ?>'
                            class="thumbs">
                            <img class="lazy" src="<?= !empty($item['object_thumbnail'])
                                ? echoImageRatio($item['object_thumbnail'], '475')
                                : getImgDefaultTtc() ?>" alt='<?= $title ?>'></a>
                        <?php
                        $term = TtcHelpers::printTermObj($item['term_primary']);
                        ?>
                        <?php if (!empty($term)): ?>
                            <a class="link-cat py-2" href="<?= $term['slug'] ?>"><span
                                        class="day"> <?= time_elapsed_string_vi(date('Y-m-d H:i:s', $item['object_date'])) ?></span>
                                - <?= $term['name'] ?></a>
                        <?php else : ?>
                            <p class="py-2"></p>
                        <?php endif; ?>
                    </article>
                </li>
               <?php if ($key==4 && !empty($list['video'])): ?>
                <?php
                        $video =$list['video'][0];
                        $title = !empty($video['object_title']) ? $video['object_title'] : "";
                ?>
                    <li class="hightlight hightlight-video">
                        <div class="container">
                            <div class="title">
                                <h2>
                                    <i class="icon icon-title-video"></i><a href="/video" title="">Video</a>
                                </h2>
                            </div>
                            <article class="art-main">
                                <a href="<?= getLink($video['object_url']) ?>"
                                   title='<?=$title?>' class="thumbs">
                                    <img src="<?= !empty($video['object_thumbnail'])
                                        ? echoImageRatio($video['object_thumbnail'], '475')
                                        : getImgDefaultTtc() ?>"
                                         class="lazy" alt='<?=$title?>'>
                                    <i class="icon icon-video-b"></i>
                                    <span class="time"><?=getDurationVideoNoRandom($video['id']) ?></a>
                                <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($video['id']) ?>">
                                    <a data-comment="<?= $video['id'] ?>"
                                       href="<?= getLink($video['object_url']) ?>"
                                       title='<?=$title?>' >
                                        <?=$title?></a>
                                </h3>
                            </article>
                        </div>
                    </li>
                <?php endif;?>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</div>
<?php if ($hasNextPage === true) : ?>
    <div class="tool-bar loadmore-category" style="padding-bottom: 10px">
        <button type="button" class="btn-readmore-1" style="width: 100%;"
                onclick="loadMoreAjax(
                        '<?= $slug ?>', '<?= $tslug ?>', '<?= $blockId ?>', '<?= $blockName ?>', '<?= $token ?>', '', '', '.list-new--details', 'button.btn-readmore-1', 'append', '#page_number', '#loading', true
                        )"> Xem thêm
            <i aria-hidden="true" class="fa fa-angle-down"></i>
        </button>
        <div id="loading" style="display: none;">
            <article class="art-holder">
                <p></p>
                <p></p>
                <div></div>
                <span></span>
            </article>
        </div>
        <!--default page when page load success is one-->
        <input type="hidden" id="page_number" value="1">
        <!--<button type="button" class="btn-date">Form time to time <i aria-hidden="true" class="fa fa-angle-down"></i></button>-->
    </div>
<?php endif; ?>
