<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use template\constants\ttc\TtcConstants;
?>
    <!-- /modalUpload-->
    <div class="modal fade modal-login" id="modalUpload" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body">
                    <!-- <h3 class="title-modal">Tải lên một bài</h3>
                    <p class="text-center"><i>Chất lượng hình ảnh dưới 5MB</i></p>
                    <div class="block-upload row">
                        <div class="col-sm-12">
                            <a class="btn-upload-lib" title="" data-toggle="modal" data-dismiss="modal" data-target="#modalInfo">
                                <span><i class="fa fa-cloud-upload" aria-hidden="true"></i>
                                    Chọn ảnh từ thư viện</span>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a class="btn-url btn-img" data-toggle="modal" data-target="#modalUrl" data-dismiss="modal">
                                <span><i class="fa fa-picture-o" aria-hidden="true"></i>
                                    Dán đường dẫn <br>URL ảnh</span>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a class="btn-url btn-video" href="#" data-toggle="modal" data-target="#modalUrl" data-dismiss="modal">
                                <span><i class="fa fa-play-circle-o" aria-hidden="true"></i>
                                    Dán đường dẫn <br>URL Video</span>
                            </a>
                        </div>
                    </div> -->

                    <?php $form = ActiveForm::begin([
                        'enableClientScript' => false,
                        'options' => ['class' => 'frm-general frm-update', 'id' => 'frmpost']
                    ]); ?>
                    <?= Html::tag('h4','Gửi bài')?>
                    <?= Html::tag('div', Html::tag('label', 'Tiêu đề *',[]) .
                        Html::textInput('title', '', [
                            'class' => 'form-control',
                            'id' => 'input_title',
                            'type' => 'text',
                        ]) .
                        Html::tag('span', 'Vui lòng nhập tựa bài',
                            ['id' => 'err_title', 'data-option' => 'show', 'class' => 'has-error'])
                        , ['class' => 'form-group display-error'])

                    ?>
                    <?= Html::tag('div', Html::tag('label', 'Nội dung *',[]) .
                        Html::textarea('content', '', [
                            'class' => 'form-control',
                            'id' => 'text_content',
                            'placeholder' => 'Viết nội dung của bạn ở đây, không quá 300 ký tự',

                        ]) .
                        Html::tag('span', 'Vui lòng nhập dán nhãn',
                            ['id' => 'err_content', 'data-option' => 'show', 'class' => 'has-error'])
                        , ['class' => 'form-group'])

                    ?>
                    <?= Html::tag('div', Html::tag('label', 'File đính kèm',[]) .'<br>'.
                        Html::fileInput('image','', [
                            'class' => 'file-upload', 'accept' => '.png, .jpg, .jpeg, .gif, .mp4'
                        ]) .
                        Html::tag('span', 'Vui lòng đính kèm file',
                            ['id' => 'err_file', 'data-option' => 'show', 'class' => 'has-error'])
                        , ['class' => 'form-group'])
                    ?>
                    <?= Html::tag('div','', ['id' => 'picPreview', 'class' => 'post-file'])?>
                    <div id="myProgress" style="width: 320px;">
                        <div id="myBar">10%</div>
                    </div>
                    <br>

                    <?= Html::tag('div', Html::tag('label',
                            Html::checkbox('sensitive', false, ['label' => 'Bài viết có tính nhạy cảm']) ,[]) .
                        Html::tag('label', Html::checkbox('origin', false, ['label' => 'Bạn là chủ nhân của bài gốc']), []) .
                        Html::tag('label', Html::checkbox('check', false, ['label' => ' Khi bấm "Đăng ký" đồng thời bạn đã đồng ý với ']) .
                            Html::a(Html::tag('strong',' điều khoản ' ),'#').
                            Html::tag('label','của toà soạn', []) .
                            Html::tag('span', 'Vui lòng đồng ý với đều khoản của tòa soạn', ['id' => 'err_check', 'data-option' => 'show', 'class' => 'has-error']) , ['class' => 'rule display-error'])
                        , ['class' => 'form-group'])?>

                    <?= Html::tag('div', '', ['id' => 'status_alert', 'style' => ['display' => 'none'], 'class' => 'alert alert-success'])?>
                    <?= Html::tag('div',Html::tag('div',
                    Html::button('Hủy bỏ', [
                        'class' => 'btn-cancel-1',
                        'type' => 'button',
                        'id' => 'btcancel',
                        'style' => ['margin-right' => '5px']]),['class' => 'col']).
                        Html::tag('div',Html::input('submit', '','Gửi', [
                            'class' => 'btn-send-1'
                        ]),['class' => 'col']),['class' => 'form-group row'])?>
                   <?php ActiveForm::end(); ?>

                </div>
            </div>
        </div>
    </div>
    <!-- /modalUrl-->
    <div class="modal fade modal-login" id="modalUrl" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body">
                    <h3 class="title-modal">Tải lên đường dẫn</h3>
                    <form class="frm-general">
                        <div class="form-group">
                            <label>Đường dẫn</label>
                            <input class="form-control" type="text" placeholder="http:/">
                        </div>
                        <div class="form-group text-center">
                            <img src="images/capcha.jpg" alt="">
                        </div>
                        <div class="outer-btn-social">
                            <div class="col">
                                <a class="btn-cancel-1" href="#" title="">Quay lại</a>
                            </div>
                            <div class="col">
                                <a class="btn-send-1" href="#" title="">Gửi</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /modalInfo-->
    <div class="modal fade modal-login" id="modalInfo" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body">
                    <h3 class="title-modal">Thông tin bài của bạn</h3>
                    <form class="frm-general">
                        <div class="form-group">
                            <label>Tựa đề bài</label>
                            <input class="form-control" type="text" placeholder="">
                        </div>
                        <div class="form-group">
                            <label>Dán nhãn</label>
                            <input class="form-control" type="text" placeholder="">
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name=""> Bài viết có tính nhạy cảm
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name=""> Bạn là chủ nhân của bài gốc
                            </label>
                        </div>
                        <div class="form-group text-center">
                            <img src="images/capcha.jpg" alt="">
                        </div>
                        <div class="outer-btn-social">
                            <div class="col">
                                <a class="btn-cancel-1" href="#" title="">Quay lại</a>
                            </div>
                            <div class="col">
                                <a class="btn-send-1" data-toggle="modal" data-target="#modalUpload" title="">Gửi</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $slug = q()->get('slug');?>
