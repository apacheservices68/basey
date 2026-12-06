<?php
/**
 * @author quocdaijr
 * @time 09:34, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
echo $content;
?>
<?php
$script = <<<JS
var mstime = $('i.fa-clock-o').attr('hidtime');
$('span#timeago').html(`<i class="fa fa-clock-o" aria-hidden="true"> `+timeSince(mstime*1000))+`</i>`;
JS;
$this->registerJs($script , \yii\web\View::POS_END);
?>