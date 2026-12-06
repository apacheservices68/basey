<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 11:04
 */
use yii\helpers\Html;
use ttc\models\tag\Tag;
use common\models\pageblock\Block;
use template\desktop\ttc\blocks\ttc_user\Ttc_UserBLock;
use backend\assets\Select2Asset;
use template\desktop\ttc\blocks\ttc_user\Constants;
Select2Asset::register($this);
?>
<style type="text/css">
    #Block_displayType input, #Block_choice input, #Block_layout input{float:left;margin-right:10px;}
    #Block_displayType label, #Block_choice label, #Block_layout label{float:left;margin-right:10px;}
    .hottopic {}
    .hottopic .region{width: 269px; float: left; margin-right: 20px;}
    .hottopic .region input[type=text] {width: 269px;}
    .hottopic .region.tag_id, .hottopic .region.term_id {margin-right: 0; width: 279px;}
    .hottopic .region .txt_tag_fields, .hottopic .region .txt_term_fields{width: 100%;}
    .hottopic .region .txt_tag_fields .select2-choice, .hottopic .region .txt_term_fields .select2-choice {height: 25px; border-radius: 0;}
    table {
        border-collapse: collapse;
        border-spacing: 0;
        width: 100%;
        border: 1px solid #ddd;
    }
    #des{
        color: red;
    }
    th, td {
        text-align: left;
        padding: 8px;
    }

    tr:nth-child(even){background-color: #f2f2f2}
</style>

<div class="hottopic row" name="div-block-content-<?php echo $block_model->id;?>">
    <div class="col-md-12">
        <?= Html::label("Danh Sách hiển thị: ", ''); ?>
        <?php echo Html::radioList('Block[choice]',$block_model->choice,Constants::getChoices(), array( 'separator' => "  ",'id' => 'block-choice')); ?>
        <span id="des"></span>
        <div id="review"></div>
    </div>
    <div class="clear"></div>
</div>
<?php
$js = <<<JS
      $('#block-choice :radio').change(function(){
    var choice = $(this).val();
    if (choice =='detail_profile') {
        $('#region-title').show();
        $('#region-number').hide();
        $('#des').html('User block: Info');
        $('#region-tag').hide();  
         $("#review").html('<img style=" height:30%;width:30%" src="https://imgbbb.com/images/2019/04/22/infor2.png">');
        $("#review").show();
    }else if (choice =='left_profile') {
        $('#region-number').hide();
        $('#region-title').hide();
        $('#des').html('User block: Avatar User');
        $('#region-tag').hide();
        $("#review").html('<img style=" height:10%;width:10%" src="https://imgbbb.com/images/2019/04/22/hinhdaidienr.png">');
        $("#review").show();
    }else {
        return fasle;
    }
});
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>
