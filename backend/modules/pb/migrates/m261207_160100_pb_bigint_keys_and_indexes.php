<?php

use common\components\db\KeyWidener;
use yii\db\Migration;

/**
 * Page builder tables: BIGINT user keys and indexes for the lookups (creator, type, parent).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261207_160100_pb_bigint_keys_and_indexes extends Migration
{
    public function up()
    {
        $keys = new KeyWidener($this->db);
        $keys->widen(['block' => ['creator'], 'block_revision' => ['created_by'], 'dynamic_page' => ['creator']]);
        $keys->index([
            'block' => ['idx_block_creator' => ['creator'], 'idx_block_type' => ['type']],
            'block_revision' => ['idx_block_revision_created_by' => ['created_by']],
            'dynamic_page' => ['idx_dynamic_page_parent' => ['parent']],
        ]);
    }

    public function down()
    {
        echo "m261207_160100_pb_bigint_keys_and_indexes cannot be reverted.\n";
        return false;
    }
}
