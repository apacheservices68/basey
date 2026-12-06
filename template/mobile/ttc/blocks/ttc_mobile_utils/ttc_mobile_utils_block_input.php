<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 27/03/2019
 * Time: 14:41
 */
use yii\helpers\Html;
use template\mobile\ttc\blocks\ttc_mobile_utils\Constants;
?>
<div name="div-block-content-<?php echo $block_model->id;?> row">
    <div class="col-md-12">
        <?php echo Html::radioList('Block[choice]',isset($block_model->choice) ? $block_model->choice : Constants::CHOICE_TITLE_BAR,
            Constants::getChoices(), array( 'separator' => "  "));
        ?>
    </div>
    <div class="clear"></div>
    <div class="col-md-12" id="display_type" style="display: none;">
        <?= Html::label("Giao diện hiển thị: ", ''); ?>
        <?php
        foreach(Constants::getDisplayType() as $key => $val):?>
            <?php echo Html::radioList('Block[displayType]',$block_model->displayType,
                $val, array( 'separator' => "  ",'id' => $key,'style' => 'display:none;')); ?>
        <?php endforeach;?>
    </div>
</div>
<?php
$displayType = json_encode(Constants::getDisplayType() , JSON_UNESCAPED_UNICODE);
$choiceTitleBar = Constants::CHOICE_TITLE_BAR;

$script = <<<JS
    var display = JSON.parse('$displayType');
    $(document).ready(function(e){
        workflowUtil($('input[name="Block[choice]"]:checked').val() , display,1);
    });
    $(document).on('click','input[name="Block[choice]"]',function(event){
        workflowUtil($(this).val() , display ,0 );
    });
    var workflowUtil = function(choice , display , update){
        var choice_value = choice;
        if($.inArray(choice_value ,display)){
            $('#display_type').children('div').hide();
            if( choice_value == '$choiceTitleBar') {
                $('#display_type').show();
            } else {
                $('#display_type').hide();
            }
            $('div#'+choice_value).show();
            if(update !== 1)
                $('div#'+choice_value+' label input:first').prop('checked',true);
        }
    };
JS;
$this->registerJs($script , \yii\web\View::POS_END);
?>