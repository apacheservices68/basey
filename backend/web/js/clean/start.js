//* hide all elements & show preloader
document.documentElement.className += 'js';
$(document).ready(function () {
    $("a[rel^='prettyPhoto']").prettyPhoto({show_title: true, social_tools: '', deeplinking: false});
    $('.content-box-tabs a').click(function (e) {
        e.preventDefault();
        $(this).tab('show');
    });
    $(".modal-backdrop.fade.in").on("click", function(e) {
        $(".modal").modal("hide");
    });
    // $("#txt_object_slug_readable").on("keyup", function(e) {
    //     $(this).val($(this).val().toSlug(false, true, true));
    //     buildObjectSlug();
    // });
});