<?php

declare(strict_types=1);

namespace backend\modules\resource\models;

use backend\modules\resource\services\LocalResourceStorage;
use common\models\User;
use yii\db\ActiveRecord;

/**
 * Table "zyz_resource": one row per uploaded file; the file itself lives in the resource storage.
 *
 * @property int $id
 * @property string $name display title
 * @property string $body description
 * @property string $alt alt text for <img>
 * @property string $path relative to the storage root: Y/m/d/slug-xxxxxxxx.ext
 * @property string $type image|video|audio|document
 * @property string|null $hash sha1 of the uploaded bytes (duplicate detection)
 * @property int $size bytes
 * @property int $width
 * @property int $height
 * @property int $created_at
 * @property int $updated_at
 * @property int $creator
 * @property string $where
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class Resource extends ActiveRecord
{
    public static function find(): ResourceQuery
    {
        return new ResourceQuery(static::class);
    }

    public static function tableName(): string
    {
        return '{{%resource}}';
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'creator']);
    }

    public function rules(): array
    {
        return [
            [['name', 'path', 'type'], 'required'],
            [['body'], 'string'],
            [['name', 'alt'], 'string', 'max' => 255],
            [['name', 'alt', 'body'], 'trim'],
            [['name', 'alt', 'body'], 'filter', 'filter' => static fn ($v) => strip_tags((string)$v)],
        ];
    }

    public function attributeLabels(): array
    {
        return ['name' => 'Name', 'body' => 'Description', 'alt' => 'Alt text', 'path' => 'Path', 'type' => 'Type', 'creator' => 'Author'];
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $this->updated_at = time();
        if ($insert) {
            $this->created_at = $this->updated_at;
            $this->creator = (int)(\Yii::$app instanceof \yii\web\Application ? (\Yii::$app->user->id ?? 0) : 0);
        }
        return true;
    }

    # 12072026 The file goes with its row. The old code deleted only the row (deleteAll skips events) and pointed at a wrong folder.
    public function afterDelete(): void
    {
        parent::afterDelete();
        (new LocalResourceStorage())->delete($this->path);
    }

    public function isOwnedBy(int $userId): bool
    {
        return (int)$this->creator === $userId;
    }
}
