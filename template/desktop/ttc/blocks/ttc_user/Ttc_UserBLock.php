<?php
/**
 * Created by QuocHoi.
 * Date: 15/03/2019
 * Time: 10:13
 */

namespace template\desktop\ttc\blocks\ttc_user;
use common\components\zyz\ZyzHelpers;
use yii\base\Widget;
use template\constants\ttc\TtcConstants;
use yii\web\NotFoundHttpException;

class Ttc_UserBLock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_user';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';
    public $title;
    public $choice;
    public $number;
    public $numobj= 3;
    public $page_number = 1;
    public function setParams($params){
        $this->title = isset($params['title']) ? $params['title'] : '';
        $this->choice = isset($params['choice']) ? $params['choice'] : 'list';
        $this->number = isset($params['number']) ? $params['number'] : 4;
    }

    public function run()
    {
        $this->renderContent();
    }
    protected function renderContent()
    {
        if (isset($this->block) && ($this->block != null)) {
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);
            $page = q()->get('page_number', 1);
            $hasNextPage = true;
            switch ($this->choice) {
                case Constants::LEFT_PROFILE:
                    if (!empty($_COOKIE["infoUser"])) {
                        echo $this->render(Constants::LEFT_PROFILE);
                    }else{
                        throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                    }
                    break;
                case  Constants::DETAIL_PROFILE:
                    if (!empty($_COOKIE["infoUser"])) {
                        $infoUser = json_decode(base64_decode($_COOKIE['infoUser']), true);
                        $idUser =$infoUser['member_id'];
                        $list = z()->dbHelper->getListByMember($idUser, $this->numobj,$page, [0, time()], [], getenv('TTC_APP_ID'));
                        $list = !empty($list) ? $list : '';
                        $size= count($list);
                            if ($size === 0) {
                                $hasNextPage = false;
                            }
                            if (!q()->isAjax && $this->page_number == 1) {
                                echo $this->render(Constants::DETAIL_PROFILE, [
                                    'list' => $list,
                                    'hasNextPage' => $hasNextPage,
                                ]);
                            } else {
                                return z()->controller->asJson([
                                    'data' => z()->controller->renderPartial($basePath . Constants::DETAIL_SEND, [
                                        'list' => $list,
                                    ]),
                                    'page_number' => $page,
                                    'hasNextPage' => $hasNextPage
                                ]);
                            }
                   }else{
                        throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
                   }
                    break;
                default:
                    echo "";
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
