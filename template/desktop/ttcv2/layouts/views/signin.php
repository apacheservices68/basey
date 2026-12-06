<?php
/**
 * @author QUOCHOI
 */
use yii\helpers\Html;
?>
    <!--lOGIN -->
<?= Html::beginTag('div',
    ['class' => 'modal fade modal-login', 'id' => 'loginModal', 'tabindex' => '-1', 'role' => 'dialog']); ?>
<?= Html::beginTag('div', ['class' => 'modal-dialog', 'role' => 'document']); ?>
<?= Html::beginTag('div', ['class' => 'modal-content']); ?>
<?= Html::beginTag('button',
    ['type' => 'button', 'class' => 'close', 'data-dismiss' => 'modal', 'aria-label' => 'Close']) ?>
<?= Html::tag('span', '&times;', ['aria-hidden' => 'true']) ?>
<?= Html::endTag('button') ?>
    <!--      Title      -->
<?= Html::beginTag('div', ['class' => 'modal-body']) ?>
<?= Html::tag('h4', 'Đăng nhập', ['class' => 'title-modal']) ?>
    <!--      Tab     -->
<?= Html::beginTag('div', ['class' => 'tab-content', 'id' => 'myTabContent']) ?>
<?= Html::beginTag('div', [
    'class' => 'tab-pane fade show active',
    'id' => 'tabLogin',
    'role' => 'tabpanel',
    'aria-labelledby' => 'login-tab'
]) ?>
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
<?= Html::tag('label', 'Email') ?>
<?= Html::input('email', 'email', '', ['class' => 'form-control', 'data-inputname' => 'email']) ?>
<?= Html::tag('p', '', ['class' => 'warning warning-login-email', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::tag('label', 'Mật Khẩu') ?>
<?= Html::input('password', 'password', '', ['class' => 'form-control', 'data-inputname' => 'password']) ?>
<?= Html::tag('p', '', ['class' => 'warning warning-login-password', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::checkbox('rememberMe', '', ['label' => 'Nhớ đăng nhập', 'data-inputname' => 'rememberme']) ?>
<?= Html::beginTag('div', ['class' => 'form-group re-captcha-group', 'style' => ['display' => 'none']]) ?>
<?= \himiklab\yii2\recaptcha\ReCaptcha::widget([
    'name' => 'reCaptcha',
    'widgetOptions' => ['class' => 'col-sm-offset-3']
]); ?>
<?= Html::endTag('div') ?>
<?= Html::tag('p', '', ['class' => 'warning warning-login-recaptcha', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::button(t('frontend', 'Đăng nhập'), ['class' => 'btn-click btn-login', 'onclick' => 'login()']) ?>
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
<?= Html::beginTag('div', ['class' => 'outer-btn-social']) ?>
<?= Html::beginTag('div', ['class' => 'col']) ?>
<?= Html::a(Html::tag('i', '', ['class' => 'fa fa-facebook', 'aria-hidden' => 'true']) . ' Facebook', '#',
    ['class' => 'btn-facebook', 'title' => '']) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'col']) ?>
<?= Html::a(Html::tag('i', '', ['class' => 'fa fa-google', 'aria-hidden' => 'true']) . ' Google', '#',
    ['class' => 'btn-google', 'title' => '']) ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'text-left']) ?>
<?= Html::a(
    Html::tag('i', 'Chưa có tài khoản? ' . Html::tag('strong', ' Đăng ký ngay')), '#',
    [
        'class' => 'link-register',
        'data-toggle' => 'modal',
        'data-target' => '#registerModal',
        'data-dismiss' => 'modal'
    ]) ?>
<?= Html::endTag('div') ?>
<?= Html::endForm() ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>

    <!--REG-->
<?= Html::beginTag('div',
    ['class' => 'modal fade modal-login', 'id' => 'registerModal', 'tabindex' => '-1', 'role' => 'dialog']); ?>
<?= Html::beginTag('div', ['class' => 'modal-dialog', 'role' => 'document']); ?>
<?= Html::beginTag('div', ['class' => 'modal-content']); ?>
<?= Html::beginTag('button',
    ['type' => 'button', 'class' => 'close', 'data-dismiss' => 'modal', 'aria-label' => 'Close']) ?>
<?= Html::tag('span', '&times;', ['aria-hidden' => 'true']) ?>
<?= Html::endTag('button') ?>
<?= Html::beginTag('div', ['class' => 'modal-body']) ?>
<?= Html::tag('h4', 'Đăng ký', ['class' => 'title-modal']) ?>
<?= Html::beginForm(
    '',
    '',
    [
        'id' => 'register-form',
        'class' => 'frm-general'
    ]
);
?>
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
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::tag('label', Html::checkbox('checkbox',
        '',['data-inputname' => 'agree']) . 'Khi bấm "Đăng ký" đồng thời bạn đã đồng ý với <a href="#"><strong>điều khoản</strong></a> của tòa soạn') ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'inner-frm']) ?>
