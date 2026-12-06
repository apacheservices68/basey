<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 24/03/2019
 * Time: 13:34
 */
namespace template\components\ttc;

use common\components\constants\object\Constant;
use console\modules\ttc\repository\TermRepository;
use template\constants\ttc\TtcConstants;
use ttc\modules\comment\components\helpers\CommentHelper;
use yii\base\Exception;
use zyz\s3_inteface\components\S3Helper;

class TtcHelpers
{
    public static function getIconById($id = '')
    {
        $result = '';
        switch ($id) {
            case getenv('TTC_TERM_TIN_TUC'):
                $result = '<i class="icon icon-news"></i>';
                break;
            case getenv('TTC_TERM_DOI_CUOI'):
                $result = '<i class="icon icon-laugh"></i>';
                break;
            case getenv('TTC_TERM_GIAI_TRI'):
                $result = '<i class="icon icon-enter"></i>';
                break;
            case getenv('TTC_TERM_SONG_TRE'):
                $result = '<i class="icon icon-young"></i>';
                break;
            case getenv('TTC_TERM_THE_THAO'):
                $result = '<i class="icon icon-sport"></i>';
                break;
            case getenv('TTC_TERM_BIEM_HOA'):
                $result = '<i class="icon icon-caricature"></i>';
                break;
            case getenv('TTC_TERM_VIDEO'):
                $result = '<i class="icon icon-title-video"></i>';
                break;
            case TtcConstants::TTC_NHAN_VAT:
                $result = '<i class="icon icon-caricature"></i>';
                break;
            case getenv('TTC_TERM_ZIOI_TRE'):
                $result = '<i class="icon icon-young"></i>';
                break;
            case getenv('TTC_TERM_TRUYEN_TRANH'):
                $result = '<i class="icon icon-sport"></i>';
                break;
            default:
                $result = '<i class="icon icon-news"></i>';
                break;

        }
        return $result;
    }

    public static function getLinkTermBySlug($slug)
    {
        $results = '';
        if (is_string($slug)) {
            $arrSlug = explode('/', $slug);
            $results = str_replace(isset($arrSlug[0]) ? $arrSlug[0] : '', '', $slug);
        }
        return $results;
    }

    public static function getCountLikeChars($list_ids, $app_id = 15)
    {
        try {
            if (!empty($list_ids)) {
                arsort($list_ids);
                $counts = z()->helperTracker->getCountLikeCharacter($list_ids, $app_id);
                if (!empty($counts)) {
                    arsort($counts);
                    return $counts;
                }
            }
            return [];
        } catch (Exception $e) {
            return [];
        }
    }

    private static function getListCharacterFromService($type = TtcConstants::LIKE, $page = 1, $number = 6, $exclude_ids = [], $app_id = TtcConstants::TTC_APP_ID)
    {
        try {
            return z()->helperTracker->getListCharacter($type, $page, $number, $exclude_ids, $app_id);
        } catch (Exception $e) {
            return [];
        }
    }

    public static function getListChar($type = TtcConstants::LIKE, $page = 1, $number = 6, $exclude_ids = [], $app_id = TtcConstants::TTC_APP_ID)
    {
        $list = self::getListCharacterFromService($type, $page, $number, $exclude_ids, $app_id);
        $data = [];
        if (!empty($list)) {
            $list_ids = [];
            foreach ($list as $key => $value) {
                $char = z()->dbHelper->getCharacterById($value['item_id']);
                if (!empty($char)) {
                    $char['character_like'] = $value['value'];
                    $data[] = $char;
                }
                $list_ids[] = !empty($value['item_id']) ? $value['item_id'] : '';
            }
            if (count($data) < $number) {
                $list_extra = z()->dbHelper->getListCharacter(Constant::CHAR_LIKE, $number);
                $exclude_list = array_merge($list_ids, $exclude_ids);
                if (!empty($list_extra)) {
                    foreach ($list_extra as $k => $v) {
                        if (!empty($v['id'])) {
                            if (!in_array($v['id'], $exclude_list) && count($data) < $number) {
                                $data[] = $v;
                            }
                        }
                    }
                }
            }
            $count = count($data);
            for ($i = 0; $i < $count - 1; $i++) {
                $max = $i;
                for ($j = $i + 1; $j < $count; $j++) {
                    if ($data[$j]['character_like'] > $data[$max]['character_like'] || ($data[$j]['character_like'] == $data[$max]['character_like'] && $data[$j]['id'] > $data[$max]['id'])) {
                        $max = $j;
                    }
                }
                $temp = $data[$i];
                $data[$i] = $data[$max];
                $data[$max] = $temp;
            }
        } else {
            $data = z()->dbHelper->getListCharacter(Constant::CHAR_LIKE, $number);
            if (!empty($data)) {
                $count_ex = 0;
                $ids = [];
                foreach ($data as $k => $v) {
                    if (in_array($v['id'], $exclude_ids)) {
                        $count_ex += 1;
                        $ids[] = $v['id'];
                    }
                }
                if ($count_ex > 0) {
                    $data = z()->dbHelper->getListCharacter(Constant::CHAR_LIKE, $number + $count_ex);
                    foreach ($data as $k => $v) {
                        foreach ($ids as $k_id => $v_id) {
                            if ($v_id == $v['id']) {
                                unset($data[$k]);
                            }
                        }
                    }

                }
            }
        }
        return $data;
    }

