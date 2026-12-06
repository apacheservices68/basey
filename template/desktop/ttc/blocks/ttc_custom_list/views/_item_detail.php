<?php
?>
<?php use template\components\ttc\TtcHelpers;

if (!empty($list)) :?>
    <?php foreach ($list as $key => $item):  ?>
  <article class="art-lastest">
                <a href="<?= getLink($item['object_url']) ?>" title="">
                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'205',$item) : getImgDefaultTtc()?>"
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
        <?php endforeach;?>
<?php endif; ?>
