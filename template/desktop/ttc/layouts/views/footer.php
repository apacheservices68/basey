<?php
/**
 * @author quocdaijr
 * @time 18:32, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use template\desktop\ttc\assets\TtcDesktopAssets;
$baseUrl =TtcDesktopAssets::register($this)->baseUrl;
?>
<style>
    .bottom-footer .fr a{
        float:none;
    }
</style>
<div class="banner-bottom">
    <zone id="k1hb4e7r"></zone>
    <script> arfAsync.push("k1hb4e7r");</script>
</div>
<footer class="footer">
    <div class="top-footer">
        <div class="container">
            <ul class="list-logo">
                <li class="fl"><a title="Tuổi Trẻ" href="https://tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/Tuoi-tre-online.png" alt="logo tuổi trẻ "></a></li>
                <li class="fl"><a title="Tuổi trẻ cuối tuần" href="https://cuoituan.tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/LogoTTCT.png" alt=""></a></li>
                <li class="fl"><a title="Tuổi trẻ TV" href="https://tv.tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/Tuoi-tre-tv.png" alt="logo tuổi trẻ TV"></a></li>
            </ul>
            <ul class="list-social list-social-bottom">
                <li><a href="#" title=""><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                <li><a href="https://www.facebook.com/tuoitrecuoi/" title=""><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                <li><a href="https://www.instagram.com/tuoitrecuoi.official/" title=""><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
            </ul>
        </div>
    </div>
    <div class="bottom-footer">
        <div class="container">
            <?php
            $logoUrl = !empty(z()->dbHelper->getKeyStorageItem('frontend.ttc-logo')) ? z()->dbHelper->getKeyStorageItem('frontend.ttc-logo') : env('VCC_ASSET_CDN').'/ttc/source/img/logo-pc.png';
            ?>
            <a class="logo-footer" href="/" title=""><img src="<?=$logoUrl?>" alt=""></a>
            <div class="fl">
                <strong>Tuổi Trẻ Cười Online</strong> <br>
                © Copyright 2019 TuoiTre Online, All rights reserved <br>
                ® Tuổi Trẻ Online giữ bản quyền nội dung trên website này
            </div>
            <div class="fr d-flex">
                <div class="pr-2">
                    <strong class="text-uppercase d-block">Liên hệ Quảng cáo</strong>
                    <a href="tel:0963020919" title=""><i aria-hidden="true" class="icon icon-call"></i> 0963.0209.19</a>
                    <br>
                    <a href="mailto:sales.cuoi@tuoitre.com.vn"><i class="fas fa-envelope"></i> sales.cuoi@tuoitre.com.vn</a>
                </div>
                <div class="pl-2">
                    <strong class="text-uppercase d-block">Hợp tác nội dung</strong>
                    <a href="mailto:cuoi@tuoitre.com.vn"><i class="fas fa-envelope"></i> cuoi@tuoitre.com.vn</a>
                </div>
                <!--            <a href="https://tuoitre.vn/thong-tin-toa-soan.htm"> Thông tin Tòa soạn</a>-->
                <!--            <a href="http://www.thanhdoan.hochiminhcity.gov.vn/thanhdoan/webtd"> - Thông tin Thành Đoàn</a><br>-->
                <!--           Liên hệ Quảng cáo: <a href="tel:02839974848" title="">0283.997.4848</a>-->
                <!--            <a href="tel:0918033133" title=""> 0918.033.133</a>-->
            </div>
        </div>
    </div>
</footer>
<div class="modal fade" id="warningModal" tabindex="-1" role="dialog">
    <input type="hidden" name="hidCCommentId"/>
    <input type="hidden" name="hidCObjectId"/>
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <div class="modal-body">
                <h3 class="title-modal">Báo vi phạm</h3>
                <form class="frm-general">
                    <div class="form-group">
                        <label>Chọn lý do vi phạm :</label>
                        <select class="form-control" id="reason">
                            <option value="Xúc phạm, gây hại người khác">Xúc phạm, gây hại người khác</option>
                            <option value="Lạc đề">Lạc đề</option>
                            <option value="Vi phạm pháp luật">Vi phạm pháp luật</option>
                            <option value="Vi phạm đạo đức, thuần phong mỹ tục">Vi phạm đạo đức, thuần phong mỹ tục</option>
                            <option value="Tố cáo sai sự thật">Tố cáo sai sự thật</option>
                            <option value="Vi phạm bản quyền">Vi phạm bản quyền</option>
                            <option value="Để lộ thông tin cá nhân">Để lộ thông tin cá nhân</option>
                            <option value="Spam, rác">Spam, rác</option>
                            <option value="0">Lý do khác</option>
                        </select>
                    </div>
                    <div class="form-group box-other-reason" style="display: none">
                        <label>Ý kiến :</label>
                        <textarea class="form-control" placeholder="Nội dung phản hồi khác"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ email của bạn:</label>
                        <input class="form-control" type="email" name="reporter_email" placeholder="Email">
                        <span class="error" style="display: none">Vui lòng nhập email của bạn</span>
                    </div>
                    <!--                    <div class="form-group">-->
                    <!--                        <div class="capcha-google">-->
                    <!--                            <img src="img/capcha.jpg" alt="">-->
                    <!--                        </div>-->
                    <!--                    </div>-->
                    <div class="outer-btn-social">
                        <div class="col">
                            <a class="btn-send-1" href="javascript:;">Gửi</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal cù nèo -->
<div class="modal fade" id="modalSuccess" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="animate">
                <img class="animate-1" src="<?=env('VCC_RESIZE_CDN');?>/ttc/source/img/mr_hai_cu_neo-1.png">
                <img class="animate-2" src="<?=env('VCC_RESIZE_CDN');?>/ttc/source/img/mr_hai_cu_neo-2.png">
            </div>
        </div>
    </div>
</div>