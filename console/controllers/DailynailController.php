<?php

declare(strict_types=1);

namespace console\controllers;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use backend\modules\resource\config\ResourceConfig;
use backend\modules\resource\services\ResourceUploader;
use backend\modules\resource\services\UploadRejected;
use common\components\pageblock\BlockParamsCodec;
use common\models\App;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * Imports the Daily Nails site (a static HTML theme) into the CMS:
 *  - `register-images`: every picture goes to the Resource tool (table `resource`) and its URLs are written to a JSON map;
 *  - `seed`: app, Raw HTML blocks and pages are created from a prepared `site.json` (see docs/dailynail-site.md).
 *
 * @author Banh Vinh
 */
class DailynailController extends Controller
{
    public const APP_SLUG = 'dailynail';
    public const DOMAIN = 'dailynail.yii2-starter-kit.localhost';
    private const BLOCK_PREFIX = 'dailynail ';
    private const LAYOUT = 'rawhtml';

    /** @var string folder with the images to register */
    public $dir = '';
    /** @var string JSON file written by register-images / read by the build step */
    public $map = '';
    /** @var string JSON file with {"blocks":{name:html},"pages":{slug:{title,description,keywords,blocks:[name]}}} */
    public $site = '';

    public function options($actionID): array
    {
        return array_merge(parent::options($actionID), ['dir', 'map', 'site']);
    }

    # 12072026 Resource names keep the original folder so the library stays searchable ("slider 1", "services 22").
    public function actionRegisterImages(): int
    {
        # 12072026 Console has no request, so the storage URL manager needs its host spelled out to sign glide URLs.
        Yii::$app->urlManagerStorage->hostInfo = rtrim((string)env('RESOURCE_URL'), '/');
        Yii::$app->urlManagerStorage->baseUrl = '';
        $uploader = new ResourceUploader();
        $map = [];
        foreach (FileHelper::findFiles($this->dir) as $file) {
            $name = basename($file);
            try {
                [$resource] = $uploader->upload($this->uploaded($file, $name));
            } catch (UploadRejected $e) {
                $this->stderr("SKIP $name: {$e->getMessage()}\n");
                continue;
            }
            $resource->name = 'dailynail ' . str_replace(['__', '-', '_'], ' ', pathinfo($name, PATHINFO_FILENAME));
            $resource->save(false);
            $map[$name] = $this->urls($resource);
        }
        file_put_contents($this->map, json_encode($map, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
        $this->stdout(count($map) . " resources registered -> {$this->map}\n");
        return ExitCode::OK;
    }

    private function uploaded(string $file, string $name): UploadedFile
    {
        $tmp = tempnam(sys_get_temp_dir(), 'dn');
        copy($file, $tmp);
        return new UploadedFile(['name' => $name, 'tempName' => $tmp, 'type' => (string)FileHelper::getMimeType($file), 'size' => filesize($file), 'error' => UPLOAD_ERR_OK]);
    }

    # 12072026 `raw` is the stored jpg/png, `webp` the signed glide URL the pages actually use (lighter on the wire).
    private function urls($resource): array
    {
        $glide = static fn (array $p) => (string)Yii::$app->glide->createSignedUrl(['glide/index', 'path' => ResourceConfig::glidePath($resource->path)] + $p, true);
        $keepsAlpha = str_ends_with($resource->path, '.png');
        return [
            'id' => (int)$resource->id,
            'raw' => ResourceConfig::rawUrl() . '/' . $resource->path,
            'webp' => $glide(['fm' => 'webp', 'q' => $keepsAlpha ? 95 : 85]),
        ];
    }

    public function actionSeed(): int
    {
        $data = json_decode((string)file_get_contents($this->site), true, 512, JSON_THROW_ON_ERROR);
        $this->seedApp();
        $ids = [];
        foreach ($data['blocks'] as $name => $html) {
            $block = Block::findOne(['name' => self::BLOCK_PREFIX . $name]) ?? new Block();
            $block->setAttributes(['name' => self::BLOCK_PREFIX . $name, 'type' => 'raw_html', 'params' => BlockParamsCodec::encode(['html' => $html])], false);
            $block->save(false);
            $ids[$name] = (int)$block->id;
        }
        foreach ($data['pages'] as $slug => $info) {
            $this->seedPage(self::APP_SLUG . '-' . $slug, $info, $ids);
        }
        $this->stdout(count($ids) . ' blocks, ' . count($data['pages']) . " pages\n");
        return ExitCode::OK;
    }

    private function seedApp(): void
    {
        $app = App::findOne(['domain' => self::DOMAIN]) ?? new App();
        $app->setAttributes(['name' => 'Daily Nails', 'slug' => self::APP_SLUG, 'domain' => self::DOMAIN, 'status' => App::STATUS_ACTIVE, 'description' => 'Daily Nails, Gray ME'], false);
        $app->save(false);
    }

    private function seedPage(string $slug, array $info, array $blockIds): void
    {
        $page = DynamicPage::findOne(['slug' => $slug]) ?? new DynamicPage();
        $page->setAttributes([
            'name' => 'Daily Nails ' . $info['name'], 'slug' => $slug, 'title' => $info['title'], 'description' => $info['description'], 'keywords' => $info['keywords'],
            'layout' => self::LAYOUT, 'display_type' => 'blank', 'display_app' => 'all', 'status' => 1, 'cache_value' => -1,
            'parent' => 0, 'allow_index' => 1, 'allow_follow' => 1,
        ], false);
        $page->save(false);
        DynamicPageBlock::deleteAll(['page_id' => $page->id]);
        foreach (array_values($info['blocks']) as $order => $name) {
            $placement = new DynamicPageBlock();
            $placement->setAttributes(['page_id' => $page->id, 'block_id' => $blockIds[$name], 'block_order' => $order + 1, 'region' => 0, 'status' => 1], false);
            $placement->save(false);
        }
    }
}
