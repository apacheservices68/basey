<?php
/**
 * Created by PhpStorm.
 * @author khanhnv && vinh banh <apacheservices68@gmail.com>
 * @version 1.0
 * @package Redis server layer
 */

namespace common\components\data;


use backend\modules\comment\components\CacheDefine;
use backend\modules\tagprofile\models\TagProfile;
use common\components\constants\contentlist\Constant;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ConstantDefine;
use common\components\zyz\ZyzHelpers;
use common\models\contentlist\ContentList;
# 12062026 Legacy Object model no longer exists and 'Object' is a reserved class name since PHP 7.2.
//use common\models\object\Object;
use common\models\objectmeta\ObjectMeta;
use common\models\SortPage;
use common\models\term\Term;
use yii\db\Exception;

class RedisLayer extends DataLayer
{
    /**
     * @param RedisHelper $redis
     * */
    private $redis;
    private $server = null;

    /**
     * RedisLayer constructor.
     * @param string $host
     * @param int $port
     * @param int $db
     */
    public function __construct($host = '127.0.0.1', $port = 6379, $db = 0)
    {
        $this->server = [$host, $port, $db];
        $this->redis = new RedisHelper($host, $port, $db);
    }

    /**
     * check redis server is connected
     *
     * @return bool
     */
    public function isConnected()
    {
        // check connection
        $this->ping();

        return $this->redis->isConnected();
    }

    /**
     * check connection
     */
    protected function ping()
    {
        $log_console = isConsole();
        if (strpos($this->redis->ping(), 'PONG') === false) {
            $continue = true;
            $count = 1;
            do {
                // try to reconnect max 5 times
                if ($count > 5) break;
                if ($log_console)
                    echo " [e] " . date('d/m/Y H:i:s') . " - Try to connecting with redis server " . $count++ . " times.\n";
                $redis_server = new RedisHelper($this->server[0], $this->server[1], $this->server[2], true);
                if (strpos($redis_server->ping(), 'PONG') !== false) {
                    $continue = false;
                    $this->redis = $redis_server;
                    if ($log_console)
                        echo " [e] " . date('d/m/Y H:i:s') . " - " . "Reconnected to redis. PING" . $this->redis->ping() . "\n";
                }
            } while ($continue);

        } else {
            if ($log_console)
                echo " [e] " . date('d/m/Y H:i:s') . " - " . "Redis connection is fine. PING" . $this->redis->ping() . "\n";
        }
    }

    /**
     * get all details of page
     *
     * @param $id
     * @param string $mode
     * @return bool|void
     */
    public function getPageDetail($id, $mode = 'id')
    {
        $page_key = parent::getKeys('pages', ['id' => $id]);
        return $this->redis->hgetall($page_key);
    }


