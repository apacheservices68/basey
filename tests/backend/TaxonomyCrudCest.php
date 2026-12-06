<?php declare(strict_types=1);

namespace tests\backend;

use common\models\Taxonomy;
use common\models\Term;
use PHPUnit\Framework\Assert;
use tests\common\_support\LoadsFixtures;
use tests\Support\BackendTester;

/**
 * Backend CRUD of taxonomies and the sidebar links to terms, taxonomies, page builder and apps.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TaxonomyCrudCest
{
    use LoadsFixtures;

    public function _before(BackendTester $I): void
    {
        $this->loadAuthFixtures($I);
        $I->amLoggedInAs(1);
    }

    public function _after(BackendTester $I): void
    {
        Term::deleteAll(['like', 'slug', 'ttax-', false]);
        Taxonomy::deleteAll(['like', 'name', 'Ttax%', false]);
    }

    public function listShowsSeededTaxonomyAndForm(BackendTester $I): void
    {
        $I->amOnPage('/content/taxonomy/index');
        $I->seeResponseCodeIs(200);
        $I->see('Taxonomies');
        $I->see('Category');
        $I->seeElement('input[name="Taxonomy[name]"]');
    }

    public function createStoresDefaultGuid(BackendTester $I): void
    {
        $I->amOnPage('/content/taxonomy/index');
        $I->submitForm('form', ['Taxonomy' => ['name' => 'Ttax one', 'type' => 'category', 'lang' => 1, 'description' => 'd']]);
        $row = Taxonomy::findOne(['name' => 'Ttax one']);
        Assert::assertNotNull($row);
        Assert::assertSame(0, (int)$row->guid);
    }

    public function createWithoutNameIsRejected(BackendTester $I): void
    {
        $I->amOnPage('/content/taxonomy/index');
        $I->submitForm('form', ['Taxonomy' => ['name' => '', 'type' => 'category', 'lang' => 1, 'description' => 'd']]);
        Assert::assertFalse(Taxonomy::find()->where(['description' => 'd', 'name' => ''])->exists());
    }

    public function updateAndDeleteEmptyTaxonomy(BackendTester $I): void
    {
        $tax = $this->taxonomy('Ttax two');
        $I->amOnPage('/content/taxonomy/update?id=' . $tax->id);
        $I->seeResponseCodeIs(200);
        $I->submitForm('form', ['Taxonomy' => ['name' => 'Ttax two b', 'type' => 'category', 'lang' => 1, 'description' => 'd']]);
        Assert::assertTrue(Taxonomy::find()->where(['id' => $tax->id, 'name' => 'Ttax two b'])->exists());

        $I->sendAjaxPostRequest('/content/taxonomy/delete?id=' . $tax->id);
        Assert::assertFalse(Taxonomy::find()->where(['id' => $tax->id])->exists());
    }

    # 12062026 A taxonomy that still has terms must survive a delete request.
    public function taxonomyWithTermsCannotBeDeleted(BackendTester $I): void
    {
        $tax = $this->taxonomy('Ttax three');
        $term = new Term();
        $term->setAttributes(['name' => 'T', 'slug' => 'ttax-t', 'description' => '', 'order' => 0, 'status' => 1, 'parent' => 0, 'taxonomy_id' => $tax->id], false);
        $term->save(false);

        $I->sendAjaxPostRequest('/content/taxonomy/delete?id=' . $tax->id);
        Assert::assertTrue(Taxonomy::find()->where(['id' => $tax->id])->exists());
        Assert::assertTrue(Term::find()->where(['slug' => 'ttax-t'])->exists());
    }

    public function deleteByGetIsRefused(BackendTester $I): void
    {
        $tax = $this->taxonomy('Ttax four');
        $I->amOnPage('/content/taxonomy/delete?id=' . $tax->id);
        $I->seeResponseCodeIs(405);
    }

    public function unknownTaxonomyReturns404(BackendTester $I): void
    {
        $I->amOnPage('/content/taxonomy/update?id=999999');
        $I->seeResponseCodeIs(404);
    }

    # 12062026 Every new backend screen must be reachable from the sidebar.
    public function sidebarLinksToTheNewScreens(BackendTester $I): void
    {
        $I->amOnPage('/content/taxonomy/index');
        foreach (['/content/term/index', '/content/taxonomy/index', '/pb/page/index', '/pb/block/index', '/pb/app/index'] as $route) {
            $I->seeElement('.sidebar-menu a[href*="' . $route . '"]');
        }
    }

    public function termScreenStillOpens(BackendTester $I): void
    {
        $I->amOnPage('/content/term/index');
        $I->seeResponseCodeIs(200);
    }

    private function taxonomy(string $name): Taxonomy
    {
        $tax = new Taxonomy();
        $tax->setAttributes(['name' => $name, 'type' => 'category', 'lang' => 1, 'description' => 'd', 'guid' => 0], false);
        $tax->save(false);
        return $tax;
    }
}
