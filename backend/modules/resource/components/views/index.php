<?php

use backend\modules\resource\models\ResourceSearch;
use yii\helpers\Html;
use yii\grid\GridView;
use lib\extender\trntv\datetime\DateTimeWidget;

/* @var $this yii\web\View */
/* @var $searchModel ResourceSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Resources';
$this->params['breadcrumbs'][] = $this->title;
$isMultiple = false;
if (Yii::$app->request->get('embed', false)) {
    $isMultiple = true;
}
$scriptReady = <<< JS
    $('body').addClass('sidebar-collapse');
JS;
$this->registerJs($scriptReady, \yii\web\View::POS_READY);
?>

    <style>
    #date_from ,#date_to {max-width: 180px;}
</style>
<div class="resource-index">
    <?php if($layout != 'resource'){ ?>
        <p><?= Html::a('Create Resource', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php }?>
    <div class="search-controls">
        <form id="search-form" class="form-inline">
            <input type="hidden" name="embed" value="<?php echo $isMultiple ?>" />
            <input type="hidden" name="mode" value="<?php echo $mode ?>" />
            <input type="hidden" name="layout" value="<?php echo $layout ?>" />
            <div class="mb-3 mx-sm-3 mb-2">
                <div class="btn-group" role="group" aria-label="Basic example">
                    <button type="button" class="btn btn-primary btn-display-mode" id="btn_grid" data-mode="grid" href="javascript:;"><i style="" class="fa fa-th-list icon-th-list"></i></button>
                    <button type="button" class="btn btn-primary btn-display-mode" id="btn_list" data-mode="list" href="javascript:;"><i style="" class="fa fa-th icon-th"></i></button>
                </div>
            </div>
            <div class="mb-3 mx-sm-3 mb-2">
                <input type="text" name="q" class="input-small span3 form-control" placeholder="<?=t('backend','Resources name')?>" value="<?php echo $searchParams['keywords'] ?>" style="display: inline-block;">
            </div>
            <div class="mb-3 mx-sm-3 mb-2">
                <input type="text" name="q1" class="input-small span3 form-control" placeholder="<?=t('backend','Resources path')?>" value="<?php echo $searchParams['pathKeywords'] ?>" style="display: inline-block;">
            </div>


            <div class="mb-3 mx-sm-3 mb-2">
                <?= Html::dropDownList('type', $searchParams['type'], [
                    'all' => 'Kiểu: Tất cả',
                    'image' => 'Photo',
                    'audio' => 'Audio',
                    'video' => 'Video',
                    'others' => 'Other'
                ], ['class' => 'form-control'])
                ?>
            </div>
            <div class="mb-3 mx-sm-3 mb-2">
                <?php
                echo DateTimeWidget::widget([
                    'name'=> 'date_from',
                    'id'=>'date_from',
                    'phpDatetimeFormat' => 'dd-MM-yyyy',
                    'momentDatetimeFormat' => 'DD-MM-YYYY',
                    'options'=>['placeholder'=>'From'],
                    'clientEvents' => [
                        'dp.change' => 'function(e){
                        $(\'#date_to\').data("DateTimePicker").minDate(e.date);
                    }',
                    ],
                ]) ;
                ?>
            </div>
            <div class="mb-3 mx-sm-3 mb-2">
                <?php
                echo DateTimeWidget::widget([
                    'name'=>'date_to',
                    'id'=>'date_to',
                    'phpDatetimeFormat' => 'dd-MM-yyyy',
                    'momentDatetimeFormat' => 'DD-MM-YYYY',
                    'options'=>['placeholder'=>'To'],
                    'clientEvents' => [
                        'dp.change' => 'function(e){
                        $(\'#date_from\').data("DateTimePicker").maxDate(e.date);
                    }',
                    ],
                ]);
                ?>
            </div>
            <div class="mb-3 mx-sm-3 mb-2">
                <?= Html::dropDownList('by', $searchParams['by'], [
                    'anyone' => 'Tải lên: Tất cả',
                    'me' => 'Tải lên bởi bạn',
                ], ['class' => 'form-control', 'style' => 'display: inline-block;'])
                ?>
            </div>
            <div class="mb-3 mx-sm-3 mb-2">
                <div class="btn-group" role="group" aria-label="Basic example">
                    <button type="submit" class="btn btn-danger"><?php echo t('backend','Search icon')?></button>
                    <button type="button" class="btn btn-primary btn-reload">
                        <?php echo t('backend','Refresh icon')?>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
<?php
if ($mode == 'list') {
    echo $this->render("_list", ['dataProvider' => $dataProvider, 'searchModel'=>$searchModel, 'isMultiple' => $isMultiple]);
} else if ($mode == 'grid') {
    echo $this->render("_grid", ['dataProvider' => $dataProvider, 'searchModel'=>$searchModel, 'isMultiple' => $isMultiple]);
}

$script = <<< JS
    $(".btn-reload").on('click', function(e) {
            if (document.getElementById("resource-grid") != undefined) {
                $.pjax.reload({container:"#resource-grid"});
            }
            if (document.getElementById("resource-list") != undefined) {
                $.pjax.reload({container:"#resource-list"});
            }
        });
    $(".btn-display-mode").on('click', function(e) {
            $(this).removeClass("btn-primary");
            $(this).addClass("btn-warning");
            var mode = $(this).data('mode');
            $("input[name=mode").val(mode);
            $(this).parents("form").submit();
        });

    $("#btn_$mode").removeClass("btn-primary").addClass("btn-warning");
JS;
$this->registerJs($script, \yii\web\View::POS_END);
?>