<?php

use yii\helpers\Html;
use richardfan\widget\JSRegister;

/* @var $this yii\web\View */
/* @var $model common\models\Resource */

$this->title = 'Update Resource: '. $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Resources', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
    <div class="resource-update">

        <h1><?= Html::encode($this->title) ?></h1>

        <?= $this->render('_render', [
            'model' => $model,
            'thumb' => env('RESOURCE_URL'). DIRECTORY_SEPARATOR . 'temp'. DIRECTORY_SEPARATOR. $model->path
        ]) ?>

    </div>

<?php JSRegister::begin([
    'position' => \yii\web\View::POS_END
]); ?>
    <script>
        function update_rs(id){
            // var formData = $("#resource_form_"+id).serialize();
            $.ajax({
                url: 'ajax-update?id='+ id,
                dataType: "json",
                data: $("#resource_form_"+id).serialize(),
                type: "POST",
                success: function(data) {
                    if(data == true)
                        alert('Update success!');
                    else alert('Fail!');
                },
                error: function(data){
                    console.log(data);
                }
            });
        }
        function delete_rs(id){
            $.ajax({
                url: 'image-delete?id='+ id,
                type: "GET",
                success: function(data) {
                    if(data == 'true')
                        window.location.href = 'index';
                    else alert("Fail!");
                },
                error: function(data){
                    console.log(data);
                }
            });
        }
    </script>
<?php JSRegister::end(); ?>