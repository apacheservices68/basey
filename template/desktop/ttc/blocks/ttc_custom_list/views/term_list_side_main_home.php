<?php
/**
 * @author duynn
 * @time 17:13, 16/10/2019
 * @Block Đời cười
 */

use template\desktop\ttc\blocks\ttc_custom_list\Constants;
use template\components\ttc\TtcHelpers;

?>
<?php if (!empty($list['data'])): ?>
<div class="block-funny">
    <?php if (!empty($list['data'][Constants::LIST_NEWEST])): ?>
        <?php
        $result = array();
        if (!empty($list['data'][Constants::LIST_NEWEST][0]) && is_array($list['data'][Constants::LIST_NEWEST][0])) {
            foreach ($list['data'][Constants::LIST_NEWEST][0]['object_terms'] as $term) {
                if ($list['term_select'] == $term['id']) {
                    $result = $term;
                }
            }
        }
        $termName = !empty($result['name']) ? getNameTerm($result['name']) : '';
        $termLink = !empty($result['slug']) ? TtcHelpers::getLinkTermBySlug($result['slug']) : '';
        $_termLink = preg_replace('/\/.*\//m', '/', $termLink);
        ?>
        <div class="title">
            <!--                    <i class="icon icon-laugh"></i>-->
            <?= \template\components\ttc\TtcHelpers::getIconById($list['term_select']) ?>
            <div class="inner-title">
                <h2 class="active"><a href="<?= $_termLink ?>" title="<?= $termName ?>"><?= $termName ?></a></h2>
                <?php if (!empty($tags)): ?>
                    <ul class="list-cat">
                        <?php foreach ($tags as $tag): ?>
                            <?php $taglink = stripVietnamese($tag['tag_link']); ?>
                            <li><a href="<?= $taglink ?>"
                                   title="<?= $tag['tag_name'] ?>"><?= TtcHelpers::printTagName($tag['tag_name']) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        <article class="art-young">
            <a href="<?= getLink($list['data'][Constants::LIST_NEWEST][0]['object_url']) ?>" title="<?= $list['data'][Constants::LIST_NEWEST][0]['object_title'] ?>">
                <img src="<?= !empty($list['data'][Constants::LIST_NEWEST][0]['object_thumbnail']) ? echoImageRatio($list['data'][Constants::LIST_NEWEST][0]['object_thumbnail'], '270', $list['data'][Constants::LIST_NEWEST][0]) : getImgDefaultTtc() ?>"
                    alt="<?= $list['data'][Constants::LIST_NEWEST][0]['object_title'] ?>"
                >
            </a>
            <div class="des">
                <h4 class="hasComment"
                    data-linkgetcount="<?= getKeyCountCm($list['data'][Constants::LIST_NEWEST][0]['id']) ?>">
                    <a data-comment="<?= $list['data'][Constants::LIST_NEWEST][0]['id'] ?>"
                       href="<?= getLink($list['data'][Constants::LIST_NEWEST][0]['object_url']) ?>"
                       data-comment="<?= $list['data'][Constants::LIST_NEWEST][0]['id'] ?>"
                       title="<?= $list['data'][Constants::LIST_NEWEST][0]['object_title'] ?>"><?= $list['data'][Constants::LIST_NEWEST][0]['object_title'] ?></a>
                </h4>
                <p><?= minimizeSentence($list['data'][Constants::LIST_NEWEST][0]['object_excerpt'], 100) ?></p>
            </div>
        </article>
    <?php endif; ?>
</div>
<?php endif;?>