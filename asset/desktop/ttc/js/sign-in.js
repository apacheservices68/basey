// ucs-2 string to base64 encoded ascii
function utoa(str) {
    return window.btoa(unescape(encodeURIComponent(str)));
}

$(document).ready(function() {
    var j = jQuery.noConflict();
    // checkLogin();
    if(getCookie('wait_login'))
    {
        var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
            '  Loading...\n';
        $('.btn-login').html(button);
        $('.btn-login').attr("disabled", true);
    }
    if(getCookie('wait_rs'))
    {
        var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
            '  Loading...\n';
        $('.btn-Reset').html(button);
        $('.btn-Reset').attr("disabled", true);
        $('.warning-rs-email').text('Hãy kiểm tra lại email hoặc đợi sau 2 phút để tiếp tục');
        $('.warning-rs-email').show();
    }

    j('#refresh-captcha').on('click', function(e){
        e.preventDefault();
        j('#captcha-image').yiiCaptcha('refresh');
    });
    $('#clickmore').click(function() {
        console.log(1);
        var page = $('.list-cm-1').attr("data-pagecm");
        var pageNext = parseInt(page) + 1;
        var p={"page": pageNext,"size": 5,"infoUser":getCookie('infoUser')};
        $.ajax({
            type: 'POST',
            url: AppConfig.idDomainCM +'/api/get-comment-user',
            data: p,
            success: function (data) {
                d = JSON.parse(data);
                var add_html = '';
                if (d.data.length != 0) {
                    if(d.data.length<5){
                        $('#clickmore').hide();
                    }
                    d.data.map((v,k)=>{
                        var time = parseInt((v.created_at) * 1000);
                        var d = new Date(time);
                        var ti = d.getHours() + ":" + d.getMinutes() + ' | ' + d.getDate() + "." + (d.getMonth() + 1) + "." + d.getFullYear();
                        add_html += `<article class="art-cm" dnumber="` + time + `" dlike=" ` + v.like_number + `">
                                            <i class="icon icon-comment"></i>
                                            <div class="tool-like">
                                                <span class="date" data-event-date="` + ti + `">` + ti + `</span>
                                                <span class="like"><i class="fa fa-heart-o" aria-hidden="true"></i>  ` + v.like_number + `</span>
                                                <span class="count">trả lời ` + v.child_count + `</span>
                                            </div>
                                            <p> ` + v.content + `</p>
                                            <h4><a href="` + v.object_url + `" title="` + v.object_title + `">` + v.object_title + `</a></h4>
                                        </article>`;
                    });
                } else {
                    $('#clickmore').hide();
                }
                $('.list-cm-1').attr("data-pagecm", pageNext);
                $('.list-cm-1').append(add_html);
            },
            error: function(data) {
                alert('Hệ Thống bình luận đang bảo trì vui lòng thử lại sau');
            }
        });

    });
    $('#date_down').click(function() {
        Sort("dnumber", "order");
    });

    $('#date_up').click(function() {
        Sort("dnumber");
    });

    $('#like_down').click(function() {
        Sort("dlike", "order");
    });

    $('#like_up').click(function() {
        Sort("dlike");
    });
    $('a.btn-send').click(function () {
      if(!getCookie('infoUser')){
          $("#loginModal").modal('show');
      }else {
          window.location.replace('/user?tabsend');
      }
    });
});
var CallAjax = function(t = '', p =''){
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
function CmAjax(p ='') {
    $.ajax({
        type: 'POST',
        url: AppConfig.idDomainCM +'/api/get-comment-user',
        data: p,
        success: function (data) {
            r = JSON.parse(data);
            loacmtuser(r);
        },
        error: function(data) {
            alert('Hệ Thống bình luận đang bảo trì vui lòng thử lại sau');
        }
    });
}
function login() {
    var e = $('#loginModal [data-inputname = "email"]').val();
    var p = $('#loginModal [data-inputname = "password"]').val();
    var pr = {'email': e, 'password': p};
    var block = getCookie('wait_login');
    console.log(block);
    if ($.trim(e) =='') {
        $('.warning-login-email').text('Vui lòng nhập Email');
        $('.warning-login-email').show();
    }else if(validate(e) === false){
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
            var res = CallAjax('login', pr);
            $('.warning').hide();
            $('.re-captcha-group').hide();
            if (res.success === true) {
                if (res.data != null) {
                    // Set a cookie
                    setCookie('access_token', res.data.access_token);
                    // Read the cookie
                    var access_token = getCookie('access_token');
                    var pra = {'access_token': access_token};
                    var resa = CallAjax('login', pra);
                    console.log(resa);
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

function Rspass() {
    var e = $('#resetPassModal [data-inputname = "email"]').val();
    var email = {'email': e};
    if ($.trim(e) == '') {
        $('.warning-rs-email').text('Vui lòng nhập Email');
        $('.warning-rs-email').show();
    } else if (validate(e) === false) {
        $('.warning-rs-email').text('Email không đúng định dạng');
        $('.warning-rs-email').show();
    } else{
        $('.warning').hide();
        var rs = CallAjax('forgot-password', email);
        console.log(rs);
        if (!rs.isEmpty){
            if (rs.success == true) {
                setCookie('wait_rs', 'Wait 2 min', 2);
                $('.warning-rs-email').text('Một email đã được gửi đến ' + e);
                $('.warning-rs-email').show();
                var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
                    '  Loading...\n';
                $('.btn-Reset').html(button);
                $('.btn-Reset').attr("disabled", true);
                window.location.reload();
            }else {
                $('.warning-rs-email').text('Không có tài khoản với email này');
                $('.warning-rs-email').show();
                var button = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>\n' +
                    '  Loading...\n';
                $('.btn-Reset').html(button);
                $('.btn-Reset').attr("disabled", true);
            }
        }
    }
}
function ChangePass() {
    var str = atob(getCookie('infoUser'));
    var obj=   $.parseJSON(str);
    var o = $('#newPassModal [data-inputname = "old_Password"]').val();
    var n = $('#newPassModal [data-inputname = "new_password"]').val();
    var rn = $('#newPassModal [data-inputname = "renew_Password"]').val();
    var pw = {'email':obj.email,'password': o,'new_password':n,'renew_Password':rn};
   if($.trim(o) =='') {
       $('.rs-oldpass').text('Chưa nhập mật khẩu cũ');
       $('.rs-oldpass').show();
   }else if($.trim(n)==''){
       $('.rs-newpass').text('Chưa nhập mật khẩu mới');
       $('.rs-newpass').show();
   }else if (pw.new_password.length < 6) {
        $('.rs-newpass').text('Mật khẩu ít nhất 6 ký tự ');
        $('.rs-newpass').show();
   }else if($.trim(rn) ==''){
       $('.rs-repass').text('Vui lòng nhập lại mật khẩu mới');
       $('.rs-repass').show();
   }else if (pw.renew_Password.length < 6) {
       $('.rs-repass').text('Mật khẩu ít nhất 6 ký tự ');
       $('.rs-repass').show();
   }else{
       $('.warning').hide();
       var ps = CallAjax('edit-password', pw);
       if (ps.success === true) {
           alert(ps.message);
           window.location.reload();
       }else{
           if (!ps.data.isEmpty) {
               $.each(ps.data, function (k, v) {
                   switch (v) {
                       case 'invalid_info':
                           if (v == 'invalid_info') {
                               $('.rs-oldpass').html('Mật khẩu cũ không chính xác');
                               $('.rs-oldpass').show();
                           } else {
                               $('.rs-oldpass').text('');
                           }
                           break;
                       case 'rePassword must be equal to "password".':
                           if (v == 'rePassword must be equal to "password".') {
                               $('.rs-repass').html('Mật khẩu mới không trùng khớp');
                               $('.rs-repass').show();
                           } else {
                               $('.rs-repass').text('');
                           }
                           break;
                       default:
                           break;
                   }
               });
           }else{
               console.log('Đã có lỗi xảy ra. Vui lòng thử lại');
           }
       }
  }
}

function validateEmail(email) {
    var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(email);
}

function validate(e) {
    if(validateEmail(e)) {
        return true;
    } else {
        return false;
    }
    return false;
}

function strip_tags(str) {
    str = str.toString();
    return str.replace(/<\/?[^>]+>/gi, '');
}

function register() {
    var e = $('#registerModal [data-inputname = "email"]').val();
    var n = $('#registerModal [data-inputname = "name"]').val();
    var p = $('#registerModal [data-inputname = "password"]').val();
    var rp = $('#registerModal [data-inputname = "repassword"]').val();
    var c = $('#registerModal [data-inputname = "verifycode"]').val();
    var r = $('#registerModal [data-inputname = "agree"]').prop('checked') ? true : false;
    var pr = {'email': e, 'fullname': n, 'password': p, 'rePassword': rp, 'verifyCode': c};
    $('.warning').hide();

    var textDiff = strip_tags(n);

    if ($.trim(e) == '') {
        $('.warning-signup-email').text('Vui lòng nhập Email');
        $('.warning-signup-email').show();
    } else if (validate(e) === false) {
        $('.warning-signup-email').text('Email không đúng định dạng');
        $('.warning-signup-email').show();
    } else if ($.trim(n) == '') {
        $('.warning-signup-fullname').text('Chưa nhập tên');
        $('.warning-signup-fullname').show();
    } else if ($.trim(n).length <6) {
        $('.warning-signup-fullname').text('Tên phải lớn hơn 6 ký tự');
        $('.warning-signup-fullname').show();
    } else if(n !== textDiff) {
        $('.warning-signup-fullname').text('Tên có chưa ký tự không phù hợp');
        $('.warning-signup-fullname').show();
    } else if ($.trim(p) == '') {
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
        var res = CallAjax('sign-up', pr);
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
    $('#captcha-image').click();
}
function logout() {
    var ck = confirm("Bạn có muốn đăng xuất!");
    if (ck == true) {
        var r = CallAjax('logout');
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
function activeTab() {
    var surl= window.location.search;
    $(".user-tab .nav-tabs .nav-item").attr("class","nav-item nav-link");
    if(surl =='?tabcm'){
        $("#nav-cm-tab").tab('show');
        $("#nav-cm-tab").attr("class", "nav-item nav-link active");
    }else if(surl =='?tabsend') {
        $("#nav-send-tab").tab('show');
        $("#nav-send-tab").attr("class", "nav-item nav-link active");
    }else if(surl == '?tabsetting'){
        $("#nav-setup-tab").tab('show');
        $("#nav-setup-tab").attr("class", "nav-item nav-link active");
    }else if(surl == '?tabAccept'){
        $("#nav-sent-tab").tab('show');
        $("#nav-sent-tab").attr("class", "nav-item nav-link active");
    }else {
        $("#nav-setup-tab").tab('show');
        $("#nav-setup-tab").attr("class", "nav-item nav-link active");
    }
}
function checkLogin() {
    var r = CallAjax('check-login');
    var html = '';
    if (r.data){
        if (r.success == true){
            html += '<div class="dropdown dropdown-user">\n' +
            '                    <a href="#" title="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight: bold;"><img class="img-login" src="https://media.pixcove.com/N/8/8/Man-Gentleman-Silhouette-Gray-Free-Illustrations-F-0424.jpg" alt="">'+r.data.name+'</a>\n' +
            '                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(-52px, 15px, 0px);">\n' +
            '                        <a class="dropdown-item"  href="/user?tabcm">Bình luận của bạn</a>\n' +
            '                        <a class="dropdown-item"  href="/user?tabAccept">Bài đã duyệt</a>\n' +
            '                        <a class="dropdown-item"  href="/user?tabsetting">Cài đặt tài khoản</a>\n' +
            '                        <a class="dropdown-item"  href="javascript:void(0)"><strong  onclick="logout()">Đăng xuất</strong></a>\n' +
            '                    </div>\n' +
            '                </div>';
            $('a.btn-send').show();
            setCookie('infoUser', utoa(JSON.stringify({'id':r.data.id, 'email': r.data.email, 'name': r.data.name, 'member_id': r.data.id})));
            if(window.location.pathname =='/user'){
                Html_avatar(r);
                HtmlInfo(r);
                CmAjax({page: 1, size: 5, infoUser: getCookie('infoUser')});
                activeTab();
            }
        } else {
            html += '<i class="fa fa-user" aria-hidden="true"></i> <span>' +
                '<a href="#login" data-toggle="modal" data-target="#registerModal" title="">Đăng ký</a> | ' +
                '<a href="#register" data-toggle="modal" data-target="#loginModal" title="">Đăng nhập</a>';
            setCookie('infoUser','',-1);
            setCookie('access_token','',-1);
            if(window.location.pathname =='/user'){
                $('#scrollToTwo').hide();
            }
        }
    }
    $('.link-login').html(html);
}
function loacmtuser(d) {
        var cm_html = '';
        if (d.data.length != 0) {
            if(d.data.length<5) {
                $('#clickmore').hide();
            }
            d.data.map((v, k) => {
                var time = parseInt((v.created_at) * 1000);
                var d = new Date(time);
                var ti = d.getHours() + ":" + d.getMinutes() + ' | ' + d.getDate() + "." + (d.getMonth() + 1) + "." + d.getFullYear();
                cm_html += `<article class="art-cm" dnumber="` + time + `" dlike=" ` + v.like_number + `">
                                            <i class="icon icon-comment"></i>
                                            <div class="tool-like">
                                                <span class="date" data-event-date="` + ti + `">` + ti + `</span>
                                                <span class="like"><i class="fa fa-heart-o" aria-hidden="true"></i>  ` + v.like_number + `</span>
                                                <span class="count">trả lời ` + v.child_count + `</span>
                                            </div>
                                            <p> ` + v.content + `</p>
                                            <h4><a href="` + v.object_url + `" title="` + v.object_title + `">` + v.object_title + `</a></h4>
                                        </article>`;
            });
        }else {
            cm_html += `<div class="alert alert-warning">
                            <strong>Thông báo!</strong> Bạn chưa có bình luận để hiển thị.
                        </div>`;

            $('#clickmore').hide();
        }
        $('.list-cm-1').html(cm_html);
}
function Html_avatar(r) {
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
    var string =`<div class="icon">
                            <div class="avatar-upload">
                                <div class="avatar-edit">
<!--                                    <input type="file" id="imageUpload" accept=".png, .jpg, .jpeg">-->
                                    <label for="imageUpload" title="thay avatar"></label>
                                </div>
                                <div class="avatar-preview">
                                    <div id="imagePreview" style="background-image: url(https://media.pixcove.com/N/8/8/Man-Gentleman-Silhouette-Gray-Free-Illustrations-F-0424.jpg);">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="info-user">
                            <h4><a href="#" title="">`+r.data.name+`</a></h4>
                            <span>Tham gia: `+time+`</span>
                            <span>Trạng thái: `+status+`</span>
                            <span>Giới tính: `+ gender +`</span>
                        </div>
                        <a class="btn-setup" href="#"></a>`;
    $('.user-top').html(string);
}
function HtmlInfo(r) {
    var gender =getGende(r);
    var phone = r.data.profile.phone ? r.data.profile.phone : '';
    var f='';
    if(phone == 'undefined')
    {
        f +='';
    }else{
        f +=phone;
    }
    var infohtml =`<div class="form-group">
                                <label>Họ và tên</label>
                                <div class="inner-form">
                                    <input class="form-control" type="text" name="name" value="`+r.data.name+`" disabled>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Số điện thoại</label>
                                <div class="inner-form">
                                    <input class="form-control deactive" type="text" placeholder="Hãy thêm số điện thoại của bạn vào đây" name="phone" value="`+f+`">
                                </div>
                                <span class="phone-error" style="color:red;display: none">Vui lòng chỉ nhập số</span>
                            </div>
                            <div class="form-group">
                                <label>Giới tính</label>
                                <div class="inner-form">
                                    <select  class="form-control deactive">
                                        <option name="gender">`+gender+`</option>
                                        <option value="2">Nam</option>
                                        <option value="3">Nữ</option>
                                        <option value="4">Khác</option>
                                    </select>
                                </div>
                            </div>
                            <span class="line-border-1"></span>
                            <h4 class="title-style">Bảo mật</h4>
                            <div class="form-group">
                                <label>Email đăng nhập</label>
                                <div class="inner-form">
                                    <input class="form-control" type="email"  name="email" value="`+r.data.email+`" disabled>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Mật khẩu</label>
                                <div class="inner-form">
                                    <input class="form-control" type="password" name="password" value="**********" disabled>
<!--                                    <a class="btn-change" data-toggle="modal"  data-target="#newPassModal" data-dismiss="modal" href="#">Thay đổi</a>-->
                                </div>
                            </div>
                    <div class="form-group text-right outer-btn-right">
                         <button class="btn-cancel" onclick="btCanel()" type="button">Hủy Bỏ</button>
                        <button class="btn-send"  onclick="uploadinfo()" type="button">Lưu thay đổi </button>
                    </div>`;
    $('#frm_info').html(infohtml);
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
            console.log(da);
            var go = CallAjax('seting-profile', da);
            console.log(go);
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
    $('#frm_info')[0].reset();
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
function Sort(attr, option = "new") {
    var board = $('.list-cm-1');
    var boards = board.children('.art-cm').detach().get();
    boards.sort(function(a, b) {
        if (option == "order") {
            return $(a).attr(attr) - $(b).attr(attr);
        } else {
            return $(b).attr(attr) - $(a).attr(attr);
        }
    });
    board.append(boards);
}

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
