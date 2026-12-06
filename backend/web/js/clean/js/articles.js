/* jshint -W003, -W104, -W098, -W117, -W119 */
var Article = (function () {
    'use strict';
    const TERM_ORDER_NOMAL = 0;
    const MAX_WORDS_NAME = 100;
    const MAX_WORDS_SAPO = 250;
    const SEND_TO_ROLE_BUTTON = 1;
    const SEND_TO_PERSON_BUTTON = 2;
    const SAVE_DRAFT_BUTTON = 3;
    const SEND_RELATED_BUTTON = 4;
    const OBJECT_STATUS_PUBLISHED = 1;
    const OBJECT_STATUS_DRAFT = 2;
    const OBJECT_STATUS_PENDING = 3;
    var $objectForm = $('#object-form'),
        $termsElem = $objectForm.find('#article-terms'),
        $nameInput = $objectForm.find('#article-object_name'),
        $slugInput = $objectForm.find('#article-object_slug_readable'),
        $titleInput = $objectForm.find('#article-object_title'),
        $termInput = $objectForm.find('#article-term_primary'),
        $workfollow = $('#workfl'),
        $workfollowButton = $workfollow.find('.btn-submit_form'),
        $whichButton = $objectForm.find('#which_button'),
        $formPerson = $('#article-person'),
        nameCount = 0,
        $sapoInput = $objectForm.find('#article-object_excerpt'),
        sapoCount = 0,
        qs = (function (a) {
            if (a == "") return {};
            var b = {};
            for (var i = 0; i < a.length; ++i) {
                var p = a[i].split('=', 2);
                if (p.length == 1)
                    b[p[0]] = "";
                else
                    b[p[0]] = decodeURIComponent(p[1].replace(/\+/g, " "));
            }
            return b;
        })(location.search.substr(1).split('&')),
        $template = '<input type="hidden" name="Article[terms_prior][{{term_id}}]" data-term_prior="{{term_id}}" value="{{prior_lev}}">',
        validationNameMessage = {IsValid: true, Message: ''},
        validationTitleMessage = {IsValid: true, Message: ''},
        validationSapoMessage = {IsValid: true, Message: ''},
        validationTermMessage = {IsValid: true, Message: ''},
        validationThumbnailMessage = {IsValid: true, Message: ''},
        $removeAlertClass = 'has-error has-success',
        $loading = $('.loading_css3');

    // Init
    _init();

    // Bind events
    $(window).on('load', _initOnLoad);
    $(document).on('click', 'input[name=term_ordered]', setPrimaryTerm);
    $nameInput.on('keyup blur keypress change', checkInput);
    $sapoInput.on('keyup blur keypress change', checkInput);
    $objectForm.on('submit', beforeSubmitForm);
    $workfollowButton.on('click', handleSubmitButton);

    function _init() {
        let strClean = cleanStr($nameInput.val());
        nameCount = countWords(strClean);
        validateData("Name");
        // validateData("Sapo");
    }

    function setPrimaryTerm() {
        $('span.primary_term').addClass('hide');
        $('input[name=term_ordered]:checked').closest('.s2container').find('span.primary_term').removeClass('hide');
    }

    function addOrUpdateTermPriorElement(term_id, prior_lev) {
        var elem = $('input[data-term_prior=' + term_id + ']');
        if (!elem.val()) {
            $objectForm.append(renderTemplate(
                $template,
                {
                    term_id: term_id,
                    prior_lev: prior_lev || 0
                }
            ));
        } else {
            elem.val(prior_lev)
        }
        setPrimaryTerm()
    }

    function _initOnLoad() {
        renderTermsPriorElements();
        setPrimaryTerm();
        iziToast.settings({
            title: 'Lỗi',
            timeout: 3000,
            resetOnHover: true,
            icon: 'ico-error',
            transitionIn: 'flipInX',
            transitionOut: 'flipOutX',
            position: 'topCenter',
            progressBarColor: 'rgb(0, 255, 184)'
        });
    }

    function deleteElementPrior(e) {
        var id = e.params.data.id;
        $('input[data-term_prior=' + id + ']').remove();
        setPrimaryTerm();
    }

    function renderTermsPriorElements() {
        let terms = $termsElem.val(),
            id = qs.id,
            csrfparam = $('meta[name=csrf-param]').attr('content'),
            csrftoken = $('meta[name=csrf-token]').attr('content'),
            data = {};
        data[csrfparam] = csrftoken;
        data.terms = terms;
        data.objectId = id;
        if (terms.length > 0) {
            $.ajax({
                type: 'POST',
                url: appSettings.domain + 'object/object-terms-info',
                data: data,
                success: function (res) {
                    if (res.length > 0) {
                        let list = JSON.parse(res);
                        for (let k in list) {
                            $('span[data-term_id=' + k + ']').text(list[k].name);
                            addOrUpdateTermPriorElement(k, list[k].lev);
                        }
                    }
                }
            })
        }
    }

    function checkInput(cntrl) {
        var $currentInput = $(cntrl.currentTarget),
            id = $currentInput.attr('id');
        switch (id) {
            case "article-object_name":
                let strClean = cleanStr($nameInput.val()),
                    slug = strClean.toSlug(false, true, true);
                $titleInput.val(strClean);
                $slugInput.val(slug);
                nameCount = countWords(strClean);
                validateData("Name");
                break;
            case "article-object_excerpt":
                sapoCount = countWords(cleanStr($sapoInput.val()));
                // validateData("Sapo");
                break;
            default:
                break;
        }
    }

    function contextMenuClicked(text, lev, e) {
        let $wrap = $(e.$trigger),
            $container = $wrap.find('label.s2container'),
            term_id = $container.find('input[name=term_ordered]').val();
        $container.find('span[data-term_id]').text(text);
        addOrUpdateTermPriorElement(term_id, lev);
    }

    function renderTemplate(template, view) {
        if (typeof template !== "string" || typeof view !== "object") return !1;
        for (let k in view) {
            template = template.replaceAll('{{' + k + '}}', view[k]);
        }
        return template;
    }

    function validateData(cntrl) {
        switch (cntrl) {
            case "Name":
                $nameInput.closest('form-group').removeClass($removeAlertClass);
                $nameInput.closest('.input-group').find('.text_count').removeClass('red');
                if (nameCount > MAX_WORDS_NAME || nameCount == 0) {
                    validationNameMessage.IsValid = false;
                    validationNameMessage.Message = `Tên bài viết không được rỗng và nhỏ hơn ${MAX_WORDS_NAME} kí tự`;
                    $nameInput.closest('.form-group').addClass('has-error');
                    $nameInput.closest('.input-group').find('.text_count').addClass('red')
                } else {
                    $nameInput.closest('.form-group').addClass('has-success');
                    validationNameMessage.IsValid = true;
                    validationNameMessage.Message = '';
                }
                $nameInput.closest('.input-group').find('.text_count').text(nameCount);
                break;
            case "Sapo":
                sapoCount = countWords($sapoInput.val());
                $sapoInput.closest('form-group').removeClass($removeAlertClass);
                $sapoInput.closest('.input-group').find('.text_count').removeClass('red');
                if (sapoCount > MAX_WORDS_SAPO || sapoCount == 0) {
                    validationSapoMessage.IsValid = false;
                    validationSapoMessage.Message = `Sapo không được rỗng và nhỏ hơn ${MAX_WORDS_SAPO} kí tự`;
                    $sapoInput.closest('.form-group').addClass('has-error');
                    $sapoInput.closest('.input-group').find('.text_count').addClass('red')
                } else {
                    $sapoInput.closest('.form-group').removeClass('has-error').addClass('has-success');
                    validationSapoMessage.IsValid = true;
                    validationSapoMessage.Message = '';
                }
                $sapoInput.closest('.input-group').find('.text_count').text(sapoCount);
                break;
            case "Title":
                $titleInput.closest('.form-group').removeClass($removeAlertClass);
                if ($titleInput.val().length === '') {
                    validationTitleMessage.IsValid = false;
                    validationTitleMessage.Message = 'Tiêu đề bài viết không được rỗng!';
                    $titleInput.closest('.form-group').addClass('has-error');
                } else {
                    validationTitleMessage.IsValid = true;
                    validationTitleMessage.Message = '';
                    $titleInput.closest('.form-group').addClass('has-success');
                }
                break;
            case "Term":
                let object_term = $termInput.val();
                if (object_term === '' || object_term == '0') {
                    validationTermMessage.IsValid = false;
                    validationTermMessage.Message = 'Vui lòng chọn 1 chuyên mục gốc!';
                } else {
                    validationTermMessage.IsValid = true;
                    validationTermMessage.Message = '';
                }
                break;
            case "Thumbnail":
                if ($("input[name='radio_thumbnail[]']").length === 0 || !$("input[name='radio_thumbnail[]']:checked").val()) {
                    validationThumbnailMessage.IsValid = false;
                    validationThumbnailMessage.Message = "Vui lòng chọn 1 Thumbnail ngang!";
                } else {
                    validationThumbnailMessage.IsValid = true;
                    validationThumbnailMessage.Message = "";
                }
                break;
            default:
                break;

        }
    }

    function cleanStr(str) {
        var normalizedText = str.replace(/(\r\n|\n|\r)/gm, ' ').replace(/^\s+|\s+$/g, '').replace('&nbsp;', ' ');
        return strip(normalizedText);
    }

    function countWords(str) {
        var arrayWords = str.split(/\s+/);
        for (let k in arrayWords) {
            if (arrayWords[k].match(/^([\s\t\r\n]*)$/)) {
                arrayWords.splice(k, 1);
            }
        }
        return arrayWords.length;
    }

    function strip(html) {
        var tmp = document.createElement("div");
        tmp.innerHTML = html;

        if (tmp.textContent == '' && typeof tmp.innerText == 'undefined') {
            return '';
        }

        return tmp.textContent || tmp.innerText;
    }

    function beforeSubmitForm(e) {
        var i = document.getElementById("article-object_status");
        var s = i.options[i.selectedIndex].value;
        if (s == OBJECT_STATUS_PUBLISHED || s == OBJECT_STATUS_DRAFT || s == OBJECT_STATUS_PENDING) {
            validateData("Name");
            validateData("Title");
            // validateData("Sapo");
            validateData("Term");
            // validateData("Thumbnail");
            if (s == OBJECT_STATUS_PUBLISHED && $("input[name=which_button]").val() == OBJECT_STATUS_PUBLISHED) {
                validateData("Thumbnail");
            } else {
                validationThumbnailMessage.IsValid = true;
                validationThumbnailMessage.Message = "";
            }
            if (!validationNameMessage.IsValid || !validationSapoMessage.IsValid
                || !validationTitleMessage.IsValid || !validationTermMessage.IsValid
                || !validationThumbnailMessage.IsValid) {
                e.preventDefault();
                let msg = [];
                if (validationNameMessage.Message !== '') msg.push(validationNameMessage.Message);
                if (validationSapoMessage.Message !== '') msg.push(validationSapoMessage.Message);
                if (validationTitleMessage.Message !== '') msg.push(validationTitleMessage.Message);
                if (validationTermMessage.Message !== '') msg.push(validationTermMessage.Message);
                if (validationThumbnailMessage.Message !== '') msg.push(validationThumbnailMessage.Message);
                iziToast.error({
                    message: msg.join('<br />')
                });
                $loading.hide();
            }
        } else {
            $loading.hide();
        }
    }

    function handleSubmitButton(e) {
        let which_button = $(e.target).data('which_button'),
            flag = true;
        window.onbeforeunload = null;
        $whichButton.val(which_button);
        if (which_button === SEND_TO_PERSON_BUTTON) {
            if ($formPerson.val() === '') {
                iziToast.error({
                    message: 'Vui lòng nhập tên người nhận'
                });
                flag = false;
            }
        }
        if (!flag) {
            e.preventDefault();
        } else {
            $('.loading_css3').show();
            $objectForm.submit();
        }
    }

    return {
        addOrUpdateTermPriorElement: addOrUpdateTermPriorElement,
        deleteElementPrior: deleteElementPrior,
        contextMenuClicked: contextMenuClicked
    }
})();




