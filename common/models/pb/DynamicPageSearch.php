<?php
/**
 * Created by PhpStorm.
 * User: khanh
 * Date: 09/04/2018
 * Time: 15:33
 */

namespace common\modules\pb\models\pb;

use backend\modules\pb\models\pb\DynamicPage;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class DynamicPageSearch extends DynamicPage
{
    public function rules()
    {
        return [
            [['id' ,'parent', 'lang', 'status', 'allow_index', 'allow_follow', 'cache_value', 'created_at', 'updated_at'], 'integer'],
            [['name', 'title', 'description', 'layout', 'slug', 'guid'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = static::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id'=>SORT_DESC]]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
        ]);
        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'layout', $this->layout]);
        return $dataProvider;
    }
}