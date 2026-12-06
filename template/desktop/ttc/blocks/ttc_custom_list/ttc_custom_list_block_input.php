<?php
/**
 * @author quocdaijr
 * @time 15:22, 11/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use common\models\pageblock\Block;
use template\desktop\ttc\blocks\ttc_custom_list\Constants;
use yii\helpers\Html;
use backend\assets\Select2Asset;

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
<div class="hottopic row" name="div-block-content-<?php echo $block_model->id; ?>">
    <div class="col-md-12">
        <?= Html::label("Hiển thị theo: ", ''); ?>
        <?php echo Html::radioList('Block[choice]', $block_model->choice, Constants::getChoices(), array('separator' => "  ", 'id' => 'block-choice')); ?>
    </div>
    <div class="region col-md-12" id="region-title">
        <?php echo Html::label(Block::getLabel($block_model,'Tiêu đề'),''); ?>
        <?php echo Html::textInput("Block[title]", $block_model->title); ?>
        <?php
        /** @var \yii\bootstrap4\ActiveForm $form */
        ?>
        <?php echo $form->errorSummary($model); ?>
    </div>
    <div class="clear"></div>
    <div class="col-md-12" id="divDisplayType">
        <?= Html::label("Giao diện hiển thị: ", ''); ?>
        <?php
        foreach (Constants::getDisplayType() as $key => $val):?>
            <?php echo Html::radioList('Block[displayType]', $block_model->displayType,
                $val, array('separator' => "  ", 'id' => $key)); ?>
        <?php endforeach; ?>
    </div>
    <div class="clear"></div>
    <div class="col-md-12 new-type" style="display:none;" id="region-news-type-full">
        <?= Html::label("Loại tin hiển thị ", ''); ?>
        <?php echo Html::radioList('Block[newsType]', $block_model->newsType, Constants::getNewsTypeFull(), array('separator' => "  ")); ?>
    </div>
    <div class="clear"></div>
    <div class="col-md-12 new-type" style="display:none;" id="region-prior">
        <?= Html::label("Kiểu tin hiển thị ", ''); ?>
        <?php echo Html::radioList('Block[newsPrior]', $block_model->newsPrior, \common\components\constants\object\Constant::getTermOrder(), array('separator' => "  ")); ?>
    </div>
    <div class="clear"></div>
    <div class="region number col-md-12" id="region-number">
        <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
        <?php echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number']); ?>
    </div>
    <div class="clear"></div>

    <div class="region tag_id col-md-12" id="region-tag" style="display: none;">
        <?php echo Html::label(Block::getLabel($block_model, 'Chủ đề'), ''); ?>
        <?php echo Html::hiddenInput("Block[tag_ids_main]", $block_model->tag_ids_main, ['class' => 'txt_tag_fields', 'id' => 'tag-field-main', 'style' => 'width:100%']); ?>
    </div>
    <div class="region tag_pos_id col-md-12" id="region-tag-pos-id-main" style="display: none">
        <?php echo Html::label(Block::getLabel($block_model,'Vị trí chủ đề'),''); ?> <br />
        <?php echo Html::hiddenInput("Block[tag_pos_id_main]", $block_model->tag_pos_id_main, ['class'=>'txt_tag_pos_id', 'id'=>'tag_pos_id_main', 'style'=> 'width:100%']); ?>
    </div>
    <div class="clear"></div>

    <div class="region term_id col-md-12" style="margin-right: 10px; display: none" id="region-term">
        <?php echo Html::label(Block::getLabel($block_model, 'Chuyên mục hiển thị'), ''); ?>
        <?php echo Html::hiddenInput("Block[select_id_main]", $block_model->select_id_main, ['class' => 'txt_term_fields', 'id' => 'term-field-main', 'style' => 'width:100%']); ?>
    </div>
    <div class="clear"></div>
    <div class="col-sm-12 choice-term" style="display: none;">
        <div class="region tag_id col-sm-3" style="margin-right: 10px;" id="region-tag-left">
            <?php echo Html::label(Block::getLabel($block_model, 'Chủ đề bên trái'), ''); ?>
            <?php echo Html::hiddenInput("Block[tag_ids_left]", $block_model->tag_ids_left, ['class' => 'txt_tag_fields', 'id' => 'tag-field-left', 'style' => 'width:100%']); ?>
        </div>
        <div class="region tag_pos_id col-sm-3" id="region-tag-pos-id-left">
            <?php echo Html::label(Block::getLabel($block_model,'Vị trí chủ đề trái'),''); ?> <br />
            <?php echo Html::hiddenInput("Block[tag_pos_id_left]", $block_model->tag_pos_id_left, ['class'=>'txt_tag_pos_id', 'id'=>'tag_pos_id_left', 'style'=> 'width:100%']); ?>
        </div>
        <div class="region number col-sm-3" id="region-number-left">
            <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị bên trái'), ''); ?>
            <?php echo Html::textInput("Block[number_left]", $block_model->number_left, ['type' => 'number']); ?>
        </div>
        <div class="region term_id col-sm-3" style="margin-right: 10px;" id="region-term-left">
            <?php echo Html::label(Block::getLabel($block_model, 'Chuyên mục bên trái'), ''); ?>
            <?php echo Html::hiddenInput("Block[select_id_left]", $block_model->select_id_left, ['class' => 'txt_term_fields', 'id' => 'term-field-left', 'style' => 'width:100%']); ?>
        </div>
    </div>
    <div class="col-sm-12 choice-term" style="display: none;">
        <div class="region tag_id col-sm-3" style="margin-right: 10px;" id="region-tag-right">
            <?php echo Html::label(Block::getLabel($block_model, 'Chủ đề bên phải'), ''); ?>
            <?php echo Html::hiddenInput("Block[tag_ids_right]", $block_model->tag_ids_right, ['class' => 'txt_tag_fields', 'id' => 'tag-field-right', 'style' => 'width:100%']); ?>
        </div>
        <div class="region tag_pos_id col-sm-3" id="region-tag-pos-id-right">
            <?php echo Html::label(Block::getLabel($block_model,'Vị trí chủ đề phải'),''); ?> <br />
            <?php echo Html::hiddenInput("Block[tag_pos_id_right]", $block_model->tag_pos_id_right, ['class'=>'txt_tag_pos_id', 'id'=>'tag_pos_id_right', 'style'=> 'width:100%']); ?>
        </div>
        <div class="region number col-sm-3" id="region-number-right">
            <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị bên phải'), ''); ?>
            <?php echo Html::textInput("Block[number_right]", $block_model->number_right, ['type' => 'number']); ?>
        </div>
        <div class="region term_id col-sm-3" style="margin-right: 10px;" id="region-term-right">
            <?php echo Html::label(Block::getLabel($block_model, 'Chuyên mục bên phải'), ''); ?>
            <?php echo Html::hiddenInput("Block[select_id_right]", $block_model->select_id_right, ['class' => 'txt_term_fields', 'id' => 'term-field-right', 'style' => 'width:100%']); ?>
        </div>
    </div>
    </div>
    <div class="clear"></div>
    <div class="region term_id col-md-12" style="margin-right: 10px;  display: none;" id="region-extrudeCategory">
        <?php echo Html::label(Block::getLabel($block_model, 'Chuyên mục loại bỏ'), ''); ?>
        <?php echo Html::hiddenInput("Block[extrudeCategory]", $block_model->extrudeCategory, ['class' => 'txt_term_fields', 'id' => 'term-field-home', 'style' => 'width:100%']); ?>
    </div>
