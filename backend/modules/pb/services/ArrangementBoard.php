<?php

declare(strict_types=1);

namespace backend\modules\pb\services;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use common\components\app\AppRegistry;
use common\components\arrangement\ArrangeableBlock;
use common\components\arrangement\ArrangementPreview;
use common\components\arrangement\ArrangementRepository;
use common\components\feed\FeedIndexer;
use common\components\pageblock\BlockParamsCodec;
use common\models\Article;
use common\models\Term;
use yii\db\ActiveQuery;
use yii\db\Query;
use yii\web\NotFoundHttpException;

/**
 * Everything the "Xếp trang" screen reads: pages, their arrangeable blocks, the preview link and article cards.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArrangementBoard
{
    private const ACTIVE = 1;
    public const PAGE_SIZE = 20;

    public function __construct(
        private readonly BlockTypeResolver $types = new BlockTypeResolver(),
        private readonly ArrangementRepository $repository = new ArrangementRepository(),
    ) {
    }

    /**
     * @return array<string,array{name:string,pages:list<array{id:int,name:string,slug:string}>}> layouts with at least one arrangeable page
     */
    public function layouts(): array
    {
        $names = (new LayoutCatalog())->names();
        $layouts = [];
        foreach ($this->candidatePages() as $page) {
            if ($this->blocks($page)) {
                $layouts[$page->layout]['name'] = (string)($names[$page->layout] ?? $page->layout);
                $layouts[$page->layout]['pages'][] = ['id' => (int)$page->id, 'name' => $page->name, 'slug' => $page->slug];
            }
        }
        return $layouts;
    }

    /**
     * @return array<int,array{name:string,slots:array<int,int>,taxonomy:int}> block id => arrangeable block of the page
     */
    public function blocks(DynamicPage $page): array
    {
        $blocks = [];
        $placements = DynamicPageBlock::find()->where(['page_id' => $page->id, 'status' => DynamicPageBlock::PAGE_BLOCK_ACTIVE])
            ->orderBy(['region' => SORT_ASC, 'block_order' => SORT_ASC])->all();
        foreach ($placements as $placement) {
            $block = Block::findOne($placement->block_id);
            $widget = $block ? $this->widget($block, (string)$page->layout) : null;
            if ($widget && $widget->arrangementSlots()) {
                $blocks[(int)$block->id] = ['name' => (string)$block->name, 'slots' => $widget->arrangementSlots(), 'taxonomy' => $widget->arrangementTaxonomy()];
            }
        }
        return $blocks;
    }

    # 12082026 Everything the screen needs after a page was chosen.
    public function page(DynamicPage $page): array
    {
        $blocks = $this->blocks($page);
        $saved = $this->repository->ofPage((int)$page->id);
        $taxonomy = (int)(reset($blocks)['taxonomy'] ?? 0);
        $list = [];
        foreach ($blocks as $id => $block) {
            $items = [];
            foreach (array_keys($block['slots']) as $position) {
                $items[$position] = $this->cardsOf($saved[$id][$position] ?? []);
            }
            $list[] = ['id' => $id, 'name' => $block['name'], 'slots' => $block['slots'], 'unlocked' => isset($saved[$id]), 'items' => $items];
        }
        return ['previewUrl' => $this->previewUrl($page), 'taxonomy' => $taxonomy, 'terms' => $this->terms($taxonomy), 'blocks' => $list];
    }

    # 12082026 Page "{app}-{type}" lives at the app domain: "/" for home, "/{type}.htm" otherwise.
    public function previewUrl(DynamicPage $page): ?string
    {
        [$app, $type] = explode('-', (string)$page->slug, 2) + ['', ''];
        foreach (AppRegistry::domains() as $url => $slug) {
            if ($slug === $app && $type !== '' && !str_ends_with($url, '.internal')) {
                $path = $type === 'home' ? '/' : '/' . rawurlencode($type) . '.htm';
                return rtrim($url, '/') . $path . '?' . ArrangementPreview::PARAM . '=' . ArrangementPreview::token();
            }
        }
        return null;
    }

    /**
     * Published articles, newest first.
     *
     * @return array{items:list<array>,more:bool}
     */
    public function articles(int $taxonomyId, int $termId = 0, string $search = '', int $offset = 0): array
    {
        $query = $this->cardQuery()->andWhere(['{{%article}}.[[status]]' => Article::STATUS_PUBLISHED]);
        $link = (new Query())->from('{{%article_term}} at')->innerJoin('{{%term}} t', 't.[[id]] = at.[[term_id]]')
            ->where('at.[[article_id]] = {{%article}}.[[id]]')->andWhere(['t.taxonomy_id' => $taxonomyId]);
        $link->andFilterWhere(['at.term_id' => $termId ?: null]);
        $query->andWhere(['exists', $link])->andFilterWhere(['like', '{{%article}}.[[title]]', trim($search)]);
        $rows = $query->orderBy(['{{%article}}.[[published_at]]' => SORT_DESC, '{{%article}}.[[id]]' => SORT_DESC])
            ->offset(max(0, $offset))->limit(self::PAGE_SIZE + 1)->all();
        return ['items' => $this->present(array_slice($rows, 0, self::PAGE_SIZE)), 'more' => count($rows) > self::PAGE_SIZE];
    }

    /**
     * Cards in the given order; unpublished articles are kept and flagged so the editor can remove them.
     */
    private function cardsOf(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $rows = $this->cardQuery()->andWhere(['{{%article}}.[[id]]' => $ids])->indexBy('id')->all();
        return $this->present(array_values(array_filter(array_map(static fn (int $id) => $rows[$id] ?? null, $ids))));
    }

    private function cardQuery(): ActiveQuery
    {
        $columns = ['id', 'title', 'status', 'thumbnail_base_url', 'thumbnail_path', 'published_at'];
        return Article::find()->select(array_map(static fn (string $c) => "{{%article}}.[[$c]]", $columns))->asArray();
    }

    private function present(array $rows): array
    {
        $terms = $this->primaryTermNames(array_column($rows, 'id'));
        return array_map(static fn (array $row) => [
            'id' => (int)$row['id'],
            'title' => (string)$row['title'],
            'thumb' => $row['thumbnail_path'] ? rtrim((string)$row['thumbnail_base_url'], '/') . '/' . $row['thumbnail_path'] : '',
            'term' => $terms[(int)$row['id']] ?? '',
            'date' => date('d/m H:i', (int)$row['published_at']),
            'scheduled' => (int)$row['published_at'] > time(),
            'unpublished' => (int)$row['status'] !== Article::STATUS_PUBLISHED,
        ], $rows);
    }

    private function primaryTermNames(array $articleIds): array
    {
        $rows = (new Query())->select(['at.article_id', 't.name'])->from('{{%article_term}} at')
            ->innerJoin('{{%term}} t', 't.[[id]] = at.[[term_id]]')->where(['at.article_id' => $articleIds])
            ->orderBy(['at.data' => SORT_ASC])->all();
        return array_column($rows, 'name', 'article_id');
    }

    /**
     * @return list<array{id:int,name:string}>
     */
    private function terms(int $taxonomyId): array
    {
        $rows = Term::find()->select(['id', 'name'])->where(['taxonomy_id' => $taxonomyId, 'status' => Term::TERM_STATUS_ACTIVE])
            ->orderBy('name')->asArray()->all();
        return array_map(static fn (array $r) => ['id' => (int)$r['id'], 'name' => (string)$r['name']], $rows);
    }

    /**
     * @return DynamicPage[] active pages that can be shown without extra URL data and are not an error page
     */
    private function candidatePages(): array
    {
        $pages = DynamicPage::find()->where(['status' => self::ACTIVE])
            ->andWhere(['not in', 'display_type', DynamicPage::EXCLUDE_PAGE_FOR_SORT])->orderBy('name')->all();
        return array_values(array_filter($pages, static fn (DynamicPage $p) => !str_ends_with((string)$p->slug, FeedIndexer::NOT_FOUND_SUFFIX)));
    }

    private function widget(Block $block, string $layout): ?ArrangeableBlock
    {
        try {
            $class = $this->types->resolve((string)$block->type, $layout)['class'];
        } catch (NotFoundHttpException) {
            return null;
        }
        if (!is_subclass_of($class, ArrangeableBlock::class)) {
            return null;
        }
        $widget = new $class();
        $widget->setParams(BlockParamsCodec::decode($block->params));
        return $widget;
    }
}
