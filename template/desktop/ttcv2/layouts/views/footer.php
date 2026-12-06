<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
$link_src= getenv('VCC_ASSET_CDN'). '/' . getenv('RESOURCE_ALIAS').'/sources/';
?>
    <div class="container">
        <div id="ad980x90_bottom" class="banner-bottom">
        </div>
    </div>
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="outer-logo">
                        <div class="wrapper-logo">
                            <a class="logo-footer" href="/" title="TUỔI TRẺ CƯỜI ONLINE"><img src="<?=$link_src?>img/logo-footer.svg" alt="TUỔI TRẺ CƯỜI ONLINE"></a>
                            <div class="inner-logo">
                                <h5>TUỔI TRẺ CƯỜI ONLINE</h5>
                                <ul class="list-logo">
                                    <li><a href="https://tuoitre.vn/" title="Tin tức, tin nóng, đọc báo điện tử - Tuổi Trẻ Online"><img src="<?=$link_src?>img/icon/icon-tto.svg" alt="Tin tức, tin nóng, đọc báo điện tử - Tuổi Trẻ Online"></a></li>
                                    <li><a href="https://cuoituan.tuoitre.vn/" title="Báo Chí - Tạp Chí - Đọc Báo - Tuổi Trẻ Cuối Tuần - TTO"><img src="<?=$link_src?>img/icon/icon-ttct.svg" alt="Báo Chí - Tạp Chí - Đọc Báo - Tuổi Trẻ Cuối Tuần - TTO"></a></li>
                                    <li><a href="https://tv.tuoitre.vn/" title="Video tin tức, video tin nóng - Tuổi Trẻ Video Online"><img src="<?=$link_src?>img/icon/icon-tttivi.svg" alt="Video tin tức, video tin nóng - Tuổi Trẻ Video Online"></a></li>
                                </ul>
                            </div>
                        </div>
                        <p class="copyright">Số 60A, Hoàng Văn Thụ, Phường 9, Quận Phú Nhuận, Thành phố Hồ Chí Minh, Việt Nam</p>
                    </div>
                </div>
                <div class="col-lg-5 text-right">
                    <span class="lbl-social">Kết nối với chúng tôi tại</span>
                    <ul class="footer-social">
                        <li><a class="button" target="_blank" href="https://www.facebook.com/tuoitrecuoi/" title="Tuổi Trẻ Cười"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a class="button" target="_blank" href="https://www.youtube.com/channel/UCuZFuykrlN9GUhobrTvP0Bg" title="Tuổi Trẻ Cười TV"><i class="fab fa-youtube"></i></a></li>
                        <li><a class="button"  target="_blank" href="https://www.instagram.com/tuoitrecuoi.official/" title="Tuổi Trẻ Cười"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>
            <span class="border-1"></span>
            <div class="row">
                <div class="col-lg-3">
                    <dl>
                        <dt>LIÊN HỆ QUẢNG CÁO</dt>
                        <dd><a href="tel:0963020919"><i class="icon icon-telephone"></i> <strong>0963.0209.19</strong></a></dd>
                        <dd><a href="mailto:sales@tuoitre.com.vn"><i class="icon icon-envelope"></i> sales.cuoi@tuoitre.com.vn</a></dd>
                    </dl>
                </div>
                <div class="col-lg-3">
                    <dl>
                        <dt>HỢP TÁC NỘI DUNG</dt>
                        <dd><a href="mailto:cuoi@tuoitre.com.vn"><i class="icon icon-envelope"></i> cuoi@tuoitre.com.vn</a></dd>
                    </dl>
                </div>
                <div class="col-lg-3">
                    <dl>
                        <dt>LIÊN HỆ</dt>
                        <dd><a href="mailto:tuoitrecuoi@tuoitre.com.vn"><i class="icon icon-envelope"></i> tuoitrecuoi@tuoitre.com.vn</a></dd>
                    </dl>
                </div>
                <div class="col-lg-3">
                    <dl>
                        <dt>ĐƯỜNG DÂY NÓNG</dt>
                        <dd><a href="tel:096302092019"><i class="icon icon-telephone"></i> <strong>0198.033.133</strong></a></dd>
                        <dd><a href="tel:(84.28) 38.440.538"><i class="icon icon-telephone-s"></i> <strong>(84.28) 38.440.538</strong></a></dd>
                    </dl>
                </div>
            </div>
            <span class="border-1"></span>
            <div class="bottom-footer">
                <p class="copyright">© Copyright 2019 TuoiTre Online, All rights reserved <br>
                    ® Tuổi Trẻ Online giữ bản quyền nội dung trên website này</p>
                <a class="button btn-price-ads" href="#" title="">Bảng giá quảng cáo</a>
            </div>
            <div id="ad300x250_baloon" >
            </div>
        </div>
    </footer>
<?= $this->render('modal') ?>

