<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use template\components\ttc\TtcHelpers;
$menu = z()->dbHelper->getMenuById(2);
?>
<!-- Masthead -->
<header class="header">
    <div class="container">
        <div class="inner-header">
            <h1>
                <a class="logo" href="/">
                    <img src="<?=getenv('VCC_ASSET_CDN'). '/' . getenv('RESOURCE_ALIAS').'/sources/img/logo.svg'?>" alt="">
                </a>
            </h1>
            <ul class="list-tool d-flex justify-content-around">
                <li data-toggle="modal" data-target="#contentModal">
                    <a href="/xu-huong" title="">
                        <i class="icon icon-trend"></i> Xu hướng
                    </a>
                </li>
                <li data-toggle="modal" data-target="#contentModal">
                    <a href="/noi-bat" title="">
                        <i class="icon icon-hot"></i> Nổi bật
                    </a>
                </li>
                <li data-toggle="modal" data-target="#contentModal">
                    <a href="/de-xuat" title="">
                        <i class="icon icon-suggest"></i> Đề xuất
                    </a>
                </li>
                <li class="dropdown menu">
                    <a class="btn-menu dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Menu
                    </a>
                    <div class="dropdown-menu dropdown-menu-right animate slideIn" aria-labelledby="dropdownMenuLink">
                        <ul class="modal__menu title-list">
                            <?php foreach ($menu as $val) : ?>
                                <li>
                                    <?= TtcHelpers::getIconsBySlug($val,"img");?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>
            </ul>
            <div class="group-btn">
                <a class="button btn-mail" href="/gui-bai"><i class="icon icon-mail"></i> Gửi tin</a>
                <button class="button btn-search" type="button" data-target="#searchModal" data-toggle="modal">
                    <i class="icon icon-search-black"></i>
                </button>
            </div>
        </div>
    </div>
</header>
<!-- End Masthead -->
<div id="ad980x90" class="banner-top">
</div>
