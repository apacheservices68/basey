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
                html += `<li class="char` + index + ` circle" title="` + data.author_name + `">
                                                    <b>` + name[0].toUpperCase() + `</b>
                                                </li>`;
                if (list.total > 6) {
                    html += `<li class="char3 circle" title="Số bình luận còn lại"><b>+` + num + `</b></>`;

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
                html += ` <div id="show-cm" class="comment media char` + index + `" style="padding: 15px"><div
                             style="background:#eaeaea;max-width: font-weight: bold; 30px;border-radius: 50%;width: 30px;height: 30px;display: inline-block;margin-right: 1rem;text-align: center;line-height: 30px;">
                           ` + name[0].toUpperCase() + `
                        </div>
                        <div class="media-body">
                            <div class="inner-cm">
                                <h5 class="mt-0">` + comment.author_name + `</h5>
                                <p style="color:#333;">` + comment.content + `</p>
                                 ${comment.sticker ? `<div class="chosen-ticker"><img alt="" src="${comment.sticker.avatar_base_url + "/" + comment.sticker.avatar_path}" width="100px" height="100px"></div>` : ''}
                            </div>
                        </div>
                         </div>`;
                if (index === 3) {
                    break;
                }
            }
            $('a.viewmore-12').attr('href', url);
        }
        $('#show-cm').html(html);

        $("#warningModal1").modal('show');
    }

    eventLoadPopup() {
        $(".circle-holder").on("click", ".circle", e => {
            let id = $(e.currentTarget).parents('article').data('comment');
            let url = $(e.currentTarget).parents('article').children("a[href]").prop('href');
            console.log(url,"red");
            this.loadCommentPopup(id, url);
        })
    }
}

var  swiper_mobile =(name)=>{
    new Swiper(name, {
        slidesPerView: "auto",
        spaceBetween: 0,
        freeMode: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });
}
swiper_mobile('.swiper-menu');
$('#collapseMenu').on('shown.bs.collapse', function() {
    swiper_mobile('.swiper-menu-1');
});

function  loadTagAjax(slug,id,blockId,blockName, token)
{
    var o = parseInt($("#page_number").val()) + 1;
    var u = AppConfig.idDomain + "/page?slug="+slug+"&id="+id+"&ajax="+blockId+"---"+blockName;
    $.ajax({
        type: "GET",
        url: u,
        data: {
            page_number: o,
        },
        beforeSend: function () {
            $("#loading").show();
            $("button.btn-readmore-1").hide();
        },
        success: function (e) {
            $('.list-news').append(e.data);
            $('#page_number').val(e.page_number);
        },
        error: function (e) {
            console.log(e);
        }
    }).done(function (e) {
        $("#loading").hide();
        if (e.hasNextPage === true) {
            $(".btn-readmore-1").show();
        }
    });
}
function loadMoreAjax(
    slug, tslug = '', blockId, blockName, token, termId = '', characterId = '',
    tagAppend = '.list-news' , button = 'button.btn-date', insert = 'append',
    inputPage = '#page_number', loading = "#loading", callback = false
)
{
    let o = parseInt($(inputPage).val()) + 1;
    let u = AppConfig.idDomain + "/page?slug="+ slug +"&ajax="+ blockId +"---"+ blockName + "&tslug=" + tslug;
    let data = {page_number: o};
    if (termId !== '') {
        data = {termId: termId,page_number: o};
    }
    if (characterId !== '') {
        data = {characterId: characterId,page_number: o};
    }
    $.ajax({
        type: "GET",
        url: u,
        data: data,
        beforeSend: function () {
            $(loading).show();
            $(button).hide();
        },
        success: async function (e) {
            switch (insert) {
                case 'html':
                    $(tagAppend).html(e.data);
                    break;
                case 'before':
                    $(tagAppend).before(e.data);
                    break;
                case 'after':
                    $(tagAppend).after(e.data);
                    break;
                case 'append':
                    $(tagAppend).append(e.data);
                    break;
                case 'prepend':
                    $(tagAppend).prepend(e.data);
                    break;
                default:
                    $(tagAppend).append(e.data);
                    break;
            }
            $(inputPage).val(e.page_number);
            if (e.data && callback) {
                CountComment.getCountComment();
            }
        },
        error: function(e) {
            console.log(e);
        }
    }).done(function(e){
        $(loading).hide();
        if(e.hasNextPage==true) {
            $(button).show();
        } else {
            $(button).hide();
        }
        swiper_mobile('.swiper-menu');
        CountComment.getCountComment();
    });
}
function loadMoreProfileAjax(
    slug, pslug = '', blockId, blockName, token, termId = '', characterId = '',
    tagAppend = '.list-news' , button = 'button.btn-date', insert = 'append',
    inputPage = '#page_number', loading = "#loading", callback = false
)
{
    let o = parseInt($(inputPage).val()) + 1;
    let u = AppConfig.idDomain + "/page?slug="+ slug +"&ajax="+ blockId +"---"+ blockName + "&pslug=" + pslug;
    let data = {page_number: o};
    if (termId !== '') {
        data = {termId: termId,page_number: o};
    }
    if (characterId !== '') {
        data = {characterId: characterId,page_number: o};
    }
    $.ajax({
        type: "GET",
        url: u,
        data: data,
        beforeSend: function () {
            $(loading).show();
            $(button).hide();
        },
        success: async function (e) {
            switch (insert) {
                case 'html':
                    $(tagAppend).html(e.data);
                    break;
                case 'before':
                    $(tagAppend).before(e.data);
                    break;
                case 'after':
                    $(tagAppend).after(e.data);
                    break;
                case 'append':
                    $(tagAppend).append(e.data);
                    break;
                case 'prepend':
                    $(tagAppend).prepend(e.data);
                    break;
                default:
                    $(tagAppend).append(e.data);
                    break;
            }
            $(inputPage).val(e.page_number);
            if (e.data && callback) {
                CountComment.getCountComment();
            }
        },
        error: function(e) {
            console.log(e);
        }
    }).done(function(e){
        $(loading).hide();
        if(e.hasNextPage==true) {
            $(button).show();
        } else {
            $(button).hide();
        }
        swiper_mobile('.swiper-menu');
        CountComment.getCountComment();
    });
}