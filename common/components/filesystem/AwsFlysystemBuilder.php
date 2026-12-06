<?php
namespace common\components\filesystem;

use Aws\Credentials\Credentials;
use Aws\S3\S3Client;
use League\Flysystem\AwsS3v3\AwsS3Adapter;
use League\Flysystem\Filesystem;
use trntv\filekit\filesystem\FilesystemBuilderInterface;
/**
 * Class AwsFlysystemBuilder
 *
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package common\components\filesystem
 * @version 1.0
 */
class AwsFlysystemBuilder implements FilesystemBuilderInterface
{
    /**
     * @return Filesystem|mixed
     */
    public function build()
    {
        $accessKey = env('AWS_ACCESS_KEY');
        $secretKey = env('AWS_SECRET_KEY');
        $credentials = new Credentials($accessKey, $secretKey);
        $options = [
            'version'=> env('AWS_VERSION'),
            'region' => env('AWS_REGION'),
            'credentials' => $credentials,
            'endpoint' => env('AWS_ENDPOINT')
        ];
        // Handle extra params
        if(env('AWS_REGION') === 'hn'){
            $options['signature_version'] = env('AWS_EXTRA_ATTR_1');
        }
        $client = new S3Client($options);
//        $client = new S3Client([
//            'credentials' => [
//                'key'    => env('AWS_ACCESS_KEY'),
//                'secret' => env('AWS_SECRET_KEY'),
//            ],
//            'region' => env('AWS_REGION'),
//            'version' => env('AWS_VERSION'),
//        ]);
        $prefix = env('AWS_PREFIX_DIR') !== '' ? env('AWS_PREFIX_DIR') : ymd();
        $adapter = new AwsS3Adapter($client, env('AWS_BUCKET'), $prefix);
        return new Filesystem($adapter);
    }
}