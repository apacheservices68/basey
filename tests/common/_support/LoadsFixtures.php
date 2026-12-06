<?php declare(strict_types=1);

namespace tests\common\_support;

use tests\common\fixtures\ArticleCategoryFixture;
use tests\common\fixtures\ArticleFixture;
use tests\common\fixtures\PageFixture;
use tests\common\fixtures\RbacAuthAssignmentFixture;
use tests\common\fixtures\RbacAuthItemChildFixture;
use tests\common\fixtures\RbacAuthItemFixture;
use tests\common\fixtures\RbacAuthRuleFixture;
use tests\common\fixtures\UserFixture;
use tests\common\fixtures\UserProfileFixture;

/**
 * Loads the users + RBAC fixtures needed by every web suite.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
trait LoadsFixtures
{
    # 12062026 Order matters: rules -> items -> children -> users -> profiles -> assignments.
    private function authFixtures(): array
    {
        return [
            'rbac_auth_rule'       => ['class' => RbacAuthRuleFixture::class, 'dataFile' => '@tests/common/fixtures/data/rbac_auth_rule.php'],
            'rbac_auth_item'       => ['class' => RbacAuthItemFixture::class, 'dataFile' => '@tests/common/fixtures/data/rbac_auth_item.php'],
            'rbac_auth_item_child' => ['class' => RbacAuthItemChildFixture::class, 'dataFile' => '@tests/common/fixtures/data/rbac_auth_item_child.php'],
            'user'                 => ['class' => UserFixture::class, 'dataFile' => '@tests/common/fixtures/data/user.php'],
            'user_profile'         => ['class' => UserProfileFixture::class, 'dataFile' => '@tests/common/fixtures/data/user_profile.php'],
            'rbac_auth_assignment' => ['class' => RbacAuthAssignmentFixture::class, 'dataFile' => '@tests/common/fixtures/data/rbac_auth_assignment.php'],
        ];
    }

    # 12062026 Categories first (articles depend on them), then articles and pages.
    private function contentFixtures(): array
    {
        return [
            'article_category' => ['class' => ArticleCategoryFixture::class, 'dataFile' => '@tests/common/fixtures/data/article_category.php'],
            'article'          => ['class' => ArticleFixture::class, 'dataFile' => '@tests/common/fixtures/data/article.php'],
            'page'             => ['class' => PageFixture::class, 'dataFile' => '@tests/common/fixtures/data/page.php'],
        ];
    }

    protected function loadAuthFixtures(object $I): void
    {
        $I->haveFixtures($this->authFixtures());
    }

    # 12062026 haveFixtures() replaces the previously loaded set, so content tests load auth rows in the same call.
    protected function loadContentFixtures(object $I): void
    {
        $I->haveFixtures($this->authFixtures() + $this->contentFixtures());
    }
}
