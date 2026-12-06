<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 09:39
 */
namespace template\mobile\ttc\blocks\ttc_mobile_character;

use common\components\constants\object\Constant;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;
use yii\web\HttpException;

class TtcMobileCharacterBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_character';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $title;
    public $choice;
    public $newsType;
    public $number;

    public function setParams($params){
        $this->title = isset($params['title']) ? $params['title'] : '';
        $this->choice = isset($params['choice']) ? $params['choice'] : '';
        $this->newsType = isset($params['newsType']) ? $params['newsType'] : '';
        $this->number = isset($params['number']) ? $params['number'] : '0';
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

    public function init()
    {
        $slug = q()->get('pslug');
        $p = q()->get('page_number', 1);
        if ($p) {
            $this->page_number = $p;
        }
        if ((q()->isAjax && $this->page_number > 1) || (!empty(q()->get('ajax')) && $this->page_number > 1)) {
            $slug = q()->get('pslug' , 0);
        }
        if (!empty($slug) && $slug!="") {
            $this->character = z()->dbHelper->getCharacterBySlug($slug);
        } else {
            $this->character = [];
        }
    }

    public function getPages()
    {
        $slug = (q()->get('pslug')) ? q()->get('pslug') : '';
        if (!empty($slug) && $slug!="") {
            $character = z()->dbHelper->getCharacterBySlug($slug);
            return array($this->page, $this->block, !empty($character) ? $character : '');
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
                $renderOutput = !empty($this->choice) ? $basePath . $this->choice : '';
                if(empty($content)){
                    $this->renderContent();
                }else {
                    if ($this->choice == Constants::CHOICE_LIST_CHAR || $this->choice == Constants::CHOICE_LIST_CHAR_RELATED) {
                        $renderOutput = $basePath . Constants::CHOICE_LIST_CHAR;
                    } else {
                        if ($this->choice == Constants::CHOICE_NEWS_CHAR) {
                            $renderOutput = !empty($this->newsType) ? $basePath . $this->choice . '_' . $this->newsType : '';
                        }
                    }
                    echo $this->render($renderOutput, [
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

    protected function renderContent()
    {
        if (isset($this->block) && ($this->block != null)) {
            //Start working with tto_utils here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $results = null;
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            $char = $this->character;
            $data = [];
            $hasNextPage = true;
            $number = !empty($this->number) ? $this->number : 0;
            if (!empty($char)){
                $char['character_url'] = renderLink($char['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $char['id'] . '.html';
                /*avatar url*/
                if ($char['character_avatar_path'][0] == '/' || $char['character_avatar_base_url'][-1] == '/')
                    $char['character_avatar_url'] = $char['character_avatar_base_url'].$char['character_avatar_path'];
                else
                    $char['character_avatar_url'] = $char['character_avatar_base_url'] . '/' . $char['character_avatar_path'];
                /*banner url*/
                if ($char['character_banner_path'][0] == '/' || $char['character_avatar_base_url'][-1] == '/')
                    $char['character_banner_path'] = $char['character_banner_base_url'].$char['character_banner_path'];
                else
                    $char['character_banner_path'] = $char['character_banner_base_url'] . '/' . $char['character_banner_path'];
            }
            switch ($this->choice) {
                case Constants::CHOICE_PROFILE_TITLE:
                    if (!empty($char)) {
                        $view = $this->getView();
                        TtcHelpers::initFbCharacter($view, $char);
                    }
                case Constants::CHOICE_PROFILE_DETAIL:
                    if (!empty($char)){
                        $data =$char;
                        $data['count_object'] = z()->dbHelper->getNumObjByChar($char['id']);
                        $count_like_char = TtcHelpers::getCountLikeChars([$data['id']], getenv('TTC_APP_ID'));
                        $data['character_like'] = !empty($count_like_char[$data['id']]) ? $count_like_char[$data['id']] : 0;
                    } else {
                        throw new HttpException('404', t('frontend', 'Oops! Page not found!'));
                    }
                    break;
                case Constants::CHOICE_LIST_CHAR:
                case Constants::CHOICE_LIST_CHAR_RELATED:
                    if ($this->choice == Constants::CHOICE_LIST_CHAR_RELATED) {
                        $title = !empty($this->title) ? $this->title : t('frontend', 'Nhân Vật Liên Quan');
                    } else {
                        $title = false;
                    }
                    /*Get list character from package tracker*/
                    $exclude_ids = !empty($char['id']) ? [$char['id']] : [];
                    switch ($this->newsType) {
                        case Constants::NEWS_BY_LIKE:
                            $list = TtcHelpers::getListChar(TtcConstants::LIKE, 1, $number, $exclude_ids, getenv('TTC_APP_ID'));
                            break;
                        case Constants::NEWS_BY_FOLLOW:
                            $list = TtcHelpers::getListChar(TtcConstants::FOLLOW, 1, $number, $exclude_ids, getenv('TTC_APP_ID'));
                            break;
                        case Constants::NEWS_BY_VIEW:
                            $list = [];
    //                            $list = TtcHelpers::getListChar(TtcConstants::DISLIKE, 1, $number, $exclude_ids, getenv('TTC_APP_ID'));
                            break;
                    }
                    if (!empty($list)) {
                        foreach ($list as $k => $v) {
                            $list[$k]['character_url'] = renderLink($list[$k]['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $list[$k]['id'] . '.html';
                            /*avatar url*/
                            if ($list[$k]['character_avatar_path'][0] == '/' || $list[$k]['character_avatar_base_url'][-1] == '/')
                                $list[$k]['character_avatar_url'] = $list[$k]['character_avatar_base_url'].$list[$k]['character_avatar_path'];
                            else
                                $list[$k]['character_avatar_url'] = $list[$k]['character_avatar_base_url'] . '/' . $list[$k]['character_avatar_path'];
                        }
                    }
                    $data = !empty($list) ? $list : [];
                    break;
                case Constants::CHOICE_LIST_MOST_CHAR:
                    $title = !empty($this->title) ? $this->title : '';
                    /*Get list character from package tracker*/
                    $exclude_ids = !empty($char['id']) ? [$char['id']] : [];
                    switch ($this->newsType) {
                        case Constants::NEWS_BY_LIKE:
                            $list = TtcHelpers::getListChar(TtcConstants::LIKE, 1,$number, $exclude_ids, getenv('TTC_APP_ID'));
                            break;
                        case Constants::NEWS_BY_FOLLOW:
                            $list = TtcHelpers::getListChar(TtcConstants::FOLLOW, 1, $number, $exclude_ids, getenv('TTC_APP_ID'));
                            break;
                        case Constants::NEWS_BY_VIEW:
                            $list = [];
//                            $list = TtcHelpers::getListChar(TtcConstants::DISLIKE, 1, $number, $exclude_ids, getenv('TTC_APP_ID'));
                            break;
                    }
                    if (!empty($list)) {
                        foreach ($list as $key => $val){
                            $list[$key]['character_url'] = renderLink($list[$key]['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $list[$key]['id'] . '.html';
                            $count_like_char = TtcHelpers::getCountLikeChars([$val['id']], getenv('TTC_APP_ID'));
                            $list[$key]['like_character'] = !empty($count_like_char[$val['id']]) ? $count_like_char[$val['id']] : 0;
                            $object = z()->dbHelper->getListByCharacter($val['id'], 1, 1, array(-1, time()));
                            $list[$key]['object_character'] = !empty($object) ? $object : [];
                        }
                    }

                        $data=  [
                            'list' => $list,
                        ];
                    break;
                case Constants::CHOICE_NEWS_CHAR:
                    if (!empty($char)) {
                        switch ($this->newsType) {
                            case Constants::NEWS_NEWEST:
                                $list = z()->dbHelper->getListByCharacter($char['id'], $number, $this->page_number, array(-1, time()));
                                $data = [
                                    'character' => $char,
                                    'list' => $list,
                                ];
                                $hasNextPage = (count($data['list']) < $number) ? false : true;
                                break;
                            case Constants::NEWS_HIGHLIGHT_VS_NEWEST:
                                if (!q()->isAjax && $this->page_number == 1) {
                                    //HighLight and Newest
                                    $list_1 = z()->dbHelper->getListByCharacter($char['id'], 1, 1, array(-1, time()));
                                    if (empty($list_1)) {
                                        $list_1 = z()->dbHelper->getListByCharacter($char['id'], 1, 1, array(-1, time()), [$list_1['id']]);
                                    }
                                    $ext_object['object'][] = isset($list_1[0]['id']) ? $list_1[0]['id'] : '';
                                    $list_2 = z()->dbHelper->getListByCharacter($char['id'], ($number - 1), 1, array(-1, time()), $ext_object);

                                    $list = [
                                        Constants::PRIMARY_LIST => !empty($list_1) ? $list_1 : [],
                                        Constants::NEWEST_LIST => !empty($list_2) ? $list_2 : [],
                                    ];
                                    $data = [
                                        'character' => $char,
                                        'list' => $list,
                                    ];
                                } else {
                                    $list = z()->dbHelper->getListByCharacter($char['id'], $number, $this->page_number, array(-1, time()));
                                    $data = [
                                        'character' => $char,
                                        'list' => $list,
                                    ];
                                    $hasNextPage = (count($data['list']) < $number) ? false : true;
                                }
                                break;
                            default:
                                break;
                        }
                    } else {
                        $data = [];
                    }
                    break;
                default:
                    break;
            }
            $data = !empty($data) ? $data : [];
            $title = !empty($title) ? $title : '';
            $renderOutput = !empty($this->choice) ? $basePath . $this->choice : '';
            if ($this->choice == Constants::CHOICE_LIST_CHAR || $this->choice == Constants::CHOICE_LIST_CHAR_RELATED) {
                $renderOutput = $basePath . Constants::CHOICE_LIST_CHAR;
            } else if ($this->choice == Constants::CHOICE_NEWS_CHAR) {
                $renderOutput = !empty($this->newsType) ? $basePath . $this->choice . '_' . $this->newsType : '';
            }
            if ((q()->isAjax && $this->page_number > 1) || (!empty(q()->get('ajax')) && $this->page_number > 1)) {
                return z()->controller->asJson([
                    'data' => z()->controller->renderPartial($basePath . '_item', [
                        'title' => $title,
                        'data' => $data
                    ]),
                    'page_number' => $this->page_number,
                    'hasNextPage' => $hasNextPage
                ]);

            } else {
                echo $this->render( $renderOutput,
                    [
                        'title' => $title,
                        'data' => $data,
                        'hasNextPage' => $hasNextPage
                    ]);
            }
        } else {
            echo '';
        }
    }

    public function validate(){
        return true;
    }

    public function params()
    {
        return [
            'title' => t('page', 'Title' ),
            'choice' => t('page', 'Choice' ),
            'newsType' => t('page', 'News Type' ),
            'number' => t('page', 'Number' ),
        ];
    }

    public function beforeBlockSave(){
        return true;
    }

    public function afterBlockSave(){
        return true;
    }
}