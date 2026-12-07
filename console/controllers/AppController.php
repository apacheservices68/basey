<?php

namespace console\controllers;

use Aws\S3\Exception\S3Exception;
use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use backend\modules\rbac\models\RbacAuthAssignment;
use backend\modules\rbac\models\RbacAuthItem;
use backend\modules\rbac\models\RbacAuthItemChild;
use backend\modules\rbac\models\RbacAuthRule;
use backend\modules\resource\config\ResourceConfig;
use backend\modules\resource\models\Resource;
use common\components\data\ConstantDefine;
use common\models\ArticleAttachment;
use common\models\ArticleMeta;
use common\models\ArticleTerm;
use common\models\Cache;
use common\models\FileStorageItem;
use common\models\Tag;
use common\models\TagRelationship;
use common\models\Term;
use common\models\WidgetCarousel;
use common\models\WidgetCarouselItem;
use common\components\feed\FeedJob;
use GuzzleHttp\Stream\InflateStream;
use lib\external\slugify\Slugify;
use mdm\admin\models\Assignment;
use trntv\filekit\File;
use Yii;
use yii\console\Controller;
use yii\db\Exception;
use yii\helpers\ArrayHelper;
use yii\helpers\Console;
use yii\helpers\FileHelper;
use yii\helpers\Inflector;
use yii\console\ExitCode;
use Faker\Factory;
use common\models\Article;
use common\models\ArticleCategory;
use common\models\User;
use yii\helpers\Html;

/**
 * @author Eugene Terentev <eugene@terentev.net>
 */
class AppController extends Controller
{
    /** @var array */
    public $writablePaths = [
        '@common/runtime',
        '@frontend/runtime',
        '@frontend/web/assets',
        '@backend/runtime',
        '@backend/web/assets',
        '@storage/cache',
        '@storage/web/source',
        '@api/runtime',
    ];

    /** @var array */
    public $executablePaths = [
        '@backend/yii',
        '@frontend/yii',
        '@console/yii',
        '@api/yii',
    ];

    /** @var array */
    public $generateKeysPaths = [
        '@base/.env'
    ];

    /**
     * Sets given keys to .env file
     */
    public function actionSetKeys()
    {
        $this->setKeys($this->generateKeysPaths);
    }

    /**
     * @throws \yii\base\InvalidRouteException
     * @throws \yii\console\Exception
     */
    public function actionSetup()
    {
        $this->runAction('set-writable', ['interactive' => $this->interactive]);
        $this->runAction('set-executable', ['interactive' => $this->interactive]);
        $this->runAction('set-keys', ['interactive' => $this->interactive]);
        \Yii::$app->runAction('migrate/up', []);
        \Yii::$app->runAction('rbac-migrate', ['interactive' => $this->interactive]);
        \Yii::$app->runAction('migrate/up', ['migrationPath' => '@mdm/admin/migrations', 'interactive' => $this->interactive]);
        \Yii::$app->runAction('migrate/up', ['migrationPath' => '@backend/modules/pb/migrates', 'interactive' => $this->interactive]);
        \Yii::$app->runAction('app/seed-pb', ['interactive' => $this->interactive]);
        \Yii::$app->runAction('app/seed-permission', ['interactive' => $this->interactive]);
        \Yii::$app->runAction('app/seed-term', ['interactive' => $this->interactive]);
        # 12062026 Generate a few tiny solid-color demo images so resource/article seeding has data.
        \Yii::$app->runAction('app/sample-images', ['interactive' => $this->interactive]);
        \Yii::$app->runAction('app/seed-resource', ['interactive' => $this->interactive]);
        \Yii::$app->runAction('app/seed-tag', ['interactive' => $this->interactive]);
        \Yii::$app->runAction('app/seed-article', ['interactive' => $this->interactive]);
//        \Yii::$app->runAction('app/import-carousel', ['interactive' => $this->interactive]);
    }

    /**
     * Truncates all tables in the database.
     * @throws Exception
     */
    public function actionTruncate()
    {
        $dbName = Yii::$app->db->createCommand('SELECT DATABASE()')->queryScalar();
        if ($this->confirm('This will truncate all tables of current database [' . $dbName . '].')) {
            Yii::$app->db->createCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
            $tables = Yii::$app->db->schema->getTableNames();
            foreach ($tables as $table) {
                $this->stdout('Truncating table ' . $table . PHP_EOL, Console::FG_RED);
                Yii::$app->db->createCommand()->truncateTable($table)->execute();
            }
            Yii::$app->db->createCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
        }
    }

    /**
     * Drops all tables in the database.
     * @throws Exception
     */
    public function actionDrop()
    {
        $dbName = Yii::$app->db->createCommand('SELECT DATABASE()')->queryScalar();
        if ($this->confirm('This will drop all tables of current database [' . $dbName . '].')) {
            Yii::$app->db->createCommand("SET foreign_key_checks = 0")->execute();
            $tables = Yii::$app->db->schema->getTableNames();
            foreach ($tables as $table) {
                $this->stdout('Dropping table ' . $table . PHP_EOL, Console::FG_RED);
                Yii::$app->db->createCommand()->dropTable($table)->execute();
            }
            Yii::$app->db->createCommand("SET foreign_key_checks = 1")->execute();
        }
    }

    /**
     * @param string $charset
     * @param string $collation
     * @throws \yii\base\ExitException
     * @throws \yii\base\NotSupportedException
     * @throws Exception
     */
    public function actionAlterCharset($charset = 'utf8mb4', $collation = 'utf8mb4_unicode_ci')
    {
        if (Yii::$app->db->getDriverName() !== 'mysql') {
            Console::error('Only mysql is supported');
            Yii::$app->end(1);
        }

        if (!$this->confirm("Convert tables to character set {$charset}?")) {
            Yii::$app->end();
        }

        $tables = Yii::$app->db->getSchema()->getTableNames();
        Yii::$app->db->createCommand('SET FOREIGN_KEY_CHECKS = 0')->execute();
        foreach ($tables as $table) {
            $command = Yii::$app->db->createCommand("ALTER TABLE {$table} CONVERT TO CHARACTER SET :charset COLLATE :collation")->bindValues([
                ':charset'   => $charset,
                ':collation' => $collation
            ]);
            $command->execute();
        }
        Yii::$app->db->createCommand('SET FOREIGN_KEY_CHECKS = 1')->execute();
        Console::output('All ok!');
    }


    /**
     * Adds write permissions
     */
    public function actionSetWritable()
    {
        $this->setWritable($this->writablePaths);
    }

    /**
     * Adds execute permissions
     */
    public function actionSetExecutable()
    {
        $this->setExecutable($this->executablePaths);
    }

    /**
     * Adds random data useful for the frontend application.
     *
     * @param integer $count the amount of random data to be generated
     * @return void
     */
    public function actionDemoData($count = 10)
    {
        // get faker
        if (!class_exists(Factory::class)) {
            Console::output('Faker should be installed. Run `composer install --dev`');
            return ExitCode::CONFIG;
        }

        // add articles and categories
        $factory = Factory::create();
        $this->addArticleCategories($count, $factory);
        $this->addArticles($count, $factory);

        return ExitCode::OK;
    }

    /**
     * Creates random ArticleCategory models.
     *
     * @param integer $count         The amount of models to be generated
     * @param Faker\Factory $factory The faker factory object
     * @return void
     */
    private function addArticleCategories($count, $factory)
    {
        for ($i = 0; $i < $count; $i++) {
            $addParent = rand(0, 2) > 1;
            $parent_id = null;
            if ($addParent) {
                $categories = ArticleCategory::find()->all();
                $parent_id = $categories[array_rand($categories)]->id;
            }

            $category = new ArticleCategory([
                'title'     => $factory->word . ' ' . $factory->word,
                'status'    => array_rand(ArticleCategory::statuses()),
                'parent_id' => $parent_id
            ]);
            $category->slug = Inflector::slug($category->title);
            $category->save(false);
        }
    }

