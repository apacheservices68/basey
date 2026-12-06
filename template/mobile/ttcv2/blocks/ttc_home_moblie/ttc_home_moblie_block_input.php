<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use common\models\pageblock\Block;
use template\mobile\ttcv2\blocks\ttc_home_moblie\Constants;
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
        $("#review").html('<img src="https://i.imgur.com/EaKxUKL.png">');
        $('#sterm').hide();
        $('#blockshow').text('');
        break; 
      case '_caricature':
        $("#review").html('<img src="https://i.imgur.com/InG1Uas.png">');
        $('#sterm').show();
        $('#blockshow').text('');
        break; 
      case '_video':
        $("#review").html('<img src="https://i.imgur.com/EEHo9BD.png">');
         $('#sterm').show();
         $('#blockshow').text('');
        break; 
      case '_newsfun':
        $("#review").html('<img src="https://i.imgur.com/6CcvGOa.png">');
         $('#sterm').show();
         $('#blockshow').text('');
        break; 
      case '_customblock':
        $("#review").html('<img src="https://i.imgur.com/GeWfgVK.png">');
        $('#sterm').show();
        $('#blockshow').text('Customblock chứa các danh mục con của Tin Tức Cười.');
        break; 
      case '_truyentranh':
        $("#review").html('<img  src="https://i.imgur.com/YRJKIWh.png">');
        $('#blockshow').text('');
        break; 
       case '_health':
        // $("#review").html('<img  src="https://i.imgur.com/YRJKIWh.png">');
        $('#blockshow').text('');
        break;   
      default:
        break;
    }
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

