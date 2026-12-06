<?php
namespace lib\extender\trntv\datetime\asset;

use yii\web\AssetBundle;
use trntv\yii\datetime\assets\DateTimeAsset;

/**
 * @author Eugene Terentev <eugene@terentev.net>
 */
class MyDateTimeAsset extends DateTimeAsset
{
    /**
     * @var string
     */
    public $sourcePath = '@bower/eonasdan-bootstrap-datetimepicker';

    /**
     * @var array
     */
    public $css = [
        'build/css/bootstrap-datetimepicker.min.css'
    ];

    /**
     * @var array
     */
    public $js = [
        'build/js/bootstrap-datetimepicker.min.js',
    ];

    /**
     * @var array
     */
    public $depends = [
        'yii\web\JqueryAsset',
        'yii\bootstrap4\BootstrapAsset',
        'trntv\yii\datetime\assets\MomentAsset'
    ];

}