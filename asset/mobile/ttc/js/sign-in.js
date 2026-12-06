$( document ).ready(function() {
    var j = jQuery.noConflict();
    checkLogin();
    if(getCookie('wait_login'))
    {
        var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
            '  Loading...\n';
        $('#btn-login').html(button);
        $('#btn-login').attr("disabled", true);
    }
    if(getCookie('wait_rs'))
    {
        var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
            '  Loading...\n';
        $('#btn-Reset').html(button);
        $('#btn-Reset').attr("disabled", true);
        $('.warning-rs-email').text('Hãy kiểm tra lại email hoặc đợi sau 2 phút để tiếp tục');
        $('.warning-rs-email').show();
    }

    $('#clickmore').click(function() {
        var page = $('.list-cm-1').attr("data-pagecm");
        var pageNext = parseInt(page) + 1;
        var p ={"page":pageNext,"size":5,"infoUser":getCookie('infoUser')};
        $.ajax({
            type: 'POST',
            url: AppConfig.idDomainCM+'/api/get-comment-user',
            data: p,
            success: function (data) {
                r = JSON.parse(data);
                var add_html='';
                if (r.data.length != 0) {
                    if(r.data.length<5){
                        $('#clickmore').hide();
                    }
                    r.data.map((v,k)=>{
                        var time =parseInt((v.created_at) * 1000);
                        var d = new Date(time);
                        var ti = d.getHours() + ":" + d.getMinutes() + ' | ' + d.getDate() + "." + (d.getMonth() + 1) + "." + d.getFullYear();
                        add_html +=`<article class="art-cm" dnumber="`+time+`" dlike=" ` + v.like_number + `">
                                            <i class="icon icon-comment"></i>
                                             <p>` + v.content +`</p>
                                            <div class="tool-like">
                                                <span class="date" data-event-date="` + ti + `">` + ti + `</span>
                                                <span class="like"><i class="fa fa-heart-o" aria-hidden="true"></i>  ` + v.like_number + `</span>
                                                <span class="count">trả lời ` + v.child_count + `</span>
                                            </div>
                                            <h4><a href="` + v.object_url + `" title="` + v.object_title + `">` + v.object_title + `</a></h4>
                                        </article>`;
                    });
                }else {
                    $('#clickmore').hide();
                }
                $('.list-cm-1').attr("data-pagecm",pageNext);
                $('.list-cm-1').append(add_html);
            },
            error: function(data) {
                alert('Hệ Thống bình luận đang bảo trì vui lòng thử lại sau');
            }
        });

    });
    j('img#captcha-image').click(function(){
        j('img#captcha-image').yiiCaptcha('refresh');
    });
    j('a#refresh-captcha').click(function(){
        j('img#captcha-image').yiiCaptcha('refresh');
    });
    $("#btn-focus-login").on('click', function() {
        $('#tabGuest').modal('hide');
        $('#loginModal').modal('show');
    });
    $('#date_up').click(function() {
        Sort("dnumber");
    });

    $('#like_down').click(function() {
        Sort("dlike","order");
    });

    $('#like_up').click(function() {
        Sort("dlike");
    });
});