    /**
     * Creates random Article models.
     *
     * @param integer $count         The amount of models to be generated
     * @param Faker\Factory $factory The faker factory object
     * @return void
     */
    private function addArticles($count, $factory)
    {
        // get all users and categories
        $users = User::find()->all();
        $categories = ArticleCategory::find()->all();

        if (count($users) === 0) {
            Console::output('No users found');
            return ExitCode::CONFIG;
        }

        for ($i = 0; $i < $count; $i++) {
            $postUser = $users[array_rand($users)];
            $category = $categories[array_rand($categories)];
            $factory -
            $article = new Article([
                'category_id'  => $category->id,
                'title'        => $factory->text(64),
                'body'         => $factory->realText(rand(1000, 4000)),
                'created_by'   => $postUser->id,
                'updated_by'   => $postUser->id,
                'published_at' => rand(time(), strtotime('-2 years')),
                'created_at'   => time(),
                'updated_at'   => time(),
                'status'       => array_rand(Article::statuses())
            ]);
            $article->detachBehaviors();
            $article->slug = Inflector::slug($article->title);
            $article->save(false);
        }
    }

    /**
     * @param $paths
     */
    private function setWritable($paths)
    {
        foreach ($paths as $writable) {
            $writable = Yii::getAlias($writable);
            Console::output("Setting writable: {$writable}");
            @chmod($writable, 0777);
        }
    }

    /**
     * @param $paths
     */
    private function setExecutable($paths)
    {
        foreach ($paths as $executable) {
            $executable = Yii::getAlias($executable);
            Console::output("Setting executable: {$executable}");
            @chmod($executable, 0755);
        }
    }

    /**
     * @param $paths
     */
    private function setKeys($paths)
    {
        foreach ($paths as $file) {
            $file = Yii::getAlias($file);
            Console::output("Generating keys in {$file}");
            $content = file_get_contents($file);
            $content = preg_replace_callback('/<generated_key>/', function () {
                $length = 32;
                $bytes = openssl_random_pseudo_bytes(32, $cryptoStrong);
                return strtr(substr(base64_encode($bytes), 0, $length), '+/', '_-');
            }, $content);
            file_put_contents($file, $content);
        }
    }