    public static function to_slug($str)
    {
        $str = trim(mb_strtolower($str));
        $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
        $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
        $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
        $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
        $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
        $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
        $str = preg_replace('/(đ)/', 'd', $str);
        $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
        $str = preg_replace('/([\s]+)/', '-', $str);
        return $str;
    }

    public static function getThreadDetailFromService($id)
    {
        try {
            return z()->helperThread->getThreadDetail($id);
        } catch (\Exception $ex) {
            return [];
        }
    }

    public static function getListThreadFromService($page = 1, $number = 6, $between = [], $exclude_ids = [], $type = 'newest')
    {
        try {
            return z()->helperThread->getListThread($page, $number, $between, $exclude_ids, $type);
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function getListThreadByIdFromService($id_thread_pos, $page = 1, $number = 5)
    {
        try {
            return z()->helperThread->getListThreadById($id_thread_pos, $page, $number);
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function getListThreadByFlagFromService($flag, $page = 1, $number = 5)
    {
        try {
            return z()->helperThread->getListThreadByFlag($flag, $page, $number);
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function getListObjectByThread($id, $page, $number)
    {
        $thread = self::getThreadDetailFromService($id);
        $data = [];
        $thread['object_ids'] = !empty($thread['object_ids']) ? @json_decode($thread['object_ids']) : [];
        if (!empty($thread['object_ids'])) {
            foreach ($thread['object_ids'] as $key => $val) {
                $obj = z()->dbHelper->getObjectDetailById($val);
                if (!empty($obj))
                    $data[] = $obj;
            }
        }
        if (!empty($data))
            $data = array_slice($data, ($page - 1) * $number, $number);
        return $data;
    }

    public static function getListVelObject($page_id = '', $cluster = '', $app_id = 15, $page = 1, $number = 10, $exclude_ids = [], $between_date = []){
        try{
            return z()->helperVeldette->getListVelObject($page_id, $cluster, $app_id, $page, $number, $exclude_ids, $between_date);
        } catch (\Exception $ex){
            return [];
        }
    }

    /**
     * @param string $page_id
     * @param string $cluster
     * @param int $app_id
     * @param int $page
     * @param int $number
     * @param array $exclude_ids
     * @return array
     */
    public static function getListByVeldette($page_id = '', $cluster = '', $app_id = 15, $page = 1, $number = 10, $exclude_ids = []){
        $app = getenv('TTC_APP_ID');
        $pre = env('S3_KEY_PREFIX');
        $type = TtcConstants::TYPE_S3BUCKET;
        $content = $page_id . '_'. $cluster;
        $result = [];
        $data = [];
        $method = getenv('DATA_VEL_METHOD');
        $start = microtime(true);
        $time = date('d-m-Y H:i:s', time());
        switch ($method){
            case TtcConstants::DATA_VEL_METHOD_CDN:
                $key = getKeyS3Bucket($app,$pre,$type,$content);
                $url = getenv('VCC_HTML_CDN') .DIRECTORY_SEPARATOR . $key;
                $data = (new TtcHelpers)->curlAPI('get',$url, false);
                if (!empty($data) && is_string($data)) {
                    $data = json_decode($data,true);
                }

                if (!empty($data) && is_array($data)) {
                    $data = array_slice($data, 0, $number);
                    $end =  microtime(true);
                    $execution_time = ($end - $start);
                    \Yii::warning("\n". '[VELDETTE]-['.$content.'] - ['.$time.']  =>>> Total time get '.$key.' from cdn is '.$execution_time.' [CDN] <<<==='. "\n");
                } else {
                    $data = self::getListVelObject($page_id, $cluster, $app_id, $page, $number, $exclude_ids);
                    $end =  microtime(true);
                    $execution_time = ($end - $start);
                    \Yii::warning("\n".'[VELDETTE] - ['.$content.'] - ['.$time.']  =>>> Total time get '.$key.' from redis is '.$execution_time.' [REDIS] <<+++'. "\n");
                }
                break;
            case TtcConstants::DATA_VEL_METHOD_ES:
                $data = self::getListVelObject($page_id, $cluster, $app_id, $page, $number, $exclude_ids);
                break;
            case TtcConstants::DATA_VEL_METHOD_REDIS:
                $data = self::getListVelObject($page_id, $cluster, $app_id, $page, $number, $exclude_ids);
                break;
            default:
                $data = self::getListVelObject($page_id, $cluster, $app_id, $page, $number, $exclude_ids);
                break;
        }
        if (!empty($data)){
            foreach ($data as $key => $val){
                $obj = z()->dbHelper->getObjectDetailById($val);
                if (!empty($obj))
                    $result[] = $obj;
            }
            if (count($data) > count($result) && count($data) == $number){
                $data_after = self::getListVelObject($page_id, $cluster, $app_id, $page + 1, $number, $exclude_ids);
                if (!empty($data_after)){
                    foreach ($data_after as $k => $v){
                        $obj = z()->dbHelper->getObjectDetailById($v);
                        if (!empty($obj))
                            $result[] = $obj;
                        if (count($result) == $number)
                            break;
                    }
                }
            }
        }
        return $result;
    }

    public static function getDetailComicFromService($id, $type = TtcConstants::ID_TYPE_COMIC, $app_id = 15){
        try{
            switch ($type){
                case TtcConstants::ID_TYPE_COMIC:
                    return z()->helperComic->getComicById($id, $app_id);
                case TtcConstants::ID_TYPE_OBJECT:
                    return z()->helperComic->getComicByObject($id, $app_id);
                default:
                    return z()->helperComic->getComicById($id, $app_id);
            }
        } catch (\Exception $ex){
            return [];
        }
    }

    public static function getListNewestComicFromService($page = 1, $number = 10, $exclude_ids = [], $between_date = [], $app_id = 15){
        try{
            return z()->helperComic->getListNewestComic($page, $number, $exclude_ids, $between_date, $app_id);
        } catch (\Exception $ex){
            return [];
        }
    }

    public static function getListNewestComic($page = 1, $number = 10, $exclude_ids = [], $between_date = [], $app_id = 15){
        return self::getListNewestComicFromService($page, $number, $exclude_ids, $between_date, $app_id);
    }

    public static function getComicDetail($id = '', $type = TtcConstants::ID_TYPE_COMIC, $page = 1, $number = 10, $app_id = 15){
        if (!empty($id)) {
            $result = self::getDetailComicFromService($id, $type, $app_id);
            if (!empty($result['chapters'])) {
                $objects_ids = array_slice($result['chapters'], ($page - 1) * $number, $number);
                if (!empty($objects_ids)) {
                    $list = [];
                    foreach ($objects_ids as $key => $val) {
                        $obj = z()->dbHelper->getObjectDetailById($val);
                        if (!empty($obj))
                            $list[] = $obj;
                    }
                    $result['chapters'] = $list;
                }
            }
        }
        return !empty($result) ? $result : [];
    }

    public static function getListRelatedChapters($object_id = '', $number_chapter = 4, $app_id = 15){
        $result = [
            'order' => 0,
            'left' => [],
            'right' => []
        ];
        if (!empty($object_id)) {
            $offset = 0;
            $number = $number_chapter / 2;
            $data = self::getDetailComicFromService($object_id, TtcConstants::ID_TYPE_OBJECT, $app_id);
            if (!empty($data['chapters'])) {
                foreach ($data['chapters'] as $key => $val) {
                    if ($val == $object_id) {
                        $offset = $key;
                        break;
                    }
                }
                $result['order'] = $offset + 1;
                $left_offset = ($offset - $number) > 0 ? ($offset - $number) : 0;
                $right_offset = $offset + 1;
                $left_related_ids = array_slice($data['chapters'], $left_offset, $offset - $left_offset);
                $right_related_ids = array_slice($data['chapters'], $right_offset, $number);
                if (!empty($left_related_ids)) {
                    foreach ($left_related_ids as $k_l => $v_l) {
                        $obj = z()->dbHelper->getObjectDetailById($v_l);
                        if (!empty($obj))
                            $result['left'][] = $obj;
                    }
                }
                if (!empty($right_related_ids)) {
                    foreach ($right_related_ids as $k_l => $v_l) {
                        $obj = z()->dbHelper->getObjectDetailById($v_l);
                        if (!empty($obj))
                            $result['right'][] = $obj;
                    }
                }
            }
        }
        return $result;
    }

    public static function initFbHeaderHome(
        &$view,
        $title = 'Tuổi Trẻ Cười - Báo biếm hoạ, trào phúng duy nhất Việt Nam',
        $description = 'Tuổi Trẻ Cười - Báo biếm hoạ, trào phúng duy nhất Việt Nam'
    )
    {
        $view->registerMetaTag([
            'property' => 'fb:app_id',
            'content' => getenv('FACEBOOK_APP_ID') ? getenv('FACEBOOK_APP_ID') : '354291241952603'
        ]);
        $view->registerMetaTag([
            'property' => 'og:site_name',
            'content' => 'Tuổi trẻ cười'
        ]);
        $view->registerMetaTag([
            'property' => 'fb:publisher',
            'content' => getenv('FACEBOOK_OG_PUBLISHER')
                ? getenv('FACEBOOK_OG_PUBLISHER')
                : 'https://www.facebook.com/tuoitrecuoi'
        ]);
        $view->registerMetaTag([
            'property' => 'og:image',
            'content' => getenv('FACEBOOK_OG_IMAGE_DEFAULT')
                ? getenv('FACEBOOK_OG_IMAGE_DEFAULT')
                : 'https://cdncuoi.tuoitre.vn/ttc/i/s1200/2019/09/02/anhdaidien-1567394828.jpg'
        ]);
        $view->registerMetaTag([
            'property' => 'og:type',
            'content' => 'website'
        ]);
        $view->registerMetaTag([
            'property' => 'og:url',
            'content' => getenv('FRONTEND_CDN_URL')
        ]);
        $view->registerMetaTag([
            'property' => 'og:description',
            'content' => $description
        ]);
        $view->registerMetaTag([
            'property' => 'og:title',
            'content' => $title
        ]);
    }

    public static function initFbCharacter(
        &$view,
        $character
    )
    {
        $thumbCharacter = $character['character_avatar_path']
            ? getenv('VCC_RESIZE_CDN') . '/ttc/source' . $character['character_avatar_path']
            : getenv('FACEBOOK_OG_IMAGE_DEFAULT');
        $description = $character['character_description'] ? $character['character_description'] : '';
        $title = $character['character_name'] ? $character['character_name'] : '';
        $urlShare = getenv('FRONTEND_CDN_URL') . $_SERVER['REQUEST_URI'];
        $view->registerMetaTag([
            'property' => 'fb:app_id',
            'content' => getenv('FACEBOOK_APP_ID') ? getenv('FACEBOOK_APP_ID') : '354291241952603'
        ]);
        $view->registerMetaTag([
            'property' => 'og:site_name',
            'content' => 'Tuổi trẻ cười'
        ]);
        $view->registerMetaTag([
            'property' => 'fb:publisher',
            'content' => getenv('FACEBOOK_OG_PUBLISHER')
                ? getenv('FACEBOOK_OG_PUBLISHER')
                : 'https://www.facebook.com/tuoitrecuoi'
        ]);
        $view->registerMetaTag([
            'property' => 'og:image',
            'content' => $thumbCharacter
        ]);
        $view->registerMetaTag([
            'property' => 'og:type',
            'content' => 'profile'
        ]);
        $view->registerMetaTag([
            'property' => 'og:url',
            'content' => $urlShare
        ]);
        $view->registerMetaTag([
            'property' => 'og:description',
            'content' => $description
        ]);
        $view->registerMetaTag([
            'property' => 'og:title',
            'content' => $title
        ]);
    }

    public static function initFbHeaderCategory(
        $view,
        $title = 'Tuổi Trẻ Cười - Báo biếm hoạ, trào phúng duy nhất Việt Nam',
        $description = 'Tuổi Trẻ Cười - Báo biếm hoạ, trào phúng duy nhất Việt Nam'
    )
    {
        $urlShare = getenv('FRONTEND_CDN_URL') . '/' . $_SERVER['REQUEST_URI'];
        $view->registerMetaTag([
            'property' => 'fb:app_id',
            'content' => getenv('FACEBOOK_APP_ID') ? getenv('FACEBOOK_APP_ID') : '354291241952603'
        ]);
        $view->registerMetaTag([
            'property' => 'og:site_name',
            'content' => 'Tuổi trẻ cười'
        ]);
        $view->registerMetaTag([
            'property' => 'fb:publisher',
            'content' => getenv('FACEBOOK_OG_PUBLISHER')
                ? getenv('FACEBOOK_OG_PUBLISHER')
                : 'https://www.facebook.com/tuoitrecuoi'
        ]);
        $view->registerMetaTag([
            'property' => 'og:image',
            'content' => getenv('FACEBOOK_OG_IMAGE_DEFAULT')
                ? getenv('FACEBOOK_OG_IMAGE_DEFAULT')
                : 'https://cdncuoi.tuoitre.vn/ttc/i/s1200/2019/09/02/anhdaidien-1567394828.jpg'
        ]);
        $view->registerMetaTag([
            'property' => 'og:type',
            'content' => 'website'
        ]);
        $view->registerMetaTag([
            'property' => 'og:url',
            'content' => $urlShare
        ]);
        $view->registerMetaTag([
            'property' => 'og:description',
            'content' => $description
        ]);
        $view->registerMetaTag([
            'property' => 'og:title',
            'content' => $title
        ]);
    }

    public static function getLinkObject($object = [])
    {
        $url = '';
        if (!empty($object)) {
            if (!empty($object['term_primary']) && !empty($object['object_terms'])) {
                foreach ($object['object_terms'] as $temp_term) {
                    if ($temp_term['id'] == $object['term_primary']) {
                        $term_slugs = explode("/", $temp_term['slug'], 2);
                        break;
                    }
                }
            }
            if (empty($term_slugs) && !empty($object['object_terms'][0])) {
                $term_slugs = explode("/", $object['object_terms'][0]['slug'], 2);
            }
            $term_slug = !empty($term_slugs[1]) ? $term_slugs[1] : '';
            $title = !empty($object['object_title']) ? $object['object_title'] : '';
            $id = !empty($object['id']) ? $object['id'] : '';
            $slug = $term_slug . '/' . toSlug(stripVietnamese($title), true, true);

            $url = rtrim(getenv('FRONT_SITE_PATH'), '/') . '/' . ltrim(stripVietnamese($slug), '/') . '-' . $id . '.html';
        }
        return $url;
    }
    public static function getTermParentRegex($default = 1)
    {
        $terms = CommentHelper::getListTerm();
        $term = [];
        if (isset($terms[0]['id']) && $terms[0]['id'] == 1) {
            foreach ($terms as $item) {
                if ($item['parent'] == $default && $item['status']==1) {
                    $item['name'] = preg_replace('/(.*\|\s?)/m', '', $item['name']);
                    $item['slug'] = preg_replace('/((.*?)\/(.*?)\/|(ttc\/))/', '/', $item['slug']);
                    array_push($term, $item);
                }
            }
        }
        return $term;
    }

    public static function getListTerms()
    {
        $terms = TermRepository::getListTerms();
        return $terms;
    }

    public static function getListTermsByParent($id = 0)
    {
        $terms = TermRepository::getListTermsByParent($id);
        $term = [];
        if (isset($terms)){
        foreach ($terms as $item) {
                $item['name'] = preg_replace('/(.*\|\s?)/m', '', $item['name']);
                $item['slug'] = preg_replace('/((.*?)\/(.*?)\/|(ttc\/))/', '/', $item['slug']);
                array_push($term, $item);
            }
        }
        return $term;
    }

    public static function printTagName($tag_name)
    {
        $name = preg_replace('/(#)|(\w+)/m', '$2', $tag_name);
        return '#' . $name;
    }

    public static function printTagLink($tag_link, $id)
    {
        $link = preg_replace('/(#)|(\w+)/m', '$2', $tag_link);
        $taglink = preg_replace('/[^A-Za-z0-9\-]/', '', $link);
        $urlTag = renderLink($taglink, 'chu-de') . '-' . $id . '.html';
        return $urlTag;
    }
    public static function  printTermObj($id){
       $term = z()->dbHelper->getTermById($id);
       $name = !empty($term['name']) ? $term['name'] : '';
       $slug =!empty($term['slug']) ? $term['slug'] : '';
       $term['name'] = preg_replace('/(.*\|\s?)/m', '', $name);
       $term['slug'] = preg_replace('/((.*?)\/(.*?)\/|(ttc\/))/', '/', $slug);
       return $term;
    }
    public static function  renderLinkIframe($id,$primari_key){
            $iframe=getenv('EVENT_HOST_INFO') . '/vote/iframe?'
                . 'app_id=' . getenv('APP_ID_TRACKER')
                . '&layout=' . TtcConstants::LAYOUT_TRACKER_OBJECT_V2
                . '&app_id_tracker=' . getenv('EVENT_APP_ID_TRACKER')
                . '&object_id=' . $id
                . '&cat_id=' . $primari_key
                . '&user_agent=' . userAgent()
                . '&ip=' . ip()
                . '&app_url=' . '';
//        return '<iframe class="vote" src="'.$iframe.'"></iframe>';
        return '<a href="javascript:void(0)" title=""><i class="icon icon-love-d"></i> </a>';
    }
    public static function  getIconsTermid($id,$folder='mimg'){
        $term = z()->dbHelper->getTermById($id);
        $name = !empty($term['name']) ? $term['name'] : '';
        $slug =!empty($term['slug']) ? $term['slug'] : '';
        $term['name'] = preg_replace('/(.*\|\s?)/m', '', $name);
        $term['slug'] = preg_replace('/((.*?)\/(.*?)\/|(ttc\/))/', '/', $slug);
        $link= getenv('VCC_ASSET_CDN'). '/' . getenv('RESOURCE_ALIAS').'/sources/'.$folder.'/icon-title';
        if($folder=='mimg') {
            switch ($id) {
                case getenv('TTC_TERM_TIN_TUC'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/title-tintuccuoi.svg" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_DOI_CUOI'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/title-doicuoi.svg" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_GIAI_TRI'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/title-giaitri.svg" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_BIEM_HOA'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/title-biemhoa.svg" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_VIDEO'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/title-video.svg" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_TRUYEN_TRANH'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/title-truyentranh.svg" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_ZIOI_TRE'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/title-gioitre.svg" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_SUC_KHOE'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/icon-sk-mobile.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                default:
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/title-tintuccuoi.svg" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
            }
            return $title;
        }else{
            switch ($id) {
                case getenv('TTC_TERM_TIN_TUC'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/Icon-Tintuccuoi.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_DOI_CUOI'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/Icon-Doicuoi.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_GIAI_TRI'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/Icon-Giaitri.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_BIEM_HOA'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/Icon-Biemhoa.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_VIDEO'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/Icon-Video-t.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_TRUYEN_TRANH'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/Icon-Truyentranh.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_ZIOI_TRE'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/Icon-Gioitre.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                case getenv('TTC_TERM_SUC_KHOE'):
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/icon-sk.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
                default:
                    $title = '<a href="' . $term['slug'] . '"><img src="' . $link . '/Icon-Tintuccuoi.png" alt=""><span>' . $term['name'] . '</span></a>';
                    break;
            }
            return $title;
        }
    }
    public static function  getIconsBySlug($item,$folder='mimg'){
        if(!empty($item)) {
            $link = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/' . $folder . '/icon-title';
            if ($folder == 'mimg') {
                switch ($item['link']) {
                    case '/tin-tuc':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-tintuccuoi.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                    case '/doi-cuoi':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-doicuoi.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                    case '/giai-tri':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-giaitri.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                    case '/biem-hoa':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-biemhoa.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                    case '/video':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-video.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                    case '/truyen-tranh':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-truyentranh.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                    case '/zoi-tre':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-gioitre.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                    case '/the-thao':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-thethao.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                    case '/suc-khoe':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/icon-sk-mobile.png" alt=""><span> ' . $item['name'] . '</span></a>';
                        break;
                    default:
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/title-tintuccuoi.svg" alt=""><span>' . $item['name'] . '</span></a>';
                        break;
                }
                return $title;
            } else {
                switch ($item['link']) {
                    case '/tin-tuc':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/Icon-Tintuccuoi.png" alt=""> '.$item['name'].'</a>';
                        break;
                    case '/doi-cuoi':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/Icon-Doicuoi.png" alt=""> '.$item['name'].'</a>';
                        break;
                    case '/giai-tri':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/Icon-Giaitri.png" alt=""> '.$item['name'].'</a>';
                        break;
                    case '/biem-hoa':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/Icon-Biemhoa.png" alt=""> '.$item['name'].'</a>';
                        break;
                    case '/video':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/Icon-Video-t.png" alt=""> '.$item['name'].'</a>';
                        break;
                    case '/truyen-tranh':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/Icon-Truyentranh.png" alt=""> '.$item['name'].'</a>';
                        break;
                    case '/zoi-tre':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/Icon-Gioitre.png" alt=""> '.$item['name'].'</a>';
                        break;
                    case '/suc-khoe':
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/icon-sks.png" alt=""> '. $item['name'] .'</a>';
                        break;
                    default:
                        $title = '<a href="' . $item['link'] . '"><img src="' . $link . '/Icon-Tintuccuoi.png" alt=""> '.$item['name'].'</a>';
                        break;
                }
                return $title;
            }
        }
    }
    public static function  getIconbyTermid($id,$folder='mimg'){
        $link= getenv('VCC_ASSET_CDN'). '/' . getenv('RESOURCE_ALIAS').'/sources/'.$folder.'/icon-title';
        if($folder=='mimg') {
            switch ($id) {
                case getenv('TTC_TERM_TIN_TUC'):
                    $icon = $link . '/title-tintuccuoi.svg';
                    break;
                case getenv('TTC_TERM_DOI_CUOI'):
                    $icon =  $link . '/title-doicuoi.svg';
                    break;
                case getenv('TTC_TERM_GIAI_TRI'):
                    $icon =  $link . '/title-giaitri.svg';
                    break;
                case getenv('TTC_TERM_BIEM_HOA'):
                    $icon =  $link . '/title-biemhoa.svg';
                    break;
                case getenv('TTC_TERM_VIDEO'):
                    $icon =  $link . '/title-video.svg';
                    break;
                case getenv('TTC_TERM_TRUYEN_TRANH'):
                    $icon =  $link . '/title-truyentranh.svg';
                    break;
                case getenv('TTC_TERM_ZIOI_TRE'):
                    $icon =  $link . '/title-gioitre.svg';
                    break;
                case getenv('TTC_TERM_SUC_KHOE'):
                    $icon =  $link . '/icon-sk.png';
                    break;
                default:
                    $icon =  $link . '/title-tintuccuoi.svg';
                    break;
            }
            return $icon;
        }else{
            switch ($id) {
                case getenv('TTC_TERM_TIN_TUC'):
                    $icon =  $link . '/Icon-Tintuccuoi.png';
                    break;
                case getenv('TTC_TERM_DOI_CUOI'):
                    $icon =  $link . '/Icon-Doicuoi.png';
                    break;
                case getenv('TTC_TERM_GIAI_TRI'):
                    $icon =  $link . '/Icon-Giaitri.png';
                    break;
                case getenv('TTC_TERM_BIEM_HOA'):
                    $icon =  $link . '/Icon-Biemhoa.png';
                    break;
                case getenv('TTC_TERM_VIDEO'):
                    $icon =  $link . '/Icon-Video-t.png';
                    break;
                case getenv('TTC_TERM_TRUYEN_TRANH'):
                    $icon =  $link . '/Icon-Truyentranh.png';
                    break;
                case getenv('TTC_TERM_ZIOI_TRE'):
                    $icon =  $link . '/Icon-Gioitre.png';
                    break;
                case getenv('TTC_TERM_SUC_KHOE'):
                    $icon =  $link . '/icon-sk.png';
                    break;
                default:
                    $icon =  $link . '/Icon-Tintuccuoi.png';
                    break;
            }
            return $icon;
        }
    }
    public static function limit($value, $limit = 100, $end = '...')
    {
        if (mb_strwidth($value, 'UTF-8') <= $limit) {
            return $value;
        }

        return rtrim(mb_strimwidth($value, 0, $limit, '', 'UTF-8')).$end;
    }
    public static function getPageid($page){
        if(!empty($page)){
            $slug = str_replace(TtcConstants::TTC_END_SLUG, '',$page['slug']);
            $page = z()->dbHelper->getPageBySlug($slug);
            $page_id = !empty($page['page_id']) ? $page['page_id'] : 2;
            return $page_id;
        } else {
            return null;
        }
    }
    public static function redirectUrl($url){
        header('Location: ' . $url);
        exit();
    }
    public static function iframeLikeFb($link){
        $url ='https://www.facebook.com/plugins/like.php?href='.$link;
        $str ='&width=66&layout=button&action=like&size=small&share=false&height=65&appId=290947458129936';
        $fullurl=$url.$str;
        return $fullurl;
    }
    public static function renderBarLi($hasAuthor,$cm_id,$time){
        $key_cm = getKeyCountCm($cm_id);
        $html = <<<EOT
          <ul class="bar d-flex $hasAuthor">
                <li class="bar-love"><a href="javascript:void(0)" title=""><i class="icon icon-clock"></i> $time</a></li>
                <li class="bar-comment" data-linkgetcount="$key_cm"><a href="#" title="">0 bình luận</a> 
                </li>
            </ul>
EOT;
       return $html;
    }
    public static function renderUlshare($border,$link,$title,$cm_id){
        $key_cm = getKeyCountCm($cm_id);
        $html = <<<HTML
        <ul class="tool-bar $border">
            <li class="bar-comment" style="margin-right: auto;" data-linkgetcount="$key_cm"><a href="#" title="">0 bình luận</a> 
            <li class="toggle-cm" data-url="$link"><a href="javascript:void(0)" title=""><i class="icon icon-comment"></i>
                    Bình luận</a></li>
            <li class="dropdown dropdown-share alt-right">
                <a class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                   aria-expanded="false" href="javascript:void(0)" title=""><i
                        class="icon icon-share"></i> Chia sẻ</a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink">
                    <ul class="list-share-1">
                        <li><a class="list-share-facebook"
                               href="http://www.facebook.com/sharer.php?u=$link&amp;title=$title"
                               onclick="window.open(this.href, 'windowName', 'width=600, height=400, left=400, top=200, scrollbars, resizable'); return false;">Chia
                                sẻ Facebook</a></li>
                        <li><a class="list-share-messenger" href="http://m.me/tuoitrecuoi">Gửi messenger
                                Facebook</a></li>
                        <li><a class="list-share-twitter" href="https://twitter.com/intent/tweet?text=$title. $link">Chia sẻ twitter</a></li>
                        <li><a class="list-share-link" href="javascript:void(0)"
                               link-copy="$link">Sao chép link</a></li>
                        <input type="hidden" id="copy_link"/>
                    </ul>
                </div>
            </li>
        </ul>
HTML;
        return $html;
    }

    public static function shareLinkFB($url,$title){
        return "http://www.facebook.com/sharer.php?u=".$url."&amp;title=".$title;
    }
    public static function shareLinkTwiter($url,$title){
        return 'https://twitter.com/intent/tweet?text='.$title.' '.$url;
    }
    public static function ResizeContent($content)
    {
        preg_match_all('@src="([^"]+)"@', $content, $match);
        $listImage = array_pop($match);
        if (!empty($listImage)) {
            foreach ($listImage as $k => $src) {
                preg_match('/https?.*?\.mp4/', $src, $output_array);
                if ($output_array) {
                    preg_match('/https?\:\/\/(?:[^\/?#]+)/', $src, $match);
                    $src = str_replace($match[0], getenv('VCC_RESIZE_CDN'), $src);
                    preg_match_all('@src="([^"]+)"@', $content, $match);
                    $url_images = $match[1][$k];
                    $content = str_replace($url_images, $src, $content);
                } else {
                    preg_match('/https?\:\/\/(?:[^\/?#]+)/', $src, $match);
                    $src = str_replace($match[0] . '/ttc/r/', '', $src);
                    $src = !empty($src) ? echoImageRatio($src, '820') : getImgDefaultTtc();
                    preg_match_all('@src="([^"]+)"@', $content, $match);
                    $url_images = $match[1][$k];
                    $content = str_replace($url_images, $src, $content);
                }
            }
        }
        return $content;
    }
    public static function AvatarCdn($url,$resize){
        if ((z()->dbHelper->getKeyStorageItem('frontend.resize-version')) == 2) {
            $thumb = getenv("VCC_RESIZE_VER_2_CDN")."/".$resize."/0/ttc/source/".$url;
        }else{
            $thumb = getenv("VCC_RESIZE_CDN")."/ttc/source/".$url;
        }
        return $thumb;
    }
    public static function getKeyMostview()
    {
        $app = env('TTC_APP_ID');
        $pre = env('S3_KEY_PREFIX');
        $type = 'list_most_view_24h';
        $key = getKeyByType($app, $pre, $type);
        return $key;
    }
    public static function checkIcon($data,$video_html,$img_html){
        $icon = '';
        $result = preg_replace('/\/(.*)/m', '', $data['object_slug']);
        if($result == 'video'){
            $icon = $video_html;
        }elseif ($data['child_objects'] !=[] && count($data['child_objects']) >1){
            $icon = $img_html;
        }
        return $icon;
    }
    public static function ChildTermVideo($term=[]){
        if(!empty($term)){
            foreach ($term as $key =>$val){
               if($val['id'] != getenv('TTC_TERM_VIDEO')){
                   $term = z()->dbHelper->getTermById($val['id']);
                   if($term['parent'] == getenv('TTC_TERM_VIDEO')){
                       $name = !empty($term['name']) ? $term['name'] : '';
                       $slug =!empty($term['slug']) ? $term['slug'] : '';
                       $term['name'] = preg_replace('/(.*\|\s?)/m', '', $name);
                       $term['slug'] = preg_replace('/((.*?)\/(.*?)\/|(ttc\/))/', '/', $slug);
                       return $term;
                   }
               }
            }
        }
    }
    public static  function nv_ads_mid_content($content, $id)
    {
        //gan ads giua content "
        $para_count = substr_count($content, "</p>");

        $para_After = floor($para_count / 2);
        $content = explode("</p>", $content);
        $new_content = '';

        for ($i = 0; $i < count($content); $i ++) {
            if ($i == $para_After) {
                $new_content .= '<div class="text-center">';
                $new_content .='<zone id="'.$id.'"></zone><script> arfAsync.push("'.$id.'");</script>';
                $new_content .= '</div>';
            }
            $new_content .= $content[$i] . "</p>";
        }
        return $new_content;
    }
    public static  function nv_ads_last_content($content, $id)
    {
        //gan ads 3 thẻ p cuoi cung "
        $para_count = substr_count($content, "</p>");
        $content = explode("</p>", $content);
        $new_content = '';
        for ($i = 0; $i < count($content); $i ++) {
            if ($i == (int)($para_count-3)) {
                $new_content .= '<div class="text-center">';
                $new_content .='<zone id="'.$id.'"></zone><script> arfAsync.push("'.$id.'");</script>';
                $new_content .= '</div>';
            }
            $new_content .= $content[$i] . "</p>";
        }
        return $new_content;
    }

    function curlAPI($method, $url, $data = false)
    {
        $curl = curl_init();

        switch ($method){
            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }

        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        // EXECUTE:
        $result = curl_exec($curl);
//        $info = curl_getinfo($curl);
//        $status = $info['http_code'];
        if(!$result){
            $result = null;
        }
        curl_close($curl);
        return $result;
    }
}