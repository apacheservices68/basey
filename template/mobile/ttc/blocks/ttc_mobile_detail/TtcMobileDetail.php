<?php
/**
 * Created by PhpStorm.
 * User: thanhdanpc
 * Date: 28/03/2019
 * Time: 15:15
 */
namespace template\mobile\ttc\blocks\ttc_mobile_detail;

use common\components\zyz\ConstantDefine;
use common\components\zyz\FrontendHelpers;
use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\constants\ttc\TtcConstants;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;
use template\components\ttc\TtcHelpers;

class TtcMobileDetail extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_detail';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $blockPosition;

    public function setParams($params)
    {
        $this->blockPosition = !empty($params['blockPosition']) ? $params['blockPosition'] : 'content';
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

            $this->detail = ZyzHelpers::getContentForDetail($id, 'detail');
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
                }else{
                    $outputRender = '';
                    switch ($this->blockPosition) {
                        case 'content':
                            $view = $this->getView();
                            FrontendHelpers::initArticleHeader($this->detail, $view, env('FRONT_SITE_PATH'), 'Tuổi trẻ cười');
                            $outputRender = $basePath . 'content_mobile_detail';
                            break;
                        case 'topbiemhoa':
                            $outputRender = $basePath . 'block_top_biem_hoa';
                            break;
                        case 'quantam':
                            $outputRender = $basePath . 'block_quan_tam';
                            break;
                        case 'docthem':
                            $outputRender = $basePath . 'block_doc_them';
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
            $outputRender = '';
            $render = [];
            $detail = $this->detail;
            $termPrimary = $detail['term_primary'];
            $objId = $detail['id'];
            switch ($this->blockPosition) {
                case 'content':
                    $view = $this->getView();
                    FrontendHelpers::initArticleHeader($this->detail, $view, env('FRONT_SITE_PATH'), 'Tuổi trẻ cười', getenv('FACEBOOK_OG_PUBLISHER'), getenv('FACEBOOK_APP_ID'));
                    // replace src image from local assets to cdn assets
                    preg_match('/https?\:\/\/(?:[^\/?#]+)\/ttc/', $detail['object_content'], $match);
                    $detail['object_content'] = str_replace($match, env('VCC_RESIZE_CDN') . '/ttc', $detail['object_content']);
                    $medias = ZyzHelpers::recurFetchMedia($detail['resources']);
                    $detail_for_audio = $detail;
                    if (!empty($medias)) {

                        preg_match_all('@src="([^"]+)"@', $detail['object_content'], $match);
                        $listImage = array_pop($match);
                        if (!empty($listImage)) {
                            foreach ($listImage as $k => $src) {
                                $info = pathinfo($src);
                                $extension = !empty($info['extension']) ? $info['extension'] : "";
                                if($extension != 'mp4' && $extension != 'mp3') {
                                    preg_match('/https?\:\/\/(?:[^\/?#]+)/', $src, $match);
                                    $src = str_replace($match[0] . '/ttc/r/', '', $src);
                                    $src = !empty($src) ? echoImageRatio($src, '605', $detail) : getImgDefaultTtc();
                                    preg_match_all('@src="([^"]+)"@', $detail['object_content'], $match);
                                    $url_images = $match[1][$k];
                                    $detail['object_content'] = str_replace($url_images, $src, $detail['object_content']);
                                }
                            }
                        }

                        foreach ($medias as $media) {
                            if (isset($media['resource_path'])) {
                                preg_match("/.*\.(.*)/", $media['resource_path'], $match);
                                if (isset($match[1]) && $match[1] === 'mp3') {
                                    $detail_for_audio['resources'] = [
                                        'object_resource_type'=>'file',
                                        'resource_content'=>[
                                            $media
                                        ]
                                    ];
                                    $detail['player_audio'] = TemplateHelpers::getContentVideo($detail_for_audio, 'small');
                                }
                                if ($detail['id'] < 900) {
                                    if (isset($match[1]) && $match[1] === 'mp4') {
                                        $string = $detail['object_content'];
                                        preg_match('/(.*)(\[VIDEO(.*)\](.*)\[\/VIDEO\])(.*)/', $string, $output_array);
                                        preg_match('/(.*)(<video(.*)>(.*)<\/video>)(.*)/', $string, $output_array2);
                                        if (!empty($output_array2[2])) {
                                            $videoOld = $output_array2[2];
                                            preg_match('/https?\:\/\/.*\.mp4/', $videoOld, $src);
                                            if (!empty($src)) {
                                                $videoNew = '<video alt=" " class="fr-draggable" controls="" id="'.$media['resource_id'].'" src="'.$src[0].'" style="width: 100%;"><br></video>';
                                                $detail['object_content'] = str_replace($videoOld, $videoNew, $string);
                                            }
                                        }
                                        if (!empty($output_array[2])) {
                                            $videoOld = $output_array[2];
                                            $videoNew = '[VIDEO id="'.$media['resource_id'].'" logo="false" alt=" "]'.$output_array[4].'[/VIDEO]';
                                            $detail['object_content'] = str_replace($videoOld, $videoNew, $string);
                                        }
                                    }
                                }
                            }
                        }
                    } else {
//                        preg_match('/\/ttc\/r\//', $detail['object_content'], $match);
//                        $detail['object_content'] = str_replace($match, '/ttc/i/s626/', $detail['object_content']);
                        preg_match_all('@src="([^"]+)"@', $detail['object_content'], $match);
                        $listImage = array_pop($match);
                        if (!empty($listImage)) {
                            foreach ($listImage as $k => $src) {
                                preg_match('/https?\:\/\/(?:[^\/?#]+)/', $src, $match);
                                $src = str_replace($match[0] . '/ttc/r/', '', $src);
                                $src = !empty($src) ? echoImageRatio($src, '605', $detail) : getImgDefaultTtc();
                                preg_match_all('@src="([^"]+)"@', $detail['object_content'], $match);
                                $url_images = $match[1][$k];
                                $detail['object_content'] = str_replace($url_images, $src, $detail['object_content']);
                            }
                        }

                    }
                    regexContentTtc($detail['object_content'], $detail['object_url'], 'false', $detail);
                    $render['detail'] = $detail;
                    $render['term'] = z()->dbHelper->getTermById($termPrimary);
                    $render['imgTracker'] = echoImageTracker($termPrimary, $objId);
                    $childTermNews = TtcHelpers::getListTermsByParent(getenv('TTC_TERM_TIN_TUC'));
                    $TermNews = TtcHelpers::getListTermsByParent(getenv('TTC_TERM_MAIN'));
                    if(!empty($TermNews[2])){
                        array_push($childTermNews,$TermNews[2]);
                    }
                    $render['all_term'] = $childTermNews;
                    if ($detail['term_primary'] == getenv('TTC_TERM_BIEM_HOA') || $detail['term_primary'] == getenv('TTC_TERM_TRUYEN_TRANH')){
                        $char = z()->dbHelper->getCharacterById($detail['character_id']);
                        $exclude_object['object'][] = $detail['id'];
                        $listByChar = z()->dbHelper->getListByCharacter($detail['character_id'], 6, 1, array(-1, time()), $exclude_object);
                        if (!empty($listByChar)) {
                            $render['listByChar'] = $listByChar;
                        }
                        $render['character'] = $char;
                    }
                    $outputRender = $basePath . 'content_mobile_detail';
                    break;
                case 'topbiemhoa':
                    $id = $this->getIdTerm();
                    $list = z()->dbHelper->getMostViewByAppCat(getenv('EVENT_APP_ID_TRACKER'), $id, 5);

                    if (empty($list)) {
                        $list = z()->dbHelper->getListByTerm($id, -1, 5, 1, [-1, time()], [], getenv('TTC_APP_ID'));
                    }

                    $render['list'] = $list;
                    $outputRender = $basePath . 'block_top_biem_hoa';
                    break;
                case 'quantam':
                    $ext_object['object'][] = $objId;
                    $list = z()->dbHelper->getListByTerm($termPrimary, -1, 5, 1, [-1, time()], $ext_object, getenv('TTC_APP_ID'));
                    $render['list'] = $list;
                    $outputRender = $basePath . 'block_quan_tam';
                    break;
                case 'docthem':
                    $list = z()->dbHelper->getListByTerm($termPrimary, -1, 12, 1, [-1, time()], [], getenv('TTC_APP_ID'));
                    $render['list'] = $list;
                    $outputRender = $basePath . 'block_doc_them';
                    break;
            }
            echo $this->render($outputRender, $render);
        }
    }

    public function validate()
    {
        return true;
    }

    public function params()
    {
        return [
            'blockPosition' => 'position of block',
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

    public function getIdTerm()
    {
        $slug = TtcConstants::TTC_PRE_SLUG . '/biem-hoa' ;
        $term = z()->dbHelper->getTermBySlug($slug);
        $id = !empty($term['id']) ? $term['id'] : getenv('TTC_TERM_VIDEO');
        return $id;
    }

    public static function getAllTermTinTuc()
    {
        return [
            array('link'=>'/tin-tuc','name' => 'Tin...tức cười', 'id' => getenv('TTC_TERM_TIN_TUC')),
            array('link'=>'/doi-cuoi','name' => 'Đời Cười', 'id' => getenv('TTC_TERM_DOI_CUOI')),
            array('link'=>'/giai-tri','name' => 'Giải Trí', 'id' => getenv('TTC_TERM_GIAI_TRI')),
            array('link'=>'/song-tre','name' => 'Sống Trẻ', 'id' => getenv('TTC_TERM_SONG_TRE')),
            array('link'=>'/the-thao','name' => 'Thể Thao', 'id' => getenv('TTC_TERM_THE_THAO'))
        ];
    }
}