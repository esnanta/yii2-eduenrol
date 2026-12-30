<?php

namespace common\assets;

use yii\bootstrap5\BootstrapAsset;
use yii\bootstrap5\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

final class ModernizeAsset extends AssetBundle
{
    public $basePath = '@webroot/themes/modernize';
    public $baseUrl = '@web/themes/modernize';

    public $js = [
        'assets/js/sidebarmenu.js',
        'assets/js/app.min.js',
        'assets/libs/simplebar/dist/simplebar.js',
    ];

    public $depends = [YiiAsset::class, BootstrapPluginAsset::class];

    public static function bootstrapBundles(): array
    {
        $paths = [
            'sourcePath' => null,
            'basePath' => '@webroot/themes/modernize',
            'baseUrl' => '@web/themes/modernize',
        ];

        // Modernize already embeds Bootstrap CSS. Use its matching JS bundle.
        return [
            BootstrapAsset::class => $paths + ['css' => ['assets/css/styles.min.css']],
            BootstrapPluginAsset::class => $paths + ['js' => ['assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js']],
        ];
    }
}
