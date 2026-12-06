<?php
use yii\helpers\Html;
?>
<div name="div-block-content-<?php echo $block_model->id;?>">
    <div class="container-fluid">mobile
        <div class="row">
            <div class="col-md-12">
                <div class="form-group row">
                    <div id="num1" class="form-group row">
                        <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model,'number1'),'inputNumber',['class' => 'col-sm-2 col-form-label']); ?>
                        <div class="col-sm-10">
                            <?= Html::input('text','Block[number1]',$block_model->number1,['class' => 'form-control', 'id' => 'input-number','placeholder'=>'1 tin'])?>
                        </div>
                    </div>
                    <div id="num2" class="form-group row">
                        <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model,'number2'),'inputNumber',['class' => 'col-sm-2 col-form-label']); ?>
                        <div class="col-sm-10">
                            <?= Html::input('text','Block[number2]',$block_model->number2,['class' => 'form-control', 'id' => 'input-number','placeholder'=>'1 tin'])?>
                        </div>
                    </div>
                    <div id="num3" class="form-group row">
                        <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model,'number3'),'inputNumber',['class' => 'col-sm-2 col-form-label']); ?>
                        <div class="col-sm-10">
                            <?= Html::input('text','Block[number3]',$block_model->number3,['class' => 'form-control', 'id' => 'input-number','placeholder'=>'2 tin'])?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
