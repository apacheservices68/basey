<?php
namespace console\modules\v1\job;

use common\components\data\ConstantDefine;
use common\models\Article;
use common\models\Cache;
use Exception;
use Interop\Queue\Exception\TemporaryQueueNotSupportedException;
use Throwable;
use yii\base\BaseObject;
use yii\base\ErrorException;
use yii\helpers\ArrayHelper;
use yii\queue\Queue;
use yii\queue\RetryableJobInterface;
use yii\redis\Connection;

/**
 * Class WorkerJob
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @version 1.0
 * @package console\modules\v1\job
 */
class WorkerJob extends BaseObject implements RetryableJobInterface
{

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $slug;

    /**
     * @var string
     */
    public $type;

    /**
     * @var int
     */
    public $published;


    /**
     * @var object
     */
    private $article;

    /**
     * @var int
     */
    public $app = 1;

    /**
     * @var array
     */
    private $keys;

    /**
     * @var Connection
     */
    private $redis;


    /**
     * @var array
     */
    protected $msg;

    /**
     * @param Queue $queue
     * @return mixed|void
     */
    public function execute($queue)
    {
        try{
            $this->redis = z()->redis;
            $this->msg = null;
            $article = Article::findOne((int)$this->id);
            if(!$article)
            {
                \Yii::error('Article not found'  , prnLog(__CLASS__,__METHOD__ , 'error'));
            }
            // Detail keys
            $keysDetail             = ConstantDefine::run('element',null ,  ['detail' => $this->id]);
            $keysDetailSlug         = ConstantDefine::run('element',null ,  ['detail' => $this->slug , 'type' => 'slug']);
            // Keys for add new
            $newKeys = getKeys($this->id , $this->app);
            // Mock old keys and remove
            $oldKeys = ArrayHelper::getColumn(Cache::find()->select('name')->where(['article_id' => $this->id])->asArray()->all(),'name');
            if($oldKeys){
                foreach($oldKeys as $keys){
                    $tmp = z()->redis->zrem($keys , $this->id);
                    if($tmp) {
                        $this->msg[] = "\n[REMOVED] remove item "  . $this->id . ' from keys list '. $keys;
                    }
                }
                // Remove old keys from database
                Cache::deleteAll(['article_id' => $this->id]);
            }
            // Invalidate detail keys
            $this->processDetail($keysDetail , $keysDetailSlug);
            // Insert S3 if enable
            $isS3 = env('S3_ENABLE');
            if($isS3){
                $client = initS3();
            }
            $s3Bucket = env('S3_DEFAULT_BUCKET');
            // Insert news keys to databases
            if($newKeys){
                foreach($newKeys as $keys){
                    $content                    = z()->redis->zrevrangebyscore($keys , '+inf','-inf');
                    $body                       = json_encode($content);
                    $cacheObject                = new Cache();
                    $cacheObject->article_id    = $this->id;
                    $cacheObject->name          = $keys;
                    $cacheObject->body          = $body;
                    $cacheObject->page          = 0;
                    if($isS3){
                        if(put($client,$keys,$body,$s3Bucket))
                            $this->msg[] = "\n[PUT] S3 object ". $keys . ' to bucket '. $s3Bucket;
                    }
                    if($cacheObject->save()) {
                        // Add keys to redis hash list
                        $tmp = z()->redis->zadd($keys , $this->published , $this->id);
                        $this->msg[] = "\n[CACHED] add item " . $this->id ." to keys list " .$keys ;
                    }
                }
            }
            foreach($this->msg as $m){
                \Yii::warning($m , prnLog(__CLASS__ , __METHOD__, 'warning'));
            }
        }catch(ErrorException $e){
            \Yii::error($e->getMessage(), 'error');
        }

        // TODO: Implement execute() method.
    }

    /**
     * @param $keysDetail
     * @param $keysDetailSlug
     */
    protected function processDetail($keysDetail , $keysDetailSlug){
        // Delete old keys

        $remove         =  z()->cache->delete($keysDetail);
        $removeSlug     =  z()->cache->delete($keysDetailSlug);
        if($remove && $removeSlug){
            $this->msg[] = "\n[REMOVED] removed detail keys " . $keysDetail ." and keys ". $keysDetailSlug;
        }
        // Keys by term
        $article = artCollection($this->id);
        if(!z()->cache->exists($keysDetail)){
            $test       = z()->cache->add($keysDetail , $article);
            $testSlug   = z()->cache->add($keysDetailSlug , $article);
            if($test && $testSlug){
                $this->msg[] = "\n[ADDED] updated detail keys " . $keysDetail;
            }
        }
    }

    /**
     * @return array
     */
    protected function processUpdate()
    {
        $msg = null;
        foreach($this->keys as $key){
            $rem = $this->redis->zrem($key , $this->id);
            if($rem){
                $msg[] = "\n[ARTICLE-REMOVED] ". $this->id;
            }
        }
        return $msg;
    }

    /**
     * @return array
     */
    protected function processRemove()
    {
        $msg = null;
        foreach($this->keys as $key){
            $rem = $this->redis->zrem($key , $this->id);
            if($rem){
                $msg[] = "\n[ARTICLE-REMOVED] ". $this->id;
            }
        }
        return $msg;
    }

    /**
     * @return array
     */
    protected function processAdd()
    {
        $msg = null;
        foreach($this->keys as $key){
            $add = $this->redis->zadd($key , $this->published ,  $this->id);
            if($add){
                $msg[] = "\n[ARTICLE-ADDED] ". $this->id;
            }
        }
        return $msg;
    }

    /**
     * @return int
     */
    public function getTtr()
    {
        // TODO: Implement getTtr() method.
        return 300;
    }

    /**
     * @param int $attempt
     * @param Exception|Throwable $error
     * @return bool
     */
    public function canRetry($attempt, $error)
    {
        // TODO: Implement canRetry() method.
        $msg = "\n[RETRY] Retryable Job ". __CLASS__ ." : \nMessage : ".$error->getMessage() . "\nLine : ". $error->getLine() . "\nFile : " . $error->getFile() . "\nTrace as String : ". $error->getTraceAsString();
        \Yii::error($msg  , prnLog(__CLASS__,__METHOD__ , 'error'));
        return true;
    }
}