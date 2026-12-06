<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 10:29
 */
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use template\mobile\ttc\blocks\ttc_mobile_character\Constants;

$cat = env('ANALYSIS_CCHARACTERPAGE'); 
$id  = $cat . q()->get('id');
echo $imageTracker = echoImageTracker($cat, $id);
?>
<div class="title">
    <h2>
        <?=TtcHelpers::getIconById(TtcConstants::TTC_NHAN_VAT)?>
        <a href="#" title=""><?= Constants::NAME_CHARACTER ?></a>
    </h2>
</div>
<?php
$banner = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $data['character_banner_path']);
$avarta = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $data['character_avatar_url']);
?>
<span class="banner-nv" style="background: url(<?= !empty($data['character_banner_path']) ? $banner : getImgDefaultTtc(); ?>) center no-repeat; background-size: cover;"></span>
<article class="art-nv">
    <img class="img-nv" src="<?= !empty($data['character_avatar_url']) ? $avarta : getImgDefaultTtc(); ?>" alt="">
    <div class="des">
        <div class="inner">
            <h4><?= $data['character_name']?></h4>
            <div class="outer-follow">
                <div class="following">
                    <?php
                    $id  =  !empty($data['id']) ? $data['id'] : "";
//                    $email= 'example@gmail.com';
//                    $user_id =0;
                    ?>
                    <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
                    . 'app_id=' . getenv('APP_ID_TRACKER')
                    . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_CHARACTER_SUBSCRIBE_NOT_USER
                    . '&cat_id=' . getenv('TTC_TERM_BIEM_HOA')
                    . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
                    . '&character_id=' .$id
//                    . '&user_id=' .$user_id
//                    . '&email=' .$email
                    . '&user_agent=' . userAgent()
                    . '&device=mobile'
                    . '&ip=' . ip()
                    . '&app_url=' . ''
                    ?>"></iframe>
<!--                    <a href="#" class="btn-follow">Yêu thích</a>-->
<!--                    --><?php //if(empty($_COOKIE["infoUser"])) : ?>
<!--                        <a data-toggle="modal" data-target ="#loginModal" data-dismiss="modal" class="btn-follow" href="javascript:void(0)">Yêu Thích</a>-->
<!--                    --><?php //else:
//                        $id  =  q()->get('id');
//                        $obj= base64_decode($_COOKIE["infoUser"]);
//                        $json = json_decode($obj, true);
//                        $email= $json['email'];
//                        $user_id =$json['member_id'];
//                        ?>
<!--                        <iframe src="--><?//= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
//                        . 'app_id=' . getenv('APP_ID_TRACKER')
//                        . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_CHARACTER_SUBSCRIBE
//                        . '&cat_id=' . getenv('TTC_TERM_BIEM_HOA')
//                        . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
//                        . '&character_id=' .$id
//                        . '&user_id=' .$user_id
//                        . '&email=' .$email
//                        . '&user_agent=' . userAgent()
//                        . '&ip=' . ip()
//                        . '&device=mobile'
//                        . '&app_url=' . ''
//                        ?><!--"></iframe>-->
<!--                    --><?php //endif; ?>
                </div>
                <div class="dropdown dropdown-share">
                    <a  id="dropdownMenu2" data-toggle="modal" data-target="#shareModal"><i class="fa fa-ellipsis-h" aria-hidden="true"></i></a>
                </div>
            </div>
            <div class="box-rate">
                <div class="left-rate">
                    <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                    <strong><?= $data['count_object']?></strong>
                </div>
                <div class="right-rate">
                    <i class="fa fa-heart" aria-hidden="true"></i>
                    <strong><?= $data['character_like']?></strong>
                </div>
            </div>
        </div>
    </div>
</article>
<ul class="nav nav-tabs tabs-bh tabs-bh-4" id="myTab" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true"><?= t('frontend', 'Bài viết')?></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="author-tab" data-toggle="tab" href="#author" role="tab" aria-controls="author" aria-selected="false"><?= t('frontend', 'Giới thiệu')?></a>
    </li>
</ul>
