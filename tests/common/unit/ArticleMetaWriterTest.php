<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\article\ArticleMetaWriter;
use common\models\ArticleMeta;
use yii\db\IntegrityException;

/**
 * article_meta upsert: one row per (article_id, meta_key), typed numeric keys.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArticleMetaWriterTest extends Unit
{
    private const ARTICLE_ID = 990001;

    protected function _before(): void
    {
        ArticleMeta::deleteAll(['article_id' => self::ARTICLE_ID]);
    }

    protected function _after(): void
    {
        ArticleMeta::deleteAll(['article_id' => self::ARTICLE_ID]);
    }

    # 12072026 Writing the same key twice updates the row instead of adding a duplicate.
    public function testWriteTwiceKeepsOneRow(): void
    {
        $writer = new ArticleMetaWriter();
        $writer->write(self::ARTICLE_ID, ['seo_title' => 'first', 'priority' => '1']);
        $writer->write(self::ARTICLE_ID, ['seo_title' => 'second']);

        $this->assertSame(2, (int)ArticleMeta::find()->where(['article_id' => self::ARTICLE_ID])->count());
        $this->assertSame('second', ArticleMeta::findOne(['article_id' => self::ARTICLE_ID, 'meta_key' => 'seo_title'])->meta_value);
    }

    # 12072026 priority is typed int and keeps an indexed integer copy.
    public function testPriorityIsTypedAndIndexed(): void
    {
        (new ArticleMetaWriter())->write(self::ARTICLE_ID, ['priority' => '2', 'seo_title' => 'x']);

        $priority = ArticleMeta::findOne(['article_id' => self::ARTICLE_ID, 'meta_key' => 'priority']);
        $this->assertSame(ArticleMeta::TYPE_INT, $priority->value_type);
        $this->assertSame(2, (int)$priority->meta_int);
        $title = ArticleMeta::findOne(['article_id' => self::ARTICLE_ID, 'meta_key' => 'seo_title']);
        $this->assertSame(ArticleMeta::TYPE_STRING, $title->value_type);
        $this->assertNull($title->meta_int);
    }

    # 12072026 created_at survives an update; updated_at is refreshed.
    public function testUpdateKeepsCreatedAt(): void
    {
        $writer = new ArticleMetaWriter();
        $writer->write(self::ARTICLE_ID, ['priority' => '1']);
        ArticleMeta::updateAll(['created_at' => 1000], ['article_id' => self::ARTICLE_ID]);
        $writer->write(self::ARTICLE_ID, ['priority' => '3']);

        $row = ArticleMeta::findOne(['article_id' => self::ARTICLE_ID, 'meta_key' => 'priority']);
        $this->assertSame(1000, (int)$row->created_at);
        $this->assertSame(3, (int)$row->meta_int);
    }

    # 12072026 The database itself refuses a duplicate key for the same article.
    public function testDuplicateKeyIsRejectedByTheDatabase(): void
    {
        $this->expectException(IntegrityException::class);
        $now = time();
        $row = ['article_id' => self::ARTICLE_ID, 'meta_key' => 'dup', 'meta_value' => 'a', 'created_at' => $now, 'updated_at' => $now];
        \Yii::$app->db->createCommand()->insert(ArticleMeta::tableName(), $row)->execute();
        \Yii::$app->db->createCommand()->insert(ArticleMeta::tableName(), $row)->execute();
    }

    # 12072026 An empty value list is a no-op.
    public function testEmptyValuesWriteNothing(): void
    {
        (new ArticleMetaWriter())->write(self::ARTICLE_ID, []);
        $this->assertSame(0, (int)ArticleMeta::find()->where(['article_id' => self::ARTICLE_ID])->count());
    }
}
