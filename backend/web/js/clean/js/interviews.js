String.prototype.trimStart = function (c) {
    if (this.length == 0)
        return this;
    c = c ? c : ' ';
    var i = 0;
    for (; this.charAt(i) == c && i < this.length; i++);
    return this.substring(i);
};

String.prototype.trimEnd = function (c) {
    c = c ? c : ' ';
    var i = this.length - 1;
    for (; i >= 0 && this.charAt(i) == c; i--);
    return this.substring(0, i + 1);
};

String.prototype.trim = function (c) {
    return this.trimStart(c).trimEnd(c);
};

var typeLayout = $('#hdItvType').val();
var interViewId = $('#hdItvId').val();

//if ($('#elmtCheckDisableContent > div').length > 0) {
//    var objVideoMoi = $('#elmtCheckDisableContent').html().replace("&amp;", "&");
//    var srcVideoMoi = $('#elmtCheckDisableContent').find('div').attr("src").replace("&amp;", "&");
//    objVideoMoi = objVideoMoi.replace("div", "iframe").replace("/div", "/iframe");

//    var admparam = "0;0;0;0";
//    try {
//        admparam = admParamTvc(0);
//    } catch (e) {
//        console.log("Loi video moi:" + e);
//    }

//    srcVideoMoi = srcVideoMoi + "&_admParamTvc=" + admparam;

//    var $objVideoMoi = $(objVideoMoi);
//    $objVideoMoi.attr("src", srcVideoMoi);

//    $('#elmtCheckDisableContent').html($objVideoMoi);
//}

//var disableLiveTv = (function () {
//    var isLoading = false;
//    var staticdata;
//    function checkTime(newsId) {
//        if (isLoading) return;
//        isLoading = true;
//        $.ajax({
//            url:  appSettings.ajaxDomain+"/handlers/checkdisablelivetv.ashx",
//            data: { newsId: newsId, type: 9, width: 660, height:360},
//            dataType: 'json',
//            error : function() {
//                dataBind({"Disable" : true, Title:"Title", Content: ""});
//                isLoading = false;
//            },
//            success : function(data) {

//                dataBind(data);

//                isLoading = false;


//            }
//        });
//    }

//    var stickable = false;
//    if ($("#top-liveflash-container") && $("#top-liveflash-container").length > 0) {
//        var wrapper = $("#sticky-wrapper");

//        var recentTop = 0;
//        var isScrollDown = false;

//        var stickVideo = function () {
//            if (!stickable)
//            {
//                if (wrapper.hasClass('sticky-layout')) {
//                    wrapper.removeClass('sticky-layout');
//                }
//                return;
//            }

//            var top = $(this).scrollTop();
//            isScrollDown = top > recentTop;
//            recentTop = top;

//            if (isScrollDown) {
//                if (top >= $("#top-liveflash-container").offset().top) {
//                    if (!wrapper.hasClass('sticky-layout')) {
//                        wrapper.addClass('sticky-layout');
//                    }


//                } else if (wrapper.hasClass('sticky-layout')) {
//                    wrapper.removeClass('sticky-layout');
//                }
//            } else {
//                if (top <= $("#top-liveflash-container").offset().top && wrapper.hasClass('sticky-layout')) {
//                    wrapper.removeClass('sticky-layout');
//                }
//            }
//        };

//        $(window).scroll(stickVideo);

//        if (isiPad()) {
//            if ($("#top-liveflash-container") && $("#top-liveflash-container").length > 0) {
//                document.addEventListener("touchmove", stickVideo, false);

//                stickable = $(window).width() < $(window).height();

//                document.addEventListener("orientationchange", function() { stickable = $(window).width() < $(window).height(); }, false);

//            }
//        }

//    }

//    var oldContent;

//    function dataBind(data) {
//        if (!data.Disable) {
//            if (typeof staticdata == "undefined" || data.Content != staticdata.Content || staticdata.Disable){
//                $("#elmtCheckDisableContent").html(data.Content);
//                stickable = true;
//            }

