<?php declare(strict_types=1);

namespace tests\common\_support;

use Codeception\Module;
use Symfony\Component\Process\Process;
use yii\console\Application;

/**
 * Console test helper: real subprocess for CLI behaviour, in-process app for components.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ConsoleHelper extends Module
{
    /**
     * # 12062026 Runs "php tests/bin/yii <route> ..." so real stdout/exit code are observed.
     *
     * @param string $route e.g. "migrate/new"
     * @param string[] $args extra CLI arguments
     * @return array{0:int,1:string} exit code and combined output
     */
    public function runConsole(string $route, array $args = []): array
    {
        $process = new Process([PHP_BINARY, YII_APP_BASE_PATH . '/tests/bin/yii', $route, '--interactive=0', ...$args], YII_APP_BASE_PATH);
        $process->setTimeout(120);
        $process->run();
        return [$process->getExitCode() ?? 1, $process->getOutput() . $process->getErrorOutput()];
    }

    # 12062026 In-process console application for component-level assertions (db, mailer...).
    public function getConsoleApp(): Application
    {
        return new Application(require YII_APP_BASE_PATH . '/tests/config/console/app.php');
    }
}
