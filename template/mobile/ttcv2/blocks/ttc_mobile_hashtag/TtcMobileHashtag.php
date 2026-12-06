<?php
/**
 * @author : Loi Nguyen
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_mobile_hashtag;

use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use template\mobile\ttcv2\blocks\ttc_mobile_hashtag\Constants;
use Yii;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\Widget;

class TtcMobileHashtag extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_hashtag';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number = 10;
    public $choice;
    public $term;
    public $detail;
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
            $basePath = '@template/mobile/ttcv2/blocks/' . $this->id . '/views/';
            switch ($this->choice) {
                case Constants::PAGE_404 :
                    $list = z()->dbHelper->getListByTerm(getenv('TTC_TERM_TIN_TUC'), -1, $this->number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                    $outputRender = $basePath .Constants::PAGE_404;
                    echo $this->render($outputRender,['data' => $list]);
                    break;
                case Constants::HASH_TAG :
                    $id = q()->get('id', 0);
                    $tag=  z()->dbHelper->getTagById($id);
                    if(!empty($tag)){
                        $this->getView()->title = $tag['tag_name'] . ' | Tuổi Trẻ Cười - cuoi.tuoitre.vn';
                        $outputRender = $basePath .Constants::HASH_TAG;
                        $hasNextPage = true;
                        $page = q()->get('page_number', 1);
                        $list = z()->dbHelper->getListByTag($id, $this->number,$page, array(-1, time()), []);
                        $size = count($list);
                        if ($size === 0) {
                            $hasNextPage = false;
                        }
                        if (q()->get('ajax') && $page > 1) {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item'.Constants::HASH_TAG, [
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