<?php
/**
 * Created by QuocHoi.
 */
use common\components\zyz\ZyzHelpers;
$layout_asset = ZyzHelpers::publishAsset(Yii::getAlias('@asset/mobile/ttc'));
?>
<div class="tt-logo">
    <nav style="background-color: #fff">
        <ul class="d-flex list-logo mb-0">
            <li class="fl"><a title="Tuổi Trẻ" href="https://tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/Tuoi-tre-online.png" alt="logo tuổi trẻ "></a></li>
            <li class="fl"><a title="Tuổi trẻ cuối tuần" href="https://cuoituan.tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/LogoTTCT.png" alt="logo tuổi trẻ TV"></a></li>
            <li class="fl"><a title="Tuổi trẻ TV" href="https://tv.tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/Tuoi-tre-tv.png" alt="logo tuổi trẻ TV"></a></li>
        </ul>
    </nav>
</div>
<footer class="footer">
    <?php
    $logoUrl = !empty(z()->dbHelper->getKeyStorageItem('frontend.ttc-logo')) ? z()->dbHelper->getKeyStorageItem('frontend.ttc-logo') : env('VCC_ASSET_CDN').'/ttc/source/img/logo-pc.png';
    ?>
    <div class="container"><a href="/" class="logo-bottom"><img src="<?=$logoUrl;?>" alt=""></a>
        <p class="copyright">© Nội dung trên website thuộc bản quyền của Tuổi Trẻ Cười Online</p>
        <p> Thông tin Tuổi Trẻ Cười Online - Thông tin Thành Đoàn</p>
        <p>Hotline: <a href="tel:0918033133" title="">0918.033.133</a> <br> Liên hệ quảng cáo: <a href="tel:02839974848">0283.997.4848</a></p>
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