<?php
use yii\helpers\Html;
use backend\modules\pb\models\pb\Block;
use template\desktop\news\blocks\featured\Constants;
use backend\modules\content\config\Constant;
use common\components\data\ConstantDefine;
?>
<div name="div-block-content-<?php echo $block_model->id;?> row">
	<div class="col-md-4">
		<?= Html::dropDownList('Block[types]',$block_model->types,\template\desktop\news\blocks\authenticate\Authenticate::getTypes(),['class' => 'form-control']);?>
	</div>

</div>
<hr>
<div class="clearfix"></div>


