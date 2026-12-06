<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use common\models\pageblock\Block;
use template\constants\ttc\TtcConstants;
use template\mobile\ttcv2\blocks\ttc_common_moblie\Constants;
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
                <div class="col-md-12">
                    <br>
                    <div class="col-md-6" id="list_news">
                        <?php echo Html::label(Block::getLabel($block_model, 'Hiển thị Danh Sách tin:'), ''); ?>
                        <?=  Html::dropDownList(
                            'Block[news_Type]', $block_model->news_Type,Constants::getListType(),
                            ['class'=>'form-control',  $block_model->news_Type => ['selected' => true]])
                        ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
                        <?php echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number']); ?>
                    </div>
                    <div class="col-md-6" id="ischar">
                        <?php echo Html::label(Block::getLabel($block_model, 'Hiển thị nhân vật:'), ''); ?>
                        <?=  Html::dropDownList(
                            'Block[charshow]', $block_model->charshow, [1=>'Có',0=>'Không'],
                            ['class'=>'form-control',  $block_model->charshow => ['selected' => true]])
                        ?>
                    </div>
                    <div class="col-md-6" id="typechar">
                        <?php echo Html::label(Block::getLabel($block_model, 'Hiển thị nhân vật theo:'), ''); ?>
                        <?=  Html::dropDownList(
                            'Block[char_Type]', $block_model->char_Type, [TtcConstants::LIKE=>'Like',TtcConstants::FOLLOW=>'Follow'],
                            ['class'=>'form-control',  $block_model->char_Type => ['selected' => true]])
                        ?>
                    </div>
                    <div class="col-md-6" id="isTitle">
                        <?php echo Html::label(Block::getLabel($block_model, 'Hiển thị Tên Danh Mục:'), ''); ?>
                        <?=  Html::dropDownList(
                            'Block[isCate]', $block_model->isCate, [1=>'Có',0=>'Không'],
                            ['class'=>'form-control',  $block_model->isCate => ['selected' => true]])
                        ?>
                    </div>
                </div>
                <div class="col-md-12" id="stype">
                    <?= Html::label("Tùy Chọn HIển Thị:"); ?>
                    <?php echo Html::radioList('Block[slideType]',$block_model->slideType, Constants::getChosePage(), array( 'separator' => "  ",'id' => 'choice_page')); ?>
                    <hr>
                </div>
            </div>
        </div>
        <div class="col-sm-2">
            <h3>Preview</h3>
            <b style="color: red">Các checkbox đang là giá trị default nếu kế thừa từ block khác, vui lòng check lại khi thêm block.</b>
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
    $('#ischar').hide();
    $('#typechar').hide();
    $('#isTitle').hide();
    $('#list_news').hide();
$('#block-choice :radio').change(function(){
    var choice = $(this).val();
    Loadradio(choice);
});
$('#choice_page :radio').change(function() {
    var choice = $(this).val();
    if(choice=='_slider_home'){
          $("#review").html('<img src="https://i.imgur.com/EaKxUKL.png">');
          $('#blockshow').text('Danh Mục mặc định : Nổi Bật Home');
          $('#isTitle').hide()
          $('#sterm').show();
          $('#list_news').hide();
    }else if(choice=='_slider_biemhoa'){
          $("#review").html('<img src="https://i.imgur.com/5znCHXJ.png">');
          $('#blockshow').text('Feature,Slide');
          $('#isTitle').hide();
          $('#sterm').hide();
          $('#list_news').hide();
    }else if(choice=='_slider_comic'){
          $("#review").html('<img src="https://i.imgur.com/bcUZEHh.png">');
          $('#blockshow').text('Slide,Feature');
          $('#isTitle').hide();
          $('#sterm').hide();
          $('#list_news').hide();
    }else {
          $("#review").html('<img src="https://i.imgur.com/BP4uwLp.png">');
          $('#blockshow').text('Danh Mục mặc định : Hiển thị theo danh mục');
          $('#isTitle').show();
          $('#sterm').hide();
           $('#list_news').hide();
    }
})
function Loadradio(choice){
    switch (choice) {
      case '_feature_slider':
            $("#review").html('<img src="https://i.imgur.com/EaKxUKL.png">');
            $('#blockshow').text('');
            $('#stype').show();
            $('#sterm').show();
            $('#ischar').hide();
            $('#typechar').hide();
             $('#list_news').hide();
        break;
      case '_list_child':
            $("#review").html('<img src="https://i.imgur.com/b1rEfKQ.png">');
            $('#blockshow').text('Hiển thị danh sách tin');
            $('#stype').hide();
            $('#typechar').hide();
            $('#sterm').hide();
            $('#ischar').show();
            $('#isTitle').hide()
             $('#list_news').show();
        break;   
      case '_list_char':
            $("#review").html('<img src="https://i.imgur.com/roQ67Vc.png">');
            $('#blockshow').text('Hiển thị danh sách Nhân vật');
            $('#stype').hide();
            $('#sterm').hide();
            $('#ischar').hide();
            $('#typechar').show();   
             $('#list_news').hide();
        break;    
      default:
        break;
    }
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

