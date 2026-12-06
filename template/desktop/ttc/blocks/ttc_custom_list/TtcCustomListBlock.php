<?php
/**
 * @author quocdaijr
 * @time 15:21, 11/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_custom_list;

use common\components\constants\object\Constant;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ConstantDefine;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use template\widgets\BlockRenderTemplateWidget;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;

class TtcCustomListBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_custom_list';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $choice;
    public $title;
    public $number;
    public $displayType;
    public $extrudeCategory;
    public $newsType;
    public $select_id_left;
    public $select_id_right;
    public $select_id_main;
    public $number_left;
    public $number_right;
    public $tag_ids_main;
    public $tag_ids_left;
    public $tag_ids_right;
    public $newsPrior;
    public $tag_pos_id_main;
    public $tag_pos_id_left;
    public $tag_pos_id_right;

    public function setParams($params){
        $this->title = !empty($params['title']) ? $params['title'] : '';
        $this->choice = !empty($params['choice']) ? $params['choice'] : 'homepage';
        $this->number = !empty($params['number']) ? $params['number'] : 0;
        $this->displayType = !empty($params['displayType']) ? $params['displayType'] : '';
        $this->extrudeCategory = !empty($params['extrudeCategory']) ? $params['extrudeCategory'] : '';
        $this->newsType = !empty($params['newsType']) ? $params['newsType'] : '';
        $this->number_left = !empty($params['number_left']) ? $params['number_left'] : 4;
        $this->number_right = !empty($params['number_right']) ? $params['number_right'] : 4;
        $this->select_id_left = !empty($params['select_id_left']) ? $params['select_id_left'] : '';
        $this->select_id_right = !empty($params['select_id_right']) ? $params['select_id_right'] : '';
        $this->select_id_main = !empty($params['select_id_main']) ? $params['select_id_main'] : '';
        $this->tag_ids_main = !empty($params['tag_ids_main']) ? $params['tag_ids_main'] : '';
        $this->tag_ids_left = !empty($params['tag_ids_left']) ? $params['tag_ids_left'] : '';
        $this->tag_ids_right = !empty($params['tag_ids_right']) ? $params['tag_ids_right'] : '';
        $this->newsPrior = !empty($params['newsPrior']) ? $params['newsPrior'] : Constant::TERM_ORDER_PRIMARY_4;
        $this->tag_pos_id_main = !empty($params['tag_pos_id_main']) ? $params['tag_pos_id_main'] : '';
        $this->tag_pos_id_left = !empty($params['tag_pos_id_left']) ? $params['tag_pos_id_left'] : '';
        $this->tag_pos_id_right = !empty($params['tag_pos_id_right']) ? $params['tag_pos_id_right'] : '';
    }

    public function getPages()
    {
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
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/cdn/';
            $this->setParams($params);
            try{
                $key=S3Helper::key($this->getPages());
                $content = S3Helper::getObjectContent($key);
                if(empty($content)) {
                    $this->renderContent();
                } else {
                    $outputRender = !empty($this->displayType) ? $basePath . $this->choice . "_list_" . $this->displayType : '';
                    echo $this->render($outputRender, [
                        'content' => $content
                    ]);
                }
            } catch (\Exception $ex) {
                \Yii::error($ex->getMessage());
                $this->renderContent ();
            }
        } else {
            echo '';
        }
    }

    protected function renderContent(){
        if (isset($this->block) && ($this->block != null)) {
            $params  = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $basePath = '@template/desktop/ttc/blocks/'.$this->id.'/views/';
            $this->setParams($params);
            $list = [];
            $page = q()->get('page_number', 1);
            if ($this->choice == Constants::CHOICE_NEWEST){
                switch ($this->displayType) {
                    case Constants::DISPLAY_HOME:
                    case Constants::DISPLAY_DETAIL:
                        //Tin Bai moi nhat o trang detail
                        $exlist = [];
                        $exlist_id = [];
                        $exlist = z()->dbHelper->getListByTerm($this->extrudeCategory, -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                        if (!empty($exlist)) {
                            foreach ($exlist as $item) {
                                $exlist_id['object'][] = $item['id'];
                            }
                        }
//                    $this->number =10
                        $list1 = getNewest($exlist_id, $this->extrudeCategory, $this->number, $page, [], getenv('TTC_APP_ID'));
                        $list2 = !empty($list1) ? array_slice($list1, 6) : '';
                    $hasNextPage = true;
                    $size= count($list1);
                    if ($size === 0) {
                        $hasNextPage = false;
                    }
                    if (!q()->isAjax && $page == 1) {
                        $list = [
                            'list1'=>$list1,
                            'list2'=>$list2,
                             'hasNextPage' => $hasNextPage];
                    } else {
                        return z()->controller->asJson([
                            'data' => z()->controller->renderPartial($basePath . '_item_' . $this->displayType, [
                                'list' => $list1,
                            ]),
                            'page_number' => $page,
                            'hasNextPage' => $hasNextPage
                        ]);
                    }
                        break;
                    case Constants::DISPLAY_CATEGORY:
                        $view = $this->getView();
                        TtcHelpers::initFbHeaderCategory($view, $this->page['title'], $this->page['description']);
                        if (q()->get('tslug')){
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                        } else {
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                        }
                        $slugCat    =   str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                        if (!empty($slugCat)) {
                            $term = z()->dbHelper->getTermBySlug($slugCat);
                            if ($term) {
                                $list = z()->dbHelper->getListByTerm($term['id'], -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                            }
                        }
                        break;
                    case Constants::DISPLAY_CATEGORY_2:
                        $view = $this->getView();
                        TtcHelpers::initFbHeaderCategory($view, $this->page['title'], $this->page['description']);
                        if (q()->get('tslug')){
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                        } else {
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                        }
                        $slugCat    =   str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                        if (!empty($slugCat)) {
                            $term = z()->dbHelper->getTermBySlug($slugCat);
                            if ($term) {
                                $list = z()->dbHelper->getListByTerm($term['id'], -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                            }
                        }
                        if (!empty($list)){
                            foreach ($list as $key => $item){
                                $character = z()->dbHelper->getCharacterById($item['character_id']);
                                if (!empty($character)){
                                    $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
//                                    if ($character['character_avatar_path'][0] == '/'){
//                                        $character['character_avatar_path'] = substr($character['character_avatar_path'], 1);
//                                    }
//                                    $character['character_avatar_url'] = echoImageApi($character['character_avatar_path']);
                                    /*avatar url*/
                                    if ($character['character_avatar_path'][0] == '/' || $character['character_avatar_base_url'][-1] == '/')
                                        $character['character_avatar_url'] = $character['character_avatar_base_url'].$character['character_avatar_path'];
                                    else
                                        $character['character_avatar_url'] = $character['character_avatar_base_url'] . '/' . $character['character_avatar_path'];
                                }
                                $list[$key]['character_detail'] = !empty($character) ? $character : [];
                            }
                        }
                        break;
                    case Constants::DISPLAY_SIDEBAR_TABLE_NEWEST:
