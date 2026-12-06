<?php

// var_dump(Yii::getAlias('@coderius/comments/translations'));die;
return [
    'controllerNamespace' => 'zyz_external\counter\controllers',

    'components' => [
        'deviceDetector' => [
            'class' => 'zyz_external\counter\components\deviceDetect\DeviceDetector'
        ]
    ],
    'params' => [
        // список параметров
    ],
];
