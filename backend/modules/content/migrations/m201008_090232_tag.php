<?php

use yii\db\Migration;

/**
 * Class m201008_090232_tag
 */
class m201008_090232_tag extends Migration
{
    use \lib\single\TextTypeStrait;

    /**
     * {@inheritdoc}
     * @throws \yii\db\Exception
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%tag}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string(255)->notNull(),
            'frequency' => $this->integer()->notNull()->defaultValue(1),
            'slug' => $this->string(255)->notNull(),
        ], $tableOptions);

        $this->createTable('{{%tag_relationship}}', [
            'tag_id' => $this->bigInteger()->notNull(),
            'article_id' => $this->bigInteger()->notNull(),
        ], $tableOptions);

        $arrIndex =  z()->db->createCommand("show index from".'{{%tag}}')->queryAll();
        foreach ($arrIndex as $key => $index) {
            if ($index["Key_name"] != "PRIMARY") {
                $this->dropIndex($index["Key_name"],'{{%tag}}');
            }
        }
        $arrIndex =  z()->db->createCommand("show index from".'{{%tag_relationship}}')->queryAll();
        foreach ($arrIndex as $key => $index) {
            if ($index["Key_name"] != "PRIMARY") {
                $this->dropIndex($index["Key_name"],'{{%tag_relationship}}');
            }
        }
        $this->createIndex('idx_tag_name','{{%tag}}','name');
        $this->createIndex('idx_tag_slug','{{%tag}}','slug');
        $this->createIndex('idx_tag_relationship_tag_id','{{%tag_relationship}}','tag_id');
        $this->createIndex('idx_tag_relationship_article_id','{{%tag_relationship}}','article_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx_tag_name','{{%tag}}');
        $this->dropIndex('idx_tag_slug','{{%tag}}');
        $this->dropIndex('idx_tag_relationship_tag_id','{{%tag_relationship}}');
        $this->dropIndex('idx_tag_relationship_article_id','{{%tag_relationship}}');

        $this->dropTable('{{%tag_relationship}}');
        $this->dropTable('{{%tag}}');
        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201008_090232_tag cannot be reverted.\n";

        return false;
    }
    */
}
