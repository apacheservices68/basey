$(document).ready(function() {
    new CommentAllpage;
    cookieLikeComment = JSON.parse(helper.getCookie("like-ttc") ? helper.getCookie("like-ttc") : "[]");
});
class CommentAllpage {
    constructor() {
        initAllpage();
        showpopup();
    }
}
        initAllpage = () => {
            $('.modal-content .cm-wrap[data-cm],.cm-wrap[data-cm]').each((index, article) => {
                let container = $('.modal-content .cm-wrap[data-cm],.cm-wrap[data-cm]')[index]
                let ajaxComments = $.ajax(
                    {
                        url: CommentConfig.domainGetCm + "/" + $(article).attr('data-cm') + "1.json",
                    }
                );
                ajaxComments
                    .done((listComments) => {
                        let list = JSON.parse(listComments);
                        generateBlockComment(list, container);
                    }).fail(err => {
                    // console.log(err);
                })
            });
        }
    generateBlockComment=(list,container)=>{
        let isDetail =$(container).attr('data-detail')
        let link =$(container).parents('article').find('h3').find('a').attr('href')
        if(list.data.length !=0){
            let wrap = $(container).empty();
            let cmid = $(container).attr('data-cm')
            if(list.total>1){
                $(wrap).prev('.more-comment').empty();
                let viewMore = $(`<a href="javascript:void(0)" data-cmid="${cmid}"  data-page="1" class="more-comment">Xem thêm ${list.total-1}  bình luận</a>`);
                wrap.before(viewMore);
            }
            list.data.map((v, k) => {
                if(isDetail=='true'){
                    if (k <2) {
                        wrap.append(`${mapFirstComment(v, k)}`)
                    }
                }else{
                    if (k == 0) {
                        wrap.append(`${mapFirstComment(v, k)}`)
                    }
                }
            })
        }
    }
    mapFirstComment=(comment, index, emoji)=>{
        let userImg = comment.author_name.trim().slice(0, 1).toUpperCase();
        let sticker = comment.sticker ? (comment.sticker.length !== 0 ? `<div class="comment-ticker"><img src="${env.stickerDomain +env.stickerPrefix + comment.sticker.avatar_path}" alt=""/></div>` : "") : "";
        let childComment = comment.child_comments ? (comment.child_comments !== '' ? this.mapDataToChildComment(comment.child_comments, emoji) : "") : "";
        return `<div class="comment" data-id="${comment.id}" style="animation-delay: ${index / 20}s">
                                    <span class="comment-avatar" style="background-color: ${helper.randomColorInArray(helper.ARRAY_GLOBAL_COLOR)}">${userImg}</span>
                                    <div class="comment-media" data-cmid="${comment.id}" data-author="${comment.author_name}">
                                        <div class="comment-content">
                                            <span class="comment-name">
                                            ${comment.author_name}
                                            </span>
                                            <span class="comment-text">
                                             ${helper.renderContent(comment.content, 500)}
                                            </span>
                                            ${sticker}
                                        </div>
                                    </div>
            </div>
    `;
    }
    mapDataToComment=(comment, index = 0)=>{
        let userImg = comment.author_name.trim().slice(0, 1).toUpperCase();
        let sticker = comment.sticker ? (comment.sticker.length !== 0 ? `<div class="comment-ticker"><img src="${env.stickerDomain +env.stickerPrefix + comment.sticker.avatar_path}" alt=""/></div>` : "") : "";
        let childComment = comment.child_comments ? (comment.child_comments !== '' ? this.mapDataToChildComment(comment.child_comments) : "") : "";
        return `<li class="comment comment--parent" data-id="${comment.id}" style="animation-delay: ${index / 20}s">
                                <span class="comment-avatar" style="background-color: ${helper.randomColorInArray(helper.ARRAY_GLOBAL_COLOR)}">${userImg}</span>
                                <div class="comment-media" data-cmid="${comment.id}" data-author="${comment.author_name}">
                                    <div class="comment-content">
                                        <span class="comment-name">
                                        ${comment.author_name}
                                        </span>
                                        <span class="comment-text">
                                        ${helper.renderContent(comment.content, 500)}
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
    mapDataToChildComment=(comments) =>{
        let listChild = "";
        comments.forEach(comment => {
            let userImg = comment.author_name.trim().slice(0, 1).toUpperCase();
            let sticker = comment.sticker ? (comment.sticker.length !== 0 ? `<div class="chosen-ticker"><img src="${env.stickerDomain +env.stickerPrefix + comment.sticker.avatar_path}" alt=""/></div>` : "") : "";
            listChild += `<div class="comment" style="display: none" data-childId="${comment.id}" data-parentId="${comment.parent_id}">
                                <span class="comment-avatar" style="background-color: ${helper.randomColorInArray(helper.ARRAY_GLOBAL_COLOR)}">${userImg}</span>
                                <div class="comment-media" data-cmid="${comment.id}" data-author="${comment.author_name}">
                                    <div class="comment-content">
                                        <span class="comment-name">
                                        ${comment.author_name}
                                        </span>
                                        <span class="comment-text">
                                        ${helper.renderContent(comment.content, 500)}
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
    findCommentLiked=(id)=>{
        return cookieLikeComment.find(comment => comment["comment-id"] === id);
    }
    showpopup=()=>{
        let showcm= localStorage.getItem("showcm");
        if(showcm==location.pathname){
            $('#commentModal').modal("show");
            localStorage.setItem("showcm", '');
        }
    }

$(document).on('click','.more-comment, .txtarea-comment',function () {
    let link = $(this).parents('article').find('h3').find('a').attr('href')
    if(link==undefined){
        $('#commentModal').modal("show");
    }else{
        localStorage.setItem("showcm", link);
        location.replace(link)
    }
})

