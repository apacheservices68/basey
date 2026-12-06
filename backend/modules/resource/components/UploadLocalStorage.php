<?php
namespace backend\modules\resource\components;

use backend\modules\resource\config\Constant;
use yii\base\Exception;
use yii\helpers\FileHelper;

/**
 * Class UploadLocalStorage
 *
 * @version 1.0
 * @package backend\modules\resource\components
 */
class UploadLocalStorage
{

    public $max_file_size = Constant::UPLOAD_MAX_FILE_SIZE;
    public $allow_types = array();

    /**
     * UploadLocalStorage constructor.
     * @param float|int $max_file_size
     */
    public function __construct($max_file_size = Constant::UPLOAD_MAX_FILE_SIZE)
    {
        $allow_types = str_replace('*.', '', Constant::ALLOWED_UPLOAD_FILE_TYPES);
        $allow_types_arr = explode(';', $allow_types);

        $this->max_file_size = $max_file_size;
        $this->allow_types = $allow_types_arr;
    }

    /**
     * @param int $taxonomy
     * @return string
     */
    public static function getResourceFolder($taxonomy = 1)
    {
        $alias = env('RESOURCE_SUFFIX') . env('RESOURCE_ALIAS');
        if ($taxonomy != 1) {
            $alias = Constant::getAlias($taxonomy);
        }
        return \Yii::getAlias('@storage'). DIRECTORY_SEPARATOR. $alias. DIRECTORY_SEPARATOR .Constant::RESOURCE_RAW;
    }

    /**
     * @param $file
     * @param int $taxonomy
     * @return array|string[]
     * @throws Exception
     */
    public function uploadSingleFile($file, $taxonomy = 1)
    {
        // read more: CFileHelper
        $fileExtension = strtolower($file->extension);
        $fileName = self::parseFilename(str_replace('.' . $fileExtension, '', $file->name)) . '-' . time();

        if ($file->size > $this->max_file_size) {
            $allow_size = $this->max_file_size / (1024 * 1024);
            return ['error', t('backend', 'File size is larger than allowed size : ') . $allow_size . ' MB'];
        }

        if (!empty($this->allow_types) && !in_array($fileExtension, $this->allow_types)) {
            return ['error', t('backend', 'File extension is not allowed!')];
        }

        // folder for uploaded files
        $folder = date('Y') . DIRECTORY_SEPARATOR . date('m') . DIRECTORY_SEPARATOR . date('d') . DIRECTORY_SEPARATOR;
        if (!is_dir(self::getResourceFolder($taxonomy) . DIRECTORY_SEPARATOR . $folder)) {
            FileHelper::createDirectory(self::getResourceFolder($taxonomy) . DIRECTORY_SEPARATOR . $folder , 0777, true);
        }

        // check file is exist
        while (file_exists(
            self::getResourceFolder($taxonomy). DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $fileName . '.' . $fileExtension
        )) {
            $fileName .= rand(10, 99);
        }

        // init file path
        $path =  $folder . $fileName. '.' . $fileExtension;
        if ($file->saveAs(self::getResourceFolder($taxonomy). DIRECTORY_SEPARATOR . $path)) {
//            if(env('APP_ENV') == 'staging' && env('APP_ID_TRACKER') == 15){
//                @$this->syncCdn($path);
//            }
            return ['success', $path, $fileName];
        } else {
            return ['error', t('backend', 'Error while Uploading. Try again later.')];
        }
    }

//    public function syncCdn($path)
//    {
//
//        $s3 = CdnHelper::initS3();
//        $full_path = \Yii::getAlias('@storage').'/'.env('RESOURCE_ALIAS').'/'.\common\components\resource\Constant::RESOURCE_RAW .'/'.$path;
//        $dir_need_tobe_scan = preg_replace('/^(.*\/)[\w_+-.]+$/', '$1', $full_path);
//        $files = CdnHelper::scanDirV1($dir_need_tobe_scan,'scan_rs',env('RESOURCE_ALIAS'));
//        $need_to_put = [];
//        foreach($files as $k => $v){
//            $key = str_replace(env('RESOURCE_DIR').'/', '',$v);
//            if(preg_match('/index\.html$/' , $v)){
//                if(!$s3->doesObjectExist(env('VCC_BUCKET_RS'), $key)){
//                    $need_to_put[] = $v;
//                }
//            }
//        }
//        if(!$s3->doesObjectExist(env('VCC_BUCKET_RS') , $path)){
//            $need_to_put[count($need_to_put)] = $full_path;
//        }
//
//        if(isQueueEnable()){
//            $exchange = CacheConstant::EXCHANGE_BACKEND;
//            $key = 'zyz.backend.cdn.put.rs';
//            foreach($need_to_put as $put){
//                @z()->queue->pub(serialize([1 => $put]), $exchange, $key, false);
//            }
//        }
//    }

    /**
     * @param $string
     * @param string $replace
     * @return false|string
     */
    public static function parseFilename($string, $replace = '-')
    {
        $string = strtolower(self::stripVietnamese($string));

        //replace / and . with white space
        $string = preg_replace("/[\\/\\.]/", " ", $string);
        $string = preg_replace("/[^a-z0-9_\\s-]/", "", $string);

        //remove multiple dashes or whitespaces
        $string = preg_replace("/[\\s-]+/", " ", $string);

        //convert whitespaces and underscore to $replace
        $string = preg_replace("/[\\s_]/", $replace, $string);

        //limit the slug size
        $string = substr($string, 0, 100);

        //slug is generated
        return $string;
    }

    /**
     * @param $str
     * @return string|string[]|null
     */
    public static function stripVietnamese($str)
    {
        $unicode = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
            'A' => 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',
            'D' => 'Đ',
            'E' => 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',
            'I' => 'Í|Ì|Ỉ|Ĩ|Ị',
            'O' => 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',
            'U' => 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ứ|Ữ|Ự',
            'Y' => 'Ý|Ỳ|Ỷ|Ỹ|Ỵ',
        );

        // http://www.regular-expressions.info/unicode.html
        // remove all character intended to be combined with another character
        // E.g. accents, umlauts, enclosing boxes, etc.
        // Note: to debug this error. You can try with this function to show all unicode character.
        //       preg_match_all('/\p{L}+/u', $str, $arr)
        //       var_dump($arr);
        $str = preg_replace('/\p{M}/u', '', $str);
        foreach ($unicode as $nonUnicode => $uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }
        return $str;
    }

    /**
     * @param $path
     * @return bool
     */
    public function deleteImageUpload($path)
    {
        if(file_exists(self::getResourceFolder(). DIRECTORY_SEPARATOR . $path))
        {
            @unlink(self::getResourceFolder(). DIRECTORY_SEPARATOR . $path);

            return true;
        }
        return false;
    }
}