<?php

use yii\db\Migration;

/**
 * Class m200720_142735_taxonomy
 */
class m200720_142735_taxonomy extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%taxonomy}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text()->notNull(),
            'type' => $this->string(255)->notNull(),
            'lang' => $this->smallInteger(4)->notNull(),
            'guid' => $this->bigInteger()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], $tableOptions);
    }

    public function down()
    {
        $this->dropTable('{{%taxonomy}}');
        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200720_142735_taxonomy cannot be reverted.\n";

        return false;
    }
    */
}
