<?php


namespace template\mobile\ttcv2\blocks\ttc_mobile_detail;

use common\components\zyz\FrontendHelpers;
use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\Widget;
use common\components\zyz\ConstantDefine;

/**
 * Class TtcMobileDetail
 * @package template\mobile\ttcv2\blocks\ttc_mobile_detail
 */
class TtcMobileDetail extends Widget
{
    //Do not delete these attr block, page and errors
    /**
     * @var string
     */
    public $id='ttc_mobile_detail';
    /**
     * @var null
     */
    public $block=null;
    /**
     * @var null
     */
    public $page=null;
    /**
     * @var array
     */
    public $errors=array();
    /**
     * @var string
     */
    public $layout_asset='';

    /**
     * @var
     */
    public $nameBlock;
    /**
     * @var int
     */
    public $number = 10;
    /**
     * @var
     */
    public $choice;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : '';
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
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

    /**
     * @return array
     */
    public function getPages()
    {
        return array($this->page, $this->block);
    }


    /**
     * @return string|void
     */
    public function run()
    {
        $this->renderContent();
    }

    /**
     * @throws HttpException
     */
    public function init()
    {
        // init page info

        if (z()->id !== 'frontend') {
            return true;
        }

        $id = (q()->get('id') && is_numeric(q()->get('id')) === true)  ? (int)q()->get('id') : 0;
        $pslug = q()->get('pslug') ? q()->get('pslug') : '';

        if (!empty($id) && $id != 0) {
            $id = ZyzHelpers::ftcOldObj($id);

            // use mapping id to get detail object
            // update by thanhphong 16:20 30/12/2019
            $this->detail = z()->dbHelper->getDetailByMappingId($id);
            if (!$this->detail) {
                $this->detail = z()->dbHelper->getObjectDetailById($id);
//                if ($this->detail['object_url']) {
//                    $link = $this->detail['object_url'];
//                    header("Location: $link");
//                }
            }
            //end
            if (!$this->detail) {
                throw new HttpException('404', t('frontend', 'Oops! Page not found!'));
            }
            if (empty($this->detail['object_status']) || empty($this->detail['object_date']) || $this->detail['object_status'] != ConstantDefine::OBJECT_STATUS_PUBLISHED || $this->detail['object_date'] > time()){
                throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
            }
            $uriRequest = getLink($this->detail['object_url']);
            if ($uriRequest !== $_SERVER['REQUEST_URI'] && $pslug != $this->detail['object_slug']) {
                header("Location: " . $uriRequest);
            }
        } else {
            throw new HttpException('404', t('frontend', 'Oops! Page not found!'));
        }
    }

