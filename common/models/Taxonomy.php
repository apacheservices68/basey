<?php
# 12062026 Namespace now matches the file path (it was common\models\taxonomy, which PSR-4 could not load).
namespace common\models;

use common\models\Term;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "taxonomy".
 *
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property string $type
 * @property integer $lang
 * @property integer $guid
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property Term[] $terms
 */
class Taxonomy extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%taxonomy}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'description', 'type', 'lang'], 'required'],
            # 12062026 guid is NOT NULL in the table but not edited by hand.
            [['lang', 'guid'], 'integer'],
            [['guid'], 'default', 'value' => 0],
            [['description'], 'string'],
            [['name', 'type'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'description' => 'Description',
            'type' => 'Type',
            'lang' => 'Lang',
            'guid' => 'Guid',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getTerms()
    {
        return $this->hasMany(\common\models\Term::class , ['taxonomy_id' => 'id']);
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * @param bool $insert
     * @return bool
     */
    public function beforeSave($insert)
    {
        # 12062026 Signature fixed to match yii\db\BaseActiveRecord (the typed one was a fatal error when the class loaded).
        # guid is a bigint, so the old uniqid() (a hex string) could never be stored; the default rule gives 0 instead.
        return parent::beforeSave($insert);
    }
}
