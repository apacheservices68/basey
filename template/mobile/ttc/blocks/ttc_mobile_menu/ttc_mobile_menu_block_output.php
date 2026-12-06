<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 15:10
 */
?>
<?php

use yii\helpers\Html;
use template\mobile\ttc\assets\TtcMobileAssets;

$layout_asset = $this->context->layout_asset;
?>

<?php
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if ($slug == 'post') {
    $pslug = isset($_GET['pslug']) ? trim($_GET['pslug']) : '';
    $slug = explode('/', $pslug)[0];
}
if (isset($menus) && $menus): ?>
    <div class="container-fluid d-flex align-items-center">
        <?php
        $logoUrl = !empty(z()->dbHelper->getKeyStorageItem('frontend.ttc-logo')) ? z()->dbHelper->getKeyStorageItem('frontend.ttc-logo') : env('VCC_ASSET_CDN').'/ttc/source/img/logo-pc.png';
        ?>
        <?php if($slug === ''): ?>
            <h1 class="mb-0"><a href="/" title="" class="logo"><img src="<?=$logoUrl?>" alt=""></a></h1>
        <?php else:?>
            <div><a href="/" title="" class="logo"><img src="<?=$logoUrl?>" alt=""></a></div>
        <?php endif;?>
        <a data-toggle="modal" data-target="#modalSearch" class="btn-search"><span class="icon">&#61788</span></a>
        <a id="menu-toggle" href="#menu-toggle" class="btn-menu"></a>
        <div id="sidebar-wrapper">
            <ul class="sidebar-nav">
                <li class="inner-login">
                </li>
                <?php
                foreach ($menus as $k => $menu) {
                    if (toSlug($menu['name']) == $slug) {
                        echo Html::beginTag('li', ['class' => 'active']);
                    } else {
                        echo Html::beginTag('li');
                    }
                    $links = preg_replace('/\/.*\//m', '/', $menu['link']);
                    echo Html::a(\template\components\ttc\TtcHelpers::getIconById($menu['id_term']) . $menu['name'], $links, ['title' => $menu['name']]);
                    echo Html::endTag('li');
                }?>

<!--                <li><a href="#"><i class="icon-laugh"></i>Đời cười</a></li>-->
<!--                <li><a href="#"><i class="icon-enter"></i>Giải trí</a></li>-->
<!--                <li><a href="#"><i class="icon-young"></i>Sống trẻ</a></li>-->
<!--                <li><a href="#"><i class="icon-sport"></i>Thể thao</a></li>-->
<!--                <li><a href="#"><i class="icon-biemhoa"></i>Biếm họa</a></li>-->
<!--                <li><a href="#"><i class="icon-title-video"></i>Video</a></li>-->
            </ul>
        </div>
    </div>
<?php endif; ?>


