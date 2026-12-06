<?php
namespace backend\modules\resource\config;

use backend\modules\resource\components\UploadLocalStorage;
use yii\helpers\FileHelper;
use yii\helpers\Html;
use Yii;

class Constant
{
    const RESOURCE_FOLDER = '../resources/ttnew';
    const RESOURCE_ALIAS = 'ttnew';
    const RESOURCE_ALIAS_TCCT = 'ttct';
    const RESOURCE_ALIAS_TVO = 'tvo';
    const RESOURCE_RAW = 'r';
    const RESOURCE_I = 'i';
    const UPLOAD_MAX_FILE_SIZE = 1048576 * 500;
    const ALLOWED_UPLOAD_FILE_TYPES = "*.png;*.jpg;*.jpeg;*.gif;*.bmp;*.doc;*.xls;*.mp3;*.aac;*.wma;*.wav;*.flv;*.wmv;*.avi;*.mp4;*.m4v;*.mov;*.3gp;*.mts;*.mpg;*.docx;*.xlsx;*.pdf";

    /**
     * @return array
     */
    public static function getAllowServices()
    {
        // TODO: Implement getAllowServices() method.
        return [
            'image' => ['jpg', 'gif', 'png', 'bmp', 'jpeg'],
            'audio' => ['mp3', 'wma', 'wav'],
            'video' => ['flv', 'wmv', 'avi', 'mp4', 'mov', '3gp', 'mts', 'mpg'],
            'flash' => ['swf'],
            'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
            'file' => ['*'],
        ];
    }

    /**
     * @return array
     */
    public static function getMsgServices()
    {
        // TODO: Implement getMsgServices() method.
        return [
            'image' => t('backend', 'Image'),
            'audio' => t('backend', 'Audio'),
            'video' => t('backend', 'Video'),
            'document' => t('backend', 'Document'),
            'file' => t('backend', 'File'),
        ];
    }

    public static function renderMedia($res)
    {
        $creator = !empty($res->user) ? $res->user->username : 'N/A';
        $temp = explode('/', $res->path);
        $filename = $temp[count($temp) - 1];
        if ($res->type == 'image') {
            $url = getenv('STORAGE_URL').DIRECTORY_SEPARATOR.env('RESOURCE_ALIAS').DIRECTORY_SEPARATOR.self::RESOURCE_RAW. DIRECTORY_SEPARATOR.$res->path;
        } elseif ($res->type == 'video') {
            $url = '/img/video.png';
        } elseif ($res->type == 'audio') {
            $url = '/img/audio.png';
        } else {
            $url = '/img/files.png';
        }

        $response = '<div class="media"><div class="media-left"><a href="javascript:;" class="ad-click-event"><i class="fa fa-play-circle fa-9x"></i></a></div><div class="media-body"><div class="clearfix"><p><strong>' . $filename . '</strong></p>' . $creator . ' - ' . date('d M Y', $res->created_at) . '</div></div></div>';

        return $response;
    }

    public static function renderTextBoxResourcePath($data)
    {
        $url = getenv('STORAGE_URL'). DIRECTORY_SEPARATOR. env('RESOURCE_ALIAS'). DIRECTORY_SEPARATOR. self::RESOURCE_RAW. DIRECTORY_SEPARATOR. $data->path;
        return '<input type="text" class="pathResource form-control" onClick="this.select();" value="' . $url . '" />';
    }

