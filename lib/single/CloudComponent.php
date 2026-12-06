<?php
namespace lib\single;

use Aws\Credentials\Credentials;
use Aws\Exception\MultipartUploadException;
use Aws\S3\MultipartUploader;
use Aws\S3\S3Client;
use yii\base\Component;
use yii\helpers\FileHelper;

/**
 * Created by PhpStorm.
 *
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @version 1.0
 * @packages Cdn , cloud migration helpers
 */

class CloudComponent extends Component
{
    const DEFAULT_LIMIT = 10800; // 60 seconds for checker


    /**
     * @param null $d
     * @param string $mode
     * @param null $alias
     * @param bool $append_index
     * @return null
     */
    public static function scanDirV1($d = null , $mode = 'scan_asset' , $alias = null , $append_index = true)
    {
        $only = ['*.jpg','*.png','*.gif','*.js','*.css','*.eot','*.svg','*.ttf','*.woff','*.woff2','*.otf'];
        switch($mode){
//            case 'scan_asset':
//                $alias = 'assets';
//                $pattern = '/^(.*\/'.$alias.'\/[\w]+)\/.*$/';
//                break;
            case 'scan_rs':
                if(env('APP_ID_TRACKER') == 15){
                    $alias = 'ttc/r';
                }elseif(env('APP_ID_TRACKER') == 13){
                    $alias = 'ttnew/r';
                }else{
                    $alias = 'tto/r';
                }
                $only = ['*.jpg','*.png','*.gif','*.jpeg','*.mp4','*.mpg','*.wmv','*.mov','*.mkv'];
                $pattern = '/^(.*\/'.preg_replace('/\//','\\/',$alias).'\/[\d]{4}\/[\d]{2}\/[\d]{2})\/.*$/';
                break;
            case 'scan_source':
                $alias = env('RESOURCE_ALIAS').'\/source';
                $only = ['*.jpg','*.png','*.gif','*.jpeg','*.ico','*.svg'];
                $pattern = '/^(.*\/'.$alias.'\/[\w]+)\/.*$/';
                break;
            default:
                $alias = 'assets';
                $pattern = '/^(.*\/'.$alias.'\/[\w]+)\/.*$/';
                break;
        }
        $dir = $d === null ? env('RESOURCE_DIR').'/'.$alias : $d;

        $files = \yii\helpers\FileHelper::findFiles($dir,['only'=>$only]);
        $tmp = [];
        foreach($files as $file){
            $flag = false;
            preg_match($pattern, $file, $output_array);
            if(isset($output_array[1]) && @is_dir($output_array[1])){
                if(!in_array($output_array[1], $tmp ,  true)){
                    #if(!self::checkTimer($file , $output_array)){
                    $tmp[] = $output_array[1];
                    $flag = true;
                    #}
                }else{
                    $flag = true;
                }
            }
            if($flag){
                $result[] = $file;
            }
            // if time checker is false it mean there is old directory or exist in bucket
        }
        if(!empty($result)){
            if($append_index) {
                self::appendIndexToDir($result);
            }
            return $result;
        }
        return null;
    }

    /**
     * @return S3Client
     */
    public static function initS3(){
        $accessKey = env('AWS_ACCESS_KEY');
        $secretKey = env('AWS_SECRET_KEY');
        $credentials = new Credentials($accessKey, $secretKey);

        $options = [
            'version'=>'latest',
            'region' => 'hn',
            'signature_version' => 'v4',
            'credentials' => $credentials,
            'endpoint' => 'https://ss-hn-1.vccloud.vn'
        ];
        return new S3Client($options);
    }



