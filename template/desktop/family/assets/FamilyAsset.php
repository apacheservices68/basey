<?php

declare(strict_types=1);

namespace template\desktop\family\assets;

use yii\bootstrap4\BootstrapAsset;
use yii\web\AssetBundle;

/**
 * Stylesheet of the family demo site (source in /asset/desktop/family).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyAsset extends AssetBundle
{
    public $sourcePath = '@asset/desktop/family';
    public $css = ['css/family.css'];
    public $depends = [BootstrapAsset::class];
}
