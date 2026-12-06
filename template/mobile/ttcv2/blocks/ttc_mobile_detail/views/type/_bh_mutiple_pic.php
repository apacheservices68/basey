<?php

use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
$listImage = !empty($child_objects) ? $child_objects : [];
?>
<?php if (count($listImage) ==1): ?>
    <div class="detail-image-outer">
        <?php foreach ($listImage as $key => $image) : ?>
            <?php
            $thumb= !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '605') : getImgDefaultTtc();
            $thumb_lazy= !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
            $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
            $id =!empty($image['mapping_id']) ?$image['mapping_id'] : $image['id'];
            $keyCm = getKeyListCmNewest($id);
            ?>
            <article class="article--image"
                     data-id="<?= $id ?>"
                     data-childComment="<?= $keyCm ?>"
                     data-title="<?= b6e($image['object_title']) ?>"
                     data-term="<?= $image['object_term'] ?>"
                     data-ourl="<?= $image['object_url'] ?>"
            >
                <div class="show-commentImage py-2" data-toggle="modal"
                     data-target="#commentChildModal" data-index="<?= $key ?>">
                    <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="">
                </div>
                <ul class="bar d-flex count-like-share" data-url="<?=$image["object_url"]?>" data-countcm="<?= getKeyCountCm($id) ?>">
                </ul>
                <ul class="tool-bar tool-bar-border">
                    <li>
                        <iframe src="<?=TtcHelpers::iframeLikeFb($image["object_url"])?>" width="66" height="65" style=" border-radius: 13px;border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
                    </li>
                    <li class="btn_image-com" data-toggle="modal" data-target="#commentChildModal"><a href="javascript:void(0)" title=""><i class="icon icon-comment"></i>
                            Bình luận</a></li>
                    <li class="alt-right" id="btn_share" data-url="<?=$image['object_url']?>" data-title="<?=$image['object_title']?>" data-target="#shareModal" data-toggle="modal"><a href="#" title=""><i class="icon icon-share"></i> Chia
                            sẻ</a></li>
                </ul>
                <div class="overview--image-comment"></div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else:?>
    <div class="detail-image-outer">
        <?php foreach ($listImage as $key => $image) : ?>
            <?php
            $thumb= !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '605') : getImgDefaultTtc();
            $thumb_lazy= !empty($image['resources']['images'][0]['resource_url']) ? echoImageRatio($image['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
            $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
            $id =!empty($image['mapping_id']) ?$image['mapping_id'] : $image['id'];
            $keyCm = getKeyListCmNewest($id);
            ?>
            <article class="article--image"
                     data-id="<?= $id ?>"
                     data-childComment="<?=$keyCm?>"
                     data-title="<?= b6e($image['object_title']) ?>"
                     data-term="<?= $image['object_term'] ?>"
                     data-ourl="<?= $image['object_url'] ?>"
            >
                <div class="show-commentImage" data-toggle="modal"
                     data-target="#commentChildModal" data-index="<?= $key ?>">
                    <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="">
                </div>
                <ul class="bar d-flex">
                    <li class="bar-comment"
                        data-linkgetcount="<?=getKeyCountCm($id)?>">
                    </li>
                </ul>
                <ul class="tool-bar tool-bar-border">
                    <li class="btn_image-com" data-toggle="modal" data-target="#commentChildModal"><a href="javascript:void(0)" title=""><i class="icon icon-comment"></i>
                            Bình luận</a></li>
                    <li class="alt-right" id="btn_share" data-url="<?=$image['object_url']?>" data-title="<?=$image['object_title']?>" data-target="#shareModal" data-toggle="modal"><a href="#" title=""><i class="icon icon-share"></i> Chia
                            sẻ</a></li>
                </ul>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif;?>