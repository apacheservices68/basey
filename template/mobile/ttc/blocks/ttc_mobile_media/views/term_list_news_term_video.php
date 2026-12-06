<?php
/**
 * Created by PhpStorm.
 * User: thanhphong
 * Date: 07/10/19
 * Time: 14:58
 */
use template\mobile\ttc\blocks\ttc_mobile_custom_list\Constants;
use template\components\ttc\TtcHelpers;
$slug = q()->get('slug');
if ($slug == 'video') {
    $class = 'hightlight';
    $class_title ='title title-bottom';
} else {
    $class = 'hightlight hightlight-video';
    $class_title ='title';
}
?>
<?php if (!empty($list['data'])) : ?>
    <div class="<?= $class?>">
        <div class="container">
        <?php if (!empty($list['data'][Constants::LIST_PRIOR])) : ?>
            <?php
            $result = [];
            if (!empty($list['data'][Constants::LIST_PRIOR][0])) {
                foreach ($list['data'][Constants::LIST_PRIOR][0]['object_terms'] as $term) {
                    if ($list['term_select'] == $term['id']) {
                        $result = $term;
                    }
                }
            }
            $termName = !empty($result['name']) ? getNameTerm($result['name']) : '';
            $termLink = !empty($result['slug']) ? TtcHelpers::getLinkTermBySlug($result['slug']) : '';
            ?>
            <div class="<?= $class_title?>">
                <h2>
                    <i class="icon icon-title-video"></i><a href="/video" title="">Video</a>
                </h2>
            </div>
        <?php endif;?>
        <?php foreach ($list['data'] as $key => $val) :?>
            <?php if ($key == Constants::LIST_PRIOR) :?>
                <?php if (!empty($val[0])) :?>
                <article class="art-main">
                    <a href="<?= getLink($val[0]['object_url']) ?>"
                       title="<?= $val[0]['object_title']?>" class="thumbs">
                        <img src="<?= !empty($val[0]['object_thumbnail'])
                            ? echoImageRatio($val[0]['object_thumbnail'], '475')
                            : getImgDefaultTtc()?>" class="lazy"
                            alt='<?= $val[0]['object_title']?>'
                        />
                        <i class="icon icon-video-b"></i>
                        <?php
                        $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($val[0]['resources']);
                        if (isset($video[0]['resource_id'])) {
                            echo '<span class="time">'.
                                getDurationVideoNoRandom($video[0]['resource_id']).
                                '</span>';
                        }
                        ?>
                    </a>
                    <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($val[0]['id'])?>">
                        <a href="<?= getLink($val[0]['object_url']) ?>"
                           title="<?= $val[0]['object_title']?>"
                            data-comment="<?=$val[0]['id']?>">
                            <?= $val[0]['object_title']?>
                        </a>
                    </h3>
                </article>
                <?php endif;?>
            <?php else :?>
                <ul class="list-video row">
                    <?php if ($slug!='post') : ?>
                        <?php if (!empty($val)) :?>
                            <?php foreach ($val as $k => $item) : ?>
                            <li class="col-6">
                                <article class="art-video">
                                    <a href="<?= getLink($item['object_url']) ?>"
                                       title="<?= $item['object_title'] ?>" class="thumbs">
                                        <img src="<?= !empty($item['object_thumbnail'])
                                            ? echoImageRatio($item['object_thumbnail'], '300')
                                            : getImgDefaultTtc()?>" class="lazy"
                                            alt='<?= $item['object_title'] ?>'
                                        />
                                    <?php
                                    if ($slug=='video') {
                                        $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($item['resources']);
                                        if (isset($video[0]['resource_id'])) {
                                            echo '<span class="time">'.
                                                getDurationVideoNoRandom($video[0]['resource_id']).
                                                '</span>';
                                        }
                                    } else {
                                        echo '<i class="icon icon-video-s"></i>';
                                    }
                                    ?>
                                    </a>
                                    <div class="des">
                                        <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                                            <a href="<?= getLink($item['object_url']) ?>"
                                               title="<?= $item['object_title']?>"
                                               data-comment="<?=$item['id']?>">
                                                <?= $item['object_title']?>
                                            </a>
                                        </h3>
                                    </div>
                                </article>
                            </li>
                            <?php endforeach;?>
                        <?php endif;?>
                    <?php endif;?>
                </ul>
            <?php endif;?>
        <?php endforeach;?>
        <?php if (q()->get('slug') == 'video') : ?>
            <span class="border-m"></span>
        <?php endif ?>
        </div>
    </div>
<?php endif;?>