// config  vatiables for comment
const env = {
    typeImage: 'object_image',
    stickerPrefix: '/100/100/sticker/r/',
    stickerDomain: AppConfig.idDomainRsVer2,
    stickerApi: 'https://ttc_comment-ss-hn-1-vccloud.cdn.vccloud.vn',
    actionSendCm: '/api/send-comment-v2',
    actionLikeCm: '/fe/receive-like-comment',
    actionReportCm: '/api/receive-report-comment',
};


$(document).ready(function() {
    new CountComment();
    getApiXuHuong(10);
    isShowcm();
    LoadmoreXuhuong();
    AddAdsListCatr();
    LoadAdsPopup();
    // getCountFbapi();
    // getCountFbCharPage();
});

/*class  count comment*/
class CountComment {
    constructor() {
        this.getCountComment();
        // CountComment.getListComment();
    }

    getCountComment() {
        $('.bar-comment[data-linkgetcount]').each(function(v) {
            let e = $(this);
            let url = 'https://ttc_comment-ss-hn-1-vccloud.cdn.vccloud.vn' + '/' + e.attr('data-linkgetcount');
            let links = e.parents('article').find('a').attr('href');
            $.getJSON(url, function(numberComment) {
                if (numberComment > 0) {
                    e.html(`<a id="toshowcm" data-url="${links}" href="javascript:void(0)" title="">${numberComment} Bình luận</a>`);
                } else {
                    e.html(`<a  id="toshowcm" data-url="${links}" href="javascript:void(0)" title="">0 Bình luận</a>`);
                }
            }).fail((err) => {
                e.html(`<a  id="toshowcm" data-url="${links}" href="javascript:void(0)" title="">0 Bình luận</a>`);
            });
            e.removeAttr('data-linkgetcount');
        });
    }
}

function LoadAdsPopup() {
    $(window).on('shown.bs.modal', function(e) {
        let target_id = e.relatedTarget.dataset.target
        let zone = $('.modal-body').find('zone')
        if (zone.length == 0) {
            AddpendAds(target_id);
        }
    });
    $(window).on("hidden.bs.modal", function() {
        let zone = $('.modal-body').find('.ads-modal')
        zone.each(function(e) {
            $(this).remove()
        })
    });
}

function AddpendAds(id_modal) {
    $(id_modal + ' article.pop').each(function(e) {
        if (e === 1) {
            $(this).before('<div class="ads-modal"><zone id="k9b57jic"></zone></div>')
            arfAsync.push("k9b57jic");
        } else if (e === 4) {
            $(this).before('<div class="ads-modal"><zone id="k9b5823b"></zone></div>');
            arfAsync.push("k9b5823b");
        }
    })
}

function AddAdsListCatr() {
    $('article.list-ads').each(function(e) {
        switch (e) {
            case 1:
                setADsforIdKeyMbile($(this), 'k1hb8i2p')
                break;
            case 4:
                setADsforIdKeyMbile($(this), 'k1hb936o')
                break;
            case 7:
                setADsforIdKeyMbile($(this), 'k2plop67')
                break;
            case 10:
                setADsforIdKeyMbile($(this), 'k8ilx78t')
                break;
            default:
                break;
        }
    })
}

function setADsforIdKeyMbile(id, id_key) {
    $(id).before(`<zone id="${id_key}"></zone><script> arfAsync.push("${id_key}");</script>`);
}

function isShowcm() {
    $(' #togglecm ,.modal-content #togglecm').click(function() {
        let url = $(this).attr('data-url');
        localStorage.setItem("showcms", url);
        location.replace(url)
    })
    setTimeout(() => {
        $(' #toshowcm ,.modal-content #toshowcm').click(function() {
            let url = location.origin + $(this).attr('data-url');
            localStorage.setItem("showcms", url);
            location.replace(url)
        })
    }, 1000)
    let showcm = localStorage.getItem("showcms");
    if (showcm == location.href) {
        $('#commentModal').modal("show");
        localStorage.setItem("showcms", '');
    }
}

function getApiXuHuong(num) {
    $.ajax({
        type: 'GET',
        url: AppConfig.domainCdnHtml + '/' + AppConfig.keyMostView,
        success: function(data) {
            let r = JSON.parse(data);
            renderBlock(r.data, num, '#md_noibat');
            $('#md_noibat').append(` <button id="btn_xuhuong" class="btn-more-down" style="background-size: 55px;"></button>`)
        },
    });
}

function LoadmoreXuhuong() {
    $(document).on('click', '#btn_xuhuong', function() {
        getApiXuHuong(20);
        setTimeout(() => {
            $(".modal-content .lazyload").lazyload({
                threshold: 200,
            });
            $('#btn_xuhuong').hide();
        }, 500)
    })
}