<?php
$array = [];
if (!empty($block_model->tag_ids_main)){
    $array += ['main' => $block_model->tag_ids_main];
}
if (!empty($block_model->tag_ids_right)){
    $array += ['right' => $block_model->tag_ids_right];
}
if (!empty($block_model->tag_ids_left)){
    $array += ['left' => $block_model->tag_ids_left];
}
$arrayJson = [
        'main' => json_encode(array()),
        'left' => json_encode(array()),
        'right' => json_encode(array())
];
if (!empty($array)){
    foreach ($array as $k => $v){
        $arrId = explode(',',$v);
        $tags = \ttc\models\tag\Tag::getTagsByIds($arrId);
        foreach ($tags as $key => $val) {
            $tmp[$key]['id'] = $val['id'];
            $tmp[$key]['text'] = trim(str_replace(\common\components\zyz\ConstantDefine::TTN_EXTRA_TAGGING, "",$val['name']));
        }
        switch ($k){
            case 'main':
                $arrayJson['main'] = !empty($tmp) ? json_encode($tmp) : json_encode(array());
                break;
            case 'left':
                $arrayJson['left'] = !empty($tmp) ? json_encode($tmp) : json_encode(array());
                break;
            case 'right':
                $arrayJson['right'] = !empty($tmp) ? json_encode($tmp) : json_encode(array());
                break;
        }
    }
}
$tagJsonLeft = $arrayJson['left'];
$tagJsonRight = $arrayJson['right'];
$tagJsonMain = $arrayJson['main'];
$term_url = '/term/suggest-terms';
$nameById = '/object/term-name-by-id';
$tag_url = '/object/suggest-tags1';
$tagName = '/object/tag-name';

