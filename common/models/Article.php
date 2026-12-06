<?php

namespace common\models;

use common\behaviors\FeedSyncBehavior;
use common\behaviors\Taggable;
use common\behaviors\Termable;
use common\models\query\ArticleQuery;
use common\models\Term;
use trntv\filekit\behaviors\UploadBehavior;
use common\models\ArticleTerm;
use Yii;
use yii\base\InvalidConfigException;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\CacheableWidgetBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Connection;
use yii\db\Exception;

/**
 * This is the model class for table "article".
 *
 * @property integer $id
 * @property string $slug
 * @property string $title
 * @property string $body
 * @property string $view
 * @property string $thumbnail_base_url
 * @property string $thumbnail_path
 * @property array $attachments
 * @property array $metas
 * @property integer $category_id
 * @property integer $status
 * @property integer $published_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property User $author
 * @property User $updater
 * @property ArticleCategory $category
 * @property ArticleAttachment[] $articleAttachments
 * @property string $content
 * @property string $content_filtered
 * @property string $description
 * @property string $excerpt
 * @property string $keyword
 * @property string $name
 * @property string $author_name
 * @property string $layout
 * @property string $password
 * @property string $guid
 * @property string $type
 * @property string $lang
 * @property int $cmt_allowed
 * @property int $parent
 * @property int $total_cmt
 * @property int $total_meta
 * @property int $total_resource
 * @property int $views
 * @property int $like
 * @property int $rating_score
 * @property int $rating_avg
 * @property array $terms
 * @property int $term
 * @property string $tagNames
 */
class Article extends ActiveRecord
{
    const STATUS_PUBLISHED = 1;
    const STATUS_DRAFT = 0;

    const PRIOR_DEFAULT = 0;
    const PRIOR = 1;

    /**
     * @var array
     */
    public $attachments;

    /**
     * @var
     */
    public $metas;

    /**
     * @var array
     */
    public $thumbnail;


    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%article}}';
    }

    /**
     * @return ArticleQuery
     */
    public static function find()
    {
        return new ArticleQuery(get_called_class());
    }

    /**
     * @return array statuses list
     */
    public static function statuses()
    {
        return [
            self::STATUS_DRAFT     => t('common', 'Draft'),
            self::STATUS_PUBLISHED => t('common', 'Published'),
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            Taggable::class,
            Termable::class,
            TimestampBehavior::class,
            BlameableBehavior::class,
            # 12062026 Rebuilds the Redis read model through RabbitMQ (insert, update and delete).
            ['class' => FeedSyncBehavior::class, 'kind' => 'article'],
            [
                'class'     => SluggableBehavior::class,
                'attribute' => 'title',
                'immutable' => true,
            ],
            [
                'class'            => UploadBehavior::class,
                'attribute'        => 'attachments',
                'multiple'         => true,
                'uploadRelation'   => 'articleAttachments',
                'pathAttribute'    => 'path',
                'baseUrlAttribute' => 'base_url',
                'orderAttribute'   => 'order',
                'typeAttribute'    => 'type',
                'sizeAttribute'    => 'size',
                'nameAttribute'    => 'name'
            ],
            [
                'class'            => UploadBehavior::class,
                'attribute'        => 'thumbnail',
                'pathAttribute'    => 'thumbnail_path',
                'baseUrlAttribute' => 'thumbnail_base_url',
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['title', 'body', 'category_id'], 'required'],
            [['slug'], 'unique'],
            [['body'], 'string'],
            [['published_at'], 'default', 'value' => function () {
                return date(DATE_ISO8601);
            }],
            [['published_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['category_id'], 'exist', 'targetClass' => ArticleCategory::class, 'targetAttribute' => 'id'],
            [['status', 'created_by', 'updated_by'], 'integer'],
            [['thumbnail_base_url', 'thumbnail_path'], 'string', 'max' => 1024],
            [['title'], 'string', 'max' => 512],
            [['view', 'slug'], 'string', 'max' => 255],
            [['attachments', 'metas', 'thumbnail', 'tagNames', 'terms', 'term', 'priority'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'           => t('common', 'ID'),
            'slug'         => t('common', 'Slug'),
            'title'        => t('common', 'Title'),
            'body'         => t('common', 'Body'),
            'view'         => t('common', 'Article View'),
            'thumbnail'    => t('common', 'Thumbnail'),
            'terms'        => t('common', 'Terms'),
            'term'         => t('common', 'Primary Term'),
            'category_id'  => t('common', 'Category'),
            'status'       => t('common', 'Published'),
            'published_at' => t('common', 'Published At'),
            'created_by'   => t('common', 'Author'),
            'updated_by'   => t('common', 'Updater'),
            'created_at'   => t('common', 'Created At'),
            'updated_at'   => t('common', 'Updated At'),
            'excerpt'      => t('backend', 'Excerpt'),
            'type'         => t('backend', 'Content type'),
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getAuthor()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * @return ActiveQuery
     */
    public function getUpdater()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    /**
     * @return ActiveQuery
     * @throws InvalidConfigException
     */
    public function getTags()
    {
        return $this->hasMany(Tag::class, ['id' => 'tag_id'])->viaTable('{{%tag_relationship}}', ['article_id' => 'id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(ArticleCategory::class, ['id' => 'category_id']);
    }

    /**
     * @return ActiveQuery
     * @throws InvalidConfigException
     */
    public function getTerms()
    {
        return $this->hasMany(Term::class, ['id' => 'term_id'])->viaTable('{{%article_term}}', ['article_id' => 'id'], function ($query) {
            /* @var $query ActiveQuery */
            $query->andWhere(['data' => self::PRIOR_DEFAULT]);
        });
    }

    /**
     * @return ActiveQuery
     * @throws InvalidConfigException
     */
    public function getTerm()
    {
        return $this->hasMany(Term::class, ['id' => 'term_id'])->viaTable('{{%article_term}}', ['article_id' => 'id'], function ($query) {
            /* @var $query ActiveQuery */
            $query->andWhere(['data' => self::PRIOR]);
        });
    }

    /**
     * @return ActiveQuery
     */
    public function getArticleMetas()
    {
        return $this->hasMany(ArticleMeta::class, ['article_id' => 'id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getArticleAttachments()
    {
        return $this->hasMany(ArticleAttachment::class, ['article_id' => 'id']);
    }

    /**
     * @param string $name
     * @return mixed|null
     */
    public function __get($name)
    {
        try {
            if (\in_array($name, array_keys(self::articleMetaKeys()))) {
//                $try = self::getArticleMetas()->where(['meta_key' => $name])->one();
                return self::getArticleMetas()->where(['meta_key' => $name])->one()->meta_value ?? '';
            }
            return parent::__get($name); // TODO: Change the autogenerated stub
        } catch (Exception $e) {
            \Yii::error($e->getMessage(), prnLog(__CLASS__, __METHOD__, 'error'));
        }
    }

    /**
     * @return array[]
     */
    public static function articleMetaKeys()
    {
        return [
            'seo_description' => [
                'type'    => 'textInput',
                'label'   => t('common', 'Description'),
                'options' => []
            ],
            'seo_keyword'     => [
                'type'    => 'textInput',
                'label'   => t('common', 'Keywords'),
                'options' => []
            ],
            'seo_title'       => [
                'type'    => 'textInput',
                'label'   => t('common', 'Title'),
                'options' => []
            ],
            'seo_image'       => [
                'type'    => 'textInput',
                'label'   => t('common', 'Image'),
                'options' => []
            ],
            'priority'        => [
                'type'    => 'dropdownList',
                'label'   => t('common', 'Priority'),
                'options' => []
            ]
        ];
    }
}