//        } else {
//            if($("#elmtCheckDisableContent").html() != oldContent){
//                $("#elmtCheckDisableContent").html(oldContent);
//                stickable = false;
//            }
//        }
//        staticdata = data;
//    }
//    return {
//        init: function(newsId) {
//            oldContent = $("#elmtCheckDisableContent").html();
//            checkTime(newsId);
//            var checkTimeInterval = setInterval(function () { checkTime(newsId); },30000);
//        }
//    };
//})(jQuery);

//$(".list-guest li:odd").addClass("odd");
var countDownInterval = null;
function toggleCountDown(interval) {
    if (countDownInterval == null)
    {
        countDownInterval = setInterval(function () {

            var s = parseInt($(".live-countdown .time").text());
            $(".live-countdown .time").text(s > 0 ? s - 1 : interval / 1000);
        }, 1000);
    }
}
var interviewPost = function () {
    var actionType = {
        getAll : 1,
        getLast: 2,
        getMore: 3,

    };

    var channelFilter = [];

    var arrStatus = {
        chuaDienRa : 1,
        dangDienra : 2,
        daKetThuc : 3
    };

    var consts = {
        channel: {
            name: "ChannelName"

        },
        qna: {
            id: "Id",
            type: "Type",
            fullName: "FullName",
            content: "Content",
            date: "DistributedDate",
            sex: "Sex",
            address: "Address",
            priority: "Priority",
            answer: "Answer",
            channelId: "ChannelId",
            channelName: "ChannelName",
            channelAvatar: "ChannelAvatar",
            channelDescrition: "ChannelDescrition",
            distributedDate : "DistributedDate",
            lastModifiedDate : "LastModifiedDate"
        },
        qnaType: {
            normalPost: 0,
            dynamicContent: 1
        }
    };
    var interviewId = 0;
    var interviewStatus = arrStatus.chuaDienRa;
    var interViewActived = 0;
    var loadingStatus = {
        isLoadingAll: false,
        isLoadingNew: false,
        isLoadingMore: false
    };


    var maxDate;
    var maxPriority;
    var staticHtml = [];

    var isTurnedAround = false;
    var interviewPostInterval;


    function turnAround() {
        if (isTurnedAround === false) {
            $('#interview-content-place').html(staticHtml.join(''));
        } else {
            var temp = staticHtml.slice();
            $('#interview-content-place').html(temp.reverse().join(''));
        }
        isTurnedAround = !isTurnedAround;
        updateFilter();
    }

    function loadAll(callback) {
        if (loadingStatus.isLoadingAll === true) return;
        loadingStatus.isLoadingAll = true;
        $.ajax({
            url: appSettings.ajaxDomain+ "/Handlers/Interview/GetQuestion.ashx",
            xhrFields : {withCredentials: true},
            data: { interviewId: interviewId, action:"getall2"},
            dataType: "JSON",
            success: function (data) {
                var interViewInfo = data.InterViewInfo;
                if (interViewInfo != null) {
                    interViewActived = interViewInfo.IsActived ? 1 : 0;
                    interviewStatus = interViewInfo.Status;
                }
                var response = data.Questions;
                var cb = $.extend({
                    finallyCallback : undefined,
                    hasDataCallback : undefined,
                    noDataCallback : undefined,
                },callback);
                if (response && response.length > 0) {
                    displayNewPost(response, {
                        hasDataCallback: cb.hasDataCallback,
                        noDataCallback: cb.noDataCallback
                    });
                }

                loadingStatus.isLoadingAll = false;
                execCallback(cb.finallyCallback);
            }
        });
    }

    function loadNewPost(callback) {
        if (loadingStatus.isLoadingNew === true) return;
        loadingStatus.isLoadingNew = true;
        $.ajax({
            url: appSettings.ajaxDomain+ "/Handlers/Interview/GetQuestion.ashx",
            xhrFields : {withCredentials: true},
            data: { interviewId: interviewId, date: maxDate, action:"getnew2"},
            dataType: "JSON",
            error:  function() {
                loadingStatus.isLoadingNew = false;
            },
            success: function (data) {
                var cb = $.extend({
                    finallyCallback : undefined,
                    hasDataCallback : undefined,
                    noDataCallback : undefined,
                }, callback);

                var allId = data.AllId;
                //remove những item đã gỡ
                if (allId && allId.length > 0) {
                    $(".interview-item").each(function() {
                        var itemid = parseInt($(this).attr("item-id"));
                        //console.log(itemid, allId);
                        if ($.inArray(itemid, allId) ==-1) {
                            $(this).remove();
                        }
                    });
                }

                var response = data.Questions;
                if (response && response.length > 0)
                {
                    displayNewPost(response, {
                        hasDataCallback : cb.hasDataCallback,
                        noDataCallback : cb.noDataCallback
                    });

                }

                execCallback(cb.finallyCallback);
                loadingStatus.isLoadingNew = false;
            }
        });
    }

    function displayNewPost(data, callback) {

        var cb = $.extend({
            finallyCallback : undefined,
            hasDataCallback : undefined,
            noDataCallback : undefined,
        },callback);
        if (data != null && data.length >0) {
            var html = [];
            for (var i = 0, length = data.length; i < length; i++) {
                //html.push(buildQnA(data[i]));
                switch (data[i][consts.qna.type]) {
                    case consts.qnaType.normalPost:
                    {
                        html.push(buildQnA(data[i]));
                        break;
                    }
                    case consts.qnaType.dynamicContent:
                    {
                        html.push(buildDynamicContent(data[i]));
                        break;
                    }
                }

                if (maxDate == undefined ||  maxDate < data[i][consts.qna.lastModifiedDate]) {
                    maxDate = data[i][consts.qna.lastModifiedDate];
                }
                if (maxPriority == undefined ||  maxPriority < data[i][consts.qna.priority]) {
                    maxPriority = data[i][consts.qna.priority];
                }
            }

            var html2 = html.slice();
            staticHtml.push.apply(staticHtml,html2.reverse());

            if (isTurnedAround)
                html.reverse();
            var newPost =  $(html.join(''));
            newPost.css("display", "none");
            if ($('.interview-content .interview-item').length > 0) {
                if(isTurnedAround)
                    $('.interview-content .interview-item:last').after(newPost);
                else
                    $('.interview-content .interview-item:first').before(newPost);
            } else {
                $('#interview-content-place').html(newPost);
            }

            var $timeago = $('.need-get-timeago');
            if ($timeago.length > 0) {
                $timeago.timeago();
                $timeago.removeClass('need-get-timeago');
            }

            newPost.fadeIn(1000);
            updateFilter();
            execCallback(cb.hasDataCallback);
        } else {
            execCallback(cb.noDataCallback);
        }
        execCallback(cb.finallyCallback);
    }


    var staticData = [];

    function buildQnA(q) {
        var html = [];

        html.push("<div class=\"interview-qa interview-question\">");
        if (q[consts.qna.fullName] != null) html.push(String.format("<div class=\"name clearfix\"><i class=\"icon icon-clock-1\"></i><span class=\"ff-bold fw700\">{0}</span><span class=\"interview-time need-get-timeago\" title=\"{1}\"></span></div>", q[consts.qna.fullName] == null ? "TTO" : q[consts.qna.fullName], q[consts.qna.date]));
        //html.push(String.format("<div class=\"name clearfix\"><i class=\"icon icon-clock-1\"></i><span class=\"ff-bold fw700\">{0}</span></div>", q[consts.qna.fullName]));

        if (q[consts.qna.content] != null) html.push(String.format("<div class=\"interview-qna-content ff-bold fw700\"><i class=\"icon icon2x icon-star\"></i>{0}</div>", q[consts.qna.content]));
        html.push("</div>");

        html.push(String.format("<div class=\"interview-qa interview-answer clearfix\" data-channel=\"{0}\">", q[consts.qna.channelId]));
        //console.log(q[consts.qna.channelDescrition]);
        //if (typeLayout == '2')
        if (q[consts.qna.channelName] != null && q[consts.qna.channelName]!=='')
        {
            html.push("<div class=\"guest-info clearfix\">");
            if(q[consts.qna.channelAvatar]!='') html.push(String.format("<div class=\"guest-avatar\"><img src=\"{0}\" /></div>",vcMedia.getInstanceForImage().getAbsoluteUrl(q[consts.qna.channelAvatar])));
            html.push(String.format("<div class=\"guest-infomation\"><div class=\"guest-name\">{0}</div>{1}</div>", q[consts.qna.channelName], q[consts.qna.channelDescrition] != '' ? String.format('<div class=\"guest-title\">{0}</div>', q[consts.qna.channelDescrition]) : ''));
            html.push(String.format('<a href="javascript:;;" onclick="ask(\'{0}\')" title="Đặt câu hỏi cho tác giả" class="guest-button">Đặt câu hỏi cho tác giả</a>',q[consts.qna.channelName]));
            html.push("</div>");
        }

        //html.push(String.format("<p class=\"name\">{0}</p>", q[consts.channel.name]));
        html.push(String.format("<div class=\"content\">{0}</div>",q[consts.qna.answer]));
        html.push("<i class=\"arrow\"></i>");
        html.push("</div>");

        var result = html.join('');
        //var id = q[consts.qna.id];
        //if (staticData.length > 0 && staticData[id] != null) {
        //    if (staticData[id] != result) {
        //        var existItem = $(String.format('#interview-item-{0}', id));
        //        if (existItem.length > 0) {
        //            existItem.html(result);
        //            staticData[id] = result;

        //        }
        //    }
        //    return '';
        //}
        //staticData[id] = result;
        return String.format("<div id=\"interview-item-{2}\" rel=\"{1}\" item-id=\"{2}\" class=\"interview-item qna\">{0}</div>", result,q[consts.qna.channelId], q[consts.qna.id]);
    }

    function buildDynamicContent(post) {
        return String.format("<div rel=\"-1\" item-id=\"{1}\" type=\"dynamic-content\" class=\"interview-item\"><div class=\"news-content interview-dynamic-content\">{0}</div></div>", post[consts.qna.answer], post[consts.qna.id]);
        var result = post[consts.qna.answer];
        var id = post[consts.qna.id];
        if (staticData.length > 0 && staticData[id] != null) {
            if (staticData[id] != result) {
                var existItem = $(String.format('#interview-item-{0}', id));
                if (existItem.length > 0) {
                    existItem.html(result);
                    staticData[id] = result;

                }
            }
            return '';
        }
        staticData[id] = result;
        return String.format("<div id=\"interview-item-{2}\" rel=\"-1\" type=\"dynamic-content\" class=\"interview-item\"><div class=\"news-content interview-dynamic-content\">{0}</div></div>", result);

    }

    function execCallback(callback) {
        if (typeof callback == "function")
            callback();
    }

    function changeStyleByStatus() {
        var divNewsContent = $("#divNewsContent");
        if(divNewsContent != null) {
            divNewsContent.css("overflow-y","hidden");
            switch (interviewStatus) {

                case arrStatus.dangDienra:
                {
                    var children = divNewsContent.children();
                    var height = 0;
                    for (var i = 0, length = Math.min(3, children.length); i < length; i++) {
                        height += $(children[i]).outerHeight();
                    }
                    divNewsContent.attr("rel", height);
                    break;
                }
            }
        }
    }

    function updateFilter(isRemoveFilter) {
        if (isRemoveFilter) {
            $(".interview-item.qna").fadeIn();
        }
        if (channelFilter != null && channelFilter.length > 0) {
            var selectorShow = [];
            var selectorHide = [];
            for (var i = 0; i  < channelFilter.length ; i++) {
                selectorShow.push(String.format(".interview-item.qna[rel='{0}']", channelFilter[i]));
                selectorHide.push(String.format(".interview-item.qna[rel!='{0}']", channelFilter[i]));
            }
            $(selectorHide.join(',')).hide();
            $(selectorShow.join(',')).fadeIn();
        }
    }
    function validateForm() {
        var txtName = $("#txtName");
        if (txtName.val() == '') {
            //alert('Vui lòng nhập tên.');
            txtName.focus();
            return false;
        }
        //var txtAge = $("#txtAge");
        //if (txtAge.val() != '' && txtAge.val() != 'Tuổi' && !/^[0-9]/.test(txtAge.val())) {
        //    alert('Vui lòng nhập tuổi bằng số.');
        //    txtAge.focus();
        //    return false;
        //}
        //var $txtEmail = $('#txtEmail');
        //var regex = /^\w+([-+.']\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/;
        //if ($txtEmail.val() == '' || !regex.test($txtEmail.val())) {
        //    alert('Vui lòng nhập email.');
        //    $txtEmail.focus();
        //    return false;
        //}
        var txtQuestion = $("#txtQuestion");
        if (txtQuestion.val() == '') {
            //alert('Vui lòng nhập câu hỏi.');
            txtQuestion.focus();
            return false;
        }

        //setCookie(intUserName, txtName.val(), 30 * 60 * 24);

        return true;
    };
    function resetForm() {
        $("#txtName").val('');
        $("#txtQuestion").val('');
        $("#txtEmail").val('');
        $("#txtPhone").val('');
    }
    function sendQuestion(callback) {
        if (!validateForm())return;
        $.ajax({
            url: appSettings.ajaxDomain + "/Handlers/Interview/addQuestion.ashx",
            xhrFields: { withCredentials: true },
            data: {
                interviewId: interviewId,
                content: $("#txtQuestion").val(),
                email: $("#txtEmail").val(),
                name: $("#txtName").val(),
                phone: $("#txtPhone").val()
            },
            //dataType: "JSON",
            success: function (response) {
                alert('Câu hỏi của bạn đã được gửi đi.');
                resetForm();
            }
        });
    }



    return {
        init: function (id, isactive, status, interval)
        {
            //console.log(id, isactive, status, interval);
            isTurnedAround = false;
            clearInterval(interviewPostInterval);
            interviewPostInterval = null;
            interviewId = id;
            interviewStatus = arrStatus.chuaDienRa;
            staticHtml = [];
            $("#interview-content-place").empty();
            $(".interview-content").hide();
            interviewStatus = status;
            interViewActived = isactive;
            changeStyleByStatus();

            $("#btnSendQuestion").click(function () {
                sendQuestion();
            });

            loadAll({
                hasDataCallback : function() {
                    if (interviewPostInterval == null && interViewActived === 1) {
                        interviewPostInterval = setInterval(loadNewPost, interval);
                        toggleCountDown(interval);
                    }
                    if (interViewActived === 1)//active thì showcountdown lên
                        $("#countDown").show();

                    $(".interview-content").show();

                    ProcessVideoByIDOrClass('.interview-content');
                },
                finallyCallback: function () {
                    if (interviewPostInterval == null && interViewActived === 1) {
                        interviewPostInterval = setInterval(loadNewPost, interval);
                        toggleCountDown(interval);
                    }
                    if (interViewActived === 1) //active thì showcountdown lên
                    {
                        $("#countDown").show();
                        $(".interview-content").show();
                    }
                }
            });


        },
        addFilter : function(channelId) {
            if (channelFilter.indexOf(channelId) == -1) {
                channelFilter.push(channelId);
                updateFilter();
            }

        },
        removeFilter : function(channelId) {

            var index = channelFilter.indexOf(channelId);
            if (index > -1) {
                channelFilter.splice(index, 1);
                updateFilter();
            }


        },
        deactiveFilter : function() {
            channelFilter = [];
            updateFilter(true);
        },
        turnAround : function() {
            turnAround();
        }
    };
}(jQuery);

