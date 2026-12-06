<?php
/**
 * @author quocdaijr
 * @time 17:21, 14/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_utils;
use common\models\term\Term;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use yii\helpers\ArrayHelper;

class Constants
{
    /**
     * Constant Choices
     *
     */
    const CHOICE_SUGGEST_BAR = 'suggest_bar';

    const TYPE_TAG = 'type_tag';
    const TYPE_THREAD = 'type_thread';
    const TYPE_TAG_POS = 'type_tag_pos';


    public static function getChoices()
    {
        return array(
            self::CHOICE_SUGGEST_BAR => t('frontend', 'Suggest Bar'),
        );
    }

    public static function getTypeSuggestBar()
    {
        if (TtcConstants::IS_SERVICE_THREAD_ACTIVE) {
            return array(
                self::TYPE_TAG => t('frontend', 'Danh sách Tag theo page Chủ đề'),
                self::TYPE_TAG_POS => t('frontend', 'Danh sách Tag theo vị trí page Chủ đề'),
                self::TYPE_THREAD => t('frontend', 'Danh Sách Tag Theo Page Sự kiện'),
            );
        } else {
            return array(
                self::TYPE_TAG => t('frontend', 'Danh Sách Tag theo page Chủ đề'),
                self::TYPE_TAG_POS => t('frontend', 'Danh sách Tag theo vị trí page Chủ đề'),
            );
        }
    }

    /**
     *  Constant Display
     */
    const DISPLAY_HOTTAG = 'hot_tag';
    const DISPLAY_FOR_SLUG = 'tag_for_slug';
    const DISPLAY_TERM = 'chose_term';

    public static function getDisplayType()
    {
        $results = [];
        $choices = array_keys(static::getChoices());
        foreach ($choices as $choice) {
            switch ($choice) {
                case self::CHOICE_SUGGEST_BAR:
                    $results[$choice] = [
                        self::DISPLAY_HOTTAG => t('frontend', 'Hot tag'),
                        self::DISPLAY_FOR_SLUG => t('frontend', 'Tag theo Slug và Danh Mục'),
                        self::DISPLAY_TERM => t('frontend', 'Tạo theo Danh Mục'),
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
    public static function getAllTerm(){
        $data=[];
        $list_terms = Term::getTermByTaxonomy(1);
        $list = !empty($list_terms) ? modelToDropdown($list_terms, 'id', 'name') : array();
        unset($list[1]);
        $data = ArrayHelper::merge($data, $list);
         return $data;
    }

}