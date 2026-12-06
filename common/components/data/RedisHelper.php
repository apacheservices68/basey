<?php
namespace common\components\data;
/**
 * Created by PhpStorm.
 * User: khanh 
 * @author khanhnv & apacheservices68 <apacheservices68@gmail.com>
 * @version 1.0
 * @package Redis server interface
 */
use Yii;
use Redis;
use RedisException;
use yii\log\Logger;

class RedisHelper
{
	const CONNECT_TIMEOUT = 1; // 1 = 100 miliseconds

    /**
     * @var Redis
     */
    private $redis = null;

    /**
     * @var bool
     */
    private $is_connected = false;

    /**
     * RedisHelper constructor.
     * @param string $host
     * @param int $port
     * @param int $db
     * @param bool $force
     * @param bool $serialize
     */
    public function __construct($host='127.0.0.1', $port=6379, $db = 0, $force = false, $serialize = true)
    {
		$this->initiate($host, $port, $db, $force, $serialize);
	}

    /**
     * @param $host
     * @param $port
     * @param $db
     * @param bool $force
     * @param bool $serialize
     * @return bool
     */
    public function initiate($host, $port, $db, $force = false, $serialize = true) 
    {
		if ($this->redis == null || $force) {
			$this->redis = new Redis;
			return $this->connectToServer($host, $port, $db, $serialize);
		}
	}

    /**
     * @param $host
     * @param $port
     * @param $db
     * @param bool $serialize
     * @return bool
     */
    public function connectToServer($host, $port, $db, $serialize = true) {
		try {
			if($this->redis->pconnect($host, $port, self::CONNECT_TIMEOUT)) {
				$this->is_connected = true;
			}
			$this->redis->select($db);
            Yii::info("Connection counter \n", Logger::LEVEL_INFO);
			if ($serialize)
				$this->redis->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_IGBINARY);
		} catch (\RedisException $e) {
			Yii::error("\RedisException in connectToServer() host= $host; port=$port with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
		}

	}

    /**
     * check redis connection
     *
     * @return mixed
     */
    public function ping()
    {
        return $this->redis->ping();
    }

    /**
     * @return bool
     */
    public function isConnected() {
        return $this->is_connected;
    }

    /**
     * @param $key
     * @return mixed
     */
    public function getKey($key) {
        return $key;
    }


