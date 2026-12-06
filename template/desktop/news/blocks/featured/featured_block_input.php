<?php
use yii\helpers\Html;
use backend\modules\pb\models\pb\Block;
use template\desktop\news\blocks\featured\Constants;
use backend\modules\content\config\Constant;
use common\components\data\ConstantDefine;
?>
<div name="div-block-content-<?php echo $block_model->id;?> row">
    <div class="col-md-12">
        <?php echo Html::radioList('Block[dataSource]',$block_model->dataSource,Constants::getDataSources(), array( 'separator' => " "));?>
    </div>
    <div class="col-md-12">
        <?= Html::dropDownList('Block[viewFile]',$block_model->viewFile,Constants::getViews(),['class' => 'form-control']);?>
    </div>
	<div class="col-md-12" id="dynamic-gro  up-block">
		<h1>Items : </h1>
        <?php
        $tables = is_null($block_model->items) ? []: $block_model->items;
        ?>
		<?php if(!empty($tables)): ?>
			<?php foreach($tables as $k => $v):?>
			<div class="form-inline dynamic-group p-2">
				<input type="button" class="add_team btn btn-small btn-success" value="+" />
				&nbsp;
				<input type="button" class="remove_team btn btn-small btn-danger" value="-" />
				&nbsp;
				<?= Html::dropDownList('prior[][]',$v['prior'],Constants::getPriors(),['class' => 'form-control']);?>
				&nbsp;
				<?= Html::dropDownList('type[][]',$v['type'],ConstantDefine::getAvailableContentType(),['class' => 'form-control']);?>
				&nbsp;
				<input type="number" min="1" max="10000" name="number[][]" placeholder="<?=t('page_block','Number of items display')?>"  value="<?= $v['number'];?>" class="form-control"/>
				&nbsp;
				<?= Html::dropDownList('term[][]',$v['term'],Constants::getTerms(),['class' => 'form-control']);?>
			</div>
			<?php endforeach; ?>
		<?php else: ?>
			<div class="form-inline dynamic-group p-2">
				<input type="button" class="add_team btn btn-small btn-success" value="+" />
				&nbsp;
				<input type="button" class="remove_team btn btn-small btn-danger" value="-" />
				&nbsp;
                <?= Html::dropDownList('prior[][]','',Constants::getPriors(),['class' => 'form-control']);?>
				&nbsp;
                <?= Html::dropDownList('type[][]','',ConstantDefine::getAvailableContentType(),['class' => 'form-control']);?>
				&nbsp;
				<input type="number" min="1" max="10" name="number[][]" placeholder="<?=t('page_block','Number of items display')?>"  value="" class="form-control" />
				&nbsp;
                <?= Html::dropDownList('term[][]','',Constants::getTerms(),['class' => 'form-control']);?>
			</div>
		<?php endif;?>
	</div>

<hr>
    <div class="clearfix"></div>
</div>
<?php
$priorDropdown = noWp(Html::dropDownList('prior[][]','',Constants::getPriors(),['class' => 'form-control']));
$typeDropdown = noWp(Html::dropDownList('type[][]' , '' ,ConstantDefine::getAvailableContentType(),['class' => 'form-control']));
$termDropdown = noWp(Html::dropDownList('term[][]','',Constants::getTerms(),['class' => 'form-control']));
$itemDisplayMsg  =t('page_block','Number of items display');
$js = <<<JS
	var dynamicObject = {
        template: function(option) {
            var html = "";
                html += "<div class=\"form-inline dynamic-group p-2\">";
                html += "<input type=\"button\" class=\"add_team btn btn-small btn-success\" value=\"+\" />";
                html += "&nbsp;";
                html += "<input type=\"button\" class=\"remove_team btn btn-small btn-danger\" value=\"-\" />";
                html += "&nbsp;";
                html += '$priorDropdown';
                html += "&nbsp;";      
                html += '$typeDropdown';
                html += "&nbsp;";
                html += '<input type="number" min="1" max="10" name="number[][]" placeholder="$itemDisplayMsg"  value="" class="form-control"/>';
                html += "&nbsp;"; 
                html += '$termDropdown';
            return html;
		}
	};
	$(document).on('click','.add_team',function(event){
		var teamIndex = $(this).closest(".tab-pane").data('id');
		var teamDiv = dynamicObject.template(1);
		$(teamDiv).insertAfter($(this).parent());
	});
	
	$(document).on('click','.remove_team',function(event){
		$(this).parent().remove();
	});
	
JS;
$this->registerJS($js, \yii\web\View::POS_READY);

?>
