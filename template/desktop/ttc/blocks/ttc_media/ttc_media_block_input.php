<?php
/**
 * @author quocdaijr
 * @time 15:55, 15/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use common\models\pageblock\Block;
use yii\helpers\Html;
use template\desktop\ttc\blocks\ttc_media\Constants;
use backend\assets\Select2Asset;
Select2Asset::register($this);
?>
<div name="div-block-content-<?php echo $block_model->id;?> row">
    <div class="col-md-12">
        <?php echo Html::radioList('Block[choice]',$block_model->choice,
            Constants::getChoices(), array( 'separator' => "  "));
        ?>
    </div>
    <div class="clear"></div>
    <div class="region col-md-12" style="display: none" id="region-title">
        <?php echo Html::label(Block::getLabel($block_model,'Tiêu đề'),''); ?>
        <?php echo Html::textInput("Block[title]", $block_model->title); ?>
        <?php
        /** @var \yii\bootstrap4\ActiveForm $form */
        ?>
        <?php echo $form->errorSummary($model); ?>
    </div>
    <div class="clear"></div>
    <div class="col-md-12 new-type" id="region-news-type">
        <?= Html::label("Loại tin hiển thị ", ''); ?>
        <?php foreach (Constants::getNewsType() as $key => $val):?>
            <?php echo Html::radioList('Block[newsType]', $block_model->newsType, $val, array('separator' => "  ", 'id' => $key)); ?>
        <?php endforeach; ?>
    </div>
    <div class="clear"></div>
    <div class="col-md-12 new-type" style="display:none;" id="region-prior">
        <?= Html::label("Kiểu tin hiển thị ", ''); ?>
        <?php echo Html::radioList('Block[newsPrior]', $block_model->newsPrior, \common\components\constants\object\Constant::getTermOrder(), array('separator' => "  ")); ?>
    </div>
    <div class="clear"></div>
    <div class="region tag_ids col-md-5" style="margin-right: 10px; display: none" id="region-tag-term">
        <?php echo Html::label(Block::getLabel($block_model,'Chủ đề loại tin'),''); ?> <br />
        <?php echo Html::hiddenInput("Block[tag_ids_of_term]", $block_model->tag_ids_of_term, ['class'=>'txt_tag_ids', 'id'=>'tag_ids_of_term', 'style'=> 'width:100%']); ?>
    </div>
    <div class="region tag_pos_id col-md-5" style="margin-right: 10px; display: none" id="region-tag-pos-id">
        <?php echo Html::label(Block::getLabel($block_model,'Vị trí chủ đề'),''); ?> <br />
        <?php echo Html::hiddenInput("Block[tag_pos_id]", $block_model->tag_pos_id, ['class'=>'txt_tag_pos_id', 'id'=>'tag_pos_id', 'style'=> 'width:100%']); ?>
    </div>
    <div class="clear"></div>
    <div class="col-md-12" id="items-display">
        <?php echo Html::label(Block::getLabel($block_model,'Số lượng tin bài hiển thị'),''); ?>
        <?php echo Html::textInput("Block[items_display]", $block_model->items_display); ?>
    </div>
<!--    <div class="clear"></div>-->
<!--    <div class="col-md-12" id="list-child-video">-->
<!--        --><?php //echo Html::label(Block::getLabel($block_model,'Chọn chuyên mục video'),''); ?>
<!--        --><?php //echo Html::hiddenInput("Block[child_terms]", $block_model->child_terms, ['class'=>'txt_child_terms', 'id'=>'child_terms', 'style'=> 'width:100%']); ?>
<!--    </div>-->
</div>
<?php
$array = [];
if (!empty($block_model->tag_ids_of_term)){
    $array += ['tags' => $block_model->tag_ids_of_term];
}
if (!empty($block_model->child_terms)){
    $array += ['terms' => $block_model->child_terms];
}
$arrayJson = [
    'tags' => @json_encode(array()),
    'terms' => @json_encode(array())
];
if (!empty($array)){
    foreach ($array as $k => $v){
        $arrId = explode(',',$v);
        switch ($k){
            case 'tags':
                $tags = \ttc\models\tag\Tag::getTagsByIds($arrId);
                foreach ($tags as $key => $val) {
                    $tmp[$key]['id'] = $val['id'];
                    $tmp[$key]['text'] = trim(str_replace(\common\components\zyz\ConstantDefine::TTN_EXTRA_TAGGING, "",$val['name']));
                }
                $arrayJson['tags'] = !empty($tmp) ? @json_encode($tmp) : @json_encode(array());
                break;
            case 'terms':
                $terms = \common\models\term\Term::GetTermsByIds($arrId);
                foreach ($terms as $key => $val) {
                    $tmp[$key]['id'] = $val['id'];
                    $tmp[$key]['text'] = $val['name'];
                }
                $arrayJson['terms'] = !empty($tmp) ? @json_encode($tmp) : @json_encode(array());
                break;
        }
    }
}
$jsonTag = $arrayJson['tags'];
$jsonTerm = $arrayJson['terms'];

