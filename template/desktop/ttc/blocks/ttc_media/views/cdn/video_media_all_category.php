<?php
/**
 * @author quocdaijr
 * @time 14:39, 18/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
echo $content
?>

<?php
$js = <<<JS
    $('a.video-child').on('click', function () {
        $('.list-menu li.active').removeClass('active');
        $(this).parents().addClass('active');
        $('#id_child').val($(this).attr("data-id"));
        $('#page_number').val('0');
        loadMoreAjax('$slug', '$tslug', '$blockId', '$blockName', '$token', $(this).attr("data-id"), '', '#allVideo .row', 'a.viewmore', 'html');
    });

    function clickReadmore() {
        loadMoreAjax('$slug', '$tslug', '$blockId', '$blockName', '$token', $('#id_child').val(), '', '#allVideo .row', 'a.viewmore');
    }
JS;
$this->registerJs($js,\yii\web\View::POS_END);
?>
