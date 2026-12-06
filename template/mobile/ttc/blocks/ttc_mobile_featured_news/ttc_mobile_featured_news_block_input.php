<?php
/**
 * @author quocdaijr
 * @time 15:59, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use yii\helpers\Html;
use common\models\pageblock\Block;
use template\mobile\ttc\blocks\ttc_mobile_featured_news\Constants;
use common\components\constants\object\Constant;
?>
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div name="div-block-content-<?php echo $block_model->id;?> row">
                    <div class="col-md-12">
                        <?php echo Html::radioList('Block[choice]',isset($block_model->choice) ? $block_model->choice : Constants::CHOICE_HOME_PAGE,
                            Constants::getChoices(), array( 'separator' => "  "));
                        ?>
                    </div>
                    <div class="clear"></div>
                    <br>
                    <div class="col-md-12" id="items-display">
                        <?php echo Html::label(Block::getLabel($block_model,'Số lượng tin bài hiển thị'),''); ?>
                        <?php echo Html::textInput("Block[items_display]", isset($block_model->items_display) ? $block_model->items_display : 1 ); ?>
                    </div>
                    <hr>
                    <div class="col-md-12 new-type" id="region-prior">
                        <?= Html::label("Kiểu tin hiển thị ", ''); ?>
                        <?php echo Html::radioList('Block[newsPrior]', isset($block_model->newsPrior) ? $block_model->newsPrior : Constant::DISPLAY_ORDER_LEVEL_1, Constants::getChoseHomePage(), array('separator' => "  ")); ?>
                    </div>
                    <div class="col-md-12 new-type" id="region-primary">
                        <?= Html::label("Kiểu tin hiển thị ", ''); ?>
                        <?php echo Html::radioList('Block[newsPrimary]', isset($block_model->newsPrimary) ? $block_model->newsPrimary : Constant::TERM_ORDER_PRIMARY_4, Constant::getTermOrder(), array('separator' => "  ")); ?>
                    </div>
                    <div class="clear"></div>
                    <hr>
                    <div id="list-input" class="form-group row">
                        <div class="col-xs-4">
                            <label for="ex1">List Nổi bật 3</label>
                            <?php echo Html::textInput("Block[numNb3]", isset($block_model->numNb3) ? $block_model->numNb3 : 1); ?>
                        </div>
                        <div class="col-xs-4">
                            <label for="ex2">List child Biếm họa</label>
                            <?php echo Html::textInput("Block[numBh]", isset($block_model->numBh) ? $block_model->numBh : 1); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-2">
                <h3>Preview</h3>
                <p id="info"></p>
                <p id="blockshow"></p>
            </div>
            <div class="col-sm-4">
                <div id="review"></div>
            </div>

        </div>
    </div>

<?php

$choiceCategory = Constants::CHOICE_CATEGORY;
$choiceCategory2 = Constants::CHOICE_CATEGORY_2;
$choiceHome = Constants::CHOICE_HOME_PAGE;

$js = <<<JS
    $(document).ready(function(e){
        workflowUtil($('input[name="Block[choice]"]:checked').val() ,1);
    });
    $(document).on('click','input[name="Block[choice]"]',function(event){
        workflowUtil($(this).val() ,0 );
    });
    var workflowUtil = function(choice , update){
        var choice_value = choice;
            if(choice_value === '$choiceHome') {
                $("#review").html('<img style=" height:100%;width:100%" src=" https://i.imgur.com/LisTAvj.png">');
                $('input[name="Block[items_display]"]').val(1);
                $('#items-display').hide();
                $('#region-prior').show();
                $('#region-primary').hide();
                $('#list-input').show();
            } else if (choice_value === '$choiceCategory') {
                 $("#review").html('<img style=" height:50%;width:50%" src="https://i.imgur.com/9LTjIHc.png">');
                $('input[name="Block[items_display]"]').val(1);
                $('#items-display').show();
                $('#region-prior').hide();
                $('#region-primary').show();
                 $('#list-input').hide();
            }else {
                 $("#review").html('<img style=" height:50%;width:50%" src="https://i.imgur.com/c7LOmTZ.png">');
                     $('input[name="Block[items_display]"]').val(6);
                     $('#items-display').show();
                     $('#region-prior').hide();
                     $('#region-primary').hide();
                     $('#list-input').hide();
                } 
            
        if(update !== 1){
            $('div#'+choice_value+' label input:first').prop('checked',true);
        }
    };
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>