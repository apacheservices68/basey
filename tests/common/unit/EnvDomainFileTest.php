<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\app\EnvDomainFile;
use common\models\App;

/**
 * Saving or deleting an App in the backend rewrites only the APP_CONFIG_DEFAULT line of `.env`.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class EnvDomainFileTest extends Unit
{
    private string $file;

    protected function _before(): void
    {
        # 12062026 APP_ENV_FILE points at this temp copy (tests/_bootstrap.php), the real .env is never touched.
        $this->file = (string)env('APP_ENV_FILE');
        file_put_contents($this->file, "A=1\nAPP_CONFIG_DEFAULT=\"http://a.test,aa|http://b.test,bb\"\nZ=\"x|y\"\n");
    }

    protected function _after(): void
    {
        App::deleteAll(['slug' => 'tenv']);
        @unlink($this->file);
    }

    private function line(): string
    {
        preg_match('/^APP_CONFIG_DEFAULT=.*$/m', (string)file_get_contents($this->file), $m);
        return $m[0];
    }

    public function testSaveAddsReplacesAndKeepsOtherLines(): void
    {
        $env = new EnvDomainFile($this->file);
        $env->save('cc', 'c.test', true);
        $this->assertSame('APP_CONFIG_DEFAULT="http://a.test,aa|http://b.test,bb|http://c.test,cc"', $this->line());
        $env->save('bb2', 'b.test', true);
        $this->assertSame('APP_CONFIG_DEFAULT="http://a.test,aa|http://c.test,cc|http://b.test,bb2"', $this->line());
        $this->assertStringContainsString("A=1\n", (string)file_get_contents($this->file));
        $this->assertStringContainsString("Z=\"x|y\"\n", (string)file_get_contents($this->file));
    }

    public function testRenamedDomainReplacesTheOldOne(): void
    {
        (new EnvDomainFile($this->file))->save('aa', 'a2.test', true, 'a.test');
        $this->assertSame('APP_CONFIG_DEFAULT="http://b.test,bb|http://a2.test,aa"', $this->line());
    }

    public function testDisabledOrRemovedAppLeavesTheFile(): void
    {
        $env = new EnvDomainFile($this->file);
        $env->save('aa', 'a.test', false);
        $this->assertSame('APP_CONFIG_DEFAULT="http://b.test,bb"', $this->line());
        $env->remove('b.test');
        $this->assertSame('APP_CONFIG_DEFAULT=""', $this->line());
    }

    public function testNoFileMeansNoWrite(): void
    {
        $missing = sys_get_temp_dir() . '/zyztest-missing.env';
        (new EnvDomainFile($missing))->save('aa', 'a.test', true);
        $this->assertFileDoesNotExist($missing);
    }

    # 12062026 The model hook: backend CRUD ends up in the file.
    public function testModelCrudWritesTheFile(): void
    {
        $app = new App(['name' => 'T', 'slug' => 'tenv', 'domain' => 'env-crud.test', 'status' => 1]);
        $app->save();
        $this->assertStringContainsString('http://env-crud.test,tenv', $this->line());
        $app->domain = 'env-crud2.test';
        $app->save();
        $this->assertStringNotContainsString('env-crud.test', $this->line());
        $this->assertStringContainsString('http://env-crud2.test,tenv', $this->line());
        $app->delete();
        $this->assertStringNotContainsString('tenv', $this->line());
    }
}
