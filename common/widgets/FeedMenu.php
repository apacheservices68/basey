<?php

declare(strict_types=1);

namespace common\widgets;

use common\components\feed\FeedStore;
use yii\base\InvalidConfigException;
use yii\widgets\Menu;

/**
 * DbMenu twin that reads the menu items from the Redis feed (`menu:<key>`), never from MySQL.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedMenu extends Menu
{
    public ?string $key = null;

    public function init(): void
    {
        $row = FeedStore::app()->getJson(\common\components\feed\FeedKey::menu($this->key));
        if ($row === null) {
            throw new InvalidConfigException('Menu not found in feed: ' . $this->key);
        }
        $this->items = $row['items'];
    }
}
