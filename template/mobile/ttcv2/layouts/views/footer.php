<?php

use template\mobile\ttcv2\blocks\ttc_common_moblie\Constants; ?>
<footer class="footer">
    <div class="container">
        <div class="text-center mt-3">
            <h5 class="text-uppercase mb-0" style="font-weight: 700;">Tuổi trẻ cười online</h5>
            <ul class="list-logo p-0" style="border-bottom: none;">
                <li><a href="https://tuoitre.vn/" title="Tin tức, tin nóng, đọc báo điện tử - Tuổi Trẻ Online"><img src="<?=getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS')?>/sources/mimg/icon/icon-tto.svg" alt=""></a></li>
                <li><a href="https://cuoituan.tuoitre.vn/" title="Báo Chí - Tạp Chí - Đọc Báo - Tuổi Trẻ Cuối Tuần - TTO"><img src="<?=getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS')?>/sources/mimg/icon/icon-ttct.svg" alt=""></a></li>
                <li><a href="https://tv.tuoitre.vn/" title="Video tin tức, video tin nóng - Tuổi Trẻ Video Online"><img src="<?=getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS')?>/sources/mimg/icon/icon-tttivi.svg" alt=""></a></li>
            </ul>
        </div>
        <a class="logo-footer" href="/" title="Tuổi Trẻ Cười"><img src="<?=getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS')?>/sources/mimg/logo-footer.svg" alt=""></a>
        <ul class="list-social">
            <li><a href="https://www.facebook.com/tuoitrecuoi/" title="Tuổi Trẻ Cười"><i class="icon icon-facebook"></i></a></li>
            <li><a href="https://www.instagram.com/tuoitrecuoi.official/" title="Tuổi Trẻ Cười"><i class="icon icon-instagram"></i></a></li>
            <li><a href="https://www.youtube.com/channel/UCuZFuykrlN9GUhobrTvP0Bg/videos" title="Tuổi Trẻ Cười"><i class="icon icon-youtube"></i></a></li>
        </ul>
        <dl>
            <dt>HỢP TÁC NỘI DUNG</dt>
            <dd><a href="mailto:cuoi@tuoitre.com.vn"><i class="icon icon-envelope"></i> cuoi@tuoitre.com.vn</a></dd>
        </dl>
        <dl>
            <dt>ĐƯỜNG DÂY NÓNG</dt>
            <dd><a href="tel:0918033133"><i class="icon icon-telephone"></i> <strong>0918.033.133 </strong></a>
            </dd>
            <dd><a href="tel:02838440538"><i class="icon icon-telephone-s"></i>(84.28) <strong> 38.440.538</strong></a></dd>
        </dl>
        <dl>
            <dt>LIÊN HỆ QUẢNG CÁO</dt>
            <dd><a href="tel:0963020919"><i class="icon icon-telephone"></i> <strong>0963.0209.19</strong></a>
            </dd>
            <dd><a href="mailto:cuoi@tuoitre.com.vn"><i class="icon icon-envelope"></i>
                    sales.cuoi@tuoitre.com.vn</a>
            </dd>
        </dl>
        <a class="btn-price-ads" href="#" title="">Bảng giá quảng cáo</a>
    </div>
    <div class="bottom-footer">
        <div class="container">
            <address>
                Số 60A, Hoàng Văn Thụ, Phường 9, Quận Phú Nhuận, Thành phố Hồ Chí Minh, Việt Nam
            </address>
            <p>© Copyright 2019 TuoiTreCuoi Online, All rights reserved <br> ® Tuổi Trẻ Cuoi Online giữ bản quyền nội dung trên website này</p>

        </div>

    </div>
    <div id="CASHFISH320x50" class="ads-mid-1 mt-3 w-100 k8ilztrq">
        <zone id="k8ilztrq"></zone>
        <script> arfAsync.push("k8ilztrq");</script>
    </div>
</footer>
<div class="bottom-bar">
    <?php
    $slug = Constants::getSlugcat();
    if($slug==Constants::DETAIL_PAGE || $slug == Constants::DETAIL_VIDEO) : ?>
    <a class="btn-news" href="javascript:void(0)" data-toggle="modal" data-target="#contentModal2"> Tin mới khác<i class="icon icon-back"></i></a>
   <?php else: ?>
        <a class="btn-news" href="javascript:void(0)" data-toggle="modal" data-target="#contentModal2">Tin Mới Nhất<i class="icon icon-back"></i></a>
    <?php endif; ?>
    <a class="btn-mail" data-toggle="modal" data-target="#sendNewsModal" href="#"><i class="icon icon-mail"></i> Gửi tin</a>
    <a class="btn-menu" data-toggle="modal" data-target="#menuModal" href="#" title="">Menu</a>
</div>

<?php
$js = <<<JS
$(document).on('click','#btn_share',function(e) {
       var url= $(this).attr('data-url');
       var title = $(this).attr('data-title');
       $('.list-share-facebook').attr('href',`http://www.facebook.com/sharer.php?u=`+url+`&amp;title=`+title);
       $('.list-share-link').attr('link-copy',url);
       $('.list-share-twitter').attr('href','https://twitter.com/intent/tweet?text='+title+''+url);
   });
   $(document).on('click','.list-share-link',function() {
    let link= $(this).attr('link-copy');
    $('#copy_link').text(link);
    let dummyLink = $('#copy_link').text();
    let dummy = $('<input>').val(dummyLink).appendTo('#shareModal').select();
    dummy.focus();
    document.execCommand('copy');
    dummy.remove();
    // $(this).text('da coppy');
    this.innerHTML = '<span style="color: red;">Đã Sao chép</span>';
    setTimeout( () => this.innerHTML = "Sao chép link", 2000 );
});

$('.modal').on('shown.bs.modal', function (e) {
  $(".modal-content .lazyload").lazyload({
            threshold: 200,
        });
})
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>