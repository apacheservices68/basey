<?php
/**
 * @author : Loi Nguyen
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
use common\models\pageblock\Block;
use template\mobile\ttcv2\blocks\ttc_mobile_category\Constants;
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
                <div class="col-md-6" id="sterm">
                    <?= Html::label("Danh Mục hiển thị: "); ?>
                    <?=  Html::dropDownList(
                        'Block[term]', $block_model->term, Constants::getTerm(),
                        ['class'=>'form-control',  $block_model->term => ['selected' => true]])
                    ?>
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
$('#block-choice :radio').change(function(){
    var choice = $(this).val();
    Loadradio(choice);
});
function Loadradio(choice){
   switch (choice) {
     case '_feature':
       $("#review").html('<img src="https://i.imgur.com/3S32uT3.png">');
       $('#sterm').show();
       $('#blockshow').text('Dành cho các trang chuyên mục');
       break; 
     case '_newest_list_category':
       $("#review").html('<img src="https://i.imgur.com/b1rEfKQ.png">');
       $('#sterm').hide();
       $('#blockshow').text('Có thể chọn cho cả trang detail  theo list tin mới');
       break; 
     default:
       break;
   }
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

