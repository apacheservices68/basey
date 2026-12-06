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
        $(document).on("keypress", "#searchInput", (e) => {
            this.current = $(e.currentTarget);
            if (e.keyCode === 13) {
                e.preventDefault();
                if (this.current.val() !== this.value) {
                    if (this.current.val()) {
                        this.value = this.current.val().trim();
                        let t = this;
                        $("#searchModal .section-result").html(`<br><p style="margin-bottom: -26px;margin-left: 37px;">Đang tìm kiếm</p><div class="spinner-grow" role="status">
                              <span class="sr-only">Loading...</span>
                            </div>`);
                        setTimeout(function (e) {
                            t.search(t.value,1,()=> t.generateResult());
                        },1500);
                    }
                }
            }
        });
        $(document).on("click","#searchModal .btn-more-down", (e) => {
            let current = $(e.currentTarget);
            this.search(this.value,this.result.page+1,()=>this.loadMore(current));
        })
    }

    search(value,pageNum = 1,callback) {
        let url = `${this.prefix}page=${pageNum}&q=${value}&number=${this.defaultNum}`;
        $.ajax({
            url,
            headers: {
                'Authorization': 'Bearer jx76-VNClfMIEZL9sewMJgz0boOHyOJvakUER8ne',
                'Content-Type': 'application/json'
            },
            success: (data)=> {
                this.result = data.data;
                callback();
            },
            error: function (e) {
                console.log(e);
            }
        });
    }

    mapDataToArt(content) {
        let href = "/"+content.slug +"-"+content.id+".html";
        let icon = content.term_primary.name.trim() == 'Video' ? '<i class="icon icon-s icon-video"></i>' : '';
        return `<article class="art-left art-left-1" data-id="${content.id}">
                        <a class="thumb" href="${href}">
                            ${icon}
                            <img alt="${content.title}" class="img-144x90 lazyload" src="${this.domainCDn+this.prefixImgLazy+content.thumbnail}" data-original="${this.domainCDn+this.prefixImg+content.thumbnail}"
                                 style="background-image: url('${this.domainCDn + this.prefixImg + content.thumbnail}')">
                        </a>
                        <div class="des">
                            <h4><a href="${href}" title="">${content.name}</a></h4><a class='category'>${helper.timeSince(content.date*1000)}
                            <ul class="bar" style="border-bottom: none">
                                <li class="bar-comment" data-linkgetcount="${content['get_count_cmt']}"><a href="${href} " title=""></a></li>
                            </ul>
                        </div>
                    </article>\`
       `
    }

    generateResult() {
        let wrap = $("#searchModal .section-result");
        wrap.empty();
        let title = $('<p class="title-result">KẾT QUẢ</p>');
        wrap.prepend(title);
        let btnShowMore = $('<button class="btn-more-down" style=" background-size: 55px;"></button>');
        if (this.result.data){
            let {data , hasNextPage } = this.result;
            data.forEach((content,index)=>{
                wrap.append(this.mapDataToArt(content))
            });
            new CountComment();
            $(".lazyload").lazyload({
                threshold : 200,
            });
            if (hasNextPage){
                if (!$("#searchModal .btn-more-down").length){
                    wrap.append(btnShowMore);
                }
            }else {
                btnShowMore.remove();
            }
        }else{
            wrap.append('<h6 class="text-center mt-4 text-gray">Không tìm thấy kết quả nào ...</h6>')
        }
    }

    loadMore(current) {
        if (this.result.data){
            let {data , hasNextPage } = this.result;
            data.forEach((content,index)=>{
                current.before(this.mapDataToArt(content))
            });
            new CountComment();
            $(".lazyload").lazyload({
                threshold : 200,
            });
            if (!hasNextPage){
                $("#searchModal .btn-more-down").remove();
            }
        }
    }
}

$(() => {
    new Search();
});