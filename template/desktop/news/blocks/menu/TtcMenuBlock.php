<?php

namespace template\desktop\news\blocks\menu;

use common\components\constants\pageblock\PageConstant;
use lib\single\ZyzHelpers;
use common\models\menu\Menu;
use template\widgets\BlockRenderTemplateWidget;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;

/**
 * Class MenuBlock
 * @package template\desktop\news\blocks\menu
 * @version 1.0
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class MenuBlock extends \yii\base\Widget
{
    // Do not delete these attr block, page and errors
    public $id      = 'menu';
    public $block   = null;
    public $errors  = [];
    public $page    = null;
    public $layout_asset = '';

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
     * @return array
     */
    public function getPages()
    {
        return [$this->page, $this->block];
    }

    protected function renderContentS3()
    {
        if (isset($this->block) && ($this->block != null)) {
            //Start working with tto_utils here
            $params = \lib\single\ZyzHelpers::b64_serialize_decode($this->block['params']);
            $results = null;
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/cdn/';
            $this->setParams($params);
            try{
                $key=S3Helper::key($this->getPages());
                $content = S3Helper::getObjectContent($key);
                if(empty($content)) {
                    $this->renderContent();
                } else {
                $outputRender =  $basePath.'menublock';
                echo $this->render($outputRender, ['content' => $content]);
                }
            } catch (\Exception $ex) {
                \Yii::error($ex->getMessage());
                $this->renderContent ();
            }
        } else {
            echo '';
        }
    }

    /**
     * @return string|void
     * @throws NotFoundHttpException
     */
    public function run()
    {
        $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
        $this->setParams($params);

        switch ($this->display_device) {
            case 1:
//                 layout desktop
                $isCDN = !empty(z()->dbHelper->getKeyStorageItem('frontend.render-cdn')) ? z()->dbHelper->getKeyStorageItem('frontend.render-cdn') : 0;
                if ($isCDN == 0) {
                    $this->renderContent();
                } else {
                    if (env('S3_BOOT_TURBO') == 1) {
                            $this->renderContent();
                    } else {
                            $this->renderContentS3();
                    }
                }
                break;
            default:
                $isCDN = !empty(z()->dbHelper->getKeyStorageItem('frontend.render-cdn')) ? z()->dbHelper->getKeyStorageItem('frontend.render-cdn') : 0;
                if ($isCDN == 0) {
                    $this->renderContent();
                } else {
                    if (env('S3_BOOT_TURBO') == 1) {
                        $this->renderContent();
                    } else {
                        $this->renderContentS3();
                    }
                }
                break;
        }
    }

    /**
     * @throws NotFoundHttpException
     */
    protected function renderContent()
    {

        $menu = $this->detectMenu();

        if ($menu) {
            echo $this->render(BlockRenderTemplateWidget::setRenderOutput($this), ['menus' => $menu]);
        } else {
            echo '';
        }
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
            'menu_id'           => t('site', 'Menu'),
            'display_device'    => t('site', 'Display Device')
        ];
    }

    public function beforeBlockSave(){
        return true;
    }

    public function afterBlockSave(){
        return true;
    }

    public function detectMenu()
    {
        if (isset($this->block) && ($this->block != null)) {
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);

            // get menu from cache
            $menu = z()->dbHelper->getMenuById($this->menu_id);
            if ($menu) {
                foreach ($menu as $k => $v) {
                    $temp[$v['id']] = $v;
                    unset($menu[$k]);
                }
            }
            $menu = !empty($temp) ? $temp : array();
            ksort($menu);
            // addition items
            foreach ($menu as $k => $v) {
                if (!empty($v['child_menu'])) {
                    array_unshift($v['child_menu'], ['name' => $v['name'], 'link' => $v['link']]);
                    $menu[$k]['child_menu'] = $v['child_menu'];
                }
            }

            // detect ONLY with some special page like TTCT or TTC
            // can remove it if TTCT and TTC run on subdomain
            // currently, 2 site run on subfolder:
            //      tuoitre.vn/tin/tuoi-tre-cuoi-tuan and tuoitre.vn/tin/tuoi-tre-cuoi
            $slug = !empty(q()->get('slug')) ? trim(q()->get('slug')) : '';
            $objectId = !empty(q()->get('id')) ? (int)(q()->get('id')) : 0;
            if ($objectId !== 0) {
                $detail = ZyzHelpers::getContentForDetail($objectId, 'detail');
                if (!empty($detail['object_terms'])) {
                    // if exist term_primary value
                    if (!empty($detail['term_primary'])) {
                        foreach ($detail['object_terms'] as $temp_term) {
                            if ($temp_term['id'] == $detail['term_primary']) {
                                $term = $temp_term;
                                break;
                            }
                        }
                    } elseif (!empty($detail['object_terms'][0])) {
                        $term = $detail['object_terms'][0];
                    }

                    if (!empty($term['id'])) {
                        // get term information
                        $term = z()->dbHelper->getTermById($term['id']);

                        // get parent if parent is not equals to 0 (Root site) or 53 (Trang Chinh)
                        while (!empty($term['parent']) && $term['parent'] !== '53') {
                            $term = z()->dbHelper->getTermBySlug($term['parent']);
                        }

                        if (!empty($term)) {
                            $slug = $term['slug'];
                            if (strpos($slug, 'tuoi-tre-cuoi-tuan') === 0) {
                                $tempMenu = z()->dbHelper->getMenuById(2);
                            } else if (strpos($slug, 'tuoi-tre-cuoi') === 0) {
                                $tempMenu = z()->dbHelper->getMenuById(3);
                            } else {
                                $tempMenu = [];
                            }

                            if (!empty($tempMenu)) {
                                if (!empty($tempMenu[0]['child_menu'])) {
                                    $menu[0]['child_menu'] = $tempMenu[0]['child_menu'];
                                }
                                array_unshift($menu[0]['child_menu'], ['name' => $term['name'], 'link' => SITE_PATH . PageConstant::PAGE_PREFIX . "/" . $term['slug']]);
                            }
                        }
                    }
                }

                // detect with category page like TTCT or TTC or Giao luu truc tuyen
                // all these pages must have term with same slug (slug on url and term slug)
            } elseif ($slug != '') {

                if (strpos($slug, 'tuoi-tre-cuoi-tuan') === 0) {
                    $tempMenu = z()->dbHelper->getMenuById(2);
                } else if (strpos($slug, 'tuoi-tre-cuoi') === 0) {
                    $tempMenu = z()->dbHelper->getMenuById(3);
                } else if ($slug == 'chu-de') {
                    $menu[0]['child_menu'][] = [
                        'name' => 'Chủ đề',
                        'link' => 'javascript;;'
                    ];
                } else if ($slug == 'rss') {
                    $menu[0]['child_menu'][] = [
                        'name' => 'RSS',
                        'link' => 'javascript;;'
                    ];
                } else if ($slug == 'goc-anh') {
                    $menu[0]['child_menu'][] = [
                        'name' => 'Góc Ảnh',
                        'link' => 'javascript;;'
                    ];
                } else {
                    $tempMenu = []; // run with other page like: giao luu truc tuyen
                }

                // Get term information
                $term = z()->dbHelper->getTermBySlug(detectTermSlug($slug));

                // get parent if parent is not equals to 0 (Root site) or 53 (Trang Chinh)
                while (!empty($term['parent']) && $term['parent'] !== '53') {
                    $term = z()->dbHelper->getTermBySlug($term['parent']);
                }

                if (!empty($term) && !empty($menu[0])) {
                    if (!empty($tempMenu[0]['child_menu'])) {
                        $menu[0]['child_menu'] = $tempMenu[0]['child_menu'];
                    }
                    array_unshift($menu[0]['child_menu'], ['name' => $term['name'], 'link' => getenv('FRONT_SITE_PATH') . PageConstant::PAGE_PREFIX_VI . "/" . $term['slug']]);
                }
            }
        } else {
            $menu = false;
        }

        return $menu;
    }

    public static function findMenu()
    {
        $result = [];
        $menus  = Menu::find()->select(['id', 'name'])->all();
        if ($menus) {
            foreach ($menus as $menu) {
                $result[$menu->id] = $menu->name;
            }
        }
        return $result;
    }
}

?>