<?= Html::button(t('frontend', 'Đăng ký'), ['class' => 'btn-click btn-reg', 'onclick' => 'register()']) ?>
<?= Html::tag('p', '<br>Hoặc đăng ký bằng', ['class' => 'text-center']) ?>
<?= Html::endTag('div') ?>
<?= Html::endForm() ?>
<?= Html::beginTag('div', ['class' => 'outer-btn-social']) ?>
<?= Html::beginTag('div', ['class' => 'col']) ?>
<?= Html::a(Html::tag('i', '', ['class' => 'fa fa-facebook', 'aria-hidden' => 'true']) . ' Facebook', '#',
    ['class' => 'btn-facebook', 'title' => '']) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'col']) ?>
<?= Html::a(Html::tag('i', '', ['class' => 'fa fa-google', 'aria-hidden' => 'true']) . ' Google', '#',
    ['class' => 'btn-google', 'title' => '']) ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'text-left']) ?>
<?= Html::a(
    Html::tag('i', 'Đã có tài khoản? ' . Html::tag('strong', ' Đăng Nhập')), '#',
    [
        'class' => 'link-register',
        'data-toggle' => 'modal',
        'data-target' => '#loginModal',
        'data-dismiss' => 'modal'
    ]) ?>
<?= Html::endTag('div') ?>
<?= Html::endForm() ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>

    <!--RS-->
<?= Html::beginTag('div',
    ['class' => 'modal fade modal-login', 'id' => 'resetPassModal', 'tabindex' => '-1', 'role' => 'dialog']); ?>
<?= Html::beginTag('div', ['class' => 'modal-dialog', 'role' => 'document']); ?>
<?= Html::beginTag('div', ['class' => 'modal-content']); ?>
<?= Html::beginTag('button',
    ['type' => 'button', 'class' => 'close', 'data-dismiss' => 'modal', 'aria-label' => 'Close']) ?>
<?= Html::tag('span', '&times;', ['aria-hidden' => 'true']) ?>
<?= Html::endTag('button') ?>
<?= Html::beginTag('div', ['class' => 'modal-body']) ?>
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
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::button(t('frontend', 'Gửi'), ['class' => 'btn-click btn-Reset', 'onclick' => 'Rspass()']) ?>
<?= Html::endTag('div') ?>
<?= Html::endForm() ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>

<!--//SETNEW PASS-->
<?= Html::beginTag('div',
    ['class' => 'modal fade modal-login show', 'id' => 'newPassModal', 'tabindex' => '-1', 'role' => 'dialog']); ?>
<?= Html::beginTag('div', ['class' => 'modal-dialog', 'role' => 'document']); ?>
<?= Html::beginTag('div', ['class' => 'modal-content']); ?>
<?= Html::beginTag('button',
    ['type' => 'button', 'class' => 'close', 'data-dismiss' => 'modal', 'aria-label' => 'Close']) ?>
