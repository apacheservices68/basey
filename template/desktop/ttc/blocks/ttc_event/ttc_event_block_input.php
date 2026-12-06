<?php
/**
 * Created by PhpStorm.
 * User: thanhdanpc
 * Date: 28/03/2019
 * Time: 15:29
 */
?>
<?php
use yii\helpers\Html;
use backend\assets\Select2Asset;
use template\desktop\ttc\blocks\ttc_event\Constants;
Select2Asset::register($this);
?>
<style>
    .hottopic .region {
        width: 269px;
        float: left;
        margin-right: 20px;
    }

    .hottopic .region input[type=text] {
        width: 269px;
    }
</style>
<div name="div-block-content-<?php echo $block_model->id;?>">
    <div class="col-md-12">
        <?= Html::label("Hiển thị vi trí: ", ''); ?>
        <?php echo Html::radioList('Block[choice]', $block_model->choice, Constants::getChoice(), array('separator' => "  ", 'id' => 'block-choice')); ?>
    </div>
    <div class="clear"></div>
    <div class="clear"></div>

    <div class="region number col-md-12" id="region-number">
        <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model,'Số tin hiển thị'),''); ?>
        <?php echo Html::textInput("Block[number]", $block_model->number,['type' => 'number']); ?>
    </div>
</div>

<?php
$list_object_by_event = Constants::LIST_OBJECT_BY_EVENT;
$event_detail = Constants::EVENT_DETAIL;
$related_event = Constants::RELATED_EVENT;

$js = <<<JS
    $(document).ready(function(e){
        workflowUtil($('input[name="Block[choice]"]:checked').val(), 1);
    });
    $(document).on('click','input[name="Block[choice]"]',function(event){
        workflowUtil($(this).val(),0);
    });
    var workflowUtil = function(choice, update){
        switch (choice) {
          case '$event_detail':
              $('#region-number').hide();
              $('input[name="Block[number]').val('');
              break;
          case '$list_object_by_event':
              $('#region-number').show();
              $('input[name="Block[number]').val(10);
              break;
          case '$related_event':
              $('#region-number').show();
              $('input[name="Block[number]').val(6);
              break;
          default:
              break;
        }
    };
JS;
$this->registerJS($js, \yii\web\View::POS_END);

