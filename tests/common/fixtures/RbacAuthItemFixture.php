<?php

namespace tests\common\fixtures;

use yii\test\ActiveFixture;


class RbacAuthItemFixture extends ActiveFixture
{
    public $tableName = '{{%rbac_auth_item}}';
    public $dataFile = __DIR__ . '/data/rbac_auth_item.php';
    public $depends = [
        RbacAuthRuleFixture::class,
    ];
}
