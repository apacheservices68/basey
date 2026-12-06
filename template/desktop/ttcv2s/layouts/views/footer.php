<?php
?>
<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="outer-logo">
                    <div class="wrapper-logo">
                        <a class="logo-footer" href="#" title=""><img src="img/logo-footer.svg" alt=""></a>
                        <div class="inner-logo">
                            <h5>TUỔI TRẺ CƯỜI ONLINE</h5>
                            <ul class="list-logo">
                                <li><a href="#" title=""><img src="img/icon/icon-tto.svg" alt=""></a></li>
                                <li><a href="#" title=""><img src="img/icon/icon-ttct.svg" alt=""></a></li>
                                <li><a href="#" title=""><img src="img/icon/icon-tttivi.svg" alt=""></a></li>
                            </ul>
                        </div>
                    </div>
                    <p class="copyright">Số 60A, Hoàng Văn Thụ, Phường 9, Quận Phú Nhuận, Thành phố Hồ Chí Minh,
                        Việt Nam</p>
                </div>
            </div>
            <div class="col-lg-5 text-right">
                <span class="lbl-social">Kết nối với chúng tôi tại</span>
                <ul class="footer-social">
                    <li><a class="button" href="#" title=""><i class="fab fa-facebook-f"></i></a></li>
                    <li><a class="button" href="#" title=""><i class="fab fa-youtube"></i></a></li>
                    <li><a class="button" href="#" title=""><i class="fab fa-instagram"></i></a></li>
                    <li class="zalo"><a class="button" href="#" title=""><i class="icon-zalo-black"></i></a></li>
                </ul>
            </div>
        </div>
        <span class="border-1"></span>
        <div class="row">
            <div class="col-lg-3">
                <dl>
                    <dt>LIÊN HỆ QUẢNG CÁO</dt>
                    <dd><a href="tel:0963020919"><i class="icon icon-telephone"></i>
                            <strong>0963.0209.19</strong></a></dd>
                    <dd><a href="mailto:sales@tuoitre.com.vn"><i class="icon icon-envelope"></i>
                            sales.cuoi@tuoitre.com.vn</a></dd>
                </dl>
            </div>
            <div class="col-lg-3">
                <dl>
                    <dt>HỢP TÁC NỘI DUNG</dt>
                    <dd><a href="mailto:cuoi@tuoitre.com.vn"><i class="icon icon-envelope"></i>
                            cuoi@tuoitre.com.vn</a></dd>
                </dl>
            </div>
            <div class="col-lg-3">
                <dl>
                    <dt>LIÊN HỆ</dt>
                    <dd><a href="mailto:tuoitrecuoi@tuoitre.com.vn"><i class="icon icon-envelope"></i>
                            tuoitrecuoi@tuoitre.com.vn</a></dd>
                </dl>
            </div>
            <div class="col-lg-3">
                <dl>
                    <dt>ĐƯỜNG DÂY NÓNG</dt>
                    <dd><a href="tel:096302092019"><i class="icon icon-telephone"></i>
                            <strong>096302092019</strong></a></dd>
                    <dd><a href="tel:(84.28) 38.440.538"><i class="icon icon-telephone-s"></i> <strong>(84.28)
                                38.440.538</strong></a></dd>
                </dl>
            </div>
        </div>
        <span class="border-1"></span>
        <div class="bottom-footer">
            <p class="copyright">© Copyright 2019 TuoiTre Online, All rights reserved <br>
                ® Tuổi Trẻ Online giữ bản quyền nội dung trên website này</p>
            <a class="button btn-price-ads" href="#" title="">Bảng giá quảng cáo</a>
        </div>
    </div>
</footer>
<?php
$js = <<<JS
$('.owl-carousel').on('changed.owl.carousel', function(event) {
    $(".lazyload ").lazyload({
        threshold : 200,
    });
})
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>
