<?php

use yii\db\Migration;

/**
 * term.slug is unique inside a taxonomy, not across the table (several sites share one database).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261207_150000_term_slug_per_taxonomy extends Migration
{
    private const TABLE = '{{%term}}';

    public function up()
    {
        $this->createIndex('uq_term_taxonomy_slug', self::TABLE, ['taxonomy_id', 'slug'], true);
        # 12072026 The unique index starts with taxonomy_id; keep the slug-only index for lookups without a taxonomy.
    }

    public function down()
    {
        $this->dropIndex('uq_term_taxonomy_slug', self::TABLE);
        return true;
    }
}
