<?php

namespace template\widgets;

use common\components\arrangement\ArrangementPreview;
use Exception;
use template\components\TemplateHelpers;
use yii\base\Widget;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * Class BlockRenderTemplateWidget
 * @package template\widgets
 * @version 2.0
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class BlockRenderTemplateWidget extends Widget
{
    public $visible = true;
    public $page = null;
    private static $_page ;
    public $region = '0';
    public $layout_asset = '';
    public $data = null;

    static $defaultExtension = 'php';

    public function init()
    {
    }

    /**
     * @return string|void
     * @throws Exception
     */
    public function run()
    {
        if ($this->visible) {
        	static::$_page = $this->page;
            $this->renderContent();
        }
    }

    /**
     * @throws Exception
     */
    protected function renderContent()
    {
        if (isset($this->page)) {
            $blocks = array();
            // check if connection to cache, not use db now
            if (z()->has('dbHelper') && z()->dbHelper->isConnected()) {
                $blocks = z()->dbHelper->getBlocksByPageRegion($this->page['id'], $this->region);
            }
            if ($blocks !== false) {
                $this->workWithBlocks($blocks);
            } else {
                echo '';
            }

        }
    }

    /**
     * @param $blocks
     * @throws Exception
     */
    public function workWithBlocks($blocks, $layout= '')
    {
    	$device = detectDevice();
        foreach ($blocks as $block_id) {
//            $block = z()->dbHelper->getBlockById($block_id);
            $block = $block_id;
            if (count($block) > 0) {
                $start = microtime(true);
                $this->blockRender($block ,$device, $layout);
                $end = microtime(true) - $start;
                Yii::debug('[workWithBlocks] Record time : '. $end , '---debug---');
            }
        }
    }


    /**
     * @param $block
	 * @param $device
     * @throws Exception
     */
    public function blockRender($block , $device = 'pc', $layout ='')
    {
        if (file_exists(Yii::getAlias('@common/blocks/' . $block['type']) . DIRECTORY_SEPARATOR . 'info.ini')) {
            $block_ini = parse_ini_file(Yii::getAlias('@common/blocks/' . $block['type']) . DIRECTORY_SEPARATOR . 'info.ini');
            $block_class = "\common\blocks\\" . $block['type'] . "\\" . $block_ini['class'];
        } else {
            $this->page['layout'] = !empty($this->page['layout']) ?  $this->page['layout'] : $layout;
            $block_detail = TemplateHelpers::getDetailBlockById($block['type'],$this->page['layout'],$device);
            $block_class = $block_detail['class_block'];
//            $list_path = scanFolder('template', 'info.ini');
//            if(!empty($list_path)) {
//                foreach ($list_path as $item) {
//                    if ($item[0]['id'] === $block['type']) {
//                        $path = str_replace('/', '\\', $item[1][1]);
//                        $block_class = '\\template\\' . $path . '\\' . $item[0]['class'];
//                    }
//                }
//            } else{
//                throw new NotFoundHttpException(t('frontend', 'Oops! Block not found!'));
//            }
        }
        /** @var $block_class Widget */
        if(class_exists($block_class)){
            $output = $block_class::widget([
                'block' => $block,
                'page' => $this->page,
                'layout_asset' => $this->layout_asset
            ]);
        } else {
            $output = '';
        }
        # 12082026 Only inside the signed "Xếp trang" preview.
        if (ArrangementPreview::isActive()) {
            ArrangementPreview::registerReporter(Yii::$app->view);
            $output = ArrangementPreview::wrap((int)($block['id'] ?? 0), (string)$output);
        }
        echo $output;
    }

    /**
     * @param $obj
     * @param string $customview
     * @return string
     */
    public static function setRenderOutput($obj, $customview = '')
    {
        // We will render the layout based on the
        // layout
        $block_path = '';
        $name = (strpos($obj->id, '.') === false) ? $obj->id : substr($obj->id, strrpos($obj->id, '.') + 1);

        if (is_dir(Yii::getAlias('@template'))){
            $block_detail = TemplateHelpers::getDetailBlockById($obj->id,self::$_page['layout'],detectDevice());
            $block_path = $block_detail['path_block'];
        } else {
            throw new NotFoundHttpException(t('frontend', 'Oops! Block not found!'));
        }

        $render = $block_path . '/' . $name . '_block_output';

        if ($customview != '') {
            $render = $block_path . '/views/' . $customview . '_block_output';
        }

        return $render;
    }
}