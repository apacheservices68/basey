<?php
/**
 * Created by QuocHoi.
 * Date: 18/03/2019
 * Time: 15:57
 */
use frontend\models\UploadForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\UploadedFile;

?>
<div class="inner-bar scrollToTwo" id="scrollToTwo">
    <div class="">
        <nav class="user-tab">
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <a class="nav-item nav-link" id="nav-send-tab" data-toggle="tab" href="#nav-send" role="tab" aria-controls="nav-send" aria-selected="false">Gửi bài</a>
                <a class="nav-item nav-link" id="nav-sent-tab" data-toggle="tab" href="#nav-sent" role="tab" aria-controls="nav-sent" aria-selected="false">Bài đã duyệt</a>
                <a class="nav-item nav-link" id="nav-cm-tab" data-toggle="tab" href="#nav-cm" role="tab" aria-controls="nav-cm" aria-selected="false">Bình luận của bạn</a>
                <a class="nav-item nav-link active" id="nav-setup-tab" data-toggle="tab" href="#nav-setup" role="tab" aria-controls="nav-setup" aria-selected="true">Cài đặt tài khoản</a>
            </div>
        </nav>

        <div class="tab-content tab-user" id="nav-tabContent">
            <div class="tab-pane fade" id="nav-send" role="tabpanel" aria-labelledby="nav-send-tab">
                <div class="inner-tab">
                    <?php $form = ActiveForm::begin([
                        'enableClientScript' => false,
                        'options' => ['class' => 'frm-general frm-update', 'id' => 'frmpost']
                    ]); ?>
                    <h4 class="title-style">TẢI LÊN HÌNH ẢNH</h4>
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
                    <?= Html::tag('div', Html::tag('label', 'File đính kèm',[]) .
                        Html::fileInput('image', '', [
                            'accept' => '.png, .jpg, .jpeg, .gif, .mp4',
                            'class' => 'file-upload',
                        ]) .
                        Html::tag('span', 'Vui lòng đính kèm file',
                            ['id' => 'err_file', 'data-option' => 'show', 'class' => 'has-error'])
                        , ['class' => 'form-group'])

                    ?>
                    <?= Html::tag('div','', ['id' => 'picPreview', 'class' => 'post-file'])?>
                    <div id="myProgress" style="width: 320px;">
                        <div id="myBar">10%</div>
                    </div>
                    <?= Html::tag('div', Html::tag('label',
                             Html::checkbox('sensitive', false, ['label' => 'Bài viết có tính nhạy cảm']) ,[]) .
                                Html::tag('br','',[]).
                                Html::tag('label', Html::checkbox('origin', false, ['label' => 'Bạn là chủ nhân của bài gốc']), []) .
                                Html::tag('br','',[]), ['class' => 'form-group'])?>
                    <?= Html::tag('div',
                        Html::tag('div', '', ['id' => 'status_alert', 'style' => ['display' => 'none'], 'class' => 'alert alert-success']) .
                        Html::button('Hủy bỏ', [
                            'class' => 'btn-cancel',
                            'type' => 'button',
                            'id' => 'btcancel',
                            'style' => ['margin-right' => '5px'],
                        ]) .
                        Html::input('submit', '','Gửi', [
                            'class' => 'btn-send',
                            'id' => 'btsend',
                        ])
                        , ['class' => 'form-group']) ?>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>

            <div class="tab-pane fade" id="nav-sent" role="tabpanel" aria-labelledby="nav-sent-tab">
                <div class="inner-tab">
                    <?php if(!empty($list)): ?>
                    <div class="block-post">
                         <?php foreach ($list as $item):?>
                             <article class="art-post">
                                 <h4><a style="color:#333" href="<?= getLink($item['object_url'])?>" title="<?= $item['object_title']?>"><?= $item['object_title']?></a></h4>
                                 <span class="time">Gửi ngày:  <?= date('d.m.y',(int)$item['object_date']); ?></span>
                                 <div class="row">
                                     <figure class="col">
                                         <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],'720',$item) : ''?>"
                                              alt='<?= $item['object_title']?>'>
                                     </figure>
                                 </div>
                        </article>
                         <?php endforeach;?>
                    </div>
                    <div class="tool-bar">
                        <?php if($hasNextPage === true): ?>
                        <?php
                        $slug = $this->context->page['slug'];
                        $id = (int)q()->get('id');
                        $blockId = $this->context->block['block_id'];
                        $blockName = $this->context->id;
                        $token = Yii::$app->request->getCsrfToken();
                        $tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
                        ?>
                        <button type="button"  class="btn-date btn-more"  data-slug="<?=$slug?>" data-tslug="<?=$tslug?>"
                                data-blockid="<?=$blockId?>" data-token="<?=$token?>"
                                data-blockname="<?=$blockName?>" data-page="2"
                                data-tagid="<?=$id?>">Xem thêm <i aria-hidden="true" class="fa fa-angle-down"></i></button>
                        <?php endif;?>
                    </div>
                    <?php else:?>
                    <div class="block-post">
                        <div class="alert alert-warning">
                            <strong>Thông báo!</strong> Bạn chưa có Tin bài để hiển thị.
                        </div>
                    </div>
                    <?php endif;?>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-cm" role="tabpanel" aria-labelledby="nav-cm-tab">
                <div class="inner-tab">
                    <ul class="list-sort">
                        <li>
                            <span>Ngày</span>
                            <a id="date_down" class="btn-sort active" href="javascript:void(0)"><i class="fa fa-angle-down" aria-hidden="true"></i></a>
                            <a id="date_up" class="btn-sort" href="javascript:void(0)"><i class="fa fa-angle-up" aria-hidden="true"></i></a>
                        </li>
                        <li>
                            <span>Thích</span>
                            <a id="like_up" class="btn-sort" href="javascript:void(0)"><i class="fa fa-angle-down" aria-hidden="true"></i></a>
                            <a id="like_down" class="btn-sort" href="javascript:void(0)"><i class="fa fa-angle-up" aria-hidden="true"></i></a>
                        </li>
                    </ul>
                    <div class="list-cm-1" data-pagecm="1">
                    </div>
                    <nav aria-label="navigation" class="pagging_1">
                        <ul class="pagination">
                            <li class="btn-date btn-more active" id="clickmore"><a class="page-link" href="javascript:void(0)">Xem Thêm <i aria-hidden="true" class="fa fa-angle-down"></i></a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="tab-pane fade active show" id="nav-setup" role="tabpanel" aria-labelledby="nav-setup-tab">
                <div class="inner-tab">
                    <h4 class="title-style">THÔNG TIN CÁ NHÂN</h4>
                    <form class="frm-update" id="frm_info">

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .art-cm .tool-like span {
        width: 40%;
        float: left;
        margin: unset;
    }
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
$script = <<<JS