    /**
     * Seeding page block
     * Export 2 domain with layout default
     *
     * @version 1.0
     */
    public function actionSeedPb()
    {
        $data = [
            '\backend\modules\pb\models\pb\Block'            => '[{"id":"1","name":"test block","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6MTA6InRlc3QgYmxvY2siO30=","created_at":"1596217482","updated_at":"1596217482"},{"id":"2","name":"[Sticky footer] header","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6MTI1NzoiPGhlYWRlcj4NCiAgICAgIDwhLS0gRml4ZWQgbmF2YmFyIC0tPg0KICAgICAgPG5hdiBjbGFzcz0ibmF2YmFyIG5hdmJhci1leHBhbmQtbWQgbmF2YmFyLWRhcmsgZml4ZWQtdG9wIGJnLWRhcmsiPg0KICAgICAgICA8YSBjbGFzcz0ibmF2YmFyLWJyYW5kIiBocmVmPSIjIj5GaXhlZCBuYXZiYXI8L2E+DQogICAgICAgIDxidXR0b24gY2xhc3M9Im5hdmJhci10b2dnbGVyIiB0eXBlPSJidXR0b24iIGRhdGEtdG9nZ2xlPSJjb2xsYXBzZSIgZGF0YS10YXJnZXQ9IiNuYXZiYXJDb2xsYXBzZSIgYXJpYS1jb250cm9scz0ibmF2YmFyQ29sbGFwc2UiIGFyaWEtZXhwYW5kZWQ9ImZhbHNlIiBhcmlhLWxhYmVsPSJUb2dnbGUgbmF2aWdhdGlvbiI+DQogICAgICAgICAgPHNwYW4gY2xhc3M9Im5hdmJhci10b2dnbGVyLWljb24iPjwvc3Bhbj4NCiAgICAgICAgPC9idXR0b24+DQogICAgICAgIDxkaXYgY2xhc3M9ImNvbGxhcHNlIG5hdmJhci1jb2xsYXBzZSIgaWQ9Im5hdmJhckNvbGxhcHNlIj4NCiAgICAgICAgICA8dWwgY2xhc3M9Im5hdmJhci1uYXYgbXItYXV0byI+DQogICAgICAgICAgICA8bGkgY2xhc3M9Im5hdi1pdGVtIGFjdGl2ZSI+DQogICAgICAgICAgICAgIDxhIGNsYXNzPSJuYXYtbGluayIgaHJlZj0iIyI+SG9tZSA8c3BhbiBjbGFzcz0ic3Itb25seSI+KGN1cnJlbnQpPC9zcGFuPjwvYT4NCiAgICAgICAgICAgIDwvbGk+DQogICAgICAgICAgICA8bGkgY2xhc3M9Im5hdi1pdGVtIj4NCiAgICAgICAgICAgICAgPGEgY2xhc3M9Im5hdi1saW5rIiBocmVmPSIjIj5MaW5rPC9hPg0KICAgICAgICAgICAgPC9saT4NCiAgICAgICAgICAgIDxsaSBjbGFzcz0ibmF2LWl0ZW0iPg0KICAgICAgICAgICAgICA8YSBjbGFzcz0ibmF2LWxpbmsgZGlzYWJsZWQiIGhyZWY9IiMiPkRpc2FibGVkPC9hPg0KICAgICAgICAgICAgPC9saT4NCiAgICAgICAgICA8L3VsPg0KICAgICAgICAgIDxmb3JtIGNsYXNzPSJmb3JtLWlubGluZSBtdC0yIG10LW1kLTAiPg0KICAgICAgICAgICAgPGlucHV0IGNsYXNzPSJmb3JtLWNvbnRyb2wgbXItc20tMiIgdHlwZT0idGV4dCIgcGxhY2Vob2xkZXI9IlNlYXJjaCIgYXJpYS1sYWJlbD0iU2VhcmNoIj4NCiAgICAgICAgICAgIDxidXR0b24gY2xhc3M9ImJ0biBidG4tb3V0bGluZS1zdWNjZXNzIG15LTIgbXktc20tMCIgdHlwZT0ic3VibWl0Ij5TZWFyY2g8L2J1dHRvbj4NCiAgICAgICAgICA8L2Zvcm0+DQogICAgICAgIDwvZGl2Pg0KICAgICAgPC9uYXY+DQogICAgPC9oZWFkZXI+Ijt9","created_at":"1596219273","updated_at":"1596219273"},{"id":"3","name":"[Sticky footer] main","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6NDg0OiI8IS0tIEJlZ2luIHBhZ2UgY29udGVudCAtLT4NCiAgICA8bWFpbiByb2xlPSJtYWluIiBjbGFzcz0iY29udGFpbmVyIj4NCiAgICAgIDxoMSBjbGFzcz0ibXQtNSI+U3RpY2t5IGZvb3RlciB3aXRoIGZpeGVkIG5hdmJhcjwvaDE+DQogICAgICA8cCBjbGFzcz0ibGVhZCI+UGluIGEgZml4ZWQtaGVpZ2h0IGZvb3RlciB0byB0aGUgYm90dG9tIG9mIHRoZSB2aWV3cG9ydCBpbiBkZXNrdG9wIGJyb3dzZXJzIHdpdGggdGhpcyBjdXN0b20gSFRNTCBhbmQgQ1NTLiBBIGZpeGVkIG5hdmJhciBoYXMgYmVlbiBhZGRlZCB3aXRoIDxjb2RlPnBhZGRpbmctdG9wOiA2MHB4OzwvY29kZT4gb24gdGhlIDxjb2RlPmJvZHkgJmd0OyAuY29udGFpbmVyPC9jb2RlPi48L3A+DQogICAgICA8cD5CYWNrIHRvIDxhIGhyZWY9Ii4uL3N0aWNreS1mb290ZXIvIj50aGUgZGVmYXVsdCBzdGlja3kgZm9vdGVyPC9hPiBtaW51cyB0aGUgbmF2YmFyLjwvcD4NCiAgICA8L21haW4+Ijt9","created_at":"1596271209","updated_at":"1596271209"},{"id":"4","name":"[Sticky footer] footer","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6MTU4OiI8Zm9vdGVyIGNsYXNzPSJmb290ZXIiPg0KICAgICAgPGRpdiBjbGFzcz0iY29udGFpbmVyIj4NCiAgICAgICAgPHNwYW4gY2xhc3M9InRleHQtbXV0ZWQiPlBsYWNlIHN0aWNreSBmb290ZXIgY29udGVudCBoZXJlLjwvc3Bhbj4NCiAgICAgIDwvZGl2Pg0KICAgIDwvZm9vdGVyPiI7fQ==","created_at":"1596271234","updated_at":"1596271234"},{"id":"5","name":"[News] Menu Blocks","type":"menu","creator":"1","status":"1","params":"YToyOntzOjc6Im1lbnVfaWQiO3M6MTY6ImZyb250ZW5kLnZpLm5ld3MiO3M6MTQ6ImRpc3BsYXlfZGV2aWNlIjtzOjE6IjEiO30=","created_at":"1606892583","updated_at":"1606892583"},{"id":"6","name":"[News] Featured Blocks","type":"featured","creator":"1","status":"1","params":"YTozOntzOjEwOiJkYXRhU291cmNlIjtzOjE6IjAiO3M6NToiaXRlbXMiO2E6Mzp7aTowO2E6NDp7czo1OiJwcmlvciI7czoxOiIxIjtzOjQ6InR5cGUiO3M6MToiMCI7czo2OiJudW1iZXIiO3M6MToiMSI7czo0OiJ0ZXJtIjtzOjI6Ii0xIjt9aToxO2E6NDp7czo1OiJwcmlvciI7czoxOiIyIjtzOjQ6InR5cGUiO3M6MToiMCI7czo2OiJudW1iZXIiO3M6MToiMSI7czo0OiJ0ZXJtIjtzOjI6Ii0xIjt9aToyO2E6NDp7czo1OiJwcmlvciI7czoxOiIzIjtzOjQ6InR5cGUiO3M6MToiMCI7czo2OiJudW1iZXIiO3M6MToiMyI7czo0OiJ0ZXJtIjtzOjI6Ii0xIjt9fXM6ODoidmlld0ZpbGUiO3M6MjoiLTEiO30=","created_at":"1606892684","updated_at":"1606892684"},{"id":"7","name":"[News] Featured Ads","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6Mjc2OiI8ZGl2IGNsYXNzPSJjb2wtbGctMyBkLW5vbmUgZC1sZy1ibG9jayI+DQogICAgICAgICAgICAgICAgICA8ZGl2IGNsYXNzPSJhZGQgZmVhdHVyZWQtYWRkIj4NCiAgICAgICAgICAgICAgICAgICAgPGEgaHJlZj0iIyI+PGltZyBjbGFzcz0iaW1nLWZsdWlkIiBzcmM9Imh0dHA6Ly9zdG9yYWdlLnlpaTItc3RhcnRlci1raXQubG9jYWwvc291cmNlLzEvYWRkMS5qcGciIGFsdD0iSW1hZ2UiLz48L2E+DQogICAgICAgICAgICAgICAgICA8L2Rpdj4NCiAgICAgICAgICAgICAgICA8L2Rpdj4iO30=","created_at":"1606893080","updated_at":"1606893080"},{"id":"8","name":"[News] Featured Ads Middle","type":"html","creator":"1","status":"1","params":"YToxOntzOjQ6Imh0bWwiO3M6MTg2OiI8ZGl2IGNsYXNzPSJzZWN0aW9uIGFkZCBpbm5lci1hZGQiPg0KICAgICAgICAgICAgICAgIDxhIGhyZWY9IiMiPjxpbWcgY2xhc3M9ImltZy1mbHVpZCIgc3JjPSJodHRwOi8vc3RvcmFnZS55aWkyLXN0YXJ0ZXIta2l0LmxvY2FsL3NvdXJjZS8xL2FkZDIuanBnIiBhbHQ9IkltYWdlIj48L2E+DQogICAgICAgICAgICA8L2Rpdj4iO30=","created_at":"1606893101","updated_at":"1606893101"},{"id":"9","name":"[News] Featured Latest News","type":"featured","creator":"1","status":"1","params":"YTozOntzOjEwOiJkYXRhU291cmNlIjtzOjE6IjAiO3M6NToiaXRlbXMiO2E6MTp7aTowO2E6NDp7czo1OiJwcmlvciI7czoxOiIwIjtzOjQ6InR5cGUiO3M6MToiMCI7czo2OiJudW1iZXIiO3M6MjoiMTAiO3M6NDoidGVybSI7czoyOiItMSI7fX1zOjg6InZpZXdGaWxlIjtzOjE1OiJuZXdzX2xhdGVzdC5waHAiO30=","created_at":"1606893135","updated_at":"1606893135"}]',
            '\backend\modules\pb\models\pb\DynamicPage'      => '[{"id":"1","name":"Test page","title":"Test page","description":"Test page","keywords":"Test page","parent":"0","layout":"defaults","slug":"defaults-home","lang":"1","guid":"5f24592028c9f","status":"1","allow_index":"1","allow_follow":"1","cache_value":"-1","display_type":"main","display_app":"all","created_at":"1596217632","updated_at":"1596218873"},{"id":"2","name":"bhd","title":"bhd","description":"bhd","keywords":"bhd","parent":"0","layout":"defaults","slug":"bhd-home","lang":"1","guid":"5f245f915c7e3","status":"1","allow_index":"1","allow_follow":"1","cache_value":"-1","display_type":"main","display_app":"all","created_at":"1596219281","updated_at":"1596271238"},{"id":"3","name":"News Press | News & Blog Template","title":"News Press | News & Blog Template","description":"News Press | News & Blog Template","keywords":"News Press | News & Blog Template","parent":"0","layout":"news","slug":"news-home","lang":"1","guid":"5fc73c2a36855","status":"1","allow_index":"1","allow_follow":"1","cache_value":"-1","display_type":"main","display_app":"all","created_at":"1606892586","updated_at":"1606893136"}]',
            '\backend\modules\pb\models\pb\DynamicPageBlock' => '[{"page_id":"1","block_id":"1","block_order":"1","region":"0","status":"1","created_at":"1596218873","updated_at":"1596218873"},{"page_id":"2","block_id":"2","block_order":"1","region":"1","status":"1","created_at":"1596271238","updated_at":"1596271238"},{"page_id":"2","block_id":"3","block_order":"1","region":"2","status":"1","created_at":"1596271238","updated_at":"1596271238"},{"page_id":"2","block_id":"4","block_order":"1","region":"4","status":"1","created_at":"1596271238","updated_at":"1596271238"},{"page_id":"3","block_id":"5","block_order":"1","region":"0","status":"1","created_at":"1606893136","updated_at":"1606893136"},{"page_id":"3","block_id":"6","block_order":"1","region":"1","status":"1","created_at":"1606893136","updated_at":"1606893136"},{"page_id":"3","block_id":"7","block_order":"1","region":"3","status":"1","created_at":"1606893136","updated_at":"1606893136"},{"page_id":"3","block_id":"8","block_order":"2","region":"1","status":"1","created_at":"1606893136","updated_at":"1606893136"},{"page_id":"3","block_id":"9","block_order":"3","region":"1","status":"1","created_at":"1606893136","updated_at":"1606893136"}]'
        ];
        $data_map = [
            '\backend\modules\pb\models\pb\Block'            => 'block',
            '\backend\modules\pb\models\pb\DynamicPage'      => 'dynamic_page',
            '\backend\modules\pb\models\pb\DynamicPageBlock' => 'dynamic_page_block'
        ];
        $index = 1;
        foreach ($data as $model => $json) {
            $array_data = json_decode($json, true);
            foreach ($array_data as $array) {
                if ($index != 3) {
                    $obj = $model::findOne($array['id']);
                } else {
                    $obj = $model::find()->where(['page_id' => $array['page_id'], 'block_id' => $array['block_id']])->one();
                }
                if (!$obj) {
//                    z()->db->createCommand()->insert($table, $columns)->execute();
                    z()->db->createCommand()->insert('{{%' . $data_map[$model] . '}}', $this->seedRowForCurrentSchema($model, $array))->execute();
                }
            }
            $index++;
        }
    }

