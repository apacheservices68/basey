<?php

declare(strict_types=1);

namespace backend\modules\pb\services;

use template\components\TemplateHelpers;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * Finds the class and folder of a block type (common blocks first, then template blocks).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class BlockTypeResolver
{
    /**
     * @return array{class: string, path: string}
     * @throws NotFoundHttpException
     */
    public function resolve(string $type, string $layout = ''): array
    {
        $ini = Yii::getAlias('@common/blocks/' . $type) . DIRECTORY_SEPARATOR . 'info.ini';
        if (is_file($ini)) {
            $info = parse_ini_file($ini);
            return ['class' => '\common\blocks\\' . $type . '\\' . $info['class'], 'path' => '@common/blocks/' . $type];
        }
        $detail = $this->fromTemplates($type, $layout);
        if (!$detail || !class_exists($detail['class_block'])) {
            throw new NotFoundHttpException(t('backend', 'Oops! Block not found!'));
        }
        return ['class' => $detail['class_block'], 'path' => $detail['path_block']];
    }

    # 12062026 Desktop templates first, then the mobile ones, like the Yii1 CMS did.
    private function fromTemplates(string $type, string $layout): ?array
    {
        if (!is_dir(Yii::getAlias('@template'))) {
            return null;
        }
        $detail = $layout === '' ? TemplateHelpers::getDetailBlockById($type) : TemplateHelpers::getDetailBlockById($type, $layout);
        if (!empty($detail['path_block']) && is_dir(Yii::getAlias($detail['path_block']))) {
            return $detail;
        }
        $mobile = TemplateHelpers::getDetailBlockById($type, $layout === '' ? TemplateHelpers::APP_LAYOUT : $layout, 'mobile');
        return !empty($mobile['path_block']) ? $mobile : null;
    }
}
