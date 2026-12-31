<?php
return [
    'id' => 'frontend',
    'basePath' => dirname(__DIR__),
    'params' => [
        'admissionOfficeId' => 1,
    ],
    'components' => [
        'urlManager' => require(__DIR__ . '/_urlManager.php'),
        'cache' => require(__DIR__ . '/_cache.php'),
    ],
];
