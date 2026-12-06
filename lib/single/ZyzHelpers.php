<?php

namespace lib\single;

//use common\models\contentlist\ContentList;
//use common\models\object\Object;
//use common\models\objectlock\ObjectLock;
//use common\models\objectmeta\ObjectMeta;
//use common\models\objectresource\ObjectResource;
//use common\models\objectscore\ObjectScore;
//use common\models\pageblock\PageDynamic;
//use common\models\Resource;
//use common\models\SortPage;
//use common\models\tag\Tag;
//use common\models\term\Term;
use common\models\User;
use Pusher\Pusher;
use Yii;
use yii\console\Application;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use common\components\resource\Constant;
use common\components\constants\contentlist\Constant as ContentConstant;
use common\components\constants\object\Constant as ObjectConstant;
use yii\helpers\HtmlPurifier;
use yii\web\HttpException;
use yii\log\Logger;
use common\components\player\PlayerConstant;
use yii\web\NotFoundHttpException;


/**
 * Class ZyzHelpers
 *
 * @package lib\single
 * @author  Vinh Banh <apacheservices68@gmail.com>
 * @version 1.0
 */
class ZyzHelpers
{

    const ITEM_ON_PAGE_DEFAULT = 20;
    const OFFSET_DEFAULT = 1;
    const ZYZ_LANGUAGE_PATH = '@common/messages';  // Layouts directory
    const ZYZ_INFO_CACHE = 'info::'; // Use this namespace for Info Cache - Parse Ini, Folder Info,..
    static $data;
    const CACHE_LIMITER = 7200;

    static $prePerm = 'ct';
    static $sufPerm = 'Permission';

    public static function getAvailableContentType()
    {
        $return = NULL;
        $filename_ini = "info.ini";
        $path = Yii::getAlias(ConstantDefine::ZYZ_CONTENTTYPE_PATH);
        if (is_dir($path) && is_readable($path)) {
            $available_dirname = get_subfolders_name($path);
            foreach ($available_dirname as $key => $val) {
                $tmp = $path . DIRECTORY_SEPARATOR . $val . DIRECTORY_SEPARATOR . $filename_ini;
                if (is_file($tmp) && is_readable($tmp)) {
                    $return[$val] = parse_ini_file($tmp);
                }
            }
        }

        if (!(z() instanceof Application)) {
            # Check content Type Permission
            foreach ($return as $key => $val) {
                $name = self::$prePerm . ucfirst($key) . self::$sufPerm;

                if (z()->has('db') && false === z()->user->can($name)) {
                    unset($return[$key]);
                }
            }
        }

        return $return;
    }

    public static function getAvailableLanguage()
    {
        $return = NULL;
        $filename_ini = "info.ini";
        $path = Yii::getAlias(self::ZYZ_LANGUAGE_PATH);
        if (is_dir($path) && is_readable($path)) {
            $available_dirname = get_subfolders_name($path);
            foreach ($available_dirname as $key => $val) {
                $tmp = $path . DIRECTORY_SEPARATOR . $val . DIRECTORY_SEPARATOR . $filename_ini;
                if (is_file($tmp) && is_readable($tmp)) {
                    $return[$val] = parse_ini_file($tmp);
                }
            }
        }

        # Check content Type Permission
        foreach ($return as $key => $val) {
            $return[$return[$key]['id']] = $return[$key]['name'];
            unset($return[$key]);
        }
        return $return;
    }

    /**
     * @param $type
     * @param $url
     * @return string
     */
    public static function getImageView($type, $url)
    {
        switch ($type) {
            case 'video':
                return '/img/video.png';
                break;
            case 'audio':
                return '/img/audio.png';
                break;
            case 'application':
                return '/img/files.png';
                break;
            default:
                return $url;
        }
    }

    public static function getAvailableLanguages()
    {
        $langs = [];
        $cache_id = self::ZYZ_INFO_CACHE . 'zyzhelpers-available-lang';
        $langs = z()->cache->get($cache_id);
        if ($langs === false) {
            $folders = get_subfolders_name(Yii::getAlias('@common/messages'));
            foreach ($folders as $folder) {
                if (file_exists(Yii::getAlias('@common/messages/' . $folder) . DIRECTORY_SEPARATOR . 'info.ini')) {
                    $temp = parse_ini_file(Yii::getAlias('@common/messages/' . $folder) . DIRECTORY_SEPARATOR . 'info.ini');
                    $langs[$temp['id']] = $temp;
                }
            }
            z()->cache->set($cache_id, $langs, self::CACHE_LIMITER);
        }

        return $langs;
    }

    /**
     * @param array $exclude
     * @param bool $desc
     * @return array
     * @author Khanh Nguyen
     */
    public static function loadLanguageItems($exclude = [], $desc = true)
    {
        $langs = self::getAvailableLanguages();
        if (count($exclude) > 0) {
            foreach ($exclude as $e) {
                if (isset($langs[$e])) unset($langs[$e]);
            }
        }
        if (count($langs) > 0) {
            $items = [];
            foreach ($langs as $key => $value) {
                if ($desc)
                    $items[$key] = $value['name'];
                else
                    $items[$key] = $value['lang'];
            }

            return $items;
        }
    }

    /**
     * @return mixed
     * @author Khanh Nguyen
     */
    public static function mainLanguage()
    {
        $langs = self::getAvailableLanguages();
        return $langs[key($langs)]['id'];
    }

