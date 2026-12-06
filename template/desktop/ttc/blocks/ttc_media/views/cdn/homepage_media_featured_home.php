<?php
/**
 * @author quocdaijr
 * @time 18:58, 15/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\desktop\ttc\assets\TtcDesktopAssets;
use template\desktop\ttc\blocks\ttc_media\Constants;
use common\components\constants\pageblock\PageConstant;
use template\constants\ttc\TtcConstants;
use template\components\ttc\TtcHelpers;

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