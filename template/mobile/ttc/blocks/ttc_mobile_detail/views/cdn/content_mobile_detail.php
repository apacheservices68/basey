<?php
use template\mobile\ttc\assets\TtcMobileAssets;

$bundle = TtcMobileAssets::register($this);
array_push($bundle->js, 'js/comment_mobile.js');
echo $content;
$js = <<<JS
var gtime = $('i.fa-clock-o').attr('hidtime');
$('span#timeago').html(`<i class="fa fa-clock-o" aria-hidden="true"> `+TimeAgo(gtime))+`</i>`;
  let iframe = $('iframe');
    for (let i=0; i<iframe.length;i++) {
        let ifr = iframe[i];
        let url = $(ifr).attr('src');
        $(ifr).attr('src', 'https://'+url)
    }
function OldFiger(){
        $('#content').find('.slide_content').each(function (e) {
            let urlImg=$(this).find('img').attr('src');
            let caption =$(this).text();
            let str =`<figure data-fancybox="gallery" href="`+urlImg+`" data-caption="`+caption+`"  class="outer-img fancybox">
            <img src="`+urlImg+`" alt="">
              <figcaption style="text-align: center;">`+caption+`</figcaption>
            </figure>`;
            $(this).replaceWith(str);
        })
    }
    function NewFiger(){
        $('#content').find('.wrapper-img').each(function (e) {
            let urlImg=$(this).find('img').attr('src');
            let caption =$(this).text();
            let str =`<figure data-fancybox="gallery" href="`+urlImg+`" data-caption="`+caption+`" class="outer-img fancybox">
            <img src="`+urlImg+`" alt="">
             <figcaption style="text-align: center;">`+caption+`</figcaption>
            </figure>`;
            $(this).replaceWith(str);
        })
    }
    let d = $('#content').find('table').attr('border');
    if(d==0){
        OldFiger();
    }else {
        NewFiger();
    }
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>