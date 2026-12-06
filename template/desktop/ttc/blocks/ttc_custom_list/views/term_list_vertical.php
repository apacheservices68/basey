<?php
/**
 * @author quocdaijr
 * @time 11:09, 13/03/2019
 * @package ${NAMESPACE}
 * @Block giải trí
 */

use template\desktop\ttc\blocks\ttc_custom_list\Constants;
use template\components\ttc\TtcHelpers;
?>
<!--------------------Block Truyen Tranh----------------------->
<?php if (!empty($list['data'])): ?>
    <div class="block-enter">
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
    <!--                    <i class="icon icon-enter"></i>-->
                <?=\template\components\ttc\TtcHelpers::getIconById($list['term_select'])?>
                <div class="inner-title">
                    <h2 class="active"><a href="<?= $_termLink ?>" title="<?= $termName ?>"><?= ucfirst(strtolower($termName)) ?></a></h2>
                    <?php if (!empty($tags)):?>
                        <ul class="list-cat">
                            <?php foreach ($tags as $tag):?>
                                <?php $taglink = stripVietnamese($tag['tag_link']);?>
                                <li><a href="<?=$taglink?>" title="<?=$tag['tag_name']?>"><?=TtcHelpers::printTagName($tag['tag_name'])?></a></li>
                            <?php endforeach;?>
                        </ul>
                    <?php endif;?>
                </div>
            </div>
        <?php endif;?>
        <?php if (!empty($list['data'][Constants::LIST_PRIOR][0])) :?>
            <?php
            $object = $list['data'][Constants::LIST_PRIOR][0];
            $objectId = $object['id'];
            $objectUrl = getLink($object['object_url']);
            $objectTitle = $object['object_title'];
            $objectThumb = !empty($object['object_thumbnail'])
                ? echoImageRatio($object['object_thumbnail'], '397', $object)
                : getImgDefaultTtc();
            $objectDate = $object['object_date'];
            $objectExcerpt = $object['object_excerpt'];
            $icon = isset($object['term_primary']) && $object['term_primary'] == getenv('TTC_TERM_VIDEO')
                ? '<i class="icon icon-video"></i>'
                : '';
            ?>
            <div class="outer">
                <article class="art-enter art-b">
                    <a class="thumbs" href="<?= getLink($objectUrl) ?>" title="<?= $objectTitle ?>">
                        <img src="<?=$objectThumb?>" alt='<?= $objectTitle ?>'>
                        <?= $icon;?>
                    </a>
                    <div class="des">
                        <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($objectId)?>">
                            <a data-comment="<?=$objectId?>" href="<?= getLink($objectUrl) ?>" title="<?= $objectTitle ?>"><?= $objectTitle ?></a>
                        </h3>

                       <span class="day" data-time="<?=$objectDate?>"></span>
                        <p><?= minimizeSentence($object['object_excerpt'], 100) ?></p>
                        <?php if (!empty($object["related_objects"])) :?>
                            <?php
                                $related_object = $object["related_objects"][0];
                                $link = TtcHelpers::getLinkObject($related_object);
                            ?>
                            <article class="art-s">
                                <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($related_object['id'])?>">
                                    <a data-comment="<?=$related_object['id']?>" href="<?=getLink($link)?>" title="<?=$related_object['object_title']?>"><?=$related_object['object_title']?></a>
                                </h4>
                            </article>
                        <?php endif;?>
                    </div>
                </article>
                <!--block qc 300x250-->
                <div class="block-bar block-qc">
<!--                    <a href="#" target="_blank"><img src="https://i.imgur.com/CJD5oPr.jpg" title=""></a>-->
                    <zone id="k1hb6xlz"></zone>
                    <script> arfAsync.push("k1hb6xlz");</script>
                </div>
                <!--end block qc 300x250-->
            </div>
        <?php endif;?>
        <div class="list-enter">
            <div class="row">
                <?php if (!empty($list['data'][Constants::LIST_NEWEST])): ?>
                    <?php foreach ($list['data'][Constants::LIST_NEWEST] as $key => $item) : ?>
                        <div class="col">
                            <article class="art-enter-s"><a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title']?>">
                                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'183',$item) : getImgDefaultTtc()?>"
                                        alt='<?= $item['object_title']?>'
                                    >
                                </a>
                                <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>"><a data-comment="<?=$item['id']?>" href="<?= getLink($item['object_url']) ?>"><?= $item['object_title']?></a></h4>
                            </article>
                        </div>
                    <?php endforeach;?>
                <?php endif;?>
            </div>
        </div>
    </div>
            <span class="line-border"></span>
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
        $strtermLink = preg_replace('/\/.*\//m', '/', $termLink);
        ?>
        <div class="block-enter">
            <h2 class="title">
                <i class="icon icon-enter"></i>
                <div class="inner-title">
                    <h2><a href="<?= $strtermLink ?>" title="<?= $termName ?>"><?= $termName ?></a></h2>
                    <?php if (!empty($tags)):?>
                        <ul class="list-cat">
                        <?php foreach ($tags as $tag):?>
                            <?php $taglink2 = stripVietnamese($tag['tag_link']);?>
                            <li><a href="<?=$taglink2?>" title="<?=$tag['tag_name']?>"><?=TtcHelpers::printTagName($tag['tag_name'])?></a></li>
                        <?php endforeach;?>
                        </ul>
                    <?php endif;?>
                </div>
            </h2>
            <div class="outer">
                <article class="art-enter art-b">
                    <a class="thumbs" href="<?= getLink($list['data'][0]['object_url']) ?>" title="<?= $list['data'][0]['object_title'] ?>"><img src="<?= !empty($list['data'][0]['object_thumbnail']) ? echoImageRatio($list['data'][0]['object_thumbnail'],'397',$list['data'][0]) : getImgDefaultTtc()?>" style="">
                        <?= isset($list['data']['term_primary']) && $list['data']['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-b"></i>' : '';?>
                    </a>
                    <div class="des">
                        <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($list['data'][0]['id'])?>">
                            <a href="<?= getLink($list['data'][0]['object_url']) ?>" data-comment="<?=$list['data'][0]['id']?>" title="<?= $list['data'][0]['object_title'] ?>"><?= $list['data'][0]['object_title'] ?></a>
                        </h3>
                        <a class="link-cat" href="<?= $strtermLink ?>"><?= $termName ?></a>
                        <p><?= minimizeSentence($list['data'][0]['object_excerpt'],100) ?></p>
                    </div>
                </article>
                <div class="block-bar block-qc">
<!--                    <a href="" target="_blank"><img src="https://i.imgur.com/eY6bbph.png" title=""></a>-->
                    <zone id="k1hb6xlz"></zone>
                    <script> arfAsync.push("k1hb6xlz");</script>
                </div>
            </div>
            <div class="list-enter">
                <div class="row">
                    <?php foreach ($list['data'] as $key => $item) : ?>
                        <?php if ($key != 0): ?>
                            <div class="col">
                                <article class="art-enter-s"><a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title']?>">
                                        <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'183',$item) : getImgDefaultTtc()?>"
                                             alt='<?= $item['object_title']?>'
                                        >
                                    </a>
                                    <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                                        <a data-comment="<?=$item['id']?>" href="<?= getLink($item['object_url']) ?>"><?= $item['object_title']?></a>
                                    </h4>
                                </article>
                            </div>
                        <?php endif;?>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
        <span class="line-border"></span>
<?php endif;?>



