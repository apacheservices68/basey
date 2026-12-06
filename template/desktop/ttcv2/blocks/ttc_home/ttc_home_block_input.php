<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */

use common\models\pageblock\Block;
use template\desktop\ttcv2\blocks\ttc_home\Constants;
use yii\helpers\Html;

?>
<style>
    #review {
        height: 100%;
        width: 100%;
        border: 1px solid #e85814;
    }
</style>
<script type="text/javascript" src="http://selectize.github.io/selectize.js/js/selectize.js"></script>
<link rel="stylesheet" type="text/css" href="http://selectize.github.io/selectize.js/css/selectize.default.css"/>
<div class="container">
    <div class="row">
        <div class="col-sm-6">
            <div class="hottopic row" name="div-block-content-<?php echo $block_model->id; ?>">
                <div class="col-md-12">
                    <?= Html::label("Danh Sách hiển thị: "); ?>
                    <?php echo Html::radioList('Block[choice]', $block_model->choice, Constants::getChose(), array('separator' => "  ", 'id' => 'block-choice')); ?>
                    <hr>
                </div>
                <div class="region number col-md-12" id="region-number">
                    <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
                    <?php echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number']); ?>
                </div>
                <div class="region number col-md-12" id="char-number">
                    <?php echo Html::label(Block::getLabel($block_model, 'Character number'), ''); ?>
                    <?php echo Html::textInput("Block[char_num]", $block_model->char_num, ['type' => 'number']); ?>
                </div>
                <hr>
                <div class="col-md-12" id="input-term">
                    <label for="inputCategory" class="col-sm-12 col-form-label">Nhập chuyên mục</label>
                    <div class="col-sm-12">
                        <?= Html::textInput(
                            'Block[term]',
                            $block_model->term,
                            ['class' => 'form-control', 'id' => 'term-field']
                        ) ?>
                    </div>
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
$chose = $block_model->choice;
$js = <<<JS
$('#term-field').selectize({  
    labelField: 'text', /*Hiển thị theo..*/
    valueField: 'id',  /*Lấy giá trị theo..*/
    searchField: ['text'],
    plugins: ['drag_drop','remove_button'],  /*Kéo thả và button x..*/
    delimiter: ',',  /*Phân cách = ,*/
    maxItems: 3,
    load: function (query, callback) {
          $.ajax({
                url: '/term/suggest-terms?q=' + encodeURIComponent(query),
                success: function (response) {
                    $('#term-field').options = response; 
                    callback(response); 
                }
            });
    },
    placeholder: 'Nhập chuyên mục'
});
   var choice= '$chose';
    Loadradio(choice);
    $('#region-number').hide();
    $('#input-term').hide();
    $('#char-number').hide()
$('#block-choice :radio').change(function(){
    var choice = $(this).val();
    Loadradio(choice);
});
function Loadradio(choice){
   switch (choice) {
     case '_top_feature':
       $("#review").html('<img src="https://i.imgur.com/iZiyjww.png">');
       $('#blockshow').text('');
       $('#region-number').show();
        $('#input-term').hide();
        $('#char-number').hide()
         $('#region-number').show();
       break; 
     case '_feature':
       $("#review").html('<img src="https://i.imgur.com/0j4t69y.png">');
       $('#blockshow').text('');
       $('#region-number').show();
        $('#input-term').hide();
        $('#char-number').hide()
           $('#region-number').hide();
       break; 
     case '_biemhoa':
       $("#review").html('<img src="https://i.imgur.com/ICJYzou.png">');
       $('#blockshow').text('');
       $('#region-number').show();
        $('#input-term').hide();
         $('#char-number').show();
       break;  
     case '_video':
        $('#region-number').show();
        $('#blockshow').text('');
        $('#input-term').hide();
        $('#char-number').hide()
       break; 
     case '_health':    
       $("#review").html('<img src="https://i.imgur.com/T6KRnmy.png">');
        $('#region-number').show();
        $('#blockshow').text('');
        $('#input-term').show();
        $('#char-number').hide()
       break; 
     case '_tintuc':
       $("#review").html('<img src="https://i.imgur.com/FW7imRM.png">');
       $('#region-number').show();
       $('#blockshow').text('');
        $('#input-term').hide();
        $('#char-number').hide()
       break; 
      case '_truyentranh':
       $("#review").html('<img src="https://i.imgur.com/8SBEh1w.png">');
       $('#region-number').show();
       $('#blockshow').text('');
       $('#input-term').hide();
       $('#char-number').hide()
       break;   
      case '_other_term':
       $("#review").html('<img src="https://i.imgur.com/rmaznRq.png">');
       $('#region-number').show();
       $('#blockshow').text('');
       $('#input-term').show();
       $('#char-number').hide()
       break;  
      case '_right_siderbar':
       $("#review").html('<img src="https://i.imgur.com/E3DbXWp.png">');
       $('#region-number').hide();
       $('#blockshow').text('');
        $('#input-term').hide();
        $('#char-number').hide()
       break;   
     default:
       break;
   }
}

JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

