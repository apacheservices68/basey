<?php
/**
 * Created by PhpStorm.
 *
 * @author <apacheservices68@gmail.com>
 * @package Db layer
 * @version 2.0
 */

namespace common\components\data;

use backend\models\manager\AppManagement;
use backend\modules\comment\components\CacheDefine;
use backend\modules\tagprofile\models\TagProfile;
use common\models\App;
use common\models\comment\Comment;
use backend\modules\narrative\models\NarrativeEvent;
use backend\modules\tweet\models\Tweet;
use common\components\constants\object\Constant;
use common\components\constants\pageblock\PageConstant;
use common\components\zyz\ConstantDefine;
use common\components\zyz\ZyzHelpers;
use common\content\content_type\article\Article;
use common\models\comment\LikeStat;
use common\models\KeyStorageItem;
use common\models\menuitem\MenuItem;
//use common\models\object\Object;
use common\models\objectmeta\ObjectMeta;
use common\models\objectoriginal\ObjectOriginal;
use common\models\objectresource\ObjectResource;
use common\models\objectresource\VideoInfo;

use common\models\Resource;
use common\models\tag\Tag;
use common\models\tagrelationship\TagRelationship;
use common\models\term\Term;
use common\models\User;
use common\models\WidgetMenu;
use common\models\WidgetText;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPageBlock;

class DbLayer extends DataLayer
{
    # 12092026 V2 article reads live beside the V1 methods.
    use ArticleReadV2;

    const OBJECT_STATUS_PUBLISHED = 1;
    const TERM_STATUS_ACTIVE = 1;
    const PAGE_DEFAULT = 0;
    const OBJECT_TYPE_DEFAULT = 'article';

    const PAGE_PREFIX_VI = 'tin';

    const PAGE_BLOCK_ACTIVE = 1;
    const PAGE_BLOCK_DISABLE = 2;

    const PAGE_ACTIVE = 1;
    const PAGE_DISABLE = 2;

    public function __construct()
    {
    }

    public static function getPageStatus($id = null)
    {
        $results = [
            self::PAGE_ACTIVE => t("backend", "Active"),
            self::PAGE_DISABLE => t("backend", "Disable"),
        ];
        return $id === null  ? $results : $results[$id];
    }

    public static function getPageBlockStatus()
    {
        return [
            self::PAGE_BLOCK_ACTIVE => t("backend", "Active"),
            self::PAGE_BLOCK_DISABLE => t("backend", "Disable"),
        ];
    }

    const ZYZ_APP_MANAGEMENT_ACTIVE = 1;
    const ZYZ_APP_MANAGEMENT_DISABLE = 0;

    public static function getAppStatus($id = null){
        $results = [
            self::ZYZ_APP_MANAGEMENT_ACTIVE => t('backend','Active'),
            self::ZYZ_APP_MANAGEMENT_DISABLE => t('backend','Disable')
        ];
        return $id === null  ? $results : $results[$id];
    }

    /**
     * check redis server is connected
     *
     * @return bool
     */
    public function isConnected()
    {
        // check connection
        return true;
    }