/*interviewform*/
//function ask(channelName) {
//    var frm = $("#frmInterviewForm");
//    if (frm != null) {
//        frm.attr("src", appSettings.ajaxDomain + "/aj-giao-luu-truc-tuyen.htm?interviewId="+interViewId+"&type=" + typeLayout + "&channelName=" + channelName);
//        $('body,html').animate({
//            scrollTop: frm.offset().top
//        }, 800);
//    }
//}
function ask(channelName) {
    if (channelName.length > 0)
    {
        $("#txtQuestion").focus().val("@" + channelName + ": " + $("#txtQuestion").val());
        $('body,html').animate({
            scrollTop: $(".form-question").offset().top
        }, 800);
        if ($("#channel").val() != channelName) $("#channel").val(channelName);
    }
}
//if (typeLayout != '2') {
//    $(window).scroll(function () {
//        var x = $(this).scrollTop();
//        var boxCommentLive = $('#boxInterviewForm');
//        var top = $('#_boxCommentLiveTopSticky').offset().top;
//        var bottom = $('#_boxCommentLiveBottomSticky').offset().top;

//        if (bottom - top > boxCommentLive.height()) {
//            //var parent = $('.contentright:first');
//            //parent.css('min-height', parent.parent().innerHeight());
//            if (x >= top) {
//                if (x + boxCommentLive.height() >= bottom) {
//                    if (boxCommentLive.hasClass('fixed')) {
//                        boxCommentLive.removeClass('fixed');
//                    }
//                    if (!boxCommentLive.hasClass('absolute')) {
//                        boxCommentLive.addClass('absolute');
//                    }
//                    boxCommentLive.css({
//                        'bottom': 0,
//                        'left': 0,
//                        'top': ''
//                    });