$tag_pos_url = '/tag-position/tag-position/get-tag-pos';
$tag_pos_name_by_id = '/tag-position/tag-position/get-name-tag-pos-by-id';

$choiceNewest = Constants::CHOICE_NEWEST;
$choiceTerm = Constants::CHOICE_TERM;

$displayType = json_encode(Constants::getDisplayType(), JSON_UNESCAPED_UNICODE);
$displayCategory = Constants::DISPLAY_CATEGORY;
$displayCategory2 = Constants::DISPLAY_CATEGORY_2;
$displayHome = Constants::DISPLAY_HOME;
$displayDetail = Constants::DISPLAY_DETAIL;

$displaySidebarTableMostview = Constants::DISPLAY_SIDEBAR_TABLE_MOSTVIEW;
$displayVideo = Constants::DISPLAY_VIDEO;
$displayBiemHoa = Constants::DISPLAY_BIEM_HOA;
$displayAll = Constants::DISPLAY_ALL;

$display_2_columns = Constants::DISPLAY_2_COLUMNS;
$displayVertical = Constants::DISPLAY_VERTICAL;
$displayHorizontal = Constants::DISPLAY_HORIZONTAL;
$displayHorizontal2 = Constants::DISPLAY_HORIZONTAL_2;
$displaySidebarTable = Constants::DISPLAY_SIDEBAR_TABLE;
$displaySideMainHome = Constants::DISPLAY_SIDE_MAIN_HOME;

$newsNewest = Constants::NEWS_NEWEST;
$newsMostview = Constants::NEWS_MOSTVIEW;
$newsHighlightVsNewest = Constants::NEWS_HIGHLIGHT_VS_NEWEST;

