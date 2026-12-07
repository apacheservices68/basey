<?php declare(strict_types=1);

namespace tests\common\unit;

use backend\modules\resource\config\ResourceConfig;
use backend\modules\resource\services\FileInspector;
use backend\modules\resource\services\FileNamer;
use backend\modules\resource\services\ImageCropper;
use backend\modules\resource\services\ImageSanitizer;
use backend\modules\resource\services\InspectedFile;
use backend\modules\resource\services\LocalResourceStorage;
use backend\modules\resource\services\UploadRejected;
use Codeception\Test\Unit;
use yii\web\UploadedFile;

/**
 * The resource tool's safety rules: what is accepted, how files are named, and the crop/rotate geometry.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ResourceToolTest extends Unit
{
    /** @var string[] */
    private array $temp = [];

    protected function _after(): void
    {
        array_map('unlink', array_filter($this->temp, 'is_file'));
        putenv('RESOURCE_MAX_MB_IMAGE');
        putenv('RESOURCE_ALLOWED_EXT');
    }

    private function file(string $content): string
    {
        $path = (string)tempnam(sys_get_temp_dir(), 'rt');
        file_put_contents($path, $content);
        return $this->temp[] = $path;
    }

    private function png(int $w, int $h, ?callable $paint = null): string
    {
        $img = imagecreatetruecolor($w, $h);
        $paint && $paint($img);
        $path = $this->file('');
        imagepng($img, $path);
        return $path;
    }

    private function upload(string $path, string $name): UploadedFile
    {
        return new UploadedFile(['name' => $name, 'tempName' => $path, 'type' => 'image/png', 'size' => (int)filesize($path), 'error' => UPLOAD_ERR_OK]);
    }

    public function testNamerBuildsSafeUniqueNames(): void
    {
        $namer = new FileNamer();
        verify($namer->slug('Ảnh Đẹp Tết.PNG'))->equals('anh-dep-tet');
        verify($namer->slug('../../etc/passwd.php'))->equals('passwd');
        verify($namer->slug('###'))->equals('file');
        verify(preg_match('/^anh-dep-[0-9a-f]{8}\.png$/', $namer->stored('Ảnh đẹp.png', 'png')))->equals(1);
        verify($namer->stored('a.png', 'png'))->notEquals($namer->stored('a.png', 'png'));
    }

    public function testAcceptsARealImage(): void
    {
        $info = (new FileInspector())->inspect($this->upload($this->png(30, 20), 'photo.png'));
        verify($info->category)->equals('image');
        verify($info->mime)->equals('image/png');
        verify([$info->width, $info->height])->equals([30, 20]);
    }

    public function testRejectsScriptsDisguisedAsImages(): void
    {
        $this->expectException(UploadRejected::class);
        (new FileInspector())->inspect($this->upload($this->file('<?php echo 1;'), 'fake.png'));
    }

    public function testRejectsForbiddenExtensions(): void
    {
        foreach (['shell.php', 'page.html', 'icon.svg', 'movie.flv', 'banner.swf', 'a.phtml'] as $name) {
            try {
                (new FileInspector())->inspect($this->upload($this->png(2, 2), $name));
                $this->fail("$name must be rejected");
            } catch (UploadRejected) {
                $this->assertTrue(true);
            }
        }
    }

    public function testEnforcesPerCategorySizeLimit(): void
    {
        putenv('RESOURCE_MAX_MB_IMAGE=1');
        $big = $this->png(2, 2);
        file_put_contents($big, str_repeat('0', 1048577), FILE_APPEND);
        $this->expectException(UploadRejected::class);
        (new FileInspector())->inspect($this->upload($big, 'big.png'));
    }

    public function testAcceptsOtherCategoriesByContent(): void
    {
        $mp4 = hex2bin('000000186674797069736f6d0000020069736f6d69736f32') . str_repeat("\0", 64);
        $pdf = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";
        $inspector = new FileInspector();
        verify($inspector->inspect($this->upload($this->file($mp4), 'clip.mp4'))->category)->equals('video');
        verify($inspector->inspect($this->upload($this->file($pdf), 'paper.pdf'))->category)->equals('document');
        # 12072026 Same bytes under another extension must not pass.
        $this->expectException(UploadRejected::class);
        $inspector->inspect($this->upload($this->file($mp4), 'clip.pdf'));
    }

    public function testAllowedExtensionsCanBeNarrowedFromEnv(): void
    {
        putenv('RESOURCE_ALLOWED_EXT=png,pdf');
        verify(ResourceConfig::extensions())->equals(['png', 'pdf']);
    }

    public function testLimitsNeverExceedPhp(): void
    {
        foreach (ResourceConfig::limits() as $bytes) {
            verify($bytes)->lessThanOrEqual(ResourceConfig::phpLimit());
        }
        verify(ResourceConfig::extensions())->arrayNotContains('swf');
    }

    public function testStorageRefusesTraversal(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new LocalResourceStorage())->path('2026/../../../etc/passwd');
    }

    public function testJpegIsReencodedAndStaysValid(): void
    {
        $img = imagecreatetruecolor(16, 8);
        $path = $this->file('');
        imagejpeg($img, $path);
        $info = new InspectedFile('jpg', 'image/jpeg', 'image', (int)filesize($path), 16, 8);
        $clean = (new ImageSanitizer())->clean($path, $info);
        $this->temp[] = $clean;
        verify(getimagesize($clean)[0])->equals(16);
        # 12072026 PNG is left untouched.
        $png = $this->png(4, 4);
        verify((new ImageSanitizer())->clean($png, new InspectedFile('png', 'image/png', 'image', 1, 4, 4)))->equals($png);
    }

    public function testCropAndRotateGeometry(): void
    {
        # 12072026 4x2 image: left half red, right half blue.
        $path = $this->png(4, 2, static function ($img): void {
            imagefilledrectangle($img, 0, 0, 1, 1, 0xFF0000);
            imagefilledrectangle($img, 2, 0, 3, 1, 0x0000FF);
        });
        $cropper = new ImageCropper();

        $plain = $cropper->render($path, 'png', ['x' => 2, 'y' => 0, 'width' => 2, 'height' => 2, 'rotate' => 0]);
        verify([imagesx($plain), imagesy($plain)])->equals([2, 2]);
        verify(imagecolorat($plain, 0, 0) & 0xFFFFFF)->equals(0x0000FF);

        # 12072026 Rotating 90 degrees clockwise turns the red left half into the top half (image is now 2x4).
        $turned = $cropper->render($path, 'png', ['x' => 0, 'y' => 0, 'width' => 2, 'height' => 4, 'rotate' => 90]);
        verify([imagesx($turned), imagesy($turned)])->equals([2, 4]);
        verify(imagecolorat($turned, 0, 0) & 0xFFFFFF)->equals(0xFF0000);
        verify(imagecolorat($turned, 0, 3) & 0xFFFFFF)->equals(0x0000FF);

        $lowerHalf = $cropper->render($path, 'png', ['x' => 0, 'y' => 2, 'width' => 2, 'height' => 2, 'rotate' => 90]);
        verify(imagecolorat($lowerHalf, 1, 1) & 0xFFFFFF)->equals(0x0000FF);
    }

    public function testCropBoxIsClampedToTheImage(): void
    {
        $out = (new ImageCropper())->render($this->png(10, 10), 'png', ['x' => -5, 'y' => 8, 'width' => 999, 'height' => 999, 'rotate' => 0]);
        verify([imagesx($out), imagesy($out)])->equals([10, 2]);
    }
}