<?= Html::tag('span', '&times;', ['aria-hidden' => 'true']) ?>
<?= Html::endTag('button') ?>
<?= Html::beginTag('div', ['class' => 'modal-body']) ?>
<?= Html::tag('h4', 'Thay đổi mật khẩu', ['class' => 'title-modal']) ?>
<?= Html::beginForm('', '', ['class' => 'frm-general']) ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::tag('label', 'Mật khẩu cũ') ?>
<?= Html::input('password', 'old_Password', '', [
    'class' => 'form-control',
    'data-inputname' => 'old_Password'
]) ?>
<?= Html::tag('p', '', ['class' => 'warning rs-oldpass', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::tag('label', 'Mật khẩu mới') ?>
<?= Html::input('password', 'new_password', '', [
    'class' => 'form-control',
    'data-inputname' => 'new_password'
]) ?>
<?= Html::tag('p', '', ['class' => 'warning rs-newpass', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::tag('label', 'Nhập lại mật khẩu mới') ?>
<?= Html::input('password', 'renew_Password', '', [
    'class' => 'form-control',
    'data-inputname' => 'renew_Password'
]) ?>
<?= Html::tag('p', '', ['class' => 'warning rs-repass', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::button(t('frontend', 'Đồng ý'), ['class' => 'btn-click bt-OK', 'onclick' => 'ChangePass()']) ?>
<?= Html::endTag('div') ?>
<?= Html::endForm() ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>

<!--POPUP COMMENT-->
<?= Html::beginTag('div',
    ['class' => 'modal fade modal-login', 'id' => 'popup-newcm', 'tabindex' => '-1', 'role' => 'dialog','aria-labelledby'=>'myModalLabel']); ?>
<?= Html::beginTag('div', ['class' => 'modal-dialog', 'role' => 'document']); ?>
<?= Html::beginTag('div', ['class' => 'modal-content']); ?>
<?= Html::beginTag('div', ['class' => 'modal-header']); ?>
<?= Html::beginTag('button',
    ['type' => 'button', 'class' => 'close', 'data-dismiss' => 'modal', 'aria-label' => 'Close']) ?>
<?= Html::tag('span', 'x', ['aria-hidden' => 'true']) ?>
<?= Html::endTag('button') ?>
<?= Html::beginTag('div', ['class' => 'modal-body']) ?>
<?= Html::tag('h4', 'Tin bài: ', ['class' => 'title-modal']) ?>
<?= Html::beginForm('', '', ['class' => 'frm-general']) ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::tag('label', 'Email') ?>
<?= Html::input('email', 'email', '', [
    'class' => 'form-control',
    'placehoder' => 'Vui lòng nhập email để lấy mật khẩu mới',
    'data-inputname' => 'email'
]) ?>
<?= Html::tag('p', '', ['class' => 'warning warning-rs-email', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::tag('label', 'Họ vs tên :') ?>
<?= Html::input('text', 'name', '', [
    'class' => 'form-control',
    'placehoder' => 'Vui lòng nhập Họ vs tên',
    'data-inputname' => 'name'
]) ?>
<?= Html::tag('p', '', ['class' => 'warning warning-rs-email', 'style' => ['display' => 'none']]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'form-group']) ?>
<?= Html::button(t('frontend', 'Gửi'), ['class' => 'btn-click Send-Cm', 'onclick' => 'SendCm()']) ?>
<?= Html::endTag('div') ?>
<?= Html::endForm() ?>
<?= Html::beginTag('div', ['class' => 'text-left']) ?>
<?= Html::a(
    Html::tag('i', 'Đã có tài khoản? ' . Html::tag('strong', ' Đăng Nhập')), '#',
    [
        'class' => 'link-register',
        'data-toggle' => 'modal',
        'data-target' => '#loginModal',
        'data-dismiss' => 'modal'
    ]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'text-left']) ?>
<?= Html::a(
    Html::tag('i', 'Chưa có tài khoản? ' . Html::tag('strong', ' Đăng ký ngay')), '#',
    [
        'class' => 'link-register',
        'data-toggle' => 'modal',
        'data-target' => '#registerModal',
        'data-dismiss' => 'modal'
    ]) ?>
<?= Html::endTag('div') ?>
<?= Html::beginTag('div', ['class' => 'text-left']) ?>
<?= Html::a(
    Html::tag('i', 'Old Pass' . Html::tag('strong', ' Change Password Now')), '#',
    [
        'class' => 'link-register',
        'data-toggle' => 'modal',
        'data-target' => '#newPassModal',
        'data-dismiss' => 'modal'
    ]) ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>
<?= Html::endTag('div') ?>

<style>
    .warning{
        color:red;
    }
    .re-captcha-group{
        margin: auto;
        width: 50%;
        padding: 10px;
    }
    .btn-click {
        height: 32px;
        line-height: 32px;
        width: 100%;
        text-align: center;
        color: #fff;
        background: #6c757e;
        cursor: pointer;
        border: none;
    }

</style>
