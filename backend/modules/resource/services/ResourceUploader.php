<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

use backend\modules\resource\models\Resource;
use yii\web\UploadedFile;

/**
 * Upload pipeline: inspect -> skip duplicates -> clean -> store -> record.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ResourceUploader
{
    public function __construct(
        private readonly ResourceStorage $storage = new LocalResourceStorage(),
        private readonly FileInspector $inspector = new FileInspector(),
        private readonly ImageSanitizer $sanitizer = new ImageSanitizer(),
        private readonly FileNamer $namer = new FileNamer(),
    ) {
    }

    /**
     * @return array{0:Resource,1:bool} the record and whether it already existed (same bytes uploaded before)
     * @throws UploadRejected
     */
    public function upload(UploadedFile $file): array
    {
        $info = $this->inspector->inspect($file);
        $hash = (string)sha1_file($file->tempName);
        $existing = Resource::find()->visible()->where(['hash' => $hash])->one();
        if ($existing instanceof Resource) {
            return [$existing, true];
        }
        $source = $this->sanitizer->clean($file->tempName, $info);
        try {
            return [$this->register($source, $info, $file->name, $hash), false];
        } finally {
            $source !== $file->tempName && @unlink($source);
        }
    }

    /**
     * Stores an already validated local file and records it.
     *
     * @throws UploadRejected
     */
    public function register(string $localFile, InspectedFile $info, string $originalName, ?string $hash = null): Resource
    {
        $relative = $this->namer->folder() . '/' . $this->namer->stored($originalName, $info->extension);
        $this->storage->put($localFile, $relative);
        $model = new Resource([
            'name' => $this->namer->slug($originalName),
            'body' => '',
            'alt' => '',
            'path' => $relative,
            'type' => $info->category,
            'hash' => $hash ?? (string)sha1_file($localFile),
            'size' => (int)filesize($localFile),
            'width' => $info->width,
            'height' => $info->height,
        ]);
        if (!$model->save()) {
            # 12072026 Do not leave an orphan file behind when the row cannot be saved.
            $this->storage->delete($relative);
            throw new UploadRejected('Không lưu được thông tin file: ' . implode('; ', $model->getFirstErrors()));
        }
        return $model;
    }
}
