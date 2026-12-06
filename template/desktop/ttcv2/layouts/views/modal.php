<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
?>
<!-- Modal -->
<div class="modal modal-full fade" id="searchModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <form id="search-frm" class="frm-search" action="/tim-kiem" method="GET">
                    <input class="txt-search" id="txtSearch" type="text" name="q" value="" placeholder="Nhập thông tin tìm kiếm">
                    <div class="outer-btn">
                        <button type="submit" id="btn_search" class="btn-search"><i class="icon icon-search-s"></i> Tìm kiếm</button>
                        <button class="btn-close-search" data-dismiss="modal" aria-label="Close"><i class="icon icon-close-s"></i> Đóng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal report -->
<div class="modal fade" tabindex="-1" role="dialog" id="reportModal">
    <input type="hidden" name="hidCCommentId" value="">
    <input type="hidden" name="hidCObjectId" value="">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close close-modal" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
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
                    <div class="outer-btn-social text-center">

                        <a class="btn-report" href="javascript:;">Gửi</a>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="animate-success">
                <img class="animate-1" src="https://cdncuoi.tuoitre.vn/ttc/source/img/mr_hai_cu_neo-1.png">
                <img class="animate-2" src="https://cdncuoi.tuoitre.vn/ttc/source/img/mr_hai_cu_neo-2.png">
            </div>
        </div>
    </div>
</div>
<div class="modal fade" tabindex="-1" role="dialog" id="sendokCm" data-backdrop="static" data-keyboard="false">
    <div  class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                    <div class="outer-btn-social text-center" style="padding: 50px 0 10px">
                        <p class="title-modal">Cảm ơn bạn đã gửi bình luận</p>
                        <a class="logo" href="/">
                            <img style="width: 50%" src="https://cdncuoi.tuoitre.vn/ttc/sources/img/logo.svg" alt="">
                        </a>
                        <br>
                        <label id="countdown" style="padding: 30px 0 10px;">Hộp thoại sẽ tự động đóng sau 10 giây</label>
                        <br>
                        <button class="btn--close-comment" data-dismiss="modal" aria-label="Close">Đóng</button>
                    </div>
            </div>
        </div>
    </div>
</div>


