<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use console\components\family\ImageFactory;
use yii\helpers\FileHelper;

/**
 * Generated cover images: light, multi-colour and reproducible.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ImageFactoryTest extends Unit
{
    /** @var string[] */
    private array $dirs = [];

    protected function _after(): void
    {
        foreach ($this->dirs as $dir) {
            FileHelper::removeDirectory($dir);
        }
    }

    public function testGeneratesRequestedCountOfLightJpegs(): void
    {
        $dir = $this->tmp();
        $names = (new ImageFactory())->generate($dir, 5);
        $this->assertSame(['img-01.jpg', 'img-02.jpg', 'img-03.jpg', 'img-04.jpg', 'img-05.jpg'], $names);
        foreach ($names as $name) {
            $this->assertFileExists("$dir/$name");
            $this->assertLessThan(60000, filesize("$dir/$name"), "$name is too heavy");
            $this->assertSame([640, 360], array_slice(getimagesize("$dir/$name"), 0, 2));
        }
    }

    # 12062026 The user asked for images that are not a single flat colour.
    public function testImagesAreNotSingleColour(): void
    {
        $dir = $this->tmp();
        foreach ((new ImageFactory())->generate($dir, 4) as $name) {
            $img = imagecreatefromjpeg("$dir/$name");
            $colors = [];
            for ($i = 0; $i < 300; $i++) {
                $colors[imagecolorat($img, ($i * 37) % 640, ($i * 53) % 360) >> 4] = true;
            }
            $this->assertGreaterThan(10, count($colors), "$name looks flat");
        }
    }

    public function testSameSeedGivesSameFile(): void
    {
        $a = $this->tmp();
        $b = $this->tmp();
        (new ImageFactory())->generate($a, 2);
        (new ImageFactory())->generate($b, 2);
        $this->assertSame(md5_file("$a/img-02.jpg"), md5_file("$b/img-02.jpg"));
    }

    public function testImagesDifferFromEachOther(): void
    {
        $dir = $this->tmp();
        (new ImageFactory())->generate($dir, 3);
        $this->assertNotSame(md5_file("$dir/img-01.jpg"), md5_file("$dir/img-02.jpg"));
    }

    public function testExistingFilesAreKept(): void
    {
        $dir = $this->tmp();
        $factory = new ImageFactory();
        $factory->generate($dir, 1);
        $mtime = filemtime("$dir/img-01.jpg");
        clearstatcache();
        $factory->generate($dir, 2);
        $this->assertSame($mtime, filemtime("$dir/img-01.jpg"));
    }

    private function tmp(): string
    {
        return $this->dirs[] = sys_get_temp_dir() . '/fm-img-' . uniqid('', true);
    }
}
