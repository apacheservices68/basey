<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 16/07/19
 * Time: 11:24
 */
?>
<?= !empty($content) ? $content : '' ?>
<?php
$script = <<<JS
    let gtime1 = $('#btn-time1');
    if(gtime1){
         for (let i=0; i<gtime1.length;i++) {
             var time = $(gtime1[i]).attr('hidtime1');
           $('#btn-time1').html(`<a class"btn-time"><i class="fa fa-clock-o" aria-hidden="true"> `+timeSince(time*1000)+`</i>`);
        }
    }
    let gtime2 = $('#btn-time2');
    if(gtime2){
         for (let i=0; i<gtime2.length;i++) {
            var time2 = $(gtime2[i]).attr('hidtime2');
           $('#btn-time2').html(`<a class"btn-time"><i class="fa fa-clock-o" aria-hidden="true"> `+timeSince(time2*1000)+`</i>`);
        }
    }
JS;
$this->registerJs($script, \yii\web\View::POS_END);
?>


