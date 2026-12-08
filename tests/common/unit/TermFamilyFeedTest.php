<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\data\RedisCacheLayer;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedPublisher;
use common\components\feed\FeedStore;
use Yii;

/**
 * The nested term json (children, parent chain) follows changes of relatives, and a slug used by two taxonomies
 * resolves predictably.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TermFamilyFeedTest extends Unit
{
    private FeedStore $store;
    private FeedIndexer $indexer;
    /** @var int[] */
    private array $terms = [];

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
        $this->indexer = new FeedIndexer($this->store);
    }

    protected function _after(): void
    {
        Yii::$app->db->createCommand()->delete('{{%term}}', ['id' => $this->terms])->execute();
        FeedPublisher::discard();
        $this->store->flush();
    }

    private function term(string $slug, int $parent = 0, int $taxonomy = 1): int
    {
        Yii::$app->db->createCommand()->insert('{{%term}}', ['name' => $slug, 'slug' => $slug, 'taxonomy_id' => $taxonomy, 'description' => '', 'status' => 1, 'parent' => $parent, 'order' => 0, 'created_at' => 1, 'updated_at' => 1])->execute();
        $id = $this->terms[] = (int)Yii::$app->db->getLastInsertID();
        $this->indexer->syncTerm($id);
        return $id;
    }

    private function change(int $id, array $columns): void
    {
        Yii::$app->db->createCommand()->update('{{%term}}', $columns, ['id' => $id])->execute();
        $this->indexer->syncTerm($id);
    }

    private function children(int $id): array
    {
        return array_map('intval', array_column($this->store->getJson("termfull:$id")['children'] ?? [], 'id'));
    }

    public function testParentAndDescendantsFollowAChange(): void
    {
        $root = $this->term('fam-root');
        $other = $this->term('fam-other');
        $child = $this->term('fam-child', $root);
        $grandchild = $this->term('fam-grand', $child);
        $this->assertSame([$child], $this->children($root), 'a new child shows up in its parent');

        $this->change($child, ['name' => 'renamed', 'parent' => $other]);
        $this->assertSame([], $this->children($root));
        $this->assertSame([$child], $this->children($other));
        $this->assertSame(['renamed', 'fam-other'], array_column($this->store->getJson("termfull:$grandchild")['parent'], 'name'));

        $this->change($child, ['status' => 0]);
        $this->assertSame([], $this->children($other));
    }

    public function testASharedSlugBelongsToTheOldestActiveTerm(): void
    {
        $first = $this->term('fam-same', 0, 1);
        $second = $this->term('fam-same', 0, 2);
        $layer = new RedisCacheLayer();
        $this->assertSame($first, (int)$this->store->getJson('termslug:fam-same')['id'], 'syncing the newer one does not take over');
        $this->assertSame($second, (int)$layer->getTermDetailV2(2, 'fam-same')['id']);
        $this->assertSame($first, (int)$layer->getTermDetailV2(1, 'fam-same')['id']);

        $this->change($first, ['status' => 0]);
        $this->assertSame($second, (int)$this->store->getJson('termfullslug:fam-same')['id'], 'the next one takes over');
        $this->assertNull($layer->getTermDetailV2(1, 'fam-same'));
    }
}
