<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 13/07/19
 * Time: 11:04
 */

namespace template\mobile\ttc\blocks\ttc_mobile_event;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;
use ttc\components\helpers\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

class TtcMobileEventBlock extends Widget
{
    public $id='ttc_mobile_event';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $choice;
    public $number;
    public $thread_id;

    public function setParams($params)
    {
        $this->choice = !empty($params['choice']) ? $params['choice'] : '';
        $this->number = !empty($params['number']) ? $params['number'] : 10;
        $this->thread_id = !empty($params['thread_id']) ? $params['thread_id'] : '';
    }

    public function __get($name)
    {
        return $this->$name;
    }

    public function __set($name, $value)
    {
        $this->$name = $value;
    }

    public function getPages()
    {
        $id = (q()->get('id')) ? (int)q()->get('id') : 0;
        if (!empty($id) && $id!=0) {
            $event = TtcHelpers::getThreadDetailFromService($id);
            return array($this->page, $this->block, !empty($event) ? $event : '');
        }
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
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/cdn/';
            try{
                $content = S3Helper::getObjectContent(S3Helper::key($this->getPages()));
                if(empty($content)){
                    $this->renderContent();
                }else{
                    switch ($this->choice) {
                        case Constants::LIST_OBJECT_BY_EVENT:
                            $outputRender = $basePath . 'list_object_event';
                            break;
                        case Constants::EVENT_DETAIL:
                            $outputRender = $basePath . Constants::EVENT_DETAIL;
                            break;
                        case Constants::RELATED_EVENT:
                            $outputRender = $basePath . Constants::RELATED_EVENT;
                            break;
                        case Constants::LIST_SLIDER_BY_POSITION_THREAD:
                            $outputRender = $basePath . Constants::LIST_SLIDER_BY_POSITION_THREAD;
                            break;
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
    }
    protected function renderContent()
    {
        if (isset($this->block) && ($this->block != null)) {
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            $outputRender = '';
            $render = [];
            $id = q()->get('id', 0);
            $page =  q()->get('page_number', 1);
            $hasNextPage = true;
            switch ($this->choice) {
                case Constants::LIST_OBJECT_BY_EVENT:
                    $number = !empty($this->number) ? $this->number : 10;
                    $lstObject = TtcHelpers::getListObjectByThread($id, $page, $number);
                    if (count($lstObject) < $number){
                        $hasNextPage = false;
                    }
                    $render = [
                        'lstObject' => $lstObject,
                    ];
                    $outputRender = $basePath . 'list_object_event';
                    break;
                case Constants::EVENT_DETAIL:
                    $detailEvent = TtcHelpers::getThreadDetailFromService($id);
                    $render['detail'] = $detailEvent;
                    $outputRender = $basePath . Constants::EVENT_DETAIL;
                    break;
                case Constants::RELATED_EVENT:
                    $number = !empty($this->number) ? $this->number : 6;
                    $list = TtcHelpers::getListThreadFromService(1, $number, [], [(!empty($id) ? $id : '')]);
                    if (!empty($list)){
                        foreach ($list as $key => $val){
                            $list[$key]['link'] = renderLink(TtcHelpers::to_slug($val['name']), TtcConstants::PAGE_PREFIX_EVENT) . '/' . $val['id'] . '.html';
                        }
                    }
                    $render['list'] = $list;
                    $outputRender = $basePath . Constants::RELATED_EVENT;
                    break;
                case Constants::LIST_SLIDER_BY_POSITION_THREAD:
                    $number = !empty($this->number) ? $this->number : 6;
                    $id = !empty($this->thread_id) ? $this->thread_id : 0;
                    $detailEvent = TtcHelpers::getThreadDetailFromService($id);
                    $lstObject = TtcHelpers::getListObjectByThread($id, $page, $number);
                    $render['detail'] = $detailEvent;
                    $render['list'] = !empty($lstObject) ? $lstObject : '';
                    $outputRender = $basePath . Constants::LIST_SLIDER_BY_POSITION_THREAD;
                    break;
            }
            if ($this->choice == Constants::LIST_OBJECT_BY_EVENT) {
                if ((q()->isAjax && $page > 1) || (!empty(q()->get('ajax')) && $page > 1)) {
                    return z()->controller->asJson([
                        'data' => z()->controller->renderPartial($basePath . '_item_object_event', $render),
                        'page_number' => $page,
                        'hasNextPage' => $hasNextPage
                    ]);
                } else {
                    $render['hasNextPage'] = $hasNextPage;
                    echo $this->render($outputRender, $render);
                }
            } else {
                echo $this->render($outputRender, $render);
            }
        }
    }

    public function params()
    {
        return [
            'choice' => 'Choice',
            'number' => 'Number',
            'thread_id' => 'Thread_id'
        ];
    }

    public function validate()
    {
        return true;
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