<?php
/**
 * @author quocdaijr
 * @time 14:39, 18/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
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
<?php if (!empty($list)): ?>
<input type="hidden" name="id_child" id="id_child" value="">
<span class="line-border"></span>
<div class="hightlight">
    <div class="outer-cate-flex scrollToOne">
        <div class="list-190">
            <div class="inner-filter sticky-top">
                <h2 class="title-style"><?= $title != '' ? $title : 'Các Kênh Video'?></h2>
                <ul class="list-menu">
                    <li class="active"><a href="javascript:;" data-id="<?= getenv('TTC_TERM_VIDEO') ?>" class="video-child" title="">Tất cả</a></li>
                    <?php if (!empty($child_terms)):?>
                        <?php foreach ($child_terms as $child):?>
                            <li><a href="javascript:;" data-id="<?= $child['id']?>" title="" class="video-child"><?=$child['name']?></a></li>
                        <?php endforeach;?>
                    <?php endif;?>
                </ul>
            </div>
        </div>
        <div class="list-media-1" id="allVideo">
            <div class="row">
                <?php foreach ($list as $item): ?>
                    <div class="col-sm-4">
                        <article class="art-video-top">
                            <a class="thumb" href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>">
                                <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'234',$item) : getImgDefaultTtc()?>"
                                    alt='<?= $item['object_title'] ?>'
                                >
                                <?php
                                $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                                if(isset($video[0]['resource_id'])) {
                                    echo '<span class="tit time">'.
                                        getDurationVideoNoRandom($video[0]['resource_id']).
                                        '</span>';
                                }
                                ?>
                            </a>
                            <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>"><a data-comment="<?=$item['id']?>" href="<?= getLink($item['object_url']) ?>"><?= $item['object_title'] ?></a></h4>
                        </article>
                    </div>
                <?php endforeach;?>
            </div>
            <?php if ($hasNextPage === true) : ?>
                <a href="javascript:;" onclick="clickReadmore()" class="viewmore">Xem thêm</a>
                <span id="loading" style="display: none;">Loading ...</span>
                <input type="hidden" id="page_number" value="1">
            <?php endif;?>
        </div>
    </div>
</div>
<?php endif;?>
<?php
$js = <<<JS
    $('a.video-child').on('click', function () {
        $('.list-menu li.active').removeClass('active');
        $(this).parents().addClass('active');
        $('#id_child').val($(this).attr("data-id"));
        $('#page_number').val('0');
        loadMoreAjax('$slug', '$tslug', '$blockId', '$blockName', '$token', $(this).attr("data-id"), '', '#allVideo .row', 'a.viewmore', 'html');
    });
    
    function clickReadmore() {
        loadMoreAjax('$slug', '$tslug', '$blockId', '$blockName', '$token', $('#id_child').val(), '', '#allVideo .row', 'a.viewmore');
    }
JS;
$this->registerJs($js,\yii\web\View::POS_END);
?>
