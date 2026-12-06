<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 24/12/2018
 * Time: 10:43
 */

use yii\helpers\Html;
use common\models\pageblock\Block;
?>

<div name="div-block-content-<?php echo $block_model->id;?>">

    <div class="row">
        <div class="col-sm-2">
            <?= Html::label(Block::getLabel($block_model, 'display_device'), ['for' => 'pagedynamic-display_type'])?>
        </div>
        <div class="col-sm-10">
            <div class="form-group field-display_type_option has-success">
                <?= Html::radioList('Block[display_device]', $block_model->display_device, [1=>'Desktop', 2=>'Mobile']) ?>
                <div class="help-block"></div>
            </div>
        </div>
    </div>
</div>