<?php
/**
 * @author : QHoi
 * @time ../11/2019
 * @package : template\desktop\ttcv2
 */
use common\models\pageblock\Block;
use template\desktop\ttcv2\blocks\ttc_detail\Constants;
use yii\helpers\Html;
?>
<style>
    #review{
        height:100%;
        width:100%;
        border: 1px solid #e85814;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-sm-6">
            <div class="hottopic row" name="div-block-content-<?php echo $block_model->id;?>">
                <div class="col-md-12">
                    <?= Html::label("Danh Sách hiển thị: "); ?>
                 <?php echo Html::radioList('Block[choice]',$block_model->choice, Constants::getChose(), array( 'separator' => "  ",'id' => 'block-choice')); ?>
                    <hr>
                </div>
                <div class="region number col-md-12" id="region-number">
                    <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
                    <?php echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number']); ?>
                </div>
            </div>
        </div>
        <div class="col-sm-2">
            <h3>Preview</h3>
            <p id="blockshow"></p>
        </div>
        <div class="col-sm-4">
            <div id="review"></div>
        </div>

    </div>
</div>
<?php
$chose =$block_model->choice;
$js = <<<JS
   var choice= '$chose';
    Loadradio(choice);
    $('#region-number').hide();
$('#block-choice :radio').change(function(){
    var choice = $(this).val();
    Loadradio(choice);
});
function Loadradio(choice){
   switch (choice) {
     case '_header':
       $("#review").html('<img src="https://i.imgur.com/hl4VWow.png">');
          $('#region-number').hide();
       break; 
       case '_select':
       $("#review").html('<img src="https://i.imgur.com/hl4VWow.png">');
          $('#region-number').hide();
       break; 
       case '_related':
       $("#review").html('<img src="https://i.imgur.com/hl4VWow.png">');
          $('#region-number').show();
       break; 
     default:
       break;
   }
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

