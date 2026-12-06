<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 10/01/2019
 * Time: 17:28
 */
namespace template\desktop\ttc\blocks\ttc_content_detail;

use common\components\constants\object\Constant as ConstantObject;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ConstantDefine;
use common\components\zyz\FrontendHelpers;
use template\components\ttc\TtcHelpers;
use ttc\components\helpers\ZyzHelpers as TtcZyzHelpers;
use common\components\zyz\ZyzHelpers;
use common\content\content_type\article\Article;
use common\widgets\BlockRenderWidget;
use template\components\TemplateHelpers;
use yii\web\HttpException;
use zyz\s3_inteface\components\Widget;
use zyz\s3_inteface\components\S3Helper;
use yii\web\NotFoundHttpException;

class TtcContentDetailBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_content_detail';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';
    public $assets = '';

    public $choice;
    public $number;

    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->choice = isset($params['choice']) ? $params['choice'] : '';
        $this->number = isset($params['number']) ? $params['number'] : 4;
    }

    public function getPages()
    {
        $idDetail = (q()->get('id')) ? (int)q()->get('id') : 0;
        if ($idDetail != 0) {
            $data = ZyzHelpers::getContentForDetail($idDetail, 'detail');
            return array($this->page, $this->block, $data);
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
        if (isset($this->block) && ($this->block!=null)) {
            //Start working with tt_content_detail here
            $params  =ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $basePath = '@template/desktop/ttc/blocks/'.$this->id.'/views/';
            $detail = $this->detail;
            $outputRender = '';
            try{
                $key=S3Helper::key($this->getPages());
                $content = S3Helper::getObjectContent($key);
                if ($detail) {
                    if (empty($content)) {
                        $this->renderContent();
                    } else {
                        // Make sure object status is published
                        if (($detail['object_status'] == ConstantObject::OBJECT_STATUS_PUBLISHED) && ($detail['object_date'] <= time())) {
                            switch ($this->choice) {
                                case Constants::DETAIL_HEADER:
                                    $outputRender = $basePath . 'cdn/'. Constants::DETAIL_HEADER;
                                    break;
                                case Constants::DETAIL_LIST_MORE:
                                    $outputRender = $basePath .'cdn/'. Constants::DETAIL_LIST_MORE;
                                    break;
                                case Constants::DETAIL_CONTENT:
                                    $view = $this->getView();
                                    FrontendHelpers::initArticleHeader($detail, $view, env('FRONT_SITE_PATH'), 'Tuổi trẻ cười');
                                    switch ($detail['object_type']) {
                                        case 'magazine':
                                            $outputRender = $basePath .'cdn/' . 'detail_magazine';
                                            break;
                                        default:
                                            $outputRender = $basePath .'cdn/' . 'detail_article';
                                            break;
                                    }
                                    break;
                                default:
                                    break;
                            }
                            echo $this->render($outputRender, ['content' => $content]);
                        } else {
                            throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                        }
                    }
                } else {
                    throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                }
            }catch (\Exception $ex) {
                \Yii::error($ex->getMessage());
                $this->renderContent ();
            }
        } else {
            echo '';
        }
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
            $this->detail = ZyzHelpers::getContentForDetail($id, 'detail');
            if (!$this->detail) {
                throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
            }
            if (empty($this->detail['object_status']) || empty($this->detail['object_date']) || $this->detail['object_status'] != ConstantDefine::OBJECT_STATUS_PUBLISHED || $this->detail['object_date'] > time()){
                throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
            }
            $uriRequest = getLink($this->detail['object_url']);
            if ($uriRequest !== $_SERVER['REQUEST_URI'] && $pslug != $this->detail['object_slug']) {
                header("Location: ". $uriRequest);
            }
        } else {
            throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
        }
    }

    /**
     * @throws HttpException
     */
    protected function renderContent()
    {
        if (isset($this->block) && ($this->block!=null)) {
            //Start working with tt_content_detail here
            $params  =ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $basePath = '@template/desktop/ttc/blocks/'.$this->id.'/views/';
            $detail = $this->detail;
            $render = [];
            $outputRender = '';
            if ($detail) {
                // Make sure object status is published
                if (($detail['object_status'] == ConstantObject::OBJECT_STATUS_PUBLISHED) && ($detail['object_date'] <= time())) {
                    switch ($this->choice){
                        case Constants::DETAIL_HEADER:
                            $render['detail'] = $detail;
                            $render['term'] = z()->dbHelper->getTermById($detail['term_primary']);
                            $outputRender = $basePath . Constants::DETAIL_HEADER;
                            break;
                        case Constants::DETAIL_LIST_MORE:
                            $number = !empty($this->number) ? $this->number : 4;
                            $ext_object['object'][] = $detail['id'];
                            $render['list'] = z()->dbHelper->getListByTerm($detail['term_primary'], -1, $number, 1, [-1,time()], $ext_object, getenv('TTC_APP_ID') );
                            $outputRender = $basePath . Constants::DETAIL_LIST_MORE;
                            break;
                        case Constants::DETAIL_CONTENT:
                            $view = $this->getView();
                            $fbId = getenv('FACEBOOK_APP_ID') ? getenv('FACEBOOK_APP_ID') : '354291241952603';
                            $fbPublisher = getenv('FACEBOOK_OG_PUBLISHER') ? getenv('FACEBOOK_OG_PUBLISHER') : 'https://www.facebook.com/tuoitrecuoi';
                            FrontendHelpers::initArticleHeader($detail, $view, env('FRONT_SITE_PATH'), 'Tuổi trẻ cười', getenv('FACEBOOK_OG_PUBLISHER'), getenv('FACEBOOK_APP_ID'));
                            /** @var Object|Article $contentType */
                            $contentType  = TtcZyzHelpers::getObjectType($detail['object_type']);

                            $detail['object_slug'] = str_replace('//', '/', $detail['object_slug']);
                            $detail['object_url'] = $contentType::buildPublicUrl($detail['object_slug'], $detail['id']);
                            $medias = ZyzHelpers::recurFetchMedia($detail['resources']);
                            if($detail['term_primary'] == getenv('TTC_TERM_BIEM_HOA') || $detail['term_primary'] == getenv('TTC_TERM_TRUYEN_TRANH')){
                                //get character
                                $character = z()->dbHelper->getCharacterById($detail['character_id']);
                                if (!empty($character)){
                                    $character['character_url'] = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                                }
                                $count_like_char = TtcHelpers::getCountLikeChars([$detail['character_id']], getenv('TTC_APP_ID'));
                                $detail['character'] = !empty($character) ? $character : [];
                                $detail['character']['like_character'] = !empty($count_like_char[$detail['character_id']]) ? $count_like_char[$detail['character_id']] : 0;
                                $avatar_base = !empty($character['character_avatar_base_url']) ? $character['character_avatar_base_url'] : getenv('VCC_RESIZE_CDN');
                                $avatar_path = !empty($character['character_avatar_path']) ? $character['character_avatar_path'] : '/ttc/source/img/mr_hai_cu_neo-1.png';
                                $avatar = $avatar_base . $avatar_path;
                                $detail['character']['avarta'] = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN') . '/ttc$2', $avatar);
                                $exclude_object['object'][] = $detail['id'];
                                $post = z()->dbHelper->getListByCharacter($detail['character_id'], 3, 1, array(-1, time()), $exclude_object);
                                if (!empty($post)) {
                                    $detail['character']['char_post'] = $post;
                                }
                            }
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
//                                preg_match('/\/ttc\/r\//', $detail['object_content'], $match);
//                                $detail['object_content'] = str_replace($match, '/ttc/i/s605/', $detail['object_content']);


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
                            // get object main term
                            $main_term = !empty($detail['object_terms']) ? self::getMainTerm($detail) : false;
                            // replace src image from local assets to cdn assets
//                            preg_match('/https?\:\/\/(?:[^\/?#]+)\/ttc/', $detail['object_content'], $match);
//                            $detail['object_content'] = str_replace($match, env('VCC_RESIZE_CDN') . '/ttc', $detail['object_content']);

                            regexContentTtc($detail['object_content'], $detail['object_url'], 'false', $detail);

                            // parse pageTitle
                            $str = '';
                            if (isset($main_term) && $main_term) {
                                $term = $main_term;

                                if (isset($term['parent']) && $term['parent']) {
                                    $term_arr = getTermFamily($term['parent'], [], 1);
                                }

                                $term_arr[0] = $term;
                                ksort($term_arr);
                                $term_arr = array_reverse($term_arr);

                                foreach ($term_arr as $k => $v) {
                                    $str .= ' - ' . $v['name'];
                                }
                            }
                            $title = strip_tags($detail['object_name']) . $str . ' - Tuổi Trẻ Cười';
                            // set variables to render to view
                            $render['detail'] = $detail;
                            $render['title'] = $title;

                            $termPrimary = isset($detail['term_primary']) ? $detail['term_primary'] : '';
                            $objId = isset($detail['id']) ? $detail['id'] : '';
                            $render['imgTracker'] = echoImageTracker($termPrimary, $objId);
                            switch ($detail['object_type']) {
                                case 'magazine':
                                    $outputRender = $basePath . 'detail_magazine';
                                    break;
                                default:
                                    $outputRender = $basePath . 'detail_article';
                                    break;
                            }
                            break;
                        default:
                            break;
                    }
                    echo $this->render($outputRender, $render);
                } else {
                    throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                }
            } else {
                throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
            }
        } else {
            echo '';
        }
    }

    /**
     * Get object main term
     *
     * @param $detail
     * @return array
     */
    protected function getMainTerm($detail)
    {
        $main_term = [];

        // if exist term_primary value
        if (!empty($detail['term_primary'])) {
            foreach ($detail['object_terms'] as $temp_term) {
                if ($temp_term['id'] == $detail['term_primary']) {
                    $main_term = $temp_term;
                    break;
                }
            }
        } elseif (!empty($detail['object_terms'][0])) {
            $main_term = $detail['object_terms'][0];
        }

        if (!empty($main_term['id'])) {
            $clean_term = z()->dbHelper->getTermById($main_term['id']);
            if(!empty($clean_term['description']))
            {
                $clean_term['name'] = $clean_term['description'];
                $main_term = $clean_term;
            }
        }

        return $main_term;
    }

    public function validate()
    {
        return true ;
    }

    public function params()
    {
        return [
            'choice'=> 'Choice',
            'number'=> 'Number',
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
     * @param $layout
     * @return int|null
     */
    public static function getColByLayout($layout)
    {
        if ($layout == ConstantObject::LAYOUT_DEFAULT || $layout == ConstantObject::LAYOUT_TWO_COL) {
            return 'detail';
        } elseif ($layout == ConstantObject::LAYOUT_ONE_COL) {
            return 'one';
        }
        return null;
    }


    /**
     * @param int $pageId
     * @param int $region
     * @throws \Exception
     */
    public static function renderPageBlockRegion(int $pageId, int $region)
    {
        $blocks = z()->dbHelper->getBlocksByPageRegion($pageId, $region);
        if ($blocks) {
            $renderObject= new BlockRenderWidget();
            $renderObject->workWithBlocks($blocks);
        }
    }
}