<?php

namespace backend\modules\pb\models\pb;

//use common\behaviors\CachableBehavior;
use common\behaviors\CacheInvalidateBehavior;
use common\components\pageblock\BlockParamsCodec;
use backend\modules\pb\behaviors\BlockRevisionBehavior;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\helpers\Json;

/**
 * This is the model class for table "zyz_block".
 *
 * @property integer $id
 * @property string $name
 * @property string $type
 * @property integer $creator
 * @property integer $status
 * @property string $params
 * @property integer $created_at
 * @property integer $updated_at
 */
class Block extends \yii\db\ActiveRecord
{
    # 12062026 Filled by BlockCatalog::query(): number of placements that use this block.
    public $usage = 0;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%block}}';
    }

    public function getRevisions()
    {
        return $this->hasMany(BlockRevision::class, ['block_id' => 'id'])->orderBy(['version' => SORT_DESC]);
    }

    public function getPlacements()
    {
        return $this->hasMany(DynamicPageBlock::class, ['block_id' => 'id']);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['creator', 'status'], 'integer'],
            [['params'], 'string'],
            [['name', 'type'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'         => 'Block ID',
            'name'       => 'Name',
            'type'       => 'Type',
            'creator'    => 'Creator',
            'params'     => 'Params',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            'feedSync' => ['class' => \common\behaviors\FeedSyncBehavior::class, 'kind' => 'block'],
            'revision' => BlockRevisionBehavior::class,
            'cacheInvalidate' => [
                'class'          => CacheInvalidateBehavior::class,
                'cacheComponent' => 'cache',
                'keys'           => [
                    function ($model) {
                        return [
                            [
                                self::class,
                                (int)$model->id
                            ],
                            [
                                self::class,
                                (string)$model->id
                            ]
                        ];
                    }
                ]
            ]
            //            'invalidCache' => [
            //                'class' => CachableBehavior::class,
            //                'mode' => 'all',
            //                'keys' => [
            //                    function ($model) {
            //                        return [
            //                            get_class($model),
            //                            $model->id
            //                        ];
            //                    }
            //                ],
            //            ]
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            # 12062026 Seeds and old callers may still pass legacy params; store JSON only.
            $this->params = BlockParamsCodec::normalize($this->params);
            if ($this->isNewRecord) {
                $this->status = 1;
                $this->creator = isConsole() ? 1 : user()->id;
            }
            return true;
        } else {
            return false;
        }
    }

    /**
     * @param bool $insert
     * @param array $changedAttributes
     */
    public function afterSave($insert, $changedAttributes)
    {
        $msg = '';

//        if(!isConsole()){
//            if($this->isNewRecord || $insert === true) {
//                $msg = z()->user->identity->username. t('backend', ' created a new block!');
//            }
//            else {
//                $msg = z()->user->identity->username. t('backend', ' updated a block!');
//            }
//            if($msg != '') {
//                Yii::$app->redis->executeCommand('PUBLISH', [
//                    'channel' => 'notification',
//                    'message' => Json::encode(['message' => $msg])
//                ]);
//
//            }
//        }

        parent::afterSave($insert, $changedAttributes);
    }

    /**
     *
     */
    public function afterDelete()
    {
//        if(!isConsole()){
//            $msg = z()->user->identity->username. t('backend', ' deleted a block!');
//
//            Yii::$app->redis->executeCommand('PUBLISH', [
//                'channel' => 'notification',
//                'message' => Json::encode(['message' => $msg])
//            ]);
//        }

    }

    # 12062026 The FK is RESTRICT: refuse the delete early with a readable error instead of a DB exception.
    public function beforeDelete()
    {
        if (DynamicPageBlock::find()->where(['block_id' => $this->id])->exists()) {
            $this->addError('id', t('backend', 'This block is used by a page, remove it from the pages first.'));
            return false;
        }
        return parent::beforeDelete();
    }

    /**
     *
     */
    public static function suggestBlocks()
    {
        if (!empty(q()->get('q')) && ($keyword = trim(q()->get('q'))) !== '') {
            $limit = 10;
            $blocks = Block::findAll(array(
                'condition' => 'name LIKE :keyword',
                'limit'     => $limit,
                'params'    => array(
                    ':keyword' => '%' . strtr($keyword, array('%' => '\%', '_' => '\_', '\\' => '\\\\')) . '%',
                ),
            ));
            $names = array();
            foreach ($blocks as $block) {
                $names[] = $block->name . '|' . $block->id . '|' . $block->type;

            }

            if ($names !== array())
                echo implode("\n", $names);

        }
        z()->end();
    }

    /**
     * @param $id
     * @return array|Block|null|\yii\db\ActiveRecord
     */
    public static function findbyPk($id)
    {
        return static::find()->where('id = :bid', [':bid' => $id])->one();
    }

    public static function getACData()
    {
        $blocks = static::find()
            ->select(['name as value', 'name as label', 'id as id', 'type as type'])
            ->asArray()->all();
        return $blocks;
    }

    public static function getBlocksByPageRegion($page_id, $region = -1)
    {
        try {
            $result = [];

            if ($region == -1) { // meaning find all
                // select page block from db
                $page_blocks = DynamicPageBlock::find()
                    ->where('page_id = :page_id AND status = :status', [
                        ':page_id' => $page_id, ':status' => Constant::PAGE_BLOCK_ACTIVE
                    ])
                    ->orderBy(['block_order' => SORT_ASC])
                    ->all();

                // build array with key = block region and value = array with block ids
                foreach ($page_blocks as $pageblock) {
                    $tmp_arr = [];
                    $tmp_arr[] = $pageblock->block_id;

                    if (isset($result[$pageblock->region]) && is_array($result[$pageblock->region])) {
                        $result[$pageblock->region] = array_merge($result[$pageblock->region], $tmp_arr);
                    } else {
                        $result[$pageblock->region] = $tmp_arr;;
                    }
                }

            } else {
                // select page block from db
                $page_blocks = DynamicPageBlock::find()
                    ->where('page_id = :page_id AND region = :region AND status = :status', [
                        ':page_id' => $page_id,
                        ':region'  => $region,
                        ':status'  => Constant::PAGE_BLOCK_ACTIVE
                    ])
                    ->orderBy(['block_order' => SORT_ASC])
                    ->all();

                foreach ($page_blocks as $pageblock) {
                    $result[] = static::findbyPk($pageblock->block_id);
                }
            }

            return $result;
        } catch (\Exception $e) {
            //parent::log('Class ' . get_called_class() . ' - ' . $e->getMessage() . ' - Line: ' . $e->getLine());
            return false;
        }
    }

    /**
     * @param $obj
     * @param $attr
     * @return mixed
     */
    public static function getLabel($obj, $attr)
    {
        $labels = $obj->params();
        if (array_key_exists($attr, $labels)) {
            return $labels[$attr];
        } else {
            return $attr;
        }


    }
}
