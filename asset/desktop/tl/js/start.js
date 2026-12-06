/**
 * Website start here
 */
$(window).load(function () {
    $(".art-bar .style").each(function () {
        var a = $(this).width();
        $(this).css("height", a / 2.6);
    });
    if ($(window).width() > 991) {
        if ($('.scroll-top').length > 0) {
            var top = $('.scroll-top').offset().top - parseFloat($('.scroll-top').css('marginTop').replace(/auto/, 0)) - 56;
            var h_1 = $('.scroll-top').outerHeight();
            $(window).scroll(function (evt) {
                var footTop = $('.footer').offset().top - parseFloat($('.footer').css('marginTop').replace(/auto/, 0));
                var maxY = footTop - h_1;
                var y = $(this).scrollTop();
                if (y > top) {
                    if (y < maxY) {
                        $('.scroll-top').addClass('fixed').removeAttr('style');
                    } else {
                        $('.scroll-top').removeClass('fixed').css({
                            position: 'absolute',
                            top: ($('.content').outerHeight() - $('.scroll-top').outerHeight() ) + "px"
                        });

                    }
                } else {
                    $('.scroll-top').removeClass('fixed');
                }
            });
        }
        if ($('.scroll-top-2').length > 0) {
            var top = $('.scroll-top-2').offset().top - parseFloat($('.scroll-top-2').css('marginTop').replace(/auto/, 0)) - 56;
            var h_1 = $('.scroll-top-2').outerHeight();
            $(window).scroll(function (evt) {
                var footTop = $('.list-share').offset().top - parseFloat($('.list-share').css('marginTop').replace(/auto/, 0));
                var maxY = footTop - h_1;
                var y = $(this).scrollTop();
                if (y > top) {
                    if (y < maxY) {
                        $('.scroll-top-2').addClass('fixed').removeAttr('style');
                    } else {
                        $('.scroll-top-2').removeClass('fixed').css({
                            position: 'absolute',
                            top: ($('.inner-ctn').outerHeight() - $('.scroll-top-2').outerHeight() ) + "px"
                        });

                    }
                } else {
                    $('.scroll-top-2').removeClass('fixed');
                }
            });
        }
		/* var location = '<span class="bottom-img"></span>';
		$(".thumb").append(location);
		$(".embed-responsive").append(location);
        $( ".content-hot .art-1" ).each(function( index ){
            var s = $(this).find(".scroll-to");
            var b = $(this).find(".bottom-img");
			var r = $(this).find(".row");
            var topi = s.offset().top - parseFloat(s.css('marginTop').replace(/auto/, 0));
			var footTopi = b.offset().top - parseFloat(b.css('marginTop').replace(/auto/, 0)) ;
            var hi = b.outerHeight();
            $(window).scroll(function (ei) {
                var maxYi = footTopi - hi;
                var yi = $(this).scrollTop();
                if (yi > topi) {
                    if (yi < maxYi) {
                        s.addClass('fixed').removeAttr('style');
                    } else {
                        s.removeClass('fixed').css({
                            position: 'absolute',
                            top: (r.outerHeight() - s.outerHeight() ) + "px"
                        });

                    }
                } else {
                    s.removeClass('fixed');
                }
            });
        });  */
		
    }

    $("table").each(function () {
        if ($(this).find('.caption').length > 0) {
            var wi_ = $(this).find('.caption').width();
            $(this).find('.ck_image').css("width", wi_ + 16);

        }
        else {
            if ($(this).find('.ck_image').width() > $(this).find('.fck').width()) {
                $(this).find('.ck_image').css("width", "100%");

            }
            else {
                $(this).find('.ck_image').css("width", "auto");
            }
        }
    });
});
$(document).ready(function ($) {
    $('ul.dropdown-menu [data-toggle=dropdown]').on('touchstart click', function (ev) {
        // Avoid following the href location when clicking
        ev.preventDefault();
        // Avoid having the menu to close when clicking
        ev.stopPropagation();
        // Re-add .open to parent sub-menu item

        if ($(this).parent().hasClass('open')) {
            $(this).parent().removeClass('open');
        }
        else {
            $(this).parent().addClass('open');
            $(this).parent().find("ul").parent().find("li.dropdown").addClass('open');
        }
    });
    $(".main-nav button.navbar-toggle").on('touchstart click', function () {
        $("#bs-example-navbar-collapse-1").css({
            "overflow-y": "auto",
            "max-height": $(window).height() - $(".navbar-header").height()
        });
    });
   
    gettooltip();
    getlazyload();
    $('select').selectpicker();
    $('.datetimepicker1').datetimepicker({
        format: 'DD/MM/YYYY'
    });
    /* if ($(".btn-action").length > 0) {
     $(".btn-action").click(function () {
     if ($(".layer-menu").hasClass("active")) {
     $(".layer-menu").removeClass("active");
     }
     else {
     $(".layer-menu").addClass("active");
     if (window.innerHeight > $(".layer-menu").height() + $(".header").height()) {
     $(".layer-menu").css("height", "auto");
     }
     else {
     $(".layer-menu").css({"height": window.innerHeight - $(".header").height(), "overflow-y": "auto"});
     }
     }
     });
     } */
    /* if ($(".btn-searchsg").length > 0) {
     $(".btn-searchsg").click(function () {
     if ($(".frm-search-1").hasClass("active")) {
     $(".frm-search-1").removeClass("active");
     }
     else {
     $(".frm-search-1").addClass("active");
     return false;
     }
     });
     } */
    if ($(".btn-top").length > 0) {
        $(window).scroll(function () {
            var e = $(window).scrollTop();
            if (e > 300) {
                $(".btn-top").show()
            } else {
                $(".btn-top").hide()
            }
        });
        $(".btn-top").on('touchstart click', function () {
            $('body,html').animate({
                scrollTop: 0
            })
        });
    }

    if ($(".detail-nav").length > 0) {
        $(window).scroll(function () {
            var e = $(window).scrollTop();
            if (e > 100) {
                $(".list-title-style").show();
                if ($(window).width() > 991) {
                    $(".detail-nav #bs-example-navbar-collapse-1").addClass("hide");
                }
                if ($(window).width() < 991) {
                    $(".detail-header").hide();
                }

            } else {
                $(".list-title-style").hide();
                $(".detail-nav #bs-example-navbar-collapse-1").removeClass("hide");
                if ($(window).width() < 991) {
                    $(".detail-header").show();
                }
            }
        });
        $(".btn-top").on('touchstart click', function () {
            $('body,html').animate({
                scrollTop: 0
            })
        });
    }

    if ($(".slide_content").length > 0) {
        $('.slide_content').each(function () {
            var srcs = $(this).find("img").attr('src');
            if (srcs != undefined) {
                 $(this).attr('href', srcs.replace("i/s626", "i/s1280")); 
                var title_page = $("#object_title").text();
                var caption_ = $(this).find('.ck_legend.caption').text();
                $(this).attr('data-loading-text', caption_);
                $(this).find("img").attr('alt', caption_);
                $(this).attr('data-fancybox-group', 'gallery');
                $(this).attr('title', title_page);

            }
        });


        var detail_url;
        $('.slide_content').fancybox({
            openEffect: 'none',
            closeEffect: 'none',
            prevEffect: 'none',
            nextEffect: 'none',
            closeBtn: false,
            helpers: {
                buttons: {},
                thumbs: {
                    width: 100,
                    height: 100

                }
            },
            beforeLoad: function () {
                detail_url = document.URL;
            },
            afterLoad: function () {
                var toolbar = '<div class="tool-box"><a href="#" title=""></a><ul class="socialbar"><li><iframe src="//www.facebook.com/plugins/like.php?href=' + detail_url + '&amp;width&amp;layout=button&amp;action=like&amp;show_faces=false&amp;share=true&amp;height=21" scrolling="no" frameborder="0" style="border:none; overflow:hidden; height:35px;" allowTransparency="true"></iframe></li></ul></div>';
                $(".fancybox-wrap").append(toolbar);
                var alt = $(this.element).parents().find("#object_title").text();
                $(".tool-box > a").text(alt);


                var tooltitle = '<div class="tool-title"></div>';
                $(".fancybox-wrap").append(tooltitle);
                var title = $(this.element).attr('data-loading-text');
                $(".tool-title").text(title);
            },
            afterShow: function () {
                var wh = $(window).height();
                var imgh = $(".fancybox-image").height();
                if (imgh > wh) {
                    $(".fancybox-image").css({"height": "100%", "width": "auto"});
                }
                else {
                    $(".fancybox-image").css({"height": "auto", "width": "100%", "margin-top": (wh - imgh) / 2});
                }
            }
        });
    }

    if ($(".flexslider-1").length > 0) {
        // store the slider in a local variable
        var $window = $(window),
            flexslider;

        // tiny helper function to add breakpoints
        function getGridSize() {
            return (window.innerWidth < 480) ? 2 :
                (window.innerWidth < 600) ? 2 :
                    (window.innerWidth < 992) ? 2 :
                        (window.innerWidth < 1024) ? 4 : 4;
        }

        $window.load(function () {
            $('.flexslider-1').flexslider({
                animation: "slide",
                animationLoop: false,
                itemWidth: 210,
                itemMargin: 15,
                minItems: getGridSize(), // use function to pull in initial value
                maxItems: getGridSize() // use function to pull in initial value
            });
        });

        // check grid size on resize event
        $window.resize(function () {
            var gridSize = getGridSize();

            flexslider.vars.minItems = gridSize;
            flexslider.vars.maxItems = gridSize;
        });
    }
    $(".btn-image").on('touchstart click', function () {
        $(".frm-share > a").css("color", "#333");
        if ($(".upload-img").hasClass("active")) {
            $(".frm-share .upload").removeClass("active");
            $(".upload-img").removeClass("active");

        }
        else {
            $(".frm-share .upload").removeClass("active");
            $(".upload-img").addClass("active");
            $(this).css("color", "#5cb85c");
        }
    });
    $(".btn-link").click(function () {
        $(".frm-share > a").css("color", "#333");
        if ($(".upload-link").hasClass("active")) {
            $(".frm-share .upload").removeClass("active");
            $(".upload-link").removeClass("active");
        }
        else {
            $(".frm-share .upload").removeClass("active");
            $(".upload-link").addClass("active");
            $(this).css("color", "#5cb85c");
        }
    });
    $(".btn-video").click(function () {
        $(".frm-share > a").css("color", "#333");
        if ($(".upload-video").hasClass("active")) {
            $(".frm-share .upload").removeClass("active");
            $(".upload-video").removeClass("active");
        }
        else {
            $(".frm-share .upload").removeClass("active");
            $(".upload-video").addClass("active");
            $(this).css("color", "#5cb85c");
        }
    });
    if ($(".flexslider-new").length > 0) {
        (function () {

            // store the slider in a local variable
            var $window = $(window),
                flexslider;

            // tiny helper function to add breakpoints
            function getGridSize() {
                return (window.innerWidth < 600) ? 2 :
                    (window.innerWidth < 768) ? 3 :
                        (window.innerWidth < 1080) ? 2 :
                            (window.innerWidth > 1280) ? 2 : 2;
            }


            $window.load(function () {
                $('.flexslider-new').flexslider({
                    animation: "slide",
                    animationSpeed: 400,
                    animationLoop: false,
                    slideshow: true,
                    itemWidth: 210,
                    itemMargin: 1,
                    minItems: getGridSize(), // use function to pull in initial value
                    maxItems: getGridSize(), // use function to pull in initial value
                    start: function (slider) {
                        $('body').removeClass('loading');
                        flexslider = slider;
                    }
                });
            });

            // check grid size on resize event
            $window.resize(function () {
                var gridSize = getGridSize();

                flexslider.vars.minItems = gridSize;
                flexslider.vars.maxItems = gridSize;
            });
        }());
    }
	setNavigation(["ul.navbar-nav li"]); 
});
$(document).on('touchstart click', function () {
    $(".list-cata, .frm-search-1, .layer-menu").removeClass("active");
    $(".frm-search").removeClass("show");
    $("#link-search").removeClass("normal");
});
$('.list-cata, .btn-menu, #link-search,.frm-search,.frm-search-1, .layer-menu, .btn-action').on('touchstart click', function (event) {
    event.stopPropagation();
});
function getlazyload() {

    $("img.lazy").lazyload({
        effect: "fadeIn"
    });
}
function gettooltip() {
    $('[data-toggle="tooltip"]').tooltip();
}
function setNavigation(elements) {
    var path = window.location.pathname;
    var host = "http://" + window.location.host;
    path = path.replace(/\/$/, "");
    path = host + decodeURIComponent(path);

    elements.forEach(function (element, index, array) {
        if (path == host) {
            $(element + ":first-child").addClass('active');
            $(element + ":first-child").addClass('active');
        } else {
            $(element + " a").each(function () {
                var href = $(this).attr('href');
                if (path.substring(0, href.length) == href && href != host) {
                    $(this).parent('li').addClass('active');
                }
            });
            $(element + " a").each(function () {
                var href = $(this).attr('href');
                if (path.substring(0, href.length) == href && href != host) {
                    $(this).parent('li').addClass('active');
                }
            });
        }
    });
}