    # 12062026 Seed JSON predates the page-block rebuild: convert params and fill region_key.
    private function seedRowForCurrentSchema(string $model, array $row): array
    {
        if (ltrim($model, '\\') === Block::class) {
            $row['params'] = \common\components\pageblock\BlockParamsCodec::normalize($row['params'] ?? '');
        }
        if (ltrim($model, '\\') === DynamicPageBlock::class) {
            $layout = (string)DynamicPage::findOne($row['page_id'])?->layout;
            $row['region_key'] = (new \common\components\pageblock\RegionKeyResolver())->resolve($layout, (int)$row['region']);
        }
        return $row;
    }

    /**
     * Seeding basic permission
     * Make only webmaster (user) allow access all routes
     *
     * @version 1.0
     */
    public function actionSeedPermission()
    {
        $data = [
            'RbacAuthItem'       => '[{"name":"\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/assignment\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/assignment\/assign","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/assignment\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/assignment\/revoke","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/assignment\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/default\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/default\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/menu\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/menu\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/menu\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/menu\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/menu\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/menu\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/permission\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/permission\/assign","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/permission\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/permission\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/permission\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/permission\/remove","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/permission\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/permission\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/role\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/role\/assign","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/role\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/role\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/role\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/role\/remove","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/role\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/role\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/route\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/route\/assign","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/route\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/route\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/route\/refresh","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/route\/remove","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/rule\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/rule\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/rule\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/rule\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/rule\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/rule\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/activate","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/change-password","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/login","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/logout","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/request-password-reset","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/reset-password","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/signup","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/admin\/user\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/article\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/article\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/article\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/article\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/article\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/category\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/category\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/category\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/category\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/page\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/page\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/page\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/page\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/content\/page\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/debug\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/debug\/default\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/debug\/default\/db-explain","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/debug\/default\/download-mail","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/debug\/default\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/debug\/default\/toolbar","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/debug\/default\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/debug\/user\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/debug\/user\/reset-identity","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/debug\/user\/set-identity","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/file\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/manager\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/manager\/connector","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/manager\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/storage\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/storage\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/storage\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/storage\/upload","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/storage\/upload-delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/storage\/upload-imperavi","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/file\/storage\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/gii\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/gii\/default\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/gii\/default\/action","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/gii\/default\/diff","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/gii\/default\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/gii\/default\/preview","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/gii\/default\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809107","updated_at":"1599809107"},{"name":"\/pb\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/block\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/block\/admin","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/block\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/block\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/block\/suggest-block","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/block\/suggest-blocks","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/block\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/block\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/page\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/page\/change-layout","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/page\/change-parent","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/page\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/page\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/page\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/page\/inherit-parent","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/pb\/page\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-assignment\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-assignment\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-assignment\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-assignment\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-assignment\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-assignment\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item-child\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item-child\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item-child\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item-child\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item-child\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item-child\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-item\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-rule\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-rule\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-rule\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-rule\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-rule\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rbac\/rbac-auth-rule\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rs\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rs\/resource\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rs\/resource\/ajax","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rs\/resource\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rs\/resource\/image-delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rs\/resource\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rs\/resource\/resize","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/rs\/resource\/upload","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/sign-in\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/sign-in\/account","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/sign-in\/avatar-delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/sign-in\/avatar-upload","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/sign-in\/login","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/sign-in\/logout","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/sign-in\/profile","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/site\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/site\/error","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/site\/start","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/cache\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/cache\/flush-cache","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/cache\/flush-cache-key","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/cache\/flush-cache-tag","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/cache\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/information\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/information\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/key-storage\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/key-storage\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/key-storage\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/key-storage\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/log\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/log\/clear-logs","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/log\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/log\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/log\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/settings\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/system\/settings\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/timeline-event\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/timeline-event\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/translation\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/translation\/default\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/translation\/default\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/translation\/default\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/translation\/default\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/user\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/user\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/user\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/user\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/user\/login","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/user\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/user\/view","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/carousel-item\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/carousel-item\/create","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/carousel-item\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/carousel-item\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/carousel\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/carousel\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/carousel\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/carousel\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/menu\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/menu\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/menu\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/menu\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/text\/*","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/text\/delete","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/text\/index","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"\/widget\/text\/update","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1599809108","updated_at":"1599809108"},{"name":"administrator","type":"1","description":null,"rule_name":null,"data":null,"created_at":"1598415115","updated_at":"1598415115"},{"name":"editOwnModel","type":"2","description":null,"rule_name":"ownModelRule","data":null,"created_at":"1598415116","updated_at":"1598415116"},{"name":"loginToBackend","type":"2","description":null,"rule_name":null,"data":null,"created_at":"1598415116","updated_at":"1598415116"},{"name":"manager","type":"1","description":null,"rule_name":null,"data":null,"created_at":"1598415115","updated_at":"1598415115"},{"name":"SuperAdminPermission","type":"2","description":"Super admin","rule_name":null,"data":null,"created_at":"1599809233","updated_at":"1599809233"},{"name":"user","type":"1","description":null,"rule_name":null,"data":null,"created_at":"1598415115","updated_at":"1599790770"}]',
            'RbacAuthItemChild'  => '[{"parent":"SuperAdminPermission","child":"\/*"},{"parent":"user","child":"editOwnModel"},{"parent":"administrator","child":"loginToBackend"},{"parent":"manager","child":"loginToBackend"},{"parent":"administrator","child":"manager"},{"parent":"administrator","child":"SuperAdminPermission"},{"parent":"administrator","child":"user"},{"parent":"manager","child":"user"}]',
            'RbacAuthAssignment' => '[{"item_name":"administrator","user_id":"1","created_at":"1598415115"},{"item_name":"manager","user_id":"2","created_at":"1598415115"},{"item_name":"user","user_id":"3","created_at":"1598415115"}]',
        ];
        foreach ($data as $k => $v) {
            $list = json_decode($v, true);
            switch ($k) {
                case 'RbacAuthItem':
                    foreach ($list as $item_key => $item_value) {
                        $object = RbacAuthItem::find()->where(['name' => $item_value['name']])->one();
                        if (!$object) {
                            $authItemObject = new RbacAuthItem();
                            foreach ($item_value as $nested_item_key => $nested_item_value) {
                                $authItemObject->$nested_item_key = $nested_item_value;
                            }
                            if ($authItemObject->save()) {
                                echo "\n Save auth item " . $authItemObject->name;
                            }
                        }
                    }
                    break;
                case 'RbacAuthItemChild':
                    foreach ($list as $item_key => $item_value) {
                        $object = RbacAuthItemChild::find()->where([
                            'parent' => $item_value['parent'],
                            'child'  => $item_value['child']
                        ])->one();
                        if (!$object) {
                            $authItemObject = new RbacAuthItemChild();
                            foreach ($item_value as $nested_item_key => $nested_item_value) {
                                $authItemObject->$nested_item_key = $nested_item_value;
                            }
                            if ($authItemObject->save()) {
                                echo "\n Save auth item child PARENT[" . $authItemObject->parent, "] - Children [" . $authItemObject->child . "]";
                            }
                        }
                    }
                    break;
                case 'RbacAuthAssignment':
                    foreach ($list as $item_key => $item_value) {
                        $object = RbacAuthAssignment::find()->where([
                            'item_name' => $item_value['item_name'],
                            'user_id'   => $item_value['user_id']
                        ])->one();
                        if (!$object) {
                            $authItemObject = new RbacAuthAssignment();
                            foreach ($item_value as $nested_item_key => $nested_item_value) {
                                $authItemObject->$nested_item_key = $nested_item_value;
                            }
                            if ($authItemObject->save()) {
                                echo "\n Save auth assignment item ITEM_NAME[" . $authItemObject->item_name, "] - USER[" . $authItemObject->user_id . "]";
                            }
                        }
                    }
                    break;
                default:
                    break;
            }
        }
        //
        echo "\n No job found\n\n";
    }

