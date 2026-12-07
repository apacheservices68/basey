<?php

declare(strict_types=1);

namespace common\components\article;

use common\models\ArticleMeta;
use Yii;
use yii\db\Connection;

/**
 * Saves many article meta values with one upsert (unique article_id + meta_key), so two requests never create a duplicate key.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArticleMetaWriter
{
    private const COLUMNS = ['article_id', 'meta_key', 'value_type', 'meta_value', 'meta_int', 'created_at', 'updated_at'];

    public function __construct(private readonly ?Connection $db = null)
    {
    }

    /**
     * @param array<string, scalar|null> $values meta_key => value
     */
    public function write(int $articleId, array $values): void
    {
        if ($values === []) {
            return;
        }
        $db = $this->db ?? Yii::$app->db;
        $params = [];
        $sql = $db->getQueryBuilder()->batchInsert(ArticleMeta::tableName(), self::COLUMNS, $this->rows($articleId, $values), $params);
        $db->createCommand($sql . $this->onDuplicate(), $params)->execute();
    }

    /**
     * @param array<string, scalar|null> $values
     * @return list<array<int, mixed>>
     */
    private function rows(int $articleId, array $values): array
    {
        $now = time();
        $rows = [];
        foreach ($values as $key => $value) {
            $key = (string)$key;
            $rows[] = [$articleId, $key, ArticleMeta::typeOf($key), (string)$value, ArticleMeta::intOf($key, $value), $now, $now];
        }
        return $rows;
    }

    # 12072026 created_at is kept on update; only the value, its type and updated_at change.
    private function onDuplicate(): string
    {
        return ' ON DUPLICATE KEY UPDATE value_type = VALUES(value_type), meta_value = VALUES(meta_value),'
            . ' meta_int = VALUES(meta_int), updated_at = VALUES(updated_at)';
    }
}
