<?php
/**
 * Created by PhpStorm.
 * User: Loi Nguyen
 * Date: 09/12/2019
 * Time: 13:52
 */
namespace template\desktop\ttcv2\blocks\ttc_character;

use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;
use common\components\constants\pageblock\PageConstant;

class TtcCharacter extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_character';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number = 5;
    public $page_number = 1;
    public $character;
    public $choice;

    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : '';
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
    }
    public function getPages()
    {
        $slug = (q()->get('pslug')) ? q()->get('pslug') : "";
        if (!empty($slug) && $slug!="") {
            $character = z()->dbHelper->getCharacterBySlug($slug);
            return array($this->page, $this->block, $character);
        }
        return array($this->page, $this->block);
    }

    public function init()
    {
        $slug = q()->get('pslug');
        $p = q()->get('page_number', 1);
        if ($p) {
            $this->page_number = $p;
        }
        if ((q()->isAjax && $this->page_number > 1) || (!empty(q()->get('ajax')) && $this->page_number > 1)) {
            $slug = q()->get('pslug');
        }
        if (!empty($slug) && $slug!="") {
            $this->character = z()->dbHelper->getCharacterBySlug($slug);
        } else {
            $this->character = [];
        }
    }

    public function run()
    {
        $this->renderContent();
    }

    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)) {
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $char = $this->character;
            $hasNextPage = true;
            $number = !empty($this->number) ? $this->number : 0;
            $basePath = '@template/desktop/ttcv2/blocks/' . $this->id . '/views/';
            $view = $this->getView();
            switch ($this->choice) {
                case Constants::TOP_FEATURE:
                    $page_id= TtcHelpers::getPageid($this->page);
                    $list = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);
                    $outputRender = $basePath . Constants::TOP_FEATURE;
                    echo $this->render($outputRender,['data' => $list]);
                    $cat = env('ANALYSIS_CCHARACTERPAGE');
                    $id  = $cat . !empty($char['id']) ? $char['id'] : 0;
                    echo $imageTracker = echoImageTracker($cat, $id);
                    break;
                case Constants::NEWS_HIGHLIGHT_VS_NEWEST:
                    if (!empty($char)){
                       TtcHelpers::initFbCharacter($view, $char);
                        $outputRender = $basePath .Constants::NEWS_HIGHLIGHT_VS_NEWEST;
                        $hasNextPage = true;
                        $page = q()->get('page_number', 1);
                        $list = z()->searchHelper->getListByChar($char['id'], $page, $this->number, 0, [],[],[],getenv('TTC_APP_ID'));
//                        $list = z()->dbHelper->getListByCharacterWithMapping($char['id'], $this->number, $page);
                        $count_post = z()->dbHelper->getNumObjByChar($char['id']);
                        $size = count($list);
                        if ($size === 0) {
                            $hasNextPage = false;
                        }
                        if (q()->get('ajax') && $page > 1) {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item'.Constants::NEWS_HIGHLIGHT_VS_NEWEST, [
                                    'list' => $list,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage
                            ]);
                        }
                        echo $this->render($outputRender, ['data' => $list,'size'=>$count_post, 'hasNextPage' => $hasNextPage]);
                    }else{
                        throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                    }
                    break;
                default:
                    break;
            }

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