//                } else {
//                    if (boxCommentLive.hasClass('absolute')) {
//                        boxCommentLive.removeClass('absolute');
//                    }
//                    if (!boxCommentLive.hasClass('fixed')) {
//                        boxCommentLive.addClass('fixed');
//                    }
//                    boxCommentLive.css({
//                        'top': '0',
//                        'bottom': '',
//                        'left': $('#_boxCommentLiveTopSticky').offset().left
//                    });

//                }
//            } else {
//                if (boxCommentLive.hasClass('fixed'))
//                    boxCommentLive.removeClass('fixed');
//                if (boxCommentLive.hasClass('absolute')) {
//                    boxCommentLive.removeClass('absolute');
//                }
//            }
//        }
//    });
//}
/*end interviewform*/

//if (typeLayout != '2')
{
    interviewPost.init($('#hdItvId').val(), $('#hdItvActive').val() == 'True' ? 1 : 0, $('#hdItvStatus').val(), 15000);
    //disableLiveTv.init($('#hdNewsId').val());
}

var _interviewFilterIsInit = false;
//filterArea.init(channelId);
//_interviewFilterIsInit = true;

//$(".list-guest .avatar").each(function() {
//    var channelId = $(this).attr('rel');
//    $(this).find("img").click(function() {

//        if (_interviewFilterIsInit === false) {
//            filterArea.init(channelId);
//            _interviewFilterIsInit = true;
//        }
//        $('body,html').animate({
//            scrollTop: $(".interview-content").offset().top
//        }, 800);
//        filterArea.fill(channelId);