$IdAll = Constants::ID_ALL;
$js = <<<JS
var display = JSON.parse('$displayType');
    $(document).ready(function(e){
        workflowUtil($('input[name="Block[choice]"]:checked').val() , display,1);
    });
    $(document).on('click','input[name="Block[choice]"]',function(event){
        workflowUtil($(this).val() , display ,0 );
    });
    var workflowUtil = function(choice , display , update){
        var choice_value = choice;
        if($.inArray(choice_value ,display)){
            $('#divDisplayType').children('div').hide();
            if(choice_value === '$choiceTerm') {
                var display_term = $('input[name="Block[displayType]"]:checked');
                var news_type = $('input[name="Block[newsType]"]:checked');
                $('#region-extrudeCategory').hide();
                $('#new-type').show();
                $('#region-term').show();
                $('#region-tag, #region-tag-pos-id-main').show();
                $('#region-number').show();
                $('#region-news-type-full').show();
                if(display_term.val() == '$display_2_columns') {
                     $('input[name="Block[number_left]"]').val('4');
                     $('input[name="Block[number_right]"]').val('4');
                     $('.choice-term').show();
                     $('#region-number').hide();
                } else {
                     $('#region-number').show();
                     $('.choice-term').hide();
                }
                
                if (display_term.val() == '$displayHorizontal' || display_term.val() == '$displayHorizontal2' || display_term.val() == '$displayVertical' ||  display_term.val() == '$displaySideMainHome') {
                    $('#region-term, #region-tag, #region-tag-pos-id-main').show();
                    $('input[value="$newsHighlightVsNewest"]').parent().show();
                    if (news_type.val() == '$newsHighlightVsNewest'){
                        $('#region-prior').show();
                    }else{
                        $('#region-prior').hide();
                    }
                } else if(display_term.val() == '$displaySidebarTable'){
                    $('input[value="$newsHighlightVsNewest"]').parent().hide();
                    $('#region-tag, #region-tag-pos-id-main').hide();
                    $('#region-term').show();
                } else {
                    $('#region-term, #region-tag, #region-tag-pos-id-main').hide();
                    $('input[value="$newsHighlightVsNewest"]').parent().show();
                }
            } else if (choice_value === '$choiceNewest') {
                $('#region-number').show();
                $('#region-news-type-full').hide();
                var display_newest = $('input[name="Block[displayType]"]:checked');
                $('#new-type').hide();
                if(display_newest.val() == '$displayHome' || display_newest.val() == '$displayDetail'){
                    $('#region-extrudeCategory').show();
                }else {
                    $('#region-extrudeCategory').hide();
                }
                $('#region-term').hide();
                $('#region-tag, #region-tag-pos-id-main').hide();
                $('#region-prior').hide();
                $('.choice-term').hide();
            } else {
                $('#region-news-type-full').hide();
                $('#region-term').hide();
                $('#region-tag, #region-tag-pos-id-main').hide();
                $('#new-type').hide();
                $('#region-number').show();
                $('#region-prior').hide();
                $('.choice-term').hide();
            }
        }
        $('div#'+choice_value).show();
        if(update !== 1){
            $('div#'+choice_value+' label input:first').prop('checked',true);
        }
    };
        $(document).on('click','input[name="Block[displayType]"]',function(event){
         if($(this).val() == '$display_2_columns') {
             $('input[name="Block[number_left]"]').val('4');
             $('input[name="Block[number_right]"]').val('4');
             $('.choice-term').show();
             $('#region-number').hide();
        } else {
             $('#region-number').show();
             $('.choice-term').hide();
        }
        if ($(this).val() == '$displayHorizontal' || $(this).val() == '$displayHorizontal2' || $(this).val() == '$displayVertical' ||  $(this).val() == '$displaySideMainHome') {
            $('input[value="$newsHighlightVsNewest"]').parent().show();
            var news_type = $('input[name="Block[newsType]"]:checked');
            if (news_type.val() == '$newsHighlightVsNewest'){
                $('#region-prior').show();
            }else{
                $('#region-prior').hide();
            } 
            $('#region-term, #region-tag, #region-tag-pos-id-main').show();
        } else if($(this).val() == '$displaySidebarTable'){
            $('input[value="$newsHighlightVsNewest"]').parent().hide();
            $('#region-tag, #region-tag-pos-id-main').hide();
            $('#region-term').show();
        } else {
            $('input[value="$newsHighlightVsNewest"]').parent().hide();
            $('#region-term, #region-tag, #region-tag-pos-id-main').hide();
            $('#region-prior').hide();
        }
        if ($(this).val() == '$displayHome' || $(this).val() == '$displayBiemHoa') {
            $('input[name="Block[number]"]').val(5);
        } else if ($(this).val() == '$displayCategory') {
            $('input[name="Block[number]"]').val(10);
        } else if ($(this).val() == '$displayCategory2' || $(this).val() == '$displaySidebarTableMostview') {
            $('input[name="Block[number]"]').val(4);
        } else if ($(this).val() == '$displayDetail') {
            $('input[name="Block[number]"]').val(6);
        } else if ($(this).val() == '$displayVideo') {
            $('input[name="Block[number]"]').val(8);
        }else if ($(this).val() == '$displaySideMainHome') {
            $('input[name="Block[number]"]').val(1);
        } else {
            $('input[name="Block[number]"]').val('');
        }
        if ($(this).val() == '$displayHome' || $(this).val() == '$displayDetail'){
            $('#region-extrudeCategory').show();
        }else{
            $('#region-extrudeCategory').hide();
        } 
    });
    $(document).on('click','input[name="Block[newsType]"]',function(event){
        var display_term = $('input[name="Block[displayType]"]:checked');
        if (display_term.val() == '$displayHorizontal' || display_term.val() == '$displayHorizontal2' || display_term.val() == '$displayVertical' ||  display_term.val() == '$displaySideMainHome') {
            if ($(this).val() == '$newsHighlightVsNewest'){
                $('#region-prior').show();
            }else{
                $('#region-prior').hide();
            } 
        } else {
            $('#region-prior').hide();
        }
    });
    $('#tag-field-left').change(function() {
      console.log('Tag sống trẻ:'+$(this).val());
    })
   $('#tag-field-right').change(function() {
      console.log('Tag Thể thao:'+$(this).val());
    })