    /**
     * @param $meta_key
     * @param $meta_value
     * @param $object_type
     * @param array $object_ids
     * @return bool|void
     * @throws \Throwable
     */
    public function buildListByMeta($meta_key, $meta_value, $object_type = self::OBJECT_TYPE_DEFAULT, $object_ids = [])
    {
        if (empty($object_ids) || !is_array($object_ids) || !($meta_key) || !($meta_value)) return false;

        # Remove old record
        self::excuteBeforeBuildMeta($meta_key, $meta_value, $object_ids);

        foreach ($object_ids as $k => $obj_id) {
            $model = new ObjectMeta();
            $model->object_id = $obj_id;
            $model->meta_key = $meta_key;
            $model->meta_value = (string)$meta_value;
            $model->save();
            if ($meta_value == 1) break;
        }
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
     * @param array $between_date
     * @param array $exclude_object_ids
     * @param string $return_type
     * @param integer $app_id
     * @return array|string
     */
    public function getListByMeta($meta_key, $meta_value, $number = self::MAX_OBJECTS_PER_PRIOR_PAGE, $page = '0', $object_type = 'article', $between_date = [], $exclude_object_ids = [], $return_type = 'array'  ,$app_id  =12)
    {
        try {
            $list = [];
            # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
            //$objects = Object::find()
            //    ->where('object_status = :object_status AND object_type = :object_type', [
            //        ':object_status' => self::OBJECT_STATUS_PUBLISHED,
            //        ':object_type'   => $object_type
            //    ])
            //    ->joinWith([
            //        'objectMetas' => function (ActiveQuery $query) use ($meta_key, $meta_value) {
            //            $query->where('meta_key = :meta_key AND meta_value = :meta_value', [
            //                ':meta_key'   => $meta_key,
            //                ':meta_value' => $meta_value
            //            ]);
            //        }]);

            //if (!empty($exclude_object_ids))
            //    $objects->andWhere(['NOT IN', 'id', $exclude_object_ids]);
            //#self::addRangeDateQuery($objects, $between_date);

            //$pagination = ZyzHelpers::getPagination($page, $number);

            //$objects->offset($pagination['offset'])
            //    ->limit($pagination['limit'])
            //    ->orderBy(['created_at' => SORT_DESC]);
            //$objects = $objects->all();
            $objects = [];

            if (!empty($objects)) {
                foreach ($objects as $object) {
                    $list[] = self::buildObjectDetail($object);
                }
            }

            return $list;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * Get list by existing objects list
     *
     * @param array $objects
     * @return array|bool
     */
    public function getListByMetaByExists(array $objects ){
        try {
            $list  =false;
            if(!empty($objects)){
                foreach ($objects as $object) {
                    $list[] = self::buildObjectDetail($object);
                }
            }
            return $list;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    public function buildListByTerm($id, $prior, $object_type = 'article')
    {

    }

    /**
     * get list by term id and term prior
     *
     * @param int $tid
     * @param int $prior
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param string $return_type
     * @param bool $total_in_term
     * @param array $between_date
     * @param array $exclude_term_ids
     * @param int $app_id
     * @return array|string
     */
    public function getListByTerm(
        $tid = -1,
        $prior = 0,
        $number = self::MAX_OBJECTS_PER_TERM_PAGE,
        $page = '0',
        $object_type = self::OBJECT_TYPE_DEFAULT,
        $between_date = [],
        $exclude_term_ids = [],
        $return_type = 'array',
        $total_in_term = false,
        $app_id = 12){
        try {
            $list = [];
            $classObj = ZyzHelpers::getObjectType($object_type);
            /** @var Object|Article $classObj */
            $objects = $classObj::find()
                ->where('object_status = :object_status AND object_type = :object_type', [
                    ':object_status' => self::OBJECT_STATUS_PUBLISHED,
                    ':object_type'   => $object_type
                ]);

            if ($tid != -1) {
                $objects->joinWith([
                    'objectTerm' => function (ActiveQuery $query) use ($tid, $prior, $exclude_term_ids) {
                        if (is_numeric($tid) && $tid >= 0) {
                            $query->where('term_id = :tid', [
                                ':tid' => $tid
                            ]);
                        } else if (is_array($tid) && !empty($tid)) {
                            $query->where(['IN', 'term_id', $tid]);
                        }
                        if (is_numeric($prior) && $prior >= 0) {
                            $query->andWhere('data = :priority_in_term', [
                                ':priority_in_term' => $prior
                            ]);
                        }
                        if (!empty($exclude_term_ids)) {
                            $query->andWhere(['NOT IN', 'term_id', $exclude_term_ids]);
                        }
                    }]);
            }
            self::addRangeDateQuery($objects, $between_date);

            $pagination = ZyzHelpers::getPagination($page, $number);

            $objects->offset($pagination['offset'])
                ->limit($pagination['limit'])
                ->orderBy(['created_at' => SORT_DESC])
                ->groupBy('id');

            $objects = $objects->all();

            if (!empty($objects)) {
                foreach ($objects as $object) {
                    $list[] = self::buildObjectDetail($object);
                }
            }

            return $list;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }


    /**
     * @param null $object
     * @param array $resource_types
     * @param int $related
     * @return array
     * @throws \yii\web\HttpException
     */
    public static function buildObjectDetail($object = null, $resource_types = [], $related = parent::MAX_OBJECTS_RELATED)
    {
        $result = [];
        /** @param Article $object */
        if(is_int($object)) $object = ZyzHelpers::loadDetailModel('\common\models\object\Object' , (int)$object);

        if ($object === null) return $result;

        # Get all object attributes to $result for return
        $result = $object->attributes;

        # Rebuild term data
        $_terms = [];
        $terms = $object->terms;
        if ($terms) {
            foreach ($terms as $term) {
                $_terms[] = [
                    'id'          => $term->id,
                    'name'        => $term->name,
                    'slug'        => $term->slug,
                    'description' => $term->description,
                    'order'       => $term->order,
                    'prior'       => $term->objectTerm->data
                ];
                unset($term);
            }
        }
        $result['object_terms'] = $_terms;

        # Get all metas of object to $result
        $metas = $object->objectMetas;
        if ($metas) {
            foreach ($metas as $meta) {
                if ($value = @json_decode($meta->meta_value))
                    $result[$meta->meta_key] = $value;
                else
                    $result[$meta->meta_key] = $meta->meta_value;
            }
        }

        // filter by resource type, if resource type empty, get all
        $resources = [];
        if (!empty($resource_types)) {
            foreach ($resource_types as $type) {
                $resource_list = self::getObjectResourcesById($object->id, $type);
                $resources[] = $resource_list;
            }
        } else {
            $resources[] = self::getObjectResourcesById($object->id);
        }
        $result['resources'] = $resources;

        # Get thumbnail of object
        $res_thumb = self::getObjectThumbnail($object->id);

        if ($res_thumb != null) {
            $result['object_thumbnail'] = $result['object_poster']['file'] = $result['object_poster']['thumb'] = $res_thumb['resource_path'];
        }

        if (isset($resources[0]) && !empty($resources[0])) {
            foreach ($resources[0] as $resource_list) {
                if (!empty($resource_list['resource_content'])) {
                    foreach ($resource_list['resource_content'] as $resource) {
                        if (isset($resource['resource_poster']) && $resource['resource_poster'] == 1) {
                            $result['object_poster'] = [
                                'file'  => $resource['resource_url'],
                                'thumb' => isset($resource['resource_file_thumb']) ? $resource['resource_file_thumb'] : ''
                            ];
                            break;
                        }
                    }
                }
            }
        }

        # Get object link
        /** @var Object|Article $classObj */
        $classObj = ZyzHelpers::getObjectType($object->object_type);
        // Check app id
        if(isset($result['taxonomy_id']) && $result['taxonomy_id']  > 1)
            $result['object_url'] = $classObj::buildPublicUrl($object->object_slug, $object->id,null, PageConstant::PAGE_PREFIX_DETAIL_VI);
        else
            $result['object_url'] = $classObj::buildPublicUrl($object->object_slug, $object->id);


        // Get tags
        $tags = [];
        $tags_raw = $object->tags;
        if ($tags_raw) {
            foreach ($tags_raw as $k => $tag) {
                if (!empty($tag)) {
                    $temp_tag_info = $tag->attributes;
                    $temp_tag_info['sort'] = $k;
                    unset($temp_tag_info['created_at']);
                    unset($temp_tag_info['updated_at']);
                    $tags[] = $temp_tag_info;
                    unset($temp_tag_info);
                }
            }
        }
        $result['tags'] = $tags;

        // Get related objects
        $result['related_objects'] = [];
        if (!empty($related)) {
            $result['related_objects'] = self::getRelatedObjects($object->id, $related);
        }

        return $result;
    }

    public function buildEventDetails($id){
        $result = [];
        /** @param NarrativeEvent $object */
        $object = ZyzHelpers::loadDetailModel('\backend\modules\narrative\models\NarrativeEvent' , $id);
        if($object){
            $result[] = $object->attributes;
        }
        return $result;
    }

    /**
     * get all resources of object
     *
     * @param $object_id
     * @param string $object_resource_type
     * @return array
     */
    private static function getObjectResourcesById($object_id, $object_resource_type = '')
    {
        try {
            $obj_res = ObjectResource::find()
                ->where('object_id = :object_id', [
                    ':object_id' => $object_id
                ]);
            if ($object_resource_type != '')
                $obj_res->andWhere('type = :type', [
                    ':type' => $object_resource_type
                ]);
            $obj_res = $obj_res->all();

            if (!$obj_res) return null;

            $result = [];

            foreach ($obj_res as $res) {
                $resource = [];
                $resource_content_list = [];

                $resource['object_resource_type'] = $res->type;
                $res_contents = json_decode($res->content, true);
                if (is_array($res_contents)) {
                    foreach ($res_contents as $content) {
                        $resource_content = [];
                        $resource_content['resource_id'] = $content['res_id'];
                        $resource_content['resource_description'] = $content['desc'];
                        $resource_content['resource_order'] = $content['order'];
                        $resource_content['resource_slide'] = isset($content['slide']) ? $content['slide'] : '';
                        $resource_content['resource_thumb'] = isset($content['thumb']) ? $content['thumb'] : '';
                        $resource_content['resource_note'] = isset($content['note']) ? $content['note'] : '';
                        $resource_content['resource_poster'] = isset($content['poster']) ? $content['poster'] : '';
                        if (isCuoi()) {
                            $resource_content['resource_is_vertical'] = isset($content['is_vertical']) ? $content['is_vertical'] : '';
                            $resource_content['resource_is_fb_thumb'] = isset($content['is_fbthumb']) ? $content['is_fbthumb'] : '';
                            $resource_content['resource_is_vertical_15x22'] = isset($content['is_vertical_15x22']) ? $content['is_vertical_15x22'] : '';
                            $resource_content['resource_is_horizontal_26x17'] = isset($content['is_horizontal_26x17']) ? $content['is_horizontal_26x17'] : '';
                            $resource_content['resource_is_square'] = isset($content['is_square']) ? $content['is_square'] : '';
                        }
                        $resource_content['resource_file_thumb'] = isset($content['video_thumb']['main']) ? $content['video_thumb']['main'] : '';

                        // if filetype = audio add new resource_duration when get Object detail.
                        $resource_content['resource_duration'] = isset($content['duration']) ? $content['duration'] : '';
                        $resource_content['resource_additional_info'] = isset($content['additional_info']) ? $content['additional_info'] : '';

                        $r = Resource::findOne($content['res_id']);
                        if ($r) {
                            $resource_content['resource_path'] = $r->path;
                            $resource_content['resource_type'] = $r->type;
                            $resource_content['resource_url'] = $r->path;
                            $resource_content_list[] = $resource_content;
                        }
                    }
                    $resource['resource_content'] = $resource_content_list;
                } else {
                    $resource['resource_content'] = [];
                }
                $result[] = $resource;
            }

            return $result;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * @param $object_id
     * @return null
     */
    private static function getObjectThumbnail($object_id)
    {
        try {
            $resources = self::getObjectResourcesById($object_id, 'slideshow');
            if (empty($resources)) {
                # Check gallery of Media article
                $resources = self::getObjectResourcesById($object_id, 'gallery');
            }
            if (!empty($resources)) {
                foreach ($resources[0]['resource_content'] as $res) {
                    if ($res['resource_thumb'] == 1) {
                        return $res;
                    }
                }
            }
            return null;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    private static function getRelatedObjects($object_id, $max)
    {
        try {
            // init default related objects
            $relatedObjects = [];

            if ($max > 0) {
                # Get related object from manual list
                $objectMeta = ObjectMeta::find()
                    ->where('object_id = :object_id AND meta_key = :meta_key', [
                        ':object_id' => $object_id,
                        ':meta_key'  => 'related_objects'
                    ])->one();

                if (!empty($objectMeta->meta_value) && $value = @json_decode($objectMeta->meta_value , true)) {
                    $objectIds = $value;
                    if (is_array($objectIds) && !empty($objectIds)) {
                        foreach ($objectIds as $id) {
                            # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                            //$temp_obj = Object::findOne($id);
                            $temp_obj = null;
                            $object = self::buildObjectDetail($temp_obj, [], 0);
                            if ($object) {
                                unset($object['object_content']);
                                $relatedObjects[] = $object;
                            }
                            if (count($relatedObjects) == $max) break;
                        }
                    }
                }
            }

            return $relatedObjects;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * @param ActiveQuery $query
     * @param array $between_date
     */
    private static function addRangeDateQuery(&$query, $between_date = [])
    {
        try {
            if (!empty($between_date)) {
                # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                //$query->andWhere(['BETWEEN', Object::tableName() . '.created_at', $between_date[0], $between_date[1]]);
            } else {
                # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                //$query->andWhere(['BETWEEN', Object::tableName() . '.created_at', time() - (self::TIME_ON_DATE * self::MIN_DATE_LIST), time()]);
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * @param $meta_key
     * @param $meta_value
     * @param array $object_ids
     * @throws \Throwable
     */
    private static function executeBeforeBuildMeta($meta_key, $meta_value, $object_ids = [])
    {
        try {
            ObjectMeta::deleteAll('meta_key = :meta_key AND meta_value = :meta_value', [
                ':meta_key'   => $meta_key,
                ':meta_value' => $meta_value
            ]);

            if ($meta_value == 1)
                $list_ids[] = $object_ids[0];
            else
                $list_ids = $object_ids;

            $metas = ObjectMeta::find()->where('meta_key = :meta_key', [
                ':meta_key' => $meta_key
            ])->andWhere(['IN', 'object_id', $list_ids])->all();
            if ($metas) {
                foreach ($metas as $meta) {
                    $meta->delete();
                }
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * get page detail information by id or slug
     *
     * @param $param
     * @param string $mode
     * @param bool $bc
     * @return array|mixed|null|void
     */
    public function getPageDetail($param, $mode = 'id' , $bc = true)
    {
        try {
            // init $page value
            $page = $key = null;
            // check mode
            // Old cache keys
//            $key  = ($mode == 'id' && is_numeric($param)) ? env('APP_SECRET') . '::page::id::'.$param :
//                env('APP_SECRET') . '::page::slug::'.$param;
            // New cache keys
            $key  = ($mode == 'id' && is_numeric($param)) ? [DynamicPage::class , (int)$param] : [DynamicPage::class , (string)$param];

            $page = z()->cache->getOrSet($key , function () use ($param , $mode){
                $params  = ($mode == 'id' && is_numeric($param)) ? [$mode => $param] : ['slug' => $param];
                $params  += ['status' => self::PAGE_ACTIVE];
                $data = DynamicPage::find()->where($params)->one();
                return !empty($data) ? $data->toArray() : null;
            }, env('APP_CACHE_DEFAULT_TIMESTAMP'));
            if($bc){
                bc($page);
            }
            // return value
            if ($page !== null) {
                return $page;
            } else {
                parent::log("Page is not found in Database");
                return null;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * @param int $id
     */
    public function buildBlocks($id = 0)
    {
        if ($id !== 0) {
            try {
                $data = $this->getBlockDetail($id);

            } catch (NotFoundHttpException $e) {
                $e->getMessage();
            }
        }
    }

    /**
     * get block detail information
     *
     * @param $id
     * @return array|mixed|null|void
     */
    public function getBlockDetail($id = 0): ?array
    {
        try {
//            $key  = env('APP_SECRET') . '::block::id::'.$id;
            $key = [
                Block::class,
                (string)$id
            ];
            $block = z()->cache->getOrSet($key , function () use ($id){
                return Block::find()->where(['id' => $id])->one()->toArray();
            }, env('APP_CACHE_DEFAULT_TIMESTAMP'));

            if ($block) {
                return $block;
            } else {
                parent::log("Block is not found in Database");
                return null;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * get all block by region or all from page id
     *
     * @param $id
     * @param $region
     * @return array|string|void
     */
    public function getPageBlocks($id, $region = -1)
    {
        try {
            $result = [];
            if ($region == -1) { // meaning find all
                // select page block from db
                $key = [
                    DynamicPageBlock::class,
                    $id,
                    $region
                ];

                $page_blocks = z()->cache->getOrSet($key , function () use ($id){
                    return DynamicPageBlock::find()->where(['page_id' => $id, 'status' => self::PAGE_BLOCK_ACTIVE])->orderBy(['block_order' => 'ASC'])->all();
                }, env('APP_CACHE_DEFAULT_TIMESTAMP'));
//                $page_blocks = DynamicPageBlock::find()->where(['page_id' => $id, 'status' => self::PAGE_BLOCK_ACTIVE])->orderBy(['block_order' => 'ASC'])->all();
                // build array with key = block region and value = array with block ids
                foreach ($page_blocks as $pb) {
                    $tmp_arr = [];
                    $tmp_arr[] = $pb->block_id;

                    if (isset($result[$pb->region]) && is_array($result[$pb->region])) {
                        $result[$pb->region] = array_merge($result[$pb->region], $tmp_arr);
                    } else {
                        $result[$pb->region] = $tmp_arr;
                    }
                }

            } else {
                // select page block from db
                $key = [
                    DynamicPageBlock::class,
                    $id,
                    $region
                ];
                $page_blocks = z()->cache->getOrSet($key , function () use ($id , $region){
                    return DynamicPageBlock::find()->where(['page_id' => $id, 'region' => $region, 'status' => self::PAGE_BLOCK_ACTIVE])->orderBy(['block_order' => 'ASC'])->asArray()->all();
                }, env('APP_CACHE_DEFAULT_TIMESTAMP'));


                foreach ($page_blocks as $pb) {
                    $result[] = $this->getBlockDetail($pb['block_id']);
                }
            }
            return parent::convertData($result);
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    public function getApps($type = 0)
    {
        try {
            $param      = ['status' => self::ZYZ_APP_MANAGEMENT_ACTIVE];
            $config = loadConfig();
//            $key = env('APP_SECRET') . '::front::app';
//            $objects = z()->cache->getOrSet($key , function () use ($key){
//                return ArrayHelper::toArray(App::find()->all());
//            }, 3600);
//
//            if($objects ){
//                var_dump($config);die;
//                $objects = ArrayHelper::getColumn($objects , ['slug']);
//                var_dump($objects);die;
//                return parent::convertData(ArrayHelper::map($objects, $params[0],$params[1]));
//            }
            return $config;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * get menu details by menu id
     *
     * @param int $id
     * @param null $app_id
     * @return array|bool|void
     */
    public function getMenu($id  , $app_id = 12)
    {
        try {
            // get all menu item with menu $id and root menu
            $menu_items = WidgetMenu::findOne(['id' => $id , 'status' => WidgetMenu::STATUS_ACTIVE]);
            if ($menu_items) {
                $result = [];
                foreach ($menu_items as $menu_item) {
                    /** @var WidgetMenu $menu_item */
                    $result[] = [
                        'id'          => $menu_item->id,
                        'order'       => $menu_item->order,
                        'name'        => $menu_item->name,
                        'link'        => buildMenuLink($menu_item),
                        'term_id'     => intval($menu_item->description),
                        'description' => $menu_item->description,
                        'child_menu'  => self::getChildMenu($id, $menu_item->id),
                    ];
                }
                // write log
                parent::log('Found '.count($menu_items).' menu items in Database.');

                // return now
                return $result;
            } else{
                // if not found these menu items in DB, write log and return false
                parent::log("Menu items is  not found in Database");
                return false;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

//    public function getMenu($id  , $app_id = 12)
//    {
//        try {
//            // get all menu item with menu $id and root menu
//            $menu_items = MenuItem::find()->where(['menu_id' => $id, 'parent' => 0, 'status' => 1])->all();
//            if ($menu_items) {
//                $result = [];
//                foreach ($menu_items as $menu_item) {
//                    /** @var MenuItem $menu_item */
//                    $result[] = [
//                        'id'          => $menu_item->id,
//                        'order'       => $menu_item->order,
//                        'name'        => $menu_item->name,
//                        'link'        => buildMenuLink($menu_item),
//                        'term_id'     => intval($menu_item->description),
//                        'description' => $menu_item->description,
//                        'child_menu'  => self::getChildMenu($id, $menu_item->id),
//                    ];
//                }
//                // write log
//                parent::log('Found '.count($menu_items).' menu items in Database.');
//
//                // return now
//                return $result;
//            } else{
//                // if not found these menu items in DB, write log and return false
//                parent::log("Menu items is  not found in Database");
//                return false;
//            }
//        } catch (\Exception $e) {
//            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
//        }
//    }


    /**
     * @return array|bool
     */
    public function getTweets()
    {
        try {
            // get newest tweets
            $tweets = Tweet::find()
                ->where(
                    ['status' => \common\components\constants\tweet\Constant::PUBLISHED]
                )
                ->orderBy(['published' => SORT_DESC])
                ->limit(50)
                ->all();
            if ($tweets) {
                $result = [];
                foreach ($tweets as $tweet) {
                    $result[] = [
                        'id'          => $tweet->id,
                        'content'     => $tweet->content,
                        'bookmark'    => $tweet->bookmark,
                        'author'      => $tweet->author,
                        'published'   => $tweet->published
                    ];
                }
                // write log
                parent::log('Found '.count($tweets).' tweets in Database.');

                // return now
                return $result;
            } else{
                parent::log("Tweets is not found in Database");
                return false;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * get child menu
     *
     * @param $mid
     * @param $id
     * @param bool $recursive
     * @return array|null
     */
    private function getChildMenu($mid, $id, $recursive = true)
    {
        try {
            $menu_items = MenuItem::find()->where(['menu_id' => $mid, 'parent' => $id])->orderBy('order')->all();;
            $result = [];
            foreach ($menu_items as $item) {
                $result[] = [
                    'name'        => $item->name,
                    'link'        => buildMenuLink($item),
                    'child_menu'  => $recursive ? self::getChildMenu($mid, $item->id, false) : [],
                    'description' => $item->description
                ];
            }
            return $result;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * get term detail information
     *
     * @param $param
     * @param string $mode
     * @return array|mixed|null|void
     */
    public function getTermDetail($param, $mode = 'id')
    {
        try {
            $key  = ($mode == 'id' && is_numeric($param)) ? [\common\models\Term::class , (int)$param] : [\common\models\Term::class , (string)pStTs($param)];
            $term = z()->cache->getOrSet($key , function () use ($param , $mode){
                $params  = ($mode == 'id' && is_numeric($param)) ? [$mode => $param] : ['slug' => (string)pStTs($param)];
                $data = \common\models\Term::find()->where($params)->active()->one();
                $data = !empty($data) ? $data->toArray() : null;
                // Children
                $children = \common\models\Term::find()->where(['parent' => $data['id']])->active()->asArray()->all();
                $data['children'] = !empty($children) ? $children : null;
                // Parent
                $data['parent'] = getParents(\common\models\Term::class ,$data['parent'] , 'parent');
                return $data;
            }, env('APP_CACHE_DEFAULT_TIMESTAMP'));
            if ($term != null) {
                return $term;
            } else {
                parent::log(t('backend',"Term is  not found in Database"));
                return null;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    # 12082026 Same shape as getTermDetail($slug, 'slug'), limited to one taxonomy.
    public function getTermDetailV2(int $taxonomyId, string $slug): ?array
    {
        $term = \common\models\Term::find()->where(['taxonomy_id' => $taxonomyId, 'slug' => (string)pStTs($slug)])->active()->one();
        if ($term === null) {
            return null;
        }
        $children = \common\models\Term::find()->where(['parent' => $term->id])->active()->asArray()->all();
        return array_merge($term->toArray(), ['children' => $children ?: null, 'parent' => getParents(\common\models\Term::class, $term->parent, 'parent')]);
    }

    /**
     * get term detail information
     *
     * @param $param
     * @param string $mode
     * @return array|mixed|null|void
     */
    public function getUserDetail($param, $mode = 'id'): ?array
    {
        try {
            $user = null;
            if ($mode == 'id' && is_numeric($param)) {
                $user = User::findOne($param);
            } elseif ($mode == 'username') {
                $user = User::find()->where(['username' => $param])->orderBy('id DESC')->all();
            }
            if ($user != null) {
                return $user->attributes;
            } else {
                parent::log(t('backend',"User is  not found in Database"));
                return null;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * @param $mode_key
     * @return mixed|void
     */
    public function getKeyStorageItem($mode_key)
    {
        try {
            $key =  [
                KeyStorageItem::class,
                $mode_key
            ];
            $result = z()->cache->getOrSet($key , function () use ($mode_key)
            {
                return KeyStorageItem::find()->where(['key' => $mode_key])->asArray()->one();
            }, env('APP_CACHE_DEFAULT_TIMESTAMP'));
            return is_array($result) ? $result['value'] : $result;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    public function buildKeyStorageItem($mode_key, $value)
    {

    }

    public function getObjectsByMetaIcon($key, $page, $limit)
    {
        parent::getObjectsByMetaIcon($key, $page, $limit); // TODO: Change the autogenerated stub
    }

    /**
     * get object details information
     * @param $id
     * @param array $resource_types
     * @param int $related
     * @param string $return_type
     * @return array|bool|string|void
     */
    public function getObjectDetail($id, $resource_types = [], $related = parent::MAX_OBJECTS_RELATED, $return_type = 'array')
    {
        try {
            // init condition and params
            $condition = 'id =:id ';
            $params = [':id' => $id];

            // we just cache for publish object
            // now add condition for checking
            self::addPublishCondition($condition, $params,[-1,-1]);

            // get object detail
            # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
            //$object = Object::find()->where($condition , $params)->one();
            $object = null;

            // check if having object
            if (!empty($object)) {

                // get class of object
                $classObj = ZyzHelpers::getObjectType($object->object_type);

                // if found object, get all object attributes to $result for return
                $result = $object->attributes;
                $terms = [];

                // get all terms of object to $result['object_terms']
                foreach ($object->terms as $k => $term) {
                    $temp = $term->attributes;
                    $temp['prior'] = $object->objectTerm[$k]->data;
                    $terms[] = $temp;
                }
                $result['object_terms'] = $terms;

                // get all metas of object to $result
                $metas = ObjectMeta::find()->where(['object_id' => $id])->all();
//                $metas = ObjectMeta::model()->findAll("meta_object_id=" . $id);
                foreach ($metas as $meta) {
                    if (@json_decode($meta->meta_value, true) != false)
                        $result[$meta->meta_key] = json_decode($meta->meta_value , true);
                    else
                        $result[$meta->meta_key] = $meta->meta_value;
                }

                // get all resources of this object to $result['resources']
                // filter by resource type, if resource type empty, get all
                $resources = [];
                if (!empty($resource_types)) {
                    foreach ($resource_types as $type) {
                        $resource_list = self::getObjectResourcesById($id, $type);
                        $resources[] = $resource_list;
                    }
                } else {
                    $resources[] = self::getObjectResourcesById($id);
                }
                $result['resources'] = $resources;

                // get thumbnail of object
                $res_thumb = self::getObjectThumbnail($id);
                if ($res_thumb != null) {
                    $result['object_thumbnail'] = $result['object_poster']['file'] = $result['object_poster']['thumb'] = $res_thumb['resource_path'];
                }

                if (!empty($resources[0])) {
                    foreach ($resources[0] as $resource_list) {
                        if (!empty($resource_list['resource_content'])) {
                            foreach ($resource_list['resource_content'] as $resource) {
                                if (isset($resource['resource_poster']) && $resource['resource_poster'] == 1) {
                                    $result['object_poster'] = [
                                        'file' => $resource['resource_url'],
                                        'thumb' => isset($resource['resource_file_thumb']) ? $resource['resource_file_thumb'] : ''
                                    ];
                                    break;
                                }
                            }
                        }
                    }
                }

                // get object link
                /** @var Article $classObj */
                $result['object_url'] = $classObj::buildPublicUrl($object->object_slug, $object->id);

                // Get tags
                $tags = [];
//                $tags_raw = explode(',', trim($object->object_tags));
                if (!empty($object->objectTag)) {
                    foreach ($object->objectTag as $k => $obj_tag) {
                        $tag = Tag::findOne($obj_tag->tag_id);
                        if (!empty($tag)) {
                            $temp_tag_info = $tag->attributes;
                            $temp_tag_info['sort'] = $k;
                            $tags[] = $temp_tag_info;
                            unset($temp_tag_info);
                        }
                    }
                }
                $result['tags'] = $tags;

                // Get related objects
                $result['related_objects'] = [];
                if (!empty($related)){
                    $result['related_objects'] = $this->getRelatedObjects($id, $related);
                }
                $result = parent::convertData($result, $return_type);
                return $result;
            } else {
                // return false if object was not found.
                parent::log("Object is not found or unpublished or not in query time");
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }

    }

    /**
     * insert the publish condition into query
     *
     * @param $condition
     * @param $params
     * @param array $between_date
     * @return void
     */
    private function addPublishCondition(&$condition, &$params, $between_date = [])
    {
        try {
            if ($condition != '') {
                // The article must be published
                $condition .= ' AND {{%object}}.object_status =:object_status';
                $params[':object_status'] = Constant::OBJECT_STATUS_PUBLISHED;
            } else {
                // The article must be published
                $condition .= '{{%object}}.object_status =:object_status';
                $params[':object_status'] = Constant::OBJECT_STATUS_PUBLISHED;
            }

            if (!empty($between_date)) {
                if ($between_date[0] > 0) {
                    $condition .= ' AND {{%object}}.object_date > :from_date';
                    $params[':from_date'] = $between_date[0];
                }
                if ($between_date[1] > 0) {
                    $condition .= ' AND {{%object}}.object_date < :to_date';
                    $params[':to_date'] = $between_date[1];
                }
            } else {
                $condition .= ' AND {{%object}}.object_date > :from_date';
                $condition .= ' AND {{%object}}.object_date < :to_date';
                $params[':from_date'] = time() - (86400 * parent::MIN_DATE_LIST);
                $params[':to_date'] = time();
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * Get from DB the list of object ids, specified by tag id.
     *
     * @param $tag_id
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param array $between_date
     * @param array $exclude_term_ids
     * @param string $return_type
     * @return array|string|void
     */
    public function getListByTag($tag_id, $number = self::MAX_OBJECTS_PER_TAG_PAGE, $page = '0', $object_type = 'article', $between_date = [], $exclude_term_ids = [], $return_type = 'array')
    {
        try {
            // check having tag details
            $tag = Tag::findOne($tag_id);
            if(!empty($tag)){
                $classObj = ZyzHelpers::getObjectType($object_type);
                $pagination = ZyzHelpers::getPagination($page, $number);
                $condition = '{{%tag_relationship}}.tag_id =:tag_id';
                $params[':tag_id'] = $tag->id;
                if($object_type != ''){
                    $condition .= ' AND {{%object}}.object_type=:object_type';
                    $params[':object_type'] = $object_type;
                }
                $between_date = empty($between_date) ? [-1, time()] : [];

                self::addPublishCondition($condition, $params, $between_date);
                /** @var Object|Article $classObj */

                $objects = $classObj::find()
                    ->select('{{%object}}.id,{{%object}}.object_date')
                    ->where($condition,$params)
                    ->limit($pagination['limit'])
                    ->offset($pagination['offset'])
                    ->join('JOIN','{{%tag_relationship}}','{{%object}}.id = {{%tag_relationship}}.object_id')
                    ->orderBy('{{%object}}.object_date DESC')
                    ->asArray()
                    ->all();
                parent::log('Found '.count($objects).' objects in Database.', 'trace');
                return parent::convertData($objects, $return_type);
            }else{
                parent::log("Tag is not found in Database.");
                return false;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * get list object by object attribute [PENDING]
     *
     * @param $attribute
     * @param $tid
     * @param int $number
     * @param string $page
     * @param string $object_type
     * @param string $return_type
     * @param array $between_date
     * @param array $exclude_object_ids
     * @return array|bool|string|void
     */
    public function getListByObjectAttr($attribute, $tid = -1, $number = self::MAX_OBJECTS_PER_TERM_PAGE, $page = '0', $object_type = 'article', $between_date = [], $exclude_object_ids = [], $return_type = 'array')
    {
        try {
            # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
            //if(array_key_exists($attribute, Object::instance()->getAttributes())){
            if (false) {
                $check = false;
                $term = Term::findOne($tid);
                if(!empty($term))
                    $check = true;
                if($tid == -1)
                    $check = true;
                if($check){
                    // Building sql query
                    $criteria = new CDbCriteria;
                    $criteria->params = [];
                    $criteria->select = 't.object_id, t.'.trim($attribute).', t.object_date';
                    $criteria->condition = '';

                    // Object type
                    if ($object_type != '') {
                        $criteria->condition .= 't.object_type=:object_type';
                        $criteria->params[':object_type'] = $object_type;
                    }

                    // JOIN {{object_term}}
                    if ($tid != -1) {
                        $criteria->join = 'JOIN {{object_term}} ON {{object_term}}.object_id=t.object_id';
                    }

                    // Term id
                    if (is_numeric($tid) && $tid >= 0) {

                        $criteria->join .= ' AND {{object_term}}.term_id=:term_id';
                        $criteria->params[':term_id'] = $tid;

                    } else if (is_array($tid) && !empty($tid)) {
                        $arr_term_id = '(' . implode(',', $tid) . ')';
                        $criteria->join .= ' AND {{object_term}}.term_id IN ' . $arr_term_id;
                    }

                    if (!empty($exclude_object_ids)) {
                        $arr_term_id = '(' . implode(',', $exclude_object_ids) . ')';
                        $criteria->join .= ' AND {{object_term}}.term_id NOT IN ' . $arr_term_id;
                    }

                    self::addPublishCondition($criteria->condition, $criteria->params, $between_date);

                    $criteria->order = 't.'.trim($attribute).' DESC, t.object_date DESC';

                    $pagination = Helpers::getPagination($page, $number);

                    $criteria->limit = $pagination['limit'];
                    $criteria->offset = $pagination['offset'];
                    $criteria->group = '`t`.`object_id`';
                    $classObj = get_class(ZyzHelpers::getObjectType($object_type));
                    $objects = $classObj::model()->findAll($criteria);
                    // write log
                    parent::log('Found '.count($objects).' objects with '.$attribute.' and term id ' .$tid. ' in Database.');
                    if(isset($objects[0]['object_id']))
                        parent::log('First object id: ' . $objects[0]['object_id']);
                    // return now
                    return parent::convertData($objects, $return_type);
                }else{
                    // if not found this term in DB, write log and return false
                    parent::log("Term is not found in Database.");
                    return false;
                }
            }else{
                parent::log($attribute . " is not exist in Object Model");
                return false;
            }

        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * get tag details
     *
     * @param $param
     * @param string $mode
     * @return array|mixed|null
     */
    public function getTagDetail($param, $mode = 'id')
    {
        try {
            $tag = null;
            if ($mode == 'id' && is_numeric($param)) {
                $tag = Tag::findOne($param);
            } elseif ($mode == 'slug') {
                $condition = '`t`.`slug`=:slug';
                $params = [':slug' => $param];
                $tag = Tag::find()->where($condition, $params);

            }

            $result = null;
            if ($tag != null) {
                // set tag attributes
                $result = $tag->attributes;

                // get tag profile of tag
                $tag_relationships	= TagRelationship::find()->select('object_id')->where(
                    'tag_id =:tag_id',
                    [':tag_id'=>$tag->id]
                )->all();
                $result['tagprofile'] = null;
                if($tag_relationships){
                    $i=0;
                    foreach ($tag_relationships as $v) {
                        # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                        //$object = Object::findOne($v->object_id);
                        $object = null;
                        if($object && !empty($object->object_type) && $object->object_type == 'tagprofile'){
                            $result['tagprofile'] = $object->attributes;
                            break;
                        }
                    }
                }
                return $result;
            } else {
                parent::log("Tag is  not found in Database",'trace');
                return null;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    public function getListCommentNewestByObject($app_id,$object_id, $return_type = 'array')
    {
        try {
            # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
            //$object     =   Object::findOne($object_id);
            $object = null;
            if ($object) {
                $comments = Comment::find()
                    ->select(['id','created_at','updated_at'])
                    ->orderBy(['created_at' => SORT_DESC])
                    ->where(['app_id'=>$app_id,'object_id'=>$object_id])
                    ->all();
                $result = array();
                foreach ($comments as $comment) {
                    $result[] = array(
                        'comment_id' => $comment->id,
                        'updated_at' => ($comment->updated_at == null) ? $comment->created_at : $comment->updated_at
                    );
                }
                return parent::convertData($result, $return_type);
            } else {
                parent::log("Get list comment newest by object - App is  not found in Database ");
                return null;
            }

        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
            return false;
        }
    }

    /**
     * get comment details
     *
     * @param $id
     * @return array|bool|mixed|null
     */
    public function getCommentDetail($id)
    {
        try {
            $comment = Comment::findOne($id);
            // check found or not found
            if ($comment) {
                $result = $comment->attributes;
//                $result['like_number'] = $comment->like_number;
                return $result;
            } else {
                parent::log('Comment with id ' . $id . ' is not found on Database or is not published.');
                return null;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
            return false;
        }
    }

    /**
     * @param $app_id
     * @param $object_id
     * @param int $number
     * @param string $page
     * @param array $between_date
     * @param string $return_type
     * @return array|bool|null|string
     */
    public function getListCommentMostLikeByObject($app_id, $object_id, $parent_id = null, $number = self::MAX_COMMENT_MOST_LIKE, $page = '0', $between_date = array(), $return_type = 'array')
    {
        try {
//            $params = array();
//            $params[':app_id'] = $app_id;
//            $params[':object_id'] = $object_id;

//            $commentCondition = 'SELECT id FROM `cm_comment` `t` WHERE t.app_id = :app_id AND t.object_id = :object_id';
            $condition        = [
                'app_id'=>$app_id,
                'object_id'=>$object_id
            ];

            if ($parent_id) {
//                $commentCondition .= ' AND parent_id = :parent_id ';
//                $params[':parent_id'] = $parent_id;
                $condition[]       =    ['parent_id =>'.$parent_id];
            } else {
//                $commentCondition .= ' AND (parent_id IS NULL OR parent_id = 0)';
                $condition[]       =    ['or',['parent_id'=>null],['parent_id'=>0]];
            }

            # The comment must be published
            try {
                if ($condition != '') {
                    // The article must be published
//                    $condition .= ' AND t.status = :comment_status';
//                    $params[':comment_status'] = CacheDefine::STATUS_PUBLISHED;
                    $condition[]    =   ['status =>'.CacheDefine::STATUS_PUBLISHED];
                } else {
                    // The article must be published
//                    $condition .= 't.status = :comment_status';
//                    $params[':comment_status'] = CacheDefine::STATUS_PUBLISHED;
                    $condition[]    =   ['status =>'.CacheDefine::STATUS_PUBLISHED];
                }

                // check between date
                if (!empty($between_date)) {
                    if ($between_date[0] > 0) {
//                        $condition .= ' AND `t`.`created_at` > :from_date';
//                        $params[':from_date'] = $between_date[0];
                        $condition[]    =    ['>','created_at',$between_date[0]];
                    }
                    if ($between_date[1] > 0) {
//                        $condition .= ' AND `t`.`created_at` < :to_date';
//                        $params[':to_date'] = $between_date[1];
                        $condition[]    =    ['<','created_at',$between_date[1]];
                    }
                } else {
//                    $condition .= ' AND `t`.`created_at` > :from_date';
//                    $condition .= ' AND `t`.`created_at` < :to_date';
//                    $params[':from_date'] = time() - (86400 * CacheDefine::MIN_DATE_LIST);
//                    $params[':to_date'] = time();
                    $condition[]    =   ['between', 'created_at', time() - (86400 * CacheDefine::MIN_DATE_LIST), time()];
                }

            } catch (\Exception $e) {
                parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
                return false;
            }
//            self::addPublishConditionComment($commentCondition, $between_date);
            $commentCondition = Comment::find()
                ->select(['id'])
                ->where($condition)
                ->all();
            $pagination = self::getPagination($page, $number);

            $comments   =   LikeStat::find()
                ->select(['id','comment_id','value'])
                ->where(['app_id'=>$app_id,'object_id'=>$object_id])
                ->andWhere(['in','comment_id',$commentCondition])
                ->orderBy(['value'  =>  SORT_DESC])
                ->offset($pagination['offset'])
                ->limit($pagination['limit'])
                ->all();
            $result = array();
            if ($comments) {
                foreach ($comments as $comment) {
                    $result[] = array(
                        'comment_id' => $comment->comment_id,
                        'like_number' => $comment->value
                    );
                }
            }
            return parent::convertData($result, $return_type);
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
            return false;
        }
    }

    /**
     * @param $page_num
     * @param $limit
     * @return array
     */
    public static function getPagination($page_num, $limit)
    {
        if (is_numeric($page_num)) {
            if ($page_num < 1)
                $page_num = 1;
        } else {
            $page_num = 1;
        }

        if (is_numeric($limit)) {
            if ($limit <= 0)
                $limit = 20;
        } else {
            $limit = 20;
        }

        return array(
            'offset' => ($page_num - 1) * $limit,
            'limit' => $limit
        );
    }

    public function getAppIdByObjectId($object_id)
    {
        $arrApps  =   $this->getApps(0,1);
        $domainObj  = $this->getDomainByObjectId($object_id);
        if (isset($arrApps[$domainObj]) && $arrApps[$domainObj] != '')
            return $arrApps[$domainObj];
        else {
            return 1;
        }
    }

    public function getDomainByObjectId($object_id)
    {
        $scheme = parse_url(($this->getObjectDetail($object_id))['object_url'], PHP_URL_SCHEME );
        $host   = parse_url(($this->getObjectDetail($object_id))['object_url'], PHP_URL_HOST );
        $domain =$scheme . "://" . $host;
        return $domain;
    }

    /**
     * get object original by object id
     *
     * @param $id
     * @return array|bool|mixed|null
     */
    public function getObjectOriginal($id)
    {
        try {
            $original = ObjectOriginal::find()->where(['id'=>$id])->one();
            if ($original) {
                return $original->attributes;
            }
            parent::log("Relation between object and original is not found in ObjectOriginal");
            return false;
        }
        catch (\Exception $e)
        {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * insert the publish condition into query
     *
     * @param $condition
     * @param $params
     * @param array $between_date
     * @return bool
     */
    private function addPublishConditionComment(&$condition, $between_date = array())
    {
        try {
            if ($condition != '') {
                // The article must be published
//                    $condition .= ' AND t.status = :comment_status';
//                    $params[':comment_status'] = CacheDefine::STATUS_PUBLISHED;
                $condition[]    =   ['status =>'.CacheDefine::STATUS_PUBLISHED];
            } else {
                // The article must be published
//                    $condition .= 't.status = :comment_status';
//                    $params[':comment_status'] = CacheDefine::STATUS_PUBLISHED;
                $condition[]    =   ['status =>'.CacheDefine::STATUS_PUBLISHED];
            }

            // check between date
            if (!empty($between_date)) {
                if ($between_date[0] > 0) {
//                        $condition .= ' AND `t`.`created_at` > :from_date';
//                        $params[':from_date'] = $between_date[0];
                    $condition[]    =    ['>','created_at',$between_date[0]];
                }
                if ($between_date[1] > 0) {
//                        $condition .= ' AND `t`.`created_at` < :to_date';
//                        $params[':to_date'] = $between_date[1];
                    $condition[]    =    ['<','created_at',$between_date[1]];
                }
            } else {
//                    $condition .= ' AND `t`.`created_at` > :from_date';
//                    $condition .= ' AND `t`.`created_at` < :to_date';
//                    $params[':from_date'] = time() - (86400 * CacheDefine::MIN_DATE_LIST);
//                    $params[':to_date'] = time();
                $condition[]    =   ['between', 'created_at', time() - (86400 * CacheDefine::MIN_DATE_LIST), time()];
            }

        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
            return false;
        }
    }

    public function getVid($id)
    {
        try {
            $res = null;
            $object = VideoInfo::findOne($id);
            if($object) {
                $res = @json_decode($object->optional , true);
                return [$object->resource_id , $res];
            } else {
                parent::log("Video is not found in Database",'trace');
                return null;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    public function getListTagProfileByTerm($id)
    {
        try {
            $term = Term::findOne($id);
            if (!empty($term)) {
                $tagsProfile = TagProfile::find()
                    ->select('tag_name, id, published_date')
                    ->where(['status' => 1])
                    ->andWhere(['or', ['term_primary' => $id], ['term_foreign' => $id]])
                    ->limit(3)->orderBy('published_date DESC')->asArray()->all();
                parent::log('Found '.count($tagsProfile).' TagProfile with Term '.$id. ' in Database.', 'trace');
                return parent::convertData($tagsProfile, 'array');
            } else {
                parent::log("Term is not found in Database.");
                return false;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    /**
     * get term detail information
     *
     * @param $param
     * @param string $mode
     * @return array|mixed|null|void
     */
    public function getCharacterDetail($param, $mode = 'id')
    {
        try {
            $character = null;
            if ($mode == 'id' && is_numeric($param)) {
                $character = \ttc\models\character\Character::findOne($param);
            } elseif ($mode == 'slug') {
                $character = \ttc\models\character\Character::find()->where(['character_slug' => $param])->orderBy('id DESC')->all();
            }
            if ($character != null) {
                $result = $character->attributes;
                $children  = \ttc\models\character\Character::find()->where(['character_parent' => $character['id'] , 'character_status' => Constant::CHAR_STATUS_ACTIVE])->all();
                if($children){
                    foreach ($children as $k => $child) {
                        $result['children'][$k] = $child->attributes;
                    }
                }

                $social_links = \ttc\models\sociallink\SocialLink::find()->where(['user_id' => $character->id])->all();
                if ($social_links) {
                    foreach ($social_links as $key => $value) {
                        $result['social_link'][$key] = $value->link;
                    }
                }

                $character_metas = \ttc\models\character\CharacterMeta::find()->where(['character_id' => $character->id])->all();
                if (!empty($character_metas)){
                    foreach ($character_metas as $k => $v){
                        if (!empty($v->meta_key))
                            $result['character_metas'][$v->meta_key] = !empty($v->meta_value) ? $v->meta_value : '';
                    }
                }
                return $result;
            } else {
                parent::log(t('backend',"Character is  not found in Database"));
                return null;
            }
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    public function getTopTagObjList(){
		try {
			// check having tag details
			$tag = z()->db->createCommand('select distinct object_id, updated_at from zyz_tag_relationship order by updated_at DESC limit 10')->queryAll();
			$r = [];
			$i = 0;
			foreach($tag as $k => $v){
				if($i == 4) break;
				# 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
				//$t = \ttc\models\object\Object::findOne($v['object_id']);
				$t = null;
				if(isset($t->object_status) && $t->object_status == 1){
					$r[] = $v;
					$i++;
				}
			}
			if(!empty($r)){
				parent::log('Found '.count($r).' objects in Database.', 'trace');
				return $r;
			}else{
				parent::log("Tags is not found in Database.");
				return false;
			}
		} catch (\Exception $e) {
			parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
		}
	}


    /**
     * @param null $object
     * @param array $resource_types
     * @param int $related
     * @return array
     * @throws \yii\web\HttpException
     */
    public static function buildObjectDetailVer2($object = null, $resource_types = [], $related = parent::MAX_OBJECTS_RELATED)
    {
        $result = [];
        /** @param Article $object */
        if(is_int($object)) $object = ZyzHelpers::loadDetailModel('\ttc\models\object\Object' , (int)$object);

        if ($object === null) return $result;

        # Get all object attributes to $result for return
        $result = $object->attributes;

        # Rebuild term data
        $_terms = [];
        $terms = $object->terms;
        if ($terms) {
            foreach ($terms as $term) {
                $_terms[] = [
                    'id'          => $term->id,
                    'name'        => $term->name,
                    'slug'        => $term->slug,
                    'description' => $term->description,
                    'order'       => $term->order,
                    'prior'       => $term->objectTerm->data
                ];
                unset($term);
            }
        }
        $result['object_terms'] = $_terms;

        # Get all metas of object to $result
        $metas = $object->objectMetas;
        if ($metas) {
            foreach ($metas as $meta) {
                if ($value = @json_decode($meta->meta_value))
                    $result[$meta->meta_key] = $value;
                else
                    $result[$meta->meta_key] = $meta->meta_value;
            }
        }

        // filter by resource type, if resource type empty, get all
        $resources = [];
        if (!empty($resource_types)) {
            foreach ($resource_types as $type) {
                $resource_list = self::getObjectResourcesById($object->id, $type);
                $resources[] = $resource_list;
            }
        } else {
            $resources[] = self::getObjectResourcesById($object->id);
        }
        $result['resources'] = $resources;

        # Get thumbnail of object
        $res_thumb = self::getObjectThumbnail($object->id);

        if ($res_thumb != null) {
            $result['object_thumbnail'] = $result['object_poster']['file'] = $result['object_poster']['thumb'] = $res_thumb['resource_path'];
        }

        if (isset($resources[0]) && !empty($resources[0])) {
            foreach ($resources[0] as $resource_list) {
                if (!empty($resource_list['resource_content'])) {
                    foreach ($resource_list['resource_content'] as $resource) {
                        if (isset($resource['resource_poster']) && $resource['resource_poster'] == 1) {
                            $result['object_poster'] = [
                                'file'  => $resource['resource_url'],
                                'thumb' => isset($resource['resource_file_thumb']) ? $resource['resource_file_thumb'] : ''
                            ];
                            break;
                        }
                    }
                }
            }
        }

//        /*ReCreate Slug for url*/
//
//        if (!empty($result['term_primary']) && !empty($result['object_terms'])) {
//            foreach ($result['object_terms'] as $temp_term) {
//                if ($temp_term['id'] == $result['term_primary']) {
//                    $term_slugs =  explode("/", $temp_term['slug']);
//                    break;
//                }
//            }
//        }
//        if (empty($term_slugs) && !empty($result['object_terms'][0])) {
//            $term_slugs =  explode("/", $result['object_terms'][0]['slug']);
//        }
//        $is_video_term = false;
//        if (!empty($term_slugs)){
//            foreach ($term_slugs as $k => $v){
//                if (strpos($v, 'video') !== false) {
//                    $is_video_term = true;
//                    break;
//                }
//            }
//        }
//        if ($is_video_term)
//            $term_slug = 'video';
//        else
//            $term_slug = !empty(end($term_slugs)) ? end($term_slugs) : 'tin-tuc';

//        $result['object_slug'] = $term_slug . '/' . toSlug(stripVietnamese($result['object_title']), true, true);
        # Get object link
        /** @var Object|Article $classObj */
        $classObj = ZyzHelpers::getObjectType($object->object_type);
        // Check app id
        if(isset($result['taxonomy_id']) && $result['taxonomy_id']  > 1)
            $result['object_url'] = self::buildPublicUrlObj($result['object_slug'], $object->id,null, PageConstant::PAGE_PREFIX_DETAIL_VI);
        else
            $result['object_url'] = self::buildPublicUrlObj($result['object_slug'], $object->id);

        // Get tags
        $tags = [];
//        $tags_raw = $object->tags;
        $tags_raw = [];
        if (!empty($object->objectTag)){
            foreach ($object->objectTag as $k => $v){
                $tags_raw[] = \ttc\models\tag\Tag::findOne($v->tag_id);
            }
        }

        if (!empty($tags_raw)) {
            foreach ($tags_raw as $k => $tag) {
                if (!empty($tag)) {
                    $temp_tag_info = $tag->attributes;
                    $temp_tag_info['sort'] = $k;
                    unset($temp_tag_info['created_at']);
                    unset($temp_tag_info['updated_at']);
                    $tags[] = $temp_tag_info;
                    unset($temp_tag_info);
                }
            }
        }
        $result['tags'] = $tags;

        $topic = [];
        if (!empty($result['topic_id'])){
            $topic_detail = \ttc\models\tag\Tag::findOne($result['topic_id']);
            if (!empty($topic_detail)){
                $topic = $topic_detail->attributes;
                unset($topic['created_at']);
                unset($topic['updated_at']);
            }
        }
        $result['topic'] = $topic;

        $result['mapping_id'] = self::getMappingIdForObject($object->id);

        // Get related objects
        $result['related_objects'] = [];
        $result['top_related_objects'] = [];
        if (!empty($related)) {
            $result['related_objects'] = self::getRelatedObjectsVer2($object->id, $related, 'related_objects');
            $result['top_related_objects'] = self::getRelatedObjectsVer2($object->id, $related, 'top_related_objects');
        }

        $result['object_character'] = self::getCharacter($object->id);
        $object_char =


        //get list child object if exits
        $result['child_objects'] = self::getChildObjectsV2($object->id);

        return $result;
    }

    private static function getRelatedObjectsVer2($object_id, $max, $meta_key = 'related_objects')
    {
        try {
            // init default related objects
            $relatedObjects = [];

            if ($max > 0) {
                # Get related object from manual list
                $objectMeta = ObjectMeta::find()
                    ->where('object_id = :object_id AND meta_key = :meta_key', [
                        ':object_id' => $object_id,
                        ':meta_key'  => $meta_key
                    ])->one();

                if (!empty($objectMeta->meta_value) && $value = @json_decode($objectMeta->meta_value , true)) {
                    $objectIds = $value;
                    if (is_array($objectIds) && !empty($objectIds)) {
                        foreach ($objectIds as $id) {
                            # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                            //$temp_obj = Object::findOne($id);
                            $temp_obj = null;
                            $object = self::buildObjectDetailVer2($temp_obj, [], 0);
                            if ($object) {
                                unset($object['object_content']);
                                $relatedObjects[] = $object;
                            }
                            if (count($relatedObjects) == $max) break;
                        }
                    }
                }
            }

            return $relatedObjects;
        } catch (\Exception $e) {
            parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
        }
    }

    public static function buildPublicUrlObj($slug, $id, $redirect_link = null , $prefix_detail = PageConstant::PAGE_PREFIX_DETAIL){
        if ($redirect_link) {
            $url = $redirect_link;
        } else {
            # Base url params after domain
            $base_url = '/' . ltrim(stripVietnamese($slug), '/') . '-' . self::getMappingIdForObject($id) . '.html';
            # Default url
            $url = rtrim(getenv('FRONT_SITE_PATH'), '/') . $base_url;
        }
        return $url;
    }

    private static function getCharacter($object_id){
        $object_character = [];
        if (class_exists('ttc\models\character\Character') && class_exists('ttc\models\objectcharacter\ObjectCharacter')){
            $objectChar =  \ttc\models\objectcharacter\ObjectCharacter::find()->where(['object_id' => $object_id])->one();
            if (!empty($objectChar->character_id)){
                $character = \ttc\models\character\Character::findOne($objectChar->character_id);
                if (!empty($character))
                    $object_character = [
                        'id' => $character->id,
                        'name' => $character->character_name,
                        'description' => $character->character_description,
                        'parent' => $character->character_parent,
                        'slug' => $character->character_slug,
                        'view' => $character->character_view,
                        'like' => $character->character_like,
                        'dislike' => $character->character_dislike,
                        'follow' => $character->character_follow,
                        'avatar' => $character->character_avatar_base_url . $character->character_avatar_path,
                        'banner' => $character->character_banner_base_url . $character->character_banner_path,
                    ];
            }
        }
        return $object_character;
    }

    private static function getChildObjectsV2($object_id){
        $child_objects = [];
        if (class_exists('ttc\modules\content\models\childobject\ObjectRelationship') && z()->has('contentHelper')){
            $objectRelationship =  \ttc\modules\content\models\childobject\ObjectRelationship::find()
                ->where(['parent_object_id' => $object_id])->orderBy(['order' => SORT_ASC])->all();
            if (!empty($objectRelationship)){
                foreach ($objectRelationship as $k => $v){
                    $child_detail = z()->contentHelper->getChildObjectDetail($v->child_object_id);
                    if (!empty($child_detail['object_status']) && $child_detail['object_status'] == \common\components\constants\object\Constant::OBJECT_STATUS_PUBLISHED)
                        $child_objects[] = $child_detail;
                }
            }
        }
        return $child_objects;
    }

    public function buildMappingDetail($id){
        $result = [];
        if (!empty($id) && class_exists('ttc\models\mapping\Mapping')){
            $mapping = \ttc\models\mapping\Mapping::findOne($id);
            if (!empty($mapping))
                $result = $mapping->attributes;
        }
        return $result;
    }

    private static function getMappingIdForObject($id, $app_id = 15){
        $mapping_id = $id;
        if (class_exists('ttc\models\mapping\Mapping') && class_exists('ttc\components\constants\TtcConstant')){
            $mapping = \ttc\models\mapping\Mapping::find()
                ->where(['target_id' =>$id])
                ->andWhere(['type' => \ttc\components\constants\TtcConstant::MAPPING_TYPE_OBJECT])
//                ->andWhere(['app_id' => $app_id])
                ->one();
            if (!empty($mapping->generate_id))
                $mapping_id = $mapping->generate_id;
        }
        return $mapping_id;
    }
}
