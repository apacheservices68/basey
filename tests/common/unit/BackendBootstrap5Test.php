<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;

/**
 * Guards the Bootstrap 5 migration of the backend: no bootstrap4 classes may creep back in.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class BackendBootstrap5Test extends Unit
{
    # 12062026 Files of the backend app (the frontend and templates intentionally stay on Bootstrap 4).
    private function backendPhpFiles(): array
    {
        $files = [];
        $root = codecept_root_dir() . 'backend';
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            $path = $file->getPathname();
            if ($file->getExtension() === 'php' && !str_contains($path, '/web/') && !str_contains($path, '/runtime/')) {
                $files[] = $path;
            }
        }
        return $files;
    }

    public function testBackendDoesNotUseBootstrap4Widgets(): void
    {
        foreach ($this->backendPhpFiles() as $path) {
            $this->assertStringNotContainsString('yii\\bootstrap4', (string)file_get_contents($path), $path);
        }
    }

    public function testBackendHasNoBootstrap4DataAttributes(): void
    {
        foreach ($this->backendPhpFiles() as $path) {
            $this->assertDoesNotMatchRegularExpression(
                '/(?<![\w-])data-(target|dismiss)=|data-toggle="(dropdown|modal|collapse|tab|tooltip|popover)"/',
                (string)file_get_contents($path),
                $path
            );
        }
    }

    public function testAdminLteBundleIsVersion4(): void
    {
        $src = (string)file_get_contents(codecept_root_dir() . 'common/assets/AdminLte.php');
        $this->assertStringContainsString('npm-asset/admin-lte', $src);
        $this->assertStringContainsString('yii\\bootstrap5\\BootstrapAsset', $src);
        $this->assertStringNotContainsString('almasaeed2010', $src);
    }

    public function testBackendConfigSetsBootstrapVersion(): void
    {
        $src = (string)file_get_contents(codecept_root_dir() . 'backend/config/web.php');
        $this->assertStringContainsString("'bsVersion' => '5.x'", $src);
        $this->assertStringContainsString('yii\\bootstrap5\\LinkPager', $src);
    }
}
