<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 15:10
 */
?>
<?php

use template\constants\ttc\TtcConstants;
use yii\helpers\Html;

?>

<?php
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if (isset($menus) && $menus): ?>
    <style>
        .header-menu ul li:last-child {
            float: left;
        }
    </style>
    <div class="header-menu">
        <div class="container">
            <ul class="clearfix">
                <?php if ($slug == ''): ?>
                    <li class="active"><a href="/" title=""><i class="fa fa-home" aria-hidden="true"></i></a></li>
                <?php else: ?>
                    <li ><a href="/" title=""><i class="fa fa-home" aria-hidden="true"></i></a></li>
                <?php endif; ?>

                <?php
                foreach ($menus as $k => $menu) {
                    if ($menu['link'] == '/' . $slug) {
                        echo Html::beginTag('li', ['class' => 'active']);
                    } else {
                        echo Html::beginTag('li');
                    }
                    echo Html::a($menu['name'], $menu['link'], ['title' => $menu['name']]);
                    echo Html::endTag('li');
                } ?>
                <!--                <li class="send"><a class="btn-send" href="javascript:void(0)" title="">+ Gửi bài</a></li>-->
            </ul>
        </div>
    </div>
    <div class="banner-top">
        <div class="container">
            <!--            <a href="" target="_blank"><img src="https://i.imgur.com/kIXfHF0.gif" title=""></a>-->
            <zone id="k1hb2urw"></zone>
            <script> arfAsync.push("k1hb2urw");</script>
        </div>
    </div>
<?php endif ?>
