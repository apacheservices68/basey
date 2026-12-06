<?php
use yii\helpers\Html;
use backend\modules\pb\models\pb\Block;
?>

<?php echo $this->render(Yii::getAlias('_register_codemirror'), ['textArea' => 'Block-html']) ?>
<div name="div-block-content-<?php echo $block_model->id;?>">
    <div class="row">
		<div class="col-sm-12">
            <div class="form-group">
	            <?php echo Html::label(Block::getLabel($block_model,'html'),''); ?>
            </div>
            <div class="form-group">
	            <?php echo Html::textArea("Block[html]",
		            $block_model->html ,array('id'=>'Block-html',
			            'rows'=>15, 'cols'=>50, 'style'=>'width:100%'

		            )); ?>
            </div>
        </div>
    </div>
</div>
