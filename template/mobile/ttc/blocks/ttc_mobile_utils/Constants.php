<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 27/03/2019
 * Time: 14:41
 */
namespace template\mobile\ttc\blocks\ttc_mobile_utils;

class Constants
{
    /**
     * Constant Choices
     *
     */
    const CHOICE_TITLE_BAR = 'title_bar';

    public static function getChoices()
    {
        return array(
            self::CHOICE_TITLE_BAR => t('frontend', 'Title Bar'),
        );
    }

    /**
     *  Constant Display
     */
    const DISPLAY_CATEGORY = 'category';
    const DISPLAY_CATEGORY_2 = 'category_2'; // Biem Hoa
    const DISPLAY_DETAIL = 'detail';
    const DISPLAY_CHARACTER = 'character';

    CONST NAME_CHARACTER = 'Nhân Vật';

    public static function getDisplayType()
    {
        $results = [];
        $choices = array_keys(static::getChoices());
        foreach ($choices as $choice) {
            switch ($choice) {
                case self::CHOICE_TITLE_BAR:
                    $results[$choice] = [
                        self::DISPLAY_CATEGORY => t('frontend', 'Category'),
                        self::DISPLAY_CATEGORY_2 => t('frontend', 'Category Biem Hoa'),
                        self::DISPLAY_DETAIL => t('frontend', 'Detail'),
                        self::DISPLAY_CHARACTER => t('frontend', 'Character')
                    ];
                    break;
                default:
                    $results[$choice] = [
                        $choice => t('frontend', 'Default ' . ucfirst($choice))
                    ];
                    break;
            }
        }
        return $results;
    }
}