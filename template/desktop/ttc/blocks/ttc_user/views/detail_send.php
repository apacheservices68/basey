<?php
?>
<?php if(!empty($list)) : ?>
    <?php foreach ($list as $item): ?>
        <article class="art-post">
            <h4><a style="color:#333" href="<?=getLink($item['object_url'])?>" title="<?= $item['object_title']?>"><?= $item['object_title']?></a></h4>
            <span class="time">Gửi ngày:  <?= date('d.m.y',(int)$item['object_date']); ?></span>
            <div class="row">
                <figure class="col">
                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'720',$item) : ''?>" alt='<?= $item['object_title']?>'>
                </figure>
            </div>
        </article>
    <?php endforeach;?>
<?php endif; ?>
