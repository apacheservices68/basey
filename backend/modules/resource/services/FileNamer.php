<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

/**
 * Builds the stored file name: a readable ascii slug of the original name plus a random suffix,
 * so names are unique, unguessable and never carry user-controlled characters.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FileNamer
{
    private const VIETNAMESE = [
        'à' => 'a', 'á' => 'a', 'ả' => 'a', 'ã' => 'a', 'ạ' => 'a', 'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a', 'ặ' => 'a',
        'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a', 'ậ' => 'a', 'đ' => 'd',
        'è' => 'e', 'é' => 'e', 'ẻ' => 'e', 'ẽ' => 'e', 'ẹ' => 'e', 'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ể' => 'e', 'ễ' => 'e', 'ệ' => 'e',
        'ì' => 'i', 'í' => 'i', 'ỉ' => 'i', 'ĩ' => 'i', 'ị' => 'i',
        'ò' => 'o', 'ó' => 'o', 'ỏ' => 'o', 'õ' => 'o', 'ọ' => 'o', 'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ổ' => 'o', 'ỗ' => 'o', 'ộ' => 'o',
        'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ở' => 'o', 'ỡ' => 'o', 'ợ' => 'o',
        'ù' => 'u', 'ú' => 'u', 'ủ' => 'u', 'ũ' => 'u', 'ụ' => 'u', 'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ử' => 'u', 'ữ' => 'u', 'ự' => 'u',
        'ỳ' => 'y', 'ý' => 'y', 'ỷ' => 'y', 'ỹ' => 'y', 'ỵ' => 'y',
    ];

    public function slug(string $name): string
    {
        $name = pathinfo($name, PATHINFO_FILENAME);
        $name = strtr(mb_strtolower($name, 'UTF-8'), self::VIETNAMESE);
        $name = trim((string)preg_replace('/[^a-z0-9]+/', '-', $name), '-');
        return substr($name !== '' ? $name : 'file', 0, 60);
    }

    public function stored(string $originalName, string $extension): string
    {
        return $this->slug($originalName) . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    }

    # 12072026 Files are grouped by day (Y/m/d), same layout as the old tool, so existing paths stay valid.
    public function folder(): string
    {
        return date('Y/m/d');
    }
}
