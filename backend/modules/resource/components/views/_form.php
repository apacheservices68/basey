<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use lib\extender\trntv\blueimp\MyFileUpload as FileUpload;

/* @var $this yii\web\View */
/* @var $model common\models\Resource */
/* @var $form yii\widgets\ActiveForm */

$no_video = q()->get('embed') == true ? 1 : 0;
?>
    <style>
        img{max-width: 150px;}
    </style>
    <div class="resource-form">

        <?= FileUpload::widget([
            'model' => $model,
            'attribute' => 'path',
            'url' => ['resource/upload?taxonomy='.q()->get('taxonomy','1') . '&no_video=' . $no_video, 'id'=>$model->id],
            'options' => [
                'accept' => '*',
                'multiple' => true,
            ],
            'clientEvents' => [
                'fileuploaddone' => 'function(e, data) {
                    var value = JSON.parse(data.result).files[0];
                    if(typeof(value.render) != "undefined" && value.render !== null){
//                        fileCount++;
                        $("#thump-upload").prepend(value.render);
                        resourceObject.selectedItems.push(value.data);
                    } else {
                        $("#thump-upload").prepend(value.error);
                    }
                    $("#progress .progress-bar").hide();
                    $("#progress .progress-bar").css("width","0");
                 }',
                'fileuploadprogressall' => 'function(e, data) {
                    var progress = parseInt(data.loaded / data.total * 100, 10);
                    $("#progress .progress-bar").css("width",progress + "%");
                }',
                'fileuploadadd' => 'function(e, data){
                    fileCount++;
                    if (fileCount > maxFiles) {
                        alert("The max number of files is "+maxFiles);
                        return false; 
                    }
                }',
                'fileuploadalways' => 'function(e, data){
                    $(".file-item-form .editable-input").on("keyup", function(e) {
                        $(this).parents(".file-item-form").attr("data-changed", true);
                    });
                }'
            ],
        ]); ?>

        <div class="clearfix"></div>
        <div id="progress" class="progress" style="margin-top: 20px;">
            <div class="progress-bar progress-bar-primary"></div>
        </div>
        <div id="thump-upload" class="row">

        </div>
    </div>
<?php
$taxonomy = q()->get('taxonomy', '1');
$_token = q()->csrfToken;
$embed = q()->get('embed') == true ? "true" : "false";
$script = <<< JS

var fileCount = 0;
var maxFiles = 40;
var loadingIndicator = "<img src=\"/img/oval.svg\" width=\"20\">";
function update_rs(id){
    $.ajax({
        type: "POST",
        url: "/rs/resource/ajax?id="+id + "&taxonomy=" + $taxonomy,
        data: {
            title: $("#resource_form_"+id + " .form-title").val(),
            description: $("#resource_form_"+id + " .form-description").val(),
            _csrf: '$_token',
            mode: 'update',
        },
        beforeSend: function(e) {
            $("#resource_view_"+id+ " .btn-primary").html(loadingIndicator + " Saving ...");
        },
        success: function(e) {
            $("#resource_view_"+id+ " .btn-primary").html("Cập nhật");
        },
        error: function(e)
        {
            $("#resource_view_"+id+ " .btn-primary").html("Cập nhật");
            alert(e.statusText);
        }
    });
}
function delete_rs(id){
    $.get( "image-delete?id="+id, function( data ) {if(data == 'true'){ $("#resource_view_"+id).remove(); fileCount--; resourceObject.deleteSelectedItem(id);}else alert("Fail!");});
}
var resourceObject = {
    selectedItems: [],
    ajaxRequestUrl: '/rs/resource/ajax',
    enableImageOptions: $embed,
    itemFormSelector: ".file-item-form",
    autoSaveWhenInsert: $embed,
    updateSelectedItems: function(xhrData, currentId) {
        var objectHandler = this;
        
        // update selected items
        var BreakException = {};
        try {
            resourceObject.selectedItems.forEach(function (currentItem, i) {
                if (currentItem.id == currentId) {
                    currentItem.name = xhrData.name;
                    currentItem.title = xhrData.title;
                    currentItem.description = xhrData.description;
                    currentItem.url = xhrData.url;
                    currentItem.resize = xhrData.resize;
                    objectHandler.selectedItems.push(currentItem);

                    // break the forEach loop
                    throw BreakException;
                }
            });
        } catch (err) {
            if (err !== BreakException) throw err;
        }
    },
    deleteSelectedItem: function(currentId) {
        var objectHandler = this;
        var BreakException = {};
        try {
            var items = resourceObject.selectedItems;
            for(var i = 0; i < items.length; i++) {
                if(items[i].id == currentId) {
                    delete resourceObject.selectedItems[i];
                }
            }
        } catch (err) {
            if (err !== BreakException) throw err;
        }
    },
    submitChangedData: function() {
        var objectHandler = this;
        var forms = $(objectHandler.itemFormSelector + "[data-changed=true]");
        if (forms.length > 0) {
            for (var i = 0; i < forms.length; i++) {
                var currentId = forms[i].id.value;
                // submit form to save data to db
                $.ajax({
                    url: objectHandler.ajaxRequestUrl + "?id=" + currentId + "&taxonomy=" + $taxonomy,
                    type: "POST",
                    async: false,
                    dataType: 'json',
                    data: {
                        title: $("#resource_form_"+currentId + " .form-title").val(),
                        description: $("#resource_form_"+currentId + " .form-description").val(),
                        _csrf: '$_token',
                        mode: 'update',
                    },
                    error: function(xhrData) {
                        console.log("ajax err");
                    },
                    success: function(xhrData) {
                        resourceObject.updateSelectedItems(xhrData, currentId);
                        forms.removeAttr("data-changed");
                    }
                });
            }
        }
    },
    clearError: function(){
         $(".resource-form #thump-upload #resource_error").remove();
    },
    reset: function() {
        this.selectedItems = [];
        $(".resource-form #thump-upload").html('');
    },
    uniqBy: function(a, key) {
        var seen = {};
        return a.filter(function(item) {
            var k = key(item);
            return seen.hasOwnProperty(k) ? false : (seen[k] = true);
        })
    },
    request: function(key) {
        var objectHandler = this;
        var result;
        $.ajax({
            url: objectHandler.ajaxRequestUrl + "?id=" + key + "&taxonomy=" + $taxonomy,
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
};

function resize_rs(id){
    let img       = $('#resource_view_'+ id +' .media-left img').attr('src');
    let src_iframe = '/resize/index?img='+ img;
    setTimeout(function() {
        $('#iframe-cropper').attr('src', src_iframe);
        $('#cropImagePop').modal('show');
    }, 100);
}
JS;
$this->registerJs($script, \yii\web\View::POS_END);
?>



<div class="modal fade" id="cropImagePop" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <h5 class="modal-title" id="myModalLabel">CẮT ẢNH</h5>
            </div>
            <div class="modal-body">
                <iframe id="iframe-cropper" allowtransparency="true"
                    scrolling="no" style="width:100%;min-height:560px;border:none;overflow-y:hidden;overflow-x:hidden;"></iframe>
            </div>
        </div>
    </div>
</div> 

<style>
.modal-dialog {
    width: 100%; height: 100%; margin: 0; padding: 0;
}

.modal-content {
    height: auto;min-height: 100%; border-radius: 0;
}

.modal-body iframe{
    display: block; width: 100%; height: 100%!important; border: none;
}
</style>
