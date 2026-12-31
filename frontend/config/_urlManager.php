<?php

use Sitemaped\Sitemap;

return [
    'class' => 'yii\web\UrlManager',
    'enablePrettyUrl' => true,
    'showScriptName' => false,
    'rules' => [
        // Pages
        ['pattern' => 'page/<slug>', 'route' => 'page/view'],
        [
            'pattern' => 'site/about',
            'route' => 'page/view',
            'defaults' => ['slug' => 'about'],
            'mode' => yii\web\UrlRule::PARSING_ONLY,
        ],

        // Legacy frontend sign-in URLs.
        ['pattern' => 'user/login', 'route' => 'user/sign-in/login', 'mode' => yii\web\UrlRule::PARSING_ONLY],
        ['pattern' => 'user/security/login', 'route' => 'user/sign-in/login', 'mode' => yii\web\UrlRule::PARSING_ONLY],

        // Articles
        ['pattern' => 'article/index', 'route' => 'article/index'],
        ['pattern' => 'article/attachment-download', 'route' => 'article/attachment-download'],
        ['pattern' => 'article/<slug>', 'route' => 'article/view'],

        // Sitemap
        ['pattern' => 'sitemap.xml', 'route' => 'site/sitemap', 'defaults' => ['format' => Sitemap::FORMAT_XML]],
        ['pattern' => 'sitemap.txt', 'route' => 'site/sitemap', 'defaults' => ['format' => Sitemap::FORMAT_TXT]],
        ['pattern' => 'sitemap.xml.gz', 'route' => 'site/sitemap', 'defaults' => ['format' => Sitemap::FORMAT_XML, 'gzip' => true]],
    ]
];
