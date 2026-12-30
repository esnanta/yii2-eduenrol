<?php

namespace tests\common\fixtures;

use yii\test\ActiveFixture;


class PageFixture extends ActiveFixture
{
    public $tableName = '{{%page}}';
    public $dataFile = __DIR__ . '/data/page.php';
}
