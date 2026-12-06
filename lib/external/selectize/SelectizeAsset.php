<?php
/**
 * @link https://github.com/2amigos/yii2-selectize-widget
 * @copyright Copyright (c) 2013-2017 2amigOS! Consulting Group LLC
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace lib\external\selectize;

use yii\bootstrap4\BootstrapAsset;
use yii\web\AssetBundle;

/**
 * SelectizeAsset
 *
 * @author 2amigos.us <hola@2amigos.us>
 */
class SelectizeAsset extends AssetBundle
{
    public $sourcePath = '@lib/external/selectize/dist';

    public $css = [
        'css/bootstrap4.css',
    ];
    public $js = [
        'js/selectize.min.js',
    ];
    public $depends = [
        BootstrapAsset::class,
        'yii\web\JqueryAsset',
    ];
}