    /**
     * @param $v
     * @param $s3Client
     * @param false $print
     * @param null $default_bucket
     * @return null
     */
    public static function putObject($v , $s3Client , $print = false , $default_bucket = null){

        $bucket = $default_bucket == null ? env('VCC_BUCKET_ASSET') : $default_bucket;
        $template_file  = 'template/status/index.html';
        $key = str_replace(env('RESOURCE_DIR').'/', '',$v);

        $info = $s3Client->doesObjectExist($bucket, $key);
        if($info){
            echo "[E] Object ".$key . " exist \n";
            return null;
        }
        $rs = $v;
        if(preg_match('/index\.html/' , $v)){
            $rs  = $template_file;
        }
        $uploader = new MultipartUploader($s3Client, $rs, [
            'bucket' => $bucket,
            'ACL' => 'public-read',
            'key'    => $key,
            'before_initiate' => function (\Aws\Command $command) {
                // $command is a CreateMultipartUpload operation
                $command['CacheControl'] = 'max-age=3600';
                gc_collect_cycles();
            },
            'before_upload' => function (\Aws\Command $command) {
                // $command is an UploadPart operation
                $command['RequestPayer'] = 'requester';
            },
            'before_complete' => function (\Aws\Command $command) {
                // $command is a CompleteMultipartUpload operation
                $command['RequestPayer'] = 'requester';
            },
        ]);

        try {
            $result = $uploader->upload();
            if($print){
                echo "Upload complete: {$result['ObjectURL']}\n";
            }
        } catch (MultipartUploadException $e) {
            echo $e->getMessage() . "\n";
        }
    }

    /**
     * @param string $mode
     * @param null $alias
     */
    public static function scanDirV2($mode = 'scan_asset' , $alias = null)
    {
        $accessKey = env('AWS_ACCESS_KEY');
        $secretKey = env('AWS_SECRET_KEY');

        $credentials = new Credentials($accessKey, $secretKey);

        $options = [
            'version'=>'latest',
            'region' => 'hn',
            'signature_version' => 'v4',
            'credentials' => $credentials,
            'endpoint' => 'https://ss-hn-1.vccloud.vn'
        ];

        $bucket = 'test_ttc_asset';
        $only = ['*.jpg','*.png','*.gif','*.js','*.css','*.eot','*.svg','*.ttf','*.woff','*.woff2','*.otf'];
        $pattern = '/^(.*\/assets\/[\w]+)\/.*$/';
        switch($mode){
//            case 'scan_asset':
//                $alias = 'assets';
//                break;
            case 'scan_rs':
                if(env('APP_ID_TRACKER') == 15){
                    $alias = 'ttc';
                }elseif(env('APP_ID_TRACKER') == 13){
                    $alias = 'ttnew';
                }else{
                    $alias = 'tto';
                }
                $only = ['*.jpg','*.png','*.gif','*.jpeg','*.mp4','*.mpg','*.wmv','*.mov','*.mkv'];
                break;
            default:
                $alias = 'assets';
                break;
        }
        $dir = \Yii::getAlias('@asset');
        $level1 = ['desktop','mobile','tablet'];
        $template_file  = 'template/status/index.html';
        foreach($level1 as $level){
            // if time checker is false it mean there is old directory or exist in bucket
            $dirs[$level] = is_dir($dir . '/'.$level) ?  FileHelper::findDirectories($dir . '/'.$level,['recursive' => false]) : null;
        }
    }

    /**
     * @param $file
     * @param array $output_array
     * @param false $print
     * @return bool
     */
    public static function checkTimer($file , $output_array = array() , $print = false){
        $time_checker = false;
        $limit = z()->dbHelper->getKeyStorageItem('console.time-to-sync-asset-limiter') ? z()->dbHelper->getKeyStorageItem('console.time-to-sync-asset-limiter') : self::DEFAULT_LIMIT;
        $file_time = @filemtime($output_array[1]);
        if($print)
            echo '[t] '.date('d/m/Y-H:i:s',$file_time)."\n";
        if(!empty($file_time)){
            $time_checker = (time()-$file_time) > 0;
        }
        return $time_checker;
    }

    /**
     * @param $files
     */
    public static function appendIndexToDir(&$files){
        $filter  = [];
        foreach($files  as $file){
            $tmp = explode('/',$file);
            $path = $tmp[0];
            unset($tmp[count($tmp)-1]);
            $tmp_counter = count($tmp);
            for($i = 0 ; $i < $tmp_counter ; $i++ ){
                if($i !== 0){
                    $path .= '/'.$tmp[$i];
                }
                if(!in_array($path , $filter, true)){
                    $filter[] = $path;
                    $files[count($files)] = $path . '/index.html';
                }
            }
        }
    }
}