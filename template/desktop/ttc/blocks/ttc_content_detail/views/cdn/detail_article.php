<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 10/01/2019
 * Time: 17:47
 */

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