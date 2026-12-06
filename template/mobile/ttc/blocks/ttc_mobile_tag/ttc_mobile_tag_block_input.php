<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 11:04
 */
use yii\helpers\Html;
use ttc\models\tag\Tag;
use common\models\pageblock\Block;
use template\mobile\ttc\blocks\ttc_mobile_tag\Ttc_mobile_tagBLock;
use backend\assets\Select2Asset;
use template\mobile\ttc\blocks\ttc_mobile_tag\Constants;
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
    <div class="region col-md-12" id="region-title">
        <?php echo Html::label(Block::getLabel($block_model,'Tiêu đề'),''); ?>
        <?php echo Html::textInput("Block[title]", $block_model->title); ?>
        <?php
        /** @var \yii\bootstrap4\ActiveForm $form */
        ?>
        <?php echo $form->errorSummary($model); ?>
    </div>
    <div class="clear"></div>

    <div class="region number col-md-12" id="region-number">
        <?php echo Html::label(Block::getLabel($block_model,'Số tin hiển thị'),''); ?>
        <?php echo Html::textInput("Block[number]", $block_model->number,['type' => 'number']); ?>
    </div>

    <div class="clear"></div>
    <div class="region tag_id col-md-12" id="region-tag">
        <?php echo Html::label(Block::getLabel($block_model,'Chủ đề',['id'=>'id_chude']),''); ?>
        <?php echo Html::hiddenInput("Block[tag_id]", $block_model->tag_id, ['class'=>'txt_tag_fields', 'id'=>'tag-field']); ?>
    </div>
    <div class="clear"></div>
</div>
<?php
$jsonTag = json_encode(array());
if (!empty($block_model->tag_id)) {
    $arrId = explode(',',$block_model->tag_id);
    $tags = \ttc\models\tag\Tag::getTagsByIds($arrId);
    foreach ($tags as $key => $val) {
        $tmp[$key]['id'] = $val['id'];
        $tmp[$key]['text'] = trim(str_replace(\common\components\zyz\ConstantDefine::TTN_EXTRA_TAGGING, "",$val['name']));
    }
    $jsonTag = !empty($tmp) ? json_encode($tmp) : json_encode(array());

}

$term_url = '/term/suggest-terms';
$tag_url = '/object/suggest-tags1';
$tagName = '/object/getTagName';
$nameById = '/term/getNameById';

$js = <<<JS
    jsonTag = '$jsonTag';
    tags =  JSON.parse(jsonTag);
    console.log(tags);
    $('#tag_event').hide();
    $('#most_view').hide();
    $('#block-choice').show();
    $('#region-number').hide();
    $('#region-tag').hide();
    $('#region-title').hide();
$('#block-choice :radio').change(function(){
    var choice = $(this).val();
    if (choice =='left_detail') {
        $('#region-number').hide();
        $('#region-title').hide();
        $('#des').html('Main block:Tag Detail news');
        $('#region-tag').hide();
        $("#review").html('<img style=" height:30%;width:30%" src="https://imgbbb.com/images/2019/04/01/detail.png">');
        $("#review").show();
     }else if (choice =='different_tag') {
        $('#region-title').show();
        $('#region-number').hide();
        $('#des').html('Main block:Tag Sự kiện khác,(Có thể chọn nhiều chủ đề)');
        $('#region-tag').show();
        $("#review").html('<img style=" height:30%;width:30%" src="https://imgbbb.com/images/2019/04/01/Screenshot-from-2019-04-01-11-02-45.png">');
        $("#review").show();
     }else if(choice == 'list_tag'){
        $('#region-number').show();
        $('#region-title').show();
        $('#des').html('Main block: Tag Sự Kiện');
        $('#region-tag').show();    
        $("#review").html('<img style=" height:30%;width:30%" src="https://imgbbb.com/images/2019/03/29/evnet_mb.jpg">');
        $("#review").show();
    } else {
        return fasle;
    }
});

  jsonTag = '$jsonTag';
    tags =  JSON.parse(jsonTag);
    
    selections = tags;
    var extract_preselected_ids = function(element){
        var preselected_ids = [];
        if(element.val())
            $(element.val().split(",")).each(function () {
                preselected_ids.push({id: this});
            });
        return preselected_ids;
    };
    
    var preselect = function(preselected_ids){
        var pre_selections = [];
        for(index in selections)
            for(id_index in preselected_ids)
                if (selections[index].id == preselected_ids[id_index].id)
                    pre_selections.push(selections[index]);
        return pre_selections;
    };
$('#tag-field').select2({
    minimumInputLength: 1,
        multiple: true,
        quietMillis: 150,
        cache: false,
        tokenSeparators: [','],
        ajax: {
            url: '$tag_url',
            type: 'GET',
            dataType: 'json',
            data: function (term, page) {
                return {q:term, limit:10};
            },
            results: function (data, page) {
                return { results: data };
            },
        },
        createSearchChoice: function(term, data) {
            if ($(data).filter( function() {
                return this.text.localeCompare(term)===0;
            }).length === 0) {
                return "";
            }
        },
        formatResult: function(data) {
            return '<div>' + data.text +'</div>';
        },
        formatSelection: function(data) {
            return data.text;
        },
        placeholder: 'Nhập chủ đề',
        data: function(){
            return {results: selections}
        },  
        initSelection: function(element, callback){
            var preselected_ids = extract_preselected_ids(element); //1,3,4 are the pre-selected IDs as per HTML attributes
            var preselections = preselect(preselected_ids);
            callback(preselections);
        }
    });
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>
