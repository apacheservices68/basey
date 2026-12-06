<?php
use yii\helpers\Html;
?>
<div name="div-block-content-<?php echo $block_model->id;?>">
    <div class="row">
        <div class="col-sm-10">
            <div class="form-group field-display_type_option has-success">
                <?= Html::radioList('Block[choice]', $block_model->choice, \template\desktop\ttc\blocks\preview_ttc\Constants::getChoice()) ?>
                <div class="help-block"></div>
            </div>
        </div>
    </div>
    <div class="clear"></div>
    <div class="clear"></div>
</div>