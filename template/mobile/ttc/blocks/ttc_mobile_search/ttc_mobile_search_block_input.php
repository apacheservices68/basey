<?php
use yii\helpers\Html;
use template\mobile\ttc\blocks\ttc_mobile_search\Constants;
?>
<div name="div-block-content-<?php echo $block_model->id;?>">
    <div class="row">
        <div class="col-sm-10">
            <div class="form-group field-display_type_option has-success">
                <?= Html::radioList('Block[choice]', $block_model->choice, Constants::getChoices()) ?>
                <div class="help-block"></div>
            </div>
        </div>
    </div>
</div>