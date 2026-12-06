$(document).ready(function(){
    function OldFiger(){
        $('#content').find('.slide_content').each(function (e) {
            let url=$(this).find('img').attr('src');
            let caption =$(this).text();
            let checkcap = caption.trim() !='' ? `<i class="icon icon-img-d">` : '';
            let str=`<figure><img class="figer" src="${url}" alt="${caption}">
                                <figcaption>${checkcap}</i><span>${caption}</span></figcaption>
                            </figure>`;
            $(this).replaceWith(str);
        })
    }
    function NewFiger(){
        $('#content').find('.wrapper-img').each(function (e) {
            let url=$(this).find('img').attr('src');
            let caption =$(this).text();
            let checkcap = caption.trim() !='' ? `<i class="icon icon-img-d">` : '';
            let str=`<figure><img class="figer" src="${url}" alt="${caption}">
                                <figcaption>${checkcap}</i><span>${caption}</span></figcaption>
                            </figure>`;
            $(this).replaceWith(str);
        })
    }
    let d = $('#content').find('table').attr('border');
    if(d==0){
        OldFiger();
    }else {
        NewFiger();
    }
});
