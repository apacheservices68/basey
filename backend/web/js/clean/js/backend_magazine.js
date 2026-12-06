/**
 * Created by root on 28/09/2017.
 */
/**
 * Replace all string
 *
 * @param find
 * @param replace
 * @returns {string}
 */
String.prototype.replaceAll = function (find, replace) {
    var str = this;
    var regex = new RegExp(find.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&'), 'g');
    return str.replace(regex, replace);
};

/**
 *
 * @param ucfirst
 * @param fromSlug
 * @param whileTyping
 * @returns {String}
 */
String.prototype.toSlug = function(ucfirst, fromSlug, whileTyping) {
    var str = this;
    str = str.toUpperCase();
    str = str.toLowerCase();
    //For Vietnamese Unicode
    str = str.replace(/[\u00E1\u00E0\u1EA1\u00E2\u1EA5\u1EAD\u0103\u1EAF\u1EB7\u1EA7\u1EB1\u1EA3\u00E3\u1EA9\u1EAB\u1EB3\u1EB5]/g, 'a');
    str = str.replace(/[\u00ED\u00EC\u1ECB\u1EC9\u0129]/g, 'i');
    str = str.replace(/[\u00F3\u00F2\u1ECD\u1ECF\u00F5\u00F4\u1ED1\u1ED3\u1ED9\u1ED5\u1ED7\u01A1\u1EDB\u1EDD\u1EE3\u1EDF\u1EE1]/g, 'o');
    str = str.replace(/[\u00FA\u00F9\u1EE5\u1EE7\u0169\u01B0\u1EE9\u1EEB\u1EF1\u1EED\u1EEF]/g, 'u');
    str = str.replace(/[\u0065\u00E9\u00E8\u1EB9\u1EBB\u1EBD\u00EA\u1EBF\u1EC1\u1EC7\u1EC3\u1EC5]/g, 'e');
    str = str.replace(/[\u00FD\u1EF3\u1EF5\u1EF7\u1EF9]/g, 'y');
    str = str.replace(/[\u0111]/g, 'd');
    str = str.replace(/[\u00E7\u0107\u0106]/g, 'c');
    str = str.replace(/[\u0142\u0141]/g, 'l');
    str = str.replace(/[\u015B\u015A]/g, 's');
    str = str.replace(/[\u017C\u017A\u017B\u0179]/g, 'z');
    str = str.replace(/[\u00F1]/g, 'n');
    str = str.replace(/[\u0153]/g, 'oe');
    str = str.replace(/[\u00E6]/g, 'ae');
    str = str.replace(/[\u00DF]/g, 'ss');

    if (fromSlug == true) {
        str = str.replace(/[-]/g, ' ');
    }

    str = str.replace(/[^a-z0-9\s\'\:\/\[\]_]/g, '');
    str = str.replace(/[\'\:\/\[\]-]+/g, ' ');
    str = str.replace(/[ ]/g, '-');

    if (whileTyping == false) {
        if (str.charAt(str.length - 1) == '-') {
            str = str.substring(0, str.length - 1);
        }

        if (str.charAt(0) == '-') {
            str = str.substring(1, str.length);
        }
    }

    if (ucfirst == true) {
        var c = str.charAt(0);
        str = c.toUpperCase() + str.slice(1);
    }

    return str;
}

/**
 *Convert a string to a Slug String
 *
 **/
function str2url(str,encoding,ucfirst)
{
    str = str.toUpperCase();
    str = str.toLowerCase();
    //For Vietnamese Unicode
    str = str.replace(/[\u00E1\u00E0\u1EA1\u00E2\u1EA5\u1EAD\u0103\u1EAF\u1EB7\u1EA7\u1EB1\u1EA3\u00E3\u1EA9\u1EAB\u1EB3\u1EB5]/g, 'a');
    str = str.replace(/[\u00ED\u00EC\u1ECB\u1EC9\u0129]/g, 'i');
    str = str.replace(/[\u00F3\u00F2\u1ECD\u1ECF\u00F5\u00F4\u1ED1\u1ED3\u1ED9\u1ED5\u1ED7\u01A1\u1EDB\u1EDD\u1EE3\u1EDF\u1EE1]/g, 'o');
    str = str.replace(/[\u00FA\u00F9\u1EE5\u1EE7\u0169\u01B0\u1EE9\u1EEB\u1EF1\u1EED\u1EEF]/g, 'u');
    str = str.replace(/[\u0065\u00E9\u00E8\u1EB9\u1EBB\u1EBD\u00EA\u1EBF\u1EC1\u1EC7\u1EC3\u1EC5]/g, 'e');
    str = str.replace(/[\u00FD\u1EF3\u1EF5\u1EF7\u1EF9]/g,'y');
    str = str.replace(/[\u0111]/g, 'd');
    str = str.replace(/[\u00E7\u0107\u0106]/g,'c');
    str = str.replace(/[\u0142\u0141]/g,'l');
    str = str.replace(/[\u015B\u015A]/g,'s');
    str = str.replace(/[\u017C\u017A\u017B\u0179]/g,'z');
    str = str.replace(/[\u00F1]/g,'n');
    str = str.replace(/[\u0153]/g,'oe');
    str = str.replace(/[\u00E6]/g,'ae');
    str = str.replace(/[\u00DF]/g,'ss');

    str = str.replace(/[^a-z0-9\s\'\:\/\[\]_]/g,'');
    str = str.replace(/[\s\'\:\/\[\]-]+/g,' ');
    str = str.replace(/[ ]/g,'-');

    if (ucfirst == 1) {
        c = str.charAt(0);
        str = c.toUpperCase()+str.slice(1);
    }

    if(str.charAt(str.length-1)=='-'){
        str=str.substring(0, str.length-1);
    }

    if(str.charAt(0)=='-'){
        str=str.substring(1, str.length);
    }

    return str;
}

/**
 *
 * Get the id before @ in an Email Address
 **/
function getIdinEmail(str_email)
{
    var ind=str_email.indexOf("@");
    var my_slice=str_email.slice(0,ind);
    return my_slice
}

/**
 * Copy String From a Text Field to Another Text Field
 */
function CopyString(id_from,id_to,type)
{
    if(type=='slug') {
        $(id_from).keyup(function() {
            $(id_to).val($(id_from).val().trim());
            $(id_to).val(str2url($(id_from).val().trim()));
        });
        $(id_from).change(function() {
            $(id_to).val($(id_from).val().trim());
            $(id_to).val(str2url($(id_from).val().trim()));
        });
    }

    if(type==''){
        $(id_from).keyup(function() {
            $(id_to).val($(id_from).val().trim());
            $(id_to).val($(id_from).val().trim());
        });
        $(id_from).change(function() {
            $(id_to).val($(id_from).val().trim());
            $(id_to).val($(id_from).val().trim());
        });
    }

    if(type=='email'){
        $(id_from).keyup(function() {
            $(id_to).val($(id_from).val().trim());
            $(id_to).val(getIdinEmail($(id_from).val().trim()));
        });
        $(id_from).change(function() {
            $(id_to).val($(id_from).val().trim());
            $(id_to).val(getIdinEmail($(id_from).val().trim()));
        });
    }
}


function WordCountCheck(id_check,id_count,max)
{
    $(id_check).bind('keyup change hover', function() {
        countWords(id_check, id_count, max);
    })
}

function word_count(field, count, max)
{
    var number = 0;
    var matches = $(field).val().match(/\b/g);
    if(matches) {
        number = matches.length/2;
    }
    if(max > 0){
        if(number>=max){
            $(count).addClass('red');
        } else {
            $(count).removeClass('red');
        }
    }
    $(count).text(number);
}

function countWords(id_check, id_count, max)
{
    var s = $(id_check).val();
    if (s == '') {
        number = 0;
    } else {
        s = s.replace(/(^\s*)|(\s*$)/gi,"");
        s = s.replace(/[ ]{2,}/gi," ");
        s = s.replace(/\n /,"\n");

        var number = s.split(' ').length;
        if(max > 0){
            if(number >= max){
                $(id_count).addClass('red');
            } else {
                $(id_count).removeClass('red');
            }
        }
    }
    $(id_count).text(number);
}

function autoResize(object)
{
    var newheight;
    newheight = object.contentWindow.document.body.scrollHeight+100;
    object.height= (newheight) + "px";
}

//chỉ đúng trong trường hợp ngày dịnh dạng theo dd/mm/yyyy
function getDatePublic()
{
    var obj=$(".publish_object_date:first").val();
    if (obj.trim() == '') {
        var today = new Date();
        var dd = today.getDate();
        var mm = today.getMonth() + 1; //January is 0!
        var yyyy = today.getFullYear();
        if (dd < 10) {
            dd = '0' + dd
        }
        if (mm < 10) {
            mm = '0' + mm
        }
        var dateString = yyyy + "" + mm + "" + dd;
        return dateString;
    } else {
        var date = obj.split(" ");
        var tam = date[0].replace('0', '1').replace('0', '1');
        var len = parseInt(tam.replace("-", "").replace("-", "")).toString().length;
        var tam1 = date[0].split('-');
        if (date[0].length == 10 && len == 8 && tam1[2].length == 4)
            return tam1[2] + "" + tam1[1] + "" + tam1[0];
        return false;
    }
}

function getterm() {
    var typeArray = window.location.href.split('/');
    var type = (typeArray[typeArray.length-1]);
    var primary = $("#magazine-term_primary").val().toString();
    if (primary !== 'undefined' && primary !== '') {
        getTermSlugByApi(primary);
        return $('#magazine-term_primary').attr('data-slug');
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
    var  slug = $('#magazine-object_slug').val();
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
    var customSlug = $('#magazine-object_slug_readable').val();
    if (forceFromName !== true && customSlug != 'undefined' && customSlug != "") {
        var object_name = customSlug;
    } else {
        //object_name = $('#magazine-object_name').val();
        object_name = str2url($('#magazine-object_name').val());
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
    $('#magazine-object_slug').val(slug);
    bindCustomSlug(slug);
}

function bindCustomSlug(slug)
{
    var slugArr = slug.split('/');
    if (isNaN(slugArr[slugArr.length - 1])) {
        $('#magazine-object_slug_readable').val(slugArr[slugArr.length - 1]);
    }
}

function countHtmlWords(data, id_count, max)
{
    var flag = 0;
    if(id_count === '#name_count' || id_count === '#title_count'){
        if(id_count === '#name_count'){
            var content =  $('#magazine-object_name').val();
            content = content.replace(/\<br\s?\/?\>/g,"");
            content = content.replace(/\s{2,}/g,' ');
            $("#magazine-object_name").val(content);
            $("#magazine-object_title").val(content);
        } else {
            var content =  $('#magazine-object_title').val();
            content = content.replace(/\<br\s?\/?\>/g,"");
            content = content.replace(/\s{2,}/g,' ');
            $("#magazine-object_title").val(content);
        }
        flag = 1;
    }
    var normalizedText = data.replace(/(\r\n|\n|\r)/gm, ' ').replace(/^\s+|\s+$/g, '').replace('&nbsp;', ' ');
    normalizedText = strip(normalizedText);
    if(flag){
        // Bind object slug
        $('#magazine-object_slug_readable').val(normalizedText.toSlug(false, true, true));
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

    var input1 = $("#magazine-created_at").val();
    var input2 = $("#magazine-object_date").val();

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