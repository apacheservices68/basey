<?php
namespace common\models;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "zyz_cache".
 *
 * @property int $id
 * @property string $name
 * @property int|null $page
 * @property int|null $article_id
 * @property string $body
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class Cache extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%cache}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'body'], 'required'],
            [['page', 'article_id', 'created_at', 'updated_at'], 'integer'],
            [['body'], 'string'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'page' => 'Page',
            'article_id' => 'Article ID',
            'body' => 'Body',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}