<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use common\models\pageblock\Block;
use template\desktop\ttcv2\blocks\ttc_category\Constants;
use yii\helpers\Html;
?>
<style>
    #review{
        height:100%;
        width:100%;
        border: 1px solid #e85814;
    }
</style>
<script type="text/javascript" src="http://selectize.github.io/selectize.js/js/selectize.js"></script>
<link rel="stylesheet" type="text/css" href="http://selectize.github.io/selectize.js/css/selectize.default.css" />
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
    $('#region-number').show();
$('#block-choice :radio').change(function(){
    var choice = $(this).val();
    Loadradio(choice);
});
function Loadradio(choice){
   switch (choice) {
     case 'cate_top_feature':
       $("#review").html('<img src="https://i.imgur.com/X2Fyuoj.png">');
       $('#blockshow').text('');
       $('#region-number').show();
       break; 
     case 'list_default':
       $("#review").html('<img src="https://i.imgur.com/D4UazKP.png">');
       $('#blockshow').text('');
       $('#region-number').show();
       break; 
     case 'list_biemhoa':
       $("#review").html('<img src="https://i.imgur.com/HzoHFdX.png">');
       $('#blockshow').text('');
       $('#region-number').show();
         break;  
     case 'list_comic':
       $("#review").html('<img src="https://i.imgur.com/fQoLIdw.png">');
       $('#blockshow').text('');
       $('#region-number').show();
       break;   
     case '_list_character':
       $("#review").html('<img src="https://i.imgur.com/viGuA7i.png">');
       $('#blockshow').text('');
       $('#region-number').show();
       break; 
     case '_left_ad':
       $("#review").html('<img src="https://i.imgur.com/t4XakWQ.png">');
       $('#blockshow').text('');
       $('#region-number').show();
       break; 
     default:
       break;
   }
}

JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

