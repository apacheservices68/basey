<?php

declare(strict_types=1);

namespace common\components\feed;

use common\components\app\AppRegistry;
use Yii;
use yii\base\BootstrapInterface;
use yii\log\DbTarget;

/**
 * Locks MySQL for a domain whose layout provider is not `db`.
 *
 * # 12062026 Runs on bootstrap, right after keyStorage can say which provider the layout uses.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class DataPlaneGuard implements BootstrapInterface
{
    # 12062026 Layout id => app slug that renders it.
    private const APPS = ['family' => 'afamily'];

    public function bootstrap($app): void
    {
        try {
            $locked = $this->shouldLock();
        } catch (\Throwable) {
            # 12062026 Cannot tell which provider this domain uses (Redis down): fail closed, never fall back to MySQL.
            $locked = true;
        }
        if ($locked) {
            $app->set('db', ['class' => LockedConnection::class]);
            $this->silenceDbLog($app);
        }
    }

    private function shouldLock(): bool
    {
        # 12092026 Blocks read through dbHelper: with any driver but redis they need MySQL.
        if (getenv('DATA_DRIVER') !== LayoutProvider::REDIS) {
            return false;
        }
        foreach (self::APPS as $layout => $slug) {
            if ($this->servesApp($slug) && LayoutProvider::driverFor($layout) !== LayoutProvider::DB) {
                return true;
            }
        }
        return false;
    }

    # 12062026 The `db` log target would write errors into MySQL; the file target keeps them, so only the DB one is turned off.
    private function silenceDbLog($app): void
    {
        foreach ($app->getLog()->targets as $target) {
            if ($target instanceof DbTarget) {
                # 12062026 The target keeps the connection it resolved at init, so point it at the locked one as well.
                $target->enabled = false;
                $target->db = $app->get('db');
            }
        }
    }

    private function servesApp(string $slug): bool
    {
        return AppRegistry::slugFor(Yii::$app->request->hostInfo) === $slug;
    }
}
