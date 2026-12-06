<?php

use yii\base\NotSupportedException;
use yii\db\Migration;

/**
 * Class m201007_090012_article_meta
 */
class m201007_090012_article_meta extends Migration
{
    use \lib\single\TextTypeStrait;

    /**
     * @return bool|void|null
     * @throws NotSupportedException
     * @throws \yii\db\Exception
     */
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%article_meta}}', [
            'id' => $this->bigPrimaryKey(),
            'article_id' => $this->bigInteger()->notNull(),
            'meta_key' => $this->string(255),
            'meta_value' => $this->longText(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], $tableOptions);

        $arrIndex =  z()->db->createCommand("show index from".'{{%article_meta}}')->queryAll();
        foreach ($arrIndex as $key => $index) {
            if ($index["Key_name"] != "PRIMARY") {
                $this->dropIndex($index["Key_name"],'{{%article_meta}}');
            }
        }
        $this->createIndex('idx_article_meta_article_id','{{%article_meta}}','article_id');
        $this->createIndex('idx_article_meta_meta_key','{{%article_meta}}','meta_key');
    }

    public function down()
    {
        $this->dropIndex('idx_article_meta_article_id','{{%article_meta}}');
        $this->dropIndex('idx_article_meta_meta_key','{{%article_meta}}');
        $this->dropTable('{{%article_meta}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201007_090012_article_meta cannot be reverted.\n";

        return false;
    }
    */
}
