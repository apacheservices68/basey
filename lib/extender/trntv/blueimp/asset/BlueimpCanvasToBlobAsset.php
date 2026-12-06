<?php
namespace lib\extender\trntv\blueimp\asset;

use yii\web\AssetBundle;

/**
 * FileUploadPlusAsset
 *
 * @author Antonio Ramirez <hola@2amigos.us>
 */
class BlueimpCanvasToBlobAsset extends AssetBundle
{
    public $sourcePath = '@old-bower/blueimp-canvas-to-blob';
    public $js = [
        'js/canvas-to-blob.min.js',
    ];
}
