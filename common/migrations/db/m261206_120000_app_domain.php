<?php

use yii\db\Migration;

/**
 * Adds `domain` to the app table so domain => slug can be managed from the DB.
 * The .env map stays as the fallback.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261206_120000_app_domain extends Migration
{
    public function safeUp()
    {
        # 12062026 Nullable: rows without a domain are simply ignored by AppRegistry.
        $this->addColumn('{{%app}}', 'domain', $this->string(255)->null()->after('slug'));
        $this->createIndex('uq_app_domain', '{{%app}}', 'domain', true);

        # 12062026 Mirror the .env entries that already exist; same slugs, so nothing changes at runtime.
        $this->mirrorEnvApp('bhd.localhost', 'bhd', 'Bách Hóa Đậu');
        $this->mirrorEnvApp('news.localhost', 'news', 'News');
    }

    public function safeDown()
    {
        $this->delete('{{%app}}', ['slug' => 'news', 'domain' => 'news.localhost']);
        $this->dropIndex('uq_app_domain', '{{%app}}');
        $this->dropColumn('{{%app}}', 'domain');
        return true;
    }

    private function mirrorEnvApp(string $domain, string $slug, string $name): void
    {
        $exists = (new \yii\db\Query())->from('{{%app}}')->where(['slug' => $slug])->exists($this->db);
        if ($exists) {
            $this->update('{{%app}}', ['domain' => $domain], ['slug' => $slug, 'domain' => null]);
            return;
        }
        $this->insert('{{%app}}', [
            'name' => $name, 'slug' => $slug, 'domain' => $domain, 'status' => 1,
            'description' => $name, 'created_at' => time(), 'updated_at' => time(),
        ]);
    }
}
