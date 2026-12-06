<?php
/**
 * @author quocdaijr
 * @time 11:10, 13/03/2019
 * @package ${NAMESPACE}
 * @Block Đời cười
 */

use template\desktop\ttc\blocks\ttc_custom_list\Constants;
use template\components\ttc\TtcHelpers;

?>
<!----------------------Block Đời cười Home----------------------->
<?php if (!empty($list['data'])): ?>
    <div class="block-laugh">
       <div class="outer">
           <div class="box-665">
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
               <?php endif; ?>
               <div class="outer scrollToTwo">
                   <section class="content">
                       <div class="list-news">
                           <?php if (!empty($list['data'][Constants::LIST_PRIOR][0])): ?>
                               <article class="art-lastest art-b">
                                   <a href="<?= getLink($list['data'][Constants::LIST_PRIOR][0]['object_url']) ?>"
                                      title="<?= $list['data'][Constants::LIST_PRIOR][0]['object_title'] ?>">
                                       <img
                                               src="<?= !empty($list['data'][Constants::LIST_PRIOR][0]['object_thumbnail']) ? echoImageRatio($list['data'][Constants::LIST_PRIOR][0]['object_thumbnail'], '270', $list['data'][Constants::LIST_PRIOR][0]) : getImgDefaultTtc() ?>"
                                               style=""
                                               alt='<?= $list['data'][Constants::LIST_PRIOR][0]['object_title'] ?>'
                                       >
                                       <?= isset($list['data'][Constants::LIST_PRIOR][0]['term_primary']) && $list['data'][Constants::LIST_PRIOR][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                                   </a>
                                   <div class="des">
                                       <h3 class="hasComment"
                                           data-linkgetcount="<?= getKeyCountCm($list['data'][Constants::LIST_PRIOR][0]['id']) ?>">
                                           <a data-comment="<?= $list['data'][Constants::LIST_PRIOR][0]['id'] ?>"
                                              href="<?= getLink($list['data'][Constants::LIST_PRIOR][0]['object_url']) ?>"
                                              data-comment="<?= $list['data'][Constants::LIST_PRIOR][0]['id'] ?>"
                                              title="<?= $list['data'][Constants::LIST_PRIOR][0]['object_title'] ?>"><?= $list['data'][Constants::LIST_PRIOR][0]['object_title'] ?></a>
                                       </h3>

                                       <p><?= minimizeSentence($list['data'][Constants::LIST_PRIOR][0]['object_excerpt'], 100) ?></p>
                                       <span class="day" data-time="<?=$list['data'][Constants::LIST_PRIOR][0]['object_date']?>"></span>
                                       <?php if (!empty($list['data'][Constants::LIST_PRIOR][0]['tags'])): ?>
                                           <section class="bread-crumbs bread-tag swiper-menu">
                                               <div class="bread-slide swiper-wrapper">
                                                   <?php foreach ($list['data'][Constants::LIST_PRIOR][0]['tags'] as $k => $v) : ?>
                                                       <div class="swiper-slide"><a
                                                                   href="<?= TtcHelpers::printTagLink($v['tag_slug'], $v['id']) ?>"
                                                                   title="<?= TtcHelpers::printTagName($v['tag_name']) ?>"><?= TtcHelpers::printTagName($v['tag_name']) ?></a>
                                                       </div>
                                                   <?php endforeach; ?>
                                               </div>
                                           </section>
                                       <?php endif; ?>
                                   </div>
                               </article>
                           <?php endif; ?>
                           <?php if (!empty($list['data'][Constants::LIST_NEWEST])): ?>
                               <?php foreach ($list['data'][Constants::LIST_NEWEST] as $key => $item) : ?>
                                   <article class="art-lastest">
                                       <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"><img
                                                   src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '205', $item) : getImgDefaultTtc() ?>"
                                                   alt='<?= $item['object_title'] ?>'
                                                   style=""
                                           >
                                           <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                                       </a>
                                       <div class="des">
                                           <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                               <a data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                                  data-comment="<?= $item['id'] ?>"
                                                  title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>
                                           </h3>
                                           <p><?= minimizeSentence($item['object_excerpt'], 100) ?></p>
                                           <span class="day" data-time="<?=$item['object_date']?>"></span>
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
                                   </article>
                               <?php endforeach; ?>
                           <?php endif; ?>
                       </div>
                   </section>
               </div>
           </div>
           <div class="box-300">
               <?php
               echo \template\desktop\ttc\blocks\ttc_custom_list\TtcCustomListBlock::renderPageBlockRegion($this->context->page['page_id'], 7, 'ttc');
               ?>
           </div>
       </div>
    </div>
<?php else: ?>
    <?php
    $result = array();
    if (!empty($list['data'][0]) && is_array($list['data'][0])) {
        foreach ($list['data'][0]['object_terms'] as $term) {
            if ($list['term_select'] == $term['id']) {
                $result = $term;
            }
        }
    }
    $termName = !empty($result['name']) ? getNameTerm($result['name']) : '';
    $termLink = !empty($result['slug']) ? TtcHelpers::getLinkTermBySlug($result['slug']) : '';
    ?>
    <div class="block-laugh">
        <h2 class="title">
            <i class="icon icon-laugh"></i>
            <div class="inner-title">
                <span class="active"><a href="<?= $termLink ?>" title="<?= $termName ?>"><?= $termName ?></a></span>
                <?php if (!empty($tags)): ?>
                    <ul class="list-cat">
                        <?php foreach ($tags as $tag): ?>
                            <li><a href="<?= stripVietnamese($tag['tag_link']); ?>"
                                   title="<?= $tag['tag_name'] ?>"><?= $tag['tag_name'] ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </h2>
        <div class="outer scrollToTwo">
            <section class="content">
                <div class="list-news">
                    <?php foreach ($list['data'] as $key => $item) : ?>
                        <?php if ($key == 0): ?>
                            <article class="art-lastest art-b">
                                <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"><img
                                            src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '300', $item) : getImgDefaultTtc() ?>"
                                            style=""
                                            alt='<?= $item['object_title'] ?>'
                                    >
                                    <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                                </a>
                                <div class="des">
                                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                        <a data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                           data-comment="<?= $item['id'] ?>"
                                           title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>
                                    </h3>
                                    <a class="cat" href="<?= $termLink ?>" title="<?= $termName ?>"><?= $termName ?></a>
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
                                <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"><img
                                            src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '226', $item) : getImgDefaultTtc() ?>"
                                            style=""
                                            alt='<?= $item['object_title'] ?>'
                                    >
                                    <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                                </a>
                                <div class="des">
                                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                        <a data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                           data-comment="<?= $item['id'] ?>"
                                           title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>>
                                    </h3>
                                    <a class="cat" href="<?= $termLink ?>" title="<?= $termName ?>"><?= $termName ?></a>
                                    <p><?= minimizeSentence($item['object_excerpt'], 100) ?></p>
                                </div>
                            </article>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
            <aside class="sidebar">
                <div class="block-bar block-qc">
                    <a href="/" target="_blank"><img src="https://i.imgur.com/eY6bbph.png" title=""></a>
                </div>
            </aside>
        </div>
    </div>
    <span class="line-border"></span>
<?php endif; ?>
