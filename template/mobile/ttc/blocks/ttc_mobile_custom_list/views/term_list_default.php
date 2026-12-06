<?php
/**
 * @author quocdaijr
 * @time 13:57, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;
use template\mobile\ttc\blocks\ttc_mobile_custom_list\Constants;
?>

<?php if (!empty($list['data'])) : ?>
    <div class="hightlight">
        <div class="container">
        <?php if (!empty($list['data'][Constants::LIST_NEWEST])) : ?>
            <?php
            $result = [];
            if (!empty($list['data'][Constants::LIST_NEWEST][0])) {
                foreach ($list['data'][Constants::LIST_NEWEST][0]['object_terms'] as $term) {
                    if ($list['term_select'] == $term['id']) {
                        $result = $term;
                    }
                }
            }
            $term_id =!empty($result['id']) ? $result['id'] : '';
            $Term = TtcHelpers::printTermObj($term_id);
            ?>
            <div class="title">
                <h2>
                    <?=TtcHelpers::getIconById($list['term_select'])?>
                    <a href="<?= $Term['slug'] ?>" title="<?= $Term['name']?>"><?= $Term['name']?></a>
                </h2>
            </div>
        <?php elseif (!empty($list['data'][Constants::LIST_PRIOR])) : ?>
            <?php
            $result = [];
            if (!empty($list['data'][Constants::LIST_PRIOR][0])) {
                foreach ($list['data'][Constants::LIST_PRIOR][0]['object_terms'] as $term) {
                    if ($list['term_select'] == $term['id']) {
                        $result = $term;
                    }
                }
            }
            $term_id =!empty($result['id']) ? $result['id'] : '';
            $Term = TtcHelpers::printTermObj($term_id);
            ?>
            <div class="title">
                <h2>
                    <?=TtcHelpers::getIconById($list['term_select'])?>
                    <a href="<?= $Term['slug'] ?>" title="<?= $Term['name']?>"><?= $Term['name']?></a>
                </h2>
            </div>
        <?php endif;?>
            <?php
                $objectPrior = $list['data'][Constants::LIST_PRIOR];
                $listNewest = $list['data'][Constants::LIST_NEWEST];
            ?>
            <?php if (!empty($objectPrior[0])) :?>
            <article class="art-feature">
                <a href="<?= getLink($objectPrior[0]['object_url']) ?>"
                   title="<?= $objectPrior[0]['object_title']?>" class="thumbs">
                    <img src="<?= !empty($objectPrior[0]['object_thumbnail'])
                        ? echoImageRatio($objectPrior[0]['object_thumbnail'], '475')
                        : getImgDefaultTtc()?>" class="lazy"
                        alt='<?= $objectPrior[0]['object_title']?>'
                    />
                </a>
                <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($objectPrior[0]['id'])?>">
                    <a href="<?= getLink($objectPrior[0]['object_url']) ?>"
                       title="<?= $objectPrior[0]['object_title']?>"
                       data-comment="<?=$objectPrior[0]['id']?>">
                        <?= $objectPrior[0]['object_title']?>
                    </a>
                </h3>
            </article>
            <?php endif;?>
            <ul class="list-news">
            <?php if (!empty($listNewest)) :?>
                <?php foreach ($listNewest as $k => $item) : ?>
                    <li>
                        <article class="art art-new-left">
                            <div class="des">
                                <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                                    <a href="<?= getLink($item['object_url']) ?>"
                                       title="<?= $item['object_title']?>"
                                       data-comment="<?=$item['id']?>">
                                        <?= $item['object_title']?>
                                    </a>
                                </h3>
                              <span class="day" data-time="<?=$item['object_date']?>"></span>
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
                            <a href="<?= getLink($item['object_url']) ?>"
                               title="<?= $item['object_title']?>" class="thumbs">
                                <img src="<?= !empty($item['object_thumbnail'])
                                    ? echoImageRatio($item['object_thumbnail'], '226')
                                    : getImgDefaultTtc()?>" class="lazy"
                                    alt='<?= $item['object_title']?>'
                                />
                            </a>
                        </article>
                    </li>
                <?php endforeach;?>
            <?php endif;?>
            </ul>
        </div>
    </div>
<?php endif;?>
<?php
$script = <<<JS
 swiper_mobile();
JS;
$this->registerJs($script, \yii\web\View::POS_END);
?>

