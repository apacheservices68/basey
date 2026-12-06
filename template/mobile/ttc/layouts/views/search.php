<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 24/03/2019
 * Time: 12:16
 */
use yii\helpers\Html;
?>
<div id="modalSearch" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal nobg fade">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <?php
            echo Html::beginForm('/tim-kiem', 'GET', ['class' => 'frm-search-1', 'id' => 'search-frm']) .
                Html::input('text', 'q', '', ['placeholder' => 'Nhập nội dung cần tìm']) .
                Html::submitButton('<i class="fa fa-search" aria-hidden="true"></i>', ['class' => 'btn-search-1']);
                Html::endForm();
            ?>
        </div>
    </div>
</div>
<!-- Modal share -->
<?php
$domain = (env('APP_ENV') == 'production') ? getenv('FRONTEND_CDN_URL') : getenv('FRONTEND_URL');
$url= Yii::$app->request->getUrl();
?>
<div class="modal bottom fade" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body block-share">
                <h5>Chia sẻ trên</h5>
                <a class="facebook" arget="_blank" href="http://www.facebook.com/sharer.php?u=<?=$domain.$url?>&amp;title=<?=Html::encode($this->title)?>" onclick="window.open(this.href, 'windowName', 'width=300, height=300, left=400, top=200, scrollbars, resizable'); return false;" rel="nofollow"  title="Facebook"><i class="fa fa-facebook-official" aria-hidden="true"></i> Facebook</a>
                <a class="facebookmes" arget="_blank" href="http://m.me/tuoitrecuoi" title=""><i class="icon-messenger"></i> Facebook messenger</a>
            </div>
        </div>
    </div>
</div>