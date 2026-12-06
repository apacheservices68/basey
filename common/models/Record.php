<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "record".
 *
 * @property int $id
 * @property string $phone
 * @property string $address
 * @property string $nickname
 * @property string $name
 * @property int $frequency
 * @property int|null $created_by
 * @property string $body
 */
class Record extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%record}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone', 'address', 'nickname', 'name', 'body'], 'required'],
            [['frequency', 'created_by'], 'integer'],
            [['body'], 'string'],
            [['phone'], 'string', 'max' => 20],
            [['address', 'name'], 'string', 'max' => 255],
            [['nickname'], 'string', 'max' => 64],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'phone' => 'Phone',
            'address' => 'Address',
            'nickname' => 'Nickname',
            'name' => 'Name',
            'frequency' => 'Frequency',
            'created_by' => 'Created By',
            'body' => 'Body',
        ];
    }
}