    /**
     * build all blocks if $id = 0, otherwise build block with $id
     *
     * @param int $id
     * @return bool|void
     */
    public function buildBlocks($id = 0)
    {
//        if ($id != 0) {
        try {
            //check connection
            $this->ping();

            $db = new DbLayer();

            // get block key to save to cache system
            $block_key = parent::getKeys('blocks', ['id' => $id]);

            // get block detail information from database
            $block_detail = $db->getBlockDetail($id);

            // check exist block and key
            // save to redis cache server
            if (!empty($block_detail) && !empty($block_key))
                return $this->redis->hmset($block_key, $block_detail);
            else
                return false;
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
        #    }
    }

    /**
     * build all pages if $id = 0, otherwise build page with $id
     *
     * @param int $id
     * @return string|void
     */
    public function buildPages($id = 0)
    {
        if ($id != 0) {
            try {
                //check connection
                $this->ping();

                $db = new DbLayer();

                // get page detail information from database
                $page_detail = $db->getPageDetail($id);

                // get page block information from database
                $page_blocks = $db->getPageBlocks($id);

                // get page key to save to cache system
                $page_key_id = parent::getKeys('pages', ['id' => $id]);
                $page_key_slug = parent::getKeys('pages', ['id' => $page_detail['slug']]);
                $page_block_id = parent::getKeys('page_blocks', ['id' => $id]);

                // check exist page and key
                // save to redis cache server
                if (!empty($page_detail) && !empty($page_key_id) && !empty($page_key_slug) && !empty($page_block_id)) {

                    // remove old page block
                    self::deleteKeys($page_block_id);

                    // set cache key by id
                    $result1 = $this->redis->hmset($page_key_id, $page_detail);

                    // set cache key by slug
                    $result2 = $this->redis->hmset($page_key_slug, $page_detail);

                    // set cache for page-blocks-regions
                    $result3 = $this->redis->hmset($page_block_id, $page_blocks);

                    return ($result1 && $result2 && $result3);
                } else
                    return false;

            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * Build apps key data
     *
     * @param int $id
     * @param int $type
     * @return bool
     */
    public function buildApps($id = 0 , $type = 0)
    {
        try {
            $this->ping();
            // Build all in one key apps
            if ($id === 0) {
                $db = new DbLayer();
                $apps = $db->getApps($id , $type);
                $params = $type != 0 ? ['type' => $type] : [];
                $appKeys = parent::getKeys('app', $params);
                if (!empty($appKeys) && !empty($apps)) {
                    self::deleteKeys($appKeys);
                    return $this->redis->hmset($appKeys, $apps);
                }
                return false;
            }
        } catch (\Exception $e) {
            parent::log($e->getMessage());
        }
    }

    /**
     * Get cache key from redis
     *
     * @param int $id
     * @param array $params
     * @return array
     */
    public function getApps($id = 0, $params = [])
    {
        $key = parent::getKeys('app', $params);
        return $this->redis->hgetall($key);
    }

    /**
     * add member to sorted set
     *
     * @param $mode_key
     * @param $score
     * @param $member
     * @return bool|void
     */
    public function addMemberToSortedSet($mode_key, $score, $member)
    {
        // check connection
        $this->ping();

        return $this->redis->zadd($mode_key, $score, intval($member));
    }

    /**
     * remove member to sorted set
     *
     * @param $mode_key
     * @param $member
     * @return bool|void
     */
    public function removeMemberInSortedSet($mode_key, $member)
    {
        // check connection
        $this->ping();

        return $this->redis->zrem($mode_key, intval($member));
    }

    /**
     * Delete the cache key, given by the exact key, or pattern
     *
     * @param  string $key the cache key. You can put 'abc' as the exact key, or '*abc*' as the pattern
     * @return boolean true if success, false otherwise
     */
    public function deleteKeys($key)
    {
        if ($this->redis->isConnected()) {
            $keys = $this->redis->getKeys($key);
            if (is_array($keys) && !empty($keys)) {
                foreach ($keys as $k) {
                    $this->redis->deleteKey($k);
                }
            } else {
                $this->redis->deleteKey($key);
            }
            return true;
        }
        return false;
    }

    /**
     * @param int $id
     * @return bool|int
     */
    public function buildListByManualQueues($id = -1)
    {
        if ($id != -1) {
            $content_lists = ContentList::findOne($id);
            if ($content_lists) {
                $value = json_decode($content_lists->value, true);
                $list_ids = $value['manual_list'];
                if ($value['type'] == Constant::CONTENT_LIST_TYPE_MANUAL) {
                    foreach ($list_ids as $key => $list_id) {
                        $list_ids[$key] = $list_id['objectId'];
                    }
                    self::buildListManualQueuesByObjectId($list_ids, $id);
                    $manual_queues_key = parent::getKeys('manual_queues', ['id' => $id]);
                    self::deleteKeys($manual_queues_key);
                    return $this->redis->hmset($manual_queues_key, $list_ids);
                } else {
                    $active_queues_key = parent::getKeys('active_queues', ['id' => $id]);
                    self::deleteKeys($active_queues_key);
                    return $this->redis->hmset($active_queues_key, $value);
                }
            } else {
                if (isConsole()) echo "[x] Not found ManualQueues with id: " . $id . " in Database. \n";
                $manual_queues_key = parent::getKeys('manual_queues', ['id' => $id]);
                $list_ids = $this->redis->hgetall($manual_queues_key);
                if (count($list_ids) > 0) {
                    foreach ($list_ids as $object_id) {
                        $key = parent::getKeys('manualbyobject', ['id' => $object_id]);
                        self::deleteKeys($key);
                        if (isConsole()) {
                            echo '[x] Deleted key:::' . $key . " \n";
                        } else {
                            return 1;
                        }
                    }
                }
            }
        }
        return 0;
    }

    /**
     * @param $list_object_id
     * @param $queues_id
     */
    public function buildListManualQueuesByObjectId($list_object_id, $queues_id)
    {
        //check connection
        $this->ping();

        foreach ($list_object_id as $object_id) {
            $key = parent::getKeys('manualbyobject', ['id' => $object_id]);
            $this->redis->zadd($key, intval($object_id), intval($queues_id));
        }
    }

    /**
     * @param int $id
     * @return array|int
     */
    public function getListByManualQueue($id = -1)
    {
        if ($id != -1) {
            $manual_queues_key = parent::getKeys('manual_queues', ['id' => $id]);
            $list_ids = $this->redis->hgetall($manual_queues_key);
            $res = [];
            if ($list_ids) {
                foreach ($list_ids as $id => $value) {
                    $object_detail = self::getObjectDetail($value);
                    if (count($object_detail) > 0) {
                        $res[] = $object_detail;
                    }
                }
                return $res;
            }
        }

        return false;
    }

    /**
     * @param int $id
     * @return bool
     */
    public function getListByActiveQueue($id = -1)
    {
        if ($id != -1) {
            $key = parent::getKeys('active_queues', ['id' => $id]);
            $params = $this->redis->hgetall($key);

        }
        return false;
    }

    /**
     * Find in list object is published and lass time()
     * @param $id
     * @return array|void
     */
    public function getObjectDetail($id)
    {
        $object_key = parent::getKeys('object_detail', ['id' => $id]);
        $data = $this->redis->hgetall($object_key);
        if (empty($data['object_status']) || empty($data['object_date']) || $data['object_status'] != ConstantDefine::OBJECT_STATUS_PUBLISHED || $data['object_date'] > time()){
            return [];
        }
        return $data;
    }

    /**
     * Find in all object
     * @param $id
     * @return array|void
     */
    public function getObjectDetailAll($id)
    {
        $object_key = parent::getKeys('object_detail', ['id' => $id]);
        return $this->redis->hgetall($object_key);
    }

    /**
     * get all block by region or all from page id
     *
     * @param $id
     * @param $region
     * @return bool|void
     */
    public function getPageBlocks($id, $region = -1)
    {
        $page_block_key = parent::getKeys('page_blocks', ['id' => $id]);

        if ($region != -1)
            return $this->redis->hget($page_block_key, $region);
        else
            return $this->redis->hgetall($page_block_key);
    }


    /**
     * get all details of block
     *
     * @param $id
     * @return array|void
     */
    public function getBlockDetail($id)
    {
        $block_key = parent::getKeys('blocks', ['id' => $id]);

        return $this->redis->hgetall($block_key);
    }


    /**
     * build all objects if $id = 0, otherwise build object with $id
     *
     * @param int $id
     * @param bool $force_slug
     * @return bool|void
     */
    public function buildObjects($id = 0, $force_slug = false)
    {
        if ($id != 0) {
            try {
                $this->ping();

                $db = new DbLayer();

                // get object detail information from database
                $object_detail = $db->buildObjectDetail($id);

                // force rebuild slug
                if ($force_slug && !empty($object_detail)) {
                    $object_slug = toSlug(stripVietnamese($object_detail['object_title']));
                    $term_slug = '';

                    if (!empty($object_detail['term_primary']) && !empty($object_detail['object_terms'])) {
                        foreach ($object_detail['object_terms'] as $temp_term) {
                            if ($temp_term['id'] == $object_detail['term_primary']) {
                                $term_slug = $temp_term['slug'];
                                break;
                            }
                        }
                    } elseif (!empty($object_detail['object_terms'][0])) {
                        $term_slug = $object_detail['object_terms'][0]['slug'];
                    }

                    $object_detail['object_slug'] = self::buildSlug($term_slug, $object_slug, $object_detail['object_date']);

                    // update db
                    # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                    //Object::updateAll(['object_slug' => $object_detail['object_slug']],'id=:id',[':id' => $id]);
                }
                // get object key to save to cache system
                $object_key = parent::getKeys('object_detail', ['id' => $id]);

                // check exist object and key
                // save to redis cache server
                if (!empty($object_detail) && !empty($object_key)) {
                    if (!$force_slug)
                        self::deleteKeys($object_key);
                    return $this->redis->hmset($object_key, $object_detail);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * @param $term_slug
     * @param $slug
     * @param $time
     * @return string
     */
    public static function buildSlug($term_slug, $slug, $time)
    {
        $date = date('Y/m/d', $time);
        return $term_slug . '/' . str_replace('/', '', $date) . '/' . strtolower($slug);
    }

    /**
     * build menu details by menu id
     *
     * @param $id
     * @return bool|void
     */
    public function buildMenu($id)
    {
        try {
            //check connection
            $this->ping();

            $db = new DbLayer();

            // get menu by id from database
            $menu_detail = $db->getMenu($id);

            // get menu key to save cache
            $menu_key = parent::getKeys('menu', ['id' => $id]);

            // delete old keys
            self::deleteKeys($menu_key);

            // save new menus
            if (!empty($menu_detail) && !empty($menu_key))
                // set cache to menu
                return $this->redis->hmset($menu_key, $menu_detail);
            else
                return false;
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * get menu details by menu id
     *
     * @param $id
     * @param $app_id
     * @return array
     */
    public function getMenu($id , $app_id = 12)
    {
        //check connection
        $this->ping();

        // get menu key to get cache
        $menu_key = parent::getKeys('menu', ['id' => $id]);
        $menus = $this->redis->hgetall($menu_key);
        // sort by array id
        ksort($menus);
        $result = [];

        foreach ($menus as $menu) {
            $temp['id']          = $menu['id'];
            $temp['name']        = $menu['name'];
            $temp['link']        = $menu['link'];
            $temp['child_menu']  = $menu['child_menu'];
            $temp['term_id']     = $menu['term_id'];
            $temp['data']        = false;

            if(!empty($menu['description'])){
                $temp['description'] = $menu['description'];
            }

            #z()->dbHelper->getListByTerm(-1, -1, 5, 1,array(-1, time()), [], 13);
            if (isset($menu['term_id']))
                $temp['data'] = self::getListByTerm(
                    $menu['term_id'],
                    \common\components\constants\object\Constant::TERM_ORDER_PRIMARY,
                    6,
                    1,
                    array(-1, time()),
                    [],
                    $app_id);
            $result[] = $temp;
        }

        return $result;
    }

    /**
     * @return bool|void
     */
    public function buildTweets()
    {
        try {
            //check connection
            $this->ping();

            $db = new DbLayer();

            // get limit tweets from database
            $tweets = $db->getTweets();

            // get tweet key to save cache
            $tweet_key = parent::getKeys('tweet');

            // delete old keys
            self::deleteKeys($tweet_key);

            // save new tweets
            if (!empty($tweets) && !empty($tweet_key)) {
                // set cache to tweet
                return $this->redis->hmset($tweet_key, $tweets);
            } else
                return false;
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    public function getTweets()
    {
        try{
            $this->ping();

            // get menu key to get cache
            $tweet_key = parent::getKeys('tweet');
            $tweets = $this->redis->hgetall($tweet_key);
            // sort by array id
            ksort($tweets);
            $result = [];

            foreach ($tweets as $tweet) {
                $temp['id']         = $tweet['id'];
                $temp['content']    = $tweet['content'];
                $temp['bookmark']   = $tweet['bookmark'];
                $temp['author']     = $tweet['author'];
                $temp['published']  = $tweet['published'];

                $result[] = $temp;
            }

            return $result;
        }catch(\Exception $e){
            parent::log($e->getMessage());
        }
    }

    /**
     * @param int $id
     * @return bool|void
     */
    public function buildTerms($id = 0)
    {
        if ($id != 0) {
            try {
                //check connection
                $this->ping();

                $db = new DbLayer();

                // get term detail information from database
                $term_detail = $db->getTermDetail($id);

                // get term key to save to cache system
                $term_key_id = parent::getKeys('terms', ['id' => $id]);
                $term_key_slug = parent::getKeys('terms', ['id' => $term_detail['slug']]);

                // check exist term and key
                // save to redis cache server
                if (!empty($term_detail) && !empty($term_key_id) && !empty($term_key_slug)) {

                    // set display name by page description
//                    if (!empty($term_detail['name']) && !empty($term_detail['description'])) {
//                        $term_detail['name'] = $term_detail['description'];
//                    }
                    self::deleteKeys($term_key_id);
                    self::deleteKeys($term_key_slug);
                    // set cache key by id
                    $result1 = $this->redis->hmset($term_key_id, $term_detail);

                    // set cache key by slug
                    $result2 = $this->redis->hmset($term_key_slug, $term_detail);

                    return ($result1 && $result2);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * @param int $id
     * @return bool|void
     */
    public function buildUsers($id = 0)
    {
        if ($id != 0) {
            try {
                //check connection
                $this->ping();

                $db = new DbLayer();

                // get  detail information from database
                $user_detail = $db->getUserDetail($id);

                // get user key to save to cache system
                $user_key_id = parent::getKeys('users', ['id' => $id]);
                $user_key_username = parent::getKeys('users', ['id' => $user_detail['username']]);
                // check exist user and key
                // save to redis cache server
                if (!empty($user_detail) && !empty($user_key_id) && !empty($user_key_username)) {

                    // set cache key by id
                    $result1 = $this->redis->hmset($user_key_id, $user_detail);

                    // set cache key by slug
                    $result2 = $this->redis->hmset($user_key_username, $user_detail);

                    return ($result1 && $result2);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }


    /**
     * @param $tag_id
     * @param $tag_profile_id
     * @return bool|void
     * @throws \yii\web\HttpException
     */
    public function buildTagProfileByTag($tag_id, $tag_profile_id)
    {
        $this->ping();
        $tag_profile_id = intval($tag_profile_id);
        $tag_id = intval($tag_id);
        $prf_key = parent::getKeys('tagprofile_by_tag', ['id' => $tag_id]);
        if ($this->deleteKeys($prf_key)) {
            $this->redis->hset($prf_key, $tag_id, $tag_profile_id);
            return self::buildObjects($tag_profile_id);
        }
    }

    /**
     * Build Key Storage item
     *
     * @param $id
     * @param $value
     * @return bool|void
     */
    public function buildKeyStorageItem($id, $value)
    {
        try {
            $this->ping();
            $key = parent::getKeys('key_storage', ['id' => $id]);
            if ($this->deleteKeys($key)) {
                return $this->redis->hmset($key, [$value]);
            }else{
                return false;
            }
        } catch (\Exception $e) {
            parent::log($e->getMessage());
        }
    }

    /**
     * @param $mode_key
     * @return array|void
     */
    public function getKeyStorageItem($mode_key)
    {
        $storage = parent::getKeys('key_storage', ['id' => $mode_key]);

        $res = $this->redis->hgetall($storage);

        return $res ? array_values($res)[0] : false;
    }

    /**
     * @param int $id
     * @return bool|void
     */
    public function buildEvents($id = 0)
    {
        if ($id != 0) {
            try {
                $this->ping();
                $db = new DbLayer();
                // get object detail information from database
                $evDetail = $db->buildEventDetails($id);
                $evKey = parent::getKeys('event_detail' ,['id' => $id]);
                if (!empty($evDetail) && !empty($evKey)) {
                    self::deleteKeys($evKey);
                    return $this->redis->hmset($evKey, $evDetail);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * @param $id
     * @return array|void
     */
    public function getEventDetail($id)
    {
        $object_key = parent::getKeys('event_detail', ['id' => $id]);
        return $this->redis->hgetall($object_key);
    }


    /**
     * Get list event (multiple hash) by object id
     *
     * @param int $objectId
     * @param $keys
     * @param int $number
     * @param string $page
     * @param string $type
     * @param string $mode
     * @param array $betweenDate
     * @param array $excludeIds
     * @param string $objectType
     * @return array|bool
     */
    public function getListEventByObjectId(
        $objectId,
        $keys,
        $number = self::MAX_EVENT_PER_OBJECT ,
        $page = '0' ,
        $type = 'live' ,
        $mode = 'icon' ,
        $betweenDate = [],
        $excludeIds = [],
        $objectType = 'article')
    {
        $key = parent::getKeys($type,
            [
                'mode'        => $mode,
                'keys'        => $keys,
                'object_id'   => $objectId,
                'object_type' => $objectType
            ]
        );
        return self::getEventsFromSortedSet($key  , $page , $number  , $betweenDate , $excludeIds);
    }

    /**
     * @param $key
     * @param int $page
     * @param int $limit
     * @param $betweenDate
     * @param $exludeIds
     * @return array|bool
     */
    public function getEventsFromSortedSet($key , $page , $limit , $betweenDate , $exludeIds)
    {
        if($this->redis->isConnected()){
            // Paginate
            $page_num = intval($page);
            $limit = intval($limit);
            $offset = 0;
            $count = 0;

            if ($page_num != 0 && $limit != 0) {
                $offset = ($page_num - 1) * $limit;
                $count = $limit;
            }
            // from date - to date
            if (empty($betweenDate)) {  // Get list back one day
                $now = time();
                $from = $now - (86400 * \common\components\constants\object\Constant::MIN_DATE_LIST);
                $to = $now;
            } else { // Infinite ♾️♾️♾️♾️♾️♾️
                $from = $betweenDate[0] > 0 ? $betweenDate[0] : '-inf';
                $to = $betweenDate[1] > 0 ? $betweenDate[1] : '+inf';
            }

            $eventIds = $this->redis->zrevrangebyscore($key, $from, $to, false, $offset, $count);

            if ($eventIds === false) {
                return false;
            }
            if (empty($eventIds)) {
                return [];
            }

            $total_in_cache = $this->redis->zcard($key);

            // count exclude or null object
            $exclude_or_null_object = 0;

            $events = self::getEventListByIds($eventIds, $exludeIds, $exclude_or_null_object);

            if($exclude_or_null_object > 0 && $offset < $total_in_cache){
                $offset = $page_num * $limit;
                $count = $exclude_or_null_object;
                $eventIds = $this->redis->zrevrangebyscore($key, $from, $to, false, $offset, $count);
                $temp_objects = self::getEventListByIds($eventIds, $exludeIds, $exclude_or_null_object);
                if(is_array($temp_objects))
                    $events = array_merge($events, $temp_objects);
            }
            return ZyzHelpers::remHarassKeyword($events);
        }
        return false;
    }

    /**
     * Get events detail by list events ids
     *
     * @param $ids
     * @param $excludeIds
     * @param $count
     * @return array|bool
     */
    public function getEventListByIds($ids , $excludeIds , &$count){
        if ($ids != false && is_array($ids)) {
            $objects = [];
            foreach ($ids as $id) {
                $obj = self::getEventDetail($id);
                if (isset($obj[0]['object_id']) && self::validateEvent($obj[0], $excludeIds))
                    $objects[] = $obj[0];
                else
                    $count++;
            }
            return $objects;
        } else {
            return false;
        }
    }

    /**
     * @param $events
     * @param $exludeIds
     * @return bool
     */
    public function validateEvent($events  , $exludeIds)
    {
        return true;
    }

    /**
     * get list of object id by meta key and meta value
     *
     * @param $meta_key
     * @param $meta_value
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param array $betweenDate
     * @param array $exclude_ids
     * @param string $return_type
     * @return bool|void
     */
    public function getListByMeta($meta_key, $meta_value, $number = self::MAX_OBJECT_PER_META, $page = '0', $object_type = 'article', $betweenDate = [], $exclude_ids = [], $return_type = 'array' , $app_id  =12)
    {
        $total_in_cache = 0;
        $object_meta_key = parent::getKeys('object_meta', ['meta_key' => $meta_key, 'meta_value' => $meta_value, 'object_type' => $object_type], $app_id);
        return self::getListFromSortedSet($object_meta_key, $page, $number, $total_in_cache , $betweenDate, $exclude_ids);
    }

    /**
     * build list ids by meta key
     *
     * @param $meta_key
     * @param $meta_value
     * @param string $object_type
     * @param array $object_ids
     * @return bool|void
     */
    public function buildListByMeta($meta_key, $meta_value, $object_type = 'article' , $object_ids = [])
    {
        try {
            //check connection
            $this->ping();
            $db = new DbLayer();
            $list_meta_ids = $db->getListByMeta($meta_key, $meta_value, self::MAX_OBJECT_PER_META, 0, $object_type);
            $list_meta_key = parent::getKeys('object_meta',
                [
                    'meta_key' => $meta_key,
                    'meta_value' => $meta_value,
                    'object_type' => $object_type
                ]
            );
            // remove old list
            self::deleteKeys($list_meta_key);
            // return ''
            return self::buildSortedObjectList($list_meta_key, $list_meta_ids);
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * Cache the object list give by key
     *
     * @param $key
     * @param $objects
     * @param bool $score
     * @return bool
     */
    protected function buildSortedObjectList($key, $objects, $score = false)
    {
        try {
            if ($this->redis->isConnected()) {
                $key = $this->redis->getKey($key);
                $count = count($objects);
                // Sending too many command in one time would cause timeout error
                if (is_array($objects)) {
                    if ($count <= self::MAX_OBJECT_PER_TRANSACTION) {
                        $trans = $this->redis->beginTransaction(\Redis::PIPELINE);
                        foreach ($objects as $obj) {
                            if($score != false){
                                if (isset($obj[$score]) && isset($obj['object_id']))
                                    $trans->zadd($key, intval($obj[$score]), intval($obj['id']));
                            }else{
                                if (isset($obj['object_date']) && isset($obj['id']))
                                    $trans->zadd($key, intval($obj['object_date']), intval($obj['id']));
                            }

                        }
                        $this->redis->commitTransaction($trans);
                        return true;
                    } else {
                        $i = 0;
                        foreach ($objects as $obj) {
                            if ($i == 0) {
                                $trans = $this->redis->beginTransaction(\Redis::PIPELINE);
                            }
                            if ($i <= self::MAX_OBJECT_PER_TRANSACTION) {
                                if($score != false){
                                    if (isset($obj[$score]) && isset($obj['id']))
                                        $trans->zadd($key, intval($obj[$score]), intval($obj['id']));
                                }else{
                                    if (isset($obj['object_date']) && isset($obj['object_id']))
                                        $trans->zadd($key, intval($obj['object_date']), intval($obj['id']));
                                }
                            }
                            if ($i == self::MAX_OBJECT_PER_TRANSACTION || $i == $count) {
                                $this->redis->commitTransaction($trans);
                                $count -= self::MAX_OBJECT_PER_TRANSACTION;
                                $i = -1;
                            }
                            $i++;
                        }
                        return true;
                    }
                } else
                    return false;
            }
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * get list from sorted set
     *
     * @param $key
     * @param int $page_num
     * @param int $limit
     * @param int $total_in_cache
     * @param array $betweenDate
     * @param array $excluded
     * @return array|bool
     */
    private function getListFromSortedSet($key, $page_num = 1, $limit = 20, &$total_in_cache = 0, $betweenDate = [], $excluded = [])
    {
        if ($this->redis->isConnected()) {
            // Paginate
            $page_num = intval($page_num);
            $limit = intval($limit);
            $offset = 0;
            $count = 0;

            if ($page_num != 0 && $limit != 0) {
                $offset = ($page_num - 1) * $limit;
                $count = $limit;
            }
            // from date - to date
            if((bool)stristr($key, parent::KEY_META_NEW) === true) {
                $tmp =explode('_' , $key);
                $from  = 1;
                switch(end($tmp)){
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_1:
                        $to = SortPage::FIRST_LIMIT;
                        break;
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_2:
                        $to = SortPage::SECOND_LIMIT;
                        break;
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_3:
                        $to = SortPage::THIRD_LIMIT;
                        break;
                    default:
                        $to = SortPage::FIRST_LIMIT;
                        break;
                }
            }else if ((bool)stristr($key, parent::KEY_TERM_LIST_NEW) === true) {
                $tmp =explode('_' , $key);
                $from  = 1;
                $termInf = Term::findOne($tmp[2]);
                if(!$termInf) return false;
                switch(end($tmp)){
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_1:
                        if($termInf->slug === 'ttn' || strpos($termInf->slug , 'ttn') !== false){
                            $to = SortPage::FIRST_LIMIT_TTN;
                        }else {
                            $to = SortPage::FIRST_LIMIT;
                        }
                        break;
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_2:
                        if($termInf->slug === 'ttn' || strpos($termInf->slug , 'ttn') !== false){
                            $to = SortPage::SECOND_LIMIT_TTN;
                        }else {
                            $to = SortPage::SECOND_LIMIT;
                        }
                        break;
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_3:
                        if($termInf->slug === 'ttn' || strpos($termInf->slug , 'ttn') !== false){
                            $to = SortPage::THIRD_LIMIT_TTN;
                        }else {
                            $to = SortPage::THIRD_LIMIT;
                        }
                        break;
                    default:
                        $to = SortPage::FIRST_LIMIT;
                        break;
                }
            }
            else
                if (empty($betweenDate)) {
                    $now = time();
                    $from = $now - (86400 * \common\components\constants\object\Constant::MIN_DATE_LIST);
                    $to = $now;
                } else {
                    $from = $betweenDate[0] > 0 ? $betweenDate[0] : '-inf';
                    $to = $betweenDate[1] > 0 ? $betweenDate[1] : '+inf';
                }

            $object_ids = $this->redis->zrevrangebyscore($key, $from, $to, false, $offset, $count);

            if ($object_ids === false) {
                return false;
            }
            if (empty($object_ids)) {
                return [];
            }

            $total_in_cache = $this->redis->zcard($key);

            // count exclude or null object
            $exclude_or_null_object = 0;

            $objects = self::getObjectListByIds($object_ids, $excluded, $exclude_or_null_object);

            if($exclude_or_null_object > 0 && $offset < $total_in_cache){
                $offset = $page_num * $limit;
                $count = $exclude_or_null_object;
                $object_ids = $this->redis->zrevrangebyscore($key, $from, $to, false, $offset, $count);
                $temp_objects = self::getObjectListByIds($object_ids, $excluded, $exclude_or_null_object);
                if(is_array($temp_objects))
                    $objects = array_merge($objects, $temp_objects);
            }

            return ZyzHelpers::remHarassKeyword($objects);
        }
        return false;
    }

    /**
     * Get list of object given by list of object ids
     *
     * @param $ids
     * @param $count
     * @param $excluded_ids
     * @return array|bool
     */
    private function getObjectListByIds($ids, $excluded_ids = [], &$count = 0)
    {

        if ($ids != false && is_array($ids)) {
            $objects = [];
            foreach ($ids as $id) {
                $obj = self::getObjectDetail($id);
                if (isset($obj['id']) && self::validateObject($obj, $excluded_ids))
                    $objects[] = $obj;
                else
                    $count++;
            }
            return $objects;
        } else {
            return false;
        }

    }

    /**
     * validate object
     *
     * @param $obj
     * @param $excluded_ids
     * @return bool
     */
    private function validateObject($obj, $excluded_ids)
    {
        // check object id
        if (isset($excluded_ids['object']) && in_array($obj['id'], $excluded_ids['object'])) {
            return false;
        }

        // check term id
        if (isset($excluded_ids['term']) && is_array($excluded_ids['term'])) {
            foreach ($excluded_ids['term'] as $exclude_term_info) {
                $id = isset($exclude_term_info['id']) ? $exclude_term_info['id'] : 0;
                $prior = isset($exclude_term_info['prior']) ? $exclude_term_info['prior'] : -1;
                foreach ($obj['object_terms'] as $ot) {
                    if ($ot['id'] == $id && ($ot['prior'] == $prior || $prior == -1)) {
                        return false;
                    }
                }
            }
        };

        return true;
    }

    /**
     * @param int $id
     * @param int $prior
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param array $between_date
     * @param array $exclude_term_ids
     * @param string $return_type
     * @param bool $total_in_term
     * @param int $app_id
     * @return array|bool|void
     */
#z()->dbHelper->getListByTerm(-1, -1, 5, 1, 'article' ,array(-1, time()), [],'array', $total, 13)
    public function getListByTerm(
        $id = 0,
        $prior = 0,
        $number = self::MAX_OBJECTS_PER_TERM_PAGE,
        $page = '0',
        $object_type = 'article',
        $between_date = array(),
        $exclude_term_ids = array(),
        $return_type = 'array',
        $total_in_term = false,
        $app_id = 12)
    {
        $term_list_key = parent::getKeys('term_list', ['id' => $id, 'prior' => $prior] , $app_id);
        return self::getListFromSortedSet($term_list_key, $page, $number, $total_in_term , $between_date, $exclude_term_ids);
    }

    /**
     * get all keys on redis, selected by key pattern
     *
     * @return array
     */
    public function getAllKeys($pattern){
        return $this->redis->getKeys($pattern);
    }

    /**
     * @param $key
     * @param int $page
     * @param int $limit
     * @return array|bool|void
     */
    public function getObjectsByMetaIcon($key  , $page  = 1 , $limit  =20)
    {
        return self::getListFromSortedSet($key , $page , $limit , $total , [] , []);
    }

    /**
     * @param $app
     * @param $limit
     * @return array|int|void
     */
    public function getMostViewByApp($app  , $limit )
    {
        if($app) {
            $redis_key = 'Most_view::app_id::'.$app;
//            $redis_key = parent::getKeys('most_view_app' , ['app_id' => $app]);
            $list_obj_views = $this->redis->hgetall($redis_key);
            $res = [];
            if ($list_obj_views) {
                foreach ($list_obj_views as $object_id => $views) {
                    $object_detail = self::getObjectDetail($object_id);

//                    $time_limit = time() - parent::MOSTVIEW_DAY_LIMIT * 86400; // one month
//                    if(isset($object_detail['object_date']) && $object_detail['object_date'] < $time_limit) continue;

                    if(count($object_detail) > 0) {
                        $object_detail['views'] = $views;
                        $res[] = $object_detail;
                        if(count($res) == $limit) break;
                    }
                }
                return $res;
            }
        } else return 0;
    }

	/**
	 * @param $app
	 * @param $limit
	 * @return array|int|void
	 */
	public function getMostTagViewByApp($app  , $limit )
	{
		if($app) {
			$redis_key = 'Most_Tag_view::app_id::'.$app;
			$list_obj_views = $this->redis->hgetall($redis_key);
			$res = [];
			if ($list_obj_views) {
				foreach ($list_obj_views as $tag_id => $views) {
					$tag_detail = $this->getTagDetail($tag_id);
					if(count($tag_detail) > 0) {
						$tag_detail['views'] = $views;
						$res[] = $tag_detail;
						if(count($res) === $limit) break;
					}
				}
				return $res;
			}
		} else return 0;
	}

    /**
     * @param $app
     * @param $cat
     * @param $limit
     * @return array|int|void
     */
    public function getMostViewByAppCat($app, $cat, $limit)
    {
        if($app && $cat) {
            $redis_key = 'Most_view::app_id::'.$app.'::cat_id::'.$cat;
            $list_obj_views = $this->redis->hgetall($redis_key);
            $res = [];
            if ($list_obj_views) {
                foreach ($list_obj_views as $object_id => $views) {
                    $object_detail = self::getObjectDetail($object_id);

                    $time_limit = time() - parent::MOSTVIEW_DAY_LIMIT * 86400;
                    if(isset($object_detail['object_date']) && $object_detail['object_date'] < $time_limit) continue;

                    if(count($object_detail) > 0) {
                        $object_detail['views'] = $views;
                        $res[] = $object_detail;
                        if(count($res) == $limit) break;
                    }
                }
                return $res;
            }
        } else return 0;
    }

	/**
	 * @param $app
	 * @param $cat
	 * @param $limit
	 * @return array|int|void
	 */
	public function getMostTagViewByAppCat($app, $cat, $limit)
	{
		if($app && $cat) {
			$redis_key = 'Most_Tag_view::app_id::'.$app.'::cat_id::'.$cat;
			$list_obj_views = $this->redis->hgetall($redis_key);
			$res = [];
			if ($list_obj_views) {
				foreach ($list_obj_views as $tag_id => $views) {
					$tag_detail = $this->getTagDetail($tag_id);

					$time_limit = time() - parent::MOSTVIEW_DAY_LIMIT * 86400;
					if(isset($tag_detail['object_date']) && $tag_detail['object_date'] < $time_limit) continue;

					if(count($tag_detail) > 0) {
						$tag_detail['views'] = $views;
						$res[] = $tag_detail;
						if(count($res) === $limit) break;
					}
				}
				return $res;
			}
		} else return 0;
	}

    /**
     * get object with random key
     *
     * @param $key
     * @return array|void
     */
    public function getObjectWithRandomKey($key)
    {
        $object_random_key = parent::getKeys('random', ['key' => $key]);
        return $this->redis->hgetall($object_random_key);
    }

    /**
     * Get tag detail
     *
     * @param $param
     * @param string $mode
     * @return array|void
     */
    public function getTagDetail($param, $mode = 'id')
    {
        $tag_key = parent::getKeys('tags', ['id' => $param]);

        return $this->redis->hgetall($tag_key);
    }


    /**
     *  Get term detail
     *
     * @param $param
     * @param string $mode
     * @return array|void
     */
    public function getTermDetail($param, $mode = 'id')
    {
        $term_key = parent::getKeys('terms', ['id' => $param]);

        return $this->redis->hgetall($term_key);
    }

    /**
     *  Get term detail
     *
     * @param $param
     * @param string $mode
     * @return array|void
     */
    public function getUserDetail($param, $mode = 'id')
    {
        $user_key = parent::getKeys('users', ['id' => $param]);

        return $this->redis->hgetall($user_key);
    }

    /**
     * get tag profile and tag relationship
     *
     * @param $tag_id
     * @return bool
     */
    public function getTagProfileByTag($tag_id)
    {
        $tag_id = intval($tag_id);
        $prf_key = parent::getKeys('tagprofile_by_tag', ['id' => $tag_id]);
        $object_id = $this->redis->hget($prf_key, $tag_id);
        if ($object_id) {
            $object_key = parent::getKeys('object_detail', ['id' => $object_id]);
            return $this->redis->hgetall($object_key);
        }
        return false;
    }

    /**
     * get object original information by original id
     *
     * @param $id
     * @return bool
     */
    public function getObjectOriginal($id)
    {
        $key = parent::getKeys('object_original', ['id' => $id]);
        return $this->redis->hgetall($key);
    }

    /**
     * @param $object_id
     * @return array|bool
     */
    public function getListManualQueuesByObjectid($object_id)
    {
        $key = parent::getKeys('manualbyobject', ['id' => $object_id]);
        $list_manual = $this->redis->zrevrange($key, 0, -1);
        return $list_manual;
    }


    /**
     * build all objects if $id = 0, otherwise build object with $id
     *
     * @param int $id
     * @param int $comment_number
     * @param int $question_number
     * @param int $answer_number
     * @return bool|void
     */
    public function buildCommentObjects($id = 0, $comment_number = 0, $question_number = 0, $answer_number = 0)
    {
        if ($id != 0) {
            try {
                $this->ping();

                $db = new DbLayer();

                // get object detail information from database
                $object_detail = $db->getObjectDetail($id);

                // update db
                if (!empty($object_detail)) {
                    $object_detail['comment_count'] = $comment_number;
                    $object_detail['question_count'] = $question_number;
                    $object_detail['answer_number'] = $answer_number;

                    # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                    //Object::updateAllCounters(['object_comment_count' => $comment_number] , 'id=:id' , [':id' => $object_detail['id']]);

                    $object_meta = ObjectMeta::find()->where('meta_key=:key and object_id=:obj' ,[':key' => 'question_number',':obj' => $object_detail['id']])->one();

                    if ($object_meta != null) {
                        $object_meta->meta_value = $question_number;
                        $object_meta->save();
                    } else {
                        $object_meta = new ObjectMeta;
                        $object_meta->meta_key = 'question_number';
                        $object_meta->meta_value = $question_number;
                        $object_meta->object_id = $object_detail['id'];
                        $object_meta->save();
                    }

                    $object_meta = ObjectMeta::find()->where('meta_key=:key and object_id=:obj' ,[':key' => 'answer_number',':obj' => $object_detail['id']])->one();

                    if ($object_meta != null) {
                        $object_meta->meta_value = $answer_number;
                        $object_meta->save();
                    } else {
                        $object_meta = new ObjectMeta;
                        $object_meta->meta_key = 'answer_number';
                        $object_meta->meta_value = $answer_number;
                        $object_meta->object_id = $object_detail['id'];
                        $object_meta->save();
                    }

                }

                // get object key to save to cache system
                $object_key = parent::getKeys('object_detail', ['id' => $id]);

                // check exist object and key
                // save to redis cache server
                if (!empty($object_detail) && !empty($object_key)){
                    self::deleteKeys($object_key);
                    return $this->redis->hmset($object_key, $object_detail);
                }else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * build list object by object attr
     *
     * @param $attr
     * @param $tid
     * @param string $object_type
     * @param array $between_date
     * @return bool|void
     */
    public function buildListByObjectAttr($attr, $tid = -1, $object_type = 'article', $between_date = [])
    {
        try {
            //check connection
            $this->ping();

            $db = new DbLayer();
            $list_obj_attr_ids = $db->getListByObjectAttr($attr, $tid, $max = self::MAX_OBJECTS_OBJECT_ATTR, 0, $object_type, $between_date);
            $list_obj_attr_key = parent::getKeys('object_attr_list',
                [
                    'attr' => $attr,
                    'id' => $tid,
                    'prior' => '-1',
                ]
            );
            // remove old obj attr list data
            self::deleteKeys($list_obj_attr_key);

            // build new obj attr list data
            return self::buildSortedObjectList($list_obj_attr_key, $list_obj_attr_ids, $attr);
        } catch (\Exception $ex) {
            parent::log(get_class() . ": " . $ex->getMessage() . "\n" . $ex->getTraceAsString());
        }
    }

    /**
     * build list object by tag id
     *
     * @param $tag_id
     * @return bool|void
     */
    public function buildListByTag($tag_id)
    {
        try {
            //check connection
            $this->ping();

            $db = new DbLayer();
            $list_by_tag_key = parent::getKeys('list_by_tag', ['id' => $tag_id]);
            if ($this->deleteKeys($list_by_tag_key)) {
                $objects = $db->getListByTag($tag_id);
                if ($objects) {
                    return self::buildSortedObjectList($list_by_tag_key, $objects);
                } else {
                    return false;
                }
            }
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * build list by term id and prior
     *
     * @param $id
     * @param $prior
     * @param string $object_type
     * @return bool|void
     */
    public function buildListByTerm($id, $prior, $object_type = 'article')
    {
        try {
            //check connection
            $this->ping();

            $db = new DbLayer();
            $list_term_ids = $db->getListByTerm($id, $prior, $max = self::MAX_OBJECT_PER_TERM, 0, $object_type);
            $list_term_key = parent::getKeys('term_list',
                [
                    'id' => $id,
                    'prior' => $prior,
                ]
            );
            // remove old term list data
            self::deleteKeys($list_term_key);

            // build new term list data
            return self::buildSortedObjectList($list_term_key, $list_term_ids);
        } catch (Exception $ex) {
            parent::log(get_class() . ": " . $ex->getMessage() . "\n" . $ex->getTraceAsString());
            return false;
        }
    }

    /**
     * build tag details
     *
     * @param int $id
     * @return bool|void
     */
    public function buildTags($id = 0)
    {
        if ($id != 0) {
            try {
                //check connection
                $this->ping();

                $db = new DbLayer();

                // get tag detail information from database
                $tag_detail = $db->getTagDetail($id);

                // get tag key to save to cache system
                $tag_key_id = parent::getKeys('tags', ['id' => $id]);
                $tag_key_slug = parent::getKeys('tags', ['id' => $tag_detail['tag_slug']]);

                // check exist tag and key
                // save to redis cache server
                if (!empty($tag_detail) && !empty($tag_key_id) && !empty($tag_key_slug)) {

                    // set cache key by id
                    $result1 = $this->redis->hmset($tag_key_id, $tag_detail);

                    // set cache key by slug
                    $result2 = $this->redis->hmset($tag_key_slug, $tag_detail);

                    return ($result1 && $result2);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * Cache the object list give by key
     *
     * @param array $termIds
     * @param bool $score
     * @param int $limit
     * @param string $token
     * @return bool|void
     */
    public function buildDulichList($termIds =[], $score = false, $limit=100, $token = "sI82zDYp")
    {

        try {
            if (!empty($termIds) && $this->redis->isConnected()) {

                echo "------------------- begin at ".date('d/m/Y H:i:s')."-------------------------\n";
                /*
                *   + Tin dich vu = -1;
                *	+ CtyDuLich = 7;
                    + PhongVe = 1;
                    + MonNgon = 8;
                    + NhaHang = 2;
                    + KhachSan = 6;
                */

                foreach ($termIds as $tid) {
                    echo "-------------processing term $tid ".date('d/m/Y H:i:s')."----------------\n";

                    $url ="http://old.dulich.tuoitre.vn/api?";
                    $isDeal = false;

                    if($tid == -1){
                        $url .= "top=$limit&key=$token";
                        $isDeal = true;
                    }else{
                        $url .= "ChannelId=$tid&top=$limit&key=$token";
                    }

                    $objects = self::getAllDataFromAPI($url);
                    // $objects = CrawlHelper::getAllDataFromAPI($url);
                    $key = parent::getKeys('dulichterm',['id'=>$tid]);

                    $count = count($objects);

                    // Sending too many command in one time would cause timeout error
                    if (is_array($objects)) {

                        if ($count <= self::MAX_OBJECT_PER_TRANSACTION) {

                            $trans = $this->redis->beginTransaction(\Redis::PIPELINE);

                            // del exist key
                            $trans->del($key);
                            $this->redis->commitTransaction($trans);


                            foreach ($objects as $obj) {

                                $obj = $this->parseDulichObject($obj,$tid,$isDeal);

                                if($score != false){
                                    // score
                                    if (isset($obj[$score]) && isset($obj['object_id']))
                                    {
                                        $trans->zadd($key, intval($obj[$score]), intval($obj['object_id']));
                                        $trans->hmset($key,$obj);
                                    }

                                }else{

                                    if (isset($obj['object_date']) && isset($obj['object_id']))
                                    {
                                        $trans->zadd($key, $obj['object_date'], $obj['object_id']);
                                        $key_obj_detail = parent::getKeys('dulich_object_detail',['id'=>$obj['object_id']]);
                                        $trans->hmset($key_obj_detail,$obj);
                                    }
                                }
                            }
                            $this->redis->commitTransaction($trans);
                        }else{
                            $i = 0;
                            foreach ($objects as $obj) {
                                $obj = $this->parseDulichObject($obj,$tid,$isDeal);
                                if ($i == 0) {
                                    $trans = $this->redis->beginTransaction(\Redis::PIPELINE);
                                }
                                if ($i <= self::MAX_OBJECT_PER_TRANSACTION) {
                                    foreach ($objects as $obj) {
                                        $obj = $this->parseDulichObject($obj);
                                        if($score != false){
                                            // score
                                            if (isset($obj[$score]) && isset($obj['object_id']))
                                            {
                                                $trans->zadd($key, intval($obj[$score]), intval($obj['object_id']));
                                                $trans->hmset($key,$obj);
                                            }

                                        }else{

                                            if (isset($obj['object_date']) && isset($obj['object_id']))
                                            {
                                                $trans->zadd($key, $obj['object_date'], $obj['object_id']);
                                                $key_obj_detail = parent::getKeys('dulich_object_detail',['id'=>$obj['object_id']]);
                                                $trans->hmset($key_obj_detail,$obj);
                                            }
                                        }
                                    }
                                }else{
                                    if ($i == self::MAX_OBJECT_PER_TRANSACTION || $i == $count) {
                                        $this->redis->commitTransaction($trans);
                                        $count -= self::MAX_OBJECT_PER_TRANSACTION;
                                        $i = -1;
                                    }
                                    $i+=2;
                                }
                            }
                        }
                    }
                }
            }
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /*--------------- END CRUD CACHE FUNCTIONS ------------------*/
    /**
     * @param $url
     * @return mixed
     */
    private function getAllDataFromAPI($url){
        return @json_decode(file_get_contents($url));
    }

    /**
     * @param $obj
     * @param $term_id
     * @param bool $isDeal
     * @return array
     */
    private function parseDulichObject($obj, $term_id, $isDeal=false){
        $url = 'http://old.dulich.tuoitre.vn';
        $rs =[];
        if($obj){
            if(!$isDeal){
                $rs['object_id'] = $obj->ArticleTravelID;
                $rs['object_title'] = $obj->Title;
                $rs['object_thumbnail'] = $url.$obj->LargerImageUrl;
                $rs['object_terms'] = $obj->ChannelID;
                $rs['object_content'] = $obj->Content;
                $rs['object_excerpt'] = $obj->Head;
                $rs['object_tags'] = $obj->Tag;
                $rs['object_old_url'] = $obj->ArticleFullUrl;
                $rs['object_date'] = strtotime($obj->PublishTime);
                $rs['object_slug'] = str_replace([' ','.',','],'-',strtolower(stripVietnamese($obj->Title)));
                $rs['term_id'] = $term_id;
            }else{
                $rs['object_id'] = $obj->TravelDealID;
                $rs['object_title'] = $obj->Title;
                $rs['object_thumbnail'] = $url.$obj->ImageUrl;
                $rs['object_date_departure'] = $obj->DateDeparture;
                $rs['object_content'] = $obj->Content;
                $rs['object_excerpt'] = $obj->Head;
                $rs['object_date'] = strtotime($obj->PublishTime);
                $rs['object_slug'] = str_replace([' ','.',','],'-',strtolower(stripVietnamese($obj->Title)));
                $rs['price_old'] = $obj->PriceOld;
                $rs['price_new'] = $obj->PriceNew;
                $rs['object_old_url']= $url.$obj->TravelDealFullUrl;
                $rs['term_id'] = $term_id;
            }
        }
        return $rs;
    }

    /**
     * @param $prior
     * @return array|bool|void
     */
    public function getListWithSportObject($prior)
    {
        try {
            $sport_object_list_key = parent::getKeys('sport_object_list', ['prior' => $prior]);
            $sport_objects = $this->redis->zrevrangebyscore($sport_object_list_key, '-inf', '+inf', false);
            if ($sport_objects === false) {
                return array();
            } else {
                return $sport_objects;
            }
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * @param $host
     * @param $prior
     * @param $max
     * @return bool|mixed|void
     */
    public function buildListWithSportObject($host, $prior, $max)
    {
        try {
            //check connection
            $this->ping();

            // get list key
            $sport_object_list_key = parent::getKeys('sport_object_list', ['prior' => $prior]);


            // curl to host to get sport object
            $data = self::getSportObjects($host, $prior, $max);

            // set to key if result is not empty
            if (!empty($data)) {
                self::deleteKeys($sport_object_list_key);

                $sport_object_list_key = $this->redis->getKey($sport_object_list_key);

                $trans = $this->redis->beginTransaction(\Redis::PIPELINE);
                foreach ($data as $k => $obj) {
                    $trans->zadd($sport_object_list_key, intval($obj['object_date']), $obj);
                }

                return $this->redis->commitTransaction($trans);

            } else {
                return false;
            }

        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * @param $host
     * @param $prior
     * @param $max
     * @return array
     */
    protected function getSportObjects($host, $prior, $max)
    {
        try {
            // curl to get sport objects now
            // api don't support max items
            $url = 'http://' . $host . '/api/getarticles?priority=' . (int)$prior;

            // parse to array
            $result = \CrawlHelper::getAllDataFromAPI($url);
            $data = [];
            if (!empty($result)) {
                foreach ($result as $k => $item) {
                    $temp['object_id'] = $item->object_id;
                    $temp['object_date'] = strtotime($item->object_date);
                    $temp['object_title'] = $temp['object_name'] = $item->object_title;
                    $temp['object_excerpt'] = $item->object_excerpt;
                    $temp['object_slug'] = $item->object_url;

                    // render base thumbnail url
                    preg_match('/(.*)i\/s[0-9]{3}\/(.*)/mi', $item->object_thumbnail_big, $thumbnail);
                    $temp['object_thumbnail'] = [!empty($thumbnail[2]) ? $thumbnail[2] : '', !empty($thumbnail[1]) ? $thumbnail[1] : ''];

                    $data[] = $temp;
                    unset($temp);

                    if ($k > $max)
                        break;
                }
            }

            return $data;

        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * build list ids by meta key
     *
     * @param $meta_key
     * @param $meta_value
     * @param string $object_type
     * @param array $object_ids
     * @param string $type
     * @return bool|void
     */
    public function buildListByFeatured($meta_key, $meta_value, $object_type = 'article' , $object_ids = [] , $type = 'homepage')
    {
        try {
            //check connection
            $this->ping();
            $numberOfSortedSet = count($object_ids);
            $limit = 0;

            switch($meta_value){
                case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_1:
                    $limit = SortPage::FIRST_LIMIT;break;
                case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_2:
                    $limit = SortPage::SECOND_LIMIT;break;
                case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_3:
                    $limit = SortPage::THIRD_LIMIT;break;
                default:
                    $limit = SortPage::FIRST_LIMIT;break;
            }
            $mode_key = parent::getKeys('object_meta_new',
                [
                    'meta_key'    => $meta_key,
                    'meta_value'  => $meta_value,
                    'object_type' => $object_type
                ]
            );
            // Remove old object list sorted list
            $lists = self::getListByMeta2018('display_order' , $meta_value , $limit , 1 , $object_type , [-1, time()] , []);
            if(!empty($lists))
                foreach($lists as $key => $list){
                    $this->ping();
                    $this->redis->zrem($mode_key , (string)$list['id']);
                }
            // Add new object to sorted list
            $object_ids = array_reverse($object_ids);
            $object_ids = array_combine(range(1, count($object_ids)), array_values($object_ids));
            for($i = $limit ; $i > 0 ; $i--)
            {
                // Discuss ?????
                $this->ping();
                $this->redis->zadd($mode_key , $i , $object_ids[$i]);
            }
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    public function buildListFeaturedOrderPage($order , $page_id , $object_ids , $content_type = 'article')
    {
        try {
            //check connection
            $this->ping();
            $numberOfSortedSet = count($object_ids);
            $limit = 0;
            // Check order page example like ttn
            $checker = Term::findOne($page_id);
            switch($order){
                case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_1:
                    if(strpos($checker->slug , 'ttn') === false){
                        $limit = SortPage::FIRST_LIMIT_TTN;
                    }else{
                        $limit = SortPage::FIRST_LIMIT;
                    }
                    break;
                case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_2:
                    if(strpos($checker->slug , 'ttn') === false){
                        $limit = SortPage::SECOND_LIMIT_TTN;
                    }else{
                        $limit = SortPage::SECOND_LIMIT;
                    }
                    break;
                case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_3:
                    if(strpos($checker->slug , 'ttn') === false){
                        $limit = SortPage::THIRD_LIMIT_TTN;
                    }else{
                        $limit = SortPage::THIRD_LIMIT;
                    }
                    break;
                default:
                    $limit = SortPage::FIRST_LIMIT;
                    break;
            }
            $mode_key = parent::getKeys('term_list_new',
                [
                    'id'    => $page_id,
                    'prior' => $order
                ]
            );
            if(self::deleteKeys($mode_key)){
                // Add new object to sorted list
                $object_ids = array_reverse($object_ids);
                $object_ids = array_combine(range(1, count($object_ids)), array_values($object_ids));
                var_dump($object_ids);
                for($i = $limit ; $i > 0 ; $i--)
                {
                    $this->ping();
                    $this->redis->zadd($mode_key , $i , $object_ids[$i]);
                }
            }
        }   catch(\Exception $ex)  {
            parent::log($ex->getMessage());
        }
    }

    /**
     * get list of object id by meta key and meta value 2018 version
     *
     * @param $meta_key
     * @param $meta_value
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param array $between_date
     * @param array $exclude_ids
     * @param string $return_type
     * @return bool|void
     */
    public function getListByMeta2018($meta_key, $meta_value, $number = self::MAX_OBJECT_PER_META, $page = '0', $object_type = 'article', $between_date = [], $exclude_ids = [], $return_type = 'array')
    {
        $total_in_cache = 0;
        $object_meta_key = parent::getKeys('object_meta_new', ['meta_key' => $meta_key, 'meta_value' => $meta_value, 'object_type' => $object_type]);
        return self::getListFromSortedSet($object_meta_key, $page, $number, $total_in_cache, $between_date, $exclude_ids);
    }

    /**
     * get list by tag
     *
     * @param $tag_id
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param array $between_date
     * @param array $exclude_term_ids
     * @param string $return_type
     * @return array|bool|void
     */
    public function getListByTag($tag_id, $number = self::MAX_OBJECTS_PER_TAG_PAGE, $page = '0', $object_type = 'article', $between_date = [], $exclude_term_ids = [], $return_type = 'array')
    {
        $total_in_cache = 0;
        $list_by_tag_key = parent::getKeys('list_by_tag', ['id' => $tag_id]);
        return self::getListFromSortedSet($list_by_tag_key, $page, $number, $total_in_cache, $between_date, $exclude_term_ids);
    }

    /**
     * @param $app_id
     * @param $cat_id
     * @param int $limit
     * @return array|int|void
     */
    public function getMostComments($app_id, $cat_id, $limit = 10)
    {
        if ($app_id) {
            $categories = $cat_id ? '::cat_id::' . $cat_id : '';
            $redis_key = 'Most_comment::app_id::' . $app_id . $categories;
            $list_obj_views = $this->redis->hgetall($redis_key);
            $res = [];
            if ($list_obj_views) {
                foreach ($list_obj_views as $object_id => $views) {
                    $object_detail = self::getObjectDetail($object_id);
                    if (count($object_detail) > 0) {
                        $object_detail['views'] = $views;
                        $res[] = $object_detail;
                        if (count($res) == $limit) break;
                    }
                }

                return $res;
            }
        } else return 0;
    }

    /**
     * @param $app
     * @param $cat
     * @param $limit
     * @param array $object_list
     * @return bool|void
     */
    public function buildMostViewByApp($app, $cat, $limit, $object_list = [])
    {
        try{
            $this->ping();
//            $type = $cat == -1 ? 'most_view_app' : 'most_view_app_cat';
//            $params = $cat == -1 ? ['app_id'=>1] : ['app_id' => 1 , 'cat_id' => $cat];
//            $key = parent::getKeys($type , $params);
            $key = $cat != -1 ? 'Most_view::app_id::'.$app.'::cat_id::'.$cat : 'Most_view::app_id::'.$app;
            if(isConsole())
                parent::log($key);
            $data = null;
            if(self::deleteKeys($key)){
                if(!empty($object_list)){
                    $data = $object_list;
                }
                return $this->redis->hmset($key , $data);
            }
        }catch(\Exception $e){
            parent::log($e->getMessage());
        }
    }

	/**
	 * @param $app
	 * @param $cat
	 * @param $limit
	 * @param array $tag_list
	 * @return bool|void
	 */
	public function buildMostTagViewByApp($app, $cat, $limit, $tag_list = [])
	{
		try{
			$this->ping();
			$key = $cat != -1 ? 'Most_Tag_view::app_id::'.$app.'::cat_id::'.$cat : 'Most_Tag_view::app_id::'.$app;
			if(isConsole())
				parent::log($key);
			$data = null;
			if($this->deleteKeys($key)){
				if(!empty($tag_list)){
					$data = $tag_list;
				}
				return $this->redis->hmset($key , $data);
			}
		}catch(\Exception $e){
			parent::log($e->getMessage());
		}
	}

    /**
     * Build list comment ids by object
     * Sort by: date or like
     *
     * @param $app_id
     * @param $object_id
     * @return bool|string
     */
    public function buildListCommentIdByObject($app_id, $object_id, $parent_id = null, $sort = 'date')
    {
        try {
            $db = new DbLayer();

            // get object key to save to cache system
            if ($sort == 'like') {
                $comments = $db->getListCommentMostLikeByObject($app_id, $object_id, $parent_id);
                if ($parent_id) {
                    $list_comment_key = parent::getKeys('list_comment_child_most_like_by_object_id', array('app_id' => $app_id, 'object_id' => $object_id, 'parent_id' => $parent_id));
                } else {
                    $list_comment_key = parent::getKeys('list_comment_root_most_like_by_object_id', array('app_id' => $app_id, 'object_id' => $object_id));
                }
            } else {
                $comments = $db->getListCommentNewestByObject($app_id, $object_id, $parent_id);
                if ($parent_id) {
                    $list_comment_key = parent::getKeys('list_comment_child_newest_by_object_id', array('app_id' => $app_id, 'object_id' => $object_id, 'parent_id' => $parent_id));
                } else {
                    $list_comment_key = parent::getKeys('list_comment_root_newest_by_object_id', array('app_id' => $app_id, 'object_id' => $object_id));
                }
            }

            // check exist object and key
            // save to redis cache server
            if (!empty($comments) && !empty($list_comment_key)) {
                // remove old list
                self::deleteKeys($list_comment_key);

                if ($sort == 'like') {
                    return self::buildSortedList($list_comment_key, $comments, array('score' => 'like_number', 'member' => 'comment_id'));
                } else {
                    return self::buildSortedList($list_comment_key, $comments);
                }
            } else {
                parent::log("Build list comment id by object - Not found comment list detail or comment list key (RedisLayer )");
                return false;
            }
        } catch (Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
            return false;
        }
    }

    /**
     * Cache the object list give by key
     * can build sorted set with custom score and member
     * which define in $attr
     * example:
     *        $attr = array(
     *                    "score" => 'your_score_field_name_in_object',
     *                    'member' => 'your_score_field_name_in_object'
     *                    );
     *
     * @param $key
     * @param $objects
     * @param array $attr
     * @return bool|string
     */
    protected function buildSortedList($key, $objects, $attr = array())
    {
        try {
            if ($this->redis->isConnected()) {
                $key = $this->redis->getKey($key);
                $count = count($objects);

                // check objects is array of ids and not false
                if (is_array($objects) && $objects) {
                    // Sending too many command in one time would cause timeout error
                    if ($count <= self::MAX_OBJECT_PER_TRANSACTION) {
                        $trans = $this->redis->beginTransaction(\Redis::PIPELINE);
                        foreach ($objects as $k => $object) {
                            // check having object_date and object_id
                            if (!empty($object)) {
                                if (!empty($attr)) {
                                    if (isset($attr['score']) && isset($attr['member'])) {
                                        if (is_array($attr['member'])) {
                                            $members = array();
                                            foreach ($attr['member'] as $v) {
                                                $members[$v] = $object[$v];
                                            }

                                            $trans->zincrby($key, intval($object[$attr['score']]), serialize($members));
                                        } else {
                                            // zrem($key, $member);
                                            $trans->zincrby($key, intval($object[$attr['score']]), intval($object[$attr['member']]));
                                        }
                                    }
                                } else {
                                    if (isset($object['updated_at']) && isset($object['comment_id'])) {
                                        $trans->zadd($key, intval($object['updated_at']), intval($object['comment_id']));
                                    }
                                }
                            }
                        }
                        $this->redis->commitTransaction($trans);
                        return true;
                    } else {
                        $i = 1;
                        foreach ($objects as $object) {
                            if ($i == 1) {
                                $trans = $this->redis->beginTransaction(\Redis::PIPELINE);
                            }
                            if ($i <= self::MAX_OBJECT_PER_TRANSACTION) {
                                if (isset($attr['score']) && isset($attr['member'])) {
                                    if (isset($attr['score']) && isset($attr['member'])) {
                                        if (is_array($attr['member'])) {
                                            $members = array();
                                            foreach ($attr['member'] as $v) {
                                                $members[$v] = $object[$v];
                                            }
                                            $trans->zincrby($key, intval($object[$attr['score']]), serialize($members));
                                        } else
                                            $trans->zincrby($key, intval($object[$attr['score']]), intval($object[$attr['member']]));
                                    }
                                } else {
                                    $trans->zadd($key, intval($object['updated_at']), intval($object['comment_id']));
                                }
                            }
                            if ($i == self::MAX_OBJECT_PER_TRANSACTION || $i == $count) {
                                $this->redis->commitTransaction($trans);
                                $count -= self::MAX_OBJECT_PER_TRANSACTION;
                                $i = 0;
                            }
                            $i++;
                        }
                        return true;
                    }
                } else
                    return 'List comment is null';
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
            return 'Error';
        }
    }

    public function buildCommentDetailByObject($app_id, $object_id, $comment_id, $more_condition = array())
    {
        try {
            $db = new DbLayer();

            $comment_detail[$comment_id] = $db->getCommentDetail($comment_id);

            $key = parent::getKeys('list_comment_detail_by_object_id', array('app_id'=>$app_id,'object_id' => $object_id));

            if (!empty($comment_detail) && !empty($key)) {
                return $this->redis->hmset($key, $comment_detail);
            } else {
                parent::log("Build comment detail by object - Not found comment detail or comment detail key");
                return false;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
            return false;
        }
    }
    public function removeMemberInHashListComment($mode_key, $member)
    {
        return $this->redis->hdel($mode_key, $member);
    }
    /**
     * remove member to sorted set
     *
     * @param $mode_key
     * @param $member
     * @return bool|void
     */
    public function removeMemberInSortedSetComment($mode_key, $member)
    {
        return $this->redis->zrem($mode_key, intval($member));
    }

    /**
     * get list comment by object id
     *
     * @param $app_id
     * @param $object_id
     * @param $number
     * @param string $page
     * @param array $between_date
     * @return array|bool
     */
    public function getListCommentByObject($app_id, $object_id, $parent_id = null, $page = 1, $limit = 10, $sort = 'date', $between_date = array())
    {
        if ($sort == 'like') {
            $between_date = 'null';
            if ($parent_id) {
                $list_comment_key = parent::getKeys('list_comment_child_most_like_by_object_id', array('app_id' => $app_id, 'object_id' => $object_id, 'parent_id' => $parent_id));
            } else {
                $list_comment_key = parent::getKeys('list_comment_root_most_like_by_object_id', array('app_id' => $app_id, 'object_id' => $object_id));
            }
        } else {
            if ($parent_id) {
                $list_comment_key = parent::getKeys('list_comment_child_newest_by_object_id', array('app_id' => $app_id, 'object_id' => $object_id, 'parent_id' => $parent_id));
            } else {
                $list_comment_key = parent::getKeys('list_comment_root_newest_by_object_id', array('app_id' => $app_id, 'object_id' => $object_id));
            }
        }//var_dump($list_comment_key);
        return self::getListFromSortedSetComment($list_comment_key, $app_id, $object_id, $page, $limit, $between_date);
    }

    /**
     * get list from sorted set
     *
     * @param $key
     * @param $app_id
     * @param $object_id
     * @param int $page_num
     * @param int $limit
     * @param array $between_date
     * @param bool $isComment
     * @return array|bool
     */
    private function getListFromSortedSetComment($key,$app_id ,$object_id, $page_num = 1, $limit = 10, $between_date = array(), $isComment = true)
    {
        if ($this->redis->isConnected()) {
            // Paginate
            $page_num = intval($page_num);
            $limit = intval($limit);
            $offset = 0;
            $count = 0;

            if ($page_num != 0 && $limit != 0) {
                $offset = ($page_num - 1) * $limit;
                $count = $limit;
            }

            if (empty($between_date)) {
                $now = time();
                $from = $now - (86400 * CacheDefine::MIN_DATE_LIST);
                $to = $now;
            } else if (isset($between_date[0]) && isset($between_date[1])) {
                $from = $between_date[0] > 0 ? $between_date[0] : '-inf';
                $to = $between_date[1] > 0 ? $between_date[1] : '+inf';
            } else {
                $from = '-inf';
                $to = '+inf';
            }

            $comment_ids = $this->redis->zrevrangebyscore($key, $from, $to, false, $offset, $count);

            if ($comment_ids === false || empty($comment_ids)) {
                return array();
            } else {
                if ($isComment) {
                    $detail_key = parent::getKeys('list_comment_detail_by_object_id', array('app_id'=>$app_id,'object_id' => $object_id));
                    return $this->redis->hmget($detail_key, $comment_ids);
                } else {
                    // return self::getObjectListByIds($comment_ids);
                }
            }

        }
        return false;
    }

    /**
     * get list by term 2018 new version
     *
     *@param int $id
     * @param int $prior
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param string $return_type
     * @param bool $total_in_term
     * @param array $between_date
     * @param array $exclude
     * @return array|bool|void
     */
    public function getListByTerm2018($id = 0, $prior = 0, $number = self::MAX_OBJECTS_PER_TERM_PAGE, $page = '0', $between_date = [], $exclude = [], $object_type = 'article', $return_type = 'array', &$total_in_term = false)
    {
        $term_list_key = parent::getKeys('term_list_new', ['id' => $id, 'prior' => $prior]);
        return self::getListFromSortedSet($term_list_key, $page, $number, $total_in_term, $between_date, $exclude);
    }

    /**
     * build object original with object id
     *
     * @param $id
     * @return bool
     */
    public function buildObjectOriginal($id)
    {
        try {
            //check connection
            $this->ping();
            $db = new DbLayer();
            // get object detail information from database
            $object_original = $db->getObjectOriginal($id);
            // get object key to save to cache system
            if(!empty($object_original))
                $object_original_key = parent::getKeys('object_original', ['id' => $object_original['id']]);
            if (!empty($object_original) && !empty($object_original_key))
                return $this->redis->hmset($object_original_key, $object_original);
            else
                return false;
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    public function zccart($key){
        return $this->redis->zcard($key);
    }

    public function buildValidateLoginErr($key)
    {
        return $this->redis->set($key, 1);
    }

    public function getNumberReqLoginErr($key)
    {
        return $this->redis->get($key);
    }

    public function incrKey($key)
    {
        return $this->redis->incr($key);
    }
    /**
     * build object with random key
     *
     * @param $key
     * @param $data
     * @param $expire
     * @return bool|void
     */
    public function buildObjectWithRandomKey($key, $data, $expire = 0)
    {
        //check connection
        $this->ping();

        $object_random_key = parent::getKeys('random', ['key' => $key]);

        self::deleteKeys($object_random_key);

        if (!empty($object_random_key) && !empty($data)) {
            $result = $this->redis->hmset($object_random_key, $data);
            if ($result && $expire != 0)
                $this->redis->expire($object_random_key, $expire);
            return $result;
        } else
            return false;
    }

    /**
     * @param $id
     * @return bool|void
     */
    public function buildVid($id)
    {
        try {
            //check connection
            $this->ping();
            $db = new DbLayer();
            $video = $db->getVid($id);
            if (!empty($video)){
                $video_key = parent::getKeys('video_info', ['id' => $video[0]]);
                $this->deleteKeys($video_key);
                return $this->redis->hmset($video_key, $video[1]);
            } else
                return false;
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * @param $id
     * @return array|void
     */
    public function getVid($id)
    {
        $vid_key = parent::getKeys('video_info', ['id' => $id]);
        return $this->redis->hgetall($vid_key);
    }

    public function buildDetailTagProfile($id, $data)
    {
        try {
            //check connection
            $this->ping();
//            $list_by_tag_key = parent::getKeys('list_by_tag_event', ['id' => $tagevent_id]);
            $tagEventDetail_key = 'tagProfileDetail_'.$id;
            if ($this->deleteKeys($tagEventDetail_key)) {
                return $this->redis->hmset($tagEventDetail_key, $data);
            }
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    /**
     * @param $id
     * @return array|void
     */
    public function getTagProfileDetail($id)
    {
//        $object_key = parent::getKeys('object_detail', ['id' => $id]);
        $tagEventDetail_key = 'tagProfileDetail_'.$id;
        return $this->redis->hgetall($tagEventDetail_key);
    }

    public function buildListTagProfileByTerm($ids = array())
    {
        try {
            //check connection
            $this->ping();

            $db = new DbLayer();
//            $list_by_tag_key = parent::getKeys('list_by_tag_event', ['id' => $tagevent_id]);
            foreach ($ids as $id) {
                $list_by_tag_key = '_list_tag_profile_by_term_'.$id;
                if ($this->deleteKeys($list_by_tag_key)) {
                    $tagsProfile = $db->getListTagProfileByTerm($id);
                    return $this->redis->hmset($list_by_tag_key, $tagsProfile);
                }
            }
        } catch (\Exception $ex) {
            parent::log($ex->getMessage());
        }
    }

    public function getListTagProfileByTerm($id)
    {
        $list_by_tag_key = '_list_tag_profile_by_term_'.$id;
        return $this->redis->hgetall($list_by_tag_key);
    }

    /**
     * @param int $id
     * @return bool|void
     */
    public function buildCharacters($id = 0)
    {
        if ($id != 0) {
            try {
                //check connection
                $this->ping();

                $db = new DbLayer();

                // get character detail information from database
                $character_detail = $db->getCharacterDetail($id);
                // get character key to save to cache system
                $character_key_id = parent::getKeys('characters', ['id' => $id]);
                $character_key_slug = parent::getKeys('characters', ['id' => $character_detail['character_slug']]);
                // check exist character and key
                // save to redis cache server
                if (!empty($character_detail) && !empty($character_key_id) && !empty($character_key_slug)) {

                    // set display name by page description
//                    if (!empty($character_detail['character_name']) && !empty($character_detail['character_description'])) {
//                        $character_detail['character_name'] = $character_detail['character_description'];
//                    }
                    self::deleteKeys($character_key_id);
                    self::deleteKeys($character_key_slug);

                    // set cache key by id
                    $result1 = $this->redis->hmset($character_key_id, $character_detail);

                    // set cache key by slug
                    $result2 = $this->redis->hmset($character_key_slug, $character_detail);

                    return ($result1 && $result2);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     *  Get character detail
     *
     * @param $param
     * @param string $mode
     * @return array|void
     */
    public function getCharacterDetail($param, $mode = 'id')
    {
        $character_key = parent::getKeys('characters', ['id' => $param]);
        return $this->redis->hgetall($character_key);
    }

    /**
     * get list by character
     *
     * @param $character_id
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param array $between_date
     * @param array $exclude_term_ids
     * @param string $return_type
     * @return array|bool|void
     */
    public function getListByCharacter($character_id, $number = self::MAX_OBJECTS_PER_CHARACTER, $page = '0', $object_type = 'article', $between_date = [], $exclude_term_ids = [], $return_type = 'array')
    {
        $total_in_cache = 0;
        $list_by_char_key = parent::getKeys('list_by_character', ['id' => $character_id]);
        return self::getListFromSortedSet($list_by_char_key, $page, $number, $total_in_cache, $between_date, $exclude_term_ids);
    }

    /**
     * @param int $id
     * @return bool|void
     */
    public function buildListChar($id = 0)
    {
        if ($id != 0) {
            try {
                //check connection
                $this->ping();

                $db = new DbLayer();

                // get character detail information from database
                $character_detail = $db->getCharacterDetail($id);
                // get list key to save to cache system
                $list_char_follow = parent::getKeys('list_character', ['id' => \common\components\constants\object\Constant::CHAR_FOLLOW]);
                $list_char_like = parent::getKeys('list_character', ['id' => \common\components\constants\object\Constant::CHAR_LIKE]);
                $list_char_view = parent::getKeys('list_character', ['id' => \common\components\constants\object\Constant::CHAR_VIEW]);
                // check exist character and key
                // save to redis cache server
                if (!empty($character_detail)) {
                    // delete old keys list char follow
                    $this->removeMemberInSortedSet($list_char_follow, $character_detail['id']);

                    // delete old keys list char follow
                    $this->removeMemberInSortedSet($list_char_like, $character_detail['id']);

                    // delete old keys list char follow
                    $this->removeMemberInSortedSet($list_char_view, $character_detail['id']);

                    // set cache list char by follow
                    $result = $this->addMemberToSortedSet($list_char_follow, $character_detail['character_follow'], $character_detail['id']);

                    // set cache list char by like
                    $result1 = $this->addMemberToSortedSet($list_char_like, $character_detail['character_like'], $character_detail['id']);

                    // set cache list char by view
                    $result2 = $this->addMemberToSortedSet($list_char_view, $character_detail['character_view'], $character_detail['id']);

                    return ($result && $result1 && $result2);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * @param int $id
     * @return bool|void
     */
    public function disListChar($id = 0)
    {
        if ($id != 0) {
            try {
                //check connection
                $this->ping();

                $db = new DbLayer();

                // get character detail information from database
                $character_detail = $db->getCharacterDetail($id);
                // get list key to save to cache system
                $list_char_follow = parent::getKeys('list_character', ['id' => \common\components\constants\object\Constant::CHAR_FOLLOW]);
                $list_char_like = parent::getKeys('list_character', ['id' => \common\components\constants\object\Constant::CHAR_LIKE]);
                $list_char_view = parent::getKeys('list_character', ['id' => \common\components\constants\object\Constant::CHAR_VIEW]);
                // check exist character and key
                // save to redis cache server
                if (!empty($character_detail)) {
                    // delete old keys list char follow
                    $result =  $this->removeMemberInSortedSet($list_char_follow, $character_detail['id']);

                    // delete old keys list char follow
                    $result1 = $this->removeMemberInSortedSet($list_char_like, $character_detail['id']);

                    // delete old keys list char follow
                    $result2 = $this->removeMemberInSortedSet($list_char_view, $character_detail['id']);

                    return ($result && $result1 && $result2);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * @param int $id
     * @return bool|void
     */
    public function disCharacters($id = 0)
    {
        if ($id != 0) {
            try {
                //check connection
                $this->ping();

                $db = new DbLayer();

                // get character detail information from database
                $character_detail = $db->getCharacterDetail($id);
                // get character key to save to cache system
                $character_key_id = parent::getKeys('characters', ['id' => $id]);
                $character_key_slug = parent::getKeys('characters', ['id' => $character_detail['character_slug']]);
                // check exist character and key
                // save to redis cache server
                if (!empty($character_detail) && !empty($character_key_id) && !empty($character_key_slug)) {

                    // set display name by page description
//                    if (!empty($character_detail['character_name']) && !empty($character_detail['character_description'])) {
//                        $character_detail['character_name'] = $character_detail['character_description'];
//                    }
                    $result1 = self::deleteKeys($character_key_id);
                    $result2 = self::deleteKeys($character_key_slug);

                    return ($result1 && $result2);
                } else
                    return false;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * get list by character
     *
     * @param $field
     * @param int $number
     * @param array $between
     * @return array|bool|void
     */
    public function getListCharacter($field, $number, $between = [])
    {
        $total_in_cache = 0;
        $number = !empty($number) ? $number : self::MAX_NUMBER_CHARACTER;
        $key_list_char = parent::getKeys('list_character', ['id' => $field]);
        return self::getListCharSortedSet($key_list_char, $page = 1, $number, $total_in_cache, $between);
    }


    /**
     * get list from sorted set
     *
     * @param $key
     * @param int $page_num
     * @param int $limit
     * @param int $total_in_cache
     * @param array $between
     * @return array|bool
     */
    private function getListCharSortedSet($key, $page_num = 1, $limit = 20, &$total_in_cache = 0, $between = [])
    {
        if ($this->redis->isConnected()) {
            // Paginate
            $page_num = intval($page_num);
            $limit = intval($limit);
            $offset = 0;
            $count = 0;

            if ($page_num != 0 && $limit != 0) {
                $offset = ($page_num - 1) * $limit;
                $count = $limit;
            }

            $from = isset($between[0]) > 0 ? $between[0] : '-inf';
            $to = isset($between[1]) > 0 ? $between[1] : '+inf';
            $char_ids = $this->redis->zrevrangebyscore($key, $from, $to, false, $offset, $count);
            if (empty($char_ids)) {
                return [];
            }

            $total_in_cache = $this->redis->zcard($key);

            // count exclude or null object
            $exclude_or_null_object = 0;

            $characters = self::getCharList($char_ids, $exclude_or_null_object);

            return ZyzHelpers::remHarassKeyword($characters);
        }
        return false;
    }

    /**
     * Get list of object given by list of object ids
     *
     * @param $ids
     * @return array|bool
     */
    private function getCharList($ids)
    {
        if ($ids != false && is_array($ids)) {
            $chars = [];
            foreach ($ids as $id) {
                $char = self::getCharacterDetail($id);
                if (isset($char))
                    $chars[] = $char;
            }
            return $chars;
        } else {
            return false;
        }

    }

    /**
     * get list by character
     *
     * @param $character_id
     * @return array|bool|void
     */
    public function getNumObjByChar($character_id)
    {
        $list_by_char_key = parent::getKeys('list_by_character', ['id' => $character_id]);
        $total_in_cache = $this->redis->zcard($list_by_char_key);
        return $total_in_cache;
    }

    public function buildTopTagObjList(){
		try {
			//check connection
			$this->ping();
			$db = new DbLayer();
			$tags = $db->getTopTagObjList();
			if (!empty($tags)){
				$top_tag_key = parent::getKeys('top_tag');
				$this->deleteKeys($top_tag_key);
				return $this->redis->hmset($top_tag_key, $tags);
			} else
				return false;
		} catch (\Exception $ex) {
			parent::log($ex->getMessage());
		}
	}

	public function getTopTagObjList()
	{
		try{
			$tag_key = parent::getKeys('top_tag');
			$list  =[];
			$cache  =$this->redis->hgetall($tag_key);
			if(!empty($cache)){
				foreach($cache as $k => $v){
					$list[] = self::getObjectDetail($v['object_id']);
				}
			}
			return $list;
		}catch(\Exception $ex){
			parent::log($ex->getMessage());
		}
	}

    /**
     * @param $member_id
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param array $between_date
     * @param array $exclude_term_ids
     * @param string $return_type
     * @param int $app_id
     * @return array|bool
     */
    public function getListByMember($member_id, $number = self::MAX_OBJECTS_PER_MEMBER, $page = '0', $object_type = 'article', $between_date = [], $exclude_term_ids = [], $return_type = 'array', $app_id = 15)
    {
        $total_in_cache = 0;
        $list_by_tag_key = parent::getKeys('list_by_member', ['id' => $member_id], $app_id);
        return self::getListFromSortedSet($list_by_tag_key, $page, $number, $total_in_cache, $between_date);
    }

    /**
     * build all objects if $id = 0, otherwise build object with $id
     *
     * @param int $id
     * @param bool $force_slug
     * @return bool|void
     */
    public function buildObjectsVer2($id = 0, $force_slug = false)
    {
        if ($id != 0) {
            try {
                $this->ping();

                $db = new DbLayer();

                // get object detail information from database
                $object_detail = $db->buildObjectDetailVer2($id);
//                print_r($object_detail);exit();

                if (!empty($object_detail) && $force_slug) {

                    echo "\n Pre Object_slug: " . (!empty($object_detail['object_slug']) ? $object_detail['object_slug'] : '') . "\n";
                    /*ReCreate Slug for url*/

                    if (!empty($object_detail['term_primary']) && !empty($object_detail['object_terms'])) {
                        foreach ($object_detail['object_terms'] as $temp_term) {
                            if ($temp_term['id'] == $object_detail['term_primary']) {
                                $term_slugs =  explode("/", $temp_term['slug']);
                                break;
                            }
                        }
                    }
                    if (empty($term_slugs) && !empty($object_detail['object_terms'][0])) {
                        $term_slugs =  explode("/", $object_detail['object_terms'][0]['slug']);
                    }
                    $is_video_term = false;
                    if (!empty($term_slugs)){
                        foreach ($term_slugs as $k => $v){
                            if (strpos($v, 'video') !== false) {
                                $is_video_term = true;
                                break;
                            }
                        }
                    }
                    if ($is_video_term)
                        $term_slug = 'video';
                    else
                        $term_slug = !empty(end($term_slugs)) ? end($term_slugs) : 'tin-tuc';

                    $object_detail['object_slug'] = $term_slug . '/' . toSlug(stripVietnamese($object_detail['object_title']), true, true);

                    # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                    //$check_slug = Object::find()
                    //    ->where(['object_slug' => $object_detail['object_slug']])
                    //    ->andWhere(['!=', 'id', $id])
                    //    ->count();
                    $check_slug = 0;
                    if ($check_slug > 0)
                        $object_detail['object_slug'] .= ('-' . generateString());

                    // Check app id
                    if(isset($object_detail['taxonomy_id']) && $object_detail['taxonomy_id']  > 1)
                        $object_detail['object_url'] = $db->buildPublicUrlObj($object_detail['object_slug'], $id,null, PageConstant::PAGE_PREFIX_DETAIL_VI);
                    else
                        $object_detail['object_url'] = $db->buildPublicUrlObj($object_detail['object_slug'], $id);
                    // update db
                    # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                    //$obj = Object::findOne($id);
                    $obj = null;
                    if (!empty($obj)){
                        $obj->object_slug = $object_detail['object_slug'];
                        $obj->object_date = (string)$obj->object_date;
                        if ($obj->save()){
                            z()->elastic->indexObject($obj,true, $obj->object_type);
                        } else {
                            $error = \yii\widgets\ActiveForm::validate($obj);
                            echo "\n Error validate : \n";
                            foreach ($error as $key => $value) {
                                foreach ($value as $item) {
                                    echo '[Error] ' . $item;
                                    echo "\n";
                                }
                            }
                        }
                    }
                    echo "\n End rebuild url for object SUCCESS: " . $id . " \n\n";
                }
                if (!empty($object_detail['object_status']) && $object_detail['object_status'] == \common\components\constants\object\Constant::OBJECT_STATUS_PUBLISHED) {
                    // get object key to save to cache system
                    $object_key_id = parent::getKeys('object_detail', ['id' => $id]);
                    $object_key_slug = parent::getKeys('object_detail', ['id' => $object_detail['object_slug']]);

                    // check exist object and key
                    // save to redis cache server
                    if (!empty($object_detail) && !empty($object_key_id) && !empty($object_key_slug)) {
                        $old_cache = self::getObjectDetailAll($id);

                        //delete key object by id
                        if (!empty($old_cache)){
                            self::deleteKeys($object_key_id);
                            echo "\n Delete old cache by id SUCCESS: " . $object_key_id . " \n";
                        }

                        //delete key object by slug
                        if (!empty($old_cache['object_slug'])) {
                            $obj_by_slug = self::getObjectDetailAll($old_cache['object_slug']);
                            if (!empty($obj_by_slug['id']) && $obj_by_slug['id'] == $id){
                                $object_key_old_slug = parent::getKeys('object_detail', ['id' => $old_cache['object_slug']]);
                                self::deleteKeys($object_key_old_slug);
                                echo "\n Delete old cache by slug SUCCESS: " . $object_key_old_slug . " \n";
                            }
                        }

                        echo "\n Begin rebuild cache object_detail \n";

                        $result = $this->redis->hmset($object_key_id, $object_detail);
                        if ($result) {
                            echo " Build cache by id SUCCESS: " . $object_key_id . " \n";
                        } else {
                            echo " Build cache by id FAILED: " . $object_key_id . " \n";
                        }

                        $result2 = $this->redis->hmset($object_key_slug, $object_detail);
                        if ($result2) {
                            echo " Build cache by slug SUCCESS: " . $object_key_slug . " \n";
                        } else {
                            echo " Build cache by slug FAILED: " . $object_key_slug . " \n";
                        }
                        echo "\n";
                        return ($result && $result2);
                    } else
                        return false;
                }
                return true;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    /**
     * update object_date for object and rebuild slug, url
     *
     * @param int $id
     * @param bool $force_slug
     * @return bool|void
     */
    public function buildObjectsVer3($id = 0, $force_slug = false)
    {
        if ($id != 0) {
            try {
                $this->ping();

                $db = new DbLayer();

                // get object detail information from database
                $object_detail = $db->buildObjectDetailVer2($id);

                // force rebuild slug and update object_date for object
                if ($force_slug && !empty($object_detail)) {
                    // update db
                    # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                    //$obj = Object::findOne($id);
                    $obj = null;
                    if (!empty($obj)){
                        $obj->object_slug = $object_detail['object_slug'];
                        $obj->object_date = (string)$obj->created_gmt;
                        if ($obj->save()){
                            z()->elastic->indexObject($obj,true, $obj->object_type);
                        } else {
                            $error = \yii\widgets\ActiveForm::validate($obj);
                            echo "\n Error validate : \n";
                            foreach ($error as $key => $value) {
                                foreach ($value as $item) {
                                    echo '[Error] ' . $item;
                                    echo "\n";
                                }
                            }
                        }
                    }
                }
                if (!empty($object_detail['object_status']) && $object_detail['object_status'] == \common\components\constants\object\Constant::OBJECT_STATUS_PUBLISHED) {
                    $object_detail['object_date'] = !empty($object_detail['created_gmt']) ? $object_detail['created_gmt'] : strtotime("-60 days");
                    // get object key to save to cache system
                    $object_key = parent::getKeys('object_detail', ['id' => $id]);

                    // check exist object and key
                    // save to redis cache server
                    if (!empty($object_detail) && !empty($object_key)) {
                        if ($force_slug)
                            self::deleteKeys($object_key);
                        echo "\n Begin rebuild cache Object Detail: " . $object_key ." \n";
                        $result = $this->redis->hmset($object_key, $object_detail);
                        if ($result) {
                            echo " Build cache Success: " . $object_key . " \n";
                            return true;
                        } else {
                            echo " Build cache Failed: " . $object_key . " \n";
                            return false;
                        }
                    } else
                        return false;
                }
                return true;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    public function getVccResourceByRsId($rs_id = 0){
        try{
            if (!empty($rs_id)) {
                $vcc_rs = \common\models\vccresource\redis\RedisVccResource::find()->where(['resource_id' => $rs_id])->asArray()->one();
                if (!empty($vcc_rs))
                    return $vcc_rs;
            }
            return false;
        } catch (\Exception $ex){
            parent::log($ex->getMessage());
        }
    }

    public function getListMetaByPage($page_id = 0){
        try{
            $result = [];
            if (!empty($page_id)) {
                $list_meta = \common\models\pageblock\redis\PageDynamicMeta::find()->where(['page_id' => $page_id])->asArray()->all();
                if (!empty($list_meta)){
                    $result['page_id'] = $page_id;
                    foreach ($list_meta as $key => $value) {
                        if (!empty($value['meta_key']))
                            $result[$value['meta_key']] = !empty($value['meta_value']) ? $value['meta_value'] : '';
                    }
                }
            }
            return $result;
        } catch (\Exception $ex){
            parent::log($ex->getMessage());
        }
    }

    public function getListTagByPos($id = 0){
        try{
            $result = [];
            if (!empty($id)){
                $tag_pos = \common\models\tagposition\redis\TagPositionCache::find()->where(['id' => $id])->andWhere(['status' => \common\models\tagposition\redis\TagPositionCache::TAG_POS_STATUS_ACTIVE])->asArray()->one();
                if (!empty($tag_pos['list_tag'])){
                    $arrTagId = explode(',', (string)$tag_pos['list_tag']);
                    if (!empty($arrTagId)) {
                        foreach ($arrTagId as $key => $value) {
                            if (strpos($value, ConstantDefine::RTAG_ID_PREFIX) !== false) {
                                $id = str_replace(ConstantDefine::RTAG_ID_PREFIX, '', $value);
                                $tag = z()->dbHelper->getRtagById($id);
                                if (!empty($tag)) {
                                    $tag['is_rtag'] = true;
                                }
                            } else {
                                $tag = z()->dbHelper->getTagById($value);
                            }
                            if (!empty($tag))
                                $result[] = $tag;
                        }
                    }
                }
            }
            return $result;
        } catch (\Exception $ex){
            parent::log($ex->getMessage());
        }
    }

    public function getRtagById($id){
        try {
            if (!empty($id)){
                $rtag = \common\models\rtag\redis\RtagCache::find()
                    ->where(['id' => $id])
                    ->andWhere(['rtag_status' => \common\models\rtag\redis\RtagCache::RTAG_STATUS_ACTIVE])
                    ->asArray()
                    ->one();
                if (!empty($rtag)) {
                    $rtag = array_merge($rtag,
                        [
                            'tag_name' => !empty($rtag['rtag_name']) ? $rtag['rtag_name'] : '',
                            'tag_slug' => !empty($rtag['rtag_slug']) ? $rtag['rtag_slug'] : '',
                        ]
                    );
                    if (!empty($rtag['child_tags'])){
                        $arrTagId = explode(',', (string)$rtag['child_tags']);
                        if (!empty($arrTagId)) {
                            foreach ($arrTagId as $key => $value) {
                                $tag = z()->dbHelper->getTagById($value);
                                if (!empty($tag))
                                    $rtag['list_tag'][] = $tag;
                            }
                        }
                    }
                }
            }
            return !empty($rtag) ? $rtag : [];
        } catch (\Exception $ex){
            parent::log($ex->getMessage());
        }
    }

    public function getRtagBySlug($slug){
        try {
            if (!empty($slug)){
                $rtag = \common\models\rtag\redis\RtagCache::find()
                    ->where(['rtag_slug' => $slug])
                    ->andWhere(['rtag_status' => \common\models\rtag\redis\RtagCache::RTAG_STATUS_ACTIVE])
                    ->asArray()
                    ->one();
                if (!empty($rtag)) {
                    $rtag = array_merge($rtag,
                        [
                            'tag_name' => !empty($rtag['rtag_name']) ? $rtag['rtag_name'] : '',
                            'tag_slug' => !empty($rtag['rtag_slug']) ? $rtag['rtag_slug'] : '',
                        ]
                    );
                    if (!empty($rtag['child_tags'])){
                        $arrTagId = explode(',', (string)$rtag['child_tags']);
                        if (!empty($arrTagId)) {
                            foreach ($arrTagId as $key => $value) {
                                $tag = z()->dbHelper->getTagById($value);
                                if (!empty($tag))
                                    $rtag['list_tag'][] = $tag;
                            }
                        }
                    }
                }
            }
            return !empty($rtag) ? $rtag : [];
        } catch (\Exception $ex){
            parent::log($ex->getMessage());
        }
    }

    public function getListByRtag($rtag_id, $number = 10, $page = 1, $between_date = [], $exclude_ids = [], $app_id = 15){
        try{
            $list = [];
            if (!empty($rtag_id)){
                $rtag = \common\models\rtag\redis\RtagCache::find()
                    ->where(['id' => $rtag_id])
                    ->andWhere(['rtag_status' => \common\models\rtag\redis\RtagCache::RTAG_STATUS_ACTIVE])
                    ->asArray()
                    ->one();
                if (!empty($rtag['child_tags'])){
                    $arrTagId = explode(',', (string)$rtag['child_tags']);
                    if (!empty($arrTagId)) {
                        foreach ($arrTagId as $key => $value) {
                            $objects = z()->dbHelper->getListByTag($value, $number * $page, 1, $between_date, $exclude_ids);
                            $list = !empty($objects) ? array_merge($list, $objects) : $list;
                            if (!empty($list) && count($list) >= ($number * $page)){
                                break;
                            } else {
                                if (!empty($objects)) {
                                    foreach ($objects as $k => $v) {
                                        if (!empty($v['id']))
                                            $exclude_ids['object'][] = $v['id'];
                                    }
                                }
                            }
                        }
                    }
                }
            }
            $result = array_slice($list, ($page - 1) * $number, $number);
            return $result;
        } catch (\Exception $ex){
            parent::log($ex->getMessage());
        }
    }

    public function getCountByRtag($rtag_id, $between_date = [], $exclude_ids = [], $app_id = 15){
        try{
            $total = 0;
            if (!empty($rtag_id)){
                $rtag = \common\models\rtag\redis\RtagCache::find()
                    ->where(['id' => $rtag_id])
                    ->andWhere(['rtag_status' => \common\models\rtag\redis\RtagCache::RTAG_STATUS_ACTIVE])
                    ->asArray()
                    ->one();
                if (!empty($rtag['child_tags'])){
                    $arrTagId = explode(',', (string)$rtag['child_tags']);
                    if (!empty($arrTagId)) {
                        foreach ($arrTagId as $key => $value) {
                            $count = z()->dbHelper->zccard(getenv('DATA_DRIVER_PREFIX') . '_klbt_' . $value);
                            if (!empty($count)){
                                $objects = z()->dbHelper->getListByTag($value, $count, 1, $between_date, $exclude_ids);
                                if (!empty($objects)){
                                    foreach ($objects as $k => $v){
                                        if (!empty($v['id']))
                                            $exclude_ids['object'][] = $v['id'];
                                    }
                                }
                                $total += count($objects);
                            }
                        }
                    }
                }
            }
            return $total;
        } catch (\Exception $ex){
            parent::log($ex->getMessage());
        }
    }

    public function buildMappingDetail($id){
        if ($id != 0) {
            try {
                $this->ping();

                $db = new DbLayer();

                // get object detail information from database
                $mapping_detail = $db->buildMappingDetail($id);

                if (!empty($mapping_detail['generate_id']) && !empty($mapping_detail['type']) && !empty($mapping_detail['target_id'])) {
                    // get object key to save to cache system
                    $mapping_by_id_key = parent::getKeys('mapping_by_id', ['id' => $mapping_detail['generate_id']]);
                    $mapping_by_target_key = parent::getKeys('mapping_by_target', ['id' => $mapping_detail['target_id'], 'type' => $mapping_detail['type']]);

                    // save to redis cache server
                    if (!empty($mapping_by_id_key) && !empty($mapping_by_target_key)) {

                        self::deleteKeys($mapping_by_id_key);
                        self::deleteKeys($mapping_by_target_key);

                        echo "\n Begin rebuild cache mapping_detail \n";

                        $result = $this->redis->hmset($mapping_by_id_key, $mapping_detail);
                        if ($result) {
                            echo " Build cache by id SUCCESS: " . $mapping_by_id_key . " \n";
                        } else {
                            echo " Build cache by id FAILED: " . $mapping_by_id_key . " \n";
                        }

                        $result2 = $this->redis->hmset($mapping_by_target_key, $mapping_detail);
                        if ($result2) {
                            echo " Build cache by target SUCCESS: " . $mapping_by_target_key . " \n";
                        } else {
                            echo " Build cache by target FAILED: " . $mapping_by_target_key . " \n";
                        }
                        echo "\n";
                        return ($result && $result2);
                    } else
                        return false;
                }
                return true;
            } catch (\Exception $ex) {
                parent::log($ex->getMessage());
            }
        }
    }

    public function getMappingById($mapping_id, $app_id = 15){
        $mapping_key = parent::getKeys('mapping_by_id', ['id' => $mapping_id]);
        return $this->redis->hgetall($mapping_key);
    }

    public function getMappingByTarget($mapping_id, $type, $app_id = 15){
        $mapping_key = parent::getKeys('mapping_by_target', ['id' => $mapping_id, 'type' => $type]);
        return $this->redis->hgetall($mapping_key);
    }

    public function getChildObjectDetailAll($child_id){
        $child_detail_key = parent::getKeys('child_object_detail', ['id' => $child_id]);
        return $this->redis->hgetall($child_detail_key);
    }

    public function getChildObjectDetail($child_id){
        $child_detail_key = parent::getKeys('child_object_detail', ['id' => $child_id]);
        $data = $this->redis->hgetall($child_detail_key);
        if (empty($data['object_status']) || empty($data['object_date']) || $data['object_status'] != ConstantDefine::OBJECT_STATUS_PUBLISHED || $data['object_date'] > time()){
            return [];
        }
        return $data;
    }

    /**
     * get list by character with mapping
     *
     * @param $character_id
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param array $between_date
     * @param array $exclude_term_ids
     * @param string $return_type
     * @return array|bool|void
     */
    public function getListByCharacterWithMapping($character_id, $number = self::MAX_OBJECTS_PER_CHARACTER, $page = '0', $object_type = 'article', $between_date = [], $exclude_term_ids = [], $return_type = 'array')
    {
        $total_in_cache = 0;
        $list_by_char_key = parent::getKeys('list_by_character_mapping', ['id' => $character_id]);
        return self::getListFromSortedSetWithMapping($list_by_char_key, $page, $number, $total_in_cache, $between_date, $exclude_term_ids);
    }

    /**
     * get list from sorted set
     *
     * @param $key
     * @param int $page_num
     * @param int $limit
     * @param int $total_in_cache
     * @param array $betweenDate
     * @param array $excluded
     * @return array|bool
     */
    private function getListFromSortedSetWithMapping($key, $page_num = 1, $limit = 20, &$total_in_cache = 0, $betweenDate = [], $excluded = [])
    {
        if ($this->redis->isConnected()) {
            // Paginate
            $page_num = intval($page_num);
            $limit = intval($limit);
            $offset = 0;
            $count = 0;

            if ($page_num != 0 && $limit != 0) {
                $offset = ($page_num - 1) * $limit;
                $count = $limit;
            }
            // from date - to date
            if((bool)stristr($key, parent::KEY_META_NEW) === true) {
                $tmp =explode('_' , $key);
                $from  = 1;
                switch(end($tmp)){
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_1:
                        $to = SortPage::FIRST_LIMIT;
                        break;
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_2:
                        $to = SortPage::SECOND_LIMIT;
                        break;
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_3:
                        $to = SortPage::THIRD_LIMIT;
                        break;
                    default:
                        $to = SortPage::FIRST_LIMIT;
                        break;
                }
            }else if ((bool)stristr($key, parent::KEY_TERM_LIST_NEW) === true) {
                $tmp =explode('_' , $key);
                $from  = 1;
                $termInf = Term::findOne($tmp[2]);
                if(!$termInf) return false;
                switch(end($tmp)){
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_1:
                        if($termInf->slug === 'ttn' || strpos($termInf->slug , 'ttn') !== false){
                            $to = SortPage::FIRST_LIMIT_TTN;
                        }else {
                            $to = SortPage::FIRST_LIMIT;
                        }
                        break;
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_2:
                        if($termInf->slug === 'ttn' || strpos($termInf->slug , 'ttn') !== false){
                            $to = SortPage::SECOND_LIMIT_TTN;
                        }else {
                            $to = SortPage::SECOND_LIMIT;
                        }
                        break;
                    case \common\components\constants\object\Constant::DISPLAY_ORDER_LEVEL_3:
                        if($termInf->slug === 'ttn' || strpos($termInf->slug , 'ttn') !== false){
                            $to = SortPage::THIRD_LIMIT_TTN;
                        }else {
                            $to = SortPage::THIRD_LIMIT;
                        }
                        break;
                    default:
                        $to = SortPage::FIRST_LIMIT;
                        break;
                }
            } else
                if (empty($betweenDate)) {
                    $now = time();
                    $from = $now - (86400 * \common\components\constants\object\Constant::MIN_DATE_LIST);
                    $to = $now;
                } else {
                    $from = $betweenDate[0] > 0 ? $betweenDate[0] : '-inf';
                    $to = $betweenDate[1] > 0 ? $betweenDate[1] : '+inf';
                }

            $mapping_ids = $this->redis->zrevrangebyscore($key, $from, $to, false, $offset, $count);
            if ($mapping_ids === false) {
                return false;
            }

            $total_in_cache = $this->redis->zcard($key);

            // count exclude or null object
            $exclude_or_null_object = 0;

            $objects = self::getObjectListByMappings($mapping_ids, $excluded, $exclude_or_null_object);

            if($exclude_or_null_object > 0 && $offset < $total_in_cache){
                $offset = $page_num * $limit;
                $count = $exclude_or_null_object;
                $mapping_ids = $this->redis->zrevrangebyscore($key, $from, $to, false, $offset, $count);
                $temp_objects = self::getObjectListByMappings($mapping_ids, $excluded, $exclude_or_null_object);
                if(is_array($temp_objects))
                    $objects = array_merge($objects, $temp_objects);
            }

            return ZyzHelpers::remHarassKeyword($objects);
        }
        return false;
    }

    /**
     * Get list of object given by list of mapping ids
     *
     * @param $mapping_ids
     * @param $excluded_ids
     * @param $count
     * @return array|bool
     */
    private function getObjectListByMappings($mapping_ids, $excluded_ids = [], &$count = 0)
    {
        if ($mapping_ids != false && is_array($mapping_ids)) {
            $objects = [];
            foreach ($mapping_ids as $id) {
                $mapping = self::getMappingById($id);
                if (!empty($mapping['type']) && !empty($mapping['target_id'])){
                    switch ($mapping['type']){
                        case 'object':
                            $obj = self::getObjectDetail($mapping['target_id']);
                            if (isset($obj['id']) && self::validateObject($obj, $excluded_ids))
                                $objects[] = $obj;
                            else
                                $count++;
                            break;
                        case 'child_object':
                            $child_obj = self::getChildObjectDetail($mapping['target_id']);
                            if (isset($child_obj))
                                $objects[] = $child_obj;
                            break;
                        default:
                            break;
                    }
                }
            }
            return $objects;
        } else {
            return false;
        }
    }
}