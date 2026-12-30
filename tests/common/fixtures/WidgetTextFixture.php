<?php

namespace tests\common\fixtures;

use yii\test\ActiveFixture;


class WidgetTextFixture extends ActiveFixture
{
    public $tableName = '{{%widget_text}}';
    public $dataFile = __DIR__ . '/data/widget_text.php';
}
