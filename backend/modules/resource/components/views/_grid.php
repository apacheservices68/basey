<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use backend\modules\resource\config\Constant;

echo Html::hiddenInput('file-selected-items', '', ['id' => 'file-selected-items']);
Pjax::begin(['id' => 'ajax_resource_grid']);
echo GridView::widget([
    'id' => 'resource-grid',
    'dataProvider' => $dataProvider,
    'columns' => [
        [
            'class' => 'yii\grid\CheckboxColumn',
            'visible' => $isMultiple
        ],
        [
            'format' => 'raw',
            'header' => 'Thông tin',
            'contentOptions' => ['style'=>'max-width:200px;'],
            'value' => function($data){
                return Constant::renderMedia($data);
            },
        ],
        [
            'format' => 'raw',
            'header' => 'Tên',
            'contentOptions' => ['style'=>'max-width:120px;'],
            'value' => 'name',
        ],
        [
            'format' => 'raw',
            'header' => 'Đường dẫn',
            'contentOptions' => [],
            'value' => function($data){
                return Constant::renderTextBoxResourcePath($data);
            },
        ],
    ],
]);
Pjax::end(); ?>
<style>
    .media-body{max-width:250px;}
    .summary{float:right;}
</style>
<?php
$multiple = $isMultiple ? "true" : "false";
$js_grid = <<<JS
    var resourceObject = {
        ajaxRequestUrl: '/rs/resource/ajax',
        selectedItems: [],
        selectedItemContainer: "file-selected-items",
        isMultiple: $multiple,
        enableImageOptions: $multiple,
        itemFormSelector: ".file-item-form",
        autoSaveWhenInsert: $multiple,
        submitChangedData: function () {},
        reset: function() {
            var objectHandler = this;
            $("td input[type=checkbox]").prop('checked', false);
            $("#" + objectHandler.selectedItemContainer).val('');
            objectHandler.selectedItems = [];
        },
        onLoadJs: function() {
            var objectHandler = this;
            objectHandler.rebindSelectedItems();
            $("td input[type=checkbox]").on("change", function() {
                var el = $(this);
                var id = el.val();
                var isChecked = el.is(":checked");
                var idsContainer = $("#" + objectHandler.selectedItemContainer);
                var ids = idsContainer.val().split(",").filter(function(el) {return el.length != 0});
                if (isChecked) {
                    objectHandler.request(id);
                    if (ids.indexOf(id.toString()) === -1) {
                        ids.push(id.toString());
                    }
                } else {
                    var index = ids.indexOf(id);
                    ids.splice(index, 1);
                }
                objectHandler.selectedItems = objectHandler.selectedItems.filter(function(el) {return ids.indexOf(el.id.toString()) !== -1;});
                idsContainer.val(ids.join(","));
            });
        },
        rebindSelectedItems: function() {
            var objectHandler = this;
            var idsContainer = $("#" + objectHandler.selectedItemContainer);
            var ids = idsContainer.val().split(",").filter(function(el) {return el.length != 0});
            ids.forEach(function(e, i) {
                var item = $(".checkbox-column input[value=\'"+e+"\']");
                item.attr("checked", "checked");
            });
        },
        uniqBy: function(a, key) {
            var seen = {};
            return a.filter(function(item) {
                var k = key(item);
                return seen.hasOwnProperty(k) ? false : (seen[k] = true);
            })
        },
        request: function(key) {
            var objectHandler = this;
            var result;
            $.ajax({
                url: objectHandler.ajaxRequestUrl + "?id=" + key,
                type: "json",
                async: false,
                success: function(e) {
                    e = JSON.parse(e);
                    // remove current old data if exist
                    objectHandler.selectedItems = objectHandler.selectedItems.filter(function(el) {return el.id !== e.id;});
                    // push new data
                    objectHandler.selectedItems.push(e);
                    result = e;
                },
                error: function(e) {
                    result = false;
                }
            });
            return result;
        }
    };

    $(document).ready(function() {
        resourceObject.onLoadJs();
    });
    $('#ajax_resource_grid').on('pjax:end', function(){
        resourceObject.onLoadJs(); 
    });
JS;
$this->registerJS($js_grid, \yii\web\View::POS_END);
?>