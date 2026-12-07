<?php

declare(strict_types=1);

namespace backend\modules\resource\asset;

use yii\web\AssetBundle;

/**
 * Library UI: vanilla JS (no jQuery plugin needed) + Cropper.js 1.5 for the crop dialog.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ResourceAsset extends AssetBundle
{
    public $sourcePath = '@backend/modules/resource/web';
    public $css = ['cropper/css/cropper.min.css', 'library.css'];
    public $js = ['cropper/js/cropper.min.js', 'library.js'];
    public $publishOptions = ['forceCopy' => YII_DEBUG];
}