    /**
     * Function to Get Available Layouts
     **/
    public static function getAvailableLayouts($render_view = false)
    {
        if (is_dir(Yii::getAlias('@template'))) {
            $layouts = \template\components\TemplateHelpers::getAvailableLayouts($render_view);
        } else {
            $cache_id = $render_view ? self::ZYZ_INFO_CACHE . 'zyzhelpers-available-layouts' : self::ZYZ_INFO_CACHE . 'zyzhelpers-available-layouts-false';
            $layouts = z()->cache->get($cache_id);
            $layouts = false;
            if ($layouts === false) {
                //Need to implement Cache HERE
                $layouts = [];
                $folders = get_subfolders_name(Yii::getAlias('@common/layouts'));
                foreach ($folders as $folder) {
                    $temp = parse_ini_file(Yii::getAlias('@common/layouts/' . $folder) . DIRECTORY_SEPARATOR . 'info.ini');
                    if ($render_view)
                        $layouts[$temp['id']] = $temp['name'];
                    else
                        $layouts[$temp['id']] = $temp;
                }
                z()->cache->set($cache_id, $layouts, self::CACHE_LIMITER);
            }
        }
        return $layouts;
    }

    /**
     * Function to Get All Apps Available
     **/

    public static function getAllApps($return_path = false)
    {
        $cache_id = self::ZYZ_INFO_CACHE . 'zyzhelpers-apps';
        $apps = z()->cache->get($cache_id);
        if ($apps === false) {
            $apps = [];
            $folders_app = get_subfolders_name(Yii::getAlias('@app') . DIRECTORY_SEPARATOR . '..');
            foreach ($folders_app as $folder) {
                if (file_exists(Yii::getAlias('@app') . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'Environment.php')) {
                    if (!$return_path)
                        $apps[] = $folder;
                    else
                        $apps[] = realpath(Yii::getAlias('@app') . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . $folder);
                }

            }
            z()->cache->set($cache_id, $apps, self::CACHE_LIMITER);
        }

        return $apps;
    }