    public function actionTestS3()
    {
//        $path = '/var/www/html/me/z/storage/web/source/1/fyzkzvPeuK5fWFG-wrjad76_12RrE7Ly.jpg';
//        $object = z()->awsStorage->save($path);
//        $object = Yii::$app->awsStorage->getFilesystem()->readStream('1/G-An2pMheJYF_4w_Q32zR3PUmXSQ38B0.png');
        $key=  [
            'backend\modules\pb\models\pb\DynamicPageBlock',
            3
        ];
        $id = 3;
        $region = '1';
//        $object = z()->cache->getOrSet($key , function () use ($id , $region){
//            return DynamicPageBlock::find()->where(['page_id' => $id, 'region' => $region, 'status' => 1])->orderBy(['block_order' => 'ASC'])->asArray()->all();
//        }, env('APP_CACHE_DEFAULT_TIMESTAMP'));
        $object = z()->cache->get($key);
//        $object = DynamicPageBlock::find()->where(['page_id' => $id, 'region' => $region, 'status' => 1])->orderBy(['block_order' => 'ASC'])->asArray()->all();
        var_dump($object);
        die;
    }

    public function actionTest4()
    {
        $array = array(1000, -202, 3, 0, 2, 77, 5, -1, 4, 34, -203, 1, 0.5, -3, 0.88,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -201,
                       4000, 444, 0.99, -44, 4, 454443, -44444, 23, -201,
                       5000, 444, 0.99, -44, 4, 4553, -4, 253, -201,
                       6000, 444, 0.99, -44, 4, 443, -4, 2.3, -2.01,
                       39000, 444, 0.99, -44, 4, 53, -4, 23, -201,
                       309900, 444, 0.99, 23, 123, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.14, 4, 453, -4, 23, -201,
                       309900, 444, 0.99, -4.44, 4, 453, -4, 23, -201,
                       30500, 1144, 0.99, -4.4, 4, 453, -4, 23, -201,
                       -3000, -444, 0.99, -44, 4, 453, -4, 23, -1,
                       3000, 424, 0.19, -44, 4, 453, -4, 23, -21,
                       300, 454, 0.99222, -44, 4, 453, -4, 23, -20.1,
                       301110, 4442, 0.991, -44, 4, 453, -4, 2.443, -201,
                       3033300, 33444, 0.49, -44, 4, 453, -4, 2.4443, -2010000
        );
        var_dump($this->bubble_sort($array));
        die;
    }

    /**
     * @param $array
     * @return float|string
     */
    public function bubble_sort($array)
    {
        $start = microtime(true);
        do {
            $sw = false;
            for ($i = 0, $size = count($array) - 1; $i < $size; $i++) {
                if ($array[$i] > $array[$i + 1]) {
                    list($array[$i + 1], $array[$i]) =
                        array($array[$i], $array[$i + 1]);
                    $sw = true;
                }
            }
        } while ($sw);
        $end = microtime(true);
        return $end - $start;
    }

    /**
     *
     */
    public function actionTest5()
    {
        // Use the high-level iterators (returns ALL of your objects).
        try {
            $s3 = initS3();
            $objects = $s3->getPaginator('ListObjects', array(
                "Bucket"  => 'test_ttc_resource',
                'MaxKeys' => 5,
                "Prefix"  => 'ttc/source/img', //must have the trailing forward slash "/"
                array(
//                    'limit'     => 100,
//                    'page_size' => 100
                )
            ));
            foreach ($objects->search('Contents[*].{ID: Key, SIZE: Size}') as $result) {
                // You can extract any data that you want from the result.
                var_dump($result);
            }

            /***
             * Get list content by execute command
             * Uncomment line below to test
             * */
//            $command = $s3->getCommand('ListObjects', [
//                "Bucket" => 'test_ttc_resource',
//                'MaxKeys' => 50,
//                'Prefix'  => 'ttc/source/img',
//            ]);
//            $command['MaxKeys'] = 10;
//            $result = $s3->execute($command);
//            var_dump($result);die;

            /***
             * Get stream content of key
             * Uncomment 6 line below to test
             * */
//            $test =  $s3->getObject([
//                "Bucket" => 'test_ttc_resource',
//                'Key' => 'ttc/source/img/img-default.jpg'
//            ]);
//            $inflatedBody = new \GuzzleHttp\Psr7\InflateStream($test['Body']);
//            var_dump($inflatedBody);die;

        } catch (S3Exception $e) {
            echo $e->getMessage() . PHP_EOL;
        }
    }

    /**
     *
     */
    public function actionTest7()
    {
//        $key = \common\components\data\ConstantDefine::run('attribute', 'cat',['id'=>12,'prior'=>0,'lang' => 'en']);
        $key = ConstantDefine::run('element', null, ['detail' => 1]);
        var_dump($key);
    }

    /**
     *
     */
    public function actionTest8()
    {
        $attributes = ['term' => 123, 'position' => 1, 'prior' => 0];
        $test = array_map(
            function ($v, $k) {
                return sprintf("%s_%s", $k, $v);
            },
            $attributes,
            array_keys($attributes)
        );
        var_dump($test);
        die;
    }

    public function actionCrawlImages1()
    {
        $faker = Factory::create('vi_VN');
        $endpoint = 'https://loremflickr.com/json/g/320/240/girl,boy,nature/all';
        $i = 300;
        $step = 10;
        $counter = $index = $incr = 0;
        $continue = true;
        $content = null;
        do {
            if ($counter == $step) {
                $counter = 0;
                sleep(3);
            }
            $content[] = json_decode(fileGetContents($endpoint), true)['file'];
            $incr++;
            $counter++;
            if ($incr == $i)
                $continue = false;
        } while ($continue == true);

    }

    /**
     * Generates demo images into @storage/web/source/2/.
     *
     * @param int $count number of images (max 6)
     */
    public function actionSampleImages(int $count = 6): int
    {
        # 12062026 Delegate to a reusable generator class.
        $paths = (new \console\components\SampleImageGenerator())->generate(Yii::getAlias('@storage/web/source/2'), $count);
        $this->stdout('Sample images ready: ' . count($paths) . PHP_EOL);
        return ExitCode::OK;
    }

    public function actionSeedResource()
    {
        /***
         * 1. Insert to file storage
         * 2. Insert to article attachments
         * 3. Insert to resources
         * */
        $fileStore = $attachments = $resources = null;
        $test = FileStorageItem::find()->asArray()->all();
        $test1 = Resource::find()->asArray()->all();
        # 12062026 Sample source dir may be absent on a fresh checkout; create it so seeding does not crash.
        $sourceDir = Yii::getAlias('@storage/web/source/2/');
        FileHelper::createDirectory($sourceDir);
        $files = FileHelper::findFiles($sourceDir);
        $last = 250; // 250 article
        $resourceDir = '@storage/web/source/zyz/r/';
        $resourceDirPrefix = date('Y/m/d');
        $componentName = 'fileStorage';
        // Make directory
        if (!is_dir(Yii::getAlias($resourceDir . $resourceDirPrefix))) {
            FileHelper::createDirectory(Yii::getAlias($resourceDir . $resourceDirPrefix));
        }
        for ($i = 0; $i < count($files); $i++) {
            $fullFileName = preg_replace('/^(.*)\/(.*\.\w+)$/', '$2', $files[$i]);
            $fileName = preg_replace('/^(.*)(\.\w+)$/', '$1', $fullFileName);
            $mime = FileHelper::getMimeType($files[$i]);
            $size = filesize($files[$i]);
            // 1
            $fileStore[] = [
                'id'         => $i + 1,
                'component'  => $componentName,
                'base_url'   => env('STORAGE_HOST_INFO') . '/source',
                'path'       => '2/' . $fullFileName,
                'type'       => $mime,
                'size'       => $size,
                'name'       => $fileName,
                'upload_ip'  => '127.0.0.1',
                'created_at' => time()
            ];
            $resources[] = [
                'id'         => $i + 1,
                'name'       => $fileName,
                'body'       => '',
                'path'       => $resourceDirPrefix . '/' . $fullFileName,
                'type'       => 'image',
                'created_at' => time(),
                'updated_at' => time(),
                'creator'    => 1,
                'where'      => 'local',
                'isDeleted'  => 0,
                'size'       => $size
            ];
            if (!file_exists(Yii::getAlias($resourceDir . $resourceDirPrefix . '/' . $fullFileName))) {
                @copy($files[$i], Yii::getAlias($resourceDir . $resourceDirPrefix . '/' . $fullFileName));
            }
        }
        $fileObj = new FileStorageItem();
        $resource = new Resource();
        $batchFiles = z()->db->createCommand()->batchInsert('{{%file_storage_item}}', $fileObj->attributes(), $fileStore)->execute();
        # 12072026 Explicit columns: the table gained alt/hash/size/width/height.
        $batchResources = z()->db->createCommand()->batchInsert('{{%resource}}', array_keys($resources[0]), $resources)->execute();
        echo $batchFiles && $batchResources ? "\n[] Insert " . count($files) . ' to database successfully !' : " Insert failed";
    }

