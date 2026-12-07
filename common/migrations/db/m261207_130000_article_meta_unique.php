<?php

use yii\db\Migration;

/**
 * article_meta: one row per (article_id, meta_key), a value type and an indexed integer copy for numeric keys (priority).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261207_130000_article_meta_unique extends Migration
{
    private const TABLE = '{{%article_meta}}';

    public function up()
    {
        $this->addColumn(self::TABLE, 'value_type', $this->string(16)->notNull()->defaultValue('string')->after('meta_key'));
        $this->addColumn(self::TABLE, 'meta_int', $this->bigInteger()->null()->after('meta_value'));
        # 12072026 Rows without a key are meaningless; of duplicated keys the newest row (highest id) wins.
        $this->delete(self::TABLE, ['meta_key' => null]);
        $this->execute('DELETE m FROM ' . self::TABLE . ' m JOIN ' . self::TABLE . ' k ON k.article_id = m.article_id AND k.meta_key = m.meta_key AND k.id > m.id');
        $this->alterColumn(self::TABLE, 'meta_key', $this->string(255)->notNull());
        $this->execute("UPDATE " . self::TABLE . " SET value_type = 'int', meta_int = CAST(meta_value AS SIGNED) WHERE meta_key = 'priority' AND meta_value REGEXP '^[0-9]+$'");
        $this->createIndex('uq_article_meta_article_key', self::TABLE, ['article_id', 'meta_key'], true);
        $this->createIndex('idx_article_meta_key_int', self::TABLE, ['meta_key', 'meta_int']);
        # 12072026 The unique index starts with article_id, so the single-column index is redundant.
        $this->dropIndex('idx_article_meta_article_id', self::TABLE);
    }

    public function down()
    {
        $this->createIndex('idx_article_meta_article_id', self::TABLE, 'article_id');
        $this->dropIndex('idx_article_meta_key_int', self::TABLE);
        $this->dropIndex('uq_article_meta_article_key', self::TABLE);
        $this->alterColumn(self::TABLE, 'meta_key', $this->string(255));
        $this->dropColumn(self::TABLE, 'meta_int');
        $this->dropColumn(self::TABLE, 'value_type');
        return true;
    }
}