    public static function getAvailableBlocks($render_view = false, $layout = '')
    {
        if (is_dir(Yii::getAlias('@template'))) {
            $blocks = \template\components\TemplateHelpers::getAvailableBlocks($render_view, $layout);
        } else {
            $cache_id = $render_view ? ConstantDefine::ZYZ_INFO_CACHE . 'zyzhelpers-available-blocks' : ConstantDefine::ZYZ_INFO_CACHE . 'zyzhelpers-available-blocks-false';
            $blocks = z()->cache->get($cache_id);
            $blocks = false;

            if ($blocks === false) {
                $blocks = [];
                $rootpath = Yii::getAlias('@common/blocks');
                $fileinfos = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($rootpath)
                );
                foreach ($fileinfos as $pathname => $fileinfo) {
                    if ((!$fileinfo->isFile())) continue;
                    $type = substr($pathname, -3);
                    if ($type == 'ini') {
                        $temp = parse_ini_file($pathname);
                        if ($render_view) {
                            $blocks[$temp['id']] = $temp['name'];
                        } else
                            $blocks[$temp['id']] = $temp;
                    }
                }
                if ($render_view)
                    ksort($blocks);
                z()->cache->set($cache_id, $blocks, self::CACHE_LIMITER);
            }
        }
        return $blocks;
    }

    /**
     * @param $data
     * @return string
     */
    public static function b64_serialize_encode($data)
    {
        return base64_encode(serialize($data));
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function b64_serialize_decode($data)
    {
        # 12062026 Block params are JSON now; the codec still reads legacy base64(serialize) safely.
        return \common\components\pageblock\BlockParamsCodec::decode($data);
    }


    public static function publishAsset($path, $hashByName = false, $level = -1)
    {
        return z()->assetManager->publish($path);
    }

    public static function local_to_gmt($time = '')
    {
        if ($time == '') {
            $time = time();
        }
        return mktime(gmdate("H", $time), gmdate("i", $time), gmdate("s", $time), gmdate("m", $time), gmdate("d", $time), gmdate("Y", $time));
    }

    public static function toSlug($string, $force_lowercase = true, $anal = false)
    {
        $strip = array("~", "`", "!", "@", "#", "$", "%", "^", "&", "*", "(", ")", "_", "=", "+", "[", "{", "]",
                       "}", "\\", "|", ";", ":", "\"", "'", "&#8216;", "&#8217;", "&#8220;", "&#8221;", "&#8211;", "&#8212;",
                       "â€”", "â€“", ",", "<", ".", ">", "/", "?");
        $clean = trim(str_replace($strip, "", strip_tags($string)));
        $clean = preg_replace('/\s+/', "-", $clean);
        $clean = ($anal) ? preg_replace("/[^a-zA-Z0-9]/", "", $clean) : $clean;
        return ($force_lowercase) ?
            (function_exists('mb_strtolower')) ?
                mb_strtolower($clean, 'UTF-8') :
                strtolower($clean) :
            $clean;
    }

    public static function getPusher()
    {
        $options = array(
            'cluster'   => getenv('PUSHER_APP_CLUSTER'),
            'encrypted' => true
        );
        $pusher = new Pusher(
            getenv('PUSHER_APP_KEY'),
            getenv('PUSHER_APP_SECRET'),
            getenv('PUSHER_APP_ID'),
            $options
        );

        return $pusher;
    }

    /**
     * @param $page
     * @param $number
     * @return array
     */
    public static function getPagination($page, $number)
    {
        if (is_numeric($page))
            $page = $page < 1 ? self::OFFSET_DEFAULT : $page;
        else
            $page = self::OFFSET_DEFAULT;
        if (is_numeric($number))
            $number = $number <= 0 ? self::ITEM_ON_PAGE_DEFAULT : $number;
        else
            $number = self::ITEM_ON_PAGE_DEFAULT;

        return [
            'offset' => ($page - 1) * $number,
            'limit'  => $number
        ];
    }

    public static function getObjectType($type)
    {
        $types = self::getAvailableContentType();
        if (isset($types[$type])) {
            $content_type_class = "common\content\content_type\\" . $type . "\\" . $types[$type]['class'];
            return $content_type_class;
        } else {
            return false;
        }
    }

    /**
     * Handle object element containing post request
     *
     * @param $data
     * @param string $keyResult
     * @return array
     */
    public static function detachObject($data, $keyResult = 'object_tags')
    {
        $result = [];
        foreach ($data as $key => $val) {
            if ($key === $keyResult) {
                if (empty($val))
                    $result[$key] = $val;
                else {
                    switch ($keyResult) {
                        case 'object_tags':
                            $dataList = ArrayHelper::toArray(Tag::find()->select(['id', 'tag_name'])->where(['in', 'id', array_values(array_filter($val, 'is_numeric'))])->all());
                            foreach ($dataList as $k => $value) {
                                $dataList[$value['id']] = $value['tag_name'];
                                unset($dataList[$k]);
                            }
                            $result[$key] = $dataList + array_values(array_filter($val, 'is_string'));
                            $result[$key] = implode(", ", $result[$key]);
                            break;
                    }
                }
            } else {
                if (is_array($val) && !empty($vals))
                    $result[$key] = self::detachObject($val, $keyResult);
                else
                    $result[$key] = $val;
            }
        }
        return $result;
    }

    public static function listRelationObject($data)
    {
        $data = is_array($data) ? $data : json_decode($data);
        $manual_list = array();
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                $manual_list[$key]['objectId'] = $value;
                # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                //$obj = Object::findOne($value);
                $obj = null;
                if ($obj) {
                    $manual_list[$key]['objectTitle'] = $obj->object_name;
                } else {
                    $manual_list[$key]['objectTitle'] = t('backend', 'Test Title');
                }
            }
        }
        return $manual_list;
    }

    public static function getArrayResourceObjectBinding($ownid)
    {

        $upload_files = [];

        if (!isset($_POST['upload_id_' . $ownid . '_link'])) {
            $arr_file_link = [];

            return $upload_files;
        }
        if (!isset($_POST['upload_id_' . $ownid . '_resid'])) {
            $arr_file_resid = [];

            return $upload_files;
        }

        if (!isset($_POST['upload_id_' . $ownid . '_type'])) {
            $arr_file_type = [];

            return $upload_files;
        }

        $arr_file_link = isset($_POST['upload_id_' . $ownid . '_link']) ? $_POST['upload_id_' . $ownid . '_link'] : [];
        $arr_file_resid = isset($_POST['upload_id_' . $ownid . '_resid']) ? $_POST['upload_id_' . $ownid . '_resid'] : [];
        $arr_file_type = isset($_POST['upload_id_' . $ownid . '_type']) ? $_POST['upload_id_' . $ownid . '_type'] : [];
        $arr_file_note = isset($_POST['upload_id_' . $ownid . '_note']) ? $_POST['upload_id_' . $ownid . '_note'] : [];
        $arr_file_enable = isset($_POST['upload_id_' . $ownid . '_enable']) ? $_POST['upload_id_' . $ownid . '_enable'] : [];

        if (count($arr_file_link) > 0) {
            for ($i = 0; $i < count($arr_file_link); $i++) {
                if ($arr_file_enable[$i] == 1) {
                    $file = [];
                    $file['link'] = $arr_file_link[$i];
                    $file['resid'] = $arr_file_resid[$i];
                    $file['type'] = $arr_file_type[$i];
                    $file['note'] = $arr_file_note[$i];
                    $file['desc'] = '';
                    $radio_thumbnail = isset($_POST['radio_thumbnail']) ? $_POST['radio_thumbnail'] : null;
                    if ($radio_thumbnail)
                        $file['thumbnail'] = (in_array($file['resid'], $radio_thumbnail)) ? '1' : '0';
                    else
                        $file['thumbnail'] = null;

                    $check_slideshow = isset($_POST['check_slideshow']) ? $_POST['check_slideshow'] : null;
                    if ($check_slideshow)
                        $file['slideshow'] = (in_array($file['resid'], $check_slideshow)) ? '1' : '0';
                    else
                        $file['slideshow'] = null;
                    $upload_files[] = $file;
                }
            }
        }

        return $upload_files;
    }


    /**
     * Function to get Resource Object From Database
     **/
    public static function getResourceObjectFromDatabase($model, $key)
    {
        $upload_files = [];
        // QNT modified
        $resources = ObjectResource::find()
            ->where('object_id = :obj and type = :type', ['obj' => $model->id, 'type' => $key])
            ->limit($model->object_total_number_resource > 0 ? $model->object_total_number_resource : 1)->all();

        if ($resources & count($resources) > 0) {
            $content = $resources[0]->content;
            $arr_obj_res = json_decode($content, true);
            foreach ($arr_obj_res as $obj_res) {
                $res_id = $obj_res['res_id'];
                if ($find_resource = Resource::findByPk($res_id)) {
                    $file = [];
                    $file['link'] = Constant::getFilePath($find_resource->path);
                    $file['resid'] = $find_resource->id;
                    $file['type'] = $find_resource->type;
                    $file['title'] = isset($obj_res['title']) ? $obj_res['title'] : '';
                    $file['author'] = isset($obj_res['author']) ? $obj_res['author'] : '';
                    $file['desc'] = isset($obj_res['desc']) ? $obj_res['desc'] : '';
                    $file['note'] = isset($obj_res['note']) ? $obj_res['note'] : '';
                    $file['video_thumb'] = isset($obj_res['video_thumb']) ? $obj_res['video_thumb'] : '';
                    $file['poster'] = isset($obj_res['poster']) ? $obj_res['poster'] : '';
                    $file['additional_info'] = isset($obj_res['additional_info']) ? $obj_res['additional_info'] : '';
                    if (isset($obj_res['thumb'])) {
                        $file['thumbnail'] = $obj_res['thumb'];
                    } else {
                        $file['thumbnail'] = '0';
                    }
                    if (isset($obj_res['slide'])) {
                        $file['slideshow'] = $obj_res['slide'];
                    } else {
                        $file['slideshow'] = '0';
                    }
                    /*if($res_id == 3405459){
                        $file['desc'] = 'Bộ trưởng Bộ GD-ĐT Phùng Xuân Nhạ - Ảnh : NGUYỄN KHÁNH';
                    }*/
                    $file['order'] = $obj_res['order'];
                    $upload_files[] = $file;
                }
            }
        }

        // End QNT


        return $upload_files;

    }

    public static function patchResource($resources, $type)
    {
        $result = array();
        foreach ($resources as $resource) {
            if ((isset($resource['note']) && ($resource['note'] == $type || $resource['note'] == '')) || (!isset($resource['note']) && $type == 'main')) {
                array_push($result, $resource);
            }
        }
        return $result;
    }

    /**
     * @param string $name
     * @param int $id
     * @return mixed
     * @throws HttpException
     */
    public static function loadDetailModel(string $name, int $id)
    {
        $model = call_user_func($name . '::findOne', $id);
        if ($model === null)
            throw new HttpException(404, t('backend', 'The requested page does not exist.'));
        return $model;
    }

    /**
     * @param int $id
     * @return array
     */
    public static function getObjectEditing(int $id)
    {
        $lock = ObjectLock::find()->where(['object_id' => $id])->one();
        if ($lock) {
            if ($lock->user_id == user()->id)
                return [true, '', ''];
            else
                return [false, $lock->user->username, $lock->created_at, $lock->user_id];
        } else {
            return [true, '', ''];
        }
    }

    /**
     * @param Object $object
     * @return bool
     */
    public static function setObjectEditing($object)
    {
        // clean old lock
        ObjectLock::deleteAll(['object_id' => $object->id]);
        // create new lock
        $lock = new ObjectLock();
        $lock->object_id = $object->id;
        $lock->user_id = user()->id;

        if ($lock->save())
            return z()->elastic->lockObject(date('Y', $object->object_date), $object->object_type, $object->id, $lock->user_id, $lock->created_at);
        return false;
    }

    /**
     * @param Object $object
     * @return int
     */
    public static function unsetObjectEditing($object)
    {
        z()->elastic->unlockObject(date('Y', (int)$object->object_date), $object->object_type, $object->id);
        return ObjectLock::deleteAll(['object_id' => $object->id]);
    }

    /**
     * @param string $strTag
     * @return string
     */
    public static function rejectTags($strTag, $tax_name = null)
    {
        $tags = array();
        $arrTag = explode(", ", $strTag);
        foreach ($arrTag as $key => $value) {
            if (!is_numeric($value)) {
                if ($tax_name != null) {
                    switch ($tax_name) {
                        case ConstantDefine::APP_NAMESPACE_TTN:
                            if (!preg_match("/" . ConstantDefine::TTN_EXTRA_TAGGING . "/", $value)) {
                                $value = ConstantDefine::TTN_EXTRA_TAGGING . " " . $value;
                            }
                            break;
                        default:
                            break;
                    }

                }
                $tags[] = $value;
            }
        }
        $strTag = implode(", ", $tags);
        return $strTag;
    }

    public static function getPage($page)
    {
        $keyword = 'home';
        $sql = 'SELECT page_id , name , slug FROM zyz_page_dynamic WHERE  slug LIKE :tag_name ORDER BY page_id DESC';
        $pageObject = PageDynamic::findBySql($sql, [
            ':tag_name' => strtolower('%' . strtr($keyword, array('%' => '\%', '_' => '\_', '\\' => '\\\\'))),
        ])->all();
        if ($pageObject) {
            $page = ArrayHelper::map($pageObject, 'page_id', 'name');
            $slugs = ArrayHelper::getColumn($pageObject, 'slug');
            $i = 0;
            foreach ($page as $key => $val) {
                if ($key == 0) continue;
                $page[$key] = $val . " - " . $slugs[$i];
                $i++;
            }
        }
        return $page;
    }


    /**
     * @param $cl_id
     * @param null $max
     * @param null $paging
     * @param $return_type
     * @return ActiveDataProvider|null
     */
    public static function getContentList($cl_id, $max = null, $paging = null, $return_type = ContentConstant::CONTENT_LIST_RETURN_ACTIVE_RECORD)
    {
        $model = ContentList::findOne($cl_id);
        //Find the content list model first
        $condition = 't.object_status = :status and t.object_date < :time';
        $params = [':status' => \common\components\constants\object\Constant::OBJECT_STATUS_PUBLISHED, ':time' => time()];
        if ($paging == 0) $page_number = 1;
        else $page_number = $model->paging;

        if (isset($model)) {
            if ($model->type == ContentConstant::CONTENT_LIST_TYPE_AUTO) {    //auto

                $criteria_field = 'object_date DESC';

                //object_type
                if (isset($model->content_type)) {
                    $content_types = $model->content_type;

                    if ($content_types[0] != 'all') {
                        $condition .= ' AND (0';
                        foreach ($content_types as $type) {
                            $condition .= ' or object_type="' . $type . '"';
                        }
                        $condition .= ')';
                    }
                }

                //terms
                if (isset($model->terms)) {
                    $content_terms = $model->terms;
                    if ($content_terms[0] != '0') {
                        $condition .= ' AND (0';
                        foreach ($content_terms as $term) {
                            $condition .= ' or (object_id in (select object_id from `{{object_term}}` where term_id=' . $term . '))';
                        }
                        $condition .= ')';
                    }
                }

                //tags
                if (isset($model->tags) && $model->tags != '') {
                    $tags = $model->tags;
                    $tag_list = explode(',', $tags);

                    $tag_id_list = '';
                    foreach ($tag_list as $k => $tag_name) {
                        if ($tag_name == ' ') {
                            unset($tag_list[$k]);
                        }
                    }

                    foreach ($tag_list as $k => $tag_name) {
                        if ($tag_name != ' ') {
                            $id = z()->db->createCommand()->select('id')->from('{{tag}}')->where('name=:name', [':name' => trim($tag_name)])->queryRow();
                            $tag_id_list .= $id['id'];

                            if ($k != sizeof($tag_list) - 1) {
                                $tag_id_list .= ',';
                            }
                        }
                    }

                    $condition .= ' or (object_id in (select object_id from `{{tag_relationships}}` where tag_id in (' . $tag_id_list . ')))';
                }

                //criteria not newest
                if ($model->criteria != ContentConstant::CONTENT_LIST_CRITERIA_NEWEST) {
                    $criteria_field = 'object_view DESC';
                }

                if ($return_type == ContentConstant::CONTENT_LIST_RETURN_DATA_PROVIDER && $model->number >= 1) {

                    $sort = new CSort('Object');
                    $sort->defaultOrder = 't.object_date DESC';
                    $sort->attributes = ['object_view' => ['asc'  => 'object_view ASC',
                                                           'desc' => 'object_view DESC',
                    ],
                                         'object_date' => ['asc'  => 't.object_date ASC',
                                                           'desc' => 't.object_date DESC',
                                         ],
                    ];

                    return new ActiveDataProvider('Object', ['criteria'   => ['condition' => $condition,
                                                                              'order'     => $criteria_field,
                                                                              'params'    => $params,
                                                                              'limit'     => isset($max) ? $max : $model->number,
                    ],
                                                             'pagination' => ['pageSize' => isset($max) ? $max : $model->number * $page_number,
                                                                              'pageVar'  => 'page'
                                                             ],
                                                             'sort'       => $sort,]);
                }

                # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                //return Object::model()->findAll(['condition' => $condition,
                //                                 'params'    => $params,
                //                                 'order'     => $criteria_field,
                //                                 'limit'     => isset($max) ? $max : $model->number]);
                return [];
            } else {
                //manual

                if (isset($model->manual_list)) {
                    $condition = '';
                    $manual_list = $model->manual_list;
                    $count = 0;
                    $max = count($manual_list);

                    foreach ($manual_list as $manual_id) {
                        if ($count == 0) {
                            $condition_string = $manual_id;
                        } else {
                            $condition_string = ',' . $manual_id;
                        }
                        if (isset($max) && $count == $max)
                            break;
                        $count++;
                    }

                    $condition = 'object_id IN (' . $condition_string . ')';

                    if ($return_type == ContentConstant::CONTENT_LIST_RETURN_DATA_PROVIDER && count($manual_list) >= 1) {

                        return new ActiveDataProvider('Object', ['criteria'   => ['condition' => $condition,
                                                                                  'params'    => $params,
                                                                                  'order'     => 'FIELD(t.object_id, ' . $condition_string . ')'
                            ],
                                                                 'pagination' => ['pageSize' => isset($max) ? $max : $model->number * $page_number,
                                                                                  'pageVar'  => 'page'

                                                                 ],
                            ]
                        );
                    }

                    # 12062026 Legacy Object model removed; unfinished code, re-enable when the model is rebuilt.
                    //return Object::model()->findAll(['condition' => $condition,
                    //                                 'params'    => $params,
                    //                                 'order'     => 'FIELD(t.object_id, ' . $condition_string . ')'
                    //]);
                    return [];
                }
            }
        }

        return null;
    }


    /**
     * @param $sentence
     * @param $length
     * @return string
     */
    public static function minimizeSentence($sentence, $length)
    {
        $minimize_sentence = '';
        $sentence = trim($sentence);
        $word_arr = explode(' ', $sentence);
        $count = 1;
        foreach ($word_arr as $index => $word) {
            $temp = $minimize_sentence . ' ' . $word;
            if (strlen($temp) <= $length) {
                if ($count == 1)
                    $minimize_sentence = $word;
                else
                    $minimize_sentence = $temp;
            } else break;
            $count++;
        }
        if (strlen($minimize_sentence) < strlen($sentence)) {

            $minimize_sentence .= '...';
        }

        return $minimize_sentence;
    }

    public static function _curl($data, $url = 'https://wwww.google.com', $return_transfer = false)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        if ($return_transfer === true) {
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        }
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        //Curl to other address
        $res = curl_exec($ch);
        if ($res === false) {
            echo "Error curl : " . curl_error($ch);
        }
        curl_close($ch);
        return $res;
    }

    /**
     * Func get value by another key pairs of another value
     * All about performance please contact following
     * @param $haystack
     * @param array $match
     * @param string $needed
     * @return mixed
     * @author Vinh Banh apacheservices68@gmail.com
     *
     */
    public static function getValByKeyPair(array $haystack, array $match, string $needed)
    {
        try {
            if (!is_array($haystack)) return null;
            foreach ($haystack as $stack) {
                if (array_key_exists($match[0], $stack)) {
                    if ($stack[$match[0]] == $match[1]) {
                        return $stack[$needed];
                    }
                    continue;
                } else {
                    return static::getValByKeyPair($stack, $match, $needed);
                }
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
            exit(1);
        }

    }

    public static function exportExcel($startDate = null, $endDate = null, $extra = [])
    {
        $request = q()->getQueryParams();
        # Check valid date
        $error = 0;
        if (!empty($request['from_date'])) {
            $startDate = strtotime($request['from_date'] . '00:00:00');
            $endDate = !empty($request['to_date']) ? strtotime($request['to_date']) : time();
            $distance = (int)(($endDate - $startDate) / 86400);
            if ($distance > 31)
                $error = 1;
        } else
            $error = 1;

        if (empty($startDate) && empty($endDate))
            $error = 2;

        if ($error == 0) {
            $size = 200;
            $baseQuery = [
                'size' => $size,
                'sort' => [
                    'date' => 'desc'
                ]
            ];

            $baseQuery['query']['bool']['must'][] = [
                'term' => [
                    'status' => ObjectConstant::OBJECT_STATUS_PUBLISHED
                ]
            ];

            if (!empty($request['zone'])) {
                $baseQuery['query']['bool']['must'][] = [
                    'terms' => [
                        'zone.id' => $request['zone']
                    ]
                ];
            }

            if (!empty($request['t'])) {
                $baseQuery['query']['bool']['must'][] = [
                    'term' => [
                        'categories.id' => $request['t']
                    ]
                ];
            }

            if (!empty($request['check_score']) && $request['check_score'] != 'all') {
                $base_query['query']['bool']['must'][] = [
                    'term' => [
                        'isScore' => ($request['check_score'] == 1) ? true : false
                    ],
                ];
            }

            $baseQuery['query']['bool']['must'][] = [
                'range' => [
                    'date' => [
                        'lte' => strtotime(str_replace('/', '-', $request['to_date']) . ' 23:59:59'),
                        'gte' => strtotime(str_replace('/', '-', $request['from_date']) . ' 00:00:00')
                    ]
                ]
            ];

            $data = z()->elastic->searchObject($baseQuery);

            $phpExcel = new \PHPExcel();
            echo json_encode($data);
            die;
        }
    }

    public static function getLinkDate($date)
    {
        return '<a href="' . bu() . '/object/score?status=edit&from_date=' . $date . '&to_date=' . $date . '">' . $date . '</a>';
    }

    /**
     * Recursive regex remove special harassment keyword
     *
     * @param array $data
     * @param string $keygen
     * @return array
     */
    public static function recursiveRegexContent($data = array(), $keygen = 'object_title')
    {
        $return = array();
        foreach ($data as $keys => $vals) {
            if ($keys === $keygen) {
                $return[$keys] = preg_replace("/(?<!\.)\R/u", "", $vals);
            } else {
                if (is_array($vals) && !empty($vals)) {
                    $return[$keys] = self::recursiveRegexContent($vals, $keygen);
                } elseif ($keys !== $keygen) {
                    $return[$keys] = $vals;
                }
            }
        }
        return $return;
    }

    /**
     * @param $objects
     * @return array
     */
    public static function remHarassKeyword($objects)
    {
        return is_array($objects) && !empty($objects) ? self::recursiveRegexContent($objects) : $objects;
    }

    /**
     * @param $excerpt
     * @return mixed
     */
    public static function getZoneArticleByExcerpt($excerpt)
    {
        $element = explode('-', $excerpt);
        if (count($element) > 1) {
            return $element[0];
        } else {
            return $excerpt;
        }
    }

    /**
     * @param $object_id
     * @param bool $is_edit
     * @return string
     */
    public static function getNoteElement($object_id, $is_edit = true)
    {
        $model = ObjectMeta::findOne(['object_id' => $object_id, 'meta_key' => 'note']);
        $value = '';
        if ($model) {
            $value = $model->meta_value;
        }

        $readonly = '';
        if ($is_edit) {
            $readonly = 'readonly';
        }

        return '<textarea class="note" style="height:22px;width:92%;margin-bottom:0;" ' . $readonly . '>' . $value . '</textarea>';
    }

    /**
     * @param $object_id
     * @return string
     */
    public static function getScoreElement($object_id)
    {
        $model = ObjectScore::findOne(['object_id' => $object_id]);
        $value = '';
        if ($model) {
            $value = $model->score;
        }
        return '<textarea name="score[' . $object_id . ']" class="score" style="height:22px;width:92%;margin-bottom:0;">' . $value . '</textarea>';
    }

    /**
     *
     * Get Object information between 2 mode: view post and view preview
     * If exist $_POST['slug'] and this value equals to preview page slug, render to preview mode
     * otherwise, render to view post detail mode
     *
     **/

    public static function getContentForDetail($id, $type = '')
    {
        // init return result
        $detail = false;
        // preview page slug
        $preview_slug = 'preview';
        $preview_slug2 = "preview-magazine";
        // check type
        switch ($type) {

            // if you have other special cases, CODE HERE
            // case 'other':
            // 	#code
            //
            // 	break;

            // special case for detail view block
            case 'detail':
                $detail = z()->dbHelper->getObjectDetailById($id);
                break;
            // special case for tag detail block
            case 'tag':
                $tags = z()->dbHelper->getListByTag($id, 12, 1, [-1, time()]);
                return $tags;
                break;
            // default case for common block
            default:
//                if (isset($_GET['slug']) && $_GET['slug'] == $preview_slug) {
//                    if (z()->has('preview') && z()->preview->enable && isset($_GET['key'])) {
//                        $detail = z()->preview->getPreviewData($id, $_GET['key']);
//                    } else {
//                        $detail = false;
//                    }
//                } else {
//                    $detail = z()->dbHelper->getObjectDetailById($id, 0);
//                }
                break;
        }
        // return object information by array
        return $detail;
    }

    public static function getMainTerm($detail)
    {
        $main_term = [];

        // if exist term_primary value
        if (!empty($detail['term_primary'])) {
            foreach ($detail['object_terms'] as $temp_term) {
                if ($temp_term['id'] == $detail['term_primary']) {
                    $main_term = $temp_term;
                    break;
                }
            }
        } elseif (!empty($detail['object_terms'][0])) {
            $main_term = $detail['object_terms'][0];
        }

        if (!empty($main_term['id'])) {
            $clean_term = z()->dbHelper->getTermById($main_term['id']);
            $clean_term['name'] = $clean_term['description'];
            $main_term = $clean_term;
        }

        return $main_term;
    }

    /**
     * @param $id
     * @param string $width
     * @param string $height
     * @return mixed|string
     */
    public static function getPollHTML($id, $width = '400px', $height = '200px')
    {
        $html = '<iframe class="poll_frame" frameborder="0" width="{{width}}" height="{{height}}" marginheight="0" marginwidth="0" scrolling="no" src="{{sitepath}}/poll/createiframe?id={{id}}&amp;embed=true"></iframe>';

        $html = str_replace("{{sitepath}}", '//cm.tuoitre.vn', $html);
        $html = str_replace("{{id}}", $id, $html);
        $html = str_replace("{{width}}", $width, $html);
        $html = str_replace("{{height}}", $height, $html);

        return $html;
    }

    public static function getListForSort($id, $need_term = false)
    {
        $list = null;
        $special = ['home'];
        $pageObject = PageDynamic::findByPk($id);
        $prefix = 'tto';
        if ($pageObject) {
            foreach (getDomains() as $key => $val) {
                if (strpos($pageObject->slug, $val) !== false) {
                    $prefix = $val;
                    if ($prefix === 'ttn') {
                        $prefix = 'ttnews';
                    }
                    $suffix = str_replace($val . '-', '', $pageObject->slug);
                }
            }
        }
        if (!empty($suffix)) {
            if (in_array($suffix, $special)) {
                $params = [':slug' => $prefix];
            } else {
                $params = [':slug' => $suffix];
            }
            $t = Term::find()->where('slug=:slug', $params)->one();
            if (!$t) {
                $params = [':slug' => $prefix . '/' . $suffix];
                $t = Term::find()->where('slug=:slug', $params)->one();
            }
        }

        if (!empty($t)) {
            if (isset($t->id)) {
                $list['data'] = SortPage::getListByTypeCat($t->id, -1);
                $list['tid'] = $t->id;
            } else {
                $list = SortPage::getListByType(1);
            }

        }
        return $list;
    }

    public static function detectTtn($object)
    {
        /** @var Object $object */
        $terms = @$object->objectTerm[0]->term_id;
        $tester = @Term::findOne($terms)->taxonomy[0]->name;
        return $tester === ConstantDefine::APP_NAMESPACE_TTN;
    }

    public static function recurFetchMedia($resources = NULL, $type = 'file')
    {
        if (is_array($resources)) {
            $return = [];
            foreach ($resources as $key => $val) {
                #object_resource_type
                if (is_array($val) && $key === 'resource_content' && array_key_exists('object_resource_type', $resources) && $resources['object_resource_type'] === $type) {
                    $return = $val;
                } else {
                    if (!empty($val) && is_array($val)) {
                        $return = array_merge($return, self::recurFetchMedia($val, $type));
                    }
                }
            }
            return $return;
        }
    }

    public static function repTags(&$post = NULL)
    {
        $accept = array('tags', 'tag_who', 'tag_where', 'tag_what', 'tag_author', 'tag_primary');
        foreach ($post as $key => $val) {
            if (!in_array($key, $accept)) {
                continue;
            }
            if (trim($val) == "") continue;
            $splitter = array_map("trim", explode(",", $val));
            foreach ($splitter as &$v) {
                $v = str_replace(ConstantDefine::TTN_EXTRA_TAGGING, "", $v);
                $v = trim($v);
                $v = ConstantDefine::TTN_EXTRA_TAGGING . " " . $v;
            }
            $post[$key] = implode(", ", $splitter);
        }
    }

    /**
     * Search your needed item from multidimensional array and return fully structure
     * @param $needle
     * @param $haystack
     * @param string $currentKey
     * @return bool|string
     */
    public static function recArrSearch($needle, $haystack, $currentKey = '')
    {
        foreach ($haystack as $key => $value) {
            if (is_array($value)) {
                $nextKey = static::recArrSearch($needle, $value, $currentKey . '[' . $key . ']');
                if ($nextKey) {
                    return $nextKey;
                }
            } else if ($value == $needle) {
                return is_numeric($key) ? $currentKey . '[' . $key . ']' : $currentKey . '["' . $key . '"]';
            }
        }
        return false;
    }

    /**
     * Get meta value from string
     * @depend recArrSearch
     * @param $input_lines
     * @param $needed
     * @return null
     */
    public static function getMVal($input_lines, $needed)
    {
        $key = preg_replace("/^\[([^\]]*)\]\[[^\]]*\]$/", "$1", $input_lines);
        return isset($needed[$key]['meta_value']) ? $needed[$key]['meta_value'] : null;
    }

    public static function purifyObjectContent($content, $attr = 'object_content', $content_type = 'article')
    {
        $patterns = [
            '/\<\/?span[^\>]*\>/'         => '',
            //            '/style\=\"[^\"]*\"/' => '',
            '/<p[^>]*>[\s|&nbsp;]*<\/p>/' => ''
        ];
        foreach ($patterns as $key => $val) {
            $content = preg_replace($key, $val, $content);
        }
        return $content;
    }

    public static function checkRole()
    {
        $isRole = 0;
        $role = z()->user->identity->getRoles();
        if ($role == User::ROLE_ADMINISTRATOR || $role == User::ROLE_TKTS) {
            $isRole = 1;
        }
        return $isRole;
    }

    /**
     * Fetch Old object
     *
     * @param $id
     * @return mixed
     */
    public static function ftcOldObj($id)
    {
        if (false !== strpos(q()->get('slug'), 'old')) {
            $tmp = z()->dbHelper->getOriginal((int)q()->get('id'));
            if ($tmp) {
                return $tmp['object_id'];
            }
        }
        return $id;
    }

    /**
     * @param string $key
     * @param int $value
     * @return bool
     */
    public static function buildValidateLoginErr($key, $value)
    {
        try {
            return z()->redis->set($key, $value);
        } catch (\RedisException $e) {
            Yii::error("\RedisException set() key: $key; value=$value with message: " . $e->getMessage() . "\n", Logger::LEVEL_ERROR);
        }
    }

    /**
     * @param string $key
     * @return bool
     */
    public static function getNumberReqLoginErr($key)
    {
        try {
            return z()->redis->get($key);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in get(): $key with message: " . $e->getMessage() . "\n", Logger::LEVEL_ERROR);
        }
    }

    /**
     * @param string $key
     * @return int
     */
    public static function incrKey($key)
    {
        try {
            return z()->redis->incr($key);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in incr(): $key with message: " . $e->getMessage() . "\n", Logger::LEVEL_ERROR);
        }
    }

    /**
     * @param string $key
     * @return bool
     */
    public static function delKey($key)
    {
        try {
            return z()->redis->del($key);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in del(): $key with message: " . $e->getMessage() . "\n", Logger::LEVEL_ERROR);
        }
    }

    /**
     * @param string $key
     * @param string $seconds
     * @return bool
     */
    public static function expireKey($key, $seconds)
    {
        try {
            return z()->redis->expire($key, $seconds);
        } catch (\RedisException $e) {
            Yii::error("\RedisException in expire(): $key with message: " . $e->getMessage() . "\n", Logger::LEVEL_ERROR);
        }
    }

    public static function sendServiceUser($username)
    {
        $user = User::findByUsername($username);
        if ($user) {
            if ($user->email) {
                $msgEmail = 'abc';
//                sendEmail($user->email, $msgEmail);
            }
            if ($user->phone) {
                $msgSms = 'Tài khoản ' . $user->username . ' đã đăng nhập sai nhiều lần';
                sendSms($user->phone, $msgSms);
            }
        } else {
        }
    }

    /**
     * @param $mediaId
     * @param string $app
     * @param string $p
     * @param string $title
     * @param string $poster
     * @param string $autoplay
     * @param string $type
     * @param string $class
     *
     * @return mixed|string
     */
    public static function getIframePlayerHTML(
        $mediaId,
        $app = 'ttnew',
        $p = '',
        $title = '',
        $poster = '',
        $autoplay = 'false',
        $type = '',
        $class = ''
    )
    {
        $html = '<iframe id="video_' . $mediaId . '" class="' . $class . '" style="width: 100%" frameborder="0" src="{{sitepath}}/media?app={{app}}&amp;p={{p}}&amp;title={{title}}&amp;poster={{poster}}&amp;type={{type}}" allowfullscreen></iframe>';

        $html = str_replace("{{sitepath}}", PlayerConstant::PLAYER_SITE_PATH, $html);
        $html = str_replace("{{app}}", $app, $html);
        $html = str_replace("{{p}}", $p, $html);
        $html = str_replace("{{title}}", $title, $html);
        $html = str_replace("{{poster}}", $poster, $html);
        $html = str_replace("{{autoplay}}", $autoplay, $html);
        $html = str_replace("{{type}}", $type, $html);
        return $html;
    }


    /**
     * Remove duplicate item from multi dimensional array
     *
     * @param $array
     * @param $key
     * @return array
     */
    public static function remDupArrInterSecVal($array, $key)
    {
        $tempArr = array_unique(array_column($array, $key));
        return array_intersect_key($array, $tempArr);
    }


    /**
     * Process special object by key
     *
     * @param array $message
     * @return array
     */
    public static function ttctLogHandle($message = array())
    {
        $message['object_metas'] = ZyzHelpers::remDupArrInterSecVal($message['object_metas'], 'meta_key');
        $list = ['id', 'author', 'creator'];
        foreach ($list as $l) {
            $message = self::processSpecKey($message, $l);
        }
        $message['object_utils'] = self::recursiveRegexContent($message['object_utils'], 'object_content');
        // Process tag term
        $replace = [ConstantDefine::CT_PREF_ID, ConstantDefine::CT_SUF_ID];
        foreach ($message['object_metas'] as $key => $val) {
            if (preg_match("/tag|term/", $val['meta_key']) && $val['meta_value'] !== '') {
                $message['object_metas'][$key]['meta_value'] = $replace[0] . $val['meta_value'] . $replace[1];
            }
        }
        return $message;
    }


    /**
     * Processing special key from multi dimensional array
     *
     * @param $array
     * @param string $key
     * @param array $replace
     * @return array
     */
    public static function processSpecKey($array, $key = 'id', $replace = [ConstantDefine::CT_PREF_ID, ConstantDefine::CT_SUF_ID])
    {
        $result = [];
        foreach ($array as $k => $val) {
            if ($k === 'guid') {
                $result[$k] = $val;
                continue;
            }
            if (($k === 'log_id' || $k === 'fbuid') && $val === 'NULL') {
                $result[$k] = "NULL";
                continue;
            }
            if ($val === '0') {
                $result[$k] = $val;
                continue;
            }
            if (preg_match("/^" . $key . "|" . $key . "$/", $k) && (\is_string($val) || \is_int($val)) && trim($val) !== '') {
                $result[$k] = $replace[0] . $val . $replace[1];
            } else {
                if (\is_array($val))
                    $result[$k] = static::processSpecKey($val, $key, $replace);
                else
                    $result[$k] = $val;
            }
        }
        return $result;
    }
}