<?php
/**
 * @author quocdaijr
 * @time 15:54, 15/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_media;

use common\components\constants\object\Constant;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ConstantDefine;
use common\components\zyz\FrontendHelpers;
use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use yii\web\View;
use zyz\s3_inteface\components\Widget;
use zyz\s3_inteface\components\S3Helper;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

class TtcMediaBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_media';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $title;
    public $choice;
    public $items_display;
    public $newsType;
    public $tag_ids_of_term;
    public $newsPrior;
    public $child_terms;
    public $tag_pos_id;

    public function setParams($params)
    {
        $this->title = !empty($params['title']) ? $params['title'] : '';
        $this->choice = !empty($params['choice']) ? $params['choice'] : 'homepage';
        $this->items_display = !empty($params['items_display']) ? $params['items_display'] : 0;
        $this->newsType = !empty($params['newsType']) ? $params['newsType'] : 'featured';
        $this->tag_ids_of_term = !empty($params['tag_ids_of_term']) ? $params['tag_ids_of_term'] : '';
        $this->newsPrior = !empty($params['newsPrior']) ? $params['newsPrior'] : Constant::TERM_ORDER_PRIMARY_4;
        $this->child_terms = !empty($params['child_terms']) ? $params['child_terms'] : '';
        $this->tag_pos_id = !empty($params['tag_pos_id']) ? $params['tag_pos_id'] : '';
    }
    public function getPages()
    {
        $idDetail = (q()->get('id')) ? (int)q()->get('id') : 0;
        if ($idDetail != 0) {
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
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            try{
                $key=S3Helper::key($this->getPages());
                $content = S3Helper::getObjectContent($key);
                if(empty($content)) {
                    $this->renderContent();
                } else {
                    if ($this->choice == Constants::CHOICE_HOME) {
                        switch ($this->newsType) {
                            case Constants::NEWS_FEATURED_HOME:
                                $script = ' window.addEventListener("DOMContentLoaded", (e) => {
                                let spl = document.createElement("script"), srp0 = document.getElementsByTagName("script"), snode = srp0[srp0.length - 1]; 
                                spl.async = true; spl.src = "//player.tuoitre.vn/player/static/playerInit.js"; spl.charset = "UTF-8"; snode.parentNode.insertBefore(spl, snode);
                            }) ';
                                z()->getView()->registerJs($script, View::POS_HEAD);
                                break;
                            default:
                                break;
                        }
                    } elseif ($this->choice == Constants::CHOICE_VIDEO) {
                        switch ($this->newsType) {
                            case Constants::VIDEO_DETAIL:
                                $script = ' window.addEventListener("DOMContentLoaded", (e) => {
                                let spl = document.createElement("script"), srp0 = document.getElementsByTagName("script"), snode = srp0[srp0.length - 1]; 
                                spl.async = true; spl.src = "//player.tuoitre.vn/player/static/playerInit.js"; spl.charset = "UTF-8"; snode.parentNode.insertBefore(spl, snode);
                            }) ';
                                z()->getView()->registerJs($script, View::POS_HEAD);
                                $idDetail = (q()->get('id')) ? (int)q()->get('id') : 0;
                                $data = ZyzHelpers::getContentForDetail($idDetail, 'detail');
                                if (empty($data['object_status']) || empty($data['object_date']) || $data['object_status'] != ConstantDefine::OBJECT_STATUS_PUBLISHED || $data['object_date'] > time()){
                                    throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                                }
                                $view = $this->getView();
                                FrontendHelpers::initArticleHeader($data, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười');
                                break;
                            case Constants::NEWS_FEATURED:
                                $script = ' window.addEventListener("DOMContentLoaded", (e) => {
                                let spl = document.createElement("script"), srp0 = document.getElementsByTagName("script"), snode = srp0[srp0.length - 1]; 
                                spl.async = true; spl.src = "//player.tuoitre.vn/player/static/playerInit.js"; spl.charset = "UTF-8"; snode.parentNode.insertBefore(spl, snode);
                            }) ';
                                z()->getView()->registerJs($script, View::POS_HEAD);
                                break;
                            case Constants::NEWS_MOSTVIEW:
                                break;
                            case Constants::NEWS_ALL_CATEGORY:
                                break;
                            case Constants::NEWS_NEWEST:
                                break;
                            case Constants::NEWS_FEATURED_DETAIL:
                                $idDetail = (q()->get('id')) ? (int)q()->get('id') : 0;
                                $data = ZyzHelpers::getContentForDetail($idDetail, 'detail');
                                $view = $this->getView();
                                FrontendHelpers::initArticleHeader($data, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười');
                                break;
                        }
                    }
                    if ($this->newsType == Constants::NEWS_FEATURED_DETAIL) {
                        $outputRender = $basePath . 'cdn/' . $this->choice . "_media_" . Constants::NEWS_FEATURED;
                    } else {
                        $outputRender = !empty($this->newsType) ? $basePath . 'cdn/' . $this->choice . "_media_" . $this->newsType : '';
                    }
                    echo $this->render($outputRender, [
                        'content' => $content,
                        'keycdn'=>$key
                    ]);
                }
            } catch (\Exception $ex) {
                \Yii::error($ex->getMessage());
                $this->renderContent ();
            }
        } else {
            echo '';
        }
        if (($this->choice == Constants::CHOICE_VIDEO) && ($this->newsType == Constants::NEWS_FEATURED)) {
            $cat = env('ANALYSIS_CALLPAGE');
            $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
            $obj = $cat . $id;
            echo echoImageTracker($cat, $obj);
        }
    }
    protected function renderContent(){
        if (isset($this->block) && ($this->block != null)) {
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            $list = [];
            $imageTracker = '';
            $page = q()->get('page_number', 1);
            $number = !empty($this->items_display) ? $this->items_display : 0;
            if ($this->choice == Constants::CHOICE_HOME) {
                switch ($this->newsType) {
                    case Constants::NEWS_FEATURED_HOME:
                        $id_tag_pos = !empty($this->tag_pos_id) ? $this->tag_pos_id : 0;
                        if ($id_tag_pos) {
                            $arrTag = z()->dbHelper->getListTagByPos($id_tag_pos);
                            if (!empty($arrTag)) {
                                foreach ($arrTag as $key => $tag) {
                                    $tagName = $tag['tag_name'];
                                    $tagLink = renderLink($tagName, PageConstant::PAGE_PREFIX_TAG) . '-' . $tag['id'] . '.html';
                                    $arrTag[$key]['tag_link'] = $tagLink;
                                    $arrTag[$key]['tag_name'] = $tagName;
                                }
                            }
                        } else {
                            $array_tags = is_string($this->tag_ids_of_term) ? $this->tag_ids_of_term : '';
                            $arrTagId = explode(',', $array_tags);
                            $arrTag = array();
                            foreach ($arrTagId as $key => $value) {
                                $tag = z()->dbHelper->getTagById($value);
                                if (!empty($tag)) {
                                    $tagName = $tag['tag_name'];
                                    $tagLink = renderLink($tagName, PageConstant::PAGE_PREFIX_TAG) . '-' . $tag['id'] . '.html';
                                    $arrTag[$key]['tag_link'] = $tagLink;
                                    $arrTag[$key]['tag_name'] = $tagName;
                                }
                            }
                        }
                        $list_1 = TtcHelpers::getListByVeldette(
                            $this->page['page_id'],
                            TtcConstants::TYPE_TERM_PREFIX.getenv('TTC_TERM_VIDEO'),
                            getenv('TTC_APP_ID'),
                            1,
                            $number,
                            []
                        );
                        $listExclude = [];
                        $ext_object['object'] = [];
                        if (!empty($list_1)) {
                            $content_video = TemplateHelpers::getContentVideo($list_1[0]);
                            $termId = isset($list_1[0]['term_primary']) ? $list_1[0]['term_primary'] : '';
                            $imageTracker = echoImageTracker($termId, $list_1[0]['id']);
                            array_push($listExclude, $list_1[0]['id']);
                            $ext_object['object'] = $listExclude;
                        }
//                        $list_2 = z()->dbHelper->getListByTerm(
//                            getenv('TTC_TERM_VIDEO'),
//                            -1,
//                            ($number - 1),
//                            1,
//                            array(-1, time()),
//                            $ext_object,
//                            getenv('TTC_APP_ID')
//                        );
                        $list_2 = array_slice($list_1, 1, $number - 1);

                        $list = [
                            Constants::LIST_PRIMARY => [
                                'tags_term' => $arrTag,
                                'data' => !empty($list_1) ? $list_1 : array(),
                                'content' => !empty($content_video) ? $content_video : '',
                                'imgTracker' => $imageTracker
                            ],
                            Constants::LIST_NEWEST => !empty($list_2) ? $list_2 : array()
                        ];
                        break;
                    default:
                        break;
                }
            } else if ($this->choice == Constants::CHOICE_VIDEO) {
                switch ($this->newsType){
                    case Constants::VIDEO_DETAIL:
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
                            if ($uriRequest !== $_SERVER['REQUEST_URI'] && $slug != $data['object_slug']) {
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
                            $list_2 = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), -1, ($number - 1), 1, array(-1, time()), $ext_object,getenv('TTC_APP_ID'));
                            $list = [
                                Constants::LIST_PRIMARY => [
                                    'data' => [$data],
                                    'content' => $result,
                                    'imgTracker' =>$imageTracker,
                                    'is_detail' => 1
                                ],
                                Constants::LIST_NEWEST => $list_2
                            ];
                        } else {
                            throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                        }
                        break;
                    case Constants::NEWS_FEATURED:
//                        $list_1 = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), $this->newsPrior, 1, 1,array(-1, time()),[],getenv('TTC_APP_ID'));
                        $data = TtcHelpers::getListByVeldette($this->page['page_id'], TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $number, []);
                        if(!empty($data)) {
                            $list_1 = array_slice($data, 0, 1);
                            $list_2 = array_slice($data, 1);
                        }
                        if (!empty($list_1[0])) {
                            $content_video = TemplateHelpers::getContentVideo($list_1[0]);
                            $timeAds= !empty(z()->dbHelper->getKeyStorageItem('frontend.timeads')) ?  z()->dbHelper->getKeyStorageItem('frontend.timeads') : '';
                            $result = preg_replace( '/(poster="")/m', '$1 data-midroll="'.$timeAds.'"', $content_video);
                            $termId = isset($list_1[0]['term_primary']) ? $list_1[0]['term_primary'] : '';
                            $ext_object['object'][] = $objId = isset($list_1[0]['id']) ? $list_1[0]['id'] : '';
                            $imageTracker = echoImageTracker($termId, $objId);
//                            $list_2 = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), -1, ($number - 1), 1, array(-1, time()), $ext_object,getenv('TTC_APP_ID'));
                            $list = [
                                Constants::LIST_PRIMARY => [
                                    'data' => !empty($list_1) ? $list_1 : [],
                                    'content' => $result,
                                    'imgTracker' =>$imageTracker
                                ],
                                Constants::LIST_NEWEST => !empty($list_2) ? $list_2 : []
                            ];
                        } else {
//                            $data = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), -1, $number, 1, array(-1, time()), [],getenv('TTC_APP_ID'));
//                            if (!empty($data)){
//                                $content_video = TemplateHelpers::getContentVideo($data[0]);
//                                $termId = isset($data[0]['term_primary']) ? $data[0]['term_primary'] : '';
//                                $objId = isset($data[0]['id']) ? $data[0]['id'] : '';
//                                $imageTracker = echoImageTracker($termId, $objId);
                                $list = [
                                    Constants::LIST_PRIMARY => [
                                        'data' => [],
                                        'content' => "",
                                        'imgTracker' =>""
                                    ],
                                    Constants::LIST_NEWEST => []
                                ];
//                            }
                        }
                        break;
                    case Constants::NEWS_MOSTVIEW:
                        $list = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), getenv('TTC_TERM_VIDEO'), $number);
                        if (empty($list)){
                            $list = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), 0, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                        }
                        break;
                    case Constants::NEWS_ALL_CATEGORY:
//                        $strTerms = is_string($this->child_terms) ? $this->child_terms : '';
//                        $arrTermsId = explode(',', $strTerms);
//                        $arrTerms = array();
//                        foreach ($arrTermsId as $key => $value) {
//                            $term =  z()->dbHelper->getTermById($value);
//                            if (!empty($term)){
//                                $arrName = explode('|', $term['name']);
//                                $term['name'] = !empty($arrName[3]) ? $arrName[3] : $term['name'];
//                            }
//
//                            if(!empty($term)) {
//                                $arrTerms[] = $term;
//                            }
//                        }
//                        $child_terms = !empty($arrTerms) ? $arrTerms : '';
                        $term_detail = z()->dbHelper->getTermById(getenv('TTC_TERM_VIDEO'));
                        if (!empty($term_detail['children'])){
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
                        $list = z()->dbHelper->getListByTerm($idTerm, -1, $number, $page, array(-1, time()),[], getenv('TTC_APP_ID'));
                        break;
                    case Constants::NEWS_NEWEST:
                        break;
                    case Constants::NEWS_FEATURED_DETAIL:
                        $idDetail = (q()->get('id')) ? (int)q()->get('id') : 0;
//                        $idDetail = ZyzHelpers::ftcOldObj($idDetail);
                        if (!empty($idDetail) && $idDetail != 0)
                        {
                            $data = ZyzHelpers::getContentForDetail($idDetail, 'detail');
                        }
                        if ($data) {
                            $view = $this->getView();
                            FrontendHelpers::initArticleHeader($data, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười');
                            $content_video = TemplateHelpers::getContentVideo($data);
                            $timeAds= !empty(z()->dbHelper->getKeyStorageItem('frontend.timeads')) ?  z()->dbHelper->getKeyStorageItem('frontend.timeads') : '';
                            $result = preg_replace( '/(poster="")/m', '$1 data-midroll="'.$timeAds.'"', $content_video);
                            $termId = isset($data['term_primary']) ? $data['term_primary'] : '';
                            $ext_object['object'][] = $objId = isset($data['id']) ? $data['id'] : '';
                            $imageTracker = echoImageTracker($termId, $objId);
                            $list_2 = z()->dbHelper->getListByTerm(getenv('TTC_TERM_VIDEO'), -1, ($number - 1), 1, array(-1, time()), $ext_object,getenv('TTC_APP_ID'));
                            $list = [
                                Constants::LIST_PRIMARY => [
                                    'data' => [$data],
                                    'content' => $result,
                                    'imgTracker' =>$imageTracker,
                                    'is_detail' => 1
                                ],
                                Constants::LIST_NEWEST => $list_2
                            ];
                        } else {
                            throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                        }
                        break;
                    default:
                        break;
                }
            }
            if ($this->newsType == Constants::NEWS_FEATURED_DETAIL)
                $outputRender = $basePath . $this->choice . "_media_" . Constants::NEWS_FEATURED;
            else
                $outputRender = !empty($this->newsType) ? $basePath . $this->choice . "_media_" . $this->newsType : '';
            $child_terms = !empty($child_terms) ? $child_terms : '';
            $title = !empty($this->title) ? $this->title : '';
            $list = !empty($list) ? $list : array();
            $hasNextPage = (count($list) < $number) ? false : true;
            if (q()->isAjax || !empty(q()->get('ajax'))) {
                return z()->controller->asJson([
                    'data' => z()->controller->renderPartial($basePath . '_item_' . $this->newsType, [
                        'title' => $title,
                        'list' => $list,
                    ]),
                    'page_number' => $page,
                    'child_terms' => $child_terms,
                    'hasNextPage' => $hasNextPage,
                ]);

            } else {
                echo $this->render($outputRender,
                    [
                        'title' => $title,
                        'list' => $list,
                        'child_terms' => $child_terms,
                        'hasNextPage' => $hasNextPage,
                    ]);
            }
        } else {
            echo '';
        }
        if(($this->choice == Constants::CHOICE_VIDEO) && ($this->newsType == Constants::NEWS_FEATURED)){
            $cat = env('ANALYSIS_CALLPAGE');
            $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
            $obj = $cat . $id; 
            echo echoImageTracker($cat, $obj);
        }
    }

    public function getIdTermBySlug()
    {
        $slugTerm = !empty(q()->get('slug')) ? q()->get('slug') : '';
        if ($slugTerm == 'post-media') {
            $slugTerm = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
        } elseif ($slugTerm == 'media') {
            $slugTerm = 'video';
        }
        $slug = !empty($slugTerm) ? TtcConstants::TTC_PRE_SLUG . '/' . $slugTerm : '';
        $term = z()->dbHelper->getTermBySlug($slug);
        $id = !empty($term['id']) ? $term['id'] : getenv('TTC_TERM_VIDEO');
        return $id;
    }

    public function validate()
    {
        return true;
    }

    public function params()
    {
        return [
            'title' => 'Title',
            'choice' => 'Choice',
            'items_display' => 'Items Display',
            'newsType' => 'News Type',
            'tag_ids_of_term' => 'Tag Ids Of Term',
            'newsPrior' => 'News Prior',
            'child_terms' => 'Child Terms',
            'tag_pos_id' => 'Tag Position Id',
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