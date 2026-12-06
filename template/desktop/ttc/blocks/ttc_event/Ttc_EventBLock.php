<?php
namespace template\desktop\ttc\blocks\ttc_event;

use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;
use zyz\s3_inteface\components\S3Helper;

class Ttc_EventBLock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_event';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $choice;
    public $number;

    public function setParams($params)
    {
        $this->choice = !empty($params['choice']) ? $params['choice'] : '';
        $this->number = !empty($params['number']) ? $params['number'] : 10;
    }


    /**
     * @param string $name
     * @return mixed
     */
    public function __get($name)
    {
        return $this->$name;
    }

    /**
     * @param string $name
     * @param mixed $value
     */
    public function __set($name, $value)
    {
        $this->$name = $value;
    }

    public function getPages()
    {
        $id = q()->get('id', 0);
        $detail = TtcHelpers::getThreadDetailFromService($id) ? $detail = TtcHelpers::getThreadDetailFromService($id) : [];
        return array($this->page, $this->block, $detail);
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
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            $outputRender = '';
            try{
                $id = q()->get('id', 0);
                $content = S3Helper::getObjectContent(S3Helper::key($this->getPages(), $id));
                if(empty($content)) {
                    $this->renderContent();
                } else {
                    switch ($this->choice) {
                        case Constants::LIST_OBJECT_BY_EVENT:
                            $outputRender = $basePath . 'cdn/' . 'left_list_event';
                            break;
                        case Constants::EVENT_DETAIL:
                            $outputRender = $basePath . 'cdn/' . Constants::EVENT_DETAIL;
                            break;
                        case Constants::RELATED_EVENT:
                            $outputRender = $basePath . 'cdn/' . Constants::RELATED_EVENT;
                            break;
                    }
                    if ($this->choice == Constants::LIST_OBJECT_BY_EVENT) {
                        echo $this->render($outputRender, ['content' => $content]);
                    } else {
                        echo $this->render($outputRender, ['content' => $content]);
                    }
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
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/';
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
                    $outputRender = $basePath . 'left_list_event';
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
            }
            if ($this->choice == Constants::LIST_OBJECT_BY_EVENT) {
                if ((q()->isAjax && $page > 1) || (!empty(q()->get('ajax')) && $page > 1)) {
                    return z()->controller->asJson([
                        'data' => z()->controller->renderPartial($basePath . 'lst_object', $render),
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
            'number' => 'Number'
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

?>