    /**
     *
     */
    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)) {
            //Start working with tt_content_detail here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $detail = $this->detail;
            $objId = $detail['id'];
            $termPrimary = $detail['term_primary'];
            $basePath = '@template/mobile/ttcv2/blocks/' . $this->id . '/views/';
//            $mappingId = z()->dbHelper->getMappingByTarget($objId,TtcConstants::MAPPING_TYPE_OBJECT);
//            $detail['mapping_id'] = $mappingId;
//            if (!empty($detail['child_objects'])){
//                foreach ($detail['child_objects'] as &$item){
//                    $item['mapping_id'] = z()->dbHelper->getMappingByTarget($item['id'],TtcConstants::MAPPING_TYPE_CHILD_OBJECT);
//                }
//            }
            $view = $this->getView();
            FrontendHelpers::initArticleHeader($detail, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười', getenv('FACEBOOK_OG_PUBLISHER'), getenv('FACEBOOK_APP_ID'));

            $detail['imgTracker'] = echoImageTracker($detail['term_primary'], $objId);

            if($detail['term_primary'] == getenv('TTC_TERM_VIDEO')){
                $content = TemplateHelpers::getContentVideo($detail);

            }else{
                $content =!empty($detail['object_content']) ? TtcHelpers::ResizeContent($detail['object_content']) : '';
                regexContentTtc($content, $detail['object_url'], 'false', $content);
            }
            switch ($this->choice) {
                case  Constants::TOP_RELATED_OBJ:
                    if(!empty($detail['top_related_objects']) && $detail['top_related_objects'] != '[]'){
                        $outputRender = $basePath .Constants::TOP_RELATED_OBJ;
                        echo $this->render($outputRender,['data'=>$detail['top_related_objects']]);
                    }
                    break;
                case Constants::DETAIL:
                    FrontendHelpers::initArticleHeader($detail, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười', getenv('FACEBOOK_OG_PUBLISHER'), getenv('FACEBOOK_APP_ID'));
                    if (!empty($detail)) {
                        if ($detail['term_primary'] == getenv('TTC_TERM_VIDEO')){
                            $outputRender = $basePath .Constants::DETAIL_VIDEO;
                            $arr_taglist=[];
                            if(!empty($detail['tags'])){
                                foreach ($detail['tags'] as $t){
                                    $tag_list = z()->dbHelper->getListByTag($t['id'], -1, 1, [-1, time()]);
                                    if (!empty($tag_list)) {
                                        foreach ($tag_list as $l){
                                            if($l['id']!=$detail['id'] && $l['term_primary'] == getenv('TTC_TERM_VIDEO')){
                                                array_push($arr_taglist,$l);
                                            }
                                        }
                                    }
                                }
                            }
                            echo $this->render($outputRender,['data'=>$detail,'content'=>$content,'list_tags'=>$arr_taglist]);
                        }else{
                            $chapter = TtcHelpers::getListRelatedChapters($objId, 2);
                            $outputRender = $basePath .Constants::VIEW_CONTENT_DEFAULT;
                            echo $this->render($outputRender,['data'=>$detail,'content'=>$content,'chapter'=>$chapter]);
                        }
                        $termPrimary = isset($detail['term_primary']) ? $detail['term_primary'] : '';
                        $objId = isset($detail['id']) ? $detail['id'] : '';
                        echo  echoImageTracker($termPrimary, $objId);
                    }
                    break;
                case Constants::DETAIL_VIDEO:
                    FrontendHelpers::initArticleHeader($detail, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười', getenv('FACEBOOK_OG_PUBLISHER'), getenv('FACEBOOK_APP_ID'));
                    if (!empty($detail)) {
                        $content = TemplateHelpers::getContentVideo($detail);
                        $outputRender = $basePath .Constants::DETAIL_VIDEO;
                        $arr_taglist=[];
                        if(!empty($detail['tags'])){
                            foreach ($detail['tags'] as $t){
                                $tag_list = z()->dbHelper->getListByTag($t['id'], -1, 1, [-1, time()]);
                                if (!empty($tag_list)) {
                                    foreach ($tag_list as $l){
                                        if (!empty($l['term_primary'])) {
                                            if($l['id']!=$detail['id'] && $l['term_primary'] == getenv('TTC_TERM_VIDEO')){
                                                array_push($arr_taglist,$l);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                        echo $this->render($outputRender,['data'=>$detail,'content'=>$content,'list_tags'=>$arr_taglist]);
                        $termPrimary =  getenv('TTC_TERM_VIDEO');
                        $objId = isset($detail['id']) ? $detail['id'] : '';
                        echo  echoImageTracker($termPrimary, $objId);
                    }
                    break;
                default:
                    break;
            }
        } else {
            echo "";
        }
    }
    /**
     * @return bool
     */
    public function validate()
    {
        return true;
    }

    /**
     * @return array
     */
    public function params()
    {
        return [
            'number'=>'Number',
            'choice'=>'Chọn Block',
        ];
    }

    /**
     * @return bool
     */
    public function beforeBlockSave()
    {
        return true;
    }

    /**
     * @return bool
     */
    public function afterBlockSave()
    {
        return true;
    }
}