function  CallUpload(d) {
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
            Message(data);
        },  
        error : function (data) {
            div_alert.removeClass( "alert-success" ).addClass( "alert-danger" );
            div_alert.html("<strong>Thông báo !</strong>"+data.message);
            div_alert.show();
        }
    });
}
function progress() {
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
// span error
var span_title = $("#err_title");
var span_content = $("#err_content");
var span_file =$("#err_file");
// alert for button
var div_alert=$("#status_alert");
//new option to validate
var da ="data-option";
// input data send
var input_title =$('input[name="title"]');
var input_content =$('#text_content');
var input_file =$('input[type="file"]');
var fileName='';
var file='';
span_title.hide();
$('#myProgress').hide();
function strip_tags(str) {
    str = str.toString();
    return str.replace(/<\/?[^>]+>/gi, '');
}
function valTitle(){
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
function valContent(){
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
    valTitle();
    });
input_content.change(function() {
    valContent();
    });
input_file.change(function(e){
    if($(this).val().length !=0){
          file = this.files[0];
          var tipe_file =file.type.slice(0,5);
          var reader = new FileReader();
          $('#myProgress').show();
          progress();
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
                        span_file.empty();
                        var size = parseInt('$max_size_media')/1000000;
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
    var validateErr =(tile_err =="hide" && content_err =="hide");
    if(validateErr){
        span_title.hide();
        span_content.hide();
        var d = new FormData(this);
        if(getCookie('infoUser') != null) {
            d.append('infoUser',getCookie('infoUser'));
            CallUpload(d);
        }
    }else {
        if(tile_err =="show"){
             valTitle();
        }else if(content_err =="show"){
             valContent();
        }
        div_alert.removeClass( "alert-success" ).addClass( "alert-danger" );
        div_alert.html("<strong>Thông báo !</strong> Bạn chưa nhập đủ thông tin.");
        div_alert.show();
     
    }
});
$("#btcancel").click(function() {
   $('#frmpost')[0].reset();
   div_alert.hide();
   span_title.attr(da,"show");
   span_content.attr(da,"show");
   span_file.attr(da,"show");
   span_title.hide();
   span_content.hide();
   $('#picPreview').css('background-image', 'url("")');
   $('#picPreview').hide();
   $('#myProgress').hide();
});

function Message(obj) {
        if(obj.success ==true){
            div_alert.removeClass( "alert-danger").addClass( "alert-success" );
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
$this->registerJs($script , \yii\web\View::POS_END);
?>
