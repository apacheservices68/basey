<?php
/**
 * @author quocdaijr
 * @time 08:26, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

namespace template\mobile\ttc\blocks\ttc_mobile_custom_list;

use common\components\constants\object\Constant;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use template\mobile\ttc\blocks\ttc_mobile_custom_list\Constants as ConstantBlock;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;

class TtcMobileCustomListBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id = 'ttc_mobile_custom_list';
    public $block = null;
    public $errors = array();
    public $page = null;
    public $layout_asset = '';

    public $choice;
    public $title;
    public $number;
    public $displayType;
    public $extrudeCategory;
    public $newsType;
    public $newsPrior;
    public $selectId;

    public function setParams($params)
    {
        $this->title = !empty($params['title']) ? $params['title'] : '';
        $this->choice = !empty($params['choice']) ? $params['choice'] : 'homepage';
        $this->number = !empty($params['number']) ? $params['number'] : 0;
        $this->displayType = !empty($params['displayType']) ? $params['displayType'] : '';
        $this->extrudeCategory = !empty($params['extrudeCategory']) ? $params['extrudeCategory'] : '';
        $this->newsType = !empty($params['newsType']) ? $params['newsType'] : '';
        $this->newsPrior = !empty($params['newsPrior']) ? $params['newsPrior'] : Constant::TERM_ORDER_PRIMARY_4;
        $this->selectId = !empty($params['selectId']) ? $params['selectId'] : 0;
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
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/cdn/';
            $this->setParams($params);
            try {
                $content = S3Helper::getObjectContent(S3Helper::key($this->getPages()));
                if (empty($content)) {
                    $this->renderContent();
                } else {
                    if ($this->choice == Constants::CHOICE_TERM) {
                        $this->displayType = 'default';
                    }
                    $outputRender = !empty($this->displayType) ? $basePath . $this->choice . "_list_" . $this->displayType : '';
                    echo $this->render($outputRender, [
                        'content' => $content
                    ]);
                }
            } catch (\Exception $ex) {
                \Yii::error($ex->getMessage());
                $this->renderContent();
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
            $list = [];
            $hasNextPage = false;
            $page = q()->get('page_number', 1);
            //TIN MOI NHAT
            if ($this->choice == Constants::CHOICE_NEWEST) {
                switch ($this->displayType) {
                    case Constants::DISPLAY_HOME:
                        if (q()->isAjax || !empty(q()->get('ajax'))) {
                            $this->number = 15;
                        }
                        $exlist_id = [];
                        $exlist = z()->dbHelper->getListByTerm($this->extrudeCategory, -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                        if (!empty($exlist)) {
                            foreach ($exlist as $item) {
                                $exlist_id['object'][] = $item['id'];
                            }
                        }
                        $list = getNewest($exlist_id, $this->extrudeCategory, $this->number, $page, [], getenv('TTC_APP_ID'));
                        $hasNextPage = true;
                        $size = count($list);
                        if ($size === 0) {
                            $hasNextPage = false;
                        }
                        if (!q()->isAjax && $page == 1) {
                            $list = [
                                'list' => $list,
                                'hasNextPage' => $hasNextPage
                            ];
                        } else {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item_' . $this->displayType, [
                                    'list' => $list,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage
                            ]);
                        }
                        break;
                    case Constants::DISPLAY_DETAIL:
                        if (q()->isAjax || !empty(q()->get('ajax'))) {
                            $this->number = 15;
                        }
                        $exlist_id = [];
                        $exlist = z()->dbHelper->getListByTerm($this->extrudeCategory, -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                        if (!empty($exlist)) {
                            foreach ($exlist as $item) {
                                $exlist_id['object'][] = $item['id'];
                            }
                        }
                        $video = z()->dbHelper->getListByTerm(env('TTC_TERM_VIDEO'), -1, 1, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                        $exlist_id['object'][] = $video[0]['id'];
                        $list = getNewest($exlist_id, $this->extrudeCategory, $this->number, $page, [], getenv('TTC_APP_ID'));
                        $hasNextPage = true;
                        $size = count($list);
                        if ($size === 0) {
                            $hasNextPage = false;
                        }
                        if (!q()->isAjax && $page == 1) {
                            $list = [
                                'list' => $list,
                                'video' => $video,
                                'hasNextPage' => $hasNextPage
                            ];
                        } else {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item_' . $this->displayType, [
                                    'list' => $list,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage
                            ]);
                        }
                        break;
                    case Constants::DISPLAY_CATEGORY:
                        $view = $this->getView();
                        TtcHelpers::initFbHeaderCategory($view, $this->page['title'], $this->page['description']);
                        if (q()->get('tslug')) {
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                        } else {
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                        }
                        $slug = str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                        $slugCat = str_replace(TtcConstants::TTC_END_SLUG, '', $slug);
                        if (!empty($slugCat)) {
                            $term = z()->dbHelper->getTermBySlug($slugCat);
                            if ($term) {
                                $list_2 = z()->dbHelper->getListByTerm($term['id'], -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                                $list = [
                                    'data' => [Constants::LIST_NEWEST => !empty($list_2) ? $list_2 : array()],
                                    'term' => $term
                                ];
                                $hasNextPage = (count($list_2) < $this->number) ? false : true;
                            }
                        }
                        break;
                    case Constants::DISPLAY_CATEGORY_2: //Biem Hoa
                        if (q()->get('tslug')) {
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                        } else {
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                        }
                        $slug = str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                        $slugCat = str_replace(TtcConstants::TTC_END_SLUG, '', $slug);
                        if (!empty($slugCat)) {
                            $term = z()->dbHelper->getTermBySlug($slugCat);
                            if ($term) {
                                $list = z()->dbHelper->getListByTerm($term['id'], -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                                $hasNextPage = (count($list) < $this->number) ? false : true;
                            }
                        }
                        if (!empty($list)) {
                            foreach ($list as $key => $item) {
                                $character = z()->dbHelper->getCharacterById($item['character_id']);
                                if (!empty($character)) {
                                    $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
//                                   /*avatar url*/
                                    if ($character['character_avatar_path'][0] == '/' || $character['character_avatar_base_url'][-1] == '/')
                                        $character['character_avatar_url'] = $character['character_avatar_base_url'] . $character['character_avatar_path'];
                                    else
                                        $character['character_avatar_url'] = $character['character_avatar_base_url'] . '/' . $character['character_avatar_path'];
                                }
                                $list[$key]['character_detail'] = !empty($character) ? $character : [];
                            }
                        }
                        break;
                    default:
                        break;
                }
            } else if ($this->choice == Constants::CHOICE_MOSTVIEW) {
                switch ($this->displayType) {
                    case Constants::DISPLAY_SLIDER:
                        $number = !empty($this->number) ? $this->number : '0';
                        $list = z()->dbHelper->getMostViewByApp(getenv('EVENT_APP_ID_TRACKER'), $number);
                        if (empty($list)) {
                            $list = z()->dbHelper->getListByTerm(-1, 0, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                        }
                        break;
                    case Constants::DISPLAY_BIEM_HOA:
                        $number = !empty($this->number) ? $this->number : 5;
                        $list = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), getenv('TTC_TERM_BIEM_HOA'), $number);
                        if (empty($list)) {
                            $list = z()->dbHelper->getListByTerm(getenv('TTC_TERM_BIEM_HOA'), 0, $number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                        }
                        if (!empty($list)) {
                            foreach ($list as $key => $item) {
                                $character = z()->dbHelper->getCharacterById($item['character_id']);
                                if (!empty($character)) {
                                    $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                                }
                                $list[$key]['character_detail'] = !empty($character) ? $character : [];
                            }
                        }
                        break;
                    default:
                        break;
                }
            } else { // Term
                switch ($this->displayType) {
                    default:
                        $this->displayType = 'default';
                        $number = !empty($this->number) ? $this->number : '0';
                        /*Get Object*/
                        switch ($this->newsType) {
                            case Constants::NEWS_HIGHLIGHT_VS_NEWEST:
                                $slug = str_replace(TtcConstants::TTC_END_SLUG, '', $this->page['slug']);
                                $page = z()->dbHelper->getPageBySlug($slug);
                                $page_id = !empty($page['page_id']) ? $page['page_id'] : 2;
                                /*Get Object*/
                                $ext_object = [];
                                $list_1 = TtcHelpers::getListByVeldette(
                                    $page_id,
                                    TtcConstants::TYPE_TERM_PREFIX . $this->selectId,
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
//                                if (in_array($this->selectId, [getenv('TTC_TERM_ZIOI_TRE'), getenv('TTC_TERM_GIAI_TRI')])) {
//                                    $list_1 = z()->dbHelper->getListByTerm($this->selectId, -1, 1, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
//                                    $ext_object['object'][] = !empty($list_1[0]) ? $list_1[0]['id'] : '';
//                                }
//                                $list_2 = z()->dbHelper->getListByTerm($this->selectId, -1, ($number - 1), 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                                $list_2 = array_slice($list_1, 1, $number - 1);

                                $data = [
                                    Constants::LIST_PRIOR => !empty($list_1) ? $list_1 : array(),
                                    Constants::LIST_NEWEST => !empty($list_2) ? $list_2 : array()
                                ];
                                break;
                            default:
                                break;
                        }
                        $list = [
                            'term_select' => $this->selectId,
                            'data' => !empty($data) ? $data : array()
                        ];
                        break;
                }
            }
            $outputRender = !empty($this->displayType) ? $basePath . $this->choice . "_list_" . $this->displayType : '';
            $list = !empty($list) ? $list : array();
            $title = !empty($this->title) ? $this->title : '';
            if (q()->isAjax || !empty(q()->get('ajax'))) {

                return z()->controller->asJson([
                    'data' => z()->controller->renderPartial($basePath . '_item_' . $this->displayType, [
                        'title' => $title,
                        'list' => $list,
                    ]),
                    'page_number' => $page,
                    'hasNextPage' => $hasNextPage
                ]);
            } else {
                echo $this->render($outputRender,
                    [
                        'title' => $title,
                        'list' => $list,
                        'hasNextPage' => $hasNextPage
                    ]);
            }
        } else {
            echo '';
        }
        $cat = env('ANALYSIS_CALLPAGE');
        $id = (!empty($this->page) && isset($this->page['page_id'])) ? $this->page['page_id'] : '';
        $obj = $cat . $id;
        echo echoImageTracker($cat, $obj);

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
            'newsPrior' => 'News Prior',
            'selectId' => 'Select Id',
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