function renderBlock(d, number, select) {
    if (d) {
        let html = '';
        d.map((v, k) => {
            if (k < number) {
                let thumb_lazy = 'https://cuoifly.tuoitre.vn/15/0/ttc/r/' + v.object_thumbnail;
                let thumb = 'https://cuoifly.tuoitre.vn/473/297/ttc/r/' + v.object_thumbnail;
                let links = v.object_url.replace(/http(.*\.vn)/gm, ``);
                let icon = checkIconMb(v);
                html += `<article class="art-3 mb-4 pop">
                        <h3><a href="${links}" title="${v.object_title}">${v.object_title}</a>
                        </h3>
                        <div class="outer-time">
                            <a class="category" href="#"></a>
                        </div>
                        <div class="outer-thumb">
                            <a class="thumbs" href="${links}">
                             ${icon}
                             <img class="lazyload" src="${thumb_lazy}" data-original="${thumb}" alt="${v.object_title}">
                            </a>
                        </div>
                          <div class="detail-comment mt-3">
                            <ul class="wrapper-comment cm-wrap" data-cm="${v.key_cm}">
                            </ul>
                            <div class="comment-write comment-write-1">
                                <div class="txtarea-comment">
                                    <span style="color: #00000070;">Viết bình luận</span>
                                    <span class="btn-sticker"></span>
                                </div>
                            </div>
                        </div>
                    </article>`;
            }
        })
        $(select).html(html);
        $(".modal-content .slide-tags,.slide-tags").not('.slick-initialized').slick({
            variableWidth: true,
            slidesToScroll: 3
        })
        new CountComment();
    }
}

function renderTag(tag, thumb) {
    let html = ''
    if (tag.length != 0) {
        tag.map((v, k) => {
            let slug = `chude/${v.tag_slug}-${v.id}.html`
            html += `<li class="slide-tags-item">
                            <img src="${thumb}" alt="">
                            <a href="${slug}">#${v.tag_name}</a>
                        </li>`
        })
    }
    return html;
}

function checkIconMb(data) {
    let icon = '';
    let result = data.object_slug.replace(/\/.*/gm, ``);
    if (result == 'video') {
        icon = '<i class="icon icon-video"></i>';
    } else if (data.child_objects != [] && data.child_objects.length > 1) {
        icon = '<i class="icon icon-img" style="top: -123px;position: absolute;right: 15px;"></i>';
    }
    return icon;
}

function getCountFbapi() {
    const typehtml = location.pathname.replace(/(.*)(.html)/gm, `$2`);
    const characterPage = location.pathname.replace(/\/(.*)\/.*(.html)/gm, `$1$2`);
    if (typehtml == '.html' && characterPage != 'nhan-vat.html') {
        let token_fb = '496029644264668%7C_wKha-gerLigNalu_5D51_44AEk';
        let getLink = $('.count-like-share').attr('data-url');
        let url = `https://graph.facebook.com/?ids=` + getLink + `&fields=engagement&access_token=` + token_fb;
        $.ajax({
            type: "GET",
            url: url,
            success: function(data) {
                localStorage.setItem("countfb", JSON.stringify(data));
                let countfb = localStorage.getItem("countfb");
                let da = JSON.parse(countfb);
                $.each(da, function(k, item) {
                    let count_like = item.engagement.reaction_count;
                    let count_share = item.engagement.share_count;
                    $('.count-like-share').append(`<li class="bar-love" style="margin-right: auto"><a href="#" title=""><i class="icon icon-heart-s"></i> ` + count_like + `</a></li>`);
                    getCountcmDetail();
                    setTimeout(function() {
                        $('.count-like-share').find('.bar-comment').append(`<a href="javascript:void(0)" title="">` + count_share + ` Chia sẻ</a>`)
                    }, 500);
                });
            },
            error: function(e) {
                let countfb = localStorage.getItem("countfb");
                let da = JSON.parse(countfb);
                $.each(da, function(k, item) {
                    let count_like = item.engagement.reaction_count;
                    let count_share = item.engagement.share_count;
                    $('.count-like-share').append(`<li class="bar-love" style="margin-right: auto"><a href="#" title=""><i class="icon icon-heart-s"></i>` + count_like + `</a></li>`);
                    getCountcmDetail();
                    setTimeout(function() {
                        $('.count-like-share').find('.bar-comment').append(`<a href="javascript:void(0)" title="">` + count_share + ` Chia sẻ</a>`)
                    }, 500);
                });
            }
        });
    }
}

