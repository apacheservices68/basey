<?php
/**
 * Created by PhpStorm.
 * User: loinguyen
 * Date: 26/03/19
 * Time: 14:00
 */
use yii\helpers\Html;
use common\models\pageblock\Block;
use template\mobile\ttc\blocks\ttc_mobile_media\Constants;
use backend\assets\Select2Asset;
Select2Asset::register($this);
?>

<div name="div-block-content-<?php echo $block_model->id;?>">
    <div class="col-md-12">
        <?= Html::label("Hiển thị theo: ", ''); ?>
        <?php echo Html::radioList('Block[choice]', $block_model->choice, Constants::getChoices(), array('separator' => "  ", 'id' => 'block-choice')); ?>
    </div>
    <div class="clear"></div>
    <div class="col-md-12 new-type" style="display:none;" id="region-news-type-full">
        <?= Html::label("Loại tin hiển thị ", ''); ?>
        <?php echo Html::radioList('Block[newsType]', $block_model->newsType, Constants::getNewsTypeFull(), array('separator' => "  ")); ?>
    </div>
    <div class="clear"></div>
    <div class="region number col-md-12" id="region-number">
        <?php echo Html::label(Block::getLabel($block_model, 'Số tin hiển thị'), ''); ?>
        <?php echo Html::textInput("Block[number]", $block_model->number, ['type' => 'number']); ?>
    </div>
<!--    <div class="clear"></div>-->
<!--    <div class="col-md-12" id="list-child-video">-->
<!--        --><?php //echo Html::label(Block::getLabel($block_model,'Chọn chuyên mục video'),''); ?>
<!--        --><?php //echo Html::hiddenInput("Block[childTerms]", $block_model->childTerms, ['class'=>'txt_child_terms', 'id'=>'child_terms', 'style'=> 'width:100%']); ?>
<!--    </div>-->
</div>
<?php
$term_url = '/term/suggest-terms';
$nameById = '/object/term-name-by-id';
$IdAll = Constants::ID_ALL;
$choiceTerm = Constants::CHOICE_TERM;
$choiceAllCategory = Constants::CHOICE_ALL_CATEGORY;
$term_url = '/term/suggest-child-terms';

$array = [];
if (!empty($block_model->childTerms)){
    $array += ['terms' => $block_model->childTerms];
}
$arrayJson = [
    'terms' => @json_encode(array())

];
if (!empty($array)){
    foreach ($array as $k => $v){
        $arrId = explode(',',$v);
        switch ($k){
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
$jsonTerm = $arrayJson['terms'];
$term_video_id = getenv('TTC_TERM_VIDEO');

$js = <<<JS
    var parent_id = '$term_video_id';
    selections_terms = JSON.parse('$jsonTerm');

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

    $(document).ready(function(e){
        workflowUtil($('input[name="Block[choice]"]:checked').val(),1);
    });
    $(document).on('click','input[name="Block[choice]"]',function(event){
        workflowUtil($(this).val() ,0 );
    });
    var workflowUtil = function(choice , update){
        var choice_value = choice;
        if($.inArray(choice_value )){
            if(choice_value === '$choiceTerm') {
                $('#list-child-video').hide();
                $('#new-type').show();
                $('#region-news-type-full').show();
            } else if (choice_value === '$choiceAllCategory') {
                $('#list-child-video').show();
                $('#new-type').hide();
                $('#region-news-type-full').hide();
            } else {
                $('#list-child-video').hide();
                $('#new-type').hide();
                $('#region-news-type-full').hide();
                
            }
        }
        $('div#'+choice_value).show();
        if(update !== 1){
            $('div#'+choice_value+' label input:first').prop('checked',true);
        }
    };
    
    // $('#child_terms').select2({
    //     minimumInputLength: 1,
    //     multiple: true,
    //     quietMillis: 150,
    //     cache: false,
    //     tokenSeparators: [','],
    //     ajax: {
    //         url: '$term_url',
    //         type: 'GET',
    //         dataType: 'json',
    //         data: function (term, page) {
    //             return {q:term, p: parent_id, limit:10};
    //         },
    //         results: function (data, page) {
    //             return { results: data };
    //         },
    //     },
    //     createSearchChoice: function(term, data) {
    //         if ($(data).filter( function() {
    //             return this.text.localeCompare(term)===0;
    //         }).length === 0) {
    //             return "";
    //         }
    //     },
    //     formatResult: function(data) {
    //         return '<div>' + data.text +'</div>';
    //     },
    //     formatSelection: function(data) {
    //         return data.text;
    //     },
    //     placeholder: 'Nhập chuyên mục',
    //     data: function(){
    //         return {results: selections_terms}
    //     },  
    //     initSelection: function(element, callback){
    //         var preselected_ids = extract_preselected_ids(element); //1,3,4 are the pre-selected IDs as per HTML attributes
    //         var preselections = preselect(preselected_ids, selections_terms);
    //         callback(preselections);
    //     }
    // });
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>