<?php
/**
 * @author quocdaijr
 * @time 17:21, 14/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_utils;

use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use ttc\modules\comment\components\helpers\CommentHelper;
use ttc\modules\contribute\constants\Constant;
use zyz\s3_inteface\components\Widget;
use zyz\s3_inteface\components\S3Helper;

class TtcUtilsBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_utils';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $choice;
    public $tag_ids;
    public $displayType;
    public $type_suggest_bar;
    public $thread_pos_id;
    public $tag_pos_id;
    public $term_id;
    public function setParams($params){
        $this->choice = !empty($params['choice']) ? $params['choice'] : 'suggest_bar';
        $this->tag_ids = !empty($params['tag_ids']) ? $params['tag_ids'] : '';
        $this->displayType = !empty($params['displayType']) ? $params['displayType'] : 'homepage';
        $this->type_suggest_bar = !empty($params['type_suggest_bar']) ? $params['type_suggest_bar'] : 'type_tag';
        $this->thread_pos_id = !empty($params['thread_pos_id']) ? $params['thread_pos_id'] : '';
        $this->tag_pos_id = !empty($params['tag_pos_id']) ? $params['tag_pos_id'] : '';
        $this->term_id = !empty($params['term_id']) ? $params['term_id'] : '';
    }
    public function getPages()
    {
        return array($this->page, $this->block);
    }

    public function run()
    {
      $this->renderContent();
    }

    protected function renderContent()
    {
        if (isset($this->block) && ($this->block != null)) {
            //Start working with tto_utils here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $results = null;
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            $arr_li = array();
            $arr_Title = array();
            $link = \Yii::$app->request->getUrl();
            switch ($this->choice) {
                case Constants::CHOICE_SUGGEST_BAR:

                    if ($this->type_suggest_bar == Constants::TYPE_TAG) {
                        $strTag = is_string($this->tag_ids) ? $this->tag_ids : '';

                        $arrTagId = explode(',', $strTag);
                        $arrTag = array();

                        foreach ($arrTagId as $key => $value) {
                            $tag = z()->dbHelper->getTagById($value);
                            if (!empty($tag)) {
                                $tagName = $tag['tag_name'];
                                $tagLink = renderLink(toSlug($tagName), PageConstant::PAGE_PREFIX_TAG) . '-' . $tag['id'] . '.html';
                                $arrTag[$key]['tag_link'] = $tagLink;
                                $arrTag[$key]['tag_name'] = $tagName;
                            }
                        }
                        $results = $arrTag;
                    } else if ($this->type_suggest_bar == Constants::TYPE_THREAD) {
                        $id_thread_pos = !empty($this->thread_pos_id) ? $this->thread_pos_id : 0;
                        $list_thread = TtcHelpers::getListThreadByIdFromService($id_thread_pos);
                        $arrThread = [];
                        if (!empty($list_thread)) {
                            foreach ($list_thread as $key => $val) {
                                $name = $val['name'];
                                $arrThread[$key]['tag_link'] = renderLink(TtcHelpers::to_slug($name), TtcConstants::PAGE_PREFIX_EVENT) . '-' . $val['id'] . '.html';
                                $arrThread[$key]['tag_name'] = $val['name'];
                            }
                        }
                        $results = $arrThread;
                    } else if ($this->type_suggest_bar == Constants::TYPE_TAG_POS) {
                        $id_tag_pos = !empty($this->tag_pos_id) ? $this->tag_pos_id : 0;
                        $list_tag = z()->dbHelper->getListTagByPos($id_tag_pos);
                        $arrTag = [];
                        if (!empty($list_tag)) {
                            foreach ($list_tag as $key => $val) {
                                $name = $val['tag_name'];
                                $arrTag[$key]['tag_link'] = renderLink(toSlug($name), PageConstant::PAGE_PREFIX_TAG) . '-' . $val['id'] . '.html';
                                $arrTag[$key]['tag_name'] = $val['tag_name'];
                            }
                        }
                        $results = $arrTag;
                    }
                    $outputRender = !empty($this->displayType) ? $basePath . $this->choice . '_' . $this->displayType : '';
                    switch ($this->displayType) {
                        case Constants::DISPLAY_TERM:
                            $term = TtcHelpers::printTermObj($this->term_id);
                            $Icons= TtcHelpers::getIconById($this->term_id);
                            $list = !empty($results) ? $results : array();
                            $arrTerm = [
                                'link' => !empty($term['slug']) ? $term['slug'] : "",
                                'name' => !empty($term['name']) ? $term['name'] : "",
                                'icon' => $Icons
                            ];
                            echo $this->render($outputRender, ['arrTerm' => $arrTerm,
                                'list' => $list
                            ]);
                            break;
                        case Constants::DISPLAY_HOTTAG:
                            $list = !empty($results) ? $results : array();
                            echo $this->render($outputRender, ['arrli' => $arr_li,
                                'list' => $list
                            ]);
                            break;
                        case Constants::DISPLAY_FOR_SLUG:
                            if (q()->get('tslug')) {
                                $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                            } else {
                                $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                            }
                            $slugCat = str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
                            $Urlpatch = preg_replace('/(\/.*)\/(.*)/m', '$1', $link);;
                            $term_post = $this->gTermbySlug($Urlpatch);
                           if(q()->get('slug')=='post'){
                              if(!empty($term_post[0])){
                                  $Icons= TtcHelpers::getIconById($term_post[0]['id']);
                                  $arr_Title = ['link' => $term_post[0]['slug'], 'name' => $term_post[0]['name'], 'icon' => $Icons];
                                  $list = !empty($results) ? $results : array();
                                  echo $this->render($outputRender, [
                                      'cat' => true,
                                      'arrTitle' => $arr_Title,
                                      'list' => $list
                                  ]);
                              }
                           }else if(q()->get('slug')=='post-video'){
                               if(!empty($term_post[0])){
                                   $Icons= TtcHelpers::getIconById($term_post[0]['id']);
                                   $arr_Title = ['link' => $term_post[0]['slug'], 'name' => $term_post[0]['name'], 'icon' => $Icons];
                                   $list = !empty($results) ? $results : array();
                                   echo $this->render($outputRender, [
                                       'cat' => true,
                                       'arrTitle' => $arr_Title,
                                       'list' => $list
                                   ]);
                               }
                           }
                            if (!empty($slugCat)) {
                                $term = z()->dbHelper->getTermBySlug($slugCat);
                                if ($term) {
                                        $_term = TtcHelpers::printTermObj($term['id']);
                                        $Icons= TtcHelpers::getIconById($term['id']);
                                        $arr_Title = ['link' => $_term['slug'], 'name' => $_term['name'], 'icon' => $Icons];
                                        $childTerm = $link;
                                        $list = !empty($results) ? $results : array();
                                        echo $this->render($outputRender, [
                                            'cat' => true,
                                            'child' => $childTerm,
                                            'arrTitle' => $arr_Title,
                                            'list' => $list
                                        ]);
                                }
                            }
                        break;
                    default:
                          break;
                }
            }
        }
    }

    public function gTermbySlug($Urlpatch){
        $terms = TtcHelpers::getListTerms();
        $term = [];
        if (isset($terms)) {
            foreach ($terms as $item) {
                $item['slug'] = preg_replace('/((.*?)\/(.*?)\/|(ttc\/))/', '/', $item['slug']);
                $item['name'] = preg_replace('/(.*\|\s?)/m', '', $item['name']);
                if ($item['slug'] == $Urlpatch) {
                    array_push($term, $item);
                }
            }
        }
        return $term;
    }
    public function validate()
    {
        return true;
    }

    public function params()
    {
        return [
            'choice' => 'Choice',
            'type_suggest_bar' => 'Type Suggest Bar',
            'tag_ids' => 'Tag Ids',
            'tag_pos_id' => 'Tag Position Id',
            'thread_pos_id' => 'Thread Position Id',
            'displayType' => 'Display Type',
            'term_id'=>'Chọn Id Term',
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