function getterm() {
    var typeArray = window.location.href.split('/');
    var type = (typeArray[typeArray.length-1]);
    var primary = $("#article-term_primary").val().toString();
    if (primary !== 'undefined' && primary !== '') {
        getTermSlugByApi(primary);
        return $('#article-term_primary').attr('data-slug');
    }
    return '';
}

/*function getterm() {
 var target = $('.selected_terms_inner').children('span');
 if (target.length > 0) {
 for (var i = 0; i < target.length; i++) {
 var e = target[i];
 if ($(e).children(".term_primary")) {
 var name = $(e).children('label').attr('name');
 return name;
 }
 }
 }
 return '';
 }*/

function getSlug(){
    var  slug = $('#article-object_slug').val();
    var arr = slug.split('/');
    var first_term = getterm();
    var tmp = '';
    switch(arr.length){
        case 3:
            tmp = arr.join('/') + (first_term ? first_term + '/' : '/');
            break;
        case 4:
            for(var i=0;i<3;i++){
                tmp+=arr[i]+'/';
            }
            tmp+=first_term?first_term+'/':'';
            break;
        default:
            for(var i=0;i<arr.length-1;i++){
                tmp+=arr[i]+'/';
            }
            break;
    };
    return tmp;
}
function getCompleteSluggable(forceFromName)
{
    var date = getDatePublic();
    var term = getterm();
    var customSlug = $('#article-object_slug_readable').val();
    if (forceFromName !== true && customSlug != 'undefined' && customSlug != "") {
        var object_name = customSlug;
    } else {
        //object_name = $('#article-object_name').val();
        object_name = str2url($('#article-object_name').val());
    }
    var tmp = [];
    if (term) {
        tmp.push(term);
    }
    if (date){
        tmp.push(date);
    }
    if (object_name){
        tmp.push(object_name);
    }
    return tmp.join('/');
}

