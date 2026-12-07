<?php

namespace common\models;

use common\models\Article;
use common\models\Term;
use common\behaviors\PriorBehavior;
use backend\modules\content\events\PriorEvent;
use Yii;
use yii\base\InvalidConfigException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "zyz_article_term".
 *
 * @property int $id
 * @property int $term_id
 * @property int $article_id
 * @property int $data 1 = primary term, 0 = secondary
 * @property int $priority priority inside the term, 0 normal, 1..N per site
 * @property int $created_at
 * @property int $updated_at
 */
class ArticleTerm extends \yii\db\ActiveRecord
{

    const EVENT_PRIOR_AFTER_SAVE = 'afterSave';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%article_term}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['term_id', 'article_id', 'data'], 'required'],
            [['data', 'created_at', 'updated_at'], 'integer'],
            # 12072026 Priority inside the term: 0 normal, 1..N per site (see TermPriorityLevels).
            [['priority'], 'integer', 'min' => 0],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'term_id' => 'Term ID',
            'article_id' => 'Article ID',
            'data' => 'Data',
            'priority' => 'Priority',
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
//            PriorBehavior::class,
        ];
    }

    public static function findByArticle($id){
        return static::find()->select(['term_id', 'article_id', 'data', 'priority'])->where('article_id = :id', [
            'id' => $id,
        ])->asArray()->all();
    }

//    /**
//     * @param bool $insert
//     * @param array $changedAttributes
//     *
//     * @throws InvalidConfigException
//     */
//    public function afterSave(bool $insert, array $changedAttributes)
//    {
//        $event = \Yii::createObject([
//            'class' => PriorEvent::class,
//            'id' => $this->article_id,
//            'prior' => $this->data,
//            'tid' => $this->term_id,
//            'new' => $insert ? true : false
//        ]);
//        $this->trigger(self::EVENT_PRIOR_AFTER_SAVE, $event);
//    }

    /**
     * @return ActiveQuery
     */
    public function getArticleTerm(){
        return $this->hasOne(\common\models\Term::class, ['id' => 'term_id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getArticles(){
        return $this->hasOne(Article::class , ['id' => 'article_id']);
    }
}
