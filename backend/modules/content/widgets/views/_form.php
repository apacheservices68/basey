<?php

use trntv\filekit\widget\Upload;
use kartik\datetime\DateTimePicker;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\web\JsExpression;
use rmrevin\yii\fontawesome\FAS;

/**
 * @var yii\web\View $this
 * @var common\models\Article $model
 * @var common\models\ArticleCategory[] $categories
 */
?>

<?php $form = ActiveForm::begin([
    'enableClientValidation' => false,
    'enableAjaxValidation'   => true,
]) ?>
<div class="row">
	<div class="col-sm-8">
		<div class="card">
			<div class="card-body">
                <?php echo $form->errorSummary($model) ?>

                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'description')->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'excerpt')->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'slug')
                    ->hint(Yii::t('backend', 'If you leave this field empty, the slug will be generated automatically'))
                    ->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'category_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $categories,
                    'id',
                    'title'
                ), ['prompt' => '']) ?>

                <?php /*echo $form->field($model, 'body')->widget(
                \yii\imperavi\Widget::class,
                [
                    'plugins' => ['fullscreen', 'fontcolor', 'video'],
                    'options' => [
                        'minHeight' => 400,
                        'maxHeight' => 400,
                        'buttonSource' => true,
                        'convertDivs' => false,
                        'removeEmptyTags' => true,
                        'imageUpload' => Yii::$app->urlManager->createUrl(['/file/storage/upload-imperavi']),
                    ],
                ]
            )*/ ?>
                <?php
                echo \lib\components\editor\froalar\FroalarEditorWidget::widget([
                    'model'         => $model,
                    'attribute'     => 'body',
                    'options'       => [
                        // html attributes
                        'id' => 'content'
                    ],
                    'clientOptions' => [
                        'toolbarInline'       => false,
                        'height'              => 700,
                        'theme'               => 'royal', //optional: dark, red, gray, royal
                        'language'            => 'vi', // optional: ar, bs, cs, da, de, en_ca, en_gb, en_us ...
                        'imageUploadParam'    => 'file',
                        'imageUploadURL'      => Yii::$app->urlManager->createUrl(['/file/storage/upload-imperavi']),
                        'imageManagerLoadURL' => env('API_HOST_INFO') . env('FILE_STORAGE_MANAGER_ALIAS'),
                        'toolbarButtons'      => ['bold', 'italic', 'underline', 'strikeThrough', 'subscript', 'superscript', 'fontFamily',
                                                  'fontSize', '|', 'color', 'specialCharacters', '|', 'paragraphFormat', 'align', 'formatOL',
                                                  '|', 'insertVideo', 'insertImage', 'getPDF', 'fontAwesome', 'alert',
                                                  'formatUL', 'outdent', 'indent', '-', 'insertLink', 'popupBrowseImage', 'popupBrowseVideo', 'insertTable',
                                                  '|', 'quote', 'insertHR', 'undo', 'redo', 'clearFormatting', 'selectAll', 'html', 'imageCustom', '|', 'popupInsertRelatedObject', 'embedly',
                                                  'backgroundColor'],
                        'quickInsertButtons'  => ['image', 'video', 'embedly', 'table'],
                    ]
                ]);
                ?>

                <?php echo $form->field($model, 'thumbnail')->widget(
                    Upload::class,
                    [
                        'url'             => ['/file/storage/upload'],
                        'maxFileSize'     => 5000000, // 5 MiB,
                        'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png)$/i'),
                    ]
                ) ?>

                <?php echo $form->field($model, 'attachments')->widget(
                    Upload::class,
                    [
                        'url'              => ['/file/storage/upload'],
                        'sortable'         => true,
                        'maxFileSize'      => 10000000, // 10 MiB
                        'maxNumberOfFiles' => 10,
                    ]
                ) ?>

                <?php echo $form->field($model, 'view')->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'status')->checkbox() ?>

				<div class="border border-secondary rounded p-1" style="width:320px">
                    <?php echo $form->field($model, 'published_at')->widget(
                        DateTimePicker::class,
                        [
                            'type'          => DateTimePicker::TYPE_INLINE,
                            'pluginOptions' => [
                                'format'       => 'yyyy-mm-dd HH:mm:ss',
                                'showMeridian' => true,
                                'todayBtn'     => true,
                            ]
                        ]
                    ) ?>
				</div>
			</div>
			<div class="card-footer">
                <?php echo Html::submitButton(
                    $model->isNewRecord ? FAS::icon('save') . ' ' . t('backend', 'Create') : FAS::icon('save') . ' ' . Yii::t('backend', 'Save Changes'),
                    ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
                ) ?>
			</div>

            <?php
            $js = <<<JS
    var objectAttachments = {
        template: function(type) {
            var html = "";
                html += "<li class=\"attachment\" data-id=\"{id}\">";
                if (type.indexOf("image") == 0) {
                    html += "<div class=\"attachment-item-wrapper\">";
                } else {
                    html += "<div class=\"attachment-item-wrapper file\">";
                }

                html += "<input type=\"hidden\" name=\"upload_id_resource_upload_{key}_link[]\" value=\"{rawUrl}\" />";
                html += "<input type=\"hidden\" name=\"upload_id_resource_upload_{key}_resid[]\" value=\"{id}\" />";
                html += "<input type=\"hidden\" name=\"upload_id_resource_upload_{key}_type[]\" value=\"{type}\" />";
                html += "<input type=\"hidden\" name=\"upload_id_resource_upload_{key}_note[]\" value=\"{region}\" />";
                html += "<input type=\"hidden\" name=\"upload_id_resource_upload_{key}_enable[]\" value=\"1\" class=\"check-enable-{region}\"/>";

                html += "<div class=\"attachment-item-thumbnail-wrapper\">";

                html += "<div class=\"centered\">";
                html += "<img class=\"attachment-item-thumbnail\" src=\"{thumbUrl}\">";
                html += "</div>";

                if (type.indexOf("image") == -1) {
                    html += "<span class=\"file-extension\">{extension}</span>"
                }

                html += "</div>";
                html += "<div class=\"attachment-item-details\">";
                html += "<div class=\"actions\">";
                if (type.indexOf("image") == 0) {
                    html += "<a class=\"btn btn-small btn-raised btn-danger btn-insert-image-by-size-into-post\" {additionData} style=\"float: left;\">Chèn ảnh</a>";
                    html += "<label class=\"radio img-attr\"><input name=\"radio_thumbnail[]\" value=\"{id}\" type=\"radio\" {thumbChecked}> Ảnh đại diện</label>";
                    html += "<label class=\"checkbox img-attr\"><input name=\"check_slideshow[]\" value=\"{id}\" type=\"checkbox\" {slideshowChecked}> Slideshow</label>";
                    html += "<label class=\"radio img-attr\"><input name=\"radio_poster[]\" value=\"{id}\" type=\"radio\" {posterChecked}> Poster</label>";
                } else if (type.indexOf("video") == 0) {
                    html += "<a class=\"btn btn-small btn-raised btn-danger\" data-click=\"insert-into-post\" {additionData} style=\"float: left;\">Chèn file</a>";
                    html += "<label class=\"checkbox img-attr\"><input name=\"check_logo[]\" value=\"{id}\" type=\"checkbox\" checked> Logo</label>";
                    html += "<label class=\"radio img-attr\"><input name=\"radio_poster[]\" value=\"{id}\" type=\"radio\" {posterChecked}> Poster</label>";
                } else {
                    html += "<a class=\"btn btn-small btn-raised btn-danger\" data-click=\"insert-into-post\" {additionData} style=\"float: left;\">Chèn file</a>";
                }
                html += "<a class=\"btn btn-small btn-raised btn-default btn-resource-remove\" {additionData}>Xóa</a>";
                html += "</div>";

                if (type.indexOf("video") == 0) {
                    html += "<div class=\"form-inline mb-3\">";
                    html += "<div class=\"col-md-6\" style=\"float:left;\">";
                    html += "<textarea name=\"obj_res_desc[{id}][{region}]\" placeholder=\"Chú thích cho file này.\" rows=\"2\">{description}</textarea>";
                    html += "</div><div class=\"col-md-4\" style=\"float:left;\">";
                    html += "<input type=\"text\" name=\"obj_res_file_thumb[{id}][{region}]\" style=\"margin-top:20px;\" placeholder=\"Ảnh đại diện cho file này.\" value=\"{fileThumb}\" class=\"form-control\"></div><div class=\"col-md-2\"><a class=\"add-on btn btn-raised btn-warning\" href=\"#new-resource\" style=\"cursor:pointer;\" role=\"button\" data-bs-toggle=\"modal\" data-thumb-video-id=\"{id}\" is-data-thumb-video-modal=\"1\" onClick=\"loadResourceForm($(this));\">Chọn</a></div>";
                    html += "</div>";
                } else {
                    html += "<textarea name=\"obj_res_desc[{id}][{region}]\" placeholder=\"Chú thích cho file này.\" rows=\"4\">{description}</textarea>";
                }

                html += "</div>";
                html += "</div>";
                html += "<div class=\"clear\"></div>";
                html += "</li>";
            return html;
        },
        rebuildJs: function(region, key) {
            var objectHandler = this;

            // remove file trigger
            $(".btn-resource-remove").off("click").on("click", function (e) {
                var obj = $(this);
                var checkAvartar = $(this).parents("li.attachment").children('.attachment-item-wrapper')
                    .children('.attachment-item-details').children('.actions')
                    .children('label.radio.img-attr')
                    .children('input[name="radio_thumbnail[]"]:checked');
                if(checkAvartar.length == 0){
                    $(this).parents("li.attachment").fadeOut(300, function () {
                        $(this).remove();
                        objectHandler.updateItemAmount(obj.data('res-region'), obj.data('res-key'), "decrease");
                    });
                } else {
                    alert('Ảnh đang là ảnh đại diện. \\n Vui lòng chọn ảnh khác làm ảnh đại diện để bỏ ảnh này.')
                }
            });

            $("a[data-click=insert-into-post]").off("click").on("click", function (e) {
                var obj = $(this);
                var item = {
                    resId: obj.data('res-id'),
                    resRegion: obj.data('res-region'),
                    resUrl: obj.data('res-url'),
                    resType: obj.data('res-type')
                };
                var description = $("textarea[name='obj_res_desc[" + item.resId + "][" + item.resRegion + "]']").val();
                var logo = $("input[name='check_logo[]'][value=" + item.resId + "]:checked").length > 0 ? true : false;
                var fileThumb = item.resType.indexOf("video") == 0 ? $("input[name='obj_res_file_thumb[" + item.resId + "][" + item.resRegion + "]']").val() : '';
                objectAttachments.bindCKEditor(item.resType, item.resUrl, description != undefined ? description : '', false, logo, fileThumb);
            });

        },
        updateItemAmount: function(region, key, mode) {
            var currentItemAmount = $("#resource_upload_" + region + "_" + key + "_current_upload_count");
            if (mode == 'increase') {
                currentItemAmount.val(parseInt(currentItemAmount.val()) + 1);
            } else {
                currentItemAmount.val(parseInt(currentItemAmount.val()) - 1);
            }
            $('a[href="#' + region + '_' + key + '_box"] span.badge').html(currentItemAmount.val());
        },
        bindResource: function(region, key, type, id, link, description, resize, settings, isInsertIntoEditor) {
            var objectHandler = this;
            var itemHtml = this.template(type).replaceAll("{description}", description).replaceAll("{id}", id).replaceAll("{rawUrl}", resize.raw).replaceAll("{type}", type).replaceAll("{region}", region).replaceAll("{key}", key);
            var additionData = [];
            if (type.indexOf("image") == 0) {
                var thumbUrl = resize[settings.size], insertUrl = resize[settings.size];
                itemHtml = itemHtml.replaceAll("{thumbChecked}", settings.isThumbnail == true ? "checked" : "").replaceAll("{slideshowChecked}", settings.slideshow ? "checked" : "").replaceAll("{posterChecked}", settings.isPoster ? "checked" : "");
                for (var i in resize) {
                    additionData.push('data-size-' + i + '="' + resize[i] + '"');
                }
            } else {
                var insertUrl = link;
                itemHtml = itemHtml.replaceAll("{extension}", link.split('.').pop()).replaceAll("{posterChecked}", settings.isPoster ? "checked" : "");
                if (type.indexOf("video") == 0) {
                    itemHtml = itemHtml.replaceAll("{fileThumb}", settings.fileThumb);
                    additionData.push('data-res-file-thumb="' + settings.fileThumb + '"');
                }
                additionData.push('data-res-url="' + link + '"');
                var thumbUrl = '/app_assets/img/fileTypes/' + type.split('/')[0] + '.png';
            }
            additionData.push('data-res-id="' + id + '"');
            additionData.push('data-res-region="' + region + '"');
            additionData.push('data-res-type="' + type + '"');
            additionData.push('data-res-key="' + key + '"');
            itemHtml = itemHtml.replaceAll("{additionData}", additionData.join(" "));
            itemHtml = itemHtml.replaceAll("{thumbUrl}", thumbUrl);

            $("#" + region + "_" + key + "_resource_list").prepend(itemHtml);
            objectHandler.updateItemAmount(region, key, "increase");
            if (isInsertIntoEditor) {
                objectHandler.bindCKEditor(type, insertUrl, description, settings.box);
            }

            objectHandler.rebuildJs(region, key);
        },
        bindResources: function(items , isInsertIntoEditor ) {
            var objectHandler = this;
            items.forEach(function(item) {
                var key = (item.type.indexOf("image") == 0) ? "slideshow" : "file";
                var de = item.description;
                objectHandler.bindResource("main", key, item.type, item.id, item.url, de , item.resize, item.settings, isInsertIntoEditor );
            });
        },
        bindCKEditor: function(type, url, description, isBox, isLogo, fileThumb , id) {
            if (type.indexOf("image") == 0) {
                var html = '';
                if (isBox) {
                    /*if(id){
                        var prefix = '<div class="wrapper-img img-{type}">';
                        var keygen = id.split("_");
                        var _type;
                        switch(keygen[1]){
                            case 'normal':
                                _type = "b";
                            break;
                            case 'resize':
                                _type = "m";
                                break;
                            case 'full':
                                _type = "full";
                                break;
                            case 'right':
                                _type = "right";
                                break;
                            case 'left':
                                _type = "left";
                                break;
                        }
                        if(_type != undefined){
                            html += prefix.replaceAll("{type}" , _type);
                        }
                    }
                    html += '<table border="0" align="center" cellpadding="0" cellspacing="0" class="desc_image slide_content"><tbody>';
                    html += '<tr><td><img alt="'+description+'" src="{url}" class="ck_image" /></td></tr>';
                    if(id){
                        if(_type != undefined){
                            html = html.replace(/class\=\"ck_image\"/,"");
                        }
                    }
                    html += '<tr><td class="ck_legend caption">{description}</td></tr>';
                    html += '</tbody></table><br>';
                    if(id){
                        if(_type != undefined){
                            html += '<span>[Place_Your_Desc_Here]</span>';
                            html += '</div><p>&nbsp;</p>';
                        }
                    }*/
                    html = '<img src="{url}" class="rounded mx-auto d-block" data-id={id}  alt="{description}" />';
                    html = html.replaceAll("{url}", url).replaceAll("{description}", description).replaceAll("{id}",id);
                } else {
                    // html = '<img alt="'+description+'" src="{url}" class="ck_image" />'.replaceAll("{url}", url);
                    html = '<img class="rounded mx-auto d-block" alt="'+description+'" src="{url}" />'.replaceAll("{url}", url);
                }
            } else if (type.indexOf("video") == 0) {
                var unqid = Math.round(new Date().getTime() + (Math.random() * 100));
                var logo = (isLogo === true) ? "" : ' logo="false"';
                var videoThumb = (fileThumb != undefined && fileThumb != '') ? ' thumb="' + fileThumb + '"' : '';
                var html = '<p>[VIDEO id="' + unqid + '"' + logo + videoThumb +' alt="' + description.replaceAll('"', '\\"') + '"]' + url + '[/VIDEO]</p><p></p>';
            } else if (type.indexOf("audio") == 0) {
                var unqid = Math.round(new Date().getTime() + (Math.random() * 100));
                var html = '<p>[AUDIO id=' + unqid + ' alt="' + description + '"]' + url + '[/AUDIO]</p><p></p>';
            } else {
                var html = '';
            }
            console.log(html);
            
            $('.redactor-editor').append(html);
            var content = FroalaEditor('#content').html.get();
            FroalaEditor('#content').html.set(content+ html);
        }
    }
    
    $(document).on("click",".btn-insert-into-from-modal", function(e) {
        e.preventDefault();
        var isInsertToCkeditor = ($(this).data('insert').toString() == "post-and-resource") ? true : false;
        var tempText = $(this).html();
        $(this).html("<img src=\"/img/oval.svg\" width=\"20\">  Đang xử lý ...").attr("disabled", "disabled");
        var modal = $('#new-resource');
        var currentActiveIframe = $(this).parents('.modal-content').find(".tab-pane.active iframe");
        if (currentActiveIframe != undefined && currentActiveIframe.length > 0) {
            var iframeObject = document.getElementById(currentActiveIframe[0].id).contentWindow.resourceObject;
            // IMPORTANT: check submit and update data into selected items
            if (iframeObject.autoSaveWhenInsert) {
                iframeObject.submitChangedData();
            }
            var selectedItems = iframeObject.selectedItems;
            objectAttachments.bindResources(selectedItems, isInsertToCkeditor );
            iframeObject.reset();
        }
        $(this).html(tempText).removeAttr("disabled");
        modal.modal("hide");
    });

    $('#res-tabs a').click(function (e) {
        e.preventDefault();
        $(this).tab('show');
    });
    // insert iframe html if iframe is not exist when tab is activated
    $('#res-tabs a').on('show.bs.tab', function (e) {
        var modal = $('#new-resource');
        var h = modal.height();
        var iframeHeight = h - 130;
        var iframeUrl = $(this).data("url");
        var iframe = modal.find(e.target.hash).find("iframe");
        if (iframe == 'undefined' || iframe.length == 0) {
            $("#new-resource").find(".modal-body").find(e.target.hash).html("<iframe id='"+modal.find(e.target.hash)[0].id+"_frame'  src='" + iframeUrl + "' width='100%' height='100%' frameborder='0' allowtransparency='true'></iframe>");
        }
    });
    
    // select upload tab onload
    var selectedTab = "#upload_tab";
    $('#res-tabs a[href="'+selectedTab+'"]').removeClass("active").tab('show');
    $(function() {
        
        FroalaEditor.DefineIcon('alert', {NAME: 'info', SVG_KEY: 'help'});
        FroalaEditor.RegisterCommand('alert', {
            title: 'Hello',
            focus: false,
            undo: false,
            refreshAfterCallback: false,
        callback: function () {
            openResource('image');
        }
    });
  
//        $.FroalaEditor.DefineIcon('popupBrowseVideo', {NAME: 'video-camera'});
//        $.FroalaEditor.RegisterCommand('popupBrowseVideo', {
//            title: 'Insert Video',
//            focus: true,
//            undo: true,
//            refreshAfterCallback: false,
//            callback: function () {
//                openResource('video');
//            }
//        });
//
//
//
//        // Define an icon.
//        $.FroalaEditor.DefineIcon('insertImage', { NAME: 'image'});
//
//        // Define a button.
//        $.FroalaEditor.RegisterQuickInsertButton('insertImage', {
//            // Icon name.
//            icon: 'insertImage',
//            focus: true,
//            undo: true,
//            title: 'Insert Image',
//
//            // Callback for the button.
//            callback: function () {
//                openResource('image');
//            },
//
//        });
//
//        $.FroalaEditor.DefineIcon('insertVideo', { NAME: 'film'});
//        // Define a button.
//        $.FroalaEditor.RegisterQuickInsertButton('insertVideo', {
//            // Icon name.
//            icon: 'insertVideo',
//            title: 'Insert Video',
//            focus: true,
//            undo: true,
//            refreshAfterCallback: false,
//            // Callback for the button.
//            callback: function () {
//                openResource('video');
//            },
//        });
//
//        $.FroalaEditor.DefineIcon('imageReplace', {NAME: 'retweet'});
//        $.FroalaEditor.RegisterCommand('imageReplace', {
//            title: 'Replace',
//            focus: true,
//            undo: true,
//            refreshAfterCallback: false,
//            callback: function () {
//                var img = this.image.get();
//                img[0].id = 'img_replace';
//                openResource('image');
//            }
//        });
//
//        $.FroalaEditor.DefineIcon('imageRemove', {NAME: 'trash'});
//        $.FroalaEditor.RegisterCommand('imageRemove', {
//            title: 'Remove',
//            focus: true,
//            undo: true,
//            refreshAfterCallback: false,
//            callback: function () {
//                var img = this.image.get();
//                img.closest('.wrapper-img').remove();
//
//
//            }
//        });
//
//        $.FroalaEditor.DefineIcon('videoRemove', {NAME: 'trash'});
//        $.FroalaEditor.RegisterCommand('videoRemove', {
//            title: 'Remove',
//            focus: true,
//            undo: true,
//            refreshAfterCallback: false,
//            callback: function () {
//                var video = this.video.get();
//                video.closest('.wrapper-media').remove();
//            }
//        });
//
//
//        $.FroalaEditor.DefineIcon('popupBrowseImage', {NAME: 'image'});
//        $.FroalaEditor.RegisterCommand('popupBrowseImage', {
//            title: 'Insert Image',
//            icon: 'popupBrowseImage',
//            focus: true,
//            undo: true,
//            refreshAfterCallback: false,
//            callback: function () {
//                openResource('image');
//            }
//        });
//
//        $.FroalaEditor.DefineIcon('videoReplace', {NAME: 'retweet'});
//        $.FroalaEditor.RegisterCommand('videoReplace', {
//            title: 'Replace',
//            focus: true,
//            undo: true,
//            refreshAfterCallback: false,
//            callback: function () {
//                var video = this.video.get();
//                video[0].children[0].id = 'video_replace';
//                openResource('video');
//            }
//        });
//
//        $.FroalaEditor.DefineIconTemplate('icon_design', '<i class="fa fa-[NAME]"></i>');
//        $.FroalaEditor.DefineIcon('related_object_button', {NAME: 'object-group', template: 'icon_design'});
//        $.FroalaEditor.RegisterCommand('popupInsertRelatedObject', {
//            title: 'Thêm 3 tin liên quan',
//            icon: 'related_object_button',
//            focus: true,
//            undo: true,
//            refreshAfterCallback: false,
//            callback: function () {
//                $('#related_modal').modal('show');
//            }
//        });


        function customMedia(media, type, style) {
            if(type == 'image') {
                media.parent().removeClass();
                media.parent().addClass('wrapper-img img-'+style);
            } else {
                media.parent().removeClass();
                media.parent().addClass('wrapper-media video-'+style);
            }
        }   

        function openResource(type = 'all') {
            // $('.resource-tabs a').trigger('click');
            $('#new-resource').modal();
            $('a[href="#library_tab"]').trigger('click');
            $('a[href="#library_tab"]').attr('data-url', '/rs/resource/index?embed=true&mode=list&layout=resource&q=&q1=&type='+type+'&date_from=&date_to=&by=anyone');
            $('#library_tab_frame').attr('src', '/rs/resource/index?embed=true&mode=list&layout=resource&q=&q1=&type='+type+'&date_from=&date_to=&by=anyone');
        }
    });
    function actionResetBtn(){
        $("button[data-thumb-video-btn=true]").remove();
    }
