<?php

use yii\base\NotSupportedException;
use yii\db\Migration;

/**
 * Class m201021_035419_cache
 */
class m201021_035419_cache extends Migration
{
    use \lib\single\TextTypeStrait;

    /**
     * {@inheritdoc}
     * @throws NotSupportedException
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%cache}}', [
            'id' => $this->bigPrimaryKey()->unsigned()->unique(),
            'name' => $this->string(255)->notNull(),
            'page' => $this->integer(11)->null(),
//            'expire' => $this->integer()->null(),
            'article_id' => $this->bigInteger()->null(), // If exists
            'body' => $this->longText()->notNull(), // Json type
            'created_at' => $this->integer()->null(),
            'updated_at' => $this->integer()->null(),
//            'frequency' => $this->integer()->notNull()->defaultValue(1),
        ], $tableOptions);

        $this->createIndex('idx_cache_name','{{%cache}}','name');
        $this->createIndex('idx_cache_article_id','{{%cache}}','article_id');
        $this->createIndex('idx_cache_name_page','{{%cache}}',['name','page']);
        $this->createIndex('idx_cache_name_ar_id','{{%cache}}',['name','article_id']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx_cache_name','{{%cache}}');
        $this->dropIndex('idx_cache_name_page','{{%cache}}');
        $this->dropIndex('idx_cache_name_page','{{%cache}}');
        $this->dropIndex('idx_cache_name_ar_id','{{%cache}}');
        $this->dropTable('{{%cache}}');
        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201021_035419_cache cannot be reverted.\n";

        return false;
    }
    */
}
