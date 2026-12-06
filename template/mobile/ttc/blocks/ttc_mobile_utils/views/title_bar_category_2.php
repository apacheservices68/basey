<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 08:45
 */
use template\components\ttc\TtcHelpers;
?>
<?php if (!empty($term)):?>
<div class="title title-bottom borderb-0">
    <h1>
        <?=\template\components\ttc\TtcHelpers::getIconById($term['id'])?>
        <a href="<?=TtcHelpers::getLinkTermBySlug($term['slug'])?>" title="<?= getNameTerm($term['name']) ?>"><?= getNameTerm($term['name']) ?></a>
    </h1>
</div>
<?php endif;?>