$term_url = '/term/suggest-child-terms';
$nameById = '/object/term-name-by-id';
$term_video_id = getenv('TTC_TERM_VIDEO');

$tag_url = '/object/suggest-tags1';
$tagName = '/object/tag-name';

$tag_pos_url = '/tag-position/tag-position/get-tag-pos';
$tag_pos_name_by_id = '/tag-position/tag-position/get-name-tag-pos-by-id';

$displayType = json_encode(Constants::getNewsType() , JSON_UNESCAPED_UNICODE);

$choiceHome = Constants::CHOICE_HOME;
$choiceVideo = Constants::CHOICE_VIDEO;

$newsFeatured = Constants::NEWS_FEATURED;
$newsFeaturedDetail = Constants::NEWS_FEATURED_DETAIL;
$newsFeaturedHome = Constants::NEWS_FEATURED_HOME;
$newsNewest = Constants::NEWS_NEWEST;
$newsMostview = Constants::NEWS_MOSTVIEW;
$newsAllCategory = Constants::NEWS_ALL_CATEGORY;

$js = <<<JS
    var parent_id = '$term_video_id';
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
            $('#region-news-type').children('div').hide();
            var news_type = $('input[name="Block[newsType]"]:checked');
            if(choice_value === '$choiceHome') {
                $('#region-title').hide();
                if (news_type.val() == '$newsFeaturedHome'){
                    $('.tag_ids, #region-tag-pos-id').show();
                    $('#region-prior').show();
                } else {
                    $('.tag_ids, #region-tag-pos-id').hide();                     
                    $('#region-prior').hide();

                }
            } else if(choice_value == '$choiceVideo'){
                $('.tag_ids, #region-tag-pos-id').hide();
                if (news_type.val() != '$newsFeatured' || news_type.val() != '$newsFeaturedDetail'){
                    $('#region-title').show();
                } else {
                    $('#region-title').hide();
                }
                if (news_type.val() == '$newsFeatured'){
                    $('#region-prior').show();
                } else {
                    $('#region-prior').hide();
                }
//                if (news_type.val() === '$newsAllCategory'){
//                    $('#list-child-video').show();
//                } else {
//                    $('#list-child-video').hide();
//                }
            } else { 
                $('.tag_ids, #region-tag-pos-id').hide();
                $('#region-title').hide();
            }
            $('div#'+choice_value).show();
            if(update !== 1){
                $('div#'+choice_value+' label input:first').prop('checked',true);
                if ($('div#'+choice_value+' label input:first').val() == '$newsFeaturedHome'){
                    $('input[name="Block[items_display]"]').val(5);
                    $('#region-prior').show();
                    $('.tag_ids, #region-tag-pos-id').show();
                } else {
                    $('.tag_ids, #region-tag-pos-id').hide();                     
                    $('#region-prior').hide();
                }
            }
        }
    };
    
    $(document).on('click','input[name="Block[newsType]"]',function(event){
        if ($(this).val() == '$newsFeaturedHome'){
            $('input[name="Block[items_display]"]').val(5);
            $('.tag_ids, #region-tag-pos-id').show();
            $('#region-prior').show();
        } else {
            $('.tag_ids, #region-tag-pos-id').hide();
            $('#region-prior').hide();
        }
        if ($(this).val() == '$newsFeatured'){
            $('#region-prior').show();
        } else {
            $('#region-prior').hide();
        }
        
        if ($(this).val() != '$newsFeatured' || $(this).val() != '$newsFeaturedDetail'){
            $('input[name="Block[items_display]"]').val(5);
            $('#region-title').show();
        } else {
            $('#region-title').hide();
        }
        if ($(this).val() == '$newsNewest'){
            $('input[name="Block[items_display]"]').val(4);
        }
        if ($(this).val() == '$newsMostview'){
            $('input[name="Block[items_display]"]').val(4);
        }
        if ($(this).val() == '$newsAllCategory'){
            $('input[name="Block[items_display]"]').val(12);
            // $('#list-child-video').show();
        } else {
            // $('#list-child-video').hide();
        }
    });
    
    selections_terms = JSON.parse('$jsonTerm');
    selections_tags = JSON.parse('$jsonTag');
    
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
                console.log(pre_selections);
        return pre_selections;
    };
    
    $('#tag_ids_of_term').select2({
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
            return {results: selections_tags}
        },  
        initSelection: function(element, callback){
            var preselected_ids = extract_preselected_ids(element); //1,3,4 are the pre-selected IDs as per HTML attributes
            var preselections = preselect(preselected_ids, selections_tags);
            callback(preselections);
        }
    });
$('#tag_pos_id').select2({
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
    placeholder: 'Nhập vị trí tag'
});
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>