    /**
     *
     * @throws \yii\base\Exception
     */
    public function actionCrawlImages2()
    {
        $endpoint = 'https://api.flickr.com/services/rest/?method=flickr.people.getPublicPhotos&api_key=2795338e5bbaf700d646f42f770105b6&user_id=124959239@N03&per_page=600&format=json';
        $json = preg_replace('/(jsonFlickrApi\()([^\)]*)(\))/', '$2', fileGetContents($endpoint));
        $path = '@storage/cache/faker_images.json';
        $folder = Yii::getAlias('@storage/web/source/2');
        @unlink(Yii::getAlias($path));
        @file_put_contents(Yii::getAlias($path), json_encode($json));
        $objects = json_decode($json, true)['photos']['photo'];
        $pattern = 'https://live.staticflickr.com/{server}/{id}_{secret}_z.jpg';
        if (!is_dir($folder)) {
            FileHelper::createDirectory($folder);
        }
        // Download
        $i = 600;
        $step = 50;
        $counter = $index = $incr = $step_counter = 0;
        $continue = true;
        do {
            if ($counter == $step) {
                $counter = 0;
                $step_counter++;
                echo "\n[STEP] " . $step_counter;
                sleep(1);
            }
            $link = str_replace(array('{server}', '{id}', '{secret}'), array($objects[$incr]['server'], $objects[$incr]['id'], $objects[$incr]['secret']), $pattern);
            $file_path = $folder . '/' . $objects[$incr]['id'] . '_' . $objects[$incr]['secret'] . '_z.jpg';
            if (download($link, $file_path)) {
                echo "\n[{$incr}] Downloaded : " . $file_path;
            } else {
                echo "\n[{$incr}] Download failed " . $file_path;
            }
            $incr++;
            $counter++;
            if ($incr == $i)
                $continue = false;
        } while ($continue == true);
    }

    /**
     *
     */
    public function actionTestFaker()
    {
        // Load images
//        $list = json_decode(file_get_contents(Yii::getAlias('@storage/cache/faker_images.json')) , true);
        $fakerObj = Factory::create('vi_VN');
        var_dump($fakerObj->jobTitle);
        die;

//        $obj = Article::findOne(11);
//        var_dump($obj->attributes);die;
    }

    public function actionSeedTag()
    {
        $fakerObj = Factory::create('vi_VN');
        $rows = null;
        $slugger = new Slugify();
        for ($i = 1; $i <= 100; $i++) {
            $text = implode(' ', $fakerObj->words);
            $rows[] = [
                'id'        => $i,
                'name'      => $text,
                'frequency' => 0,
                'slug'      => $slugger->slugify($text)
            ];
        }
        $insert = (z()->db->createCommand()->batchInsert('{{%tag}}', (new Tag())->attributes(), $rows)->execute());
        echo "\n[] Insert total " . $insert . " tag successfully ";
    }

    public function actionSeedArticle()
    {
        $fakerObj = Factory::create('vi_VN');
        $rows = $texts = $rowTerms = $rowAttachments = $rowMetas = $rowTags = null;
        $term_index = $meta_index = $attach_index = 1;
        $tmp = 250;
        $slugObj = new Slugify();
        $articleObj = new Article();
        $attrs = '["id","slug","title","body","view","category_id","thumbnail_base_url","thumbnail_path","status","created_by","updated_by","published_at","created_at","updated_at","type"]';
        $resources = ArrayHelper::getColumn(Resource::find()->select('path')->orderBy('name desc')->asArray()->all(), 'path');
        # 12062026 Demo articles need at least one sample image; skip seeding when none exist.
        if (count($resources) < 1) {
            $this->stdout("Skip article seed: no sample resources found\n");
            return ExitCode::OK;
        }
        $terms = ArrayHelper::getColumn(Term::find()->select('id')->asArray()->all(), 'id');
        $fileStorages = FileStorageItem::find()->select('path,size,type,name')->orderBy('name desc')->asArray()->all();
        $tags = Tag::find()->asArray()->all();
        $arCat = ArticleAttachment::find()->where(['article_id' => 1])->asArray()->one();
        $priorities = [0,1,2,3];

        for ($i = 1; $i <= 250; $i++) {
            # 12062026 Pick indexes from the images that really exist instead of a fixed 500.
            $maxRes = count($resources) - 1;
            $maxFs  = count($fileStorages) - 1;
            $index = rand(0, $maxRes);
            $title = preg_replace('/[#$%=@!{},`~&*()\'<>?.:;_|^\/+\t\r\n\[\]"-]*/', '', $fakerObj->realText(100) . ' ' . $fakerObj->firstName);
            $slug = $slugObj->slugify($title);
            $desc = $fakerObj->text(200);
            // Random array
            for ($j = 0; $j <= 10; $j++) {
                $ix = rand(0, $maxRes);
                $value = rand(0, 1) == 1;
                $image = Html::img(ResourceConfig::rawUrl() . '/' . $resources[$ix], []);
                $texts[] = $value ? '<p>' . $fakerObj->realText() . '</p>' : $image;
            }
            $rows[] = [
                'id'                 => $i,
                'slug'               => $slug,
                'title'              => $title,
                'body'               => implode('', $texts),
                'view'               => (string)rand(1, 1000),
                'category_id'        => 1,
                'thumbnail_base_url' => env('STORAGE_HOST_INFO') . '/source',
                'thumbnail_path'     => $fileStorages[$index]['path'],
                'status'             => 1,
                'created_by'         => 1,
                'updated_by'         => 1,
                'published_at'       => time() - $tmp,
                'created_at'         => time() - $tmp,
                'updated_at'         => time() - $tmp,
                'type'               => 0, // article
            ];
            $tmp--;
            $texts = null;
            $rowTerms[$term_index] = [
                'id'         => $term_index,
                'term_id'    => (int)$terms[rand(1, 99)],
                'article_id' => $i,
                'data'       => 0,
                'created_at' => time(),
                'updated_at' => time(),
            ];
            $rowTerms[$term_index + 1] = [
                'id'         => $term_index + 1,
                'term_id'    => (int)$terms[rand(1, 99)],
                'article_id' => $i,
                'data'       => 0,
                'created_at' => time(),
                'updated_at' => time(),
            ];
            $rowTerms[$term_index + 2] = [
                'id'         => $term_index + 2,
                'term_id'    => (int)$terms[rand(1, 99)],
                'article_id' => $i,
                'data'       => 1,
                'created_at' => time(),
                'updated_at' => time(),
            ];
            $term_index += 3;
            $index_attach_1 = rand(0, $maxFs);
            $rowAttachments[$attach_index] = [
                'id'         => $attach_index,
                'article_id' => $i,
                'path'       => $fileStorages[$index_attach_1]['path'],
                'base_url'   => env('STORAGE_HOST_INFO') . '/source',
                'type'       => $fileStorages[$index_attach_1]['type'],
                'size'       => $fileStorages[$index_attach_1]['size'],
                'name'       => $fileStorages[$index_attach_1]['name'],
                'created_at' => time(),
                'order'      => 0,
            ];
            $index_attach_2 = rand(0, $maxFs);
            $rowAttachments[$attach_index + 1] = [
                'id'         => $attach_index + 1,
                'article_id' => $i,
                'path'       => $fileStorages[$index_attach_2]['path'],
                'base_url'   => env('STORAGE_HOST_INFO') . '/source',
                'type'       => $fileStorages[$index_attach_2]['type'],
                'size'       => $fileStorages[$index_attach_2]['size'],
                'name'       => $fileStorages[$index_attach_2]['name'],
                'created_at' => time(),
                'order'      => 0,
            ];
            $index_attach_3 = rand(0, $maxFs);
            $rowAttachments[$attach_index + 2] = [
                'id'         => $attach_index + 2,
                'article_id' => $i,
                'path'       => $fileStorages[$index_attach_3]['path'],
                'base_url'   => env('STORAGE_HOST_INFO') . '/source',
                'type'       => $fileStorages[$index_attach_3]['type'],
                'size'       => $fileStorages[$index_attach_3]['size'],
                'name'       => $fileStorages[$index_attach_3]['name'],
                'created_at' => time(),
                'order'      => 0,
            ];
            $attach_index += 3;
            $rowMetas[$meta_index] = [
                'id'         => $meta_index,
                'article_id' => $i,
                'meta_key'   => 'seo_title',
                'meta_value' => $title,
                'created_at' => time(),
                'updated_at' => time(),
            ];
            $rowMetas[$meta_index + 1] = [
                'id'         => $meta_index + 1,
                'article_id' => $i,
                'meta_key'   => 'seo_description',
                'meta_value' => $desc,
                'created_at' => time(),
                'updated_at' => time(),
            ];
            $rowMetas[$meta_index + 2] = [
                'id'         => $meta_index + 2,
                'article_id' => $i,
                'meta_key'   => 'seo_keyword',
                'meta_value' => $fakerObj->jobTitle . ', ' . $fakerObj->jobTitle . ', ' . $fakerObj->jobTitle,
                'created_at' => time(),
                'updated_at' => time(),
            ];
            $rowMetas[$meta_index + 3] = [
                'id'         => $meta_index + 3,
                'article_id' => $i,
                'meta_key'   => 'seo_image',
                'meta_value' => env('STORAGE_HOST_INFO') . '/source/' . $fileStorages[$index]['path'],
                'created_at' => time(),
                'updated_at' => time(),
            ];
            $rowMetas[$meta_index + 4] = [
                'id'         => $meta_index + 4,
                'article_id' => $i,
                'meta_key'   => 'priority',
                'meta_value' => $priorities[array_rand($priorities,1)],
                'created_at' => time(),
                'updated_at' => time(),
            ];
            $rowTags[] = [
                'tag_id'     => (int)$tags[rand(1, 99)]['id'],
                'article_id' => $i,
            ];
            $meta_index += 5;
        }
        z()->db->createCommand()->batchInsert('{{%article}}', json_decode($attrs, true), $rows)->execute();
        z()->db->createCommand()->batchInsert('{{%article_term}}', (new ArticleTerm())->attributes(), $rowTerms)->execute();
        z()->db->createCommand()->batchInsert('{{%article_attachment}}', (new ArticleAttachment())->attributes(), $rowAttachments)->execute();
        z()->db->createCommand()->batchInsert('{{%article_meta}}', (new ArticleMeta())->attributes(), $rowMetas)->execute();
        z()->db->createCommand()->batchInsert('{{%tag_relationship}}', (new TagRelationship())->attributes(), $rowTags)->execute();
        echo "\n[ARTICLE] Insert total " . count($rows) . " successfully !";
    }

