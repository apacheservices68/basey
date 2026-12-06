<?php
use common\models\pageblock\Block;
use template\mobile\ttcv2\blocks\ttc_mobile_detail\Constants;
use yii\helpers\Html;
?>
<style>
    #review{
        height:100%;
        width:100%;
        border: 1px solid #e85814;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-sm-6">
            <div class="hottopic row" name="div-block-content-<?php echo $block_model->id;?>">
                <div class="col-md-12">
                    <?= Html::label("Danh Sách hiển thị: "); ?>
                 <?php echo Html::radioList('Block[choice]',$block_model->choice, Constants::getChose(), array( 'separator' => "  ",'id' => 'block-choice')); ?>
                    <hr>
                </div>
<!--                <div class="col-md-6" id="sterm">-->
<!--                    --><?//= Html::label("Danh Mục hiển thị: "); ?>
<!--                    --><?//=  Html::dropDownList(
//                        'Block[term]', $block_model->term, Constants::getTerm(),
//                        ['class'=>'form-control',  $block_model->term => ['selected' => true]])
//                    ?>
<!--                </div>-->
<!--                <div class="region number col-md-12" id="region-number">-->
<!--                    --><?php //echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
<!--                    --><?php //echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number']); ?>
<!--                </div>-->
            </div>
        </div>
        <div class="col-sm-2">
            <h3>Preview</h3>
            <p id="blockshow"></p>
        </div>
        <div class="col-sm-4">
            <div id="review"></div>
        </div>

    </div>
</div>
<?php
$chose =$block_model->choice;
$js = <<<JS

JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

