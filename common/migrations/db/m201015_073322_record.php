<?php

use yii\base\NotSupportedException;
use yii\db\Migration;
use lib\single\TextTypeStrait;

/**
 * Class m201015_073322_record
 */
class m201015_073322_record extends Migration
{
    use TextTypeStrait;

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

        $this->createTable('{{%record}}', [
            'id' => $this->bigPrimaryKey(),
            'phone' => $this->string(20)->notNull(),
            'address' => $this->string(255)->notNull(),
            'nickname' => $this->string(64)->notNull(),
            'name' => $this->string(255)->notNull(),
            'frequency' => $this->integer()->notNull()->defaultValue(1),
            'created_by' => $this->integer()->null(),
            'body' => $this->longText()->notNull(),
        ], $tableOptions);

        // second number , communication , note

        $this->createTable('{{%record_meta}}', [
            'id' => $this->bigPrimaryKey(),
            'key' => $this->string(255)->notNull(),
            'value' => $this->longText()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx_record_phone','{{%record}}','phone');
        $this->createIndex('idx_record_address','{{%record}}','address');
        $this->createIndex('idx_record_nickname','{{%record}}','nickname');
        $this->createIndex('idx_record_meta_key','{{%record_meta}}','key');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx_record_phone','{{%record}}');
        $this->dropIndex('idx_record_address','{{%record}}');
        $this->dropIndex('idx_record_nickname','{{%record}}');
        $this->dropIndex('idx_record_meta_key','{{%record_meta}}');
        $this->dropTable('{{%record}}');
        $this->dropTable('{{%record_meta}}');
        return true;
    }
}