    /**
     * @throws Exception
     */
    public function actionSeedTerm()
    {
        $fakerObj = Factory::create('vi_VN');
        $rows = null;
        $slugObj = new Slugify();
        for ($i = 1; $i <= 100; $i++) {
            $name = preg_replace('/[#$%=@!{},`~&*()\'<>?.:;_|^\/+\t\r\n\[\]"-]*/', '', $fakerObj->company);
            $slug = $slugObj->slugify($name);
            $desc = $fakerObj->text;
            $created = $fakerObj->unixTime;
            $updated = $fakerObj->unixTime;
            $rows[] = [
                'id'          => $i,
                'name'        => $name,
                'description' => $desc,
                'slug'        => $slug,
                'order'       => 0,
                'status'      => 1,
                'parent'      => 0,
                'taxonomy_id' => 1,
                'created_at'  => $created,
                'updated_at'  => $updated,
            ];
        }
        $termObj = new Term();
        z()->db->createCommand()->batchInsert('{{%term}}', $termObj->attributes(), $rows)->execute();
    }

    public function actionTestRedis()
    {

        $conn = z()->redis;
        $articles = Article::find()->published()->orderBy('published_at DESC')->asArray()->all();
//        $set = $conn->hmset('test_collection', 'key1', 'val1', 'key2', 'val2');
//        $get = $conn->hgetall('test_collection');


    }

    public function actionTest6()
    {
        $sdk = new \Aws\Sdk([
            'region'  => 'hn',
            'version' => 'latest'
        ]);
        // Use an Aws\Sdk class to create the S3Client object.
        $s3Client = $sdk->createS3();
        $promise = $s3Client->listBucketsAsync();
        $promise
            ->then(function ($result) {
                echo 'Got a result: ' . var_export($result, true);
            })
            ->otherwise(function ($reason) {
                echo 'Encountered an error: ' . $reason->getMessage();
            });


    }

    public function actionTestGetKeys()
    {
        $test = Cache::find()->select('name')->where(['article_id' => 1])->asArray()->all();
        var_dump($test);
        die;
    }

    public function actionTestGetKeysS3()
    {
        $s3 = initS3();
        $bucket = 'object';
        try {
            $results = $s3->getPaginator('ListObjects', [
                'Bucket'  => $bucket,
                'MaxKeys' => 10000,
            ]);
            $count = 0;
            foreach ($results as $result) {
                foreach ($result['Contents'] as $object) {
                    echo $object['Key'] . PHP_EOL;
                    $count++;
                }
            }
            echo "\n\nTotal object " . $count . "\n";
        } catch (S3Exception $e) {
            echo $e->getMessage() . PHP_EOL;
        }
    }

    public function actionTestSetKeysS3()
    {
        $client = initS3();
        $bucket = 'object';
        $cacheObject = Cache::find()->asArray()->all();
        foreach ($cacheObject as $k => $value) {
            $key = $value['name'];
            $msg = null;
            echo "\n[-KEY-] index " . $k . " - name " . $key;
            $result = $client->putObject(array(
                'Bucket' => $bucket,
                'Key'    => $key,
                'Body'   => $value['body'],
            ));
            if ($result) {
                $msg = "\n[PUTTED] key " . $key;
            }
            echo $msg;
        }
    }

    public function actionTestSetKeys1()
    {

        $article = artCollection(1, true);
        // Collection keys list
        $keys['latest'] = ConstantDefine::run('latest', null, ['app' => 1]);
        // Keys detail
        $keysDetail = ConstantDefine::run('element', null, ['detail' => 1]);
        // Keys by cat id with priority default is 0
        $keys['catId'] = ConstantDefine::run('attribute', 'cat', ['id' => $article->category_id, 'prior' => 0]);
        // Keys by cat slug with priority default is 0
        $keys['catSlug'] = ConstantDefine::run('attribute', 'cat', ['slug' => $article->category->slug, 'prior' => 0]);
        $articleTerms = null;
        $tmp = ArticleTerm::find()->where(['article_id' => 1])->asArray()->all();
        foreach ($tmp as $k => $term) {
            $articleTerms[$term['term_id']] = $term['data'];
        }
        foreach ($article->tags as $k => $tag) {
            // Keys by tag with tag id
            $keys['tag_id_' . $tag['id']] = ConstantDefine::run('attribute', 'tag', ['id' => $tag['id']]);
            // Keys by tag with tag slug
            $keys['tag_slug_' . $tag['slug']] = ConstantDefine::run('attribute', 'tag', ['slug' => $tag['slug']]);
        }
        foreach ($article->terms as $k => $ar) {
            // Keys by term id with priority default is 0
            $keys['term_id_' . $ar->id] = ConstantDefine::run('attribute', 'term', ['id' => $ar->id, 'prior' => $articleTerms[$ar->id]]);
            // Keys by term id with primary priority is 1
            $keys['term_slug_' . $ar->slug] = ConstantDefine::run('attribute', 'term', ['slug' => $ar->slug, 'prior' => $articleTerms[$ar->id]]);
        }
        // Keys cat
//        $keys['cat'] =
    }

    public function actionTestQueue()
    {
        # 12062026 Pushes a real feed job on RabbitMQ (the worker rebuilds article 1).
        $queue = z()->rmb->push(new FeedJob(['kind' => 'article', 'id' => 1]));
        var_dump($queue);
        die;
    }

