<?php

use template\components\ttc\TtcHelpers;
use template\desktop\ttcv2\blocks\ttc_common\Constants;
?>
<section class="content">
    <div class="title-style-1">
    </div>
    <section class="section section-1 none-bgd">
        <div class="block-new">
            <?php if (!empty($data)) : ?>
                <?php foreach ($data as $key => $val) : ?>
                    <?php
                    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '300') : getImgDefaultTtc();
                    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                    $time =  date('d/m/Y', $val['object_date']);
                    $detail_id = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
                    $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img-d"></i>');
                    ?>
                    <article class="art-right art-7">
                        <a class="thumb thumb-274x172" href="<?= getlink($val['object_url']) ?>"
                           title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-137x99" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>" style="" alt="<?= $val['object_title'] ?>">
                            <?=$icon?>
                        </a>
                        <div class="des">
                            <h4><a href="<?= getlink($val['object_url']) ?>"
                                   title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h4>
                            <p><?= $val['object_excerpt'] ?></p>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d"
                                                                             data-linkgetcount="<?= getKeyCountCm($detail_id) ?>"></i>
                                    </a></li>
                            </ul>
                            <span class="time"><?= $time ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</section>
<?php
$url =Constants::getKeyMostview();
$size = 300;
$height = 188;
$size_lazy = 15;
$height_lazy = 0;
$alias = !empty(env('RESOURCE_ALIAS')) ? env('RESOURCE_ALIAS') : 'ttc';
$domain = !empty(env('VCC_RESIZE_VER_2_CDN')) ? env('VCC_RESIZE_VER_2_CDN') : env('VCC_RESIZE_CDN');
$raw = $size . DIRECTORY_SEPARATOR . $height . DIRECTORY_SEPARATOR . $alias . DIRECTORY_SEPARATOR . \common\components\resource\Constant::RESOURCE_RAW;
$link =  $domain . DIRECTORY_SEPARATOR . $raw . DIRECTORY_SEPARATOR;
$raw_lazy = $size_lazy . DIRECTORY_SEPARATOR . $height_lazy . DIRECTORY_SEPARATOR . $alias . DIRECTORY_SEPARATOR . \common\components\resource\Constant::RESOURCE_RAW;
$link_lazy =  $domain . DIRECTORY_SEPARATOR . $raw_lazy . DIRECTORY_SEPARATOR;
$term_video =getenv('TTC_TERM_VIDEO');
$js = <<<JS

if(location.pathname=='/noi-bat'){
    $('.title-style-1').text('Tin Bài Nổi Bật');
}else if (location.pathname=='/de-xuat') {
    $('.title-style-1').text('Tin Bài Đề Xuất');
}else{
     $('.title-style-1').text('Tin Bài Xu Hướng');
}
if(location.pathname =='/noi-bat'){
    $('.block-new').empty();
    getApiXuHuongPC(10);
}
function getApiXuHuongPC(num){
       $.ajax({
        type: 'GET',
        url: AppConfig.domainCdnHtml+'/'+'$url',
        success: function (data) {
            r = JSON.parse(data);
            renderBlock(r.data,num);
             new CountCommentPC();
              $(".lazyload").lazyload({
                            threshold : 200,
                    });
            $('.block-new').append(`<div id="btn-load" class="outer-btn text-center mt-3">
                                        <a id="btn_loadmoreXuhuong"  class="button btn-more" title="Xem thêm">Xem thêm</a>
                                    </div>`);   
        },
    });
}
$(document).on('click','#btn_loadmoreXuhuong',function() {
  getApiXuHuongPC(20);
  setTimeout(()=>{
       $('#btn_loadmoreXuhuong').hide();
  },1000)
})
function renderBlock(d,number){
    if(d){
        let html='';
        d.map((v,k)=>{
          if (k < number) {
           let thumb = '$link'+v.object_thumbnail;
           let thumb_lazy = '$link_lazy'+v.object_thumbnail;
           let links = v.object_url.replace(/http(.*\.vn)/gm, ``);
           let showicon =checkIcon(v)
            html +=`<article class="art-right art-7">
                <a class="thumb thumb-274x172" href="`+links+`" title="`+v.object_title+`">
                    <img class="lazyload img-137x99" src="`+thumb_lazy+`" data-original="`+thumb+`" style="">`+showicon+`
                </a>
                <div class="des">
                    <h4><a href="`+links+`" title="`+v.object_title+`">`+v.object_title+`</a></h4>
                    <p>`+v.object_excerpt+`</p>
                    <ul class="bar">
                        <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="`+v.key_count_cm+`"></i> </a></li>
                    </ul>
                    <span class="time">`+converTime(v.object_date*1000)+`</span>
                </div>
            </article>`;
           }
        })
        $('.block-new').html(html);
    }
}
converTime=(pubday)=>{
  var a = new Date(pubday);
  var year = a.getFullYear();
  var month = a.getMonth();
  var date = a.getDate();
  var time = date + "/" + parseInt(month + 1) + "/" + year;
  return time;
}
checkIcon=(data)=>{
    let icon = '';
    if(data.term_primary == '$term_video'){
        icon ='<i class="icon icon-video"></i>';
    }else if(data.child_objects !=[] && data.child_objects.length > 1){
        icon = '<i class="icon icon-img-d"></i>';
    }
    return icon;
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>

