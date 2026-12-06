<?php
/**
 * @author quocdaijr
 * @time 11:10, 13/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\desktop\ttc\blocks\ttc_custom_list\Constants;
use template\components\ttc\TtcHelpers;

?>
<!------------------------HOME BLOCK SONG TRE & THE THAO--------------------->
<?php if (!empty($list)): ?>
    <div class="block block-last">
        <?php foreach ($list as $key => $value) : ?>
            <?php if ($key == Constants::LIST_LEFT_CHOICE_TERM): ?>
                <?php if (!empty($value['data'])): ?>
                    <?php
                    $result = array();
                    if (!empty($value['data'][0]) && is_array($value['data'][0])) {
                        foreach ($value['data'][0]['object_terms'] as $term) {
                            if ($value['term_select'] == $term['id']) {
                                $result = $term;
                            }
                        }
                    }
                    $termNameLeft = !empty($result['name']) ? getNameTerm($result['name']) : '';
                    $termLinkLeft = !empty($result['slug']) ? TtcHelpers::getLinkTermBySlug($result['slug']) : '';
                    $left_termLink = preg_replace('/\/.*\//m', '/', $termLinkLeft);
                    ?>
                    <div class="box box-left">
                        <div class="title">
                            <!--                    <i class="icon icon-young"></i>-->
                            <?= \template\components\ttc\TtcHelpers::getIconById($value['term_select']) ?>
                            <div class="inner-title">
                                <h2 class="active"><a href="<?= $left_termLink ?>"
                                                      title="<?= $termNameLeft ?>"><?= $termNameLeft ?></a></h2>
                                <?php if (!empty($tags[Constants::LIST_LEFT_CHOICE_TAG])): ?>
                                    <ul class="list-cat">
                                        <?php foreach ($tags[Constants::LIST_LEFT_CHOICE_TAG] as $tag): ?>
                                            <?php $taglink = stripVietnamese($tag['tag_link']); ?>
                                            <li>
                                                <a href="<?= $taglink ?>"
                                                   title="<?= $tag['tag_name'] ?>"><?= TtcHelpers::printTagName($tag['tag_name']) ?></a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="row">
                            <?php foreach ($value['data'] as $k => $item): ?>
                                <div class="col-6">
                                    <article class="art art-young">
                                        <a href="<?= getLink($item['object_url']) ?>"
                                           title="<?= $item['object_title'] ?>"><img
                                                    src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '229', $item) : getImgDefaultTtc() ?>"
                                                    alt='<?= $item['object_title'] ?>'></a>
                                        <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                                    data-comment="<?= $item['id'] ?>"
                                                    href="<?= getLink($item['object_url']) ?>"><?= $item['object_title'] ?></a>
                                        </h4>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php elseif ($key == Constants::LIST_RIGHT_CHOICE_TERM): ?>
                <?php if (!empty($value['data'])): ?>
                    <?php
                    $result = array();
                    if (!empty($value['data'][0]) && is_array($value['data'][0])) {
                        foreach ($value['data'][0]['object_terms'] as $term) {
                            if ($value['term_select'] == $term['id']) {
                                $result = $term;
                            }
                        }
                    }
                    $termNameRight = !empty($result['name']) ? getNameTerm($result['name']) : '';
                    $termLinkRight = !empty($result['slug']) ? TtcHelpers::getLinkTermBySlug($result['slug']) : '';
                    $right_termLink = preg_replace('/\/.*\//m', '/', $termLinkRight);
                    ?>
                    <div class="box box-right">
                        <div class="title">
                            <!--                    <i class="icon icon-sport"></i>-->
                            <?= \template\components\ttc\TtcHelpers::getIconById($value['term_select']) ?>
                            <div class="inner-title">
                                <h2 class="active"><a href="<?= $right_termLink ?>"
                                                      title="<?= $termNameRight ?>"><?= $termNameRight ?></a></h2>
                                <?php if (!empty($tags[Constants::LIST_RIGHT_CHOICE_TAG])): ?>
                                    <ul class="list-cat">
                                        <?php foreach ($tags[Constants::LIST_RIGHT_CHOICE_TAG] as $tag): ?>
                                            <?php $taglink2 = stripVietnamese($tag['tag_link']); ?>
                                            <li>
                                                <a href="<?= $taglink2 ?>"
                                                   title="<?= $tag['tag_name'] ?>"><?= TtcHelpers::printTagName($tag['tag_name']) ?></a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="row">
                            <?php foreach ($value['data'] as $k => $item): ?>
                                <div class="col-6">
                                    <article class="art art-young">
                                        <a href="<?= getLink($item['object_url']) ?>"
                                           title="<?= $item['object_title'] ?>"><img
                                                    src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '229', $item) : getImgDefaultTtc() ?>"
                                                    alt='<?= $item['object_title'] ?>'
                                            >
                                        </a>
                                        <h4 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                                    data-comment="<?= $item['id'] ?>"
                                                    href="<?= getLink($item['object_url']) ?>"><?= $item['object_title'] ?></a>
                                        </h4>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
