<?php
/**
 * @author : Qhoi
 * @time ../11/2019
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_media;

class Constants
{
    const FEATURE_VIDEO = '_feature_video';
    const NEWEST_VIDEO = '_newest_video';
    const LIST_VIDEO = '_list_video';
    public static function getChose()
    {
        return [
            self::FEATURE_VIDEO => 'Feature Video',
            self::NEWEST_VIDEO => 'Video Mới Nhất',
            self::LIST_VIDEO => 'List news video',
        ];
    }

    const MOST_VIEW_VIDEO = 1;
    const VIDEO_NEWEST = -1;
}