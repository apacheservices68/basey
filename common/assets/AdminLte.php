<?php
declare(strict_types=1);

namespace common\assets;

use rmrevin\yii\fontawesome\NpmFreeAssetBundle;
use yii\bootstrap5\BootstrapAsset;
use yii\bootstrap5\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\JqueryAsset;

/**
 * AdminLTE 4 (Bootstrap 5) theme bundle used by the backend.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class AdminLte extends AssetBundle
{
    # 12062026 AdminLTE 4 comes from npm-asset (composer asset plugin), the old 3.x package is no longer loaded.
    public $sourcePath = '@vendor/npm-asset/admin-lte/dist';

    public $js = [
        'js/adminlte.min.js',
    ];

    public $css = [
        'css/adminlte.min.css',
    ];

    # 12062026 Bootstrap 5 CSS and bundle JS are separate bundles; jQuery stays for Yii's own scripts.
    public $depends = [
        JqueryAsset::class,
        BootstrapAsset::class,
        BootstrapPluginAsset::class,
        NpmFreeAssetBundle::class,
    ];
}
