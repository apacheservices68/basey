<?php
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
?>
<?= !empty($content) ? $content : '' ?>
<?php
$js = <<<JS
    $('a#video-child').on('click', function () {
        $('#id_child').val($(this).attr("data-id"));
        var term = $(this).parents('div.dropdown-menu')[0].previousElementSibling;
        $(term).text($(this).attr('title'));
        $('#page_number').val('0');
        loadMoreAjax('$slug', '$tslug', '$blockId', '$blockName', '$token', $(this).attr("data-id"), '', 'ul.list-news', '.btn-readmore', 'html');
    });
    
    function clickReadmore() {
        loadMoreAjax('$slug', '$tslug', '$blockId', '$blockName', '$token', $('#id_child').val(), '', 'ul.list-news', '.btn-readmore');
    }
JS;
$this->registerJs($js,\yii\web\View::POS_END);
?>
