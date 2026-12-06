<div class="suggest-bar">
    <ul class="subMenu-bottom">
        <li><a href="javascript:void(0)" rel="nofollow" title="Breaking news" class="icon-direction"> </a></li>
        <?php use template\components\ttc\TtcHelpers;

        if (!empty($list)) :?>
            <?php foreach ($list as $key => $value) : ?>
                <?php $taglink = stripVietnamese($value['tag_link']);?>
                <li><a href="<?=$taglink?>" title="<?=$value['tag_name']?>"><span style="text-transform: capitalize;"><?=TtcHelpers::printTagName($value['tag_name'])?></span></a></li>
            <?php endforeach;?>
        <?php endif;?>
    </ul>
</div>