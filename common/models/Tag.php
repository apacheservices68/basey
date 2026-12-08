<?php

namespace common\models;

use common\components\zyz\ConstantDefine;
use common\models\TagRelationship;
use Yii;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\console\Controller as ConsoleController;
use yii\db\ActiveRecord;
use yii\db\Query;
use yii\web\Response;
//use common\behaviors\CachableBehavior;


/**
 * This is the model class for table "zyz_tag".
 *
 * @property int    $id
 * @property string $name
 * @property int    $frequency
 * @property string $slug
 */
class Tag extends ActiveRecord
{
    const DEFAULT_CONTENT_TYPE = 'article';
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%tag}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['frequency'], 'integer'],
            [['name', 'slug'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => SluggableBehavior::class,
                'attribute' => 'name',
                'immutable' => true,
            ],
            'feedSync' => ['class' => \common\behaviors\FeedSyncBehavior::class, 'kind' => 'tag'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Tag Name',
            'frequency' => 'Tag Frequency',
            'slug' => 'Tag Slug',
        ];
    }

    /**
     * @return array
     */
    public static function getAll()
    {
        $tags = static::find()->select(['id','name'])->asArray()->all();
        $data = array();
        foreach ($tags as $item) {
            $data[$item['id']] = $item['name'];
        }
        return $data;
    }

    /**
     * @return \yii\db\ActiveQuery
     * @throws \yii\base\InvalidConfigException
     */
    public function getArticles()
    {
        return $this->hasMany(Article::class, ['id' => 'article_id'])
            ->viaTable('{{%tag_relationship}}', ['id' => 'id']);
    }

    /**
     * @return array|\yii\db\DataReader
     * @throws \yii\db\Exception
     */
    public static function getTagsJoinObject()
    {
        $query = new Query;
        $query	->select('A.id, A.name, A.frequency, A.slug')
            ->from('{{%tag}} as A')
            ->innerJoin('{{%relationship}} as B',
                'B.id =A.id')
            ->innerJoin('{{%object}} as C',
                'C.id =B.article_id')
            ->all();
        $command = $query->createCommand();
        $data = $command->queryAll();
        return $data;
    }

    /**
     * @param $name
     * @return array|ActiveRecord[]
     */
    # 12072026 Static (PHP 8 refuses to call an instance method statically, which made tag autocomplete answer 500); capped for the dropdown.
    public static function findAllByName($name)
    {
        return self::find()->where(['like', 'name', (string)$name])
            ->orderBy(['frequency' => SORT_DESC, 'name' => SORT_ASC])
            ->limit(20)
            ->all();
    }

    /**
     * @param $tags
     * @return array|false|string[]
     */
    public static function string2Array($tags)
    {
        return preg_split('/\s*,\s*/',trim($tags),-1,PREG_SPLIT_NO_EMPTY);
    }

    /**
     * @param $tags
     * @return string
     */
    public static function array2String($tags)
    {
        return implode(', ',$tags);
    }

    /**
     * @param $oldTags
     * @param $newTags
     */
    public static function updateFrequency($oldTags, $newTags)
    {
        $oldTags=self::string2Array($oldTags);
        $newTags=self::string2Array($newTags);
        self::addTags(array_values(array_diff($newTags,$oldTags)));
        self::removeTags(array_values(array_diff($oldTags,$newTags)));
    }

    /**
     * @param $tags
     */
    public static function removeTags($tags)
    {
        if(empty($tags))
            return;
        $object= self::find()->where(['name' => $tags])->all();
        if($object){
            foreach($object  as $key => $val){
                $val->updateCounters(['frequency' => -1]);
                $val->deleteAll('frequency <= :tag', [':tag'=> 0]);
            }
        }
    }

    /**
     * Check Tags Valid
     *
     * @param $attribute
     * @param $params
     */
    public function checkTags($attribute, $params)
    {
        $result = $this->tags;
        $regex = "/[\^\[\]\|\?\*\(\)\{\}\/\*\%\!\"\#\:\<\>\|\_\=\`\~\;]/";
        if (preg_match($regex, $result))
            $this->addError('tags', t('backend', 'Tags must contain characters only'));

    }

    /**
     * @param $tags
     */
    public static function addTags($tags)
    {
        $condition = ['name' => $tags];
        $tag = new Tag;
        $tag->updateAllCounters(['frequency' => 1],$condition);
        foreach($tags as $key => $val){
            if(!self::find()->where(['name' => $val])->exists()){
                $tag = new self;
                $tag->name = $val;
                $tag->slug = self::stripVietnamese(strtolower($val));
                $tag->frequency = 1;
                $tag->save(true);
                if(z() instanceof ConsoleController){
                    echo "SQL script was successfully applied to the database in table user. # = ".$tag->id." \n";
                }
            }
        }
    }

    /**
     * @param $str
     * @return string|string[]
     */
    public static function stripVietnamese($str)
    {
        $unicode = array(
            'a'=>'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd'=>'đ',
            'e'=>'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i'=>'í|ì|ỉ|ĩ|ị',
            'o'=>'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u'=>'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y'=>'ý|ỳ|ỷ|ỹ|ỵ',
            'A'=>'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',
            'D'=>'Đ',
            'E'=>'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',
            'I'=>'Í|Ì|Ỉ|Ĩ|Ị',
            'O'=>'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',
            'U'=>'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',
            'Y'=>'Ý|Ỳ|Ỷ|Ỹ|Ỵ',
        );

        foreach($unicode as $nonUnicode=>$uni){
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }

        $str=str_replace(' ','-',trim($str));
        return $str;
    }

    /**
     * @param $keyword
     * @param string $content_type
     * @param int $limit
     * @return false|string
     */
    public static function suggestTags($keyword, $content_type = self::DEFAULT_CONTENT_TYPE , $limit = 20)
    {
        $arr_key = ['id' => $keyword, 'text' => $keyword];
        $results['results'][] = $arr_key;
        $sql = 'SELECT * FROM zyz_tag WHERE name LIKE :name ORDER BY frequency DESC limit :limit';
        $tags = Tag::findBySql($sql, [
            ':name' => strtolower('%'.strtr($keyword,array('%'=>'\%', '_'=>'\_', '\\'=>'\\\\')).'%'),
            ':limit' => $limit
        ])->all();

        foreach ($tags as $tag) {
            foreach(ConstantDefine::tagReplacement() as $t)
            {
                $tag['name'] = str_replace($t , '' , $tag['name']);
            }
            if ($content_type === 'article') {
                $results['results'][] = array(
                    'id'=>$tag['id'],
                    'text'=>$tag['name']
                );

            } else {
                $results['results'][] = array(
                    'id'=>$tag['id'],
                    'text'=>$tag['name']
                );
            }
        }
        return @json_encode($results);
    }

    /**
     * @param $keyword
     * @param string $content_type
     * @param int $limit
     * @return false|string
     */
    public static function suggestTags1($keyword, $content_type = self::DEFAULT_CONTENT_TYPE , $limit = 20)
    {
//        $arr_key = ['id' => $keyword, 'text' => $keyword];
//        $results['results'][] = $arr_key;
        $results = [];
        $sql = 'SELECT * FROM zyz_tag WHERE name LIKE :name ORDER BY frequency DESC limit :limit';
        $tags = Tag::findBySql($sql, [
            ':name' => strtolower('%'.strtr($keyword,array('%'=>'\%', '_'=>'\_', '\\'=>'\\\\')).'%'),
            ':limit' => $limit
        ])->all();
        foreach ($tags as $tag) {
            $tagObject = TagRelationship::find()
                ->where('id= :id',
                    [':id' => $tag['id']])
                ->one();
            if ($tagObject) {
                if ($content_type == 'article') {
                    $results[] = array(
                        'id'=>$tag['id'],
                        'text' => trim(str_replace(ConstantDefine::TTN_EXTRA_TAGGING, '', $tag['name']))
                    );

                } else {
                    $results[] = array(
                        'id'=>$tag['id'],
                        'text' => trim(str_replace(ConstantDefine::TTN_EXTRA_TAGGING, '', $tag['name']))
                    );
                }
            }
        }
        return @json_encode($results);
    }

    /**
     * @param $keyword
     * @param string $content_type
     * @param int $limit
     * @return false|string
     */
    public static function suggestTags2($keyword, $content_type = self::DEFAULT_CONTENT_TYPE , $limit = 20)
    {
        $results =  array();
        $sql = 'SELECT * FROM zyz_tag WHERE name LIKE :name ORDER BY frequency DESC limit :limit';
        $tags = Tag::findBySql($sql, [
            ':name' => strtolower('%'.strtr($keyword,array('%'=>'\%', '_'=>'\_', '\\'=>'\\\\')).'%'),
            ':limit' => $limit
        ])->all();
        foreach ($tags as $tag) {
            if ($content_type == 'article') {
                $results['results'][] = array(
                    'id'=>$tag['id'],
                    'text'=>$tag['name']
                );

            } else {
                $results['results'][] = array(
                    'id'=>$tag['id'],
                    'text'=>$tag['name']
                );
            }
        }
        return @json_encode($results);
    }

    /**
     * @param array $old_tag
     * @return bool
     */
    public function checkDuplicate($old_tag=[]){
        if ($this->getIsNewRecord()) {
            return self::isDuplicate();
        } else {
            if(!empty($old_tag) && array_diff($old_tag, array($this->name,$this->slug))){
                return self::isDuplicate();
            }
        }

        return true;
    }

    /**
     * @return bool
     */
    private function isDuplicate(){
        $tags = static::find()->where('trim(LOWER(name)) = :keyword or trim(LOWER(slug))=:slug', [
            ':keyword'=>strtolower(strtr(trim($this->name),array('%'=>'\%', '_'=>'\_', '\\'=>'\\\\'))),
            ':slug'=>strtolower(strtr(trim($this->slug),array('%'=>'\%', '_'=>'\_', '\\'=>'\\\\'))),
        ])->asArray()->limit(1)->all();
        if($tags){
            session()->setFlash('error',t('backend','Name or Slug has existed!'));
            return false;
        }

        return true;
    }

    /**
     * @param $arrID
     * @return array
     */
    public static function getListTagsContent($arrID)
    {
        $data = array();
        if (!empty($arrID)) {
            foreach ($arrID as $key => $value) {
                $tag = static::findOne($value);
                $data[$tag->id] = $tag->name;
            }
        }
        return $data;
    }

    /**
     * @param $id
     * @return string
     */
    public static function getTagName($id) {
        if ($id) {
            $tag=static::findOne($id);
            if($tag){
                return $tag->name;
            } else {
                return '';
            }
        } else {
            return '';
        }
    }

    /**
     * @param array $ids
     * @return array|ActiveRecord[]
     */
    public static function getTagsByIds($ids = []) {
        $tags = static::find()->select(['id', 'name as name'])
            ->where(['in', 'id', $ids])
            ->asArray()->all();

        return $tags;
    }
}
