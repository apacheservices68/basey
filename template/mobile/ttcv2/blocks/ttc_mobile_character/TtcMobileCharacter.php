<?php
/**
 * @author : QHoi
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_mobile_character;

use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use template\mobile\ttcv2\blocks\ttc_mobile_character\Constants;
use Yii;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\Widget;

class TtcMobileCharacter extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_character';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number = 10;
    public $choice;
    public $term;
    public $detail;
    public $page_number;
    public $character;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : '';
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
        $this->term= isset($params['term']) ? $params['term'] : '';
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
    /**
     * @throws HttpException
     */
    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)) {
            //Start working with tt_content_detail here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $char = $this->character;
            $basePath = '@template/mobile/ttcv2/blocks/' . $this->id . '/views/';
            $view = $this->getView();
            switch ($this->choice) {
                case Constants::CHARACTER_DETAIL:
                    if (!empty($char)){
                        TtcHelpers::initFbCharacter($view, $char);
                        $count_post = z()->dbHelper->getNumObjByChar($char['id']);
                        $char['count_post']=$count_post;
                        $outputRender = $basePath .Constants::CHARACTER_DETAIL;
                        echo $this->render($outputRender,['data' => $char,]);

                    }
                    $cat = env('ANALYSIS_CCHARACTERPAGE');
                    $id  = $cat . !empty($char['id']) ? $char['id'] : 0 ;
                    echo $imageTracker = echoImageTracker($cat, $id);
                    break;
                case Constants::LIST_POST_OF_CHAR :
                    if (!empty($char)) {
                        $outputRender = $basePath .Constants::LIST_POST_OF_CHAR;
                        $hasNextPage = true;
                        $page = q()->get('page_number', 1);
                        $list = z()->dbHelper->getListByCharacter($char['id'], $this->number, $page, array(-1, time()));
                        $size = count($list);
                        if ($size === 0) {
                            $hasNextPage = false;
                        }
                        if (q()->get('ajax') && $page > 1) {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item'.Constants::LIST_POST_OF_CHAR, [
                                    'list' => $list,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage
                            ]);
                        }
                        echo $this->render($outputRender, ['data' => $list, 'hasNextPage' => $hasNextPage]);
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
    public function validate()
    {
        return true;
    }

    public function params()
    {
        return [
            'number'=>'Number',
            'choice'=>'Chọn Block',
            'term'=>'Chọn Term'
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