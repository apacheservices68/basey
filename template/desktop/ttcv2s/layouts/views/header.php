<?php

use template\components\ttc\TtcHelpers;

$menu = z()->dbHelper->getMenuById(2);
?>
<!-- Masthead -->
<header class="header">
    <div class="container">
        <div class="inner-header">
            <div class="outer-logo">
                <a class="logo" href="#">
                    <img src="img/logo.svg" alt="">
                </a>
            </div>
            <ul class="list-tool d-flex justify-content-around">
                <li data-toggle="modal" data-target="#contentModal">
                    <h4><a class="button" href="#" title="">
                            <i class="icon icon-trend"></i> Xu hướng
                        </a></h4>

                </li>
                <li data-toggle="modal" data-target="#contentModal">
                    <h4> <a class="button" href="#" title="">
                            <i class="icon icon-hot"></i> Nổi bật
                        </a></h4>

                </li>
                <li data-toggle="modal" data-target="#contentModal">
                    <h4><a class="button" href="#" title="">
                            <i class="icon icon-suggest"></i> Đề xuất
                        </a></h4>

                </li>
                <li class="dropdown menu">
                    <a class="btn-menu dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Menu
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink">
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
                <a class="button btn-meme" href="#"><i class="icon icon-pencil"></i>Meme</a>
                <a class="button btn-mail" data-toggle="modal" data-target="#sendNewsModal" href="#"><i
                            class="icon icon-mail"></i> Gửi tin</a>
                <a class="button btn-search" href="#">
                    <i class="icon icon-user-lock"></i>
                </a>
                <button class="button btn-search" type="button" data-target="#searchModal" data-toggle="modal">
                    <i class="icon icon-search-black"></i>
                </button>
            </div>
        </div>
    </div>
</header>
