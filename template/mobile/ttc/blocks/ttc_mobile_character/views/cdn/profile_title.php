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
console.log('use character mb cdn');
JS;
$this->registerJs($script , \yii\web\View::POS_END);
?>
