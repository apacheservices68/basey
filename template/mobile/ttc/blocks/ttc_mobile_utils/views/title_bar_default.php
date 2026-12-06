<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 08:46
 */
use template\components\ttc\TtcHelpers;
?>
<?php if (!empty($term)):?>
    <div class="title">
        <h2>
            <?=\template\components\ttc\TtcHelpers::getIconById($term['id'])?>
            <a href="<?=TtcHelpers::getLinkTermBySlug($term['slug'])?>" title="<?= getNameTerm($term['name']) ?>"><?= getNameTerm($term['name']) ?></a>
        </h2>
    </div>
<?php endif;?>
