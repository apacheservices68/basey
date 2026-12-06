<?php
use backend\assets\BackendAsset;
$bundle = BackendAsset::register($this);
?>
<?php $this->beginContent('@backend/views/layouts/base.php'); ?>
<div class="card">
    <div class="card-body">
        <?php echo $content ?>
    </div>
</div>
<?php $this->endContent(); ?>
