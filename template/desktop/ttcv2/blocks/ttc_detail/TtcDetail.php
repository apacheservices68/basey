<?php
/**
 * @author : Qhoi
 * @time ../11/2019
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_detail;

use common\components\zyz\FrontendHelpers;
use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use ttc\components\helpers\ConstantDefine;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\Widget;

class TtcDetail extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_detail';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number = 5;
    public $choice;
    public $detail;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : '';
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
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
     * @throws NotFoundHttpException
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
                \Yii::warning("\n". '[Redirect]-['.$uriRequest.'] - ['.date('dd/mm/YY h:m:s').']  <<<==='. "\n");
                header("Location: " . $uriRequest);
            }
        } else {
            throw new HttpException('404', t('frontend', 'Oops! Page not found!'));
        }
    }
    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)) {
            //Start working with tt_content_detail here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $basePath = '@template/desktop/ttcv2/blocks/' . $this->id . '/views/';
            $detail = $this->detail;
            $objId = $detail['id'];
            $detail['imgTracker'] = echoImageTracker($detail['term_primary'], $objId);
            $view = $this->getView();
            $termId = isset($detail['term_primary']) ? $detail['term_primary'] : '';
            if($detail['term_primary'] == getenv('TTC_TERM_VIDEO')){
                $content = TemplateHelpers::getContentVideo($detail);
            }else{
                $content =!empty($detail['object_content']) ? TtcHelpers::ResizeContent($detail['object_content']) : '';
                regexContentTtc($content, $detail['object_url'], 'false', $content);
            }
            switch ($this->choice) {
                case Constants::VIEW_HEADER :
                    $outputRender = $basePath .Constants::VIEW_HEADER;
                    echo $this->render($outputRender,['detail'=>$detail]);
                    break;
                case Constants::VIEW_RELATED :
//                    `Nếu bài đang xem thuộc cate "Giải trí"">> Show 6 tin mới nhất của “Sức Khỏe”
//                    Nếu bài đang xem thuộc cate - Sức Khỏe >> Zới Trẻ
//                    Zới trẻ >> Truyện tranh
//                    Truyện tranh >> Biếm Họa
//                    Biếm Họa >> Đồi cười
//                    Đồi cười >> Tin tức cười
//                    Tin tức cười >> Giải trí`
                    if(!empty($detail['term_primary'])){
                        $term = Constants::getTermbyOtherTerm($detail['term_primary']);
                        $data = z()->dbHelper->getListByTerm($term, -1, $this->number, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                        $outputRender = $basePath .Constants::VIEW_RELATED;
                        echo $this->render($outputRender,['data'=>$data]);
                    }
                    break;
                case Constants::SELECT_CONTENT :
                    FrontendHelpers::initArticleHeader($detail, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười', getenv('FACEBOOK_OG_PUBLISHER'), getenv('FACEBOOK_APP_ID'));
                    if (!empty($detail)) {
                            $imageTracker = echoImageTracker($termId, $objId);
                            if($termId == getenv('TTC_TERM_VIDEO')){
                                $basePath = '@template/desktop/ttcv2/blocks/ttc_media/views/';
                                $outputRender = $basePath .'_feature_video';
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
                                echo $this->render($outputRender,['main'=>$detail,'data'=>$arr_taglist,'media'=>$content]);
                            }else{
                                $is_child = !empty($detail['is_child_object']) ? $detail['is_child_object'] : 0;
                                $tag_pos= $this->getTinXuHuong($detail['id']);
                                if(!empty($detail['child_objects'])){
                                    $count = count($detail['child_objects']);
                                    if($count==1){
                                        $chapter = TtcHelpers::getListRelatedChapters($objId, 2);
                                        $outputRender = $basePath .Constants::BIEMHOA_ONEPIC;
                                        echo $this->render($outputRender,['data'=>$detail,'chapter'=>$chapter,'tag_pos'=>$tag_pos]);
                                    }else{
                                        $chapter = TtcHelpers::getListRelatedChapters($objId, 2);
                                        $outputRender = $basePath .Constants::VIEW_CONTENT_DEFAULT;
                                        echo $this->render($outputRender,['data'=>$detail,'content'=>$content,'chapter'=>$chapter,'tag_pos'=>$tag_pos]);
                                    }
                                } elseif ($is_child == 1) {
                                    $outputRender = $basePath .Constants::OBJECT_CHILD;
                                    echo $this->render($outputRender,['data'=>$detail,'tag_pos'=>$tag_pos]);
                                }
                                else{
                                    $chapter = TtcHelpers::getListRelatedChapters($objId, 2);
                                    $outputRender = $basePath .Constants::VIEW_CONTENT_DEFAULT;
                                    echo $this->render($outputRender,['data'=>$detail,'content'=>$content,'chapter'=>$chapter,'tag_pos'=>$tag_pos]);
                                }
                            }
                        }
                    $termPrimary = isset($detail['term_primary']) ? $detail['term_primary'] : '';
                    $objId = isset($detail['id']) ? $detail['id'] : '';
                    echo  echoImageTracker($termPrimary, $objId);
                    break;
                case Constants::SELECT_CONTENT_VIDEO :
                    FrontendHelpers::initArticleHeader($detail, $view, 'tuoitrecuoi.vn', 'Tuổi Trẻ Cười', getenv('FACEBOOK_OG_PUBLISHER'), getenv('FACEBOOK_APP_ID'));
                    if (!empty($detail)) {
                            $content = TemplateHelpers::getContentVideo($detail);
                            $basePath = '@template/desktop/ttcv2/blocks/ttc_media/views/';
                            $outputRender = $basePath .'_feature_video';
                            $arr_taglist=[];
                            if(!empty($detail['tags'])){
                               foreach ($detail['tags'] as $t){
                                   $tag_list = z()->dbHelper->getListByTag($t['id'], -1, 1, [-1, time()]);
                                   if (!empty($tag_list)) {
                                       foreach ($tag_list as $l){
                                           if($l['id']!=$detail['id'] && !empty($l['term_primary']) && $l['term_primary'] == getenv('TTC_TERM_VIDEO')){
                                               array_push($arr_taglist,$l);
                                           }
                                       }
                                   }
                               }
                            }
                            echo $this->render($outputRender,['main'=>$detail,'data'=>$arr_taglist,'media'=>$content]);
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
    public function getTinXuHuong($detailId){
        $id = !empty(z()->dbHelper->getKeyStorageItem('frontend.tag-position.xu-huong')) ? z()->dbHelper->getKeyStorageItem('frontend.tag-position.xu-huong') : 2;
        $list = z()->dbHelper->getListTagByPos($id);
        $data=[];
        if (!empty($list)) {
            foreach ($list as $value) {
                if (!empty($value['is_rtag'])) {
                    $list_Tag= z()->dbHelper->getListByRtag($value['id'],-1,1, array(-1, time()), []);
                    foreach ($list_Tag as $key=>$val){
                        if($detailId!=$val['id']){
                            array_push($data,$val);
                        }
                    }
                } else {
                    $list_Tag = z()->dbHelper->getListByTag($value['id'], -1,1, array(-1, time()), []);
                    foreach ($list_Tag as $key=>$val){
                        if($detailId!=$val['id']){
                            array_push($data,$val);
                        }
                    }
                }
            }
        }
        $da= !empty($data) ? array_slice($data,0,2) : '';
        return $da;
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
