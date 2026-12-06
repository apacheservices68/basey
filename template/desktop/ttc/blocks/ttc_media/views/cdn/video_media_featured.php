<?php
/**
 * @author quocdaijr
 * @time 11:22, 18/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\desktop\ttc\assets\TtcDesktopAssets;

$bundle = TtcDesktopAssets::register($this);
array_push($bundle->js, 'js/lib-cm.js');
array_push($bundle->js, 'js/cm-video.js');

echo $content;
?>
<?php
$script = <<<JS
  let iframe = $('iframe');
    for (let i=0; i<iframe.length;i++) {
        let ifr = iframe[i];
        let url = $(ifr).attr('src');
        $(ifr).attr('src', 'https://'+url)
    }
JS;
$this->registerJs($script , \yii\web\View::POS_END);
?>