<?php

declare(strict_types=1);

namespace backend\modules\pb\models\pb;

use common\models\App;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Filters for the app (domain) list.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class AppSearch extends App
{
    public function rules(): array
    {
        return [
            [['id', 'status'], 'integer'],
            [['name', 'slug', 'domain'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        # 12062026 Bypass App::scenarios() so filter fields need no validation rules of the parent.
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = App::find();
        $provider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_ASC]],
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $provider;
        }

        $query->andFilterWhere(['id' => $this->id, 'status' => $this->status])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'slug', $this->slug])
            ->andFilterWhere(['like', 'domain', $this->domain]);

        return $provider;
    }
}
