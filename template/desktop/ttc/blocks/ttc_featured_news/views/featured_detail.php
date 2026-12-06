<?php
/**
 * @author quocdaijr
 * @time 14:33, 14/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\desktop\ttc\blocks\ttc_featured_news\Constants;
use template\components\ttc\TtcHelpers;

?>
<?php if (!empty($list)): ?>
    <div class="block-enter">
        <?php foreach ($list as $key => $value): ?>
            <?php if ($key == Constants::LIST_ORDER_1 && !empty($value[0])): ?>
                <div class="outer">
                    <?php
                    $result = array();
                    if (is_array($value[0])) {
                        foreach ($value[0]['object_terms'] as $term) {
                            if ($value[0]['term_primary'] == $term['id']) {
                                $result = $term;
                            }
                        }
                    }
                    $termName = !empty($result['name']) ? getNameTerm($result['name']) : '';
                    $termLink = !empty($result['slug']) ? TtcHelpers::getLinkTermBySlug($result['slug']) : '';
                    ?>
                    <article class="art-enter art-b">
                        <a class="thumbs" href="<?= getLink($value[0]['object_url']) ?>"
                           title="<?= $value[0]['object_title'] ?>">
                            <img src="<?= !empty($value[0]['object_thumbnail']) ? echoImageRatio($value[0]['object_thumbnail'], null, $value[0]) : getImgDefaultTtc() ?>"
                                 style=""
                                 alt='<?= $value[0]['object_title'] ?>'
                            >
                            <?= isset($value[0]['term_primary']) && $value[0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                        </a>
                        <div class="des">
                            <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($value[0]['object_url']) ?>">
                                <a data-comment="<?= $value[0]['id'] ?>" href="<?= getLink($value[0]['object_url']) ?>"
                                   title="<?= $value[0]['object_title'] ?>"><?= $value[0]['object_title'] ?></a>
                            </h3>
                            <a class="link-cat" href="<?= $termLink ?>"><?= $termName ?></a>
                            <p><?= minimizeSentence($value[0]['object_excerpt'], 100) ?></p>
                        </div>
                    </article>
                    <div class="block-bar block-qc">
                        <video style="width: 300px;height: 600px;" autoplay="" muted="">
                            <source src="https://cdncuoi.tuoitre.vn/ttc/r/2019/09/02/demo-promo-1567358114.mp4"
                                    type="video/mp4">
                        </video>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($key == Constants::LIST_ORDER_2 && !empty($value)): ?>
                <div class="list-enter">
                    <div class="row">
                        <?php foreach ($value as $k => $item) : ?>
                            <div class="col">
                                <article class="art-enter-s">
                                    <a href="<?= getLink($item['object_url']) ?>"
                                       title="<?= $item['object_title'] ?>">
                                        <img
                                                src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '226', $item) : getImgDefaultTtc() ?>"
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
        <?php endforeach; ?>
    </div>
<?php endif; ?>