<?php
/**
 * @author quocdaijr
 * @time 17:41, 08/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
namespace template\desktop\ttc\blocks\ttc_featured_news;

use common\components\constants\object\Constant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;
use zyz\s3_inteface\components\S3Helper;


class TtcFeaturedNewsBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_featured_news';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $choice;
    public $items_display;
    public $displayType;
    public $order;

    public function setParams($params){
        $this->choice = !empty($params['choice']) ? $params['choice'] : 'homepage';
        $this->items_display = !empty($params['items_display']) ? $params['items_display'] : 0;
        $this->displayType = !empty($params['displayType']) ? $params['displayType'] : [];
        $this->order = !empty($params['order']) ? $params['order'] : [];
    }

    public function getPages()
    {
        return array($this->page, $this->block);
    }

    public function run()
    {
        $isCDN = !empty(z()->dbHelper->getKeyStorageItem('frontend.render-cdn')) ? z()->dbHelper->getKeyStorageItem('frontend.render-cdn') : 0;
        if ($isCDN == 0) {
            $this->renderContent();
        } else {
            if (!q()->isAjax) {
                if (env('S3_BOOT_TURBO') == 1) {
                    $this->renderContent();
                } else {
                    $this->renderContentS3();
                }
            } else {
                $this->renderContent();
            }
        }
    }

    protected function renderContentS3()
    {
        if (isset($this->block) && ($this->block != null)) {
            $params  = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $basePath = '@template/desktop/ttc/blocks/'.$this->id.'/views/';
            $this->setParams($params);
            try {
                $key=S3Helper::key($this->getPages());
                $content = S3Helper::getObjectContent($key);
                if(empty($content)) {
                    $this->renderContent();
                } else {
                    if ($this->choice == Constants::CHOICE_HOME_PAGE) {
                        $outputRender =   $basePath . 'cdn/' . 'featured';
                    } elseif ($this->choice == Constants::CHOICE_CATEGORY) {
                        $outputRender =   $basePath . 'cdn/' . 'featured';
                    } elseif ($this->choice == Constants::CHOICE_DETAIL) {
                        $outputRender = $basePath . 'cdn/' .'featured_detail';
                    }
                    echo $this->render($outputRender, ['content' => $content]);
                }
            } catch (\Exception $ex) {
                \Yii::error($ex->getMessage());
                $this->renderContent ();
            }
        } else {
            echo '';
        }

        if ($this->choice == Constants::CHOICE_HOME_PAGE || $this->choice == Constants::CHOICE_CATEGORY){
            $cat = env('ANALYSIS_CALLPAGE');
            $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
            $obj = $cat . $id;
            echo echoImageTracker($cat, $obj);
        }
    }

    protected function renderContent(){
        if (isset($this->block) && ($this->block != null)) {
            $params  = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $basePath = '@template/desktop/ttc/blocks/'.$this->id.'/views/';
            $this->setParams($params);
            $list = [];
            $ext_object = [];
            if ($this->choice == Constants::CHOICE_HOME_PAGE) {
                /* FACEBOOK OPEN GRAPH */
                $view = $this->getView();
                TtcHelpers::initFbHeaderHome($view, $this->page['title'], $this->page['description']);
                $order_1 = !empty($this->order[1]) ? $this->order[1] : 1;
                $order_2 = !empty($this->order[2]) ? $this->order[2] : 1;
                $order_3 = !empty($this->order[3]) ? $this->order[3] : 5;
                $number = $order_1 +$order_2+$order_3;
                $data = TtcHelpers::getListByVeldette($this->page['page_id'], TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $number, []);
                if(!empty($data)) {
                    $list_1 = array_slice($data, 0, $order_1);
                    $list_2 = array_slice($data, $order_1, $order_2);
                    $list_3 = array_slice($data, $order_2 + $order_1, $order_3);
                }
