<?php
namespace backend\modules\resource\components;

use backend\modules\resource\models\Resource;
use backend\modules\resource\config\Constant;
use Throwable;
use yii\db\ActiveRecord;
use yii\db\StaleObjectException;

/**
 * Class ResourceJaxWidget
 *
 * @version 1.0
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package backend\modules\resource\components
 */
class ResourceJaxWidget extends \yii\base\Widget
{
    /**
     * @var mixed
     */
    private $visible = true;
    /**
     * @var array|mixed|null
     */
    public $id;

    /**
     * @var
     */
    public $tax;

    const PLAYER_APP = 'ttnew';
    
    const PLAYER_SITE_PATH = '//player.tuoitrenews.vn';

    /**
     * @param string $value
     * @return mixed
     */
    public function __get($value)
    {
        return $this->$value;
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
    }

    /**
     * @return string|void
     */
    public function run()
    {
        if ($this->visible) {
            try {
                $this->renderContent();
            } catch (StaleObjectException $e) {

            } catch (Throwable $e) {

            }
        }
    }


    /**
     * @throws Throwable
     * @throws StaleObjectException
     */
    protected function renderContent()
    {
        $res = Resource::find()->with("user")->where(['id'=>$this->id])->one();
        $mode = q()->post("mode");
        if ((string)$mode == 'update') {
            $title = trim(q()->post('title', ''));
            $description = trim(q()->post('description', ''));
            $rename = q()->isPost ? true : false;
            if ((string)$title != '') {
                // prevent script injection on title and description
                $title = htmlentities($title);
                $description = htmlentities($description);
//                $title = strtolower(HtmlPurifier::process($title));
//                $description = HtmlPurifier::process($description);

                $newFileName = UploadLocalStorage::parseFilename($title);
                $oldFileName = UploadLocalStorage::parseFilename($res->name);

                if ($rename != false && $newFileName != $oldFileName) {

                    // check if new file name is existed
                    while (file_exists(UploadLocalStorage::getResourceFolder($this->tax). DIRECTORY_SEPARATOR . str_replace((string)$oldFileName, (string)$newFileName, $res->path))) {
                        $newFileName .= "-" . rand(10, 99);
                    }
                    $arrLink = explode('/',$res->path);
                    $name = explode('-',$arrLink[count($arrLink)-1]);
                    $nameReplace = $newFileName."-".$name[count($name)-1];
                    $nameReplace = str_replace($arrLink[count($arrLink)-1],$nameReplace,$res->path);

//                    $newBasePath = str_replace((string)$oldFileName, (string)$newFileName, $res->path);
                    $newPath = UploadLocalStorage::getResourceFolder($this->tax) . DIRECTORY_SEPARATOR . $nameReplace;
                    $oldPath = UploadLocalStorage::getResourceFolder($this->tax) . DIRECTORY_SEPARATOR . $res->path;

                    if ($res->type != 'video') {
                        if (rename($oldPath, $newPath)) {
                            $res->path = $nameReplace;
                        };
                    }
                }

                // save other file information
                $res->name = $title;
                $res->body = $description;
                $res->save();
                echo json_encode(Constant::getDataDefaultFormat($res, $this->tax));
            } else {
                echo json_encode([]);
            }
        } else if ($mode == "delete") {
            $allowedTime = strtotime(env('RESOURCE_REM_IGNORE_TIMEOUT'));

            if ($res->creator == z()->user->id && $res->created_at > $allowedTime) {
                $id = $res->id;
                if(Resource::deleteAll(['id' => $id])){
                    \Yii::info("Delete resource ". $id , 'RESOURCE_MODULES');
                }else{
                    \Yii::error("Delete resource ". $id .' failed', 'RESOURCE_MODULES');
                }
                echo json_encode(true);
            } else {
                echo json_encode(false);
            }
        } else {
            echo json_encode(Constant::getDataDefaultFormat($res, $this->tax));
        }
    }
}