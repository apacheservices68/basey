<?php

declare(strict_types=1);

use common\components\pageblock\BlockParamsCodec;
use common\components\pageblock\RegionKeyResolver;
use yii\db\Migration;
use yii\db\Query;

/**
 * Rebuild the page-block cluster: surrogate PK + FKs on dynamic_page_block, JSON params,
 * region_key, bigint parent. Old tables are kept as *_bak12062026.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261206_100001_pb_rebuild_tables extends Migration
{
    private const BAK = '_bak12062026';
    private const OPTIONS = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

    public function up(): bool
    {
        # 12062026 Read and convert everything first so a bad row aborts before any DDL runs.
        $blocks = $this->convertedBlocks();
        $pages = (new Query())->from('{{%dynamic_page}}')->orderBy('id')->all();
        $placements = $this->placementsWithRegionKey($pages);

        $this->backupOldTables();
        $this->createPageTable();
        $this->createBlockTable();
        $this->createPlacementTable();

        $this->copy('{{%dynamic_page}}', $pages);
        $this->copy('{{%block}}', $blocks);
        $this->copy('{{%dynamic_page_block}}', $placements);
        $this->addForeignKeys();
        return true;
    }

    public function down(): bool
    {
        foreach (['dynamic_page_block', 'dynamic_page', 'block'] as $table) {
            if (!$this->db->getTableSchema('{{%' . $table . self::BAK . '}}', true)) {
                echo "Backup table for {$table} is missing, cannot revert.\n";
                return false;
            }
        }
        $this->dropTable('{{%dynamic_page_block}}');
        $this->dropTable('{{%dynamic_page}}');
        $this->dropTable('{{%block}}');
        foreach (['block', 'dynamic_page', 'dynamic_page_block'] as $table) {
            $this->renameTable('{{%' . $table . self::BAK . '}}', '{{%' . $table . '}}');
        }
        return true;
    }

    private function convertedBlocks(): array
    {
        $rows = (new Query())->from('{{%block}}')->orderBy('id')->all();
        foreach ($rows as &$row) {
            $row['params'] = BlockParamsCodec::normalize($row['params']);
        }
        return $rows;
    }

    # 12062026 Placements keep their legacy order; region_key comes from the page layout.
    private function placementsWithRegionKey(array $pages): array
    {
        $layouts = array_column($pages, 'layout', 'id');
        $resolver = new RegionKeyResolver();
        $rows = (new Query())->from('{{%dynamic_page_block}}')->orderBy(['page_id' => SORT_ASC, 'region' => SORT_ASC, 'block_order' => SORT_ASC])->all();
        $blockIds = array_column((new Query())->select('id')->from('{{%block}}')->all(), 'id');
        foreach ($rows as &$row) {
            if (!isset($layouts[$row['page_id']]) || !in_array($row['block_id'], $blockIds)) {
                throw new RuntimeException("Orphan placement page={$row['page_id']} block={$row['block_id']}");
            }
            $row['region_key'] = $resolver->resolve((string)$layouts[$row['page_id']], (int)$row['region']);
        }
        return $rows;
    }

    private function backupOldTables(): void
    {
        foreach (['dynamic_page_block', 'dynamic_page', 'block'] as $table) {
            $this->renameTable('{{%' . $table . '}}', '{{%' . $table . self::BAK . '}}');
        }
    }

    private function createPageTable(): void
    {
        $this->createTable('{{%dynamic_page}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string(255)->notNull(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text()->null(),
            'keywords' => $this->text()->null(),
            'parent' => $this->bigInteger()->notNull()->defaultValue(0),
            'layout' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'lang' => $this->integer()->null(),
            'guid' => $this->string(255)->null(),
            'status' => $this->smallInteger()->notNull(),
            'allow_index' => $this->integer()->null(),
            'allow_follow' => $this->integer()->null(),
            'cache_value' => $this->integer()->null(),
            'display_type' => $this->string(255)->null(),
            'display_app' => $this->string(255)->null(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], self::OPTIONS);
        $this->createIndex('idx_page_status_dynamic_page', '{{%dynamic_page}}', ['id', 'status']);
        $this->createIndex('idx_slug_status_dynamic_page', '{{%dynamic_page}}', ['slug', 'status']);
        $this->createIndex('idx_slug_dynamic_page', '{{%dynamic_page}}', 'slug');
    }

    private function createBlockTable(): void
    {
        $this->createTable('{{%block}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string()->notNull(),
            'type' => $this->string()->notNull(),
            'creator' => $this->integer()->notNull(),
            'status' => $this->integer()->notNull(),
            'params' => 'LONGTEXT NOT NULL',
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], self::OPTIONS);
        # 12062026 No CHECK json_valid here: Yii would then treat the column as JSON and double-encode strings.
    }

    private function createPlacementTable(): void
    {
        $this->createTable('{{%dynamic_page_block}}', [
            'id' => $this->bigPrimaryKey(),
            'page_id' => $this->bigInteger()->notNull(),
            'block_id' => $this->bigInteger()->notNull(),
            'block_order' => $this->bigInteger()->notNull(),
            'region' => $this->integer()->notNull(),
            'region_key' => $this->string(100)->notNull()->defaultValue(''),
            'status' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ], self::OPTIONS);
        $this->createIndex('idx_dpb_page_region_status_order', '{{%dynamic_page_block}}', ['page_id', 'region', 'status', 'block_order']);
        $this->createIndex('idx_dpb_page_region_key', '{{%dynamic_page_block}}', ['page_id', 'region_key', 'status']);
        $this->createIndex('idx_dpb_block_status', '{{%dynamic_page_block}}', ['block_id', 'status']);
    }

    private function addForeignKeys(): void
    {
        # 12062026 Deleting a page drops its placements; a block in use cannot be deleted.
        $this->addForeignKey('fk_dpb_page', '{{%dynamic_page_block}}', 'page_id', '{{%dynamic_page}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_dpb_block', '{{%dynamic_page_block}}', 'block_id', '{{%block}}', 'id', 'RESTRICT', 'CASCADE');
    }

    private function copy(string $table, array $rows): void
    {
        if ($rows === []) {
            return;
        }
        $columns = array_keys($rows[0]);
        $this->batchInsert($table, $columns, array_map('array_values', $rows));
    }
}
