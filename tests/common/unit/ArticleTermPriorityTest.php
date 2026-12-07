<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\models\Article;
use common\models\ArticleTerm;
use yii\db\Query;

/**
 * article_term: data = primary flag, priority = level inside the term; saved from the article form fields.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArticleTermPriorityTest extends Unit
{
    /** @var int[] */
    private array $terms = [];
    /** @var int[] */
    private array $articles = [];

    protected function _before(): void
    {
        foreach (['a', 'b', 'c'] as $slug) {
            \Yii::$app->db->createCommand()->insert('{{%term}}', [
                'name' => "prio-$slug", 'description' => '', 'order' => 0, 'parent' => 0, 'slug' => "prio-test-$slug", 'taxonomy_id' => 1, 'status' => 1, 'created_at' => time(), 'updated_at' => time(),
            ])->execute();
            $this->terms[$slug] = (int)\Yii::$app->db->getLastInsertID();
        }
    }

    protected function _after(): void
    {
        ArticleTerm::deleteAll(['article_id' => $this->articles]);
        Article::deleteAll(['id' => $this->articles]);
        \Yii::$app->db->createCommand()->delete('{{%term}}', ['id' => array_values($this->terms)])->execute();
    }

    private function article(array $fields = []): Article
    {
        $article = new Article(['title' => 'Prio ' . uniqid(), 'content' => '<p>x</p>', 'status' => Article::STATUS_DRAFT] + $fields);
        $this->assertTrue($article->save(), json_encode($article->errors));
        $this->articles[] = (int)$article->id;
        return $article;
    }

    /** @return array<int,array{data:int,priority:int}> term_id => row */
    private function rows(Article $article): array
    {
        $rows = (new Query())->from('{{%article_term}}')->where(['article_id' => $article->id])->indexBy('term_id')->all();
        ksort($rows);
        return array_map(static fn ($r) => ['data' => (int)$r['data'], 'priority' => (int)$r['priority']], $rows);
    }

    # 12072026 Primary flag and priority are stored independently, for the primary and the secondary term alike.
    public function testPrioritiesAreSavedPerTerm(): void
    {
        [$a, $b] = [$this->terms['a'], $this->terms['b']];
        $article = $this->article(['terms' => [$a, $b], 'term' => $a, 'termPriority' => [$a => 2, $b => 1]]);

        $this->assertSame([$a => ['data' => 1, 'priority' => 2], $b => ['data' => 0, 'priority' => 1]], $this->rows($article));
    }

    # 12072026 Saving the terms again without priorities keeps the stored ones.
    public function testResaveWithoutPrioritiesKeepsThem(): void
    {
        [$a, $b] = [$this->terms['a'], $this->terms['b']];
        $article = $this->article(['terms' => [$a, $b], 'term' => $a, 'termPriority' => [$a => 3, $b => 2]]);

        $article = Article::findOne($article->id);
        $article->terms = [$a, $b];
        $article->term = $a;
        $this->assertTrue($article->save());

        $this->assertSame([$a => ['data' => 1, 'priority' => 3], $b => ['data' => 0, 'priority' => 2]], $this->rows($article));
    }

    # 12072026 Only the submitted term changes; the primary can move to another term without losing priorities.
    public function testChangePriorityAndPrimary(): void
    {
        [$a, $b] = [$this->terms['a'], $this->terms['b']];
        $article = $this->article(['terms' => [$a, $b], 'term' => $a, 'termPriority' => [$a => 3, $b => 2]]);

        $article = Article::findOne($article->id);
        $article->terms = [$a, $b];
        $article->term = $b;
        $article->termPriority = [$b => 0];
        $this->assertTrue($article->save());

        $this->assertSame([$a => ['data' => 0, 'priority' => 3], $b => ['data' => 1, 'priority' => 0]], $this->rows($article));
    }

    # 12072026 A term removed from the form loses its row.
    public function testRemovedTermIsDeleted(): void
    {
        [$a, $b] = [$this->terms['a'], $this->terms['b']];
        $article = $this->article(['terms' => [$a, $b], 'term' => $a]);

        $article = Article::findOne($article->id);
        $article->terms = [$a];
        $article->term = $a;
        $this->assertTrue($article->save());

        $this->assertSame([$a], array_keys($this->rows($article)));
    }

    # 12072026 Terms without a primary are refused with a message on the primary field.
    public function testPrimaryTermIsRequiredWhenTermsChosen(): void
    {
        $article = new Article(['title' => 'No primary', 'content' => 'x', 'terms' => [$this->terms['a']], 'term' => '']);
        $this->assertFalse($article->validate());
        $this->assertArrayHasKey('term', $article->errors);
    }

    # 12072026 No terms at all is fine (old articles keep saving).
    public function testNoTermsIsValid(): void
    {
        $article = new Article(['title' => 'No terms', 'content' => 'x', 'terms' => '', 'term' => '']);
        $this->assertTrue($article->validate(), json_encode($article->errors));
    }

    # 12072026 Priority outside 0..max is refused.
    public function testPriorityOutOfRangeIsRefused(): void
    {
        $a = $this->terms['a'];
        foreach ([9, -1, 'x'] as $bad) {
            $article = new Article(['title' => 'Bad', 'content' => 'x', 'terms' => [$a], 'term' => $a, 'termPriority' => [$a => $bad]]);
            $this->assertFalse($article->validate(), var_export($bad, true));
            $this->assertArrayHasKey('termPriority', $article->errors);
        }
    }

    # 12072026 A save that carries no term data (console, API) leaves rows untouched, including the primary flag.
    public function testSaveWithoutTermDataKeepsRows(): void
    {
        [$a, $b] = [$this->terms['a'], $this->terms['b']];
        $article = $this->article(['terms' => [$a, $b], 'term' => $a, 'termPriority' => [$a => 1, $b => 3]]);

        $article = Article::findOne($article->id);
        $article->title = 'Renamed only';
        $this->assertTrue($article->save());

        $this->assertSame([$a => ['data' => 1, 'priority' => 1], $b => ['data' => 0, 'priority' => 3]], $this->rows($article));
    }

    # 12072026 The form shows the stored rows of a saved article: all terms, the primary and each priority.
    public function testFormStateReadsStoredRows(): void
    {
        [$a, $b] = [$this->terms['a'], $this->terms['b']];
        $article = $this->article(['terms' => [$a, $b], 'term' => $b, 'termPriority' => [$a => 1, $b => 2]]);

        $state = Article::findOne($article->id)->termFormState();
        $this->assertEqualsCanonicalizing([$a, $b], $state['terms']);
        $this->assertSame($b, $state['primary']);
        $this->assertSame([$a => 1, $b => 2], $state['priorities']);
    }

    # 12072026 After a failed submit the form shows what was posted; the primary is always among the terms.
    public function testFormStateShowsPostedValues(): void
    {
        [$a, $b] = [$this->terms['a'], $this->terms['b']];
        $article = new Article(['terms' => [$a], 'term' => $b, 'termPriority' => [$b => '3', $a => '9']]);

        $state = $article->termFormState();
        $this->assertEqualsCanonicalizing([$a, $b], $state['terms']);
        $this->assertSame($b, $state['primary']);
        $this->assertSame([$b => 3, $a => 0], $state['priorities']);
    }
}
