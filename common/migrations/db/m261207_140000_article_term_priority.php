<?php

use yii\db\Migration;

/**
 * article_term.priority: priority of an article inside one term (0 normal, 1..N per site), separate from
 * article_term.data (1 = primary term, 0 = secondary). Backfilled from data so existing term blocks keep their content.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261207_140000_article_term_priority extends Migration
{
    private const TABLE = '{{%article_term}}';

    public function up()
    {
        $this->addColumn(self::TABLE, 'priority', $this->tinyInteger()->unsigned()->notNull()->defaultValue(0)->after('data'));
        # 12072026 Old readers treated data as the priority; copy it once so lists built by priority stay identical.
        $this->execute('UPDATE ' . self::TABLE . ' SET priority = LEAST(data, 3) WHERE data > 0');
        $this->createIndex('idx_article_term_term_priority', self::TABLE, ['term_id', 'priority']);
    }

    public function down()
    {
        $this->dropIndex('idx_article_term_term_priority', self::TABLE);
        $this->dropColumn(self::TABLE, 'priority');
        return true;
    }
}
