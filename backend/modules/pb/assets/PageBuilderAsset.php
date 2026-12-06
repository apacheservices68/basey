<?php

declare(strict_types=1);

namespace backend\modules\pb\assets;

use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * CSS + vanilla JS of the page builder, block library and the quick-edit dialog.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class PageBuilderAsset extends AssetBundle
{
    public $sourcePath = __DIR__ . '/web';
    public $css = ['page-builder.css'];
    public $js = ['page-builder.js'];
    public $depends = [YiiAsset::class];
    public $publishOptions = ['forceCopy' => YII_ENV_DEV];
}
