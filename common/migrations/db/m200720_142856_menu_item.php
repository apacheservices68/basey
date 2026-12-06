<?php

use yii\db\Migration;

/**
 * Class m200720_142856_menu_item
 */
class m200720_142856_menu_item extends Migration
{
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%menu_item}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text()->notNull(),
            'value' => $this->text()->notNull(),
            'type' => $this->string(255)->notNull(),
            'order' => $this->integer()->notNull(),
            'parent' => $this->bigInteger()->notNull(),
            'menu_id' => $this->bigInteger()->null()->defaultValue(1),
            'status' => $this->integer()->null()->defaultValue(1),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], $tableOptions);
        $this->createIndex('idx_menu_id_parent_menu_item','{{%menu_item}}',['id','parent']);
        $this->createIndex('idx_menu_id_parent_status_menu_item','{{%menu_item}}',['id','parent','status']);
//        $this->addForeignKey('fk_menu_item_menu', '{{%menu_item}}', 'menu_id', '{{%menu}}', 'id', 'NO ACTION', 'NO ACTION');
    }

    public function down()
    {
        $this->dropTable('{{%menu_item}}');
        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200720_142856_menu_item cannot be reverted.\n";

        return false;
    }
    */
}
