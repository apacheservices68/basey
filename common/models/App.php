<?php

namespace common\models;

use common\components\app\AppRegistry;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "{{%app}}".
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property int $status
 * @property string $description
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class App extends \yii\db\ActiveRecord
{
    const STATUS_DISABLED = 0;
    const STATUS_ACTIVE = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%app}}';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            # 12062026 Domain map lives in Redis too.
            ['class' => \common\behaviors\FeedSyncBehavior::class, 'kind' => 'apps', 'singleton' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            # 12062026 Only name and slug are mandatory; a row without domain is simply not routed.
            [['name', 'slug'], 'required'],
            [['description'], 'default', 'value' => ''],
            # 12062026 No "-" allowed: page slugs are "{app}-{type}" and are split on the first dash.
            [['slug'], 'match', 'pattern' => '/^[A-Za-z0-9_]+$/'],
            [['status'], 'integer'],
            [['description'], 'string'],
            [['name'], 'string', 'max' => 200],
            [['slug'], 'string', 'max' => 255],
            # 12062026 Stored as a bare lower-case host so http and https both match.
            [['domain'], 'filter', 'filter' => static fn ($v) => $v === null || $v === '' ? null : AppRegistry::normalizeHost((string)$v)],
            [['domain'], 'string', 'max' => 255],
            [['domain'], 'unique'],
            [['status'], 'in', 'range' => [self::STATUS_DISABLED, self::STATUS_ACTIVE]],
        ];
    }

    /**
     * @return array<int,string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_DISABLED => Yii::t('common', 'Disabled'),
            self::STATUS_ACTIVE => Yii::t('common', 'Active'),
        ];
    }

    /**
     * Number of dynamic pages named "{slug}-*".
     */
    public function countPages(): int
    {
        return (int)(new \yii\db\Query())
            ->from('{{%dynamic_page}}')
            ->where('LEFT([[slug]], :n) = :p', [':n' => strlen($this->slug) + 1, ':p' => $this->slug . '-'])
            ->count();
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'domain' => 'Domain',
            'status' => 'Status',
            'description' => 'Description',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @inheritdoc
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        # 12062026 Rebuild the cache file right away; readers never query MySQL, so this is the only way the change shows up.
        AppRegistry::rebuild();
        # 12062026 `.env` keeps the domain map too (backup used when the cache file is missing).
        \common\components\app\EnvDomainFile::default()->save((string)$this->slug, $this->domain, (int)$this->status === self::STATUS_ACTIVE, $changedAttributes['domain'] ?? null);
    }

    /**
     * @inheritdoc
     */
    public function afterDelete()
    {
        parent::afterDelete();
        AppRegistry::rebuild();
        \common\components\app\EnvDomainFile::default()->remove($this->domain);
    }
}
