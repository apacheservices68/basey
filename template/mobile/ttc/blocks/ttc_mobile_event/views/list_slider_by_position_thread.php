<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 15/07/19
 * Time: 09:47
 */

use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

?>
<?php if (!empty($list)) : ?>
    <div class="hightlight hightlight-slide bg-gray">
        <div class="container">
            <div class="title-border">
                <?php if (!empty($detail)) :
                    $name = $detail['name'];
                    $link = renderLink(TtcHelpers::to_slug($name), TtcConstants::PAGE_PREFIX_EVENT) . '/' . $detail['id'] . '.html';
                    ?>
                    <h2><a href="<?= $link ?>" title=""><?= $detail['name'] ?></a></h2>
                <?php endif; ?>
            </div>
            <div class="slider single-item-1">
                <?php foreach ($list as $key => $item) : ?>
                    <div>
                        <article class="art-main">
                            <a href="<?= getLink($item['object_url']) ?>" title="" class="thumbs">
                                <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],
                                    '226', $item) : getImgDefaultTtc() ?>"
                                     alt='<?= $item['object_title'] ?>'
                                >
                                <?= isset($item['icon'][0]) && $item['icon'][0] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : null; ?>
                            </a>
                            <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                <a href="<?= getLink($item['object_url']) ?>"
                                   title="<?= $item['object_title'] ?>"
                                   data-comment="<?= $item['id'] ?>">
                                    ​<?= $item['object_title'] ?>
                                </a>
                            </h3>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
