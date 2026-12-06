$('.slider-1').slick({
    infinite: true,
    slidesToShow: 2,
    slidesToScroll: 2,
    autoplay: false,
    dots: false,
    arrow: false,
    responsive: [
        {
            breakpoint: 350,
            settings: {
                variableWidth: true
            }
        }
        // You can unslick at a given breakpoint now by adding:
        // settings: "unslick"
        // instead of a settings object
    ]
});
$('.slider-nav').slick({
    slidesToShow: 6,
    slidesToScroll: 1,
    asNavFor: '.slider-for',
    focusOnSelect: true

});
$('.slider-for').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: false,
    fade: true,
    adaptiveHeight: true,
    asNavFor: '.slider-nav'
});
$('.slide-4thumbs').slick({
    infinite: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    dots: true,
    arrow: false
});
$('.slide-authors').slick({
    variableWidth: true,
    slidesToScroll: 3,
    infinite: true
});
$('.slide-tags').slick({
    variableWidth: true,
    slidesToScroll: 3
});
$('.slider-nav .slick-track').each(function () {
    if ($(this).children().length < 7) {
        $(this).addClass('disabled');
    }
});
$(() => {
    //convert time
    let time = $('#TimeAgo i').attr("data-hidTime");
    $('span#TimeAgo').append(TimeSince(time));
    let lastScrollTop = 0;
    $(window).scroll(function (event) {
        let st = $(this).scrollTop();
        if (st > lastScrollTop) {
            $('.header').css({"position": 'static'})
        } else {
            $('.header').css({"position": 'sticky', 'z-index': "1000", 'top': 0})
        }
        lastScrollTop = st;
    });
    // $(".modal").modal("hide");
    // //multi modal show up
    $(document).on('show.bs.modal', '.modal', function () {
        $("body").addClass("modal-open");
        let zIndex = 1040 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function () {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
        if (!$(this).is($("#stickerModal")) && !$(this).is($("#successModal")) && !$(this).is($("#shareModal"))) {
            $('.modal').not($(this)).modal('hide');
        }
        $(".modal-content .lazyload").lazyload({
            threshold : 200,
        });
    });
    $(".lazyload").lazyload({
        threshold : 200,
    });
    setTimeout(function () {
        $(".modal-content .lazyload").lazyload({
            threshold: 200,
        });
    },500);
    //
    // // multi modal hide
    // $('.modal').on("hidden.bs.modal", function (e) {
    //     if ($('.modal:visible').length) {
    //         $('.modal-backdrop').first().css('z-index', parseInt($('.modal:visible').last().css('z-index')) - 10);
    //         $('body').addClass('modal-open');
    //     }
    // });
});
