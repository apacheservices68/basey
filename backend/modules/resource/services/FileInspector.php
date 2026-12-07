<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

use backend\modules\resource\config\ResourceConfig;
use yii\web\UploadedFile;

/**
 * Decides whether an upload is acceptable. The browser-sent content type is ignored on purpose:
 * the extension must be whitelisted and the real content (finfo / getimagesize) must agree with it.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FileInspector
{
    public function inspect(UploadedFile $file): InspectedFile
    {
        $this->assertUploaded($file);
        $extension = strtolower((string)$file->extension);
        $types = ResourceConfig::types();
        if (!isset($types[$extension])) {
            throw new UploadRejected('Định dạng .' . $extension . ' không được phép. Chấp nhận: ' . implode(', ', array_keys($types)) . '.');
        }
        [$category, $accepted] = $types[$extension];
        $this->assertSize($file, $category);
        $mime = $this->detectMime($file->tempName);
        if (!in_array($mime, $accepted, true)) {
            throw new UploadRejected('Nội dung file không khớp với đuôi .' . $extension . ' (phát hiện: ' . $mime . ').');
        }
        [$width, $height] = $category === ResourceConfig::CATEGORY_IMAGE ? $this->imageSize($file->tempName) : [0, 0];
        return new InspectedFile($extension, $mime, $category, (int)$file->size, $width, $height);
    }

    private function assertUploaded(UploadedFile $file): void
    {
        $message = match ($file->error) {
            UPLOAD_ERR_OK => null,
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File vượt quá giới hạn máy chủ (' . round(ResourceConfig::phpLimit() / 1048576) . ' MB).',
            UPLOAD_ERR_PARTIAL => 'File chưa tải lên đầy đủ, hãy thử lại.',
            UPLOAD_ERR_NO_FILE => 'Không có file nào được gửi lên.',
            default => 'Lỗi máy chủ khi nhận file (#' . $file->error . ').',
        };
        if ($message !== null) {
            throw new UploadRejected($message);
        }
    }

    private function assertSize(UploadedFile $file, string $category): void
    {
        $max = ResourceConfig::maxBytes($category);
        if ($file->size > $max) {
            throw new UploadRejected('File ' . $category . ' tối đa ' . round($max / 1048576, 1) . ' MB (file này ' . round($file->size / 1048576, 1) . ' MB).');
        }
    }

    private function detectMime(string $path): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        return (string)$finfo->file($path);
    }

    /**
     * @return array{0:int,1:int}
     */
    private function imageSize(string $path): array
    {
        $info = @getimagesize($path);
        if ($info === false) {
            throw new UploadRejected('Ảnh bị lỗi hoặc không đọc được.');
        }
        return [(int)$info[0], (int)$info[1]];
    }
}
