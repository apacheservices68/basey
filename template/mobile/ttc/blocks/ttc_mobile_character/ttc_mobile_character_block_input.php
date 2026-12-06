<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 09:39
 */
use yii\helpers\Html;
use common\models\pageblock\Block;
use template\mobile\ttc\blocks\ttc_mobile_character\Constants;
?>

<div name="div-block-content-<?php echo $block_model->id;?>">

    <div class="row">
        <div class="col-sm-2">
            <?= Html::label(Block::getLabel($block_model, 'html'), ['for' => 'pagedynamic-html'])?>
        </div>
        <div class="region col-md-12" id="region-title">
            <?php echo Html::label(Block::getLabel($block_model,'Tiêu đề'),''); ?>
            <?php echo Html::textInput("Block[title]", $block_model->title); ?>
            <?php
            /** @var \yii\bootstrap4\ActiveForm $form */
            ?>
            <?php echo $form->errorSummary($model); ?>
        </div>
    </div>
    <div class="clear"></div>
    <div class="col-sm-10">
        <div class="form-group field-display_type_option has-success">
            <?= Html::label("Hiển thị theo: ", ''); ?>
            <?= Html::radioList('Block[choice]', $block_model->choice, Constants::getChoice()) ?>
            <div class="help-block"></div>
        </div>
    </div>
    <div class="clear"></div>
    <div class="col-md-12" id="divNewsType" style="display: none;">
        <?= Html::label("Loại tin hiển thị: ", ''); ?>
        <?php
        foreach (Constants::getNewsType() as $key => $val):?>
            <?php echo Html::radioList('Block[newsType]', $block_model->newsType,
                $val, array('separator' => "  ", 'id' => $key)); ?>
        <?php endforeach; ?>
    </div>
    <div class="clear"></div>
    <div class="region number col-md-12" id="region-number" style="display: none">
        <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
        <?php echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number']); ?>
    </div>
    <div class="clear"></div>
</div>
<?php

$newsType = json_encode(Constants::getNewsType(), JSON_UNESCAPED_UNICODE);

$choiceProfileTitle = Constants::CHOICE_PROFILE_TITLE;
$choiceProfileDetail = Constants::CHOICE_PROFILE_DETAIL;
$choiceListChar = Constants::CHOICE_LIST_CHAR;
$choiceListMostChar = Constants::CHOICE_LIST_MOST_CHAR;
$choiceListCharRelated = Constants::CHOICE_LIST_CHAR_RELATED;
$choiceNewsChar = Constants::CHOICE_NEWS_CHAR;

$newsHighlight = Constants::NEWS_HIGHLIGHT_VS_NEWEST;
$newsNewest = Constants::NEWS_NEWEST;

$newsByLike = Constants::NEWS_BY_LIKE;
$newsByFollow = Constants::NEWS_BY_FOLLOW;
$newsByView = Constants::NEWS_BY_VIEW;


$js = <<<JS
var newsType = JSON.parse('$newsType');
    $(document).ready(function(e){
        workflowUtil($('input[name="Block[choice]"]:checked').val() , newsType, 1);
    });
    $(document).on('click','input[name="Block[choice]"]',function(event){
        workflowUtil($(this).val() , newsType ,0 );
    });
    var workflowUtil = function(choice , newsType , update){
        var choice_value = choice;
        if($.inArray(choice_value ,newsType)){
            $('#divNewsType').children('div').hide();
            if(choice_value === '$choiceProfileDetail' || choice_value === '$choiceProfileTitle') {
                $('#divNewsType').hide();
                $('#region-number').hide();
            } else {                 
                $('#divNewsType').show();
                $('#region-number').show();
            }
            if (choice_value === '$choiceNewsChar'){
                $('input[name="Block[number]"]').val(5);
            } 
            if (choice_value === '$choiceListCharRelated'){
                $('input[name="Block[number]"]').val(6);
            } 
            if (choice_value === '$choiceListChar'){
                $('input[name="Block[number]"]').val(12);
            } 
            if (choice_value === '$choiceListMostChar'){
                $('input[name="Block[number]"]').val(5);
            } 
        }
        $('div#'+choice_value).show();
        if(update !== 1){
            $('div#'+choice_value+' label input:first').prop('checked',true);
        }
    };
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

