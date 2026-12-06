<?php

namespace common\components\frontend;

use lib\single\ZyzHelpers;
use template\components\TemplateHelpers;
use yii;
use yii\base\Module;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * FrontendController 
 * Receive and handle all request from client to server
 * 
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package common\components\frontend
 * @version 2.0
 */
class FrontendController extends Controller
{

    const ZYZ_AJAX_BLOCK_SEPARATOR = '---';

    public $description;

    public $keywords;

    public $change_title = false;

    public $pageTitle;

    public $data = [];

    public $assets = [];
    /**
     * @var mixed|string
     */
    public $breadcrumbs;

    /**
     * FrontendController constructor.
     * @param string $id
     * @param Module $module
     * @param array $config
     */
    public function __construct(string $id, Module $module, array $config = [])
    {
        parent::__construct($id, $module, $config);
    }


    /**
     * @param string $slug
     * @return mixed
     * @throws yii\web\HttpException
     */
    public function renderPageSlug(string $slug): string
    {
        // If there is Post Request require Page Params, Return It
        $key_get = env('APP_PAGE_SECRET');
        if (null !== q()->post($key_get) && q()->post('ajax') === env('APP_SECRET')) {
            self::getPageParams($slug);
        }

        // We need to check if this is a Ajax Post
        if (null !== q()->get('ajax') && strpos(q()->get('ajax'), self::ZYZ_AJAX_BLOCK_SEPARATOR) !== false) {
            return self::processAjax($this, $slug);
        } else {
            // We will Process To Render Page
            return self::processPage($this, $slug, q()->get(), false, true);
        }
    }

    // Function to build a Page

    /**
     * @param $controller
     * @param $slug
     * @param $opts
     * @param bool $force_cache
     * @param bool $render
     * @return mixed
     * @throws yii\web\HttpException
     */
    public static function processPage($controller, $slug, $opts, $force_cache = false, $render = true)
    {
        $slug_pc = $slug;
        $dv = detectDevice();
        if ($dv !== 'pc')
            $slug .= '-'.$dv;
        $page = z()->dbHelper->getPageBySlug($slug);
        if (null === $page) {
            $page = z()->dbHelper->getPageBySlug($slug_pc);
            $dv = 'pc';
        }
        if ($page) {
            $value = self::buildRawPage($controller, $page , $dv);
            $uri = !empty($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
            if($render)
                return $value;
        } else {
            throw new yii\web\HttpException('404', t('backend', 'Oops! Page not found!'));
        }
    }

    // Build a Raw Page


    /**
     * @param $obj
     * @param $page
     * @param $device
     * @return mixed
     * @throws NotFoundHttpException
     */
    public static function buildRawPage($obj, $page ,$device  ='pc')
    {
        /** @var FrontendController $obj */

        $excepted_layouts =['ttn', 'ttnews', 'ttnews-mobile', 'ttnews-api', 'tto_new'];
        if (in_array($page['layout'], $excepted_layouts) === false){
            if (is_dir(Yii::getAlias('@template'))){
                $layout_detail = TemplateHelpers::getDetailLayoutById($page['layout'],$device);
                $layout = $layout_detail['path_layout'] . '/' . $page['display_type'];
            } else {
                throw new NotFoundHttpException(t('frontend', 'Oops! Layout not found!'));
            }
        }else {
            $layout = '@common/layouts/' . $page['layout'] . '/' . $page['display_type'];
        }
        $obj->layout = $layout;
        $obj->pageTitle = $page['title'];
        $obj->description = $page['description'];
        $obj->keywords = $page['keywords'];
        $obj->breadcrumbs = $page['breadcrumbs'] ?? '';

        return $obj->renderPage($layout, array('page' => $page), true);
    }

    public static function getPageParams(string $slug)
    {
        $res = [
            'slug' => $slug,
            'get'  => q()->get()
        ];
        echo Json::encode($res);
    }

    /**
     * @param $controller
     * @param $slug
     * @return string
     * @throws yii\web\HttpException
     */
    public static function processAjax($controller, $slug): string
    {
        $page = z()->dbHelper->getPageBySlug(strtolower($slug));
        if(!$page)
            throw new yii\web\HttpException('404', t('frontend', 'Xss attack') . ip());

        $ajax = explode(self::ZYZ_AJAX_BLOCK_SEPARATOR, fn_clean_input(plainText(q()->get('ajax'))));
        $block_id = $ajax[0];
        $id = $ajax[1];

        if (strpos($slug, 'ttn') === false && strpos($slug, 'tto') === false) {
            if (is_dir(Yii::getAlias('@template'))){
                $block_detail = \template\components\TemplateHelpers::getDetailBlockById($id, $page['layout']);
                $path_block = $block_detail['path_block'];
                $class = $block_detail['class_block'];
                $layout_detail = \template\components\TemplateHelpers::getDetailLayoutById($page['layout']);
                $path_layout = str_replace('/layouts', '', $layout_detail['path_layout']);
            } else {
                throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
            }
        } else {
            $path_block = '@common/blocks/' . $id;
            $path_layout = '@common/layouts/' . $page['layout'];
            $block_ini = parse_ini_file(Yii::getAlias('@common/blocks/' . $id) . DIRECTORY_SEPARATOR . 'info.ini');
            $class = '\common\blocks\\' . $id . '\\' . $block_ini['class'];
        }
        if (!is_dir(Yii::getAlias($path_block))) {
            echo "Are you kidding me :V";
            die(1);
        }
        $layout_asset = ZyzHelpers::publishAsset(Yii::getAlias($path_layout . '/assets'));
        // Get the Block
        $block = z()->dbHelper->getBlockById($block_id);
        if ($block !== false) {
            echo $class::widget(['block' => $block, 'page' => $page, 'layout_asset' => $layout_asset]);
        } else {
            return '';
        }
    }


    /**
     * @param $view
     * @param null $data
     * @param bool $return
     * @return mixed
     */
    public function renderPage($view, $data = null, $return = false)
    {
        /**
         * @var $redis yii\redis\Connection
         * */
        if (($layoutFile=$this->findLayoutFile($this->getView()))!==false) {
            $output = $this->getView()->renderFile($layoutFile, ['page' => $data['page']], $this);
        }
        if ($data['page']['display_type'] !== 'empty') {
            $this->afterAction($view, $output);
        }
        if ($return) {
            return $output;
        } else {
            echo $output;
        }
    }
}