<?php


namespace template\mobile\ttcv2\blocks\ttc_mobile_modal;

use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;

class TtcMobileModalBlock extends Widget
{
//Do not delete these attr block, page and errors
    public $id='ttc_mobile_modal';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number = 6;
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

    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)) {
            //Start working with tt_content_detail here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $basePath = '@template/mobile/ttcv2/blocks/' . $this->id . '/views/';
            $data=[];
            $id = (q()->get('id') && is_numeric(q()->get('id')) === true)  ? (int)q()->get('id') : 0;
            $id = ZyzHelpers::ftcOldObj($id);

            $detail = z()->dbHelper->getDetailByMappingId($id);
            if (!$detail) {
                $detail = z()->dbHelper->getObjectDetailById($id);
            }

            $slug = Constants::getSlugcat();
            switch ($this->choice) {
                case Constants::MODAL_LIST_RELATED:
                    if(!empty($detail['term_primary'])){
                        $term = Constants::getTermbyOtherTerm($detail['term_primary']);
                        $data = z()->dbHelper->getListByTerm($term, -1, $this->number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                        $outputRender = $basePath .Constants::MODAL_LIST_RELATED;
                        echo $this->render($outputRender,['data'=>$data]);
                    }
                    break;
                case Constants::MODAL_LIST_NEWEST:
                    $page = q()->get('page_number', 1);
                    $hasNextPage = true;
                    $outputRender = $basePath .Constants::MODAL_LIST_NEWEST;
                    $list = z()->dbHelper->getListByTerm(-1, -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                    $size = count($list);
                    if ($size === 0) {
                        $hasNextPage = false;
                    }
                    if (q()->get('ajax') && $page > 1) {
                        return z()->controller->asJson([
                            'data' => z()->controller->renderPartial($basePath .'_item_modal_list_newest', [
                                'list' => $list,
                            ]),
                            'page_number' => $page,
                            'hasNextPage' => $hasNextPage
                        ]);
                    }
                    echo $this->render($outputRender, ['data' => $list, 'hasNextPage' => $hasNextPage]);
                    break;
                case Constants::MODAL_LIST_PROPENSITY:
                    $id = !empty(z()->dbHelper->getKeyStorageItem('frontend.tag-position.xu-huong')) ? z()->dbHelper->getKeyStorageItem('frontend.tag-position.xu-huong') : 1;
                    $list = z()->dbHelper->getListTagByPos($id);
                    $data=[];
                    if (!empty($list)) {
                        foreach ($list as $value) {
                            if (!empty($value['is_rtag'])) {
                                $list_Tag= z()->dbHelper->getListByRtag($value['id'],-1,1, array(-1, time()), []);
                                foreach ($list_Tag as $key=>$val){
                                    array_push($data,$val);
                                }
                            } else {
                                $list_Tag = z()->dbHelper->getListByTag($value['id'], -1,1, array(-1, time()), []);
                                foreach ($list_Tag as $key=>$val){
                                    array_push($data,$val);
                                }
                            }
                        }
                    }
                    $da= !empty($data) ? array_slice($data,0,$this->number) : '';
                    $outputRender = $basePath .Constants::MODAL_LIST_PROPENSITY;
                    echo $this->render($outputRender,['data' => $da]);
                    break;
                case Constants::MODAL_LIST_OFFER:
                    $page = q()->get('page_number', 1);
                    $id = !empty(z()->dbHelper->getKeyStorageItem('frontend.veldette.de-xuat')) ? z()->dbHelper->getKeyStorageItem('frontend.veldette.de-xuat') : 1;
                    $list = TtcHelpers::getListByVeldette(-1, TtcConstants::TYPE_CLUSTER_PREFIX.$id, getenv('TTC_APP_ID'), $page, $this->number, []);
                    $outputRender = $basePath .Constants::MODAL_LIST_OFFER;
                    echo $this->render($outputRender,['data' => $list]);
                    break;
                case Constants::MODAL_LIST_MOST_VIEWS:
                    $list = z()->dbHelper->getMostViewByApp(getenv('EVENT_APP_ID_TRACKER'), $this->number);
                    $outputRender = $basePath .Constants::MODAL_LIST_MOST_VIEWS;
                    echo $this->render($outputRender,['data' => $list]);
                    break;
                case Constants::MODAL_COMMENT:
                    $page = q()->get('page_number', 1);
                    $hasNextPage = true;
                    $outputRender = $basePath . Constants::MODAL_COMMENT;
                    if(!empty($detail)) {
                        $termPrimary = $detail['term_primary'];
                        $ext_object['object'][] = !empty($id) ? $id : '';
                        $list = z()->dbHelper->getListByTerm($termPrimary, -1, $this->number, $page, array(-1, time()),$ext_object, getenv('TTC_APP_ID'));
                        $size = count($list);
                        if ($size === 0) {
                            $hasNextPage = false;
                        }
                        if (q()->get('ajax') && $page > 1) {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item_list_popup', [
                                    'list' => $list,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage
                            ]);
                        }
                        echo $this->render($outputRender, ['data' => $list, 'hasNextPage' => $hasNextPage, 'id' => $id]);
                    }else {
                        $page_id = TtcHelpers::getPageid($this->page);
                        $list = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX . '-1', getenv('TTC_APP_ID'), 1, 1, []);
                        if (!empty($list)) {
                            $termPrimary = !empty($list[0]['term_primary']) ? $list[0]['term_primary'] : getenv('TTC_TERM_VIDEO');
                                $ids = !empty($list[0]['id']) ? $list[0]['id'] : '';
                                $ext_object['object'][] = $ids;
                                $list = z()->dbHelper->getListByTerm($termPrimary, -1, $this->number, $page, array(-1, time()), $ext_object, getenv('TTC_APP_ID'));
                                $size = count($list);
                                if ($size === 0) {
                                    $hasNextPage = false;
                                }
                                if (q()->get('ajax') && $page > 1) {
                                    return z()->controller->asJson([
                                        'data' => z()->controller->renderPartial($basePath . '_item_list_popup', [
                                            'list' => $list,
                                        ]),
                                        'page_number' => $page,
                                        'hasNextPage' => $hasNextPage
                                    ]);
                                }
                                echo $this->render($outputRender, ['data' => $list, 'hasNextPage' => $hasNextPage, 'id' => $ids]);
                            }
                        }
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