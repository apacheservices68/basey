<?php

use yii\db\Migration;

/**
 * Hand-made article placement per page block ("Xếp trang"). A row with position 0 / article 0 only says the block
 * is unlocked on that page, so an unlocked block with no article is remembered.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261208_100000_page_arrangement extends Migration
{
    private const TABLE = '{{%page_arrangement}}';

    public function up()
    {
        $this->createTable(self::TABLE, [
            'id' => $this->bigPrimaryKey(),
            'page_id' => $this->bigInteger()->notNull(),
            'block_id' => $this->bigInteger()->notNull(),
            'position' => $this->tinyInteger()->unsigned()->notNull()->defaultValue(0),
            'sort_order' => $this->smallInteger()->unsigned()->notNull()->defaultValue(0),
            'article_id' => $this->bigInteger()->notNull()->defaultValue(0),
            'created_by' => $this->bigInteger(),
            'created_at' => $this->integer()->notNull(),
        ]);
        $this->createIndex('uq_page_arrangement_page_block_article', self::TABLE, ['page_id', 'block_id', 'article_id'], true);
        $this->createIndex('uq_page_arrangement_page_block_position_order', self::TABLE, ['page_id', 'block_id', 'position', 'sort_order'], true);
        $this->createIndex('idx_page_arrangement_block_id', self::TABLE, 'block_id');
        $this->createIndex('idx_page_arrangement_article_id', self::TABLE, 'article_id');
    }

    public function down()
    {
        foreach (['uq_page_arrangement_page_block_article', 'uq_page_arrangement_page_block_position_order', 'idx_page_arrangement_block_id', 'idx_page_arrangement_article_id'] as $index) {
            $this->dropIndex($index, self::TABLE);
        }
        $this->dropTable(self::TABLE);
        return true;
    }
}
