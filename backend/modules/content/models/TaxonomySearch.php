<?php

declare(strict_types=1);

namespace backend\modules\content\models;

use common\models\Taxonomy;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Filters of the taxonomy list.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TaxonomySearch extends Taxonomy
{
    public function rules(): array
    {
        return [[['id', 'lang'], 'integer'], [['name', 'type'], 'safe']];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Taxonomy::find();
        $provider = new ActiveDataProvider(['query' => $query, 'sort' => ['defaultOrder' => ['id' => SORT_ASC]]]);
        if ($this->load($params) && $this->validate()) {
            $query->andFilterWhere(['id' => $this->id, 'lang' => $this->lang])
                ->andFilterWhere(['like', 'name', $this->name])->andFilterWhere(['like', 'type', $this->type]);
        }
        return $provider;
    }
}