$('#term-field-home, #term-field-main').select2({
    minimumInputLength: 1,
    multiple: false,
    quietMillis: 150,
    cache: false,
    tokenSeparators: [','],
    ajax: {
        url: '$term_url',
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
            return {id:term, text:term};
        }
    },
    formatResult: function(data) {
        console.log(data.id);
        if (data.id != $IdAll){ 
            return '<div>' + data.text +'</div>';
        }
    },
    formatSelection: function(data) {
        return data.text;
    },
    initSelection: function(element, callback) {
        var id = $(element).val();
        console.log(id);
        if (id !== '') {
            $.ajax ({
                url: '$nameById',
                type: 'GET',
                //dataType: 'json',
                data: {q:id},
                // required params with select2
                // please don't remove it
                results: function(data, xhr){},
            }).done(function(tagName) {
                console.log(tagName);
                callback({id:id, text:tagName});
            });
        }
    },
    placeholder: 'Nhập chuyên mục'
});
$('#term-field-left').select2({
    minimumInputLength: 1,
    multiple: false,
    quietMillis: 150,
    cache: false,
    tokenSeparators: [','],
    ajax: {
        url: '$term_url',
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
            return {id:term, text:term};
        }
    },
    formatResult: function(data) {
        return '<div>' + data.text +'</div>';
    },
    formatSelection: function(data) {
        return data.text;
    },
    initSelection: function(element, callback) {
        var id = $(element).val();
        console.log(id);
        if (id !== '') {
            $.ajax ({
                url: '$nameById',
                type: 'GET',
                //dataType: 'json',
                data: {q:id},
                // required params with select2
                // please don't remove it
                results: function(data, xhr){},
            }).done(function(tagName) {
                console.log(tagName);
                callback({id:id, text:tagName});
            });
        }
    },
    placeholder: 'Nhập chuyên mục'
});
$('#term-field-right').select2({
    minimumInputLength: 1,
    multiple: false,
    quietMillis: 150,
    cache: false,
    tokenSeparators: [','],
    ajax: {
        url: '$term_url',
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
            return {id:term, text:term};
        }
    },
    formatResult: function(data) {
        return '<div>' + data.text +'</div>';
    },
    formatSelection: function(data) {
        return data.text;
    },
    initSelection: function(element, callback) {
        var id = $(element).val();
        console.log(id);
        if (id !== '') {
            $.ajax ({
                url: '$nameById',
                type: 'GET',
                //dataType: 'json',
                data: {q:id},
                // required params with select2
                // please don't remove it
                results: function(data, xhr){},
            }).done(function(tagName) {
                console.log(tagName);
                callback({id:id, text:tagName});
            });
        }
    },
    placeholder: 'Nhập chuyên mục'
});

selections_main = JSON.parse('$tagJsonMain');
selections_left = JSON.parse('$tagJsonLeft');
selections_right = JSON.parse('$tagJsonRight');

var extract_preselected_ids = function(element){
    var preselected_ids = [];
    if(element.val())
        $(element.val().split(",")).each(function () {
            preselected_ids.push({id: this});
        });
    return preselected_ids;
};

var preselect = function(preselected_ids, selections){
    var pre_selections = [];
    for(index in selections)
        for(id_index in preselected_ids)
            if (selections[index].id == preselected_ids[id_index].id)
                pre_selections.push(selections[index]);
    return pre_selections;
};

$('#tag-field-main').select2({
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
        return {results: selections_main}
    },  
    initSelection: function(element, callback){
        var preselected_ids = extract_preselected_ids(element); //1,3,4 are the pre-selected IDs as per HTML attributes
        var preselections = preselect(preselected_ids, selections_main);
        callback(preselections);
    }
});

