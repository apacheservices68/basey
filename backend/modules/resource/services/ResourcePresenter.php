<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

use backend\modules\resource\config\ResourceConfig;
use backend\modules\resource\models\Resource;
use Yii;

/**
 * Turns a Resource row into the array the library UI and the article editor consume.
 * Resized images are signed glide URLs on the storage domain (the old `i/s440/` resize server no longer exists).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ResourcePresenter
{
    public function __construct(private readonly ResourceStorage $storage = new LocalResourceStorage())
    {
    }

    /**
     * @return array<string,mixed>
     */
    public function item(Resource $r): array
    {
        $url = $this->storage->url($r->path);
        $isImage = $r->type === ResourceConfig::CATEGORY_IMAGE;
        return [
            'id' => (int)$r->id,
            'url' => $url,
            'name' => basename($r->path),
            'title' => (string)$r->name,
            'alt' => (string)$r->alt,
            'description' => (string)$r->body,
            'type' => $r->type,
            'mime' => $this->mimeOf($r->path),
            'size' => (int)$r->size,
            'width' => (int)$r->width,
            'height' => (int)$r->height,
            'created_at' => date('d/m/Y H:i', (int)$r->created_at),
            'created_by' => $r->user->username ?? 'N/A',
            'canEdit' => $this->canEdit($r),
            'resize' => $isImage ? $this->sizes($r, $url, false) : [],
            'resizeWebp' => $isImage ? $this->sizes($r, $url, true) : [],
        ];
    }

    # 12072026 Owner or administrator; the "-600 minutes" window of the old tool is dropped, it only confused people.
    public function canEdit(Resource $r): bool
    {
        $user = Yii::$app->user;
        return !$user->isGuest && ($r->isOwnedBy((int)$user->id) || $user->can('administrator'));
    }

    /**
     * @return array<string,string> size => url (raw is the original file)
     */
    private function sizes(Resource $r, string $rawUrl, bool $webp): array
    {
        $isGif = str_ends_with(strtolower($r->path), '.gif');
        $out = $webp ? ['raw' => $this->glide($r, ['fm' => 'webp'])] : ['raw' => $rawUrl];
        # 12072026 Glide would flatten an animated GIF, so GIFs only offer the original.
        foreach ($isGif ? [] : ResourceConfig::SIZES as $width) {
            $out[(string)$width] = $this->glide($r, ['w' => $width] + ($webp ? ['fm' => 'webp'] : []));
        }
        return $out;
    }

    /**
     * @param array<string,int|string> $params
     */
    private function glide(Resource $r, array $params): string
    {
        return (string)Yii::$app->glide->createSignedUrl(['glide/index', 'path' => ResourceConfig::glidePath($r->path)] + $params, true);
    }

    private function mimeOf(string $path): string
    {
        return \yii\helpers\FileHelper::getMimeTypeByExtension($path) ?? 'application/octet-stream';
    }
}
