<?php

use common\components\db\KeyWidener;
use yii\db\Migration;

/**
 * Indexes for the queries the site really runs: published lists by views, the primary term of an article,
 * articles of a term by flag, and one row per (article, term).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261207_160200_lookup_indexes extends Migration
{
    public function up()
    {
        (new KeyWidener($this->db))->index([
            'article' => ['idx_article_status_views' => ['status', 'views'], 'idx_article_guid' => ['guid']],
            'article_term' => ['idx_article_term_article_data' => ['article_id', 'data'], 'idx_article_term_term_data' => ['term_id', 'data']],
            'menu_item' => ['idx_menu_item_menu_parent_status' => ['menu_id', 'parent', 'status']],
        ]);
        # 12072026 An article is attached to a term once; Termable already de-duplicates, the index makes the database agree.
        $this->createIndex('uq_article_term_article_term', '{{%article_term}}', ['article_id', 'term_id'], true);
    }

    public function down()
    {
        $this->dropIndex('uq_article_term_article_term', '{{%article_term}}');
        foreach (['article' => ['idx_article_status_views', 'idx_article_guid'], 'article_term' => ['idx_article_term_article_data', 'idx_article_term_term_data'], 'menu_item' => ['idx_menu_item_menu_parent_status']] as $table => $names) {
            foreach ($names as $name) {
                $this->dropIndex($name, '{{%' . $table . '}}');
            }
        }
        return true;
    }
}
