<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_menu;

use common\models\WidgetMenu;
use template\desktop\family\blocks\FamilyBlock;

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
        $menu = z()->dbHelper->getMenuItemsV2((string)$this->menu_id);
        if ($menu === null) {
            # 12062026 A missing menu must not take the page down.
            \Yii::warning('Family menu "' . $this->menu_id . '" not found.', __METHOD__);
        }
        return $this->output(['menu' => $menu, 'brand' => $this->brand, 'tagline' => $this->tagline]);
    }
}
