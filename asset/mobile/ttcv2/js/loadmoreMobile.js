CallAJaxLoadmoreMobile = (page_number, div_append,loading,slug, blockid, blockname, tslug, id = '',btn,type,callback) => {

    let o = parseInt($(page_number).val()) + 1;
    let u = AppConfig.idDomain + "/page?slug=" + slug + "&ajax=" + blockid + "---" + blockname + "&tslug=" + tslug + "&id=" + id;
    let data = {page_number: o};
    $.ajax({
        type: "GET",
        url: u,
        data: data,
        beforeSend: function (e) {
            $(btn).hide();
            $(loading).fadeIn();
        },
        success: function (e) {
            setTimeout(function () {
                switch (type) {
                    case 'html':
                        $(div_append).html(e.data);
                        break;
                    case 'before':
                        $(div_append).before(e.data);
                        break;
                    case 'append':
                        $(div_append).append(e.data);
                        break;
                    default:
                        $(div_append).before(e.data);
                        break;
                }
                if(e.hasNextPage===true) {
                    if (e.data) {
                        $(page_number).val(e.page_number);
                        new CountComment();
                        new CommentAllpage();
                        $(".modal-content .slide-tags,.slide-tags").not('.slick-initialized').slick({
                            variableWidth: true,
                            slidesToScroll: 3
                        })
                        $(".lazyload").lazyload({
                            threshold: 200,
                        });
                    }
                    if ($(page_number).val() >= 3) {
                        $(loading).fadeOut("slow");
                        $(window).unbind('scroll', scrollHandle);
                        if (e.hasNextPage === true) {
                            $(btn).show();
                        } else {
                            $(btn).hide();
                        }
                    }
                }else {
                    $(loading).fadeOut("slow");
                    $(window).unbind('scroll', scrollHandle);
                    $(".modal-content .slide-tags,.slide-tags").not('.slick-initialized').slick({
                        variableWidth: true,
                        slidesToScroll: 3
                    })
                    $(".lazyload").lazyload({
                        threshold: 200,
                    });
                }
                callback()
            }, 700);
        },
        error: function (e) {
            $(loading).fadeOut("slow");
        }
    });
};
