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
  let iframe = $('iframe');
    for (let i=0; i<iframe.length;i++) {
        let ifr = iframe[i];
        let url = $(ifr).attr('src');
        $(ifr).attr('src', 'https://'+url)
    }
JS;
$this->registerJs($script, \yii\web\View::POS_END);
?>


