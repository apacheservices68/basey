<?php
if($blocks) {
    $render = new \template\widgets\BlockRenderTemplateWidget();
    foreach ($blocks as $k => $block_id) {
        if (!empty($block_id)) {
            $block = z()->dbHelper->getBlockById($block_id);
            if ($block) {
                $render->blockRender($block);
            }
        }
    }
}