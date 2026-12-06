<?php
/**
 * @author : Qhoi
 * @time ../11/2019
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_common;

use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\Widget;

class TtcCommon extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_common';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number = 10;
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
                case Constants::PAGE_404 :
                    $this->renderViewList($basePath,Constants::PAGE_404);
                    break;
                case Constants::DETAIL_NEWLIST :
                    $hasNextPage = true;
                    $id = (q()->get('id')) ? (int)q()->get('id') : 0;
                    $detail = z()->dbHelper->getDetailByMappingId($id);
                    if (!$detail) {
                        $detail = z()->dbHelper->getObjectDetailById($id);
                    }
                    $ext_object['object'][] = !empty($detail['id']) ? $detail['id'] : '';
                    $page = q()->get('page_number', 1);
                    $termid =!empty($detail['term_primary']) ? $detail['term_primary'] : $id;
                    $outputRender = $basePath .Constants::DETAIL_NEWLIST;
                    $list = z()->dbHelper->getListByTerm($termid, -1, $this->number, $page, array(-1, time()), $ext_object, getenv('TTC_APP_ID'));
                    $size = count($list);
                    if ($size === 0) {
                        $hasNextPage = false;
                    }
                    if (q()->get('ajax')) {
                        return z()->controller->asJson([
                            'data' => z()->controller->renderPartial($basePath . '_item'.Constants::DETAIL_NEWLIST, [
                                'list' => $list,
                            ]),
                            'page_number' => $page,
                            'hasNextPage' => $hasNextPage
                        ]);
                    }
                    echo $this->render($outputRender, ['data' => $list, 'hasNextPage' => $hasNextPage]);
                    break;
                case Constants::SEND_FILE :
                    $outputRender = $basePath .Constants::SEND_FILE;
                    echo $this->render($outputRender);
                    break;
                case Constants::XU_HUONG :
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
                    $outputRender = $basePath .Constants::DEFAULT_TOPLIST;
                    echo $this->render($outputRender,['data' => $da]);
                    break;
                case Constants::NOI_BAT :
//                    $list = z()->dbHelper->getMostViewByApp(getenv('EVENT_APP_ID_TRACKER'), $this->number);
                    $list = array();
                    $outputRender = $basePath .Constants::DEFAULT_TOPLIST;
                    echo $this->render($outputRender,['data' => $list]);
                    break;
                case Constants::DE_XUAT :
                    $id = !empty(z()->dbHelper->getKeyStorageItem('frontend.veldette.de-xuat')) ? z()->dbHelper->getKeyStorageItem('frontend.veldette.de-xuat') : 1;
                    $list = TtcHelpers::getListByVeldette(-1, TtcConstants::TYPE_CLUSTER_PREFIX.$id, getenv('TTC_APP_ID'), 1, $this->number, []);
                    $outputRender = $basePath .Constants::DEFAULT_TOPLIST;
                    echo $this->render($outputRender,['data' => $list]);
                    break;
                case Constants::SEARCH :

                    $outputRender = $basePath .Constants::SEARCH;
                    echo $this->render($outputRender);
                    break;
                case Constants::TOPIC_HASTAG :
                    $id = q()->get('id', 0);
                    $tag=  z()->dbHelper->getTagById($id);
                    if(!empty($tag)){
                        $this->getView()->title = $tag['tag_name'] . ' | Tuổi Trẻ Cười - cuoi.tuoitre.vn';
                        $outputRender = $basePath .Constants::TOPIC_HASTAG;
                        $hasNextPage = true;
                        $page = q()->get('page_number', 1);
                        $list = z()->dbHelper->getListByTag($id, $this->number,$page, array(-1, time()), []);
                        $size = count($list);
                        if ($size === 0) {
                            $hasNextPage = false;
                        }
                        if (q()->get('ajax') && $page > 1) {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item'.Constants::TOPIC_HASTAG, [
                                    'list' => $list,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage
                            ]);
                        }
                        echo $this->render($outputRender, ['data' => $list,'tag'=>$tag, 'hasNextPage' => $hasNextPage]);
                    }else{
                        throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                    }
                    break;
                default:
                    break;
            }
        } else {
            echo "";
        }
    }
    public function renderViewList($basePath,$view){
        $page = q()->get('page_number', 1);
        $hasNextPage = true;
        $outputRender = $basePath .$view;
        $list = z()->dbHelper->getListByTerm(-1, -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
        $size = count($list);
        if ($size === 0) {
            $hasNextPage = false;
        }
        if (q()->get('ajax') && $page > 1) {
            return z()->controller->asJson([
                'data' => z()->controller->renderPartial($basePath . '_item'.$view, [
                    'list' => $list,
                ]),
                'page_number' => $page,
                'hasNextPage' => $hasNextPage
            ]);
        }
        echo $this->render($outputRender, ['data' => $list, 'hasNextPage' => $hasNextPage]);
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