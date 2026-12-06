<?php


namespace backend\modules\resource\components;


use backend\modules\resource\config\Constant;
use backend\modules\resource\models\Resource;
use backend\modules\resource\models\ResourceSearch;
use yii\base\Exception;
use yii\base\Widget;
use yii\helpers\FileHelper;
use yii\helpers\Json;
use yii\web\Response;
use yii\web\UploadedFile;

class ResizeWidget extends Widget
{
    /**
     * @var mixed
     */
    private $visible = true;
    /**
     * @var array|mixed|null
     */
    private $layout;

    /**
     * @var
     */
    public $img;


    public function init()
    {
    }

    /**
     * @return string|void
     */
    public function run()
    {
        if ($this->visible) {
            $this->renderContent();
        }
    }


    /**
     * @throws Exception
     */
    protected function renderContent()
    {
        if(q()->isAjax)
        {
            $taxonomy = 1;
            $raw_file = !empty((UploadedFile::getInstanceByName('image'))) ? (array)(UploadedFile::getInstanceByName('image')) : '';
            $file = !empty($raw_file) ? base64_encode(file_get_contents($raw_file['tempName'])) : '';
            $data = base64_decode($file);
            $folder = $_POST['pathRes'];
            $image = $_POST['name_image'];

            $folder_resource = UploadLocalStorage::getResourceFolder() . DIRECTORY_SEPARATOR . $folder;

            if (!is_dir($folder_resource)) {
                FileHelper::createDirectory($folder_resource, 0777, true);
            }
            $path =  $folder_resource . $image;

            file_put_contents($path,$data);
            $name = substr($image, 0, strpos($image, '.'));
            if ($this->checkImage($name)) {
                $model = Resource::findOne(['name' => $name]);
                $model->name = $name;
                if ($model->save()) {
                    $thumb = getenv('STORAGE_URL').DIRECTORY_SEPARATOR.Constant::getAlias($taxonomy). DIRECTORY_SEPARATOR. Constant::RESOURCE_RAW. DIRECTORY_SEPARATOR. $image;
                    $html_render = z()->controller->renderPartial('@backend/modules/resource/views/v1/_render.php', ['model' => $model, 'thumb'=>$thumb]);
                    $data = Constant::getDataDefaultFormat($model);
                    $response = ['render' => $html_render, 'data' => $data];
                    echo Json::encode(['files' => [$response]]);
                }
            } else {
                $model = new Resource();
                $model->name = substr($image, 0, strpos($image, '.'));
                $model->body = ' ';
                $model->path = $folder . $image;
                $model->type = 'image';

                if($model->save(true)){
                    $thumb = getenv('STORAGE_URL').DIRECTORY_SEPARATOR.Constant::getAlias($taxonomy). DIRECTORY_SEPARATOR. Constant::RESOURCE_RAW. DIRECTORY_SEPARATOR. $image;
                    $html_render = z()->controller->renderPartial('@backend/modules/resource/views/v1/_render.php', ['model' => $model, 'thumb'=>$thumb]);
                    $data = Constant::getDataDefaultFormat($model);
                    $response = ['render' => $html_render, 'data' => $data];
                    echo Json::encode(['files' => [$response]]);
                }
            }
        }else{
            z()->controller->layout = '@backend/views/layouts/blank';
            echo $this->render('resize',[

            ]);
        }

        return '';
    }

    /**
     * @param $name
     * @return bool
     */
    public function checkImage($name)
    {
        $model = Resource::findOne(['name' => $name]);
        if ($model !== null) {
            return true;
        } else {
            return false;
        }
    }
}