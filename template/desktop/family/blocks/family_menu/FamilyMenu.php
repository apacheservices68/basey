<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_menu;

use common\models\WidgetMenu;
use common\components\feed\LayoutProvider;
use common\widgets\DbMenu;
use common\widgets\FeedMenu;
use template\desktop\family\services\ArticleFeed;
use template\desktop\family\blocks\FamilyBlock;
use yii\base\InvalidConfigException;

/**
 * Site header: brand, date strip and the main navigation read from a widget menu.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyMenu extends FamilyBlock
{
    public $id = 'family_menu';
    public $menu_id;
    public $brand = 'Nhà Mình';
    public $tagline = 'Chuyện nhà, chuyện đời';

    public function params(): array
    {
        return ['menu_id' => 'Menu key', 'brand' => 'Brand', 'tagline' => 'Tagline'];
    }

    public function validate(): bool
    {
        parent::validate();
        if (empty($this->menu_id)) {
            $this->addError('menu_id', 'Menu key is required.');
        }
        return !$this->hasErrors();
    }

    /**
     * @return array<string,string>
     */
    public static function menus(): array
    {
        return WidgetMenu::find()->select('key')->indexBy('key')->column();
    }

    protected function renderBlock(): string
    {
        try {
            # 12062026 A feed provider reads the menu from the feed; only the db provider may query MySQL.
            $widget = LayoutProvider::driverFor(ArticleFeed::LAYOUT) === LayoutProvider::DB ? DbMenu::class : FeedMenu::class;
            $nav = $widget::widget(['key' => $this->menu_id, 'options' => ['tag' => 'ul', 'class' => 'fm-nav']]);
        } catch (InvalidConfigException $e) {
            # 12062026 A missing menu must not take the page down.
            \Yii::warning('Family menu "' . $this->menu_id . '" not found.', __METHOD__);
            $nav = '';
        }
        return $this->render('header', ['nav' => $nav, 'brand' => $this->brand, 'tagline' => $this->tagline]);
    }
}
