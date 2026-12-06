<?php
/**
 * @author quocdaijr
 * @time 18:31, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use yii\helpers\Html;
use template\desktop\ttc\assets\TtcDesktopAssets;
$baseUrl =TtcDesktopAssets::register($this)->baseUrl;
?>
<div class="header-top">
    <div class="container clearfix">
        <ul class="list-logo-top">
            <li class="fl"><a title="Tuổi Trẻ" href="https://tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/Tuoi-tre-online.png" alt="logo tuổi trẻ "></a></li>
            <li class="fl"><a title="Tuổi trẻ cuối tuần" href="https://cuoituan.tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/LogoTTCT.png" alt="logo tuổi trẻ TV"></a></li>
            <li class="fl"><a title="Tuổi trẻ TV" href="https://tv.tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/Tuoi-tre-tv.png" alt="logo tuổi trẻ TV"></a></li>
<!--            <li class="link-login pull-right">-->
<!--                <i class="fa fa-user" aria-hidden="true"></i>-->
<!--                <span>-->
<!--                    <a href="#login" data-toggle="modal" data-target="#registerModal" title="">Đăng ký</a> |-->
<!--                    <a href="#register" data-toggle="modal" data-target="#loginModal" title="">Đăng nhập</a>-->
<!--                </span>-->
<!--            </li>-->
            <li class="pull-right"><a title="Hot Line" href="tel:0963020919"><i aria-hidden="true" class="icon icon-call"></i>Hotline:0963.0209.19</a></li>
        </ul>
    </div>
</div>
<div class="header-middle">
    <div class="container clearfix">
        <?php
        $logoUrl = !empty(z()->dbHelper->getKeyStorageItem('frontend.ttc-logo')) ? z()->dbHelper->getKeyStorageItem('frontend.ttc-logo') : env('VCC_ASSET_CDN').'/ttc/source/img/logo-pc.png';
        ?>
        <?php if(q()->get('slug') === null): ?>
            <h1 class="logo"><a href="/" title="Tuổi Trẻ Cười" class="sprite-tvo logoheader"><img src="<?=$logoUrl?>" alt="Tuổi Trẻ Cười  - Báo biếm hoạ, trào phúng duy nhất Việt Nam - cuoi.tuoitre.vn"></a></h1>
        <?php else:?>
            <div class="logo"><a href="/" title=""><img src="<?=$logoUrl?>" alt="Tuổi Trẻ Cười - Báo biếm hoạ, trào phúng duy nhất Việt Nam - cuoi.tuoitre.vn"></a></div>
        <?php endif;?>
        <?php
        echo Html::beginForm('/tim-kiem', 'GET', ['class' => 'frm-search fr', 'id' => 'search-frm']) .
            Html::input('text', 'q', '', ['placeholder' => 'Nhập nội dung cần tìm', 'id' => 'txtSearch', 'class' => 'txt-search']) .
            Html::button(
                Html::tag('i', '', ['class' => 'icon icon-search'])
                , ['class' => 'btn-search', 'type' => 'submit']) .
            Html::endForm();
        ?>
        <ul class="list-social-top">
            <li><a target="_blank" href="#" title=""><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
            <li><a target="_blank" href="https://www.facebook.com/tuoitrecuoi/" title=""><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
            <li><a target="_blank" href="https://www.instagram.com/tuoitrecuoi.official/" title=""><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
        </ul>
    </div>
</div>
