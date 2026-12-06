<?php
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\Pjax;

$typePreviewVideo = env('PREVIEW_VIDEO') ? env('PREVIEW_VIDEO') : 'iframe';
echo Html::hiddenInput('file-selected-items', '', ['id' => 'file-selected-items']);
echo Html::beginTag('div', ['class' => 'resource-wrapper row']);
echo Html::beginTag('div', ['class' => 'col']);
Pjax::begin(['id' => 'ajax_resource_list']);
echo ListView::widget([
    'id' => 'resource-list',
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'options' => ['class' => 'row'],
    'itemOptions'=>['class'=>'items col-3 mb-3'],
    'summaryOptions' => ['class' => 'col-12']
]);
Pjax::end();
echo Html::endTag('div');
echo Html::beginTag('div', ['class' => 'col-4', 'id'=>'resource-sidebar']);
echo Html::input('hidden', 'hidPreviewVideoType', $typePreviewVideo);
echo $this->render("_sidebar");
echo Html::endTag('div');
echo Html::endTag('div');

?>

<style>
    .pagination{clear:both;}
    #resource-list .file-name{position: absolute;left: 0;right: 0;margin-top: 1px;border-top: 1px solid #fff;
        padding: 5px;text-overflow: ellipsis;white-space: nowrap;overflow: hidden;}
    #resource-list .checked{position: absolute;top: 0;right: 15px;background-color: #fff;padding: 0 5px 0 5px;display: none;}
    #resource-list .items .item.active .checked {display: block; background-color: #ccc;}
    #resource-list .items .item.active .checked > i {color:#fff;}
    #resource-list .items .item.selected .checked {display: block; background-color: #ccc;}
    #resource-list .items .item.selected .checked > i {color:#e41010;}
    #resource-sidebar .inner-wrapper .file-basic-info .media .media-top .file-image-mini img{max-height: 200px;}
    video {max-width: 100%;height: auto;}
    body{padding:0!important;}
