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
    var $objectForm = $('#object-form'),
        $termsElem = $objectForm.find('#magazine-terms'),
        $nameInput = $objectForm.find('#magazine-object_name'),
        $slugInput = $objectForm.find('#magazine-object_slug_readable'),
        $titleInput = $objectForm.find('#magazine-object_title'),
        $termInput = $objectForm.find('#magazine-term_primary'),
        $workfollow = $('#workfl'),
        $workfollowButton = $workfollow.find('.btn-submit_form'),
        $whichButton = $objectForm.find('#which_button'),
        $formPerson = $('#magazine-person'),
        nameCount = 0,
        $sapoInput = $objectForm.find('#magazine-object_excerpt'),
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
        $template = '<input type="hidden" name="Magazine[terms_prior][{{term_id}}]" data-term_prior="{{term_id}}" value="{{prior_lev}}">',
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
            title: 'Error',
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
            case "magazine-object_name":
                let strClean = cleanStr($nameInput.val()),
                    slug = strClean.toSlug(false, true, true);
                $titleInput.val(strClean);
                $slugInput.val(slug);
                nameCount = countWords(strClean);
                validateData("Name");
                break;
            case "magazine-object_excerpt":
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
                    validationThumbnailMessage.Message = "Vui lòng chọn 1 Thumbnail ngang";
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
        validateData("Name");
        validateData("Title");
        // validateData("Sapo");
        validateData("Term");
        validateData("Thumbnail");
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
            $loading.hide()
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