$('#tag-field-left').select2({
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
        return {results: selections_left}
    },  
    initSelection: function(element, callback){
        var preselected_ids = extract_preselected_ids(element); //1,3,4 are the pre-selected IDs as per HTML attributes
        var preselections = preselect(preselected_ids, selections_left);
        callback(preselections);
    }
});
$('#tag-field-right').select2({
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
        return {results: selections_right}
    },  
    initSelection: function(element, callback){
        var preselected_ids = extract_preselected_ids(element); //1,3,4 are the pre-selected IDs as per HTML attributes
        var preselections = preselect(preselected_ids, selections_right);
        callback(preselections);
    }
});

$('#tag_pos_id_main').select2({
    minimumInputLength: 1,
    multiple: false,
    quietMillis: 150,
    cache: false,
    tokenSeparators: [','],
    ajax: {
        url: '$tag_pos_url',
        type: 'GET',
        dataType: 'json',
        data: function (tag_pos, page) {
            return {q:tag_pos, limit:10};
        },
        results: function (data, page) {
            return { results: data };
        },
    },
    createSearchChoice: function(term, data) {
        if ($(data).filter( function() {
            return this.text.localeCompare(term)===0;
        }).length === 0) {
            return {id:term, text:term};
        }
    },
    formatResult: function(data) {         
        return '<div>' + data.text +'</div>';
    },
    formatSelection: function(data) {
        return data.text;
    },
    initSelection: function(element, callback) {
       var id = $(element).val();
        console.log(id);
        if (id !== '') {
            $.ajax ({
                url: '$tag_pos_name_by_id',
                type: 'GET',
                data: {id:id},
                results: function(data, xhr){},
            }).done(function(tagPosName) {
                console.log(tagPosName);
                callback({id:id, text:tagPosName});
            });
        }
    },
    placeholder: 'Nhập vị trí tag main'
})

$('#tag_pos_id_left').select2({
    minimumInputLength: 1,
    multiple: false,
    quietMillis: 150,
    cache: false,
    tokenSeparators: [','],
    ajax: {
        url: '$tag_pos_url',
        type: 'GET',
        dataType: 'json',
        data: function (tag_pos, page) {
            return {q:tag_pos, limit:10};
        },
        results: function (data, page) {
            return { results: data };
        },
    },
    createSearchChoice: function(term, data) {
        if ($(data).filter( function() {
            return this.text.localeCompare(term)===0;
        }).length === 0) {
            return {id:term, text:term};
        }
    },
    formatResult: function(data) {         
        return '<div>' + data.text +'</div>';
    },
    formatSelection: function(data) {
        return data.text;
    },
    initSelection: function(element, callback) {
       var id = $(element).val();
        console.log(id);
        if (id !== '') {
            $.ajax ({
                url: '$tag_pos_name_by_id',
                type: 'GET',
                data: {id:id},
                results: function(data, xhr){},
            }).done(function(tagPosName) {
                console.log(tagPosName);
                callback({id:id, text:tagPosName});
            });
        }
    },
    placeholder: 'Nhập vị trí tag trái'
})

$('#tag_pos_id_right').select2({
    minimumInputLength: 1,
    multiple: false,
    quietMillis: 150,
    cache: false,
    tokenSeparators: [','],
    ajax: {
        url: '$tag_pos_url',
        type: 'GET',
        dataType: 'json',
        data: function (tag_pos, page) {
            return {q:tag_pos, limit:10};
        },
        results: function (data, page) {
            return { results: data };
        },
    },
    createSearchChoice: function(term, data) {
        if ($(data).filter( function() {
            return this.text.localeCompare(term)===0;
        }).length === 0) {
            return {id:term, text:term};
        }
    },
    formatResult: function(data) {         
        return '<div>' + data.text +'</div>';
    },
    formatSelection: function(data) {
        return data.text;
    },
    initSelection: function(element, callback) {
       var id = $(element).val();
        console.log(id);
        if (id !== '') {
            $.ajax ({
                url: '$tag_pos_name_by_id',
                type: 'GET',
                data: {id:id},
                results: function(data, xhr){},
            }).done(function(tagPosName) {
                console.log(tagPosName);
                callback({id:id, text:tagPosName});
            });
        }
    },
    placeholder: 'Nhập vị trí tag phải'
})
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>