</style>
<?php
$taxonomy = q()->get('taxonomy', '1');
$multiple = $isMultiple ? "true" : "false";
$_token = Yii::$app->request->csrfToken;
$sourcesUrl = env('RESOURCE_OUT_URL');
$sitePath = \backend\modules\resource\components\ResourceWidget::PLAYER_SITE_PATH;
$posterDefault = getDefaultImg();
$this->registerJsFile(Yii::$app->request->baseUrl ."/js/bootbox.min.js", ['position' => \yii\web\View::POS_END]);
$this->registerJsFile(Yii::$app->request->baseUrl ."/js/jquery.sticky.js", ['position' => \yii\web\View::POS_END]);
$js = <<< JS
function resize_rs(id) {
        let img       = $('.img-thumbnail.file-thumb').attr('src');
        let src_iframe = '/rs/resource/resize?img='+ img;
        setTimeout(function() {
            $('#iframe-cropper').attr('src', src_iframe);
            $('#cropImagePop').modal('show');
        }, 100);
}
var resourceObject = {
        ajaxRequestUrl: '/rs/resource/ajax',
        selectedItems: [],
        isMultiple: $multiple,
        selectedItemContainer: "file-selected-items",
        enableImageOptions: $multiple,
        itemFormSelector: ".file-item-form",
        autoSaveWhenInsert: $multiple,
        submitChangedData: function() {

        },
        uniqBy: function(a, key) {
            var seen = {};
            return a.filter(function(item) {
                var k = key(item);
                return seen.hasOwnProperty(k) ? false : (seen[k] = true);
            })
        },
        template: function(mode, extension, isOwner) {
            if (mode == "basic") {
                var html = "";
                html += "<div class=\"card\">";
                html +=     "<div class=\"card-header media-heading\">File #<span class=\"file-id\">{fileID}<input type=\"hidden\" value=\"{fileID}\" id=\"current-selected-id\" /> </span>";
                // html +=         "<a href=\"javascript:;\" class=\"btn btn-raised btn-link btn-edit\"><i class=\"glyphicon glyphicon-edit\"></i> Edit</a>";
                if (isOwner) {
                    html += "<a href=\"javascript:;\" class=\"btn btn-raised btn-link btn-remove\"><i class=\"icon-trash\"></i> Xóa</a>";
                }
                html +=     "</div>"
                if (extension.indexOf("image") == 0) {
                    html +=     "<div class=\"card-body\">";
                    html +=         "<a href=\"javascript:;\" style=\"border:none\" data-url=\"{fileUrl}\" onclick=\"resize_rs({fileID})\" class=\"file-image-mini thumbnail\">";
                    html +=             "<img class=\"img-thumbnail media-object file-thumb\" src=\"{fileUrl}\">";
                    html +=         "</a>";
                    html +=     "</div>";
                    html +=     "<div class=\"card-body media-body\">";
                    html +=         "<p class=\" file-details\">{fileInfo}</p>";
                    html +=     "</div>";
                } else if (extension.indexOf("audio") == 0) {
                    html += "<div class=\"ratio ratio-16x9\">";
                    html += "<iframe class=\"\" src=\"$sitePath/media?app=ttnew&p={pIframe}&title='{titleIframe}'&poster=$posterDefault\" allowfullscreen=\"\"></iframe>";
                    html +="</div>"
                    html += "<p class=\" file-details\">{fileInfo}</p>";
                    // html +=     "<div class=\"card-body media-body\">";
                    // html +=         "<audio controls preload=true><source src=\"{fileUrl}\" type=\""+extension+"\"></source></audio>";
                    // html +=         "<p class=\" file-details\">{fileInfo}</p>";
                    // html +=     "</div>";
                } else if (extension.indexOf("video") == 0) {
                    var typePreview = $("input[name=hidPreviewVideoType]").val();
                    if (typePreview == 'iframe') {
                        html += "<div class=\"ratio ratio-16x9\">";
                        html += "<iframe class=\"\" src=\"$sitePath/media?app=ttnew&p={pIframe}&title='{titleIframe}'&poster=$posterDefault\" allowfullscreen=\"\"></iframe>";
                        html +="</div>"
                        html += "<p class=\" file-details\">{fileInfo}</p>";
                    }
                    if (typePreview == 'videojs') {
                        html += `<video width="100%" height="100%" controls>
                                  <source src="{fileUrl}" type="video/mp4">
                                Your browser does not support the video tag.
                                </video>`;
                        html += "<div class=\"card-body media-body\">";
                        html +=    "<p class=\" file-details\">{fileInfo}</p>";
                        html += "</div>";
                    } 
                    if (typePreview != 'iframe' && typePreview != 'videojs') {
                        html += "<div class=\"ratio ratio-16x9\">";
                        html += "<iframe class=\"\" src=\"$sitePath/media?app=ttnew&p={pIframe}&title='{titleIframe}'&poster=$posterDefault\" allowfullscreen=\"\"></iframe>";
                        html +="</div>"
                        html += "<p class=\" file-details\">{fileInfo}</p>";
                    }
                    // html +=     "<div class=\"card-body media-body\">";
                    // html +=         "<video controls preload=true><source src=\"{fileUrl}\" type=\""+extension+"\"></source></video>";
                    // html +=         "<p class=\" file-details\">{fileInfo}</p>";
                    // html +=     "</div>";
                } else {
                    html +=     "<div class=\"media-left media-top\">";
                    html +=         "<div class=\"object-media file-extension\"><div><div class='d-flex align-items-center justify-content-center'><i class='fas fa-file-alt fa-10x'></i></i></div></div></div>";
                    html +=     "</div>";
                    html +=     "<div class=\"card-body media-body\">";
                    html +=         "<p class=\" file-details\">{fileInfo}</p>";
                    html +=     "</div>";
                }
                html += "</div>";
                    return "<div class=\"file-basic-info\">" + html + "</div>";
            } else if (mode == "public") {
                var html = "";
                html += "<form class=\"card-body file-editable-fields\">";
                html +=     "<div class=\"control-group form-group-sm\">";
                html +=         "<label class=\"col-sm-5 text-muted\">Đường dẫn</label>";
                html +=         "<div class=\"controls\"><input type=\"text\" readonly onClick=\"return select(this);\" class=\"form-control\" value=\"{fileUrl}\"  placeholder=\"Url\"></div>";
                html +=     "</div>";
                html +=     "<div class=\"control-group form-group-sm\">";
                html +=         "<label class=\"col-sm-5 text-muted\">Tên</label>";
                html +=         "<div class=\"controls\"><input type=\"text\" class=\"form-control input-editable-custom title\" name=\"title\" value=\"{fileTitle}\" placeholder=\"Title\"></div>";
                html +=     "</div>";
                html +=     "<div class=\"control-group form-group-sm\">";
                html +=         "<label class=\"col-sm-5 text-muted\">Mô tả</label>";
                html +=         "<div class=\"controls\"><textarea rows=\"3\" class=\"form-control input-editable-custom description\" name=\"description\" placeholder=\"Description\">{fileDescription}</textarea></div>";
                html +=     "</div>";
                html +=     "<div class=\"control-group form-group-sm\" style=\"text-align: right;\">";
                html +=     "<a href=\"javascript:;\" style=\"margin-top: 10px;\" class=\"btn btn-raised btn-info btn-small btn-ajax-save\">Cập nhật</a>";
                html +=     "</div>";
                html += "</form>";
                return "<div class=\"file-public-info card\">" + html + "</div>";
            } else if (mode == "settings") {
                var html = "";
                if (extension.indexOf("image") == 0) {
                    html += "<h4 class=\"\">Attachment Settings</h4>";
                    html += "<div class=\"form-inline\">";
                    html += "<select class=\"attachment-settings form-control\" name=\"size\">";
                    html += "<option value=\"raw\">Cỡ ảnh: Gốc</option>";
                    html += "<option value=\"626\" selected>Cỡ ảnh: Lớn</option>";
                    html += "<option value=\"440\">Cỡ ảnh: Vừa</option>";
                    html += "<option value=\"146\">Cỡ ảnh: Nhỏ</option>";
                    html += "</select>";
                    html += "<select class=\"attachment-settings form-control\" name=\"position\">";
                    html += "<option value=\"none\">Vị trí: Không</option>";
                    html += "<option value=\"left\">Vị trí: Trái</option>";
                    html += "<option value=\"center\" selected>Vị trí: Giữa</option>";
                    html += "<option value=\"right\">Vị trí: Phải</option>";
                    html += "</select>";
                    html += "<label class=\"checkbox-inline img-attr\">";
                    html += "<input class=\"attachment-settings\" name=\"slideshow\" type=\"checkbox\" checked> Slideshow";
                    html += "</label>";
                    html += "<label class=\"checkbox-inline img-attr\">";
                    html += "<input class=\"attachment-settings\" name=\"box\" type=\"checkbox\" checked> Box";
                    html += "</label>";
                    html += "</div>";
                }
                return "<div class=\"file-settings-info\">" + html + "</div>";
            }
        },
        onLoadJs: function(){
            var objectHandler = this;
            objectHandler.unbind();
            objectHandler.rebindSelectedItems();
            $("#resource-list .items .item").on("click", function(e) {
                // check selected mode
                var key = $(this).data("id").toString();
                var idsContainer = $("#" + objectHandler.selectedItemContainer);

                if (objectHandler.isMultiple) {

                    // get current ids arr
                    var ids = idsContainer.val().split(",").filter(function(el) {return el.length != 0});

                    if ($(this).hasClass("selected")) {

                        // remove css class
                        $(this).removeClass("selected").removeClass("active");

                        // remove key from array
                        var index = ids.indexOf(key);
                        ids.splice(index, 1);

                        // add recent selected class to li
                        var recentSelected = ids[ids.length - 1];
                        if (recentSelected != undefined) {
                            $("#resource-list .items .item[data-id=\'"+recentSelected+"\']").addClass("selected");
                            var data = objectHandler.request(parseInt(recentSelected));
                            objectHandler.bind(data);
                        } else {
                            // remove current un-selected values
                            objectHandler.unbind();
                        }
                    } else {

                        // remove all current active and selected item
                        var selectedItems = $("#resource-list .items").find(".item.selected");
                        if (selectedItems != undefined && selectedItems.length > 0) {
                            for(i = 0; i < selectedItems.length; i++) {
                                var selectedItemKey = $(selectedItems[i]).data("id").toString();
                                $("#resource-list .items .item[data-id=\'"+selectedItemKey+"\']").removeClass("selected");
                            }
                        }

                        // add class to selected item
                        $(this).addClass("selected").addClass("active");

                        // bind current selected values
                        var data = objectHandler.request(parseInt(key));
                        if (data !== false) {
                            objectHandler.bind(data);
                        }

                        // prevent duplicate
                        if (ids.indexOf(key.toString()) === -1) {
                            // push key to array to store
                            ids.push(key.toString());
                        }
                    }
                } else {
                    // init an empty ids
                    var ids = [];

                    if ($(this).hasClass("selected")) {
                        $(this).removeClass("selected").removeClass("active");
                        objectHandler.unbind();
                    } else {
                        // remove all current active and selected item
                        var selectedItems = $("#resource-list .items").find(".item.selected");
                        if (selectedItems != undefined && selectedItems.length > 0) {
                            for(i = 0; i < selectedItems.length; i++) {
                                var selectedItemKey = $(selectedItems[i]).data("id").toString();
                                $("#resource-list .items .item[data-id=\'"+selectedItemKey+"\']").removeClass("selected").removeClass("active");
                            }
                        }

                        // add active and selected class to selected item
                        $(this).addClass("active").addClass("selected");

                        // push key to array to store
                        ids.push(key.toString());

                        // bind current selected values
                        var data = objectHandler.request(parseInt(key));
                        if (data !== false) {
                            objectHandler.bind(data);
                        }
                    }
                }

                objectHandler.selectedItems = objectHandler.selectedItems.filter(function(el) {return ids.indexOf(el.id.toString()) !== -1;});
                idsContainer.val(ids.join(","));
            });
            $("#resource-sidebar .inner-wrapper").sticky();
        },
        rebindSelectedItems: function() {
            var objectHandler = this;
            var idsContainer = $("#" + objectHandler.selectedItemContainer);
            var ids = idsContainer.val().split(",").filter(function(el) {return el.length != 0});
            ids.forEach(function(e, i) {
                var item = $("#resource-list .items .item[data-id=\'"+e+"\']");
                item.addClass("active");
                if (i == ids.length - 1) {
                    item.addClass("selected");
                    objectHandler.bind(objectHandler.request(e));
                }
            });
        },
        reset: function() {
            var objectHandler = this;
            $("#" + objectHandler.selectedItemContainer).val('');
            objectHandler.selectedItems = [];
            objectHandler.unbind();
            $("#resource-list .items .item").attr('class', 'col-md-3 col-sm-3 col-12 item border');
        },
        unbind: function() {
            $("#resource-sidebar .inner-wrapper").empty();
        },
        bind: function(rawData) {
            var objectHandler = this;
            //var rawData = objectHandler.request(key);
            var pIframe = (rawData.url).replace('$sourcesUrl/ttnew/r/', '');
            // get basic template
            var fileInfo = "<strong>" + rawData.name + "</strong><br />" + rawData.created_by + " - " + rawData.created_at;
            var basicHtml = objectHandler.template("basic", rawData.type, rawData.isOwner)
                                         .replaceAll("{fileID}", rawData.id)
                                         .replaceAll("{fileUrl}", rawData.url)
                                         .replaceAll("{fileInfo}", fileInfo)
                                         .replaceAll("{pIframe}", pIframe)
                                         .replaceAll("{titleIframe}", rawData.title);
            var publicHtml = objectHandler.template("public", rawData.type, rawData.isOwner)
                                          .replaceAll("{fileUrl}", rawData.url)
                                          .replaceAll("{fileTitle}", rawData.title)
                                          .replaceAll("{fileDescription}", rawData.description);
            var settingHtml = objectHandler.enableImageOptions ?  objectHandler.template("settings", rawData.type, rawData.isOwner) : "";

            // bind file details
            $("#resource-sidebar .inner-wrapper").empty().append(basicHtml).append("<div class=\"clearfix\"></div>").append(publicHtml).append("<div class=\"clearfix\"></div><hr/>").append(settingHtml);

            $("#resource-sidebar .inner-wrapper .file-editable-fields .btn-ajax-save").on("click", function(e) {
                var loadingIndicator = "<img src=\"/img/oval.svg\" width=\"20\">";
                var btn = $(this);
                $.ajax({
                    type: "POST",
                    url: objectHandler.ajaxRequestUrl+ '?id=' + rawData.id + "&taxonomy=" + $taxonomy,
                    data: {
                        title: $(".file-editable-fields .input-editable-custom.title").val(),
                        description: $(".file-editable-fields .input-editable-custom.description").val(),
                        _csrf: '$_token',
                        mode: 'update',
                    },
                    beforeSend: function(e) {
                        btn.html(loadingIndicator + " Saving ...");
                    },
                    success: function(e) {
                        btn.html("Cập nhật");
                        // objectHandler.request(rawData.id);
                    },
                    error: function(e)
                    {
                        btn.html("Cập nhật");
                        alert(e.statusText);
                    }
                });
            });

            // remove button
            $(".btn-remove").on("click", function(e) {
                e.preventDefault();
                var currentId = $("#current-selected-id").val();
                bootbox.confirm("<strong>Bạn có chắc chắn muốn xóa file này khỏi hệ thống ? </strong> <br /> <em>Sau khi xóa file này không thể được phục hồi ! </em>", function(result) {
                    if (result) {
                        formData = "&$_token";
                        $.ajax({
                            type: "POST",
                            url: objectHandler.ajaxRequestUrl + "?id=" + currentId + "&taxonomy=" + $taxonomy,
                            data: {
                                title: $(".file-editable-fields .input-editable-custom.title").val(),
                                description: $(".file-editable-fields .input-editable-custom.description").val(),
                                _csrf: '$_token',
                                mode: 'delete',
                            },
                            success: function(e, xhr) {
                                if (e == "false") {
                                    bootbox.alert("<strong>Bạn không thể xóa file này.</strong><br /><em>Bạn chỉ có thể xóa những files được bạn tải lên trong 1 giờ gần đây !</em>");
                                } else {
                                    var idsContainer = $("#" + objectHandler.selectedItemContainer);
                                    var ids = idsContainer.val().split(",").filter(function(el) {return el.length != 0});
                                    var index = ids.indexOf(currentId);
                                    ids.splice(index, 1);
                                    objectHandler.selectedItems = objectHandler.selectedItems.filter(function(el) {return ids.indexOf(el.id.toString()) !== -1;});
                                    idsContainer.val(ids.join(","));
                                    $.pjax.reload({container:"#resource-list"});
                                }
                            }
                        });
                    }
                });
            });

            // attachment settings
            $(".attachment-settings").on("change", function() {
                var id = $("#current-selected-id").val();
                var el = $(this);
                var BreakException= {};
                try {
                    objectHandler.selectedItems.forEach(function (e, i) {
                        if (e.id == id) {
                            e.settings[el.attr("name")] = (el.attr("type") == "checkbox") ? el.is(":checked") : el.val();
                            objectHandler.selectedItems[i] = e;
                            // break the forEach loop
                            throw BreakException;
                        }
                    });

                } catch (e) {
                    if (e !== BreakException) throw e;
                }
            });

        },
        request: function(key) {
            var objectHandler = this;
            var result;
            $.ajax({
                url: objectHandler.ajaxRequestUrl + "?id=" + key  + "&taxonomy=" + $taxonomy,
                type: "json",
                async: false,
                success: function(e) {
                    e = JSON.parse(e);
                    // remove current old data if exist
                    objectHandler.selectedItems = objectHandler.selectedItems.filter(function(el) {return el.id !== e.id;});
                    // push new data
                    objectHandler.selectedItems.push(e);
                    result = e;
                },
                error: function(e) {
                    result = false;
                }
            });
            return result;
        }
    }
    $(document).ready(function(){
        resourceObject.onLoadJs();
    });
    $('#ajax_resource_list').on('pjax:end', function(){
        resourceObject.onLoadJs();
    });
    $(document).ready(function(){
         if(window.innerWidth < 500)
         {
            $("#resource-sidebar .inner-wrapper").unstick();
         }
     });
JS;

$this->registerJs($js, \yii\web\View::POS_END);
?>

<div class="modal fade" id="cropImagePop" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h5 class="modal-title" id="myModalLabel">CẮT ẢNH</h5>
            </div>
            <div class="modal-body">
                <iframe id="iframe-cropper" allowtransparency="true"
                        scrolling="no" style="width: 100vw;min-height:100%;height: 100vh;border:none;overflow-y:hidden;overflow-x:hidden;"></iframe>
            </div>
        </div>
    </div>
</div>


<style>
    .modal-dialog {
        width:100%;
        margin-top: 0;
        height:100%;
        max-width:100%;
    }
    .modal-content {
        height: auto;
        min-height: 100%;
    }
</style>