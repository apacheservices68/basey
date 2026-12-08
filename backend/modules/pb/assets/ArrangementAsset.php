<?php

declare(strict_types=1);

namespace backend\modules\pb\assets;

use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * CSS + vanilla JS of the "Xếp trang" screen.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArrangementAsset extends AssetBundle
{
    public $sourcePath = __DIR__ . '/web';
    public $css = ['arrangement.css'];
    public $js = ['arrangement.js'];
    public $depends = [YiiAsset::class];
    public $publishOptions = ['forceCopy' => YII_ENV_DEV];
}
