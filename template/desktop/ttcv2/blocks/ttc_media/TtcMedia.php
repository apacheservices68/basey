<?php
/**
 * @author : Qhoi
 * @time ../11/2019
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_media;

use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;

class TtcMedia extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_media';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number = 5;
    public $choice;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : '';
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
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
            switch ($this->choice) {
                case Constants::FEATURE_VIDEO :
                    $page_id= TtcHelpers::getPageid($this->page);
                    $list = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);
                   if(!empty($list)){
                       $main = array_slice($list, 0, 1);
                       $list2 = array_slice($list, 1);
                       $content = !empty($main[0]) ? TemplateHelpers::getContentVideo($main[0]) : '';
                       $outputRender = $basePath .Constants::FEATURE_VIDEO;
                       echo $this->render($outputRender,[
                           'main'=>!empty($main[0]) ? $main[0] : '',
                           'data'=>$list2,'media'=>$content]);
                   }
                    $cat = env('ANALYSIS_CALLPAGE');
                    $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
                    $obj = $cat . $id;
                    echo echoImageTracker($cat, $obj);
                break;
                case Constants::NEWEST_VIDEO :
                       $outputRender = $basePath .Constants::NEWEST_VIDEO;
                       $list_new = z()->dbHelper->getListByTerm(-1, -1, 40, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                       $list =[];
                       foreach ($list_new as $key => $val){
                           $result = preg_replace('/\/(.*)/m', '', $val['object_slug']);
                           if($result != 'video'){
                               array_push($list,$val);
                               $sum = count($list);
                               if($sum==5){
                                   break;
                               }
                           }
                       }
                       echo $this->render($outputRender,['data'=>$list]);
                    break;
                case Constants::LIST_VIDEO :
                        $term_detail = z()->dbHelper->getTermById(getenv('TTC_TERM_VIDEO'));
                        if (!empty($term_detail['children'])){
                            foreach ($term_detail['children'] as $k => $v) {
                                $arrName = explode('|', $v['name']);
                                $term_detail['children'][$k]['name'] = !empty($arrName[3]) ? $arrName[3] : $v['name'];
                            }
                        }
                        $page = q()->get('page_number', 1);
                        $hasNextPage = true;
                        $id = (q()->get('id')) ? (int)q()->get('id') : 0;
                        $data = []; $type = 0;
                        if (q()->get('ajax') && !empty(q()->get('typeNew'))) {
                            $type = 1;
                            if (q()->get('typeNew') == -1) {
                                $data = z()->dbHelper->getListByTerm($id, -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                            } else {
                                $data = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $id, $this->number);
                            }
                        } elseif (q()->get('ajax') && empty(q()->get('typeNew'))) {
                            $type = 0;
                            $data = z()->dbHelper->getListByTerm($id, -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                        }

                        $size = count($data);
                        if ($size < $this->number) {
                            $hasNextPage = false;
                        }
                        if (q()->get('ajax')) {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item' . Constants::LIST_VIDEO, [
                                    'list' => $data,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage,
                                'type' => $type
                            ]);
                        }
                        $child_terms = !empty($term_detail['children']) ? $term_detail['children'] : '';
                        $outputRender = $basePath . Constants::LIST_VIDEO;
                        $list = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), -1, $this->number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                        echo $this->render($outputRender, ['data' => $list,'child_terms'=>$child_terms]);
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

    public function params()
    {
        return [
            'number'=>'Number',
            'choice'=>'Chọn Block',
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