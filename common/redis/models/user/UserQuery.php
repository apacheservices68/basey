<?php


namespace common\redis\models\user;


use yii\redis\ActiveQuery;

class UserQuery extends ActiveQuery
{
    /**
     * Defines a scope that modifies the `$query` to return only active(status = 1) customers
     */
    public function active(): UserQuery
    {
        $this->andWhere(['status' => 2]);
        return $this;
    }
}