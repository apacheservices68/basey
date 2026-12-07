<?php

use common\components\db\KeyWidener;
use yii\db\Migration;

/**
 * Every integer primary key (and the columns that point at it) becomes BIGINT, and the columns used for lookups get an index.
 * Tables created later by the page builder are handled by its own migration.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261207_160000_bigint_keys_and_indexes extends Migration
{
    public function up()
    {
        $keys = new KeyWidener($this->db);
        $keys->widen([
            'article_attachment' => ['id'],
            'article_category' => ['id', 'parent_id'],
            'file_storage_item' => ['id'],
            'hit_counter' => ['id', 'serv_auth_user_id'],
            'i18n_message' => ['id'],
            'i18n_source_message' => ['id'],
            'menu' => ['id', 'parent'],
            'page' => ['id'],
            'resource' => ['id', 'creator'],
            'timeline_event' => ['id'],
            'user' => ['id'],
            'user_profile' => ['user_id'],
            'user_token' => ['id', 'user_id'],
            'widget_carousel' => ['id'],
            'widget_carousel_item' => ['id', 'carousel_id'],
            'widget_menu' => ['id'],
            'widget_text' => ['id'],
            'article' => ['category_id', 'created_by', 'updated_by'],
            'record' => ['created_by'],
        ]);
        $keys->index([
            'article' => ['idx_article_status_published' => ['status', 'published_at'], 'idx_article_parent' => ['parent']],
            'term' => ['idx_term_parent' => ['parent'], 'idx_term_taxonomy_status' => ['taxonomy_id', 'status']],
            'menu_item' => ['idx_menu_item_menu' => ['menu_id'], 'idx_menu_item_parent' => ['parent']],
            'resource' => ['idx_resource_creator' => ['creator']],
            'record' => ['idx_record_created_by' => ['created_by']],
            'user_token' => ['idx_user_token_user' => ['user_id']],
            'app' => ['idx_app_slug' => ['slug']],
            'hit_counter' => ['idx_hit_counter_counter' => ['counter_id']],
        ]);
    }

    public function down()
    {
        echo "m261207_160000_bigint_keys_and_indexes cannot be reverted (narrowing keys could lose data).\n";
        return false;
    }
}
