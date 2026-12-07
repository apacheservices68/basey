<?php
return [
    'class' => 'yii\web\UrlManager',
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'rules' => [
        // Api
        ['class' => 'yii\rest\UrlRule', 'controller' => 'api/v1/article', 'only' => ['index', 'view', 'options']],
        // 12072026 v2: public read-only content API for frontends (Redis read model).
        'v2/page' => 'v2/page/view',
        'v2/menu/<key:[\w.\-]+>' => 'v2/menu/view',
        'v2/term' => 'v2/term/view',
        'v2/articles' => 'v2/article/index',
        'v2/articles/highlighted' => 'v2/article/highlighted',
        'v2/article/<slug:[^/]+>' => 'v2/article/view',
    ]
];
