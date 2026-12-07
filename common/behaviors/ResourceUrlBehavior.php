<?php

declare(strict_types=1);

namespace common\behaviors;

use common\components\resource\ResourceUrlCodec;
use yii\base\Behavior;
use yii\db\ActiveRecord;

/**
 * Stores resource-tool URLs without the storage domain (see ResourceUrlCodec) in the configured attribute.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ResourceUrlBehavior extends Behavior
{
    public string $attribute = 'body';

    public function events(): array
    {
        return [ActiveRecord::EVENT_BEFORE_INSERT => 'compact', ActiveRecord::EVENT_BEFORE_UPDATE => 'compact'];
    }

    public function compact(): void
    {
        $model = $this->owner;
        $model->{$this->attribute} = ResourceUrlCodec::default()->compact($model->{$this->attribute});
    }
}
