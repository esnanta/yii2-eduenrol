<?php

namespace tests\common\fixtures;

use yii\test\ActiveFixture;


class WidgetCarouselFixture extends ActiveFixture
{
    public $tableName = '{{%widget_carousel}}';
    public $dataFile = __DIR__ . '/data/widget_carousel.php';
}