function getCountFbCharPage() {
    const typehtml = location.pathname.replace(/(.*)(.html)/gm, `$2`);
    const characterPage = location.pathname.replace(/\/(.*)\/.*(.html)/gm, `$1$2`);
    if (typehtml == '.html' && characterPage == 'nhan-vat.html') {
        let token_fb = '496029644264668%7C_wKha-gerLigNalu_5D51_44AEk';
        let getLink = $('.author-name').attr('data-url');
        let url = `https://graph.facebook.com/?ids=` + getLink + `&fields=engagement&access_token=` + token_fb;
        $.ajax({
            type: "GET",
            url: url,
            success: function(data) {
                localStorage.setItem("countfbCharacter", JSON.stringify(data));
                let countfb = localStorage.getItem("countfbCharacter");
                let da = JSON.parse(countfb);
                $.each(da, function(k, item) {
                    let count_like = item.engagement.reaction_count;
                    let count_share = item.engagement.share_count;
                    $('.author-count').html(`<i class="icon-author-count"></i>${count_like} lượt thích`);
                });
            },
            error: function(e) {
                let countfb = localStorage.getItem("countfbCharacter");
                let da = JSON.parse(countfb);
                $.each(da, function(k, item) {
                    let count_like = item.engagement.reaction_count;
                    let count_share = item.engagement.share_count;
                    $('.author-count').html(`<i class="icon-author-count"></i>${count_like} lượt thích`);
                });
            }
        });
    }
}

function getCountcmDetail() {
    let url = 'https://ttc_comment-ss-hn-1-vccloud.cdn.vccloud.vn' + '/' + $('.count-like-share').attr('data-countcm');
    $.getJSON(url, function(numberComment) {
        if (numberComment > 0) {
            $('.count-like-share').append(`<li class="bar-comment"><a href="javascript:void(0)" title="">` + numberComment + ` Bình luận</a></li>`);
        } else {
            $('.count-like-share').append(`<li class="bar-comment"><a href="javascript:void(0)" title="">0 Bình luận</a></li>`);
        }
    }).fail(err => {
        $('.count-like-share').append(`<li class="bar-comment"><a href="javascript:void(0)" title="">0 Bình luận</a></li>`);
    })
}


function TimeSince(e) {
    let date = 1e3 * e;
    let seconds = Math.floor((new Date() - date) / 1000);

    let interval = Math.floor(seconds / 31536000);

    if (interval >= 1) {
        return interval + " năm trước";
    }
    interval = Math.floor(seconds / 2592000);
    if (interval >= 1) {
        return interval + " tháng trước";
    }
    interval = Math.floor(seconds / 86400);
    if (interval >= 1) {
        return interval + " ngày trước";
    }
    interval = Math.floor(seconds / 3600);
    if (interval >= 1) {
        return interval + " giờ trước";
    }
    interval = Math.floor(seconds / 60);
    if (interval >= 1) {
        return interval + " phút trước";
    }
    return Math.floor(seconds) + " giây trước";
}

