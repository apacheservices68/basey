<?php
/**
 * @author quocdaijr
 * @time 17:36, 21/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use common\components\zyz\ZyzHelpers;
use yii\helpers\Html;
$domain = (env('APP_ENV') == 'production') ? getenv('FRONTEND_CDN_URL') : getenv('FRONTEND_URL');
$url = Yii::$app->request->getUrl();

?>
<?php if (!empty($data)) : ?>
<div class="border-left">
    <?php
    $result = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN').'/ttc$2', $data['character_banner_path']);
    ?>
    <span class="banner-nv" style="background: url(<?= !empty($data['character_banner_path']) ? $result : getImgDefaultTtc(); ?>) center no-repeat; background-size: cover;"></span>
    <div class="tool-follow">
<!--        --><?php //if(empty($_COOKIE["infoUser"])) : ?>
<!--            <a data-toggle="modal" data-target ="#loginModal" data-dismiss="modal" class="btn-follow" href="javascript:void(0)">Yêu Thích</a>-->
        <?php
            $id  =  !empty($data['id']) ? $data['id'] : "";
//            $obj= base64_decode($_COOKIE["infoUser"]);
//            $json = json_decode($obj, true);
//            $email= 'default@gmail.com';
//            $user_id =0;
        ?>
        <iframe src="<?= getenv('EVENT_HOST_INFO') . '/vote/iframe?'
        . 'app_id=' . getenv('APP_ID_TRACKER')
        . '&layout=' . \template\constants\ttc\TtcConstants::LAYOUT_TRACKER_CHARACTER_SUBSCRIBE_NOT_USER
        . '&cat_id=' . getenv('TTC_TERM_BIEM_HOA')
        . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
        . '&character_id=' .$id
//        . '&user_id=' .$user_id
//        . '&email=' .$email
        . '&user_agent=' . userAgent()
        . '&ip=' . ip()
        . '&app_url=' . ''
        ?>"></iframe>
<!--        --><?php //endif; ?>
        <ul class="list-share">
            <li>Chia sẻ</li>
            <li class="facebook"><a arget="_blank" href="http://www.facebook.com/sharer.php?u=<?=$domain.$url?>&amp;title=<?=Html::encode($this->title)?>" onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;" rel="nofollow"  title="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
            <li class="tw"><a href="http://twitter.com/share?url=<?=$domain.$url?>&amp;title=<?=Html::encode($this->title)?>" onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;" rel="nofollow"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
        </ul>
    </div>
</div>
<?php endif; ?>