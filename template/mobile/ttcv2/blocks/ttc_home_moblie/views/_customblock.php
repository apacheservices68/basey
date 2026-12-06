<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
use template\components\ttc\TtcHelpers;
$termid= !empty($term) ? $term : '' ;
$title = TtcHelpers::getIconsTermid($termid);
?>
<?php if (!empty($data)) : ?>
  <?php if($term==getenv('TTC_TERM_DOI_CUOI')) : ?>
    <!--  Section doi cuoi-->
    <section class="page-section section-bgd pt-2">
        <div class="title">
            <div class="container">
                <h3><?=$title?></h3>
            </div>
        </div>
        <div class="container">
     <?php foreach ($data as $key => $val) : ?>
        <?php
            $url = getlink($val['object_url']);
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
            $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $timeAgo =  date('d/m/Y H:i', $val['object_date']);
            $src= getenv('VCC_ASSET_CDN');
            $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
            $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;"></i>');
            ?>
                <article class="art-3 art-full">
<!--                    <span class="time"><i class="icon icon-clock"></i> --><?//=$timeAgo?><!--</span>-->
                         <h3><a href="<?= $url ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
                    <div class="outer-thumb">
                        <a class="thumbs" href="<?= $url?>">
                            <?php if (count($listChild)):?>
                                <div class="art__thumb-3">
                                    <?php foreach ($listChild as $index => $image):?>
                                        <?php
                                        $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '475') : getImgDefaultTtc();
                                        $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                                        $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';?>
                                        <?php if ($index==2):?>
                                            <div class="art__thumb-item">
                                                <?=$icon?>
                                                <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                                <?php if (count($listChild) - ($index + 1) > 0):?>
                                                    <span>+<?=count($listChild) - ($index + 1)?></span>
                                                <?php endif;?>
                                            </div>
                                            <?php break;?>
                                        <?php else:?>
                                            <div class="art__thumb-item"><img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                        <?php endif;?>
                                    <?php endforeach;?>
                                </div>
                            <?php else:?>
                               <?=$icon?>
                                <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="<?= !empty($val['object_title']) ? $val['object_title'] : ''?>">
                            <?php endif;?>
                        </a>
                    </div>
                    <?php if (!empty($val['tags'])): ?>
                        <ul class="slide-tags">
                            <?php foreach ($val['tags'] as $v) :
                                $list = z()->dbHelper->getListByTag($v['id'], 5,1, array(-1, time()), []);
                                if(!empty($list) && is_array($list)) :
                                    $rand = array_rand($list);
                                    $thumb = !empty($list[$rand]['object_thumbnail']) ? echoImageRatio($list[$rand]['object_thumbnail'], '60', $list[$rand]) : getImgDefaultTtc();
                                    $tag_slug = TtcHelpers::printTagLink($v['tag_slug'], $v['id']);
                                    $tag_name = TtcHelpers::printTagName($v['tag_name']);
                                    ?>
                                    <li class="slide-tags-item">
                                        <img src="<?=$thumb?>>" alt="">
                                        <a href="<?= !empty($tag_slug) ? $tag_slug : '' ?>"> <?= !empty($tag_name) ? $tag_name : '' ?></a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="detail-comment mt-3">
                        <ul class="wrapper-comment cm-wrap" data-cm="<?=getKeyListCmNewest($cm_id)?>">
                        </ul>
                        <div class="comment-write comment-write-1">
                            <div class="txtarea-comment">
                                <span style="color: #00000070;">Viết bình luận</span>
                                <span class="btn-sticker"></span>
                            </div>
                        </div>
                    </div>
                </article>
      <?php endforeach; ?>
         </div>
        </section>
 <?php else : ?>
     <section class="page-section">
        <div class="title">
            <div class="container">
                 <h3><?=$title?></h3>
            </div>
        </div>
        <div class="container">
      <?php foreach ($data as $key=>$val) : ?>
            <?php
                $url = getlink($val['object_url']);
                $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
                $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                $timeAgo =  date('d/m/Y H:i', $val['object_date']);
                $term = TtcHelpers::printTermObj($val['term_primary']);
                $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
                $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                $topic = !empty($val['topic']) ? $val['topic'] : '';
                $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;"></i>');
            ?>
                <article class="art-3 mb-4">
                    <h3><a href="<?= $url ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
                        <div class="outer-time">
                        <?php if ($topic):?>
                            <a class="category" href="<?=TtcHelpers::printTagLink($topic['tag_slug'],$topic['id'])?>"><?= $topic['tag_name']?></a>
                        <?php endif;?>
<!--                      <span class="time"><i class="icon icon-clock"></i> --><?//=$timeAgo?><!--</span>-->
                    </div>
                  <div class="outer-thumb">
                      <a class="thumbs" href="<?= $url ?>">
                          <?php if (count($listChild)):?>
                              <div class="art__thumb-3">
                                  <?php foreach ($listChild as $index => $image):?>
                                      <?php
                                      $thumb = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '475') : getImgDefaultTtc();
                                      $thumb_lazy = !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
                                      $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';?>
                                      <?php if ($index==2):?>
                                          <div class="art__thumb-item">
                                              <?=$icon?>
                                              <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;">
                                              <?php if (count($listChild) - ($index + 1) > 0):?>
                                                  <span>+<?=count($listChild) - ($index + 1)?></span>
                                              <?php endif;?>
                                          </div>
                                          <?php break;?>
                                      <?php else:?>
                                          <div class="art__thumb-item"><img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>"  alt="" style="background: url(<?=$src?>) center center no-repeat; background-size: cover;"></div>
                                      <?php endif;?>
                                  <?php endforeach;?>
                              </div>
                          <?php else:?>
                              <?= $icon?>
                              <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?= !empty($val['object_title']) ? $val['object_title'] : ''?>">
                          <?php endif;?>
                        </a>
                    </div>
                    <?php if (!empty($val['tags'])): ?>
                        <ul class="slide-tags">
                            <?php foreach ($val['tags'] as $v) :
                                $list = z()->dbHelper->getListByTag($v['id'], 5,1, array(-1, time()), []);
                                if(!empty($list) && is_array($list)) :
                                    $rand = array_rand($list);
                                    $thumb = !empty($list[$rand]['object_thumbnail']) ? echoImageRatio($list[$rand]['object_thumbnail'], '60', $list[$rand]) : getImgDefaultTtc();
                                    $tag_slug = TtcHelpers::printTagLink($v['tag_slug'], $v['id']);
                                    $tag_name = TtcHelpers::printTagName($v['tag_name']);
                                    ?>
                                    <li class="slide-tags-item">
                                        <img src="<?=$thumb?>>" alt="">
                                        <a href="<?= !empty($tag_slug) ? $tag_slug : '' ?>"> <?= !empty($tag_name) ? $tag_name : '' ?></a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="detail-comment mt-3">
                        <ul class="wrapper-comment cm-wrap" data-cm="<?=getKeyListCmNewest($cm_id)?>">
                        </ul>
                        <div class="comment-write comment-write-1">
                            <div class="txtarea-comment">
                                <span style="color: #00000070;">Viết bình luận</span>
                                <span class="btn-sticker"></span>
                            </div>
                            <span class="border-radius"></span>
                        </div>
                    </div>
                </article>
        <?php endforeach; ?>
            </div>
    </section>
   <?php endif; ?>
<?php endif; ?>
