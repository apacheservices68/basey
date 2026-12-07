<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

use backend\modules\resource\config\ResourceConfig;
use yii\helpers\FileHelper;

/**
 * Files on the local disk under `storage/web/source/<alias>/r/`, served by the storage domain.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class LocalResourceStorage implements ResourceStorage
{
    public function put(string $localFile, string $relative): void
    {
        $target = $this->path($relative);
        FileHelper::createDirectory(dirname($target), 0775, true);
        if (!copy($localFile, $target)) {
            throw new UploadRejected('Không ghi được file vào kho lưu trữ.');
        }
        @chmod($target, 0644);
    }

    public function delete(string $relative): void
    {
        $file = $this->path($relative);
        is_file($file) && @unlink($file);
    }

    public function path(string $relative): string
    {
        # 12072026 Reject traversal so a tampered DB value can never point outside the store.
        if (str_contains($relative, '..') || str_starts_with($relative, '/')) {
            throw new \InvalidArgumentException('Invalid resource path.');
        }
        return ResourceConfig::rawFolder() . '/' . $relative;
    }

    public function url(string $relative): string
    {
        return ResourceConfig::rawUrl() . '/' . $relative;
    }
}