//    });
//});


(function (){
    var btnMore = $(".interview-content .more");
    if(btnMore!=null && btnMore.length > 0) {
        btnMore.bind('click', function() {
            $('body,html').animate({
                scrollTop: $(".interview-content").offset().top
            }, 1000);
        });
    }
})();


//function setCookie(c_name, value, exdays) {
//    var exdate = new Date();
//    exdate.setDate(exdate.getDate() + exdays);
//    var c_value = escape(value) + ((exdays == null) ? "" : "; expires=" + exdate.toUTCString());
//    document.cookie = c_name + "=" + c_value;
//}

//function getCookie(c_name) {
//    var c_value = document.cookie;
//    var c_start = c_value.indexOf(" " + c_name + "=");
//    if (c_start == -1) {
//        c_start = c_value.indexOf(c_name + "=");
//    }
//    if (c_start == -1) {
//        c_value = null;
//    }
//    else {
//        c_start = c_value.indexOf("=", c_start) + 1;
//        var c_end = c_value.indexOf(";", c_start);
//        if (c_end == -1) {
//            c_end = c_value.length;
//        }
//        c_value = unescape(c_value.substring(c_start, c_end));
//    }
//    return c_value;
//}

(function(){
    var toggleButton = $(".interview-post .ico-toggle");
    var divNewsContent = $("#divNewsContent");
    var minHeight = divNewsContent.attr("rel");
    var toggleCookieName = "vtvInterviewToggleCookie_" + $('#hdItvId');

    var toggleCookie = getCookie(toggleCookieName);

    var toggleNewsContent = function(scrollTop) {

        if ((scrollTop === true) && !toggleButton.hasClass("active")) {
            $('body,html').animate({
                scrollTop: $("#divNewsContent").offset().top
            }, 800);
        }

        if (typeof minHeight != "undefined") {
            if (!toggleButton.hasClass("active")) {
                divNewsContent.animate({ height: minHeight }, 800);
            } else {
                divNewsContent.css("height","100%");
            }
        } else {
            divNewsContent.stop(true, true).slideToggle('slow');

        }

        toggleButton.toggleClass('active');

        if (toggleButton.hasClass("active"))
            setCookie(toggleCookieName, 1, 30);
        else {
            setCookie(toggleCookieName, 0, 30);
        }
    };

    toggleButton.bind("click", function () {
        toggleNewsContent(true);
    });


    if( (toggleCookie != null && toggleCookie == 1) || $('#hdItvStatus').val() == 2) {
        if (!toggleButton.hasClass("active"))
            toggleNewsContent(false);
    }

    $(".ico-toggle.toggle-content").click(function () {
        var base = $(this);
        $('.news-content.togglable').stop(true, true).slideToggle(function () {
            base.toggleClass('active');
            if (base.hasClass('active')) {
                $('body,html').animate({
                    scrollTop: $('.interview-content').offset().top
                }, 1000);
            }
        });

    });

})();

