class Search {
    constructor() {
        this.prefix = "https://api-betacuoi.tuoitre.vn/ttc/search?";
        this.pageNum = 0;
        this.value = '';
        this.defaultNum = 6;
        this.result = null;
        this.domainCDn = 'https://cuoifly.tuoitre.vn/';
        this.prefixImg = '/320/200/ttc/r/';
        this.prefixImgLazy = '/15/0/ttc/r/';
        this.current = null;
        this.event();
    }
    event() {
        if (location.pathname === '/tim-kiem') {
            let result = location.search.replace(/\?q=(.*)/gm, `$1`);
            if (result == "") {
                alert('Bạn chưa nhập từ khóa');
                $('.title-search').html(`Không tìm thấy kết quả nào ...`);
            } else {
                let t = this;
                $('.title-search').html(`Đang tìm kiếm<div class="spinner-grow" role="status">
                              <span class="sr-only">Loading...</span>
                            </div>`);
                setTimeout(function (e) {
                    t.search(result, 1, () => t.generateResult());
                },1500);
            }
            $(document).on("click", ".btn-more", (e) => {
                this.search(result, this.result.page + 1, () => this.loadMore());
            })
        }
    }

    search(value, pageNum = 1, callback) {
        let url = `${this.prefix}page=${pageNum}&q=${value}&number=${this.defaultNum}`;
        $.ajax({
            url,
            headers: {
                'Authorization': 'Bearer jx76-VNClfMIEZL9sewMJgz0boOHyOJvakUER8ne',
                'Content-Type': 'application/json'
            },
            success: (data) => {
                this.result = data.data;
                callback();
            },
            error: function(e) {
                console.log(e);
            }
        });
    }
    mapDataToArt(content) {
        let href = "/" + content.slug + "-" + content.id + ".html";
        let icon = content.term_primary.name.trim() == 'Video' ? '<i class="icon icon-video"></i>' : '';
        return ` <article class="art-right art-7" data-id="${content.id}">
                            <a class="thumb thumb-274x172" href="${href}" title="${content.title}">
                                <img class="lazyload img-137x99" src="${this.domainCDn+this.prefixImgLazy+content.thumbnail}" data-original="${this.domainCDn+this.prefixImg+content.thumbnail}" style="" alt="${content.title}">
                                ${icon}
                            </a>
                            <div class="des">
                                <h4><a href="${href}" title="">${content.name}</a></h4>
                                <p>${content.excerpt}</p>
                                <ul class="bar">
                                     <li><iframe class="vote" src="` + helper.rederIframe(content.id, content.term_primary) + `"></iframe>
                                    <li><a href="${href}" title=""><i data-linkgetcount="${content.get_count_cmt}" class="icon icon-binhluan-d"></i></a></li>
                                </ul>
                                <span class="time">${helper.timeSince(content.date*1000)}</span>
                            </div>
                        </article>`;
    }

    generateResult() {
        $('.block-new').empty();
        if (this.result.data) {
            let { data, hasNextPage } = this.result;
            $('.title-search').html(`Tìm thấy <strong> ` + this.result.number + ` </strong> kết quả`);
            let btnShowMore = $(`<div id="add_html" class="outer-btn text-center mt-3">
             <a class="button btn-more" title="Xem thêm">Xem thêm</a>
            </div>`);
            data.forEach((content, index) => {
                $('.block-new').append(this.mapDataToArt(content))
            });
            new CountCommentPC();
            $(".lazyload").lazyload({
                threshold : 200,
            });
            if (hasNextPage) {
                $('.block-new').append(btnShowMore);
            } else {
                btnShowMore.remove();
            }
        } else {
            $('.title-search').html(`Không tìm thấy kết quả nào ...`);
        }
    }

    loadMore() {
        if (this.result.data) {
            let { data, hasNextPage } = this.result;
            data.forEach((content, index) => {
                $('#add_html').before(this.mapDataToArt(content))
            });
            new CountCommentPC();
            $(".lazyload").lazyload({
                threshold : 200,
            });
            if (!hasNextPage) {
                $(".btn-more").remove();
            }
        }
    }
}

$(() => {
    new Search();
});