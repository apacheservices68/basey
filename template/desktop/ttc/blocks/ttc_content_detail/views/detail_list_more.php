<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 23/03/2019
 * Time: 12:57
 */
?>
<?php if (!empty($list)): ?>
    <div class="list-enter">
        <h3 class="title-style"><?= t('frontend', 'Có thể bạn quan tâm')?></h3>
        <div class="row">
            <?php foreach ($list as $key => $item): ?>
                <div class="col">
                    <article class="art-enter-s">
                        <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>">
                            <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'234',$item) : getImgDefaultTtc()?>"
                                alt='<?= $item['object_title'] ?>'
                            >
                            <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : '';?>
                        </a>
                        <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>"><a data-comment="<?=$item['id']?>" href="<?= getLink($item['object_url']) ?>"><?= $item['object_title'] ?></a></h4>
                    </article>
                </div>
            <?php endforeach;?>
        </div>
    </div>
    <span class="line-border"></span>
<?php endif;?>
