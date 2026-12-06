<?php
/**
 * Created by PhpStorm.
 * User: loinguyen
 * Date: 26/03/19
 * Time: 11:25
 */

namespace template\mobile\ttc\blocks\ttc_mobile_media;

use common\components\constants\object\Constant;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ConstantDefine;
use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;
use common\components\zyz\FrontendHelpers;
use yii\web\HttpException;

class TtcMobileMediaBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_media';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $choice;
    public $number;
    public $displayType;
    public $extrudeCategory;
    public $newsType;
    public $newsPrior;
    public $childTerms;

    public function setParams($params){
        $this->choice = !empty($params['choice']) ? $params['choice'] : 'homepage';
        $this->number = !empty($params['number']) ? $params['number'] : 0;
        $this->displayType = !empty($params['displayType']) ? $params['displayType'] : '';
        $this->newsType = !empty($params['newsType']) ? $params['newsType'] : '';
        $this->newsPrior = !empty($params['newsPrior']) ? $params['newsPrior'] :  Constant::TERM_ORDER_PRIMARY_4;
        $this->childTerms = !empty($params['childTerms']) ? $params['childTerms'] : '';
    }

    public function getPages()
    {
        $idDetail = (q()->get('id')) ? (int)q()->get('id') : 0;
        if ($idDetail) {
            $data = ZyzHelpers::getContentForDetail($idDetail, 'detail');
            return array($this->page, $this->block, $data);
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
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/cdn/';
            $this->setParams($params);
            try{
                $content = S3Helper::getObjectContent(S3Helper::key($this->getPages()));
                if(empty($content)){
                    $this->renderContent();
                }else{
                    if ($this->choice == Constants::CHOICE_TERM) {
                        switch ($this->newsType) {
                            case Constants::NEWS_HIGHLIGHT_VS_NEWEST :
                                $outputRender = $basePath .$this->choice."_list_" . Constants::NEWS_HIGHLIGHT_VS_NEWEST;
                                break;
                            case Constants::NEWS_MOST_VIEW:
                                $outputRender = $basePath .$this->choice. "_list_" . Constants::NEWS_MOST_VIEW;
                                break;
                        }
                    } else {
                        if ($this->choice == Constants::CHOICE_ALL_CATEGORY) {
                            $outputRender = $basePath . "_list_" . Constants::DISPLAY_ALL_CATEGORY;
                        } else {
                            $idDetail = (q()->get('id')) ? (int)q()->get('id') : 0;
                            $data = ZyzHelpers::getContentForDetail($idDetail, 'detail');
                            if (empty($data['object_status']) || empty($data['object_date']) || $data['object_status'] != ConstantDefine::OBJECT_STATUS_PUBLISHED || $data['object_date'] > time()){
                                throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                            }
                            TemplateHelpers::getContentVideo($data);
                            $view = $this->getView();
                            FrontendHelpers::initArticleHeader($data, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười');
                            $outputRender = !empty($this->choice) ? $basePath . "_content_" . Constants::DISPLAY_DETAIL_MEDIA : '';
                        }
                    }
                    echo $this->render($outputRender, [
                        'content' => $content
                    ]);
                }
            } catch (\Exception $ex) {
                \Yii::error($ex->getMessage());
                $this->renderContent ();
            }
        }
    }

    protected function renderContent()
    {
        if (isset($this->block) && ($this->block != null)) {
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            $hasNextPage = false;
            $list = [];
            $page = q()->get('page_number', 1);
            $id = getenv('TTC_TERM_VIDEO');
            if ($this->choice == Constants::CHOICE_TERM) {
                switch ($this->newsType) {
                    case Constants::NEWS_HIGHLIGHT_VS_NEWEST:
                        $this->newsType = Constants::NEWS_HIGHLIGHT_VS_NEWEST;
                        $number = !empty($this->number) ? $this->number : '0';
                        $slug = str_replace(TtcConstants::TTC_END_SLUG, '', $this->page['slug']);
                        $page =z()->dbHelper->getPageBySlug($slug);
                        $page_id= !empty($page['page_id']) ? $page['page_id'] : 2 ;
                        /*Get Object*/
                        $ext_object = [];
                        $list_1 = TtcHelpers::getListByVeldette(
                            $page_id,
                            TtcConstants::TYPE_TERM_PREFIX.getenv('TTC_TERM_VIDEO'),
                            getenv('TTC_APP_ID'),
                            1,
                            $number,
                            []
                        );
                        $listExclude = [];
                        if (!empty($list_1)) {
                            array_push($listExclude, $list_1[0]['id']);
                            $ext_object['object'] = $listExclude;
                        }
//                        $list_2 = z()->dbHelper->getListByTerm($id, -1, ($number - 1), 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                        $list_2 = array_slice($list_1, 1, $number - 1);

                        $data = [
                            Constants::LIST_PRIOR => !empty($list_1) ? $list_1 : array(),
                            Constants::LIST_NEWEST => !empty($list_2) ? $list_2 : array()
                        ];
                        $cat = env('ANALYSIS_CALLPAGE');
                        $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
                        $obj = $cat . $id;
                        echo echoImageTracker($cat, $obj);
                        break;
                    case Constants::NEWS_MOST_VIEW:
                        $this->newsType = Constants::NEWS_MOST_VIEW;
                        $number = !empty($this->number) ? $this->number : '0';
                        /*Get Object*/
                        $data = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $id, $number);
                        if (empty($data)) {
                            $data = z()->dbHelper->getListByTerm($id, 0, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                        }
                        break;
                    case Constants::NEWS_TERM_VIDEO:
                        $this->newsType = Constants::NEWS_TERM_VIDEO;
                        $number = !empty($this->number) ? $this->number : 5;
                        $slug = str_replace(TtcConstants::TTC_END_SLUG, '', $this->page['slug']);
                        $page =z()->dbHelper->getPageBySlug($slug);
                        $page_id = !empty($page['page_id']) ? $page['page_id'] : 2 ;
                        /*Get Object*/
                        $ext_object = [];

                        $list_1 = TtcHelpers::getListByVeldette(
                            $page_id,
                            TtcConstants::TYPE_TERM_PREFIX.'-1',
                            getenv('TTC_APP_ID'),
                            1,
                            $number,
                            []
                        );
                        $listExclude = [];
                        if (!empty($list_1)) {
                            array_push($listExclude, $list_1[0]['id']);
                            $ext_object['object'] = $listExclude;
                        }
//                        $list_2 = z()->dbHelper->getListByTerm($id, -1, ($number - 1), 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                        $list_2 = array_slice($list_1, 1, $number - 1);

                        $data = [
                            Constants::LIST_PRIOR => !empty($list_1) ? $list_1 : array(),
                            Constants::LIST_NEWEST => !empty($list_2) ? $list_2 : array()
                        ];
                        $cat = env('ANALYSIS_CALLPAGE');
                        $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
                        $obj = $cat . $id;
                        echo echoImageTracker($cat, $obj);
                        break;
                }
                $outputRender = !empty($this->choice) ? $basePath . $this->choice . "_list_" . $this->newsType : '';
                $list = [
                    'term_select' => $id,
                    'data' => !empty($data) ? $data : array()
                ];

            } else if($this->choice == Constants::CHOICE_ALL_CATEGORY) {
//                $strTerms = is_string($this->childTerms) ? $this->childTerms : '';
//                $arrTermsId = explode(',', $strTerms);
//                $arrTerms = array();
//
//                foreach ($arrTermsId as $key => $value) {
//                    $term =  z()->dbHelper->getTermById($value);
//                    if (!empty($term)){
//                        $arrName = explode('|', $term['name']);
//                        $term['name'] = !empty($arrName[3]) ? $arrName[3] : $term['name'];
//                    }
//
//                    if(!empty($term)) {
//                        $arrTerms[] = $term;
//                    }
//                }
//                $child_terms = !empty($arrTerms) ? $arrTerms : '';
                $term_detail = z()->dbHelper->getTermById(getenv('TTC_TERM_VIDEO'));
                if (!empty($term_detail['children'])) {
                    foreach ($term_detail['children'] as $k => $v) {
                        $arrName = explode('|', $v['name']);
                        $term_detail['children'][$k]['name'] = !empty($arrName[3]) ? $arrName[3] : $v['name'];
                    }
                }
                $child_terms = !empty($term_detail['children']) ? $term_detail['children'] : '';
                $id = $this->getIdTermBySlug();
                // case load data from submit ajax
                if (!empty(q()->get('termId'))) {
                    $id = q()->get('termId');
                }
                $idTerm = !empty($id) ? $id : getenv('TTC_TERM_VIDEO');
                $data = z()->dbHelper->getListByTerm($idTerm, -1, $this->number, $page, array(-1, time()), [],
                    getenv('TTC_APP_ID'));

                $list = [
                    'data' => !empty($data) ? $data : array(),
                    'term_select' => $idTerm,
                    'child_terms' => $child_terms
                ];
                $hasNextPage = (count($list['data']) < $this->number) ? false : true;

                $outputRender = $basePath . "_list_" . Constants::DISPLAY_ALL_CATEGORY;
            } else {
                $idDetail = (q()->get('id')) ? (int)q()->get('id') : 0;
                $pslug = q()->get('pslug') ? q()->get('pslug') : '';
                $slug = 'video' . '/' . $pslug;
                if (!empty($idDetail) && $idDetail != 0) {
                    $data = ZyzHelpers::getContentForDetail($idDetail, 'detail');

                }
                if (!empty($data)) {
                    if (empty($data['object_status']) || empty($data['object_date']) || $data['object_status'] != ConstantDefine::OBJECT_STATUS_PUBLISHED || $data['object_date'] > time()){
                        throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                    }
                    $uriRequest = getLink($data['object_url']);
                    if ($uriRequest !== $_SERVER['REQUEST_URI'] && $slug != $data['object_slug'])  {
                        header("Location: " . $uriRequest);
                    }
                    $view = $this->getView();
                    FrontendHelpers::initArticleHeader($data, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười', getenv('FACEBOOK_OG_PUBLISHER'), getenv('FACEBOOK_APP_ID'));
                    $content_video = TemplateHelpers::getContentVideo($data);
                    $timeAds= !empty(z()->dbHelper->getKeyStorageItem('frontend.timeads')) ?  z()->dbHelper->getKeyStorageItem('frontend.timeads') : '';
                    $result = preg_replace( '/(poster="")/m', '$1 data-midroll="'.$timeAds.'"', $content_video);
                    $termId = isset($data['term_primary']) ? $data['term_primary'] : '';
                    $ext_object['object'][] = $objId = isset($data['id']) ? $data['id'] : '';
                    $imageTracker = echoImageTracker($termId, $objId);
                    $list_2 = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), -1, ($this->number - 1), 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                    $list_3 = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), -1, 15, 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                    $listdiff=array_slice($list_3, 5);
                    $list = [
                            'data' => $data,
                            'listdiff'=>$listdiff,
                            'content' => $result,
                            'imgTracker' =>$imageTracker,
                            'list2'=> array_slice($list_2, 1)
                    ];
                } else {
                    throw new HttpException('404', t('cms', 'Oops! Page not found!'));
                }

                $outputRender = !empty($this->choice) ? $basePath . "_content_" . Constants::DISPLAY_DETAIL_MEDIA : '';
            }

            $list = !empty($list) ? $list : array();

            if (q()->isAjax || !empty(q()->get('ajax'))) {
                return z()->controller->asJson([
                    'data' => z()->controller->renderPartial($basePath . '_list_more_all_category', ['list' => $list]),
                    'page_number' => $page,
                    'hasNextPage' => $hasNextPage
                ]);
            } else {
                echo $this->render($outputRender,
                    [
                        'list' => $list,
                        'hasNextPage' => $hasNextPage,
                    ]);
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
            'choice' => 'Choice',
            'number' => 'Number',
            'displayType' => 'Display Type',
            'newsType' => 'News Type',
            'newsPrior' => 'News Prior',
            'childTerms' => 'Child Terms',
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

    public function getIdTermBySlug()
    {
        $slugTerm = !empty(q()->get('slug')) ? q()->get('slug') : '';
        if ($slugTerm == 'post-video') {
            $slugTerm = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
        } elseif ($slugTerm == 'video') {
            $slugTerm = 'video';
        } else {
            $slugTerm = 'video';
        }
        $slug = !empty($slugTerm) ? TtcConstants::TTC_PRE_SLUG . '/' . $slugTerm : '';
        $term = z()->dbHelper->getTermBySlug($slug);
        $id = !empty($term['id']) ? $term['id'] : getenv('TTC_TERM_VIDEO');
        return $id;
    }
}