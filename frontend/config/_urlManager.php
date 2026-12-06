<?php

use common\sitemap\SitemapBuilder as Sitemap;

return [
    'class' => \yii\web\UrlManager::class,
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'suffix' => '.htm',
    'rules' => [
        # 12062026 Sitemap rules must come before the '<slug>' catch-all, and are served without the .htm suffix.
        // Sitemap
        ['pattern' => 'sitemap.xml', 'route' => 'site/sitemap', 'suffix' => '', 'defaults' => ['format' => Sitemap::FORMAT_XML]],
        ['pattern' => 'sitemap.txt', 'route' => 'site/sitemap', 'suffix' => '', 'defaults' => ['format' => Sitemap::FORMAT_TXT]],
        ['pattern' => 'sitemap.xml.gz', 'route' => 'site/sitemap', 'suffix' => '', 'defaults' => ['format' => Sitemap::FORMAT_XML, 'gzip' => true]],

        // User
        ['pattern' => 'login', 'route' => 'user/sign-in/login'],
        ['pattern' => 'register', 'route' => 'user/sign-in/signup'],
        // Pages
        ['pattern' => '<slug>', 'route' => 'page/view'],

        // Articles
        # 12062026 Specific routes must precede 'article/<slug>', otherwise 'article/index' is read as a slug.
        ['pattern' => 'article/index', 'route' => 'article/index'],
        ['pattern' => 'article/attachment-download', 'route' => 'article/attachment-download'],
        ['pattern' => 'article/view/<slug>', 'route' => 'article/view'],
        ['pattern' => 'article/<slug>', 'route' => 'view/index'],


    ]
];
