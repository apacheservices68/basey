<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\models\App;

/**
 * Validation rules of the app (site) model.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class AppModelTest extends Unit
{
    protected function _after(): void
    {
        App::deleteAll(['like', 'slug', 'tmodel']);
    }

    public function testDomainIsNormalizedOnValidate(): void
    {
        $app = new App(['name' => 'T', 'slug' => 'tmodel', 'domain' => 'HTTPS://Model.Test:81/p', 'status' => 1]);
        $this->assertTrue($app->validate());
        $this->assertSame('model.test', $app->domain);
    }

    public function testEmptyDomainBecomesNull(): void
    {
        $app = new App(['name' => 'T', 'slug' => 'tmodel', 'domain' => '', 'status' => 1]);
        $this->assertTrue($app->validate());
        $this->assertNull($app->domain);
    }

    # 12062026 Page slugs are "{app}-{type}" and split on the first dash, so a dash in the app slug is rejected.
    public function testSlugCannotContainDash(): void
    {
        $app = new App(['name' => 'T', 'slug' => 'bad-slug', 'status' => 1]);
        $this->assertFalse($app->validate(['slug']));
    }

    public function testNameAndSlugAreRequired(): void
    {
        $app = new App();
        $this->assertFalse($app->validate());
        $this->assertArrayHasKey('name', $app->errors);
        $this->assertArrayHasKey('slug', $app->errors);
    }

    public function testDomainMustBeUnique(): void
    {
        $this->assertTrue((new App(['name' => 'A', 'slug' => 'tmodel', 'domain' => 'dup.test', 'status' => 1]))->save());
        $second = new App(['name' => 'B', 'slug' => 'tmodel', 'domain' => 'DUP.test', 'status' => 1]);
        $this->assertFalse($second->validate(['domain']));
    }

    public function testStatusMustBeZeroOrOne(): void
    {
        $this->assertFalse((new App(['name' => 'T', 'slug' => 'tmodel', 'status' => 5]))->validate(['status']));
    }

    public function testDescriptionDefaultsToEmptyString(): void
    {
        $app = new App(['name' => 'T', 'slug' => 'tmodel', 'status' => 1]);
        $app->validate();
        $this->assertSame('', $app->description);
    }
}
