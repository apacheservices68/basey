<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 27/03/2019
 * Time: 14:40
 */
namespace template\mobile\ttc\blocks\ttc_mobile_utils;

use common\components\zyz\ZyzHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\S3Helper;
use zyz\s3_inteface\components\Widget;

class TtcMobileUtilsBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_utils';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $choice;
    public $displayType;

    public function setParams($params){
        $this->choice = !empty($params['choice']) ? $params['choice'] : '';
        $this->displayType = !empty($params['displayType']) ? $params['displayType'] : '';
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
            $this->setParams($params);
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/cdn/';
            try{
                $content = S3Helper::getObjectContent(S3Helper::key($this->getPages()));
                if(empty($content)){
                    $this->renderContent();
                }else{
                    switch ($this->choice) {
                        case Constants::CHOICE_TITLE_BAR:
                            switch ($this->displayType) {
                                case Constants::DISPLAY_CATEGORY:
                                case Constants::DISPLAY_CATEGORY_2:
                                    break;
                                case Constants::DISPLAY_DETAIL:
                                    break;
                            }
                            break;
                        default:
                            break;
                    }
                    $outputRender= $basePath . $this->choice . '_' . $this->displayType;
                    echo $this->render($outputRender, [
                        'content' => $content
                    ]);
                }
            }catch (\Exception $ex) {
                \Yii::error($ex->getMessage());
                $this->renderContent ();
            }
        }
    }

    protected function renderContent(){
        if (isset($this->block) && ($this->block != null)) {
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            if ($this->choice == Constants::CHOICE_TITLE_BAR){
                switch ($this->displayType){
                    case Constants::DISPLAY_CATEGORY:
                    case Constants::DISPLAY_CATEGORY_2:
                        if (q()->get('tslug')){
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
                        } else {
                            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
                        }
                        if (!empty($slug)) {
                            $term = z()->dbHelper->getTermBySlug($slug);
                        }
                        break;
                    case Constants::DISPLAY_DETAIL:
                        if (z()->id !== 'frontend') {
                            return true;
                        }
                        $id = (q()->get('id') && is_numeric(q()->get('id')) === true)  ? (int)q()->get('id') : 0;
                        if (!empty($id) && $id != 0){
                            $obj = z()->dbHelper->getObjectDetailById($id);
                            if (!empty($obj)){
                                $term = array();
                                if (!empty($obj) && is_array($obj)) {
                                    foreach ($obj['object_terms'] as $t) {
                                        if ($obj['term_primary'] == $t['id']) {
                                            $term = $t;
                                        }
                                    }
                                }
                            }
                        }
                        break;
                    default:
                        break;
                }
            }
            if ($this->displayType == Constants::DISPLAY_CATEGORY_2 || $this->displayType == Constants::DISPLAY_CHARACTER){
                $outputRender = !empty($this->displayType) ? $basePath . $this->choice . '_' . $this->displayType : '';
            } else {
                $outputRender = $basePath . $this->choice . '_default';
            }
            $term_detail = !empty($term) ? $term : '';
            echo $this->render($outputRender, [
                'term' => $term_detail
            ]);
        }
    }

    public function validate()
    {
        return true;
    }

    public function params()
    {
        return [
            'choice' => 'Choice',
            'displayType' => 'Display Type',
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