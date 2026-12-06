<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_category;

use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;

class TtcCategory extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_category';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number ;
    public $choice;
    public $term;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : 8;
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
        $this->term= isset($params['term']) ? $params['term'] : '';
    }
    public function getPages()
    {
        return array($this->page, $this->block);
    }
    public function run()
    {
        $this->renderContent();
    }
    /**
     * @throws HttpException
     */
    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)) {
            //Start working with tt_content_detail here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $basePath = '@template/desktop/ttcv2/blocks/' . $this->id . '/views/';
            $page_id= !empty($this->page) ? TtcHelpers::getPageid($this->page) : 0;
            $list = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);
            if (q()->get('tslug')) {
                $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
            } else {
                $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
            }
            $slug = str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
            $slugCat = str_replace(TtcConstants::TTC_END_SLUG, '', $slug);
            $term = z()->dbHelper->getTermBySlug($slugCat);
            switch ($this->choice) {
                case Constants::CATE_TOP_FEATURE :
                    if(!empty($list) && !empty($term)){
                        #list 8 get 5 [3,4,5,6,7]
                        $list1= array_slice($list,3);
                        #list 8 get 3 [0,1,2]
                        $list2 = array_slice($list, 0, 3);
                        $outputRender = $basePath .Constants::CATE_TOP_FEATURE;
                        echo $this->render($outputRender,['term'=>$term['id'],'list1' => $list1,'list2'=>$list2]);
                    }
                    $cat = env('ANALYSIS_CALLPAGE');
                    $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
                    $obj = $cat . $id;
                    echo echoImageTracker($cat, $obj);
                    break;
                case Constants::_DEFAULT :
                    $this->renderListCate($term,$basePath,Constants::_DEFAULT, $page_id);
                    break;
                case Constants::_BIEMHOA :
                    $this->renderListCate($term,$basePath,Constants::_BIEMHOA, $page_id);
                    break;
                case Constants::_COMIC :
                    $this->renderListCate($term,$basePath,Constants::_COMIC, $page_id);
                    break;
                case Constants::_LIST_CHARACTER :
                    if(!empty($term)){
                    $bylike = 1;
                    $list = TtcHelpers::getListChar($bylike, 1, $this->number, [], getenv('TTC_APP_ID'));
                    $outputRender = $basePath . Constants::_LIST_CHARACTER;
                    echo $this->render($outputRender, ['data' => $list, 'term' => $term['id']]);
                    }
                    break;
                case Constants::_LEFT_AD :
                        $outputRender = $basePath . Constants::_LEFT_AD;
                        echo $this->render($outputRender);
                    break;
                default:
                    break;
            }
        } else {
            echo "";
        }
    }
    public function validate()
    {
        return true;
    }

    public function renderListCate($term,$basePath,$view, $page_id = 0) {
        $list_top = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, 8, []);
        $exclude = array();
        if (!empty($list_top) && is_array($list_top)) {
            foreach($list_top as $val){
                $exclude[] = $val['id'];
            }
        }
        if(!empty($term)) {
            $page = q()->get('page_number', 1);
            $hasNextPage = true;
            $outputRender = $basePath .$view;
            $data = z()->searchHelper->getListByTerm($term['id'],0,$this->number,$page,[],$exclude,false,getenv('TTC_APP_ID'));
//            $data=[];
            if (!empty($data['data'])) {
                foreach ($data['data'] as $key => $value) {
                    $list[] = z()->dbHelper->getObjectDetailById($value['id']);
                }
            } else {
                $list = z()->dbHelper->getListByTerm($term['id'], -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
            }
            $size = count($list);
            if ($size === 0) {
                $hasNextPage = false;
            }
            if (q()->get('ajax') && $page > 1) {
                return z()->controller->asJson([
                    'data' => z()->controller->renderPartial($basePath . '_item_'.$view, [
                        'list' => $list,
                    ]),
                    'page_number' => $page,
                    'hasNextPage' => $hasNextPage
                ]);
            }
            echo $this->render($outputRender, ['data' => $list,'term'=>$term['id'], 'hasNextPage' => $hasNextPage]);
        }
    }
    public function params()
    {
        return [
            'number'=>'Number',
            'choice'=>'Chọn Block',
            'term'=>'Chọn Term',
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