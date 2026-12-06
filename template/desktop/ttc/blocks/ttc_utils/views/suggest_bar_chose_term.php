<?php use template\components\ttc\TtcHelpers;

if (!empty($arrTerm)): ?>
<div class="title">
    <?=$arrTerm['icon']?>
    <div class="inner-title">
        <h2 class="active"><a href="<?=$arrTerm['link']?>" title="<?=$arrTerm['name']?>"><?=$arrTerm['name']?></a>
        </h2>
        <ul class="list-cat">
            <?php if (!empty($list)):?>
                <?php foreach ($list as $key => $value): ?>
                    <?php $taglink = stripVietnamese($value['tag_link']); ?>
                    <li><a href="<?=$taglink?>" title="<?=$value['tag_name']?>"><span style="text-transform: capitalize;"><?=TtcHelpers::printTagName($value['tag_name'])?></span></a></li>
                <?php endforeach;?>
            <?php endif;?>
        </ul>
    </div>
</div>
<?php endif;?>