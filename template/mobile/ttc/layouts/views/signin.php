<?php
/**
 * @author quocdaijr
 * @time 05/04/2019
 * @version 1.0
 */
use yii\helpers\Html;
?>
<!--Login-->
<?= Html::beginTag('div',['class'=>'modal nobg fade modal-login','id'=>'loginModal','tabindex'=>'-1','role'=>'dialog','style'=>['display'=>'none','aria-hidden'=>'true']])?>
    <?= Html::beginTag('div',['class'=>'modal-dialog','role'=>'document']) ?>
        <?= Html::beginTag('div',['class'=>'modal-content'])?>
        <?= Html::tag('span','',['class'=>'border-m'])?>
        <?= Html::beginTag('div',['class'=>'modal-body'])?>
       <?= Html::beginForm('', '', ['class' => 'frm-general'])?>
<?= Html::beginTag('div', ['class' => 'form-group'])?>
<?= Html::input( 'email', 'email', '', ['class' => 'form-control', 'placeholder' => 'Email', 'data-inputname' => 'email'])?>
<?= Html::tag('p', '', ['class' => 'warning warning-login-email', 'style' => ['display' => 'none']])?>
<?= Html::endTag('div')?>
<?= Html::beginTag('div', ['class' => 'form-group'])?>
<?= Html::input( 'password', 'password','', ['class' => 'form-control', 'placeholder' => 'Mật Khẩu', 'data-inputname' => 'password'])?>
<?= Html::tag('p', '', ['class' => 'warning warning-login-password', 'style' => ['display' => 'none']])?>
<?= Html::endTag('div')?>
<?= Html::beginTag('div', ['class' => 'form-group re-captcha-group', 'style' => ['display' => 'none']]) ?>
<?= \himiklab\yii2\recaptcha\ReCaptcha::widget([
    'name' => 'reCaptcha',
    'widgetOptions' => ['class' => 'col-sm-offset-3']
]); ?>
<?= Html::tag('p', '', ['class' => 'warning warning-login-recaptcha', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
        <?= Html::beginTag('div',['class'=>'form-group'])?>
        <?= Html::button(t('frontend', 'Đăng nhập'), ['class' => 'btn-login', 'onclick' => 'login("loginModal")'])?>
        <?= Html::endTag('div')?>
        <?= Html::beginTag('div',['class'=>'inner-frm'])?>
    <?= Html::a(t('frontend', 'Quên mật khẩu?'), '',
        [
            'class' => 'link-forgot',
            'data-toggle' => 'modal',
            'data-target' => '#resetPassModal',
            'data-dismiss' => 'modal'
        ]) ?>
        <?= Html::endTag('div')?>
        <?= Html::endForm() ?>
        <?= Html::tag('p', 'Hoặc đăng nhập bằng', ['class' => 'text-center']) ?>
        <?= Html::beginTag('div',['class'=>'outer-btn-social'])?>
        <?= Html::a(t('frontend', 'Facebook'),'#', ['class' => 'btn-facebook', 'title' => ''])?>
        <?= Html::a(t('frontend', 'Google'),'#', ['class' => 'btn-google', 'title' => ''])?>
        <?= Html::endTag('div')?>
        <?= Html::endTag('div')?>
        <?= Html::endTag('div')?>
        <?= Html::endTag('div')?>
        <?= Html::endTag('div')?>
<!--Reg-->
<?= Html::beginTag('div',['class'=>'modal nobg fade modal-login','id'=>'registerModal','tabindex'=>'-1','role'=>'dialog','style'=>['display'=>'none','aria-hidden'=>'true']])?>
<?= Html::beginTag('div',['class'=>'modal-dialog','role'=>'document']) ?>
<?= Html::beginTag('div',['class'=>'modal-content'])?>
<?= Html::tag('span','',['class'=>'border-m'])?>
<?= Html::beginTag('div',['class'=>'modal-body'])?>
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
    <?= Html::button(t('frontend', 'Đăng ký'), ['class' => 'btn-login','id'=>'btn-login', 'onclick' => 'register("registerModal")'])?>
    <?= Html::endTag('div') ?>
    <?= Html::endForm() ?>
    <?= Html::tag('p', 'Hoặc đăng nhập bằng', ['class' => 'text-center']) ?>
    <?= Html::beginTag('div',['class'=>'outer-btn-social'])?>
    <?= Html::a(t('frontend', 'Facebook'),'#', ['class' => 'btn-facebook', 'title' => ''])?>
    <?= Html::a(t('frontend', 'Google'),'#', ['class' => 'btn-google', 'title' => ''])?>
    <?= Html::endTag('div')?>
    <?= Html::endTag('div')?>
    <?= Html::endTag('div')?>
    <?= Html::endTag('div')?>
    <?= Html::endTag('div')?>
<!--Rs pass-->
<?= Html::beginTag('div',['class'=>'modal nobg fade modal-login','id'=>'resetPassModal','tabindex'=>'-1','role'=>'dialog','style'=>['display'=>'none','aria-hidden'=>'true']])?>
<?= Html::beginTag('div',['class'=>'modal-dialog','role'=>'document']) ?>
<?= Html::beginTag('div',['class'=>'modal-content'])?>
<?= Html::tag('span','',['class'=>'border-m'])?>
<?= Html::beginTag('div',['class'=>'modal-body'])?>
<?= Html::beginForm('', '', ['class' => 'frm-general'])?>
<?= Html::tag('h4', 'Quên mật khẩu', ['class' => 'title-modal']) ?>
<?= Html::beginForm('', '', ['class' => 'frm-general']) ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::tag('label', 'Email') ?>
<?= Html::input('email', 'email', '', [
    'class' => 'form-control',
    'placehoder' => 'Vui lòng nhập email để lấy mật khẩu mới',
    'data-inputname' => 'email'
]) ?>
<?= Html::tag('p', '', ['class' => 'warning warning-rs-email', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div')?>
<?= Html::endForm() ?>
<?= Html::beginTag('div',['class'=>'form-group'])?>
<?= Html::button(t('frontend', 'Gửi'), ['class' => 'btn-login','id'=>'btn-Reset', 'onclick' => 'Rspass()'])?>
<?= Html::endTag('div')?>
<?= Html::endTag('div')?>
<?= Html::endTag('div')?>
<?= Html::endTag('div')?>
<?= Html::endTag('div')?>

<?php echo $this->render('popup')?>

    <style>
        .warning{
            color:red;
        }
        .re-captcha-group{
            margin: auto;
            width: 50%;
            padding: 10px;
        }
    </style>
<?php
$domain = detectDomain();

$idDomain = env('APP_IDDOMAIN') ? env('APP_IDDOMAIN') : "$domain";
$idDomainCM = env('APP_IDDOMAIN_CM') ? env('APP_IDDOMAIN_CM') : "$domain";
$js = <<<JS
$("#btn-focus-login").on('click', function() {
    $('#tabGuest').modal('hide');
    $('#loginModal').modal('show');  
});

var AppConfig = {
    domain: '$domain',
    idDomain: "$idDomain",
    idDomainCM: "$idDomainCM" 
};

JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>