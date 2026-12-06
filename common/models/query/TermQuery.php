<?php


namespace common\models\query;


use common\models\Term;
use yii\db\ActiveQuery;

class TermQuery extends ActiveQuery
{
    /**
     * @return $this
     */
    public function active()
    {
        $this->andWhere(['{{%term}}.[[status]]' => Term::TERM_STATUS_ACTIVE]);
        return $this;
    }
}