<?php
/**
 * Created by PhpStorm.
 * User: thanhdanpc
 * Date: 27/09/2018
 * Time: 13:35
 */
namespace template\desktop\ttc\blocks\preview_ttc;

use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use yii\base\Widget;
use common\widgets\BlockRenderWidget;
use yii\web\HttpException;

class PreviewTTCBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id = 'preview_ttc';
    public $block = null;
    public $errors = [];
    public $page = null;
    public $layout_asset = '';
    public $choice;

    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->choice = isset($params['choice']) ? $params['choice'] : '';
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
            $this->setParams($params);

            $render = []; $outputRender = '';
            $basePath = '@template/desktop/ttc/blocks/'.$this->id.'/views/';
            $random_key = q()->get('random_key');
            $detail = z()->dbHelper->getObjectWithRandomKey($random_key);
            if ($detail) {
                if ($detail['term_primary']) {
                    // render block hightlight by term_primary of object
                    $render['term'] = z()->dbHelper->getTermById($detail['term_primary']);

                }
                $render['detail'] = $detail;
            }

            switch ($this->choice){
                case Constants::PREVIEW_CONTENT_ARTICLE:
                    regexContentTtc($detail['object_content'], '', 'true');
                    $outputRender = $basePath .'default'.'/'.'_content_article'; // default detail 2 col
                    break;
                case Constants::PREVIEW_TITLE_TERM:
                    $term = TtcHelpers::printTermObj($render['term']['id']);
                    if(in_array($term['slug'], $this->getArrNameTNews())){
                        $term_news = TtcHelpers::getListTermsByParent(getenv('TTC_TERM_TIN_TUC'));
                        $Icons= TtcHelpers::getIconById(getenv('TTC_TERM_TIN_TUC'));
                        $arr_Title = ['link' => '/tin-tuc', 'name' => 'Tin ...Tức Cười', 'icon' => $Icons];
                        $childTerm = $term['slug'];
                        $list = !empty($results) ? $results : array();
                        $render['child'] = $childTerm;
                        $render['arrTitle'] = $arr_Title;
                        $render['list'] = $list;
                        $render['arrli'] = !empty($term_news) ? $term_news : '';
                    }else if($term['slug']=='/biem-hoa') {
                        $Icons = TtcHelpers::getIconById(getenv('TTC_TERM_BIEM_HOA'));
                        $arr_Title = ['link' => '/biem-hoa', 'name' => 'Biếm Họa', 'icon' => $Icons];
                        $list = !empty($results) ? $results : array();
                        $render['arrTitle'] = $arr_Title;
                        $render['list'] = $list;
                        $render['arrli'] = !empty($term_news) ? $term_news : '';
                    }
                    $outputRender = $basePath .'title_term'; // title term
                    break;
            }
            echo $this->render($outputRender, $render);
        } else {
            echo '';
        }

    }

    public function getArrNameTNews(){
        $term_news = TtcHelpers::getListTermsByParent(getenv('TTC_TERM_TIN_TUC'));
        $result =[];
        foreach ($term_news as $item){
            array_push($result,$item['slug']);
        }
        return $result;
    }

    public function params()
    {
        return [
            'choice'=> 'Choice',
        ];
    }

    public function validate()
    {
        return true ;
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