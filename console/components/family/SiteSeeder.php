<?php

declare(strict_types=1);

namespace console\components\family;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use common\components\pageblock\BlockParamsCodec;
use common\models\App;
use common\models\Term;
use common\models\WidgetMenu;
use template\desktop\family\services\ArticleFeed;
use RuntimeException;

/**
 * Builds the afamily site configuration: app/domain, menu, blocks, pages and their placements.
 * Everything it creates is named "afamily..." so reset() can remove it again.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class SiteSeeder
{
    public const APP_SLUG = 'afamily';
    public const DOMAIN = 'afamily.yii2-starter-kit.localhost';
    # 12062026 Name resolvable inside the docker network, used by the smoke tests.
    public const INTERNAL_DOMAIN = 'afamily.yii2-starter-kit.internal';
    public const MENU_KEY = 'frontend.vi.afamily';
    public const LAYOUT = 'family';
    private const BLOCK_PREFIX = '[afamily] ';

    # 12062026 Region ids follow template/desktop/family/layouts/info.ini.
    private const HEADER = 0;
    private const CONTENT = 1;
    private const SIDEBAR = 2;
    private const FOOTER = 3;

    /** @var array<string,int> block key => block id */
    private array $blocks = [];

    # 12062026 Pure HTML on purpose: no assets, no data, so it renders while Redis/MySQL/S3/Elasticsearch are down.
    private const NOT_FOUND_HTML = '<!DOCTYPE html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>404 - Không tìm thấy trang</title><style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#fff7fa;color:#3b2a31;font-family:system-ui,sans-serif;text-align:center}.c{font-size:7rem;font-weight:800;color:#d6336c;line-height:1}a{display:inline-block;margin-top:1rem;padding:.7rem 1.6rem;border-radius:.5rem;background:#d6336c;color:#fff;text-decoration:none;font-weight:600}</style></head><body><main><div class="c">404</div><h1>Không tìm thấy trang</h1><p>Trang bạn tìm không tồn tại hoặc đang tạm thời không truy cập được.</p><a href="/">Về trang chủ</a></main></body></html>';

    /**
     * @return array{pages:int,blocks:int}
     */
    public function seed(): array
    {
        $this->seedApp();
        $this->seedMenu();
        $this->seedBlocks();
        $pages = $this->seedPages();
        return ['pages' => $pages, 'blocks' => count($this->blocks)];
    }

    public function reset(): void
    {
        foreach (DynamicPage::find()->where(['like', 'slug', self::APP_SLUG . '-%', false])->all() as $page) {
            $page->delete();
        }
        foreach (Block::find()->where(['like', 'name', self::BLOCK_PREFIX . '%', false])->all() as $block) {
            $block->delete();
        }
        WidgetMenu::deleteAll(['key' => self::MENU_KEY]);
        foreach (App::findAll(['slug' => self::APP_SLUG]) as $app) {
            $app->delete();
        }
    }

    private function seedApp(): void
    {
        foreach ([self::DOMAIN => 'Nhà Mình (afamily demo)', self::INTERNAL_DOMAIN => 'Nhà Mình (docker network)'] as $domain => $name) {
            $app = App::findOne(['domain' => $domain]) ?? new App();
            $app->setAttributes(['name' => $name, 'slug' => self::APP_SLUG, 'domain' => $domain,
                'status' => App::STATUS_ACTIVE, 'description' => 'Magazine style demo site'], false);
            $this->saveOrFail($app);
        }
    }

    private function seedMenu(): void
    {
        # 12062026 Menu order comes from the catalog; Term.order is reset to 0 by Term::beforeSave outside the console.
        $items = [['label' => 'Trang chủ', 'url' => '/home.htm']];
        foreach (CategoryCatalog::all() as $slug => $category) {
            $items[] = ['label' => $category['name'], 'url' => '/' . $slug . '.htm'];
        }
        $menu = WidgetMenu::findOne(['key' => self::MENU_KEY]) ?? new WidgetMenu();
        $menu->setAttributes(['key' => self::MENU_KEY, 'title' => 'Afamily main menu', 'status' => WidgetMenu::STATUS_ACTIVE,
            'items' => json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)], false);
        $this->saveOrFail($menu);
    }

    private function seedBlocks(): void
    {
        $this->block('menu', 'family_menu', ['menu_id' => self::MENU_KEY, 'brand' => 'Nhà Mình', 'tagline' => 'Chuyện nhà, chuyện đời']);
        $this->block('hero', 'family_hero', ['term' => 0, 'number' => 5, 'lead' => 'priority']);
        foreach (Term::find()->where(['slug' => array_keys(CategoryCatalog::all()), 'taxonomy_id' => ArticleFeed::TAXONOMY_ID])->all() as $term) {
            $this->block('section-' . $term->slug, 'family_list', ['title' => '', 'term' => (int)$term->id, 'number' => 5, 'style' => 'section', 'order' => 'latest', 'paginate' => 0]);
        }
        $this->block('category-list', 'family_list', ['title' => '', 'term' => -1, 'number' => 10, 'style' => 'list', 'order' => 'latest', 'paginate' => 1]);
        $this->block('most-viewed', 'family_list', ['title' => 'Xem nhiều', 'term' => 0, 'number' => 8, 'style' => 'ranked', 'order' => 'views', 'paginate' => 0]);
        $this->block('latest', 'family_list', ['title' => 'Tin mới', 'term' => 0, 'number' => 6, 'style' => 'compact', 'order' => 'latest', 'paginate' => 0]);
        $this->block('article', 'family_article', ['related' => 6]);
        $this->block('ad', 'family_html', ['title' => 'Quảng cáo', 'css_class' => 'text-center', 'html' => '<div style="background:#fff0f6;border:2px dashed #d6336c;padding:60px 0;color:#d6336c;font-weight:700">300 x 250</div>']);
        $this->block('not-found', 'family_html', ['title' => '', 'css_class' => '', 'html' => self::NOT_FOUND_HTML]);
        $this->block('footer', 'family_html', ['title' => '', 'css_class' => '', 'html' => '<div class="container"><strong>Nhà Mình</strong> · Trang tin mẫu dùng để thử nghiệm page builder. Toàn bộ nội dung và hình ảnh là dữ liệu giả.</div>']);
    }

    /**
     * @return int number of pages written
     */
    private function seedPages(): int
    {
        $sidebar = ['most-viewed', 'latest', 'ad'];
        $home = array_merge(['hero'], $this->sectionKeys());
        $count = 0;
        $this->page('home', 'Trang chủ', 'main', [self::HEADER => ['menu'], self::CONTENT => $home, self::SIDEBAR => $sidebar, self::FOOTER => ['footer']]) && $count++;
        $this->page('detail', 'Chi tiết bài viết', 'detail', [self::HEADER => ['menu'], self::CONTENT => ['article'], self::SIDEBAR => $sidebar, self::FOOTER => ['footer']]) && $count++;
        foreach (CategoryCatalog::all() as $slug => $category) {
            $this->page($slug, $category['name'], 'category', [self::HEADER => ['menu'], self::CONTENT => ['category-list'], self::SIDEBAR => $sidebar, self::FOOTER => ['footer']], $category['description']) && $count++;
        }
        # 12062026 Name "404 page", slug afamily-404-page: its HTML is mirrored to a file and served on every 404.
        $this->page('404-page', '404 page', 'blank', [self::CONTENT => ['not-found']]) && $count++;
        return $count;
    }

    /**
     * @return string[]
     */
    private function sectionKeys(): array
    {
        return array_map(static fn ($slug) => 'section-' . $slug, array_keys(CategoryCatalog::all()));
    }

    /**
     * @param array<int,string[]> $regions region id => block keys in order
     */
    private function page(string $name, string $title, string $displayType, array $regions, string $description = ''): bool
    {
        $slug = self::APP_SLUG . '-' . $name;
        $page = DynamicPage::findOne(['slug' => $slug]) ?? new DynamicPage();
        $page->setAttributes([
            'name' => 'Afamily ' . $title, 'slug' => $slug, 'title' => $title . ' - Nhà Mình',
            'description' => $description ?: 'Nhà Mình - trang tin mẫu', 'keywords' => 'nhà mình, gia đình, làm đẹp',
            'layout' => self::LAYOUT, 'display_type' => $displayType, 'display_app' => 'all', 'status' => 1, 'cache_value' => -1,
            'parent' => 0, 'allow_index' => 1, 'allow_follow' => 1,
        ], false);
        $this->saveOrFail($page);
        DynamicPageBlock::deleteAll(['page_id' => $page->id]);
        foreach ($regions as $region => $keys) {
            foreach ($keys as $order => $key) {
                $placement = new DynamicPageBlock();
                $placement->setAttributes(['page_id' => $page->id, 'block_id' => $this->blocks[$key], 'block_order' => $order + 1, 'region' => $region, 'status' => 1], false);
                $this->saveOrFail($placement);
            }
        }
        return true;
    }

    private function block(string $key, string $type, array $params): void
    {
        $name = self::BLOCK_PREFIX . $key;
        $block = Block::findOne(['name' => $name]) ?? new Block();
        $block->setAttributes(['name' => $name, 'type' => $type, 'params' => BlockParamsCodec::encode($params)], false);
        $this->saveOrFail($block);
        $this->blocks[$key] = (int)$block->id;
    }

    private function saveOrFail(\yii\db\ActiveRecord $model): void
    {
        if (!$model->save(false)) {
            throw new RuntimeException(get_class($model) . ' not saved: ' . json_encode($model->errors));
        }
    }
}