function buildObjectSlug(forceFromName)
{
    var slug = getCompleteSluggable(forceFromName);
    $('#article-object_slug').val(slug);
    bindCustomSlug(slug);
}

function bindCustomSlug(slug)
{
    var slugArr = slug.split('/');
    if (isNaN(slugArr[slugArr.length - 1])) {
        $('#article-object_slug_readable').val(slugArr[slugArr.length - 1]);
    }
}

function countHtmlWords(data, id_count, max)
{
    var flag = 0;
    if(id_count === '#name_count' || id_count === '#title_count'){
        if(id_count === '#name_count'){
            var content =  $('#article-object_name').val();
            content = content.replace(/\<br\s?\/?\>/g,"");
            content = content.replace(/\s{2,}/g,' ');
            $("#article-object_name").val(content);
            $("#article-object_title").val(content);
        } else {
            var content =  $('#article-object_title').val();
            content = content.replace(/\<br\s?\/?\>/g,"");
            content = content.replace(/\s{2,}/g,' ');
            $("#article-object_title").val(content);
        }
        flag = 1;
    }
    var normalizedText = data.replace(/(\r\n|\n|\r)/gm, ' ').replace(/^\s+|\s+$/g, '').replace('&nbsp;', ' ');
    normalizedText = strip(normalizedText);
    if(flag){
        // Bind object slug
        $('#article-object_slug_readable').val(normalizedText.toSlug(false, true, true));
    }

    var words = normalizedText.split(/\s+/);
    for (var wordIndex = words.length - 1; wordIndex >= 0; wordIndex--) {
        if (words[wordIndex].match(/^([\s\t\r\n]*)$/)) {
            words.splice(wordIndex, 1);
        }
    }

    wordCount = words.length;

    if (data === '') {
        wordCount = 0;
    } else {
        if (max > 0) {
            if(wordCount >= max){
                $(id_count).addClass('red');
            } else {
                $(id_count).removeClass('red');
            }
        }
    }
    $(id_count).text(wordCount);
}

