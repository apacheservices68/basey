<?php
namespace template\desktop\news\blocks\menu;

use common\models\WidgetMenu;
use lib\single\ZyzHelpers;
use template\components\TemplateHelpers;
use template\widgets\BlockRenderTemplateWidget;
use yii\helpers\StringHelper;
use yii\web\NotFoundHttpException;
use yii\base\InvalidConfigException;
use yii\base\Widget;

/**
 * Class MenuBlock
 * @package template\desktop\news\blocks\menu
 * @version 1.0
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class MenuBlock extends Widget
{
    // Do not delete these attr block, page and errors
    public $id      = 'menu';
    public $block   = null;
    public $errors  = [];
    public $page    = null;
    public $layout_asset = '';
    public $visible = true;

    public $menu_id;
    public $display_device = 1;

    /**
     * @param $params
     */
    public function setParams($params){

        $this->menu_id        = isset($params['menu_id']) ? $params['menu_id'] : null;
        $this->display_device = isset($params['display_device']) ? $params['display_device'] : 1;
    }

    /**
     * @return string|void
     * @throws NotFoundHttpException
     */
    public function run()
    {
        if($this->visible){
            return $this->renderContent();
        }
        return null;
    }

    protected function renderContent()
    {
        if (isset($this->block) && ($this->block!=null)) {
            try {
                $params=ZyzHelpers::b64_serialize_decode($this->block['params']);
                $this->setParams($params);

                if(!isset($params['menu_id'])){
                    echo '';
                }
                // get menu from cache
                $menu = \common\widgets\DbMenu::widget([
                    'key'=>$params['menu_id'],
                    'options'=>[
                        'tag'=>'ul',
                        'class' => 'navbar-nav'
                    ]
                ]);
//                echo $this->render(BlockRenderTemplateWidget::setRenderOutput($this), ['menus' => $menu]);
                echo $this->renderFile($this->detectViews(), ['menus' => $menu]);
            } catch (NotFoundHttpException $e) {
                echo '';
            } catch (InvalidConfigException $e) {
                # 12062026 A missing menu must not take the whole page down; log it and render nothing.
                \Yii::warning('Menu block ' . ($this->block['id'] ?? '?') . ': menu "' . ($params['menu_id'] ?? '') . '" not found.', __METHOD__);
                echo '';
            }
        } else {
            echo '';
        }
    }

    /**
     * @return string
     */
    public function detectViews()
    {
//        $slug = q()->get('slug') ? q()->get('slug') : '';
//        return $this->viewPath . '/' . pureText(detectPageSlug($slug)) .'.php';
        return $this->viewPath . '/' . $this->page['layout'] .'.php';
    }

    public function validate()
    {
        if ($this->menu_id == "") {
            $this->errors['menu_id'] = t('site', 'Please select a Menu');
            return false;
        } else {
            return true;
        }
    }

    public function params(){
        return [
            'menu_id'           => t('backend', 'Menu'),
            'display_device'    => t('backend', 'Display Device')
        ];
    }

    /**
     * @return bool
     */
    public function beforeBlockSave(){
        return true;
    }

    /**
     * @return bool
     */
    public function afterBlockSave(){
        return true;
    }


    /**
     * @return array
     */
    public static function findMenu()
    {
        $result = [];
        $menus  = WidgetMenu::find()->select(['key', 'items','title'])->all();
        if ($menus) {
            foreach ($menus as $menu) {
                $result[$menu->key] = $menu->title;
            }
        }
        return $result;
    }
}

?>
