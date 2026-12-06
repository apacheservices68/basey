<?php
use yii\helpers\Html;
use  template\desktop\ttc\blocks\ttc_iframe\ConstantIframe;
?>
<div class="container">
    <div class="row">
        <div class="col-sm-6">
            <div class="hottopic row" name="div-block-content-<?php echo $block_model->id;?>">
                <div class="col-md-12">
                    <div id="number1" class="form-group row">
                        <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model,'number1'),'inputNumber',['class' => 'col-sm-4 col-form-label']); ?>
                        <div class="col-sm-10">
                            <?= Html::input('text','Block[number1]',$block_model->number1,['class' => 'form-control', 'id' => 'num1','placeholder'=>'1 Tin'])?>
                        </div>
                    </div>
                    <div  id="number2" class="form-group row">
                        <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model,'number2'),'inputNumber',['class' => 'col-sm-4 col-form-label']); ?>
                        <div class="col-sm-10">
                            <?= Html::input('text','Block[number2]',$block_model->number2,['class' => 'form-control', 'id' => 'num2','placeholder'=>'1 Tin'])?>
                        </div>
                    </div>
                    <div  id="number3" class="form-group row">
                        <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model,'number3'),'inputNumber',['class' => 'col-sm-4 col-form-label']); ?>
                        <div class="col-sm-10">
                            <?= Html::input('text','Block[number3]',$block_model->number3,['class' => 'form-control', 'id' => 'num3','placeholder'=>'1 Tin'])?>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-10">
                            <?php echo Html::radioList('Block[chose]',$block_model->chose,ConstantIframe::getChose(), array( 'separator' => "  ",'id' => 'block-choice')); ?>
                        </div>
                    </div>
               </div>
         </div>

        </div>
        <div class="col-sm-2">
            <h3>Preview</h3>
            <p id="info">Hãy chọn layout theo từng block iframe</p>
            <p id="blockshow"></p>
        </div>
        <div class="col-sm-4">
            <div id="review"></div>
        </div>

    </div>
</div>
<?php
$chose =$block_model->chose;
$js = <<<JS
    $('#number1').hide();
    $('#number2').hide();
    $('#number3').hide();
   var choice= '$chose';
    Loadradio(choice);
$('#block-choice :radio').change(function(){
    var choice = $(this).val();
    Loadradio(choice);
});
function Loadradio(choice){
      if (choice =='_iframe') {
        $('#number1').show();
        $('#number2').show();
        $('#number3').show();
        $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/9z4nvgm.png">');
    }else if (choice =='_iframe_2') {
        $('#number1').show();
        $('#number2').show();
        $('#number3').show();
        $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/ymWKBxS.png">');
    }else {
        $('#number1').show();
        $('#number2').hide();
        $('#number3').hide();
        $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/7ONFubX.png">');
    }
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

