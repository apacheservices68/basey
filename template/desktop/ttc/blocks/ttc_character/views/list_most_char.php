<?php
/**
 * @author quocdaijr
 * @time 19:14, 22/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php if (!empty($data)): ?>
<aside class="sidebar">
    <div class="block-bar block-qc">
        <video style="width: 300px;height: 600px;" autoplay="" muted="">
            <source src="https://cdncuoi.tuoitre.vn/ttc/r/2019/09/02/demo-promo-1567358114.mp4" type="video/mp4">
        </video>
    </div>
    <div class="block-bar sticky-top">
        <div class="bg-gray">
            <h3 class="title-style">Bài Mới Của Các Tác Giả Khác</h3>
            <?php foreach ($data as $key => $item): ?>
                <?php if ($key == 0): ?>
                    <?php if (!empty($item['object_character'][0])): ?>
                        <article class="art-bar-s art-hori no-border">
                            <a href="<?= getLink($item['object_character'][0]['object_url']) ?>"><img src="<?= !empty($item['object_character'][0]['object_thumbnail']) ? echoImageRatio($item['object_character'][0]['object_thumbnail'],'122',$item['object_character'][0]) : getImgDefaultTtc()?>" alt=""></a>
                            <div class="des">
                                <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                                    <a data-comment="<?=$item['id']?>" href="<?= getLink($item['object_character'][0]['object_url']) ?>" title="<?= getLink($item['object_character'][0]['object_title']) ?>"><?= getLink($item['object_character'][0]['object_title']) ?></a>
                                </h4>
                                <a class="author" href="<?= getLink($item['character_url'])?>"><?= $item['character_name']?></a>
                            </div>
                        </article>
                    <?php endif;?>
                <?php else: ?>
                    <?php if (!empty($item['object_character'][0])): ?>
                        <article class="art-bar-s art-hori">
                            <a href="<?= getLink($item['object_character'][0]['object_url']) ?>"><img src="<?= !empty($item['object_character'][0]['object_thumbnail']) ? echoImageRatio($item['object_character'][0]['object_thumbnail'],'122',$item['object_character'][0]) : getImgDefaultTtc()?>" alt=""></a>
                            <div class="des">
                                <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                                    <a data-comment="<?=$item['id']?>" href="<?= getLink($item['object_character'][0]['object_url']) ?>" title="<?= getLink($item['object_character'][0]['object_title']) ?>"><?= getLink($item['object_character'][0]['object_title']) ?></a>
                                </h4>
                                <a class="author" href="<?= getLink($item['character_url'])?>"><?= $item['character_name']?></a>
                            </div>
                        </article>
                    <?php endif;?>
                <?php endif;?>
            <?php endforeach;?>
        </div>
    </div>
</aside>
<?php endif;?>