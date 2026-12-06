<?php
namespace backend\modules\resource\components;

use backend\modules\resource\config\Constant;
use backend\modules\resource\models\Resource;
use yii\base\Exception;
use yii\helpers\Json;
use yii\web\UploadedFile;

/**
 * Class UploadResourceWidget
 *
 * @version 1.0
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package backend\modules\resource\components
 */
class UploadResourceWidget extends \yii\base\Widget
{
    const ALLOWED_UPLOAD_FILE_TYPES_NOT_VIDEO = "*.png;*.jpg;*.jpeg;*.gif;*.bmp;*.doc;*.xls;*.mp3;*.aac;*.wma;*.wav;*.docx;*.xlsx;*.pdf";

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
    public $tax;

    /**
     * @var
     */
    public $no_video;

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

    /**
     *
     */
    public function init()
    {
    }

    /**
     * @return string|void
     * @throws Exception
     */
    public function run()
    {
        if ($this->visible) {
            $this->renderContent();
        }
    }


    /**
     * @return string
     * @throws Exception
     */
    protected function renderContent()
    {
        if(q()->isAjax)
        {
            $model = new Resource();
            $file = UploadedFile::getInstance( $model, 'path');
            $raw_file = !empty($_FILES['Resource']) ? $_FILES['Resource'] : [];

            if(empty($file))
                return Json::encode(['files' => [['error' => z()->controller->renderPartial('_error.php', ['error' => 'Can not upload this file!'])]]]);

            if(!$file->getHasError())
            {
                if ($this->no_video) {
                    $fileExtension = strtolower($file->extension);
                    $allow_types = str_replace('*.', '', self::ALLOWED_UPLOAD_FILE_TYPES_NOT_VIDEO);
                    $allow_types_arr = explode(';', $allow_types);
                    if (!empty($allow_types_arr) && !in_array($fileExtension, $allow_types_arr)) {
                        return Json::encode(['files' => [['error' => z()->controller->renderPartial('_error.php', ['error' => t('backend', "File video can't upload in here!")])]]]);
                    }
                }
                $local_upload = new UploadLocalStorage();
                $result = $local_upload->uploadSingleFile($file, $this->tax);

                if(isset($result[0]) && $result[0]== 'success')
                {
                    $model->name = substr($file->name, 0, strpos($file->name, '.'));
                    $model->body = '';
                    $model->path = $result[1];
                    $model->type = substr($file->type, 0, strpos($file->type, '/'));
                    if($model->save(true)){
                        $thumb = getenv('RESOURCE_URL').DIRECTORY_SEPARATOR.excl(Constant::getAlias($this->tax)). DIRECTORY_SEPARATOR. Constant::RESOURCE_RAW. DIRECTORY_SEPARATOR. $result[1];
                        $html_render = z()->controller->renderPartial('@backend/modules/resource/views/v1/_render.php', ['model' => $model, 'thumb'=>$thumb]);
                        $data = Constant::getDataDefaultFormat($model);
                        echo Json::encode(['files' => [['render' => $html_render, 'data' => $data]]]);
                    }
                } else if(isset($result[0]) && $result[0] == 'error') {
                    echo Json::encode(['files' => [['error' => z()->controller->renderPartial('@backend/modules/resource/views/v1/_error.php', ['error' => $result[1]])]]]);
                } else {
                    echo Json::encode(['files' => [['error' => z()->controller->renderPartial('@backend/modules/resource/views/v1/_error.php', ['error' => 'internal error #' . $file->name])]]]);
                }
            } else {
                switch ($file->getHasError()) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $message = 'file too large (limit of ' . ini_get('upload_max_filesize') . 'B).';
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $message = 'file upload was not completed.';
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $message = 'zero-length file uploaded.';
                        break;
                    default:
                        $message = 'internal error #' . $file->error;
                        break;
                }
                echo Json::encode(['files' => [['error' => z()->controller->renderPartial('@backend/modules/resource/views/v1/_error.php', ['error' => $message])]]]);
            }
        }

        return '';
    }

}