    public static function getDataDefaultFormat($res, $taxonomy = 1)
    {
        $creator = !empty($res->user) ? $res->user->username : 'N/A';
        $isOwner = $res->creator == Yii::$app->user->id;
        $temp = explode('/', $res->path);
        $filename = $temp[count($temp) - 1];
        $baseUrl = getenv('RESOURCE_URL');
        $basePath = UploadLocalStorage::getResourceFolder();
        $alias = $taxonomy != 1 ? excl(self::getAlias($taxonomy)) : excl(env('RESOURCE_SUFFIX').env('RESOURCE_ALIAS'));
        if ($res->type == "image") {
            $url = $baseUrl . DIRECTORY_SEPARATOR. $alias. DIRECTORY_SEPARATOR. self::RESOURCE_RAW. DIRECTORY_SEPARATOR . $res->path;
            $path = $basePath . DIRECTORY_SEPARATOR . $res->path;
            $resize = [
                'raw' => $baseUrl . DIRECTORY_SEPARATOR. $alias. DIRECTORY_SEPARATOR. self::RESOURCE_RAW. DIRECTORY_SEPARATOR . $res->path,
                '1280' => $baseUrl . "i/s1280/" . $res->path,
                '626' => $baseUrl . "i/s626/" . $res->path,
                '440' => $baseUrl . "i/s440/" . $res->path,
                '146' => $baseUrl . "i/s146/" . $res->path,
            ];
            $defaultSettings = [
                'position' => 'center',
                'size' => 'raw',
                'slideshow' => true,
                'box' => true,
                'poster' => false,
            ];
        } else {
            $url = $baseUrl . DIRECTORY_SEPARATOR. $alias. DIRECTORY_SEPARATOR. self::RESOURCE_RAW. DIRECTORY_SEPARATOR . $res->path;
            $path = $basePath . DIRECTORY_SEPARATOR . $res->path;
            $resize = [];
            $defaultSettings = [
                'fileThumb' => ''
            ];
        }

        if (file_exists($basePath .DIRECTORY_SEPARATOR . $res->path)) {
            $mineType = FileHelper::getMimeTypeByExtension($basePath . DIRECTORY_SEPARATOR . $res->path);

            if ($mineType === null) {
                if (strrpos($res->path, ".mp4") !== false) {
                    $mineType = "video/mp4";
                } else {
                    $mineType = 'file/unknown';
                }
            }
        } else {
            $mineType = self::getMimeTypeByEnv($url);
            #$mineType = 'file/unknown';
        }

        $data = [
            'id' => $res->id,
            'url' => $url,
            'name' => $filename,
            'title' => $res->name,
            'description' => $res->body,
            'created_at' => date('d M Y', $res->created_at),
            'type' => $mineType,
            'created_by' => $creator,
            'settings' => $defaultSettings,
            'resize' => $resize,
            'isOwner' => $isOwner
        ];
        if ($res->isNewRecord && (getenv('APP_ENV')==='production') ) {
            $allow_max_file_size = 1024 * self::UPLOAD_MAX_FILE_SIZE;
            $is_allow_file_size = false;
            if (file_exists($basePath . DIRECTORY_SEPARATOR . $res->path)) {
                $file_size = filesize($basePath . DIRECTORY_SEPARATOR. $res->path);
            }
            if ($file_size >= $allow_max_file_size) {
                $is_allow_file_size = true;
            }
            if ($is_allow_file_size) {
                $res_tmp['resource_path'] = $res->path;
                $res_tmp['file_size'] = !empty($file_size) ? $file_size : 0;
                $send = serialize(array('data' => $data , 'basePath' => $basePath , 'res' => $res_tmp,'action' => 0));
            }
        }
        return $data;
    }

    public static function getMimeTypeByEnv($url = "")
    {
        $return = 'image/jpg';
        # Error case
        if ($url == "") {
            return $return;
        }
        preg_match("/https?\:\/\/[\w\.\_\-]+\/(ttnew|ttct|tvo|ttc)\//", $url, $tmp_object);
        $domain = $tmp_object[0];
        if (!(getenv('APP_ENV')==='production')) {
            if (getenv('STORAGE_URL') === $domain) {
                $typeInt = @exif_imagetype($url);
                if ($typeInt) {
                    switch ($typeInt) {
                        case IMG_GIF:
                            $return = 'image/gif';
                            break;
                        case IMG_JPG:
                            $return = 'image/jpg';
                            break;
                        case IMG_JPEG:
                            $return = 'image/jpeg';
                            break;
                        case IMG_PNG:
                            $return = 'image/png';
                            break;
                        case IMG_WBMP:
                            $return = 'image/wbmp';
                            break;
                        case IMG_XPM:
                            $return = 'image/xpm';
                            break;
                        default:
                            $return = 'file/unknown';
                    }
                }
            }
        }
        return $return;
    }

    public static function getFilePath($file)
    {
        return getenv('RESOURCE_URL') . '/' . env('RESOURCE_ALIAS_PREFIX') . '/' . env('RESOURCE_ALIAS') . '/' . self::RESOURCE_RAW . '/' . $file;
    }

    public static function getAlias($taxonomy)
    {
        switch ($taxonomy) {
            case 2:
                return env('RESOURCE_SUFFIX'). self::RESOURCE_ALIAS_TCCT;
            case 3:
                return env('RESOURCE_SUFFIX'). self::RESOURCE_ALIAS_TVO;
            default:
                return env('RESOURCE_SUFFIX'). env('RESOURCE_ALIAS');
        }
    }
}