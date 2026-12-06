<?php
/**
 * @author quocdaijr
 * @time 17:32, 12/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;

?>
<?php if (!empty($list)): ?>
    <div class="list-news">
        <?php foreach ($list as $key => $item): ?>
            <?php
            $result = array();
            foreach ($item['object_terms'] as $term) {
                if ($item['term_primary'] == $term['id']) {
                    $result = $term;
                }
            }
            $termName = !empty($result['name']) ? getNameTerm($result['name']) : '';
            ?>
            <?php if ($key == 0): ?>
                <article class="art-style">
                    <a class="thumb" href="<?= getLink($item['object_url']) ?>">
                        <img
                                src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], null, $item) : getImgDefaultTtc() ?>"
                                alt='<?= $item['object_title'] ?>'>
                    </a>
                    <div class="des">
                        <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                    data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                    title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h3>
                        <a class="btn-viewmore" href="<?= getLink($item['object_url']) ?>"
                           title="<?= getLink($item['object_url']) ?>">Xem thêm <i class="icon icon-viewmore"></i></a>
                    </div>
                </article>
            <?php elseif ($key == 1): ?>
                <article class="art-lastest art-b">
                    <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"><img
                                src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], null, $item) : getImgDefaultTtc() ?>"
                                style="">
                        <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                    </a>
                    <div class="des">
                        <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                    data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                    title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>

                            <span class="outer-icon">
                                <span class="number"><?= $item['object_comment_count'] ?></span><i
                                        class="icon icon-comment"></i>
                            </span>

                        </h3>
                        <a class="cat" href="#"><?= $termName ?></a>
                        <?php $related_object = !empty($item['related_objects'][0]) ? $item['related_objects'][0] : array() ?>
                        <?php if (!empty($related_object)) :
                            $link = TtcHelpers::getLinkObject($related_object);
                            ?>
                            <article class="art-s">
                                <h4><a href="<?= getLink($link) ?>"
                                       title="<?= $related_object['object_title'] ?>"><?= $related_object['object_title'] ?></a>
                                </h4>
                            </article>
                        <?php endif; ?>
                    </div>
                </article>
            <?php else: ?>
                <article class="art-lastest">
                    <a href="<?= getLink($item['object_url']) ?>" title=""><img
                                src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], null, $item) : getImgDefaultTtc() ?>"
                                style="">
                        <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                    </a>
                    <div class="des">
                        <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>"><a
                                    data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                    title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h3>
                        <a class="cat" href="#"><?= $termName ?></a>
                    </div>
                </article>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
