<?php

namespace tests\common\fixtures;

use yii\test\ActiveFixture;


class WidgetCarouselItemFixture extends ActiveFixture
{
    public $tableName = '{{%widget_carousel_item}}';
    public $dataFile = __DIR__ . '/data/widget_carousel_item.php';
    public $depends = [
        WidgetCarouselFixture::class,
    ];
}