<?php $checkstyle= $slug=='post-video' ?  'background-color: #000000;border: 0; border-radius: 0' : 'border: 0; border-radius: 0'?>


    <div class="modal full fade" id="cmtModal_1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="block-comment block-comment-1">
                        <div class="plugin-comment">
                            <ul class="nav nav-tabs nav-tabs-1" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active show" id="comment-tab" data-toggle="tab" href="#comment" role="tab" aria-controls="comment" aria-selected="true">Bình luận</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="sigin-tab" data-toggle="tab" href="#login" role="tab" aria-controls="home" aria-selected="false">Đăng nhập</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="register-tab" data-toggle="tab" href="#register" role="tab" aria-controls="profile" aria-selected="false">Đăng ký</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade active show" id="comment" role="tabpanel" aria-labelledby="comment-tab">
                                    <div class="comment-write">
                                        <form class="frm-general">
                                            <div class="form-group">
                                                <label>Viết bình luận</label>
                                                <textarea  placeholder="Viết bình luận" name="txtComment"></textarea>
                                                <span id="commentErr" class="has-error"></span>
                                            </div>
                                            <div id="fm-profile" style="display: none">
                                                <div class="form-group">
                                                    <label>Email</label>
                                                    <input class="form-control" type="email" name="email" placeholder="Email của bạn">
                                                    <span id="emailErr" class="has-error"></span>
                                                </div>
                                                <div class="form-group">
                                                    <label>Tên hiển thị</label>
                                                    <input class="form-control" type="text" name="name" placeholder="Tên của bạn">
                                                    <span id="nameErr" class="has-error"></span>
                                                </div>
                                            </div>
                                            <div class="outer-btn comment-flex">
                                                <a class="btn-sendCmt" href="#">Gửi</a>
                                                <a class="btn-closeCmt" href="#" data-dismiss="modal" data-toggle="modal" data-target="#cmtModal">Đóng</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="login" role="tabpanel" aria-labelledby="sigin-tab">
                                    <!-- Form Login -->
                                    <?= Html::beginForm(
                                        '',
                                        '',
                                        [
                                            'id' => 'login-form',
                                            'class' => 'frm-general'
                                        ]
                                    );
                                    ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::input('email', 'email', '', ['class' => 'form-control','placeholder'=>'Email', 'data-inputname' => 'email']) ?>
                                    <?= Html::tag('p', '', ['class' => 'warning warning-login-email', 'style' => ['display' => 'none']]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::input('password', 'password', '', ['class' => 'form-control','placeholder'=>'Mật Khẩu', 'data-inputname' => 'password']) ?>
                                    <?= Html::tag('p', '', ['class' => 'warning warning-login-password', 'style' => ['display' => 'none']]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group re-captcha-group', 'style' => ['display' => 'none']]) ?>
                                    <?= \himiklab\yii2\recaptcha\ReCaptcha::widget([
                                        'name' => 'reCaptcha',
                                        'widgetOptions' => ['class' => 'col-sm-offset-3']
                                    ]); ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::tag('p', '', ['class' => 'warning warning-login-recaptcha', 'style' => ['display' => 'none']]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::button(t('frontend', 'Đăng nhập'), ['class' => 'btn-click btn-login', 'onclick' => 'login("login")']) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::beginTag('div', ['class' => 'inner-frm']) ?>
                                    <?= Html::a(t('frontend', 'Quên mật khẩu?'), '',
                                        [
                                            'class' => 'link-forgot',
                                            'data-toggle' => 'modal',
                                            'data-target' => '#resetPassModal',
                                            'data-dismiss' => 'modal'
                                        ]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::tag('p', t('frontend', 'Hoặc đăng nhập bằng'), ['class' => 'text-center']) ?>
                                    <div class="outer-btn-social">
                                        <a class="btn-facebook" href="#" title="">Facebook</a>
                                        <a class="btn-google" href="#" title="">Google</a>
                                    </div>
                                    <?= Html::endForm() ?>
                                    <!--  <div class="text-left">
                        <a class="link-register" href="#"><i>Chưa có tài khoản? <strong> Đăng ký ngay</strong></i></a>
                    </div>-->
                                </div>
                                <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
                                    <?= Html::beginForm('', '', ['class' => 'frm-general'])?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::tag('label', 'Email') ?>
                                    <?= Html::input('email', 'email', '', ['class' => 'form-control', 'data-inputname' => 'email']) ?>
                                    <?= Html::tag('p', '', ['class' => 'warning warning-signup-email', 'style' => ['display' => 'none']]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::tag('label', 'Họ và tên') ?>
                                    <?= Html::input('text', 'fullname', '', ['class' => 'form-control', 'data-inputname' => 'name']) ?>
                                    <?= Html::tag('p', '', ['class' => 'warning warning-signup-fullname', 'style' => ['display' => 'none']]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::tag('label', 'Mật khẩu') ?>
                                    <?= Html::input('password', 'password', '', ['class' => 'form-control', 'data-inputname' => 'password']) ?>
                                    <?= Html::tag('p', '', ['class' => 'warning warning-signup-password', 'style' => ['display' => 'none']]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::tag('label', 'Xác nhận mật khẩu') ?>
                                    <?= Html::input('password', 'rePassword', '', ['class' => 'form-control', 'data-inputname' => 'repassword']) ?>
                                    <?= Html::tag('p', '', ['class' => 'warning warning-signup-rePassword', 'style' => ['display' => 'none']]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::beginTag('div', ['class' => 'form-group']) ?>
                                    <?= Html::tag('label', 'Mã xác nhận') ?>
                                    <?= Html::beginTag('div', ['class' => 'inner-code']) ?>
                                    <?= Html::beginTag('div', ['class' => 'img-code']) ?>
                                    <?= \yii\captcha\Captcha::widget([
                                        'name' => 'verifyCode',
                                        'imageOptions' => ['id' => 'captcha-image'],
                                        'options' => ['class' => 'form-control', 'data-inputname' => 'verifycode']
                                    ]) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::a('Lấy mã mới', '#', ['class' => 'btn-refesh', 'id' => 'refresh-captcha']) ?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::tag('p', '', ['class' => 'warning warning-signup-verifyCode', 'style' => ['display' => 'none']]) ?>
                                    <?= Html::endTag('div') ?>

                                    <?= Html::beginTag('div',['class'=>'inner-frm'])?>
                                    <?= Html::tag('label', Html::checkbox('checkbox',
                                            '',['data-inputname' => 'agree']) . 'Đồng ý với <a href="#">điều khoản</a> của tòa soạn') ?>
                                    <?= Html::button(t('frontend', 'Đăng ký'), ['class' => 'btn-login','id'=>'btn-login', 'onclick' => 'register("register")'])?>
                                    <?= Html::endTag('div') ?>
                                    <?= Html::endForm() ?>
                                    <p class="text-center">Hoặc đăng nhập bằng</p>
                                    <div class="outer-btn-social">
                                        <a class="btn-facebook" href="#" title="">Facebook</a>
                                        <a class="btn-google" href="#" title="">Google</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--modal comment-->
    <?php if(getenv('COMMENT_ENABLE') == true) : ?>
        <div class="modal full fade" id="cmtModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="block-comment block-comment-1">
                            <div class="plugin-comment">
                                <h3>Bình luận (0)</h3>
                                <div class="cmt-scroll" id="comment-render-popup-1" data-pagecm="1">
                                    <a href="javascript:;" title="" class="btn-readmore btn-readmore-modal" style="display:none">Xem thêm</a>
                                </div>
                                <div class="comment-write comment-flex">
                                    <textarea placeholder="Viết bình luận" data-dismiss="modal" data-toggle="modal" data-target="#cmtModal_1"></textarea>
                                    <a class="btn-closeCmt" href="#" data-dismiss="modal" aria-label="Close">Đóng</a>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="color: white;">×</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif ?>

    <style>
        #picPreview {
            background-size: cover;
            background-position: center;
            height: 180px;
            width: 320px;
            display: none;

        }
        #myBar {
            width: 10%;
            height: 10px;
            background-color: #4CAF50;
            text-align: center;
            line-height: 10px;
            color: white;
        }
    </style>
<?php
$max_size_image = getenv('MAX_SIZE_IMAGE_UPLOAD');
$max_size_media = getenv('MAX_SIZE_MEDIA_UPLOAD');
$patch= getenv('RESOURCE_URL').'/'.TtcConstants::TTC_PRE_SLUG.'/i/s720/';
$js = <<<JS
function strip_tags(str) {
    str = str.toString();
    return str.replace(/<\/?[^>]+>/gi, '');
}
var ajaxContribute = function(p =''){
    var r = null;
    $.ajax({
        url: AppConfig.idDomain+'/user/file/getcontribute',
        type: 'post',
        dataType: "json",
        async: false,
        xhrFields: { withCredentials: true },
        data: p,
        success: function (data) {
            r = data;
        },
        error: function(data) {
            r = data;
        }
    });
    return r;
};
$('#click-more').click(function() {
    var cm_html = '';
    var page = $(".block-post").attr("data-page");
    page = parseInt(page) + 1;
    var obj =ajaxContribute({"page":page,"size":3});
    if (obj.data.length != 0) {
        for (var i in obj.data) {
            var time = parseInt((obj.data[i].object_date) * 1000);
            var d = new Date(time);
            var ti =  d.getDate() + "." + (d.getMonth() + 1) + "." + d.getFullYear();
            cm_html +=`<article class="art-post">
                            <h4><a style="color:#333" href="`+obj.data[i].object_url+`" title="`+obj.data[i].object_title+`">`+obj.data[i].object_title+`</a></h4>
                                <span class="time">Gửi ngày: `+ti+`</span>
                                    <div class="row">
                                      <figure class="col">
                                        <img src="$patch`+obj.data[i].object_thumbnail+`" alt="">
                                       </figure>
                                    </div>
                          </article>`;
        }
    }else{
        $(this).hide();
    }
    $(".block-post").attr('data-page', page);
    $('.block-post').append(cm_html);
});

function  UpfileMoble(d) {
      $.ajax({
        type: 'POST',
        url: AppConfig.idDomain+'/user/file',
        data: d,
        dataType: "json",
        xhrFields: { withCredentials: true },
        contentType: false,
        cache: false,
        processData:false,
        success: function(data) {
            Message_mb(data);
        },  
        error : function (data) {
            div_alert.removeClass( "alert-success" ).addClass( "alert-danger" );
            div_alert.html("<strong>Thông báo !</strong>"+data.message);
            div_alert.show();
        }
    });
}
function progress_mb() {
  var elem = document.getElementById("myBar"); 
  var width = 10;
  var id = setInterval(frame, 10);
  function frame() {
    if (width >= 100) {
      clearInterval(id);
    } else {
      width++; 
      elem.style.width = width + '%'; 
      elem.innerHTML = width * 1 + '%';
    }
  }
}
// _____________FORM GOP ANH_______________//
// input 
var input_title =$('input[name="title"]');
var input_content =$('textarea[name="content"]');
var input_file =$('input[type="file"]');
var input_checkbox =$('input[name="check"]');
// span err
var da ="data-option";
var span_title = $("#err_title");
var span_content =$("#err_content");
var span_file =$("#err_file");
var span_check =$('#err_check');
var div_alert =$('#status_alert');
span_title.hide();
span_check.hide();
var fileName='';
var file='';
$('#myProgress').hide();
function valTitleMb(){
    var text = $(input_title).val();
    var text2 =strip_tags(text);
        if(text.length ==0){
         span_title.text('Vui lòng nhập tựa đề bài');
         span_title.show();
         span_title.attr(da,"show");
        }else if(text!=text2){
         span_title.text('Tiêu đề không hợp lệ');
         span_title.show();
         span_title.attr(da,"show");
        }else{
           span_title.hide(); 
           span_title.attr(da,"hide"); 
        }
}
function valContentMb(){
      var str1 = $(input_content).val();
      var str2 = strip_tags(str1);
        if(str1.length ==0){
         span_content.text('Vui lòng nhập dán nhãn');
         span_content.show();
         span_content.attr(da,"show");
        }else if(str1!=str2){
         span_content.text('Nội dung không hợp lệ ');
         span_content.show();
         span_content.attr(da,"show");
        }else{
           span_content.hide(); 
           span_content.attr(da,"hide"); 
        }
}
input_title.change(function() {
       valTitleMb();
    });
input_content.change(function() {
       valContentMb();
    });
input_checkbox.change(function() {
     if($(this).prop('checked')){
         span_check.hide();
         span_check.attr(da,"hide");
     }else{
         span_check.show();
         span_check.attr(da,"show");
     }
    });
input_file.change(function(e){
    if($(this).val().length !=0){
           file = this.files[0];
           var tipe_file =file.type.slice(0,5);
           var reader = new FileReader();
           $('#myProgress').show();
           progress_mb();
            reader.onloadend = function () {
                if(tipe_file=='image'){
                     if(file.size >= parseInt('$max_size_image')){
                        var size = parseInt('$max_size_image')/1000000;
                        $('#picPreview').hide();
                        span_file.empty();
                        span_file.text('Dung lượng hình cần nhỏ hơn hoặc bằng ' +size+'MB');
                        span_file.attr(da,"show");
                        span_file.show();
                    }else{
                       $('#picPreview').empty();
                       $('#picPreview').css('background-image', 'url("' + reader.result + '")');
                       $('#picPreview').show();
                    }
               }else if(tipe_file=='video'){
                    if(file.size >= parseInt('$max_size_media')){
                        $('#picPreview').hide();
                        var size = parseInt('$max_size_media')/1000000;
                        span_file.empty();
                        span_file.text('Dung lượng file video cần nhỏ hơn hoặc bằng '+ size + 'MB');
                        span_file.attr(da,"show");
                        span_file.show();
                    }else if(file.size >= parseInt('$max_size_media')){
                        span_file.html('<p style="color:#50ac66">Dung lượng quá lớn không thể xem trước</p>');
                        span_file.show();
                        $('#picPreview').hide();
                    }else{
                       var html_video =`<video width="320"  height="180" controls>
                                  <source src="` + reader.result + `" type="video/mp4">
                                </video>`;
                       $('#picPreview').empty();
                       $('#picPreview').css('background-image', 'url("' + reader.result + '")');
                       $('#picPreview').html(html_video);
                       $('#picPreview').show();
                    }
                }else{
                    span_file.empty();
                    span_file.text('Sai định dạng, chỉ chấp nhận đuôi file .png .jpg .jpeg .gif .mp4');
                    span_file.attr(da,"show");
                    $('#picPreview').hide();
                    span_file.show();
                }
            }
            if (file) {
                reader.readAsDataURL(file);
            }
            span_file.hide();
            span_file.attr(da,"hide");
        }else{
            span_file.show();
            span_file.attr(da,"show");
        }
    fileName += e.target.files[0].name;
});
$("#frmpost").on("submit", function(e) {
     e.preventDefault();
     var tile_err= span_title.attr(da);
     var content_err= span_content.attr(da);
     var check_err =span_check.attr(da);
     var validateErr =(tile_err =="hide" && content_err =="hide"  && check_err=="hide");
    if(validateErr){
     span_title.hide();
     span_content.hide();
     span_check.hide();
    var d = new FormData(this);
     d.append('infoUser',getCookie('infoUser'));
     UpfileMoble(d);
    }else {
         if(tile_err =="show"){
             valTitleMb();
        }else if(content_err =="show"){
             valContentMb();
        }else if(check_err=="show"){
            span_check.show();
        }
        div_alert.removeClass( "alert-success" ).addClass( "alert-danger" );
        div_alert.html("<strong>Thông báo !</strong> Bạn chưa nhập đúng thông tin.");
        div_alert.show();
    }
});
$("#btcancel").click(function() {
   $('#frmpost')[0].reset();
   div_alert.hide();
   span_title.attr(da,"show");
   span_content.attr(da,"show");
   span_file.attr(da,"show");
   span_check.attr(da,"show");
   span_title.hide();
   span_content.hide();
   span_check.hide();
   $('#picPreview').css('background-image', 'url("")');
   $('#picPreview').hide();
   $('#myProgress').hide();
});

function Message_mb(obj) {
        if(obj.success ==true){
            div_alert.removeClass("alert-danger").addClass( "alert-success" );
            div_alert.html('<strong>Thông báo !</strong> '+obj.message);
            div_alert.show();
            window.location.reload();
        }else{
             div_alert.removeClass( "alert-success" ).addClass( "alert-danger" );
             div_alert.html('<strong>Thông báo !</strong> '+obj.message);
             div_alert.show();
        }
}
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>