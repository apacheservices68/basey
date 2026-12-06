<?php declare(strict_types=1);

namespace tests\console;

use tests\Support\ConsoleTester;

/**
 * Console application: boots, DB works, migrations are applied, mailer sends.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ConsoleCest
{
    # 12062026 Console help lists commands and exits 0.
    public function helpWorks(ConsoleTester $I): void
    {
        [$code, $out] = $I->runConsole('help');
        $I->assertSame(0, $code);
        $I->assertStringContainsString('migrate', $out);
    }

    # 12062026 Test DB must be fully migrated (nothing pending).
    public function noPendingMigrations(ConsoleTester $I): void
    {
        [$code, $out] = $I->runConsole('migrate/new');
        $I->assertSame(0, $code);
        $I->assertStringContainsString('No new migrations found', $out);
    }

    # 12062026 Application components resolve and DB is reachable.
    public function dbComponentIsActive(ConsoleTester $I): void
    {
        $app = $I->getConsoleApp();
        $app->db->open();
        $I->assertTrue($app->db->getIsActive());
    }

    # 12062026 Mailer uses the file transport under test, so no real mail leaves the box.
    public function mailerWritesToFile(ConsoleTester $I): void
    {
        $app = $I->getConsoleApp();
        $I->assertTrue($app->mailer->useFileTransport);
        $sent = $app->mailer->compose()
            ->setFrom('robot@example.com')->setTo('qa@example.com')
            ->setSubject('console test')->setTextBody('hello')->send();
        $I->assertTrue($sent);
    }
}
