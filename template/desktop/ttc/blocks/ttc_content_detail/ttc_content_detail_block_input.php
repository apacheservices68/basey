<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 10/01/2019
 * Time: 17:28
 */
use yii\helpers\Html;
use template\desktop\ttc\blocks\ttc_content_detail\Constants;
?>
<div name="div-block-content-<?php echo $block_model->id;?>">
    <div class="row">
        <div class="col-sm-10">
            <div class="form-group field-display_type_option has-success">
                <?= Html::radioList('Block[choice]', $block_model->choice, \template\desktop\ttc\blocks\ttc_content_detail\Constants::getChoice()) ?>
                <div class="help-block"></div>
            </div>
        </div>
    </div>
    <div class="clear"></div>
    <div class="region number col-md-12" id="region-number" style="display: none">
        <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
        <?php echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number']); ?>
    </div>
    <div class="clear"></div>
</div>
<?php
$choiceContent = Constants::DETAIL_CONTENT;
$choiceHeader = Constants::DETAIL_HEADER;
$choiceListMore = Constants::DETAIL_LIST_MORE;

$js = <<<JS
    $(document).ready(function(e){
        workflowUtil($('input[name="Block[choice]"]:checked').val(), 1);
    });
    $(document).on('click','input[name="Block[choice]"]',function(event){
        workflowUtil($(this).val() ,0 );
    });
    var workflowUtil = function(choice, update){
        if (choice == '$choiceListMore'){
            $('#region-number').show();
            $('input[name="Block[number]"]').val(4);
        } else {             
            $('#region-number').hide();
        }
        if(update !== 1){
            $('div#'+choice_value+' label input:first').prop('checked',true);
        }
    };
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>
