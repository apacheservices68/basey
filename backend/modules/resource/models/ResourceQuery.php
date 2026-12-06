<?php


namespace backend\modules\resource\models;


use yii\db\ActiveQuery;

class ResourceQuery extends ActiveQuery
{
    /**
     * @return $this
     */
    public function visible()
    {
        $this->andWhere(['{{%resource}}.[[isDeleted]]' => false]);
        return $this;
    }
}