<?php
namespace template\desktop\news\models;

/**
 * Class DataForm
 * @package template\desktop\news\models
 * @version 1.0
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class DataForm extends \yii\base\Model
{

    private $term  = [];
    private $number = [];
    private $type  = [];
    private $prior = [];

    /**
     * @param $data
     */
    public function loadData($data){

    }

    public function rules()
    {
        return [
            [['number','term','type','prior'], 'each', 'rule' => ['integer']],
        ];
    }
}