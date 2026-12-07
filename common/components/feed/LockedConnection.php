<?php

declare(strict_types=1);

namespace common\components\feed;

use LogicException;
use yii\db\Connection;

/**
 * A `db` connection that refuses to open. Installed while a page must come only from its chosen data provider,
 * so any stray MySQL access fails loudly (and shows the 404 page) instead of silently falling back.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class LockedConnection extends Connection
{
    public function open(): void
    {
        throw new LogicException('MySQL is locked: this page is served only by its configured data provider.');
    }
}
