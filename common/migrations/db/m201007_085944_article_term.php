<?php

use yii\db\Migration;

/**
 * Class m201007_085944_article_term
 */
class m201007_085944_article_term extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%article_term}}', [
            'id' => $this->bigPrimaryKey(),
            'term_id' => $this->bigInteger()->notNull(),
            'article_id' => $this->bigInteger()->notNull(),
            'data' => $this->smallInteger(2)->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], $tableOptions);
        try {
            $arrIndex = z()->db->createCommand("show index from" . '{{%article_term}}')->queryAll();
        } catch (\yii\db\Exception $e) {
        }
        foreach ($arrIndex as $key => $index) {
            if ($index["Key_name"] != "PRIMARY") {
                $this->dropIndex($index["Key_name"],'{{%article_term}}');
            }
        }
        $this->createIndex('idx_article_term_article_id','{{%article_term}}','article_id');
        $this->createIndex('idx_article_term_term_id','{{%article_term}}','term_id');
        $this->createIndex('idx_article_term_data','{{%article_term}}','data');
    }

    public function down()
    {
        $this->dropIndex('idx_article_term_article_id','{{%article_term}}');
        $this->dropIndex('idx_article_term_term_id','{{%article_term}}');
        $this->dropIndex('idx_article_term_data','{{%article_term}}');
        $this->dropTable('{{%article_term}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201007_085944_article_term cannot be reverted.\n";

        return false;
    }
    */
}
