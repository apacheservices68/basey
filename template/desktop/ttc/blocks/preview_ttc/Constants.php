<?php


namespace template\desktop\ttc\blocks\preview_ttc;


class Constants
{
    CONST PREVIEW_TITLE_TERM = 'Title_term';
    CONST PREVIEW_CONTENT_ARTICLE = 'Content_article';

    public static function getChoice(){
        return [
            self::PREVIEW_TITLE_TERM => t('frontend', 'Preview Title Term'),
            self::PREVIEW_CONTENT_ARTICLE => t('frontend', 'Preview Content Article'),
        ];
    }
}