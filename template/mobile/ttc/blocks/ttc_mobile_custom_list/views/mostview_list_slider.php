<?php
/**
 * @author quocdaijr
 * @time 15:45, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php if (!empty($list)) : ?>
<div class="hightlight hightlight-slide">
    <div class="container">
        <div class="title-border">
            <h2><a><?= $title != '' ? $title : 'Đáng chú ý'?></a>
            </h2>
        </div>
        <div class="slider single-item-1">
        <?php foreach ($list as $key => $item) : ?>
            <div>
                <article class="art-main">
                    <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title']?>" class="thumbs">
                        <img src="<?= !empty($item['object_thumbnail'])
                            ? echoImageRatio($item['object_thumbnail'], '300')
                            : getImgDefaultTtc()?>"
                            alt='<?= $item['object_title'] ?>'
                        >
                    </a>
                    <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                        <a href="<?= getLink($item['object_url']) ?>"
                           title="<?= $item['object_title']?>"
                            data-comment="<?=$item['id']?>">
                            <?= $item['object_title']?>
                        </a>
                    </h3>
                </article>
            </div>
        <?php endforeach;?>
        </div>
    </div>
</div>
<span class="border-m"></span>
<?php endif;?>