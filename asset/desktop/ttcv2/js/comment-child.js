class CommentChild {
    constructor(container) {
        this.container = "#" + container;
        this.slideContainer = $(`${this.container} .slick-modal`);
        this.currentSlide = null;
        this.urlSticker = env.stickerApi + "/" + AppConfig.keyThemeSticker + ".json";
        this.apiGetCm = CommentConfig.domainGetCm;
        this.apiSendCm = CommentConfig.domainHandleCm + env.actionSendCm;
        this.apiLikeCm = CommentConfig.domainHandleCm + env.actionLikeCm;
        this.apiReportCm = CommentConfig.domainHandleCm + env.actionReportCm;
        this.listComment = {};
        this.list = [];
        this.stickerList = [];
        this.stickerListTheme = [];
        this.appId = 15;
        this.cookieLikeComment = JSON.parse(helper.getCookie("like-ttc") ? helper.getCookie("like-ttc") : "[]");
        this.event();
        this.init();

    }

    /* 2. contains initial comment*/
    init() {
        let ajaxSticker = $.ajax({
            url: this.urlSticker,
            timeout: 5000
        });
        ajaxSticker
            .fail(err => {
                let emoji = this.createSticker();
                $(`${this.container} .detail-comment`).before(this.writeComment(emoji));
            })
            .done(stickers => {
                this.stickerList = stickers ? JSON.parse(stickers).data : [];
                let emoji = this.createSticker();
                $(`${this.container} .detail-comment`).before(this.writeComment(emoji));
            });
    }

    /* 3. initial comment*/
    initComment(urlComment) {
        if (!this.findCommentInLocal(urlComment)) {
            let ajaxComments = $.ajax({
                url: this.apiGetCm + "/" + urlComment + "1.json",
            });
            ajaxComments
                .done((listComments) => {
                    let list = JSON.parse(listComments);
                    list.pageNum = 1;
                    list.currentNum = list.number[0];
                    this.listComment = {...this.listComment, [urlComment]: list };
                    this.generateBlockComment(urlComment);
                }).fail(err => {
                    console.log(err);
                    $(`${this.container} .detail-comment>.wrapper-comment`).empty();
                    $(`${this.container} .detail-comment>.more-comment`).remove();

                })
        } else {
            this.generateBlockComment(urlComment);
        }

    }

    event() {
        this.eventSlickModal();
        this.eventLoadMoreImageComment();
        this.eventLikeComment();
        this.eventSendComment();
        this.eventGetSticker();
        this.eventReportComment();
    }

    eventSlickModal() {
        $(document).on('click', `[data-target="${this.container}"]`, e => {
            let currentImage = $(e.currentTarget);
            this.slideContainer.slick('slickGoTo', parseInt(currentImage.attr('data-index')), false);
            if (this.currentSlide === null)
                this.currentSlide = this.slideContainer.find(`.slick-slide[data-slick-index='${currentImage.attr('data-index')}']`);
            this.initComment(currentImage.attr("data-childComment"));
        });
        this.slideContainer.on('beforeChange', (event, slick, currentSlide, nextSlide) => {
            let slide = $(event.currentTarget);
            this.currentSlide = slide.find(`.slick-slide[data-slick-index='${nextSlide}']`);
            this.initComment(this.currentSlide.attr("data-childComment"));
        });
    }

    eventLoadMoreImageComment() {
        $(`${this.container}`).on("click", ".more-comment", e => {
            e.preventDefault();
            let url = this.currentSlide.attr('data-childComment');
            this.loadMore(url, (data) => {
                let moreCmt = data.data.slice(data.currentNum - data.number[data.pageNum - 1]);
                if (moreCmt.length > 0) {
                    moreCmt.forEach((comment, index) => {
                        $(e.target).siblings(".wrapper-comment").prepend(`${this.mapDataToComment(comment, index)}`);
                    });
                }
                if (data.currentNum >= data.total_parent)
                    $(e.target).remove();
                else {
                    $(e.target).show();
                    $(e.target).html(`Xem thêm (${data.number[data.pageNum]}) bình luận`);
                }
                $('.wrapper-comment').animate({
                    scrollTop: 0
                }, 1000);
            });
        });
    }

    eventLikeComment() {
        //like comment
        $(`${this.container}`).on("click", '.comment-tool .like-comment', e => {
            let objectId = this.currentSlide.data('id') ?
                this.currentSlide.data('id') : '';
            let commentId = $(e.target).parents(".comment-media").data("cmid");
            let likeField = $(e.currentTarget).find('.number-like');
            if (this.cookieLikeComment.find(comment => comment["comment-id"] === commentId) === undefined) {
                this.likeComment(objectId, commentId, likeField);
                $(e.currentTarget).text("Đã thích");
            }
        });
    }

    eventSendComment() {
        $(`${this.container}`).on("click", '.btn--comment', e => {
            const data = this.getAllToSend(e);
            if (data) {
                this.sendComment(data);
                $(e.currentTarget).parents().siblings(".form-group").find("textarea").val("");
                $(e.currentTarget).parents('.form-info').hide();
                $(e.currentTarget).parents(".form-info").siblings(".chosen-ticker").attr('data-sticker', null).html('');
            }

        }); // comment for article
        $('.btn--close-comment').on('click', function() {
            $('#countdown').empty();
        })
    }

    eventGetSticker() {
        //handle chose sticker
        $(`${this.container}`).on("click", ".btn-group-sticker .dropdown-menu", function(e) {
            e.stopPropagation();
        });

        $(`${this.container}`).on('click', '.btn-group-sticker ul.list-sticker li', function() {
            let sources = $(this).attr('data-src'),
                icon = $(this).attr('data-stick');
            $(this).parents('div.dropdown-menu.dropdown-menu-right').removeClass('show');
            $(this).parents('div.btn-group-sticker').removeClass('show');
            let choStick = $(this).parents('div.btn-group-sticker').parent().siblings('.chosen-ticker');
            $(this).parents(".box-reply-cm").find(".box-info").slideDown();
            $(this).parents(".comment-write").find(".box-info").slideDown();
            choStick.attr('data-src', sources);
            choStick.attr('data-sticker', icon);
            let img = document.createElement('img');
            img.src = sources;
            img.setAttribute('width', '100px');
            img.setAttribute('height', '100px');
            choStick.html(img);
        }); // event choose sticker for comment's sticker

        $(`${this.container}`).on('click', '.slick-sticker .i-sticker', e => {
            const themeId = $(e.currentTarget).data('themeid');
            console.log(themeId);
            this.findStickerInLocal(themeId, e);
        }); // get list sticker for sticker's theme
        //event click box comment
        $(`${this.container}`).on("click", "#box-reply-cmt", e => {
            $(e.currentTarget).parents(".form-group").next('.form-info').slideDown();
        });
        /* handle event*/
        $(`${this.container}`).on("click", ".btn-sticker", e => {
            $(e.currentTarget).parents(".form-group").next('.form-info').slideDown();
            let id = parseInt($(e.target).parents(".btn-group-sticker").find(".i-sticker[data-index=1]").data("themeid"));
            this.findStickerInLocal(id, e);
        });

    }

    eventReportComment() {
        $(`${this.container}`).on('click', '.comment-tool .report', () => {
            let cmid = $(this).parents('.comment-media').attr('data-cmid'),
                oid = this.currentSlide.attr('data-id') ?
                this.currentSlide.attr('data-id') :
                $("input[name=hidObjectId]").val();
            $('input[name=hidCCommentId]').val(cmid);
            $('input[name=hidCObjectId]').val(oid);
        }); // get info comment before report's popup is show

        $("select#reason").change(function() {
            let selected = $(this).children("option:selected").val();
            if (parseInt(selected) === 0) {
                $("#reportModal .box-other-reason").show();
            } else {
                $("#reportModal .box-other-reason").hide();
                $('textarea').val('');
            }
        }); // get reason for comment's report
    }

    loadMore(urlComment, callback) {
        $.ajax({
            url: this.apiGetCm + "/" + urlComment + `${this.listComment[urlComment].pageNum + 1}.json`,
        }).done(listComments => {
            let comments = JSON.parse(listComments);
            this.listComment[urlComment].currentNum += comments.number[this.listComment[urlComment].pageNum];
            this.listComment[urlComment].pageNum += 1;
            this.listComment[urlComment].data = this.listComment[urlComment].data.concat(comments.data);
            callback(this.listComment[urlComment]);
        }).fail(err => {
            console.log(err);
        });
    }

    generateBlockComment(id) {
        let resolve = this.listComment[id];
        let comments = resolve.data;
        let wrap = $(`${this.container} .detail-comment>.wrapper-comment`).empty();
        wrap.prev('.more-comment').remove();
        let viewMore = $(`<a href="#" class="more-comment">Xem thêm ${resolve.number[resolve.pageNum]} bình luận</a>`);
        if (comments && comments.length > 0) {
            //map data to comment
            comments.forEach((comment, index) => {

                wrap.prepend(`${this.mapDataToComment(comment, index)}`)
            });
            if (resolve.currentNum < resolve.total_parent && resolve.number.length > 1) {
                wrap.before(viewMore);
            } else {
                viewMore.remove();
            }
        } else {
            wrap.empty();
            viewMore.remove();
        }
        wrap.animate({
            scrollTop: 0
        }, 1000);
    }

    /* 5. map data to parent comment*/
    mapDataToComment(comment, index = 0) {
            let userImg = comment.author_name.trim().slice(0, 1).toUpperCase();
            let sticker = comment.sticker ? (comment.sticker.length !== 0 ? `<div class="comment-ticker"><img src="${comment.sticker.avatar_base_url + "/" + comment.sticker.avatar_path}" alt=""/></div>` : "") : "";
            let childComment = comment.child_comments ? (comment.child_comments !== '' ? this.mapDataToChildComment(comment.child_comments) : "") : "";
            return `<li class="comment" data-id="${comment.id}" style="animation-delay: ${index / 20}s">
                                <span class="comment-avatar" style="background-color: ${helper.randomColorInArray(helper.ARRAY_GLOBAL_COLOR)}">${userImg}</span>
                                <div class="comment-media" data-cmid="${comment.id}" data-author="${comment.author_name}">
                                    <div class="comment-content">
                                        <span class="comment-name">
                                        ${comment.author_name}
                                        </span>
                                        <span class="comment-text">
                                        ${helper.renderContent(comment.content, 2000)}
                                        </span>
                                        ${sticker}
                                    </div>
                                    <div class="comment-tool">
                                        <span class="like-comment">${this.findCommentLiked(parseInt(comment.id)) ? "Đã thích" : "Thích"}</span>
                                        <span class="rep-comment">Trả lời</span>
                                        <span class="time">${helper.timeSince(comment.created_at * 1000)}</span>
                                    </div>
                                    <div class="comment-box">
                                        <div class="chosen-ticker"></div>
                                        <div class="form-group">
                                            <textarea type="text" aria-label=""
                                                      placeholder="Nhập bình luận ...">@${comment.author_name}&nbsp;</textarea>
                                            <i class="error error-email" style="display: none">Vui lòng nhập bình luận !</i>
                                            <div class="btn-group-sticker" data-toggle="modal" data-target="#stickerModal">
                                            <span class="btn-sticker"></span></div>
                                        </div>
                                        <div class="form-info text-right">
                                            <input aria-label="" type="text" name="inputEmail" placeholder="Email">
                                            <i class="error error-email" style="display: none">Hãy nhập Email !</i>
                                            <input aria-label="" type="text" name="inputName" placeholder="Họ và tên">
                                            <i class="error error-name" style="display: none">Hãy nhập họ và tên !</i>
                                            <button class="btn--comment">Gửi</button>
                                        </div>
                                    </div>
                                    ${comment.child_comments.length ? `<a class="show-child-comment" href="javascript: void(0)">
                                    ${comment.child_comments.length} phản hồi</a>`
            + childComment
            : ""}
                            </div>
        </li>
`;
    }

    /* 5. map data to child comment*/
    mapDataToChildComment(comments) {
        let listChild = "";
        comments.forEach(comment => {
            let userImg = comment.author_name.trim().slice(0, 1).toUpperCase();
            let sticker = comment.sticker ? (comment.sticker.length !== 0 ? `<div class="chosen-ticker"><img src="${comment.sticker.avatar_base_url + "/" + comment.sticker.avatar_path}" alt=""/></div>` : "") : "";
            listChild += `<div class="comment" style="display: none" data-childId="${comment.id}" data-parentId="${comment.parent_id}">
                                <span class="comment-avatar" style="background-color: ${helper.randomColorInArray(helper.ARRAY_GLOBAL_COLOR)}">${userImg}</span>
                                <div class="comment-media" data-cmid="${comment.id}" data-author="${comment.author_name}">
                                    <div class="comment-content">
                                        <span class="comment-name">
                                        ${comment.author_name}
                                        </span>
                                        <span class="comment-text">
                                        ${helper.renderContent(comment.content, 2000)}
                                        </span>
                                        ${sticker}
                                    </div>
                                    <div class="comment-tool">
                                        <span class="like-comment">${this.findCommentLiked(parseInt(comment.id)) ? "Đã thích" : " Thích"}</span>
                                        <span class="rep-comment">Trả lời</span>
                                        <span class="time">${helper.timeSince(comment.created_at * 1000)}</span>
                                    </div>
                                    <div class="comment-box">
                                        <div class="chosen-ticker"></div>
                                        <div class="form-group">
                                            <textarea type="text" aria-label=""
                                                      placeholder="Nhập bình luận ...">@${comment.author_name}&nbsp;</textarea>
                                              <i class="error error-email" style="display: none">Vui lòng nhập bình luận !</i>
                                            <div class="btn-group-sticker" data-toggle="modal" data-target="#stickerModal">
                                            <span class="btn-sticker"></span></div>
                                        </div>
                                        <div class="form-info text-right">
                                            <input aria-label="" type="text" name="inputEmail" placeholder="Email">
                                            <i class="error error-email" style="display: none">Hãy nhập Email !</i>
                                            <input aria-label="" type="text" name="inputName" placeholder="Họ và tên">
                                            <i class="error error-name" style="display: none">Hãy nhập họ và tên !</i>
                                            <button class="btn--comment">Gửi</button>
                                        </div>
                                    </div>
                                  
                            </div>
        </div>`;
        });
        return listChild;
    }

    /* 7. write comment from event write-comment*/
    writeComment(emoji) {
        return ` <div class="comment-write">
            <div class="chosen-ticker"></div>
            <div class="form-group">
                <textarea aria-label="" class="box-reply-cm" id="box-reply-cmt"
                    placeholder="Comment đê! Ai cấm bạn cười..."></textarea>
                <i class="error" style="display: none">Vui lòng nhập bình luận !</i>
               ${emoji}
            </div>
            <div class="form-info" style="display: none;">
                <label for="">
                    <input aria-label="" type="text" name="inputEmail" placeholder="Email">
                    <i class="error error-email" style="display: none">Hãy nhập Email !</i>
                </label>
                <label for="">
                    <input aria-label="" type="text" name="inputName" placeholder="Họ và tên">
                    <i class="error error-name" style="display: none">Hãy nhập họ và tên !</i>  
                </label>
                <button class="btn--comment">Gửi</button>
            </div>
        </div>`;
    }

    /* 8. create sticker box*/
    createSticker() {
        let sticker = this.stickerList;
        let htmlSticker;
        if (sticker.length > 0) {
            htmlSticker = ` <div class="btn-group-sticker" ><span
                        class="btn-sticker" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></span>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <div class="custom-sticker">
                                                <div class="top-sticker">
                                                    <div class="inner-sticker">
                                                     
                                                        <div class="slick-sticker">
                                                            <div class="inner-slider-sticker">`;
            sticker.forEach((sticker, index) => {
                const stickersUrl = env.stickerDomain + env.stickerPrefix + sticker.avatar_path;
                htmlSticker += `<div class="i-sticker" data-themeId="${sticker.id}" data-index=${index + 1}>
                                    <span title="${sticker.description}">
                                        <img alt="" src="${stickersUrl}">
                                    </span>
                                </div>`;
            });
            htmlSticker += `</div></div>
                                 
                                </div>
                            </div>
                            <div class="middle-sticker" >
                                    <ul class="list-sticker">
                                    </ul>
                            </div>
                        </div>
                    </div>
                </div>`;
        } else {
            htmlSticker = "";
        }
        return htmlSticker;
    }

    /* 8. render sticker from event get sticker*/
    renderStickerByTheme(themeId, callback) {
        let url = env.stickerApi + "/" + AppConfig.keySticker;

        $.ajax({
            url: url + "_" + themeId + ".json",
        }).done(data => {
            let stickers = JSON.parse(data).data;
            let html = '';
            stickers.forEach(function (item, index) {
                html += `<li data-stick="${item.id}" data-src="${env.stickerDomain + env.stickerPrefix + item.avatar_path}">
                            <span><img alt="" class="action" src="${env.stickerDomain + env.stickerPrefix + item.avatar_path}"></span>
                        </li>`;
            });
            callback(html);
        }).fail(err => {
            let html = "";
            callback(html);
        })
        ;

    }

    /* 8. find sticker in local*/
    findStickerInLocal(id, e) {
        if (!this.checkSticker(id) || this.stickerListTheme.length === 0) {
            this.renderStickerByTheme(id, html => {
                this.stickerListTheme.push({
                    html,
                    id
                });
                $(e.target).parents(".btn-group-sticker")
                    .find('.list-sticker')
                    .html(html);
            });

        } else {
            let resolve = this.stickerListTheme.find(item => {
                return parseInt(item.id) === parseInt(id);
            });
            $(e.target).parents(".btn-group-sticker")
                .find('.list-sticker')
                .html(resolve.html);
        }
    }

    /* 8. true or false sticker in local*/
    checkSticker(id) {
        return this.stickerListTheme.find(sticker => parseInt(sticker.id) === id);
    }


    /* 9. like comment from event like-comment*/
    likeComment(objectId, commentId, likeField) {
        let data = JSON.stringify({
            'c': commentId,
            'app_id': this.appId,
            'object_id': objectId,
            'author_ip': '172.19.0.11',
            'user_agent': 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/77.0.3865.90 Safari/537.36'
        });
        let comment = {
            "article-id": objectId,
            "comment-id": commentId
        };
        $.ajax({
            url: this.apiLikeCm,
            type: 'POST',
            headers: {
                'Authorization': 'Bearer XAjiwXr3frn86BSU08w9uXTh00RJ8xRwiBcTgTaI',
                'Content-Type': 'application/json'
            },
            data: data,
            success: data => {
                if (data.success === true) {
                    helper.setCookie("like-ttc", comment, 1440); // 1 ngĂ y
                    this.cookieLikeComment = JSON.parse(helper.getCookie("like-ttc") ? helper.getCookie("like-ttc") : "[]");
                }
            }
        });
    }

    /* 9. true or false liked comment in cookie*/
    findCommentLiked(id) {
        return (this.cookieLikeComment.find(comment => comment["comment-id"] === id));
    }

    findCommentInLocal(id) {
        return this.listComment.hasOwnProperty(id);
    }

    /* 9. get all value need to send comment*/
    getAllToSend(e) {
        // get data to send
        let objectId = this.currentSlide.attr('data-id') || "";
        let objectTitle = this.currentSlide.attr("data-title") || "";
        let termId = this.currentSlide.attr("data-termid") || "";
        //
        let parentId = $(e.currentTarget).parents(".comment--parent") ? $(e.currentTarget).parents(".comment--parent").data("id") : 0;
        let sticker = $(e.currentTarget).parents(".form-info").siblings(".chosen-ticker").attr("data-sticker");
        let contentInput = $(e.currentTarget).parents(".form-info").siblings(".form-group").find("textarea");
        let emailInput = $(e.currentTarget).parents(".form-info").find("input[name='inputEmail']");
        let nameInput = $(e.currentTarget).parents(".form-info").find("input[name='inputName']");
        let oUrl = this.currentSlide.data("ourl") || window.location.pathname;
        // validate data to send
        if (!!(helper.checkContent(contentInput, sticker) && helper.checkEmail(emailInput))) {
            let content = helper.removeEmoji(contentInput.val());
            let email = emailInput.val();
            let name = nameInput.val() || emailInput.val().replace(/@.*/, "");
            return {
                object_id: objectId,
                app_id: this.appId,
                object_title: objectTitle,
                object_url: oUrl,
                term_id: termId,
                author_name: name,
                author_email: email,
                parent_id: parentId,
                content: content,
                sticker: sticker,
            };
        } else
            return false;
    }

    /* 10. send comment from event send-comment*/
    sendComment(data) {
        $.ajax({
            url: this.apiSendCm,
            type: 'POST',
            data: data,
            success: function (resolve) {
                helper.setCookieComment('cm-ttc', data.content, 5);
                $('#sendokCm').modal('show');
                $('#countdown').empty();
                var timeleft = 10;
                var downloadTimer = setInterval(function () {
                    $('#countdown').text(`Hộp thoại sẽ tự động đóng sau ${timeleft} giây`);
                    timeleft -= 1;
                    if (timeleft <= 0) {
                        clearInterval(downloadTimer);
                        $('#sendokCm').modal('hide');
                    }
                }, 1000);
                $('.btn--close-comment').on('click',function(){
                    clearInterval(downloadTimer);
                })
                // $('#successModal').modal('show');
                // setTimeout(function () {
                //     $('#successModal').modal('hide');
                // }, 1500);
            },
            error: function () {
                $('#successModal').modal('show');
                setTimeout(function () {
                    $('#successModal').modal('hide');
                }, 1500);
            }
        });
    }

    /* 11. send report from event send-report*/
    sendReport(cmId, oId, re, oReason, reason) {
        let data = JSON.stringify({
            'comment_id': cmId,
            'reporter_email': re,
            'report_content': oReason ? oReason : reason,
            'object_id': oId,
        });
        $.ajax({
            url: this.apiReportCm,
            type: 'POST',
            headers: {
                'Authorization': 'Bearer XAjiwXr3frn86BSU08w9uXTh00RJ8xRwiBcTgTaI',
                'Content-Type': 'application/json'
            },
            data: data,
            success: function (data) {
                $("#warningModal").modal('hide');
                $('#successModal').modal('show');
                setTimeout(function () {
                    $('#successModal').modal('hide');
                }, 1500);
            },
            error: function (err) {
                $("#warningModal").modal('hide');
                $('#successModal').modal('show');
                setTimeout(function () {
                    $('#successModal').modal('hide');
                }, 1500);
            }
        });
    }
}

$(() => {
    if ($('.commentModal[data-id]').length) {
        Array.from($('.commentModal[data-id]')).forEach(value => {
            new CommentChild($(value).attr('id'));
            $(value).one('shown.bs.modal', function (e) {
                $(this).find(".slick-modal").slick({
                    arrow: true,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    infinite: true,
                    fade: true
                });
            });
            $(value).removeAttr("data-id");
        })
    }
});