//                        $list_feature = TtcHelpers::getListByVeldette(
//                            $this->page['page_id'],
//                            TtcConstants::TYPE_TERM_PREFIX . '-1',
//                            getenv('TTC_APP_ID'),
//                            1,
//                            TtcConstants::NUMBER_OBJ_ON_FEATURED,
//                            []
//                        );
                        $list_feature = [];
                        $ext_object['object'] = [];
                        if (!empty($list_feature)){
                            foreach ($list_feature as $k => $v){
                                if (!empty($v['id']))
                                    $ext_object['object'][] = $v['id'];
                            }
                        }
                        $list = z()->dbHelper->getListByTerm(-1, -1, $this->number, 1, array(-1, time()), $ext_object, getenv('TTC_APP_ID'));
                        if (count($list) < $this->number){
                            $list_after = z()->dbHelper->getListByTerm(-1, -1, ($this->number + TtcConstants::NUMBER_OBJ_ON_FEATURED), 1, array(-1, time()), $ext_object, getenv('TTC_APP_ID'));
                            if (!empty($list_after)){
                                $list = array_slice($list_after, 0, $this->number);
                            }
                        }
                        break;
                    default:
                        break;
                }
            } elseif ($this->choice == Constants::CHOICE_TERM) {
                switch ($this->displayType) {
                    case Constants::DISPLAY_2_COLUMNS:
                        $number_left = !empty($this->number_left) ? $this->number_left : '4';
                        $number_right = !empty($this->number_right) ? $this->number_right : '4';
                        /* Get tag*/
                        $id_tag_pos_left = !empty($this->tag_pos_id_left) ? $this->tag_pos_id_left : 0;
                        $id_tag_pos_right = !empty($this->tag_pos_id_right) ? $this->tag_pos_id_right : 0;
                        if ($id_tag_pos_left && $id_tag_pos_right) {
                            $arrTagLeft = z()->dbHelper->getListTagByPos($id_tag_pos_left);
                            $arrTagRight = z()->dbHelper->getListTagByPos($id_tag_pos_right);
                            if (!empty($arrTagLeft)) {
                                foreach ($arrTagLeft as $key => $tag) {
                                    $tagName = $tag['tag_name'];
                                    $tagLink = renderLink($tagName, PageConstant::PAGE_PREFIX_TAG) . '-' . $tag['id'] . '.html';
                                    $arrTagLeft[$key]['tag_link'] = $tagLink;
                                    $arrTagLeft[$key]['tag_name'] = $tagName;
                                }
                            }
                            if (!empty($arrTagRight)) {
                                foreach ($arrTagRight as $key => $tag) {
                                    $tagName = $tag['tag_name'];
                                    $tagLink = renderLink($tagName, PageConstant::PAGE_PREFIX_TAG) . '-' . $tag['id'] . '.html';
                                    $arrTagRight[$key]['tag_link'] = $tagLink;
                                    $arrTagRight[$key]['tag_name'] = $tagName;
                                }
                            }
                            $tags = [
                                Constants::LIST_LEFT_CHOICE_TAG => !empty($arrTagLeft) ? $arrTagLeft : array(),
                                Constants::LIST_RIGHT_CHOICE_TAG => !empty($arrTagRight) ? $arrTagRight : array()
                            ];
                        } else {
                            $tagIds = [
                                Constants::LIST_LEFT_CHOICE_TAG => is_string($this->tag_ids_left) ? $this->tag_ids_left : '',
                                Constants::LIST_RIGHT_CHOICE_TAG => is_string($this->tag_ids_right) ? $this->tag_ids_right : ''
                            ];
                            $tags = [
                                Constants::LIST_LEFT_CHOICE_TAG => '',
                                Constants::LIST_RIGHT_CHOICE_TAG => ''
                            ];
                            foreach ($tagIds as $k => $v) {
                                $arrTagId = explode(',', $v);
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
                                $tags[$k] = $arrTag;
                            }
                        }
                        /*Get Object*/
                        switch ($this->newsType) {
                            case Constants::NEWS_NEWEST:
                                $list_left = TtcHelpers::getListByVeldette(
                                    $this->page['page_id'],
                                    TtcConstants::TYPE_TERM_PREFIX.$this->select_id_left,
                                    getenv('TTC_APP_ID'),
                                    1,
                                    $number_left,
                                    []
                                );
                                $list_right = TtcHelpers::getListByVeldette(
                                    $this->page['page_id'],
                                    TtcConstants::TYPE_TERM_PREFIX.$this->select_id_right,
                                    getenv('TTC_APP_ID'),
                                    1,
                                    $number_right,
                                    []
                                );
//                                $list_left = z()->dbHelper->getListByTerm($this->select_id_left, -1, $number_left, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
//                                $list_right = z()->dbHelper->getListByTerm($this->select_id_right, -1, $number_right, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                                break;
                            case Constants::NEWS_MOSTVIEW:
                                $list_left = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $this->select_id_left, $number_left);
                                $list_right = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $this->select_id_right, $number_left);
                                break;
                            default:
                                break;
                        }
                        $list = [
                            Constants::LIST_LEFT_CHOICE_TERM => [
                                'term_select' => $this->select_id_left,
                                'data' => !empty($list_left) ? $list_left : array()
                            ],
                            Constants::LIST_RIGHT_CHOICE_TERM => [
                                'term_select' => $this->select_id_right,
                                'data' => !empty($list_right) ? $list_right : array()
                            ],
                        ];
                        break;
                    case Constants::DISPLAY_SIDEBAR_TABLE:
                        $number = !empty($this->number) ? $this->number : '0';
                        /*Get Object*/
                        switch ($this->newsType) {
                            case Constants::NEWS_NEWEST:
                                $data = z()->dbHelper->getListByTerm($this->select_id_main, -1, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                                break;
                            case Constants::NEWS_MOSTVIEW:
                                $data = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $this->select_id_main, $number);
                                break;
                            default:
                                $data = [];
                                break;
                        }
                        $list = [
                            'term_select' => $this->select_id_main,
                            'data' => !empty($data) ? $data : array()
                        ];
                        break;
                    case Constants::DISPLAY_SIDE_MAIN_HOME:
                        $number = !empty($this->number) ? $this->number : '1';
                        /*Get Tag*/
                        $id_tag_pos = !empty($this->tag_pos_id_main) ? $this->tag_pos_id_main : 0;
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
                            $strTag = is_string($this->tag_ids_main) ? $this->tag_ids_main : '';
                            $arrTagId = explode(',', $strTag);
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
                        $tags = $arrTag;
                        /*Get Object*/
                        switch ($this->newsType) {
//                            case Constants::NEWS_NEWEST:
//                                $data = z()->dbHelper->getListByTerm($this->select_id_main, -1, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
//                                break;
//                            case Constants::NEWS_MOSTVIEW:
//                                $data = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $this->select_id_main, $number);
//                                break;
                            case Constants::NEWS_HIGHLIGHT_VS_NEWEST:
                                //--------------------Biem hoa Home---------------
                                $listExclude = [];

                                if (q()->get('tslug')){
                                    $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                                } else {
                                    $path =  !empty(q()->get('slug')) ? q()->get('slug') : "home";
                                    $slug = TtcConstants::TTC_PRE_SLUG . '-' . $path;
                                }
                                $page =z()->dbHelper->getPageBySlug($slug);
                                $page_id= !empty($page['page_id']) ? $page['page_id'] : 2 ;
                                $list_1 = TtcHelpers::getListByVeldette(
                                    $page_id,
                                    TtcConstants::TYPE_TERM_PREFIX.$this->select_id_main,
                                    getenv('TTC_APP_ID'),
                                    1,
                                    $number,
                                    []
                                );
                                $data = [
                                    Constants::LIST_NEWEST => !empty($list_1) ? $list_1 : array(),
                                ];
                                break;
                            default:
                                break;
                        }
                        $list = [
                            'term_select' => $this->select_id_main,
                            'data' => !empty($data) ? $data : array()
                        ];
                        break;
                    default:
                        $number = !empty($this->number) ? $this->number : '0';
                        /*Get Tag*/
                        $id_tag_pos = !empty($this->tag_pos_id_main) ? $this->tag_pos_id_main : 0;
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
                            $strTag = is_string($this->tag_ids_main) ? $this->tag_ids_main : '';
                            $arrTagId = explode(',', $strTag);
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
                        $tags = $arrTag;
                        /*Get Object*/
                        switch ($this->newsType) {
                            case Constants::NEWS_NEWEST:
                                $data = z()->dbHelper->getListByTerm($this->select_id_main, -1, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                                break;
                            case Constants::NEWS_MOSTVIEW:
                                $data = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $this->select_id_main, $number);
                                break;
                            case Constants::NEWS_HIGHLIGHT_VS_NEWEST:
                                //--------------------Biem hoa Home---------------
                                $listExclude = [];
                                $list_1 = TtcHelpers::getListByVeldette(
                                    $this->page['page_id'],
                                    TtcConstants::TYPE_TERM_PREFIX.$this->select_id_main,
                                    getenv('TTC_APP_ID'),
                                    1,
                                    $number,
                                    []
                                );
                                if (!empty($list_1)) {
                                    array_push($listExclude, $list_1[0]['id']);
                                }
                                $ext_object['object'] = $listExclude;
//                                $list_2 = z()->dbHelper->getListByTerm($this->select_id_main, -1, ($number - 1), 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                                $list_2 = array_slice($list_1, 1, $number - 1);
                                if (!empty($list_2)){
                                foreach ($list_2 as $key => $item){
                                    $character = z()->dbHelper->getCharacterById($item['character_id']);
                                    if (!empty($character)){
                                        $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                                    }
                                    $count_like_char = TtcHelpers::getCountLikeChars([$item['character_id']], getenv('TTC_APP_ID'));
                                    $list_2[$key]['like_character'] = !empty($count_like_char[$item['character_id']]) ? $count_like_char[$item['character_id']] : 0;
                                    $list_2[$key]['character_detail'] = !empty($character) ? $character : [];
                                }
                            }

                                $data = [
                                    Constants::LIST_PRIOR => !empty($list_1) ? $list_1 : array(),
                                    Constants::LIST_NEWEST => !empty($list_2) ? $list_2 : array()
                                ];
                                break;
                            default:
                                break;
                        }
                        $list = [
                            'term_select' => $this->select_id_main,
                            'data' => !empty($data) ? $data : array()
                        ];
                        break;
                }
            } elseif ($this->choice == Constants::CHOICE_MOSTVIEW){
                switch ($this->displayType) {
                    case Constants::DISPLAY_ALL:
                    case Constants::DISPLAY_VIDEO:
                    case Constants::DISPLAY_SIDEBAR_TABLE_MOSTVIEW:
                        $number = !empty($this->number) ? $this->number : '0';
                    $list = TtcHelpers::getListByVeldette(-1, TtcConstants::TYPE_CLUSTER_PREFIX.'2', getenv('TTC_APP_ID'), 1, $number, []);

                    /*$list = z()->dbHelper->getMostViewByApp(getenv('EVENT_APP_ID_TRACKER'), $number);
                    if (empty($list)){
                        $list = z()->dbHelper->getListByTerm(-1, 0, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                    }*/
                        break;
                    case Constants::DISPLAY_BIEM_HOA:
                        $number = !empty($this->number) ? $this->number : 5;
                        if (q()->get('tslug')){
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                        } else {
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                        }
                        if (!empty($slug)) {
                            $term = z()->dbHelper->getTermBySlug($slug);
                            if ($term) {
                                $list = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $term['id'], $number);
                                if (empty($list)){
                                    $list = z()->dbHelper->getListByTerm($term['id'], 0, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                                }
                            }
                            if (!empty($list)){
                                foreach ($list as $key => $item){
                                    $character = z()->dbHelper->getCharacterById($item['character_id']);
                                    if (!empty($character)){
                                        $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                                    }
                                    $list[$key]['character_detail'] = !empty($character) ? $character : [];
                                }
                            }
                        }
                        break;
                    default:
                        break;
                }
            }
            $outputRender = !empty($this->displayType) ? $basePath . $this->choice . "_list_" . $this->displayType : '';
            $tags = !empty($tags) ? $tags :array();
            $list = !empty($list) ? $list : array();
            $title = !empty($this->title) ? $this->title : '';
            $hasNextPage = (count($list) < $this->number) ? false : true;
            if (q()->isAjax || !empty(q()->get('ajax'))) {
                return z()->controller->asJson([
                    'data' => z()->controller->renderPartial($basePath . '_item_' . $this->displayType, [
                        'title' => $title,
                        'list' => $list,
                        'tags' => $tags
                    ]),
                    'page_number' => $page,
                    'hasNextPage' => $hasNextPage
                ]);
            } else {
                echo $this->render($outputRender,
                    [
                        'title' => $title,
                        'list' => $list,
                        'tags' => $tags,
                        'hasNextPage' => $hasNextPage
                    ]);
            }
        } else {
            echo '';
        }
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
            'number' => 'Number',
            'displayType' => 'Display Type',
            'extrudeCategory' => 'Extrude Category',
            'newsType' => 'News Type',
            'number_left' => 'Number Right',
            'number_right' => 'Number Right',
            'select_id_left' => 'Select Id Left',
            'select_id_right' => 'Select Id Right',
            'select_id_main' => 'Select Id Main',
            'tag_ids_main' => 'Tag Ids Main',
            'tag_ids_left' => 'Tag Ids Left',
            'tag_ids_right' => 'Tag Ids Right',
            'newsPrior' => 'News Prior',
            'tag_pos_id_main' => 'Tag Position Id Main',
            'tag_pos_id_left' => 'Tag Position Id Left',
            'tag_pos_id_right' => 'Tag Position Id Right'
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

    /**
     * @param int $pageId
     * @param int $region
     * @throws \Exception
     */
    public static function renderPageBlockRegion(int $pageId, int $region, $layout = 'ttc')
    {
        $blocks = z()->dbHelper->getBlocksByPageRegion($pageId, $region);
        if ($blocks) {
            $renderObject= new BlockRenderTemplateWidget();
            $renderObject->workWithBlocks($blocks, $layout);
        }
    }

}