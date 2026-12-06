<?php
/**
 * Created by QuocHoi.
 * Date: 15/03/2019
 * Time: 10:13
 */

namespace template\mobile\ttc\blocks\ttc_mobile_tag;
use common\components\constants\pageblock\PageConstant;
use Elasticsearch\Endpoints\Count;
use template\mobile\ttc\blocks\ttc_mobile_tag\Constants;
use common\blocks\ttnews_content_media\Ttnews_content_mediaBlock;
use common\components\constants\object\Constant as ConstantObject;
use common\components\zyz\FrontendHelpers;
use common\components\zyz\ZyzHelpers;
use common\content\content_type\article\Article;
use common\widgets\BlockRenderWidget;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;
use yii\web\HttpException;
use common\components\zyz\ConstantDefine;

class Ttc_mobile_tagBLock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_tag';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';
    public $title;
    public $choice;
    public $number;
    public $tags;
    public $tag_id;
    public $numTag;
    public $_number = 5;
    public $page_number = 1;
    public $select_page;

    public $detail = [];
    public $is_rtag = true;

    public function setParams($params){
        $this->title = isset($params['title']) ? $params['title'] : '';
        $this->choice = isset($params['choice']) ? $params['choice'] : 'list';
        $this->number = isset($params['number']) ? $params['number'] : 4;
        $this->tag_id = isset($params['tag_id']) ? $params['tag_id'] : '';
        $this->layout = isset($params['layout']) ? $params['layout'] : '';
        $this->select_page = isset($params['select_page']) ? $params['select_page'] : '';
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
        if (z()->id !== 'frontend') {
            return true;
        }

        $id = q()->get('id', 0);
        $this->page_number = q()->get('page_number', 1);
        if (q()->isAjax || !empty(q()->get('ajax')))
            $pslug = q()->get('id', '');
        else
            $pslug = q()->get('pslug', '');

        $this->detail = z()->dbHelper->getRtagBySlug($pslug);
        if (empty($this->detail)) {
            $this->detail = z()->dbHelper->getTagBySlug($pslug);
            if (empty($this->detail))
                $this->detail = z()->dbHelper->getTagById($id);
            $this->is_rtag = false;
        }

        if (!empty($this->detail['id'])) {
            if ($this->is_rtag){
                $this->tags = z()->dbHelper->getListByRtag($this->detail['id'], $this->_number, $this->page_number, array(-1, time()), []);
                $this->numTag = z()->dbHelper->getCountByRtag($this->detail['id'], array(-1, time()), []);
            } else {
                $this->tags = z()->dbHelper->getListByTag($this->detail['id'], $this->_number, $this->page_number, array(-1, time()), []);
                $this->numTag = z()->dbHelper->zccard(getenv('DATA_DRIVER_PREFIX') . '_klbt_' . $this->detail['id']);
            }
            if (!q()->isAjax && empty(q()->get('ajax'))) {
                 $slug = !empty($this->detail['tag_slug']) ? $this->detail['tag_slug'] : '';
                 $uriRequest = renderLink($slug, PageConstant::PAGE_PREFIX_TAG) . '-' . $this->detail['id'] . '.html';;
                 if ($uriRequest !== $_SERVER['REQUEST_URI']) {
                     header("Location: " . $uriRequest);
                 }
             }
        }
    }
    public function getPages()
    {
        return array($this->page, $this->block, $this->detail);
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
            $this->setParams($params);
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/cdn/';
            try{
                $content = S3Helper::getObjectContent(S3Helper::key($this->getPages()));
                if(empty($content)){
                    $this->renderContent();
                }else {
                    switch ($this->choice) {
                        case Constants::LEFT_TAG_DETAIL:
                            $outputRender = $basePath . Constants::LEFT_TAG_DETAIL;
                            break;
                        case Constants::DIFF_TAG:
                            $outputRender = $basePath . Constants::DIFF_TAG;
                            break;
                        case Constants::LIST_TAG:
                            $outputRender = $basePath . Constants::LIST_TAG;
                            break;
                        default:
                            break;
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
            $list = $this->tags;
            $numTag = $this->numTag;
            $numPage = ceil($numTag / $this->_number);
            $hasNextPage = true;
            $TagTracker = '';
            if($this->choice == Constants::LEFT_TAG_DETAIL) {
                        $detail = $this->detail;

                        if (empty($detail)){
                            throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                        }
                        $this->getView()->title = $detail['tag_name'] . ' | Tuổi Trẻ Cười - cuoi.tuoitre.vn';
                        $tag = q()->get('id');
                        $tag_name = !empty($detail) ? $detail : [];

                        $TagTracker = !$this->is_rtag ? echoTagTracker($tag) : '';
                        if (!empty($list) && !empty($tag_name)) {
                            if ($this->page_number >= $numPage) {
                                $hasNextPage = false;
                            }
                            if ((q()->isAjax && $this->page_number > 1) || (!empty(q()->get('ajax')) && $this->page_number > 1)) {
                                return z()->controller->asJson([
                                    'data' => z()->controller->renderPartial($basePath . Constants::TAG_POST, [
                                        'list' => $list,
                                        'tag_name' => $tag_name,
                                    ]),
                                    'page_number' => $this->page_number,
                                    'hasNextPage' => $hasNextPage
                                ]);
                            } else {
                                echo $this->render($basePath.Constants::LEFT_TAG_DETAIL, [
                                    'list' => $list,
                                    'tag_name' => $tag_name,
                                    'hasNextPage' => $hasNextPage,
                                    'TagTracker' =>$TagTracker,
                                ]);
                            }
                        }
                    } elseif ($this->choice == Constants::DIFF_TAG) {
                        $strTag = is_string($this->tag_id) ? $this->tag_id : '';
                        $arrTagId = explode(',', $strTag);
                        $arrTag = array();
                        foreach ($arrTagId as $key => $value) {
                            $tag = z()->dbHelper->getTagById($value);
                            $tag_data = z()->dbHelper->getListByTag($value, 1, 1, 1, [-1, time()]);

                            if (!empty($tag) && isset($tag_data)) {
                                $tagName = $tag['tag_name'];

                                $tagLink = renderLink($tag['tag_slug'], Constants::PAGE_PREFIX_TAG) . '-' . $tag['id'] . '.html';
                                $arrTag[$key]['tag_link'] = $tagLink;
                                $arrTag[$key]['tag_name'] = $tagName;
                                if(!empty($tag_data[0]['object_thumbnail']))
                                {
                                    $tag_img = $tag_data[0]['object_thumbnail'];
                                    $arrTag[$key]['object_thumbnail'] = $tag_img;
                                }
                            }
                        }
                        $list = $arrTag;
                        echo $this->render($basePath.Constants::DIFF_TAG,
                            ['list' => $list, 'title' => $this->title]);
                    }elseif ($this->choice == Constants::LIST_TAG){
                            $tag_name = z()->dbHelper->getTagById($this->tag_id);
                            $tagLink ='';
                            if(!empty($tag_name)){
                                $tagLink = renderLink($tag_name['tag_slug'], Constants::PAGE_PREFIX_TAG) . '-' . $tag_name['id'] . '.html';
                            }
                            $list = z()->dbHelper->getListByTag($this->tag_id, $this->number, 1, 1, [-1, time()]);
                            echo $this->render($basePath.Constants::LIST_TAG,
                                ['list' => $list, 'title' => $this->title,'tag_name' => $tag_name,'tag_link'=>$tagLink]);
                    }else{
               echo '';
            }
        }
    }
    public function validate(){
        return true;
    }

    public function params()
    {
        return array(
            Constants::TITLE => 'Topic Title',
            Constants::CHOICE => 'Choice',
            Constants::NUMBER => 'Number',
            Constants::TAG_ID => 'TaggetRedisServer Id',
            Constants::LAYOUT  => 'Template',
        );
    }
    public function beforeBlockSave(){
        return true;
    }

    public function afterBlockSave(){
        return true;
    }

}

?>
