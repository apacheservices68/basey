<!-- Modal search -->
<div class="modal fade" id="searchModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> Tìm kiếm</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                            class="icon icon-close-popup"></i></button>
            </div>
            <div class="modal-body">
                <form class="frm-search">
                    <input id="searchInput" aria-label="" type="search" name="" placeholder="Nhập thông tin tìm kiếm ...">
                </form>
                <section class="section-result">
                </section>
            </div>
        </div>
    </div>
</div>

<!--Modal send news-->
<div class="modal" id="sendNewsModal" >
    <div class="modal-dialog" role="document">
        <div class="modal-content animate-bottom"> <!-- class gọi animation nè -->
            <div class="modal-header">
                <h4 class="modal-title"> Gửi tin</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                        class="icon icon-close-popup"></i></button>
            </div>
            <div class="modal-body">
                <form action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nameSendNews">HỌ & TÊN:<span style="color: red">*</span></label>
                        <input type="text" id="nameSendNews" name="author_name">
                        <span class="error" style="display: none"></span>
                    </div>
                    <div class="form-group">
                        <label for="emailSendNews">EMAIL:<span style="color: red">*</span></label>
                        <input type="email" id="emailSendNews" name="author_email">
                        <span class="error" style="display: none"></span>
                    </div>
                    <div class="form-group">
                        <label>FILE ĐÍNH KÈM:<span style="color: red">*</span></label>
                        <label class="file-container">
                            <input type="file" multiple aria-label="" id="fileSendNews">
                            <span><i class="fas fa-upload"></i> Upload file</span>
                        </label>
                        <div class="file-preview"></div>
                        <span class="error" style="display: none"></span>
                    </div>
                    <div class="form-group">
                        <label for="desSendNews">GHI CHÚ:</label>
                        <textarea id="desSendNews" name="author_description"></textarea>
                    </div>
                    <div class="form-group text-center mt-5">
                        <button type="submit" class="btnSendNews text-uppercase">Gửi tin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Modal share-->
<div class="modal modal__share" id="shareModal" >
    <div class="modal-dialog" role="document">
        <div class="modal-content animate-bottom"> <!-- class gọi animation nè -->
            <div class="modal-body">
                <ul class="list-share">
                    <li><a class="list-share-facebook" href="" onclick="window.open(this.href, 'windowName', 'width=300, height=300, left=400, top=200, scrollbars, resizable'); return false;">Chia sẻ Facebook</a></li>
                    <li><a class="list-share-messenger" href="http://m.me/tuoitrecuoi">Gửi messenger Facebook</a></li>
                    <li><a class="list-share-twitter" href="javascript:void(0)">Chia sẻ twitter</a></li>
<!--                    <li><a class="list-share-zalo" href="javascript:void(0)">Chia sẻ Zalo</a></li>-->
                    <li><a class="list-share-link" href="javascript:void(0)">Sao chép link</a></li>
                    <input type="hidden" id="copy_link"/>
                </ul>
            </div>
        </div>
    </div>
</div>
<!--Modal sticker-->
<div class="modal fade modal__share" id="stickerModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content animate-bottom"> <!-- class gọi animation nè -->
            <div class="modal-body">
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