    /**
     * @param $str
     * @return array|bool
     */
    public function keys($str) {
        try {
            return $this->redis->keys($this->getKey($str));
        } catch (\RedisException $e) {
            Yii::error("\RedisException in keys() keys: $str with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    /**
     * Set value to a key
     * @param   mix   $key   the key. Might be string or integer
     * @param   mix   $value the value, string or integer
     * @return  boolean      true if success. False otherwise
     */
    public function set($key, $value) {
        try {
            return $this->redis->set($this->getKey($key), $value);
        } catch (\RedisException $e) {
            Yii::error("\RedisException set() key: $key; value=$value with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }


    /**
     * @param $key
     * @return bool|string
     */
    public function get($key) {
        try {
            return $this->redis->get($this->getKey($key));
        } catch (\RedisException $e) {
            Yii::error("\RedisException in get(): $key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function expire($key,$time){
        try {
            return $this->redis->expire($this->getKey($key),$time);
        } catch (\RedisException $e) {
            Yii::error("\RedisException while setting expire for key: $key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function del($key){
        try {
            return $this->redis->del($this->getKey($key));
        } catch (\RedisException $e) {
            Yii::error("\RedisException while deleting key: $key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }

    public function sadd($key, $member) {
        try {
            return $this->redis->sAdd($this->getKey($key), $member);
        } catch (\RedisException $e) {
            Yii::error("\RedisException sadd key: $key to set with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }

    public function smembers($key) {
        try {
            return $this->redis->sMembers($this->getKey($key));
        } catch (\RedisException $e) {
            Yii::error("\RedisException smembers(): $key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    // we no need to use this function
    // dangerous on production
    /*public function flushAll() {
        try {
            return $this->redis->flushAll();
        } catch (\RedisException $e) {
            Yii::error("\RedisException in flushAll() with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
            return false;
        }
    }*/

    public function info() {
        try {
            var_dump($this->redis->info()) ;
        } catch (\RedisException $e) {
            Yii::error("\RedisException in info() with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function exists($key) {
        try {
            return $this->redis->exists($this->getKey($key));
        } catch (\RedisException $e) {
            Yii::error("\RedisException in hexists key: $key ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }

    public function hexists($key, $field) {
        try {
            return $this->redis->hExists($this->getKey($key), $field);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in hexists key: $key; field=$field with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function hset($key, $field, $value) {
        try {
            return $this->redis->hSet($this->getKey($key), $field, $value);
        } catch (\RedisException $e) {
            Yii::error("\RedisException inf hset() key= $key; field= $field; with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function hget($key, $field) {
        try {
            return $this->redis->hGet($this->getKey($key), $field);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in hget() key=$key; field=$field with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }


    /**
     * @param $key
     * @return array
     */
    public function hgetall($key){
        try {
            return $this->redis->hGetAll($this->getKey($key));
        } catch (\RedisException $e) {
            Yii::error("\RedisException in hgetall() key: $key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }

    /**
     * set all fields and values into hash key
     *
     * @param $key
     * @param array $fields
     * @return bool
     */
    public function hmset($key, $fields = array()) {
        try {
            return $this->redis->hMset($this->getKey($key), $fields);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in hmset() key: $key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }


    /**
     * Get fields and values in hash key
     *
     * @param $key
     * @param array $fields
     * @return array
     */
    public function hmget($key, $fields=array()) {
        try {
            return $this->redis->hMGet($this->getKey($key), $fields);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in hmget() key: $key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function mget($keys) {
        try {
            $alt_keys = array();
            foreach ($keys as $k) {
                $alt_keys[]=$this->getKey($k);
            }
            return $this->redis->mGet($alt_keys);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in mget() with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function hdel($key,$field) {
        try {
            return $this->redis->hDel($this->getKey($key), $field);
        } catch (\RedisException $e) {
            Yii::error("\RedisException while deleting field, key=$key; field=$field with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function zunion($des, $lists)
    {
        try {
            return $this->redis->zUnion($this->getKey($des), $lists);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zunion() :  ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }

    public function zinter($des, $lists)
    {
        try {
            return $this->redis->zInter($this->getKey($des), $lists);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zinter() :  ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }

    public function zadd($key, $score, $member) {
        try {
            return $this->redis->zAdd($this->getKey($key), $score, $member);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zadd() key=$key; score=$score; member=$member with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function zrank($key, $member) {
        try {
            return $this->redis->zRank($this->getKey($key), $member);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zrank() key=$key; member=$member with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function zrevrange($key, $start, $stop, $withscores=false) {
        try {
            $key = $this->getKey($key);
            $items = $this->redis->zRevRange($key, $start, $stop, $withscores);
            if(empty($items) && !$this->redis->exists($key)) {
                return false;
            }
            return $items;
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zrevrange() key=$key; with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function zcard($key) {
        try {
            return $this->redis->zCard($this->getKey($key));
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zcard() key=$key; with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function zscore($key, $member) {
        try {
            return $this->redis->zScore($this->getKey($key), $member);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zscore() key=$key; member=$member with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function zrevrangebyscore($key, $score_min, $score_max, $withscores=false, $offset=0, $count=0) {
        $options = array();
        if($withscores) {
            $options['withscores'] = true;
        }
        if($offset >= 0 && $count > 0) {
            $options['limit'] = array($offset, $count);
        }

        try {
            $key = $this->getKey($key);
            $items = $this->redis->zRevRangeByScore($key, $score_max, $score_min, $options);
            if(empty($items) && !$this->redis->exists($key)) {
                return false;
            }
            return $items;
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zrevrangebyscore() key=$key; with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function zremrangebyrank($key, $start, $end) {
        try {
            return $this->redis->zRemRangeByRank($this->getKey($key), $start, $end);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zremrangebyrank() key=$key; with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }

    public function zremrangebyscore($key, $start, $end) {
        try {
            return $this->redis->zRemRangeByScore($this->getKey($key), $start, $end);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zRemRangeByScore() key=$key; with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }

    public function zrem($key, $member) {
        try {
            return $this->redis->zRem($this->getKey($key), $member);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in zremrangebyrank() key=$key; with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }
    }


    /**
     * @param int $mode
     * @return Redis
     */
    public function beginTransaction($mode=Redis::MULTI) {
        try {
            return $this->redis->multi($mode);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in beginTransaction() mode=$mode; with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }


    /**
     * @param $transaction
     * @return mixed
     */
    public function commitTransaction($transaction) {
        try {
            return $transaction->exec();
        } catch (\RedisException $e) {
            Yii::error("\RedisException in commitTransaction() with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function discardTransaction($transaction) {
        try {
            return $transaction->discard();
        } catch (\RedisException $e) {
            Yii::error("\RedisException in discardTransaction() with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function findItemByScore($key, $score) {
        try {
            return $this->redis->zRangeByScore($this->getKey($key), $score, $score);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in findItemByScore(), key=$key; score=$score with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function removeItem($key, $member) {
        try {
            return $this->redis->zRem($this->getKey($key), $member);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in removeItem(), key=$key; member=$member with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function getKeys($pattern) {
        try {
            return $this->redis->keys($this->getKey($pattern));
        } catch (\RedisException $e) {
            Yii::error("\RedisException in getKeys(), pattern=$pattern with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function deleteKey($key){
        try {
            return $this->redis->delete($this->getKey($key));
        } catch (\RedisException $e) {
            Yii::error("\RedisException in removeItemByScore(), key=$key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function lRem($key, $value, $number) {
        try {
            return $this->redis->lRem($key, $value, $number);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in lRem(), key=$key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function lPush($key, $value) {
        try {
            return $this->redis->lPush($key, $value);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in lPush(), key=$key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    public function lRange($key, $from, $to) {
        //Returns the specified elements of the list stored at the specified key in the range [start, end]. start and stop are interpretated as indices: 0 the first element, 1 the second ... -1 the last element, -2 the penultimate ...
        try {
            return $this->redis->lRange($key, $from, $to);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in lRange(), key=$key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

    /**
     * @param $key
     * @return bool|string
     */
    public function incr($key) {
        try {
            debug($this->getKey($key));
            return $this->redis->incr($this->getKey($key));
        } catch (\RedisException $e) {
            Yii::error("\RedisException in get(): $key with message: ".$e->getMessage(). "\n", Logger::LEVEL_ERROR);
        }

    }

}