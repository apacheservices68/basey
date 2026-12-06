<?php

use yii\db\Migration;

/**
 * Class m200708_172037_dynamic_page
 */
class m200708_172037_dynamic_page extends Migration
{
    use \lib\single\TextTypeStrait;

    /**
     * {@inheritdoc}
     * @throws \yii\base\NotSupportedException
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%dynamic_page}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string(255)->notNull(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text()->null(),
            'keywords' => $this->text()->null(),
            'parent' => $this->integer()->notNull(),
            'layout' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'lang' => $this->integer()->null(),
            'guid' => $this->string(255)->null(),
            'status' => $this->smallInteger()->notNull(),
            'allow_index' => $this->integer()->null(),
            'allow_follow' => $this->integer()->null(),
            'cache_value' => $this->integer()->null(),
            'display_type' => $this->string(255)->null(),
            'display_app' => $this->string(255)->null(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ],$tableOptions);

        $this->createTable('{{%dynamic_page_block}}', [
            'page_id' => $this->bigInteger()->notNull(),
            'block_id' => $this->bigInteger()->notNull(),
            'block_order' => $this->bigInteger()->notNull(),
            'region' => $this->integer()->notNull(),
            'status' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ],$tableOptions);
        $this->addPrimaryKey('page-block_pk', '{{%dynamic_page_block}}', ['page_id', 'block_id']);

        $this->createTable('{{%block}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string()->notNull(),
            'type' => $this->string()->notNull(),
            'creator' => $this->integer()->notNull(),
            'status' => $this->integer()->notNull(),
            'params' => $this->longText()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ],$tableOptions);

        $this->createIndex('idx_page_status_dynamic_page','{{%dynamic_page}}',['id' , 'status']);
        $this->createIndex('idx_slug_status_dynamic_page','{{%dynamic_page}}',['slug' , 'status']);
        $this->createIndex('idx_slug_dynamic_page','{{%dynamic_page}}','slug');
        $this->createIndex('idx_page_status_dynamic_page_block','{{%dynamic_page_block}}',['page_id' , 'status']);
        $this->createIndex('idx_block_status_dynamic_page_block','{{%dynamic_page_block}}',['block_id' , 'status']);
        $this->createIndex('idx_page_region_status_dynamic_page_block','{{%dynamic_page_block}}',['page_id' ,'region', 'status']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%dynamic_page}}');
        $this->dropTable('{{%dynamic_page_block}}');
        $this->dropTable('{{%block}}');
        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200708_172037_dynamic_page cannot be reverted.\n";

        return false;
    }
    */
}