//                }else {
//                    $list_1 = z()->dbHelper->getListByPrior(Constant::DISPLAY_ORDER_LEVEL_1, $order_1, 1, array(-1, time()), [], 'article', getenv('TTC_APP_ID'));
//                    if (empty($list_1)) {
//                        $list_1 = z()->dbHelper->getListByTerm(-1, -1, $order_1, 1, [-1, time()], [], getenv('TTC_APP_ID'));
//                    }
//                    $list_2 = z()->dbHelper->getListByPrior(Constant::DISPLAY_ORDER_LEVEL_2, $order_2, 1, [-1, time()], [], 'article', getenv('TTC_APP_ID'));
//                    $ext_object['object'][] = isset($list_1[0]['id']) ? $list_1[0]['id'] : '';
//                    if (empty($list_2)) {
//                        $list_2 = z()->dbHelper->getListByTerm(-1, -1, $order_2, 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
//                    }
//                    $list_3 = z()->dbHelper->getListByPrior(Constant::DISPLAY_ORDER_LEVEL_3, $order_3, 1, [-1, time()], [], 'article', getenv('TTC_APP_ID'));
//                    $ext_object['object'][] = isset($list_2[0]['id']) ? $list_2[0]['id'] : '';
//                    if (empty($list_3)) {
//                        $list_3 = z()->dbHelper->getListByTerm(-1, -1, $order_3, 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
//                    }
//                }
                $list = [
                    Constants::LIST_ORDER_1 => !empty($list_1) ? $list_1 : array(),
                    Constants::LIST_ORDER_3 => !empty($list_3) ? $list_3 : array(),
                    Constants::LIST_ORDER_2 =>!empty($list_2) ? $list_2 : array(),
                ];
                $outputRender =   $basePath . 'featured';
            } elseif ($this->choice == Constants::CHOICE_CATEGORY){
                if (q()->get('tslug')){
                    $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                } else {
                    $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                }
                $term = z()->dbHelper->getTermBySlug($slug);
                if ($term) {
                    $order_1 = !empty($this->order[1]) ? $this->order[1] : 1;
                    $order_2 = !empty($this->order[2]) ? $this->order[2] : 1;
                    $order_3 = !empty($this->order[3]) ? $this->order[3] : 5;
                    $number = $order_1 +$order_2+$order_3;
//                    $list_1 = z()->dbHelper->getListByTerm($term['id'], Constant::TERM_ORDER_PRIMARY, $order_1, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
//                    if (empty($list_1)) {
//                        $list_1 = z()->dbHelper->getListByTerm($term['id'], -1, $order_1, 1, [-1, time()], [], getenv('TTC_APP_ID'));
//                    }
//                    $list_2 = z()->dbHelper->getListByTerm($term['id'], Constant::TERM_ORDER_PRIMARY_2, $order_2, 1, [-1, time()], [], getenv('TTC_APP_ID'));
//                    $ext_object['object'][] = isset($list_1[0]['id']) ? $list_1[0]['id'] : '';
//                    if (empty($list_2)) {
//                        $list_2 = z()->dbHelper->getListByTerm($term['id'], -1, $order_2, 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
//                    }
//                    $list_3 = z()->dbHelper->getListByTerm($term['id'], Constant::TERM_ORDER_PRIMARY_3, $order_3, 1, [-1, time()], [], getenv('TTC_APP_ID'));
//                    $ext_object['object'][] = isset($list_2[0]['id']) ? $list_2[0]['id'] : '';
//                    if (empty($list_3)) {
//                        $list_3 = z()->dbHelper->getListByTerm($term['id'], -1, $order_3, 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
//                    }
                    $data = TtcHelpers::getListByVeldette($this->page['page_id'], TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $number, []);
                    if(!empty($data)) {
                        $list_1 = array_slice($data, 0, $order_1);
                        $list_2 = array_slice($data, $order_1, $order_2);
                        $list_3 = array_slice($data, $order_2 + $order_1, $order_3);
                    }
                }
                $list = [
                    Constants::LIST_ORDER_1 => !empty($list_1) ? $list_1 : array(),
                    Constants::LIST_ORDER_3 => !empty($list_3) ? $list_3 : array(),
                    Constants::LIST_ORDER_2 =>!empty($list_2) ? $list_2 : array(),
                ];
                
                $outputRender =   $basePath . 'featured';
            } elseif ($this->choice == Constants::CHOICE_DETAIL){
                $order_1 = !empty($this->order[1]) ? $this->order[1] : 1;
                $order_2 = !empty($this->order[2]) ? $this->order[2] : 5;

                $list_1 = z()->dbHelper->getListByPrior(Constant::DISPLAY_ORDER_LEVEL_1, $order_1, 1, array(-1, time()), [], 'article', getenv('TTC_APP_ID'));
                if (empty($list_1)) {
                    $list_1 = z()->dbHelper->getListByTerm(-1, -1, $order_1, 1, [-1, time()], [], getenv('TTC_APP_ID'));
                }
                $list_2 = z()->dbHelper->getListByPrior(Constant::DISPLAY_ORDER_LEVEL_2, $order_2, 1, array(-1, time()), [], 'article', getenv('TTC_APP_ID'));
                if (empty($list_2)) {
                    $ext_object['object'][] = isset($list_1[0]['id']) ? $list_1[0]['id'] : '';
                    $list_2 = z()->dbHelper->getListByTerm(-1, -1, $order_2, 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                }
                $list = [
                    Constants::LIST_ORDER_1 => !empty($list_1) ? $list_1 : array(),
                    Constants::LIST_ORDER_2 =>!empty($list_2) ? $list_2 : array(),
                ];
                $outputRender = $basePath.'featured_detail';
            }
            if (is_array($list) && count($list) > 0) {
                foreach($list as $key => $val){
                    if(isset($val['object_url'])){
                        $list[$key]['object_url']  = str_replace('tuoitre.vntin' , 'tuoitre.vn/tin' , $val['object_url']);
                    }
                }
                echo $this->render($outputRender, ['list' => $list]);
            } else {
                echo '';
            }
        } else {
            echo '';
        }

        if ($this->choice == Constants::CHOICE_HOME_PAGE || $this->choice == Constants::CHOICE_CATEGORY){
            $cat = env('ANALYSIS_CALLPAGE');
            $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
            $obj = $cat . $id; 
            echo echoImageTracker($cat, $obj);
        }
    }

    public function validate()
    {
        return true;
    }

    public function params()
    {
        return [
            'choice' => 'Choice',
            'items_display' => 'Item Display',
            'order'       => 'Order',
            'displayType' => 'Display Type',
        ];
    }

    public function beforeBlockSave()
    {
        return true;
    }

    public function afterBlockSave()
    {
        return true;
    }
}