    public function actionImportCarousel(){
        // Carousel
        $carousel = new WidgetCarousel();
        $carousel->id = 2;
        $carousel->key = 'news';
        $carousel->status = 1;
        if($carousel->save(true)){
            echo "\n[Saved] Carousel insert to database";
        }
        // Carousel items
        $items = json_decode('[{"id":"2","carousel_id":"2","base_url":"http:\/\/storage.yii2-starter-kit.local\/source","path":"1\/aCNnOTp52BQSwt2M0uNEuNJEsdL-wF4I.jpg","asset_url":null,"type":"image\/jpeg","url":"\/","caption":"<p>No one can agree on how a dog is supposed to wear<\/p>","status":"1","order":"0","created_at":"1605854838","updated_at":"1605854838"},{"id":"3","carousel_id":"2","base_url":"http:\/\/storage.yii2-starter-kit.local\/source","path":"1\/DL9yOn6HDiO5JazGWymC3lREluKPq1Vz.jpg","asset_url":null,"type":"image\/jpeg","url":"\/","caption":"<p>500-pound elephant seal causes traffic jam while repeatedly<\/p>","status":"1","order":"1","created_at":"1605854850","updated_at":"1605854892"},{"id":"4","carousel_id":"2","base_url":"http:\/\/storage.yii2-starter-kit.local\/source","path":"1\/VYmNzleX7l4otT-d18QE9d5VZy07hKXR.jpg","asset_url":null,"type":"image\/jpeg","url":"\/","caption":"I rode a Metroboard electric skateboard 30 miles around Manhattan","status":"1","order":"2","created_at":"1605854904","updated_at":"1605854925"}]', true);
        foreach($items as $item){
            $obj = new WidgetCarouselItem();
            foreach($item as $k => $v){
                $obj->$k  = $v;
            }
            if($obj->save(true)){
                echo "\n[Saved] Carousel item ". $item['id'];
            }else{
                var_dump($obj->getErrors());
            }
        }
    }

    public function actionFilter(){
        $terms = Term::find()->select('id')->active()->asArray()->all();
        $getter = null;
        foreach($terms as $term){
            $tmp = 0;
            $key = ConstantDefine::run('attribute', 'term', ['id' => $term['id'], 'prior' => 0]);
            $tmp += z()->redis->zcard($key);
            $key = ConstantDefine::run('attribute', 'term', ['id' => $term['id'], 'prior' => 1]);
            $tmp += z()->redis->zcard($key);
            $getter[$term['id']] = $tmp;
        }
        var_dump($getter);die;
    }

    /**
     * Test most view
     */
    public function actionBuildMsv()
    {
        // Keys most view of all article
        $key = ConstantDefine::run('mostview', 'prior', ['id' => 0]);
        $ar = Article::find()->select('id,view,published_at')->published()->orderBy('view DESC')->limit(200)->asArray()->all();
        $result = null;
        foreach($ar as $k => $v){
            $result[$v['id']] = $v;
        }
        var_dump(z()->cache->set($key  , $result));
    }

    public function actionSetDetail(){
        $ar = Article::find()->select('id')->published()->asArray()->all();
        foreach($ar as $k => $v){
            $tmp = artCollection($v['id']);
            $key = ConstantDefine::run('element', null, ['detail' => $tmp['article']['slug'],'type' => 'slug']);
            $test[$key] = z()->cache->set($key , $tmp);
        }
        var_dump($test);die;
    }

    /**
     * Test all keys : getter and setter
     * @param bool $onlyCache
     */
    public function actionTestSetKeys($onlyCache = false)
    {
        $ar = Article::find()->select('id')->published()->asArray()->all();
        $i = 250;
        $step = 50;
        $counter = $index = $incr = 0;
        $continue = true;
        $content = null;
        do {
            if ($counter == $step) {
                $counter = 0;
                echo "\n[Latest] Step " . $index . "\n";
                $index++;
                usleep(50000);
            }
            $articles[$ar[$incr]['id']] = artCollection($ar[$incr]['id']);
            $incr++;
            $counter++;
            if ($incr == $i)
                $continue = false;
        } while ($continue == true);
        // List cat
        $cats = ArticleCategory::find()->select('id,slug')->active()->asArray()->all();
        // List term
        $terms = ArticleTerm::find()->select('term_id,article_id,data')->asArray()->all();
        // List tag
        $tags = TagRelationship::find()->asArray()->all();
        foreach ($tags as $k => $tag) {
            unset($tags[$k]);
            $tags[$tag['tag_id']] = $tag;
        }
        foreach ($terms as $k => $term) {
            unset ($terms[$k]);
            $terms[$term['term_id']] = $term;
        }
        foreach ($cats as $k => $cat) {
            unset($cats[$k]);
            $cats[$cat['id']] = $cat;
        }
        // S3
        $s3Enable = env('S3_ENABLE');
        $bucket = env('S3_DEFAULT_BUCKET');
        // Keys latest
        $keyLatest = ConstantDefine::run('latest', null, ['app' => 1]);
        foreach ($articles as $article) {
            $keys = null;
            // Keys latest
            $keys['latest'] = $keyLatest;
            // Keys detail
            $keysDetail = ConstantDefine::run('element', null, ['detail' => $article['article']['id']]);
            // Keys detail comment
            $keysDetailSlug = ConstantDefine::run('element', null, ['detail' => $article['article']['slug'] , 'type' => 'slug']);
            // Keys by cat id with priority default is 0
            $keys['catId'] = ConstantDefine::run('attribute', 'cat', ['id' => $article['article']['category_id'], 'prior' => 0]);
            // Keys by cat slug with priority default is 0
            $keys['catSlug'] = ConstantDefine::run('attribute', 'cat', ['slug' => $cats[$article['article']['category_id']]['slug'], 'prior' => 0]);
            foreach ($article['term'] as $k => $term) {
                // Keys by term id with priority default is 0
                $keys['term_id_' . $term['id']] = ConstantDefine::run('attribute', 'term', ['id' => $term['id'], 'prior' => $term['data']]);
                // Keys by term id with primary priority is 1
                $keys['term_slug_' . $term['slug']] = ConstantDefine::run('attribute', 'term', ['slug' => $term['slug'], 'prior' => $term['data']]);
            }

            // Keys by tag
            foreach ($article['tag'] as $k => $tag) {
                // Keys by tag with tag id
                $keys['tag_id_' . $tag['id']] = ConstantDefine::run('attribute', 'tag', ['id' => $tag['id']]);
                // Keys by tag with tag slug
                $keys['tag_slug_' . $tag['slug']] = ConstantDefine::run('attribute', 'tag', ['slug' => $tag['slug']]);
            }

            // Keys by priority
            if(!empty($article['meta'][4])){
                $keys['prior'] = ConstantDefine::run('attribute', 'prior', ['id' => (int) $article['meta'][4]['meta_value']]);
            }

            if(!$onlyCache) {
                foreach ($keys as $k) {
                    $test = z()->redis->zadd($k, $article['article']['published_at'], intval($article['article']['id']));
                    $body = z()->redis->zrevrangebyscore($k, '+inf', '-inf');
                    $cacheObject = new Cache();
                    $cacheObject->article_id = intval($article['article']['id']);
                    $cacheObject->name = $k;
                    $cacheObject->body = @json_encode($body);
                    $cacheObject->page = 0;
                    if ($cacheObject->save()) {
                        echo "\n\n[DB] item " . $article['article']['id'] . ' to key ' . $k;
                    }
                    if ($s3Enable) {

                    }
                    if ($test) {
                        echo "\n\n[Added] item " . $article['article']['id'] . ' to key ' . $k;
                    } else {
                        echo "\n\n[Failed] item " . $article['article']['id'] . ' to key ' . $k;
                    }
                }
            }
            // Keys by term
//            if (!z()->cache->exists($keysDetail)) {
                $test = z()->cache->set($keysDetail, $article);
                $test1 = z()->cache->set($keysDetailSlug  ,$article);
                if ($test) {
                    echo "\n\n[Cached] item " . $keysDetail;
                }
//            }
        }
        \Yii::$app->runAction('app/build-msv', ['interactive' => $this->interactive]);
    }
}
