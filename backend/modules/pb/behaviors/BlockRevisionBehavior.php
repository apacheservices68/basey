<?php

declare(strict_types=1);

namespace backend\modules\pb\behaviors;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\BlockRevision;
use yii\base\Behavior;
use yii\db\ActiveRecord;

/**
 * Writes a BlockRevision after each insert/update of a Block.
 *
 * @property Block $owner
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class BlockRevisionBehavior extends Behavior
{
    public function events(): array
    {
        return [
            ActiveRecord::EVENT_AFTER_INSERT => 'snapshot',
            ActiveRecord::EVENT_AFTER_UPDATE => 'snapshot',
        ];
    }

    public function snapshot(): void
    {
        $revision = new BlockRevision([
            'block_id' => $this->owner->id,
            'version' => $this->nextVersion(),
            'name' => $this->owner->name,
            'type' => $this->owner->type,
            'params' => $this->owner->params,
            'created_by' => $this->currentUserId(),
            'created_at' => time(),
        ]);
        $revision->save(false);
    }

    private function nextVersion(): int
    {
        return 1 + (int)BlockRevision::find()->where(['block_id' => $this->owner->id])->max('version');
    }

    # 12062026 Console runs (seed, migrate) have no web user.
    private function currentUserId(): ?int
    {
        return isConsole() ? null : ((int)user()->id ?: null);
    }
}
