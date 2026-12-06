<?php
/**
 * Created by PhpStorm.
 * User: Loi Nguyen
 * Date: 09/12/2019
 * Time: 13:52
 */
namespace template\desktop\ttcv2\blocks\ttc_character;

class Constants
{
    const NEWS_HIGHLIGHT_VS_NEWEST = '_news_highlight_vs_newest';
    const TOP_FEATURE = '_top_feature';
    CONST PRIMARY_LIST = 'primary_list';
    CONST NEWEST_LIST = 'newest_list';

    public static function getChose()
    {
        return [
            self::TOP_FEATURE => 'Top Feature',
            self::NEWS_HIGHLIGHT_VS_NEWEST => 'News Highlight Vs Newest',
        ];
    }
}