<?php

use yii\base\NotSupportedException;
use yii\db\Migration;

/**
 * Class m200729_084601_update_article
 */
class m200729_084601_update_article extends Migration
{
    use \lib\single\TextTypeStrait;

    /**
     * {@inheritdoc}
     * @throws NotSupportedException
     */
    public function safeUp()
    {
        $table = z()->db->schema->getTableSchema('{{%article}}');
        // Edit cols
//        $this->alterColumn('{{%article}}', 'id', $this->bigPrimaryKey());
//        $this->alterColumn('{{%article}}', 'title', $this->text()->notNull());
        $this->alterColumn('{{%article}}', 'slug', $this->string(255)->notNull());
        // Add Col
        // string
        $this->addColumn('{{%article}}', 'content', $this->longText()->null());
        $this->addColumn('{{%article}}', 'content_filtered', $this->longText()->null());
        $this->addColumn('{{%article}}', 'description', $this->longText()->null());
        $this->addColumn('{{%article}}', 'keyword', $this->longText()->null());
        $this->addColumn('{{%article}}', 'excerpt', $this->text()->null());
        $this->addColumn('{{%article}}', 'name', $this->string(255)->null());
        $this->addColumn('{{%article}}', 'author_name', $this->string(255)->null());
        $this->addColumn('{{%article}}', 'layout', $this->string(255)->null());
        $this->addColumn('{{%article}}', 'password', $this->string()->null());
        $this->addColumn('{{%article}}', 'guid', $this->string()->null());
        $this->addColumn('{{%article}}', 'type', $this->string(20)->null());
        $this->addColumn('{{%article}}', 'lang', $this->string(10)->null());
//        $this->addColumn('{{%article}}', 'password', $this->string()->null());
        // numeric
        $this->addColumn('{{%article}}', 'cmt_allowed', $this->tinyInteger()->null());
        $this->addColumn('{{%article}}', 'parent', $this->bigInteger()->null());
        $this->addColumn('{{%article}}', 'total_cmt', $this->integer()->null());
        $this->addColumn('{{%article}}', 'total_meta', $this->integer()->null());
        $this->addColumn('{{%article}}', 'total_resource', $this->integer()->null());
        $this->addColumn('{{%article}}', 'views', $this->integer()->null());
        $this->addColumn('{{%article}}', 'like', $this->integer()->null());
        $this->addColumn('{{%article}}', 'rating_score', $this->bigInteger()->null());
        $this->addColumn('{{%article}}', 'rating_avg', $this->float()->null());
        // Drop foreign key
        $this->dropForeignKey('fk_article_author', '{{%article}}');
        $this->dropForeignKey('fk_article_updater', '{{%article}}');
        $this->dropForeignKey('fk_article_category', '{{%article}}');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200729_084601_update_article cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200729_084601_update_article cannot be reverted.\n";

        return false;
    }
    */
}
