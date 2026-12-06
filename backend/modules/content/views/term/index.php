<?php
use lib\single\ModelManager;
?>
<?= ModelManager::widget(['model' => \common\models\TermSearch::class,'params' => q()->queryParams,'view_path' => '@backend/modules/content/widgets/views/term/term_form_widget']); ?>