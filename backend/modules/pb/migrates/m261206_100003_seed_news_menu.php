<?php

declare(strict_types=1);

use yii\db\Migration;
use yii\db\Query;

/**
 * Seed the menu widget used by the "[News] Menu Blocks" block (menu_id = frontend.vi.news).
 * Placeholder items: edit them in the backend menu widget.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261206_100003_seed_news_menu extends Migration
{
    private const KEY = 'frontend.vi.news';

    public function up(): bool
    {
        # 12062026 Idempotent: never overwrite a menu someone already edited.
        if ((new Query())->from('{{%widget_menu}}')->where(['key' => self::KEY])->exists()) {
            return true;
        }
        $this->insert('{{%widget_menu}}', [
            'key' => self::KEY,
            'title' => 'Frontend news menu',
            'items' => json_encode($this->items(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'status' => 1,
        ]);
        return true;
    }

    public function down(): bool
    {
        $this->delete('{{%widget_menu}}', ['key' => self::KEY]);
        return true;
    }

    private function items(): array
    {
        return [
            ['label' => 'Trang chủ', 'url' => '/'],
            ['label' => 'Tin mới', 'url' => '#'],
            ['label' => 'Thế giới', 'url' => '#'],
            ['label' => 'Thể thao', 'url' => '#'],
            ['label' => 'Liên hệ', 'url' => '#'],
        ];
    }
}
