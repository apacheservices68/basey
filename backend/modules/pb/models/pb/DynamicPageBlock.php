<?php

namespace backend\modules\pb\models\pb;

use common\behaviors\CacheInvalidateBehavior;
use common\components\pageblock\RegionKeyResolver;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "zyz_page_dynamic_block".
 *
 * @property integer $id
 * @property integer $page_id
 * @property integer $block_id
 * @property integer $block_order
 * @property integer $status
 * @property integer $region
 * @property string $region_key
 * @property integer $created_at
 * @property integer $updated_at
 */
class DynamicPageBlock extends ActiveRecord
{

    const PAGE_BLOCK_ACTIVE = 1;
    const PAGE_BLOCK_DISABLE = 2;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%dynamic_page_block}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['page_id', 'block_id', 'block_order', 'region'], 'required'],
            [['page_id', 'block_id', 'block_order', 'status', 'region', 'created_at', 'updated_at'], 'integer'],
        ];
    }

    public function behaviors()
    {
        return [
//            TimestampBehavior::class,
            # 12062026 A placement change rebuilds the whole page entry.
            'feedSync' => ['class' => \common\behaviors\FeedSyncBehavior::class, 'kind' => 'page', 'idAttribute' => 'page_id'],
            'cacheInvalidate' => [
                'class'          => CacheInvalidateBehavior::class,
                'cacheComponent' => 'cache',
                'keys'           => [
                    function ($model) {
                       return [
                           [
                               self::class,
                               (string)$model->page_id,
                               (string)$model->region,
                           ],
                           [
                               self::class,
                               (int)$model->page_id,
                               (string)$model->region,
                           ]
                       ];
                    }
                ]
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'page_id'     => 'Page ID',
            'block_id'    => 'Block ID',
            'block_order' => 'Block Order',
            'status'      => 'Status',
            'region'      => 'Region',
            'created_at'  => 'Created At',
            'updated_at'  => 'Updated At',
        ];
    }

    public function getPage()
    {
        return $this->hasOne(DynamicPage::class, ['id' => 'page_id']);
    }

    public function getBlock()
    {
        return $this->hasOne(Block::class, ['id' => 'block_id']);
    }

    public static function convertPageBlockStatus($value)
    {
        $status = Constant::getPageBlockStatus();
        if (isset($status[$value])) {
            return $status[$value];
        } else {
            return t('backend', 'undefined');
        }
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            # 12062026 region_key mirrors the numeric region by name, so layouts can be re-numbered safely later.
            $this->region_key = (new RegionKeyResolver())->resolve((string)$this->page?->layout, (int)$this->region);
            if ($insert == true)
                $this->created_at = $this->updated_at = time();
            else
                $this->updated_at = time();

            return true;
        }
        return false;
    }
}
