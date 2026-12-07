<?php
namespace common\models;

use common\behaviors\CacheInvalidateBehavior;
use common\models\query\TermQuery;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/**
 * This is the model class for table "term".
 *
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property string $slug
 * @property integer $order
 * @property integer $status
 * @property integer $parent
 * @property integer $taxonomy_id
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property term $term
 */
class Term extends \yii\db\ActiveRecord
{
    const TERM_ACTIVE_STATUS = 1;
    const TERM_DISABLE_STATUS = 0;
    const TERM_STATUS_INACTIVE = 0;
    const TERM_STATUS_ACTIVE = 1;
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%term}}';
    }

    /**
     * @return TermQuery
     */
    public static function find()
    {
        return new TermQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'slug','parent', 'status'], 'required'],
            [['name'], 'string'],
            [['description'],'string'],
            [['slug'], 'string'],
            # 12072026 A slug is unique inside its taxonomy only (blocks and menus use the term id).
            [['slug'], 'unique', 'targetAttribute' => ['slug', 'taxonomy_id'], 'message' => 'This slug is already used in this taxonomy.'],
            [['order', 'status', 'parent', 'taxonomy_id'], 'integer'],
        ];
    }

    

    public static function getTermStatus()
    {
        return [
            self::TERM_STATUS_INACTIVE => 'Inactive',
            self::TERM_STATUS_ACTIVE   => 'Active',
        ];
    }

    /**
     * Get Term from taxonomy
     * @param $taxonomy_id
     * @param bool $render
     * @param bool $parent
     * @return array
     */
    public static function getTermFromTaxonomy($taxonomy_id = 1, $render = true, $parent = false)
    {
        $terms = Term::find()->where(['taxonomy_id' => $taxonomy_id])->asArray()->all();
        $data = [];
        if (!empty($terms)) {
            $terms = modelToDropdown($terms, 'id', 'name');
            $data = ArrayHelper::merge($data, (array)$terms);
        }
        if ($render) {
            if ($data) {
                $html = Html::tag('option', t('backend', "No"), ['value' => 0]);
                foreach ($data as $key => $val) {
                    $html .= Html::tag('option', $val, ['value' => $key]);
                }
                echo $html;
            } else {
                if ($parent) {
                    echo Html::tag('option', t('backend', "No"), ['value' => 0]);
                } else {
                    echo Html::tag('option');
                }
            }
        } else {
            return $data;
        }
    }

    public function getAll()
    {
        $terms = static::find()->select(['id','name'])->asArray()->all();
        $dạta = array();
        foreach ($terms as $item) {
            $data[$item['id']] = $item['name'];
        }
        $data = ArrayHelper::merge(array(0=>t('backend',"No")),$data);
        return $data;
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
            'slug' => 'Slug',
            'order' => 'Order',
            'status' => 'Status',
            'parent' => 'Parent',
            'taxonomy_id' => 'Taxonomy ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function beforeSave($insert)
    {
        if(parent::beforeSave($insert))
        {
            if($this->getIsNewRecord())
            {
                if(!isConsole())
                    $this->order = 0;
            }
            return true;
        }
        else
            return false;

    }

    /**
     * @return \yii\db\ActiveQuery
     */
//    public function getTaxonomy()
//    {
//        return $this->hasMany(Taxonomy::className(), ['id' => 'taxonomy_id']);
//    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            'feedSync' => ['class' => \common\behaviors\FeedSyncBehavior::class, 'kind' => 'term'],
            'cacheInvalidate' => [
                'class'          => CacheInvalidateBehavior::class,
                'cacheComponent' => 'cache',
                'keys'           => [
                    function ($model) {
                        return [
                            [
                                self::class,
                                (int)$model->id,
                            ],
                            [
                                self::class,
                                (string)$model->id,
                            ],
                            [
                                self::class,
                                $model->slug,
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
//                            $model->id,
//                            $model->status
//                        ];
//                    }
//                ],
//            ]
        ];
    }

    public static function getSelect2Data()
    {
        $data = static::find()
            ->select(['id', 'name'])
            ->where('status = :status', [
                ':status' => self::TERM_ACTIVE_STATUS
            ])
            ->asArray()->all();
        array_unshift($data, ['id' => 0, 'name' => 'Trang chủ']);
        return ArrayHelper::map($data, 'id', 'name');
    }

    public function getArticles()
    {
        return $this->hasMany(Article::class, ['id' => 'article_id'])
            ->viaTable(ArticleTerm::tableName(), ['term_id' => 'id']);
    }

    public function getArticleTerm()
    {
        return $this->hasOne(ArticleTerm::class, ['term_id' => 'id']);
    }

//    public static function getTermByTaxonomy($taxonomyID = '')
//    {
//        $term = static::find()->select(['id', 'name', 'parent','taxonomy_id', 'slug'])->where('taxonomy_id = :id and status = :status', [
//            'id' => $taxonomyID,
//            'status' => self::TERM_ACTIVE_STATUS,
//        ])->all();
//        if (!empty($term)){
//            foreach ($term as $key => $value){
//                $arrName = explode('|', $value['name'], 3);
//                $term[$key]['name'] = !empty(end($arrName)) ? end($arrName) : $value['name'];
//            }
//        }
//        return $term;
//    }

    public function ajaxChangeOrder()
    {
        if (q()->post()) {
            if (isset($_POST['data']) && (strpos($_POST['data'], "li_item_id[]") !== false)) {

                $string_explode_order = explode("&", $_POST['data']);
                $order = array();

                foreach ($string_explode_order as $order_item) {
                    $order_explode = explode("=", $order_item);
                    if (isset($order_explode[1]) && $order_explode[1] != 0)
                        $order[] = $order_explode[1];
                }
                $command = z()->db->createCommand();
                foreach ($order as $order => $id) {
                    $command->update('{{%term}}', ['order' => $order + 1]
                        , 'id=:id', ['id' => $id])->execute();
                }
                echo json_encode(array('result' => t('cms', 'success'), 'message' => ''));
            } else {
                echo json_encode(array('result' => t('cms', 'error'), 'message' => t('cms', 'Error! Invalid Input Data')));
            }
        } else {
            echo json_encode(array('result' => t('cms', 'error'), 'message' => t('cms', 'Error! Invalid Request!')));
        }
    }

    public function ajaxDeleteModel($id)
    {
        $model = static::findOne($id);
        $model_childs = static::find()->where('parent = :parent_id and status = :status', [
            'parent_id' => $model->id,
            'status' => self::TERM_ACTIVE_STATUS,
        ])->all();

        if ($model) {
            if (!$model_childs) {
                $model->status = self::TERM_DISABLE_STATUS;
                $model->save();
                echo json_encode(array('result' => t('cms', 'success'), 'message' => ''));
            } else {
                echo json_encode(array('result' => t('cms', 'error'), 'message' => t('cms', 'Error! Please delete its children first!')));
            }

        }
    }

    public static function suggestTermById($keyword, $limit = 20)
    {
        $results = [];
        $sql = 'SELECT * FROM zyz_term WHERE id =:tag_name';
        $tags = Term::findBySql($sql, [
            ':tag_name' => (int)$keyword,
        ])->all();
        foreach ($tags as $tag) {
            $results['results'] = array(
                'id' => $tag['id'],
                'text' => $tag['slug']
            );
        }
        return json_encode($results);
    }

    public function isPrimaryTerm($article_id)
    {
        $articleMeta = ArticleMeta::find()
            ->where('article_id = :article_id 
							AND meta_key = :meta_key 
							AND meta_value = :term_id', [
                ':article_id' => $article_id,
                ':meta_key' => 'term_primary',
                ':term_id' => $this->id
            ])->one();
        if (!$articleMeta) {
            return false;
        }
        return true;
    }

    /**
     * Suggests a list of existing terms matching the specified keyword.
     * @param string the keyword to be matched
     * @param integer maximum number of terms to be returned
     * @return array list of matching tag names
     */
    public static function suggestTerms($keyword, $limit=100)
    {
        $terms = Term::find()
            ->where('status = :status',[
                ':status' => self::TERM_STATUS_ACTIVE
            ])
            ->andWhere(['like', 'name', $keyword])
            ->orderBy(['name' => SORT_ASC])->all();

        $names = [];
        foreach($terms as $term)
        {
            $names[] = [
                'id' => $term->id,
                'text'=>$term->name,
            ];
        }
        return $names;
    }

    /**
     * @param $keyword
     * @param $parent_id
     * @param int $limit
     * @return array
     */
    public static function suggestTermsChild($keyword, $parent_id, $limit = 100) {
        $terms = Term::find()
            ->where('status = :status',[
                ':status' => self::TERM_STATUS_ACTIVE
            ])
            ->andWhere(['like', 'name', $keyword])
            ->andWhere(['like', 'parent', $parent_id])
            ->orderBy(['name' => SORT_ASC])->all();

        $names = [];
        foreach($terms as $term)
        {
            $names[] = [
                'id' => $term->id,
                'text'=>$term->name,
            ];
        }
        return $names;
    }

    /**
     * @param $id
     * @return string
     */
    public static function getTermName($id)
    {
        $term = Term::findOne($id);
        if($term) {
            return $term->name;
        }
        return '';
    }

    /**
     * @param array $ids
     * @return array|\yii\db\ActiveRecord[]
     */
    public static function getTermsByIds($ids = [])
    {
        $terms = static::find()->select(['id', 'name'])
            ->where(['status' => self::TERM_ACTIVE_STATUS])
            ->andWhere(['in', 'id', $ids])
            ->asArray()->all();

        return $terms;
    }

    /**
     * Get List related terms
     * @param $exclude_term
     * @param bool $render
     * @param bool $parent
     * @return array
     */
    public static function getRelatedTerms($exclude_term, $render = true, $parent = false)
    {
        $data = [];
        if (empty($exclude_term)){
            if ($render)
                echo Html::tag('option');
            else
                return $data;
        } else {
            $terms = Term::find()->where(['!=', 'id', $exclude_term])->andWhere(['>', 'parent', 0])->andWhere(['status' => self::TERM_ACTIVE_STATUS])->asArray()->all();
            if (!empty($terms)) {
                foreach ($terms as $key => $value){
                    $arrName = explode('|', $value['name'], 3);
                    $terms[$key]['name'] = !empty(end($arrName)) ? end($arrName) : $value['name'];
                }
                $terms = modelToDropdown($terms, 'id', 'name');
                $data = ArrayHelper::merge($data, $terms);
            }
            if ($render) {
                if ($data) {
                    $html = '';
                    foreach ($data as $key => $val) {
                        $html .= Html::tag('option', $val, ['value' => $key]);
                    }
                    echo $html;
                } else {
                    echo Html::tag('option');
                }
            } else {
                return $data;
            }
        }
    }

}