function strip(html)
{
    var tmp = document.createElement("div");
    tmp.innerHTML = html;

    if (tmp.textContent == '' && typeof tmp.innerText == 'undefined') {
        return '';
    }

    return tmp.textContent || tmp.innerText;
}

function getSlugByTitle(data, object_slug, type)
{
    var text = $(object_slug).val();
    current_date = '';
    if (type != 'tagprofile') {
        current_date = getDatePublic();
    }

    var slug = str2url(data);
    if (text == '' || text.indexOf(current_date) == -1) {
        text = current_date +'/'+ slug;
    } else {
        /*var tmp = getSlug();
         text = tmp + slug;*/
        text = getCompleteSluggable();
    }
    $(object_slug).val(text);
}

function packing() {
    window.onbeforeunload = null;
    // $('.loading_css3').show();

    var object_id = $('.object_id_hidden').val();
    var object_title = CKEDITOR.instances.txt_object_name.getData();
    var object_excerpt = CKEDITOR.instances.txt_object_excerpt.getData();
    var object_content = CKEDITOR.instances.ckeditor_content.getData();
    var object_author_name = $('#txt_object_author_name').val();
    if ($('.newspaper_date').length > 0) {
        var object_newspaper_date = $('.newspaper_date').val();
        $('#packing-form').append('<input type="hidden" name="object_newspaper_date_packing" value="' + object_newspaper_date +'" />')
    }

    if ($('.newspaper_type').length > 0) {
        var object_newspaper_type = $('.newspaper_type').val();
        $('#packing-form').append('<input type="hidden" name="object_newspaper_type_packing" value="' + object_newspaper_type +'" />')
    }

    if ($('.newspaper_page').length > 0) {
        var object_newspaper_page = $('.newspaper_page').val();
        $('#packing-form').append('<input type="hidden" name="object_newspaper_page_packing" value="' + object_newspaper_page +'" />')
    }

    var resources = '';
    $('.item_name').each(function(i){
        resources += $(this).children().attr('src');
        if (i < $('.item_name').length - 1) {
            resources += ',';
        }
    })

    $('#object_id_packing').val(object_id);
    $('#object_title_packing').val(object_title);
    $('#object_excerpt_packing').val(object_excerpt);
    $('#object_content_packing').val(object_content);
    $('#object_author_name_packing').val(object_author_name);
    $('#object_resource_packing').val(resources);

    $('#packing-form').submit();
}

