<?php
use yii\helpers\Html;
use lib\single\ZyzHelpers;
?>

<div class="col-sm-12 col-md-6 mb-3" id="resource_view_<?= $model->id ?>">
    <div class="box box-solid">
        <div class="box-body">
            <div class="media">
                <div class="media-left">
                    <div class="ad-click-event">
                        <img src="<?= ZyzHelpers::getImageView($model->type, $thumb) ?>" alt="<?= $model->name ?>" class="media-object me-3" style="max-width: 200px;max-height: 120px;border-radius: 4px;box-shadow: 0 1px 3px rgba(0,0,0,.15);">
                    </div>
                </div>
                <div class="media-body">
                    <div class="">
                        <form action="" name="form_resource" id="resource_form_<?= $model->id ?>" class="file-item-form">
                            <input id="form-token" type="hidden" name="<?=Yii::$app->request->csrfParam?>"
                                   value="<?=q()->csrfToken?>"/>
                            <input type="hidden" name="id" value="<?= $model->id ?>">
                            <div class="mb-3">
                                <input type="text" class="form-control form-title editable-input" autofocus name="Resource[name]" value="<?= $model->name ?>" placeholder="Name">
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control form-description editable-input" name="Resource[body]" rows="3" placeholder="description"></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="btn-group box-footer" role="group" aria-label="Basic example">
            <button type="button" class="btn btn-success" onclick="resize_rs(<?= $model->id ?>)"><?= t('backend', 'Resize');?></button>
            <button type="button" class="btn btn-primary" onclick="update_rs(<?= $model->id ?>)"><?= t('backend', 'Update');?></button>
            <button type="button" class="btn btn-danger" onclick="delete_rs(<?= $model->id ?>)"><?= t('backend', 'Delete') ?></button>
        </div>
    </div>
</div>
