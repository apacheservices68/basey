// require import lib-comment.js before

/*
@author Duynn
@time 16-10-2019
@email wasahara11111@gmail.com
*/

$(() => {
    if ($(".circle-holder").length)
        new CircleComment();
});

// class circle comment
class CircleComment {
    constructor() {
        this.listComment = {};
        this.event();
        this.init();
    }

    //init comment
    init() {
        $('.circle-holder').each((_, circle) => {
            let id = $(circle).parents('article').data('comment');
            this.getListComment(id, circle);
        });
    }

    event() {
        this.eventLoadPopup();
    }

    //get comment
    getListComment(urlComment, circle) {
        let ajaxComments = $.ajax(
            {
                url: AppConfig.domainCdnHtml + "/" + urlComment + "1.json",
            }
        );
        ajaxComments
            .done((listComments) => {
                let list = JSON.parse(listComments);
                this.listComment = {...this.listComment, [urlComment]: list};
                this.renderCircleComment(urlComment, circle);
            })
    }

    renderCircleComment(urlComment, circle) {
        let list = this.listComment[urlComment];
        let num = list.total - 6;
        let html = '';
        if (list.data) {
            list.data.map((data, index) => {
                let name = data.author_name.replace(/[^a-zA-Z]+/, "");
                html += `<a class="char` + index + ` circle" title="` + data.author_name + `">
                                                    <b>` + name[0].toUpperCase() + `</b>
                                                </a>`;
                if (list.total > 6) {
                    html += `<a class="char6 circle" title="Số bình luận còn lại"><b>+` + num + `</b></a>`;

                }
            });
        }
        $(circle).html(html);
    }

    loadCommentPopup(id, url) {
        let comments = this.listComment[id];
        let html = '';
        if (comments.data) {
            for (let [index, comment] of comments.data.entries()) {
                let name = comment.author_name.replace(/[^a-zA-Z]+/, "");
                html += ` <div id="show-cm" class="comment media char` + index + `"><div
                             style="background:#eaeaea;max-width: font-weight: bold; 30px;border-radius: 50%;width: 30px;height: 30px;display: inline-block;margin-right: 1rem;text-align: center;line-height: 30px;">
                           ` + name[0].toUpperCase() + `
                        </div>
                        <div class="media-body">
                            <div class="inner-cm">
                                <h5 class="mt-0">` + comment.author_name + `</h5>
                                <p style="color:#333;">` + comment.content + `</p>
                                 ${comment.sticker ? `<div class="chosen-ticker"><img alt="" src="${env.stickerDomain +env.stickerPrefix + comment.sticker.avatar_path}" width="100px" height="100px"></div>` : ''}
                            </div>
                        </div>
                         </div>`;
                if (index === 5) {
                    break;
                }
            }
            $('a.viewmore').attr('href', url);
        }
        $('#show-cm').html(html);

        $("#warningModal1").modal('show');
    }

    eventLoadPopup() {
        $(".circle-holder").on("click", ".circle", e => {
            let id = $(e.currentTarget).parents('article').data('comment');
            let url = $(e.currentTarget).parents('article').children("a[href]").prop('href');
            this.loadCommentPopup(id, url);
        })
    }
}

//loadmore data category
$(document).on('click', 'button.btn-date[data-token]', function () {
    let current = $(this);
    let slug = current.data('slug'),
        blockId = current.data('blockid'),
        blockName = current.data('blockname'),
        tSlug = $(this).data('tslug'),
        token = $(this).data('token'),
        page = parseInt(current.data('page'));
    let characterId = $(this).data('character');
    let tagId = $(this).data('tagid');
    let url = AppConfig.idDomain + "/page?slug=" + slug + "&ajax=" + blockId + "---" + blockName + "&tslug=" + tSlug + "&characterId=" + characterId + "&id=" + tagId;
    let data = {page_number: page};
    $.ajax({
        type: "GET",
        url: url,
        data: data,
        success: function (result) {
            current.before(result.data);
            let path = "/page?slug=" + slug + "&ajax=" + blockId + "---" + blockName + "&tslug=" + tSlug + "&characterId=" + characterId + "&id=" + tagId;
            gtag('send', 'event', 'ReadMore', 'slug.split(\'ttc-\')[1]', 'Xem thêm', path);
        }
    }).done(function (resolve) {
        swiper();
        CountComment.getCountComment();
        if (resolve.hasNextPage) {
            current.data('page', page + 1)
        } else {
            current.remove();
        }
    })
});

let swiper = () => {
    new Swiper('.swiper-menu', {
        slidesPerView: "auto",
        spaceBetween: 0,
        freeMode: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });
};
swiper();

//load more video
function loadMoreAjax(
    slug, tslug = '', blockId, blockName, token, termId = '', characterId = '',
    tagAppend = '.list-news', button = 'button.btn-date', insert = 'append',
    inputPage = '#page_number', loading = "#loading", callback = false
) {
    let page = parseInt($(inputPage).val()) + 1;
    let url = AppConfig.idDomain + "/page?slug=" + slug + "&ajax=" + blockId + "---" + blockName + "&tslug=" + tslug;
    let data = {page_number: page};
    if (termId !== '') {
        data = {termId: termId, page_number: page};
    }
    if (characterId !== '') {
        data = {characterId: characterId, page_number: page};
    }
    $.ajax({
        type: "GET",
        url: url,
        data: data,
        beforeSend: function () {
            $(loading).show();
            $(button).hide();
        },
        success: async function (result) {
            switch (insert) {
                case 'html':
                    $(tagAppend).html(result.data);
                    break;
                case 'before':
                    $(tagAppend).before(result.data);
                    break;
                case 'after':
                    $(tagAppend).after(result.data);
                    break;
                case 'append':
                    $(tagAppend).append(result.data);
                    break;
                case 'prepend':
                    $(tagAppend).prepend(result.data);
                    break;
                default:
                    $(tagAppend).append(result.data);
                    break;
            }
            $(inputPage).val(result.page_number);
        },
        error: function (err) {
            console.log(err);
        }
    }).done(function (result) {
        $(loading).hide();
        if (result.hasNextPage) {
            $(button).show();
        } else {
            $(button).hide();
        }
        swiper();
        CountComment.getCountComment();
    });
}