var filterArea = function() {


    function init() {


        $(".channel").each(function() {
            $(this).click(function() {
                var channelId = $(this).attr("rel");
                if(channelId != null){
                    if($(this).hasClass("active")){
                        if ($(".channel.active").length == 1) {
                            interviewPost.deactiveFilter();
                        }else{
                            interviewPost.removeFilter(channelId);
                        }
                    } else {
                        interviewPost.addFilter(channelId);
                    }
                    $(this).toggleClass("active");
                }
                if ($(".channel.active").length > 0 &&  $(".channel.active").length < $(".channel").length) {
                    $("#btnDeactiveFilter").fadeIn();
                } else {
                    $("#btnDeactiveFilter").fadeOut();
                }
            });
        });

        //$(".channel").bind("click", function() {
        //        var channelId = $(this).attr("rel");
        //        if($(this).hasClass("active"))
        //            interviewPost.removeFilter(channelId);
        //        else {
        //            interviewPost.addFilter(channelId);
        //        }
        //        $(this).toggleClass("active");
        //    });



        $("#btnDeactiveFilter").click(function() {
            interviewPost.deactiveFilter();
            $(".channel.active").removeClass("active");
            $(this).hide();
        });

        $("#filter-area").fadeIn();
    }

    function fill(channelId) {
        //console.log.log.log(channelId);
        var btn = $(String.format('.channel[rel=\"{0}\"]', channelId));
        if (!btn.hasClass("active")) {
            btn.click();
        }
    }

    return {
        init : function() {
            return init();
        },
        fill :function(channelId) {
            fill(channelId);
        }
    };
}(jQuery);

$(".reverse").change(function() {
    interviewPost.turnAround();
});

//if (typeLayout == '2') {
//    livecm.init();
//}