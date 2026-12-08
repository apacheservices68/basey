<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;

/**
 * Schema rules: integer primary keys are BIGINT, key columns that point at them match, lookups are indexed.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class SchemaKeysTest extends Unit
{
    private function all(string $sql): array
    {
        return \Yii::$app->db->createCommand($sql)->queryAll();
    }

    # 12072026 No integer primary key narrower than BIGINT (varchar keys such as rbac names are not integers).
    public function testEveryIntegerPrimaryKeyIsBigint(): void
    {
        $narrow = $this->all(
            "SELECT TABLE_NAME t, COLUMN_NAME c, COLUMN_TYPE ty FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE 'zyz\\_%'"
            . " AND COLUMN_KEY = 'PRI' AND DATA_TYPE IN ('int','smallint','mediumint','tinyint')"
        );
        $this->assertSame([], $narrow, json_encode($narrow));
    }

    # 12072026 Columns that hold a user, article or parent id are as wide as the key they point at.
    public function testKeyReferencesAreBigint(): void
    {
        $narrow = $this->all(
            "SELECT TABLE_NAME t, COLUMN_NAME c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE 'zyz\\_%' AND TABLE_NAME NOT LIKE '%bak%'"
            . " AND DATA_TYPE IN ('int','smallint','mediumint') AND (COLUMN_NAME IN ('created_by','updated_by','creator','parent','parent_id','user_id','category_id','carousel_id')"
            . " OR COLUMN_NAME LIKE '%\\_id') AND COLUMN_NAME NOT IN ('serv_auth_user_id','oauth_client_user_id')"
        );
        $this->assertSame([], $narrow, json_encode($narrow));
    }

    # 12072026 The lookups the site runs have an index that starts with the right column.
    public function testLookupIndexesExist(): void
    {
        $want = [
            'article' => ['idx_article_status_published', 'idx_article_status_views', 'idx_article_slug'],
            'article_term' => ['idx_article_term_term_priority', 'idx_article_term_article_data', 'uq_article_term_article_term'],
            'article_meta' => ['uq_article_meta_article_key', 'idx_article_meta_key_int'],
            'term' => ['uq_term_taxonomy_slug', 'idx_term_taxonomy_status'],
            'menu_item' => ['idx_menu_item_menu_parent_status'],
            'user_token' => ['idx_user_token_user'],
            'page_arrangement' => ['uq_page_arrangement_page_block_article', 'uq_page_arrangement_page_block_position_order', 'idx_page_arrangement_block_id', 'idx_page_arrangement_article_id'],
        ];
        foreach ($want as $table => $names) {
            $have = array_column($this->all("SELECT DISTINCT INDEX_NAME n FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'zyz_$table'"), 'n');
            $this->assertSame([], array_values(array_diff($names, $have)), "missing index on $table");
        }
    }
}
