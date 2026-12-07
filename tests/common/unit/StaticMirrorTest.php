<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedStore;
use common\components\feed\StaticMirror;
use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use common\components\pageblock\BlockParamsCodec;
use common\models\KeyStorageItem;

/**
 * The error path reads two files only (404 HTML, debug flag); the worker keeps them in sync.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class StaticMirrorTest extends Unit
{
    protected function _before(): void
    {
        StaticMirror::forgetNotFoundExcept([]);
        StaticMirror::forget(StaticMirror::DEBUG);
    }

    protected function _after(): void
    {
        $this->_before();
        KeyStorageItem::deleteAll(['key' => 'frontend.debug']);
        foreach (DynamicPage::find()->where(['like', 'slug', 'tmock-%', false])->all() as $page) {
            $page->delete();
        }
        foreach (Block::find()->where(['like', 'name', 'tmock %', false])->all() as $block) {
            $block->delete();
        }
    }

    public function testDebugIsOffWithoutTheFile(): void
    {
        $this->assertFalse(StaticMirror::debugOn());
        $this->assertNull(StaticMirror::read(StaticMirror::notFoundFile('tmock')));
    }

    public function testSyncKeyMirrorsTheDebugFlag(): void
    {
        $item = new KeyStorageItem(['key' => 'frontend.debug', 'value' => '1']);
        $item->detachBehavior('feedSync');
        $item->save(false);
        (new FeedIndexer(FeedStore::app()))->syncKey('frontend.debug');
        $this->assertTrue(StaticMirror::debugOn());

        KeyStorageItem::updateAll(['value' => '0'], ['key' => 'frontend.debug']);
        (new FeedIndexer(FeedStore::app()))->syncKey('frontend.debug');
        $this->assertFalse(StaticMirror::debugOn());
    }

    public function testWriteIsReadBack(): void
    {
        StaticMirror::write(StaticMirror::notFoundFile('tmock'), '<h1>404</h1>');
        $this->assertSame('<h1>404</h1>', StaticMirror::read('404-tmock.html'));
    }

    private function notFoundPage(string $app, string $blockType, string $html): DynamicPage
    {
        # 12072026 Plain inserts: Block::beforeSave fills `creator` from the web user, which does not exist in a unit test.
        $db = \Yii::$app->db;
        $db->createCommand()->insert('{{%block}}', ['name' => "tmock $app", 'type' => $blockType, 'params' => BlockParamsCodec::encode(['html' => $html]), 'creator' => 1, 'status' => 1])->execute();
        $blockId = (int)$db->getLastInsertID();
        $page = new DynamicPage(['name' => "tmock $app", 'title' => '404', 'slug' => "$app-404-page", 'layout' => 'rawhtml', 'display_type' => 'blank', 'status' => 1, 'parent' => 0]);
        $page->detachBehaviors();
        $page->save(false);
        $placement = new DynamicPageBlock(['page_id' => $page->id, 'block_id' => $blockId, 'block_order' => 1, 'region' => 0, 'status' => 1]);
        $placement->detachBehaviors();
        $placement->save(false);
        return $page;
    }

    # 12072026 Each app gets its own 404 file from its "{app}-404-page" page; a removed page removes the file.
    public function testEachAppGetsItsOwn404FromItsPage(): void
    {
        $this->notFoundPage('tmock', 'raw_html', '<h1>Nails 404</h1>');
        $this->notFoundPage('tmock2', 'family_html', '<h1>Other 404</h1>');
        (new FeedIndexer(FeedStore::app()))->mirrorNotFound();
        $this->assertSame('<h1>Nails 404</h1>', StaticMirror::read('404-tmock.html'));
        $this->assertSame('<h1>Other 404</h1>', StaticMirror::read('404-tmock2.html'));

        DynamicPage::findOne(['slug' => 'tmock2-404-page'])->delete();
        (new FeedIndexer(FeedStore::app()))->mirrorNotFound();
        $this->assertNull(StaticMirror::read('404-tmock2.html'));
        $this->assertSame('<h1>Nails 404</h1>', StaticMirror::read('404-tmock.html'));
    }
}
