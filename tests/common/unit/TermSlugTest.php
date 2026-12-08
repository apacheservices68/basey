<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedKey;
use common\components\feed\FeedStore;
use common\models\Term;
use yii\db\IntegrityException;

/**
 * term.slug is unique per taxonomy; the Redis feed keeps one slug key per taxonomy.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TermSlugTest extends Unit
{
    private const SLUG = 'slug-test-shared';

    protected function _before(): void
    {
        Term::deleteAll(['slug' => self::SLUG]);
    }

    protected function _after(): void
    {
        Term::deleteAll(['slug' => self::SLUG]);
        FeedStore::app()->flush();
    }

    private function term(int $taxonomy): Term
    {
        $term = new Term(['name' => "t$taxonomy", 'slug' => self::SLUG, 'parent' => 0, 'status' => Term::TERM_STATUS_ACTIVE, 'taxonomy_id' => $taxonomy, 'description' => '', 'order' => 0]);
        $term->validate() && $term->save(false);
        return $term;
    }

    # 12072026 The same slug can live in two taxonomies.
    public function testSameSlugInOtherTaxonomyIsAllowed(): void
    {
        $this->assertFalse($this->term(1)->hasErrors());
        $this->assertFalse($this->term(2)->hasErrors());
        $this->assertSame(2, (int)Term::find()->where(['slug' => self::SLUG])->count());
    }

    # 12072026 Inside one taxonomy the slug stays unique, in the model and in the database.
    public function testSameSlugInSameTaxonomyIsRefused(): void
    {
        $this->term(1);
        $second = $this->term(1);
        $this->assertArrayHasKey('slug', $second->errors);

        $this->expectException(IntegrityException::class);
        $now = time();
        \Yii::$app->db->createCommand()->insert('{{%term}}', ['name' => 'dup', 'description' => '', 'order' => 0, 'parent' => 0, 'slug' => self::SLUG, 'taxonomy_id' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now])->execute();
    }

    # 12072026 Each taxonomy gets its own feed key, so two terms with one slug do not overwrite each other.
    public function testFeedKeepsOneSlugKeyPerTaxonomy(): void
    {
        $a = $this->term(1);
        $b = $this->term(2);
        $store = FeedStore::app();
        $store->flush();
        $indexer = new FeedIndexer($store);
        $indexer->syncTerm((int)$a->id);
        $indexer->syncTerm((int)$b->id);

        $this->assertSame((int)$a->id, (int)$store->getJson(FeedKey::termSlug(1, self::SLUG))['id']);
        $this->assertSame((int)$b->id, (int)$store->getJson(FeedKey::termSlug(2, self::SLUG))['id']);

        # 12072026 Removing one term keeps the other one's keys (also the legacy slug-only key when it points at the other).
        $b->status = Term::TERM_STATUS_INACTIVE;
        $b->save(false);
        $indexer->syncTerm((int)$b->id);
        $this->assertNull($store->getJson(FeedKey::termSlug(2, self::SLUG)));
        $this->assertSame((int)$a->id, (int)$store->getJson(FeedKey::termSlug(1, self::SLUG))['id']);
    }
}
