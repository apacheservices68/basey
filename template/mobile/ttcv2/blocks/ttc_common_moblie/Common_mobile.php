<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_common_moblie;

use Codeception\Stub\ConsecutiveMap;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;
use ttc\modules\veldette\components\helpers\VeldetteHelper;



class Common_mobile extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_common_moblie';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number;
    public $choice;
    public $term;
    public $slideType;
    public $charshow;
    public $char_Type;
    public $isCate;
    public $news_Type;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : '';
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
        $this->term= isset($params['term']) ? $params['term'] : '';
        $this->slideType =isset($params['slideType']) ? $params['slideType'] : '';
        $this->charshow =isset($params['charshow']) ? $params['charshow'] : 0;
        $this->char_Type =isset($params['char_Type']) ? $params['char_Type'] : '';
        $this->isCate =isset($params['isCate']) ? $params['isCate'] : 0;
        $this->news_Type =isset($params['news_Type']) ? $params['news_Type'] : '';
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
//                Views
            $slug = Constants::getSlugcat();
            $term = z()->dbHelper->getTermBySlug($slug);
                switch ($this->choice) {
                    case Constants::FEATURE_SLIDER:
                        $page_id= TtcHelpers::getPageid($this->page);
                        $list = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.$this->term, getenv('TTC_APP_ID'), 1, $this->number, []);
                        $list_cate = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);
                        if($this->slideType==Constants::SLIDED_HOME){
                            $outputRender = $basePath .Constants::SLIDED_HOME;
                            echo $this->render($outputRender,['data'=>$list]);
                        }else if($this->slideType==Constants::SLIDER_BH){
                            $outputRender = $basePath .Constants::SLIDER_BH;
                            echo $this->render($outputRender,['data'=>$list_cate]);
                        } else if($this->slideType==Constants::SLIDER_COMIC){
                            $outputRender = $basePath .Constants::SLIDER_COMIC;
                            $comic= array_slice($list_cate,0,8);
                            echo $this->render($outputRender,['data'=>$comic]);
                        }else{
                            $outputRender = $basePath .Constants::SLIDER_LIST;
//                            IN DETAIL PAGE
                            if($slug==Constants::DETAIL_PAGE || $slug == Constants::DETAIL_VIDEO){
                                $homeid= z()->dbHelper->getKeyStorageItem('backend.home.page.id');
                                $list = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);
                                echo $this->render($outputRender,['data'=>$list]);
                            }else{
                                if(!empty($term)){
                                    echo $this->render($outputRender,['data'=>$list_cate,'term_id'=>$term['id'],'isCate'=>$this->isCate]);
                                }
                            }
                        }
                        break;
                    case Constants::LISTCHILD:
                        $page = q()->get('page_number', 1);
                        $hasNextPage = true;
                        $outputRender = $basePath . Constants::LISTCHILD;
                        if($this->news_Type ==Constants::LIST_ALL_TERM){
                            $list = z()->dbHelper->getListByTerm(-1, -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                            $size = count($list);
                            if ($size < $this->number) {
                                $hasNextPage = false;
                            }
                            if (q()->get('ajax') && $page > 1) {
                                return z()->controller->asJson([
                                    'data' => z()->controller->renderPartial($basePath . '_item_child', [
                                        'list' => $list,
                                    ]),
                                    'page_number' => $page,
                                    'hasNextPage' => $hasNextPage
                                ]);
                            }
                            echo $this->render($outputRender, ['data' => $list, 'charshow' => $this->charshow, 'hasNextPage' => $hasNextPage]);
                        }else {
                            if (!empty($term)) {
                                $list = z()->dbHelper->getListByTerm($term['id'], -1, $this->number, $page, array(-1, time()), [], getenv('TTC_APP_ID'));
                                $size = count($list);
                                if ($size < $this->number) {
                                    $hasNextPage = false;
                                }
                                if (q()->get('ajax') && $page > 1) {
                                    return z()->controller->asJson([
                                        'data' => z()->controller->renderPartial($basePath . '_item_child', [
                                            'list' => $list,
                                        ]),
                                        'page_number' => $page,
                                        'hasNextPage' => $hasNextPage
                                    ]);
                                }
                                echo $this->render($outputRender, ['data' => $list, 'charshow' => $this->charshow, 'hasNextPage' => $hasNextPage]);
                            }
                        }
                        break;
                    case Constants::LISTCHARACTER:
                        $list = TtcHelpers::getListChar($this->char_Type, 1,$this->number, [], getenv('TTC_APP_ID'));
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
                          $outputRender = $basePath .Constants::LISTCHARACTER;
                          echo $this->render($outputRender,['data'=>$list]);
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
            'term'=>'Chọn Term',
            'slideType'=> 'Chon Slider Hiển thị',
            'charshow'=>'Tùy chọn Hiển thị nhân vật',
            'char_Type'=>'Nhân vật theo like ,follow',
            'isCate'=>'Hiển thị tên Danh Mục',
            'news_Type'=>'Kiểu tin hiển thị'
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