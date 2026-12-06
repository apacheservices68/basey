f<?php

use yii\db\Migration;

/**
 * Class m200720_142904_resource
 */
class m200720_142904_resource extends Migration
{
    /**
     * @return bool|void
     * @throws \yii\db\Exception
     */
    public function safeUp()
    {
        $this->createTable('{{%resource}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'body' => $this->text()->notNull(),
            'path' => $this->string()->notNull(),
            'type' => $this->string()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'creator' => $this->integer()->null()->defaultValue(99999), // anonymous user
            'where' => $this->string()->defaultValue('local'),
            'isDeleted' => $this->boolean()->defaultValue(false)
        ]);

        $arrIndex =  z()->db->createCommand("show index from".'{{%resource}}')->queryAll();
        foreach ($arrIndex as $key => $index) {
            if ($index["Key_name"] != "PRIMARY") {
                $this->dropIndex($index["Key_name"],'{{%resource}}');
            }
        }
        $this->createIndex('idx_name_rs','{{%resource}}','name');
        $this->createIndex('idx_type_rs','{{%resource}}','type');
        $this->createIndex('idx_created_at_rs','{{%resource}}','created_at');

//        $this->addForeignKey('fk_resource_user', '{{%resource}}', 'creator', '{{%user}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @return bool|void
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_resource_user', '{{%resource}}');

        $this->dropTable('{{%resource}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200720_142904_resource cannot be reverted.\n";

        return false;
    }
    */
}
