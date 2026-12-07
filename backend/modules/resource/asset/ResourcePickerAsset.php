<?php

declare(strict_types=1);

namespace backend\modules\resource\asset;

use lib\components\editor\froalar\FroalarEditorAsset;
use yii\web\AssetBundle;

/**
 * Adds the "resource library" button to the Froala editor and inserts what the library dialog returns.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ResourcePickerAsset extends AssetBundle
{
    public $sourcePath = '@backend/modules/resource/web';
    public $js = ['picker.js'];
    # 12072026 Must load after Froala so the command can be registered before the editor is created.
    public $depends = [FroalarEditorAsset::class];
    public $publishOptions = ['forceCopy' => YII_DEBUG];
}
