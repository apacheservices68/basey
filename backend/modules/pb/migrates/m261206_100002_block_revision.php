<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Revision history for blocks: every save of a block stores a snapshot.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261206_100002_block_revision extends Migration
{
    public function up(): bool
    {
        $this->createTable('{{%block_revision}}', [
            'id' => $this->bigPrimaryKey(),
            'block_id' => $this->bigInteger()->notNull(),
            'version' => $this->integer()->notNull(),
            'name' => $this->string()->notNull(),
            'type' => $this->string()->notNull(),
            'params' => 'LONGTEXT NOT NULL',
            'created_by' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');
        $this->createIndex('uq_block_revision_version', '{{%block_revision}}', ['block_id', 'version'], true);
        # 12062026 Revisions follow their block when it is deleted.
        $this->addForeignKey('fk_block_revision_block', '{{%block_revision}}', 'block_id', '{{%block}}', 'id', 'CASCADE', 'CASCADE');
        return true;
    }

    public function down(): bool
    {
        $this->dropTable('{{%block_revision}}');
        return true;
    }
}
