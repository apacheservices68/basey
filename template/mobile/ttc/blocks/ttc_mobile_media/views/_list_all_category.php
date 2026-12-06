<?php
/**
 * Created by PhpStorm.
 * User: loinguyen
 * Date: 28/03/19
 * Time: 14:56
 */

?>
    <style>
        .des {
            padding-left: 10px;
        }

        .dropdown-choose .dropdown-toggle {
            position: relative;
            text-align: left;
            width: 100%;
            border: none;
            background: #535351;
            height: 28px;
            line-height: 28px;
            padding-left: 15px;
            padding-right: 15px;
            color: #fff;
            font-weight: 700;
        }

        .dropdown-menu {
            position: absolute;
            transform: translate3d(0px, 28px, 0px);
            top: 0px;
            left: 0px;
            will-change: transform;
        }

        }

    </style>
<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
?>
    <input type="hidden" name="id_child" id="id_child" value="">
    <div class="hightlight hightlight-white">
        <div class="container">
            <div class="title-border">
                <h2><a href="#" title="">Các chủ đề Video</a>
                </h2>
            </div>

            <div class="dropdown dropdown-choose">
                <button class="dropdown-toggle" type="button" id="dropdownMenu2" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">Tất cả
                </button>
                <div class="dropdown-menu animated slideInUp" aria-labelledby="dropdownMenu2">
                    <a class="dropdown-item" href="javascript:;" id="video-child" title="Tất cả">Tất cả</a>
                    <?php if (!empty($list['child_terms'])) : ?>
                        <?php foreach ($list['child_terms'] as $value) : ?>
                            <a class="dropdown-item" href="javascript:;" id="video-child" data-id="<?= $value['id'] ?>"
                               title="<?= $value['name'] ?>"><?= $value['name'] ?></a>
                        <?php endforeach ?>
                    <?php endif ?>
                </div>
            </div>
            <?php if (!empty($list['data'])): ?>
                <ul class="list-news">
                    <?php foreach ($list['data'] as $item): ?>
                        <li>
                            <article class="art art-video-new no-border">
                                <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"
                                   class="thumbs">
                                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '226') : getImgDefaultTtc() ?>"
                                         class="lazy" style=""
                                        alt='<?= $item['object_title'] ?>'
                                    >
                                    <?php
                                    if (true) {
                                        $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                                        if (isset($video[0]['resource_id'])) {
                                            echo '<span class="time">' .
                                                getDurationVideoNoRandom($video[0]['resource_id']) .
                                                '</span>';
                                        }
                                    }
                                    ?></a>
                                <div class="des">
                                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                        <a href="<?= getLink($item['object_url']) ?>"
                                           title="<?= $item['object_title'] ?>"
                                           data-comment="<?= $item['id'] ?>">
                                            <?= $item['object_title'] ?>
                                        </a>
                                    </h3>
                                </div>
                            </article>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($hasNextPage == true) : ?>
                <div class="tool-bar" style="padding-bottom: 10px">
                    <button type="button" class="btn-readmore-1" style="width: 100%;"
                            onclick="loadMoreAjax(
                                    '<?= $slug ?>', '<?= $tslug ?>', '<?= $blockId ?>', '<?= $blockName ?>', '<?= $token ?>', '', '' , '.list-news', 'button.btn-readmore'
                                    )"> Xem thêm
                        <i aria-hidden="true" class="fa fa-angle-down"></i>
                    </button>
                    <span id="loading" style="display: none;">Loading ...</span>
                    <!--default page when page load success is one-->
                    <input type="hidden" id="page_number" value="1">
                    <!--<button type="button" class="btn-date">Form time to time <i aria-hidden="true" class="fa fa-angle-down"></i></button>-->
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php
$js = <<<JS
    $('a#video-child').on('click', function () {
        $('#id_child').val($(this).attr("data-id"));
        var term = $(this).parents('div.dropdown-menu')[0].previousElementSibling;
        $(term).text($(this).attr('title'));
        $('#page_number').val('0');
        loadMoreAjax('$slug', '$tslug', '$blockId', '$blockName', '$token', $(this).attr("data-id"), '', 'ul.list-news', '.btn-readmore', 'html');
    });
    
    function clickReadmore() {
        loadMoreAjax('$slug', '$tslug', '$blockId', '$blockName', '$token', $('#id_child').val(), '', 'ul.list-news', '.btn-readmore');
    }
JS;
$this->registerJs($js, \yii\web\View::POS_END);
?>