const helper = {
    ARRAY_GLOBAL_COLOR: ['#172b4d', '#5e72e4', '#11cdef', '#2dce89', '#f5365c', '#fb6340', '#bd081c', '#3b5999'],
    //random color for avatar images
    randomColorInArray: (array) => {
        return array[Math.floor(Math.random() * array.length)]
    },
    isVisibleInViewport: (elem) => {
        let y = elem.offsetTop;
        let height = elem.offsetHeight;

        while (elem === elem.offsetParent)
            y += elem.offsetTop;

        let maxHeight = y + height;
        return (y < (window.pageYOffset + window.innerHeight)) && (maxHeight >= window.pageYOffset);

    },
    timeSince: (date) => {
        let seconds = Math.floor((new Date() - date) / 1000);

        let interval = Math.floor(seconds / 31536000);

        if (interval >= 1) {
            return interval + " năm trước";
        }
        interval = Math.floor(seconds / 2592000);
        if (interval >= 1) {
            return interval + " tháng trước";
        }
        interval = Math.floor(seconds / 86400);
        if (interval >= 1) {
            return interval + " ngày trước";
        }
        interval = Math.floor(seconds / 3600);
        if (interval >= 1) {
            return interval + " giờ trước";
        }
        interval = Math.floor(seconds / 60);
        if (interval >= 1) {
            return interval + " phút trước";
        }
        return Math.floor(seconds) + " giây trước";
    },
    //check regex email (email = <input/>)
    isEmail:
        (email) => {
            let regex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/igm;
            return regex.test(email.val());
        },
    //check validate email (email = <input/>)
    checkEmail: email => {
        if (email.val() === "") {
            email.next(".error").text("Hãy nhập Email !").show();
            return false
        } else {
            if (helper.isEmail(email)) {
                email.next(".error").hide();
                return true
            } else {
                email.next(".error").text("Email bạn nhập không đúng !").show();
                return false
            }
        }
    },
    //slide content to show
    renderContent:
        (content, posCut = 10) => {
            if (content === "") {
                return "";
            }
            let lengthContent = content.length;
            if (lengthContent >= posCut * 2) {
                let contentShow = content.slice(0, posCut);
                return `<pre class="ctn-short">${contentShow}...<a><i class="content content-plus" aria-hidden="true"></i></a></pre>
            <pre class="ctn-full" style="display: none">${content}&nbsp;<a><i class="content content-minus" aria-hidden="true"></i></a></pre>`;
            }
            return `<pre>${content}</pre>`;
        },
    //check validate content (content = <input/>)
    checkContent:
        (content, ticker = false) => {
            if (ticker) {
                content.next(".error").hide();
                return true
            } else {
                let contentCookie = helper.getCookie('cm-ttc');
                if (content.val() === "") {
                    content.next(".error").text("Vui lòng nhập bình luận !").show();
                    return false;
                }
                if (contentCookie === content.val()) {
                    content.next(".error").text("Bạn vừa nhập bình luận này rồi !").show();
                    return false;
                }
                let name = content.parents(".comment-box").siblings(".comment-content").find(".comment-name").text();
                let replyFor = `@${name.trim()}`;
                let realContent = content.val().replace(replyFor, "");
                if (realContent.trim() === "") {
                    content.next(".error").text("Vui lòng nhập bình luận !").show();
                    return false
                } else {
                    content.next(".error").hide();
                    return true
                }
            }
        },
    // set cookie
    setCookie:
        (name, comment, duration) => {
            let oldData = helper.getCookie(name);
            if (oldData) {
                oldData = JSON.parse(oldData);
            } else oldData = [];
            oldData.push(comment);
            let date = new Date();
            date.setTime(date.getTime() + (duration * 60 * 1000));
            let expires = "expires=" + date.toUTCString();
            document.cookie = name + "=" + JSON.stringify(oldData) + ";" + expires;
        },
    //set cookie comment
    setCookieComment:
        (name, content, duration) => {
            let date = new Date();
            date.setTime(date.getTime() + (duration * 60 * 1000));
            let expires = "expires=" + date.toUTCString();
            document.cookie = name + "=" + content + ";" + expires;
        },
    // get cookie
    getCookie:
        (name) => {
            let value = document.cookie.match('(^|;) ?' + name + '=([^;]*)(;|$)');
            return value ? value[2] : null;
        },
    // remove emoji in comment's content
    removeEmoji:
        (string) => {
            let regex = /(?:[\u2700-\u27bf]|(?:\ud83c[\udde6-\uddff]){2}|[\ud800-\udbff][\udc00-\udfff]|[\u0023-\u0039]\ufe0f?\u20e3|\u3299|\u3297|\u303d|\u3030|\u24c2|\ud83c[\udd70-\udd71]|\ud83c[\udd7e-\udd7f]|\ud83c\udd8e|\ud83c[\udd91-\udd9a]|\ud83c[\udde6-\uddff]|\ud83c[\ude01-\ude02]|\ud83c\ude1a|\ud83c\ude2f|\ud83c[\ude32-\ude3a]|\ud83c[\ude50-\ude51]|\u203c|\u2049|[\u25aa-\u25ab]|\u25b6|\u25c0|[\u25fb-\u25fe]|\u00a9|\u00ae|\u2122|\u2139|\ud83c\udc04|[\u2600-\u26FF]|\u2b05|\u2b06|\u2b07|\u2b1b|\u2b1c|\u2b50|\u2b55|\u231a|\u231b|\u2328|\u23cf|[\u23e9-\u23f3]|[\u23f8-\u23fa]|\ud83c\udccf|\u2934|\u2935|[\u2190-\u21ff])/g;
            return string.replace(regex, '');
        },
    //make comment holder
    createCommentHolder() {
        return `<div class="item-comment item-comment__holder">
    <div class="comment media">
        <a href="javascript:void(0)" class="img-user ani-bg"></a>
        <div class="media-body">
            <div class="inner-cm">
                <h5 class="mt-0 ani-bg"></h5>
                <pre class="ani-bg"> </pre>
                <pre class="ani-bg"> </pre>
                <div class="tool-like">
                    <span class="ani-bg"></span>
                    <span class="ani-bg"></span>
                    <span class="ani-bg"></span>
                </div>
            </div>
        </div>
    </div>
</div>`
    }

};