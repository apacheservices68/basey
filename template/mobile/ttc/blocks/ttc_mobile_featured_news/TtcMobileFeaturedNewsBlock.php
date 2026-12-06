<?php
/**
 * @author quocdaijr
 * @time 15:58, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
namespace template\mobile\ttc\blocks\ttc_mobile_featured_news;

use common\components\constants\object\Constant;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;

class TtcMobileFeaturedNewsBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_featured_news';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';
    public $choice;
    public $items_display;
    public $newsPrior;
    public $newsPrimary;
    public $numNb3;
    public $numBh;

    public function setParams($params){
        $this->choice = !empty($params['choice']) ? $params['choice'] : 'homepage';
        $this->items_display = !empty($params['items_display']) ? $params['items_display'] : 1;
        $this->newsPrior = !empty($params['newsPrior']) ? $params['newsPrior'] :  Constant::DISPLAY_ORDER_LEVEL_1;
        $this->newsPrimary = !empty($params['newsPrimary']) ? $params['newsPrimary'] :  Constant::TERM_ORDER_PRIMARY_4;
        $this->numNb3 = !empty($params['numNb3']) ? $params['numNb3'] : 5;
        $this->numBh = !empty($params['numBh']) ? $params['numBh'] : 6;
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
            try{
                $key=S3Helper::key($this->getPages());
                $content = S3Helper::getObjectContent($key);
                if(empty($content)){
                    $this->renderContent();
                }else{
                    if ($this->choice == Constants::CHOICE_CATEGORY_2) {
                        $outputRender = $basePath . 'featured_biem_hoa';
                    } else {
                        $outputRender = $basePath . 'featured';
                    }

                    echo $this->render($outputRender, [
                        'content' => $content,'keycdn'=>$key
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
            $basePath = '@template/mobile/ttc/blocks/'.$this->id.'/views/';
            $this->setParams($params);
            $list = [];
            $page  = !empty(q()->get('page_number')) ? q()->get('page_number') : 1;
            $hasNextPage = false;
            if ($this->choice == Constants::CHOICE_HOME_PAGE){
//                Feature home mobile
                $view = $this->getView();
                $listExclude = [];
                TtcHelpers::initFbHeaderHome($view, $this->page['title'], $this->page['description']);
                $slug = str_replace(TtcConstants::TTC_END_SLUG,'',$this->page['slug']);
                $page =z()->dbHelper->getPageBySlug($slug);
                $page_id= !empty($page['page_id']) ? $page['page_id'] : 2 ;
                $order_1 =  1;
                $order_2 =  1;
                $order_3 =  !empty($this->numNb3) ? $this->numNb3 : 5;
                $number = $order_1+$order_2+$order_3;
                $data = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $number, []);
                if(!empty($data)) {
                    $list_1 = array_slice($data, 0, $order_1);
                    $list_2 = array_slice($data, $order_1, $order_2);
                    $list_3 = array_slice($data, $order_1 + $order_2, $order_3);
                }
//                Biem hoa mobile home
                $list_4 = TtcHelpers::getListByVeldette(
                    $page_id,
                    TtcConstants::TYPE_TERM_PREFIX. getenv('TTC_TERM_BIEM_HOA'),
                    getenv('TTC_APP_ID'),
                    1,
                    1,
                    []
                );
                if (!empty($list_4)) {
                    array_push($listExclude, $list_4[0]['id']);
                    foreach ($list_4 as $key => $item) {
                        $character = z()->dbHelper->getCharacterById($item['character_id']);
                        if (!empty($character)) {
                            $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                        }
                        $list_4[$key]['character_detail'] = !empty($character) ? $character : [];
                    }
                }
                $ext_object['object'] = $listExclude;
//                    list child biem hoa
//                $list_5 = z()->dbHelper->getListByTerm(getenv('TTC_TERM_BIEM_HOA'), -1, $this->numBh, 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                $list_5 = TtcHelpers::getListByVeldette(
                    $page_id,
                    TtcConstants::TYPE_TERM_PREFIX. getenv('TTC_TERM_BIEM_HOA'),
                    getenv('TTC_APP_ID'),
                    1,
                    $this->numBh + 1,
                    []
                );
                $list_5 = array_slice($list_5, 1, $this->numBh);

                if (!empty($list_5)) {
                    foreach ($list_5 as $key => $item) {
                        $character = z()->dbHelper->getCharacterById($item['character_id']);
                        if (!empty($character)) {
                            $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                        }
                        $list_5[$key]['character_detail'] = !empty($character) ? $character : [];
                    }
                }
                    $list = [
                    'nb1' => !empty($list_1) ? $list_1 : array(),
                    'nb2'=>!empty($list_2) ? $list_2 : array(),
                    'nb3'=>!empty($list_3) ? $list_3 : array(),
                    'bh_key'=> !empty($list_4) ? $list_4 : array(),
                    'bh_chid'=> !empty($list_5) ? $list_5 : array()
                ];
            } else if ($this->choice == Constants::CHOICE_CATEGORY){ //Category
                $number = !empty($this->items_display) ? $this->items_display : 1;
                if (q()->get('tslug')){
                    $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                } else {
                    $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                }
                $slug    =   str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                $slugCat    =   str_replace(TtcConstants::TTC_END_SLUG, '', $slug);
                if (!empty($slugCat)){
                    $term = z()->dbHelper->getTermBySlug($slug);
                    if (!empty($term)) {
                        $list = z()->dbHelper->getListByTerm($term['id'], $this->newsPrimary, $number, 1, [-1, time()], [], getenv('TTC_APP_ID'));
                    }
                    if (empty($list)){
                        $list = z()->dbHelper->getListByTerm($term['id'], -1, $number, 1, [-1, time()], [], getenv('TTC_APP_ID'));
                    }
                }
            } else { // Category Biem Hoa
                $view = $this->getView();
                TtcHelpers::initFbHeaderCategory($view, $this->page['title'], $this->page['description']);
                $number = !empty($this->items_display) ? $this->items_display : 6;
                if (q()->get('tslug')){
                    $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                } else {
                    $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                }
                $slug    =   str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                $slugCat    =   str_replace(TtcConstants::TTC_END_SLUG, '', $slug);
                $list_1 = [];
                $list_2 = [];
                if (!empty($slugCat)) {
                    $term = z()->dbHelper->getTermBySlug($slugCat);
                    if ((q()->isAjax && $page ==  1) || (!empty(q()->get('ajax')) && $page ==  1)) {
                        if (!empty($term)) {
                            $list_1 = z()->dbHelper->getListByTerm($term['id'], $this->newsPrimary, 1, 1, [-1, time()], [], getenv('TTC_APP_ID'));
                        }
                        if (empty($list_1)) {
                            $list_1 = z()->dbHelper->getListByTerm($term['id'], -1, 1, [-1, time()], [], getenv('TTC_APP_ID'));
                        }
                        $ext_object['object'][] = isset($list_1[0]['id']) ? $list_1[0]['id'] : '';
                        $list_2 = z()->dbHelper->getListByTerm($term['id'], -1, ($number - 1), 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                        $hasNextPage = (count($list_2) < ($number - 1)) ? false : true;
                    } else {
                        if (!empty($term)) {
                            $list_2 = z()->dbHelper->getListByTerm($term['id'], -1, $number, $page, [-1, time()], [], getenv('TTC_APP_ID'));
                            $hasNextPage = (count($list_2) < $number) ? false : true;
                        }
                    }
                }
                $list = [
                    Constants::LIST_PRIOR => !empty($list_1) ? $list_1 : array(),
                    Constants::LIST_NEWEST => !empty($list_2) ? $list_2 : array()
                ];

                foreach ($list as $key => $val){
                    if (!empty($val)){
                        foreach ($val as $k => $v){
                            $character = z()->dbHelper->getCharacterById($v['character_id']);
                            if (!empty($character)){
                                $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                                /*avatar url*/
                                if ($character['character_avatar_path'][0] == '/' || $character['character_avatar_base_url'][-1] == '/')
                                    $character['character_avatar_url'] = $character['character_avatar_base_url'].$character['character_avatar_path'];
                                else
                                    $character['character_avatar_url'] = $character['character_avatar_base_url'] . '/' . $character['character_avatar_path'];
                            }
                            $count_like_char = TtcHelpers::getCountLikeChars([$v['character_id']], getenv('TTC_APP_ID'));

                            $list[$key][$k]['like_character'] = !empty($count_like_char[$v['character_id']]) ? $count_like_char[$v['character_id']] : 0;
                            $list[$key][$k]['character_detail'] = !empty($character) ? $character : [];
                        }
                    }
                }
            }
            if ((q()->isAjax && $page > 1) || (!empty(q()->get('ajax')) && $page > 1)) {
                return z()->controller->asJson([
                    'data' => z()->controller->renderPartial($basePath . '_item_feature_biem_hoa', [
                        'list' => $list
                    ]),
                    'page_number' => $page,
                    'hasNextPage' => $hasNextPage
                ]);
            } else {
                if ($this->choice == Constants::CHOICE_CATEGORY_2) {
                    $outputRender = $basePath . 'featured_biem_hoa';
                } else {
                    $outputRender = $basePath . 'featured';
                }
                if (is_array($list) && count($list) > 0) {
                    foreach ($list as $key => $val) {
                        if (isset($val['object_url'])) {
                            $list[$key]['object_url'] = str_replace('tuoitre.vntin', 'tuoitre.vn/tin', $val['object_url']);
                        }
                    }
                    echo $this->render($outputRender, [
                        'list' => $list,
                        'page_number' => $page,
                        'hasNextPage' => $hasNextPage
                    ]);
                } else {
                    echo '';
                }
            }
        } else {
            echo '';
        }

        $cat = env('ANALYSIS_CALLPAGE');
        $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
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
            'choice' => 'Choice',
            'newsPrior' => 'News Prior',
            'newsPrimary' => 'News Primary',
            'items_display' => 'Items Display',
            'numNb3'=>'Number NB 3',
            'numBh'=>'Number Biếm họa'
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