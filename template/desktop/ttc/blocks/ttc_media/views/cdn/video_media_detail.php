<?php
?>
<?php
use template\desktop\ttc\assets\TtcDesktopAssets;

$bundle = TtcDesktopAssets::register($this);
array_push($bundle->js, 'js/lib-cm.js');

?>

<?= $content ?>
<?php
$script = <<<JS

var gtime = $('i.fa-clock-o').attr('hidtime');
$('span#timeago').html(`<i class="fa fa-clock-o" aria-hidden="true"> `+timeSince(gtime*1000)+`</i>`);
  let iframe = $('iframe');
    for (let i=0; i<iframe.length;i++) {
        let ifr = iframe[i];
        let url = $(ifr).attr('src');
        $(ifr).attr('src', 'https://'+url)
    }
JS;
$this->registerJs($script, \yii\web\View::POS_END);
