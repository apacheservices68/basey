<section class="page-section">
    <div class="container">
        <div class="box-guitin">
            <div class="inner">
                <h2>GỬI TIN ĐẾN TUỔI TRẺ CƯỜI</h2>
                <form id="form--send" class="frm-general" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>HỌ & TÊN:<span class="red">*</span></label>
                        <input id="nameSendNews" class="form-control" type="text" name="author_name" aria-label="">
                        <span class="error" style="display: none"></span>
                    </div>
                    <div class="form-group">
                        <label>EMAIL: <span class="red">*</span></label>
                        <input id="emailSendNews" class="form-control" type="email" name="author_email" aria-label="">
                        <span class="error" style="display: none"></span>
                    </div>
                    <div class="form-group">
                        <label>FILE ĐÍNH KÈM: <span class="red">*</span></label>
                        <label class="file-container" draggable="true">
                            <input type="file" name="files" multiple aria-label="" id="fileSendNews">
                            <div>
                                <p>Bấm chọn hoặc kéo thả file vào đây </p>
                                <i style="margin: 0 auto" class="icon--upload"></i>
                            </div>
                        </label>
                        <div class="file-preview"></div>
                        <span class="error" style="display: none"></span>
                    </div>
                    <div class="form-group">
                        <label>GHI CHÚ:</label>
                        <textarea name="author_description" class="txt-area form-control"></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btnSendNews" >Gửi tin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php
$js = <<<JS
$('.sidebar').remove();
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>