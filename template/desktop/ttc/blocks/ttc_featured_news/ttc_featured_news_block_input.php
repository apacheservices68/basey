<?php
/**
 * @author quocdaijr
 * @time 17:44, 08/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use yii\helpers\Html;
use common\models\pageblock\Block;
use template\desktop\ttc\blocks\ttc_featured_news\Constants;
use common\components\constants\object\Constant;
?>
<div name="div-block-content-<?php echo $block_model->id;?> row">
    <div class="col-md-12">
        <?php echo Html::radioList('Block[choice]',$block_model->choice,
            Constants::getChoices(), array( 'separator' => "  "));
        ?>
    </div>
    <div class="col-md-12" id="items-display">
        <?php echo Html::label(Block::getLabel($block_model,'Số lượng tin bài hiển thị'),''); ?>
        <?php echo Html::textInput("Block[items_display]", $block_model->items_display); ?>
    </div>
    <div class="col-md-12" id="display_type">
        <?= Html::label("Giao diện hiển thị: ", ''); ?>
        <?php
        foreach (Constants::getDisplayType() as $key => $val):?>
            <?php echo Html::radioList('Block[displayType]',$block_model->displayType,
                $val, array( 'separator' => "  ",'id' => $key,'style' => 'display:none;')); ?>
        <?php endforeach;?>&nbsp;
    </div>
    <div class="col-md-5" id="order">
        <?php echo Html::label(Block::getLabel($block_model,'Kiểu tin'),''); ?>
        <table class="table table-bordered table-hover" id="order-main" style="display: none">
            <thead>
            <tr>
                <th><?=t('frontend','Priority')?></th>
                <th><?=t('frontend','Number')?></th>
            </tr>

            </thead>
            <tbody>
            <?php
            foreach(Constant::getDisplayOrder() as $key => $val):?>
                <tr>
                    <td><?=$val?></td>
                    <td><?=Html::input('text','Block[order]['.$key.']' , isset($block_model->order[$key]) ? $block_model->order[$key] : '' , ['class'=>'form-control','maxlength' => 1])?></td>
                </tr>
            <?php endforeach;?>

            </tbody>
        </table>
        <table class="table table-bordered table-hover" id="order-detail" style="display: none">
            <thead>
            <tr>
                <th><?=t('frontend','Priority')?></th>
                <th><?=t('frontend','Number')?></th>
            </tr>

            </thead>
            <tbody>
            <?php
            foreach(Constants::getDisplayOrderDetail() as $key => $val):?>
                <tr>
                    <td><?=$val?></td>
                    <td><?=Html::input('text','Block[order]['.$key.']' , isset($block_model->order[$key]) ? $block_model->order[$key] : '' , ['class'=>'form-control','maxlength' => 1])?></td>
                </tr>
            <?php endforeach;?>

            </tbody>
        </table>
    </div>
    <div class="clearfix"></div>
</div>

<?php
$displayType = json_encode(Constants::getDisplayType() , JSON_UNESCAPED_UNICODE);

$choiceHome = Constants::CHOICE_HOME_PAGE;
$choiceCategory = Constants::CHOICE_CATEGORY;
$choiceDetail = Constants::CHOICE_DETAIL;
$choiceVideo = Constants::CHOICE_VIDEO;

$js = <<<JS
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
            if(choice_value === '$choiceHome' || choice_value === '$choiceCategory') {
                $('#order').show();
                $('#order-main').show();
                $('#order-detail').hide();
                $('#items-display').hide();
                $('input[name="Block[order][0]"]').val(0);
                // $('input[name="Block[order][1]"]').val(1);
                // $('input[name="Block[order][2]"]').val(1);
                // $('input[name="Block[order][3]"]').val(6);
            } else if(choice_value === '$choiceDetail') {
                $('#items-display').hide();
                $('#order').show();
                $('#order-main').hide();
                $('#order-detail').show();
                // $('input[name="Block[order][1]"]').val(1);
                // $('input[name="Block[order][2]"]').val(6);
            } else { 
                $('#order').hide();
                $('#items-display').show();
            }
            $('div#'+choice_value).show();
            if(update !== 1){
                $('div#'+choice_value+' label input:first').prop('checked',true);
                if (choice_value === '$choiceHome'){ 
                    $('input[name="Block[order][1]"]').val(1);
                    $('input[name="Block[order][2]"]').val(1);
                    $('input[name="Block[order][3]"]').val(6);
                } else if (choice_value === '$choiceDetail') {
                    $('input[name="Block[order][1]"]').val(1);
                    $('input[name="Block[order][2]"]').val(6);
                }
            }
        }
    };
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>