JS;
            $this->registerJs($js, \yii\web\View::POS_END);
            ?>

		</div>
	</div>
	<div class="col-sm-4">
		<div class="card">
			<div class="card-footer">
				<!--                <h5 class="card-title">Special title treatment</h5>-->
				<!--                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>-->
                <?php echo Html::submitButton(
                    $model->isNewRecord ? FAS::icon('save') . ' ' . t('backend', 'Create') : FAS::icon('save') . ' ' . Yii::t('backend', 'Save Changes'),
                    ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
                ) ?>
			</div>
		</div>
		<div class="card">
			<div class="card-body">
				<h5 class="card-title"><?php echo t('backend', 'Utilities'); ?></h5>
				<br>
                <?php echo $form->field($model, 'terms')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $terms,
                    'id',
                    'name'
                ), ['prompt' => t('backend', 'No choice'), 'multiple' => true]) ?>
                <?php echo $form->field($model, 'term')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $terms,
                    'id',
                    'name'
                ), ['prompt' => t('backend', 'No choice')]) ?>

                <?php echo $form->field($model, 'priority')->dropDownList(\common\components\data\ConstantDefine::getAvailablePriorities(), ['prompt' => t('backend', 'No choice')]) ?>

                <?php echo $form->field($model, 'tagNames')->widget(\lib\external\selectize\SelectizeTextInput::class, [
                    // calls an action that returns a JSON object with matched
                    // tags
                    'loadUrl'       => ['tag/list'],
                    'options'       => ['class' => 'form-control'],
                    'clientOptions' => [
                        'plugins'     => ['remove_button'],
                        'valueField'  => 'name',
                        'labelField'  => 'name',
                        'searchField' => ['name'],
                        'create'      => true,
                    ],
                ])->hint(t('backend', 'Use commas to separate tags')) ?>
                <?php echo $form->field($model, 'type')->dropDownList(\common\components\data\ConstantDefine::getAvailableContentType(), ['prompt' => '']) ?>
				<!--                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>-->
			</div>
		</div>
	</div>
</div>
<?php echo $this->render('_resource', []); ?>
<?php ActiveForm::end() ?>