var ajaxAPI = function(t = '', p =''){
    var r = null;
    $.ajax({
        url: AppConfig.idDomain +'/' + t + '.html',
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
function ajax_mobileCm(p) {
    $.ajax({
        type: 'POST',
        url: AppConfig.idDomainCM+'/api/get-comment-user',
        data: p,
        success: function (data) {
            r = JSON.parse(data);
            Cm_user(r);
        },
        error: function(data) {
            alert('Hệ Thống bình luận đang bảo trì vui lòng thử lại sau');
        }
    });
}
function Rspass() {
    var e = $('#resetPassModal [data-inputname = "email"]').val();
    var email = {'email': e};
    var val_email = /[A-Z0-9._%+-]+@[A-Z0-9.-]+.[A-Z]{2,4}/igm;
    if ($.trim(e) == '') {
        $('.warning-rs-email').text('Vui lòng nhập Email');
        $('.warning-rs-email').show();
    } else if (!val_email.test(e)) {
        $('.warning-rs-email').text('Email không đúng định dạng');
        $('.warning-rs-email').show();
    } else{
        $('.warning').hide();
        var rs = ajaxAPI('forgot-password', email);
        console.log(rs);
        if (!rs.isEmpty){
            if (rs.success == true) {
                setCookie('wait_rs', 'Wait 2 min', 2);
                $('.warning-rs-email').text('Một email đã được gửi đến ' + e);
                $('.warning-rs-email').show();
                var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
                    '  Loading...\n';
                $('#btn-Reset').html(button);
                $('#btn-Reset').attr("disabled", true);
                window.location.reload();
            }else {
                $('.warning-rs-email').text('Không có tài khoản với email này');
                $('.warning-rs-email').show();
                var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
                    '  Loading...\n';
                $('#btn-Reset').html(button);
                $('#btn-Reset').attr("disabled", true);
            }
        }
    }
}
function login(id) {
    var e = $('#'+id+' [data-inputname = "email"]').val();
    var p = $('#'+id+' [data-inputname = "password"]').val();
    var pr = {'email': e, 'password': p};
    var val_email = /[A-Z0-9._%+-]+@[A-Z0-9.-]+.[A-Z]{2,4}/igm;
    var block = getCookie('wait_login');
    console.log(block);
    if ($.trim(e) =='') {
        $('.warning-login-email').text('Vui lòng nhập Email');
        $('.warning-login-email').show();
    }else if(!val_email.test(e)){
        $('.warning-login-email').text('Email không đúng định dạng');
        $('.warning-login-email').show();
    } else if($.trim(p) =='') {
        $('.warning-login-password').text('Chưa nhập Mật khẩu');
        $('.warning-login-password').show();
    } else if(pr.password.length <  6) {
        $('.warning-login-password').text('Mật khẩu ít nhất 6 ký tự ');
        $('.warning-login-password').show();
    }else if(validateReCaptcha() || $('.re-captcha-group').is(":hidden")) {
        if(block != ""){
            var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
                '  Loading...\n';
            $('#btn-login').html(button);
            $('#btn-login').attr("disabled", true);
        }else {
            var res = ajaxAPI('login', pr);
            $('.warning').hide();
            $('.re-captcha-group').hide();
            if (res.success === true) {
                if (res.data != null) {
                    // Set a cookie
                    setCookie('access_token', res.data.access_token);
                    // Read the cookie
                    var access_token = getCookie('access_token');
                    var pra = {'access_token': access_token};
                    // $('meta[name="csrf-token"]').attr('content', res.data._csrf);
                    var resa = ajaxAPI('login', pra);
                    if (resa.success === true) {
                        setCookie('infoUser', utoa(JSON.stringify({'id':resa.data.id, 'email': resa.data.email, 'name': resa.data.name, 'member_id': resa.data.id})));
                        window.location.reload();
                    }
                } else {
                    alert("Đăng Nhập Không thành công hãy thử lại sau ");
                    window.location.reload();
                }
            } else {
                if (res.number > 3 && res.number < 20) {
                    grecaptcha.reset();
                    $('.re-captcha-group').show();
                }
                if (res.number >= 20) {
                    setCookie('wait_login', 'Lock user 10 minutes', 10);
                    var email = CallAjax('lock', {'email':pr.email});
                    console.log(email);
                    var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
                        '  Loading...\n';
                    $('#btn-login').html(button);
                    $('#btn-login').attr("disabled", true);
                } else {
                    if (res.data != null) {
                        $.each(res.data, function (k, v) {
                            switch (v) {
                                case 'invalid_email':
                                    if (v == 'invalid_email') {
                                        $('.warning-login-email').text('Vui lòng nhập Email');
                                        $('.warning-login-email').show();
                                    } else {
                                        $('.warning-login-email').text('');
                                    }
                                    break;
                                case 'invalid_password':
                                    if (v == 'invalid_password') {
                                        $('.warning-login-password').text('Chưa nhập Pasword');
                                        $('.warning-login-password').show();
                                    } else {
                                        $('.warning-login-password').text('');
                                    }
                                    break;
                                case 'invalid_info':
                                    if (v == 'invalid_info') {
                                        $('.warning-login-password').text('Thông tin đăng nhập không đúng');
                                        $('.warning-login-password').show();
                                    } else {
                                        $('.warning-login-password').text('');
                                    }
                                    break;
                                case 'block':
                                    if (v == 'block') {
                                        $('.warning-login-password').text('Tài khoản đã bị khóa');
                                        $('.warning-login-password').show();
                                    } else {
                                        $('.warning-login-password').text('');
                                    }
                                    break;
                                case 'not_active':
                                    if (v == 'not_active') {
                                        $('.warning-login-password').text('Tài khoản chưa được kích hoạt');
                                        $('.warning-login-password').show();
                                    } else {
                                        $('.warning-login-password').text('');
                                    }
                                    break;
                                case 'errors_logged':
                                    if (v == 'errors_logged') {
                                        $('.warning-login-password').text('Bạn đã nhập Đăng Nhập sai quá 6 lần , vui lòng thử lại sau.');
                                        $('.warning-login-password').show();
                                    }
                                    break;
                                default:
                                    console.log('Đã có');
                                    break;
                            }
                        });
                    } else {
                        console.log('Đã có lỗi xảy ra. Vui lòng thử lại');
                    }
                }
            }
        }
    } else {
        $('.warning-login-recaptcha').text('Vui lòng check Captcha');
        $('.warning-login-recaptcha').show();
    }
}
function register(id){
    var e = $('#'+id+' [data-inputname = "email"]').val();
    var n = $('#'+id+' [data-inputname = "name"]').val();
    var p = $('#'+id+' [data-inputname = "password"]').val();
    var rp = $('#'+id+' [data-inputname = "repassword"]').val();
    var c = $('#'+id+' [data-inputname = "verifycode"]').val();
    var r = $('#'+id+' [data-inputname = "agree"]').prop('checked') ? true : false;
    var pr = {'email': e, 'fullname': n, 'password': p, 'rePassword': rp, 'verifyCode': c};
    var val_email = /[A-Z0-9._%+-]+@[A-Z0-9.-]+.[A-Z]{2,4}/igm;
    $('.warning').hide();
    if ($.trim(e) == '') {
        $('.warning-signup-email').text('Vui lòng nhập Email');
        $('.warning-signup-email').show();
    } else if (!val_email.test(e)) {
        $('.warning-signup-email').text('Email không đúng định dạng');
        $('.warning-signup-email').show();
    } else if ($.trim(n) == '') {
        $('.warning-signup-fullname').text('Chưa nhập Tên');
        $('.warning-signup-fullname').show();
    }else if ($.trim(n).length <6) {
        $('.warning-signup-fullname').text('Tên phải lớn hơn 6 ký tự');
        $('.warning-signup-fullname').show();
    }else if ($.trim(p) == '') {
        $('.warning-signup-password').text('Chưa nhập mật khẩu');
        $('.warning-signup-password').show();
    } else if (pr.password.length < 6) {
        $('.warning-signup-password').text('Mật khẩu ít nhất 6 ký tự ');
        $('.warning-signup-password').show();
    }else if ($.trim(rp) == '') {
        $('.warning-signup-rePassword').text('Chưa nhập mật khẩu Xác nhận');
        $('.warning-signup-rePassword').show();
    } else if ($.trim(c) == '') {
        $('.warning-signup-verifyCode').text('Chưa nhập Mã xác nhận');
        $('.warning-signup-verifyCode').show();
    } else if (r == false) {
        alert("Bạn chưa đồng ý với điều khoản.");
    }else {
        var res = ajaxAPI('sign-up', pr);
        console.log(res);
        if (res.success === true) {
            alert(res.message);
            window.location.reload();
        } else {
            refesh_capcha();
            if (!res.data.isEmpty) {
                $.each(res.data, function (k, v) {
                    switch (v) {
                        case 'invalid_email':
                            if (v == 'invalid_email') {
                                $('.warning-signup-email').html('Vui lòng nhập Email');
                                $('.warning-signup-email').show();
                            } else {
                                $('.warning-signup-email').text('');
                            }
                            break;
                        case 'duplicate_email':
                            if (v == 'duplicate_email') {
                                $('.warning-signup-email').text('Email đã được sử dụng');
                                $('.warning-signup-email').show();
                            } else {
                                $('.warning-signup-email').text('');
                            }
                            break;
                        case 'invalid_password':
                            if (v == 'invalid_password') {
                                $('.warning-signup-password').text('Vui lòng nhập Password');
                                $('.warning-signup-password').show();
                            } else {
                                $('.warning-signup-password').text('');
                            }
                            break;
                        case 'invalid_fullname':
                            if (v == 'invalid_fullname') {
                                $('.warning-signup-fullname').text('Vui lòng nhập Tên');
                                $('.warning-signup-fullname').show();
                            } else {
                                $('.warning-signup-fullname').text('');
                            }
                            break;
                        case 'invalid_rePassword':
                            if (v == 'invalid_rePassword') {
                                $('.warning-signup-rePassword').text('Password không trùng khớp');
                                $('.warning-signup-rePassword').show();
                            } else {
                                $('.warning-signup-rePassword').text('');
                            }
                            break;
                        case 'invalid_verifyCode':
                            if (v == 'invalid_verifyCode') {
                                $('.warning-signup-verifyCode').text('Mã xác nhận Không chính xác vui lòng nhập lại');
                                $('.warning-signup-verifyCode').show();
                            } else {
                                $('.warning-signup-verifyCode').text('');
                            }
                            break;
                        default:
                            break;
                    }
                });
            } else {
                console.log('Đã có lỗi xảy ra. Vui lòng thử lại');
            }
        }
    }
}
function refesh_capcha() {
    $('img#captcha-image').click();
}
function logout() {
    var ck = confirm("Bạn có muốn đăng xuất!");
    if (ck == true) {
        var r = ajaxAPI('logout');
        if (!r.isEmpty) {
            $('.link-login').html('<i class="fa fa-user" aria-hidden="true"></i> <span>' +
                '<a href="#login" data-toggle="modal" data-target="#registerModal" title="">Đăng ký</a> | ' +
                '<a href="#register" data-toggle="modal" data-target="#loginModal" title="">Đăng nhập</a></span>');
        }
         if(window.location.pathname=='/user'){
                window.location.replace('/');
            }else {
             window.location.reload();
         }
    }
}
function checkLogin() {
    var r = ajaxAPI('check-login');
    console.log(r)
    var html = '';
    if (r.data){
        if (r.success == true){
            html +=`<span class="logined">
                <a style="color:#e32;" href="/user"><img src="https://media.pixcove.com/N/8/8/Man-Gentleman-Silhouette-Gray-Free-Illustrations-F-0424.jpg" alt="">
                                `+r.data.name+`</a></span> 
                               <span ><a style="padding: 0.4rem 2px 0px 10px;font-weight: 500;" onclick="logout()"  href="javascript:void(0)"> Đăng xuất</a></span>
                            <a class="btn-send" href="#" data-toggle="modal" data-target="#modalUpload"><span class="icon"></span> Gửi bài</a>`;
            setCookie('infoUser', utoa(JSON.stringify({'id':r.data.id, 'email': r.data.email, 'name': r.data.name, 'member_id': r.data.id})));
            if(window.location.pathname =='/user') {
                Userdetail(r);
                Mobile_avatar(r);
                ajax_mobileCm({"page": 1, "size": 5, "infoUser": getCookie('infoUser')});
            }
        } else {
            html +=`<a href="#" class="login" data-toggle="modal" data-target="#loginModal">
                    <span class="icon"></span>
                    </span>Đăng nhập</a> |
                    <a href="#register" data-toggle="modal" data-target="#registerModal" class="signUp">Đăng kí</a>`;
            setCookie('infoUser','',-1);
            setCookie('access_token','',-1);
        }
    }
    $('.btn-send').show();
    $('.inner-login').html(html);
}
function Userdetail(r) {
    var gender =getGende(r);
    var phone = r.data.profile.phone ? r.data.profile.phone : '';
    var f='';
    if(phone == 'undefined')
    {
        f +='';
    }else{
        f +=phone;
    }
    var strhmtl=`<form id="frminfo" class="frm-update">
                    <div class="title-border pt-0">
                        <h2><a href="#" title="">Thông tin cá nhân</a>
                        </h2>
                    </div>
                    <div class="form-group">
                        <label>Họ và tên</label>
                        <div class="inner-form">
                            <input class="form-control" type="text" name="name" value="`+r.data.name+`" disabled>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <div class="inner-form">
                            <input class="form-control deactive" type="text" name="phone" value="`+f+`">
                        </div>
                         <span class="phone-error" style="color:red;display: none">Vui lòng chỉ nhập số</span>
                    </div>
                    <div class="form-group">
                        <label>Giới tính</label>
                        <div class="inner-form">
                            <select class="form-control deactive">
                                <option name="gender">`+gender+`</option>
                                <option>Nam</option>
                                <option>Nữ</option>
                                <option>Khác</option>
                            </select>
                        </div>
                    </div>
                    <span class="border-s"></span>
                    <div class="title-border">
                        <h2><a href="#" title="">Bảo mật</a>
                        </h2>
                    </div>
                    <div class="form-group">
                        <label>Email đăng nhập</label>
                        <div class="inner-form">
                            <input class="form-control" type="text" name="" value="`+r.data.email+`" readonly="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu</label>
                        <div class="inner-form">
                            <input class="form-control" type="password" name="" value="123456" disabled>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <button class="btn-cancel-1" onclick="btCanel()" type="button">Hủy bỏ</button>
                        </div>
                        <div class="col">
                            <button class="btn-send-1" onclick="uploadinfo()" type="button">Lưu thay đổi</button>
                        </div>
                    </div>
                </form>`;
    $('#info').html(strhmtl);
}
function Cm_user(r) {
    var cm_html='';
        if (r.data.length != 0) {
            if(r.data.length<5){
                $('#clickmore').hide();
            }
            r.data.map((v,k)=>{
                var time = parseInt((v.created_at) * 1000);
                var d = new Date(time);
                var ti = d.getHours() + ":" + d.getMinutes() + ' | ' + d.getDate() + "." + (d.getMonth() + 1) + "." + d.getFullYear();
                cm_html += `<article class="art-cm" dnumber="` + time + `" dlike=" ` + v.like_number + `">
                                            <i class="icon icon-comment"></i>
                                             <p> ` + v.content + `</p>
                                            <div class="tool-like">
                                                <span class="date" data-event-date="` + ti + `">` + ti + `</span>
                                                <span class="like"><i class="fa fa-heart-o" aria-hidden="true"></i>  ` + v.like_number + `</span>
                                                <span class="count">trả lời ` + v.child_count + `</span>
                                            </div>
                                        <h4><a href="` + v.object_url + `" title="` + v.object_title + `">` + v.object_title + `</a></h4>
                                        </article>`;

            });
        } else {
            cm_html += `<div class="alert alert-warning">
                            <strong>Thông báo!</strong> Bạn chưa có bình luận để hiển thị.
                        </div>`;
            $('#clickmore').hide();
        }
        $('#listcm').html(cm_html);
}
function Mobile_avatar(r) {
    var gender = getGende(r);
    var status = getStatus(r);
    var d = new Date(parseInt((r.data.profile.updated_at)*1000));
    var ti =d.getDate()  + "." + (d.getMonth()+1) + "." + d.getFullYear();
    var time ='';
    if(ti =='NaN.NaN.NaN')
    {
        time +=''
    }else{
        time +=ti;
    }
    var string =`<img class="user-img" src="https://media.pixcove.com/N/8/8/Man-Gentleman-Silhouette-Gray-Free-Illustrations-F-0424.jpg" alt="">
        <div class="info-user">
            <h4><a href="#nav-setu" title="">`+r.data.name+`</a></h4>
            <span>Tham gia: 26.02.2019</span>
            <span>Trạng thái: `+status+`</span>
            <span>Giới tính: `+gender+`</span>
        </div>`;
    $('#box').html(string);
}
function uploadinfo() {
    var n = $("input[type=text][name=name]").val();
    var p = $("input[type=text][name=phone]").val();
    var g = $('select').find('option:selected').val();
    var num = tonumber(g);
    if (p.length > 10) {
        alert('Số điện thoại gồm 10 số');
    } else {
        if ($.isNumeric(p)) {
            var da = {'name': n, 'phone': p, 'gender': num};
            var go = ajaxAPI('seting-profile', da);
            if (go.success === true) {
                alert(go.message);
                window.location.reload();
            } else {
                alert(go.message);
            }
            $('.phone-error').hide();
        } else {
            $('.phone-error').show();
        }
    }
}
function btCanel() {
    $('#frminfo')[0].reset();

}
function getGende(r) {
    var gender =r.data.profile.gender;
    var str_gender ='';
    if(gender ==1) {
        str_gender += 'Chưa xác định';
    }else if(gender==2) {
        str_gender += 'Nam';
    }else if(gender==3) {
        str_gender += 'Nữ';
    }else if(gender ==4){
        str_gender += 'Khác';
    }else{
        str_gender += 'Chưa xác định';
    }
    return str_gender;
}
function tonumber(g) {
    var num= '';
    if(g==='Chưa xác định'){
        num += 1;
    }else if(g==='Nam'){
        num += 2;
    }else if(g==='Nữ'){
        num += 3;
    }else if(g==='Khác'){
        num += 4;
    }else{
        num += g;
    }
    return num;
}
function getStatus(r) {
    var status = r.data.status;
    var str_status= '';
    if(status==2)
    {
        str_status += 'Đã kích hoạt';
    }
    return str_status;
}

function validateReCaptcha(){
    var get_captcha_response = grecaptcha.getResponse();
    if(get_captcha_response.length == 0)
    {
        // Captcha is not Passed
        $("#keycode").show();

        return false;
    }
    else
    {
        $("#keycode").hide();
        // Captcha is Passed
        return true;
    }
}

function setCookie(cname,cvalue,exminute) {
    var d = new Date();
    d.setTime(d.getTime() + (exminute*60*1000));
    var expires = "expires=" + d.toGMTString();
    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

function getCookie(cname) {
    var name = cname + "=";
    var decodedCookie = decodeURIComponent(document.cookie);
    var ca = decodedCookie.split(';');
    for(var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}
function Sort(attr,option="new"){
    var board = $('.list-cm-1');
    var boards =board.children('.art-cm').detach().get();
    boards.sort(function(a, b) {
        if(option=="order"){
            return  $(a).attr(attr) -  $(b).attr(attr);
        }else{
            return  $(b).attr(attr) -  $(a).attr(attr);
        }
    });
    board.append(boards);
}
$('#date_down').click(function() {
    Sort("dnumber","order");
});
function TimeAgo(ms) {

    var seconds = Math.floor((new Date() - parseInt(ms*1000)) / 1000);

    var interval = Math.floor(seconds / 31536000);

    if (interval >= 1) {
        return interval + " năm trước";
    }
    interval = Math.floor(seconds / 2592000);
    if (interval >= 1) {
        return interval + " tháng trước";
    }
    interval = Math.floor(seconds / 86400);
    if (interval >= 1) {
        return interval + " ngày trước";
    }
    interval = Math.floor(seconds / 3600);
    if (interval >= 1) {
        return interval + " giờ trước";
    }
    interval = Math.floor(seconds / 60);
    if (interval >= 1) {
        return interval + " phút trước";
    }
    return Math.floor(seconds) + " giây trước";
}
