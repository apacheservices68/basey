<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 16/07/19
 * Time: 11:24
 */
use template\desktop\ttc\assets\TtcDesktopAssets;
//$bundle = TtcDesktopAssets::register($this);
//array_push($bundle->js, 'js/lib-cm.js');
//array_push($bundle->js, 'js/cm-profile.js');
?>
<?= !empty($content) ? $content : '' ?>
<?php
$script = <<<JS
  let iframe = $('iframe');
    for (let i=0; i<iframe.length;i++) {
        let ifr = iframe[i];
        let url = $(ifr).attr('src');
        $(ifr).attr('src', 'https://'+url)
    }
  for (let i=0; i<$('.btn-time').length;i++) {
                  let g = $('.btn-time')[i];
                   let gt = $(g).attr('hidtime');
            $('.btn-time').html(TimeAgo(gt));
        }
JS;
$this->registerJs($script, \yii\web\View::POS_END);
?>

