<?php

use yii\db\Migration;
use yii\db\Query;

/**
 * Gives the afamily demo articles a priority (article_meta.priority) and sets the home hero block to use it.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261207_120000_afamily_priority extends Migration
{
    private const MARKER = 'afamily-demo';

    public function safeUp()
    {
        $ids = (new Query())->select('id')->from('{{%article}}')->where(['guid' => self::MARKER])->column();
        foreach ($ids as $id) {
            $has = (new Query())->from('{{%article_meta}}')->where(['article_id' => $id, 'meta_key' => 'priority'])->exists();
            $has || $this->insert('{{%article_meta}}', ['article_id' => $id, 'meta_key' => 'priority',
                'meta_value' => (string)\console\components\family\ArticleSeeder::priorityFor((int)$id), 'created_at' => time(), 'updated_at' => time()]);
        }
        $this->heroLead('priority');
    }

    public function safeDown()
    {
        $this->heroLead('latest');
        $this->delete('{{%article_meta}}', ['meta_key' => 'priority', 'article_id' => (new Query())->select('id')->from('{{%article}}')->where(['guid' => self::MARKER])]);
        return true;
    }

    # 12072026 Params are JSON; only the hero block of the afamily home page changes.
    private function heroLead(string $lead): void
    {
        # 12072026 Fresh databases (tests) have no page-builder tables yet.
        if ($this->db->schema->getTableSchema('{{%block}}', true) === null) {
            return;
        }
        foreach ((new Query())->select(['id', 'params'])->from('{{%block}}')->where(['type' => 'family_hero'])->all() as $row) {
            $params = \common\components\pageblock\BlockParamsCodec::decode((string)$row['params']);
            $params['lead'] = $lead;
            $this->update('{{%block}}', ['params' => \common\components\pageblock\BlockParamsCodec::encode($params)], ['id' => $row['id']]);
        }
    }
}
