<?php

use frontend\assets\B5AdminModernizeAsset;

$config = [
    'homeUrl' => Yii::getAlias('@frontendUrl'),
    'controllerNamespace' => 'frontend\controllers',
    'defaultRoute' => 'site/index',
    'bootstrap' => ['maintenance'],
    'container' => [
        'definitions' => [
            yii\widgets\LinkPager::class => yii\bootstrap5\LinkPager::class,
        ],
    ],
    'modules' => [
        'user' => [
            'class' => frontend\modules\user\Module::class,
            'shouldBeActivated' => filter_var(
                env('USER_ACTIVATION_BY_EMAIL', true),
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            ) ?? true,
            'enableLoginByPass' => false,
        ],
    ],
    'components' => [
        'view' => [
            'theme' => [
                'class' => yii\base\Theme::class,
                'basePath' => B5AdminModernizeAsset::BASE_PATH,
                'baseUrl' => B5AdminModernizeAsset::BASE_URL,
                'pathMap' => [
                    '@frontend/views/layouts' => B5AdminModernizeAsset::BASE_PATH . '/views/layouts',
                    '@frontend/views/site' => B5AdminModernizeAsset::BASE_PATH . '/views/site',
                    '@frontend/modules/user/views' => B5AdminModernizeAsset::BASE_PATH . '/views/user',
                ],
            ],
        ],
        'assetManager' => [
            'bundles' => B5AdminModernizeAsset::bootstrapBundles(),
        ],
        'authClientCollection' => [
            'class' => yii\authclient\Collection::class,
            'clients' => [
                'github' => [
                    'class' => yii\authclient\clients\GitHub::class,
                    'clientId' => env('GITHUB_CLIENT_ID'),
                    'clientSecret' => env('GITHUB_CLIENT_SECRET')
                ],
                'facebook' => [
                    'class' => yii\authclient\clients\Facebook::class,
                    'clientId' => env('FACEBOOK_CLIENT_ID'),
                    'clientSecret' => env('FACEBOOK_CLIENT_SECRET'),
                    'scope' => 'email,public_profile',
                    'attributeNames' => [
                        'name',
                        'email',
                        'first_name',
                        'last_name',
                    ]
                ]
            ]
        ],
        'errorHandler' => [
            'errorAction' => 'site/error'
        ],
        'maintenance' => [
            'class' => common\components\maintenance\Maintenance::class,
            'enabled' => function ($app) {
                if (env('APP_MAINTENANCE') === '1') {
                    return true;
                }
                return $app->keyStorage->get('frontend.maintenance') === 'enabled';
            }
        ],
        'request' => [
            'cookieValidationKey' => env('FRONTEND_COOKIE_VALIDATION_KEY')
        ],
        'user' => [
            'class' => yii\web\User::class,
            'identityClass' => common\models\User::class,
            'loginUrl' => ['/user/sign-in/login'],
            'enableAutoLogin' => true,
            'as afterLogin' => common\behaviors\LoginTimestampBehavior::class
        ]
    ]
];

if (YII_ENV_DEV) {
    $config['modules']['gii'] = [
        'class' => yii\gii\Module::class,
        'generators' => [
            'crud' => [
                'class' => yii\gii\generators\crud\Generator::class,
                'messageCategory' => 'frontend'
            ]
        ]
    ];
}

return $config;
