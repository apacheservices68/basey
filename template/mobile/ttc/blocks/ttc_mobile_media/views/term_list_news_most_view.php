<?php
/**
 * Created by PhpStorm.
 * User: loinguyen
 * Date: 28/03/19
 * Time: 09:49
 */
$slug = q()->get('slug');
if ($slug == 'video') {
    $class = 'hightlight';
} else {
    $class = 'hightlight hightlight-dark';
}
?>

<?php if (!empty($list['data'])): ?>
    <div class="<?= $class ?>">
        <div class="container">
            <div class="title-border">
                <h2><a href="#" title="">Xem nhiều</a>
                </h2>
            </div>
            <ul class="list-video row">
                <?php foreach ($list['data'] as $key => $val): ?>
                    <li class="col-6">
                        <article class="art-video"><a href="<?= getLink($val['object_url']) ?>"
                                                      title="<?= $val['object_title'] ?>" class="thumbs">
                                <img src="<?= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '226') : getImgDefaultTtc() ?>"
                                     class="lazy"
                                    alt='<?= $val['object_title'] ?>'
                                >
                                <?php
                                if (true) {
                                    $video = \common\components\zyz\ZyzHelpers::recurFetchMedia($val['resources']);
                                    if (isset($video[0]['resource_id'])) {
                                        echo '<span class="tit time">' .
                                            getDurationVideoNoRandom($video[0]['resource_id']) .
                                            '</span>';
                                    }
                                }
                                ?></a>
                            <div class="des">
                                <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($val['id']) ?>">
                                    <a href="<?= getLink($val['object_url']) ?>"
                                       title="<?= $val['object_title'] ?>"
                                       data-comment="<?= $val['id'] ?>">
                                        <?= $val['object_title'] ?>
                                    </a>
                                </h3>
                            </div>
                        </article>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
    <div class="ads-gray" >
        <!--    <img src="https://i.imgur.com/m2QZSTs.jpg">-->
        <zone id="k1hb8i2p"></zone>
        <script> arfAsync.push("k1hb8i2p");</script>
        <span class="border-m"></span>
    </div>
<?php endif; ?>
