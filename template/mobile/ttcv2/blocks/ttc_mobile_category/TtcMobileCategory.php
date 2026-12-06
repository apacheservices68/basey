<?php
/**
 * @author : Loi Nguyen
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_mobile_category;

use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;

class TtcMobileCategory extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_category';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number = 6;
    public $choice;
    public $term;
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
                case Constants::FEATURE:
                    if (q()->get('tslug')) {
                        $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                    } else {
                        $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                    }
                    $slug = str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                    $slugCat = str_replace(TtcConstants::TTC_END_SLUG, '', $slug);
                    $term = z()->dbHelper->getTermBySlug($slugCat);
                    $page_id= TtcHelpers::getPageid($this->page);
                    $list = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);
                   if(!empty($term)) {
                       if ($term['id'] == getenv('TTC_TERM_VIDEO')) {
                           if(!empty($list)) {
                               $main = array_slice($list, 0, 1);
                               $list2 = array_slice($list, 1);
                               $content = !empty($main[0]) ? TemplateHelpers::getContentVideo($main[0]) : '';
                               $basePath = '@template/mobile/ttcv2/blocks/ttc_mobile_detail/views/';
                               $outputRender = $basePath . "_detail_video";
                               echo $this->render($outputRender, ['data' => $main[0], 'content' => $content, 'list_tags' => $list2]);
                           }
                       } else {
                           $outputRender = $basePath . Constants::FEATURE;
                           echo $this->render($outputRender, ['data' => $list, 'term' => !empty($term) ? $term : '']);
                       }
                   }
                    $cat = env('ANALYSIS_CALLPAGE');
                    $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
                    $obj = $cat . $id;
                    echo echoImageTracker($cat, $obj);
                    break;
                case Constants::NEWEST_LIST_CATEGORY:
                    $page = q()->get('page_number', 1);
                    $hasNextPage = true;
                    if (q()->get('tslug')) {
                        $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                    } else {
                        $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                    }
                    $slug = str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                    $slugCat = str_replace(TtcConstants::TTC_END_SLUG, '', $slug);

                    $outputRender = Constants::NEWEST_LIST_CATEGORY;
                    $term = z()->dbHelper->getTermBySlug($slugCat);
                    $id = (q()->get('id')) ? (int)q()->get('id') : 0;
                    $detail = z()->dbHelper->getDetailByMappingId($id);
                    if (!$detail) {
                        $detail = z()->dbHelper->getObjectDetailById($id);
                    }
                    #loai bo tin bai trung
                    $ext_object['object'][] = !empty($detail['id']) ? $detail['id'] : '';
                    if (!empty($term)) {
                        $list = [];
                        $listVel =[];
                        if ($term) {
                            if ($term['id'] == getenv('TTC_TERM_VIDEO')) {
                                $outputRender =  Constants::NEWEST_LIST_CATEGORY_VIDEO;
                                $page_id= TtcHelpers::getPageid($this->page);
                                $listVel = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, 4, []);
                                $listVel_id = [];
                                if (!empty($listVel)) {
                                    foreach ($listVel as $item) {
                                        $listVel_id['object'][] = $item['id'];
                                    }
                                }
                                $list = z()->dbHelper->getListByTerm($term['id'], -1, $this->number, $page, array(-1, time()), $ext_object, getenv('TTC_APP_ID'));
                            }else{
                                $list = z()->dbHelper->getListByTerm($term['id'], -1, $this->number, $page, array(-1, time()), $ext_object, getenv('TTC_APP_ID'));
                            }
                            $size = count($list);
                            if ($size < $this->number) {
                                $hasNextPage = false;
                            }
                        }
                        if (q()->get('ajax') && $page >1) {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item' . $outputRender, [
                                    'list' => $list,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage
                            ]);
                        }
                        echo $this->render($basePath . $outputRender,['data' => $list,'listVel'=>$listVel, 'hasNextPage' => $hasNextPage]);
                    }else{
                        $termid =!empty($detail['term_primary']) ? $detail['term_primary'] : $id;
                        $list = z()->dbHelper->getListByTerm($termid, -1, $this->number, $page, array(-1, time()), $ext_object, getenv('TTC_APP_ID'));
                        $size = count($list);
                        if ($size < $this->number) {
                            $hasNextPage = false;
                        }
                        if (q()->get('ajax') && $page > 1) {
                            return z()->controller->asJson([
                                'data' => z()->controller->renderPartial($basePath . '_item' . $outputRender, [
                                    'list' => $list,
                                ]),
                                'page_number' => $page,
                                'hasNextPage' => $hasNextPage
                            ]);
                        }
                        echo $this->render($basePath . $outputRender, ['data' => $list, 'hasNextPage' => $hasNextPage]);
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