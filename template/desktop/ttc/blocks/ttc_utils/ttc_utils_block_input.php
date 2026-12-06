<?php
/**
 * @author quocdaijr
 * @time 17:21, 14/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use yii\helpers\Html;
use common\models\pageblock\Block;
use template\desktop\ttc\blocks\ttc_utils\Constants;
use backend\assets\Select2Asset;
Select2Asset::register($this);
?>
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="hottopic row" name="div-block-content-<?php echo $block_model->id;?>">
                    <div class="col-md-12">
                        <?= Html::label("Danh Sách hiển thị: ", ''); ?>
                        <?php echo Html::radioList('Block[choice]',$block_model->choice,Constants::getChoices(), array( 'separator' => "  ")); ?>
                        <hr>
                        <div class="col-md-12" id="type_suggest_bar" style="display: none;">
                            <?= Html::label("Hiển thị theo: ", ''); ?>
                            <?php echo Html::radioList('Block[type_suggest_bar]',$block_model->type_suggest_bar, Constants::getTypeSuggestBar(),array( 'separator' => "  ")); ?>
                        </div>
                        <div class="region tag_ids col-md-12" style="margin-right: 10px; display: none">
                            <?php echo Html::label(Block::getLabel($block_model,'Chủ đề'),''); ?> <br />
                            <?php echo Html::hiddenInput("Block[tag_ids]", $block_model->tag_ids, ['class'=>'txt_tag_ids', 'id'=>'tag_ids', 'style'=> 'width:100%']); ?>
                        </div>
                        <div class="region thread_pos_id col-md-12" style="margin-right: 10px; display: none">
                            <?php echo Html::label(Block::getLabel($block_model,'Sự kiện'),''); ?> <br />
                            <?php echo Html::hiddenInput("Block[thread_pos_id]", $block_model->thread_pos_id, ['class'=>'txt_thread_pos_id', 'id'=>'thread_pos_id', 'style'=> 'width:100%']); ?>
                        </div>
                        <div class="region tag_pos_id col-md-12" style="margin-right: 10px; display: none">
                            <?php echo Html::label(Block::getLabel($block_model,'Vị trí chủ đề'),''); ?> <br />
                            <?php echo Html::hiddenInput("Block[tag_pos_id]", $block_model->tag_pos_id, ['class'=>'txt_tag_pos_id', 'id'=>'tag_pos_id', 'style'=> 'width:100%']); ?>
                        </div>
                        <div class="clear"></div>
                        <div class="col-md-12" id="display_type" style="display: none;">
                            <?= Html::label("Giao diện hiển thị: ", ''); ?>
                            <?php
                            foreach(Constants::getDisplayType() as $key => $val):?>
                                <?php echo Html::radioList('Block[displayType]',$block_model->displayType,
                                    $val, array( 'separator' => "  ",'id' => $key,'style' => 'display:none;')); ?>
                            <?php endforeach;?>
                        </div>

                        <div id="term_chose" class="form-group row">
                            <br>
                            <div class="col-xs-8">
                                <?= Html::label("Chọn Danh Mục hiển thị: ", ''); ?>
                                <?php
                                echo  Html::dropDownList('Block[term_id]', isset($block_model->term_id) ? $block_model->term_id : '', Constants::getAllTerm(), ['class' => 'form-control']);
                                ?>
                            </div>

                        </div>
                    </div>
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
$jsonTag = json_encode(array());
if (!empty($block_model->tag_ids)) {
    $arrId = explode(',',$block_model->tag_ids);
    $tags = \ttc\models\tag\Tag::getTagsByIds($arrId);
    foreach ($tags as $key => $val) {
        $tmp[$key]['id'] = $val['id'];
        $tmp[$key]['text'] = trim(str_replace(\common\components\zyz\ConstantDefine::TTN_EXTRA_TAGGING, "",$val['name']));
    }
    $jsonTag = !empty($tmp) ? json_encode($tmp) : json_encode(array());
}

$displayType = json_encode(Constants::getDisplayType() , JSON_UNESCAPED_UNICODE);
$tag_url = '/object/suggest-tags1';
$tagName = '/object/tag-name';

$thread_pos_url = '/thread/thread-position/get-thread-position';
$thread_pos_name_by_id = '/thread/thread-position/get-name-thread-position-by-id';

$tag_pos_url = '/tag-position/tag-position/get-tag-pos';
$tag_pos_name_by_id = '/tag-position/tag-position/get-name-tag-pos-by-id';

$choiceSuggestBar = Constants::CHOICE_SUGGEST_BAR;

$type_tag = Constants::TYPE_TAG;
$type_thread = Constants::TYPE_THREAD;
$type_tag_pos = Constants::TYPE_TAG_POS;
$hot_tag = Constants::DISPLAY_HOTTAG;
$tag_for_slug = Constants::DISPLAY_FOR_SLUG;
$term_chose =Constants::DISPLAY_TERM;
$display =$block_model->displayType;
$script = <<<JS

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
            $('#display_type').children('div').hide();
              $('#term_chose').hide();
            if( choice_value == '$choiceSuggestBar') {
                $('#display_type').show();
                $('#type_suggest_bar').show();
                  $('#display_type').show();
                  $('#term_chose').hide();
                var type_suggest_bar = $('input[name="Block[type_suggest_bar]"]:checked').val();
                if (type_suggest_bar === '$type_tag'){
                    $('.tag_ids').show();
                    $('.thread_pos_id').hide();
                    $('.tag_pos_id').hide();
                } else if (type_suggest_bar === '$type_thread') {
                    $('.tag_ids').hide();
                    $('.thread_pos_id').show();
                    $('.tag_pos_id').hide();
                } else if (type_suggest_bar === '$type_tag_pos') {
                    $('.tag_ids').hide();
                    $('.thread_pos_id').hide();
                    $('.tag_pos_id').show();
                }
            } else {
                $('#type_suggest_bar').hide();
                $('.tag_ids').hide();
                $('.thread_pos_id').hide();
                $('.tag_pos_id').hide();
            }
            $('div#'+choice_value).show();
            if(update !== 1)
                $('div#'+choice_value+' label input:first').prop('checked',true);
        }
    };
    
    $(document).on('click', 'input[name="Block[type_suggest_bar]"]', function(event) {
        if ($(this).val() === '$type_tag'){
            $('.tag_ids').show();
            $('.thread_pos_id').hide();
            $('.tag_pos_id').hide();
            $('#display_type').show();
        } else if ($(this).val() === '$type_thread') {
            $('.tag_ids').hide();
            $('.thread_pos_id').show();
            $('.tag_pos_id').hide();
            $('#display_type').show();
        } else if ($(this).val() === '$type_tag_pos') {
            $('.tag_ids').hide();
            $('.thread_pos_id').hide();
            $('.tag_pos_id').show();
            $('#display_type').show();
        } else {
            $('.tag_ids').hide();
            $('.thread_pos_id').hide();
            $('.tag_pos_id').hide();
        }
    });
    $(document).on('click', 'input[name="Block[displayType]"]', function(event) {
      if($(this).val() === '$hot_tag'){
           $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/zWscSkr.png">');
           $('#term_chose').hide();
      }else if($(this).val() ==='$term_chose'){
           $('#term_chose').show();
             $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/nRL3wTW.png">');
      }else{
            $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/nRL3wTW.png">');
            $('#term_chose').hide();
      }
    });
    getchoi('$display');
    function getchoi(display){
      $('#suggest_bar').show()
      if(display === '$hot_tag'){
           $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/zWscSkr.png">');
           $('#term_chose').hide();
      }else if(display ==='$term_chose'){
            $('#term_chose').show();
             $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/nRL3wTW.png">');
      }else{
            $("#review").html('<img style=" height:100%;width:100%" src="https://i.imgur.com/nRL3wTW.png">');
            $('#term_chose').hide();
      }
    }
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
    
    $('#tag_ids').select2({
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
    
    $('#thread_pos_id').select2({
    minimumInputLength: 1,
    multiple: false,
    quietMillis: 150,
    cache: false,
    tokenSeparators: [','],
    ajax: {
        url: '$thread_pos_url',
        type: 'GET',
        dataType: 'json',
        data: function (thread_pos, page) {
            return {q:thread_pos, limit:10};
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
                url: '$thread_pos_name_by_id',
                type: 'GET',
                data: {id:id},
                results: function(data, xhr){},
            }).done(function(threadPosName) {
                console.log(threadPosName);
                callback({id:id, text:threadPosName});
            });
        }
    },
    placeholder: 'Nhập sự kiện'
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
$this->registerJs($script , \yii\web\View::POS_END);

?>