<?php
namespace backend\modules\pb\models\pb;


class Constant
{
    const PAGE_BLOCK_ACTIVE = 1;
    const PAGE_BLOCK_DISABLE = 2;
    /**
     * Constant related to Page
     *
     */
    const PAGE_ACTIVE = 1;
    const PAGE_DISABLE = 2;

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
}