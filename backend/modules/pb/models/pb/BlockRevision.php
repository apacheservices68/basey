<?php

declare(strict_types=1);

namespace backend\modules\pb\models\pb;

use yii\db\ActiveRecord;

/**
 * Snapshot of a block taken on every save.
 *
 * @property int $id
 * @property int $block_id
 * @property int $version
 * @property string $name
 * @property string $type
 * @property string $params
 * @property int|null $created_by
 * @property int $created_at
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class BlockRevision extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%block_revision}}';
    }

    public function getBlock()
    {
        return $this->hasOne(Block::class, ['id' => 'block_id']);
    }
}
