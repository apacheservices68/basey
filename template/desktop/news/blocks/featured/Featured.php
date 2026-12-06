<?php
namespace template\desktop\news\blocks\featured;

use common\components\data\ConstantDefine;
use Exception;
use lib\single\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use template\desktop\news\models\DataForm;
use yii\base\DynamicModel;
use yii\base\Widget;
use yii\validators\EachValidator;


/**
 * Class Featured
 * @version 1.0
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @package template\desktop\news\blocks\featured
 */
class Featured extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='featured';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';
    public $visible = true;
    public $viewFile = null;

    public $dataSource; // auto or handle with rice
    public $items;

    public function setParams($params){
        $this->dataSource = isset($params['dataSource']) ? $params['dataSource'] : 0;
        $this->items = isset($params['items']) ? $params['items'] : null;
        $this->viewFile = isset($params['viewFile']) ? $params['viewFile'] : null;
    }

    public function getPages()
    {
        return array($this->page, $this->block);
    }

    /**
     * @return string|void|null
     * @throws Exception
     */
    public function run()
    {
        if($this->visible){
            return $this->renderContent();
        }
        return null;
    }

    /**
     *
     * @throws Exception
     */
    protected function renderContent()
    {
        if (isset($this->block) && ($this->block != null)) {
            $params  = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $list  = null;
            // Đối với layout news thì mục featured này nếu set latest mặc định veldet 1 sẽ lấy tin carousels
            if($this->page['layout'] === 'news'){
                $list = $this->handleNewsLayout();
            }
            // echo $this->render(BlockRenderTemplateWidget::setRenderOutput($this), ['menus' => $menu]);
//            if($this->detectViews() == '/var/www/html/me/z/template/desktop/news/blocks/featured/views/news_multi_blocks.php'){
//                $text  = $this->renderFile($this->detectViews(), ['items' => $this->items,'data' => $list,'layout_asset' => $this->layout_asset]);
//                echo htmlentities($text );
//                die;
//            }
            echo $this->renderFile($this->detectViews(), ['items' => $this->items,'data' => $list,'layout_asset' => $this->layout_asset]);
        } else {
            echo '';
        }
    }

    /**
     * Get list data from News layout
     *
     * @return mixed
     * @throws Exception
     */
    public function handleNewsLayout()
    {
        $result = null;
        if((int)$this->dataSource === Constants::DATA_SOURCE_AUTO){
            // Get slide
            $index=  0;
            $sliderContent = \common\widgets\DbCarousel::widget([
                'key' => $this->page['layout'],
                'assetManager' => z()->getAssetManager(),
                'options' => [
                    'class' => 'slide', // enables slide effect
                ],
            ]);
            $result[$index] = (string)$sliderContent;
            $carousel = getCarousel($this->page['layout']);
            foreach($carousel as $k => $v){
                preg_match_all('/(\w+=")([^"*]*)(")/', $v['content'], $output_array);
                $carousel[$k]['image_url'] = $output_array[2][3];
                $carousel[$k]['url'] = $output_array[2][0];
            }
            $result['carousel'] = $carousel;

            foreach($this->items as $item){
                $index+=1;
                $key = null;
                $flagSingleKey = false;
                // Khi nao co chuc nang set tin noi bat thi sua tai day
                #tin_noi_bat
                if((int)$item['prior'] === Constants::PRIOR_DEFAULT && $item['term'] == '-1'){
                    $key = ConstantDefine::run('latest', null, ['app' => env('APP_ID_DEFAULT')]);
                }elseif((int)$item['prior'] === Constants::PRIOR_DEFAULT && $item['term'] != '-1'){
                    $key = ConstantDefine::run('attribute', 'term', ['id' => $item['term'], 'prior' => $item['prior']]);
                }elseif((int)$item['prior'] > ConstantDefine::PRIOR_DEFAULT && $item['term'] <= 0){
                    $key = ConstantDefine::run('attribute', 'prior', ['id' => (int)$item['prior']]);
                }else{
                    $key = ConstantDefine::run('attribute', 'term', ['id' => $item['term'], 'prior' => $item['prior']]);
                }
                if((int)$item['prior'] === Constants::PRIOR_MSV){
                    $flagSingleKey = true;
                    $key = ConstantDefine::run('mostview', 'prior', ['id' => 0]);
                }
                $keys[] = $key;
                $result[$index] = $flagSingleKey ? getListBySingleKey($key, 9) : getListByKey($key, '+inf','-inf',1,$item['number'], null);
            }
        }
//        if($this->block['id'] == 10){
//            var_dump($keys);die;
//        }
        return $result;
    }

    /**
     * @return string
     */
    public function detectViews()
    {
        return ($this->viewFile == null || $this->viewFile == '-1') ? $this->viewPath . '/' . $this->page['layout'] .'.php' : $this->viewPath . '/' . $this->viewFile;
    }

    /**
     * Custom validators
     */
    public function validate()
    {
        $flag = true;
        $postData = [
            'prior' => q()->post('prior'),
            'type' => q()->post('type'),
            'number' => q()->post('number'),
            'term' => q()->post('term'),
        ];
        $this->_setItems();
        foreach ($postData as $key => $data)
        {
            foreach($data as $data_key => $d)
            {
                foreach($d as $k => $v)
                {
                    if($v === '')
                    {
                        $flag = false;
                        $this->errors[$key.'['.$data_key.']'.'['.$k.']'] = ucfirst($key) .'['.$data_key.']'.'['.$k.']'. ' is required';
                    }
                }
            }
        }
        return $flag;
    }

    public function params()
    {
        return [
            'dataSource' => t('template','Data Source'),
            'items' => t('template','Items'),
            'viewFile' => t('template','View Files'),
        ];
    }

    /**
     *
     */
    public function beforeBlockSave()
    {
        $this->_setItems();
        return true;
    }


    private function _setItems()
    {
        if(\Yii::$app->request->isPost){
            $postData = [
                'prior' => q()->post('prior'),
                'type' => q()->post('type'),
                'number' => q()->post('number'),
                'term' => q()->post('term'),
            ];
            foreach($postData['prior'] as $rank => $item){
                $this->items[$rank] = [
                    'prior' => $item[0],
                    'type' => $postData['type'][$rank][0],
                    'number' => $postData['number'][$rank][0],
                    'term' => $postData['term'][$rank][0],
                ];
            }
        }
    }

    /**
     * @return bool
     */
    public function afterBlockSave()
    {
        return true;
    }
}