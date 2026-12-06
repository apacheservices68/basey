<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 13/07/19
 * Time: 14:17
 */

use common\models\pageblock\Block;
use yii\helpers\Html;
use backend\assets\Select2Asset;
use template\mobile\ttc\blocks\ttc_mobile_event\Constants;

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
    <div name="div-block-content-<?php echo $block_model->id;?>">
        <div class="col-md-12">
            <?= Html::label("Hiển thị vi trí: ", ''); ?>
            <?php echo Html::radioList('Block[choice]', $block_model->choice, Constants::getChoice(), array('separator' => "  ", 'id' => 'block-choice')); ?>
        </div>
        <div class="clear"></div>
        <div class="clear"></div>

        <div class="region number col-md-12" id="region-number">
            <?php echo Html::label(\common\models\pageblock\Block::getLabel($block_model,'Số tin hiển thị'),''); ?>
            <?php echo Html::textInput("Block[number]", $block_model->number,['type' => 'number']); ?>
        </div>

        <div class="clear"></div>
        <div class="region thread_id col-md-12" style="margin-right: 10px; display: none">
            <?php echo Html::label(Block::getLabel($block_model,'Sự kiện'),''); ?> <br />
            <?php echo Html::hiddenInput("Block[thread_id]", $block_model->thread_id, ['class'=>'txt_thread_id', 'id'=>'thread_id', 'style'=> 'width:100%']); ?>
        </div>
    </div>

<?php
$list_object_by_event = Constants::LIST_OBJECT_BY_EVENT;
$event_detail = Constants::EVENT_DETAIL;
$related_event = Constants::RELATED_EVENT;
$slider_event = Constants::LIST_SLIDER_BY_POSITION_THREAD;

$thread_url = '/thread/thread/get-thread';
$thread_name_by_id = '/thread/thread/get-name-thread-by-id';

//$thread_pos_url = '/thread/thread-position/get-thread-position';
//$thread_pos_name_by_id = '/thread/thread-position/get-name-thread-position-by-id';

$js = <<<JS
    $(document).ready(function(e){
        workflowUtil($('input[name="Block[choice]"]:checked').val(), 1);
    });
    $(document).on('click','input[name="Block[choice]"]',function(event){
        workflowUtil($(this).val(),0);
    });
    var workflowUtil = function(choice, update){
        switch (choice) {
          case '$event_detail':
              $('#region-number').hide();
              $('input[name="Block[number]').val('');
              break;
          case '$list_object_by_event':
              $('#region-number').show();
              $('input[name="Block[number]').val(10);
              break;
          case '$related_event':
              $('#region-number').show();
              $('input[name="Block[number]').val(6);
              break;
          case '$slider_event':
              $('#region-number').show();
              $('input[name="Block[number]').val(6);
              $('.thread_id').show();
          default:
              break;
        }
    };
    
    $('#thread_id').select2({
    minimumInputLength: 1,
    multiple: false,
    quietMillis: 150,
    cache: false,
    tokenSeparators: [','],
    ajax: {
        url: '$thread_url',
        type: 'GET',
        dataType: 'json',
        data: function (thread, page) {
            return {q:thread, limit:10};
        },
        results: function (data, page) {
            return { results: data };
        },
    },
    
    createSearchChoice: function(term, data) {
        if ($(data).filter( function() {
            return this.name.localeCompare(term)===0;
        }).length === 0) {
            return "";
        }
    },
    formatResult: function(data) {
        return '<div>' + data.name +'</div>';
    },
    formatSelection: function(data) {
        return data.name;
    },
    initSelection: function(element, callback) {
       var id = $(element).val();
        console.log(id);
        if (id !== '') {
            $.ajax ({
                url: '$thread_name_by_id',
                type: 'GET',
                data: {id:id},
                results: function(data, xhr){},
            }).done(function(threadName) {
                callback({id:id, name:threadName});
            });
        }
    },
    placeholder: 'Nhập sự kiện'
});
JS;
$this->registerJS($js, \yii\web\View::POS_END);