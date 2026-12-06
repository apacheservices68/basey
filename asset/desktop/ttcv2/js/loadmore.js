//Call function with jquery
//  -------------------------------------------------------------------------------------
//  page_number : id of div
//  div_append  : id of div to add html
//  loading     : show img or div loading before addpend html.
//  slug        : variable ($slug) of block in php
//  blockid     : variable ($blockid) of block in php
//  blockname   : variable ($blockname) of block in php
//  tslug       : variable ($tslug) of block in php
//  id          : variable ($id) of block in php or can empty
//  time        : Time to add html
//  btn         : show/hide button when render html
//  -------------------------------------------------------------------------------------
//  Example:
//  $('.btn-more').click(()=>{
//     CallAJaxLoadmore('.page_number2','.add_html','.loading-1','$slug','$blockId','$blockName','$tslug','',50,'.btn-more',type)
//  })
//***************************************************************************************
isPageBiemhoa=()=>{
    init.init();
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
}

CallAJaxLoadmore = (page_number, div_append,loading,slug, blockid, blockname, tslug, id = '',btn,type) => {
    let o = parseInt($(page_number).val()) + 1;
    let u = AppConfig.idDomain + "/page?slug=" + slug + "&ajax=" + blockid + "---" + blockname + "&tslug=" + tslug + "&id=" + id;
    let data = {page_number: o};
    $.ajax({
        type: "GET",
        url: u,
        data: data,
        beforeSend: function (e) {
            $(loading).fadeIn(1000);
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
                $(page_number).val(e.page_number);
                if (e.data) {
                    new CountCommentPC();
                    if(window.location.pathname=='/biem-hoa'){
                        isPageBiemhoa();
                    }
                    $(".lazyload").lazyload({
                            threshold : 200,
                    });
                }
            }, 1100);
        },
        error: function (e) {
            $(loading).fadeOut("slow");
            var particles = new Particles(btn);
            particles.disintegrate({
                color:'red',
                direction:'top',
                type:'triangle',
            });
        }
    }).done(function (e) {
        $(loading).fadeOut("slow");
        if(e.hasNextPage===false || e.data==""){
            var particles = new Particles(btn);
            particles.disintegrate({
                color:'red',
                direction:'top',
                type:'triangle',
            });
        }
    });
};

CallAJaxLoadmoreCharacter = (page_number, div_append,loading,slug, blockid, blockname, pslug, id = '',btn,type) => {
    let o = parseInt($(page_number).val()) + 1;
    let u = AppConfig.idDomain + "/page?slug=" + slug + "&ajax=" + blockid + "---" + blockname + "&pslug=" + pslug + "&id=" + id;
    let data = {page_number: o};
    $.ajax({
        type: "GET",
        url: u,
        data: data,
        beforeSend: function (e) {
            $(loading).fadeIn(1000);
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
                $(page_number).val(e.page_number);
                if (e.data) {
                    new CountCommentPC();
                    let characterPage = window.location.pathname.replace(/\/(.*)\/.*(.html)/gm, `$1$2`);
                    if(characterPage=='nhan-vat.html'){
                        isPageBiemhoa();
                    }
                    $(".lazyload").lazyload({
                        threshold : 200,
                    });
                }
            }, 1100);
        },
        error: function (e) {
            console.log(e);
            $(loading).fadeOut("slow");
            let particles = new Particles(btn);
            particles.disintegrate({
                color:'red',
                direction:'top',
                type:'triangle',
            });
        }
    }).done(function (e) {
        $(loading).fadeOut("slow");
        if(e.hasNextPage===false || e.data==""){
            let particles = new Particles(btn);
            particles.disintegrate({
                color:'red',
                direction:'top',
                type:'triangle',
            });
        }
    });
}
