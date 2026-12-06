<?php
/**
 * @author quocdaijr
 * @time 17:36, 21/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */


$cat = env('ANALYSIS_CCHARACTERPAGE'); 
$id  = $cat . q()->get('id');
echo $imageTracker = echoImageTracker($cat, $id);
?>
<?php if (!empty($data)) :
    $result = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $data['character_avatar_url']); ?>

<article class="art-nv">
    <img class="img-nv" src="<?= !empty($result) ? $result : getImgDefaultTtc(); ?>" alt="">
    <h4><?= $data['character_name']?></h4>
    <h5>Giới thiệu</h5>
    <p>
        <?= $data['character_description']?>
<!--        <a class="link-sg" href="#">Sách: abc</a>-->
<!--        <a class="link-sg" href="#">Sách: mnb</a>-->
        <?php if (!empty($data['social_link'])): ?>
            <?php foreach ($data['social_link'] as $link): ?>
                <a class="link-social" href="<?= $link ?>"><?= $link ?></a>
            <?php endforeach;?>
        <?php endif;?>
    </p>
    <div class="box-rate">
        <div class="left-rate">
            <span>Bài viết</span>
            <strong><?= $data['count_object']?></strong>
        </div>
        <div class="right-rate">
            <span>Được yêu thích</span>
            <strong><?= $data['character_like']?></strong>
        </div>
    </div>
</article>
<?php endif; ?>
