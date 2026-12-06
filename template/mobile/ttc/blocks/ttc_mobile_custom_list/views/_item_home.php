<?php use template\components\ttc\TtcHelpers;

if (!empty($list)) :?>
    <?php foreach ($list as $key => $item) :?>
        <article class="art art-new-left">
            <div class="des">
                <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                    <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title']?>"
                        data-comment="<?=$item['id']?>">
                        <?= $item['object_title']?>
                    </a>
                </h3>
                <?php
                $Term = TtcHelpers::printTermObj($item['term_primary']);
                ?>
                <a class="link-cat" href="<?=$Term['slug'] ?>"><?= $Term['name']?></a>
                <?php if (!empty($item['tags'])): ?>
                    <section class="bread-crumbs bread-tag swiper-menu">
                        <div class="bread-slide swiper-wrapper">
                            <?php foreach ($item['tags'] as $k => $v) : ?>
                                <div class="swiper-slide"><a href="<?=TtcHelpers::printTagLink($v['tag_slug'],$v['id'])?>" title="<?=TtcHelpers::printTagName($v['tag_name'])?>"><?=TtcHelpers::printTagName($v['tag_name'])?></a></div>
                            <?php endforeach;?>
                        </div>
                    </section>
                <?php endif;?>
            </div>
            <a href="<?= getLink($item['object_url']) ?>" title=" <?= $item['object_title']?>" class="thumbs">
                <img src="<?= !empty($item['object_thumbnail'])
                    ? echoImageRatio($item['object_thumbnail'], '226')
                    : getImgDefaultTtc()?>" class="lazy"
                    alt='<?= $item['object_title']?>'
                >
            </a>
        </article>
    <?php endforeach;?>
<?php endif;?>
