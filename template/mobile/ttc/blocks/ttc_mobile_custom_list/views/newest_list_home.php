<?php
/**
 * @author quocdaijr
 * @time 15:19, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;

$slugs = q()->get('slug');
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$termId = !empty($list['term']['id']) ? $list['term']['id'] : '';
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($list['next_page']) ? $list['next_page'] : true;
?>

<?php if (!empty($list['list'])) : ?>
    <?php if (empty($slugs)) : ?>
        <span class="border-m"></span>
    <?php endif; ?>
    <div class="hightlight">
        <div class="container">
            <div class="title-border">
                <h2><a href="javascript:void(0)" title="">Tin mới nhất</a>
                </h2>
            </div>
            <ul id="list_news" class="list-news">
                <?php foreach ($list['list'] as $key => $item) : ?>
                    <?php if ($key == 0) : ?>
                        <li>
                            <article class="art art-new-left no-border">
                                <div class="des">
                                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                        <a data-comment="<?= $item['id'] ?>"
                                           href="<?= getLink($item['object_url']) ?>"
                                           title="<?= $item['object_title'] ?>">
                                            <?= $item['object_title'] ?>
                                        </a>
                                    </h3>
                                    <?php
                                    $Term = TtcHelpers::printTermObj($item['term_primary']);
                                    ?>
                                    <a class="link-cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?> - <span
                                                class="day" data-time="<?=$item['object_date']?>"></span></a>
                                    <?php if (!empty($item['tags'])): ?>
                                        <section class="bread-crumbs bread-tag swiper-menu">
                                            <div class="bread-slide swiper-wrapper">
                                                <?php foreach ($item['tags'] as $k => $v) : ?>
                                                    <div class="swiper-slide"><a
                                                                href="<?= TtcHelpers::printTagLink($v['tag_slug'], $v['id']) ?>"
                                                                title="<?= TtcHelpers::printTagName($v['tag_name']) ?>"><?= TtcHelpers::printTagName($v['tag_name']) ?></a>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </section>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= getLink($item['object_url']) ?>"
                                   title=" <?= $item['object_title'] ?>" class="thumbs">
                                    <img src="<?= !empty($item['object_thumbnail'])
                                        ? echoImageRatio($item['object_thumbnail'], '226')
                                        : getImgDefaultTtc() ?>" class="lazy"
                                         alt='<?= $item['object_title'] ?>'
                                    />
                                </a>
                            </article>
                        </li>
                    <?php elseif ($key > 0) : ?>
                        <li>
                            <article class="art art-new-left">
                                <div class="des">
                                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                        <a data-comment="<?= $item['id'] ?>"
                                           href="<?= getLink($item['object_url']) ?>"
                                           title="<?= $item['object_title'] ?>">
                                            <?= $item['object_title'] ?>
                                        </a>
                                    </h3>
                                    <?php
                                    $Term = TtcHelpers::printTermObj($item['term_primary']);
                                    ?>
                                    <a class="link-cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?> - <span
                                                class="day" data-time="<?=$item['object_date']?>"></span></a>
                                    <?php if (!empty($item['tags'])): ?>
                                        <section class="bread-crumbs bread-tag swiper-menu">
                                            <div class="bread-slide swiper-wrapper">
                                                <?php foreach ($item['tags'] as $k => $v) : ?>
                                                    <div class="swiper-slide"><a
                                                                href="<?= TtcHelpers::printTagLink($v['tag_slug'], $v['id']) ?>"
                                                                title="<?= TtcHelpers::printTagName($v['tag_name']) ?>"><?= TtcHelpers::printTagName($v['tag_name']) ?></a>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </section>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= getLink($item['object_url']) ?>"
                                   title=" <?= $item['object_title'] ?>" class="thumbs">
                                    <img src="<?= !empty($item['object_thumbnail'])
                                        ? echoImageRatio($item['object_thumbnail'], '226')
                                        : getImgDefaultTtc() ?>" class="lazy"
                                         alt='<?= $item['object_title'] ?>'
                                    />
                                </a>
                            </article>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

