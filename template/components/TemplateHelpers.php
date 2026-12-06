<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 11/01/2019
 * Time: 08:42
 */
namespace template\components;

//use common\components\zyz\ConstantDefine;
use lib\single\ZyzHelpers;
use template\constants\ConstantTemplate;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;

/**
 * Class TemplateHelpers
 * @package template\components
 */
class TemplateHelpers
{
    CONST APP_LAYOUT = 'ttc';

    /**
     * @param string $folder
     * @param string $file_search
     * @param string $type
     * @return array
     */
    public static function scanFolder($folder = 'template', $file_search = 'info.ini' , $type='layout'){
        $array =[];
        if (file_exists(Yii::getAlias('@' . $folder))) {
            $listpath = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(Yii::getAlias('@' . $folder)));
            if (!empty($listpath)) {
                foreach ($listpath as $pathname => $path) {
                    if ((!$path->isFile())) continue;
                    $pathname_info = preg_match('/.*\/' . $folder . '\/(.*)\/(.*)/', $pathname, $match);
                    if (isset($match[2]) && $match[2] === $file_search) {
                        $term = parse_ini_file($match[0]);
                        $array[] = [
                            $term,
                            $match
                        ];
                    }
                }
            }
        }
        return $array;
    }

    /**
     * @param $path
     * @param int $level_parent
     * @return string
     */
    public static function getAssetsSourcePath($path, $level_parent = 1)
    {
        if (file_exists(Yii::getAlias('@asset'))) {
            $app_info = dirname($path, $level_parent);
            $a = parse_ini_file($app_info . '/app_info.ini');
            return '@asset/' . $a['device'] . '/' . $a['id'];
        } else {
            return '';
        }
    }

    /**
     * @param $path
     * @param bool $hashByName
     * @param int $level
     *
     * @return array
     */
    public static function publishAsset($path, $hashByName = false, $level = -1)
    {
        return Yii::$app->assetManager->publish($path);
    }

    /**
     * @return array
     */
    public static function getListLayouts(){
        $list_layouts = [];
        $list_path = self::scanFolder('template', 'info.ini');
        if (!empty($list_path)) {
            foreach ($list_path as $item) {
                if (strpos($item[1][0], 'layouts/info.ini')) {
                    $list_layouts[] = '@template/' . $item[1][1];
                }
            }
        }
        return $list_layouts;
    }

    /**
     * @return array
     */
    public static function getListBlocks(){
        $list_blocks = [];
        $list_path = self::scanFolder('template', 'info.ini');
        if (!empty($list_path)) {
            foreach ($list_path as $item) {
                if (strpos($item[1][0], 'blocks/' . $item[0]['id'] . '/info.ini')) {
                    $class_path = str_replace('/', '\\', $item[1][1]);
                    $class_block = '\\template\\' . $class_path . '\\' . $item[0]['class'];
                    $list_blocks[] = [
                        'class_block' => $class_block,
                        'path_block' => '@template/' . $item[1][1]
                    ];
                }
            }
        }
        return $list_blocks;
    }

    /**
     * @param string $id
     * @return array
     */
    public static function getDetailBlockById($id = '' , $layout = 'ttc' , $device = 'pc')
    {
        $block = [];
		switch($device){
			case 'mobile':
				$alias = 'mobile';
				break;
			default:
				$alias = 'desktop';
				break;
		}
        $arl = explode('_', $layout);
		if($arl[count($arl) -1] == 'mobile') {
            $alias = 'mobile';
            $layout = $arl[0];
        }
		$blocks = self::getAvailableBlocks();

		$layouts = array_keys(self::getAvailableLayouts());

		// Scan block directory
        $key = env('APP_SECRET'). '::render::detailblock::id::'.$id;
        $block = z()->fileCache->getOrSet($key , function () use ($id , $blocks,  $layouts , $alias){
            $block = null;
            foreach($layouts as $lo){
                foreach($blocks as $k => $v){
                    if(file_exists(Yii::getAlias('@template/'.$alias .'/'.$lo .'/blocks/'.$id))){
                        $layout = $lo;
                        $block['path_block']= '@template/'.$alias .'/'.$layout .'/blocks/'.$id;
                        $block['block_ini'] = @parse_ini_file(Yii::getAlias($block['path_block'].'/info.ini'));
                        $block['class_block'] = '\\template\\'.$alias .'\\'.$layout.'\\blocks\\'.$id.'\\'.$block['block_ini']['class'];
                        break;
                    }
                }
            }
            return $block;
        }, env('APP_CACHE_DEFAULT_TIMESTAMP'));
        return $block;
    }

    /**
     * @param string $id
     * @return array
     */
    public static function getDetailLayoutById($id = '', $device = 'pc'){
        $layout = [];
//        $list_path = self::scanFolder('template', 'info.ini');
        switch($device){
			case 'pc' :
				$alias = 'desktop';
				break;
			case 'mobile':
				$alias = 'mobile';
				break;
			default:
				$alias = 'desktop';
				break;
		}

        $arl = explode('_', $id);
        if($arl[count($arl) -1] == 'mobile') {
            $alias = 'mobile';
            $id = $arl[0];
        }

        $path_layout = '@template/'.$alias .'/'.$id.'/layouts';
        $files = Yii::getAlias('@template').'/'.$alias.'/'.$id .'/layouts' .'/info.ini';
        $layout['path_layout'] = $path_layout;
        $layout['layout_ini'] = parse_ini_file($files);
        return $layout;
    }

    /**
     * @param bool $render_view
     * @param string $layout
     * @return array|bool|mixed
     */
    public static function getAvailableBlocks($render_view = false, $layout ='')
    {
        $cache_id = $render_view ? ConstantTemplate::ZYZ_INFO_CACHE . 'zyzhelpers-available-blocks' : ConstantTemplate::ZYZ_INFO_CACHE . 'zyzhelpers-available-blocks-false';
        $blocks = Yii::$app->fileCache->get($cache_id);
        if ($blocks === false) {
            $blocks = [];
            $rootpaths = [];
            $common_layouts =['ttn', 'ttnews', 'ttnews-mobile', 'ttnews-api', 'tto_new', 'testlayoutsnew', 'testlayouts', 'default', 'bootstrap4'];
            if (in_array($layout, $common_layouts) === false) {
                //---------------  Get list blocks of @template  ---------------//
                $rootpath = [];
                $rootpathall = [];
                $list_path = self::scanFolder('template', 'info.ini');
                if (!empty($list_path)) {
                    foreach ($list_path as $item) {
                        if ($item[0]['id'] === $layout) {
                            $path = str_replace('layouts', 'blocks', $item[1][1]);
                            $rootpath[] = Yii::getAlias('@template/' . $path);
                        } else if (strpos($item[1][0], 'blocks/' . $item[0]['id'] . '/info.ini')) {
                            $rootpathall[] = Yii::getAlias('@template/' . $item[1][1]);
                        }
                    }
                }
                if (empty($rootpath) && $layout === '') {
                    $rootpaths = $rootpathall;
                    array_push($rootpaths, Yii::getAlias('@common/blocks'));
                } else {
                    $rootpaths = $rootpath;
                }

                // New updated

                $rootpaths = $rootpathall;
            }else {
                //-------------  Get list block of @common/blocks  --------------//
                $rootpaths = [
                    Yii::getAlias('@common/blocks')
                ];
            }

            foreach ($rootpaths as $rootpath) {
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
            }
            if ($render_view)
                ksort($blocks);
            Yii::$app->fileCache->set($cache_id, $blocks, env('APP_CACHE_DEFAULT_TIMESTAMP'));
        }
        return $blocks;
    }

    /**
     * @param bool $render_view
     * @return array|bool|mixed
     */
    public static function getAvailableLayouts($render_view = false)
    {
        $cache_id = $render_view ? ConstantTemplate::ZYZ_INFO_CACHE . 'zyzhelpers-available-layouts' : ConstantTemplate::ZYZ_INFO_CACHE . 'zyzhelpers-available-layouts-false';
        $layouts = Yii::$app->fileCache->get($cache_id);
        if ($layouts === false) {
            //Need to implement Cache HERE

            //-----------------  Get list layout of @template  -------------------//
            $layouts = [];
            $paths = [];
            $list_path = self::scanFolder('template', 'app_info.ini');
            if (!empty($list_path)) {
                foreach ($list_path as $item) {
                    $paths[] = $item[0]['device'] . '/' . $item[0]['id'];
                }
                if (!empty($paths)) {
                    foreach ($paths as $path) {
                        $temp = parse_ini_file(Yii::getAlias('@template/' . $path . '/layouts') . DIRECTORY_SEPARATOR . 'info.ini');
                        if ($render_view)
                            $layouts[$temp['id']] = $temp['name'];
                        else
                            $layouts[$temp['id']] = $temp;
                    }
                }
            }
            //------------------ Get list layouts of @common/layouts -------------------//
//            $folders = get_subfolders_name(Yii::getAlias('@common/layouts'));
//            foreach ($folders as $folder) {
//                $temp = parse_ini_file(Yii::getAlias('@common/layouts/' . $folder) . DIRECTORY_SEPARATOR . 'info.ini');
//                if ($render_view)
//                    $layouts[$temp['id']] = $temp['name'];
//                else
//                    $layouts[$temp['id']] = $temp;
//            }
            //---------------//
            Yii::$app->fileCache->set($cache_id, $layouts, env('APP_CACHE_DEFAULT_TIMESTAMP'));
        }
        return $layouts;
    }

    public static function getContentVideo($detail, $type ='')
    {
        $videos = ZyzHelpers::recurFetchMedia($detail['resources']);
        $resource = isset($detail['resources'][0][0]['resource_content']) ? $detail['resources'][0][0]['resource_content'] : '';
        if ($resource) {
            foreach ($resource as $k => $v) {
                if ($v['resource_poster']) {
                    $poster = echoImageApi($v['resource_url']);
                }
            }
        }
        $thumbnail = '';
        if (!empty($poster)) {
            // replace src image from local assets to cdn assets
            preg_match('/https?\:\/\/(?:[^\/?#]+)/', $poster, $match);
            $thumbnail = str_replace($match, env('VCC_RESIZE_CDN'), $poster);
        }
        $video_content = "";
        if($videos && is_array($videos) && count($videos) > 0){
            $video_description = $videos[0]['resource_description'];
            $video_path = getLinkVideo($videos[0]['resource_path']);
            $tag = "VIDEO" ;
            $video_content = "[{$tag} id=\"{$videos[0]['resource_id']}\" thumb=\"{$thumbnail}\" alt=\"{$video_description}\"]".$video_path."[/{$tag}]";
            if(trim($videos[0]['resource_description']) != ""){
                $flag_desc = true;
            }
        }
        if (!empty($detail['advertisement'])) {
            $isad = $detail['advertisement'] ==1 ? true : false;
        } else {
            $isad = false;
        }
        //$content = PlayerHelper::parseMediaBBCodeVideojs($video_content, $detail['object_url'],'glow','https://tuoitrenews.vn','http://static.new.tuoitre.vn/jwlatest','tto-logo.png',false , $isad);
        $content = z()->player->parseMediaBBCode($video_content, $detail['object_url'],'glow',env('FRONT_SITE_PATH'),'http://static.new.tuoitre.vn/jwlatest','tto-logo.png',false , $isad, '', $type);
        return $content;
    }
}