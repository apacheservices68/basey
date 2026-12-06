<?php

use template\components\ttc\TtcHelpers;
$menu = z()->dbHelper->getMenuById(1);
?>
<?php if(!empty($menu)) : ?>
<div class="modal" id="menuModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content animate-bottom"> <!-- class gọi animation nè -->
            <div class="modal-header">
                <h4 class="modal-title"> Chuyên mục</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="icon icon-close-popup"></i></button>
            </div>
            <div class="modal-body">
                <ul class="modal__menu title-list">
                    <?php foreach ($menu as $val) : ?>
                        <li>
                       <?= TtcHelpers::getIconsBySlug($val);?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php endif;?>
