<?php
/**
 * @author quocdaijr
 * @time 19:21, 18/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

use Elasticsearch\Endpoints\DeleteByQuery;
use template\components\ttc\TtcHelpers;
?>
<?php if (!empty($list)): ?>
<div class="block-enter">
    <?php if (!empty($list['list1'][0])):?>
        <div class="outer">
            <article class="art-enter art-b">
                <a class="thumbs" href="<?= getLink($list['list1'][0]['object_url']) ?>" title="<?= $list['list1'][0]['object_title'] ?>">
                    <img src="<?= !empty($list['list1'][0]['object_thumbnail']) ? echoImageRatio($list['list1'][0]['object_thumbnail'], '397',$list['list1'][0]) : getImgDefaultTtc()?>" style=""
                         alt='<?= $list['list1'][0]['object_title'] ?>'
                    >
                    <?= isset($list['list1'][0]['term_primary']) && $list['list1'][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : '';?>
                </a>
                <div class="des">
                    <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($list['list1'][0]['id'])?>">
                        <a data-comment="<?=$list['list1'][0]['id']?>" href="<?= getLink($list['list1'][0]['object_url']) ?>" title="<?= $list['list1'][0]['object_title'] ?>"><?= $list['list1'][0]['object_title'] ?></a>
                    </h3>
                    <?php
                    $Term = TtcHelpers::printTermObj($list['list1'][0]['term_primary']);
                    ?>
                    <a class="link-cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?></a>
                    <p><?= minimizeSentence($list['list1'][0]['object_excerpt'],100) ?></p>
                </div>
            </article>
            <?php if(q()->get("slug")=="post") :?>
            <div class="block-bar block-qc">
                <a href="" target="_blank"><img src="https://i.imgur.com/htnsyWx.jpg" title=""></a>
            </div>
            <?php else :?>
            <div class="block-bar block-qc">
                <zone id="k1hb6b63"></zone>
                <script> arfAsync.push("k1hb6b63");</script>
            </div>
            <?php endif;?>
        </div>
    <?php endif;?>
    <div class="list-enter list-enter-style">
        <div class="row">
        <?php foreach ($list['list1'] as $key => $item): ?>
            <?php if ($key!= 0 && $key <6): ?>
            <div class="col">
                <article class="art-enter-s"><a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>">
                        <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'183',$item) : getImgDefaultTtc()?>"
                            alt='<?= $item['object_title'] ?>'
                        ></a>
                    <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                        <a data-comment="<?=$item['id']?>" href="<?= getLink($item['object_url']) ?>"><?= $item['object_title'] ?></a>
                    </h4>
                </article>
            </div>
            <?php endif; ?>
        <?php endforeach;?>
        </div>
    </div>
</div>
<br>
    <?php if (!empty($list['list2'][0])):?>
<div class="outer scrollToTwo">
    <section class="content">
        <div class="list-news">
    <?php foreach ($list['list2'] as $key => $item):  ?>
        <?php if ($key ==0): ?>
            <article class="art-lastest art-b">
                <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>">
                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'270',$item) : getImgDefaultTtc()?>" style=""
                        alt='<?= $item['object_title'] ?>'
                    >
                    <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : '';?>
                </a>
                <div class="des">
                    <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                        <a  data-comment="<?=$item['id']?>" href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h3>
                    <?php
                    $Term = TtcHelpers::printTermObj($list['list2'][0]['term_primary']);
                    ?>
                    <a class="cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?></a>
                    <p><?= minimizeSentence($item['object_excerpt'],100) ?></p>
                    <?php if (!empty($item['related_objects'])) :?>
                        <?php
                        $related_object = $item["related_objects"][0];
                        $link = TtcHelpers::getLinkObject($related_object);
                        ?>
                    <article class="art-s">
                        <h4><a href="<?=getLink($link)?>" title="<?=$related_object['object_title']?>"><?=$related_object['object_title']?></a></h4>
                    </article>
                    <?php endif;?>
                </div>
            </article>
        <?php else: ?>
            <article class="art-lastest">
                <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>">
                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'205',$item) : getImgDefaultTtc()?>" style=""
                        alt='<?= $item['object_title'] ?>'
                    >
                    <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : '';?>
                    </a>
                <div class="des">
                    <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                        <a  data-comment="<?=$item['id']?>"  href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h3>
                    <?php
                    $Term = TtcHelpers::printTermObj($item['term_primary']);
                    ?>
                    <a class="cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?></a>
                    <p><?= minimizeSentence($item['object_excerpt'],100) ?></p>
                </div>
            </article>
        <?php endif; ?>
        <?php endforeach;?>
            <?php
            $slug = $this->context->page['slug'];
            $blockId = $this->context->block['block_id'];
            $blockName = $this->context->id;
            $token = Yii::$app->request->getCsrfToken();
            $tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
            $hasNextPage = isset($list['next_page']) ? $list['next_page'] : true;

            if ($hasNextPage === true) : ?>
                <button type="button"  class="btn-date"  data-slug="<?=$slug?>" data-tslug="<?=$tslug?>"
                        data-blockid="<?=$blockId?>" data-token="<?=$token?>"
                        data-blockname="<?=$blockName?>" data-page="2"
                        >Xem thêm <i aria-hidden="true" class="fa fa-angle-down"></i>
                </button>
            <?php endif;?>
        </div>
    </section>
    <aside class="sidebar">
    <?php if(q()->get("slug")=="post") :?>
        <div class="block-bar block-qc sticky-top">
            <zone id="k1hb6b63"></zone>
            <script> arfAsync.push("k1hb6b63");</script>
            <!--            <a href="#" target="_blank"><img  width="300px" src="https://i.imgur.com/m2QZSTs.jpg" title=""></a>-->
        </div>
    <?php else :?>
        <div class="block-bar block-qc sticky-top">
            <zone id="k1hb5nfb"></zone>
            <script> arfAsync.push("k1hb5nfb");</script>
        </div>
    <?php endif;?>
    </aside>
</div>
<?php endif; ?>
<?php endif;?>
