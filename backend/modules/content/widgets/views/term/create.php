<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Term */

$this->title = \Yii::t('backend','Create Term');
$this->params['breadcrumbs'][] = ['label' => 'Term', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if ((z()->session->hasFlash('success')) && (!empty(q()->get('embed'))) ) : ?>
    <script type="text/javascript">
        window.parent.closeIframe();
        window.parent.updateItemName(window.parent.document.getElementById(window.name),
            '<?php echo $model->name ?>','<?php echo $model->id ?>',
            '<?php echo $model->parent ?>');
    </script>
<?php endif; ?>

<div class="card card-success">
    <div class="card-header">
        <h3 class="card-title">
            <?php echo Yii::t('backend', 'Create a new term') ?>
        </h3>
    </div>
    <?php $form = ActiveForm::begin([
//        'enableClientValidation' => false,
//        'enableAjaxValidation' => true,
    ]) ?>
    <div class="card-body">


        <?php echo $form->errorSummary($model,['class' => 'callout callout-danger']); ?>

        <?php $get_parent_id = !empty(q()->get('parent')) ? (int)(q()->get('parent')) : null  ?>
        <?php if($get_parent_id===null) : ?>
            <?php
            echo $form->field($model, 'parent')->dropdownList([0 => t('backend','No')])->label(t('backend','Select Term Parent'));
            ?>
        <?php else : ?>
            <?php echo $form->field($model, 'parent')->hiddenInput(['value' => $get_parent_id])->label(false); ?>
        <?php endif; ?>
        <?php echo $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

        <?php echo $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

        <?php echo $form->field($model, 'description')->textarea(['rows' => 6]) ?>

        <?php echo $form->field($model, 'status')->dropdownList(\backend\modules\content\config\Constant::getTermStatus()); ?>
    </div>
    <div class="card-footer">
        <div class="mb-3">
            <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-raised btn-success' : 'btn btn-raised btn-primary']) ?>
            <?php if(!empty(q()->get('embed'))) : ?>
                <?php if($model->isNewRecord) : ?>
                    <input type="button" class="btn btn-raised btn-danger" onClick="window.parent.cancelOnCreate(window.parent.document.getElementById(window.name));" value="Cancel" />
                <?php else : ?>
                    <input type="button" class="btn btn-raised btn-danger" onClick="window.parent.cancelOnUpdate(window.parent.document.getElementById(window.name));" value="Cancel" />
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
    <?php
    $url = z()->urlManager->createUrl('content/term/dynamic?id=1');
    $csrf = z()->request->csrfToken;
    $parent = !empty($model->parent) ? $model->parent : 0;
    $js = <<<JS
        $(document).ready(function() {
            var value = $("#term-taxonomy_id").val();
            var url = '$url' + value;
          $.post(url ,{ _csrf: '$csrf' }, function( data ) {
                    if(data != ""){
                        $( "select#term-parent" ).html( data );
                        $( "select#term-parent" ).val('$parent');
                    }
                });
        });
JS;
    $this->registerJs($js, \yii\web\View::POS_READY);
    ?>
    <?php if($model->isNewRecord) : ?>
        <?php
        $this->registerJs('CopyString(\'#term-name\',\'#term-slug\',\'slug\');',\yii\web\View::POS_READY);
        ?>
    <?php endif; ?>

</div>