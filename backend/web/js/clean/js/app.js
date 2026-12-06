$(function() {
    "use strict";

    //Make the dashboard widgets sortable Using jquery UI
    // $(".connectedSortable").sortable({
    //     placeholder: "sort-highlight",
    //     connectWith: ".connectedSortable",
    //     handle: ".box-header, .nav-tabs",
    //     forcePlaceholderSize: true,
    //     zIndex: 999999
    // }).disableSelection();
    $(".connectedSortable .box-header, .connectedSortable .nav-tabs-custom").css("cursor", "move");
})

function checkIsOnSortPage(term_id)
{
    if (typeof term_id != 'undefined') {
        console.log('CheckIsOnSortPage with term_id: ' + term_id);
        $.ajax({
            url: '/sort-page/check-is-on-sort-page',
            type: 'GET',
            data: {id: term_id},
            success: function (res) {
                var json = JSON.parse(res);
                if (json.success) {
                    if (json.data != '') {
                        if (json.data.timeLeft == 0) json.data.timeLeft = 'gần 1';
                        $('#statusText').html('<p class="text-primary"><strong>' + json.data.userName + '</strong> đang cài bài ở mục này! Bạn còn phải chờ ' + json.data.timeLeft + ' phút nữa! <a href="javascript:void(0);"  id="forceUserEditing" class="btn btn-warning">Kích ra</a></p>');
                        $('#forceUserEditing').click(function(){
                            forceUserEditingPage(term_id, json.data.userName, true);
                            window.history.replaceState({}, '', location.pathname + '?id=' + term_id);
                            location.reload();
                        });
                    } else {
                        $('#statusText').html('<p class="text-primary">Bạn có thể cài bài ở mục này!   <a href="javascript:void(0)" id="forceUserEditing" class="btn btn-success">Cài ngay</a></p>');
                        $('#forceUserEditing').click(function(){
                            forceUserEditingPage(term_id);
                            window.history.replaceState({}, '', location.pathname + '?id=' + term_id);
                            location.reload();
                        });
                    }
                }
            }
        });
    }
}

function forceUserEditingPage(term_id, username, force)
{
    if (typeof term_id !== 'undefined') {
        console.log('ForceUserEditing!');
        var data = {id: term_id};
        if (typeof username !== 'undefined') data.username = username;
        if (typeof force !== 'undefined') data.force = true;
        $.ajax({
            url: "/sort-page/force-user",
            type: "POST",
            data: data,
            success: function(res) {
                console.log(res)
            }
        });
    }
}