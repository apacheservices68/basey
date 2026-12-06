<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use console\components\family\CategoryCatalog;
use template\desktop\family\blocks\family_article\FamilyArticle;
use template\desktop\family\blocks\family_hero\FamilyHero;
use template\desktop\family\blocks\family_html\FamilyHtml;
use template\desktop\family\blocks\family_list\FamilyList;
use template\desktop\family\blocks\family_menu\FamilyMenu;

/**
 * Sample catalog and the contract the page builder expects from every family block.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyTemplateTest extends Unit
{
    private const BLOCKS = [FamilyMenu::class, FamilyHero::class, FamilyList::class, FamilyArticle::class, FamilyHtml::class];

    public function testSevenCategoriesWithThirtyUniqueTitlesEach(): void
    {
        $this->assertCount(7, CategoryCatalog::all());
        $all = [];
        foreach (array_keys(CategoryCatalog::all()) as $slug) {
            $titles = CategoryCatalog::titles($slug);
            $this->assertCount(30, $titles, $slug);
            $this->assertCount(30, array_unique($titles), "$slug has duplicate titles");
            $all = array_merge($all, $titles);
        }
        $this->assertCount(210, array_unique($all), 'titles must also be unique across categories');
    }

    public function testEveryCategoryHasSentencesAndNoDashFreeSlugProblem(): void
    {
        foreach (CategoryCatalog::all() as $slug => $category) {
            $this->assertNotEmpty(CategoryCatalog::sentences($slug));
            $this->assertNotSame('', $category['name']);
            $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $slug);
        }
    }

    # 12062026 BlockEditor writes every params() key to a public property, so each must exist.
    public function testEveryParamIsAPublicProperty(): void
    {
        foreach (self::BLOCKS as $class) {
            $block = new $class();
            foreach (array_keys($block->params()) as $name) {
                $this->assertTrue(property_exists($block, $name), "$class::\$$name");
            }
        }
    }

    public function testSetParamsMapsKnownKeysAndIgnoresUnknown(): void
    {
        $list = new FamilyList();
        $list->setParams(['number' => 7, 'style' => 'ranked', 'bogus' => 'x']);
        $this->assertSame(7, $list->number);
        $this->assertSame('ranked', $list->style);
        $this->assertFalse(property_exists($list, 'bogus'));
    }

    public function testListValidation(): void
    {
        $list = new FamilyList(['number' => 0]);
        $this->assertFalse($list->validate());
        $this->assertArrayHasKey('number', $list->errors);

        $list = new FamilyList(['number' => 5, 'style' => 'nope']);
        $this->assertFalse($list->validate());
        $this->assertArrayHasKey('style', $list->errors);

        $this->assertTrue((new FamilyList(['number' => 5, 'style' => 'list']))->validate());
    }

    public function testHeroNeedsBetweenTwoAndTwelveStories(): void
    {
        $this->assertFalse((new FamilyHero(['number' => 1]))->validate());
        $this->assertFalse((new FamilyHero(['number' => 13]))->validate());
        $this->assertTrue((new FamilyHero(['number' => 5]))->validate());
    }

    public function testMenuRequiresAMenuKey(): void
    {
        $this->assertFalse((new FamilyMenu())->validate());
        $this->assertTrue((new FamilyMenu(['menu_id' => 'frontend.vi.afamily']))->validate());
    }

    # 12062026 Every block folder must carry the files the backend form and the frontend loader look for.
    public function testBlockFoldersAreComplete(): void
    {
        foreach (['family_menu', 'family_hero', 'family_list', 'family_article', 'family_html'] as $id) {
            $dir = codecept_root_dir() . "template/desktop/family/blocks/$id";
            $this->assertFileExists("$dir/info.ini");
            $this->assertFileExists("$dir/{$id}_block_input.php");
            $this->assertSame($id, parse_ini_file("$dir/info.ini")['id']);
            $this->assertTrue(class_exists('template\\desktop\\family\\blocks\\' . $id . '\\' . parse_ini_file("$dir/info.ini")['class']));
        }
    }

    public function testLayoutDeclaresFourRegionsAndAllTypesHaveAFile(): void
    {
        $dir = codecept_root_dir() . 'template/desktop/family/layouts';
        $ini = parse_ini_file("$dir/info.ini", true);
        $this->assertSame('family', $ini['layout']['id']);
        $this->assertCount(4, $ini['regions']['regions']);
        foreach ($ini['types']['types'] as $type) {
            $this->assertFileExists("$dir/$type.php");
        }
    }

    # 12062026 A hash comment placed outside the php tags is printed as text on the page (it happened in _clear.php).
    # 12062026 Never write the closing php tag inside a comment either: it ends php mode in the middle of the line.
    public function testNoCommentLeaksIntoHtml(): void
    {
        $root = codecept_root_dir() . 'template/desktop/family';
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        $checked = 0;
        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $html = preg_replace('/<\?(?:php|=).*?(?:\?>|\z)/s', '', (string)file_get_contents($file->getPathname()));
            $this->assertDoesNotMatchRegularExpression('/^\s*#\s*\d{8}\b/m', $html, $file->getPathname() . ' prints a comment as HTML');
            $checked++;
        }
        $this->assertGreaterThan(15, $checked);
    }

    public function testFaviconFilesExist(): void
    {
        $dir = codecept_root_dir() . 'asset/desktop/family/img';
        foreach (['favicon.svg', 'favicon-32.png', 'apple-touch-icon.png'] as $name) {
            $this->assertFileExists("$dir/$name");
        }
        $this->assertSame([32, 32], array_slice(getimagesize("$dir/favicon-32.png"), 0, 2));
        $this->assertSame([180, 180], array_slice(getimagesize("$dir/apple-touch-icon.png"), 0, 2));
        $this->assertNotFalse(simplexml_load_file("$dir/favicon.svg"), 'favicon.svg must be valid XML');
    }
}
