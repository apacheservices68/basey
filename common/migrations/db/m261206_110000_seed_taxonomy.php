<?php

declare(strict_types=1);

use yii\db\Migration;
use yii\db\Query;

/**
 * Seed the default taxonomy (id 1). Terms and the featured block form already point at taxonomy_id = 1.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261206_110000_seed_taxonomy extends Migration
{
    public function up(): bool
    {
        # 12062026 Idempotent: keep an existing taxonomy 1 untouched.
        if ((new Query())->from('{{%taxonomy}}')->where(['id' => 1])->exists()) {
            return true;
        }
        $now = time();
        $this->insert('{{%taxonomy}}', [
            'id' => 1,
            'name' => 'Category',
            'description' => 'Default category taxonomy',
            'type' => 'category',
            'lang' => 1,
            'guid' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return true;
    }

    public function down(): bool
    {
        $this->delete('{{%taxonomy}}', ['id' => 1]);
        return true;
    }
}
