<?php

namespace common\models;

use common\behaviors\FeedSyncBehavior;
use common\components\article\ArticleMetaWriter;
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

    # 12072026 Meta values (priority, seo_*) assigned from the form; written to article_meta after the article is saved.
    private array $pendingMeta = [];

    /**
     * @var array
     */
    public $thumbnail;

    # 12072026 Domain-free resource path picked as thumbnail from the Resource tool (see beforeSave).
    public $thumbnailResource;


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
            # 12072026 Content keeps resource files as domain-free paths flagged alt_source_from="rs".
            ['class' => \common\behaviors\ResourceUrlBehavior::class, 'attribute' => 'content'],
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
            # 12072026 category_id and the filekit fields are optional; terms are the preferred taxonomy.
            [['title'], 'required'],
            # 12072026 Legacy articles that only have `body` still validate; new ones need `content`.
            [['content'], 'required', 'when' => fn (self $m): bool => trim((string)$m->body) === '', 'message' => t('common', 'Content cannot be blank.')],
            [['slug'], 'unique'],
            [['content', 'body', 'content_filtered', 'description', 'keyword'], 'string'],
            [['views'], 'integer', 'min' => 0],
            [['category_id'], 'default', 'value' => null],
            [['published_at'], 'default', 'value' => function () {
                return date(DATE_ISO8601);
            }],
            [['published_at'], 'filter', 'filter' => 'strtotime', 'skipOnEmpty' => true],
            [['status', 'created_by', 'updated_by'], 'integer'],
            [['thumbnail_base_url', 'thumbnail_path'], 'string', 'max' => 1024],
            [['title'], 'string', 'max' => 512],
            [['view', 'slug'], 'string', 'max' => 255],
            # 12072026 Terms: a primary is required once terms are chosen; priorities are 0..N (Termable::termInputErrors).
            [['term'], 'validateTermInput', 'skipOnEmpty' => false],
            [['attachments', 'metas', 'thumbnail', 'thumbnailResource', 'tagNames', 'terms', 'term', 'termPriority', 'priority', 'seo_title', 'seo_image', 'seo_description', 'seo_keyword'], 'safe'],
        ];
    }

    public function validateTermInput(): void
    {
        foreach ($this->termInputErrors() as $attribute => $message) {
            $this->addError($attribute, $message);
        }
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
            'content'      => t('common', 'Content'),
            'views'        => t('common', 'Views'),
            'description'  => t('common', 'Description'),
            'keyword'      => t('common', 'Keywords'),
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
                if (array_key_exists($name, $this->pendingMeta)) {
                    return $this->pendingMeta[$name];
                }
                return self::getArticleMetas()->where(['meta_key' => $name])->one()->meta_value ?? '';
            }
            return parent::__get($name); // TODO: Change the autogenerated stub
        } catch (Exception $e) {
            \Yii::error($e->getMessage(), prnLog(__CLASS__, __METHOD__, 'error'));
        }
    }

    /**
     * @param string $name
     * @param mixed $value
     */
    public function __set($name, $value)
    {
        if (\array_key_exists($name, self::articleMetaKeys())) {
            $this->pendingMeta[$name] = $name === 'priority' ? $this->normalizePriority($value) : (string)$value;
            return;
        }
        parent::__set($name, $value);
    }

    # 12072026 Priority: 0 = none, 1 = top story (highest, newest, biggest), 2 and 3 follow. Anything else becomes 0.
    private function normalizePriority(mixed $value): string
    {
        $priority = (int)$value;
        return (string)($priority >= self::PRIOR_DEFAULT && $priority <= 3 ? $priority : self::PRIOR_DEFAULT);
    }

    # 12072026 Legacy rows only have `body`; show/serve it as content until the article is saved again.
    public function html(): string
    {
        return (string)($this->content !== null && $this->content !== '' ? $this->content : $this->body);
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $this->deriveContentColumns();
        $this->applyThumbnailResource();
        $this->fillDefaults();
        return true;
    }

    # 12072026 content (compacted by ResourceUrlBehavior) is the source of truth for body and content_filtered.
    private function deriveContentColumns(): void
    {
        $processor = new \common\components\article\ArticleContentProcessor();
        if (trim((string)$this->content) === '') {
            $this->body = (string)$this->body;
            $this->content_filtered = $processor->filtered($this->body);
            return;
        }
        $html = (string)$this->content;
        $this->body = $processor->plainText($html);
        $this->content_filtered = $processor->filtered($html);
    }

    # 12072026 Resource thumbnails use the filekit shape: base URL `<storage>/source` + path below it.
    private function applyThumbnailResource(): void
    {
        $url = trim((string)$this->thumbnailResource);
        $base = rtrim((string)env('RESOURCE_URL'), '/') . '/source/';
        if ($url === '' || !str_starts_with($url, $base)) {
            return;
        }
        $this->thumbnail_base_url = rtrim($base, '/');
        $this->thumbnail_path = substr($url, strlen($base));
    }

    # 12072026 Nullable legacy columns get neutral values so later readers never meet NULL.
    private function fillDefaults(): void
    {
        foreach (['views', 'total_cmt', 'total_meta', 'total_resource', 'like', 'rating_score', 'rating_avg', 'cmt_allowed', 'parent'] as $column) {
            # 12072026 The form posts an empty string for untouched number inputs.
            $this->{$column} = in_array($this->{$column}, [null, ''], true) ? 0 : $this->{$column};
        }
        $this->lang ??= 'vi';
        $this->name = $this->title;
    }

    public function afterSave($insert, $changedAttributes)
    {
        # 12072026 Before parent::afterSave so the queued feed job already sees the new meta values.
        $this->savePendingMeta();
        parent::afterSave($insert, $changedAttributes);
    }

    # 12072026 One upsert for all pending meta (unique article_id + meta_key), instead of find-then-save per key.
    private function savePendingMeta(): void
    {
        (new ArticleMetaWriter())->write((int)$this->id, $this->pendingMeta);
        $this->pendingMeta = [];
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
