// hàm lấy bình luận có phân trang
function getComment(action,objectId,status,page,tag)
{
    $(tag).html("đang tải dữ liệu");
    $.ajax({
        url         :   action+"?objectId="+objectId+"&status="+status+"&page="+page,
        data        :   {},
        type        :   'get',
        dataType    :   'html',
        success     :   function (html) {
            $(tag).html(html);
        }
    });
}

function changeStatus(action,commentId,isSeeStatus,isSeeContent)
{
    $.ajax({
        url: action,
        type: 'post',
        data: {'isSeeStatus': isSeeStatus,'isSeeContent':isSeeContent ,'commentId': commentId},
        dataType: 'json',
        success: function (data) {
            $.each(data,function (commentId,message) {
                $('#item-'+commentId).html(message);
            });
        }
    });
}

function changeContent(action, commentId, isSeeStatus, isSeeContent, buttonClick) {
    $.ajax({
        url     :   'check-edit',
        data    :   {'commentId':commentId,'isSeeContent':isSeeContent,'isSeeStatus':isSeeStatus},
        type    :   'post',
        success :   function (message) {
            if (message  !=  '')
            {
                $(buttonClick).parents('li').html(message);
            } else {
                var checkSession = setInterval(function(){
                    $.ajax({
                        url: '/cmtto/comment/check-session-comment',
                        type: 'POST',
                        data: {'commentId': commentId},
                        success: function(res){
                            var resp = JSON.parse(res);
                            if (typeof resp.message !== 'undefined')
                            {
                                alert(resp.message);
                                window.location.href    =   '/cmtto/comment/get-object-have-comment';
                            }
                        }
                    });
                }, 2000);
                $(buttonClick).hide();
                $(buttonClick).siblings('a').hide();
                var contentHtml  =   $(".comment-"+commentId).html().trim();
                var contentOld =   $(".comment-"+commentId).text().trim();
                var html    =   '';
                html       +=   '<form>';
                html       +=       '<textarea style="width:99%;height:80px;" id="content-comment-'+commentId+'">'+ contentOld +'</textarea>';
                html       +=       '<button type="button" class="btn btn-success" id="btn-agree-'+ commentId +'">Đồng ý</button>';
                html       +=       '<button type="button" class="btn btn-dark" id="btn-cancel-'+ commentId +'">Cancel</button>';
                html       +=   '</form>';
                $(".comment-"+commentId).html(html);
                $("button#btn-agree-"+commentId).click( function () {
                    $(buttonClick).show();
                    $(buttonClick).siblings('a').show();
                    var contentNew      =   $("#content-comment-"+commentId).val();
                    // kiểm tra nếu nội dung bị thay đổi thì gửi ajax để update content comment
                    // ngược lại thì trả về như ban đầu
                    if (contentNew !== contentOld)
                    {
                        $.ajax({
                            url         :   action,
                            data        :   {'commentId':commentId,'contentNew':contentNew},
                            type        :   'post',
                        }).always(function () {
                            $(".comment-"+commentId).html(contentNew);
                            clearInterval(checkSession);
                            resetTimeout(commentId);
                        });
                    } else
                    {
                        $(".comment-"+commentId).html(contentNew);
                        clearInterval(checkSession);
                        resetTimeout(commentId);
                    }
                });
                // nút hủy thay đổi nội dung bình luận
                $("button#btn-cancel-"+commentId).click(function () {
                    $(buttonClick).show();
                    $(buttonClick).siblings('a').show();
                    $(".comment-"+commentId).html(contentHtml);
                    clearInterval(checkSession);
                    resetTimeout(commentId);
                });
            }
        }
    });
}
function activeClass(tagList,tagCLick,tagActive) {
    $(tagList +" "+tagActive).removeClass('active');
    $(tagCLick).parents(tagActive).addClass('active');
}
function showButton(id) {
    $(id).show();
}

function ChangeMultipleComment(url,isSeeStatus)
{
    var data    =   [];
    $('.checkbox_check:checked').each(function(i){
        data[i] = {'id':$(this).val(),'isSeeContent':$(this).attr('data-content')};
    });
    console.log(data);
    $.ajax({
        url     :   url,
        data    :   {'data':data,'isSeeStatus':isSeeStatus},
        type    :   'post',
        dataType :  'json',
        success :   function (data) {
            $.each(data,function (commentId,message) {
                console.log(commentId);
                $('#item-'+commentId).html(message);
            });
        }
    });
    $('#checkAll').prop('checked', false);
    $('.group-button').css('display','none');
}

function resetTimeout(commentId) {
    $.ajax({
        url     :   'reset-timeout',
        data    :   {'commentId': commentId},
        type    :   'post'
    });
}

function kickOut(commentId){
    $.ajax({
        url     :   'getback-comment',
        data    :   {'commentId': commentId},
        type    :   'post'
    });
}