<?php
$slugs = q()->get('slug');
?>
<div class="container">
    <ul class="list-logo" style="margin-bottom: 0 ;padding: 5px 0; border-bottom: none!important;">
        <li><a href="https://tuoitre.vn/" title="Tin tức, tin nóng, đọc báo điện tử - Tuổi Trẻ Online"><img src="<?=getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS')?>/sources/mimg/icon/icon-tto.svg" alt=""></a></li>
        <li><a href="https://cuoituan.tuoitre.vn/" title="Báo Chí - Tạp Chí - Đọc Báo - Tuổi Trẻ Cuối Tuần - TTO"><img src="<?=getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS')?>/sources/mimg/icon/icon-ttct.svg" alt=""></a></li>
        <li><a href="https://tv.tuoitre.vn/" title="Video tin tức, video tin nóng - Tuổi Trẻ Video Online"><img src="<?=getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS')?>/sources/mimg/icon/icon-tttivi.svg" alt=""></a></li>
    </ul>
</div>
<header class="header">
    <div class="container">
        <?php if($slugs==null) : ?>
            <h1>
                <a class="logo" href="/">
                    <img src="<?=getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS')?>/sources/mimg/logo.svg" alt="">
                </a>
            </h1>
        <?php else: ?>
            <a class="back-to-home" href="/">
                Về trang chủ
            </a>
        <?php endif; ?>
        <button class="btn-search" type="button" data-toggle="modal" data-target="#searchModal">
            <i class="icon icon-search"></i>
        </button>
    </div>
</header>

<!-- About Section -->
<section class="tool-top">
    <ul class="list-tool d-flex justify-content-around">
        <li>
            <a href="#" title="" data-toggle="modal" data-target="#contentModalPropensity">
                <i class="icon icon-trend"></i> Xu hướng
            </a>
        </li>
        <li >
            <a href="#" title="" data-toggle="modal" data-target="#contentModalMostView">
                <i class="icon icon-hot"></i> Nổi bật
            </a>
        </li>
        <li >
            <a href="#" title="" data-toggle="modal" data-target="#contentModalOffer">
                <i class="icon icon-suggest"></i> Đề xuất
            </a>
        </li>
    </ul>
</section>
