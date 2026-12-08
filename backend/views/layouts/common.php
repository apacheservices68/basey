<?php
/**
 * AdminLTE 4 (Bootstrap 5) backend layout.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @var yii\web\View $this
 * @var string $content
 */

use backend\assets\BackendAsset;
use backend\modules\system\models\SystemLog;
use backend\widgets\MainSidebarMenu;
use common\models\TimelineEvent;
use rmrevin\yii\fontawesome\FAR;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap5\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;
use yii\log\Logger;

$bundle = BackendAsset::register($this);

$keyStorage = Yii::$app->keyStorage;
$identity = Yii::$app->user->identity;
$avatar = $identity->userProfile->getAvatar('/img/anonymous.png');
$logCount = SystemLog::find()->count();

# 12062026 Latest log rows for the navbar dropdown, built as plain Bootstrap 5 dropdown items.
$logItems = '';
foreach (SystemLog::find()->orderBy(['log_time' => SORT_DESC])->limit(5)->all() as $logEntry) {
    $logItems .= Html::a(
        FAS::icon('exclamation-triangle', ['class' => [$logEntry->level === Logger::LEVEL_ERROR ? 'text-danger' : 'text-warning']]) . ' ' . Html::encode($logEntry->category),
        ['/system/log/view', 'id' => $logEntry->id],
        ['class' => 'dropdown-item']
    );
}
?>

