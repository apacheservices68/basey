<?php
use yii\bootstrap4\Html;
use common\components\data\ConstantDefine;
use backend\modules\pb\models\pb\Block;
?>
<div name="div-block-content-<?php echo $block_model->id;?>">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group field-display_type_option has-success">
                <?= Html::radioList('Block[choice]', $block_model->choice, ConstantDefine::getAvailableContentType()) ?>
                <div class="help-block"></div>
            </div>
        </div>

    <!--    <div class="clear"></div>-->
        <div class="region number col-md-12" >
            <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
            <?php echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number' , 'class'=> 'form-control']); ?>
        </div>

    <!--    <div class="clear"></div>-->

        <div class="col-md-12">
            <?= Html::dropDownList('Block[viewFile]',$block_model->viewFile,\template\desktop\news\blocks\detail\Constant::getViews(),['class' => 'form-control']);?>
        </div>
    </div>
</div>
