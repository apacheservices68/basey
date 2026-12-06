<?php
/**
 * @author quocdaijr
 * @time 08:27, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php
use yii\helpers\Html;
use common\models\pageblock\Block;
use template\mobile\ttc\blocks\ttc_mobile_custom_list\Constants;
use backend\assets\Select2Asset;
Select2Asset::register($this);
?>
<div class="container">
    <div class="row">
        <div class="col-sm-6">
            <div name="div-block-content-<?php echo $block_model->id;?>">
                <div class="col-md-12">
                    <?= Html::label("Hiển thị theo: ", ''); ?>
                    <?php echo Html::radioList('Block[choice]', $block_model->choice, Constants::getChoices(), array('separator' => "  ", 'id' => 'block-choice')); ?>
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

                <div class="region term_id col-md-12" style="margin-right: 10px; display: none" id="region-term">
                    <?php echo Html::label(Block::getLabel($block_model, 'Chuyên mục hiển thị'), ''); ?>
                    <?php echo Html::hiddenInput("Block[selectId]", $block_model->selectId, ['class' => 'txt_term_fields', 'id' => 'term-field-main', 'style' => 'width:100%']); ?>
                </div>
                <div class="clear"></div>
                <div class="region term_id col-md-12" style="margin-top: 10px;  display: none;" id="region-extrudeCategory">
                    <?php echo Html::label(Block::getLabel($block_model, 'Chuyên mục loại bỏ'), ''); ?>
                    <?php echo Html::hiddenInput("Block[extrudeCategory]", $block_model->extrudeCategory, ['class' => 'txt_term_fields', 'id' => 'term-field-home']); ?>
                </div>
                <div class="clear"></div>
            </div>
        </div>
        <div class="col-sm-2">
            <h3>Preview</h3>
            <p id="info"></p>
            <p id="blockshow"></p>
        </div>
        <div class="col-sm-4">
            <div id="review"></div>
        </div>

    </div>
</div>

<?php
$term_url = '/term/suggest-terms';
$nameById = '/object/term-name-by-id';

$IdAll = Constants::ID_ALL;

$choiceNewest = Constants::CHOICE_NEWEST;
$choiceTerm = Constants::CHOICE_TERM;
$choiceMostview = Constants::CHOICE_MOSTVIEW;

$displayDefaultTerm = Constants::CHOICE_TERM;

$displayType = json_encode(Constants::getDisplayType(), JSON_UNESCAPED_UNICODE);
$displayCategory = Constants::DISPLAY_CATEGORY;
$displayCategory2 = Constants::DISPLAY_CATEGORY_2;
$displayHome = Constants::DISPLAY_HOME;
$displayDetail = Constants::DISPLAY_DETAIL;
$displaySlider = Constants::DISPLAY_SLIDER;
$displayBiemHoa = Constants::DISPLAY_BIEM_HOA;

$newsNewest = Constants::NEWS_NEWEST;
$newsMostview = Constants::NEWS_MOSTVIEW;
$newsHighlightVsNewest = Constants::NEWS_HIGHLIGHT_VS_NEWEST;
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
                var news_type = $('input[name="Block[newsType]"]:checked');
                $('#region-extrudeCategory').hide();
                $('#region-number').show();
                $('#region-news-type-full').show();
                $('#region-term').show();
                if (news_type.val() == '$newsHighlightVsNewest'){
                    $('input[name="Block[number]"]').val(4);
                    $('#region-prior').show();
                } else {
                    $('#region-prior').hide();
                }
            } else {
                var display_term = $('input[name="Block[displayType]"]:checked');
                $('#region-prior').hide();
                $('#region-term').hide();
                $('#region-news-type-full').hide();
                if (display_term.val() == '$displayHome') {
                    $('input[name="Block[number]"]').val(4);
                    $('#region-extrudeCategory').show();
                } else if (display_term.val() == '$displayCategory' || display_term.val() == '$displayCategory2') {
                    $('input[name="Block[number]"]').val(10);
                    $('#region-extrudeCategory').hide();
                } else {
                    $('#region-extrudeCategory').hide();
                }
                if (choice_value == '$choiceMostview'){
                    $('#region-extrudeCategory').hide();
                    $('input[name="Block[number]"]').val(5);
                } 
            } 
        }
        $('div#'+choice_value).show();
        if(update !== 1){
            $('div#'+choice_value+' label input:first').prop('checked',true);
            if ($('div#'+choice_value+' label input:first').val() == '$displayHome' ){
                $('input[name="Block[number]"]').val(4);
                $('#region-extrudeCategory').show();
            } else if ($('div#'+choice_value+' label input:first').val() == '$displayCategory') {
                $('input[name="Block[number]"]').val(10);
                $('#region-extrudeCategory').hide();
            }  else {
                $('#region-extrudeCategory').hide();
            }
        }
    };
    $(document).on('click','input[name="Block[displayType]"]',function(event){
        if ($(this).val() == '$displayHome') {
            $('input[name="Block[number]"]').val(5);
            $('#region-extrudeCategory').show();
            $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/usCSMTA.png">');
        } else if ($(this).val() == '$displayDetail'){
             $('input[name="Block[number]"]').val(10);
            $('#region-extrudeCategory').hide();
        }
        else if ($(this).val() == '$displayCategory' || $(this).val() == '$displayCategory2') {
            $('input[name="Block[number]"]').val(10);
            $('#region-extrudeCategory').hide();
        } else {
            $('#region-extrudeCategory').hide();
        }
        var news_type = $('input[name="Block[newsType]"]:checked');
        if ($(this).val() == '$displayDefaultTerm' && news_type.val() == '$newsHighlightVsNewest'){
            $('input[name="Block[number]"]').val(4);
            $('#region-prior').show();
        }else{
            $('#region-prior').hide();
        }
    });
    $(document).on('click','input[name="Block[newsType]"]',function(event){
        if ($(this).val() == '$newsHighlightVsNewest'){
            $('input[name="Block[number]"]').val(4);
            $('#region-prior').show();
        } else {
            $('#region-prior').hide();
        }
    });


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
        console.log(data);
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
JS;
$this->registerJS($js, \yii\web\View::POS_END);

?>

