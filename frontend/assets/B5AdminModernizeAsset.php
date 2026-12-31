<?php

namespace frontend\assets;

use yii\bootstrap5\BootstrapAsset;
use yii\bootstrap5\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

/** Frontend Modernize styles and sidebar behavior. */
class B5AdminModernizeAsset extends AssetBundle
{
    public const string BASE_PATH = '@frontend/web/themes/modernize';
    public const string BASE_URL = '@web/themes/modernize';

    public $basePath = self::BASE_PATH;
    public $baseUrl = self::BASE_URL;

    public $css = [
        'assets/vendor/fontawesome-free-5.15.4/css/all.css',
    ];

    public $js = [
        'assets/libs/simplebar/dist/simplebar.js',
        'assets/js/sidebarmenu.js',
        'assets/js/app.min.js',
    ];

    public $depends = [YiiAsset::class, BootstrapPluginAsset::class];

    public static function bootstrapBundles(): array
    {
        $paths = [
            'sourcePath' => null,
            'basePath' => self::BASE_PATH,
            'baseUrl' => self::BASE_URL,
        ];

        // The supplied Modernize stylesheet already includes Bootstrap.
        return [
            BootstrapAsset::class => $paths + ['css' => ['assets/css/styles.min.css']],
            BootstrapPluginAsset::class => $paths + ['js' => ['assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js']],
        ];
    }
}