<?php $this->beginContent('@backend/views/layouts/base.php'); ?>
<div class="app-wrapper">
    <!-- navbar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="<?php echo Yii::t('backend', 'Toggle sidebar') ?>"><?php echo FAS::icon('bars') ?></a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo Yii::$app->urlManager->createUrl(['/timeline-event/index']) ?>">
                        <?php echo FAR::icon('bell') ?>
                        <span class="navbar-badge badge text-bg-success"><?php echo TimelineEvent::find()->today()->count() ?></span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                        <?php echo FAS::icon('clipboard-list') ?>
                        <span class="navbar-badge badge text-bg-warning"><?php echo $logCount ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <span class="dropdown-item dropdown-header"><?php echo Yii::t('backend', 'You have {num} log items', ['num' => $logCount]) ?></span>
                        <div class="dropdown-divider"></div>
                        <?php echo $logItems ?>
                        <div class="dropdown-divider"></div>
                        <?php echo Html::a(Yii::t('backend', 'View all'), ['/system/log/index'], ['class' => 'dropdown-item dropdown-footer']) ?>
                    </div>
                </li>
                <?php if (Yii::$app->user->can('administrator')) : ?>
                <li class="nav-item">
                    <?php echo Html::a(FAS::icon('cog'), ['/system/settings/index'], ['class' => 'nav-link', 'title' => Yii::t('backend', 'Settings')]) ?>
                </li>
                <?php endif; ?>
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo Html::img($avatar, ['class' => ['user-image', 'rounded-circle', 'shadow', 'bg-white'], 'alt' => 'User image']) ?>
                        <?php echo Html::tag('span', Html::encode($identity->publicIdentity), ['class' => ['d-none', 'd-md-inline']]) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <li class="user-header text-bg-primary">
                            <?php echo Html::img($avatar, ['class' => ['rounded-circle', 'shadow', 'bg-white'], 'alt' => 'User image']) ?>
                            <p>
                                <?php echo Html::encode($identity->publicIdentity) ?>
                                <small><?php echo Yii::t('backend', 'Member since {0, date, short}', $identity->created_at) ?></small>
                            </p>
                        </li>
                        <li class="user-footer">
                            <?php echo Html::a(Yii::t('backend', 'Profile'), ['/sign-in/profile'], ['class' => 'btn btn-default btn-flat']) ?>
                            <?php echo Html::a(Yii::t('backend', 'Account'), ['/sign-in/account'], ['class' => 'btn btn-default btn-flat']) ?>
                            <?php echo Html::a(Yii::t('backend', 'Logout'), ['/sign-in/logout'], ['class' => 'btn btn-default btn-flat float-end', 'data-method' => 'post']) ?>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
    <!-- /navbar -->

    <!-- main sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="/" class="brand-link">
                <span class="brand-text fw-bold"><?php echo Html::encode(Yii::$app->name) ?></span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <?php echo MainSidebarMenu::widget([
                    'options' => [
                        'class' => ['nav', 'sidebar-menu', 'flex-column'],
                        'data' => ['lte-toggle' => 'treeview', 'accordion' => 'false'],
                        'role' => 'navigation',
                        'aria-label' => 'Main navigation',
                        'id' => 'navigation',
                    ],
                    'items' => [
                        [
                            'label' => Yii::t('backend', 'Main'),
                            'options' => ['class' => 'nav-header'],
                        ],
                        [
                            'label' => Yii::t('backend', 'Timeline'),
                            'icon' => FAS::icon('stream', ['class' => ['nav-icon']]),
                            'url' => ['/timeline-event/index'],
                            'badge' => TimelineEvent::find()->today()->count(),
                            'badgeBgClass' => 'text-bg-success',
                        ],
                        [
                            'label' => Yii::t('backend', 'Users'),
                            'icon' => FAS::icon('users', ['class' => ['nav-icon']]),
                            'url' => ['/user/index'],
                            'active' => Yii::$app->controller->id === 'user',
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Content'),
                            'options' => ['class' => 'nav-header'],
                        ],
                        [
                            'label' => Yii::t('backend', 'Static pages'),
                            'url' => ['/content/page/index'],
                            'icon' => FAS::icon('thumbtack', ['class' => ['nav-icon']]),
                            'active' => Yii::$app->controller->id === 'page',
                        ],
                        [
                            'label' => Yii::t('backend', 'Articles'),
                            'url' => '#',
                            'icon' => FAS::icon('newspaper', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => 'content' === Yii::$app->controller->module->id &&
                                ('article' === Yii::$app->controller->id || 'category' === Yii::$app->controller->id),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Articles'),
                                    'url' => ['/content/article/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'article',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Categories'),
                                    'url' => ['/content/category/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'category',
                                ],
                            ],
                        ],
                        [
                            'label' => Yii::t('backend', 'Taxonomy'),
                            'url' => '#',
                            'icon' => FAS::icon('sitemap', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => 'content' === Yii::$app->controller->module->id &&
                                in_array(Yii::$app->controller->id, ['term', 'taxonomy'], true),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Terms'),
                                    'url' => ['/content/term/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'term',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Taxonomies'),
                                    'url' => ['/content/taxonomy/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'taxonomy',
                                ],
                            ],
                        ],
                        [
                            'label' => Yii::t('backend', 'Widgets'),
                            'url' => '#',
                            'icon' => FAS::icon('puzzle-piece', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => Yii::$app->controller->module->id === 'widget',
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Text Blocks'),
                                    'url' => ['/widget/text/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'text',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Menu'),
                                    'url' => ['/widget/menu/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'menu',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Carousel'),
                                    'url' => ['/widget/carousel/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => in_array(Yii::$app->controller->id, ['carousel', 'carousel-item']),
                                ],
                            ],
                        ],
                        [
                            'label' => Yii::t('backend', 'Page builder'),
                            'url' => '#',
                            'icon' => FAS::icon('object-group', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => Yii::$app->controller->module->id === 'pb',
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Pages'),
                                    'url' => ['/pb/page/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->module->id === 'pb' && Yii::$app->controller->id === 'page',
                                ],
                                [
                                    # 12082026 Hand-pick the articles of a page's blocks.
                                    'label' => 'Xếp trang',
                                    'url' => ['/pb/arrangement/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->module->id === 'pb' && Yii::$app->controller->id === 'arrangement',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Blocks'),
                                    'url' => ['/pb/block/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->module->id === 'pb' && Yii::$app->controller->id === 'block',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Apps (domains)'),
                                    'url' => ['/pb/app/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->module->id === 'pb' && Yii::$app->controller->id === 'app',
                                ],
                            ],
                        ],
                        [
                            # 12072026 Media library used by the article editor (images, video, documents on the storage domain).
                            'label' => Yii::t('backend', 'Resources'),
                            'url' => ['/rs/resource/index'],
                            'icon' => FAS::icon('photo-video', ['class' => ['nav-icon']]),
                            'active' => Yii::$app->controller->module->id === 'rs',
                        ],
                        [
                            'label' => Yii::t('backend', 'Translation'),
                            'options' => ['class' => 'nav-header'],
                            'visible' => Yii::$app->components["i18n"]["translations"]['*']['class'] === \yii\i18n\DbMessageSource::class,
                        ],
                        [
                            'label' => Yii::t('backend', 'Translation'),
                            'url' => ['/translation/default/index'],
                            'icon' => FAS::icon('language', ['class' => ['nav-icon']]),
                            'active' => (Yii::$app->controller->module->id == 'translation'),
                            'visible' => Yii::$app->components["i18n"]["translations"]['*']['class'] === \yii\i18n\DbMessageSource::class,
                        ],
                        [
                            'label' => Yii::t('backend', 'System'),
                            'options' => ['class' => 'nav-header'],
                        ],
                        [
                            'label' => Yii::t('backend', 'RBAC Rules'),
                            'url' => '#',
                            'icon' => FAS::icon('user-shield', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => (Yii::$app->controller->module->id == 'rbac'),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Assignments'),
                                    'url' => ['/rbac/rbac-auth-assignment/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Items'),
                                    'url' => ['/rbac/rbac-auth-item/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Child Items'),
                                    'url' => ['/rbac/rbac-auth-item-child/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Rules'),
                                    'url' => ['/rbac/rbac-auth-rule/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                ],
                            ],
                        ],
                        [
                            'label' => Yii::t('backend', 'Files'),
                            'url' => '#',
                            'icon' => FAS::icon('folder-open', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => (Yii::$app->controller->module->id == 'file'),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Storage'),
                                    'url' => ['/file/storage/index'],
                                    'icon' => FAS::icon('database', ['class' => ['nav-icon']]),
                                    'active' => (Yii::$app->controller->id == 'storage'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Manager'),
                                    'url' => ['/file/manager/index'],
                                    'icon' => FAS::icon('archive', ['class' => ['nav-icon']]),
                                    'active' => (Yii::$app->controller->id == 'manager'),
                                ],
                            ],
                        ],
                        [
                            'label' => Yii::t('backend', 'Key-Value Storage'),
                            'url' => ['/system/key-storage/index'],
                            'icon' => FAS::icon('exchange-alt', ['class' => ['nav-icon']]),
                            'active' => (Yii::$app->controller->id == 'key-storage'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Cache'),
                            'url' => ['/system/cache/index'],
                            'icon' => FAS::icon('sync', ['class' => ['nav-icon']]),
                        ],
                        [
                            'label' => Yii::t('backend', 'System Information'),
                            'url' => ['/system/information/index'],
                            'icon' => FAS::icon('tachometer-alt', ['class' => ['nav-icon']]),
                        ],
                        [
                            'label' => Yii::t('backend', 'Logs'),
                            'url' => ['/system/log/index'],
                            'icon' => FAS::icon('clipboard-list', ['class' => ['nav-icon']]),
                            'badge' => SystemLog::find()->count(),
                            'badgeBgClass' => 'text-bg-danger',
                        ],
                    ],
                ]) ?>
            </nav>
        </div>
    </aside>
    <!-- /main sidebar -->

    <!-- main content -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0"><?php echo Html::encode($this->title) ?></h3>
                    </div>
                    <div class="col-sm-6">
                        <?php echo Breadcrumbs::widget([
                            'tag' => 'ol',
                            'links' => $this->params['breadcrumbs'] ?? [],
                            'options' => ['class' => ['breadcrumb', 'float-sm-end']],
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <?php if (Yii::$app->session->hasFlash('alert')) : ?>
                    <?php echo Alert::widget([
                        'body' => ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'body'),
                        'options' => ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'options'),
                    ]) ?>
                <?php endif; ?>
                <?php echo $content ?>
            </div>
        </div>
    </main>
    <!-- /main content -->

    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline"><?php echo Yii::powered() ?></div>
        <strong>&copy; My Company <?php echo date('Y') ?></strong>
    </footer>
</div>
<?php $this->endContent(); ?>
