<?php

declare(strict_types=1);

namespace common\components\feed;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use common\components\app\AppRegistry;
use common\components\arrangement\ArrangementRepository;
use common\components\feed\sinks\FeedSink;
use common\components\feed\sinks\FeedSinks;
use common\models\Article;
use common\components\error\SwitchableErrorHandler;
use common\components\pageblock\BlockParamsCodec;
use common\models\KeyStorageItem;
use common\models\Tag;
use common\models\Term;
use common\models\WidgetMenu;
use yii\db\Query;

/**
 * Builds the Redis read model from MySQL. It is only called by FeedJob (the RabbitMQ consumer),
 * never from a web request.
 *
 * # 12062026 Every sync* is idempotent: it recomputes the whole entity, so a retried job is harmless.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedIndexer
{
    public const KIND_ARTICLE = 'article';
    public const KIND_TERM = 'term';
    public const KIND_PAGE = 'page';
    public const KIND_BLOCK = 'block';
    public const KIND_APPS = 'apps';
    public const KIND_KEY = 'key';
    public const KIND_MENU = 'menu';
    # 12082026 Hand-made placement of one block on one page, id = "{pageId}-{blockId}".
    public const KIND_ARRANGEMENT = 'arrangement';
    # 12072026 A page-builder page named "{app}-404-page" is that app's 404 page (served as plain HTML, see mirrorNotFound).
    public const NOT_FOUND_SUFFIX = '-404-page';
    private const NOT_FOUND_BLOCK_TYPES = ['family_html', 'raw_html', 'html'];
    public const KIND_FLUSH = 'flush';
    # 12082026 The weekly most-viewed lists, rebuilt as a whole (id is always 0).
    public const KIND_TRENDING = 'trending';
    public const KIND_TAG = 'tag';

    public const KINDS = [self::KIND_ARTICLE, self::KIND_TERM, self::KIND_PAGE, self::KIND_BLOCK, self::KIND_APPS, self::KIND_KEY, self::KIND_MENU, self::KIND_ARRANGEMENT, self::KIND_TAG, self::KIND_TRENDING];
    # 12082026 Kinds that can never change the domain map.
    public const MAPLESS_KINDS = [self::KIND_ARTICLE, self::KIND_ARRANGEMENT, self::KIND_TRENDING, self::KIND_TAG];

    private const PAGE_ACTIVE = 1;
    private const PAGE_BLOCK_ACTIVE = 1;

    /**
     * @param FeedSink[] $sinks extra backends (S3, Elasticsearch) written after Redis, from FEED_SINKS
     */
    public function __construct(
        private readonly FeedStore $store,
        private readonly array $sinks = [],
        private readonly ?NextRevalidator $next = null,
    ) {
    }

    public static function app(): self
    {
        return new self(FeedStore::app(), FeedSinks::fromEnv(), NextRevalidator::fromEnv());
    }

    public function sync(string $kind, string|int $id): void
    {
        match ($kind) {
            self::KIND_ARTICLE => $this->syncArticle((int)$id),
            self::KIND_TERM => $this->syncTerm((int)$id),
            self::KIND_PAGE => $this->syncPage((int)$id),
            self::KIND_BLOCK => $this->syncBlock((int)$id),
            self::KIND_APPS => $this->syncApps(),
            self::KIND_KEY => $this->syncKey((string)$id),
            self::KIND_MENU => $this->syncMenu((string)$id),
            self::KIND_ARRANGEMENT => $this->syncArrangement((string)$id),
            self::KIND_FLUSH => $this->flush(),
            self::KIND_TRENDING => TrendingLists::app()->rebuild(),
            self::KIND_TAG => $this->syncTag((int)$id),
            default => throw new \InvalidArgumentException("Unknown feed kind: $kind"),
        };
        # 12062026 The domain map only changes with terms, pages, blocks, menus, apps and keys; saving an article never does.
        in_array($kind, self::MAPLESS_KINDS, true) || AppRegistry::rebuild();
    }

    # 12062026 Article: card + full json, slug map, and membership in every term/taxonomy list.
    public function syncArticle(int $id): void
    {
        $article = Article::findOne($id);
        $s = $this->store;
        $oldKeys = $s->members(FeedKey::memberships($id));
        $old = $s->getJson(FeedKey::article($id));
        $commands = [];
        $newKeys = [];
        $row = $card = null;

        if ($article && (int)$article->status === Article::STATUS_PUBLISHED) {
            $terms = $this->articleTerms($id);
            $priority = $this->priorityOf($id);
            $row = $article->attributes + ['_terms' => $terms, '_primary' => $this->primaryTermId($terms), '_priority' => $priority];
            $card = array_intersect_key($row, array_flip(['id', 'slug', 'title', 'excerpt', 'thumbnail_base_url', 'thumbnail_path', 'published_at', 'views', 'author_name', '_primary', '_priority']));
            $commands[] = $s->set(FeedKey::article($id), $row);
            $commands[] = $s->set(FeedKey::card($id), $card);
            $commands[] = ['HSET', [$s->key(FeedKey::ARTICLE_SLUGS), (string)$article->slug, (string)$id]];
            if ($old && ($old['slug'] ?? '') !== $article->slug) {
                $commands[] = ['HDEL', [$s->key(FeedKey::ARTICLE_SLUGS), (string)$old['slug']]];
            }
            foreach ($terms as $t) {
                $term = FeedKey::scope($t['term_id'], 0);
                $taxonomy = FeedKey::scope(0, $t['taxonomy_id']);
                $newKeys[] = [FeedKey::latest($term), (int)$article->published_at];
                $newKeys[] = [FeedKey::mostViewed($term), (int)$article->views];
                $newKeys[] = [FeedKey::latest($taxonomy), (int)$article->published_at];
                $newKeys[] = [FeedKey::mostViewed($taxonomy), (int)$article->views];
                # 12072026 Term priority blocks: tp<level>:t:<term> holds the articles set to that level inside that term (article_term.priority).
                if ($t['priority'] > 0) {
                    $newKeys[] = [FeedKey::termPriority($t['priority'], $t['term_id']), (int)$article->published_at];
                }
                # 12082026 p<level> lists hold the articles of that level (article_meta.priority 1..3).
                if ($priority > 0) {
                    $newKeys[] = [FeedKey::prioritized($priority, $term), (int)$article->published_at];
                    $newKeys[] = [FeedKey::prioritized($priority, $taxonomy), (int)$article->published_at];
                }
            }
            foreach ($this->articleTagIds($id) as $tagId) {
                $newKeys[] = [FeedKey::latest(FeedKey::tagScope($tagId)), (int)$article->published_at];
            }
        } else {
            $commands[] = $s->del(FeedKey::article($id), FeedKey::card($id));
            if ($old) {
                $commands[] = ['HDEL', [$s->key(FeedKey::ARTICLE_SLUGS), (string)($old['slug'] ?? '')]];
            }
        }

        $names = array_unique(array_column($newKeys, 0));
        foreach (array_diff($oldKeys, $names) as $stale) {
            $commands[] = ['ZREM', [$s->key($stale), (string)$id]];
        }
        foreach ($newKeys as [$name, $score]) {
            $commands[] = ['ZADD', [$s->key($name), (string)$score, (string)$id]];
        }
        $commands[] = $s->del(FeedKey::memberships($id));
        if ($names) {
            $commands[] = ['SADD', array_merge([$s->key(FeedKey::memberships($id))], $names)];
        }
        $s->atomic($commands);
        foreach ($this->sinks as $sink) {
            $row !== null ? $sink->putArticle($id, $row, $card) : $sink->removeArticle($id);
        }
        $this->next?->revalidate(CacheTags::article($old, $row));
    }

    # 12082026 Marker key = the block is hand-arranged; one sorted set per position, score = display order.
    public function syncArrangement(string $id): void
    {
        if (preg_match('/^(\d+)-(\d+)$/', $id, $m) !== 1) {
            throw new \InvalidArgumentException("Bad arrangement id: $id");
        }
        [, $pageId, $blockId] = array_map('intval', $m);
        $s = $this->store;
        $marker = FeedKey::arrangement($pageId, $blockId);
        $commands = [$s->del($marker)];
        foreach ($s->getJson($marker)['positions'] ?? [] as $position) {
            $commands[] = $s->del(FeedKey::arrangement($pageId, $blockId, (int)$position));
        }
        $layout = (new ArrangementRepository())->ofBlock($pageId, $blockId);
        if ($layout !== null) {
            $commands[] = $s->set($marker, ['positions' => array_keys($layout)]);
            foreach ($layout as $position => $ids) {
                foreach ($ids as $order => $articleId) {
                    $commands[] = ['ZADD', [$s->key(FeedKey::arrangement($pageId, $blockId, $position)), (string)($order + 1), (string)$articleId]];
                }
            }
        }
        $s->atomic($commands);
    }

    # 12062026 Term: plain attributes (feed readers) and the nested shape the legacy page layer expects.
    public function syncTerm(int $id): void
    {
        $s = $this->store;
        $old = $s->getJson(FeedKey::term($id));
        $term = Term::findOne($id);
        $live = $term && (int)$term->status === Term::TERM_STATUS_ACTIVE;
        # 12082026 Queued before the writes below: if they fail, the retry still sees the old keys and queues again.
        foreach ($this->outdatedArticles($id, $old, $live ? (int)$term->taxonomy_id : null) as $articleId) {
            FeedPublisher::push(self::KIND_ARTICLE, $articleId);
        }
        $commands = [];
        if ($old) {
            $commands[] = $s->del(FeedKey::termSlug((int)$old['taxonomy_id'], $old['slug']), FeedKey::termFullScopedSlug((int)$old['taxonomy_id'], $old['slug']));
        }
        if ($live) {
            $plain = $term->attributes;
            $commands[] = $s->set(FeedKey::term($id), $plain);
            # 12072026 Slugs are unique per taxonomy only, so readers of one site look terms up by taxonomy + slug.
            $commands[] = $s->set(FeedKey::termSlug((int)$term->taxonomy_id, $term->slug), $plain);
            array_push($commands, ...$this->nestedCommands($term));
        } else {
            $scope = FeedKey::scope($id, 0);
            $commands[] = $s->del(FeedKey::term($id), FeedKey::termFull($id), FeedKey::latest($scope), FeedKey::mostViewed($scope));
        }
        # 12082026 Parents list their children and children carry the parent chain, so relatives are rewritten too.
        $relatives = $this->relatives($id, array_filter([(int)($old['parent'] ?? 0), (int)($term->parent ?? 0)]));
        foreach ($relatives as $relative) {
            array_push($commands, ...$this->nestedCommands($relative));
        }
        foreach (array_unique(array_filter([$old['slug'] ?? null, $term->slug ?? null, ...array_column($relatives, 'slug')])) as $slug) {
            array_push($commands, ...$this->sharedSlugCommands((string)$slug));
        }
        $s->atomic($commands);
        foreach ($this->sinks as $sink) {
            $live ? $sink->putTerm($id, $plain) : $sink->removeTerm($id);
        }
        $this->next?->revalidate(CacheTags::term($id, $old, $live ? $plain : null));
    }

    private function nested(Term $term): array
    {
        $children = Term::find()->where(['parent' => $term->id, 'status' => Term::TERM_STATUS_ACTIVE])->asArray()->all();
        $parents = function_exists('getParents') ? getParents(Term::class, $term->parent, 'parent') : [];
        return array_merge($term->attributes, ['children' => $children ?: null, 'parent' => $parents]);
    }

    private function nestedCommands(Term $term): array
    {
        $full = $this->nested($term);
        return [
            $this->store->set(FeedKey::termFull((int)$term->id), $full),
            $this->store->set(FeedKey::termFullScopedSlug((int)$term->taxonomy_id, $term->slug), $full),
        ];
    }

    /**
     * @param int[] $parentIds old and new parent
     * @return Term[] those parents and every descendant of the term, active ones only
     */
    private function relatives(int $termId, array $parentIds): array
    {
        $found = Term::find()->where(['id' => $parentIds, 'status' => Term::TERM_STATUS_ACTIVE])->indexBy('id')->all();
        $level = [$termId];
        $seen = [$termId => true];
        while ($level) {
            $next = [];
            foreach (Term::find()->where(['parent' => $level, 'status' => Term::TERM_STATUS_ACTIVE])->all() as $child) {
                # 12082026 `seen` stops a parent loop made by bad data.
                if (!isset($seen[$child->id])) {
                    $seen[$child->id] = true;
                    $found[$child->id] = $child;
                    $next[] = $child->id;
                }
            }
            $level = $next;
        }
        unset($found[$termId]);
        return array_values($found);
    }

    # 12082026 The keys without a taxonomy go to the oldest active term of the slug (what the MySQL lookup returns),
    # not to whichever term was synced last.
    private function sharedSlugCommands(string $slug): array
    {
        $owner = Term::find()->where(['slug' => $slug, 'status' => Term::TERM_STATUS_ACTIVE])->orderBy(['id' => SORT_ASC])->one();
        if ($owner === null) {
            return [$this->store->del(FeedKey::legacyTermSlug($slug), FeedKey::termFullSlug($slug))];
        }
        return [
            $this->store->set(FeedKey::legacyTermSlug($slug), $owner->attributes),
            $this->store->set(FeedKey::termFullSlug($slug), $this->nested($owner)),
        ];
    }

    /**
     * Articles whose list membership no longer matches the term: it was hidden, shown again or moved to another taxonomy.
     *
     * @param int|null $taxonomyId taxonomy of the live term, null when it is hidden or deleted
     * @return array<int,string|int>
     */
    private function outdatedArticles(int $termId, ?array $old, ?int $taxonomyId): array
    {
        if ($taxonomyId === null) {
            return $this->store->rangeAll(FeedKey::latest(FeedKey::scope($termId, 0)));
        }
        $query = (new Query())->select('a.id')->from('{{%article}} a')->innerJoin('{{%article_term}} at', 'at.article_id = a.id')
            ->where(['at.term_id' => $termId, 'a.status' => Article::STATUS_PUBLISHED]);
        $moved = $old && (int)$old['taxonomy_id'] !== $taxonomyId;
        # 12082026 A shorter list than MySQL means the term was hidden before; a rename costs one COUNT and queues nothing.
        return $moved || $this->store->count(FeedKey::latest(FeedKey::scope($termId, 0))) < (int)$query->count() ? $query->column() : [];
    }

    # 12082026 Tag: detail by id and slug. Its article list is filled by the article jobs (l:g:<id>).
    public function syncTag(int $id): void
    {
        $s = $this->store;
        $old = $s->getJson(FeedKey::tag($id));
        $tag = Tag::findOne($id);
        $commands = [$tag
            ? $s->set(FeedKey::tag($id), $tag->attributes)
            : $s->del(FeedKey::tag($id), FeedKey::latest(FeedKey::tagScope($id)))];
        foreach (array_unique(array_filter([$old['slug'] ?? null, $tag->slug ?? null])) as $slug) {
            # 12082026 Tag slugs are not unique: the oldest tag owns the slug.
            $owner = Tag::find()->where(['slug' => $slug])->orderBy(['id' => SORT_ASC])->one();
            $commands[] = $owner ? $s->set(FeedKey::tagSlug($slug), $owner->attributes) : $s->del(FeedKey::tagSlug($slug));
        }
        $s->atomic($commands);
    }

    # 12062026 Page: detail by id and slug + its block placement list. Inactive pages disappear from Redis.
    public function syncPage(int $id): void
    {
        $s = $this->store;
        $old = $s->getJson(FeedKey::page($id));
        $page = DynamicPage::findOne($id);
        $commands = [];
        if ($old && isset($old['slug'])) {
            $commands[] = $s->del(FeedKey::pageSlug($old['slug']));
        }
        if ($page && (int)$page->status === self::PAGE_ACTIVE) {
            $data = $page->toArray();
            $placement = DynamicPageBlock::find()->where(['page_id' => $id, 'status' => self::PAGE_BLOCK_ACTIVE])
                ->orderBy(['block_order' => SORT_ASC])->asArray()->all();
            $commands[] = $s->set(FeedKey::page($id), $data);
            $commands[] = $s->set(FeedKey::pageSlug($page->slug), $data);
            $commands[] = $s->set(FeedKey::pageBlocks($id), ['rows' => array_map(static fn ($r) => ['region' => (int)$r['region'], 'block_id' => (int)$r['block_id']], $placement)]);
        } else {
            $commands[] = $s->del(FeedKey::page($id), FeedKey::pageBlocks($id));
        }
        $s->atomic($commands);
        $this->mirrorNotFound();
        $this->revalidatePages(array_filter([$old['slug'] ?? null, $page?->slug]));
    }

    # 12062026 Widget menus (site navigation) are stored by key so a feed-only page never queries MySQL for them.
    public function syncMenu(string $key): void
    {
        $menu = WidgetMenu::findOne(['key' => $key, 'status' => WidgetMenu::STATUS_ACTIVE]);
        $this->store->atomic([$menu ? $this->store->set(FeedKey::menu($key), ['items' => json_decode((string)$menu->items, true) ?: []]) : $this->store->del(FeedKey::menu($key))]);
        $this->next?->revalidate(["menu:$key"]);
    }

    public function syncBlock(int $id): void
    {
        $block = Block::findOne($id);
        $this->store->atomic([$block ? $this->store->set(FeedKey::block($id), $block->toArray()) : $this->store->del(FeedKey::block($id))]);
        $this->mirrorNotFound();
        $pageIds = DynamicPageBlock::find()->select('page_id')->where(['block_id' => $id]);
        $this->revalidatePages(DynamicPage::find()->select('slug')->where(['id' => $pageIds])->column());
    }

    private function revalidatePages(array $slugs): void
    {
        $this->next?->revalidate(CacheTags::pages(array_values($slugs), AppRegistry::domains()));
    }

    # 12072026 Every active page named "{app}-404-page" is written out as `404-{app}.html` (its first HTML block), so the
    # error path serves the right site's 404 without touching any data provider. Apps without one use the built-in view.
    public function mirrorNotFound(): void
    {
        $keep = [];
        $pages = DynamicPage::find()->where(['like', 'slug', '%' . self::NOT_FOUND_SUFFIX, false])->andWhere(['status' => self::PAGE_ACTIVE])->all();
        foreach ($pages as $page) {
            $html = $this->firstHtml((int)$page->id);
            if ($html !== '') {
                $file = StaticMirror::notFoundFile(substr((string)$page->slug, 0, -strlen(self::NOT_FOUND_SUFFIX)));
                StaticMirror::write($file, $html);
                $keep[] = $file;
            }
        }
        StaticMirror::forgetNotFoundExcept($keep);
    }

    private function firstHtml(int $pageId): string
    {
        $placements = DynamicPageBlock::find()->where(['page_id' => $pageId, 'status' => self::PAGE_BLOCK_ACTIVE])->orderBy(['block_order' => SORT_ASC])->all();
        foreach ($placements as $placement) {
            $block = Block::findOne($placement->block_id);
            if ($block && in_array($block->type, self::NOT_FOUND_BLOCK_TYPES, true)) {
                return (string)(BlockParamsCodec::decode($block->params)['html'] ?? '');
            }
        }
        return '';
    }

    public function syncApps(): void
    {
        $this->store->atomic([$this->store->set(FeedKey::APPS, ['map' => AppRegistry::build()])]);
        # 12062026 The apps entry doubles as the "feed has been built" marker for every backend.
        foreach ($this->sinks as $sink) {
            $sink->markBuilt();
        }
    }

    private function flush(): void
    {
        $this->store->flush();
        foreach ($this->sinks as $sink) {
            $sink->flush();
        }
    }

    public function syncKey(string $key): void
    {
        $row = (new Query())->from(KeyStorageItem::tableName())->where(['key' => $key])->one();
        # 12062026 The debug switch is mirrored to a file because the error path cannot read Redis or MySQL.
        if ($key === SwitchableErrorHandler::KEY) {
            StaticMirror::write(StaticMirror::DEBUG, (string)($row['value'] ?? '0'));
        }
        $this->store->atomic([$row ? $this->store->set(FeedKey::keyStorage($key), ['value' => $row['value']]) : $this->store->del(FeedKey::keyStorage($key))]);
    }

    /**
     * @return array<int,array{term_id:int,taxonomy_id:int,data:int,priority:int}>
     */
    private function articleTerms(int $articleId): array
    {
        $rows = (new Query())->select(['term_id' => 'at.term_id', 'taxonomy_id' => 't.taxonomy_id', 'data' => 'at.data', 'priority' => 'at.priority'])
            ->from('{{%article_term}} at')->innerJoin('{{%term}} t', 't.id = at.term_id')
            ->where(['at.article_id' => $articleId, 't.status' => Term::TERM_STATUS_ACTIVE])->all();
        return array_map(static fn ($r) => array_map('intval', $r), $rows);
    }

    /**
     * @return int[]
     */
    private function articleTagIds(int $articleId): array
    {
        return array_map('intval', (new Query())->select('tag_id')->distinct()->from('{{%tag_relationship}}')->where(['article_id' => $articleId])->column());
    }

    # 12072026 article_meta.priority: 0 none, 1 top story, 2, 3; anything else counts as none.
    private function priorityOf(int $articleId): int
    {
        $value = (int)(new Query())->select('meta_value')->from('{{%article_meta}}')->where(['article_id' => $articleId, 'meta_key' => 'priority'])->scalar();
        return $value >= 1 && $value <= 3 ? $value : 0;
    }

    # 12062026 article_term.data = 1 marks the primary term; fall back to any term.
    private function primaryTermId(array $terms): int
    {
        usort($terms, static fn ($a, $b) => $b['data'] <=> $a['data']);
        return (int)($terms[0]['term_id'] ?? 0);
    }
}
