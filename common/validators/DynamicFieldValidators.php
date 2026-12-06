<?php
namespace common\validators;

use yii\validators\Validator;

/**
 * Class DynamicFieldValidators
 * @package common\validators
 */
class DynamicFieldValidators extends Validator
{
    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();
        if ($this->message === null) {
            $this->message = \Yii::t('common', '"{attribute}" must be a valid JSON');
        }
    }


    /**
     * @param mixed $value
     * @return array|null
     */
    public function validateValue($value)
    {
        if (empty($value)) {
            return [$this->message, []];
        }
    }

    /**
     * @inheritdoc
     */
    public function clientValidateAttribute($model, $attribute, $view)
    {
        $message = \Yii::$app->getI18n()->format($this->message, [
            'attribute' => $model->getAttributeLabel($attribute)
        ], \Yii::$app->language);
        return <<<"JS"
            try {
                if(value !== ''){
                    return false;
                }
                return true;
            } catch (e) {
messages.push('{$message}')
}
JS;
}
}