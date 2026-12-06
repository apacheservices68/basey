
<?php
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\desktop\ttcv2\blocks\ttc_media\Constants;

$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
//$token = Yii::$app->request->getCsrfToken();
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;

$idVideo = !empty(getenv('TTC_TERM_VIDEO')) ? getenv('TTC_TERM_VIDEO') : 0;
$ctMostView = Constants::MOST_VIEW_VIDEO;
$ctNewest = Constants::VIDEO_NEWEST;
?>
<div id="ad980x250Center2" class="banner-middle">
</div>
<div class="title-video-s">
    <?php $icons = $title = TtcHelpers::getIconbyTermid(getenv('TTC_TERM_VIDEO'), 'img');?>
    <h2><img src="<?=$icons?>" alt=""> <span class="active">Mới nhất</span> | <span>Nổi bật</span></h2>
    <select class="select-video">
        <option class="video-child"  value="<?= getenv('TTC_TERM_VIDEO') ?>">Tất cả</option>
        <?php if (!empty($child_terms)):?>
            <?php foreach ($child_terms as $child):?>
                <option class="video-child" value="<?= $child['id']?>"><?=$child['name']?></option>
            <?php endforeach;?>
        <?php endif;?>
    </select>
</div>
<div class="d-flex">
    <section class="content">
        <section class="section-list-video">
            <div class="row" id="listVideo">
                <?php foreach ($data as $key=>$val) :
                    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
                    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                    $timeAgo =  date('d/m/Y', $val['object_date']);
                    $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                    ?>
                    <div class="col-lg-4">
                        <article class="art-4">
                            <div class="box-shadow">
                                <a class="thumb thumb-254x173" href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                                    <img class="lazyload img-253x154" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" style="" alt="<?= $val['object_title'] ?>">
                                    <?php
                                    $video = ZyzHelpers::recurFetchMedia($val['resources']);
                                    if(isset($video[0]['resource_id'])) {
                                        echo ' <span class="load">'.
                                            getDurationVideoNoRandom($video[0]['resource_id']).
                                            '</span>';
                                    }
                                    ?>
                                </a>
                                <div class="des">
                                    <span class="date"><?=$timeAgo?></span>
                                    <h4><a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                                    <ul class="bar">
                                        <li><?= TtcHelpers::renderLinkIframe($val['id'],$val['term_primary'])?></li>
                                        <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                                    </ul>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
                <input type="hidden" id="hidAjaxVideoType" data-typeVideo="-1" value="1">
            </div>
            <?php if ($hasNextPage === true) : ?>
                <div class="loading-1" style="display: none">
                    <img class="loading" src="<?= getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/';?>img/loading-5.png" alt="">
                </div>
                <div class="outer-btn text-center mt-3" id="btn-loadmore1">
                    <a class="button btn-more"  title="Xem thêm">Xem thêm</a>
                </div>
                <input type="hidden" class="page_number2" data-termid="<?= $idVideo ?>" value="1">
            <?php endif; ?>
        </section>
    </section>
<?php
$timePending = 50;
$js = <<<JS
$('.title-video-s').find('span').click(function() {
    let clickto = $(this).text();
    $('span').removeClass("active");
    if(clickto=='Mới nhất'){
        $(this).addClass("active");
        $('#hidAjaxVideoType').val(1);
        $('#hidAjaxVideoType').attr("data-typeVideo", -1);
        $('.page_number2').val(0);
        $('.page_number2').attr('data-termid','$idVideo');
        $('#btn-loadmore1').remove();
        CallAjaxListVideoTypeNew('.page_number2','.section-list-video .row','.loading-1','$slug','$blockId','$blockName','$tslug','$idVideo','$ctNewest','$timePending','.btn-more','html');
    }else{
        $(this).addClass("active");
        $('#hidAjaxVideoType').val(1);
        $('#hidAjaxVideoType').attr("data-typeVideo", 1);
        $('.page_number2').val(0);
        $('.page_number2').attr('data-termid','$idVideo');
        $('#btn-loadmore1').remove();
        CallAjaxListVideoTypeNew('.page_number2','.section-list-video .row','.loading-1','$slug','$blockId','$blockName','$tslug','$idVideo','$ctMostView','$timePending','.btn-more','html');
    }
});

$("select.select-video").change(function(){
    $('.section-list-video .row').empty();
    var item = $(this).children("option:selected").val();
    $('.page_number2').attr('data-termid',item);
    $('.page_number2').val(0);
    $('#btn-loadmore1').remove();
    CallAjaxListVideoTypeNew('.page_number2','.section-list-video .row','.loading-1','$slug','$blockId','$blockName','$tslug',item,'','$timePending','.btn-more','append');
});

$(document).on('click','.btn-more',()=>{
    let ajaxLoad = $('#hidAjaxVideoType').val();
    let term =  $('.page_number2').attr('data-termid');
    if (ajaxLoad == 1) {
        let type = $('#hidAjaxVideoType').attr("data-typeVideo");
        $('#btn-loadmore1').remove();
        CallAjaxListVideoTypeNew('.page_number2','.section-list-video .row','.loading-1','$slug','$blockId','$blockName','$tslug',term,type,'$timePending','.btn-more','append');
    } else {
        $('#btn-loadmore1').remove();
        CallAjaxListVideoTypeNew('.page_number2','.section-list-video .row','.loading-1','$slug','$blockId','$blockName','$tslug',term,'','$timePending','.btn-more','append');
    }
});
    
CallAjaxListVideoTypeNew = (page_number, div_append,loading,slug, blockid, blockname, tslug, id = '', typeNew,time,btn,type) => {
    let o = parseInt($(page_number).val()) + 1;
    let u = AppConfig.idDomain + "/page?slug=" + slug + "&ajax=" + blockid + "---" + blockname + "&tslug=" + tslug + "&id=" + id + "&typeNew=" + typeNew;
    if (typeof typeNew == ''){
        u = AppConfig.idDomain + "/page?slug=" + slug + "&ajax=" + blockid + "---" + blockname + "&tslug=" + tslug + "&id=" + id;
    }
    let data = {page_number: o};
    $.ajax({
        type: "GET",
        url: u,
        data: data,
        beforeSend: function (e) {
            $(loading).fadeIn("slow");
        },
        success: function (e) {
            setTimeout(function () {
                switch (type) {
                    case 'html':
                        $(div_append).html(e.data);
                    break;
                    case 'before':
                        $(div_append).before(e.data);
                        break;
                    case 'append':
                        $(div_append).append(e.data);
                        break;
                    case 'replaceWith':
                        $(div_append).replaceWith(e.data);
                        break;
                    default:
                        $(div_append).append(e.data);
                        break;
                }
                $(page_number).val(e.page_number);
                if (e.data) {
                     $(".lazyload").lazyload({
                            threshold : 200,
                    });
                     new CountCommentPC();
                }
            }, time);
        },
        error: function (e) {
            console.log(e);
            $(loading).fadeOut("slow");
        }
    }).done(function (e) {
        $(loading).fadeOut("slow");
        if(e.hasNextPage===false || e.data==""){
            var particles = new Particles(btn);
            particles.disintegrate({
                color:'red',
                direction:'top',
                type:'triangle',
            });
        }
        $('#listVideo').after('<div class="outer-btn text-center mt-3" id="btn-loadmore1"><a class="button btn-more" title="Xem thêm">Xem thêm</a></div>');
    });
}
JS;
$this->registerJs($js,\yii\web\View::POS_END);
?>