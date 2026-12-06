<?php
/**
 * Created by PhpStorm.
 * User: thanhdanpc
 * Date: 28/03/2019
 * Time: 15:29
 */
?>
<?php
use yii\helpers\Html;
use backend\assets\Select2Asset;
Select2Asset::register($this);

function getPosition()
{
    return array(
        'content' => 'Khối nội dung bài viết',
        'topbiemhoa' => 'Khối top biếm họa',
        'quantam' => 'Khối có thể quan tâm',
        'docthem' => 'Khối đọc thêm',
    );
}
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
        <?= Html::label("Hiển thị vi tri: ", ''); ?>
        <?php echo Html::radioList('Block[blockPosition]', $block_model->blockPosition, getPosition(), array('separator' => "  ", 'id' => 'block-choice')); ?>
    </div>
    <div class="clear"></div>
</div>

