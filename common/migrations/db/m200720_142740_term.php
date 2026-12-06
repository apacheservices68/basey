<?php

use yii\db\Migration;

/**
 * Class m200720_142740_term
 */
class m200720_142740_term extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%term}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string(220)->notNull(),
            'description' => $this->text()->notNull(),
            'slug' => $this->string(255)->notNull(),
            'order' => $this->integer()->notNull(),
            'status' => $this->integer()->notNull(),
            'parent' => $this->bigInteger()->notNull(),
            'taxonomy_id' => $this->bigInteger()->null()->defaultValue(1),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], $tableOptions);
        $arrIndex =  Yii::$app->db->createCommand("show index from".'{{%term}}')->queryAll();
        foreach ($arrIndex as $key => $index) {
            if ($index["Key_name"] != "PRIMARY") {
                $this->dropIndex($index["Key_name"],'{{%term}}');
            }
        }
        $this->createIndex('idx_name_term','{{%term}}','name');
        $this->createIndex('idx_slug_term','{{%term}}','slug');
        $this->createIndex('idx_slug_status_term','{{%term}}',['slug','status']);
        $this->createIndex('idx_name_status_term','{{%term}}',['name','status']);
    }

    public function down()
    {
        $this->dropTable('{{%term}}');
        return true;
    }


}
