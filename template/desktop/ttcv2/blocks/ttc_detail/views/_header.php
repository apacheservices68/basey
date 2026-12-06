<?php
use template\components\ttc\TtcHelpers;
?>
<?php if(!empty($detail)) :
  $TimAgo = date('d/m/Y H:i',$detail['object_date']);
  $icons = $title = TtcHelpers::getIconbyTermid($detail['term_primary'], 'img');
  $Term = TtcHelpers::printTermObj($detail['term_primary']);
?>
<h2 class="title-s">
    <span><img src="<?=$icons?>" alt=""><?=$Term['name']?></span>
</h2>
<div class="top-art">
    <h1><?=$detail['object_title']?></h1>
    <ul class="tool-author">
        <li class="author-art"><a href="#" title=""><b><?=$detail['object_author_name']?></b></a></li>
        <li class="date"><i class="icon-clock-s"></i> <?=$TimAgo?></li>
        <?php if(!empty($detail['topic'])) : ?>
        <li class="date"><a class="category" href="<?=TtcHelpers::printTagLink($detail['topic']['tag_slug'],$detail['topic']['id'])?>" tabindex="0"><?=$detail['topic']['tag_name']?></a></li>
        <?php endif; ?>
    </ul>
</div>
<?php endif; ?>