function getCurrentDate()
{
    var today = new Date();
    var day = today.getDate() < 10 ? '0' + today.getDate() : today.getDate();
    var month = (today.getMonth() + 1) < 10 ? '0' + (today.getMonth() + 1) : today.getMonth() + 1; //January is 0
    var year = today.getFullYear();
    var hour = today.getHours() > 12 ? today.getHours() - 12 : (today.getHours() < 10 ? '0' + today.getHours() : today.getHours());
    var minute = today.getMinutes() < 10 ? '0' + today.getMinutes() : today.getMinutes();
    var second = today.getSeconds() < 10 ? '0' + today.getSeconds() : today.getSeconds();

    today = day + '/' + month + '/' + year + ' ' + hour + ':' + minute + ':' + second;
    return today;
}

function ChangeType(idType,params ,manual, auto) {
    var id = idType;
    var params = params;
    var manual = manual;
    var auto = auto;
    checkQT(id, params, manual, auto);
    $(id).change(function () {
        checkQT(id,params,manual,auto);
    })
}

function checkQT(idType,params ,manual, auto)
{
    var id = $(idType).val();
    var paramsManual = params + manual;
    var paramsAuto = params + auto;
    if (id == manual) {
        $(paramsManual).show();
        $(paramsAuto).hide();
    } else {
        $(paramsManual).hide();
        $(paramsAuto).show();
    }
}
function setContentList(titleObject, idObject) {
    var current_count=$('#current_content_list_count').html();
    current_count=parseInt(current_count);
    current_count++;
    $('#current_content_list_count').html(current_count.toString());
    var nextli='list_id_content_list_'+idObject;
    var li='<li id=\"'+nextli+'\" class=\"list-group-item\"><input type=\"hidden\" name=\"content_list_title[]\" id=\"input_title_'+nextli+'\" value=\"'+titleObject+'\" /><input type=\"hidden\" name=\"content_list_id[]\" id=\"input_id_'+nextli+'\" value=\"'+idObject+'\" /><a href=\"\" target="_blank">'+titleObject+'</a> - <a href=\"javascript:void(0);\" onClick=\"deleteContentList(\''+nextli+'\');\">Delete</a></li>';
    $('#content_list_manual').append(li);
    return;
}
function onClickManual(form_content_list) {
    $(form_content_list).click(function () {
        $(form_content_list).val('');
    });
}

function deleteContentList(id) {
    var current_count=$('#current_content_list_count').html();
    current_count=parseInt(current_count);
    current_count--;
    if(current_count<0) current_count=0;
    $("#"+id).remove();
    $('#current_content_list_count').html(current_count.toString());
}

function validateSelectedTerms(){
    return true;
}

function validatePublishedTime() {

    var input1 = $("#article-created_at").val();
    var input2 = $("#article-object_date").val();

    // get current time if input2 is empty
    if (input2.length === 0) {
        input2 = moment().format("DD/MM/YYYY H:m");
    }

    var createdTime = moment((input1 === "N/A") ? input2 : input1, "DD/MM/YYYY H:m");
    var publishedTime = moment(input2, "DD/MM/YYYY H:m");

    if (publishedTime.isSame(createdTime) || publishedTime.isAfter(createdTime)) {
        return true;
    }
    return false;
}

smoothScroll = function(target) {
    var scrollContainer = target;
    do { //find scroll container
        scrollContainer = scrollContainer.parentNode;
        if (!scrollContainer) return;
        scrollContainer.scrollTop += 1;
    } while (scrollContainer.scrollTop == 0);

    var targetY = 0;
    do { //find the top of target relatively to the container
        if (target == scrollContainer) break;
        targetY += target.offsetTop;
    } while (target = target.offsetParent);

    scroll = function(c, a, b, i) {
        i++; if (i > 30) return;
        c.scrollTop = a + (b - a) / 30 * i;
        setTimeout(function(){ scroll(c, a, b, i); }, 20);
    }
    // start scrolling
    scroll(scrollContainer, scrollContainer.scrollTop, targetY, 0);
}