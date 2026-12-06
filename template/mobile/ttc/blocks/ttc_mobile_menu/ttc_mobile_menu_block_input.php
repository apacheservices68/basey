<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 15:10
 */
?>
<?php
use yii\helpers\Html;
use common\models\pageblock\Block;
use template\mobile\ttc\blocks\ttc_mobile_menu\TtcMobileMenuBlock;
?>

<div name="div-block-content-<?php echo $block_model->id;?>">

    <div class="row">
        <div class="col-sm-2">
            <?= Html::label(Block::getLabel($block_model, 'display_device'), ['for' => 'pagedynamic-display_type'])?>
        </div>
        <div class="col-sm-10">
            <div class="form-group field-display_type_option has-success">
                <?= Html::radioList('Block[display_device]', $block_model->display_device, [1=>'Mobile']) ?>
                <div class="help-block"></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">
            <?= Html::label(Block::getLabel($block_model, 'menu_id'), ['for' => 'pagedynamic-layout']) ?>
        </div>
        <div class="col-sm-10">
            <div class="form-group field-layout_select required">
                <?=  Html::dropDownList("Block[menu_id]",
                    $block_model->menu_id,
                    TtcMobileMenuBlock::findMenu(),
                    ['id'=>'Block-menu_id', 'class'=>'form-control']); ?>
                <div class="help-block"></div>
            </div>
        </div>
    </div>
</div>
